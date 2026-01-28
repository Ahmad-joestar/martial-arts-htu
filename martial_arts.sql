-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 17, 2026 at 04:25 PM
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
-- Database: `martial_arts`
--

-- --------------------------------------------------------

--
-- Table structure for table `class_timetable`
--

CREATE TABLE `class_timetable` (
  `id` int(11) NOT NULL,
  `time_slot` varchar(20) NOT NULL,
  `monday` varchar(50) NOT NULL DEFAULT 'N/A',
  `tuesday` varchar(50) NOT NULL DEFAULT 'N/A',
  `wednesday` varchar(50) NOT NULL DEFAULT 'N/A',
  `thursday` varchar(50) NOT NULL DEFAULT 'N/A',
  `friday` varchar(50) NOT NULL DEFAULT 'N/A',
  `saturday` varchar(50) NOT NULL DEFAULT 'N/A',
  `sunday` varchar(50) NOT NULL DEFAULT 'N/A'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `class_timetable`
--

INSERT INTO `class_timetable` (`id`, `time_slot`, `monday`, `tuesday`, `wednesday`, `thursday`, `friday`, `saturday`, `sunday`) VALUES
(8, '06:00-07:30', 'Jiu-jitsu', 'Karate', 'Judo', 'Jiu-jitsu', 'Muay Thai', 'N/A', 'N/A'),
(9, '08:00-10:00', 'Muay Thai', 'Private tuition', 'Private tuition', 'Private tuition', 'Jiu-jitsu', 'N/A', 'N/A'),
(10, '10:30-12:00', 'Private tuition', 'Private tuition', 'Private tuition', 'Private tuition', 'Private tuition', 'Judo', 'Karate'),
(11, '13:00-14:30', 'Open mat/personal practice', 'Open mat/personal practice', 'Open mat/personal practice', 'Open mat/personal practice', 'Open mat/personal practice', 'Karate', 'Judo'),
(12, '15:00-17:00', 'Kids jiu-jitsu', 'Kids judo', 'Kids karate', 'Kids jiu-jitsu', 'Kids judo', 'Muay Thai', 'Jiu-jitsu'),
(13, '17:30-19:00', 'Karate', 'Muay Thai', 'Judo', 'Jiu-jitsu', 'Muay Thai', 'N/A', 'N/A'),
(14, '19:00-21:00', 'Jiu-jitsu', 'Judo', 'Jiu-jitsu', 'Karate', 'Private tuition', 'N/A', 'N/A');

-- --------------------------------------------------------

--
-- Table structure for table `coaches`
--

CREATE TABLE `coaches` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `role` varchar(50) NOT NULL,
  `qualifications` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `coaches`
--

INSERT INTO `coaches` (`id`, `name`, `role`, `qualifications`) VALUES
(1, 'Ali Mohammed', 'Gym Owner / Head Martial Arts Coach', 'Coaches in all martial arts; 4th Dan Blackbelt Judo; 3rd Dan Blackbelt Jiu-Jitsu; 1st Dan Blackbelt Karate; Accredited Muay Thai coach'),
(2, 'Sarah Saleh', 'Assistant Martial Arts Coach', '5th Dan Karate'),
(3, 'Fares Qasem', 'Assistant Martial Arts Coach', '2nd Dan Blackbelt Jiu-Jitsu; 1st Dan Blackbelt Judo; Accredited Muay Thai coach'),
(4, 'Maen Mohanad', 'Assistant Martial Arts Coach', '3rd Dan Blackbelt Karate'),
(5, 'Reem Emad', 'Fitness Coach', 'BSc in Sports Science; Qualified in health and nutrition; Specialises in devising strength and conditioning programs for combat athletes'),
(6, 'Jana Qader', 'Fitness Coach', 'BSc in Physiotherapy; MSc in Sports Science');

-- --------------------------------------------------------

--
-- Table structure for table `courses`
--

CREATE TABLE `courses` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `details` varchar(255) DEFAULT NULL,
  `price` decimal(6,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `courses`
--

INSERT INTO `courses` (`id`, `name`, `details`, `price`) VALUES
(1, 'Six-week beginners\' self-defence course', '2 x 1-hour sessions per week', 180.00),
(2, 'Use of fitness room', 'Per visi', 6.00),
(3, 'Personal fitness training', 'Per hour', 35.00);

-- --------------------------------------------------------

--
-- Table structure for table `memberships`
--

CREATE TABLE `memberships` (
  `id` int(11) NOT NULL,
  `name` varchar(50) NOT NULL,
  `details` varchar(255) NOT NULL,
  `price` decimal(6,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `memberships`
--

INSERT INTO `memberships` (`id`, `name`, `details`, `price`) VALUES
(7, 'Basic', '1 martial art - 2 sessions per week - monthly fee', 25.00),
(8, 'Intermediate', '1 martial art - 3 sessions per week - monthly fee', 35.00),
(9, 'Advanced', 'any 2 martial arts - 5 sessions per week - monthly fee', 45.00),
(10, 'Elite', 'unlimited classes', 60.00),
(11, 'Private', 'martial arts tuition per hour', 15.00),
(12, 'Junior', 'can attend all-kids martial arts sessions', 25.00);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `id` int(11) NOT NULL,
  `first_name` varchar(50) NOT NULL,
  `last_name` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `gender` varchar(10) NOT NULL,
  `membership_id` int(11) DEFAULT NULL,
  `course_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`username`, `password`, `id`, `first_name`, `last_name`, `email`, `gender`, `membership_id`, `course_id`) VALUES
('admin', 'adminpass', 3, 'Admin', 'User', 'admin@example.com', 'Male', NULL, NULL),
('ahmad.247', 'KKK', 5, 'Ahmad', 'Mustafa', '23110343@htu.edu.jo', 'Male', NULL, NULL),
('ahmad.247_j', 'sjjdnvnvpcvjg', 6, 'Ahmad', 'Mustafa', '23110343@htu.edu.jo', 'Male', NULL, NULL),
('ahmad.247u', 'Ahmad2005.', 7, 'Ahmad', 'Mustafa', '23110343@htu.edu.jo', 'Male', NULL, NULL),
('AMri', 'kkkkkkkkkkkkkkkkkkkkkkkkkkkkk', 8, 'Ahmad', 'Mustafa', '23110343@htu.edu.jo', 'Male', NULL, NULL),
('ahmad.247_', 'hhhhhhhhhhhhhhhhh', 9, 'Ahmad', 'Mustafa', '23110343@htu.edu.jo', 'Female', NULL, NULL),
('ahmad', 'hjhbjbuobbuob', 10, 'Ahmad', 'Mustafa', '23110343@htu.edu.jo', 'Male', NULL, NULL),
('ahmadj', 'nknblkhjihi0hi0h', 11, 'Ahmad', 'Mustafa', '23110343@htu.edu.jo', 'Male', NULL, NULL),
('j', 'nwqoowodowjfojof', 12, 'Ah', '', 'ahmadthe2005@gmail.com', 'male', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `user_courses`
--

CREATE TABLE `user_courses` (
  `user_id` int(11) NOT NULL,
  `course_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `class_timetable`
--
ALTER TABLE `class_timetable`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `coaches`
--
ALTER TABLE `coaches`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `courses`
--
ALTER TABLE `courses`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `memberships`
--
ALTER TABLE `memberships`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `Username` (`username`),
  ADD UNIQUE KEY `Username_2` (`username`),
  ADD KEY `membership_id` (`membership_id`),
  ADD KEY `course_id` (`course_id`);

--
-- Indexes for table `user_courses`
--
ALTER TABLE `user_courses`
  ADD PRIMARY KEY (`user_id`,`course_id`),
  ADD KEY `course_id` (`course_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `class_timetable`
--
ALTER TABLE `class_timetable`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `coaches`
--
ALTER TABLE `coaches`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `courses`
--
ALTER TABLE `courses`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `memberships`
--
ALTER TABLE `memberships`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `users_ibfk_1` FOREIGN KEY (`membership_id`) REFERENCES `memberships` (`id`),
  ADD CONSTRAINT `users_ibfk_2` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`);

--
-- Constraints for table `user_courses`
--
ALTER TABLE `user_courses`
  ADD CONSTRAINT `user_courses_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`ID`),
  ADD CONSTRAINT `user_courses_ibfk_2` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
