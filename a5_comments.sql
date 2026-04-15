-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Apr 19, 2025 at 12:59 AM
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
-- Table structure for table `a5_comments`
--

CREATE TABLE `a5_comments` (
  `user_id` int(11) NOT NULL,
  `review_id` int(11) NOT NULL,
  `comment_id` int(11) NOT NULL,
  `comment` varchar(255) NOT NULL,
  `comment_creation_date` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `a5_comments`
--

INSERT INTO `a5_comments` (`user_id`, `review_id`, `comment_id`, `comment`, `comment_creation_date`) VALUES
(1, 1, 1, 'Sorry to be a \"detractor\" but maybe you\'re just bad at the game.', '2025-04-18 20:37:57'),
(2, 1, 2, 'Disagree', '2025-04-18 20:38:45'),
(2, 4, 3, 'I think it had too much mario in it', '2025-04-18 20:39:40'),
(1, 4, 4, 'I think it had an okay amount of mario', '2025-04-18 20:46:44'),
(1, 2, 5, 'good opinion.', '2025-04-18 20:47:09'),
(3, 4, 6, 'hey guys, looks like this argument about mario is getting pretty heated. make sure not to get to angry and to always follow the Community Guidelines.', '2025-04-18 20:51:50'),
(3, 2, 7, 'dude. seriously? seriously? this is the WORST. GAME. EVER. Except maybe for \"Gwimbly: Definitive Remastered Enhanced Extended Edition DX 4K (Anniversary Director’s Cut)\"', '2025-04-18 20:54:57'),
(3, 1, 8, 'i love minecraft i love placing blocks', '2025-04-18 20:55:36'),
(2, 4, 9, 'wow admin censorship??? this is literally just like that book by jorjor well', '2025-04-18 20:56:31'),
(2, 2, 10, 'Mike Schmidt do you have good taste in anything???? both of the games you\'re talking about are masterpieces bro', '2025-04-18 20:57:12'),
(1, 1, 11, 'yup', '2025-04-18 20:58:15'),
(1, 4, 12, 'yeah I think it was called 1987', '2025-04-18 20:58:50');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `a5_comments`
--
ALTER TABLE `a5_comments`
  ADD PRIMARY KEY (`comment_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `a5_comments`
--
ALTER TABLE `a5_comments`
  MODIFY `comment_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
