-- phpMyAdmin SQL Dump
-- version 5.2.1deb3
-- https://www.phpmyadmin.net/
--
-- Hôte : localhost:3306
-- Généré le : lun. 05 oct. 2026 à 07:50
-- Version du serveur : 10.11.14-MariaDB-0ubuntu0.24.04.1
-- Version de PHP : 8.3.6

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `outbound_reporting`
--

-- --------------------------------------------------------

--
-- Structure de la table `customers`
--

CREATE TABLE `customers` (
  `id` int(11) NOT NULL,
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
  `updated_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `customers`
--

INSERT INTO `customers` (`id`, `customer_id`, `customer_key`, `customer_name`, `service_id`, `gpon_plan`, `ont_serial_number`, `start_date`, `email_address`, `contact_number`, `customer_address`, `last_top_up_expiry`, `days_since_last_top_up`, `customer_status`, `campaign`, `latest_work_item_id`, `source_file`, `last_loaded_at`, `created_at`, `updated_at`) VALUES
(1, 'AAO001', '', 'ACCEL ACADEMIES OF CONGO', 'AAO001-0004', 'LITPRO PREMIUM', '485754436009419F', '2022-02-22', 'constantkabey@accelcongo.org', '+243977039876', '106, Boulevard du 30 Juin,Gombe,Kinshasa', NULL, 0, 'Suspended', 'Welcome calls', 49, 'version 1.xls', '2026-06-26 16:56:48', '2026-06-26 15:56:48', '2026-06-26 15:56:48'),
(2, 'SES001', '', 'SESCO SARL', 'SES001-0050', 'LITPRO START', '4857544360074B9F', '2025-12-17', 'sesco.sprl@gmail.com', '+243823665450', 'Av Roi Baudoin,Gombe,Kinshasa', '2026-07-25', -29, 'Active', 'Welcome calls', 50, 'version 1.xls', '2026-06-26 16:56:48', '2026-06-26 15:56:48', '2026-06-26 15:56:48'),
(3, 'DEF001', '', 'Desiré Fuka', 'DEF001-0006', 'LIBOTA SUPER', '485754436009529F', '2022-08-02', 'dezyfuka27@gmail.com', '+243823150029', '60 A, Justice,Gombe,Kinshasa', '2022-11-18', 1316, 'Active', 'Welcome calls', 51, 'version 1.xls', '2026-06-26 16:56:49', '2026-06-26 15:56:49', '2026-06-26 15:56:49'),
(4, 'MOA001', '', 'Mohamed Abuelezz', 'MOA001-0004', 'LIBOTA SUPER', '485754436006D79F', '2022-03-14', 'mohamed.abuelezz@mitt.com', '+243892645479', 'Immeuble Jeffrey Travel 4eme Niveau APP 24,Gombe,Kinshasa', '2025-03-26', 457, 'Active', 'Welcome calls', 52, 'version 1.xls', '2026-06-26 16:56:49', '2026-06-26 15:56:49', '2026-06-26 15:56:49'),
(5, 'YAR001', '', 'Yaghi Roland', 'YAR001-0004', 'LIBOTA SUPER', '485754436008499F', '2022-04-04', 'abed.kammoun@raygroupenergy.com', '+243825333303', '4887 Avenue des Coteaux Immeuble COFIKI,Gombe,Kinshasa', '2026-07-22', -26, 'Active', 'Welcome calls', 53, 'version 1.xls', '2026-06-26 16:56:49', '2026-06-26 15:56:49', '2026-06-26 15:56:49'),
(6, 'HAA001', '', 'HANIF ADAT', 'HAA001-0003', 'LIBOTA SUPER', '485754436009619F', '2022-02-24', 'adar.hanif@gmail.com', '+243817863333', 'The Peace Building,Gombe,Kalemie', '2024-03-18', 830, 'Active', 'Welcome calls', 54, 'version 1.xls', '2026-06-26 16:56:49', '2026-06-26 15:56:49', '2026-06-26 15:56:49'),
(7, 'IPR001', '', 'IPED RESIDENCE', 'IPR001-0004', 'LIBOTA SUPER', '48575443953693A0', '2022-03-18', 'adoumtarN@africa-union.org', '+243853102080', '7, Konda Konda Q/GB C/Ngaliema,Ngaliema,Kinshasa', '2026-10-22', -118, 'Active', 'Welcome calls', 55, 'version 1.xls', '2026-06-26 16:56:50', '2026-06-26 15:56:50', '2026-06-26 15:56:50'),
(8, 'GNF001', '', 'Grace Ndinga Florence (IMEX Africa)', 'GNF001-0004', 'LIBOTA EXTRA', '4857544395372EA0', '2022-03-16', 'info@imex.africa', '+243816712771', 'N°27319, Avenue du Rail, Q/Basoko,C/Ngaliema,', '2023-04-14', 1169, 'Active', 'Welcome calls', 56, 'version 1.xls', '2026-06-26 16:56:50', '2026-06-26 15:56:50', '2026-06-26 15:56:50'),
(9, 'AGN001', '', 'Agnes Ngoya', 'AGN001-0008', 'LIBOTA FLEX', '48575443BCB9FF9F', '2024-04-19', 'abestal@yahoo.fr', '+243815022132', 'N°72, Avenue des Cliniques,C/ Gombe,', '2024-05-11', 776, 'Active', 'Welcome calls', 57, 'version 1.xls', '2026-06-26 16:56:50', '2026-06-26 15:56:50', '2026-06-26 15:56:50'),
(10, 'ACI001', '', 'Acoco Internationale', 'ACI001-0003', 'LITPRO START', '48575443BCB9139F', '2022-02-15', 'acocordc@gmail.com', '+243844734242', 'Croisement Justice et Kisangani,C/Gombe,', '2023-08-04', 1057, 'Active', 'Welcome calls', 58, 'version 1.xls', '2026-06-26 16:56:50', '2026-06-26 15:56:50', '2026-06-26 15:56:50'),
(11, 'LEM001', '', 'Lea Malehora', 'LEM001-0003', 'LIBOTA ESSENTIEL', '48575443BCB9BF9F', '2022-02-22', 'malehoramonnier@gmail.com', '+243814923134', '11 Setrema Basoko,Ngaliema,Kinshasa', '2022-12-24', 1280, 'Active', 'Welcome calls', 59, 'version 1.xls', '2026-06-26 16:56:51', '2026-06-26 15:56:51', '2026-06-26 15:56:51'),
(12, 'HET002', '', 'Helene Tudiundile', 'HET002-0003', 'LIBOTA ESSENTIEL', '48575443BCB9299F', '2022-02-22', 'gladis.center.gb@gmail.com', '+243813429163', '9C, Avenue Massaba Q/Basoko,Ngaliema,Kinshasa', NULL, 0, 'Active', 'Welcome calls', 60, 'version 1.xls', '2026-06-26 16:56:51', '2026-06-26 15:56:51', '2026-06-26 15:56:51'),
(13, 'KAK001', '', 'Kaseka Kayemba', 'KAK001-0008', 'LIBOTA FLEX', '48575443952704A0', '2023-09-28', 'mulandkay@gmail.com', '+243819077545', '2, Aru Basoko,Ngaliema,Kinshasa', '2024-08-11', 684, 'Active', 'Welcome calls', 61, 'version 1.xls', '2026-06-26 16:56:51', '2026-06-26 15:56:51', '2026-06-26 15:56:51'),
(14, 'MPP001', '', 'Mr Philip Philip', 'MPP001-0003', 'LIBOTA SUPER', '48575443BCB7819F', '2022-02-24', 'modemconstruction.cd@gmail.com', '+243822987259', '9, Avenue Kalemie,Gombe,Kinshasa', '2022-09-09', 1386, 'Active', 'Welcome calls', 62, 'version 1.xls', '2026-06-26 16:56:51', '2026-06-26 15:56:51', '2026-06-26 15:56:51'),
(15, 'FAM001', '', 'Fabrice Mbangu', 'FAM001-0006', 'LIBOTA SUPER', '48575443BCB8259F', '2022-06-07', 'fabricembangu@gmail.com', '+243827291969', '10, Mawazo Basoko,Ngaliema,Kinshasa', '2023-02-06', 1236, 'Active', 'Welcome calls', 63, 'version 1.xls', '2026-06-26 16:56:52', '2026-06-26 15:56:52', '2026-06-26 15:56:52'),
(16, 'STM001', '', 'Stephie Mundu', 'STM001-0004', 'LIBOTA SUPER', '48575443BCB9469F', '2022-05-24', 'atosha27welle@gmail.com', '+24399915822', 'N°48, Avenue Kalume Q/GB,C/Ngaliema,', '2022-07-23', 1434, 'Active', 'Welcome calls', 64, 'version 1.xls', '2026-06-26 16:56:52', '2026-06-26 15:56:52', '2026-06-26 15:56:52');

-- --------------------------------------------------------

--
-- Structure de la table `customer_history`
--

CREATE TABLE `customer_history` (
  `id` int(11) NOT NULL,
  `customer_id` varchar(100) NOT NULL,
  `work_item_id` int(11) DEFAULT NULL,
  `report_id` int(11) DEFAULT NULL,
  `source` varchar(50) NOT NULL,
  `payload_json` longtext DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `created_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `customer_history`
--

INSERT INTO `customer_history` (`id`, `customer_id`, `work_item_id`, `report_id`, `source`, `payload_json`, `created_by`, `created_at`) VALUES
(1, 'AAO001', 49, NULL, 'work_item_import', '{\"customer_id\":\"AAO001\",\"customer_key\":\"\",\"customer_name\":\"ACCEL ACADEMIES OF CONGO\",\"service_id\":\"AAO001-0004\",\"gpon_plan\":\"LITPRO PREMIUM\",\"ont_serial_number\":\"485754436009419F\",\"start_date\":\"2022-02-22\",\"email_address\":\"constantkabey@accelcongo.org\",\"contact_number\":\"+243977039876\",\"customer_address\":\"106, Boulevard du 30 Juin,Gombe,Kinshasa\",\"last_top_up_expiry\":null,\"days_since_last_top_up\":0,\"customer_status\":\"Suspended\",\"campaign\":\"Welcome calls\",\"latest_work_item_id\":49,\"source_file\":\"version 1.xls\",\"last_loaded_at\":\"2026-06-26 16:56:48\"}', 1, '2026-06-26 15:56:48'),
(2, 'SES001', 50, NULL, 'work_item_import', '{\"customer_id\":\"SES001\",\"customer_key\":\"\",\"customer_name\":\"SESCO SARL\",\"service_id\":\"SES001-0050\",\"gpon_plan\":\"LITPRO START\",\"ont_serial_number\":\"4857544360074B9F\",\"start_date\":\"2025-12-17\",\"email_address\":\"sesco.sprl@gmail.com\",\"contact_number\":\"+243823665450\",\"customer_address\":\"Av Roi Baudoin,Gombe,Kinshasa\",\"last_top_up_expiry\":\"2026-07-25\",\"days_since_last_top_up\":-29,\"customer_status\":\"Active\",\"campaign\":\"Welcome calls\",\"latest_work_item_id\":50,\"source_file\":\"version 1.xls\",\"last_loaded_at\":\"2026-06-26 16:56:48\"}', 1, '2026-06-26 15:56:48'),
(3, 'DEF001', 51, NULL, 'work_item_import', '{\"customer_id\":\"DEF001\",\"customer_key\":\"\",\"customer_name\":\"Desiré Fuka\",\"service_id\":\"DEF001-0006\",\"gpon_plan\":\"LIBOTA SUPER\",\"ont_serial_number\":\"485754436009529F\",\"start_date\":\"2022-08-02\",\"email_address\":\"dezyfuka27@gmail.com\",\"contact_number\":\"+243823150029\",\"customer_address\":\"60 A, Justice,Gombe,Kinshasa\",\"last_top_up_expiry\":\"2022-11-18\",\"days_since_last_top_up\":1316,\"customer_status\":\"Active\",\"campaign\":\"Welcome calls\",\"latest_work_item_id\":51,\"source_file\":\"version 1.xls\",\"last_loaded_at\":\"2026-06-26 16:56:49\"}', 1, '2026-06-26 15:56:49'),
(4, 'MOA001', 52, NULL, 'work_item_import', '{\"customer_id\":\"MOA001\",\"customer_key\":\"\",\"customer_name\":\"Mohamed Abuelezz\",\"service_id\":\"MOA001-0004\",\"gpon_plan\":\"LIBOTA SUPER\",\"ont_serial_number\":\"485754436006D79F\",\"start_date\":\"2022-03-14\",\"email_address\":\"mohamed.abuelezz@mitt.com\",\"contact_number\":\"+243892645479\",\"customer_address\":\"Immeuble Jeffrey Travel 4eme Niveau APP 24,Gombe,Kinshasa\",\"last_top_up_expiry\":\"2025-03-26\",\"days_since_last_top_up\":457,\"customer_status\":\"Active\",\"campaign\":\"Welcome calls\",\"latest_work_item_id\":52,\"source_file\":\"version 1.xls\",\"last_loaded_at\":\"2026-06-26 16:56:49\"}', 1, '2026-06-26 15:56:49'),
(5, 'YAR001', 53, NULL, 'work_item_import', '{\"customer_id\":\"YAR001\",\"customer_key\":\"\",\"customer_name\":\"Yaghi Roland\",\"service_id\":\"YAR001-0004\",\"gpon_plan\":\"LIBOTA SUPER\",\"ont_serial_number\":\"485754436008499F\",\"start_date\":\"2022-04-04\",\"email_address\":\"abed.kammoun@raygroupenergy.com\",\"contact_number\":\"+243825333303\",\"customer_address\":\"4887 Avenue des Coteaux Immeuble COFIKI,Gombe,Kinshasa\",\"last_top_up_expiry\":\"2026-07-22\",\"days_since_last_top_up\":-26,\"customer_status\":\"Active\",\"campaign\":\"Welcome calls\",\"latest_work_item_id\":53,\"source_file\":\"version 1.xls\",\"last_loaded_at\":\"2026-06-26 16:56:49\"}', 1, '2026-06-26 15:56:49'),
(6, 'HAA001', 54, NULL, 'work_item_import', '{\"customer_id\":\"HAA001\",\"customer_key\":\"\",\"customer_name\":\"HANIF ADAT\",\"service_id\":\"HAA001-0003\",\"gpon_plan\":\"LIBOTA SUPER\",\"ont_serial_number\":\"485754436009619F\",\"start_date\":\"2022-02-24\",\"email_address\":\"adar.hanif@gmail.com\",\"contact_number\":\"+243817863333\",\"customer_address\":\"The Peace Building,Gombe,Kalemie\",\"last_top_up_expiry\":\"2024-03-18\",\"days_since_last_top_up\":830,\"customer_status\":\"Active\",\"campaign\":\"Welcome calls\",\"latest_work_item_id\":54,\"source_file\":\"version 1.xls\",\"last_loaded_at\":\"2026-06-26 16:56:49\"}', 1, '2026-06-26 15:56:50'),
(7, 'IPR001', 55, NULL, 'work_item_import', '{\"customer_id\":\"IPR001\",\"customer_key\":\"\",\"customer_name\":\"IPED RESIDENCE\",\"service_id\":\"IPR001-0004\",\"gpon_plan\":\"LIBOTA SUPER\",\"ont_serial_number\":\"48575443953693A0\",\"start_date\":\"2022-03-18\",\"email_address\":\"adoumtarN@africa-union.org\",\"contact_number\":\"+243853102080\",\"customer_address\":\"7, Konda Konda Q/GB C/Ngaliema,Ngaliema,Kinshasa\",\"last_top_up_expiry\":\"2026-10-22\",\"days_since_last_top_up\":-118,\"customer_status\":\"Active\",\"campaign\":\"Welcome calls\",\"latest_work_item_id\":55,\"source_file\":\"version 1.xls\",\"last_loaded_at\":\"2026-06-26 16:56:50\"}', 1, '2026-06-26 15:56:50'),
(8, 'GNF001', 56, NULL, 'work_item_import', '{\"customer_id\":\"GNF001\",\"customer_key\":\"\",\"customer_name\":\"Grace Ndinga Florence (IMEX Africa)\",\"service_id\":\"GNF001-0004\",\"gpon_plan\":\"LIBOTA EXTRA\",\"ont_serial_number\":\"4857544395372EA0\",\"start_date\":\"2022-03-16\",\"email_address\":\"info@imex.africa\",\"contact_number\":\"+243816712771\",\"customer_address\":\"N°27319, Avenue du Rail, Q/Basoko,C/Ngaliema,\",\"last_top_up_expiry\":\"2023-04-14\",\"days_since_last_top_up\":1169,\"customer_status\":\"Active\",\"campaign\":\"Welcome calls\",\"latest_work_item_id\":56,\"source_file\":\"version 1.xls\",\"last_loaded_at\":\"2026-06-26 16:56:50\"}', 1, '2026-06-26 15:56:50'),
(9, 'AGN001', 57, NULL, 'work_item_import', '{\"customer_id\":\"AGN001\",\"customer_key\":\"\",\"customer_name\":\"Agnes Ngoya\",\"service_id\":\"AGN001-0008\",\"gpon_plan\":\"LIBOTA FLEX\",\"ont_serial_number\":\"48575443BCB9FF9F\",\"start_date\":\"2024-04-19\",\"email_address\":\"abestal@yahoo.fr\",\"contact_number\":\"+243815022132\",\"customer_address\":\"N°72, Avenue des Cliniques,C/ Gombe,\",\"last_top_up_expiry\":\"2024-05-11\",\"days_since_last_top_up\":776,\"customer_status\":\"Active\",\"campaign\":\"Welcome calls\",\"latest_work_item_id\":57,\"source_file\":\"version 1.xls\",\"last_loaded_at\":\"2026-06-26 16:56:50\"}', 1, '2026-06-26 15:56:50'),
(10, 'ACI001', 58, NULL, 'work_item_import', '{\"customer_id\":\"ACI001\",\"customer_key\":\"\",\"customer_name\":\"Acoco Internationale\",\"service_id\":\"ACI001-0003\",\"gpon_plan\":\"LITPRO START\",\"ont_serial_number\":\"48575443BCB9139F\",\"start_date\":\"2022-02-15\",\"email_address\":\"acocordc@gmail.com\",\"contact_number\":\"+243844734242\",\"customer_address\":\"Croisement Justice et Kisangani,C/Gombe,\",\"last_top_up_expiry\":\"2023-08-04\",\"days_since_last_top_up\":1057,\"customer_status\":\"Active\",\"campaign\":\"Welcome calls\",\"latest_work_item_id\":58,\"source_file\":\"version 1.xls\",\"last_loaded_at\":\"2026-06-26 16:56:50\"}', 1, '2026-06-26 15:56:50'),
(11, 'LEM001', 59, NULL, 'work_item_import', '{\"customer_id\":\"LEM001\",\"customer_key\":\"\",\"customer_name\":\"Lea Malehora\",\"service_id\":\"LEM001-0003\",\"gpon_plan\":\"LIBOTA ESSENTIEL\",\"ont_serial_number\":\"48575443BCB9BF9F\",\"start_date\":\"2022-02-22\",\"email_address\":\"malehoramonnier@gmail.com\",\"contact_number\":\"+243814923134\",\"customer_address\":\"11 Setrema Basoko,Ngaliema,Kinshasa\",\"last_top_up_expiry\":\"2022-12-24\",\"days_since_last_top_up\":1280,\"customer_status\":\"Active\",\"campaign\":\"Welcome calls\",\"latest_work_item_id\":59,\"source_file\":\"version 1.xls\",\"last_loaded_at\":\"2026-06-26 16:56:51\"}', 1, '2026-06-26 15:56:51'),
(12, 'HET002', 60, NULL, 'work_item_import', '{\"customer_id\":\"HET002\",\"customer_key\":\"\",\"customer_name\":\"Helene Tudiundile\",\"service_id\":\"HET002-0003\",\"gpon_plan\":\"LIBOTA ESSENTIEL\",\"ont_serial_number\":\"48575443BCB9299F\",\"start_date\":\"2022-02-22\",\"email_address\":\"gladis.center.gb@gmail.com\",\"contact_number\":\"+243813429163\",\"customer_address\":\"9C, Avenue Massaba Q/Basoko,Ngaliema,Kinshasa\",\"last_top_up_expiry\":null,\"days_since_last_top_up\":0,\"customer_status\":\"Active\",\"campaign\":\"Welcome calls\",\"latest_work_item_id\":60,\"source_file\":\"version 1.xls\",\"last_loaded_at\":\"2026-06-26 16:56:51\"}', 1, '2026-06-26 15:56:51'),
(13, 'KAK001', 61, NULL, 'work_item_import', '{\"customer_id\":\"KAK001\",\"customer_key\":\"\",\"customer_name\":\"Kaseka Kayemba\",\"service_id\":\"KAK001-0008\",\"gpon_plan\":\"LIBOTA FLEX\",\"ont_serial_number\":\"48575443952704A0\",\"start_date\":\"2023-09-28\",\"email_address\":\"mulandkay@gmail.com\",\"contact_number\":\"+243819077545\",\"customer_address\":\"2, Aru Basoko,Ngaliema,Kinshasa\",\"last_top_up_expiry\":\"2024-08-11\",\"days_since_last_top_up\":684,\"customer_status\":\"Active\",\"campaign\":\"Welcome calls\",\"latest_work_item_id\":61,\"source_file\":\"version 1.xls\",\"last_loaded_at\":\"2026-06-26 16:56:51\"}', 1, '2026-06-26 15:56:51'),
(14, 'MPP001', 62, NULL, 'work_item_import', '{\"customer_id\":\"MPP001\",\"customer_key\":\"\",\"customer_name\":\"Mr Philip Philip\",\"service_id\":\"MPP001-0003\",\"gpon_plan\":\"LIBOTA SUPER\",\"ont_serial_number\":\"48575443BCB7819F\",\"start_date\":\"2022-02-24\",\"email_address\":\"modemconstruction.cd@gmail.com\",\"contact_number\":\"+243822987259\",\"customer_address\":\"9, Avenue Kalemie,Gombe,Kinshasa\",\"last_top_up_expiry\":\"2022-09-09\",\"days_since_last_top_up\":1386,\"customer_status\":\"Active\",\"campaign\":\"Welcome calls\",\"latest_work_item_id\":62,\"source_file\":\"version 1.xls\",\"last_loaded_at\":\"2026-06-26 16:56:51\"}', 1, '2026-06-26 15:56:51'),
(15, 'FAM001', 63, NULL, 'work_item_import', '{\"customer_id\":\"FAM001\",\"customer_key\":\"\",\"customer_name\":\"Fabrice Mbangu\",\"service_id\":\"FAM001-0006\",\"gpon_plan\":\"LIBOTA SUPER\",\"ont_serial_number\":\"48575443BCB8259F\",\"start_date\":\"2022-06-07\",\"email_address\":\"fabricembangu@gmail.com\",\"contact_number\":\"+243827291969\",\"customer_address\":\"10, Mawazo Basoko,Ngaliema,Kinshasa\",\"last_top_up_expiry\":\"2023-02-06\",\"days_since_last_top_up\":1236,\"customer_status\":\"Active\",\"campaign\":\"Welcome calls\",\"latest_work_item_id\":63,\"source_file\":\"version 1.xls\",\"last_loaded_at\":\"2026-06-26 16:56:52\"}', 1, '2026-06-26 15:56:52'),
(16, 'STM001', 64, NULL, 'work_item_import', '{\"customer_id\":\"STM001\",\"customer_key\":\"\",\"customer_name\":\"Stephie Mundu\",\"service_id\":\"STM001-0004\",\"gpon_plan\":\"LIBOTA SUPER\",\"ont_serial_number\":\"48575443BCB9469F\",\"start_date\":\"2022-05-24\",\"email_address\":\"atosha27welle@gmail.com\",\"contact_number\":\"+24399915822\",\"customer_address\":\"N°48, Avenue Kalume Q/GB,C/Ngaliema,\",\"last_top_up_expiry\":\"2022-07-23\",\"days_since_last_top_up\":1434,\"customer_status\":\"Active\",\"campaign\":\"Welcome calls\",\"latest_work_item_id\":64,\"source_file\":\"version 1.xls\",\"last_loaded_at\":\"2026-06-26 16:56:52\"}', 1, '2026-06-26 15:56:52');

-- --------------------------------------------------------

--
-- Structure de la table `lookups`
--

CREATE TABLE `lookups` (
  `id` int(11) NOT NULL,
  `type` varchar(50) NOT NULL,
  `value` varchar(255) NOT NULL,
  `label` varchar(255) NOT NULL,
  `parent_value` varchar(255) DEFAULT NULL,
  `created_at` datetime NOT NULL,
  `updated_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `lookups`
--

INSERT INTO `lookups` (`id`, `type`, `value`, `label`, `parent_value`, `created_at`, `updated_at`) VALUES
(1, 'call_status', 'SUCCESFUL', 'SUCCESFUL', NULL, '2026-03-30 15:44:47', '2026-03-30 15:44:47'),
(2, 'call_status', 'PARTIAL COMPLETED', 'PARTIAL COMPLETED', NULL, '2026-03-30 15:44:47', '2026-03-30 15:44:47'),
(3, 'call_status', 'NO ANSWER', 'NO ANSWER', NULL, '2026-03-30 15:44:47', '2026-03-30 15:44:47'),
(4, 'call_status', 'BUSY', 'BUSY', NULL, '2026-03-30 15:44:47', '2026-03-30 15:44:47'),
(5, 'call_status', 'OFF', 'OFF', NULL, '2026-03-30 15:44:47', '2026-03-30 15:44:47'),
(6, 'call_status', 'UNVAILABLE', 'UNVAILABLE', NULL, '2026-03-30 15:44:47', '2026-03-30 15:44:47'),
(7, 'call_status', 'INACTIVE', 'INACTIVE', NULL, '2026-03-30 15:44:47', '2026-03-30 15:44:47'),
(8, 'call_status', 'WRONG NUMBER', 'WRONG NUMBER', NULL, '2026-03-30 15:44:47', '2026-03-30 15:44:47'),
(9, 'reason_category', 'BILLING', 'BILLING', NULL, '2026-03-30 15:44:47', '2026-03-30 15:44:47'),
(10, 'reason_category', 'NOC', 'NOC', NULL, '2026-03-30 15:44:47', '2026-03-30 15:44:47'),
(11, 'reason_category', 'SALES', 'SALES', NULL, '2026-03-30 15:44:47', '2026-03-30 15:44:47'),
(12, 'reason_category', 'CX', 'CX', NULL, '2026-03-30 15:44:47', '2026-03-30 15:44:47'),
(13, 'reason_category', 'PROCESS', 'PROCESS', NULL, '2026-03-30 15:44:47', '2026-03-30 15:44:47'),
(14, 'reason_category', 'EXPERIENCE', 'EXPERIENCE', NULL, '2026-03-30 15:44:47', '2026-03-30 15:44:47'),
(15, 'reason_category', 'CUSTOMERS', 'CUSTOMERS', NULL, '2026-03-30 15:44:47', '2026-03-30 15:44:47'),
(16, 'reason_category', 'PROJECT', 'PROJECT', NULL, '2026-03-30 15:44:47', '2026-03-30 15:44:47'),
(17, 'reason_category', 'MARKETING', 'MARKETING', NULL, '2026-03-30 15:44:47', '2026-03-30 15:44:47'),
(18, 'reason_category', 'OTHER', 'OTHER', NULL, '2026-03-30 15:44:47', '2026-03-30 15:44:47'),
(19, 'reason_type', 'CUSTOMER NEED PROFORMA', 'CUSTOMER NEED PROFORMA', 'BILLING', '2026-03-30 15:44:48', '2026-03-30 15:44:48'),
(20, 'reason_type', 'MPESA : TOP UP DELAY', 'MPESA : TOP UP DELAY', 'BILLING', '2026-03-30 15:44:48', '2026-03-30 15:44:48'),
(21, 'reason_type', 'TOP UP DELAY AFTER CASH PAYMENT', 'TOP UP DELAY AFTER CASH PAYMENT', 'BILLING', '2026-03-30 15:44:48', '2026-03-30 15:44:48'),
(22, 'reason_type', 'MPESA : TOP UP NOT YET DONE', 'MPESA : TOP UP NOT YET DONE', 'BILLING', '2026-03-30 15:44:48', '2026-03-30 15:44:48'),
(23, 'reason_type', 'REGULAR TOP UP DELAY', 'REGULAR TOP UP DELAY', 'BILLING', '2026-03-30 15:44:48', '2026-03-30 15:44:48'),
(24, 'reason_type', 'RENEWS THE WRONG ONT', 'RENEWS THE WRONG ONT', 'BILLING', '2026-03-30 15:44:48', '2026-03-30 15:44:48'),
(25, 'reason_type', 'TOP UP NOT YET DONE', 'TOP UP NOT YET DONE', 'BILLING', '2026-03-30 15:44:48', '2026-03-30 15:44:48'),
(26, 'reason_type', 'LATER ACTIVATION', 'LATER ACTIVATION', 'BILLING', '2026-03-30 15:44:48', '2026-03-30 15:44:48'),
(27, 'reason_type', 'ACTIVATION NOT DONE YET', 'ACTIVATION NOT DONE YET', 'BILLING', '2026-03-30 15:44:48', '2026-03-30 15:44:48'),
(28, 'reason_type', 'ADVANCE PAYMENT NOT DONE', 'ADVANCE PAYMENT NOT DONE', 'BILLING', '2026-03-30 15:44:48', '2026-03-30 15:44:48'),
(29, 'reason_type', 'THE END CONNEXION BEFORE DELAI', 'THE END CONNEXION BEFORE DELAI', 'BILLING', '2026-03-30 15:44:48', '2026-03-30 15:44:48'),
(30, 'reason_type', 'NEDDS RESTITUTION OF DAYS NOT USE', 'NEDDS RESTITUTION OF DAYS NOT USE', 'BILLING', '2026-03-30 15:44:48', '2026-03-30 15:44:48'),
(31, 'reason_type', 'TOP UP AFTER BANK PAYEMENT', 'TOP UP AFTER BANK PAYEMENT', 'BILLING', '2026-03-30 15:44:48', '2026-03-30 15:44:48'),
(32, 'reason_type', 'CASH PAIEMENT IS TOO LONG', 'CASH PAIEMENT IS TOO LONG', 'BILLING', '2026-03-30 15:44:48', '2026-03-30 15:44:48'),
(33, 'reason_type', 'STILL USING THE REFUNDED DAYS', 'STILL USING THE REFUNDED DAYS', 'BILLING', '2026-03-30 15:44:48', '2026-03-30 15:44:48'),
(34, 'reason_type', 'DOUBLE PAIEMENT MAXI CASH', 'DOUBLE PAIEMENT MAXI CASH', 'BILLING', '2026-03-30 15:44:48', '2026-03-30 15:44:48'),
(35, 'reason_type', 'RENEWS THE WRONG ONT BY MPSA', 'RENEWS THE WRONG ONT BY MPSA', 'BILLING', '2026-03-30 15:44:48', '2026-03-30 15:44:48'),
(36, 'reason_type', 'NETWORK INSTABILITY FOR SEVERE WEATHER', 'NETWORK INSTABILITY FOR SEVERE WEATHER', 'BILLING', '2026-03-30 15:44:48', '2026-03-30 15:44:48'),
(37, 'reason_type', 'MOBILE MONEY IS DIFFICULT FOR CUSTOMER', 'MOBILE MONEY IS DIFFICULT FOR CUSTOMER', 'BILLING', '2026-03-30 15:44:48', '2026-03-30 15:44:48'),
(38, 'reason_type', 'FALL MOBILE MONEY PAIEMENT', 'FALL MOBILE MONEY PAIEMENT', 'BILLING', '2026-03-30 15:44:48', '2026-03-30 15:44:48'),
(39, 'reason_type', 'PAIEMENT MAXI CASH FAILED', 'PAIEMENT MAXI CASH FAILED', 'BILLING', '2026-03-30 15:44:48', '2026-03-30 15:44:48'),
(40, 'reason_type', 'NOT USE VOUTCHER', 'NOT USE VOUTCHER', 'BILLING', '2026-03-30 15:44:48', '2026-03-30 15:44:48'),
(41, 'reason_type', 'LOS NOT FIXED', 'LOS NOT FIXED', 'NOC', '2026-03-30 15:44:48', '2026-03-30 15:44:48'),
(42, 'reason_type', 'SLA TOO LONG TO FIX ISSUE', 'SLA TOO LONG TO FIX ISSUE', 'NOC', '2026-03-30 15:44:48', '2026-03-30 15:44:48'),
(43, 'reason_type', 'NETWORK INSTABILLITY', 'NETWORK INSTABILLITY', 'NOC', '2026-03-30 15:44:48', '2026-03-30 15:44:48'),
(44, 'reason_type', 'SPEED ISSUE', 'SPEED ISSUE', 'NOC', '2026-03-30 15:44:48', '2026-03-30 15:44:48'),
(45, 'reason_type', 'REGULAR LOS', 'REGULAR LOS', 'NOC', '2026-03-30 15:44:48', '2026-03-30 15:44:48'),
(46, 'reason_type', 'ONT FAULTY', 'ONT FAULTY', 'NOC', '2026-03-30 15:44:48', '2026-03-30 15:44:48'),
(47, 'reason_type', 'REGULAR LIT INCIDENT', 'REGULAR LIT INCIDENT', 'NOC', '2026-03-30 15:44:48', '2026-03-30 15:44:48'),
(48, 'reason_type', 'NOT ABLE TO USE IPTV OR OTHERS APPS', 'NOT ABLE TO USE IPTV OR OTHERS APPS', 'NOC', '2026-03-30 15:44:48', '2026-03-30 15:44:48'),
(49, 'reason_type', 'LOOSE OF CONFIGURATION', 'LOOSE OF CONFIGURATION', 'NOC', '2026-03-30 15:44:48', '2026-03-30 15:44:48'),
(50, 'reason_type', 'NEVER USE INTERNET', 'NEVER USE INTERNET', 'NOC', '2026-03-30 15:44:48', '2026-03-30 15:44:48'),
(51, 'reason_type', 'LOSE CONNEXION', 'LOSE CONNEXION', 'NOC', '2026-03-30 15:44:48', '2026-03-30 15:44:48'),
(52, 'reason_type', 'INTERNET IS BAD', 'INTERNET IS BAD', 'NOC', '2026-03-30 15:44:48', '2026-03-30 15:44:48'),
(53, 'reason_type', 'LATENCE', 'LATENCE', 'NOC', '2026-03-30 15:44:48', '2026-03-30 15:44:48'),
(54, 'reason_type', 'HALF USE INTERNET', 'HALF USE INTERNET', 'NOC', '2026-03-30 15:44:48', '2026-03-30 15:44:48'),
(55, 'reason_type', 'NO CONNEXION', 'NO CONNEXION', 'NOC', '2026-03-30 15:44:48', '2026-03-30 15:44:48'),
(56, 'reason_type', 'SPEDD ISSUE FOR GAMING', 'SPEDD ISSUE FOR GAMING', 'NOC', '2026-03-30 15:44:48', '2026-03-30 15:44:48'),
(57, 'reason_type', 'CAN\'T USE WIFI WITH THIR PHONE', 'CAN\'T USE WIFI WITH THIR PHONE', 'NOC', '2026-03-30 15:44:48', '2026-03-30 15:44:48'),
(58, 'reason_type', 'INTERNET PHONE NOT WORKS', 'INTERNET PHONE NOT WORKS', 'NOC', '2026-03-30 15:44:48', '2026-03-30 15:44:48'),
(59, 'reason_type', 'ISSUE NOT FIXED DIXIT CUSTOMER', 'ISSUE NOT FIXED DIXIT CUSTOMER', 'NOC', '2026-03-30 15:44:48', '2026-03-30 15:44:48'),
(60, 'reason_type', 'NOT ABLE TO USE WESTERN UNION', 'NOT ABLE TO USE WESTERN UNION', 'NOC', '2026-03-30 15:44:48', '2026-03-30 15:44:48'),
(61, 'reason_type', 'BAD SUBSCRIPTION EXPERIENCE', 'BAD SUBSCRIPTION EXPERIENCE', 'SALES', '2026-03-30 15:44:48', '2026-03-30 15:44:48'),
(62, 'reason_type', 'RELOCATION ON COVERAGE AREA', 'RELOCATION ON COVERAGE AREA', 'SALES', '2026-03-30 15:44:48', '2026-03-30 15:44:48'),
(63, 'reason_type', 'BUILDIND OWNER PERMISSIONS MATTERS', 'BUILDIND OWNER PERMISSIONS MATTERS', 'SALES', '2026-03-30 15:44:48', '2026-03-30 15:44:48'),
(64, 'reason_type', 'SALES AREA OUT COVER', 'SALES AREA OUT COVER', 'SALES', '2026-03-30 15:44:48', '2026-03-30 15:44:48'),
(65, 'reason_type', 'LIMITED RENEWAL INFORMATION', 'LIMITED RENEWAL INFORMATION', 'CX', '2026-03-30 15:44:48', '2026-03-30 15:44:48'),
(66, 'reason_type', 'LIMITED LIQUID CHANNEL INFORMATION', 'LIMITED LIQUID CHANNEL INFORMATION', 'CX', '2026-03-30 15:44:48', '2026-03-30 15:44:48'),
(67, 'reason_type', 'NOT PICKING UP THE PHONE', 'NOT PICKING UP THE PHONE', 'CX', '2026-03-30 15:44:48', '2026-03-30 15:44:48'),
(68, 'reason_type', 'POOR CALL SERVICE', 'POOR CALL SERVICE', 'CX', '2026-03-30 15:44:48', '2026-03-30 15:44:48'),
(69, 'reason_type', 'NO RESPONSE ON EMAIL', 'NO RESPONSE ON EMAIL', 'CX', '2026-03-30 15:44:48', '2026-03-30 15:44:48'),
(70, 'reason_type', 'RELOCATION ON COVERAGE AREA', 'RELOCATION ON COVERAGE AREA', 'CX', '2026-03-30 15:44:48', '2026-03-30 15:44:48'),
(71, 'reason_type', 'SUSCRIPTION EXPIRY DATE UNKNOWN', 'SUSCRIPTION EXPIRY DATE UNKNOWN', 'CX', '2026-03-30 15:44:48', '2026-03-30 15:44:48'),
(72, 'reason_type', 'LIQUID TAKE THE TIME FOR RELOCATION', 'LIQUID TAKE THE TIME FOR RELOCATION', 'CX', '2026-03-30 15:44:48', '2026-03-30 15:44:48'),
(73, 'reason_type', 'QUALITY OF CALL IS BAD HE CAN\'T EAR US', 'QUALITY OF CALL IS BAD HE CAN\'T EAR US', 'CX', '2026-03-30 15:44:48', '2026-03-30 15:44:48'),
(74, 'reason_type', 'BAD EXPERIENCE', 'BAD EXPERIENCE', 'EXPERIENCE', '2026-03-30 15:44:48', '2026-03-30 15:44:48'),
(75, 'reason_type', 'POCKET ISSUE', 'POCKET ISSUE', 'CUSTOMERS', '2026-03-30 15:44:48', '2026-03-30 15:44:48'),
(76, 'reason_type', 'CUSTOMER RELOCATED OUT OF COVERAGE', 'CUSTOMER RELOCATED OUT OF COVERAGE', 'CUSTOMERS', '2026-03-30 15:44:48', '2026-03-30 15:44:48'),
(77, 'reason_type', 'RELOCATION FEES', 'RELOCATION FEES', 'CUSTOMERS', '2026-03-30 15:44:48', '2026-03-30 15:44:48'),
(78, 'reason_type', 'CUSTOMER TRAVELLED', 'CUSTOMER TRAVELLED', 'CUSTOMERS', '2026-03-30 15:44:48', '2026-03-30 15:44:48'),
(79, 'reason_type', 'RENEWAL ON HIS WILL', 'RENEWAL ON HIS WILL', 'CUSTOMERS', '2026-03-30 15:44:48', '2026-03-30 15:44:48'),
(80, 'reason_type', 'TEMPORARY SUBSCRIPTION', 'TEMPORARY SUBSCRIPTION', 'CUSTOMERS', '2026-03-30 15:44:48', '2026-03-30 15:44:48'),
(81, 'reason_type', 'TEMPORARY SUSPENSION', 'TEMPORARY SUSPENSION', 'CUSTOMERS', '2026-03-30 15:44:48', '2026-03-30 15:44:48'),
(82, 'reason_type', 'POWER ISSUE', 'POWER ISSUE', 'CUSTOMERS', '2026-03-30 15:44:48', '2026-03-30 15:44:48'),
(83, 'reason_type', 'BUILDING ACCES DUE TO A DEAL WITH ANOTHER CONTRACTOR', 'BUILDING ACCES DUE TO A DEAL WITH ANOTHER CONTRACTOR', 'CUSTOMERS', '2026-03-30 15:44:48', '2026-03-30 15:44:48'),
(84, 'reason_type', 'RANGE ISSUE', 'RANGE ISSUE', 'CUSTOMERS', '2026-03-30 15:44:48', '2026-03-30 15:44:48'),
(85, 'reason_type', 'TEMP SUSP// RELOCATION', 'TEMP SUSP// RELOCATION', 'CUSTOMERS', '2026-03-30 15:44:48', '2026-03-30 15:44:48'),
(86, 'reason_type', 'FOCAL POINT LEFT THE COMPANY', 'FOCAL POINT LEFT THE COMPANY', 'CUSTOMERS', '2026-03-30 15:44:48', '2026-03-30 15:44:48'),
(87, 'reason_type', 'SHOP IS FAR FROM HIS HOME', 'SHOP IS FAR FROM HIS HOME', 'CUSTOMERS', '2026-03-30 15:44:48', '2026-03-30 15:44:48'),
(88, 'reason_type', 'TEMPORARY SUSP/EMPTY APARTEMENT', 'TEMPORARY SUSP/EMPTY APARTEMENT', 'CUSTOMERS', '2026-03-30 15:44:48', '2026-03-30 15:44:48'),
(89, 'reason_type', 'LOST ONT', 'LOST ONT', 'CUSTOMERS', '2026-03-30 15:44:48', '2026-03-30 15:44:48'),
(90, 'reason_type', 'CUSTOMERS HAVE TWO ACOUNTS AND DECIDE TO USE ONLY ONE', 'CUSTOMERS HAVE TWO ACOUNTS AND DECIDE TO USE ONLY ONE', 'CUSTOMERS', '2026-03-30 15:44:48', '2026-03-30 15:44:48'),
(91, 'reason_type', 'CUSTOMER LEFT DRC', 'CUSTOMER LEFT DRC', 'CUSTOMERS', '2026-03-30 15:44:48', '2026-03-30 15:44:48'),
(92, 'reason_type', 'COMPANY CLOSED', 'COMPANY CLOSED', 'CUSTOMERS', '2026-03-30 15:44:48', '2026-03-30 15:44:48'),
(93, 'reason_type', 'STOP TO USE OUR CONNEXION ISN\'T OUR FAULT', 'STOP TO USE OUR CONNEXION ISN\'T OUR FAULT', 'CUSTOMERS', '2026-03-30 15:44:48', '2026-03-30 15:44:48'),
(94, 'reason_type', 'CUSTOMER CAN\'T USE HER BANK CARD', 'CUSTOMER CAN\'T USE HER BANK CARD', 'CUSTOMERS', '2026-03-30 15:44:48', '2026-03-30 15:44:48'),
(95, 'reason_type', 'TEMP SUSP /FOR HOLIDAY', 'TEMP SUSP /FOR HOLIDAY', 'CUSTOMERS', '2026-03-30 15:44:48', '2026-03-30 15:44:48'),
(96, 'reason_type', 'ENTREPRISE HAS ANOTHER PROVIDER', 'ENTREPRISE HAS ANOTHER PROVIDER', 'CUSTOMERS', '2026-03-30 15:44:48', '2026-03-30 15:44:48'),
(97, 'reason_type', 'APPARTEMENT IN WHICH THE CUSTOMER HAS MOVED IN IS A LIQUID CUSTOMER', 'APPARTEMENT IN WHICH THE CUSTOMER HAS MOVED IN IS A LIQUID CUSTOMER', 'CUSTOMERS', '2026-03-30 15:44:48', '2026-03-30 15:44:48'),
(98, 'reason_type', 'CUSTOMERS GIVE MONEY TO DSA AND DSA LEFT', 'CUSTOMERS GIVE MONEY TO DSA AND DSA LEFT', 'CUSTOMERS', '2026-03-30 15:44:48', '2026-03-30 15:44:48'),
(99, 'reason_type', 'COMPANY CHANGE PROVIDER FOR HIS AGENTS', 'COMPANY CHANGE PROVIDER FOR HIS AGENTS', 'CUSTOMERS', '2026-03-30 15:44:48', '2026-03-30 15:44:48'),
(100, 'reason_type', 'CUSTOMERS HAS ABANDONNED THIS ACCOUNT DUE TO A MOVE', 'CUSTOMERS HAS ABANDONNED THIS ACCOUNT DUE TO A MOVE', 'CUSTOMERS', '2026-03-30 15:44:48', '2026-03-30 15:44:48'),
(101, 'reason_type', 'CUSTOMERS PAID', 'CUSTOMERS PAID', 'CUSTOMERS', '2026-03-30 15:44:48', '2026-03-30 15:44:48'),
(102, 'reason_type', 'THE USER IS MOVED', 'THE USER IS MOVED', 'CUSTOMERS', '2026-03-30 15:44:48', '2026-03-30 15:44:48'),
(103, 'reason_type', 'CUSTOMER DONT KNOW OUR ADRESS', 'CUSTOMER DONT KNOW OUR ADRESS', 'CUSTOMERS', '2026-03-30 15:44:48', '2026-03-30 15:44:48'),
(104, 'reason_type', 'CUSTOMER TOOK A NEW SOUSCRIPTION ON PROMOTION', 'CUSTOMER TOOK A NEW SOUSCRIPTION ON PROMOTION', 'CUSTOMERS', '2026-03-30 15:44:48', '2026-03-30 15:44:48'),
(105, 'reason_type', 'PRICE IS HIGH', 'PRICE IS HIGH', 'CUSTOMERS', '2026-03-30 15:44:48', '2026-03-30 15:44:48'),
(106, 'reason_type', 'TEMP SUSP / USE LIQUID FOR BACK UP', 'TEMP SUSP / USE LIQUID FOR BACK UP', 'CUSTOMERS', '2026-03-30 15:44:48', '2026-03-30 15:44:48'),
(107, 'reason_type', 'CUSTOMER LEFT KINSHASA', 'CUSTOMER LEFT KINSHASA', 'CUSTOMERS', '2026-03-30 15:44:48', '2026-03-30 15:44:48'),
(108, 'reason_type', 'SUBSCRIBED TO EBU', 'SUBSCRIBED TO EBU', 'CUSTOMERS', '2026-03-30 15:44:48', '2026-03-30 15:44:48'),
(109, 'reason_type', 'CUSTOMER TOOK A NEW SOUSCRIPTION,HE LEFT PACKAGE HOME FOR LITPRO', 'CUSTOMER TOOK A NEW SOUSCRIPTION,HE LEFT PACKAGE HOME FOR LITPRO', 'CUSTOMERS', '2026-03-30 15:44:48', '2026-03-30 15:44:48'),
(110, 'reason_type', 'TOOK ORANGE FOR PRICE', 'TOOK ORANGE FOR PRICE', 'CUSTOMERS', '2026-03-30 15:44:48', '2026-03-30 15:44:48'),
(111, 'reason_type', 'CUSTOMER WANT TO CANCEL THIS ACCOUNT', 'CUSTOMER WANT TO CANCEL THIS ACCOUNT', 'CUSTOMERS', '2026-03-30 15:44:48', '2026-03-30 15:44:48'),
(112, 'reason_type', 'CUSTOMER TAKE BIG BLUE', 'CUSTOMER TAKE BIG BLUE', 'CUSTOMERS', '2026-03-30 15:44:48', '2026-03-30 15:44:48'),
(113, 'reason_type', 'CHARGEUR ONT FAULTY', 'CHARGEUR ONT FAULTY', 'CUSTOMERS', '2026-03-30 15:44:48', '2026-03-30 15:44:48'),
(114, 'reason_type', 'CUSTOMER CHANGE ADRESS', 'CUSTOMER CHANGE ADRESS', 'CUSTOMERS', '2026-03-30 15:44:48', '2026-03-30 15:44:48'),
(115, 'reason_type', 'OUR TECHNICIAN TOLD CUSTOMER WE CAN\'T MOOVE THE ONT', 'OUR TECHNICIAN TOLD CUSTOMER WE CAN\'T MOOVE THE ONT', 'CUSTOMERS', '2026-03-30 15:44:48', '2026-03-30 15:44:48'),
(116, 'reason_type', 'TEMP SUSP OF ACTIVITIES', 'TEMP SUSP OF ACTIVITIES', 'CUSTOMERS', '2026-03-30 15:44:48', '2026-03-30 15:44:48'),
(117, 'reason_type', 'IT\'S IMPOSSIBLE TO CHANGE PACKAGE ON LINE', 'IT\'S IMPOSSIBLE TO CHANGE PACKAGE ON LINE', 'CUSTOMERS', '2026-03-30 15:44:48', '2026-03-30 15:44:48'),
(118, 'reason_type', 'CUSTOMER DON\'T WANT TO PAY BY MOBILE MONEY', 'CUSTOMER DON\'T WANT TO PAY BY MOBILE MONEY', 'CUSTOMERS', '2026-03-30 15:44:48', '2026-03-30 15:44:48'),
(119, 'reason_type', 'CUSTOMER WAS INFORM ABOUT RESTITUTION BUT HE DIDN\'T USE CONNEXION', 'CUSTOMER WAS INFORM ABOUT RESTITUTION BUT HE DIDN\'T USE CONNEXION', 'CUSTOMERS', '2026-03-30 15:44:48', '2026-03-30 15:44:48'),
(120, 'reason_type', 'NEW SUBSCRIPTION DUE COVERAGE', 'NEW SUBSCRIPTION DUE COVERAGE', 'CUSTOMERS', '2026-03-30 15:44:48', '2026-03-30 15:44:48'),
(121, 'reason_type', 'CUSTOMER NEDDS LINK FOR MOBILE MONEY', 'CUSTOMER NEDDS LINK FOR MOBILE MONEY', 'CUSTOMERS', '2026-03-30 15:44:48', '2026-03-30 15:44:48'),
(122, 'reason_type', 'CUSTOMER CHANGE PACKAGE', 'CUSTOMER CHANGE PACKAGE', 'CUSTOMERS', '2026-03-30 15:44:48', '2026-03-30 15:44:48'),
(123, 'reason_type', 'CUSTOMER USE LIQUID LIKE BACK UP', 'CUSTOMER USE LIQUID LIKE BACK UP', 'CUSTOMERS', '2026-03-30 15:44:48', '2026-03-30 15:44:48'),
(124, 'reason_type', 'PRESENT ISSUE AT DSA', 'PRESENT ISSUE AT DSA', 'CUSTOMERS', '2026-03-30 15:44:48', '2026-03-30 15:44:48'),
(125, 'reason_type', 'SPEDD ISSUE BY BIG TV', 'SPEDD ISSUE BY BIG TV', 'CUSTOMERS', '2026-03-30 15:44:48', '2026-03-30 15:44:48'),
(126, 'reason_type', 'TEMPORARY SUSPENSION FOR REBUILD HOME', 'TEMPORARY SUSPENSION FOR REBUILD HOME', 'CUSTOMERS', '2026-03-30 15:44:48', '2026-03-30 15:44:48'),
(127, 'reason_type', 'CUSTOMER HAD EBU CONNEXION', 'CUSTOMER HAD EBU CONNEXION', 'CUSTOMERS', '2026-03-30 15:44:48', '2026-03-30 15:44:48'),
(128, 'reason_type', 'CUSTOMER LOST ONT', 'CUSTOMER LOST ONT', 'CUSTOMERS', '2026-03-30 15:44:48', '2026-03-30 15:44:48'),
(129, 'reason_type', 'TEMPORARY SUSPENSION FOR CHILDREN SCHOOL', 'TEMPORARY SUSPENSION FOR CHILDREN SCHOOL', 'CUSTOMERS', '2026-03-30 15:44:48', '2026-03-30 15:44:48'),
(130, 'reason_type', 'BAD INSTALLATION', 'BAD INSTALLATION', 'PROJECT', '2026-03-30 15:44:48', '2026-03-30 15:44:48'),
(131, 'reason_type', 'INSTALLATION NOT DONE YET', 'INSTALLATION NOT DONE YET', 'PROJECT', '2026-03-30 15:44:48', '2026-03-30 15:44:48'),
(132, 'reason_type', 'RELOCATION NOT YET DONE', 'RELOCATION NOT YET DONE', 'PROJECT', '2026-03-30 15:44:48', '2026-03-30 15:44:48'),
(133, 'reason_type', 'SPLITTER FULL', 'SPLITTER FULL', 'PROJECT', '2026-03-30 15:44:48', '2026-03-30 15:44:48'),
(134, 'reason_type', 'REGULAR LOS WHEN THE CONTRACTOR GO INSTALLED ANOTHER CUSTOMER', 'REGULAR LOS WHEN THE CONTRACTOR GO INSTALLED ANOTHER CUSTOMER', 'PROJECT', '2026-03-30 15:44:48', '2026-03-30 15:44:48'),
(135, 'reason_type', 'SLA FOR RELOCATION TOO LONG', 'SLA FOR RELOCATION TOO LONG', 'PROJECT', '2026-03-30 15:44:48', '2026-03-30 15:44:48'),
(136, 'reason_type', 'LATER INSTALLATION FOR BREAK MATERIALS', 'LATER INSTALLATION FOR BREAK MATERIALS', 'PROJECT', '2026-03-30 15:44:48', '2026-03-30 15:44:48'),
(137, 'reason_type', 'LANGUAGE BARRIERE', 'LANGUAGE BARRIERE', 'OTHER', '2026-03-30 15:44:48', '2026-03-30 15:44:48'),
(138, 'reason_type', 'WRONG CUSTOMER', 'WRONG CUSTOMER', 'OTHER', '2026-03-30 15:44:48', '2026-03-30 15:44:48'),
(139, 'reason_type', 'THE PERSON DON\'T WANT TO TALK WTH LIQUID', 'THE PERSON DON\'T WANT TO TALK WTH LIQUID', 'OTHER', '2026-03-30 15:44:48', '2026-03-30 15:44:48'),
(140, 'reason_type', 'THE FOCAL POINT IS ABSENT', 'THE FOCAL POINT IS ABSENT', 'OTHER', '2026-03-30 15:44:48', '2026-03-30 15:44:48'),
(141, 'reason_type', 'CUSTOMER NEED LINK MOBILE PAIEMENT', 'CUSTOMER NEED LINK MOBILE PAIEMENT', 'OTHER', '2026-03-30 15:44:48', '2026-03-30 15:44:48'),
(142, 'reason_type', 'FIBRE ONT FAULTY', 'FIBRE ONT FAULTY', 'OTHER', '2026-03-30 15:44:48', '2026-03-30 15:44:48'),
(143, 'reason_type', 'CUSTOMER RENEWS', 'CUSTOMER RENEWS', 'OTHER', '2026-03-30 15:44:48', '2026-03-30 15:44:48'),
(144, 'reason_type', 'PAYMENT NOT FOUND', 'PAYMENT NOT FOUND', 'OTHER', '2026-03-30 15:44:48', '2026-03-30 15:44:48'),
(145, 'reason_type', 'CUSTOMERS DOESN\'T WANT TO TALK AGAIN WITH LIQUID', 'CUSTOMERS DOESN\'T WANT TO TALK AGAIN WITH LIQUID', 'OTHER', '2026-03-30 15:44:48', '2026-03-30 15:44:48'),
(146, 'reason_type', 'CUSTOMER IS UNAVAILABLE TO TALK NOW', 'CUSTOMER IS UNAVAILABLE TO TALK NOW', 'OTHER', '2026-03-30 15:44:48', '2026-03-30 15:44:48'),
(147, 'campaign', 'Welcome calls', 'Welcome calls', NULL, '2026-04-28 15:28:28', '2026-06-26 13:05:42'),
(148, 'campaign', 'Verification technique', 'Verification technique', NULL, '2026-04-28 15:28:28', '2026-04-28 15:28:28'),
(151, 'channel', 'Phone', 'Phone', NULL, '2026-04-30 09:56:53', '2026-04-30 09:56:53'),
(152, 'area', 'Ngaliema', 'Ngaliema', NULL, '2026-06-26 12:35:52', '2026-06-26 12:35:52'),
(153, 'customer_gender', 'Woman', 'Woman', NULL, '2026-06-26 12:52:30', '2026-06-26 12:52:51'),
(154, 'customer_gender', 'Man', 'Man', NULL, '2026-06-26 12:52:35', '2026-06-26 12:52:45'),
(155, 'area', 'Gombe', 'Gombe', NULL, '2026-06-26 13:09:16', '2026-06-26 13:09:16'),
(156, 'channel', 'A365', 'A365', NULL, '2026-06-26 13:11:00', '2026-06-26 13:11:00'),
(157, 'package', 'LITPRO PREMIUM', 'LITPRO PREMIUM', NULL, '2026-06-26 15:56:48', '2026-06-26 15:56:48'),
(158, 'package', 'LITPRO START', 'LITPRO START', NULL, '2026-06-26 15:56:48', '2026-06-26 15:56:48'),
(159, 'package', 'LIBOTA SUPER', 'LIBOTA SUPER', NULL, '2026-06-26 15:56:48', '2026-06-26 15:56:48'),
(160, 'package', 'LIBOTA EXTRA', 'LIBOTA EXTRA', NULL, '2026-06-26 15:56:50', '2026-06-26 15:56:50'),
(161, 'package', 'LIBOTA FLEX', 'LIBOTA FLEX', NULL, '2026-06-26 15:56:50', '2026-06-26 15:56:50'),
(162, 'package', 'LIBOTA ESSENTIEL', 'LIBOTA ESSENTIEL', NULL, '2026-06-26 15:56:51', '2026-06-26 15:56:51');

-- --------------------------------------------------------

--
-- Structure de la table `reports`
--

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

-- --------------------------------------------------------

--
-- Structure de la table `users`
--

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

--
-- Déchargement des données de la table `users`
--

INSERT INTO `users` (`id`, `full_name`, `email`, `password_hash`, `role`, `is_active`, `first_login_at`, `welcome_email_sent_at`, `deleted_at`, `created_at`, `updated_at`) VALUES
(1, 'Super Utilisateur', 'super@example.com', '$2y$10$C1RPGvlmnJsjNwivFmXQre3WsiHL0wNC9SUA1Y8jnK9qiF.zbd3.u', 'super_user', 1, '2026-03-30 16:38:19', '2026-03-30 16:38:19', NULL, '2026-03-30 15:44:47', '2026-06-26 16:20:16'),
(2, 'Peterson Lemvie', 'peterson.lemvie@Liquid.tech', '$2y$10$RQxFtGyuxwWcrZ0p3xrZiuwmAxIxpVGAzsi.DEIsmCNnt/xo9HmZe', 'admin', 1, '2026-03-30 16:49:32', '2026-03-30 16:49:32', NULL, '2026-03-30 16:46:32', '2026-03-30 16:49:32'),
(3, 'Benedicte Makunda', 'benedicte.makunda@liquid.tech', '$2y$10$PbqzK7p8GkJgvJxjUo7hhOJnKfoAxoxHuqPne3sDQfLqej6LbVL2m', 'agent', 1, '2026-03-31 09:53:57', '2026-03-31 09:53:57', NULL, '2026-03-30 17:03:45', '2026-06-26 16:36:15'),
(4, 'Yvon Djimanda', 'yvon.djimandja@liquid.tech', '$2y$10$BqreMYo3npvlMfZNG3wjqeykdpsK7z5x/BY6MttPDSU4iApE.k4lO', 'agent', 1, NULL, NULL, NULL, '2026-03-30 17:09:35', '2026-03-30 17:09:35'),
(5, 'nyombi', 'nyombi126@gmail.com', '$2y$10$5miP.wC4ZO2eRgCihVGR7ObVII1yveAavDWlWRLvng/duI9lL9PIu', 'admin', 1, '2026-04-28 16:29:22', '2026-04-28 16:29:22', NULL, '2026-04-28 15:30:25', '2026-04-28 16:29:22'),
(6, 'zag kinshasa', 'zagkinshasa@gmail.com', '$2y$10$sfVjhPe4qjIjOBcBz16m5.Wpo.iDYAddRQb4PlJmeFqTJZZhN8Wwe', 'agent', 1, '2026-04-29 10:15:18', '2026-04-29 09:58:48', NULL, '2026-04-29 09:58:43', '2026-04-29 10:15:18');

-- --------------------------------------------------------

--
-- Structure de la table `user_permissions`
--

CREATE TABLE `user_permissions` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `permission_key` varchar(80) NOT NULL,
  `is_allowed` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime NOT NULL,
  `updated_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `user_permissions`
--

INSERT INTO `user_permissions` (`id`, `user_id`, `permission_key`, `is_allowed`, `created_at`, `updated_at`) VALUES
(1, 1, 'view_dashboard', 1, '2026-03-30 15:44:47', '2026-03-30 15:44:47'),
(2, 1, 'view_reports', 1, '2026-03-30 15:44:47', '2026-03-30 15:44:47'),
(3, 1, 'create_reports', 1, '2026-03-30 15:44:47', '2026-03-30 15:44:47'),
(4, 1, 'edit_reports', 1, '2026-03-30 15:44:47', '2026-03-30 15:44:47'),
(5, 1, 'export_reports', 1, '2026-03-30 15:44:47', '2026-03-30 15:44:47'),
(6, 1, 'manage_users', 1, '2026-03-30 15:44:47', '2026-03-30 15:44:47'),
(7, 1, 'import_reports', 1, '2026-03-30 15:44:47', '2026-03-30 15:44:47'),
(8, 1, 'manage_lookups', 1, '2026-03-30 15:44:47', '2026-03-30 15:44:47'),
(9, 2, 'view_dashboard', 1, '2026-03-30 16:46:32', '2026-03-30 16:46:32'),
(10, 2, 'view_reports', 1, '2026-03-30 16:46:32', '2026-03-30 16:46:32'),
(11, 2, 'create_reports', 1, '2026-03-30 16:46:32', '2026-03-30 16:46:32'),
(12, 2, 'edit_reports', 1, '2026-03-30 16:46:32', '2026-03-30 16:46:32'),
(13, 2, 'export_reports', 1, '2026-03-30 16:46:32', '2026-03-30 16:46:32'),
(44, 4, 'view_dashboard', 1, '2026-03-30 17:09:35', '2026-03-30 17:09:35'),
(45, 4, 'view_reports', 1, '2026-03-30 17:09:35', '2026-03-30 17:09:35'),
(46, 4, 'create_reports', 1, '2026-03-30 17:09:35', '2026-03-30 17:09:35'),
(47, 4, 'edit_reports', 1, '2026-03-30 17:09:35', '2026-03-30 17:09:35'),
(48, 4, 'export_reports', 1, '2026-03-30 17:09:35', '2026-03-30 17:09:35'),
(64, 5, 'view_dashboard', 1, '2026-04-28 15:30:25', '2026-04-28 15:30:25'),
(65, 5, 'view_reports', 1, '2026-04-28 15:30:25', '2026-04-28 15:30:25'),
(66, 5, 'create_reports', 1, '2026-04-28 15:30:25', '2026-04-28 15:30:25'),
(67, 5, 'edit_reports', 1, '2026-04-28 15:30:25', '2026-04-28 15:30:25'),
(68, 5, 'export_reports', 1, '2026-04-28 15:30:25', '2026-04-28 15:30:25'),
(69, 6, 'view_dashboard', 1, '2026-04-29 09:58:43', '2026-04-29 09:58:43'),
(70, 6, 'view_reports', 1, '2026-04-29 09:58:43', '2026-04-29 09:58:43'),
(71, 6, 'create_reports', 1, '2026-04-29 09:58:43', '2026-04-29 09:58:43'),
(72, 6, 'edit_reports', 1, '2026-04-29 09:58:43', '2026-04-29 09:58:43'),
(73, 6, 'export_reports', 1, '2026-04-29 09:58:43', '2026-04-29 09:58:43'),
(74, 3, 'view_dashboard', 1, '2026-06-26 12:00:19', '2026-06-26 12:00:19'),
(75, 3, 'view_reports', 1, '2026-06-26 12:00:20', '2026-06-26 12:00:20'),
(76, 3, 'create_reports', 1, '2026-06-26 12:00:20', '2026-06-26 12:00:20'),
(77, 3, 'edit_reports', 1, '2026-06-26 12:00:20', '2026-06-26 12:00:20'),
(78, 3, 'export_reports', 1, '2026-06-26 12:00:20', '2026-06-26 12:00:20');

-- --------------------------------------------------------

--
-- Structure de la table `work_items`
--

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

--
-- Déchargement des données de la table `work_items`
--

INSERT INTO `work_items` (`id`, `assigned_user_id`, `imported_by`, `campaign`, `customer_key`, `customer_id`, `customer_name`, `service_id`, `gpon_plan`, `ont_serial_number`, `start_date`, `email_address`, `contact_number`, `customer_address`, `last_top_up_expiry`, `days_since_last_top_up`, `customer_status`, `progress_status`, `source_file`, `completed_at`, `created_at`, `updated_at`) VALUES
(49, 3, 1, 'Welcome calls', '', 'AAO001', 'ACCEL ACADEMIES OF CONGO', 'AAO001-0004', 'LITPRO PREMIUM', '485754436009419F', '2022-02-22', 'constantkabey@accelcongo.org', '+243977039876', '106, Boulevard du 30 Juin,Gombe,Kinshasa', NULL, 0, 'Suspended', 'pending', 'version 1.xls', NULL, '2026-06-26 15:56:48', '2026-06-26 15:56:48'),
(50, 3, 1, 'Welcome calls', '', 'SES001', 'SESCO SARL', 'SES001-0050', 'LITPRO START', '4857544360074B9F', '2025-12-17', 'sesco.sprl@gmail.com', '+243823665450', 'Av Roi Baudoin,Gombe,Kinshasa', '2026-07-25', -29, 'Active', 'pending', 'version 1.xls', NULL, '2026-06-26 15:56:48', '2026-06-26 15:56:48'),
(51, 3, 1, 'Welcome calls', '', 'DEF001', 'Desiré Fuka', 'DEF001-0006', 'LIBOTA SUPER', '485754436009529F', '2022-08-02', 'dezyfuka27@gmail.com', '+243823150029', '60 A, Justice,Gombe,Kinshasa', '2022-11-18', 1316, 'Active', 'pending', 'version 1.xls', NULL, '2026-06-26 15:56:49', '2026-06-26 15:56:49'),
(52, 3, 1, 'Welcome calls', '', 'MOA001', 'Mohamed Abuelezz', 'MOA001-0004', 'LIBOTA SUPER', '485754436006D79F', '2022-03-14', 'mohamed.abuelezz@mitt.com', '+243892645479', 'Immeuble Jeffrey Travel 4eme Niveau APP 24,Gombe,Kinshasa', '2025-03-26', 457, 'Active', 'pending', 'version 1.xls', NULL, '2026-06-26 15:56:49', '2026-06-26 15:56:49'),
(53, 3, 1, 'Welcome calls', '', 'YAR001', 'Yaghi Roland', 'YAR001-0004', 'LIBOTA SUPER', '485754436008499F', '2022-04-04', 'abed.kammoun@raygroupenergy.com', '+243825333303', '4887 Avenue des Coteaux Immeuble COFIKI,Gombe,Kinshasa', '2026-07-22', -26, 'Active', 'pending', 'version 1.xls', NULL, '2026-06-26 15:56:49', '2026-06-26 15:56:49'),
(54, 3, 1, 'Welcome calls', '', 'HAA001', 'HANIF ADAT', 'HAA001-0003', 'LIBOTA SUPER', '485754436009619F', '2022-02-24', 'adar.hanif@gmail.com', '+243817863333', 'The Peace Building,Gombe,Kalemie', '2024-03-18', 830, 'Active', 'pending', 'version 1.xls', NULL, '2026-06-26 15:56:49', '2026-06-26 15:56:49'),
(55, 3, 1, 'Welcome calls', '', 'IPR001', 'IPED RESIDENCE', 'IPR001-0004', 'LIBOTA SUPER', '48575443953693A0', '2022-03-18', 'adoumtarN@africa-union.org', '+243853102080', '7, Konda Konda Q/GB C/Ngaliema,Ngaliema,Kinshasa', '2026-10-22', -118, 'Active', 'pending', 'version 1.xls', NULL, '2026-06-26 15:56:50', '2026-06-26 15:56:50'),
(56, 3, 1, 'Welcome calls', '', 'GNF001', 'Grace Ndinga Florence (IMEX Africa)', 'GNF001-0004', 'LIBOTA EXTRA', '4857544395372EA0', '2022-03-16', 'info@imex.africa', '+243816712771', 'N°27319, Avenue du Rail, Q/Basoko,C/Ngaliema,', '2023-04-14', 1169, 'Active', 'pending', 'version 1.xls', NULL, '2026-06-26 15:56:50', '2026-06-26 15:56:50'),
(57, 3, 1, 'Welcome calls', '', 'AGN001', 'Agnes Ngoya', 'AGN001-0008', 'LIBOTA FLEX', '48575443BCB9FF9F', '2024-04-19', 'abestal@yahoo.fr', '+243815022132', 'N°72, Avenue des Cliniques,C/ Gombe,', '2024-05-11', 776, 'Active', 'pending', 'version 1.xls', NULL, '2026-06-26 15:56:50', '2026-06-26 15:56:50'),
(58, 3, 1, 'Welcome calls', '', 'ACI001', 'Acoco Internationale', 'ACI001-0003', 'LITPRO START', '48575443BCB9139F', '2022-02-15', 'acocordc@gmail.com', '+243844734242', 'Croisement Justice et Kisangani,C/Gombe,', '2023-08-04', 1057, 'Active', 'pending', 'version 1.xls', NULL, '2026-06-26 15:56:50', '2026-06-26 15:56:50'),
(59, 3, 1, 'Welcome calls', '', 'LEM001', 'Lea Malehora', 'LEM001-0003', 'LIBOTA ESSENTIEL', '48575443BCB9BF9F', '2022-02-22', 'malehoramonnier@gmail.com', '+243814923134', '11 Setrema Basoko,Ngaliema,Kinshasa', '2022-12-24', 1280, 'Active', 'pending', 'version 1.xls', NULL, '2026-06-26 15:56:51', '2026-06-26 15:56:51'),
(60, 3, 1, 'Welcome calls', '', 'HET002', 'Helene Tudiundile', 'HET002-0003', 'LIBOTA ESSENTIEL', '48575443BCB9299F', '2022-02-22', 'gladis.center.gb@gmail.com', '+243813429163', '9C, Avenue Massaba Q/Basoko,Ngaliema,Kinshasa', NULL, 0, 'Active', 'pending', 'version 1.xls', NULL, '2026-06-26 15:56:51', '2026-06-26 15:56:51'),
(61, 3, 1, 'Welcome calls', '', 'KAK001', 'Kaseka Kayemba', 'KAK001-0008', 'LIBOTA FLEX', '48575443952704A0', '2023-09-28', 'mulandkay@gmail.com', '+243819077545', '2, Aru Basoko,Ngaliema,Kinshasa', '2024-08-11', 684, 'Active', 'pending', 'version 1.xls', NULL, '2026-06-26 15:56:51', '2026-06-26 15:56:51'),
(62, 3, 1, 'Welcome calls', '', 'MPP001', 'Mr Philip Philip', 'MPP001-0003', 'LIBOTA SUPER', '48575443BCB7819F', '2022-02-24', 'modemconstruction.cd@gmail.com', '+243822987259', '9, Avenue Kalemie,Gombe,Kinshasa', '2022-09-09', 1386, 'Active', 'pending', 'version 1.xls', NULL, '2026-06-26 15:56:51', '2026-06-26 15:56:51'),
(63, 3, 1, 'Welcome calls', '', 'FAM001', 'Fabrice Mbangu', 'FAM001-0006', 'LIBOTA SUPER', '48575443BCB8259F', '2022-06-07', 'fabricembangu@gmail.com', '+243827291969', '10, Mawazo Basoko,Ngaliema,Kinshasa', '2023-02-06', 1236, 'Active', 'pending', 'version 1.xls', NULL, '2026-06-26 15:56:52', '2026-06-26 15:56:52'),
(64, 3, 1, 'Welcome calls', '', 'STM001', 'Stephie Mundu', 'STM001-0004', 'LIBOTA SUPER', '48575443BCB9469F', '2022-05-24', 'atosha27welle@gmail.com', '+24399915822', 'N°48, Avenue Kalume Q/GB,C/Ngaliema,', '2022-07-23', 1434, 'Active', 'pending', 'version 1.xls', NULL, '2026-06-26 15:56:52', '2026-06-26 15:56:52');

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `customers`
--
ALTER TABLE `customers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uniq_customers_customer_id` (`customer_id`),
  ADD KEY `idx_customers_customer_name` (`customer_name`),
  ADD KEY `idx_customers_campaign` (`campaign`),
  ADD KEY `idx_customers_latest_work_item` (`latest_work_item_id`);

--
-- Index pour la table `customer_history`
--
ALTER TABLE `customer_history`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_customer_history_customer_id` (`customer_id`),
  ADD KEY `idx_customer_history_work_item` (`work_item_id`),
  ADD KEY `idx_customer_history_report` (`report_id`),
  ADD KEY `idx_customer_history_created_by` (`created_by`),
  ADD KEY `idx_customer_history_created_at` (`created_at`);

--
-- Index pour la table `lookups`
--
ALTER TABLE `lookups`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `reports`
--
ALTER TABLE `reports`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_reports_user` (`agent_user_id`),
  ADD KEY `idx_reports_work_item` (`work_item_id`);

--
-- Index pour la table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Index pour la table `user_permissions`
--
ALTER TABLE `user_permissions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_permissions_user` (`user_id`);

--
-- Index pour la table `work_items`
--
ALTER TABLE `work_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_work_items_assigned_user` (`assigned_user_id`),
  ADD KEY `idx_work_items_imported_by` (`imported_by`),
  ADD KEY `idx_work_items_campaign` (`campaign`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `customers`
--
ALTER TABLE `customers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT pour la table `customer_history`
--
ALTER TABLE `customer_history`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT pour la table `lookups`
--
ALTER TABLE `lookups`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=163;

--
-- AUTO_INCREMENT pour la table `reports`
--
ALTER TABLE `reports`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT pour la table `user_permissions`
--
ALTER TABLE `user_permissions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=79;

--
-- AUTO_INCREMENT pour la table `work_items`
--
ALTER TABLE `work_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=65;

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `customers`
--
ALTER TABLE `customers`
  ADD CONSTRAINT `fk_customers_latest_work_item` FOREIGN KEY (`latest_work_item_id`) REFERENCES `work_items` (`id`) ON DELETE SET NULL;

--
-- Contraintes pour la table `customer_history`
--
ALTER TABLE `customer_history`
  ADD CONSTRAINT `fk_customer_history_created_by` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_customer_history_report` FOREIGN KEY (`report_id`) REFERENCES `reports` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_customer_history_work_item` FOREIGN KEY (`work_item_id`) REFERENCES `work_items` (`id`) ON DELETE SET NULL;

--
-- Contraintes pour la table `reports`
--
ALTER TABLE `reports`
  ADD CONSTRAINT `fk_reports_user` FOREIGN KEY (`agent_user_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `fk_reports_work_item` FOREIGN KEY (`work_item_id`) REFERENCES `work_items` (`id`);

--
-- Contraintes pour la table `user_permissions`
--
ALTER TABLE `user_permissions`
  ADD CONSTRAINT `fk_permissions_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `work_items`
--
ALTER TABLE `work_items`
  ADD CONSTRAINT `fk_work_items_assigned_user` FOREIGN KEY (`assigned_user_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `fk_work_items_imported_by` FOREIGN KEY (`imported_by`) REFERENCES `users` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
