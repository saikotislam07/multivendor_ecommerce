-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 02, 2026 at 03:44 PM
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
-- Database: `orangeshop_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `description`, `created_at`) VALUES
(1, 'Electronics', 'Electronic devices and accessories', '2025-12-18 17:56:12'),
(2, 'Fashion', 'Clothing, shoes, and fashion accessories', '2025-12-18 17:56:12'),
(3, 'Home & Garden', 'Furniture and home decor', '2025-12-18 17:56:12'),
(4, 'Sports', 'Sports equipment and fitness gear', '2025-12-18 17:56:12'),
(5, 'Books', 'Books and educational materials', '2025-12-18 17:56:12'),
(7, 'kh', 'jh', '2025-12-26 03:02:33'),
(8, 'tv', 'ajkd', '2025-12-26 03:02:43'),
(11, 'new category', 'for testing', '2025-12-26 16:47:28');

-- --------------------------------------------------------

--
-- Table structure for table `conversion_tracking`
--

CREATE TABLE `conversion_tracking` (
  `id` int(11) NOT NULL,
  `session_id` varchar(255) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `converted` tinyint(1) DEFAULT 0,
  `converted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `buyer_id` int(11) NOT NULL,
  `seller_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `total` decimal(10,2) NOT NULL,
  `status` enum('pending','processing','confirmed','shipped','cancelled') DEFAULT 'pending',
  `payment_method` enum('card','cod') NOT NULL,
  `shipping_address` text DEFAULT NULL,
  `tracking_number` varchar(100) DEFAULT NULL,
  `cancellation_note` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `parent_order_id` int(11) DEFAULT NULL,
  `payment_status` enum('pending','paid','failed') DEFAULT 'pending',
  `payment_ref` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `buyer_id`, `seller_id`, `product_id`, `quantity`, `total`, `status`, `payment_method`, `shipping_address`, `tracking_number`, `cancellation_note`, `created_at`, `updated_at`, `parent_order_id`, `payment_status`, `payment_ref`) VALUES
(1, 3, 2, 1, 1, 299.99, '', 'card', '123 Main St, City, State 12345', NULL, NULL, '2025-12-18 17:56:12', '2026-01-23 18:17:14', NULL, 'pending', NULL),
(2, 3, 2, 2, 2, 99.98, '', 'cod', '123 Main St, City, State 12345', NULL, NULL, '2025-12-18 17:56:12', '2026-01-02 11:47:38', NULL, 'pending', NULL),
(3, 3, 2, 4, 4, 480.00, 'pending', 'cod', 'kjhgk jhk', NULL, NULL, '2025-12-26 18:44:26', '2025-12-26 18:44:26', 1, 'pending', NULL),
(4, 3, 2, 5, 1, 345.00, 'pending', 'cod', 'dhaka', NULL, NULL, '2025-12-26 18:52:46', '2025-12-26 18:52:46', 2, 'pending', NULL),
(5, 3, 2, 1, 2, 599.98, 'pending', 'cod', 'dhaka', NULL, NULL, '2025-12-27 07:25:20', '2025-12-27 07:25:20', 3, 'pending', NULL),
(6, 3, 2, 8, 8, 4000.00, 'pending', 'cod', 'rajshahi', NULL, NULL, '2025-12-27 07:41:05', '2025-12-27 07:41:05', 4, 'pending', NULL),
(7, 3, 2, 9, 7, 39746.00, 'pending', 'cod', 'dhaka', NULL, NULL, '2025-12-27 08:08:50', '2025-12-27 08:08:50', 5, 'pending', NULL),
(8, 3, 2, 1, 1, 299.99, 'pending', 'cod', 'dhaka', NULL, NULL, '2025-12-27 08:08:50', '2025-12-27 08:08:50', 5, 'pending', NULL),
(9, 3, 2, 8, 1, 500.00, 'pending', 'cod', 'dhaka', NULL, NULL, '2026-01-01 17:09:07', '2026-01-01 17:09:07', 6, 'pending', NULL),
(10, 5, 2, 7, 1, 8976.00, 'confirmed', 'cod', 'dhaka', NULL, NULL, '2026-01-01 18:57:27', '2026-01-01 21:45:37', 7, 'pending', NULL),
(11, 3, 2, 9, 3, 17034.00, 'confirmed', 'card', 'rajshahi', NULL, NULL, '2026-01-02 04:44:26', '2026-01-02 04:44:26', 8, 'pending', NULL),
(12, 3, 2, 8, 1, 500.00, 'confirmed', 'card', 'cumilla', NULL, NULL, '2026-01-02 04:52:23', '2026-01-02 04:52:23', 9, 'pending', NULL),
(13, 3, 2, 8, 1, 500.00, 'confirmed', 'card', 'cumilla', NULL, NULL, '2026-01-02 04:54:22', '2026-01-02 04:54:22', 10, 'pending', NULL),
(14, 3, 2, 8, 1, 500.00, 'confirmed', 'card', 'no place', NULL, NULL, '2026-01-02 04:54:31', '2026-01-02 04:54:31', 11, 'pending', NULL),
(15, 3, 2, 8, 1, 500.00, 'pending', 'cod', 'cod', NULL, NULL, '2026-01-02 04:54:38', '2026-01-02 04:54:38', 12, 'pending', NULL),
(16, 3, 2, 8, 1, 500.00, 'pending', 'cod', 'na', NULL, NULL, '2026-01-02 04:54:46', '2026-01-02 04:54:46', 13, 'pending', NULL),
(17, 3, 2, 8, 1, 500.00, 'pending', 'cod', 'lk', NULL, NULL, '2026-01-02 04:59:26', '2026-01-02 04:59:26', 14, 'pending', NULL),
(18, 3, 2, 8, 1, 500.00, 'confirmed', 'card', 'iuiuhh', NULL, NULL, '2026-01-02 05:08:13', '2026-01-02 05:08:13', 15, 'pending', NULL),
(19, 3, 2, 8, 1, 500.00, 'confirmed', 'card', 'iuiuhh', NULL, NULL, '2026-01-02 05:09:27', '2026-01-02 05:09:27', 16, 'pending', NULL),
(20, 3, 2, 8, 1, 500.00, 'pending', 'cod', 'ljkll', NULL, NULL, '2026-01-02 05:09:31', '2026-01-02 05:09:31', 17, 'pending', NULL),
(21, 3, 2, 8, 1, 500.00, '', 'card', 'klk;', NULL, NULL, '2026-01-02 05:09:41', '2026-01-02 12:03:26', 18, 'pending', NULL),
(22, 3, 2, 8, 1, 500.00, 'pending', 'cod', 'sdfd', NULL, NULL, '2026-01-02 05:14:16', '2026-01-02 05:14:16', 19, 'pending', NULL),
(23, 3, 2, 8, 1, 500.00, 'pending', 'cod', 'safcdacd', NULL, NULL, '2026-01-02 05:17:30', '2026-01-02 05:17:30', 20, 'pending', NULL),
(24, 3, 2, 8, 1, 500.00, 'pending', 'cod', 'dhaka', NULL, NULL, '2026-01-02 05:32:53', '2026-01-02 05:32:53', 21, 'pending', NULL),
(25, 3, 2, 8, 1, 500.00, 'confirmed', 'card', ';\'l;k', NULL, NULL, '2026-01-02 05:33:02', '2026-01-02 05:33:02', 22, 'pending', NULL),
(26, 3, 2, 8, 1, 500.00, 'pending', 'cod', 'lkjlh', NULL, NULL, '2026-01-02 05:34:08', '2026-01-02 05:34:08', 23, 'pending', NULL),
(27, 3, 2, 8, 1, 500.00, 'pending', 'cod', 'kljkl', NULL, NULL, '2026-01-02 05:37:34', '2026-01-02 05:37:34', 24, 'pending', NULL),
(28, 3, 2, 8, 1, 500.00, 'confirmed', 'card', 'lkjiiyu', NULL, NULL, '2026-01-02 05:37:42', '2026-01-02 05:37:42', 25, 'pending', NULL),
(29, 3, 2, 8, 1, 500.00, 'confirmed', 'card', 'lkjiiyu', NULL, NULL, '2026-01-02 05:52:53', '2026-01-02 05:52:53', 26, 'pending', NULL),
(30, 3, 2, 8, 1, 500.00, 'pending', 'cod', 'kjkl', NULL, NULL, '2026-01-02 05:53:38', '2026-01-02 05:53:38', 27, 'pending', NULL),
(31, 3, 2, 8, 1, 500.00, 'pending', 'cod', 'kjlj', NULL, NULL, '2026-01-02 05:54:57', '2026-01-02 05:54:57', 28, 'pending', NULL),
(32, 3, 2, 8, 1, 500.00, 'pending', 'cod', 'kjlj', NULL, NULL, '2026-01-02 05:56:58', '2026-01-02 05:56:58', 29, 'pending', NULL),
(33, 3, 2, 8, 1, 500.00, 'confirmed', 'cod', 'kjlj', NULL, NULL, '2026-01-02 06:01:28', '2026-01-02 06:13:02', 30, 'pending', NULL),
(34, 3, 2, 7, 1, 8976.00, '', 'card', 'dhaka', NULL, NULL, '2026-01-02 06:01:49', '2026-01-02 12:02:39', 31, 'pending', NULL),
(35, 3, 2, 2, 2, 99.98, '', 'cod', 'rajshahi', NULL, NULL, '2026-01-02 06:04:25', '2026-01-02 11:48:42', 32, 'pending', NULL),
(36, 3, 2, 1, 1, 299.99, '', 'cod', 'lk;jmm', NULL, NULL, '2026-01-02 06:08:16', '2026-01-02 11:47:53', 33, 'pending', NULL),
(37, 3, 6, 10, 1, 400.00, 'cancelled', 'cod', 'lklljoi', NULL, NULL, '2026-01-02 06:10:53', '2026-01-02 06:13:27', 34, 'pending', NULL),
(38, 5, 2, 1, 1, 299.99, 'pending', 'cod', 'dhaka', NULL, NULL, '2026-01-02 06:52:09', '2026-01-02 06:52:09', 35, 'pending', NULL),
(39, 5, 2, 9, 1, 5678.00, 'pending', 'cod', 'dhaka', NULL, NULL, '2026-01-02 06:52:09', '2026-01-02 06:52:09', 35, 'pending', NULL),
(40, 5, 2, 8, 1, 500.00, 'pending', 'cod', 'dhaka', NULL, NULL, '2026-01-02 06:52:09', '2026-01-02 06:52:09', 35, 'pending', NULL),
(41, 5, 2, 1, 1, 299.99, 'shipped', 'cod', 'raj', NULL, NULL, '2026-01-02 06:54:26', '2026-01-02 11:48:03', 36, 'pending', NULL),
(42, 5, 2, 9, 1, 5678.00, 'pending', 'cod', 'raj', NULL, NULL, '2026-01-02 06:54:26', '2026-01-02 06:54:26', 36, 'pending', NULL),
(43, 5, 2, 8, 1, 500.00, 'pending', 'cod', 'raj', NULL, NULL, '2026-01-02 06:54:26', '2026-01-02 06:54:26', 36, 'pending', NULL),
(44, 3, 6, 14, 1, 345.00, 'cancelled', 'cod', 'uttara Dhaka', NULL, NULL, '2026-01-17 09:23:48', '2026-01-17 09:23:53', 37, 'pending', NULL),
(45, 3, 2, 11, 1, 10000.00, 'pending', 'cod', 'uttara Dhaka', NULL, NULL, '2026-01-17 09:23:48', '2026-01-17 09:23:48', 37, 'pending', NULL),
(46, 3, 6, 14, 2, 690.00, 'shipped', 'cod', 'Rajshahi', NULL, NULL, '2026-01-17 09:25:30', '2026-01-17 09:35:30', 38, 'pending', NULL),
(47, 3, 2, 6, 1, 345.00, 'confirmed', 'cod', 'Rajshahi', NULL, NULL, '2026-01-17 09:25:30', '2026-01-17 09:30:30', 38, 'pending', NULL),
(48, 3, 2, 1, 1, 299.99, 'pending', 'cod', 'Rajshahi', NULL, NULL, '2026-01-17 09:25:30', '2026-01-17 09:25:30', 38, 'pending', NULL),
(49, 3, 2, 6, 1, 345.00, 'pending', 'cod', 'name and phone number with address', NULL, NULL, '2026-01-17 09:40:12', '2026-01-17 09:40:12', 39, 'pending', NULL),
(50, 3, 2, 3, 7, 1113.00, 'pending', 'cod', 'name and phone number with address', NULL, NULL, '2026-01-17 09:40:12', '2026-01-17 09:40:12', 39, 'pending', NULL),
(51, 3, 2, 3, 2, 318.00, 'pending', 'cod', 'Address working', NULL, NULL, '2026-01-23 08:25:26', '2026-01-23 08:25:26', 40, 'pending', NULL),
(52, 3, 2, 16, 1, 300.00, 'pending', 'cod', 'Address working', NULL, NULL, '2026-01-23 08:25:26', '2026-01-23 08:25:26', 40, 'pending', NULL),
(53, 3, 2, 15, 2, 26.00, 'pending', 'cod', 'Address working', NULL, NULL, '2026-01-23 08:25:26', '2026-01-23 08:25:26', 40, 'pending', NULL),
(54, 3, 2, 16, 1, 300.00, 'pending', 'cod', 'dhaka', NULL, NULL, '2026-01-23 13:06:20', '2026-01-23 13:06:20', 41, 'pending', NULL),
(55, 3, 2, 11, 1, 10000.00, 'pending', 'cod', 'dhaka', NULL, NULL, '2026-01-23 13:43:29', '2026-01-23 13:43:29', 42, 'pending', NULL),
(56, 3, 6, 10, 1, 400.00, 'pending', 'cod', 'bd', NULL, NULL, '2026-01-23 14:27:28', '2026-01-23 14:27:28', 43, 'pending', NULL),
(57, 3, 2, 16, 1, 300.00, 'pending', 'cod', 'asdfkdjafh', NULL, NULL, '2026-01-23 14:37:24', '2026-01-23 14:37:24', 44, 'pending', NULL),
(58, 3, 2, 16, 1, 300.00, 'pending', 'card', 'dhaka', NULL, NULL, '2026-01-23 14:49:38', '2026-01-23 14:49:38', 45, 'pending', NULL),
(59, 3, 6, 10, 4, 1600.00, 'pending', 'cod', 'jnkjk', NULL, NULL, '2026-01-23 14:51:50', '2026-01-23 14:51:50', 46, 'pending', NULL),
(60, 3, 2, 5, 1, 345.00, 'cancelled', 'card', 'df', NULL, NULL, '2026-01-23 15:22:21', '2026-01-23 15:28:35', 47, 'pending', NULL),
(61, 3, 2, 16, 4, 1200.00, '', 'card', 'gffd', NULL, NULL, '2026-01-23 15:27:54', '2026-01-23 17:51:09', 48, 'pending', NULL),
(62, 3, 2, 16, 4, 1200.00, 'pending', 'card', 'akdjad 34-4', NULL, NULL, '2026-01-23 15:32:07', '2026-01-23 15:32:07', 49, 'pending', NULL),
(63, 3, 2, 16, 2, 600.00, 'pending', 'card', 'ghhg jhhk  hh', NULL, NULL, '2026-01-23 15:34:58', '2026-01-23 15:34:58', 50, 'pending', NULL),
(64, 3, 2, 16, 4, 1200.00, '', 'card', 'dhaka', NULL, NULL, '2026-01-23 17:34:11', '2026-01-23 17:37:43', 51, 'pending', NULL),
(65, 3, 6, 12, 1, 102923.00, 'pending', 'card', 'dhaka', NULL, NULL, '2026-01-24 02:35:16', '2026-01-24 02:35:16', 52, 'pending', NULL),
(66, 3, 6, 13, 1, 23342.00, 'pending', 'card', 'jhkh', NULL, NULL, '2026-01-24 02:45:11', '2026-01-24 02:45:11', 53, 'pending', NULL),
(67, 3, 2, 16, 3, 900.00, '', 'card', 'dhaka', NULL, NULL, '2026-01-24 05:29:15', '2026-01-24 05:45:23', 54, 'pending', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `order_cancellations`
--

CREATE TABLE `order_cancellations` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `buyer_note` text NOT NULL,
  `seller_note` text DEFAULT NULL,
  `status` enum('requested','approved','rejected') DEFAULT 'requested',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `parent_orders`
--

CREATE TABLE `parent_orders` (
  `id` int(11) NOT NULL,
  `buyer_id` int(11) NOT NULL,
  `grand_total` decimal(10,2) NOT NULL,
  `status` enum('pending','confirmed','cancelled') DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `payment_status` enum('pending','paid','failed') DEFAULT 'pending',
  `payment_method` enum('card','cod') DEFAULT 'cod',
  `payment_ref` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `parent_orders`
--

INSERT INTO `parent_orders` (`id`, `buyer_id`, `grand_total`, `status`, `created_at`, `payment_status`, `payment_method`, `payment_ref`) VALUES
(1, 3, 480.00, 'pending', '2025-12-26 18:44:26', 'pending', 'cod', NULL),
(2, 3, 345.00, 'pending', '2025-12-26 18:52:46', 'pending', 'cod', NULL),
(3, 3, 599.98, 'pending', '2025-12-27 07:25:20', 'pending', 'cod', NULL),
(4, 3, 4000.00, 'pending', '2025-12-27 07:41:05', 'pending', 'cod', NULL),
(5, 3, 40045.99, 'pending', '2025-12-27 08:08:50', 'pending', 'cod', NULL),
(6, 3, 500.00, 'pending', '2026-01-01 17:09:07', 'pending', 'cod', NULL),
(7, 5, 8976.00, 'pending', '2026-01-01 18:57:27', 'pending', 'cod', NULL),
(8, 3, 17034.00, 'pending', '2026-01-02 04:44:26', 'pending', 'cod', NULL),
(9, 3, 500.00, 'pending', '2026-01-02 04:52:23', 'pending', 'cod', NULL),
(10, 3, 500.00, 'pending', '2026-01-02 04:54:22', 'pending', 'cod', NULL),
(11, 3, 500.00, 'pending', '2026-01-02 04:54:31', 'pending', 'cod', NULL),
(12, 3, 500.00, 'pending', '2026-01-02 04:54:38', 'pending', 'cod', NULL),
(13, 3, 500.00, 'pending', '2026-01-02 04:54:46', 'pending', 'cod', NULL),
(14, 3, 500.00, 'pending', '2026-01-02 04:59:26', 'pending', 'cod', NULL),
(15, 3, 500.00, 'pending', '2026-01-02 05:08:13', 'pending', 'cod', NULL),
(16, 3, 500.00, 'pending', '2026-01-02 05:09:27', 'pending', 'cod', NULL),
(17, 3, 500.00, 'pending', '2026-01-02 05:09:31', 'pending', 'cod', NULL),
(18, 3, 500.00, 'pending', '2026-01-02 05:09:41', 'pending', 'cod', NULL),
(19, 3, 500.00, 'pending', '2026-01-02 05:14:16', 'pending', 'cod', NULL),
(20, 3, 500.00, 'pending', '2026-01-02 05:17:30', 'pending', 'cod', NULL),
(21, 3, 500.00, 'pending', '2026-01-02 05:32:53', 'pending', 'cod', NULL),
(22, 3, 500.00, 'pending', '2026-01-02 05:33:02', 'pending', 'cod', NULL),
(23, 3, 500.00, 'pending', '2026-01-02 05:34:08', 'pending', 'cod', NULL),
(24, 3, 500.00, 'pending', '2026-01-02 05:37:34', 'pending', 'cod', NULL),
(25, 3, 500.00, 'pending', '2026-01-02 05:37:42', 'pending', 'cod', NULL),
(26, 3, 500.00, 'pending', '2026-01-02 05:52:53', 'pending', 'cod', NULL),
(27, 3, 500.00, 'pending', '2026-01-02 05:53:38', 'pending', 'cod', NULL),
(28, 3, 500.00, 'pending', '2026-01-02 05:54:57', 'pending', 'cod', NULL),
(29, 3, 500.00, 'pending', '2026-01-02 05:56:58', 'pending', 'cod', NULL),
(30, 3, 500.00, 'pending', '2026-01-02 06:01:28', 'pending', 'cod', NULL),
(31, 3, 8976.00, 'pending', '2026-01-02 06:01:49', 'pending', 'cod', NULL),
(32, 3, 99.98, 'pending', '2026-01-02 06:04:25', 'pending', 'cod', NULL),
(33, 3, 299.99, 'pending', '2026-01-02 06:08:16', 'pending', 'cod', NULL),
(34, 3, 400.00, 'pending', '2026-01-02 06:10:53', 'pending', 'cod', NULL),
(35, 5, 6477.99, 'pending', '2026-01-02 06:52:09', 'pending', 'cod', NULL),
(36, 5, 6477.99, 'pending', '2026-01-02 06:54:26', 'pending', 'cod', NULL),
(37, 3, 10345.00, 'pending', '2026-01-17 09:23:48', 'pending', 'cod', NULL),
(38, 3, 1334.99, 'pending', '2026-01-17 09:25:30', 'pending', 'cod', NULL),
(39, 3, 1458.00, 'pending', '2026-01-17 09:40:12', 'pending', 'cod', NULL),
(40, 3, 644.00, 'pending', '2026-01-23 08:25:26', 'pending', 'cod', NULL),
(41, 3, 300.00, 'pending', '2026-01-23 13:06:20', 'pending', 'cod', NULL),
(42, 3, 10000.00, 'pending', '2026-01-23 13:43:29', 'pending', 'cod', NULL),
(43, 3, 400.00, 'pending', '2026-01-23 14:27:28', 'pending', 'cod', NULL),
(44, 3, 300.00, 'pending', '2026-01-23 14:37:24', 'pending', 'cod', NULL),
(45, 3, 400.00, 'pending', '2026-01-23 14:49:38', 'pending', 'cod', NULL),
(46, 3, 1600.00, 'pending', '2026-01-23 14:51:50', 'pending', 'cod', NULL),
(47, 3, 345.00, 'pending', '2026-01-23 15:22:21', 'pending', 'cod', NULL),
(48, 3, 1200.00, 'pending', '2026-01-23 15:27:54', 'pending', 'cod', NULL),
(49, 3, 1200.00, 'pending', '2026-01-23 15:32:07', 'pending', 'cod', NULL),
(50, 3, 600.00, 'pending', '2026-01-23 15:34:58', 'pending', 'cod', NULL),
(51, 3, 1200.00, 'pending', '2026-01-23 17:34:11', 'pending', 'cod', NULL),
(52, 3, 102923.00, 'pending', '2026-01-24 02:35:16', 'pending', 'cod', NULL),
(53, 3, 23342.00, 'pending', '2026-01-24 02:45:11', 'pending', 'cod', NULL),
(54, 3, 900.00, 'pending', '2026-01-24 05:29:15', 'pending', 'cod', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `seller_id` int(11) NOT NULL,
  `category_id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `stock` int(11) NOT NULL DEFAULT 0,
  `image` varchar(255) DEFAULT NULL,
  `status` enum('pending','published','rejected') NOT NULL DEFAULT 'pending',
  `views` int(11) DEFAULT 0,
  `sales` int(11) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `seller_id`, `category_id`, `title`, `description`, `price`, `stock`, `image`, `status`, `views`, `sales`, `created_at`, `updated_at`) VALUES
(1, 2, 1, 'Wireless Noise Cancelling Headphones', 'Premium sound quality with active noise cancellation and 30-hour battery life.', 299.99, 46, 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?w=800&q=80', 'published', 528, 124, '2025-12-18 17:56:12', '2026-01-23 15:39:18'),
(2, 2, 2, 'Minimalist Orange Backpack', 'Durable and stylish backpack perfect for daily commute or travel.', 49.99, 100, 'https://images.unsplash.com/photo-1553062407-98eeb64c6a62?w=800&q=80', 'published', 240, 45, '2025-12-18 17:56:12', '2026-01-02 06:04:25'),
(3, 2, 1, 'Smart Fitness Watch', 'Track your health metrics and workouts with precision.', 159.00, 30, 'https://images.unsplash.com/photo-1523275335684-37898b6baf30?w=800&q=80', 'published', 22, 0, '2025-12-18 17:56:12', '2026-01-23 08:25:26'),
(4, 2, 3, 'Modern Orange Chair', 'Comfortable and stylish chair for your living room.', 120.00, 11, 'https://images.unsplash.com/photo-1596162955779-9c89755a761d?w=800&q=80', 'published', 101, 16, '2025-12-18 17:56:12', '2025-12-26 18:44:26'),
(5, 2, 4, 'nw product', 'ajdfa', 345.00, 5, 'data:image/jpeg;base64,/9j/4AAQSkZJRgABAQAAAQABAAD/2wCEAAkGBwgHBgkIBwgKCgkLDRYPDQwMDRsUFRAWIB0iIiAdHx8kKDQsJCYxJx8fLT0tMTU3Ojo6Iys/RD84QzQ5OjcBCgoKDQwNGg8PGjclHyU3Nzc3Nzc3Nzc3Nzc3Nzc3Nzc3Nzc3Nzc3Nzc3Nzc3Nzc3Nzc3Nzc3Nzc3Nzc3Nzc3N//AABEIAJQA4wMBIgACEQEDEQH/', 'published', 8, 1, '2025-12-26 17:26:21', '2026-01-23 15:21:54'),
(6, 2, 7, 'for picture', 'any', 345.00, 45, 'C:\\xampp\\htdocs\\Orange\\orangeshop-frontend\\uploads\\products\\test.png', 'published', 19, 0, '2025-12-26 17:47:41', '2026-01-23 15:25:58'),
(7, 2, 7, 'test A', 'des', 8976.00, 74, 'https://unsplash.com/photos/green-bottle-on-white-table-reEySFadyJQ', 'published', 6, 2, '2025-12-27 07:35:33', '2026-01-02 06:01:49'),
(8, 2, 1, 'watch', 'very good', 500.00, -28, 'https://images.unsplash.com/photo-1546868871-7041f2a55e12?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MTF8fHByb2R1Y3R8ZW58MHx8MHx8fDA%3D', 'published', 47, 32, '2025-12-27 07:38:59', '2026-01-24 07:10:26'),
(9, 2, 1, 'camera', 'good', 5678.00, -4, 'https://images.unsplash.com/photo-1564466809058-bf4114d55352?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MzB8fHByb2R1Y3R8ZW58MHx8MHx8fDA%3D', 'published', 17, 11, '2025-12-27 08:06:16', '2026-01-17 09:15:14'),
(10, 6, 1, 'new product', 'don\'t know what is it', 400.00, 7, 'https://images.pexels.com/photos/335257/pexels-photo-335257.jpeg', 'published', 24, 0, '2026-01-01 19:02:38', '2026-01-23 14:51:50'),
(11, 2, 1, 'digital camera', 'not dslr', 10000.00, 5, 'https://images.pexels.com/photos/3907507/pexels-photo-3907507.jpeg', 'published', 14, 0, '2026-01-02 07:13:57', '2026-01-23 13:43:29'),
(12, 6, 2, 'phone', 'phone description', 102923.00, 5, 'https://images.pexels.com/photos/3707744/pexels-photo-3707744.jpeg', 'published', 6, 0, '2026-01-02 08:46:44', '2026-01-24 02:37:26'),
(13, 6, 1, 'camera lense', 'very good condition', 23342.00, 2, 'https://images.pexels.com/photos/3602258/pexels-photo-3602258.jpeg', 'published', 7, 0, '2026-01-02 08:48:15', '2026-01-24 02:44:51'),
(14, 6, 2, 'wrist watch', 'new', 345.00, 45, 'https://images.pexels.com/photos/2783873/pexels-photo-2783873.jpeg', 'published', 36, 0, '2026-01-02 08:49:04', '2026-01-24 05:27:24'),
(15, 2, 1, 'new product', '', 13.00, 2, '', 'published', 13, 0, '2026-01-02 11:16:36', '2026-01-24 02:39:24'),
(16, 2, 1, 'adding product', 'reporting now', 300.00, 27, 'https://plus.unsplash.com/premium_photo-1679079456083-9f288e224e96?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MXx8ZWxlY3Ryb25pY3N8ZW58MHx8MHx8fDA%3D', 'published', 40, 7, '2026-01-17 09:51:13', '2026-01-24 05:44:44');

-- --------------------------------------------------------

--
-- Table structure for table `search_analytics`
--

CREATE TABLE `search_analytics` (
  `id` int(11) NOT NULL,
  `search_term` varchar(255) NOT NULL,
  `results_count` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `search_analytics`
--

INSERT INTO `search_analytics` (`id`, `search_term`, `results_count`, `user_id`, `created_at`) VALUES
(1, 'watch', 3, NULL, '2026-01-02 10:52:32'),
(2, 'watch', 3, NULL, '2026-01-06 09:47:49'),
(3, 'watch', 3, NULL, '2026-01-17 09:53:44'),
(4, '4 channel relay', 0, NULL, '2026-01-23 08:20:42'),
(5, 'watch', 3, NULL, '2026-01-23 08:20:53'),
(6, 'wrist watch', 1, NULL, '2026-01-23 08:21:02'),
(7, 'wireless ', 1, NULL, '2026-01-23 15:39:15'),
(8, 'watch', 3, NULL, '2026-01-24 07:10:01');

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `data` text DEFAULT NULL,
  `expires_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','seller','buyer') NOT NULL DEFAULT 'buyer',
  `phone` varchar(20) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `avatar` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `role`, `phone`, `address`, `avatar`, `created_at`, `updated_at`) VALUES
(1, 'System Adminstrator', 'admin@gmail.com', '$2y$10$8pbk6llmyfbnWWApSFaCxuvewz92XrRtvpphLMbEYijyTNkCXTWEK', 'admin', NULL, NULL, NULL, '2025-12-18 17:56:12', '2025-12-26 08:27:27'),
(2, 'John Seller', 'seller@gmail.com', '$2y$10$U0SFfqkbW/LgtbwNTHo8Mu4bhd9quFAIDB3QIeGiSRrXG4Onn9nZu', 'seller', NULL, NULL, NULL, '2025-12-18 17:56:12', '2025-12-25 16:42:51'),
(3, 'Alice Buyer', 'buyer@gmail.com', '$2y$10$U0SFfqkbW/LgtbwNTHo8Mu4bhd9quFAIDB3QIeGiSRrXG4Onn9nZu', 'buyer', NULL, NULL, NULL, '2025-12-18 17:56:12', '2025-12-25 16:42:51'),
(5, 'buyer rouf', 'rouf@gmail.com', '$2y$10$U0SFfqkbW/LgtbwNTHo8Mu4bhd9quFAIDB3QIeGiSRrXG4Onn9nZu', 'buyer', NULL, NULL, NULL, '2026-01-01 18:56:52', '2026-01-01 18:56:52'),
(6, 'rouf seller', 'roufseller@gmail.com', '$2y$10$U0SFfqkbW/LgtbwNTHo8Mu4bhd9quFAIDB3QIeGiSRrXG4Onn9nZu', 'seller', NULL, NULL, NULL, '2026-01-01 18:59:16', '2026-01-01 18:59:16');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`),
  ADD KEY `idx_name` (`name`);

--
-- Indexes for table `conversion_tracking`
--
ALTER TABLE `conversion_tracking`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `idx_session` (`session_id`),
  ADD KEY `idx_converted` (`converted`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `product_id` (`product_id`),
  ADD KEY `idx_buyer` (`buyer_id`),
  ADD KEY `idx_seller` (`seller_id`),
  ADD KEY `idx_status` (`status`),
  ADD KEY `idx_created` (`created_at`),
  ADD KEY `parent_order_id` (`parent_order_id`);

--
-- Indexes for table `order_cancellations`
--
ALTER TABLE `order_cancellations`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`);

--
-- Indexes for table `parent_orders`
--
ALTER TABLE `parent_orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `buyer_id` (`buyer_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_seller` (`seller_id`),
  ADD KEY `idx_category` (`category_id`),
  ADD KEY `idx_status` (`status`),
  ADD KEY `idx_title` (`title`);
ALTER TABLE `products` ADD FULLTEXT KEY `idx_search` (`title`,`description`);

--
-- Indexes for table `search_analytics`
--
ALTER TABLE `search_analytics`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `idx_term` (`search_term`),
  ADD KEY `idx_created` (`created_at`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `idx_expires` (`expires_at`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `idx_email` (`email`),
  ADD KEY `idx_role` (`role`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `conversion_tracking`
--
ALTER TABLE `conversion_tracking`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=68;

--
-- AUTO_INCREMENT for table `order_cancellations`
--
ALTER TABLE `order_cancellations`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `parent_orders`
--
ALTER TABLE `parent_orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=55;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `search_analytics`
--
ALTER TABLE `search_analytics`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `conversion_tracking`
--
ALTER TABLE `conversion_tracking`
  ADD CONSTRAINT `conversion_tracking_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`buyer_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `orders_ibfk_2` FOREIGN KEY (`seller_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `orders_ibfk_3` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `orders_ibfk_4` FOREIGN KEY (`parent_order_id`) REFERENCES `parent_orders` (`id`);

--
-- Constraints for table `order_cancellations`
--
ALTER TABLE `order_cancellations`
  ADD CONSTRAINT `order_cancellations_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `parent_orders`
--
ALTER TABLE `parent_orders`
  ADD CONSTRAINT `parent_orders_ibfk_1` FOREIGN KEY (`buyer_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_ibfk_1` FOREIGN KEY (`seller_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `products_ibfk_2` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`);

--
-- Constraints for table `search_analytics`
--
ALTER TABLE `search_analytics`
  ADD CONSTRAINT `search_analytics_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `sessions`
--
ALTER TABLE `sessions`
  ADD CONSTRAINT `sessions_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
