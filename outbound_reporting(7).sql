-- phpMyAdmin SQL Dump
-- version 5.2.1deb3
-- https://www.phpmyadmin.net/
--
-- Hôte : localhost:3306
-- Généré le : ven. 26 juin 2026 à 10:15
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
(147, 'campaign', 'Welcome client', 'Welcome client', NULL, '2026-04-28 15:28:28', '2026-04-28 15:28:28'),
(148, 'campaign', 'Verification technique', 'Verification technique', NULL, '2026-04-28 15:28:28', '2026-04-28 15:28:28'),
(149, 'campaign', 'Welcome client', 'Welcome client', NULL, '2026-04-28 15:29:25', '2026-04-28 15:29:25'),
(150, 'campaign', 'Bisous Bisous', 'Bisous Bisous', NULL, '2026-04-28 16:30:07', '2026-04-28 16:30:07'),
(151, 'channel', 'Phone', 'Phone', NULL, '2026-04-30 09:56:53', '2026-04-30 09:56:53');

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
(1, 'Super Utilisateur', 'super@example.com', '$2y$10$C1RPGvlmnJsjNwivFmXQre3WsiHL0wNC9SUA1Y8jnK9qiF.zbd3.u', 'super_user', 1, '2026-03-30 16:38:19', '2026-03-30 16:38:19', NULL, '2026-03-30 15:44:47', '2026-06-26 11:14:13'),
(2, 'Peterson Lemvie', 'peterson.lemvie@Liquid.tech', '$2y$10$RQxFtGyuxwWcrZ0p3xrZiuwmAxIxpVGAzsi.DEIsmCNnt/xo9HmZe', 'admin', 1, '2026-03-30 16:49:32', '2026-03-30 16:49:32', NULL, '2026-03-30 16:46:32', '2026-03-30 16:49:32'),
(3, 'Benedicte Makunda', 'benedicte.makunda@liquid.tech', '$2y$10$XUwl8UnfWHFUjXiA2JgrdONpslOveXmrf8eZ/52GCl9Yrl2YvpcfC', 'agent', 1, '2026-03-31 09:53:57', '2026-03-31 09:53:57', NULL, '2026-03-30 17:03:45', '2026-03-31 09:53:57'),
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
(59, 3, 'view_dashboard', 1, '2026-03-30 17:22:02', '2026-03-30 17:22:02'),
(60, 3, 'view_reports', 1, '2026-03-30 17:22:02', '2026-03-30 17:22:02'),
(61, 3, 'create_reports', 1, '2026-03-30 17:22:02', '2026-03-30 17:22:02'),
(62, 3, 'edit_reports', 1, '2026-03-30 17:22:02', '2026-03-30 17:22:02'),
(63, 3, 'export_reports', 1, '2026-03-30 17:22:02', '2026-03-30 17:22:02'),
(64, 5, 'view_dashboard', 1, '2026-04-28 15:30:25', '2026-04-28 15:30:25'),
(65, 5, 'view_reports', 1, '2026-04-28 15:30:25', '2026-04-28 15:30:25'),
(66, 5, 'create_reports', 1, '2026-04-28 15:30:25', '2026-04-28 15:30:25'),
(67, 5, 'edit_reports', 1, '2026-04-28 15:30:25', '2026-04-28 15:30:25'),
(68, 5, 'export_reports', 1, '2026-04-28 15:30:25', '2026-04-28 15:30:25'),
(69, 6, 'view_dashboard', 1, '2026-04-29 09:58:43', '2026-04-29 09:58:43'),
(70, 6, 'view_reports', 1, '2026-04-29 09:58:43', '2026-04-29 09:58:43'),
(71, 6, 'create_reports', 1, '2026-04-29 09:58:43', '2026-04-29 09:58:43'),
(72, 6, 'edit_reports', 1, '2026-04-29 09:58:43', '2026-04-29 09:58:43'),
(73, 6, 'export_reports', 1, '2026-04-29 09:58:43', '2026-04-29 09:58:43');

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
-- Index pour les tables déchargées
--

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
-- AUTO_INCREMENT pour la table `lookups`
--
ALTER TABLE `lookups`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=152;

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
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=74;

--
-- AUTO_INCREMENT pour la table `work_items`
--
ALTER TABLE `work_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Contraintes pour les tables déchargées
--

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
