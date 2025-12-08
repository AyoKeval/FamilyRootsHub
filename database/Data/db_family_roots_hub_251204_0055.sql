-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Dec 03, 2025 at 07:30 PM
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
  `branch_name` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `founder_id` int NOT NULL,
  `token` varchar(35) COLLATE utf8mb4_general_ci NOT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_family_branches`
--

INSERT INTO `tbl_family_branches` (`id`, `branch_name`, `founder_id`, `token`, `description`, `created_at`) VALUES
(1, 'મોતીભાઈ', 1, '7d78ca08e79a163aaeadb03485a86446', 'વિપુલભાઈ દ્વારા ઉમેરો', '2025-11-26 02:07:46'),
(2, 'ઉકાભાઇ ઓઘડભાઈ', 18, '36a740df27e340e448a3b75a72983a50', 'યોગેશ નરશીભાઈ દ્વારા ઉમેરો', '2025-11-27 07:29:33'),
(3, 'dabhi', 0, 'acd467da9ad1b498b3219c3067e2fdb3', '', '2025-12-01 18:21:01'),
(4, 'પુનાણી', 0, 'fdc63f67002cb31ad81aa934481261b8', 'test', '2025-12-03 19:02:00');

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
  `name` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `last_name` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `relationship` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `mobile_no` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `email` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `gender` enum('male','female','other') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `dob` date DEFAULT NULL,
  `is_alive` enum('yes','no') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT 'yes',
  `dod` date DEFAULT NULL,
  `study` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `marital_status` enum('single','married','divorced','divorced') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'single',
  `spouse` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `marriage_date` date NOT NULL,
  `divorce_date` date NOT NULL,
  `profession` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `blood_group` varchar(5) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `address` varchar(1000) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `description` varchar(1000) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `profile_image` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=19 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_family_members`
--

INSERT INTO `tbl_family_members` (`id`, `user_id`, `branch_id`, `father_id`, `name`, `last_name`, `relationship`, `mobile_no`, `email`, `gender`, `dob`, `is_alive`, `dod`, `study`, `marital_status`, `spouse`, `marriage_date`, `divorce_date`, `profession`, `blood_group`, `address`, `description`, `profile_image`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 0, 'નાગરભાઈ ', 'મોતીભાઈ ', 'પોતે', '1234567890', 'khandlavipul8@gmail.com', 'male', '1950-11-01', 'yes', NULL, '', 'married', 'ગોદાવરીબેન', '1970-11-01', '0000-00-00', 'ખેતી', 'B+', 'સાંકડી શેરી વઢવાણ ', 'ઉમેરો વિપુલભાઈ', '', '2025-11-26 02:14:20', '2025-11-26 05:34:22'),
(2, 1, 1, 1, 'લાલજીભાઈ', 'ખાંદળા', ' પુત્ર', '9876543210', 'khandlavipul8@gmail.com', 'male', '1972-11-01', 'yes', NULL, '', 'married', 'જયાબેન', '1992-03-01', '0000-00-00', 'ખેતી', 'B+', 'સાંકડી શેરી વઢવાણ ', 'ઉમેરો વિપુલભાઈ', '', '2025-11-26 02:17:08', '2025-12-03 17:53:24'),
(3, 1, 1, 2, 'ધર્મેન્દ્રભાઈ', 'ખાંદળા', ' પુત્ર', '7405851432', 'khandlavipul8@gmail.com', 'male', '1990-11-01', 'yes', NULL, '', 'married', 'કૈલાશબેન', '1999-11-01', '0000-00-00', 'ખેતી', 'B+', 'સાંકડી શેરી વઢવાણ ', 'ઉમેરો વિપુલભાઈ', '', '2025-11-26 02:20:39', '2025-12-03 17:53:41'),
(4, 1, 1, 3, 'નીતિનભાઈ', 'ખાંદળા', ' પુત્ર', '7878877858', 'khandlavipul8@gmail.com', 'male', '2004-02-02', 'yes', NULL, 'Computer Engineer', 'single', '', '0000-00-00', '0000-00-00', ' અભ્યાસ', 'B+', 'સાંકડી શેરી વઢવાણ ', 'ઉમેરો વિપુલભાઈ', 'uploads/family/member/1764784261_69307885cee31.jpg', '2025-11-26 02:22:10', '2025-12-03 17:51:53'),
(5, 1, 1, 3, 'ભાવિનભાઈ ', 'ખાંદળા', ' પુત્ર', '7405851432', 'khandlavipul8@gmail.com', 'male', '2004-12-01', 'yes', NULL, 'Computer Engineer', '', '', '0000-00-00', '0000-00-00', ' અભ્યાસ', 'B+', 'સાંકડી શેરી વઢવાણ', 'ઉમેરો વિપુલભાઈ', '', '2025-11-26 02:23:30', '2025-12-03 17:53:15'),
(6, 1, 1, 2, 'નિલેશભાઈ ', 'ખાંદળા', ' પુત્ર', '7405851432', 'khandlavipul8@gmail.com', 'male', '1995-11-01', 'yes', NULL, '', 'single', 'સોનલબેન ', '2008-11-01', '0000-00-00', 'ખેતી', 'B+', 'સાંકડી શેરી વઢવાણ ', 'ઉમેરો વિપુલભાઈ', '', '2025-11-26 02:25:14', '2025-12-03 19:14:03'),
(8, 1, 2, 0, 'પ્રભુભાઈ ', 'ઉકાભાઇ', 'પુત્ર', '0123456789', '', 'male', '1925-07-01', 'yes', NULL, '', 'married', 'શાંતિબેન', '0000-00-00', '0000-00-00', '', '', 'સાંકડીશેરી વઢવાણ સીટી', 'Created by Yogesh', '', '2025-11-27 07:37:40', '2025-11-27 07:37:40'),
(9, 1, 2, 0, 'નરશીભાઈ', 'પ્રભુભાઈ', 'પુત્ર', '8140282264', '', 'male', '1963-01-01', 'yes', NULL, '8 Pass', 'married', 'રંજનબેન ', '0000-00-00', '0000-00-00', 'ખેતી', '', 'સાંકડીશેરી વઢવાણ સીટી', 'Created by Yogesh', '', '2025-11-27 07:47:12', '2025-11-27 07:47:12'),
(10, 1, 2, 0, 'મહાદેવભાઈ ', 'પ્રભુભાઈ ', 'પુત્ર', '9978551140', '', 'male', '1965-06-01', 'yes', NULL, '10 pass', 'married', 'મધુબેન ', '0000-00-00', '0000-00-00', 'રિટાયર્ડ શિક્ષક ', '', 'સાંકડીશેરી વઢવાણ સીટી', 'Created by yogesh', '', '2025-11-27 07:52:34', '2025-11-27 07:52:34'),
(11, 1, 2, 0, 'દિનેશભાઇ ', 'નરશીભાઈ ', 'પુત્ર', '7573036055', '', 'male', '1985-01-26', 'yes', NULL, 'MBA', 'married', 'ચંદ્રિકાબેન ', '0000-00-00', '0000-00-00', 'ધંધો', '', 'સાંકડીશેરી વઢવાણ સીટી ', 'C - Yogesh', '', '2025-11-27 07:56:45', '2025-11-27 07:56:45'),
(12, 1, 2, 0, 'યોગેશભાઈ', 'નરશીભાઈ ', 'પુત્ર', '9725586991', 'newayosoftech@gmail.com', 'male', '1987-11-22', 'yes', NULL, 'MCA', 'married', 'અંજનાબેન ', '2014-12-12', '0000-00-00', 'ધંધો સોફ્ટવેરે કંપની', 'B+', 'સાંકડીશેરી વઢવાણ સીટી', 'C - Yogesh', '', '2025-11-27 08:00:09', '2025-11-27 08:00:09'),
(13, 1, 2, 0, 'ખીમાભાઇ ', 'ઉકાભાઇ ', 'પુત્ર', '0123456789', '', 'male', '0000-00-00', 'yes', NULL, '', 'married', 'ચંપાબેન ', '0000-00-00', '0000-00-00', 'ખેતી', '', 'મોચીહાર  વઢવાણ સીટી ', 'Yogesh', '', '2025-11-27 08:02:14', '2025-11-27 08:02:14'),
(14, 1, 2, 0, 'હમીરભાઇ', 'ખીમાભાઇ ', 'પુત્ર', '9558012707', '', 'male', '0000-00-00', 'yes', NULL, '', 'married', 'કંચનબેન ', '0000-00-00', '0000-00-00', 'ખેતી', '', 'મોચીહાર  વઢવાણ સીટી ', 'Yogesh', '', '2025-11-27 08:04:08', '2025-11-27 08:04:08'),
(15, 1, 2, 0, 'રમણીકભાઇ ', 'ખીમાભાઇ', 'પુત્ર', '9265350118', '', 'male', '0000-00-00', 'yes', NULL, '10 pass', 'married', 'ચંદ્રિકાબેન ', '0000-00-00', '0000-00-00', 'ખેતી', '', 'મોચીહાર  વઢવાણ સીટી ', 'Yogesh', '', '2025-11-27 08:06:54', '2025-11-27 08:06:54'),
(16, 1, 2, 0, 'રણછોડભાઈ ', 'ખીમાભાઇ ', 'પુત્ર', '9978484435', '', 'male', '0000-00-00', 'yes', NULL, '8 Pass', 'married', 'ભાવનાબેન ', '0000-00-00', '0000-00-00', 'ખેતી', '', 'મોચીહાર  વઢવાણ સીટી ', 'Yogesh', '', '2025-11-27 08:08:59', '2025-11-27 08:08:59'),
(17, 1, 2, 0, 'દિલીપભાઈ', 'ખાંદળા', 'પુત્ર', '8401453886', '', 'male', '1987-11-22', 'yes', NULL, '7', 'single', '', '0000-00-00', '0000-00-00', 'કડિયા કામ કોન્ટ્રાક્ટર', '', 'મોચીહાર  વઢવાણ સીટી ', 'Yogesh', '', '2025-11-27 08:11:22', '2025-11-28 04:19:56'),
(18, 1, 0, 0, 'ઉકાભાઇ', 'ખાંદળા', '', '', '', '', '0000-00-00', 'yes', NULL, '', '', '', '0000-00-00', '0000-00-00', '', '', '', '', '', '2025-11-28 05:46:43', '2025-11-28 05:46:43');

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
  `relationship_type` enum('spouse','sibling','cousin','other') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL COMMENT 'spouse,sibling,cousin,other',
  `marriage_date` date DEFAULT NULL,
  `divorce_date` date DEFAULT NULL,
  `marital_status` enum('single','married','divorced','widowed') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT 'single',
  `notes` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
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
  `generation_name` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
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
  `role_name` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `role_slug` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `permissions` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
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
  `username` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `password` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `firstname` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `lastname` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `email` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `phone` varchar(15) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `gender` enum('male','female','other') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'male',
  PRIMARY KEY (`user_id`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
