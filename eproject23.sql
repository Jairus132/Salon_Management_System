-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Mar 11, 2026 at 08:07 AM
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
-- Database: `eproject23`
--

-- --------------------------------------------------------

--
-- Table structure for table `appointments`
--

CREATE TABLE `appointments` (
  `id` int(11) NOT NULL,
  `client_id` int(11) NOT NULL,
  `service_id` int(11) NOT NULL,
  `stylist_id` int(11) NOT NULL,
  `date` date NOT NULL,
  `time` time NOT NULL,
  `status` enum('booked','rescheduled','completed','cancelled') DEFAULT 'booked',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `appointments`
--

INSERT INTO `appointments` (`id`, `client_id`, `service_id`, `stylist_id`, `date`, `time`, `status`, `created_at`) VALUES
(6, 3, 1, 2, '2026-04-28', '12:10:00', 'completed', '2026-03-03 15:06:11'),
(7, 1, 4, 3, '2026-03-27', '02:50:00', 'booked', '2026-03-03 15:46:40'),
(9, 4, 2, 3, '2026-03-26', '22:48:00', 'booked', '2026-03-03 17:43:28'),
(10, 5, 3, 1, '2026-10-28', '08:00:00', 'booked', '2026-03-03 19:27:34'),
(11, 6, 3, 2, '2026-09-29', '16:00:00', 'completed', '2026-03-03 19:57:01'),
(12, 7, 2, 3, '2026-03-29', '03:02:00', 'completed', '2026-03-03 19:59:46'),
(13, 2, 4, 1, '2026-03-25', '07:16:00', 'booked', '2026-03-03 20:10:05'),
(14, 8, 1, 1, '2026-04-10', '18:00:00', 'booked', '2026-03-03 20:20:56'),
(15, 9, 3, 1, '2026-03-25', '01:53:00', 'completed', '2026-03-03 20:47:56'),
(16, 10, 4, 1, '2026-03-28', '02:00:00', 'booked', '2026-03-04 16:51:21'),
(21, 11, 2, 2, '2026-03-25', '04:07:00', 'booked', '2026-03-04 19:01:52'),
(22, 12, 4, 0, '2026-03-26', '15:00:00', 'booked', '2026-03-08 10:19:31'),
(24, 3, 2, 1, '2026-09-09', '22:32:00', 'booked', '2026-03-09 04:32:07'),
(25, 14, 5, 1, '2026-11-20', '23:31:00', 'rescheduled', '2026-03-09 16:13:08'),
(26, 13, 7, 1, '2026-03-26', '15:32:00', 'booked', '2026-03-09 16:32:58');

-- --------------------------------------------------------

--
-- Table structure for table `clients`
--

CREATE TABLE `clients` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `clients`
--

INSERT INTO `clients` (`id`, `name`, `email`, `phone`, `created_at`) VALUES
(1, 'Mercy', NULL, NULL, '2026-03-03 14:21:56'),
(2, 'Jay', NULL, NULL, '2026-03-03 14:55:08'),
(3, 'Jairus', NULL, NULL, '2026-03-03 15:06:11'),
(4, 'vivel', NULL, NULL, '2026-03-03 15:51:44'),
(5, 'Valya', NULL, NULL, '2026-03-03 19:27:34'),
(6, 'elna', NULL, NULL, '2026-03-03 19:57:01'),
(7, 'Mica', NULL, NULL, '2026-03-03 19:59:46'),
(8, 'Neriha', NULL, NULL, '2026-03-03 20:20:56'),
(9, 'Valentina', NULL, NULL, '2026-03-03 20:47:56'),
(10, 'Jennie', 'jennie@gmail.com', NULL, '2026-03-04 16:51:21'),
(11, 'Ramos', NULL, NULL, '2026-03-04 19:01:52'),
(12, 'mery', NULL, NULL, '2026-03-08 10:19:31'),
(13, 'Fedora', 'feddy@gmail.com', NULL, '2026-03-09 04:23:34'),
(14, 'Jane', 'jane@gmail.com', NULL, '2026-03-09 16:13:08');

-- --------------------------------------------------------

--
-- Table structure for table `feedback`
--

CREATE TABLE `feedback` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `message` text NOT NULL,
  `submitted_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `feedback`
--

INSERT INTO `feedback` (`id`, `name`, `email`, `message`, `submitted_at`) VALUES
(1, 'Jairus', 'jairus@gmail.com', 'NICE', '2026-03-05 18:00:05'),
(2, 'teahyung', 'tae@gmail.com', 'verygood', '2026-03-08 13:12:04'),
(3, 'vivel', 'vivel@gmail.com', 'excellent', '2026-03-08 13:15:13'),
(4, 'Rm', 'ramos@gmail.com', 'kill it', '2026-03-08 17:46:02');

-- --------------------------------------------------------

--
-- Table structure for table `inventory`
--

CREATE TABLE `inventory` (
  `id` int(11) NOT NULL,
  `item_name` varchar(100) NOT NULL,
  `quantity` int(11) NOT NULL DEFAULT 0,
  `price` decimal(10,2) NOT NULL DEFAULT 0.00,
  `status` enum('Available','Out of Stock') DEFAULT 'Available',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `inventory`
--

INSERT INTO `inventory` (`id`, `item_name`, `quantity`, `price`, `status`, `created_at`) VALUES
(1, 'Hair Shampoo', 5, 12.50, 'Available', '2026-03-04 18:46:22'),
(2, 'Hair Conditioner', 4, 15.00, 'Available', '2026-03-04 18:46:22'),
(3, 'Hair Gel', 5, 8.75, 'Available', '2026-03-04 18:46:22'),
(4, 'Hair Dryer', 1, 45.00, 'Available', '2026-03-04 18:46:22'),
(5, 'Hair Scissors', 5, 20.00, 'Available', '2026-03-04 18:46:22');

-- --------------------------------------------------------

--
-- Table structure for table `invoices`
--

CREATE TABLE `invoices` (
  `id` int(11) NOT NULL,
  `invoice_no` varchar(50) NOT NULL,
  `client_id` int(11) NOT NULL,
  `appointment_id` int(11) DEFAULT NULL,
  `total_amount` decimal(10,2) NOT NULL,
  `payment_method` varchar(50) DEFAULT NULL,
  `payment_status` enum('paid','unpaid') DEFAULT 'unpaid',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `invoices`
--

INSERT INTO `invoices` (`id`, `invoice_no`, `client_id`, `appointment_id`, `total_amount`, `payment_method`, `payment_status`, `created_at`) VALUES
(1, 'INV1772718096', 9, 15, 25.00, NULL, 'unpaid', '2026-03-05 13:41:36'),
(2, 'INV1772718617', 5, 10, 25.00, NULL, 'unpaid', '2026-03-05 13:50:17'),
(3, 'INV1772719188', 3, 6, 20.00, NULL, 'unpaid', '2026-03-05 13:59:48'),
(4, 'INV1772719643', 7, 12, 250.00, 'card', 'paid', '2026-03-05 14:07:23'),
(5, 'INV1772719717', 8, 14, 770.00, 'card', 'paid', '2026-03-05 14:08:37'),
(6, 'INV1772720175', 5, 10, 625.00, 'online', 'paid', '2026-03-05 14:16:15'),
(7, 'INV1772720605', 1, 7, 15.00, NULL, 'unpaid', '2026-03-05 14:23:25'),
(8, 'INV1772720790', 3, 6, 220.00, 'card', 'paid', '2026-03-05 14:26:30'),
(9, 'INV1772720985', 5, 10, 2125.00, 'online', 'paid', '2026-03-05 14:29:45'),
(10, 'INV1772721521', 6, 11, 3125.00, 'cash', 'paid', '2026-03-05 14:38:41'),
(11, 'INV1772776358', 4, 9, 930.00, 'online', 'paid', '2026-03-06 05:52:38'),
(12, 'INV1772776382', 9, 15, 225.00, 'card', 'paid', '2026-03-06 05:53:02'),
(13, 'INV1772776958', 5, 10, 175.00, 'card', 'paid', '2026-03-06 06:02:38'),
(14, 'INV1772909159', 8, 14, 1200.00, NULL, 'unpaid', '2026-03-07 18:45:59'),
(15, 'INV1772909350', 5, 10, 265.00, 'online', 'paid', '2026-03-07 18:49:10'),
(16, 'INV1772909691', 10, 16, 915.00, 'card', 'paid', '2026-03-07 18:54:51'),
(17, 'INV1772974917', 12, 22, 15.00, NULL, 'unpaid', '2026-03-08 13:01:57'),
(18, 'INV1772988675', 11, 21, 30.00, 'online', 'paid', '2026-03-08 16:51:15'),
(19, 'INV1772995799', 10, 16, 15.00, NULL, 'unpaid', '2026-03-08 18:49:59'),
(20, 'INV1773027127', 6, 11, 25.00, NULL, 'unpaid', '2026-03-09 03:32:07');

-- --------------------------------------------------------

--
-- Table structure for table `invoice_items`
--

CREATE TABLE `invoice_items` (
  `id` int(11) NOT NULL,
  `invoice_id` int(11) NOT NULL,
  `item_type` enum('service','product') NOT NULL,
  `item_id` int(11) NOT NULL,
  `quantity` int(11) DEFAULT 1,
  `price` decimal(10,2) NOT NULL,
  `subtotal` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `invoice_items`
--

INSERT INTO `invoice_items` (`id`, `invoice_id`, `item_type`, `item_id`, `quantity`, `price`, `subtotal`) VALUES
(1, 1, 'service', 3, 1, 25.00, 25.00),
(2, 2, 'service', 3, 1, 25.00, 25.00),
(3, 3, 'service', 1, 1, 20.00, 20.00),
(4, 4, 'service', 2, 1, 30.00, 30.00),
(5, 4, 'product', 8, 1, 220.00, 220.00),
(6, 5, 'service', 1, 1, 20.00, 20.00),
(7, 5, 'product', 2, 1, 150.00, 150.00),
(8, 5, 'product', 4, 3, 200.00, 600.00),
(9, 6, 'service', 3, 1, 25.00, 25.00),
(10, 6, 'product', 4, 1, 200.00, 200.00),
(11, 6, 'product', 4, 2, 200.00, 400.00),
(12, 7, 'service', 4, 1, 15.00, 15.00),
(13, 8, 'service', 1, 1, 20.00, 20.00),
(14, 8, 'product', 4, 1, 200.00, 200.00),
(15, 9, 'service', 3, 1, 25.00, 25.00),
(16, 9, 'product', 3, 1, 300.00, 300.00),
(17, 9, 'product', 7, 1, 350.00, 350.00),
(18, 9, 'product', 7, 2, 350.00, 700.00),
(19, 9, 'product', 1, 3, 250.00, 750.00),
(20, 10, 'service', 3, 1, 25.00, 25.00),
(21, 10, 'product', 1, 1, 250.00, 250.00),
(22, 10, 'product', 7, 2, 350.00, 700.00),
(23, 10, 'product', 4, 1, 200.00, 200.00),
(24, 10, 'product', 3, 2, 300.00, 600.00),
(25, 10, 'product', 2, 9, 150.00, 1350.00),
(26, 11, 'service', 2, 1, 30.00, 30.00),
(27, 11, 'product', 3, 3, 300.00, 900.00),
(28, 12, 'service', 3, 1, 25.00, 25.00),
(29, 12, 'product', 4, 1, 200.00, 200.00),
(30, 13, 'service', 3, 1, 25.00, 25.00),
(31, 13, 'product', 2, 1, 150.00, 150.00),
(32, 14, 'service', 1, 1, 1200.00, 1200.00),
(33, 15, 'service', 3, 1, 25.00, 25.00),
(34, 15, 'product', 6, 2, 120.00, 240.00),
(35, 16, 'service', 4, 1, 15.00, 15.00),
(36, 16, 'product', 3, 3, 300.00, 900.00),
(37, 17, 'service', 4, 1, 15.00, 15.00),
(38, 18, 'service', 2, 1, 30.00, 30.00),
(39, 19, 'service', 4, 1, 15.00, 15.00),
(40, 20, 'service', 3, 1, 25.00, 25.00);

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

CREATE TABLE `notifications` (
  `id` int(11) NOT NULL,
  `type` enum('appointment','inventory','payment','critical') NOT NULL,
  `message` text NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `is_read` tinyint(1) DEFAULT 0,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `notification_settings`
--

CREATE TABLE `notification_settings` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `low_inventory_threshold` int(11) DEFAULT 5
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL,
  `quantity` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `price`, `quantity`) VALUES
(1, 'Shampoo', 250.00, 16),
(2, 'Hair Gel', 150.00, 4),
(3, 'Conditioner', 300.00, 1),
(4, 'Hair Spray', 200.00, 3),
(5, 'Beard Oil', 180.00, 8),
(6, 'Face Wash', 120.00, 23),
(7, 'Hair Mask', 5000.00, 1),
(8, 'Body Lotion', 100.00, 3);

-- --------------------------------------------------------

--
-- Table structure for table `receptionists`
--

CREATE TABLE `receptionists` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `services`
--

CREATE TABLE `services` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` varchar(225) NOT NULL,
  `price` decimal(10,2) DEFAULT 0.00,
  `image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `services`
--

INSERT INTO `services` (`id`, `name`, `description`, `price`, `image`, `created_at`) VALUES
(1, 'Hair Styling', '', 1200.00, 'assets/1772877834_php9E3F.tmp', '2026-03-03 14:59:34'),
(2, 'Facial Treatment', '', 30.00, NULL, '2026-03-03 14:59:34'),
(3, 'Makeup', '', 25.00, NULL, '2026-03-03 14:59:34'),
(4, 'Manicure & Pedicure', '', 15.00, NULL, '2026-03-03 14:59:34'),
(5, 'Haircut', '', 500.00, NULL, '2026-03-05 14:02:53'),
(6, 'Beard Trim', '', 250.00, NULL, '2026-03-05 14:02:53'),
(7, 'Hair Coloring', '', 1500.00, NULL, '2026-03-05 14:02:53'),
(9, 'Facial', '', 800.00, NULL, '2026-03-05 14:02:53'),
(10, 'Hair treatment', '', 1200.00, NULL, '2026-03-05 14:02:53'),
(13, 'Hair styling', 'A collection of diverse haircuts showing creativity, style, and modern hair fashion for different personalities and face shapes. ✨✂️', 5000.00, 'assets/1772880637_hair2.jpg', '2026-03-07 10:50:37');

-- --------------------------------------------------------

--
-- Table structure for table `staff`
--

CREATE TABLE `staff` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `photo` varchar(255) DEFAULT NULL,
  `role` enum('admin','stylist','receptionist') NOT NULL,
  `contact` varchar(50) DEFAULT NULL,
  `status` enum('Active','Inactive') DEFAULT 'Active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `staff`
--

INSERT INTO `staff` (`id`, `name`, `photo`, `role`, `contact`, `status`, `created_at`) VALUES
(1, 'Nabila', 'nabila.jpg', 'stylist', '123-456-7890', 'Active', '2026-03-04 18:45:36'),
(2, 'Ather', 'Ather1.jpg', 'stylist', '234-567-8901', 'Active', '2026-03-04 18:45:36'),
(3, 'Simi Sher Gill', 'Simi.jpg', 'stylist', '345-678-9012', 'Active', '2026-03-04 18:45:36'),
(4, 'Michael Green', NULL, 'admin', '456-789-0123', 'Active', '2026-03-04 18:45:36'),
(5, 'Saba', NULL, 'admin', '09876543', 'Active', '2026-03-04 18:47:56'),
(6, 'Aqsa', NULL, 'receptionist', '09876543', 'Active', '2026-03-04 19:14:10');

-- --------------------------------------------------------

--
-- Table structure for table `staff_shifts`
--

CREATE TABLE `staff_shifts` (
  `id` int(11) NOT NULL,
  `stylist_id` int(11) NOT NULL,
  `shift_date` date NOT NULL,
  `start_time` time NOT NULL,
  `end_time` time NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `stylists`
--

CREATE TABLE `stylists` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `stylists`
--

INSERT INTO `stylists` (`id`, `name`) VALUES
(1, 'Nabila'),
(2, 'Simi Sher Gill '),
(3, 'Ather Shahzad');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','stylist','receptionist','client') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `role`) VALUES
(1, 'Saba', 'saba23', 'admin'),
(2, 'Jay', '22222', 'stylist'),
(3, 'Tania ', '1997', 'receptionist'),
(4, 'Vivel', 'vv', 'client'),
(5, 'Simi sher Gill', 'simi', 'stylist'),
(6, 'Valentina', 'valya', 'client'),
(7, 'Ramos', 'rrr', 'client'),
(8, 'Milan', 'mili', 'stylist'),
(9, 'Aqsa', 'aa', 'receptionist'),
(10, 'Jairus', 'jay', 'stylist'),
(11, 'Jungkook', 'jk', 'stylist'),
(12, 'taehyung', 'vvv', 'receptionist'),
(13, 'Jane', 'jane', 'client'),
(14, 'Jisoo', 'jiso', 'client'),
(15, 'Mithais', 'mithi', 'client'),
(16, 'Daveed', 'Davi', 'client');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `appointments`
--
ALTER TABLE `appointments`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_slot` (`service_id`,`date`,`time`),
  ADD UNIQUE KEY `unique_booking` (`stylist_id`,`date`,`time`),
  ADD KEY `client_id` (`client_id`);

--
-- Indexes for table `clients`
--
ALTER TABLE `clients`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `feedback`
--
ALTER TABLE `feedback`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `inventory`
--
ALTER TABLE `inventory`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `invoices`
--
ALTER TABLE `invoices`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `invoice_items`
--
ALTER TABLE `invoice_items`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `notification_settings`
--
ALTER TABLE `notification_settings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `receptionists`
--
ALTER TABLE `receptionists`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `services`
--
ALTER TABLE `services`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `staff`
--
ALTER TABLE `staff`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `staff_shifts`
--
ALTER TABLE `staff_shifts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `stylist_id` (`stylist_id`);

--
-- Indexes for table `stylists`
--
ALTER TABLE `stylists`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `appointments`
--
ALTER TABLE `appointments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `clients`
--
ALTER TABLE `clients`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `feedback`
--
ALTER TABLE `feedback`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `inventory`
--
ALTER TABLE `inventory`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `invoices`
--
ALTER TABLE `invoices`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `invoice_items`
--
ALTER TABLE `invoice_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=41;

--
-- AUTO_INCREMENT for table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `notification_settings`
--
ALTER TABLE `notification_settings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `receptionists`
--
ALTER TABLE `receptionists`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `services`
--
ALTER TABLE `services`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `staff`
--
ALTER TABLE `staff`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `staff_shifts`
--
ALTER TABLE `staff_shifts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `stylists`
--
ALTER TABLE `stylists`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `appointments`
--
ALTER TABLE `appointments`
  ADD CONSTRAINT `appointments_ibfk_1` FOREIGN KEY (`client_id`) REFERENCES `clients` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `appointments_ibfk_2` FOREIGN KEY (`service_id`) REFERENCES `services` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `staff_shifts`
--
ALTER TABLE `staff_shifts`
  ADD CONSTRAINT `staff_shifts_ibfk_1` FOREIGN KEY (`stylist_id`) REFERENCES `stylists` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
