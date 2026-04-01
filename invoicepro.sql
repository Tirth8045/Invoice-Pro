-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 01, 2026 at 05:52 PM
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
-- Database: `invoicepro`
--

-- --------------------------------------------------------

--
-- Table structure for table `customers`
--

CREATE TABLE `customers` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `customers`
--

INSERT INTO `customers` (`id`, `user_id`, `name`, `email`, `phone`, `created_at`) VALUES
(2, 1, 'rahul', 'dsf@gmail.com', '6985698569', '2026-03-09 03:24:10'),
(4, 8, 'Tirthyo', 'alice@123gmail.com', '9825981079', '2026-03-09 06:44:14'),
(5, 9, 'Pappu', 'rahulgandhi@gmail.com', '0123456789', '2026-03-16 16:22:37'),
(6, 11, 'tirth', 'manisha404@gmail.com', '0123456789', '2026-04-01 14:48:29');

-- --------------------------------------------------------

--
-- Table structure for table `invoices`
--

CREATE TABLE `invoices` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `customer_id` int(11) NOT NULL,
  `invoice_number` varchar(50) DEFAULT NULL,
  `issue_date` date NOT NULL,
  `due_date` date NOT NULL,
  `total_amount` decimal(10,2) NOT NULL,
  `status` enum('paid','pending') DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `invoices`
--

INSERT INTO `invoices` (`id`, `user_id`, `customer_id`, `invoice_number`, `issue_date`, `due_date`, `total_amount`, `status`, `created_at`) VALUES
(7, 1, 2, 'INV-2F4739', '2026-03-09', '2026-03-09', 120000.00, 'paid', '2026-03-09 03:24:47'),
(9, 8, 4, 'INV-EAF7DC', '2026-03-09', '2026-03-19', 225.00, 'pending', '2026-03-09 06:45:38'),
(10, 8, 4, 'INV-994BC7', '2026-03-09', '2026-03-19', 225.00, 'paid', '2026-03-09 06:45:43'),
(11, 8, 4, 'INV-30A1EE', '2026-03-09', '2026-03-30', 22500.00, 'pending', '2026-03-09 06:59:49'),
(12, 9, 5, 'INV-F8DDFE', '2026-03-11', '2026-03-14', 20029.00, 'paid', '2026-03-16 16:27:31'),
(13, 11, 6, 'INV-3DB8EC', '2026-04-01', '2026-04-01', 1800000.00, 'paid', '2026-04-01 14:49:53');

-- --------------------------------------------------------

--
-- Table structure for table `invoice_items`
--

CREATE TABLE `invoice_items` (
  `id` int(11) NOT NULL,
  `invoice_id` int(11) NOT NULL,
  `product_name` varchar(100) NOT NULL,
  `quantity` int(11) NOT NULL,
  `unit_price` decimal(10,2) NOT NULL,
  `total` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `invoice_items`
--

INSERT INTO `invoice_items` (`id`, `invoice_id`, `product_name`, `quantity`, `unit_price`, `total`) VALUES
(7, 7, 'lenovo loq', 2, 60000.00, 120000.00),
(10, 9, 'chips', 2, 50.00, 100.00),
(11, 9, 'choclate', 5, 25.00, 125.00),
(12, 10, 'chips', 2, 50.00, 100.00),
(13, 10, 'choclate', 5, 25.00, 125.00),
(14, 11, 'choclate', 900, 25.00, 22500.00),
(15, 12, 'M1887 Evo', 1, 20000.00, 20000.00),
(16, 12, 'Diamond Drop', 1, 29.00, 29.00),
(17, 13, 'Diamond Drop', 2, 900000.00, 1800000.00);

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `unit` varchar(50) DEFAULT NULL,
  `quantity` int(11) NOT NULL DEFAULT 0,
  `description` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `user_id`, `name`, `price`, `unit`, `quantity`, `description`, `created_at`) VALUES
(3, 1, 'lenovo loq', 60000.00, '3', 1, '', '2026-03-09 03:23:12'),
(4, 1, 'Samsung s26', 100000.00, '5', 6, '', '2026-03-09 03:23:44'),
(5, 8, 'choclate', 25.00, '', 90, '', '2026-03-09 06:42:37'),
(6, 8, 'chips', 50.00, '', 20, '', '2026-03-09 06:43:13'),
(7, 9, 'Diamond Drop', 29.00, 'piece', 6, '', '2026-03-16 16:24:59'),
(8, 9, 'M1887 Evo', 20000.00, 'piece', 68, 'very good gun', '2026-03-16 16:25:53'),
(9, 11, 'Diamond Drop', 900000.00, 'piece', 4, '', '2026-04-01 14:49:09');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `mobile` varchar(10) DEFAULT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `profile_pic` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `mobile`, `email`, `password`, `profile_pic`, `created_at`) VALUES
(1, 'tirth', NULL, 'tp989689@gmail.com', '$2y$10$WX/U1VF6x99x1tg7ZR0JC.OWe4CdbP4YCTrqeKmX/ucCS0MAN4uoa', NULL, '2026-03-08 06:41:09'),
(4, 'ved', NULL, 't89688@gmail.com', '$2y$10$U82.DmyTYo5qqOHSwDfKneMz1J9PWl48lL4FnN6BJlHwjiSanYt8S', NULL, '2026-03-09 05:36:15'),
(5, 'check', NULL, 'check@gmail.com', '$2y$10$yZbpWMQudQM3jGMmkFrt4ufsTyQqBroXiBuGB6YK7DhXR6vizawU.', NULL, '2026-03-09 06:03:38'),
(6, 'harsh', NULL, 'harsh@gmail.com', '$2y$10$2IHL0MsbCsKm5YEGu/y8D.pjeFvpjb8GVOWbGCn0iElKLmfMzb2sa', NULL, '2026-03-09 06:13:46'),
(7, 'manish', '9825981055', 'manish@gmail.com', '$2y$10$5u5BeCN5zLJhzcae0uUdsOhKZM9Evw3t4JiT7ZpwzshW4eC6gHgFC', NULL, '2026-03-09 06:18:38'),
(8, 'alice', '9825981079', 'alice@1234gmail.com', '$2y$10$lf6ZN5L5Tjy0eXPXf1N.8OobgYDMJrlTGfbgMcR8KA9vKhs.ep6v2', NULL, '2026-03-09 06:39:34'),
(9, 'harshil', '7862027016', 'harsh_il@gmail.com', '$2y$10$0aRTTRmfQFHB5Tuz1brAwOGDEhbBz3s9mbTFMDpHK1UUI2C9loJv6', 'uploads/profiles/profile_9_1773678114.png', '2026-03-16 16:20:41'),
(10, 'raju', '5626359623', 'hey@gmail.com', '$2y$10$qVBOGF6XRPwO0AC54QLu3.dTPuneZbpMW5CTrveV6MUbfyvEffGcK', NULL, '2026-04-01 14:34:04'),
(11, 'raju', '5156662635', 'raju@gmail.com', '$2y$10$tcrHw8.4uOdeylvBb9Btzu.GLC59nGQ7eFavqDaoHxyRltrAKPb5q', NULL, '2026-04-01 14:47:25');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `customers`
--
ALTER TABLE `customers`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `invoices`
--
ALTER TABLE `invoices`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `customer_id` (`customer_id`);

--
-- Indexes for table `invoice_items`
--
ALTER TABLE `invoice_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `invoice_id` (`invoice_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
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
-- AUTO_INCREMENT for table `customers`
--
ALTER TABLE `customers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `invoices`
--
ALTER TABLE `invoices`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `invoice_items`
--
ALTER TABLE `invoice_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `customers`
--
ALTER TABLE `customers`
  ADD CONSTRAINT `customers_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `invoices`
--
ALTER TABLE `invoices`
  ADD CONSTRAINT `invoices_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `invoices_ibfk_2` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `invoice_items`
--
ALTER TABLE `invoice_items`
  ADD CONSTRAINT `invoice_items_ibfk_1` FOREIGN KEY (`invoice_id`) REFERENCES `invoices` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
