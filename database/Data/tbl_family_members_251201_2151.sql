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
-- Table structure for table `tbl_family_members`
--

CREATE TABLE `tbl_family_members` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `branch_id` int(11) NOT NULL,
  `father_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `last_name` varchar(100) NOT NULL,
  `relationship` varchar(50) NOT NULL,
  `mobile_no` varchar(20) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `gender` enum('male','female','other') NOT NULL,
  `dob` date DEFAULT NULL,
  `is_alive` enum('yes','no') DEFAULT 'yes',
  `dod` date DEFAULT NULL,
  `study` varchar(50) NOT NULL,
  `marital_status` enum('single','married','divorced','divorced') NOT NULL DEFAULT 'single',
  `spouse` varchar(100) NOT NULL,
  `marriage_date` date NOT NULL,
  `divorce_date` date NOT NULL,
  `profession` varchar(100) NOT NULL,
  `blood_group` varchar(5) NOT NULL,
  `address` varchar(1000) DEFAULT NULL,
  `description` varchar(1000) NOT NULL,
  `profile_image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_family_members`
--

INSERT INTO `tbl_family_members` (`id`, `user_id`, `branch_id`, `father_id`, `name`, `last_name`, `relationship`, `mobile_no`, `email`, `gender`, `dob`, `is_alive`, `dod`, `study`, `marital_status`, `spouse`, `marriage_date`, `divorce_date`, `profession`, `blood_group`, `address`, `description`, `profile_image`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 0, 'નાગરભાઈ ', 'મોતીભાઈ ', 'પોતે', '1234567890', 'khandlavipul8@gmail.com', 'male', '1950-11-01', 'yes', NULL, '', 'married', 'ગોદાવરીબેન', '1970-11-01', '0000-00-00', 'ખેતી', 'B+', 'સાંકડી શેરી વઢવાણ ', 'ઉમેરો વિપુલભાઈ', '', '2025-11-26 07:44:20', '2025-11-26 11:04:22'),
(2, 1, 1, 0, 'લાલજીભાઈ', '', ' પુત્ર', '9876543210', 'khandlavipul8@gmail.com', 'male', '1972-11-01', 'yes', NULL, '', 'married', 'જયાબેન', '1992-03-01', '0000-00-00', 'ખેતી', 'B+', 'સાંકડી શેરી વઢવાણ ', 'ઉમેરો વિપુલભાઈ', '', '2025-11-26 07:47:08', '2025-11-26 11:04:30'),
(3, 1, 1, 0, 'ધર્મેન્દ્રભાઈ', '', ' પુત્ર', '7405851432', 'khandlavipul8@gmail.com', 'male', '1990-11-01', 'yes', NULL, '', 'married', 'કૈલાશબેન', '1999-11-01', '0000-00-00', 'ખેતી', 'B+', 'સાંકડી શેરી વઢવાણ ', 'ઉમેરો વિપુલભાઈ', '', '2025-11-26 07:50:39', '2025-11-26 07:50:39'),
(4, 1, 1, 0, 'નીતિનભાઈ', 'ખાંદળા', ' પુત્ર', '7878877858', 'khandlavipul8@gmail.com', 'male', '2003-11-04', 'yes', NULL, 'Computer Engineer', '', '', '0000-00-00', '0000-00-00', ' અભ્યાસ', 'B+', 'સાંકડી શેરી વઢવાણ ', 'ઉમેરો વિપુલભાઈ', '', '2025-11-26 07:52:10', '2025-11-27 19:11:03'),
(5, 1, 1, 0, 'ભાવિનભાઈ ', '', ' પુત્ર', '7405851432', 'khandlavipul8@gmail.com', 'male', '2004-12-01', 'yes', NULL, 'Computer Engineer', '', '', '0000-00-00', '0000-00-00', ' અભ્યાસ', 'B+', 'સાંકડી શેરી વઢવાણ', 'ઉમેરો વિપુલભાઈ', '', '2025-11-26 07:53:30', '2025-11-26 07:53:30'),
(6, 1, 1, 0, 'નિલેશભાઈ ', '', ' પુત્ર', '7405851432', 'khandlavipul8@gmail.com', 'male', '1995-11-01', 'yes', NULL, '', 'married', 'સોનલબેન ', '2008-11-01', '0000-00-00', 'ખેતી', 'B+', 'સાંકડી શેરી વઢવાણ ', 'ઉમેરો વિપુલભાઈ', '', '2025-11-26 07:55:14', '2025-11-26 07:55:14'),
(7, 1, 1, 0, 'તુષારભાઈ', '', ' પુત્ર', '7405851432', 'khandlavipul8@gmail.com', 'male', '2013-10-01', 'yes', NULL, '6 std', '', '', '0000-00-00', '0000-00-00', ' અભ્યાસ', 'B+', 'સાંકડી શેરી વઢવાણ ', 'ઉમેરો વિપુલભાઈ', '', '2025-11-26 07:57:55', '2025-11-26 11:00:36'),
(8, 1, 2, 0, 'પ્રભુભાઈ ', 'ઉકાભાઇ', 'પુત્ર', '0123456789', '', 'male', '1925-07-01', 'yes', NULL, '', 'married', 'શાંતિબેન', '0000-00-00', '0000-00-00', '', '', 'સાંકડીશેરી વઢવાણ સીટી', 'Created by Yogesh', '', '2025-11-27 13:07:40', '2025-11-27 13:07:40'),
(9, 1, 2, 0, 'નરશીભાઈ', 'પ્રભુભાઈ', 'પુત્ર', '8140282264', '', 'male', '1963-01-01', 'yes', NULL, '8 Pass', 'married', 'રંજનબેન ', '0000-00-00', '0000-00-00', 'ખેતી', '', 'સાંકડીશેરી વઢવાણ સીટી', 'Created by Yogesh', '', '2025-11-27 13:17:12', '2025-11-27 13:17:12'),
(10, 1, 2, 0, 'મહાદેવભાઈ ', 'પ્રભુભાઈ ', 'પુત્ર', '9978551140', '', 'male', '1965-06-01', 'yes', NULL, '10 pass', 'married', 'મધુબેન ', '0000-00-00', '0000-00-00', 'રિટાયર્ડ શિક્ષક ', '', 'સાંકડીશેરી વઢવાણ સીટી', 'Created by yogesh', '', '2025-11-27 13:22:34', '2025-11-27 13:22:34'),
(11, 1, 2, 0, 'દિનેશભાઇ ', 'નરશીભાઈ ', 'પુત્ર', '7573036055', '', 'male', '1985-01-26', 'yes', NULL, 'MBA', 'married', 'ચંદ્રિકાબેન ', '0000-00-00', '0000-00-00', 'ધંધો', '', 'સાંકડીશેરી વઢવાણ સીટી ', 'C - Yogesh', '', '2025-11-27 13:26:45', '2025-11-27 13:26:45'),
(12, 1, 2, 0, 'યોગેશભાઈ', 'નરશીભાઈ ', 'પુત્ર', '9725586991', 'newayosoftech@gmail.com', 'male', '1987-11-22', 'yes', NULL, 'MCA', 'married', 'અંજનાબેન ', '2014-12-12', '0000-00-00', 'ધંધો સોફ્ટવેરે કંપની', 'B+', 'સાંકડીશેરી વઢવાણ સીટી', 'C - Yogesh', '', '2025-11-27 13:30:09', '2025-11-27 13:30:09'),
(13, 1, 2, 0, 'ખીમાભાઇ ', 'ઉકાભાઇ ', 'પુત્ર', '0123456789', '', 'male', '0000-00-00', 'yes', NULL, '', 'married', 'ચંપાબેન ', '0000-00-00', '0000-00-00', 'ખેતી', '', 'મોચીહાર  વઢવાણ સીટી ', 'Yogesh', '', '2025-11-27 13:32:14', '2025-11-27 13:32:14'),
(14, 1, 2, 0, 'હમીરભાઇ', 'ખીમાભાઇ ', 'પુત્ર', '9558012707', '', 'male', '0000-00-00', 'yes', NULL, '', 'married', 'કંચનબેન ', '0000-00-00', '0000-00-00', 'ખેતી', '', 'મોચીહાર  વઢવાણ સીટી ', 'Yogesh', '', '2025-11-27 13:34:08', '2025-11-27 13:34:08'),
(15, 1, 2, 0, 'રમણીકભાઇ ', 'ખીમાભાઇ', 'પુત્ર', '9265350118', '', 'male', '0000-00-00', 'yes', NULL, '10 pass', 'married', 'ચંદ્રિકાબેન ', '0000-00-00', '0000-00-00', 'ખેતી', '', 'મોચીહાર  વઢવાણ સીટી ', 'Yogesh', '', '2025-11-27 13:36:54', '2025-11-27 13:36:54'),
(16, 1, 2, 0, 'રણછોડભાઈ ', 'ખીમાભાઇ ', 'પુત્ર', '9978484435', '', 'male', '0000-00-00', 'yes', NULL, '8 Pass', 'married', 'ભાવનાબેન ', '0000-00-00', '0000-00-00', 'ખેતી', '', 'મોચીહાર  વઢવાણ સીટી ', 'Yogesh', '', '2025-11-27 13:38:59', '2025-11-27 13:38:59'),
(17, 1, 2, 0, 'દિલીપભાઈ', 'ખાંદળા', 'પુત્ર', '8401453886', '', 'male', '1987-11-22', 'yes', NULL, '7', 'single', '', '0000-00-00', '0000-00-00', 'કડિયા કામ કોન્ટ્રાક્ટર', '', 'મોચીહાર  વઢવાણ સીટી ', 'Yogesh', '', '2025-11-27 13:41:22', '2025-11-28 09:49:56'),
(18, 1, 0, 0, 'ઉકાભાઇ', 'ખાંદળા', '', '', '', '', '0000-00-00', 'yes', NULL, '', '', '', '0000-00-00', '0000-00-00', '', '', '', '', '', '2025-11-28 11:16:43', '2025-11-28 11:16:43');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `tbl_family_members`
--
ALTER TABLE `tbl_family_members`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `tbl_family_members`
--
ALTER TABLE `tbl_family_members`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
