CREATE TABLE IF NOT EXISTS `customers` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `customer_id` varchar(100) NOT NULL,
  `customer_key` varchar(150) DEFAULT NULL,
  `customer_name` varchar(150) DEFAULT NULL,
  `service_id` varchar(150) DEFAULT NULL,
  `gpon_plan` varchar(150) DEFAULT NULL,
  `ont_serial_number` varchar(150) DEFAULT NULL,
  `start_date` date DEFAULT NULL,
  `email_address` varchar(190) DEFAULT NULL,
  `contact_number` varchar(80) DEFAULT NULL,
  `customer_address` varchar(255) DEFAULT NULL,
  `last_top_up_expiry` date DEFAULT NULL,
  `days_since_last_top_up` int(11) NOT NULL DEFAULT 0,
  `customer_status` varchar(80) DEFAULT NULL,
  `campaign` varchar(255) DEFAULT NULL,
  `latest_work_item_id` int(11) DEFAULT NULL,
  `source_file` varchar(255) DEFAULT NULL,
  `last_loaded_at` datetime DEFAULT NULL,
  `created_at` datetime NOT NULL,
  `updated_at` datetime NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_customers_customer_id` (`customer_id`),
  KEY `idx_customers_customer_name` (`customer_name`),
  KEY `idx_customers_campaign` (`campaign`),
  KEY `idx_customers_latest_work_item` (`latest_work_item_id`),
  CONSTRAINT `fk_customers_latest_work_item`
    FOREIGN KEY (`latest_work_item_id`) REFERENCES `work_items` (`id`)
    ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `customer_history` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `customer_id` varchar(100) NOT NULL,
  `work_item_id` int(11) DEFAULT NULL,
  `report_id` int(11) DEFAULT NULL,
  `source` varchar(50) NOT NULL,
  `payload_json` longtext DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `created_at` datetime NOT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_customer_history_customer_id` (`customer_id`),
  KEY `idx_customer_history_work_item` (`work_item_id`),
  KEY `idx_customer_history_report` (`report_id`),
  KEY `idx_customer_history_created_by` (`created_by`),
  KEY `idx_customer_history_created_at` (`created_at`),
  CONSTRAINT `fk_customer_history_work_item`
    FOREIGN KEY (`work_item_id`) REFERENCES `work_items` (`id`)
    ON DELETE SET NULL,
  CONSTRAINT `fk_customer_history_report`
    FOREIGN KEY (`report_id`) REFERENCES `reports` (`id`)
    ON DELETE SET NULL,
  CONSTRAINT `fk_customer_history_created_by`
    FOREIGN KEY (`created_by`) REFERENCES `users` (`id`)
    ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

ALTER TABLE customers
    ADD COLUMN IF NOT EXISTS manual_start_date DATE NULL AFTER start_date;

ALTER TABLE reports
    ADD COLUMN IF NOT EXISTS satisfaction_level TINYINT UNSIGNED NULL,
    ADD CONSTRAINT IF NOT EXISTS chk_reports_satisfaction CHECK (satisfaction_level BETWEEN 1 AND 5),
    ADD INDEX IF NOT EXISTS idx_reports_customer_call (customer_id, call_date, id);

ALTER TABLE customer_history
    ADD INDEX IF NOT EXISTS idx_customer_history_customer_date (customer_id, created_at, id);

ALTER TABLE work_items
    ADD INDEX IF NOT EXISTS idx_work_items_customer_agent (customer_id, assigned_user_id),
    ADD INDEX IF NOT EXISTS idx_work_items_service_id (service_id);

INSERT INTO customers (
    customer_id, customer_key, customer_name, service_id, gpon_plan, ont_serial_number,
    start_date, email_address, contact_number, customer_address, last_top_up_expiry,
    days_since_last_top_up, customer_status, campaign, latest_work_item_id, source_file,
    last_loaded_at, created_at, updated_at
)
SELECT w.customer_id, w.customer_key, w.customer_name, w.service_id, w.gpon_plan, w.ont_serial_number,
       CASE WHEN w.start_date BETWEEN '1000-01-01' AND CURRENT_DATE THEN w.start_date END,
       w.email_address, w.contact_number, w.customer_address, w.last_top_up_expiry,
       w.days_since_last_top_up, w.customer_status, w.campaign, w.id, w.source_file,
       w.created_at, w.created_at, w.updated_at
FROM work_items w
JOIN (SELECT MAX(id) AS id FROM work_items WHERE TRIM(customer_id) <> '' GROUP BY customer_id) latest
    ON latest.id = w.id
LEFT JOIN customers c ON c.customer_id = w.customer_id
WHERE c.id IS NULL;

INSERT INTO customers (
    customer_id, customer_name, gpon_plan, ont_serial_number, contact_number, customer_address,
    campaign, created_at, updated_at
)
SELECT r.customer_id, r.customer_name, r.package_name, r.ont_serial_number, r.contact, r.extra_column_3,
       r.extra_column_2, r.created_at, r.updated_at
FROM reports r
JOIN (
    SELECT id FROM (
        SELECT id, ROW_NUMBER() OVER (PARTITION BY customer_id ORDER BY call_date DESC, id DESC) AS seq
        FROM reports WHERE TRIM(customer_id) <> ''
    ) ranked WHERE seq = 1
) latest ON latest.id = r.id
LEFT JOIN customers c ON c.customer_id = r.customer_id
WHERE c.id IS NULL;

UPDATE customers c
JOIN (
    SELECT customer_id, MIN(start_date) AS start_date
    FROM work_items
    WHERE start_date BETWEEN '1000-01-01' AND CURRENT_DATE
    GROUP BY customer_id
) dates ON dates.customer_id = c.customer_id
SET c.start_date = dates.start_date
WHERE c.start_date IS NULL OR c.start_date < '1000-01-01' OR c.start_date > CURRENT_DATE;
