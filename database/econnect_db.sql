-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 15, 2025 at 09:18 AM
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
-- Database: `econnect_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `chat_messages_new`
--

CREATE TABLE `chat_messages_new` (
  `message_id` int(11) NOT NULL,
  `consult_id` int(11) NOT NULL,
  `sender_id` int(11) NOT NULL,
  `message` text DEFAULT NULL,
  `sent_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `consultations_new`
--

CREATE TABLE `consultations_new` (
  `consult_id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `teacher_id` int(11) NOT NULL,
  `schedule_id` int(11) NOT NULL,
  `status` enum('pending','accepted','rescheduled','completed') DEFAULT 'pending',
  `message` text DEFAULT NULL,
  `request_time` timestamp NOT NULL DEFAULT current_timestamp(),
  `resched_date` date DEFAULT NULL,
  `resched_time` time DEFAULT NULL,
  `zoom_link` varchar(255) DEFAULT NULL,
  `mode` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `schedules_new`
--

CREATE TABLE `schedules_new` (
  `schedule_id` int(11) NOT NULL,
  `teacher_id` int(11) NOT NULL,
  `available_date` date NOT NULL,
  `available_time` time NOT NULL,
  `status` enum('available','booked') DEFAULT 'available'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users_new`
--

CREATE TABLE `users_new` (
  `user_id` int(11) NOT NULL,
  `fullname` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('student','teacher') NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `subject_code` varchar(50) DEFAULT NULL,
  `course` varchar(100) DEFAULT NULL,
  `profile_pic` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users_new`
--

INSERT INTO `users_new` (`user_id`, `fullname`, `email`, `password`, `role`, `created_at`, `subject_code`, `course`, `profile_pic`) VALUES
(1, 'Maximo L. Macalandag', 'maximomacalandag3@gmail.com', '$2y$10$hlVZdwH78lerxEssHjtc5ew0q.O.hiqlS3PHPCK.POTQk.NrQlJQC', 'student', '2025-11-15 08:08:26', 'IT111', 'BSIT', NULL),
(2, 'Rov Oracion', 'rov3@gmail.com', '$2y$10$H5btpJISKxIvPOSHJuINheK97azFRT91upxvWp9TGvlCn4IznDohy', 'student', '2025-11-15 08:09:12', 'IT111', 'BSIT', '1763194152_DP - Copy.jpg'),
(3, 'Max Dublas', 'max@gmail.com', '$2y$10$jsS0qeZXsr5pgeOZvos2Wei0ufKEICRyN7xch12TyNgiArzaT9rUS', 'student', '2025-11-15 08:12:12', 'IT111', 'BSIT', NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `chat_messages_new`
--
ALTER TABLE `chat_messages_new`
  ADD PRIMARY KEY (`message_id`),
  ADD KEY `consult_id` (`consult_id`),
  ADD KEY `sender_id` (`sender_id`);

--
-- Indexes for table `consultations_new`
--
ALTER TABLE `consultations_new`
  ADD PRIMARY KEY (`consult_id`),
  ADD KEY `student_id` (`student_id`),
  ADD KEY `teacher_id` (`teacher_id`),
  ADD KEY `schedule_id` (`schedule_id`);

--
-- Indexes for table `schedules_new`
--
ALTER TABLE `schedules_new`
  ADD PRIMARY KEY (`schedule_id`),
  ADD KEY `teacher_id` (`teacher_id`);

--
-- Indexes for table `users_new`
--
ALTER TABLE `users_new`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `chat_messages_new`
--
ALTER TABLE `chat_messages_new`
  MODIFY `message_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `consultations_new`
--
ALTER TABLE `consultations_new`
  MODIFY `consult_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `schedules_new`
--
ALTER TABLE `schedules_new`
  MODIFY `schedule_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users_new`
--
ALTER TABLE `users_new`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `chat_messages_new`
--
ALTER TABLE `chat_messages_new`
  ADD CONSTRAINT `chat_messages_new_ibfk_1` FOREIGN KEY (`consult_id`) REFERENCES `consultations_new` (`consult_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `chat_messages_new_ibfk_2` FOREIGN KEY (`sender_id`) REFERENCES `users_new` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `consultations_new`
--
ALTER TABLE `consultations_new`
  ADD CONSTRAINT `consultations_new_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `users_new` (`user_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `consultations_new_ibfk_2` FOREIGN KEY (`teacher_id`) REFERENCES `users_new` (`user_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `consultations_new_ibfk_3` FOREIGN KEY (`schedule_id`) REFERENCES `schedules_new` (`schedule_id`) ON DELETE CASCADE;

--
-- Constraints for table `schedules_new`
--
ALTER TABLE `schedules_new`
  ADD CONSTRAINT `schedules_new_ibfk_1` FOREIGN KEY (`teacher_id`) REFERENCES `users_new` (`user_id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
