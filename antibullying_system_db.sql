-- phpMyAdmin SQL Dump
-- version 5.1.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 19, 2025 at 07:46 AM
-- Server version: 10.4.22-MariaDB
-- PHP Version: 8.1.2

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `antibullying_system_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `approvals`
--

CREATE TABLE `approvals` (
  `id` int(11) NOT NULL,
  `admin_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `approved_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `feedback`
--

CREATE TABLE `feedback` (
  `id` int(11) NOT NULL,
  `report_id` int(11) NOT NULL,
  `teacher_id` int(11) NOT NULL,
  `feedback_text` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `feedback`
--

INSERT INTO `feedback` (`id`, `report_id`, `teacher_id`, `feedback_text`, `created_at`) VALUES
(1, 3, 13, 'i verify sa na namo ha, wait lang sa update', '2025-05-18 23:03:21');

-- --------------------------------------------------------

--
-- Table structure for table `messages`
--

CREATE TABLE `messages` (
  `id` int(11) NOT NULL,
  `sender_id` int(11) NOT NULL,
  `receiver_id` int(11) NOT NULL,
  `message_text` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `sender` varchar(255) NOT NULL,
  `recipient_id` int(11) NOT NULL,
  `message` text NOT NULL,
  `timestamp` timestamp NOT NULL DEFAULT current_timestamp(),
  `sent_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` enum('unread','read') DEFAULT 'unread'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `messages`
--

INSERT INTO `messages` (`id`, `sender_id`, `receiver_id`, `message_text`, `created_at`, `sender`, `recipient_id`, `message`, `timestamp`, `sent_at`, `status`) VALUES
(9, 14, 2, '', '2025-05-18 23:46:50', '', 0, 'hi teacher', '2025-05-18 23:46:50', '2025-05-18 23:46:50', 'unread'),
(10, 14, 1, '', '2025-05-18 23:51:02', '', 0, 'hi teacher', '2025-05-18 23:51:02', '2025-05-18 23:51:02', 'unread'),
(11, 14, 2, '', '2025-05-18 23:56:45', '', 0, 'hi teacher', '2025-05-18 23:56:45', '2025-05-18 23:56:45', 'unread'),
(12, 14, 17, '', '2025-05-19 00:29:50', '', 0, 'hi teacher', '2025-05-19 00:29:50', '2025-05-19 00:29:50', 'unread'),
(13, 1, 2, '', '2025-05-19 01:16:01', '', 0, 'Hello, Teacher!', '2025-05-19 01:16:01', '2025-05-19 01:16:01', 'unread'),
(14, 1, 2, '', '2025-05-19 01:16:02', '', 0, 'Hello, Teacher!', '2025-05-19 01:16:02', '2025-05-19 01:16:02', 'unread'),
(15, 14, 17, '', '2025-05-19 01:37:29', '', 0, 'hey teacher imisyou', '2025-05-19 01:37:29', '2025-05-19 01:37:29', 'unread'),
(16, 14, 13, '', '2025-05-19 01:45:00', '', 0, 'hi sir', '2025-05-19 01:45:00', '2025-05-19 01:45:00', 'unread'),
(17, 20, 13, '', '2025-05-19 05:06:25', '', 0, 'ohaha', '2025-05-19 05:06:25', '2025-05-19 05:06:25', 'unread');

-- --------------------------------------------------------

--
-- Table structure for table `reports`
--

CREATE TABLE `reports` (
  `id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `report_text` text NOT NULL,
  `status` enum('pending','reviewed') DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `incident_type` varchar(255) NOT NULL,
  `incident_date` date NOT NULL,
  `description` text NOT NULL,
  `location` varchar(255) NOT NULL,
  `witnesses` text DEFAULT NULL,
  `severity_level` varchar(20) NOT NULL,
  `actions_taken` text DEFAULT NULL,
  `victim_name` varchar(255) NOT NULL,
  `bully_name` varchar(255) NOT NULL,
  `submitted_at` datetime NOT NULL DEFAULT current_timestamp(),
  `incident_location` varchar(255) NOT NULL,
  `witness_name` varchar(255) DEFAULT NULL,
  `proof` text DEFAULT NULL,
  `action_taken` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `reports`
--

INSERT INTO `reports` (`id`, `student_id`, `report_text`, `status`, `created_at`, `incident_type`, `incident_date`, `description`, `location`, `witnesses`, `severity_level`, `actions_taken`, `victim_name`, `bully_name`, `submitted_at`, `incident_location`, `witness_name`, `proof`, `action_taken`) VALUES
(1, 1, '', '', '2025-05-17 08:59:12', 'Physical Bullying', '2025-05-17', '', '', NULL, '', NULL, '', '', '2025-05-19 10:46:19', '', NULL, NULL, NULL),
(2, 1, '', '', '2025-05-17 08:59:12', 'Cyber Bullying', '2025-05-10', '', '', NULL, '', NULL, '', '', '2025-05-19 10:46:19', '', NULL, NULL, NULL),
(3, 14, '', '', '2025-05-18 22:35:18', 'Physical Bullying', '0000-00-00', 'gi sumbag ko niya', 'sa lab 2 during sir hayagan nga time', 'avril illustre', 'Medium', 'walked away', '', '', '2025-05-19 10:46:19', '', NULL, NULL, NULL),
(4, 14, '', '', '2025-05-19 02:51:30', 'Verbal Bullying', '2024-12-12', 'hahaha', '', NULL, 'Moderate', NULL, 'avril', 'kirby', '2025-05-19 10:51:30', 'sa lab 2', 'jared', '[\"uploads\\/IMG20250302155139.jpg\"]', NULL),
(5, 14, '', '', '2025-05-19 03:04:47', 'Verbal Bullying', '2034-12-04', 'heheh', '', NULL, 'Moderate', NULL, 'avril', 'kirby', '2025-05-19 11:04:47', 'sa lab 2', 'jared', '[\"uploads\\/IMG20250302155139.jpg\"]', NULL),
(6, 20, '', 'pending', '2025-05-19 05:05:30', 'Social Exclusion', '2025-05-19', 'ohaha', '', NULL, 'Mild', NULL, 'raffy', 'raffy', '2025-05-19 13:05:30', 'in the school', 'kirby', '[\"uploads\\/IMG20250302155147.jpg\"]', NULL),
(7, 21, '', 'pending', '2025-05-19 05:17:45', 'Cyber Bullying', '2025-05-01', 'njjoptyrfggi', '', NULL, 'Moderate', NULL, 'avril', 'raffy', '2025-05-19 13:17:45', 'in the school', 'kirby', '[\"uploads\\/antibully.jpg\"]', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `teachers`
--

CREATE TABLE `teachers` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `teachers`
--

INSERT INTO `teachers` (`id`, `name`, `email`, `created_at`) VALUES
(1, 'Teacher John', 'john@example.com', '2025-05-18 23:40:55'),
(2, 'Teacher Jane', 'jane@example.com', '2025-05-18 23:40:55');

-- --------------------------------------------------------

--
-- Table structure for table `teacher_replies`
--

CREATE TABLE `teacher_replies` (
  `id` int(11) NOT NULL,
  `message_id` int(11) NOT NULL,
  `reply` text NOT NULL,
  `replied_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `sender_id` int(11) NOT NULL,
  `receiver_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `teacher_replies`
--

INSERT INTO `teacher_replies` (`id`, `message_id`, `reply`, `replied_at`, `sender_id`, `receiver_id`) VALUES
(4, 12, 'hey', '2025-05-19 01:30:24', 17, 0),
(5, 16, 'hello dae', '2025-05-19 01:46:01', 13, 0),
(6, 16, 'hello', '2025-05-19 04:17:49', 13, 0),
(7, 17, 'thsmk you', '2025-05-19 05:07:20', 13, 0);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `fullname` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('student','teacher','admin') NOT NULL,
  `status` enum('pending','approved') NOT NULL DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `profile_pic` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `fullname`, `email`, `password`, `role`, `status`, `created_at`, `profile_pic`) VALUES
(1, 'Kirby Landaows', 'kirbylandao45@gmail.com', '$2y$10$ofJnHeEsnqisnK/TQ7LIp.zr5hTO0tTXXdQf9klhzjB453GgFTdAO', 'student', 'approved', '2025-05-16 03:43:54', NULL),
(2, 'avril illustre', 'kirbylandao46@gmail.com', '$2y$10$cN1LYchr0qCyWfcsj4e2jus3GFUy9ZMQ3ALtvsOu5tJ4BKyljzGSS', 'teacher', 'approved', '2025-05-16 03:46:58', NULL),
(3, 'Kirby Landaaa', 'kirbylandao31@gmail.com', '$2y$10$vaULd8/VSIIFPjA2CF6nQ.1vh/bsyZGXxbG0VEBnx.NHEUdHG1aXm', 'student', 'approved', '2025-05-16 04:01:41', NULL),
(4, 'rayray momo', 'kirbylandao33@gmail.com', '$2y$10$Nhn5d0d/9ORunfjewYr1DeltTsenLSl98ggfkWiKrhDpWVNV4RpEy', 'student', 'approved', '2025-05-16 04:04:50', NULL),
(5, 'Kirby momo', 'kirbylandao55@gmail.com', '$2y$10$2CXJMEpRAjvI9p/sgIWsWex6Op89L2rktJIC54m8Fdpv6iuEb5fxe', 'student', 'approved', '2025-05-16 04:10:15', NULL),
(6, 'avril illustre', 'avrililustre@gmail.com', '$2y$10$hRF3jp0jZ/yYKW.sMo6s9ekeh6Ko3IqF5YAYJxHb70/WfKUFgS/FO', 'student', 'approved', '2025-05-16 05:07:17', NULL),
(7, 'radney cebuco', 'cebuco3@gamil.com', '$2y$10$cttBXVIldzsdutXiZa.TFepuF4bB6j0DCP1r.311f9o9w94jiuO5e', 'admin', 'approved', '2025-05-16 05:25:38', NULL),
(8, 'avrila ilustre', 'avril1@gmail.com', '$2y$10$BhiC/vp6T/6BzBhu1yQ8d.ZqX3KobLbf42B1kJS.sfm1Tg0sfBNGO', 'student', 'approved', '2025-05-17 00:59:43', NULL),
(9, 'joshua', 'wawa1@gmail.com', '$2y$10$yGwbtK/lB/RVAHfuqd9NLePCWzy.jmHVFWhW0ocr8nq1wBzGgM0Ay', 'student', 'approved', '2025-05-17 01:08:01', NULL),
(10, 'sinag', 'sinag11@gmail.com', '$2y$10$CgyqTmDfavkWSE4Z2P75UeVtddlkdJ8bZ1EmsOs57rSz4VzLldfna', 'student', 'approved', '2025-05-17 01:11:43', NULL),
(11, 'raymond landao', 'raymon11@gmail.com', '$2y$10$aJxYtrXLY8HzKr.ZiXr/i.SOXS9x0kqNPe8oMR01SZfh10OYX.ZlK', 'admin', 'approved', '2025-05-17 06:36:51', NULL),
(12, 'Jared Nombra', 'jarednombra25@gmail.com', '$2y$10$9TW0RpaWiEUdxNb36q.fLeXbhnRvAt90/gsM8BZfcLNfFTsNt5a2G', 'student', 'approved', '2025-05-17 07:01:25', NULL),
(13, 'teacher kakashi', 'kakashi11@gmail.com', '$2y$10$YwWGOsuzifEdjIzPq2BF9ugcMx2WeAWVUeIX/lVDGek097zHW3Zfm', 'teacher', 'approved', '2025-05-17 07:02:50', NULL),
(14, 'Richelle Canciller', 'richelle26@gmail.com', '$2y$10$Pskv.XocrRloa4DZibzutuVjVKEt4jjZ5koEBQYR9hGBRR7siQaUu', 'student', 'approved', '2025-05-17 07:56:27', NULL),
(15, 'kenneth landao', 'kenken1@gmail.com', '$2y$10$aYMBVZ9nXNC.5JunN/2PYuQagee0eZMDiDVsjie.2sTU0BVQuYmve', 'teacher', 'approved', '2025-05-17 13:59:12', NULL),
(16, 'sinag kirby', 'sinag111@gmail.com', '$2y$10$xykUJYwFA2TrmHtKiyS5jutO3ROObRhXSbnDOZF/zHZce/kjSS7Yy', 'admin', 'approved', '2025-05-17 14:08:21', NULL),
(17, 'jean shiara', 'jean5@gmail.com', '$2y$10$baT0SEuuLJRcTV7.eIvp0uEGA9i8a656ETNQaE7ZuE00Ytjirvxca', 'teacher', 'approved', '2025-05-18 23:57:47', NULL),
(18, 'momo rayray', 'momo26@gmail.com', '$2y$10$6CIk4t1KFLgB/AOWL7Y.ieqi6n6PxCzATAg8Kn/IPqtG6.Rl7goMm', 'teacher', 'approved', '2025-05-19 03:44:42', NULL),
(19, 'hangol', 'hangol@gmail.com', '$2y$10$rhHZrQniDvkUpJQ8bwHSk.h1sRoID1ATpmbJNtFTvQ9zbflbbrTtS', 'student', 'approved', '2025-05-19 05:03:11', NULL),
(20, 'raffy', 'raffy@gmail.com', '$2y$10$xES81ZWn9MFCpwTnvrYCmuzAoEm00fVAfSjHiYtO45P44vOFm/0t6', 'student', 'approved', '2025-05-19 05:03:39', NULL),
(21, 'avrila ilustre', 'avrill2@gmail.com', '$2y$10$McHC1r3pZvx.2N3TNEZCweELV8k.gWZOtHkl6ebqHIx325szossZ.', 'student', 'approved', '2025-05-19 05:16:17', NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `approvals`
--
ALTER TABLE `approvals`
  ADD PRIMARY KEY (`id`),
  ADD KEY `admin_id` (`admin_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `feedback`
--
ALTER TABLE `feedback`
  ADD PRIMARY KEY (`id`),
  ADD KEY `report_id` (`report_id`),
  ADD KEY `teacher_id` (`teacher_id`);

--
-- Indexes for table `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`id`),
  ADD KEY `receiver_id` (`receiver_id`),
  ADD KEY `messages_ibfk_1` (`sender_id`);

--
-- Indexes for table `reports`
--
ALTER TABLE `reports`
  ADD PRIMARY KEY (`id`),
  ADD KEY `student_id` (`student_id`);

--
-- Indexes for table `teachers`
--
ALTER TABLE `teachers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `teacher_replies`
--
ALTER TABLE `teacher_replies`
  ADD PRIMARY KEY (`id`),
  ADD KEY `message_id` (`message_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `approvals`
--
ALTER TABLE `approvals`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `feedback`
--
ALTER TABLE `feedback`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `messages`
--
ALTER TABLE `messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `reports`
--
ALTER TABLE `reports`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `teachers`
--
ALTER TABLE `teachers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `teacher_replies`
--
ALTER TABLE `teacher_replies`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `approvals`
--
ALTER TABLE `approvals`
  ADD CONSTRAINT `approvals_ibfk_1` FOREIGN KEY (`admin_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `approvals_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `feedback`
--
ALTER TABLE `feedback`
  ADD CONSTRAINT `feedback_ibfk_1` FOREIGN KEY (`report_id`) REFERENCES `reports` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `feedback_ibfk_2` FOREIGN KEY (`teacher_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `messages`
--
ALTER TABLE `messages`
  ADD CONSTRAINT `messages_ibfk_1` FOREIGN KEY (`sender_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `messages_ibfk_2` FOREIGN KEY (`receiver_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `reports`
--
ALTER TABLE `reports`
  ADD CONSTRAINT `reports_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `teacher_replies`
--
ALTER TABLE `teacher_replies`
  ADD CONSTRAINT `teacher_replies_ibfk_1` FOREIGN KEY (`message_id`) REFERENCES `messages` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
