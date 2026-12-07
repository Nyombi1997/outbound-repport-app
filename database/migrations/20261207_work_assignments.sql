-- Vérifier les collisions avant de lancer cette migration.
-- L'index est créé avant la normalisation. Une collision bloque cette étape.
DELIMITER //
BEGIN NOT ATOMIC
    IF EXISTS (
        SELECT 1 FROM users
        GROUP BY LOWER(REGEXP_REPLACE(email, '^[[:space:]]+|[[:space:]]+$', '')) COLLATE utf8mb4_unicode_ci
        HAVING COUNT(*) > 1
    ) THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Des adresses normalisées sont en double dans users.';
    END IF;
END//
DELIMITER ;

ALTER TABLE users
    ADD COLUMN IF NOT EXISTS normalized_email VARCHAR(150) COLLATE utf8mb4_unicode_ci
        GENERATED ALWAYS AS (LOWER(REGEXP_REPLACE(email, '^[[:space:]]+|[[:space:]]+$', ''))) VIRTUAL;

ALTER TABLE users
    ADD UNIQUE INDEX IF NOT EXISTS uniq_users_normalized_email (normalized_email);

UPDATE users SET email = LOWER(REGEXP_REPLACE(email, '^[[:space:]]+|[[:space:]]+$', ''))
WHERE BINARY email <> BINARY LOWER(REGEXP_REPLACE(email, '^[[:space:]]+|[[:space:]]+$', ''));

ALTER TABLE work_items
    MODIFY progress_status ENUM('pending','completed','reassigned','cancelled') NOT NULL DEFAULT 'pending';

-- Un rapport existant prouve que la tâche a été traitée.
UPDATE work_items w
JOIN (SELECT work_item_id, MIN(created_at) AS submitted FROM reports
      WHERE work_item_id IS NOT NULL GROUP BY work_item_id) r ON r.work_item_id = w.id
SET w.progress_status = 'completed', w.completed_at = COALESCE(w.completed_at, r.submitted)
WHERE w.progress_status = 'pending';

-- Conserver toutes les lignes historiques. Seule la dernière tâche encore ouverte
-- pour un client et une campagne reste active.
UPDATE work_items w
JOIN (
    SELECT customer_id, campaign, MAX(id) AS latest_id FROM work_items
    WHERE progress_status = 'pending' AND TRIM(customer_id) <> ''
    GROUP BY customer_id, campaign
) latest ON latest.customer_id = w.customer_id AND latest.campaign = w.campaign AND latest.latest_id <> w.id
SET w.progress_status = 'cancelled'
WHERE w.progress_status = 'pending' AND TRIM(w.customer_id) <> '';

-- Préserver les lignes sans identifiant sous leur identifiant de tâche historique.
UPDATE work_items SET customer_id = NULL
WHERE customer_id IS NOT NULL AND TRIM(customer_id) = '';

-- Les fiches des tâches anciennes sont reprises par la migration Customer Lifetime.
-- Si des lignes orphelines ont été ajoutées depuis, conserver la dernière fiche connue.
INSERT INTO customers (customer_id, customer_key, customer_name, service_id, gpon_plan,
    ont_serial_number, start_date, email_address, contact_number, customer_address,
    last_top_up_expiry, days_since_last_top_up, customer_status, campaign,
    latest_work_item_id, source_file, last_loaded_at, created_at, updated_at)
SELECT w.customer_id, w.customer_key, w.customer_name, w.service_id, w.gpon_plan,
    w.ont_serial_number, CASE WHEN w.start_date BETWEEN '1000-01-01' AND CURRENT_DATE THEN w.start_date END,
    w.email_address, w.contact_number, w.customer_address,
    CASE WHEN w.last_top_up_expiry >= '1000-01-01' THEN w.last_top_up_expiry END,
    w.days_since_last_top_up, w.customer_status, w.campaign, w.id, w.source_file,
    COALESCE(w.imported_at, w.created_at), w.created_at, w.updated_at
FROM work_items w
JOIN (SELECT MAX(id) id FROM work_items WHERE customer_id IS NOT NULL GROUP BY customer_id) latest ON latest.id = w.id
LEFT JOIN customers c ON c.customer_id = w.customer_id
WHERE c.id IS NULL;

ALTER TABLE work_items
    ADD COLUMN IF NOT EXISTS pending_customer_id VARCHAR(100)
        GENERATED ALWAYS AS (CASE WHEN progress_status = 'pending' THEN NULLIF(customer_id, '') END) PERSISTENT,
    ADD UNIQUE INDEX IF NOT EXISTS uniq_work_pending_customer_campaign (pending_customer_id, campaign),
    ADD INDEX IF NOT EXISTS idx_work_agent_status_date (assigned_user_id, progress_status, created_at);

ALTER TABLE work_items
    ADD CONSTRAINT fk_work_items_customer FOREIGN KEY IF NOT EXISTS (customer_id) REFERENCES customers (customer_id);
