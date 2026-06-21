-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 11, 2026 at 06:56 PM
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
-- Database: `coliveconnect`
--

-- --------------------------------------------------------

--
-- Table structure for table `amenities`
--

CREATE TABLE `amenities` (
  `id` int(11) NOT NULL,
  `name` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `amenities`
--

INSERT INTO `amenities` (`id`, `name`) VALUES
(2, 'ac'),
(3, 'food'),
(1, 'wifi');

-- --------------------------------------------------------

--
-- Table structure for table `bookings`
--

CREATE TABLE `bookings` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `room_id` int(11) DEFAULT NULL,
  `check_in` date DEFAULT NULL,
  `check_out` date DEFAULT NULL,
  `status` enum('pending','confirmed','cancelled') DEFAULT 'pending',
  `payment_status` enum('pending','paid') DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `discount` int(11) DEFAULT 0,
  `final_price` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `bookings`
--

INSERT INTO `bookings` (`id`, `user_id`, `room_id`, `check_in`, `check_out`, `status`, `payment_status`, `created_at`, `discount`, `final_price`) VALUES
(1, 4, 1, NULL, NULL, NULL, NULL, '2026-04-05 12:23:01', 0, 0),
(5, 20, 16, '2026-04-01', '2026-04-08', 'pending', 'pending', '2026-04-19 14:53:38', 0, 12000),
(6, 21, 16, '2026-04-08', '2026-04-24', 'cancelled', 'pending', '2026-04-23 07:58:17', 0, 12000),
(7, 21, 16, '2026-04-30', '2026-05-01', 'cancelled', 'pending', '2026-04-23 10:59:35', 0, 12000),
(8, 21, 16, '2026-04-29', '2026-04-30', 'cancelled', 'pending', '2026-04-23 11:00:02', 0, 12000),
(9, 21, 16, '2026-04-25', '2026-04-28', 'cancelled', 'pending', '2026-04-25 06:03:17', 0, 12000),
(10, 21, 16, '2026-04-25', '2026-05-01', 'cancelled', 'pending', '2026-04-25 06:18:12', 0, 12000),
(11, 21, 17, '2026-04-27', '2026-04-28', 'cancelled', 'pending', '2026-04-25 08:28:47', 30, 35000),
(12, 21, 17, '2026-04-27', '2026-04-29', 'cancelled', 'pending', '2026-04-25 10:43:57', 0, 50000),
(13, 21, 17, '2026-04-27', '2026-04-29', 'cancelled', 'paid', '2026-04-25 10:44:07', 0, 50000),
(14, 21, 16, '2026-04-29', '2026-04-30', 'cancelled', 'pending', '2026-04-25 10:44:37', 0, 12000),
(15, 21, 17, '2026-04-29', '2026-04-30', 'cancelled', 'pending', '2026-04-25 10:45:06', 30, 35000),
(16, 21, 17, '2026-04-29', '2026-04-30', 'cancelled', 'paid', '2026-04-25 10:45:13', 30, 35000),
(17, 21, 16, '2026-04-28', '2026-04-30', 'cancelled', 'pending', '2026-04-27 04:49:19', 30, 8400),
(18, 21, 16, '2026-04-28', '2026-04-30', 'cancelled', 'paid', '2026-04-27 04:49:28', 30, 8400),
(19, 21, 16, '2026-04-28', '2026-04-30', 'cancelled', 'pending', '2026-04-27 06:51:14', 30, 8400),
(20, 21, 16, '2026-04-28', '2026-05-01', 'cancelled', 'paid', '2026-04-27 06:51:42', 30, 8400),
(21, 24, 16, '2026-05-13', '2026-05-14', 'cancelled', 'pending', '2026-05-10 17:15:58', 0, 12000),
(22, 24, 17, '2026-05-12', '2026-05-13', 'cancelled', 'pending', '2026-05-10 17:17:09', 30, 35000),
(23, 24, 16, '2026-05-18', '2026-05-19', 'cancelled', 'pending', '2026-05-10 17:41:52', 0, 12000),
(24, 24, 16, '2026-05-20', '2026-05-21', 'cancelled', 'pending', '2026-05-11 07:46:02', 0, 12000),
(25, 24, 16, '2026-05-13', '2026-05-16', 'cancelled', 'pending', '2026-05-11 07:46:36', 0, 12000),
(26, 24, 16, '2026-05-19', '2026-05-20', 'cancelled', 'pending', '2026-05-11 07:49:52', 30, 8400);

-- --------------------------------------------------------

--
-- Table structure for table `contact_messages`
--

CREATE TABLE `contact_messages` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `subject` varchar(100) DEFAULT NULL,
  `message` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `user_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `contact_messages`
--

INSERT INTO `contact_messages` (`id`, `name`, `email`, `subject`, `message`, `created_at`, `user_id`) VALUES
(1, 'Khushi', 'khushi@mail.com', 'Booking Issue', 'Facing booking Issues', '2026-04-30 06:24:10', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `messages`
--

CREATE TABLE `messages` (
  `id` int(11) NOT NULL,
  `sender_id` int(11) DEFAULT NULL,
  `receiver_id` int(11) DEFAULT NULL,
  `room_id` int(11) DEFAULT NULL,
  `message` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `messages`
--

INSERT INTO `messages` (`id`, `sender_id`, `receiver_id`, `room_id`, `message`, `created_at`) VALUES
(1, 16, 15, 3, 'dfrfqdf', '2026-04-08 14:30:55'),
(2, 17, 0, 2, 'hi need this room', '2026-04-08 15:54:00'),
(3, 8, 15, 3, 'Hi', '2026-04-16 19:34:01'),
(4, 9, 15, 16, 'Hi', '2026-04-18 05:34:56'),
(5, 9, 15, 16, 'Hi', '2026-04-18 05:34:58'),
(6, 15, 9, 16, 'Hi', '2026-04-18 05:39:16'),
(7, 20, 15, 16, 'JJJJJJJ', '2026-04-19 14:55:43'),
(8, 15, 20, 16, 'dfrfqdf', '2026-04-19 15:01:22'),
(9, 21, 22, 17, 'hello need more information about rhis room', '2026-04-25 06:38:41'),
(10, 22, 21, 17, 'okay this room costs rs 14500', '2026-04-25 06:40:17'),
(11, 21, 22, 17, 'okay', '2026-04-25 08:14:56'),
(14, 24, 15, 16, 'Jolly Rooms', '2026-05-11 07:52:27');

-- --------------------------------------------------------

--
-- Table structure for table `offers`
--

CREATE TABLE `offers` (
  `id` int(11) NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `discount` int(11) DEFAULT NULL,
  `type` enum('student','tourist','budget','premium') DEFAULT NULL,
  `valid_till` date DEFAULT NULL,
  `code` varchar(50) DEFAULT NULL,
  `expiry` date DEFAULT NULL,
  `room_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `offers`
--

INSERT INTO `offers` (`id`, `title`, `description`, `discount`, `type`, `valid_till`, `code`, `expiry`, `room_id`) VALUES
(1, 'College Student Discount', 'Only Applicable to college Students only', 30, NULL, NULL, 'SAVE30CSD', '2026-04-30', NULL),
(2, 'Mother\'s Day Special', 'Special Offers for Vaxctions celebrate Mothers day with joy and trat your MOm a holiday', 30, NULL, NULL, 'MOMS30', '2026-05-11', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `reviews`
--

CREATE TABLE `reviews` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `room_id` int(11) DEFAULT NULL,
  `rating` int(11) DEFAULT NULL,
  `comment` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `reviews`
--

INSERT INTO `reviews` (`id`, `user_id`, `room_id`, `rating`, `comment`, `created_at`) VALUES
(1, 21, 16, 4, 'wonderful rooms', '2026-04-25 06:20:39'),
(2, 21, 17, 5, 'best room and hotel I have ever visited', '2026-04-25 08:16:04');

-- --------------------------------------------------------

--
-- Table structure for table `rooms`
--

CREATE TABLE `rooms` (
  `id` int(11) NOT NULL,
  `owner_id` int(11) DEFAULT NULL,
  `title` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `location` varchar(255) DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL,
  `type` enum('furnished','semi','unfurnished') DEFAULT NULL,
  `rating` float DEFAULT 0,
  `total_reviews` int(11) DEFAULT 0,
  `lat` varchar(50) DEFAULT NULL,
  `lng` varchar(50) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `image` varchar(255) DEFAULT NULL,
  `status` enum('pending','approved','rejected') DEFAULT 'pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `rooms`
--

INSERT INTO `rooms` (`id`, `owner_id`, `title`, `description`, `location`, `price`, `type`, `rating`, `total_reviews`, `lat`, `lng`, `created_at`, `image`, `status`) VALUES
(16, 15, 'Furnished PG rooms', 'This is a furnished room used for PG rooms', 'Pune', 12000.00, 'furnished', 0, 0, NULL, NULL, '2026-04-18 05:20:11', NULL, 'approved'),
(17, 22, 'Furnished Rooms', 'Hi this is Furnished rooms', 'Delhi', 50000.00, 'furnished', 0, 0, NULL, NULL, '2026-04-25 06:27:29', NULL, 'approved'),
(18, 26, 'Furnished Rooms', 'Deluxe Rooms', 'Pune', 240000.00, 'furnished', 0, 0, NULL, NULL, '2026-05-10 17:08:36', NULL, 'approved');

-- --------------------------------------------------------

--
-- Table structure for table `room_amenities`
--

CREATE TABLE `room_amenities` (
  `room_id` int(11) NOT NULL,
  `amenity_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `room_amenities`
--

INSERT INTO `room_amenities` (`room_id`, `amenity_id`) VALUES
(16, 1),
(16, 2),
(16, 3),
(17, 1),
(17, 3),
(18, 1),
(18, 2),
(18, 3);

-- --------------------------------------------------------

--
-- Table structure for table `room_images`
--

CREATE TABLE `room_images` (
  `id` int(11) NOT NULL,
  `room_id` int(11) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `room_images`
--

INSERT INTO `room_images` (`id`, `room_id`, `image`) VALUES
(5, 16, '69e3148bd186c.jpg'),
(6, 17, '69ec5ed16dbb6.jpg'),
(7, 18, '6a00bb94f4192.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `role` enum('admin','owner','customer') DEFAULT 'customer',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `role`, `created_at`) VALUES
(9, 'Umang Arora', 'arora3@mail.com', '$2y$10$9b0LvIjlsuo64sytyQ57zuLhzC534gRC/VH5ykEfYEf.UTuObAb86', 'admin', '2026-04-07 19:19:52'),
(23, 'Khushi', 'khushi@mail.com', '$2y$10$4e8Ya4OLno./o787qUOc6O0TxT2Um0M07KIE0yW2ivJ18rZYGIS8K', 'customer', '2026-04-29 05:31:15'),
(24, 'Ashutosh', 'Ashu@mail.com', '$2y$10$QzG5gLWhTJhgUbH1VAvsSOZbAGD9A/0gGvXpRowjWGe4S1ya1/wbC', 'customer', '2026-05-10 16:58:54'),
(25, 'Zyan', 'Zyan@mail.com', '$2y$10$yqVBAsx85C8oDRGcfQVUce87vUzDr4GqNo/AqAx3Lebtu5YwXb8Ku', 'owner', '2026-05-10 17:04:17'),
(26, 'ZyanA', 'ZyanA@mail.com', '$2y$10$PocSAnopTRp4mqsJ/rHwTuYcW/Mseb3tNJ3ScI7H3FQNedwRdRVsS', 'owner', '2026-05-10 17:05:51');

-- --------------------------------------------------------

--
-- Table structure for table `wishlist`
--

CREATE TABLE `wishlist` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `room_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `wishlist`
--

INSERT INTO `wishlist` (`id`, `user_id`, `room_id`) VALUES
(1, 0, 1),
(2, 0, 2),
(4, 8, 1);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `amenities`
--
ALTER TABLE `amenities`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`);

--
-- Indexes for table `bookings`
--
ALTER TABLE `bookings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `contact_messages`
--
ALTER TABLE `contact_messages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `offers`
--
ALTER TABLE `offers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `reviews`
--
ALTER TABLE `reviews`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `rooms`
--
ALTER TABLE `rooms`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `room_amenities`
--
ALTER TABLE `room_amenities`
  ADD PRIMARY KEY (`room_id`,`amenity_id`),
  ADD KEY `amenity_id` (`amenity_id`);

--
-- Indexes for table `room_images`
--
ALTER TABLE `room_images`
  ADD PRIMARY KEY (`id`),
  ADD KEY `room_id` (`room_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `wishlist`
--
ALTER TABLE `wishlist`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `user_id` (`user_id`,`room_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `amenities`
--
ALTER TABLE `amenities`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `bookings`
--
ALTER TABLE `bookings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `contact_messages`
--
ALTER TABLE `contact_messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `messages`
--
ALTER TABLE `messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `offers`
--
ALTER TABLE `offers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `reviews`
--
ALTER TABLE `reviews`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `rooms`
--
ALTER TABLE `rooms`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `room_images`
--
ALTER TABLE `room_images`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `wishlist`
--
ALTER TABLE `wishlist`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `room_amenities`
--
ALTER TABLE `room_amenities`
  ADD CONSTRAINT `room_amenities_ibfk_1` FOREIGN KEY (`room_id`) REFERENCES `rooms` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `room_amenities_ibfk_2` FOREIGN KEY (`amenity_id`) REFERENCES `amenities` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `room_images`
--
ALTER TABLE `room_images`
  ADD CONSTRAINT `room_images_ibfk_1` FOREIGN KEY (`room_id`) REFERENCES `rooms` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;