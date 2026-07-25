-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 25, 2026 at 09:55 PM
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
-- Database: `mvc_assignment`
--

-- --------------------------------------------------------

--
-- Table structure for table `customers`
--

CREATE TABLE `customers` (
  `id` int(10) UNSIGNED NOT NULL,
  `first_name` varchar(50) NOT NULL,
  `last_name` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `gender` enum('M','F') NOT NULL,
  `money` decimal(12,2) NOT NULL DEFAULT 0.00,
  `city` varchar(50) NOT NULL,
  `country` varchar(50) NOT NULL,
  `country_code` varchar(10) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `customers`
--

INSERT INTO `customers` (`id`, `first_name`, `last_name`, `email`, `password`, `gender`, `money`, `city`, `country`, `country_code`, `created_at`) VALUES
(1, 'Ahmed', 'Hassan', 'ahmed.hassan@example.com', '$2b$10$hLk8nzF6on.q5duyigxQ/uT7Gsk.h/hFxpmW2i9vadrqaE0iVg4Fy', 'M', 25000.00, 'Cairo', 'Egypt', '+20', '2026-07-25 19:36:25'),
(2, 'Sara', 'Mostafa', 'sara.mostafa@example.com', '$2b$10$hLk8nzF6on.q5duyigxQ/uT7Gsk.h/hFxpmW2i9vadrqaE0iVg4Fy', 'F', 15000.00, 'Cairo', 'Egypt', '+20', '2026-07-25 19:36:25'),
(3, 'Mohamed', 'Ali', 'mohamed.ali@example.com', '$2b$10$hLk8nzF6on.q5duyigxQ/uT7Gsk.h/hFxpmW2i9vadrqaE0iVg4Fy', 'M', 32000.00, 'Alexandria', 'Egypt', '+20', '2026-07-25 19:36:25'),
(4, 'Nour', 'Ibrahim', 'nour.ibrahim@example.com', '$2b$10$hLk8nzF6on.q5duyigxQ/uT7Gsk.h/hFxpmW2i9vadrqaE0iVg4Fy', 'F', 8000.00, 'Alexandria', 'Egypt', '+20', '2026-07-25 19:36:25'),
(5, 'Tariq', 'Youssef', 'tariq.youssef@example.com', '$2b$10$hLk8nzF6on.q5duyigxQ/uT7Gsk.h/hFxpmW2i9vadrqaE0iVg4Fy', 'M', 45000.00, 'Giza', 'Egypt', '+20', '2026-07-25 19:36:25'),
(6, 'Mona', 'Adel', 'mona.adel@example.com', '$2b$10$hLk8nzF6on.q5duyigxQ/uT7Gsk.h/hFxpmW2i9vadrqaE0iVg4Fy', 'F', 12000.00, 'Giza', 'Egypt', '+20', '2026-07-25 19:36:25'),
(7, 'Omar', 'Khaled', 'omar.khaled@example.com', '$2b$10$hLk8nzF6on.q5duyigxQ/uT7Gsk.h/hFxpmW2i9vadrqaE0iVg4Fy', 'M', 27000.00, 'Mansoura', 'Egypt', '+20', '2026-07-25 19:36:25'),
(8, 'Yasmin', 'Fathy', 'yasmin.fathy@example.com', '$2b$10$hLk8nzF6on.q5duyigxQ/uT7Gsk.h/hFxpmW2i9vadrqaE0iVg4Fy', 'F', 9000.00, 'Mansoura', 'Egypt', '+20', '2026-07-25 19:36:25'),
(9, 'Karim', 'Samir', 'karim.samir@example.com', '$2b$10$hLk8nzF6on.q5duyigxQ/uT7Gsk.h/hFxpmW2i9vadrqaE0iVg4Fy', 'M', 21000.00, 'Tanta', 'Egypt', '+20', '2026-07-25 19:36:25'),
(10, 'Heba', 'Nabil', 'heba.nabil@example.com', '$2b$10$hLk8nzF6on.q5duyigxQ/uT7Gsk.h/hFxpmW2i9vadrqaE0iVg4Fy', 'F', 30000.00, 'Tanta', 'Egypt', '+20', '2026-07-25 19:36:25'),
(11, 'Amr', 'Salah', 'amr.salah@example.com', '$2b$10$hLk8nzF6on.q5duyigxQ/uT7Gsk.h/hFxpmW2i9vadrqaE0iVg4Fy', 'M', 5000.00, 'Cairo', 'Egypt', '+20', '2026-07-25 19:36:25'),
(12, 'Dina', 'Farouk', 'dina.farouk@example.com', '$2b$10$hLk8nzF6on.q5duyigxQ/uT7Gsk.h/hFxpmW2i9vadrqaE0iVg4Fy', 'F', 40000.00, 'Alexandria', 'Egypt', '+20', '2026-07-25 19:36:25'),
(13, 'Hassan', 'Gaber', 'hassan.gaber@example.com', '$2b$10$hLk8nzF6on.q5duyigxQ/uT7Gsk.h/hFxpmW2i9vadrqaE0iVg4Fy', 'M', 18000.00, 'Giza', 'Egypt', '+20', '2026-07-25 19:36:25'),
(14, 'Laila', 'Adham', 'laila.adham@example.com', '$2b$10$hLk8nzF6on.q5duyigxQ/uT7Gsk.h/hFxpmW2i9vadrqaE0iVg4Fy', 'F', 22000.00, 'Mansoura', 'Egypt', '+20', '2026-07-25 19:36:25'),
(15, 'Fady', 'Ramzy', 'fady.ramzy@example.com', '$2b$10$hLk8nzF6on.q5duyigxQ/uT7Gsk.h/hFxpmW2i9vadrqaE0iVg4Fy', 'M', 6000.00, 'Tanta', 'Egypt', '+20', '2026-07-25 19:36:25'),
(16, 'Abdullah', 'Gebril', 'abdullahgebril3@gmail.com', '$2y$10$L.NhzzjoN3iN0vA4/ma7W.zRltBI3H/KfrCMgCO0Q/RpQnD0JGhE2', 'M', 0.00, 'aaaaaa', 'Egypt', '+20', '2026-07-25 19:51:36');

-- --------------------------------------------------------

--
-- Table structure for table `employees`
--

CREATE TABLE `employees` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(100) NOT NULL,
  `manager_id` int(10) UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `employees`
--

INSERT INTO `employees` (`id`, `name`, `manager_id`) VALUES
(1, 'Ahmed Hassan', NULL),
(2, 'Sara Mostafa', 1),
(3, 'Mohamed Ali', 1),
(4, 'Nour Ibrahim', 2),
(5, 'Tariq Youssef', 2),
(6, 'Mona Adel', 3),
(7, 'Omar Khaled', 3),
(8, 'Yasmin Fathy', 5);

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(10) UNSIGNED NOT NULL,
  `customer_id` int(10) UNSIGNED NOT NULL,
  `order_date` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `customer_id`, `order_date`) VALUES
(1, 1, '2024-01-05'),
(2, 1, '2024-02-10'),
(3, 2, '2024-01-15'),
(4, 3, '2024-03-01'),
(5, 3, '2024-03-15'),
(6, 4, '2024-02-20'),
(7, 5, '2024-01-10'),
(8, 5, '2024-02-05'),
(9, 5, '2024-03-10'),
(10, 6, '2024-01-25'),
(11, 7, '2024-02-15'),
(12, 8, '2024-03-05'),
(13, 9, '2024-01-30'),
(14, 10, '2024-02-25'),
(15, 10, '2024-03-20'),
(16, 11, '2024-01-12'),
(17, 12, '2024-02-18'),
(18, 13, '2024-03-08'),
(19, 14, '2024-01-22'),
(20, 15, '2024-02-28');

-- --------------------------------------------------------

--
-- Table structure for table `order_details`
--

CREATE TABLE `order_details` (
  `id` int(10) UNSIGNED NOT NULL,
  `order_id` int(10) UNSIGNED NOT NULL,
  `product_id` int(10) UNSIGNED NOT NULL,
  `quantity` int(10) UNSIGNED NOT NULL,
  `price` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order_details`
--

INSERT INTO `order_details` (`id`, `order_id`, `product_id`, `quantity`, `price`) VALUES
(1, 1, 1, 50, 15.00),
(2, 1, 3, 20, 5.00),
(3, 2, 2, 30, 12.50),
(4, 3, 1, 80, 15.00),
(5, 4, 4, 15, 20.00),
(6, 5, 5, 10, 45.00),
(7, 5, 1, 60, 15.00),
(8, 6, 6, 25, 10.00),
(9, 7, 7, 40, 8.00),
(10, 7, 2, 20, 12.50),
(11, 8, 8, 5, 60.00),
(12, 9, 1, 100, 15.00),
(13, 10, 3, 35, 5.00),
(14, 11, 4, 12, 20.00),
(15, 12, 5, 8, 45.00),
(16, 13, 6, 50, 10.00),
(17, 14, 1, 70, 15.00),
(18, 14, 7, 30, 8.00),
(19, 15, 2, 45, 12.50),
(20, 16, 3, 18, 5.00),
(21, 17, 8, 10, 60.00),
(22, 18, 1, 90, 15.00),
(23, 19, 6, 60, 10.00),
(24, 20, 5, 15, 45.00),
(25, 20, 1, 120, 15.00);

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(100) NOT NULL,
  `price` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `price`) VALUES
(1, 'Milk', 15.00),
(2, 'Orange Juice', 12.50),
(3, 'Bread', 5.00),
(4, 'Cheese', 20.00),
(5, 'Chicken', 45.00),
(6, 'Rice', 10.00),
(7, 'Sugar', 8.00),
(8, 'Olive Oil', 60.00);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `customers`
--
ALTER TABLE `customers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `employees`
--
ALTER TABLE `employees`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_employee_manager` (`manager_id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_orders_customer` (`customer_id`);

--
-- Indexes for table `order_details`
--
ALTER TABLE `order_details`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_details_order` (`order_id`),
  ADD KEY `fk_details_product` (`product_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `customers`
--
ALTER TABLE `customers`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `employees`
--
ALTER TABLE `employees`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `order_details`
--
ALTER TABLE `order_details`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `employees`
--
ALTER TABLE `employees`
  ADD CONSTRAINT `fk_employee_manager` FOREIGN KEY (`manager_id`) REFERENCES `employees` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `fk_orders_customer` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `order_details`
--
ALTER TABLE `order_details`
  ADD CONSTRAINT `fk_details_order` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_details_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
