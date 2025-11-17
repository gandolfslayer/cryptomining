-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Jun 29, 2025 at 03:58 PM
-- Server version: 10.6.22-MariaDB-cll-lve-log
-- PHP Version: 8.3.22

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `tonpay_miner_beta`
--

-- --------------------------------------------------------

--
-- Table structure for table `beta_ban`
--

CREATE TABLE `beta_ban` (
  `ip_or_acc` varchar(500) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `beta_ban`
--

INSERT INTO `beta_ban` (`ip_or_acc`) VALUES
('12.0.0.0'),
('0000-0000-0000');

-- --------------------------------------------------------

--
-- Table structure for table `beta_claim`
--

CREATE TABLE `beta_claim` (
  `b_id` int(11) NOT NULL,
  `b_acc` varchar(500) NOT NULL,
  `b_amount` varchar(210) NOT NULL,
  `b_date` varchar(500) NOT NULL DEFAULT current_timestamp()
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `beta_record`
--

CREATE TABLE `beta_record` (
  `id` int(11) NOT NULL,
  `ip` varchar(500) NOT NULL,
  `date` varchar(500) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `beta_claim`
--
ALTER TABLE `beta_claim`
  ADD PRIMARY KEY (`b_id`);

--
-- Indexes for table `beta_record`
--
ALTER TABLE `beta_record`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `beta_claim`
--
ALTER TABLE `beta_claim`
  MODIFY `b_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `beta_record`
--
ALTER TABLE `beta_record`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
