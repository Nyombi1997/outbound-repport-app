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
