-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 02, 2025 at 07:08 PM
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
-- Database: `sound_portal`
--

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `type` enum('year','artist','album','language','genre') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `type`) VALUES
(1, '2024', 'year'),
(2, '2023', 'year'),
(3, 'Taylor Swift', 'artist'),
(4, 'Adele', 'artist'),
(5, 'Pop', 'genre'),
(6, 'Rock', 'genre'),
(7, 'English', 'language'),
(8, 'Hindi', 'language'),
(9, 'Midnights', 'album');

-- --------------------------------------------------------

--
-- Table structure for table `contact`
--

CREATE TABLE `contact` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `message` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `contact`
--

INSERT INTO `contact` (`id`, `name`, `email`, `message`) VALUES
(1, 'ahsan', 'ahsan@gmail.com', 'abc'),
(2, 'ahsan', 'ahsan@gmail.com', 'abc');

-- --------------------------------------------------------

--
-- Table structure for table `music`
--

CREATE TABLE `music` (
  `id` int(11) NOT NULL,
  `title` varchar(150) NOT NULL,
  `album` varchar(100) DEFAULT NULL,
  `artist` varchar(100) DEFAULT NULL,
  `genre` varchar(50) DEFAULT NULL,
  `year` varchar(10) DEFAULT NULL,
  `language` varchar(50) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `file` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `music`
--

INSERT INTO `music` (`id`, `title`, `album`, `artist`, `genre`, `year`, `language`, `image`, `file`, `created_at`) VALUES
(6, 'Elevate', '(Typically not applicable for type beats; you could use \"Single\" or \"Unreleased Beats\")', 'Lil Uzi Vert x Juice WRLD (Type Beat)', 'Hip-Hop / Trap / Emo Rap', '2025', ' English', '1.jpg', 'Lil Uzi Vert x Juice Wrld Type Beat 2025 - Elevate.mp3', '2025-07-30 21:28:51'),
(7, 'Die With A Smile', '(Unknown — if unofficial, use “Single” or “Unreleased”)', 'Lady Gaga & Bruno Mars', 'Pop / Soul / Funk-Pop', '2025', 'English', '2.jpg', 'Lady Gaga, Bruno Mars - Die With A Smile (Official Music Video).mp3', '2025-07-30 21:33:35'),
(8, 'Love Me Like You Do', 'Fifty Shades of Grey (Original Motion Picture Soundtrack)', 'Ellie Goulding', 'Pop / Electropop', '2015', 'English', '3.jpg', 'Ellie Goulding - Love Me Like You Do (Lyrics).mp3', '2025-07-30 21:37:35'),
(9, 'Milna Doobara', ' (Unknown — use Single if not part of an album)', 'Ahaan Pandey & Aneet Padda', 'Bollywood / Hindi Pop', '2025', ' Hindi', '4.jpg', 'Milna Doobara _ Ahaan Pandey _ Aneet Padda _ (Video) _ New Hindi Song _ New Song 2025.mp3', '2025-07-30 21:41:20');

-- --------------------------------------------------------

--
-- Table structure for table `music_categories`
--

CREATE TABLE `music_categories` (
  `music_id` int(11) NOT NULL,
  `category_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `reviews`
--

CREATE TABLE `reviews` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `content_type` enum('music','video') NOT NULL,
  `content_id` int(11) NOT NULL,
  `rating` int(11) DEFAULT NULL CHECK (`rating` >= 1 and `rating` <= 5),
  `review` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `reviews`
--

INSERT INTO `reviews` (`id`, `user_id`, `content_type`, `content_id`, `rating`, `review`, `created_at`) VALUES
(1, 2, 'music', 1, 5, 'Amazing song!', '2025-07-23 17:24:05'),
(2, 2, 'video', 1, 4, 'Great video!', '2025-07-23 17:24:05'),
(4, 6, 'music', 10, 4, 'Love This Song', '2025-08-01 02:06:33');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `is_admin` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `phone`, `address`, `password`, `is_admin`, `created_at`) VALUES
(1, 'Admin User', 'admin@soundgroup.com', '123456789', 'Admin Address', '$2y$10$iDqKRHz.ZyaFGl.r5tdjYeopybTRsOqc6TIX7Uj/Gw1GHOq.WR.Yq', 1, '2025-07-23 17:24:04'),
(2, 'John Doe', 'john@example.com', '9876543210', '123 Main St', '$2y$10$examplehashforuser', 0, '2025-07-23 17:24:04'),
(6, 'ahsan', 'ahsan@gmail.com', NULL, NULL, '$2y$10$SOWrGp0r4Q3vk.oUNs6U2O3PxLbKERThPyWzyUGmV11nSiqTHCAA6', 0, '2025-07-31 12:44:04'),
(7, 'ashar', 'ashar@gmail.com', NULL, NULL, '$2y$10$F8Ovk0G8RR2/2yiZZ0ZE2uwtkEGbAaqGupvCDxx7EsgcVVNUnUANm', 0, '2025-08-01 12:59:58'),
(8, 'jibran', 'jibra@gmail.com', NULL, NULL, '$2y$10$ceEcj.ME.Y5gZ5Cc1UBk5ub3vuMuTw1C4C3ePugMuxp96on3JGXP2', 0, '2025-08-02 13:27:12');

-- --------------------------------------------------------

--
-- Table structure for table `videos`
--

CREATE TABLE `videos` (
  `id` int(11) NOT NULL,
  `title` varchar(150) NOT NULL,
  `album` varchar(100) DEFAULT NULL,
  `artist` varchar(100) DEFAULT NULL,
  `genre` varchar(50) DEFAULT NULL,
  `year` varchar(10) DEFAULT NULL,
  `language` varchar(50) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `file` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `videos`
--

INSERT INTO `videos` (`id`, `title`, `album`, `artist`, `genre`, `year`, `language`, `image`, `file`, `created_at`) VALUES
(3, 'sd', 'xcx', 'vxcv', 'czxcz', '2001', 'Hindi', '1753536615_download.jpg', '1753536495_Kitni Bechain Hoke (Slowed + Reverb) - Alka Yagnik _ Kota Lofi.mp4', '2025-07-26 13:27:22'),
(4, 'LIE', 'LIE (Single)', 'Ömer Bükülmezoğlu', 'Deep House', '2023', 'Instrumental', '1754015085_6.jpg', '1754014788_Ömer Bükülmezoğlu - LIE.mp4', '2025-08-01 02:19:48'),
(5, 'Shaky', ' Single', 'Sanju Rathod', 'Marathi Pop, Indie Folk, Afrobeat', '2025', 'Marathi', '1754015566_7.jpg', '1754015566_Shaky ( Official #Video ) Sanju Rathod Ft. Isha Malviya _ G-Spark _ New #Marathi Songs 2025.mp4', '2025-08-01 02:32:46'),
(6, 'Jhol', 'Single', 'Maanu (Rehman Asfar) & Annural Khalid', 'Punjabi Ballad with R&B and Jazz influences', '2024', 'Punjabi', '1754016061_8.jpg', '1754016061_Jhol _ Coke Studio Pakistan _ Season 15 _ Maanu x Annural Khalid.mp4', '2025-08-01 02:41:01'),
(7, 'Birds of a Feather', 'Hit Me Hard and Soft', 'Billie Eilish', 'New wave, Pop', '2024', 'English', '1754016408_9.jpg', '1754016408_Billie Eilish - BIRDS OF A FEATHER (Official Music Video).mp4', '2025-08-01 02:46:48'),
(8, 'Pal Pal', 'Single', 'Afusic', 'Hip-Hop/Rap', '2025', 'Hindi', '1754016625_10.jpg', '1754016625_Afusic - Pal Pal (Official Music Video) Prod. @AliSoomroMusic.mp4', '2025-08-01 02:50:25');

-- --------------------------------------------------------

--
-- Table structure for table `video_categories`
--

CREATE TABLE `video_categories` (
  `video_id` int(11) NOT NULL,
  `category_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `contact`
--
ALTER TABLE `contact`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `music`
--
ALTER TABLE `music`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `music_categories`
--
ALTER TABLE `music_categories`
  ADD PRIMARY KEY (`music_id`,`category_id`),
  ADD KEY `category_id` (`category_id`);

--
-- Indexes for table `reviews`
--
ALTER TABLE `reviews`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `name` (`name`),
  ADD UNIQUE KEY `email_2` (`email`),
  ADD UNIQUE KEY `phone` (`phone`);

--
-- Indexes for table `videos`
--
ALTER TABLE `videos`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `video_categories`
--
ALTER TABLE `video_categories`
  ADD PRIMARY KEY (`video_id`,`category_id`),
  ADD KEY `category_id` (`category_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `contact`
--
ALTER TABLE `contact`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `music`
--
ALTER TABLE `music`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `reviews`
--
ALTER TABLE `reviews`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `videos`
--
ALTER TABLE `videos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `music_categories`
--
ALTER TABLE `music_categories`
  ADD CONSTRAINT `music_categories_ibfk_1` FOREIGN KEY (`music_id`) REFERENCES `music` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `music_categories_ibfk_2` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `reviews`
--
ALTER TABLE `reviews`
  ADD CONSTRAINT `reviews_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `video_categories`
--
ALTER TABLE `video_categories`
  ADD CONSTRAINT `video_categories_ibfk_1` FOREIGN KEY (`video_id`) REFERENCES `videos` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `video_categories_ibfk_2` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
