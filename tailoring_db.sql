-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 15, 2025 at 05:40 PM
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
-- Database: `tailoring_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `username` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `clients`
--

CREATE TABLE `clients` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password` varchar(255) NOT NULL,
  `gender` enum('Male','Female') DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `city` varchar(100) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `height` decimal(5,2) DEFAULT NULL,
  `shoulder` decimal(5,2) DEFAULT NULL,
  `sleeve` decimal(5,2) DEFAULT NULL,
  `pants_length` decimal(5,2) DEFAULT NULL,
  `bottom_width` decimal(5,2) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `color` varchar(50) DEFAULT NULL,
  `date` date DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `hem_width` decimal(5,2) DEFAULT NULL,
  `contact` varchar(20) DEFAULT NULL,
  `photo` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `clients`
--

INSERT INTO `clients` (`id`, `name`, `email`, `password`, `gender`, `image`, `city`, `description`, `height`, `shoulder`, `sleeve`, `pants_length`, `bottom_width`, `phone`, `color`, `date`, `user_id`, `created_at`, `hem_width`, `contact`, `photo`) VALUES
(3, 'sami', '', '', NULL, NULL, NULL, NULL, 33.00, 223.00, 33.00, 22.00, NULL, NULL, 'blue', NULL, 2, '2025-06-30 07:00:00', 221.00, '0795688765', 'client_2_1751280032.png'),
(4, 'hares', '', '', NULL, NULL, NULL, NULL, -0.17, 0.12, -0.15, -0.19, NULL, NULL, 'red', NULL, 2, '2025-06-30 07:00:00', -0.19, '0795688765', 'client_2_1751284533.png'),
(5, 'omid', '', '', NULL, NULL, NULL, NULL, 40.00, 18.00, 23.00, 44.00, NULL, NULL, 'blue', NULL, 2, '2025-06-30 07:00:00', 0.00, '0795688765', 'client_2_1751285855.png'),
(6, 'navid', '', '', NULL, NULL, NULL, NULL, 22.00, 22.00, 33.00, 44.00, NULL, NULL, 'brown', NULL, 2, '2025-06-30 07:00:00', 66.00, '0795688765', 'client_2_1751299118.png'),
(7, 'sami', '', '', NULL, NULL, NULL, NULL, 22.00, 33.00, 44.00, 55.00, NULL, NULL, 'red', NULL, 5, '2025-06-30 07:00:00', 22.00, '0795688765', 'client_5_1751305840.png'),
(8, 'abib', '', '', NULL, NULL, NULL, NULL, 22.00, 33.00, 33.00, 34.00, NULL, NULL, 'red', NULL, 1, '2025-06-30 07:00:00', 22.00, '0795688765', 'client_1_1751306017.png'),
(9, 'hares', '', '', NULL, NULL, NULL, NULL, 11.00, 22.00, 33.00, 44.00, NULL, NULL, 'red', NULL, 2, '2025-07-01 07:00:00', 55.00, '0795688765', 'client_2_1751359280.png'),
(10, 'dfd', '', '', NULL, NULL, NULL, NULL, 11.00, 22.00, 33.00, 999.99, NULL, NULL, '22', NULL, 2, '2025-07-01 07:00:00', 33.00, '44', 'client_2_1751359336.png'),
(11, 'farshid', '', '', NULL, NULL, NULL, NULL, 22.00, 33.00, 33.00, 22.00, NULL, NULL, 'blue', NULL, 2, '2025-07-01 07:00:00', 33.00, '0795688763', 'client_2_1751361535.png'),
(12, 'latif', '', '', NULL, NULL, NULL, NULL, 22.00, 33.00, 4.00, 22.00, NULL, NULL, 'blue', NULL, 7, '2025-07-01 07:00:00', 55.00, '0795688765', 'client_7_1751367445.png');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `country` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `role` varchar(50) NOT NULL DEFAULT 'admin'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `country`, `password`, `created_at`, `role`) VALUES
(1, 'ali', 'user@gmail.com', 'United States of America', '$2y$10$TBd8E/mv2tPhUP.BkH4S2.lvbBXErxNw4TNROlBDUoqZo3W.USf2W', '2025-06-30 09:49:10', 'admin'),
(2, 'tamim', 'tamim@gmail.com', 'United Kingdom', '$2y$10$xD5Ptw/Lr2KzGiQKef/3g.n9tksrsyZCJY6foDDzUdCsyS5zzxqI2', '2025-06-30 10:13:56', 'admin'),
(3, 'ali2', 'user2@gmail.com', 'Germany', '$2y$10$.xUaxkho9rFx9rMgIWAofOQcOMIVl8vtrN9uQa1kSXtH5yjUvnr8m', '2025-06-30 11:20:16', 'admin'),
(4, 'towfiq', 'tofiq@gmil.com', 'United States of America', '$2y$10$9TJQy3C078nmgsayVoB86OKF/hrKrDhy7Xn5LkmTMg/68t/QX.Y3a', '2025-06-30 12:19:04', 'admin'),
(5, 'javid', 'javid@gmail.com', 'United States of America', '$2y$10$K2oskpFTaRheKpsTvqLAXeTbFfdV5v6eObtgmoJFdjE3gIUpCSh4.', '2025-06-30 17:43:47', 'client'),
(6, 'jalal', 'jalal@gmai.com', 'India', '$2y$10$3NF31DbWeUQ7dd0ymTdpt.cNteMm7KoU1YdeSR.6o2J7J6AiAFbsq', '2025-07-01 08:44:14', 'client'),
(7, 'latif', 'latif@gmai.com', 'India', '$2y$10$juAsxiT0O6L7ECioXpEs4OgkkALQ00uaefWyZsGwN6vOd0Bpzw30G', '2025-07-01 10:56:37', 'client');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `clients`
--
ALTER TABLE `clients`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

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
-- AUTO_INCREMENT for table `clients`
--
ALTER TABLE `clients`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `clients`
--
ALTER TABLE `clients`
  ADD CONSTRAINT `clients_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
