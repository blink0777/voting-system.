-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 13, 2026 at 02:24 AM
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
-- Database: `voting_system`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `username`, `password`) VALUES
(1, 'admin', '0192023a7bbd73250516f069df18b500');

-- --------------------------------------------------------

--
-- Table structure for table `candidates`
--

CREATE TABLE `candidates` (
  `id` int(11) NOT NULL,
  `election_id` int(11) NOT NULL,
  `position_id` int(11) NOT NULL,
  `candidate_name` varchar(255) NOT NULL,
  `party` varchar(255) NOT NULL,
  `img` varchar(255) DEFAULT NULL,
  `party_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `candidates`
--

INSERT INTO `candidates` (`id`, `election_id`, `position_id`, `candidate_name`, `party`, `img`, `party_id`) VALUES
(8, 4, 1, 'sadek pogi', 'dafdaf', '', NULL),
(27, 4, 1, 'JONALD IGNACIO', 'hatdog', '', NULL),
(28, 4, 2, 'jasmine', 'dafdaf', '', NULL),
(29, 4, 3, 'camille', 'dafdaf', '', NULL),
(30, 4, 4, 'verni', 'dafdaf', '', NULL),
(31, 4, 5, 'maui', 'dafdaf', '', NULL),
(32, 4, 6, 'marta', 'dafdaf', '', NULL),
(33, 4, 2, 'axel', 'hatdog', '', NULL),
(34, 4, 3, 'paat', 'hatdog', '', NULL),
(35, 4, 4, 'jay', 'hatdog', '', NULL),
(36, 4, 5, 'nicole', 'hatdog', '', NULL),
(37, 4, 6, 'ter', 'hatdog', '', NULL),
(38, 4, 1, 'allen', 'onepercent', '', NULL),
(39, 4, 2, 'kian', 'onepercent', '', NULL),
(40, 4, 3, 'jomar', 'onepercent', '', NULL),
(41, 4, 4, 'sean', 'onepercent', '', NULL),
(42, 4, 5, 'winwin', 'onepercent', '', NULL),
(43, 4, 6, 'don', 'onepercent', '', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `elections`
--

CREATE TABLE `elections` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `school_year` varchar(20) NOT NULL,
  `status` enum('open','closed') DEFAULT 'closed',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `elections`
--

INSERT INTO `elections` (`id`, `title`, `school_year`, `status`, `created_at`) VALUES
(4, 'SSG ELECTION', '2028', 'open', '2026-03-04 09:31:55');

-- --------------------------------------------------------

--
-- Table structure for table `parties`
--

CREATE TABLE `parties` (
  `id` int(11) NOT NULL,
  `party_name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `parties`
--

INSERT INTO `parties` (`id`, `party_name`) VALUES
(1, 'hatdog'),
(2, 'dafdaf'),
(3, 'onepercent');

-- --------------------------------------------------------

--
-- Table structure for table `positions`
--

CREATE TABLE `positions` (
  `id` int(11) NOT NULL,
  `position_name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `positions`
--

INSERT INTO `positions` (`id`, `position_name`) VALUES
(1, 'President'),
(2, 'Vice President'),
(3, 'Secretary'),
(4, 'Treasurer'),
(5, 'Auditor'),
(6, 'PRO');

-- --------------------------------------------------------

--
-- Table structure for table `voters`
--

CREATE TABLE `voters` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `grade` varchar(50) NOT NULL,
  `section` varchar(50) NOT NULL,
  `student_id` varchar(11) NOT NULL,
  `verified` tinyint(1) DEFAULT 0,
  `hasVoted` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `voters`
--

INSERT INTO `voters` (`id`, `name`, `grade`, `section`, `student_id`, `verified`, `hasVoted`, `created_at`) VALUES
(15, 'JONALD IGNACIO', '10', 'rizal', '10624312345', 1, 0, '2026-03-06 11:45:48'),
(16, 'brianna', '11', 'rizal', '10624312346', 1, 0, '2026-03-12 16:45:17'),
(17, 'crom', '7', 'dafda', '10624312347', 1, 0, '2026-03-12 16:50:17'),
(18, 'brianna', '11', 'capro', '10624312348', 1, 0, '2026-03-12 17:12:23');

-- --------------------------------------------------------

--
-- Table structure for table `votes`
--

CREATE TABLE `votes` (
  `id` int(11) NOT NULL,
  `voter_id` int(11) NOT NULL,
  `candidate_id` int(11) NOT NULL,
  `election_id` int(11) NOT NULL,
  `position_id` int(11) NOT NULL,
  `voted_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `votes`
--

INSERT INTO `votes` (`id`, `voter_id`, `candidate_id`, `election_id`, `position_id`, `voted_at`) VALUES
(26, 15, 27, 4, 1, '2026-03-12 16:42:03'),
(27, 15, 28, 4, 2, '2026-03-12 16:42:03'),
(28, 15, 29, 4, 3, '2026-03-12 16:42:03'),
(29, 15, 35, 4, 4, '2026-03-12 16:42:03'),
(30, 15, 31, 4, 5, '2026-03-12 16:42:03'),
(31, 15, 37, 4, 6, '2026-03-12 16:42:03'),
(32, 16, 27, 4, 1, '2026-03-12 16:46:13'),
(33, 16, 33, 4, 2, '2026-03-12 16:46:13'),
(34, 16, 29, 4, 3, '2026-03-12 16:46:13'),
(35, 16, 30, 4, 4, '2026-03-12 16:46:13'),
(36, 16, 31, 4, 5, '2026-03-12 16:46:13'),
(37, 16, 32, 4, 6, '2026-03-12 16:46:13'),
(38, 17, 38, 4, 1, '2026-03-12 16:51:15'),
(39, 17, 39, 4, 2, '2026-03-12 16:51:15'),
(40, 17, 40, 4, 3, '2026-03-12 16:51:15'),
(41, 17, 41, 4, 4, '2026-03-12 16:51:15'),
(42, 17, 42, 4, 5, '2026-03-12 16:51:15'),
(43, 17, 43, 4, 6, '2026-03-12 16:51:15'),
(44, 18, 8, 4, 1, '2026-03-12 17:15:17'),
(45, 18, 39, 4, 2, '2026-03-12 17:15:17'),
(46, 18, 34, 4, 3, '2026-03-12 17:15:17'),
(47, 18, 35, 4, 4, '2026-03-12 17:15:17'),
(48, 18, 36, 4, 5, '2026-03-12 17:15:17'),
(49, 18, 37, 4, 6, '2026-03-12 17:15:17');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `candidates`
--
ALTER TABLE `candidates`
  ADD PRIMARY KEY (`id`),
  ADD KEY `election_id` (`election_id`),
  ADD KEY `position_id` (`position_id`),
  ADD KEY `party_id` (`party_id`);

--
-- Indexes for table `elections`
--
ALTER TABLE `elections`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `parties`
--
ALTER TABLE `parties`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `positions`
--
ALTER TABLE `positions`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `voters`
--
ALTER TABLE `voters`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `student_id` (`student_id`);

--
-- Indexes for table `votes`
--
ALTER TABLE `votes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `voter_id` (`voter_id`),
  ADD KEY `candidate_id` (`candidate_id`),
  ADD KEY `fk_election` (`election_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `candidates`
--
ALTER TABLE `candidates`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=44;

--
-- AUTO_INCREMENT for table `elections`
--
ALTER TABLE `elections`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `parties`
--
ALTER TABLE `parties`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `positions`
--
ALTER TABLE `positions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `voters`
--
ALTER TABLE `voters`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `votes`
--
ALTER TABLE `votes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=50;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `candidates`
--
ALTER TABLE `candidates`
  ADD CONSTRAINT `candidates_ibfk_1` FOREIGN KEY (`election_id`) REFERENCES `elections` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `candidates_ibfk_2` FOREIGN KEY (`position_id`) REFERENCES `positions` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `candidates_ibfk_3` FOREIGN KEY (`party_id`) REFERENCES `parties` (`id`);

--
-- Constraints for table `votes`
--
ALTER TABLE `votes`
  ADD CONSTRAINT `fk_election` FOREIGN KEY (`election_id`) REFERENCES `elections` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `votes_ibfk_1` FOREIGN KEY (`voter_id`) REFERENCES `voters` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `votes_ibfk_2` FOREIGN KEY (`candidate_id`) REFERENCES `candidates` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `votes_ibfk_3` FOREIGN KEY (`election_id`) REFERENCES `elections` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
