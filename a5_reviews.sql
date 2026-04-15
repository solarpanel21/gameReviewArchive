-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Apr 19, 2025 at 01:00 AM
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
-- Table structure for table `a5_reviews`
--

CREATE TABLE `a5_reviews` (
  `review_id` int(11) NOT NULL,
  `review_creation_date` datetime NOT NULL,
  `game_name` varchar(255) NOT NULL,
  `game_review` varchar(255) NOT NULL,
  `game_rating` int(2) NOT NULL,
  `game_image_url` varchar(255) NOT NULL,
  `user_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `a5_reviews`
--

INSERT INTO `a5_reviews` (`review_id`, `review_creation_date`, `game_name`, `game_review`, `game_rating`, `game_image_url`, `user_id`) VALUES
(1, '2025-04-04 13:09:33', 'Minecraft', 'AWFUL GAME. i got stuck in a pool of water and the game didnt even tell me how to get out? then i got shot by an archered skeleton and lost all my stuff. there isnt even anything to do in this game. it just sucks.', 1, 'https://i.imgur.com/VmwjsF0.png', 2),
(2, '2025-04-04 13:09:33', 'E.T. (Atari 2600)', 'One of the greatest games ever made. The graphics hold up even to this day, and the story is rich with depth. The characters really feel like real people. A MUST-PLAY game for anyone.', 10, 'https://i.imgur.com/4bXe4gQ.jpeg', 2),
(3, '2025-04-04 13:20:24', 'Mario Kart DS', 'i like mario.', 9, 'https://i.imgur.com/T5DnJaN.jpeg', 3),
(4, '2025-04-04 13:20:24', 'No More Heroes 2: Desperate Struggle', 'its okay. didnt have enough mario in it', 5, 'https://i.imgur.com/e7PIxB7.jpeg', 3),
(5, '2025-04-04 13:29:38', 'Red Dead Redemption 2', 'Terrible game. Super boring, terrible graphics, uninteresting and unrealistic characters. This is probably one of my least favorite games I\'ve ever played. Didn\'t have any fun.', 2, 'https://i.imgur.com/qZ2Nolj.jpeg', 2),
(6, '2025-04-04 13:29:38', 'Link: The Faces of Evil', 'AMAZING. Beautifully animated cutscenes, ahead-of-its-time voice acting, and containing a vibrant and lively world to explore. Seriously in my top 5.', 10, 'https://i.imgur.com/ItX3r1N.jpeg', 2);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `a5_reviews`
--
ALTER TABLE `a5_reviews`
  ADD PRIMARY KEY (`review_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `a5_reviews`
--
ALTER TABLE `a5_reviews`
  MODIFY `review_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
