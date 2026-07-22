-- phpMyAdmin SQL Dump
-- version 5.0.2
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Jul 10, 2025 at 06:34 PM
-- Server version: 5.7.31
-- PHP Version: 7.3.21

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `clinic_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `appointments`
--

DROP TABLE IF EXISTS `appointments`;
CREATE TABLE IF NOT EXISTS `appointments` (
  `name` varchar(50) COLLATE utf8_persian_ci NOT NULL,
  `email` varchar(100) COLLATE utf8_persian_ci NOT NULL,
  `phone` varchar(11) COLLATE utf8_persian_ci NOT NULL,
  `date` date NOT NULL,
  `department` varchar(50) COLLATE utf8_persian_ci NOT NULL,
  `doctor` varchar(50) COLLATE utf8_persian_ci NOT NULL,
  `message` varchar(600) COLLATE utf8_persian_ci NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8 COLLATE=utf8_persian_ci;

--
-- Dumping data for table `appointments`
--

INSERT INTO `appointments` (`name`, `email`, `phone`, `date`, `department`, `doctor`, `message`) VALUES
('eliza', 'sara@gmail.com', '03216997995', '2025-04-05', 'Department 1', 'Doctor 1', 'sdfghjk'),
('eliza', 'sara@gmail.com', '03216997995', '2025-04-05', 'Department 1', 'Doctor 2', 'rxhgkxgh '),
('eliza', 'dssg@gmail.com', '03216997995', '2025-04-04', 'Department 2', 'Doctor 1', ''),
('elena', 'elena23@gmail.com', '09123456789', '2025-05-29', 'Department 4', 'Doctor 2', ''),
('elena', 'elena23@gmail.com', '09123456789', '2025-04-03', 'Department 3', 'Doctor 3', ''),
('elena', 'elena23@gmail.com', '09123456789', '2025-06-25', 'Department 4', 'Doctor 2', '');

-- --------------------------------------------------------

--
-- Table structure for table `contact_messages`
--

DROP TABLE IF EXISTS `contact_messages`;
CREATE TABLE IF NOT EXISTS `contact_messages` (
  `name` varchar(50) COLLATE utf8_persian_ci NOT NULL,
  `email` varchar(100) COLLATE utf8_persian_ci NOT NULL,
  `subject` varchar(200) COLLATE utf8_persian_ci NOT NULL,
  `message` varchar(600) COLLATE utf8_persian_ci NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8 COLLATE=utf8_persian_ci;

--
-- Dumping data for table `contact_messages`
--

INSERT INTO `contact_messages` (`name`, `email`, `subject`, `message`) VALUES
('sara ahmadi', 'sara@gmail.com', '', ''),
('eliza', 'dssg@gmail.com', '', ''),
('eliza', 'dssg@gmail.com', 'khadamat bsyar ali', 'ba tashakor az khadamt alitoon'),
('elena', 'elena23@gmail.com', 'kadr darman', 'ba tashakor az saboori kadr darman'),
('setare', 'stare@gmail.com', '-', 'ba tashakor az clinic tandis');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
CREATE TABLE IF NOT EXISTS `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) COLLATE utf8_persian_ci NOT NULL,
  `password` varchar(255) CHARACTER SET utf8mb4 DEFAULT NULL,
  `email` varchar(100) COLLATE utf8_persian_ci NOT NULL,
  `phone` varchar(20) COLLATE utf8_persian_ci NOT NULL,
  `admin` tinyint(1) DEFAULT '0',
  `has_insurance` tinyint(1) DEFAULT '0',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=27 DEFAULT CHARSET=utf8 COLLATE=utf8_persian_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `email`, `phone`, `admin`, `has_insurance`, `created_at`) VALUES
(26, 'admin', '$2y$10$pp7vC70ZjCMzwIO/Z7.pYeq00V8AzbbPK3hx7.Yg9DiAyUVS7d5X2', 'admin@gmail.com', '09123456789', 1, 0, '2025-07-10 18:16:53'),
(12, 'fff', '5555', 'sara@gmail.com', '03216997995', 0, 0, '2025-04-27 22:57:32'),
(22, 'elina', '1111', 'elina33@gmail.com', '09123456789', 0, 0, '2025-04-28 15:14:15'),
(23, 'diana', '1111', 'diana332@gmail.com', '09231456789', 0, 0, '2025-04-28 15:21:13'),
(21, 'elena23', '1111', 'elena23@gmail.com', '09123456789', 0, 0, '2025-04-28 13:45:48'),
(19, 'sara87', '1111', 'dssg@gmail.com', '03216997995', 0, 0, '2025-04-28 00:06:32'),
(20, 'wwww', '5555', 'dssg@gmail.com', '03216997995', 0, 0, '2025-04-28 12:58:41'),
(18, 'www', '4444', 'dssg@gmail.com', '03216997995', 0, 0, '2025-04-27 23:29:48');

-- --------------------------------------------------------

--
-- Table structure for table `visits`
--

DROP TABLE IF EXISTS `visits`;
CREATE TABLE IF NOT EXISTS `visits` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `visit_date` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `discount_level` int(11) DEFAULT '0',
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`)
) ENGINE=MyISAM AUTO_INCREMENT=27 DEFAULT CHARSET=utf8 COLLATE=utf8_persian_ci;

--
-- Dumping data for table `visits`
--

INSERT INTO `visits` (`id`, `user_id`, `visit_date`, `discount_level`) VALUES
(1, 1, '2025-04-26 16:56:37', 1),
(2, 3, '2025-04-26 17:01:25', 1),
(3, 6, '2025-04-26 18:31:38', 1),
(4, 6, '2025-04-26 19:25:53', 2),
(5, 6, '2025-04-26 19:26:04', 3),
(6, 6, '2025-04-26 19:26:07', 4),
(7, 6, '2025-04-26 19:26:09', 5),
(8, 6, '2025-04-26 19:26:11', 1),
(9, 6, '2025-04-27 21:50:27', 2),
(10, 6, '2025-04-27 21:56:05', 3),
(11, 6, '2025-04-27 21:56:21', 4),
(12, 6, '2025-04-27 22:58:52', 5),
(13, 6, '2025-04-27 23:02:10', 1),
(14, 6, '2025-04-27 23:05:38', 2),
(15, 6, '2025-04-27 23:07:14', 3),
(16, 6, '2025-04-27 23:08:27', 4),
(17, 12, '2025-04-27 23:14:42', 1),
(18, 18, '2025-04-27 23:32:09', 1),
(19, 19, '2025-04-28 00:06:33', 1),
(20, 20, '2025-04-28 12:58:48', 1),
(21, 21, '2025-04-28 13:45:56', 1),
(22, 21, '2025-04-28 13:46:21', 2),
(23, 22, '2025-04-28 15:14:40', 1),
(24, 23, '2025-04-28 15:21:23', 1),
(25, 23, '2025-04-28 15:21:42', 2),
(26, 26, '2025-07-10 18:17:00', 1);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
