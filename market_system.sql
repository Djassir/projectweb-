-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 02, 2026 at 05:41 PM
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
-- Database: `market_system`
--

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(15) NOT NULL,
  `supplier_id` int(50) NOT NULL,
  `quantity` decimal(30,0) NOT NULL,
  `unit_price` decimal(20,0) NOT NULL,
  `total` decimal(20,0) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `product_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `supplier_id`, `quantity`, `unit_price`, `total`, `created_at`, `product_id`) VALUES
(1, 0, 12, 333, 3996, '2026-03-02 14:16:34', 0),
(2, 1, 12, 88888, 1066656, '2026-03-02 14:36:08', 1),
(3, 3, 12, 66666, 799992, '2026-03-02 14:37:40', 1),
(4, 2, 12, 444444, 5333328, '2026-03-02 14:42:09', 1),
(5, 1, 12, 10000, 120000, '2026-03-02 14:44:12', 1),
(6, 1, 12, 233333, 2799996, '2026-03-02 14:52:01', 7),
(7, 3, 12222, 777777, 9505990494, '2026-03-02 14:52:51', 1),
(8, 1, 12, 55555, 666660, '2026-03-02 15:00:48', 1),
(9, 1, 12, 55555, 666660, '2026-03-02 15:01:03', 1),
(10, 4, 12, 55555, 666660, '2026-03-02 15:14:44', 1);

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(15) NOT NULL,
  `product_name` varchar(50) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `product_name`, `created_at`) VALUES
(1, 'Irish Potatoes', '2026-03-02 14:35:44'),
(2, 'Sweet Potatoes', '2026-03-02 14:35:44'),
(3, 'Tomatoes', '2026-03-02 14:35:44'),
(4, 'Potatoes', '2026-03-02 14:50:41'),
(5, 'Tomatoes', '2026-03-02 14:50:41'),
(6, 'Onions', '2026-03-02 14:50:41'),
(7, 'Beans', '2026-03-02 14:50:41');

-- --------------------------------------------------------

--
-- Table structure for table `suppliers`
--

CREATE TABLE `suppliers` (
  `id` int(15) NOT NULL,
  `name` varchar(50) NOT NULL,
  `phone` varchar(120) NOT NULL,
  `address` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `suppliers`
--

INSERT INTO `suppliers` (`id`, `name`, `phone`, `address`, `created_at`) VALUES
(1, 'Moussa', '0795377228', '', '2026-03-02 11:11:04'),
(2, 'Ismail', '0795377223', '', '2026-03-02 14:36:42'),
(3, 'papson', '+250 795 377 228', '', '2026-03-02 14:36:57'),
(4, 'djassir moussa', '+250 795 377 228', '', '2026-03-02 15:14:10');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(15) NOT NULL,
  `full_name` varchar(50) NOT NULL,
  `email` varchar(120) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `password` varchar(20) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `suppliers`
--
ALTER TABLE `suppliers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(15) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(15) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `suppliers`
--
ALTER TABLE `suppliers`
  MODIFY `id` int(15) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
