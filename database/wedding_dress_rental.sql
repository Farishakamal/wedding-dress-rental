-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 23, 2025 at 05:39 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `wedding_dress_rental`
--

-- --------------------------------------------------------

--
-- Table structure for table `bookings`
--

CREATE TABLE `bookings` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `dress_name` varchar(100) NOT NULL,
  `rental_date` date NOT NULL,
  `duration_days` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `bookings`
--

INSERT INTO `bookings` (`id`, `user_id`, `dress_name`, `rental_date`, `duration_days`, `created_at`) VALUES
(1, 1, 'Classic', '2025-05-05', 6, '2025-05-05 14:07:55'),
(2, 4, 'Classic', '2025-05-31', 5, '2025-05-05 15:42:52'),
(4, 2, 'Vintage', '2026-04-04', 2, '2025-05-08 03:37:51'),
(9, 6, 'Classic', '2025-06-26', 8, '2025-05-11 17:10:42'),
(11, 1, 'Modern', '2025-05-31', 4, '2025-05-22 09:16:10'),
(12, 8, 'Classic', '2025-06-20', 4, '2025-05-22 16:02:08'),
(13, 8, 'Modern', '2025-07-12', 2, '2025-05-22 16:02:58'),
(16, 7, 'Modern', '2025-06-25', 1, '2025-05-23 03:23:38');

-- --------------------------------------------------------

--
-- Table structure for table `feedback`
--

CREATE TABLE `feedback` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `message` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `subject` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `feedback`
--

INSERT INTO `feedback` (`id`, `user_id`, `message`, `created_at`, `subject`) VALUES
(1, 4, 'classic wedding dress ni cantik sangat bila pakai, namapak ayu dan cute. LOVEEE', '2025-05-05 16:46:52', 'classic wedding dress'),
(2, 2, 'Senang nak book!!!!!', '2025-05-08 03:38:59', 'wedding dress'),
(3, 6, 'Vintage dress ni sangat cantik!!', '2025-05-11 16:53:19', 'Vintage Dress'),
(4, 1, 'the dress so beautiful!!', '2025-05-22 13:12:47', 'Modern Dress'),
(5, 7, 'Easy to booking!!', '2025-05-23 03:24:13', 'Modern Dress');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `reset_token` varchar(100) DEFAULT NULL,
  `reset_expire` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `full_name`, `email`, `password_hash`, `reset_token`, `reset_expire`, `created_at`) VALUES
(1, 'farisha', 'nurfarisha024@gmail.com', '$2y$10$guPbYFuGwEmbdMsbCrCqEuB336waw15X0/pE2V2N48Z9RiIJxRSjO', NULL, NULL, '2025-05-05 04:51:44'),
(2, 'Syahirah Nabihah', 'syahirah@gmail.com', '$2y$10$knPLPbFhEv5O8bLAMwpO6OAhrQ6FjDweMMjfcEHOQbn/2LXwPxoVG', NULL, NULL, '2025-05-05 05:49:27'),
(3, 'Balqis Farzana ', 'balqis@gmail', '$2y$10$LXLi1mgRX81k3FFUtOBKpe96cCcVevJVnEN26mSjf3zpsymfBaVyK', NULL, NULL, '2025-05-05 05:51:11'),
(4, 'ain', 'ain@gmail.com', '$2y$10$ABDsLWjOO3t87nTR2oqNIeqNWOAqiGXS.Ijo/kwTgADbeRxNaCoW2', NULL, NULL, '2025-05-05 15:40:48'),
(5, 'hidayah', 'hidayah@gmail.com', '$2y$10$6QWcVtylbzcs1zHrTU49nuI012v2TADz33FedGsTkC7aYg8a8qCAS', NULL, NULL, '2025-05-06 16:31:40'),
(6, 'Dahlia', 'dahlia@gmail.com', '$2y$10$dSvS4spotmxK3d3ClIcLyOGeQT2JO7t4aEaWnwLV6daZzA4Moj5.S', NULL, NULL, '2025-05-11 16:27:28'),
(7, 'mak', 'mak@gmail.com', '$2y$10$3LG2xI/Tc8GSPfrjz.hHfuf8rAAileLkx3rDvFdLm0gN5STmP9Xje', NULL, NULL, '2025-05-22 09:32:40'),
(8, 'yusra', 'yusra@gmail.com', '$2y$10$DWtVczHFY0Loch/1B8zFGOYDqDcP8xqcOHGD8hi8fSPMO4Qd51tlS', NULL, NULL, '2025-05-22 16:01:29');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `bookings`
--
ALTER TABLE `bookings`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `feedback`
--
ALTER TABLE `feedback`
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
-- AUTO_INCREMENT for table `bookings`
--
ALTER TABLE `bookings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `feedback`
--
ALTER TABLE `feedback`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `bookings`
--
ALTER TABLE `bookings`
  ADD CONSTRAINT `bookings_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `feedback`
--
ALTER TABLE `feedback`
  ADD CONSTRAINT `feedback_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
