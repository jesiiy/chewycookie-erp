-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Feb 23, 2026 at 04:10 PM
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
-- Database: `erpchichi`
--

-- --------------------------------------------------------

--
-- Table structure for table `accounts`
--

CREATE TABLE `accounts` (
  `id` int(11) UNSIGNED NOT NULL,
  `account_name` varchar(255) NOT NULL,
  `account_number` varchar(50) NOT NULL,
  `account_type` enum('bank','cash','digital','credit') NOT NULL DEFAULT 'bank',
  `bank_name` varchar(255) DEFAULT NULL,
  `balance` decimal(15,2) NOT NULL DEFAULT 0.00,
  `currency` varchar(3) NOT NULL DEFAULT 'IDR',
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime NOT NULL,
  `updated_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `accounts`
--

INSERT INTO `accounts` (`id`, `account_name`, `account_number`, `account_type`, `bank_name`, `balance`, `currency`, `is_active`, `created_at`, `updated_at`) VALUES
(2, 'Chichi', '12121212', 'digital', 'Mandiri', 12000.00, 'IDR', 1, '2026-02-18 14:13:01', '2026-02-18 14:17:40'),
(3, 'test', 'test', 'digital', 'test', 100000.00, 'IDR', 1, '2026-02-20 17:27:47', '2026-02-20 17:28:06');

-- --------------------------------------------------------

--
-- Table structure for table `activity_logs`
--

CREATE TABLE `activity_logs` (
  `id` int(11) UNSIGNED NOT NULL,
  `user_id` int(11) UNSIGNED DEFAULT NULL,
  `action` varchar(100) NOT NULL,
  `module` varchar(50) NOT NULL,
  `description` text DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `created_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `activity_logs`
--

INSERT INTO `activity_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `user_agent`, `created_at`) VALUES
(1, 1, 'login', 'auth', 'User logged in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 Edg/145.0.0.0', '2026-02-18 13:18:18'),
(2, 1, 'login', 'auth', 'User logged in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', '2026-02-18 13:26:24'),
(3, 1, 'login', 'auth', 'User logged in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 Edg/145.0.0.0', '2026-02-18 13:30:45'),
(4, 1, 'create', 'hr', 'Created employee: Engeline Chairine', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', '2026-02-18 13:44:20'),
(5, 1, 'create', 'transaction', 'Created transaction: TRX202602180001', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', '2026-02-18 13:44:42'),
(6, 1, 'create', 'transaction', 'Created transaction: TRX202602180002', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', '2026-02-18 13:44:50'),
(7, 1, 'create', 'transaction', 'Created transaction: TRX202602180003', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', '2026-02-18 13:44:56'),
(8, 1, 'create', 'transaction', 'Created transaction: TRX202602180004', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', '2026-02-18 13:45:05'),
(9, 1, 'create', 'hr', 'Created employee: erm egrs', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', '2026-02-18 13:47:26'),
(10, 1, 'delete', 'transaction', 'Deleted transaction: TRX202602180004', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', '2026-02-18 13:59:24'),
(11, 1, 'delete', 'transaction', 'Deleted transaction: TRX202602180003', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', '2026-02-18 13:59:27'),
(12, 1, 'delete', 'transaction', 'Deleted transaction: TRX202602180002', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', '2026-02-18 13:59:30'),
(13, 1, 'delete', 'transaction', 'Deleted transaction: TRX202602180001', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', '2026-02-18 13:59:32'),
(14, 1, 'create', 'transaction', 'Created transaction: TRX202602180001', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', '2026-02-18 13:59:51'),
(15, 1, 'delete', 'transaction', 'Deleted transaction: TRX202602180001', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', '2026-02-18 14:00:00'),
(16, 1, 'create', 'transaction', 'Created transaction: TRX202602180001', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', '2026-02-18 14:00:14'),
(17, 1, 'create', 'storage', 'Created product: Pancake', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', '2026-02-18 14:01:51'),
(18, 1, 'create', 'storage', 'Created product: Pudding', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', '2026-02-18 14:03:02'),
(19, 1, 'create', 'transaction', 'Created transaction: TRX202602180002', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', '2026-02-18 14:11:27'),
(20, 1, 'delete', 'money', 'Deleted account: Main Bank Account', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', '2026-02-18 14:12:20'),
(21, 1, 'create', 'money', 'Created account: Chichi', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', '2026-02-18 14:13:01'),
(22, 1, 'create', 'transaction', 'Created transaction: TRX202602180001', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', '2026-02-18 14:17:40'),
(23, 1, 'create', 'storage', 'Created product: Friedrich with 5 units in stock', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', '2026-02-18 14:30:38'),
(24, 1, 'adjust_stock', 'storage', 'Stock add: Product ID 3, Warehouse ID 1, Quantity: 5. Reason: more ingredients', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', '2026-02-18 14:31:05'),
(25, 1, 'login', 'auth', 'User logged in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-02-20 17:27:04'),
(26, 1, 'create', 'money', 'Created account: test', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-02-20 17:27:47'),
(27, 1, 'update', 'money', 'Updated account: test', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-02-20 17:28:06'),
(28, 1, 'create', 'transaction', 'Created transaction: TRX202602200001', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-02-20 17:28:29'),
(29, 1, 'logout', 'auth', 'User logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-02-20 17:33:43'),
(30, 1, 'login', 'auth', 'User logged in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-02-20 17:33:58'),
(31, 1, 'update', 'hr', 'Updated employee: Engeline Chairine', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-02-20 17:36:58'),
(32, 1, 'create', 'promotion', 'Created promotion: 67', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-02-20 17:43:16'),
(33, 1, 'update', 'promotion', 'Updated promotion: 67', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-02-20 17:47:52'),
(34, 1, 'create', 'promotion', 'Created promotion: Calm your craving down', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-02-20 17:49:13'),
(35, 1, 'update', 'promotion', 'Updated promotion: Calm your craving down', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-02-20 17:49:58'),
(36, 1, 'delete', 'storage', 'Deleted product: Pancake', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-02-20 17:59:32'),
(37, 1, 'delete', 'storage', 'Deleted product: Pudding', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-02-20 17:59:37'),
(38, 1, 'update', 'storage', 'Updated product: Friedrich', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-02-20 17:59:48'),
(39, 1, 'update', 'storage', 'Updated product: Friedrich', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-02-20 18:03:14'),
(40, 1, 'update', 'hr', 'Updated employee: Engeline Chairine', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-02-20 18:04:57'),
(41, 1, 'adjust_stock', 'storage', 'Stock add: Product ID 3, Warehouse ID 1, Quantity: 3. Reason: bought', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-02-20 18:08:42'),
(42, 1, 'create', 'storage', 'Created warehouse: test', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-02-20 18:14:06'),
(43, 1, 'update', 'storage', 'Updated warehouse: test', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-02-20 18:14:19'),
(44, 1, 'delete', 'storage', 'Deleted warehouse: test', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-02-20 18:14:29'),
(45, 1, 'create', 'user', 'Created user: Kurumi', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-02-20 19:04:03'),
(46, 1, 'create', 'user', 'Created user: Accountant', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-02-20 19:05:18'),
(47, 1, 'create', 'user', 'Created user: Manager', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-02-20 19:05:57'),
(48, 1, 'create', 'user', 'Created user: Warehouse', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-02-20 19:06:34'),
(49, 1, 'update', 'user', 'Updated user: Kurumi', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-02-20 19:13:29'),
(50, 1, 'logout', 'auth', 'User logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-02-20 19:14:22'),
(51, 2, 'login', 'auth', 'User logged in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-02-20 19:14:29'),
(52, 1, 'login', 'auth', 'User logged in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-02-21 07:48:50'),
(53, 1, 'logout', 'auth', 'User logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-02-21 08:21:52'),
(54, 2, 'login', 'auth', 'User logged in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-02-21 08:21:59'),
(55, 2, 'logout', 'auth', 'User logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-02-21 10:42:07'),
(56, 1, 'login', 'auth', 'User logged in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-02-21 10:42:12'),
(57, 1, 'logout', 'auth', 'User logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-02-21 11:09:49'),
(58, 1, 'login', 'auth', 'User logged in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-02-21 11:12:35'),
(59, 1, 'logout', 'auth', 'User logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-02-21 11:12:50'),
(60, 1, 'login', 'auth', 'User logged in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-02-22 11:15:02'),
(61, 1, 'adjust_stock', 'storage', 'Stock subtract: Product ID 3, Warehouse ID 1, Quantity: 10. Reason: done', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-02-22 11:22:19'),
(62, 1, 'create', 'hr', 'Created employee: qwertgyhj wertghy', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-02-22 11:25:22'),
(63, 1, 'toggle_status', 'promotion', 'Promotion deactivated: Calm your craving down', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-02-22 11:31:01'),
(64, 1, 'toggle_status', 'promotion', 'Promotion activated: Calm your craving down', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-02-22 11:31:04'),
(65, 1, 'update', 'auth', 'Profile updated', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-02-22 11:34:32'),
(66, 1, 'update', 'auth', 'Profile updated', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-02-22 11:34:37'),
(67, 1, 'update', 'settings', 'System settings updated', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-02-22 11:37:58'),
(68, 1, 'update', 'settings', 'System settings updated', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-02-22 11:38:07'),
(69, 1, 'backup', 'settings', 'System backup created: backup_2026-02-22_11-39-23.sql', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-02-22 11:39:23'),
(70, 1, 'backup', 'settings', 'System backup created: backup_2026-02-22_11-39-32.sql', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-02-22 11:39:32'),
(71, 1, 'update', 'settings', 'System settings updated', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-02-22 11:40:45'),
(72, 1, 'update', 'settings', 'System settings updated', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-02-22 13:42:16'),
(73, 1, 'update', 'settings', 'System settings updated', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-02-22 13:42:47'),
(74, 1, 'backup', 'settings', 'System backup created: C:\\Users\\redmibook\\Videos\\ERP-Chichi\\writable\\backups/backup_2026-02-22_13-42-51.sql', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-02-22 13:42:51'),
(75, 1, 'logout', 'auth', 'User logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-02-22 14:01:51'),
(76, 5, 'login', 'auth', 'User logged in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-02-22 14:02:01'),
(77, 5, 'adjust_stock', 'storage', 'Stock add: Product ID 3, Warehouse ID 1, Quantity: 5. Reason: yum', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-02-22 14:03:57'),
(78, 5, 'logout', 'auth', 'User logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-02-22 14:04:23'),
(79, 1, 'login', 'auth', 'User logged in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-02-22 14:04:31'),
(80, 1, 'update', 'settings', 'System settings updated', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-02-22 14:16:27'),
(81, 1, 'update', 'settings', 'System settings updated', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-02-22 06:25:17'),
(82, 1, 'update', 'settings', 'System settings updated', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-02-22 06:34:44'),
(83, 1, 'logout', 'auth', 'User logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-02-22 06:40:38'),
(84, 1, 'login', 'auth', 'User logged in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-02-22 06:42:23'),
(85, 1, 'update', 'settings', 'System settings updated', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-02-22 06:42:37'),
(86, 1, 'update', 'settings', 'System settings updated', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-02-22 06:55:27'),
(87, 1, 'login', 'auth', 'User logged in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-02-23 06:33:12');

-- --------------------------------------------------------

--
-- Table structure for table `employees`
--

CREATE TABLE `employees` (
  `id` int(11) UNSIGNED NOT NULL,
  `employee_id` varchar(20) NOT NULL,
  `user_id` int(11) UNSIGNED DEFAULT NULL,
  `first_name` varchar(100) NOT NULL,
  `last_name` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `department` varchar(100) DEFAULT NULL,
  `position` varchar(100) DEFAULT NULL,
  `salary` decimal(15,2) DEFAULT NULL,
  `hire_date` date DEFAULT NULL,
  `birth_date` date DEFAULT NULL,
  `gender` enum('male','female','other') DEFAULT NULL,
  `status` enum('active','inactive','terminated') NOT NULL DEFAULT 'active',
  `created_at` datetime NOT NULL,
  `updated_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `employees`
--

INSERT INTO `employees` (`id`, `employee_id`, `user_id`, `first_name`, `last_name`, `email`, `phone`, `address`, `department`, `position`, `salary`, `hire_date`, `birth_date`, `gender`, `status`, `created_at`, `updated_at`) VALUES
(1, 'EMP0001', NULL, 'Engeline', 'Chairine', '', '085668499103', 'B 8', 'test', 'Manager', 100000.00, '2026-02-18', NULL, NULL, 'active', '2026-02-18 13:44:20', '2026-02-20 18:04:57'),
(2, 'EMP0002', NULL, 'erm', 'egrs', 'drfwef@d', '123456', 'edfdgd', 'fef', 'fefd', 12345.00, '2026-02-18', NULL, NULL, 'active', '2026-02-18 13:47:26', '2026-02-18 13:47:26'),
(3, 'EMP0003', NULL, 'qwertgyhj', 'wertghy', 'warehouse@gmail.com', '23456789', 'sdfghj', 'fef', 'Time Manager', 10000.00, '2026-02-22', NULL, NULL, 'active', '2026-02-22 11:25:22', '2026-02-22 11:25:22');

-- --------------------------------------------------------

--
-- Table structure for table `inventory`
--

CREATE TABLE `inventory` (
  `id` int(11) UNSIGNED NOT NULL,
  `product_id` int(11) UNSIGNED NOT NULL,
  `warehouse_id` int(11) UNSIGNED NOT NULL,
  `quantity` int(11) NOT NULL DEFAULT 0,
  `reserved_quantity` int(11) NOT NULL DEFAULT 0,
  `last_updated` datetime NOT NULL,
  `created_at` datetime NOT NULL,
  `updated_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `inventory`
--

INSERT INTO `inventory` (`id`, `product_id`, `warehouse_id`, `quantity`, `reserved_quantity`, `last_updated`, `created_at`, `updated_at`) VALUES
(1, 3, 1, 8, 0, '2026-02-22 14:03:57', '2026-02-18 14:30:38', '2026-02-22 14:03:57');

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `version` varchar(255) NOT NULL,
  `class` varchar(255) NOT NULL,
  `group` varchar(255) NOT NULL,
  `namespace` varchar(255) NOT NULL,
  `time` int(11) NOT NULL,
  `batch` int(11) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `version`, `class`, `group`, `namespace`, `time`, `batch`) VALUES
(1, '2024_02_18_000001', 'App\\Database\\Migrations\\CreateUsersTable', 'default', 'App', 1771420516, 1),
(2, '2024_02_18_000002', 'App\\Database\\Migrations\\CreatePermissionsTable', 'default', 'App', 1771420516, 1),
(3, '2024_02_18_000003', 'App\\Database\\Migrations\\CreateUserPermissionsTable', 'default', 'App', 1771420516, 1),
(4, '2024_02_18_000004', 'App\\Database\\Migrations\\CreateActivityLogsTable', 'default', 'App', 1771420516, 1),
(5, '2024_02_18_000005', 'App\\Database\\Migrations\\CreateAccountsTable', 'default', 'App', 1771420516, 1),
(6, '2024_02_18_000006', 'App\\Database\\Migrations\\CreateTransactionsTable', 'default', 'App', 1771420516, 1),
(7, '2024_02_18_000007', 'App\\Database\\Migrations\\CreateWarehousesTable', 'default', 'App', 1771420516, 1),
(8, '2024_02_18_000008', 'App\\Database\\Migrations\\CreateProductsTable', 'default', 'App', 1771420516, 1),
(9, '2024_02_18_000009', 'App\\Database\\Migrations\\CreateInventoryTable', 'default', 'App', 1771420517, 1),
(10, '2024_02_18_000010', 'App\\Database\\Migrations\\CreateEmployeesTable', 'default', 'App', 1771420517, 1),
(11, '2024_02_18_000011', 'App\\Database\\Migrations\\CreatePromotionsTable', 'default', 'App', 1771420517, 1);

-- --------------------------------------------------------

--
-- Table structure for table `permissions`
--

CREATE TABLE `permissions` (
  `id` int(11) UNSIGNED NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `module` varchar(50) NOT NULL,
  `created_at` datetime NOT NULL,
  `updated_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `permissions`
--

INSERT INTO `permissions` (`id`, `name`, `description`, `module`, `created_at`, `updated_at`) VALUES
(1, 'auth_view', 'View authentication pages', 'auth', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2, 'auth_login', 'Login to system', 'auth', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(3, 'auth_logout', 'Logout from system', 'auth', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(4, 'user_view', 'View user list and details', 'user', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(5, 'user_create', 'Create new users', 'user', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(6, 'user_edit', 'Edit user information', 'user', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(7, 'user_delete', 'Delete users', 'user', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(8, 'user_permissions', 'Manage user permissions', 'user', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(9, 'transaction_view', 'View transaction list and details', 'transaction', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(10, 'transaction_create', 'Create new transactions', 'transaction', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(11, 'transaction_edit', 'Edit transactions', 'transaction', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(12, 'transaction_delete', 'Delete transactions', 'transaction', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(13, 'transaction_report', 'View transaction reports', 'transaction', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(14, 'money_view', 'View money accounts and balances', 'money', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(15, 'money_create', 'Create money accounts', 'money', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(16, 'money_edit', 'Edit money accounts', 'money', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(17, 'money_delete', 'Delete money accounts', 'money', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(18, 'money_transfer', 'Transfer money between accounts', 'money', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(19, 'money_report', 'View money reports', 'money', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(20, 'storage_view', 'View storage dashboard', 'storage', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(21, 'storage_create', 'Create warehouses and products', 'storage', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(22, 'storage_edit', 'Edit warehouses and products', 'storage', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(23, 'storage_delete', 'Delete warehouses and products', 'storage', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(24, 'inventory_view', 'View inventory levels', 'storage', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(25, 'inventory_adjust', 'Adjust inventory stock levels', 'storage', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(26, 'hr_view', 'View HR dashboard and employee list', 'hr', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(27, 'hr_create', 'Create new employees', 'hr', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(28, 'hr_edit', 'Edit employee information', 'hr', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(29, 'hr_delete', 'Delete employees', 'hr', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(30, 'hr_payroll', 'View and manage payroll', 'hr', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(31, 'hr_departments', 'View department information', 'hr', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(32, 'promotion_view', 'View promotion list and details', 'promotion', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(33, 'promotion_create', 'Create new promotions', 'promotion', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(34, 'promotion_edit', 'Edit promotions', 'promotion', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(35, 'promotion_delete', 'Delete promotions', 'promotion', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(36, 'promotion_report', 'View promotion reports', 'promotion', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(37, 'promotion_validate', 'Validate promotion codes', 'promotion', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(38, 'reports_view', 'View all reports', 'reports', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(39, 'reports_export', 'Export reports to PDF/Excel', 'reports', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(40, 'logs_view', 'View activity logs', 'reports', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(41, 'logs_clear', 'Clear old activity logs', 'reports', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(42, 'settings_view', 'View system settings', 'settings', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(43, 'settings_edit', 'Edit system settings', 'settings', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(44, 'settings_backup', 'Create system backups', 'settings', '0000-00-00 00:00:00', '0000-00-00 00:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) UNSIGNED NOT NULL,
  `product_code` varchar(50) NOT NULL,
  `product_name` varchar(255) NOT NULL,
  `category` varchar(100) DEFAULT NULL,
  `unit` varchar(20) NOT NULL DEFAULT 'pcs',
  `purchase_price` decimal(15,2) NOT NULL DEFAULT 0.00,
  `selling_price` decimal(15,2) NOT NULL DEFAULT 0.00,
  `min_stock` int(11) NOT NULL DEFAULT 0,
  `max_stock` int(11) NOT NULL DEFAULT 0,
  `description` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime NOT NULL,
  `updated_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `product_code`, `product_name`, `category`, `unit`, `purchase_price`, `selling_price`, `min_stock`, `max_stock`, `description`, `image`, `is_active`, `created_at`, `updated_at`) VALUES
(3, 'PRD202602180003', 'Friedrich', 'Food', 'pcs', 10000.00, 17000.00, 0, 10, 'nom', '1771610594_f83462cc1321ccfaab72.jpeg', 1, '2026-02-18 14:30:38', '2026-02-20 18:03:14');

-- --------------------------------------------------------

--
-- Table structure for table `promotions`
--

CREATE TABLE `promotions` (
  `id` int(11) UNSIGNED NOT NULL,
  `promotion_code` varchar(50) NOT NULL,
  `promotion_name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `promotion_type` enum('discount','buy_one_get_one','bundle','cashback') NOT NULL DEFAULT 'discount',
  `discount_type` enum('percentage','fixed') DEFAULT NULL,
  `discount_value` decimal(15,2) DEFAULT NULL,
  `min_purchase` decimal(15,2) DEFAULT NULL,
  `max_discount` decimal(15,2) DEFAULT NULL,
  `applicable_products` text DEFAULT NULL,
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `usage_limit` int(11) DEFAULT NULL,
  `usage_count` int(11) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_by` int(11) UNSIGNED DEFAULT NULL,
  `created_at` datetime NOT NULL,
  `updated_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `promotions`
--

INSERT INTO `promotions` (`id`, `promotion_code`, `promotion_name`, `description`, `promotion_type`, `discount_type`, `discount_value`, `min_purchase`, `max_discount`, `applicable_products`, `start_date`, `end_date`, `usage_limit`, `usage_count`, `is_active`, `created_by`, `created_at`, `updated_at`) VALUES
(1, 'PROMO0001', '67', 'just a trick to make you buy 2', 'buy_one_get_one', 'fixed', 10000.00, 50000.00, NULL, 'PRD202602180001', '2026-02-20', '2026-02-22', 0, 0, 1, 1, '2026-02-20 17:43:16', '2026-02-20 17:47:52'),
(2, 'PROMO0002', 'Calm your craving down', 'Buy all product', 'bundle', 'fixed', 10000.00, 100000.00, NULL, 'PRD202602180001,PRD202602180002,PRD202602180003', '2026-02-23', '2026-02-24', 0, 0, 1, 1, '2026-02-20 17:49:13', '2026-02-22 11:31:04');

-- --------------------------------------------------------

--
-- Table structure for table `settings`
--

CREATE TABLE `settings` (
  `id` int(5) UNSIGNED NOT NULL,
  `setting_key` varchar(100) NOT NULL,
  `setting_value` text DEFAULT NULL,
  `setting_type` varchar(20) DEFAULT 'string' COMMENT 'string, number, boolean, json',
  `description` varchar(255) DEFAULT NULL,
  `category` varchar(50) DEFAULT 'general' COMMENT 'general, security, backup, regional',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `settings`
--

INSERT INTO `settings` (`id`, `setting_key`, `setting_value`, `setting_type`, `description`, `category`, `created_at`, `updated_at`) VALUES
(1, 'company_name', 'Panpan ERP', 'string', 'Company name displayed in the system', 'general', '2026-02-22 13:38:50', '2026-02-21 23:55:27'),
(2, 'company_email', 'admin@erp.com', 'string', 'Company contact email', 'general', '2026-02-22 13:38:50', '2026-02-21 23:55:27'),
(3, 'company_phone', '+1234567890232414', 'string', 'Company contact phone number', 'general', '2026-02-22 13:38:50', '2026-02-21 23:55:27'),
(4, 'company_address', '123 Business St, City, Country', 'string', 'Company physical address', 'general', '2026-02-22 13:38:50', '2026-02-21 23:55:27'),
(5, 'currency_symbol', '$', 'string', 'Currency symbol for financial displays', 'regional', '2026-02-22 13:38:50', '2026-02-21 23:55:27'),
(6, 'date_format', 'd-M-Y', 'string', 'Default date format for the system', 'regional', '2026-02-22 13:38:50', '2026-02-21 23:55:27'),
(7, 'timezone', 'America/Los_Angeles', 'string', 'System timezone', 'regional', '2026-02-22 13:38:50', '2026-02-21 23:55:27'),
(8, 'backup_frequency', 'daily', 'string', 'Automatic backup frequency', 'backup', '2026-02-22 13:38:50', '2026-02-21 23:55:27'),
(9, 'last_backup', '2026-02-22 13:42:51', 'datetime', 'Timestamp of last successful backup', 'backup', '2026-02-22 13:38:50', '2026-02-22 06:42:51'),
(10, 'max_login_attempts', '5', 'number', 'Maximum failed login attempts before lockout', 'security', '2026-02-22 13:38:50', '2026-02-21 23:55:27'),
(11, 'session_timeout', '5', 'number', 'User session timeout in minutes', 'security', '2026-02-22 13:38:50', '2026-02-21 23:55:27'),
(12, 'company_logo', 'uploads/logos/1771772127_c68b6dd3e2b3d56602dc.jpg', 'string', 'Company logo file path', 'general', '2026-02-22 14:18:55', '2026-02-21 23:55:27'),
(13, 'favicon', '', 'string', 'Custom favicon file path', 'general', '2026-02-22 14:36:35', '2026-02-22 14:36:35');

-- --------------------------------------------------------

--
-- Table structure for table `transactions`
--

CREATE TABLE `transactions` (
  `id` int(11) UNSIGNED NOT NULL,
  `transaction_number` varchar(50) NOT NULL,
  `account_id` int(11) UNSIGNED NOT NULL,
  `transaction_type` enum('income','expense','transfer') NOT NULL,
  `category` varchar(100) NOT NULL,
  `amount` decimal(15,2) NOT NULL,
  `description` text DEFAULT NULL,
  `transaction_date` date NOT NULL,
  `reference_number` varchar(100) DEFAULT NULL,
  `attachment` varchar(255) DEFAULT NULL,
  `created_by` int(11) UNSIGNED DEFAULT NULL,
  `created_at` datetime NOT NULL,
  `updated_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `transactions`
--

INSERT INTO `transactions` (`id`, `transaction_number`, `account_id`, `transaction_type`, `category`, `amount`, `description`, `transaction_date`, `reference_number`, `attachment`, `created_by`, `created_at`, `updated_at`) VALUES
(8, 'TRX202602180001', 2, 'income', 'sales', 12000.00, 'nyam', '2026-02-18', '12345678', '1771424260_2595afaea40573d1c403.jpeg', 1, '2026-02-18 14:17:40', '2026-02-18 14:17:40'),
(9, 'TRX202602200001', 3, 'transfer', 'sales', 20000.00, 'dfg', '2026-02-20', '23456789', NULL, 1, '2026-02-20 17:28:29', '2026-02-20 17:28:29');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) UNSIGNED NOT NULL,
  `username` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `full_name` varchar(255) NOT NULL,
  `role` enum('admin','manager','employee','accountant','warehouse') NOT NULL DEFAULT 'employee',
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `last_login` datetime DEFAULT NULL,
  `created_at` datetime NOT NULL,
  `updated_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `password`, `full_name`, `role`, `is_active`, `last_login`, `created_at`, `updated_at`) VALUES
(1, 'admin', 'admin@erp.com', '$2y$10$HPm0CkrlbsGWb0nQJLolXO2TBxEEQR1T1oR8zu9CXrwdpUdt56Pnu', 'System Administrator', 'admin', 1, '2026-02-23 06:33:12', '2026-02-18 13:15:24', '2026-02-23 06:33:12'),
(2, 'Kurumi', 'Gun@gmail.com', '$2y$10$NtQK9Uwh4XfagenvPKJ6G.Ms5rjRAgZO1sZIHILAUejjzekh/ZSb2', 'Kurumi', 'employee', 1, '2026-02-21 08:21:59', '2026-02-20 19:04:03', '2026-02-21 08:21:59'),
(3, 'Accountant', 'accountant@gmail.com', '$2y$10$ZduOHzJnjWosw8oBHCZelOouvViMTCPfaUJDsep.rEx1hWQu9ofCa', 'Nagisa', 'accountant', 1, NULL, '2026-02-20 19:05:18', '2026-02-20 19:05:18'),
(4, 'Manager', 'nagisaryuu404@gmail.com', '$2y$10$z7jOTGb//98i9M2IavsAHOTrP6LEb3ao5k2B/UC3inmlFc/9A.EcK', 'Chelsica', 'manager', 1, NULL, '2026-02-20 19:05:57', '2026-02-20 19:05:57'),
(5, 'Warehouse', 'warehouse@gmail.com', '$2y$10$c2me4nryOnFe.5q8rXKoX.2L/qv3q27BQud.Gmhe/reNrdLZ3b/7G', 'Nikushimi', 'warehouse', 1, '2026-02-22 14:02:01', '2026-02-20 19:06:34', '2026-02-22 14:02:01');

-- --------------------------------------------------------

--
-- Table structure for table `user_permissions`
--

CREATE TABLE `user_permissions` (
  `id` int(11) UNSIGNED NOT NULL,
  `user_id` int(11) UNSIGNED NOT NULL,
  `permission_id` int(11) UNSIGNED NOT NULL,
  `created_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user_permissions`
--

INSERT INTO `user_permissions` (`id`, `user_id`, `permission_id`, `created_at`) VALUES
(1, 1, 1, '2026-02-20 19:13:16'),
(2, 1, 2, '2026-02-20 19:13:16'),
(3, 1, 3, '2026-02-20 19:13:16'),
(4, 1, 4, '2026-02-20 19:13:16'),
(5, 1, 5, '2026-02-20 19:13:16'),
(6, 1, 6, '2026-02-20 19:13:16'),
(7, 1, 7, '2026-02-20 19:13:16'),
(8, 1, 8, '2026-02-20 19:13:16'),
(9, 1, 9, '2026-02-20 19:13:16'),
(10, 1, 10, '2026-02-20 19:13:16'),
(11, 1, 11, '2026-02-20 19:13:16'),
(12, 1, 12, '2026-02-20 19:13:16'),
(13, 1, 13, '2026-02-20 19:13:16'),
(14, 1, 14, '2026-02-20 19:13:16'),
(15, 1, 15, '2026-02-20 19:13:16'),
(16, 1, 16, '2026-02-20 19:13:16'),
(17, 1, 17, '2026-02-20 19:13:16'),
(18, 1, 18, '2026-02-20 19:13:16'),
(19, 1, 19, '2026-02-20 19:13:16'),
(20, 1, 20, '2026-02-20 19:13:16'),
(21, 1, 21, '2026-02-20 19:13:16'),
(22, 1, 22, '2026-02-20 19:13:16'),
(23, 1, 23, '2026-02-20 19:13:16'),
(24, 1, 24, '2026-02-20 19:13:16'),
(25, 1, 25, '2026-02-20 19:13:16'),
(26, 1, 26, '2026-02-20 19:13:16'),
(27, 1, 27, '2026-02-20 19:13:16'),
(28, 1, 28, '2026-02-20 19:13:16'),
(29, 1, 29, '2026-02-20 19:13:16'),
(30, 1, 30, '2026-02-20 19:13:16'),
(31, 1, 31, '2026-02-20 19:13:16'),
(32, 1, 32, '2026-02-20 19:13:16'),
(33, 1, 33, '2026-02-20 19:13:16'),
(34, 1, 34, '2026-02-20 19:13:16'),
(35, 1, 35, '2026-02-20 19:13:16'),
(36, 1, 36, '2026-02-20 19:13:16'),
(37, 1, 37, '2026-02-20 19:13:16'),
(38, 1, 38, '2026-02-20 19:13:16'),
(39, 1, 39, '2026-02-20 19:13:16'),
(40, 1, 40, '2026-02-20 19:13:16'),
(41, 1, 41, '2026-02-20 19:13:16'),
(42, 1, 42, '2026-02-20 19:13:16'),
(43, 1, 43, '2026-02-20 19:13:16'),
(44, 1, 44, '2026-02-20 19:13:16'),
(45, 4, 1, '2026-02-20 19:13:16'),
(46, 4, 2, '2026-02-20 19:13:16'),
(47, 4, 3, '2026-02-20 19:13:16'),
(48, 4, 4, '2026-02-20 19:13:16'),
(49, 4, 5, '2026-02-20 19:13:16'),
(50, 4, 6, '2026-02-20 19:13:16'),
(51, 4, 8, '2026-02-20 19:13:16'),
(52, 4, 9, '2026-02-20 19:13:16'),
(53, 4, 10, '2026-02-20 19:13:16'),
(54, 4, 11, '2026-02-20 19:13:16'),
(55, 4, 12, '2026-02-20 19:13:16'),
(56, 4, 13, '2026-02-20 19:13:16'),
(57, 4, 14, '2026-02-20 19:13:16'),
(58, 4, 15, '2026-02-20 19:13:16'),
(59, 4, 16, '2026-02-20 19:13:16'),
(60, 4, 17, '2026-02-20 19:13:16'),
(61, 4, 18, '2026-02-20 19:13:16'),
(62, 4, 19, '2026-02-20 19:13:16'),
(63, 4, 20, '2026-02-20 19:13:16'),
(64, 4, 21, '2026-02-20 19:13:16'),
(65, 4, 22, '2026-02-20 19:13:16'),
(66, 4, 23, '2026-02-20 19:13:16'),
(67, 4, 24, '2026-02-20 19:13:16'),
(68, 4, 25, '2026-02-20 19:13:16'),
(69, 4, 26, '2026-02-20 19:13:16'),
(70, 4, 27, '2026-02-20 19:13:16'),
(71, 4, 28, '2026-02-20 19:13:16'),
(72, 4, 29, '2026-02-20 19:13:16'),
(73, 4, 30, '2026-02-20 19:13:16'),
(74, 4, 31, '2026-02-20 19:13:16'),
(75, 4, 32, '2026-02-20 19:13:16'),
(76, 4, 33, '2026-02-20 19:13:16'),
(77, 4, 34, '2026-02-20 19:13:16'),
(78, 4, 35, '2026-02-20 19:13:16'),
(79, 4, 36, '2026-02-20 19:13:16'),
(80, 4, 37, '2026-02-20 19:13:16'),
(81, 4, 38, '2026-02-20 19:13:16'),
(82, 4, 39, '2026-02-20 19:13:16'),
(83, 4, 40, '2026-02-20 19:13:16'),
(84, 3, 1, '2026-02-20 19:13:16'),
(85, 3, 2, '2026-02-20 19:13:16'),
(86, 3, 3, '2026-02-20 19:13:16'),
(87, 3, 9, '2026-02-20 19:13:16'),
(88, 3, 10, '2026-02-20 19:13:16'),
(89, 3, 11, '2026-02-20 19:13:16'),
(90, 3, 13, '2026-02-20 19:13:16'),
(91, 3, 14, '2026-02-20 19:13:16'),
(92, 3, 15, '2026-02-20 19:13:16'),
(93, 3, 16, '2026-02-20 19:13:16'),
(94, 3, 18, '2026-02-20 19:13:16'),
(95, 3, 19, '2026-02-20 19:13:16'),
(96, 3, 38, '2026-02-20 19:13:16'),
(97, 3, 39, '2026-02-20 19:13:16'),
(98, 3, 26, '2026-02-20 19:13:16'),
(99, 3, 30, '2026-02-20 19:13:16'),
(100, 5, 1, '2026-02-20 19:13:16'),
(101, 5, 2, '2026-02-20 19:13:16'),
(102, 5, 3, '2026-02-20 19:13:16'),
(103, 5, 20, '2026-02-20 19:13:16'),
(104, 5, 21, '2026-02-20 19:13:16'),
(105, 5, 22, '2026-02-20 19:13:16'),
(106, 5, 24, '2026-02-20 19:13:16'),
(107, 5, 25, '2026-02-20 19:13:16'),
(108, 5, 9, '2026-02-20 19:13:16'),
(109, 5, 10, '2026-02-20 19:13:16'),
(110, 5, 38, '2026-02-20 19:13:16'),
(111, 2, 1, '2026-02-20 19:13:16'),
(112, 2, 2, '2026-02-20 19:13:16'),
(113, 2, 3, '2026-02-20 19:13:16'),
(114, 2, 9, '2026-02-20 19:13:16'),
(115, 2, 10, '2026-02-20 19:13:16'),
(116, 2, 20, '2026-02-20 19:13:16'),
(117, 2, 24, '2026-02-20 19:13:16'),
(118, 2, 26, '2026-02-20 19:13:16'),
(119, 2, 32, '2026-02-20 19:13:16'),
(120, 2, 38, '2026-02-20 19:13:16');

-- --------------------------------------------------------

--
-- Table structure for table `warehouses`
--

CREATE TABLE `warehouses` (
  `id` int(11) UNSIGNED NOT NULL,
  `warehouse_code` varchar(20) NOT NULL,
  `warehouse_name` varchar(255) NOT NULL,
  `address` text DEFAULT NULL,
  `city` varchar(100) DEFAULT NULL,
  `province` varchar(100) DEFAULT NULL,
  `postal_code` varchar(10) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `manager_id` int(11) UNSIGNED DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime NOT NULL,
  `updated_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `warehouses`
--

INSERT INTO `warehouses` (`id`, `warehouse_code`, `warehouse_name`, `address`, `city`, `province`, `postal_code`, `phone`, `email`, `manager_id`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'WH001', 'Main Warehouse', 'Jl. Example No. 123', 'Jakarta', 'DKI Jakarta', '12345', '0211234567', 'warehouse@erp.com', NULL, 1, '2026-02-18 13:15:25', '2026-02-18 13:15:25');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `accounts`
--
ALTER TABLE `accounts`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `account_number` (`account_number`);

--
-- Indexes for table `activity_logs`
--
ALTER TABLE `activity_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `activity_logs_user_id_foreign` (`user_id`);

--
-- Indexes for table `employees`
--
ALTER TABLE `employees`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `employee_id` (`employee_id`),
  ADD KEY `employees_user_id_foreign` (`user_id`);

--
-- Indexes for table `inventory`
--
ALTER TABLE `inventory`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `product_id_warehouse_id` (`product_id`,`warehouse_id`),
  ADD KEY `inventory_warehouse_id_foreign` (`warehouse_id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `permissions`
--
ALTER TABLE `permissions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `product_code` (`product_code`);

--
-- Indexes for table `promotions`
--
ALTER TABLE `promotions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `promotion_code` (`promotion_code`),
  ADD KEY `promotions_created_by_foreign` (`created_by`);

--
-- Indexes for table `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `setting_key` (`setting_key`);

--
-- Indexes for table `transactions`
--
ALTER TABLE `transactions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `transaction_number` (`transaction_number`),
  ADD KEY `transactions_account_id_foreign` (`account_id`),
  ADD KEY `transactions_created_by_foreign` (`created_by`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `user_permissions`
--
ALTER TABLE `user_permissions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_permissions_user_id_foreign` (`user_id`),
  ADD KEY `user_permissions_permission_id_foreign` (`permission_id`);

--
-- Indexes for table `warehouses`
--
ALTER TABLE `warehouses`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `warehouse_code` (`warehouse_code`),
  ADD KEY `warehouses_manager_id_foreign` (`manager_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `accounts`
--
ALTER TABLE `accounts`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `activity_logs`
--
ALTER TABLE `activity_logs`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=88;

--
-- AUTO_INCREMENT for table `employees`
--
ALTER TABLE `employees`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `inventory`
--
ALTER TABLE `inventory`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `permissions`
--
ALTER TABLE `permissions`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=45;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `promotions`
--
ALTER TABLE `promotions`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `settings`
--
ALTER TABLE `settings`
  MODIFY `id` int(5) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `transactions`
--
ALTER TABLE `transactions`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `user_permissions`
--
ALTER TABLE `user_permissions`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=121;

--
-- AUTO_INCREMENT for table `warehouses`
--
ALTER TABLE `warehouses`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `activity_logs`
--
ALTER TABLE `activity_logs`
  ADD CONSTRAINT `activity_logs_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE SET NULL;

--
-- Constraints for table `employees`
--
ALTER TABLE `employees`
  ADD CONSTRAINT `employees_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE SET NULL;

--
-- Constraints for table `inventory`
--
ALTER TABLE `inventory`
  ADD CONSTRAINT `inventory_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `inventory_warehouse_id_foreign` FOREIGN KEY (`warehouse_id`) REFERENCES `warehouses` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `promotions`
--
ALTER TABLE `promotions`
  ADD CONSTRAINT `promotions_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE SET NULL;

--
-- Constraints for table `transactions`
--
ALTER TABLE `transactions`
  ADD CONSTRAINT `transactions_account_id_foreign` FOREIGN KEY (`account_id`) REFERENCES `accounts` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `transactions_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE SET NULL;

--
-- Constraints for table `user_permissions`
--
ALTER TABLE `user_permissions`
  ADD CONSTRAINT `user_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `user_permissions_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `warehouses`
--
ALTER TABLE `warehouses`
  ADD CONSTRAINT `warehouses_manager_id_foreign` FOREIGN KEY (`manager_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
