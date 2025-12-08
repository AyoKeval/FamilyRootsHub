-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Nov 14, 2025 at 03:00 AM
-- Server version: 9.1.0
-- PHP Version: 8.3.14

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_family_roots_hub`
--

-- --------------------------------------------------------

--
-- Table structure for table `tbl_branch_members`
--

DROP TABLE IF EXISTS `tbl_branch_members`;
CREATE TABLE IF NOT EXISTS `tbl_branch_members` (
  `id` int NOT NULL AUTO_INCREMENT,
  `branch_id` int NOT NULL,
  `member_id` int NOT NULL,
  `generation_level` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_branch_member` (`branch_id`,`member_id`),
  KEY `idx_generation` (`generation_level`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_family_branches`
--

DROP TABLE IF EXISTS `tbl_family_branches`;
CREATE TABLE IF NOT EXISTS `tbl_family_branches` (
  `id` int NOT NULL AUTO_INCREMENT,
  `branch_name` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `founder_id` int NOT NULL,
  `description` text COLLATE utf8mb4_general_ci,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_family_branches`
--

INSERT INTO `tbl_family_branches` (`id`, `branch_name`, `founder_id`, `description`, `created_at`) VALUES
(2, 'Punani', 2, 'jemabhai is founder of the punani family', '2025-11-10 19:14:32'),
(3, 'Khandala', 10, 'Unknown founder', '2025-11-12 17:27:45');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_family_members`
--

DROP TABLE IF EXISTS `tbl_family_members`;
CREATE TABLE IF NOT EXISTS `tbl_family_members` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `branch_id` int NOT NULL,
  `father_id` int NOT NULL,
  `name` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `last_name` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `relationship` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `mobile_no` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `email` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `gender` enum('male','female','other') COLLATE utf8mb4_general_ci NOT NULL,
  `dob` date DEFAULT NULL,
  `is_alive` enum('yes','no') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT 'yes',
  `dod` date DEFAULT NULL,
  `study` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `marital_status` enum('single','married','divorced','divorced') COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'single',
  `spouse` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `marriage_date` date NOT NULL,
  `divorce_date` date NOT NULL,
  `profession` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `blood_group` varchar(5) COLLATE utf8mb4_general_ci NOT NULL,
  `address` varchar(1000) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `description` varchar(1000) COLLATE utf8mb4_general_ci NOT NULL,
  `profile_image` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_family_members`
--

INSERT INTO `tbl_family_members` (`id`, `user_id`, `branch_id`, `father_id`, `name`, `last_name`, `relationship`, `mobile_no`, `email`, `gender`, `dob`, `is_alive`, `dod`, `study`, `marital_status`, `spouse`, `marriage_date`, `divorce_date`, `profession`, `blood_group`, `address`, `description`, `profile_image`, `created_at`, `updated_at`) VALUES
(0, 1, 1, 0, 'unknown', '0', 'self', '9898989898', 'unknown@gmail.com', 'male', '1900-01-01', 'no', '1980-01-01', '0', 'married', '', '0000-00-00', '0000-00-00', '', '', NULL, '', '', '2025-11-12 17:30:59', '2025-11-13 16:15:15'),
(2, 1, 2, 0, 'Jemabhai', 'Punani', 'self', '', '', 'male', '2021-11-01', 'no', '2021-11-01', '0', 'married', '', '0000-00-00', '0000-00-00', 'Farmer', 'AB+', 'shiyani pol wadhwan', 'our data', 'uploads/family/member/1763050580_69160454a4d9c.jpg', '2025-11-10 19:13:53', '2025-11-13 16:16:20'),
(6, 1, 2, 0, 'Girdharbhai', 'Punani', 'son', '8460261529', '-', 'male', '0000-00-00', 'yes', NULL, '4th', 'married', 'Champaben', '2025-11-11', '0000-00-00', 'Farmer', 'B-', 'shiyani pol wadhwan', 'my data', '', '2025-11-11 19:08:44', '2025-11-13 16:28:08'),
(7, 1, 2, 0, 'Bhagvanbhai', 'Punani', 'son', '1234567890', 'adasda@gmail.com', 'male', '2024-08-03', 'no', '2024-08-03', '10th', 'married', 'Pachuben', '0000-00-00', '0000-00-00', 'Farmer', 'A+', 'shiyani pol wadhwan', 'my data', '', '2025-11-12 16:01:41', '2025-11-12 17:49:25'),
(8, 1, 2, 0, 'Arvindbhai', 'Punani', 'son', '', '', '', '0000-00-00', 'yes', NULL, '8th', 'married', 'Jayaben', '0000-00-00', '0000-00-00', 'Farmer', 'A+', 'shiyani pol wadhwan', 'my data', '', '2025-11-12 16:34:18', '2025-11-12 17:49:31'),
(10, 1, 3, 0, 'Narshihbhai', 'Khandala', 'self', '', '', 'male', '0000-00-00', 'yes', NULL, '', 'married', '', '0000-00-00', '0000-00-00', '', '', '', '', 'uploads/family/member/1763051060_69160634e8819.jpg', '2025-11-12 17:32:20', '2025-11-13 16:24:20'),
(11, 1, 3, 0, 'Yogeshbhai', 'Khandala', 'son', '1234567890', 'adasda@gmail.com', 'male', '0000-00-00', 'yes', NULL, 'B.Com', 'married', 'bhabhi', '0000-00-00', '0000-00-00', '', 'O-', '', '', '', '2025-11-12 17:40:38', '2025-11-12 17:49:59');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_family_relationships`
--

DROP TABLE IF EXISTS `tbl_family_relationships`;
CREATE TABLE IF NOT EXISTS `tbl_family_relationships` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `person1_id` int NOT NULL COMMENT 'male',
  `person2_id` int NOT NULL COMMENT 'female',
  `relationship_type` enum('spouse','sibling','cousin','other') COLLATE utf8mb4_general_ci NOT NULL COMMENT 'spouse,sibling,cousin,other',
  `marriage_date` date DEFAULT NULL,
  `divorce_date` date DEFAULT NULL,
  `marital_status` enum('single','married','divorced','widowed') COLLATE utf8mb4_general_ci DEFAULT 'single',
  `notes` text COLLATE utf8mb4_general_ci,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_relationship` (`person1_id`,`person2_id`),
  KEY `idx_type` (`relationship_type`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_generations`
--

DROP TABLE IF EXISTS `tbl_generations`;
CREATE TABLE IF NOT EXISTS `tbl_generations` (
  `id` int NOT NULL AUTO_INCREMENT,
  `branch_id` int NOT NULL,
  `generation_number` int NOT NULL,
  `generation_name` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_branch_gen` (`branch_id`,`generation_number`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_roles`
--

DROP TABLE IF EXISTS `tbl_roles`;
CREATE TABLE IF NOT EXISTS `tbl_roles` (
  `role_id` int NOT NULL AUTO_INCREMENT,
  `role_name` varchar(20) COLLATE utf8mb4_general_ci NOT NULL,
  `role_slug` varchar(20) COLLATE utf8mb4_general_ci NOT NULL,
  `permissions` varchar(200) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `modified_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`role_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_users`
--

DROP TABLE IF EXISTS `tbl_users`;
CREATE TABLE IF NOT EXISTS `tbl_users` (
  `user_id` int NOT NULL AUTO_INCREMENT,
  `role_id` int NOT NULL DEFAULT '3',
  `username` varchar(20) COLLATE utf8mb4_general_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `firstname` varchar(20) COLLATE utf8mb4_general_ci NOT NULL,
  `lastname` varchar(20) COLLATE utf8mb4_general_ci NOT NULL,
  `email` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `phone` varchar(15) COLLATE utf8mb4_general_ci NOT NULL,
  `gender` enum('male','female','other') COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'male',
  PRIMARY KEY (`user_id`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
