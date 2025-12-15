-- -------------------------------------------------------------
-- TablePlus 6.4.8(608)
--
-- https://tableplus.com/
--
-- Database: FYP
-- Generation Time: 2025-05-22 13:04:24.6250
-- -------------------------------------------------------------


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;


DROP TABLE IF EXISTS `admins`;
CREATE TABLE `admins` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `adminID` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `admins_user_id_foreign` (`user_id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `block`;
CREATE TABLE `block` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) DEFAULT NULL,
  `residency_id` int(11) DEFAULT NULL,
  `total_level` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `residency_id` (`residency_id`),
  CONSTRAINT `block_ibfk_1` FOREIGN KEY (`residency_id`) REFERENCES `residency` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=19 DEFAULT CHARSET=utf8mb4;

DROP TABLE IF EXISTS `bookings`;
CREATE TABLE `bookings` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `studentID` int(11) NOT NULL,
  `roomID` int(11) NOT NULL,
  `checkInDate` date DEFAULT NULL,
  `checkOutDate` date DEFAULT NULL,
  `booking_status` enum('approve','reject','in_progress') COLLATE utf8mb4_unicode_ci NOT NULL,
  `remarks` enum('Disabilities','Illness','Injuries','Group Booking') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `medical_img` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `transaction_id` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `order_id` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `studentID` (`studentID`),
  KEY `roomID` (`roomID`)
) ENGINE=MyISAM AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `cache`;
CREATE TABLE `cache` (
  `key` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int(11) NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `cache_locks`;
CREATE TABLE `cache_locks` (
  `key` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int(11) NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `failed_jobs`;
CREATE TABLE `failed_jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `houses`;
CREATE TABLE `houses` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `houseNo` varchar(255) DEFAULT NULL,
  `total_rooms` int(11) DEFAULT NULL,
  `limit_persons` int(11) DEFAULT NULL,
  `blockId` int(11) DEFAULT NULL,
  `level` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `blockId` (`blockId`),
  CONSTRAINT `houses_ibfk_1` FOREIGN KEY (`blockId`) REFERENCES `block` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=145 DEFAULT CHARSET=utf8mb4;

DROP TABLE IF EXISTS `job_batches`;
CREATE TABLE `job_batches` (
  `id` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `jobs`;
CREATE TABLE `jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` tinyint(3) unsigned NOT NULL,
  `reserved_at` int(10) unsigned DEFAULT NULL,
  `available_at` int(10) unsigned NOT NULL,
  `created_at` int(10) unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `migrations`;
CREATE TABLE `migrations` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `password_reset_tokens`;
CREATE TABLE `password_reset_tokens` (
  `email` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `residency`;
CREATE TABLE `residency` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4;

DROP TABLE IF EXISTS `room_type`;
CREATE TABLE `room_type` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4;

DROP TABLE IF EXISTS `rooms`;
CREATE TABLE `rooms` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `houseNo` int(11) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `room_status` enum('Available','Unavailable') COLLATE utf8mb4_unicode_ci NOT NULL,
  `slot` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp(),
  `room_type` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `rooms_studentid_foreign` (`slot`),
  KEY `room_type` (`room_type`),
  KEY `houseNo` (`houseNo`)
) ENGINE=MyISAM AUTO_INCREMENT=193 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `sessions`;
CREATE TABLE `sessions` (
  `id` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `staff`;
CREATE TABLE `staff` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `staffID` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `staff_user_id_foreign` (`user_id`)
) ENGINE=MyISAM AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `students`;
CREATE TABLE `students` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `studentID` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `students_user_id_foreign` (`user_id`)
) ENGINE=MyISAM AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `role` enum('student','staff','admin') COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=MyISAM AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `block` (`id`, `name`, `residency_id`, `total_level`) VALUES
(1, 'A1', 1, 3),
(2, 'A2', 1, 3),
(3, 'A3', 1, 3),
(4, 'A4', 1, 3),
(5, 'A5', 1, 3),
(6, 'A6', 1, 3),
(7, 'C1', 2, 10),
(8, 'C2', 2, 10),
(9, 'C3', 2, 10),
(10, 'I1', 4, 3),
(11, 'I2', 4, 3),
(12, 'I3', 4, 3),
(13, 'I4', 4, 3),
(14, 'I5', 4, 3),
(15, 'I6', 4, 3),
(16, 'M1', 3, 10),
(17, 'M2', 3, 10),
(18, 'M3', 3, 10);

INSERT INTO `bookings` (`id`, `studentID`, `roomID`, `checkInDate`, `checkOutDate`, `booking_status`, `remarks`, `medical_img`, `created_at`, `updated_at`, `transaction_id`, `order_id`) VALUES
(3, 4, 3, NULL, NULL, 'approve', NULL, NULL, '2025-05-22 04:14:03', '2025-05-22 04:14:03', 'cnywh3ob', 'INV-3-1747887200'),
(4, 4, 3, NULL, NULL, 'approve', NULL, NULL, '2025-05-22 04:24:03', '2025-05-22 04:24:03', 'li96n3c8', 'INV-3-1747887825');

INSERT INTO `houses` (`id`, `houseNo`, `total_rooms`, `limit_persons`, `blockId`, `level`) VALUES
(1, 'A1-01-01', 2, 4, 1, 1),
(2, 'A1-01-02', 2, 4, 1, 1),
(3, 'A1-01-03', 2, 4, 1, 1),
(4, 'A1-01-04', 2, 4, 1, 1),
(5, 'A1-01-05', 2, 4, 1, 1),
(6, 'A1-01-06', 2, 4, 1, 1),
(7, 'A1-01-07', 2, 4, 1, 1),
(8, 'A1-01-08', 2, 4, 1, 1),
(9, 'A1-02-01', 2, 4, 1, 2),
(10, 'A1-02-02', 2, 4, 1, 2),
(11, 'A1-02-03', 2, 4, 1, 2),
(12, 'A1-02-04', 2, 4, 1, 2),
(13, 'A1-02-05', 2, 4, 1, 2),
(14, 'A1-02-06', 2, 4, 1, 2),
(15, 'A1-02-07', 2, 4, 1, 2),
(16, 'A1-02-08', 2, 4, 1, 2),
(17, 'A1-03-01', 2, 4, 1, 3),
(18, 'A1-03-02', 2, 4, 1, 3),
(19, 'A1-03-03', 2, 4, 1, 3),
(20, 'A1-03-04', 2, 4, 1, 3),
(21, 'A1-03-05', 2, 4, 1, 3),
(22, 'A1-03-06', 2, 4, 1, 3),
(23, 'A1-03-07', 2, 4, 1, 3),
(24, 'A1-03-08', 2, 4, 1, 3),
(25, 'A2-01-01', 2, 4, 2, 1),
(26, 'A2-01-02', 2, 4, 2, 1),
(27, 'A2-01-03', 2, 4, 2, 1),
(28, 'A2-01-04', 2, 4, 2, 1),
(29, 'A2-01-05', 2, 4, 2, 1),
(30, 'A2-01-06', 2, 4, 2, 1),
(31, 'A2-01-07', 2, 4, 2, 1),
(32, 'A2-01-08', 2, 4, 2, 1),
(33, 'A2-02-01', 2, 4, 2, 2),
(34, 'A2-02-02', 2, 4, 2, 2),
(35, 'A2-02-03', 2, 4, 2, 2),
(36, 'A2-02-04', 2, 4, 2, 2),
(37, 'A2-02-05', 2, 4, 2, 2),
(38, 'A2-02-06', 2, 4, 2, 2),
(39, 'A2-02-07', 2, 4, 2, 2),
(40, 'A2-02-08', 2, 4, 2, 2),
(41, 'A2-03-01', 2, 4, 2, 3),
(42, 'A2-03-02', 2, 4, 2, 3),
(43, 'A2-03-03', 2, 4, 2, 3),
(44, 'A2-03-04', 2, 4, 2, 3),
(45, 'A2-03-05', 2, 4, 2, 3),
(46, 'A2-03-06', 2, 4, 2, 3),
(47, 'A2-03-07', 2, 4, 2, 3),
(48, 'A2-03-08', 2, 4, 2, 3),
(49, 'A3-01-01', 2, 4, 3, 1),
(50, 'A3-01-02', 2, 4, 3, 1),
(51, 'A3-01-03', 2, 4, 3, 1),
(52, 'A3-01-04', 2, 4, 3, 1),
(53, 'A3-01-05', 2, 4, 3, 1),
(54, 'A3-01-06', 2, 4, 3, 1),
(55, 'A3-01-07', 2, 4, 3, 1),
(56, 'A3-01-08', 2, 4, 3, 1),
(57, 'A3-02-01', 2, 4, 3, 2),
(58, 'A3-02-02', 2, 4, 3, 2),
(59, 'A3-02-03', 2, 4, 3, 2),
(60, 'A3-02-04', 2, 4, 3, 2),
(61, 'A3-02-05', 2, 4, 3, 2),
(62, 'A3-02-06', 2, 4, 3, 2),
(63, 'A3-02-07', 2, 4, 3, 2),
(64, 'A3-02-08', 2, 4, 3, 2),
(65, 'A3-03-01', 2, 4, 3, 3),
(66, 'A3-03-02', 2, 4, 3, 3),
(67, 'A3-03-03', 2, 4, 3, 3),
(68, 'A3-03-04', 2, 4, 3, 3),
(69, 'A3-03-05', 2, 4, 3, 3),
(70, 'A3-03-06', 2, 4, 3, 3),
(71, 'A3-03-07', 2, 4, 3, 3),
(72, 'A3-03-08', 2, 4, 3, 3),
(73, 'A4-01-01', 2, 4, 4, 1),
(74, 'A4-01-02', 2, 4, 4, 1),
(75, 'A4-01-03', 2, 4, 4, 1),
(76, 'A4-01-04', 2, 4, 4, 1),
(77, 'A4-01-05', 2, 4, 4, 1),
(78, 'A4-01-06', 2, 4, 4, 1),
(79, 'A4-01-07', 2, 4, 4, 1),
(80, 'A4-01-08', 2, 4, 4, 1),
(81, 'A4-02-01', 2, 4, 4, 2),
(82, 'A4-02-02', 2, 4, 4, 2),
(83, 'A4-02-03', 2, 4, 4, 2),
(84, 'A4-02-04', 2, 4, 4, 2),
(85, 'A4-02-05', 2, 4, 4, 2),
(86, 'A4-02-06', 2, 4, 4, 2),
(87, 'A4-02-07', 2, 4, 4, 2),
(88, 'A4-02-08', 2, 4, 4, 2),
(89, 'A4-03-01', 2, 4, 4, 3),
(90, 'A4-03-02', 2, 4, 4, 3),
(91, 'A4-03-03', 2, 4, 4, 3),
(92, 'A4-03-04', 2, 4, 4, 3),
(93, 'A4-03-05', 2, 4, 4, 3),
(94, 'A4-03-06', 2, 4, 4, 3),
(95, 'A4-03-07', 2, 4, 4, 3),
(96, 'A4-03-08', 2, 4, 4, 3),
(97, 'A5-01-01', 2, 4, 5, 1),
(98, 'A5-01-02', 2, 4, 5, 1),
(99, 'A5-01-03', 2, 4, 5, 1),
(100, 'A5-01-04', 2, 4, 5, 1),
(101, 'A5-01-05', 2, 4, 5, 1),
(102, 'A5-01-06', 2, 4, 5, 1),
(103, 'A5-01-07', 2, 4, 5, 1),
(104, 'A5-01-08', 2, 4, 5, 1),
(105, 'A5-02-01', 2, 4, 5, 2),
(106, 'A5-02-02', 2, 4, 5, 2),
(107, 'A5-02-03', 2, 4, 5, 2),
(108, 'A5-02-04', 2, 4, 5, 2),
(109, 'A5-02-05', 2, 4, 5, 2),
(110, 'A5-02-06', 2, 4, 5, 2),
(111, 'A5-02-07', 2, 4, 5, 2),
(112, 'A5-02-08', 2, 4, 5, 2),
(113, 'A5-03-01', 2, 4, 5, 3),
(114, 'A5-03-02', 2, 4, 5, 3),
(115, 'A5-03-03', 2, 4, 5, 3),
(116, 'A5-03-04', 2, 4, 5, 3),
(117, 'A5-03-05', 2, 4, 5, 3),
(118, 'A5-03-06', 2, 4, 5, 3),
(119, 'A5-03-07', 2, 4, 5, 3),
(120, 'A5-03-08', 2, 4, 5, 3),
(121, 'A6-01-01', 2, 4, 6, 1),
(122, 'A6-01-02', 2, 4, 6, 1),
(123, 'A6-01-03', 2, 4, 6, 1),
(124, 'A6-01-04', 2, 4, 6, 1),
(125, 'A6-01-05', 2, 4, 6, 1),
(126, 'A6-01-06', 2, 4, 6, 1),
(127, 'A6-01-07', 2, 4, 6, 1),
(128, 'A6-01-08', 2, 4, 6, 1),
(129, 'A6-02-01', 2, 4, 6, 2),
(130, 'A6-02-02', 2, 4, 6, 2),
(131, 'A6-02-03', 2, 4, 6, 2),
(132, 'A6-02-04', 2, 4, 6, 2),
(133, 'A6-02-05', 2, 4, 6, 2),
(134, 'A6-02-06', 2, 4, 6, 2),
(135, 'A6-02-07', 2, 4, 6, 2),
(136, 'A6-02-08', 2, 4, 6, 2),
(137, 'A6-03-01', 2, 4, 6, 3),
(138, 'A6-03-02', 2, 4, 6, 3),
(139, 'A6-03-03', 2, 4, 6, 3),
(140, 'A6-03-04', 2, 4, 6, 3),
(141, 'A6-03-05', 2, 4, 6, 3),
(142, 'A6-03-06', 2, 4, 6, 3),
(143, 'A6-03-07', 2, 4, 6, 3),
(144, 'A6-03-08', 2, 4, 6, 3);

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2025_04_20_073410_create_bookings_table', 2),
(5, '2025_04_20_133201_create_rooms_table', 2),
(6, '2025_04_20_133213_create_staff_table', 2),
(7, '2025_04_20_133229_create_students_table', 2),
(8, '2025_04_20_133243_create_admins_table', 2),
(9, '2025_05_07_141252_add_user_role', 3),
(10, '2025_05_07_143324_alter_students_table_add_foreign_id', 4),
(11, '2025_05_07_143340_alter_staff_table_add_foreign_id', 4),
(12, '2025_05_07_143818_alter_admin_table_add_foreign_id', 5);

INSERT INTO `residency` (`id`, `name`) VALUES
(1, 'Amanah'),
(2, 'Cendekiawan'),
(3, 'Murni'),
(4, 'Ilmu');

INSERT INTO `room_type` (`id`, `name`) VALUES
(1, 'Superior Sharing'),
(2, 'Superior Single'),
(3, 'Deluxe Sharing'),
(4, 'Deluxe Single'),
(5, 'Premium Sharing'),
(6, 'Premium Single');

INSERT INTO `rooms` (`id`, `houseNo`, `price`, `room_status`, `slot`, `created_at`, `updated_at`, `room_type`) VALUES
(1, 1, 250.00, 'Available', 2, '2025-05-21 09:04:46', '2025-05-21 09:04:46', 1),
(2, 1, 250.00, 'Available', 2, '2025-05-21 09:04:46', '2025-05-21 09:04:46', 1),
(3, 2, 250.00, 'Available', 1, '2025-05-21 09:04:46', '2025-05-21 09:04:46', 1),
(4, 2, 250.00, 'Available', 2, '2025-05-21 09:04:46', '2025-05-21 09:04:46', 1),
(5, 3, 250.00, 'Available', 2, '2025-05-21 09:04:46', '2025-05-21 09:04:46', 1),
(6, 3, 250.00, 'Available', 2, '2025-05-21 09:04:46', '2025-05-21 09:04:46', 1),
(7, 4, 250.00, 'Available', 2, '2025-05-21 09:04:46', '2025-05-21 09:04:46', 1),
(8, 4, 250.00, 'Available', 2, '2025-05-21 09:04:46', '2025-05-21 09:04:46', 1),
(9, 5, 250.00, 'Available', 2, '2025-05-21 09:04:46', '2025-05-21 09:04:46', 1),
(10, 5, 250.00, 'Available', 2, '2025-05-21 09:04:46', '2025-05-21 09:04:46', 1),
(11, 6, 250.00, 'Available', 2, '2025-05-21 09:04:46', '2025-05-21 09:04:46', 1),
(12, 6, 250.00, 'Available', 2, '2025-05-21 09:04:46', '2025-05-21 09:04:46', 1),
(13, 7, 250.00, 'Available', 2, NULL, NULL, 1),
(14, 7, 250.00, 'Available', 2, NULL, NULL, 1),
(15, 8, 250.00, 'Available', 2, NULL, NULL, 1),
(16, 8, 250.00, 'Available', 2, NULL, NULL, 1),
(17, 9, 250.00, 'Available', 2, NULL, NULL, 1),
(18, 9, 250.00, 'Available', 2, NULL, NULL, 1),
(19, 10, 250.00, 'Available', 2, NULL, NULL, 1),
(20, 10, 250.00, 'Available', 2, NULL, NULL, 1),
(21, 11, 250.00, 'Available', 2, NULL, NULL, 1),
(22, 11, 250.00, 'Available', 2, NULL, NULL, 1),
(23, 12, 250.00, 'Available', 2, NULL, NULL, 1),
(24, 12, 250.00, 'Available', 2, NULL, NULL, 1),
(25, 13, 250.00, 'Available', 2, NULL, NULL, 1),
(26, 13, 250.00, 'Available', 2, NULL, NULL, 1),
(27, 14, 250.00, 'Available', 2, NULL, NULL, 1),
(28, 14, 250.00, 'Available', 2, NULL, NULL, 1),
(29, 15, 250.00, 'Available', 2, NULL, NULL, 1),
(30, 15, 250.00, 'Available', 2, NULL, NULL, 1),
(31, 16, 250.00, 'Available', 2, NULL, NULL, 1),
(32, 16, 250.00, 'Available', 2, NULL, NULL, 1),
(33, 17, 250.00, 'Available', 2, NULL, NULL, 1),
(34, 17, 250.00, 'Available', 2, NULL, NULL, 1),
(35, 18, 250.00, 'Available', 2, NULL, NULL, 1),
(36, 18, 250.00, 'Available', 2, NULL, NULL, 1),
(37, 19, 250.00, 'Available', 2, NULL, NULL, 1),
(38, 19, 250.00, 'Available', 2, NULL, NULL, 1),
(39, 20, 250.00, 'Available', 2, NULL, NULL, 1),
(40, 20, 250.00, 'Available', 2, NULL, NULL, 1),
(41, 21, 250.00, 'Available', 2, NULL, NULL, 1),
(42, 21, 250.00, 'Available', 2, NULL, NULL, 1),
(43, 22, 250.00, 'Available', 2, NULL, NULL, 1),
(44, 22, 250.00, 'Available', 2, NULL, NULL, 1),
(45, 23, 250.00, 'Available', 2, NULL, NULL, 1),
(46, 23, 250.00, 'Available', 2, NULL, NULL, 1),
(47, 24, 250.00, 'Available', 2, NULL, NULL, 1),
(48, 24, 250.00, 'Available', 2, NULL, NULL, 1),
(49, 25, 250.00, 'Available', 2, NULL, NULL, 1),
(50, 25, 250.00, 'Available', 2, NULL, NULL, 1),
(51, 26, 250.00, 'Available', 2, NULL, NULL, 1),
(52, 26, 250.00, 'Available', 2, NULL, NULL, 1),
(53, 27, 250.00, 'Available', 2, NULL, NULL, 1),
(54, 27, 250.00, 'Available', 2, NULL, NULL, 1),
(55, 28, 250.00, 'Available', 2, NULL, NULL, 1),
(56, 28, 250.00, 'Available', 2, NULL, NULL, 1),
(57, 29, 250.00, 'Available', 2, NULL, NULL, 1),
(58, 29, 250.00, 'Available', 2, NULL, NULL, 1),
(59, 30, 250.00, 'Available', 2, NULL, NULL, 1),
(60, 30, 250.00, 'Available', 2, NULL, NULL, 1),
(61, 31, 250.00, 'Available', 2, NULL, NULL, 1),
(62, 31, 250.00, 'Available', 2, NULL, NULL, 1),
(63, 32, 250.00, 'Available', 2, NULL, NULL, 1),
(64, 32, 250.00, 'Available', 2, NULL, NULL, 1),
(65, 33, 250.00, 'Available', 2, NULL, NULL, 1),
(66, 33, 250.00, 'Available', 2, NULL, NULL, 1),
(67, 34, 250.00, 'Available', 2, NULL, NULL, 1),
(68, 34, 250.00, 'Available', 2, NULL, NULL, 1),
(69, 35, 250.00, 'Available', 2, NULL, NULL, 1),
(70, 35, 250.00, 'Available', 2, NULL, NULL, 1),
(71, 36, 250.00, 'Available', 2, NULL, NULL, 1),
(72, 36, 250.00, 'Available', 2, NULL, NULL, 1),
(73, 37, 250.00, 'Available', 2, NULL, NULL, 1),
(74, 37, 250.00, 'Available', 2, NULL, NULL, 1),
(75, 38, 250.00, 'Available', 2, NULL, NULL, 1),
(76, 38, 250.00, 'Available', 2, NULL, NULL, 1),
(77, 39, 250.00, 'Available', 2, NULL, NULL, 1),
(78, 39, 250.00, 'Available', 2, NULL, NULL, 1),
(79, 40, 250.00, 'Available', 2, NULL, NULL, 1),
(80, 40, 250.00, 'Available', 2, NULL, NULL, 1),
(81, 41, 250.00, 'Available', 2, NULL, NULL, 1),
(82, 41, 250.00, 'Available', 2, NULL, NULL, 1),
(83, 42, 250.00, 'Available', 2, NULL, NULL, 1),
(84, 42, 250.00, 'Available', 2, NULL, NULL, 1),
(85, 43, 250.00, 'Available', 2, NULL, NULL, 1),
(86, 43, 250.00, 'Available', 2, NULL, NULL, 1),
(87, 44, 250.00, 'Available', 2, NULL, NULL, 1),
(88, 44, 250.00, 'Available', 2, NULL, NULL, 1),
(89, 45, 250.00, 'Available', 2, NULL, NULL, 1),
(90, 45, 250.00, 'Available', 2, NULL, NULL, 1),
(91, 46, 250.00, 'Available', 2, NULL, NULL, 1),
(92, 46, 250.00, 'Available', 2, NULL, NULL, 1),
(93, 47, 250.00, 'Available', 2, NULL, NULL, 1),
(94, 47, 250.00, 'Available', 2, NULL, NULL, 1),
(95, 48, 250.00, 'Available', 2, NULL, NULL, 1),
(96, 48, 250.00, 'Available', 2, NULL, NULL, 1),
(97, 49, 250.00, 'Available', 2, NULL, NULL, 1),
(98, 49, 250.00, 'Available', 2, NULL, NULL, 1),
(99, 50, 250.00, 'Available', 2, NULL, NULL, 1),
(100, 50, 250.00, 'Available', 2, NULL, NULL, 1),
(101, 51, 250.00, 'Available', 2, NULL, NULL, 1),
(102, 51, 250.00, 'Available', 2, NULL, NULL, 1),
(103, 52, 250.00, 'Available', 2, NULL, NULL, 1),
(104, 52, 250.00, 'Available', 2, NULL, NULL, 1),
(105, 53, 250.00, 'Available', 2, NULL, NULL, 1),
(106, 53, 250.00, 'Available', 2, NULL, NULL, 1),
(107, 54, 250.00, 'Available', 2, NULL, NULL, 1),
(108, 54, 250.00, 'Available', 2, NULL, NULL, 1),
(109, 55, 250.00, 'Available', 2, NULL, NULL, 1),
(110, 55, 250.00, 'Available', 2, NULL, NULL, 1),
(111, 56, 250.00, 'Available', 2, NULL, NULL, 1),
(112, 56, 250.00, 'Available', 2, NULL, NULL, 1),
(113, 57, 250.00, 'Available', 2, NULL, NULL, 1),
(114, 57, 250.00, 'Available', 2, NULL, NULL, 1),
(115, 58, 250.00, 'Available', 2, NULL, NULL, 1),
(116, 58, 250.00, 'Available', 2, NULL, NULL, 1),
(117, 59, 250.00, 'Available', 2, NULL, NULL, 1),
(118, 59, 250.00, 'Available', 2, NULL, NULL, 1),
(119, 60, 250.00, 'Available', 2, NULL, NULL, 1),
(120, 60, 250.00, 'Available', 2, NULL, NULL, 1),
(121, 61, 250.00, 'Available', 2, NULL, NULL, 1),
(122, 61, 250.00, 'Available', 2, NULL, NULL, 1),
(123, 62, 250.00, 'Available', 2, NULL, NULL, 1),
(124, 62, 250.00, 'Available', 2, NULL, NULL, 1),
(125, 63, 250.00, 'Available', 2, NULL, NULL, 1),
(126, 63, 250.00, 'Available', 2, NULL, NULL, 1),
(127, 64, 250.00, 'Available', 2, NULL, NULL, 1),
(128, 64, 250.00, 'Available', 2, NULL, NULL, 1),
(129, 65, 250.00, 'Available', 2, NULL, NULL, 1),
(130, 65, 250.00, 'Available', 2, NULL, NULL, 1),
(131, 66, 250.00, 'Available', 2, NULL, NULL, 1),
(132, 66, 250.00, 'Available', 2, NULL, NULL, 1),
(133, 67, 250.00, 'Available', 2, NULL, NULL, 1),
(134, 67, 250.00, 'Available', 2, NULL, NULL, 1),
(135, 68, 250.00, 'Available', 2, NULL, NULL, 1),
(136, 68, 250.00, 'Available', 2, NULL, NULL, 1),
(137, 69, 250.00, 'Available', 2, NULL, NULL, 1),
(138, 69, 250.00, 'Available', 2, NULL, NULL, 1),
(139, 70, 250.00, 'Available', 2, NULL, NULL, 1),
(140, 70, 250.00, 'Available', 2, NULL, NULL, 1),
(141, 71, 250.00, 'Available', 2, NULL, NULL, 1),
(142, 71, 250.00, 'Available', 2, NULL, NULL, 1),
(143, 72, 250.00, 'Available', 2, NULL, NULL, 1),
(144, 72, 250.00, 'Available', 2, NULL, NULL, 1),
(145, 73, 250.00, 'Available', 2, '2025-05-22 00:53:51', '2025-05-22 00:53:51', 3),
(146, 73, 250.00, 'Available', 2, '2025-05-22 00:53:51', '2025-05-22 00:53:51', 3),
(147, 74, 250.00, 'Available', 2, '2025-05-22 00:53:51', '2025-05-22 00:53:51', 3),
(148, 74, 250.00, 'Available', 2, '2025-05-22 00:53:51', '2025-05-22 00:53:51', 3),
(149, 75, 250.00, 'Available', 2, '2025-05-22 00:53:51', '2025-05-22 00:53:51', 3),
(150, 75, 250.00, 'Available', 2, '2025-05-22 00:53:51', '2025-05-22 00:53:51', 3),
(151, 76, 250.00, 'Available', 2, '2025-05-22 00:53:51', '2025-05-22 00:53:51', 3),
(152, 76, 250.00, 'Available', 2, '2025-05-22 00:53:51', '2025-05-22 00:53:51', 3),
(153, 77, 250.00, 'Available', 2, '2025-05-22 00:53:51', '2025-05-22 00:53:51', 3),
(154, 77, 250.00, 'Available', 2, '2025-05-22 00:53:51', '2025-05-22 00:53:51', 3),
(155, 78, 250.00, 'Available', 2, '2025-05-22 00:53:51', '2025-05-22 00:53:51', 3),
(156, 78, 250.00, 'Available', 2, '2025-05-22 00:53:51', '2025-05-22 00:53:51', 3),
(157, 79, 250.00, 'Available', 2, '2025-05-22 00:53:51', '2025-05-22 00:53:51', 3),
(158, 79, 250.00, 'Available', 2, '2025-05-22 00:53:51', '2025-05-22 00:53:51', 3),
(159, 80, 250.00, 'Available', 2, '2025-05-22 00:53:51', '2025-05-22 00:53:51', 3),
(160, 80, 250.00, 'Available', 2, '2025-05-22 00:53:51', '2025-05-22 00:53:51', 3),
(161, 81, 250.00, 'Available', 2, '2025-05-22 00:53:51', '2025-05-22 00:53:51', 3),
(162, 81, 250.00, 'Available', 2, '2025-05-22 00:53:51', '2025-05-22 00:53:51', 3),
(163, 82, 250.00, 'Available', 2, '2025-05-22 00:53:51', '2025-05-22 00:53:51', 3),
(164, 82, 250.00, 'Available', 2, '2025-05-22 00:53:51', '2025-05-22 00:53:51', 3),
(165, 83, 250.00, 'Available', 2, '2025-05-22 00:53:51', '2025-05-22 00:53:51', 3),
(166, 83, 250.00, 'Available', 2, '2025-05-22 00:53:51', '2025-05-22 00:53:51', 3),
(167, 84, 250.00, 'Available', 2, '2025-05-22 00:53:51', '2025-05-22 00:53:51', 3),
(168, 84, 250.00, 'Available', 2, '2025-05-22 00:53:51', '2025-05-22 00:53:51', 3),
(169, 85, 250.00, 'Available', 2, '2025-05-22 00:53:51', '2025-05-22 00:53:51', 3),
(170, 85, 250.00, 'Available', 2, '2025-05-22 00:53:51', '2025-05-22 00:53:51', 3),
(171, 86, 250.00, 'Available', 2, '2025-05-22 00:53:51', '2025-05-22 00:53:51', 3),
(172, 86, 250.00, 'Available', 2, '2025-05-22 00:53:51', '2025-05-22 00:53:51', 3),
(173, 87, 250.00, 'Available', 2, '2025-05-22 00:53:51', '2025-05-22 00:53:51', 3),
(174, 87, 250.00, 'Available', 2, '2025-05-22 00:53:51', '2025-05-22 00:53:51', 3),
(175, 88, 250.00, 'Available', 2, '2025-05-22 00:53:51', '2025-05-22 00:53:51', 3),
(176, 88, 250.00, 'Available', 2, '2025-05-22 00:53:51', '2025-05-22 00:53:51', 3),
(177, 89, 250.00, 'Available', 2, '2025-05-22 00:53:51', '2025-05-22 00:53:51', 3),
(178, 89, 250.00, 'Available', 2, '2025-05-22 00:53:51', '2025-05-22 00:53:51', 3),
(179, 90, 250.00, 'Available', 2, '2025-05-22 00:53:51', '2025-05-22 00:53:51', 3),
(180, 90, 250.00, 'Available', 2, '2025-05-22 00:53:51', '2025-05-22 00:53:51', 3),
(181, 91, 250.00, 'Available', 2, '2025-05-22 00:53:51', '2025-05-22 00:53:51', 3),
(182, 91, 250.00, 'Available', 2, '2025-05-22 00:53:51', '2025-05-22 00:53:51', 3),
(183, 92, 250.00, 'Available', 2, '2025-05-22 00:53:51', '2025-05-22 00:53:51', 3),
(184, 92, 250.00, 'Available', 2, '2025-05-22 00:53:51', '2025-05-22 00:53:51', 3),
(185, 93, 250.00, 'Available', 2, '2025-05-22 00:53:51', '2025-05-22 00:53:51', 3),
(186, 93, 250.00, 'Available', 2, '2025-05-22 00:53:51', '2025-05-22 00:53:51', 3),
(187, 94, 250.00, 'Available', 2, '2025-05-22 00:53:51', '2025-05-22 00:53:51', 3),
(188, 94, 250.00, 'Available', 2, '2025-05-22 00:53:51', '2025-05-22 00:53:51', 3),
(189, 95, 250.00, 'Available', 2, '2025-05-22 00:53:51', '2025-05-22 00:53:51', 3),
(190, 95, 250.00, 'Available', 2, '2025-05-22 00:53:51', '2025-05-22 00:53:51', 3),
(191, 96, 250.00, 'Available', 2, '2025-05-22 00:53:51', '2025-05-22 00:53:51', 3),
(192, 96, 250.00, 'Available', 2, '2025-05-22 00:53:51', '2025-05-22 00:53:51', 3);

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('DfyQGrRoONYelnY6peQ1p6mhm5tXLD5mQCzFAjqA', NULL, '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/136.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiZHhuMHRMeEtVa0FoUlRHWXdoMnIya1l4YXB4b29KYmswYlp2Qk1MQiI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzQ6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9yb29tcy9yZXN1bHQiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1747887102),
('IYG38TsuxokyEDGD9hiPm7NBki8c1AFi9vMbPaGD', NULL, '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/136.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiT0M1cGI5MUFybkViM1lCRllpdklFZVZrMDZBeDdHajJmREd3QVpKZyI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6Mjc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9sb2dpbiI7fX0=', 1747889954),
('qznV2ysGgzZHbwUiu1AdnkRtPkTDsK2Ug6z5D7s1', NULL, '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/136.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiZ1BIT1FWb1VxaHNkVDVKVTVMdFhPTzFySVhuNVRzUGJ0bUo5RHFPZiI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzQ6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9yb29tcy9yZXN1bHQiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1747887469);

INSERT INTO `staff` (`id`, `name`, `staffID`, `email`, `phone`, `created_at`, `updated_at`, `user_id`) VALUES
(1, 'Bob Smith', 'bob0100', 'bob0100@uniten.edu.my', '0101563402', '2025-05-14 08:59:52', '2025-05-14 08:59:52', 5);

INSERT INTO `students` (`id`, `name`, `studentID`, `email`, `phone`, `created_at`, `updated_at`, `user_id`) VALUES
(1, 'Eva Green', 'eva1234', 'eva1234@student.uniten.edu.my', '0163990212', '2025-05-14 08:33:13', '2025-05-14 08:33:13', 4);

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`, `role`) VALUES
(1, 'Admin', 'admin@uniten.edu.my', NULL, '$2y$12$OMb5cHgzLQm5LHIEZdb0R.2yoUvAa81YmJMZUi30fikbWVpfDeBCO', NULL, '2025-04-26 12:28:48', '2025-04-26 12:28:48', 'admin'),
(2, 'Student 1', 'student1@student.uniten.edu.my', NULL, '$2y$12$sdvmOdUusipZ8t.H1hxJfeY7s7OE1BBuPed4YVBuIobvcu6uEOdO2', NULL, '2025-04-28 22:15:57', '2025-04-28 22:15:57', 'student'),
(3, 'Staff 1', 'staff1@uniten.edu.my', NULL, '$2y$12$x92ckDw1ReSL5MmFi4q8N.JxsMGFwmyGNlBhTlzbUq5qIJAwOux0e', NULL, '2025-04-28 22:17:10', '2025-04-28 22:17:10', 'staff'),
(4, 'Eva Green', 'eva1234@student.uniten.edu.my', NULL, '$2y$12$9ID.pNMQv3YidI2detMEIOUuob1QJmcbANwX33K4TC3N6JYAvoEiW', NULL, '2025-05-14 08:33:13', '2025-05-14 08:33:13', 'student'),
(5, 'Bob Smith', 'bob0100@uniten.edu.my', NULL, '$2y$12$SE06OBt1JWQD6WiP.w6szuuzdTalRyPjTNRS0dEv3ZF.SCaXTUX5u', NULL, '2025-05-14 08:59:52', '2025-05-14 08:59:52', 'staff');



/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;