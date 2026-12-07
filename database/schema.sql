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
