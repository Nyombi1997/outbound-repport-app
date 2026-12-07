-- Schéma de départ sans données. Pour une nouvelle base uniquement.

CREATE TABLE `lookups` (
  `id` int(11) NOT NULL,
  `type` varchar(50) NOT NULL,
  `value` varchar(255) NOT NULL,
  `label` varchar(255) NOT NULL,
  `parent_value` varchar(255) DEFAULT NULL,
  `created_at` datetime NOT NULL,
  `updated_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `reports` (
  `id` int(11) NOT NULL,
  `work_item_id` int(11) DEFAULT NULL,
  `agent_user_id` int(11) NOT NULL,
  `call_date` date NOT NULL,
  `year` int(11) NOT NULL,
  `month_number` int(11) NOT NULL,
  `month_label` varchar(80) DEFAULT NULL,
  `agent_name` varchar(120) DEFAULT NULL,
  `customer_id` varchar(100) DEFAULT NULL,
  `customer_name` varchar(150) DEFAULT NULL,
  `package_name` varchar(150) DEFAULT NULL,
  `area` varchar(255) DEFAULT NULL,
  `category` varchar(150) DEFAULT NULL,
  `month_code` varchar(150) DEFAULT NULL,
  `contact` varchar(80) DEFAULT NULL,
  `call_status` varchar(120) DEFAULT NULL,
  `channel` varchar(100) DEFAULT NULL,
  `customer_gender` varchar(20) DEFAULT NULL,
  `call_attempts` int(11) NOT NULL DEFAULT 0,
  `month_of_churn` varchar(50) DEFAULT NULL,
  `customer_availability` varchar(150) DEFAULT NULL,
  `customer_feedback` text DEFAULT NULL,
  `reason_category` varchar(150) DEFAULT NULL,
  `reason_type` varchar(255) DEFAULT NULL,
  `reason_type2` varchar(255) DEFAULT NULL,
  `owner_name` varchar(150) DEFAULT NULL,
  `case_reference` varchar(150) DEFAULT NULL,
  `ont_serial_number` varchar(150) DEFAULT NULL,
  `extra_column_2` varchar(255) DEFAULT NULL,
  `extra_column_3` varchar(255) DEFAULT NULL,
  `source` enum('manual','excel_import') NOT NULL DEFAULT 'manual',
  `created_at` datetime NOT NULL,
  `updated_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `full_name` varchar(120) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `role` enum('super_user','admin','agent') NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `first_login_at` datetime DEFAULT NULL,
  `welcome_email_sent_at` datetime DEFAULT NULL,
  `deleted_at` datetime DEFAULT NULL,
  `created_at` datetime NOT NULL,
  `updated_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `user_permissions` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `permission_key` varchar(80) NOT NULL,
  `is_allowed` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime NOT NULL,
  `updated_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `work_items` (
  `id` int(11) NOT NULL,
  `assigned_user_id` int(11) NOT NULL,
  `imported_by` int(11) NOT NULL,
  `campaign` varchar(255) NOT NULL,
  `customer_key` varchar(150) DEFAULT NULL,
  `customer_id` varchar(100) DEFAULT NULL,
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
  `progress_status` enum('pending','completed') NOT NULL DEFAULT 'pending',
  `source_file` varchar(255) DEFAULT NULL,
  `completed_at` datetime DEFAULT NULL,
  `created_at` datetime NOT NULL,
  `updated_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

ALTER TABLE `lookups`
  ADD PRIMARY KEY (`id`);

ALTER TABLE `reports`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_reports_user` (`agent_user_id`),
  ADD KEY `idx_reports_work_item` (`work_item_id`);

ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

ALTER TABLE `user_permissions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_permissions_user` (`user_id`);

ALTER TABLE `work_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_work_items_assigned_user` (`assigned_user_id`),
  ADD KEY `idx_work_items_imported_by` (`imported_by`),
  ADD KEY `idx_work_items_campaign` (`campaign`);

ALTER TABLE `lookups`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

ALTER TABLE `reports`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

ALTER TABLE `user_permissions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

ALTER TABLE `work_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

ALTER TABLE `reports`
  ADD CONSTRAINT `fk_reports_user` FOREIGN KEY (`agent_user_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `fk_reports_work_item` FOREIGN KEY (`work_item_id`) REFERENCES `work_items` (`id`);

ALTER TABLE `user_permissions`
  ADD CONSTRAINT `fk_permissions_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

ALTER TABLE `work_items`
  ADD CONSTRAINT `fk_work_items_assigned_user` FOREIGN KEY (`assigned_user_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `fk_work_items_imported_by` FOREIGN KEY (`imported_by`) REFERENCES `users` (`id`);

-- Changements a executer dans phpMyAdmin pour les nouvelles fonctionnalites.
-- Compatible MariaDB/MySQL. A executer une seule fois.

ALTER TABLE `work_items`
  ADD COLUMN IF NOT EXISTS `imported_at` datetime NULL AFTER `source_file`;

UPDATE `work_items`
SET `imported_at` = `created_at`
WHERE `imported_at` IS NULL;

INSERT INTO `lookups` (`type`, `value`, `label`, `parent_value`, `created_at`, `updated_at`)
SELECT 'customer_availability', 'AVAILABLE', 'AVAILABLE', NULL, NOW(), NOW()
WHERE NOT EXISTS (
    SELECT 1 FROM `lookups`
    WHERE `type` = 'customer_availability' AND LOWER(`value`) = LOWER('AVAILABLE')
);

INSERT INTO `lookups` (`type`, `value`, `label`, `parent_value`, `created_at`, `updated_at`)
SELECT 'customer_availability', 'NOT AVAILABLE', 'NOT AVAILABLE', NULL, NOW(), NOW()
WHERE NOT EXISTS (
    SELECT 1 FROM `lookups`
    WHERE `type` = 'customer_availability' AND LOWER(`value`) = LOWER('NOT AVAILABLE')
);

INSERT INTO `lookups` (`type`, `value`, `label`, `parent_value`, `created_at`, `updated_at`)
SELECT 'customer_availability', 'CALL BACK LATER', 'CALL BACK LATER', NULL, NOW(), NOW()
WHERE NOT EXISTS (
    SELECT 1 FROM `lookups`
    WHERE `type` = 'customer_availability' AND LOWER(`value`) = LOWER('CALL BACK LATER')
);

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

-- Vérifier les collisions avant de lancer cette migration.
-- L'index est créé avant la normalisation. Une collision bloque cette étape.
ALTER TABLE users
    ADD COLUMN IF NOT EXISTS normalized_email VARCHAR(150) COLLATE utf8mb4_unicode_ci
        GENERATED ALWAYS AS (LOWER(REGEXP_REPLACE(email, '^[[:space:]]+|[[:space:]]+$', ''))) VIRTUAL;

ALTER TABLE users
    ADD UNIQUE INDEX IF NOT EXISTS uniq_users_normalized_email (normalized_email);

ALTER TABLE work_items
    MODIFY progress_status ENUM('pending','completed','reassigned','cancelled') NOT NULL DEFAULT 'pending';

ALTER TABLE work_items
    ADD COLUMN IF NOT EXISTS pending_customer_id VARCHAR(100)
        GENERATED ALWAYS AS (CASE WHEN progress_status = 'pending' THEN NULLIF(customer_id, '') END) PERSISTENT,
    ADD UNIQUE INDEX IF NOT EXISTS uniq_work_pending_customer_campaign (pending_customer_id, campaign),
    ADD INDEX IF NOT EXISTS idx_work_agent_status_date (assigned_user_id, progress_status, created_at);

ALTER TABLE work_items
    ADD CONSTRAINT fk_work_items_customer FOREIGN KEY IF NOT EXISTS (customer_id) REFERENCES customers (customer_id);
