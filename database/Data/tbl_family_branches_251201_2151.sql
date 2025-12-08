-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 01, 2025 at 08:21 AM
-- Server version: 10.11.13-MariaDB
-- PHP Version: 8.4.14

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `ayosoft1_db_family_roots_hub`
--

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

--
-- Dumping data for table `tbl_family_branches`
--

INSERT INTO `tbl_family_branches` (`id`, `branch_name`, `founder_id`, `description`, `created_at`) VALUES
(1, 'મોતીભાઈ', 1, 'વિપુલભાઈ દ્વારા ઉમેરો', '2025-11-26 07:37:46'),
(2, 'ઉકાભાઇ ઓઘડભાઈ', 18, 'યોગેશ નરશીભાઈ દ્વારા ઉમેરો', '2025-11-27 12:59:33');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `tbl_family_branches`
--
ALTER TABLE `tbl_family_branches`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `tbl_family_branches`
--
ALTER TABLE `tbl_family_branches`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
