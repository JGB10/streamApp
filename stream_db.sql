-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Feb 01, 2026 at 08:54 AM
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
-- Database: `stream_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `role` enum('admin','user','viewer') DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `role`) VALUES
(3, 'julius', 'julius@gmail.com', '$2y$10$wuRFE5pKhYi6ugKdO4FdveiDJ6Md3rQAUBLC7WAZXCtiuBrLJefT.', 'user'),
(4, 'julius', 'julius1@gmail.com', '$2y$10$MRRUGhDkMuSHzmSc9jU/GuA3ZvK0acV4hmR8pkNdOam6fJ8stvbr2', 'user'),
(8, 'julius', 'julius2@gmail.com', '$2y$10$/4NKs8pzyGURbv3Ldwdqsu0fTXuTT93xtkl5cVT3zRXZRrnJcwdJu', 'admin'),
(11, 'Emm', 'gikaro@gmail.com', '$2y$10$2ubfNtG.2qAO9KIKQhwVqumACYg5hZhTlA8uyRyLWizrxF/9S7rZ2', 'viewer'),
(16, 'haule', 'haulechristoms6@gmail.com', '$2y$10$p9ph0VJLfQqTnvrzbhLxZ.IIQsvrOruQoF3oWHZNKrBClkDSgAWQy', 'admin'),
(17, 'jum juma', 'juma1@gmail.com', '$2y$10$LqzF.QK4M4oRvbctvY4L5.Le/eBrpPOirgwq5HkSm7Cb3deXb/WfK', 'user'),
(18, 'amina', 'amina@gmail.com', '$2y$10$W8RfsReN/x5b6JTx79WGI.P5XW4op/.YHTiiD/SM/OoUbTdqjKffy', 'viewer'),
(19, 'omm ney', 'ney@gmail.com', '$2y$10$AFPnf90MrTr4Y8t56Ff8g.U8edtmOODXKmFQlFlVkytnUoLrTW./2', 'user');

-- --------------------------------------------------------

--
-- Table structure for table `videos`
--

CREATE TABLE `videos` (
  `id` int(11) NOT NULL,
  `title` varchar(100) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `file_url` varchar(255) DEFAULT NULL,
  `status` enum('pending','approved','denied') DEFAULT NULL,
  `uploaded_by` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `approved_by` int(11) DEFAULT NULL,
  `denied_by` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `videos`
--

INSERT INTO `videos` (`id`, `title`, `description`, `file_url`, `status`, `uploaded_by`, `created_at`, `approved_by`, `denied_by`) VALUES
(1, 'asdfgh', 'sadfgh', '/stream/uploads/videos/695c15da6b4bf.mp4', 'approved', 4, '2026-01-05 19:51:00', 8, NULL),
(2, 'New video', 'Available', '/stream/uploads/videos/695e8b7c864b1.mp4', 'approved', 4, '2026-01-17 21:39:40', 8, NULL),
(3, 'pemba', 'ooooh', '/stream/uploads/videos/696c00bdd9bdf.mp4', 'denied', 3, '2026-01-17 21:59:37', NULL, 8),
(4, 'jum', 'uploder', '/stream/uploads/videos/696c031a019aa.mp4', 'approved', 17, '2026-01-17 21:47:16', 8, NULL),
(5, 'nand', 'toto', '/stream/uploads/videos/696c0c8a833e1.mp4', 'approved', 17, '2026-01-17 22:37:02', 16, NULL),
(6, 'one', 'one two test', '/stream/uploads/videos/697debf22d889.mp4', 'pending', 19, '2026-01-31 11:48:02', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `video_views`
--

CREATE TABLE `video_views` (
  `id` int(11) NOT NULL,
  `video_id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `video_views`
--

INSERT INTO `video_views` (`id`, `video_id`, `user_id`, `created_at`) VALUES
(1, 2, 4, '2026-01-18 02:36:45'),
(2, 2, 4, '2026-01-18 02:37:14'),
(3, 1, 4, '2026-01-18 02:46:23');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `videos`
--
ALTER TABLE `videos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_videos_approved_by` (`approved_by`),
  ADD KEY `fk_videos_denied_by` (`denied_by`);

--
-- Indexes for table `video_views`
--
ALTER TABLE `video_views`
  ADD PRIMARY KEY (`id`),
  ADD KEY `video_id` (`video_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `videos`
--
ALTER TABLE `videos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `video_views`
--
ALTER TABLE `video_views`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `videos`
--
ALTER TABLE `videos`
  ADD CONSTRAINT `fk_videos_approved_by` FOREIGN KEY (`approved_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_videos_denied_by` FOREIGN KEY (`denied_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `video_views`
--
ALTER TABLE `video_views`
  ADD CONSTRAINT `video_views_ibfk_1` FOREIGN KEY (`video_id`) REFERENCES `videos` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
