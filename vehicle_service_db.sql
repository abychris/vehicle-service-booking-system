-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: May 29, 2026 at 06:02 AM
-- Server version: 8.0.30
-- PHP Version: 8.1.10

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `vehicle_service_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` int NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `full_name`, `email`, `password`, `created_at`) VALUES
(1, 'Administrator', 'admin@vehicleservice.com', '$2y$10$9SwMOPC/wQiBCPAjukfNqeZN.HpMfB2iu3ayxak3nxDmV/ZLXrVHW', '2026-05-02 16:20:57');

-- --------------------------------------------------------

--
-- Table structure for table `bookings`
--

CREATE TABLE `bookings` (
  `id` int NOT NULL,
  `booking_no` varchar(20) NOT NULL,
  `user_id` int NOT NULL,
  `vehicle_id` int NOT NULL,
  `mechanic_id` int DEFAULT NULL,
  `booking_date` date NOT NULL,
  `booking_time` time NOT NULL,
  `total_amount` decimal(10,2) DEFAULT '0.00',
  `status` enum('pending','confirmed','in_progress','completed','cancelled') DEFAULT 'pending',
  `payment_status` enum('unpaid','paid') DEFAULT 'unpaid',
  `payment_method` enum('cash','online') DEFAULT 'cash',
  `notes` text,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `bookings`
--

INSERT INTO `bookings` (`id`, `booking_no`, `user_id`, `vehicle_id`, `mechanic_id`, `booking_date`, `booking_time`, `total_amount`, `status`, `payment_status`, `payment_method`, `notes`, `created_at`, `updated_at`) VALUES
(1, 'BK74DAAAC8', 1, 1, 1, '2026-05-04', '14:00:00', '299.00', 'completed', 'paid', 'online', '', '2026-05-02 17:50:12', '2026-05-13 19:20:32'),
(2, 'BK4764DFC9', 2, 2, 1, '2026-05-09', '09:00:00', '299.00', 'completed', 'paid', 'online', 'Clean the interiors as well. Thank you.', '2026-05-06 22:50:44', '2026-05-22 03:40:29'),
(3, 'BKCED96ADF', 2, 2, 3, '2026-05-09', '11:00:00', '2097.00', 'completed', 'paid', 'online', '', '2026-05-07 09:34:33', '2026-05-13 19:15:27'),
(4, 'BKFF464298', 3, 3, 4, '2026-05-22', '14:00:00', '2797.00', 'completed', 'paid', 'online', 'Do not use low quality products', '2026-05-13 17:31:50', '2026-05-13 17:51:24'),
(5, 'BK6BACEED5', 3, 4, 1, '2026-05-15', '15:00:00', '7791.00', 'completed', 'paid', 'online', '', '2026-05-13 17:45:30', '2026-05-13 17:52:49'),
(6, 'BK4C5BA050', 4, 5, 3, '2026-05-23', '10:00:00', '2597.00', 'completed', 'paid', 'online', 'Free', '2026-05-20 06:43:57', '2026-05-20 06:46:04'),
(7, 'BK14770ACD', 2, 2, 1, '2026-05-27', '13:00:00', '299.00', 'pending', 'unpaid', 'online', 'do it properly', '2026-05-22 08:47:59', '2026-05-22 08:47:59'),
(8, 'BK7C6CD21D', 2, 2, 2, '2026-05-30', '13:00:00', '299.00', 'pending', 'paid', 'online', '', '2026-05-29 05:28:26', '2026-05-29 05:29:23');

-- --------------------------------------------------------

--
-- Table structure for table `booking_services`
--

CREATE TABLE `booking_services` (
  `id` int NOT NULL,
  `booking_id` int NOT NULL,
  `service_id` int NOT NULL,
  `price` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `booking_services`
--

INSERT INTO `booking_services` (`id`, `booking_id`, `service_id`, `price`) VALUES
(1, 1, 2, '299.00'),
(2, 2, 2, '299.00'),
(3, 3, 1, '499.00'),
(4, 3, 3, '999.00'),
(5, 3, 9, '599.00'),
(6, 4, 2, '299.00'),
(7, 4, 1, '499.00'),
(8, 4, 6, '1999.00'),
(9, 5, 2, '299.00'),
(10, 5, 5, '1499.00'),
(11, 5, 7, '799.00'),
(12, 5, 1, '499.00'),
(13, 5, 4, '399.00'),
(14, 5, 6, '1999.00'),
(15, 5, 3, '999.00'),
(16, 5, 9, '599.00'),
(17, 5, 8, '699.00'),
(18, 6, 2, '299.00'),
(19, 6, 5, '1499.00'),
(20, 6, 7, '799.00'),
(21, 7, 2, '299.00'),
(22, 8, 2, '299.00');

-- --------------------------------------------------------

--
-- Table structure for table `contact_messages`
--

CREATE TABLE `contact_messages` (
  `id` int NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `subject` varchar(200) NOT NULL,
  `message` text NOT NULL,
  `is_read` tinyint(1) DEFAULT '0',
  `admin_reply` text,
  `replied_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `contact_messages`
--

INSERT INTO `contact_messages` (`id`, `name`, `email`, `subject`, `message`, `is_read`, `admin_reply`, `replied_at`, `created_at`) VALUES
(1, 'Prasanth', 'prasanth1@gmail.com', 'Hi', 'Hi. I am Prasanth!', 1, NULL, NULL, '2026-05-13 17:55:43');

-- --------------------------------------------------------

--
-- Table structure for table `mechanics`
--

CREATE TABLE `mechanics` (
  `id` int NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) DEFAULT NULL,
  `phone` varchar(15) NOT NULL,
  `specialization` varchar(150) DEFAULT NULL,
  `experience_years` int DEFAULT '0',
  `profile_pic` varchar(255) DEFAULT 'default.png',
  `status` enum('available','busy','inactive') DEFAULT 'available',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `mechanics`
--

INSERT INTO `mechanics` (`id`, `full_name`, `email`, `password`, `phone`, `specialization`, `experience_years`, `profile_pic`, `status`, `created_at`) VALUES
(1, 'Rajesh Kumar', 'rajesh@vs.com', '$2y$10$9SS61eWjpOLX41HF5MxrH.WJxlkQQ0ExwF0jRd8DRwswRWjxe7Xl.', '9876543210', 'Engine & Transmission', 8, 'default.png', 'available', '2026-05-02 16:20:57'),
(2, 'Suresh Patel', 'suresh@vs.com', '$2y$10$9SS61eWjpOLX41HF5MxrH.WJxlkQQ0ExwF0jRd8DRwswRWjxe7Xl.', '9876543211', 'Electrical Systems', 5, 'default.png', 'available', '2026-05-02 16:20:57'),
(3, 'Amit Singh', 'amit@vs.com', '$2y$10$9SS61eWjpOLX41HF5MxrH.WJxlkQQ0ExwF0jRd8DRwswRWjxe7Xl.', '9876543212', 'Body Work & Paint', 6, 'default.png', 'available', '2026-05-02 16:20:57'),
(4, 'Deepak Verma', 'deepak@vs.com', '$2y$10$9SS61eWjpOLX41HF5MxrH.WJxlkQQ0ExwF0jRd8DRwswRWjxe7Xl.', '9876543213', 'AC & Cooling Systems', 4, 'default.png', 'available', '2026-05-02 16:20:57');

-- --------------------------------------------------------

--
-- Table structure for table `reviews`
--

CREATE TABLE `reviews` (
  `id` int NOT NULL,
  `booking_id` int NOT NULL,
  `user_id` int NOT NULL,
  `rating` int NOT NULL,
  `review_text` text,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ;

--
-- Dumping data for table `reviews`
--

INSERT INTO `reviews` (`id`, `booking_id`, `user_id`, `rating`, `review_text`, `created_at`) VALUES
(1, 5, 3, 4, 'It was fast and a good experience. 10/10', '2026-05-13 18:43:14'),
(2, 1, 1, 5, 'Very good service. 10/10', '2026-05-13 19:21:31');

-- --------------------------------------------------------

--
-- Table structure for table `services`
--

CREATE TABLE `services` (
  `id` int NOT NULL,
  `service_name` varchar(150) NOT NULL,
  `description` text,
  `price` decimal(10,2) NOT NULL,
  `duration_hours` int DEFAULT '1',
  `category` varchar(100) DEFAULT NULL,
  `status` enum('active','inactive') DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `services`
--

INSERT INTO `services` (`id`, `service_name`, `description`, `price`, `duration_hours`, `category`, `status`, `created_at`) VALUES
(1, 'Oil Change', 'Complete engine oil and filter replacement', '499.00', 1, 'Maintenance', 'active', '2026-05-02 16:20:57'),
(2, 'Full Car Wash', 'Interior and exterior cleaning with polish', '299.00', 2, 'Cleaning', 'active', '2026-05-02 16:20:57'),
(3, 'Brake Service', 'Brake pad inspection and replacement', '999.00', 2, 'Safety', 'active', '2026-05-02 16:20:57'),
(4, 'Tire Rotation', 'Rotate all four tires for even wear', '399.00', 1, 'Maintenance', 'active', '2026-05-02 16:20:57'),
(5, 'AC Service', 'Air conditioning gas refill and inspection', '1499.00', 3, 'Comfort', 'active', '2026-05-02 16:20:57'),
(6, 'Engine Tune-Up', 'Full engine diagnostic and tune-up', '1999.00', 4, 'Performance', 'active', '2026-05-02 16:20:57'),
(7, 'Battery Replacement', 'Battery test and replacement if needed', '799.00', 1, 'Electrical', 'active', '2026-05-02 16:20:57'),
(8, 'Wheel Alignment', 'Four-wheel computerized alignment', '699.00', 2, 'Safety', 'active', '2026-05-02 16:20:57'),
(9, 'Suspension Check', 'Full suspension and steering inspection', '599.00', 2, 'Safety', 'active', '2026-05-02 16:20:57'),
(10, 'Full Service Package', 'Complete vehicle check and service', '3999.00', 6, 'Premium', 'active', '2026-05-02 16:20:57');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(15) NOT NULL,
  `password` varchar(255) NOT NULL,
  `address` text,
  `profile_pic` varchar(255) DEFAULT 'default.png',
  `status` enum('active','inactive') DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `full_name`, `email`, `phone`, `password`, `address`, `profile_pic`, `status`, `created_at`) VALUES
(1, 'Test User', 'testuser1777744043@example.com', '1234567890', '$2y$10$6MCR.YG.CWcb3/xoe7Vsz.N75L9aC3nP8kXauaTF0kPfZbX0Oebd2', NULL, 'default.png', 'active', '2026-05-02 17:47:23'),
(2, 'user1', 'user1@gmail.com', '9856721235', '$2y$10$c6c2gDx6ndyYK0sEGnaw0OECVAiHcSEN4VR6e4jcr89d4ODdMXMDa', '', 'default.png', 'active', '2026-05-06 22:40:14'),
(3, 'Prasanth', 'prasanth1@gmail.com', '7463426532', '$2y$10$horiStDkrv.JqQqEYg3hmOSUMj8ril5vcUIKRBqcSnLh3l4JNOYCK', '', 'default.png', 'active', '2026-05-13 17:28:46'),
(4, 'abdul basith', 'basith123@gmail.com', '6234564933', '$2y$10$6EsYprU638FH3xNgYLswbuhOYrpOxIEgp3z8p95jz4x5FWHnfAfZC', '', 'default.png', 'active', '2026-05-20 06:42:08');

-- --------------------------------------------------------

--
-- Table structure for table `vehicles`
--

CREATE TABLE `vehicles` (
  `id` int NOT NULL,
  `user_id` int NOT NULL,
  `vehicle_name` varchar(100) NOT NULL,
  `vehicle_type` enum('Car','Bike','Truck','Bus','Other') NOT NULL,
  `brand` varchar(100) NOT NULL,
  `model` varchar(100) NOT NULL,
  `year` year NOT NULL,
  `registration_no` varchar(50) NOT NULL,
  `color` varchar(50) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `vehicles`
--

INSERT INTO `vehicles` (`id`, `user_id`, `vehicle_name`, `vehicle_type`, `brand`, `model`, `year`, `registration_no`, `color`, `created_at`) VALUES
(1, 1, 'My Car', 'Car', 'Toyota', 'Camry', 2020, 'ABC-1777744043', NULL, '2026-05-02 17:47:23'),
(2, 2, 'Honda City', 'Car', 'Honda', 'City', 2015, 'KL32AC4568', 'Grey', '2026-05-06 22:41:33'),
(3, 3, 'Rolls Royce Phantom', 'Car', 'Rolls  Royce', 'Phantom', 2023, 'KL46WA2123', 'White', '2026-05-13 17:30:03'),
(4, 3, 'Dodge Charger', 'Car', 'Dodge', 'Charger', 2018, 'KL47ER5734', 'Wine Red', '2026-05-13 17:41:34'),
(5, 4, 'Mercedez Benz', 'Car', 'Mercedez', 'C100', 2020, 'KL3574638', 'Silver', '2026-05-20 06:43:05');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `bookings`
--
ALTER TABLE `bookings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `booking_no` (`booking_no`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `vehicle_id` (`vehicle_id`),
  ADD KEY `mechanic_id` (`mechanic_id`);

--
-- Indexes for table `booking_services`
--
ALTER TABLE `booking_services`
  ADD PRIMARY KEY (`id`),
  ADD KEY `booking_id` (`booking_id`),
  ADD KEY `service_id` (`service_id`);

--
-- Indexes for table `contact_messages`
--
ALTER TABLE `contact_messages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `mechanics`
--
ALTER TABLE `mechanics`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `reviews`
--
ALTER TABLE `reviews`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `booking_id` (`booking_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `services`
--
ALTER TABLE `services`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `vehicles`
--
ALTER TABLE `vehicles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `registration_no` (`registration_no`),
  ADD KEY `user_id` (`user_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `bookings`
--
ALTER TABLE `bookings`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `booking_services`
--
ALTER TABLE `booking_services`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `contact_messages`
--
ALTER TABLE `contact_messages`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `mechanics`
--
ALTER TABLE `mechanics`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `reviews`
--
ALTER TABLE `reviews`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `services`
--
ALTER TABLE `services`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `vehicles`
--
ALTER TABLE `vehicles`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `bookings`
--
ALTER TABLE `bookings`
  ADD CONSTRAINT `bookings_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `bookings_ibfk_2` FOREIGN KEY (`vehicle_id`) REFERENCES `vehicles` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `bookings_ibfk_3` FOREIGN KEY (`mechanic_id`) REFERENCES `mechanics` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `booking_services`
--
ALTER TABLE `booking_services`
  ADD CONSTRAINT `booking_services_ibfk_1` FOREIGN KEY (`booking_id`) REFERENCES `bookings` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `booking_services_ibfk_2` FOREIGN KEY (`service_id`) REFERENCES `services` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `reviews`
--
ALTER TABLE `reviews`
  ADD CONSTRAINT `reviews_ibfk_1` FOREIGN KEY (`booking_id`) REFERENCES `bookings` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `reviews_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `vehicles`
--
ALTER TABLE `vehicles`
  ADD CONSTRAINT `vehicles_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
