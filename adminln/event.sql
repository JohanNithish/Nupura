-- phpMyAdmin SQL Dump
-- version 5.0.4
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 01, 2023 at 08:20 AM
-- Server version: 10.4.17-MariaDB
-- PHP Version: 7.4.15

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_iep080823`
--

-- --------------------------------------------------------

--
-- Table structure for table `event`
--

CREATE TABLE `event` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `hosted_by` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `start_date` datetime NOT NULL,
  `end_date` datetime NOT NULL,
  `feedback_url` text NOT NULL,
  `register_form` text NOT NULL,
  `payment_form` text NOT NULL,
  `created_by` int(11) NOT NULL,
  `created_datetime` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `event`
--

INSERT INTO `event` (`id`, `title`, `hosted_by`, `description`, `start_date`, `end_date`, `feedback_url`, `register_form`, `payment_form`, `created_by`, `created_datetime`) VALUES
(1, 'Embedded System with IoT', 'IEP Solutions', 'Two days workshop on IoT application development', '2023-07-27 00:00:00', '0000-00-00 00:00:00', '', '', '', 1001, '2023-07-26 21:28:39'),
(2, '1', '2', '3', '2023-07-28 00:00:00', '0000-00-00 00:00:00', '', '', '', 1001, '2023-07-27 13:45:52'),
(3, 'Robotic Session', 'IEP Solutions', 'Two days workshop on IoT application development', '2023-07-29 00:00:00', '0000-00-00 00:00:00', 'https://workspace.google.com/intl/en_in/lp/forms/?utm_source=google&utm_medium=cpc&utm_campaign=1605214-Workspace-APAC-IN-en-BKWS-EXA-LV&utm_content=text-ad-none-none-DEV_c-CRE_608741536706-ADGP_Hybrid%20%7C%20BKWS%20-%20EXA%20%7C%20Txt_Forms-KWID_43700071933242224-kwd-368408877320&userloc_1007810-network_g=&utm_term=KW_google%20register%20form&gad=1&gclid=EAIaIQobChMIsbDSibWxgAMVkEp9Ch3CYAT_EAAYASAAEgKgKvD_BwE&gclsrc=aw.ds', '', '', 1001, '2023-07-28 18:05:45'),
(6, 'sad', 'sad', 'sad', '2023-08-10 00:00:00', '0000-00-00 00:00:00', 'test.com', '', '', 1001, '2023-08-08 11:11:28'),
(7, 'sad', 'sad', 'sd', '2023-08-11 00:00:00', '0000-00-00 00:00:00', 'sad', '', '', 1001, '2023-08-08 11:12:51'),
(8, 'test re', 'Sujith', '1sadsad', '2023-08-15 00:00:00', '0000-00-00 00:00:00', 'feedback.com', 'register.com', 'payment.com', 1001, '2023-08-08 11:54:51'),
(9, 'asd', 'sad', 'sad', '2023-08-01 00:00:00', '0000-00-00 00:00:00', 'sad', 'asd', 'asd', 1001, '2023-08-08 13:51:14'),
(10, 'sad', 'sd', 'sad', '2023-08-16 00:00:00', '0000-00-00 00:00:00', 'sad', 'sad', 'sad', 1001, '2023-08-08 13:52:13'),
(11, 'ds', 'dsf', 'sdf', '2023-09-05 00:00:00', '0000-00-00 00:00:00', 'sdf', 'sdf', 'sdf', 1001, '2023-09-01 11:44:38');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `event`
--
ALTER TABLE `event`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `event`
--
ALTER TABLE `event`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
