-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 02, 2025 at 06:00 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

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

CREATE TABLE `tbl_branch_members` (
  `id` int(11) NOT NULL,
  `branch_id` int(11) NOT NULL,
  `member_id` int(11) NOT NULL,
  `generation_level` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_family_branches`
--

CREATE TABLE `tbl_family_branches` (
  `id` int(11) NOT NULL,
  `branch_name` varchar(100) NOT NULL,
  `founder_id` int(11) NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_family_members`
--

CREATE TABLE `tbl_family_members` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `father_id` int(11) DEFAULT NULL,
  `mother_id` int(11) DEFAULT NULL,
  `gender` enum('male','female','other') NOT NULL,
  `dob` date DEFAULT NULL,
  `dod` date DEFAULT NULL,
  `is_alive` enum('yes','no') DEFAULT 'yes',
  `phone` varchar(20) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `occupation` varchar(100) DEFAULT NULL,
  `profile_image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_family_members`
--

INSERT INTO `tbl_family_members` (`id`, `user_id`, `name`, `father_id`, `mother_id`, `gender`, `dob`, `dod`, `is_alive`, `phone`, `email`, `address`, `occupation`, `profile_image`, `created_at`, `updated_at`) VALUES
(1, 1, 'hada', 0, 0, 'male', '0000-00-00', '0000-00-00', 'no', '', '', '', '', '', '2025-11-02 00:47:22', '2025-11-02 00:58:00'),
(2, 1, 'pachan', 1, 0, 'male', '0000-00-00', '0000-00-00', 'no', '', '', '', '', '', '2025-11-02 00:53:57', '2025-11-02 00:57:55'),
(3, 1, 'lakha', 2, 0, 'male', '0000-00-00', '0000-00-00', 'no', '', '', '', '', '', '2025-11-02 00:55:33', '2025-11-02 00:55:33'),
(4, 1, 'kama', 3, 0, 'male', '0000-00-00', '0000-00-00', 'no', '', '', '', '', '', '2025-11-02 00:58:28', '2025-11-02 00:58:28'),
(5, 1, 'sundar', 4, 0, 'male', '0000-00-00', '0000-00-00', 'no', '', '', '', '', '', '2025-11-02 00:58:54', '2025-11-02 00:58:54'),
(6, 1, 'chhagan', 5, 0, 'male', '0000-00-00', '0000-00-00', 'no', '', '', '', '', '', '2025-11-02 00:59:14', '2025-11-02 00:59:14'),
(7, 1, 'jema', 6, 0, 'male', '0000-00-00', '0000-00-00', 'no', '', '', '', '', '', '2025-11-02 00:59:34', '2025-11-02 00:59:34'),
(8, 1, 'bhagvan', 7, 0, 'male', '0000-00-00', '0000-00-00', 'no', '', '', '', '', '', '2025-11-02 09:01:45', '2025-11-02 09:01:45'),
(9, 1, 'pachu', 0, 0, 'female', '0000-00-00', '0000-00-00', 'yes', '', '', '', '', '', '2025-11-02 09:03:29', '2025-11-02 09:03:29'),
(10, 1, 'girdhar', 7, 0, 'male', '0000-00-00', '0000-00-00', 'yes', '', '', '', '', '', '2025-11-02 09:04:02', '2025-11-02 09:04:02'),
(11, 1, 'champa', 0, 0, 'female', '0000-00-00', '0000-00-00', 'yes', '', '', '', '', '', '2025-11-02 09:04:19', '2025-11-02 09:04:19'),
(12, 1, 'arvind', 7, 0, 'male', '0000-00-00', '0000-00-00', 'yes', '', '', '', '', '', '2025-11-02 09:04:36', '2025-11-02 09:04:36'),
(13, 1, 'jaya', 0, 0, 'female', '0000-00-00', '0000-00-00', 'yes', '', '', '', '', '', '2025-11-02 09:04:50', '2025-11-02 09:04:50'),
(14, 1, 'suresh', 8, 9, 'male', '0000-00-00', '0000-00-00', 'yes', '', '', '', '', '', '2025-11-02 09:06:20', '2025-11-02 09:06:20'),
(15, 1, 'baldev', 8, 9, 'male', '0000-00-00', '0000-00-00', 'yes', '', '', '', '', '', '2025-11-02 09:06:41', '2025-11-02 09:06:41'),
(16, 1, 'yogesh', 10, 11, 'male', '0000-00-00', '0000-00-00', 'yes', '', '', '', '', '', '2025-11-02 09:07:05', '2025-11-02 09:07:05'),
(17, 1, 'harsad', 12, 13, 'male', '0000-00-00', '0000-00-00', 'yes', '', '', '', '', '', '2025-11-02 09:07:25', '2025-11-02 09:07:25'),
(18, 1, 'sanjay', 12, 13, 'male', '0000-00-00', '0000-00-00', 'yes', '', '', '', '', '', '2025-11-02 09:07:37', '2025-11-02 09:07:37'),
(19, 1, 'keval', 16, 0, 'male', '0000-00-00', '0000-00-00', 'yes', '', '', '', '', '', '2025-11-02 09:08:20', '2025-11-02 09:08:20'),
(20, 1, 'vinay', 14, 23, 'male', '0000-00-00', '0000-00-00', 'yes', '', '', '', '', '', '2025-11-02 09:08:37', '2025-11-02 13:26:17'),
(21, 1, 'anant', 17, 0, 'male', '0000-00-00', '0000-00-00', 'yes', '', '', '', '', '', '2025-11-02 09:09:24', '2025-11-02 09:09:24'),
(22, 1, 'yash', 15, 0, 'male', '0000-00-00', '0000-00-00', 'yes', '', '', '', '', '', '2025-11-02 09:09:44', '2025-11-02 09:09:44'),
(23, 1, 'rama', 0, 0, 'female', '0000-00-00', '0000-00-00', 'yes', '', '', '', '', '', '2025-11-02 13:26:03', '2025-11-02 13:26:03');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_family_relationships`
--

CREATE TABLE `tbl_family_relationships` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `person1_id` int(11) NOT NULL COMMENT 'male',
  `person2_id` int(11) NOT NULL COMMENT 'female',
  `relationship_type` enum('spouse','sibling','cousin','other') NOT NULL COMMENT 'spouse,sibling,cousin,other',
  `marriage_date` date DEFAULT NULL,
  `divorce_date` date DEFAULT NULL,
  `marital_status` enum('single','married','divorced','widowed') DEFAULT 'single',
  `notes` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_family_relationships`
--

INSERT INTO `tbl_family_relationships` (`id`, `user_id`, `person1_id`, `person2_id`, `relationship_type`, `marriage_date`, `divorce_date`, `marital_status`, `notes`, `created_at`) VALUES
(4, 1, 10, 11, 'spouse', '0000-00-00', '0000-00-00', 'married', '', '2025-11-02 14:50:02');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_generations`
--

CREATE TABLE `tbl_generations` (
  `id` int(11) NOT NULL,
  `branch_id` int(11) NOT NULL,
  `generation_number` int(11) NOT NULL,
  `generation_name` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_roles`
--

CREATE TABLE `tbl_roles` (
  `role_id` int(11) NOT NULL,
  `role_name` varchar(20) NOT NULL,
  `role_slug` varchar(20) NOT NULL,
  `permissions` varchar(200) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `modified_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_roles`
--

INSERT INTO `tbl_roles` (`role_id`, `role_name`, `role_slug`, `permissions`, `created_at`, `modified_at`) VALUES
(1, 'Super Admin', 'super-admin', NULL, '2025-10-20 14:01:00', '2025-10-20 14:01:00'),
(2, 'Admin', 'admin', NULL, '2025-10-20 14:08:45', '2025-10-20 14:08:45'),
(3, 'User', 'user', NULL, '2025-10-20 14:09:09', '2025-10-20 14:09:09');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_users`
--

CREATE TABLE `tbl_users` (
  `user_id` int(11) NOT NULL,
  `role_id` int(2) NOT NULL DEFAULT 3,
  `username` varchar(20) NOT NULL,
  `password` varchar(255) NOT NULL,
  `firstname` varchar(20) NOT NULL,
  `lastname` varchar(20) NOT NULL,
  `email` varchar(50) NOT NULL,
  `phone` varchar(15) NOT NULL,
  `gender` enum('male','female','other') NOT NULL DEFAULT 'male'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_users`
--

INSERT INTO `tbl_users` (`user_id`, `role_id`, `username`, `password`, `firstname`, `lastname`, `email`, `phone`, `gender`) VALUES
(1, 3, 'KevalPunani', '111111', 'Keval', 'Punani', 'kevalpunani4147@gmail.com', '9316734225', 'male');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `tbl_branch_members`
--
ALTER TABLE `tbl_branch_members`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_branch_member` (`branch_id`,`member_id`),
  ADD KEY `idx_generation` (`generation_level`);

--
-- Indexes for table `tbl_family_branches`
--
ALTER TABLE `tbl_family_branches`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_family_members`
--
ALTER TABLE `tbl_family_members`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_father` (`father_id`),
  ADD KEY `idx_mother` (`mother_id`),
  ADD KEY `idx_name` (`name`);

--
-- Indexes for table `tbl_family_relationships`
--
ALTER TABLE `tbl_family_relationships`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_relationship` (`person1_id`,`person2_id`),
  ADD KEY `idx_type` (`relationship_type`);

--
-- Indexes for table `tbl_generations`
--
ALTER TABLE `tbl_generations`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_branch_gen` (`branch_id`,`generation_number`);

--
-- Indexes for table `tbl_roles`
--
ALTER TABLE `tbl_roles`
  ADD PRIMARY KEY (`role_id`);

--
-- Indexes for table `tbl_users`
--
ALTER TABLE `tbl_users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `tbl_branch_members`
--
ALTER TABLE `tbl_branch_members`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_family_branches`
--
ALTER TABLE `tbl_family_branches`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_family_members`
--
ALTER TABLE `tbl_family_members`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `tbl_family_relationships`
--
ALTER TABLE `tbl_family_relationships`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `tbl_generations`
--
ALTER TABLE `tbl_generations`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_roles`
--
ALTER TABLE `tbl_roles`
  MODIFY `role_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `tbl_users`
--
ALTER TABLE `tbl_users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
