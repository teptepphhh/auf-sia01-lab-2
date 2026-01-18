-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 15, 2026 at 06:14 PM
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
-- Database: `sia_lab2`
--

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `fullname` varchar(150) NOT NULL,
  `email` varchar(150) NOT NULL,
  `username` varchar(100) NOT NULL,
  `passwd` varchar(255) NOT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `fullname`, `email`, `username`, `passwd`, `created_at`) VALUES
(6, 'Vice Ganda', 'viceganda@gmail.com', 'ronan123', '$2y$10$Yu/2cxZ3ULmjaLBZ9/m.Z.D9NaUQnko2rtByjQNmhNscLJvfbYeCm', '2026-01-16 00:44:14'),
(7, 'Stephanie Joy Feliciano Revano', 'stephaniejoyrevano@gmail.com', 'steph123', '$2y$10$symiGE75ApGDLJqNFGFtUuuYo2Etm93iQVVca34/5sJR7tqt6Ph3e', '2026-01-16 00:44:14'),
(8, 'Atong Ang', 'stephaniejoyrevano26@gmail.com', 'atong123', '$2y$10$n0j5qsEr80VjiQva8BJoN.ZJkuQNjTCOwAMs8N3MpV3Id7uyt4s0e', '2026-01-16 00:44:14'),
(9, 'Kendall Jenner', 'kendall@gmail.com', 'kendal123', '$2y$10$46Uj6PmpIyFHkS8UxR/OI.0yiTEElpzm66QCQKcfDq3riSkGnuYo2', '2026-01-16 00:50:07'),
(10, 'Zarayah Viste', 'zarayah@gmail.com', 'zarayah123', '$2y$10$VT7HpeW87S0NrFv5QpF7sOHiIX8b4BG6jtmjK1RC6Y63jSCvyZrcq', '2026-01-16 00:51:38');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
