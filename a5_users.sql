-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Apr 19, 2025 at 01:04 AM
-- Server version: 10.11.5-MariaDB-1:10.11.5+maria~ubu2004-log
-- PHP Version: 8.2.7

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `dbNb7dPrhPc8`
--

-- --------------------------------------------------------

--
-- Table structure for table `a5_users`
--

CREATE TABLE `a5_users` (
  `userid` int(11) NOT NULL,
  `username` varchar(32) NOT NULL,
  `password` varchar(32) NOT NULL,
  `first_name` varchar(32) NOT NULL,
  `last_name` varchar(32) NOT NULL,
  `access_level` varchar(32) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `a5_users`
--

INSERT INTO `a5_users` (`userid`, `username`, `password`, `first_name`, `last_name`, `access_level`) VALUES
(1, 'admin', '21232f297a57a5a743894a0e4a801fc3', 'William', 'Afton', 'admin'),
(2, 'review', '1c67665285fb6a7d761414e12578e574', 'Jeremy', 'Fitzgerald', 'reviewer'),
(3, 'review2', '6caed6c4225a277d134a7c483b77d972', 'Mike', 'Schmidt', 'reviewer'),
(4, 'review3', 'c1861388314c5c4ec2d0394d006a450a', 'Charles', 'Orpington', 'reviewer');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `a5_users`
--
ALTER TABLE `a5_users`
  ADD PRIMARY KEY (`userid`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `a5_users`
--
ALTER TABLE `a5_users`
  MODIFY `userid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
