-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 06, 2024 at 08:33 AM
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
-- Database: `exam_system_crud`
--
CREATE DATABASE IF NOT EXISTS `exam_system_crud` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `exam_system_crud`;

-- --------------------------------------------------------

--
-- Table structure for table `exam`
--

CREATE TABLE `exam` (
  `id` int(11) NOT NULL,
  `title` varchar(200) NOT NULL,
  `date` date NOT NULL,
  `subject` varchar(100) NOT NULL,
  `content` varchar(4000) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `exam`
--

INSERT INTO `exam` (`id`, `title`, `date`, `subject`, `content`) VALUES
(3, 'Photoshop Mcq Test | ph_Ad', '2024-10-06', 'ph_ad', ''),
(4, 'Photoshop Mcq Test', '2024-10-06', 'ill', ''),
(5, 'Hello world', '2024-10-06', 'ph_ad', 'New test in this week'),
(6, 'Hello world', '2024-10-06', 'ph_ad', 'New test in this week'),
(7, 'dn me dn', '0000-00-00', 'ph_ad', 'welawa 11:13'),
(8, 'dn me dn', '2024-10-06', 'ph_ad', 'welawa 11:13');

-- --------------------------------------------------------

--
-- Table structure for table `inquire`
--

CREATE TABLE `inquire` (
  `exam_id` varchar(20) NOT NULL,
  `priority` varchar(70) NOT NULL,
  `type` varchar(70) NOT NULL,
  `content` varchar(4000) NOT NULL,
  `id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `inquire`
--

INSERT INTO `inquire` (`exam_id`, `priority`, `type`, `content`, `id`) VALUES
('ex001', 'low', 'other', 'I want to face photoshop exam', 7),
('ex002', 'high', 'administrative', 'Hii admin', 6),
('ex003', 'high', 'technical', 'Ekath hari', 5),
('ex004', 'high', 'technical', 'web development exam available?', 8);

-- --------------------------------------------------------

--
-- Table structure for table `notice`
--

CREATE TABLE `notice` (
  `id` int(11) NOT NULL,
  `title` varchar(200) NOT NULL,
  `content` varchar(1000) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `notice`
--

INSERT INTO `notice` (`id`, `title`, `content`) VALUES
(16, 'Biggest news in this month!!', ''),
(17, 'Hello world', '');

-- --------------------------------------------------------

--
-- Table structure for table `student`
--

CREATE TABLE `student` (
  `stid` int(11) NOT NULL,
  `fast_name` varchar(100) NOT NULL,
  `last_name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `nic` varchar(20) NOT NULL,
  `password` varchar(255) NOT NULL,
  `confirm_password` varchar(255) DEFAULT NULL,
  `mobile` varchar(20) NOT NULL,
  `education_state` varchar(70) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `student`
--

INSERT INTO `student` (`stid`, `fast_name`, `last_name`, `email`, `nic`, `password`, `confirm_password`, `mobile`, `education_state`) VALUES
(4, 'Rusiru', 'Abeywickrama', 'sachinthakarusiru40@gmail.com', '19992334556', '123', '123', '0714082059', ''),
(6, 'Nadun', 'Lakshan', 'nadun@gmail.com', '19992334556', '123', '123', '0713455667', ''),
(7, 'Nadun', 'Lakshan', 'nadun@gmail.com', '19992334556', '123', '123', '0713455667', ''),
(8, 'Nadun', 'Lakshan', 'nadun@gmail.com', '19992334556', '123', '123', '0713455667', '');

-- --------------------------------------------------------

--
-- Table structure for table `tutor`
--

CREATE TABLE `tutor` (
  `id` int(11) NOT NULL,
  `fast_name` varchar(100) NOT NULL,
  `last_name` varchar(100) NOT NULL,
  `email` varchar(200) NOT NULL,
  `nic` varchar(20) NOT NULL,
  `password` varchar(255) NOT NULL,
  `confirm_password` varchar(255) NOT NULL,
  `mobile` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tutor`
--

INSERT INTO `tutor` (`id`, `fast_name`, `last_name`, `email`, `nic`, `password`, `confirm_password`, `mobile`) VALUES
(2, 'Rusiru', 'Abeywickrama', 'sachinthakarusiru40@gmail.com', 'nadun@gmail.com', 'sad', '123', '0714082059'),
(3, 'Akalanka', 'dhanayaka', 'akalanka@gmail.com', '1996233451', '1234', '1234', '098762145'),
(4, 'Danushka', 'Senadheera', 'dhanushka@gmail.com', '198234546234', '1234', '1234', '1234356789'),
(13, 'Binushka', 'Senadheera', 'dhanushka@gmail.com', '198234546234', '1234', '1234', '1234356789');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `exam`
--
ALTER TABLE `exam`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `inquire`
--
ALTER TABLE `inquire`
  ADD PRIMARY KEY (`exam_id`),
  ADD UNIQUE KEY `id` (`id`);

--
-- Indexes for table `notice`
--
ALTER TABLE `notice`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `student`
--
ALTER TABLE `student`
  ADD PRIMARY KEY (`stid`);

--
-- Indexes for table `tutor`
--
ALTER TABLE `tutor`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `exam`
--
ALTER TABLE `exam`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `inquire`
--
ALTER TABLE `inquire`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `notice`
--
ALTER TABLE `notice`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `student`
--
ALTER TABLE `student`
  MODIFY `stid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `tutor`
--
ALTER TABLE `tutor`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
