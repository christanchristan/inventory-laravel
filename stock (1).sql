-- phpMyAdmin SQL Dump
-- version 5.1.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 25, 2021 at 07:20 PM
-- Server version: 10.4.18-MariaDB
-- PHP Version: 7.3.27

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `stock`
--

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `categorycode` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `categoryname` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `warehouse` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_by` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `categorycode`, `categoryname`, `warehouse`, `description`, `created_by`, `status`, `created_at`, `updated_at`) VALUES
(1, 'catcode', 'Computer', 'Warehouse one', 'this is for computer storage purpose', 'Abraham', 'active', '2021-06-15 16:29:12', '2021-06-21 07:02:21'),
(2, 'cloth', 'Clothes', 'Warehouse one', 'this is only cloths storage', 'Abraham', 'active', '2021-06-15 17:08:39', '2021-06-15 17:08:39'),
(14, 'fur11', 'Furniture', 'Warehouse one', 'Include chairs, tables...', 'clerk', 'active', '2021-07-23 13:19:53', '2021-07-23 13:19:53'),
(15, 'complk', 'Comp', 'Warehouse one', 'CompComp', 'clerk', 'active', '2021-07-23 13:25:11', '2021-07-24 02:52:50'),
(16, 'meleya2', 'Library Materials', 'Warehous-1', 'Only Library Materials included in this Library Materials', 'clerk', 'active', '2021-07-24 02:55:40', '2021-07-24 02:55:40'),
(17, 'thunk', 'thunk', 'Warehous-1', 'gjyfrtytedytredtr', 'clerk', 'active', '2021-07-25 07:16:06', '2021-07-25 07:16:06');

-- --------------------------------------------------------

--
-- Table structure for table `departments`
--

CREATE TABLE `departments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `dep_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `head` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `departments`
--

INSERT INTO `departments` (`id`, `dep_name`, `head`, `created_at`, `updated_at`) VALUES
(25, 'Library', 'dereje', '2021-07-09 06:30:35', '2021-07-25 07:05:37'),
(26, 'Cafeteria', 'abera', '2021-07-09 06:30:52', '2021-07-09 06:34:01'),
(27, 'Computer Science', 'Abebe', '2021-07-23 11:54:37', '2021-07-24 13:29:38'),
(28, 'Computational', 'eng', '2021-07-24 05:18:59', '2021-07-25 05:50:18'),
(35, 'engenering', 'eng', '2021-07-25 05:51:31', '2021-07-25 05:52:44'),
(39, 'vet', 'nureasan', '2021-07-25 13:01:17', '2021-07-25 13:04:04');

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `items`
--

CREATE TABLE `items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `itemcode` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `itemname` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `quantity` int(11) NOT NULL,
  `unit_price` double NOT NULL,
  `brand` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `model` varchar(200) COLLATE utf8mb4_unicode_ci NOT NULL,
  `category` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` varchar(200) COLLATE utf8mb4_unicode_ci NOT NULL,
  `item_photo_path` varchar(2048) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `items`
--

INSERT INTO `items` (`id`, `itemcode`, `itemname`, `quantity`, `unit_price`, `brand`, `model`, `category`, `status`, `item_photo_path`, `created_at`, `updated_at`) VALUES
(22, 'colo12', 'Laptop', 8, 15000, 'HP', 'pavilon Dv 6', 'Computer', 'active', 'pictures/1704174060112213.jpg', '2021-07-02 08:57:11', '2021-07-23 11:55:49'),
(23, 'codes1', 'Dsktop', 10, 10000, 'DELL', 'Dell C', 'Computer', 'active', 'pictures/1704174113061481.jpg', '2021-07-02 08:58:02', '2021-07-25 08:44:04'),
(24, 'smart22', 'Smart Baord', 2, 100000, 'HP', 'smart', 'Computer', 'active', 'pictures/1704174159242658.jpg', '2021-07-02 08:58:46', '2021-07-24 04:24:18'),
(25, 'oot1', 'Table', 100, 200, 'Table', 'tbl', 'Clothes', 'active', 'pictures/1706093027961304.jpg', '2021-07-23 13:18:22', '2021-07-24 04:24:52'),
(26, 'iteds', 'Chair', 45, 300, 'chair', 'chair', 'Furniture', 'active', 'pictures/1706145353136104.jpg', '2021-07-24 03:10:03', '2021-07-25 12:21:42'),
(27, 'code12', 'temenja', 78, 45, 'jjjjjjjjjjjl', 'model-15', 'thunk', 'active', 'pictures/1706251634880632.jpg', '2021-07-25 07:19:21', '2021-07-25 07:19:21');

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '2014_10_12_000000_create_users_table', 1),
(2, '2014_10_12_100000_create_password_resets_table', 1),
(3, '2014_10_12_200000_add_two_factor_columns_to_users_table', 1),
(4, '2019_08_19_000000_create_failed_jobs_table', 1),
(5, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(6, '2021_06_10_163251_create_sessions_table', 1),
(7, '2021_06_14_135934_create_items_table', 1),
(8, '2021_06_14_140024_create_categories_table', 1),
(9, '2021_06_14_140100_create_warehouses_table', 1),
(10, '2021_06_15_190730_create_items_table', 2),
(11, '2021_06_15_190822_create_categories_table', 2),
(12, '2021_06_15_190930_create_warehouses_table', 2),
(13, '2021_06_15_201722_create_notifications_table', 3),
(14, '2021_06_18_131104_create_requests_table', 4),
(15, '2021_06_18_174014_create_messages_table', 5),
(16, '2021_06_18_181248_create_take_requests_table', 6),
(17, '2021_06_19_190101_create_withdraws_table', 7),
(18, '2021_06_20_100650_create_departments_table', 8);

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

CREATE TABLE `notifications` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `message` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `notifications`
--

INSERT INTO `notifications` (`id`, `user_id`, `title`, `message`, `status`, `created_at`, `updated_at`) VALUES
(6, 'user', 'title', 'New Warehouse is registered', '1', '2021-06-16 06:38:34', '2021-06-16 06:38:34'),
(7, 'user', 'title', 'New Warehouse is registered', '1', '2021-06-16 06:53:01', '2021-06-16 06:53:01'),
(8, 'user', 'title', 'New Warehouse is registered', '1', '2021-06-16 07:00:45', '2021-06-16 07:00:45'),
(9, 'user', 'title', 'New Warehouse is registered', '1', '2021-06-16 07:04:57', '2021-06-16 07:04:57'),
(10, 'user', 'title', 'New Warehouse is registered', '1', '2021-06-16 07:06:04', '2021-06-16 07:06:04'),
(11, 'user', 'title', 'New item is registered', '1', '2021-06-16 07:55:39', '2021-06-16 07:55:39'),
(12, 'user', 'title', 'New item is registered', '1', '2021-06-16 07:56:54', '2021-06-16 07:56:54'),
(13, 'user', 'title', 'New item is registered', '1', '2021-06-17 16:04:57', '2021-06-17 16:04:57'),
(14, 'user', 'title', 'New Category is registered', '1', '2021-06-17 16:11:25', '2021-06-17 16:11:25'),
(15, 'user', 'title', 'New Category is registered', '1', '2021-06-17 16:12:22', '2021-06-17 16:12:22'),
(16, 'user', 'title', 'New Category is registered', '1', '2021-06-21 14:58:36', '2021-06-21 14:58:36'),
(17, 'user', 'title', 'New Category is registered', '1', '2021-06-21 14:59:30', '2021-06-21 14:59:30'),
(18, 'user', 'title', 'New Category is registered', '1', '2021-06-21 15:05:33', '2021-06-21 15:05:33'),
(19, 'clerk', 'title', 'New Category is registered', 'read', '2021-06-21 15:10:42', '2021-06-22 14:10:50'),
(20, 'clerk', 'title', 'New Category is registered', 'read', '2021-06-21 15:49:21', '2021-06-22 14:10:50'),
(21, 'clerk', 'title', 'New Category is registered', 'read', '2021-06-21 15:50:39', '2021-06-22 14:10:50'),
(22, 'clerk', 'title', 'New Category is registered', 'read', '2021-06-21 15:52:48', '2021-06-22 14:10:50'),
(23, 'user', 'title', 'New item is registered', '1', '2021-06-26 02:48:12', '2021-06-26 02:48:12'),
(24, 'clerk', 'item', ' አዲስ እቃ ተመዝግቧል', '1', '2021-06-26 03:02:43', '2021-06-26 03:02:43'),
(25, 'clerk', 'item', ' አዲስ እቃ ተመዝግቧል', '1', '2021-06-26 03:04:29', '2021-06-26 03:04:29'),
(26, 'clerk', 'item', ' አዲስ እቃ ተመዝግቧል', '1', '2021-06-26 03:09:09', '2021-06-26 03:09:09'),
(27, 'clerk', 'item', ' አዲስ እቃ ተመዝግቧል', '1', '2021-06-26 10:10:14', '2021-06-26 10:10:14'),
(28, 'clerk', 'item', ' አዲስ እቃ ተመዝግቧል', '1', '2021-06-26 10:12:14', '2021-06-26 10:12:14'),
(29, 'clerk', 'item', ' አዲስ እቃ ተመዝግቧል', '1', '2021-07-02 08:06:03', '2021-07-02 08:06:03'),
(30, 'clerk', 'item', ' አዲስ እቃ ተመዝግቧል', '1', '2021-07-02 08:57:11', '2021-07-02 08:57:11'),
(31, 'clerk', 'item', ' አዲስ እቃ ተመዝግቧል', '1', '2021-07-02 08:58:02', '2021-07-02 08:58:02'),
(32, 'clerk', 'item', ' አዲስ እቃ ተመዝግቧል', '1', '2021-07-02 08:58:46', '2021-07-02 08:58:46'),
(33, 'clerk', 'item', ' አዲስ እቃ ተመዝግቧል', '1', '2021-07-23 13:18:22', '2021-07-23 13:18:22'),
(34, 'clerk', 'title', 'New Category is registered', 'read', '2021-07-23 13:19:53', '2021-07-23 13:24:04'),
(36, 'clerk', 'title', 'New Category is registered', 'read', '2021-07-24 02:55:40', '2021-07-24 03:14:50'),
(37, 'clerk', 'item', ' አዲስ እቃ ተመዝግቧል', '1', '2021-07-24 03:10:03', '2021-07-24 03:10:03'),
(38, 'clerk', 'title', 'New Category is registered', 'read', '2021-07-25 07:16:07', '2021-07-25 07:34:13'),
(39, 'clerk', 'item', ' አዲስ እቃ ተመዝግቧል', '1', '2021-07-25 07:19:21', '2021-07-25 07:19:21');

-- --------------------------------------------------------

--
-- Table structure for table `password_resets`
--

CREATE TABLE `password_resets` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `password_resets`
--

INSERT INTO `password_resets` (`email`, `token`, `created_at`) VALUES
('ac@gmail.com', '$2y$10$Dci0zGF./8dV5xXWtxFrGeMbbo6usqayQJnL0b7MfLp2W1ozXzQE.', '2021-06-17 17:16:42'),
('abe@gmail.com', '$2y$10$tW0m1Nzl8ljCgtefKvKxaua6QUjlg1Y/DLYu0O5nEok3X5sGUoiwC', '2021-06-19 10:25:20'),
('abirhamyohannes1@gmail.com', '$2y$10$5DTgYbrqGz8wTRlJE0dkj.ief3Ynf8H6/cosHJxjjFSEJXJLk92q6', '2021-06-19 14:07:50');

-- --------------------------------------------------------

--
-- Table structure for table `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tokenable_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `abilities` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `payload` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('AaW8yIXsaLM5M0unCczMQgthqC1ARkCOjkJ6jEWa', 16, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/91.0.4472.164 Safari/537.36', 'YTo3OntzOjY6Il90b2tlbiI7czo0MDoibHd4d0o0VklLWVpPVmlSb0g4S2dIc1RXeUxzRGRhQ1VGSjNUd2Z5RyI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czozOiJ1cmwiO2E6MDp7fXM6OToiX3ByZXZpb3VzIjthOjE6e3M6MzoidXJsIjtzOjU0OiJodHRwOi8vbG9jYWxob3N0L2pldHN0cmVhbS9wdWJsaWMvcmVxdWVzdC9ub3RpZmljYXRpb24iO31zOjUwOiJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aToxNjtzOjE3OiJwYXNzd29yZF9oYXNoX3dlYiI7czo2MDoiJDJ5JDEwJC4uZkpNS0x2d0l6RGN0WU1PUVpBRGVjdURVWnBnci5sUWw1cDlQczFBQ2l2TEs1UHgyeDFTIjtzOjIxOiJwYXNzd29yZF9oYXNoX3NhbmN0dW0iO3M6NjA6IiQyeSQxMCQuLmZKTUtMdndJekRjdFlNT1FaQURlY3VEVVpwZ3IubFFsNXA5UHMxQUNpdkxLNVB4MngxUyI7fQ==', 1627233619),
('By7Bwr1oc6rJaHGdWtsujkzjz4RoHgVuc9eeWKPq', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/91.0.4472.164 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiWlFEQ2U0U2V6Q1hUeXFEdVVqNDRxRzRXck5wZzBNbDJ1bnNOQVhZNyI7czozOiJ1cmwiO2E6MTp7czo4OiJpbnRlbmRlZCI7czo0NDoiaHR0cDovL2xvY2FsaG9zdC9qZXRzdHJlYW0vcHVibGljL2NvdW50L3VzZXIiO31zOjk6Il9wcmV2aW91cyI7YToxOntzOjM6InVybCI7czo0NDoiaHR0cDovL2xvY2FsaG9zdC9qZXRzdHJlYW0vcHVibGljL2NvdW50L3VzZXIiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1627228473),
('ea8Vr59CtRqjTvA2pyWAqmUkf5ALsy03IbcMlPmw', 7, '::1', 'Mozilla/5.0 (Windows NT 10.0; WOW64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/91.0.4472.124 Safari/537.36 OPR/77.0.4054.203 (Edition Campaign 34)', 'YTo3OntzOjY6Il90b2tlbiI7czo0MDoiNE14RllBQm5JdGIxU1M1V3FmUzlJS1B6V0FKcUdWaHdxUk1mekUyTSI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czozOiJ1cmwiO2E6MDp7fXM6OToiX3ByZXZpb3VzIjthOjE6e3M6MzoidXJsIjtzOjQ0OiJodHRwOi8vbG9jYWxob3N0L2pldHN0cmVhbS9wdWJsaWMvY2F0ZWdvcmllcyI7fXM6NTA6ImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjc7czoxNzoicGFzc3dvcmRfaGFzaF93ZWIiO3M6NjA6IiQyeSQxMCQxV1pZZi8uQ2lyN1RONWdDLkpZZ0plYVM3RmVxWk1WM0dzYWlRdlRyS0VXQ0paWmFrWm11LiI7czoyMToicGFzc3dvcmRfaGFzaF9zYW5jdHVtIjtzOjYwOiIkMnkkMTAkMVdaWWYvLkNpcjdUTjVnQy5KWWdKZWFTN0ZlcVpNVjNHc2FpUXZUcktFV0NKWlpha1ptdS4iO30=', 1627226516),
('Xzl3hqxJnZHbDNM1ncMz1KktjIQnTKPQCTo60xcu', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/91.0.4472.164 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoibG53ZkFKV24ySWRlc1VSTEo1c1FCQThHUnVxandIR3NIRUZ1aEI2SyI7czozOiJ1cmwiO2E6MTp7czo4OiJpbnRlbmRlZCI7czo1MDoiaHR0cDovL2xvY2FsaG9zdC9qZXRzdHJlYW0vcHVibGljL2NvdW50L2RlcGFydG1lbnQiO31zOjk6Il9wcmV2aW91cyI7YToxOntzOjM6InVybCI7czo1MDoiaHR0cDovL2xvY2FsaG9zdC9qZXRzdHJlYW0vcHVibGljL2NvdW50L2RlcGFydG1lbnQiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1627228473);

-- --------------------------------------------------------

--
-- Table structure for table `take_requests`
--

CREATE TABLE `take_requests` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `itemtype` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `quantity` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `model` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `brand` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `sender` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `sender_email` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `reciever` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `department` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `head` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `admin` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `reference_no` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `taken` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `take_requests`
--

INSERT INTO `take_requests` (`id`, `itemtype`, `quantity`, `model`, `brand`, `sender`, `sender_email`, `reciever`, `department`, `status`, `head`, `admin`, `reference_no`, `taken`, `created_at`, `updated_at`) VALUES
(96, 'Desktop', '4', 'core', 'DELL', 'abebaw', '', 'admin', 'info', 'read', 'approved', 'approved', '125478596321', 'yes', '2021-06-20 10:05:52', '2021-07-02 14:24:44'),
(99, 'Laptop', '10', 'core', 'DELL', 'user', '', 'head of Chemistry', 'Chemistry', 'read', 'approved', 'approved', '1704171753712266', 'yes', '2021-06-25 12:39:36', '2021-07-02 08:21:27'),
(107, 'Laptop', '3', 'core', 'HP', 'abebaw', 'abw@gmail.com', 'head of info', 'info', 'unread', 'pending', 'pending', 'null', 'no', '2021-07-02 09:30:45', '2021-07-02 09:30:45'),
(108, 'Laptop', '3', 'core', 'HP', 'wendie', 'wo@gmail.com', 'head of Information Technology', 'Information Technology', 'read', 'approved', 'approved', '1704194789064136', 'yes', '2021-07-02 09:34:51', '2021-07-02 14:27:59'),
(109, 'Desktop', '3', 'pavilon Dv 6', 'DELL', 'wendie', 'wo@gmail.com', 'head of Information Technology', 'Information Technology', 'read', 'approved', 'approved', '6565', 'yes', '2021-07-02 14:11:29', '2021-07-02 15:26:35'),
(110, 'Laptop', '45', 'cor i7', 'HP', 'Tebkachw', 'tebk@gmail.com', 'head of Library', 'Library', 'read', 'approved', 'approved', '1704802228107307', 'yes', '2021-07-09 07:08:13', '2021-07-09 07:42:02'),
(112, 'Laptop', '10', 'core', 'DELL', 'Tebkachw', 'tebk@gmail.com', 'head of Library', 'Library', 'read', 'approved', 'approved', '1706190128347667', 'yes', '2021-07-14 04:55:49', '2021-07-25 04:43:47'),
(113, 'Laptop', '15', 'core', 'HP', 'Tebkachw', 'tebk@gmail.com', 'head of Library', 'Library', 'read', 'approved', 'approved', '1703567495715247', 'yes', '2021-07-24 05:26:12', '2021-07-25 05:00:16'),
(114, 'Laptop', '78', 'model-15', 'DELL', 'Tebkachw', 'tebk@gmail.com', 'head of Library', 'Library', 'read', 'approved', 'approved', '1706190128347667', 'yes', '2021-07-24 05:38:59', '2021-07-24 15:02:22'),
(117, 'Laptop', '78', 'corei4', 'DELL', 'taye', 'aaa@gmail.com', 'head of Computer Science', 'Computer Science', 'read', 'approved', 'approved', '1706250110231977', 'yes', '2021-07-25 06:51:06', '2021-07-25 06:55:45'),
(118, 'Laptop', '10', 'corei7', 'DELL', 'taye', 'aaa@gmail.com', 'head of Computer Science', 'Computer Science', 'unread', 'pending', 'pending', 'null', 'no', '2021-07-25 07:39:22', '2021-07-25 07:39:22'),
(119, 'Laptop', '10', 'core99', 'DELL', 'taye', 'aaa@gmail.com', 'head of Computer Science', 'Computer Science', 'read', 'approved', 'approved', '1706254320290478', 'yes', '2021-07-25 07:42:41', '2021-07-25 08:02:30'),
(120, '1', '1', 't-22', 'dell', 'nagese', 'neg@gmail.com', 'head of Library', 'Library', 'read', 'approved', 'approved', '1706257033691869', 'yes', '2021-07-25 08:37:30', '2021-07-25 08:46:06'),
(121, 'Desktop', '1', 'tbl', 'HP', 'osman', 'aber@gmail.com', 'head of Library', 'Library', 'unread', 'pending', 'pending', 'null', 'no', '2021-07-25 08:56:36', '2021-07-25 08:56:36');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `lastname` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phonenumber` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `department` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `two_factor_secret` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `two_factor_recovery_codes` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `current_team_id` bigint(20) UNSIGNED DEFAULT NULL,
  `profile_photo_path` varchar(2048) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `lastname`, `phonenumber`, `email`, `role`, `department`, `status`, `email_verified_at`, `password`, `two_factor_secret`, `two_factor_recovery_codes`, `remember_token`, `current_team_id`, `profile_photo_path`, `created_at`, `updated_at`) VALUES
(7, 'clerk', 'kok', '0924742021', 'clerk@gmail.com', 'clerk', 'Biology', 'active', NULL, '$2y$10$1WZYf/.Cir7TN5gC.JYgJeaS7FeqZMV3GsaiQvTrKEWCJZZakZmu.', NULL, NULL, NULL, NULL, 'profile/1706144824759601.png', '2021-06-21 14:00:09', '2021-07-24 13:11:01'),
(9, 'user', 'user', '778', 'user@gmail.com', 'staff', 'Chemistry', 'active', NULL, '$2y$10$DUiZ.CzKkdPYwyDLWYqHduGQRgeb3qWN47sZdAmG64dZVT0Z8xoVa', NULL, NULL, NULL, NULL, 'profile/1703646198801057.png', '2021-06-21 14:07:56', '2021-07-24 13:32:09'),
(10, 'keeper', 'keeper', '0965454511', 'keeper@gmail.com', 'keeper', 'Chemistry', 'active', NULL, '$2y$10$68fJpP6kAYAeKbyTwcnpA.MpsQF4RLll2AWHR9mOsNpawYIOPzHWq', NULL, NULL, NULL, NULL, 'profile/1703574351640295.png', '2021-06-21 14:09:00', '2021-07-23 12:34:33'),
(16, 'admin', 'admin', '924742033', 'abe@gmail.com', 'admin', 'chem', 'active', NULL, '$2y$10$..fJMKLvwIzDctYMOQZADecuDUZpgr.lQl5p9Ps1ACivLK5Px2x1S', NULL, NULL, NULL, NULL, 'profile/1704287975831143.jpg', '2021-06-25 09:41:52', '2021-07-03 15:07:50'),
(21, 'sisay', 'wale', '0923569888', 'sis@gmail.com', 'head', 'Information Technology', 'active', NULL, '$2y$10$gMJ/RfauUbCtrKMAqKMGo.9ySKwpcscKsCa/mxCcmmfdI/iAPdAWG', NULL, NULL, NULL, NULL, NULL, '2021-06-27 14:21:59', '2021-06-27 14:21:59'),
(22, 'abebaw', 'melesse', '0214548712', 'hj@gmail.com', 'head', 'Biology', 'active', NULL, '$2y$10$aY.HRhyaJMtpNqfJUpVm5uw.GgSBTxqInMrUOWkk9KNsRxxF5L5GG', NULL, NULL, NULL, NULL, NULL, '2021-06-27 14:31:25', '2021-06-27 14:31:25'),
(25, 'wendie', 'abebe', '0923568978', 'wo@gmail.com', 'staff', 'Technology', 'active', NULL, '$2y$10$03s3104.LRZcaKDyuCXe6uvpcKTp.pp9NL0dcdQVVnKp.yN86s1q6', NULL, NULL, NULL, NULL, NULL, '2021-07-02 09:34:12', '2021-07-02 09:34:12'),
(28, 'Tebkachw', 'Tsega', '0941223355', 'tebk@gmail.com', 'staff', 'Library', 'active', NULL, '$2y$10$f31OcDL65eisfhZbW/wLpuWgqakiZs8Ch4VBnwpI6uM2r4Ax1KXIS', NULL, NULL, NULL, NULL, 'profile/1706153668178044.png', '2021-07-09 07:00:03', '2021-07-25 12:12:02'),
(31, 'Abebe', 'Alemu', '0202202027', 'rrr@gmail.com', 'head', 'Cafeteria', 'active', NULL, '$2y$10$UN0c2h75Z60Ti1rhCZvrde4ISy8V4.LTXf2Ntyxjp31Bj.4qDzJxu', NULL, NULL, NULL, NULL, NULL, '2021-07-24 05:07:54', '2021-07-24 05:07:54'),
(32, 'Abraham', 'Me', '0924742011', 'me@gmail.com', 'head', 'Computer Science', 'active', NULL, '$2y$10$HDZETKSg6lpts/mzhAKKPu1wNsSCGnvVeXuMvNftrARh4/5Uugdpy', NULL, NULL, NULL, NULL, NULL, '2021-07-24 05:14:32', '2021-07-24 05:14:32'),
(35, 'Abebe', 'Alemu', '0987542100', 'dd@gmail.com', 'head', 'Computer Science', 'active', NULL, '$2y$10$D.81DtCNYLQJc40f5bDG.OQKP7A8l1HX3QgTSNmSUxO46RsnVzYXa', NULL, NULL, NULL, NULL, 'profile/1706249699451720.png', '2021-07-24 13:29:39', '2021-07-25 06:48:35'),
(36, 'abebe', 'Belete', '0987451222', 'lib@gmail.com', 'head', 'Library', 'active', NULL, '$2y$10$RIQUEFxIJ5I4Xt18A5mEwO1Uaaz20EiymHtVee1HBf88oWEiyvMGW', NULL, NULL, NULL, NULL, 'profile/1706189022325054.png', '2021-07-24 14:41:36', '2021-07-25 12:03:15'),
(43, 'www', 'www', '0967553275', 'rr@gmail.com', 'staff', 'Library', 'active', NULL, '$2y$10$KXtN1FIhlISmG4LD0XUANu30wRwXVJ4lYuWvnK2o8QwnHR52JldYG', NULL, NULL, NULL, NULL, NULL, '2021-07-25 05:24:06', '2021-07-25 12:08:51'),
(46, 'taye', 'bogale', '0924742055', 'aaa@gmail.com', 'staff', 'Computer Science', 'active', NULL, '$2y$10$mE7upZ7kRPZU02VvBs3onetR9gc9EtZl62OXFNIAkatFCV.dcM4oG', NULL, NULL, NULL, NULL, NULL, '2021-07-25 06:47:46', '2021-07-25 06:47:46'),
(48, 'osman', 'ugg', '0202202009', 'aber@gmail.com', 'staff', 'Library', 'active', NULL, '$2y$10$6ZDzjYbwqCRWZW.90MNcGeijGTvm8bvPLTSIWAYty1FozU8tZdO8q', NULL, NULL, NULL, NULL, NULL, '2021-07-25 07:09:36', '2021-07-25 12:08:55'),
(49, 'nagese', 'nagese', '0924742067', 'neg@gmail.com', 'staff', 'Library', 'active', NULL, '$2y$10$/jXcLIADi2uLuJNYj9TAJ.3udI.blarulfzmtwNtmT0Kt0jDEW72m', NULL, NULL, NULL, NULL, NULL, '2021-07-25 08:36:09', '2021-07-25 12:08:57'),
(51, 'nureasan', 'esamal', '0929374445', 'nursan@gmail.com', 'head', 'vet', 'active', NULL, '$2y$10$lgl7dYbw8dgtzc2ZOodB7OM3EXHK6crCI3NSoySCdFxTGEa7i797y', NULL, NULL, NULL, NULL, NULL, '2021-07-25 13:04:04', '2021-07-25 13:04:04');

-- --------------------------------------------------------

--
-- Table structure for table `warehouses`
--

CREATE TABLE `warehouses` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `warehousecode` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `warehousename` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `location` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_by` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `warehouses`
--

INSERT INTO `warehouses` (`id`, `warehousecode`, `warehousename`, `location`, `description`, `created_by`, `status`, `created_at`, `updated_at`) VALUES
(1, 'code1', 'Warehouse one', 'Tewodrose Cumpass', 'This warehouse is a collection of related objects to store at the same place', 'Abraham', 'active', '2021-06-16 06:53:01', '2021-07-02 09:26:54');

-- --------------------------------------------------------

--
-- Table structure for table `withdraws`
--

CREATE TABLE `withdraws` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `itemcode` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `itemname` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `quantity` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `model` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `brand` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `unit_price` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `withdraw_user` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `withdraw_department` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `reference_no` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `withdraws`
--

INSERT INTO `withdraws` (`id`, `itemcode`, `itemname`, `quantity`, `model`, `brand`, `unit_price`, `withdraw_user`, `withdraw_department`, `reference_no`, `status`, `created_at`, `updated_at`) VALUES
(1, 'gg', 'jordan', '7', 'gordan', 'gordan', '88', 'abebe', 'cs', '', 'checked', '2021-06-20 17:02:48', '2021-07-02 08:29:53'),
(2, 'gg', 'jordan', '7', 'gordan', 'gordan', '88', 'abebe', 'cs', '', 'unchecked', '2021-06-20 17:06:22', '2021-06-20 17:06:22'),
(3, 'coderj', 'laptop', '14', 'hp', 'hp', '20000', 'abebe', 'kjj', '', 'unchecked', '2021-06-21 13:34:52', '2021-06-21 13:34:52'),
(4, 'bip', 'jordan', '7', 'gordan', 'gordan', '88', 'abebe', 'cs', '', 'unchecked', '2021-06-21 17:31:34', '2021-06-21 17:31:34'),
(21, 'coderj', 'laptop', '10', 'hp', 'hp', '20000', 'admin', 'cs', '', 'checked', '2021-06-25 15:13:35', '2021-07-02 08:29:46'),
(22, 'desk12', 'Desktop', '7', 'DELL', 'DELL', '10000', 'admin', 'chemistry', '1703564106098834', 'checked', '2021-06-25 15:22:14', '2021-07-02 08:29:43'),
(23, 'desk12', 'Desktop', '7', 'DELL', 'DELL', '10000', 'admin', 'chemistry', '1703564193547436', 'checked', '2021-06-25 15:23:37', '2021-06-25 17:31:30'),
(24, 'codi', 'Soft', '45', 'softy', 'softy', '15', 'admin', 'chemistry', '1703567495715247', 'checked', '2021-06-25 16:16:06', '2021-06-25 17:31:21'),
(25, 'code-w', 'Mask', '10', 'hawassa', 'hawassa', '10', 'admin', 'Chemistry', '1704171753712266', 'checked', '2021-07-02 08:20:32', '2021-07-02 08:22:42'),
(26, 'codes1', 'Dsktop', '3', 'DELL', 'DELL', '10000', 'admin', 'Information technology', '1704194789064136', 'checked', '2021-07-02 14:26:40', '2021-07-02 14:31:18'),
(27, 'colo12', 'Laptop', '2', 'HP', 'HP', '15000', 'admin', 'it', '1704371216270711', 'checked', '2021-07-04 13:10:54', '2021-07-09 07:28:21'),
(28, 'colo12', 'Laptop', '3', 'HP', 'HP', '15000', 'admin', 'Library', '1704802228107307', 'checked', '2021-07-09 07:21:39', '2021-07-09 07:24:35'),
(29, 'colo12', 'Laptop', '2', 'HP', 'HP', '15000', 'admin', 'Library', '1706090093535204', 'checked', '2021-07-23 12:31:43', '2021-07-23 15:35:23'),
(30, 'colo12', 'Laptop', '4', 'HP', 'HP', '15000', 'admin', 'Library', '1706190128347667', 'checked', '2021-07-24 15:01:44', '2021-07-25 08:08:07'),
(31, 'colo12', 'Laptop', '2', 'HP', 'HP', '15000', 'admin', 'Computer Science', '1706250110231977', 'checked', '2021-07-25 06:55:07', '2021-07-25 07:00:05'),
(32, 'colo12', 'Laptop', '3', 'HP', 'HP', '15000', 'admin', 'computer', '1706254177633650', 'unchecked', '2021-07-25 07:59:46', '2021-07-25 07:59:46'),
(33, 'colo12', 'Laptop', '1', 'HP', 'HP', '15000', 'admin', 'computer', '1706254320290478', 'unchecked', '2021-07-25 08:02:02', '2021-07-25 08:02:02'),
(34, 'colo12', 'Laptop', '1', 'HP', 'HP', '15000', 'admin', 'lab', '1706256989167431', 'unchecked', '2021-07-25 08:44:27', '2021-07-25 08:44:27'),
(35, 'colo12', 'Laptop', '1', 'HP', 'HP', '15000', 'admin', 'agree', '1706257033691869', 'checked', '2021-07-25 08:45:10', '2021-07-25 08:58:20');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `departments`
--
ALTER TABLE `departments`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `items`
--
ALTER TABLE `items`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_resets`
--
ALTER TABLE `password_resets`
  ADD KEY `password_resets_email_index` (`email`);

--
-- Indexes for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `take_requests`
--
ALTER TABLE `take_requests`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_phonenumber_unique` (`phonenumber`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- Indexes for table `warehouses`
--
ALTER TABLE `warehouses`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `withdraws`
--
ALTER TABLE `withdraws`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `departments`
--
ALTER TABLE `departments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=40;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `items`
--
ALTER TABLE `items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=40;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `take_requests`
--
ALTER TABLE `take_requests`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=122;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=52;

--
-- AUTO_INCREMENT for table `warehouses`
--
ALTER TABLE `warehouses`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `withdraws`
--
ALTER TABLE `withdraws`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=36;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
