-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 11, 2025 at 04:00 PM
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
-- Database: `hire_bridge`
--

-- --------------------------------------------------------

--
-- Table structure for table `applicant`
--

CREATE TABLE `applicant` (
  `id` int(11) NOT NULL,
  `job_id` int(11) NOT NULL,
  `email` varchar(150) NOT NULL,
  `name` varchar(150) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `resume` varchar(255) DEFAULT NULL,
  `status` varchar(50) DEFAULT 'pending',
  `created` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_post`
--

CREATE TABLE `job_post` (
  `id` int(11) NOT NULL,
  `title` varchar(150) NOT NULL,
  `description` text NOT NULL,
  `salary` varchar(100) DEFAULT NULL,
  `vacancy` int(11) DEFAULT 1,
  `shift` varchar(50) DEFAULT NULL,
  `employement_type` varchar(50) NOT NULL,
  `experience` varchar(50) NOT NULL,
  `location` varchar(150) DEFAULT NULL,
  `skills_required` text DEFAULT NULL,
  `candidate_type` varchar(100) DEFAULT NULL,
  `created_by` int(11) NOT NULL,
  `created` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `job_post`
--

INSERT INTO `job_post` (`id`, `title`, `description`, `salary`, `vacancy`, `shift`, `employement_type`, `experience`, `location`, `skills_required`, `candidate_type`, `created_by`, `created`, `updated`) VALUES
(1, 'PHP Developer', 'We are looking for a skilled and passionate PHP Developer to join our development team. The ideal candidate will be responsible for developing, enhancing, and maintaining dynamic web applications using PHP, MySQL, and related technologies. You will collaborate closely with front-end developers, designers, and project managers to deliver high-quality, scalable web solutions.', '5000', 5, 'day', 'full_time', 'fresher', 'Brooklyn', '[\"php\",\"javascript\",\"html\"]', 'external', 4, '2025-10-26 13:34:00', '2025-10-27 05:04:21'),
(2, 'Frontend Designer', 'We’re looking for a passionate and detail-oriented Frontend Developer to join our team. You’ll be responsible for building user-friendly, responsive, and visually appealing web interfaces that provide an excellent user experience. You will collaborate closely with UI/UX designers, backend developers, and product managers to bring ideas to life.', '5000', 3, 'day', 'part_time', '1-3 years', 'LA', '[\"html\",\"css\"]', 'internal', 1, '2025-10-27 05:11:05', '2025-10-27 13:28:12'),
(3, 'Software Developer', 'We are seeking a motivated and skilled Software Developer to join our growing engineering team. You will be responsible for designing, developing, and maintaining scalable software solutions that meet both business and technical requirements. You’ll collaborate with cross-functional teams including product managers, designers, and other developers to deliver high-quality, reliable applications.', '3000', 1, 'day', 'full_time', 'fresher', 'Cambridge', '[\"php\",\"python\",\"java\",\"c++\"]', 'external', 1, '2025-10-27 05:13:16', '2025-10-27 05:13:16'),
(5, 'Java Developer', 'We are seeking a skilled and enthusiastic Java Developer to join our software development team. You will be responsible for designing, developing, and maintaining high-quality Java-based applications. You’ll collaborate closely with cross-functional teams, including product managers, QA engineers, and other developers, to deliver reliable, scalable, and efficient software solutions.', '1000', 2, 'night', 'full_time', '3-5 years', 'LA', '[\"java\"]', 'common', 1, '2025-10-27 13:59:57', '2025-10-27 13:59:57'),
(6, 'Python Developer', 'We are looking for a talented and detail-oriented Python Developer to join our development team. You will be responsible for designing, developing, and maintaining scalable backend systems and APIs using Python. You’ll work closely with frontend developers, data engineers, and product teams to deliver robust software solutions.', '3000', 1, 'day', 'full_time', '5+ years', 'Brooklyn', '[\"javascript\",\"html\",\"css\",\"python\",\"c++\"]', 'internal', 3, '2025-10-27 14:27:48', '2025-10-27 14:28:05');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `firstname` varchar(100) NOT NULL,
  `lastname` varchar(100) DEFAULT NULL,
  `email` varchar(150) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role` varchar(50) DEFAULT 'user',
  `created` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `firstname`, `lastname`, `email`, `phone`, `password`, `role`, `created`, `updated`) VALUES
(1, 'Hr', 'Manager', 'hr@example.com', '1234223', '12bce374e7be15142e8172f668da00d8', 'hr', '2025-10-24 19:11:19', '2025-10-24 19:11:19'),
(3, 'Test', 'Internal', 'internal@gmail.com', '1234243', '12bce374e7be15142e8172f668da00d8', 'internal', '2025-10-26 05:45:00', '2025-10-26 05:45:00'),
(4, 'Test', 'External', 'external@gmail.com', '12341213', '12bce374e7be15142e8172f668da00d8', 'external', '2025-10-26 05:48:14', '2025-10-26 05:48:14'),
(5, 'test', 'Internal1', 'internal1@gmail.com', '1234243', '12bce374e7be15142e8172f668da00d8', 'internal', '2025-10-26 10:32:34', '2025-10-26 10:32:34');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `applicant`
--
ALTER TABLE `applicant`
  ADD PRIMARY KEY (`id`),
  ADD KEY `job_id` (`job_id`);

--
-- Indexes for table `job_post`
--
ALTER TABLE `job_post`
  ADD PRIMARY KEY (`id`);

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
-- AUTO_INCREMENT for table `applicant`
--
ALTER TABLE `applicant`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `job_post`
--
ALTER TABLE `job_post`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `applicant`
--
ALTER TABLE `applicant`
  ADD CONSTRAINT `applicant_ibfk_1` FOREIGN KEY (`job_id`) REFERENCES `job_post` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
