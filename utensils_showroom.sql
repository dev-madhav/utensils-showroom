-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 27, 2026 at 01:04 PM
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
-- Database: `utensils_showroom`
--

-- --------------------------------------------------------

--
-- Table structure for table `audit_logs`
--

CREATE TABLE `audit_logs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `action` varchar(255) NOT NULL,
  `model_type` varchar(255) DEFAULT NULL,
  `model_id` bigint(20) UNSIGNED DEFAULT NULL,
  `old_values` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`old_values`)),
  `new_values` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`new_values`)),
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `audit_logs`
--

INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `model_type`, `model_id`, `old_values`, `new_values`, `ip_address`, `user_agent`, `created_at`) VALUES
(1, 1, 'auth.login', NULL, NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-18 01:55:19'),
(2, 1, 'product.created', 'App\\Models\\Product', 2, NULL, '{\"name\":\"Prestige pressure cooker 5L\",\"category_id\":\"2\",\"brand_id\":\"3\",\"sku\":\"UTN-000001\",\"barcode\":null,\"cost_price\":\"1000.00\",\"selling_price\":\"1325.00\",\"mrp\":\"1500.00\",\"gst_percent\":\"18.00\",\"hsn_code\":\"1111\",\"unit\":\"pcs\",\"min_stock_alert\":\"10\",\"description\":\"steel cooker\",\"status\":\"active\",\"is_featured\":true,\"image\":\"products\\/2TwanfsVkhTQMABo7VEEvV1flwCGnOVQrbq5p8aq.jpg\",\"slug\":\"prestige-pressure-cooker-5l-aZ7i\",\"stock_quantity\":\"50\",\"updated_at\":\"2026-03-18T09:28:54.000000Z\",\"created_at\":\"2026-03-18T09:28:54.000000Z\",\"id\":2}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-18 03:58:54'),
(3, 1, 'product.updated', 'App\\Models\\Product', 2, '{\"id\":2,\"category_id\":2,\"brand_id\":3,\"name\":\"Prestige pressure cooker 5L\",\"slug\":\"prestige-pressure-cooker-5l-aZ7i\",\"sku\":\"UTN-000001\",\"barcode\":null,\"description\":\"steel cooker\",\"cost_price\":\"1000.00\",\"selling_price\":\"1325.00\",\"mrp\":\"1500.00\",\"gst_percent\":\"18.00\",\"hsn_code\":\"1111\",\"stock_quantity\":50,\"min_stock_alert\":10,\"unit\":\"pcs\",\"image\":\"products\\/2TwanfsVkhTQMABo7VEEvV1flwCGnOVQrbq5p8aq.jpg\",\"gallery\":null,\"status\":\"active\",\"is_featured\":true,\"created_at\":\"2026-03-18T09:28:54.000000Z\",\"updated_at\":\"2026-03-18T09:28:54.000000Z\",\"deleted_at\":null}', '{\"id\":2,\"category_id\":2,\"brand_id\":3,\"name\":\"Prestige pressure cooker 5L\",\"slug\":\"prestige-pressure-cooker-5l-aZ7i\",\"sku\":\"UTN-000001\",\"barcode\":null,\"description\":\"steel cooker\",\"cost_price\":\"1000.00\",\"selling_price\":\"1325.00\",\"mrp\":\"1500.00\",\"gst_percent\":\"18.00\",\"hsn_code\":\"1111\",\"stock_quantity\":50,\"min_stock_alert\":10,\"unit\":\"pcs\",\"image\":\"products\\/9AJfC5vQVfWEfyy7L6kTg6YQAqSuVK38TWPfIBJQ.jpg\",\"gallery\":null,\"status\":\"active\",\"is_featured\":true,\"created_at\":\"2026-03-18T09:28:54.000000Z\",\"updated_at\":\"2026-03-18T09:29:12.000000Z\",\"deleted_at\":null}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-18 03:59:12'),
(4, 1, 'category.updated', 'App\\Models\\Category', 1, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-18 04:52:30'),
(5, 1, 'category.updated', 'App\\Models\\Category', 1, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-18 04:52:37'),
(6, 1, 'brand.updated', 'App\\Models\\Brand', 3, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-18 04:56:05'),
(7, 1, 'brand.updated', 'App\\Models\\Brand', 3, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-18 04:56:11'),
(8, 1, 'supplier.created', 'App\\Models\\Supplier', 1, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-18 05:01:59'),
(9, 1, 'purchase.created', 'App\\Models\\Purchase', 3, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-18 05:20:31'),
(10, 1, 'purchase.created', 'App\\Models\\Purchase', 4, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-18 05:21:16'),
(11, 1, 'customer.created', 'App\\Models\\Customer', 1, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-18 05:33:16'),
(12, 1, 'auth.logout', NULL, NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-18 06:21:50'),
(13, 2, 'auth.login', NULL, NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-18 06:22:06'),
(14, 2, 'sale.created', 'App\\Models\\Sale', 8, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-18 06:43:23'),
(15, 2, 'sale.created', 'App\\Models\\Sale', 9, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-18 06:44:05'),
(16, 2, 'sale.created', 'App\\Models\\Sale', 10, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-18 06:45:54'),
(17, 2, 'sale.created', 'App\\Models\\Sale', 11, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-18 06:48:02'),
(18, 2, 'product.updated', 'App\\Models\\Product', 2, '{\"id\":2,\"category_id\":2,\"brand_id\":3,\"name\":\"Prestige pressure cooker 5L\",\"slug\":\"prestige-pressure-cooker-5l-aZ7i\",\"sku\":\"UTN-000001\",\"barcode\":null,\"description\":\"steel cooker\",\"cost_price\":\"1000.00\",\"selling_price\":\"1325.00\",\"mrp\":\"1500.00\",\"gst_percent\":\"18.00\",\"hsn_code\":\"1111\",\"stock_quantity\":41,\"min_stock_alert\":10,\"unit\":\"pcs\",\"image\":\"products\\/9AJfC5vQVfWEfyy7L6kTg6YQAqSuVK38TWPfIBJQ.jpg\",\"gallery\":null,\"status\":\"active\",\"is_featured\":true,\"created_at\":\"2026-03-18T09:28:54.000000Z\",\"updated_at\":\"2026-03-18T12:18:02.000000Z\",\"deleted_at\":null}', '{\"id\":2,\"category_id\":2,\"brand_id\":3,\"name\":\"Prestige pressure cooker 5L\",\"slug\":\"prestige-pressure-cooker-5l-aZ7i\",\"sku\":\"UTN-000001\",\"barcode\":null,\"description\":\"steel cooker\",\"cost_price\":\"1000.00\",\"selling_price\":\"1325.00\",\"mrp\":\"1500.00\",\"gst_percent\":\"18.00\",\"hsn_code\":\"1111\",\"stock_quantity\":41,\"min_stock_alert\":42,\"unit\":\"pcs\",\"image\":\"products\\/9AJfC5vQVfWEfyy7L6kTg6YQAqSuVK38TWPfIBJQ.jpg\",\"gallery\":null,\"status\":\"active\",\"is_featured\":true,\"created_at\":\"2026-03-18T09:28:54.000000Z\",\"updated_at\":\"2026-03-18T12:42:57.000000Z\",\"deleted_at\":null}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-18 07:12:57'),
(19, 2, 'auth.logout', NULL, NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-18 07:13:46'),
(20, 1, 'auth.login', NULL, NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-18 07:14:20'),
(21, 1, 'auth.login', NULL, NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-19 07:26:11'),
(22, 2, 'auth.login', NULL, NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', '2026-03-27 06:06:16');

-- --------------------------------------------------------

--
-- Table structure for table `brands`
--

CREATE TABLE `brands` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `logo` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `brands`
--

INSERT INTO `brands` (`id`, `name`, `slug`, `logo`, `description`, `status`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'Prestige', 'prestige', NULL, NULL, 'active', '2026-03-18 01:54:33', '2026-03-18 01:54:33', NULL),
(2, 'Hawkins', 'hawkins', NULL, NULL, 'active', '2026-03-18 01:54:33', '2026-03-18 01:54:33', NULL),
(3, 'Pigeon', 'pigeon', NULL, NULL, 'active', '2026-03-18 01:54:34', '2026-03-18 04:56:11', NULL),
(4, 'Vinod', 'vinod', NULL, NULL, 'active', '2026-03-18 01:54:34', '2026-03-18 01:54:34', NULL),
(5, 'Meyer', 'meyer', NULL, NULL, 'active', '2026-03-18 01:54:34', '2026-03-18 01:54:34', NULL),
(6, 'Stahl', 'stahl', NULL, NULL, 'active', '2026-03-18 01:54:34', '2026-03-18 01:54:34', NULL),
(7, 'TTK', 'ttk', NULL, NULL, 'active', '2026-03-18 01:54:34', '2026-03-18 01:54:34', NULL),
(8, 'Borosil', 'borosil', NULL, NULL, 'active', '2026-03-18 01:54:34', '2026-03-18 01:54:34', NULL),
(9, 'Milton', 'milton', NULL, NULL, 'active', '2026-03-18 01:54:34', '2026-03-18 01:54:34', NULL),
(10, 'Cello', 'cello', NULL, NULL, 'active', '2026-03-18 01:54:34', '2026-03-18 01:54:34', NULL),
(11, 'Sumeet', 'sumeet', NULL, NULL, 'active', '2026-03-18 01:54:34', '2026-03-18 01:54:34', NULL),
(12, 'Futura', 'futura', NULL, NULL, 'active', '2026-03-18 01:54:34', '2026-03-18 01:54:34', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `parent_id` bigint(20) UNSIGNED DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `parent_id`, `name`, `slug`, `description`, `image`, `status`, `sort_order`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, NULL, 'Steel Utensils', 'steel-utensils', NULL, NULL, 'active', 1, '2026-03-18 01:54:33', '2026-03-18 04:52:37', NULL),
(2, NULL, 'Cookware', 'cookware', NULL, NULL, 'active', 2, '2026-03-18 01:54:33', '2026-03-18 01:54:33', NULL),
(3, NULL, 'Kitchen Sets', 'kitchen-sets', NULL, NULL, 'active', 3, '2026-03-18 01:54:33', '2026-03-18 01:54:33', NULL),
(4, NULL, 'Non-stick', 'non-stick', NULL, NULL, 'active', 4, '2026-03-18 01:54:33', '2026-03-18 01:54:33', NULL),
(5, NULL, 'Pressure Cookers', 'pressure-cookers', NULL, NULL, 'active', 5, '2026-03-18 01:54:33', '2026-03-18 01:54:33', NULL),
(6, NULL, 'Serving Bowls', 'serving-bowls', NULL, NULL, 'active', 6, '2026-03-18 01:54:33', '2026-03-18 01:54:33', NULL),
(7, NULL, 'Storage & Containers', 'storage', NULL, NULL, 'active', 7, '2026-03-18 01:54:33', '2026-03-18 01:54:33', NULL),
(8, NULL, 'Bakeware', 'bakeware', NULL, NULL, 'active', 8, '2026-03-18 01:54:33', '2026-03-18 01:54:33', NULL),
(9, NULL, 'Casseroles', 'casseroles', NULL, NULL, 'active', 9, '2026-03-18 01:54:33', '2026-03-18 01:54:33', NULL),
(10, NULL, 'Dinner Sets', 'dinner-sets', NULL, NULL, 'active', 10, '2026-03-18 01:54:33', '2026-03-18 01:54:33', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `customers`
--

CREATE TABLE `customers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) DEFAULT NULL,
  `phone` varchar(255) NOT NULL,
  `alternate_phone` varchar(255) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `city` varchar(100) DEFAULT NULL,
  `state` varchar(100) DEFAULT NULL,
  `pincode` varchar(10) DEFAULT NULL,
  `gst_number` varchar(20) DEFAULT NULL,
  `pan_number` varchar(20) DEFAULT NULL,
  `dob` date DEFAULT NULL,
  `customer_type` enum('retail','wholesale','vip') NOT NULL DEFAULT 'retail',
  `loyalty_points` decimal(10,2) NOT NULL DEFAULT 0.00,
  `credit_limit` decimal(12,2) NOT NULL DEFAULT 0.00,
  `outstanding_balance` decimal(12,2) NOT NULL DEFAULT 0.00,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `notes` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `customers`
--

INSERT INTO `customers` (`id`, `name`, `email`, `phone`, `alternate_phone`, `address`, `city`, `state`, `pincode`, `gst_number`, `pan_number`, `dob`, `customer_type`, `loyalty_points`, `credit_limit`, `outstanding_balance`, `status`, `notes`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'customer1', 'tesr@test.com', '9999999999', '8888888888', 'add one\r\nadd two', 'Alonj', 'Gujarat', '996653', NULL, NULL, NULL, 'retail', 0.00, 10000.00, 0.00, 'active', '55555', '2026-03-18 05:33:16', '2026-03-18 05:33:16', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `expenses`
--

CREATE TABLE `expenses` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `created_by` bigint(20) UNSIGNED NOT NULL,
  `category` varchar(255) NOT NULL,
  `title` varchar(255) NOT NULL,
  `amount` decimal(12,2) NOT NULL,
  `expense_date` date NOT NULL,
  `payment_method` enum('cash','bank','upi') NOT NULL DEFAULT 'cash',
  `receipt` varchar(255) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '2024_01_01_000001_create_roles_table', 1),
(2, '2024_01_01_000002_create_users_table', 1),
(3, '2024_01_01_000003_create_audit_logs_table', 1),
(4, '2024_01_01_000004_create_categories_table', 1),
(5, '2024_01_01_000005_create_brands_table', 1),
(6, '2024_01_01_000006_create_products_table', 1),
(7, '2024_01_01_000007_create_suppliers_table', 1),
(8, '2024_01_01_000008_create_customers_table', 1),
(9, '2024_01_01_000009_create_purchases_table', 1),
(10, '2024_01_01_000010_create_purchase_items_table', 1),
(11, '2024_01_01_000011_create_sales_table', 1),
(12, '2024_01_01_000012_create_sale_items_table', 1),
(13, '2024_01_01_000013_create_stock_movements_table', 1),
(14, '2024_01_01_000014_create_expenses_table', 1),
(15, '2024_01_01_000015_create_settings_table', 1),
(16, '2026_03_18_071311_create_personal_access_tokens_table', 1),
(17, '2026_03_18_072355_create_cache_table', 1);

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) NOT NULL,
  `tokenable_id` bigint(20) UNSIGNED NOT NULL,
  `name` text NOT NULL,
  `token` varchar(64) NOT NULL,
  `abilities` text DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `category_id` bigint(20) UNSIGNED NOT NULL,
  `brand_id` bigint(20) UNSIGNED DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `sku` varchar(255) NOT NULL,
  `barcode` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `cost_price` decimal(12,2) NOT NULL DEFAULT 0.00,
  `selling_price` decimal(12,2) NOT NULL DEFAULT 0.00,
  `mrp` decimal(12,2) NOT NULL DEFAULT 0.00,
  `gst_percent` decimal(5,2) NOT NULL DEFAULT 0.00,
  `hsn_code` varchar(20) DEFAULT NULL,
  `stock_quantity` int(11) NOT NULL DEFAULT 0,
  `min_stock_alert` int(11) NOT NULL DEFAULT 10,
  `unit` varchar(20) NOT NULL DEFAULT 'pcs',
  `image` varchar(255) DEFAULT NULL,
  `gallery` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`gallery`)),
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `is_featured` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `category_id`, `brand_id`, `name`, `slug`, `sku`, `barcode`, `description`, `cost_price`, `selling_price`, `mrp`, `gst_percent`, `hsn_code`, `stock_quantity`, `min_stock_alert`, `unit`, `image`, `gallery`, `status`, `is_featured`, `created_at`, `updated_at`, `deleted_at`) VALUES
(2, 2, 3, 'Prestige pressure cooker 5L', 'prestige-pressure-cooker-5l-aZ7i', 'UTN-000001', NULL, 'steel cooker', 1000.00, 1325.00, 1500.00, 18.00, '1111', 41, 42, 'pcs', 'products/9AJfC5vQVfWEfyy7L6kTg6YQAqSuVK38TWPfIBJQ.jpg', NULL, 'active', 1, '2026-03-18 03:58:54', '2026-03-18 07:12:57', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `purchases`
--

CREATE TABLE `purchases` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `invoice_number` varchar(255) NOT NULL,
  `supplier_id` bigint(20) UNSIGNED NOT NULL,
  `created_by` bigint(20) UNSIGNED NOT NULL,
  `purchase_date` date NOT NULL,
  `due_date` date DEFAULT NULL,
  `subtotal` decimal(12,2) NOT NULL DEFAULT 0.00,
  `total_gst` decimal(12,2) NOT NULL DEFAULT 0.00,
  `total_discount` decimal(12,2) NOT NULL DEFAULT 0.00,
  `shipping_cost` decimal(12,2) NOT NULL DEFAULT 0.00,
  `grand_total` decimal(12,2) NOT NULL DEFAULT 0.00,
  `paid_amount` decimal(12,2) NOT NULL DEFAULT 0.00,
  `due_amount` decimal(12,2) NOT NULL DEFAULT 0.00,
  `payment_status` enum('unpaid','partial','paid') NOT NULL DEFAULT 'unpaid',
  `payment_method` enum('cash','bank','cheque','upi','credit') NOT NULL DEFAULT 'cash',
  `status` enum('pending','received','partial','cancelled') NOT NULL DEFAULT 'pending',
  `notes` text DEFAULT NULL,
  `reference_number` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `purchases`
--

INSERT INTO `purchases` (`id`, `invoice_number`, `supplier_id`, `created_by`, `purchase_date`, `due_date`, `subtotal`, `total_gst`, `total_discount`, `shipping_cost`, `grand_total`, `paid_amount`, `due_amount`, `payment_status`, `payment_method`, `status`, `notes`, `reference_number`, `created_at`, `updated_at`, `deleted_at`) VALUES
(3, 'PUR-2026-00001', 1, 1, '2026-03-18', '2026-03-18', 1300.00, 210.60, 130.00, 0.00, 1380.60, 1500.00, 0.00, 'paid', 'cash', 'received', NULL, '42344', '2026-03-18 05:20:31', '2026-03-18 05:20:31', NULL),
(4, 'PUR-2026-00004', 1, 1, '2026-03-18', '2026-03-18', 1300.00, 210.60, 130.00, 0.00, 1380.60, 1300.00, 80.60, 'partial', 'cash', 'received', NULL, '42344e', '2026-03-18 05:21:16', '2026-03-18 05:21:16', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `purchase_items`
--

CREATE TABLE `purchase_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `purchase_id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `quantity` decimal(10,3) NOT NULL,
  `unit` varchar(20) NOT NULL DEFAULT 'pcs',
  `purchase_price` decimal(12,2) NOT NULL,
  `gst_percent` decimal(5,2) NOT NULL DEFAULT 0.00,
  `gst_amount` decimal(12,2) NOT NULL DEFAULT 0.00,
  `discount_percent` decimal(5,2) NOT NULL DEFAULT 0.00,
  `discount_amount` decimal(12,2) NOT NULL DEFAULT 0.00,
  `subtotal` decimal(12,2) NOT NULL,
  `total` decimal(12,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `purchase_items`
--

INSERT INTO `purchase_items` (`id`, `purchase_id`, `product_id`, `quantity`, `unit`, `purchase_price`, `gst_percent`, `gst_amount`, `discount_percent`, `discount_amount`, `subtotal`, `total`, `created_at`, `updated_at`) VALUES
(3, 3, 2, 1.000, 'pcs', 1300.00, 18.00, 210.60, 10.00, 130.00, 1300.00, 1380.60, '2026-03-18 05:20:31', '2026-03-18 05:20:31'),
(4, 4, 2, 1.000, 'pcs', 1300.00, 18.00, 210.60, 10.00, 130.00, 1300.00, 1380.60, '2026-03-18 05:21:16', '2026-03-18 05:21:16');

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

CREATE TABLE `roles` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `permissions` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`permissions`)),
  `description` text DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `roles`
--

INSERT INTO `roles` (`id`, `name`, `slug`, `permissions`, `description`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Administrator', 'admin', '[\"*\"]', 'Full system access — all modules and settings', 1, '2026-03-18 01:54:33', '2026-03-18 01:54:33'),
(2, 'Manager', 'manager', '[\"dashboard.view\",\"products.*\",\"categories.*\",\"brands.*\",\"suppliers.*\",\"customers.*\",\"purchases.*\",\"sales.*\",\"inventory.*\",\"reports.*\"]', 'Access to products, sales, purchases, reports', 1, '2026-03-18 01:54:33', '2026-03-18 01:54:33'),
(3, 'Cashier', 'cashier', '[\"dashboard.view\",\"sales.pos\",\"sales.create\",\"sales.view\",\"customers.view\",\"customers.create\",\"products.view\"]', 'POS billing and basic customer management', 1, '2026-03-18 01:54:33', '2026-03-18 01:54:33'),
(4, 'Staff', 'staff', '[\"products.view\",\"inventory.view\"]', 'View-only access for products and inventory', 1, '2026-03-18 01:54:33', '2026-03-18 01:54:33');

-- --------------------------------------------------------

--
-- Table structure for table `sales`
--

CREATE TABLE `sales` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `invoice_number` varchar(255) NOT NULL,
  `customer_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_by` bigint(20) UNSIGNED NOT NULL,
  `sale_date` datetime NOT NULL,
  `subtotal` decimal(12,2) NOT NULL DEFAULT 0.00,
  `total_gst` decimal(12,2) NOT NULL DEFAULT 0.00,
  `cgst` decimal(12,2) NOT NULL DEFAULT 0.00,
  `sgst` decimal(12,2) NOT NULL DEFAULT 0.00,
  `igst` decimal(12,2) NOT NULL DEFAULT 0.00,
  `total_discount` decimal(12,2) NOT NULL DEFAULT 0.00,
  `round_off` decimal(8,2) NOT NULL DEFAULT 0.00,
  `grand_total` decimal(12,2) NOT NULL DEFAULT 0.00,
  `paid_amount` decimal(12,2) NOT NULL DEFAULT 0.00,
  `change_amount` decimal(12,2) NOT NULL DEFAULT 0.00,
  `due_amount` decimal(12,2) NOT NULL DEFAULT 0.00,
  `payment_status` enum('unpaid','partial','paid') NOT NULL DEFAULT 'paid',
  `payment_method` enum('cash','card','upi','bank','credit','mixed') NOT NULL DEFAULT 'cash',
  `is_gst_invoice` tinyint(1) NOT NULL DEFAULT 1,
  `is_interstate` tinyint(1) NOT NULL DEFAULT 0,
  `sale_type` enum('retail','wholesale') NOT NULL DEFAULT 'retail',
  `status` enum('completed','returned','partial_return','cancelled') NOT NULL DEFAULT 'completed',
  `notes` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sales`
--

INSERT INTO `sales` (`id`, `invoice_number`, `customer_id`, `created_by`, `sale_date`, `subtotal`, `total_gst`, `cgst`, `sgst`, `igst`, `total_discount`, `round_off`, `grand_total`, `paid_amount`, `change_amount`, `due_amount`, `payment_status`, `payment_method`, `is_gst_invoice`, `is_interstate`, `sale_type`, `status`, `notes`, `created_at`, `updated_at`, `deleted_at`) VALUES
(8, 'INV-2026-00001', NULL, 2, '2026-03-18 12:13:23', 2650.00, 477.00, 238.50, 238.50, 0.00, 0.00, 0.00, 3127.00, 3127.00, 0.00, 0.00, 'paid', 'cash', 1, 0, 'retail', 'completed', NULL, '2026-03-18 06:43:23', '2026-03-18 06:43:23', NULL),
(9, 'INV-2026-00009', NULL, 2, '2026-03-18 12:14:05', 9275.00, 1669.50, 834.75, 834.75, 0.00, 0.00, 0.50, 10945.00, 10945.00, 0.00, 0.00, 'paid', 'cash', 1, 0, 'retail', 'completed', NULL, '2026-03-18 06:44:05', '2026-03-18 06:44:05', NULL),
(10, 'INV-2026-00010', NULL, 2, '2026-03-18 12:15:54', 1325.00, 238.50, 0.00, 0.00, 238.50, 0.00, 0.50, 1564.00, 1564.00, 0.00, 0.00, 'paid', 'cash', 1, 1, 'retail', 'completed', NULL, '2026-03-18 06:45:54', '2026-03-18 06:45:54', NULL),
(11, 'INV-2026-00011', 1, 2, '2026-03-18 12:18:02', 1325.00, 238.50, 119.25, 119.25, 0.00, 0.00, 0.50, 1564.00, 1564.00, 0.00, 0.00, 'paid', 'cash', 1, 0, 'retail', 'completed', NULL, '2026-03-18 06:48:02', '2026-03-18 06:48:02', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `sale_items`
--

CREATE TABLE `sale_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `sale_id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `quantity` decimal(10,3) NOT NULL,
  `unit` varchar(20) NOT NULL DEFAULT 'pcs',
  `selling_price` decimal(12,2) NOT NULL,
  `cost_price` decimal(12,2) NOT NULL DEFAULT 0.00,
  `gst_percent` decimal(5,2) NOT NULL DEFAULT 0.00,
  `cgst_percent` decimal(5,2) NOT NULL DEFAULT 0.00,
  `sgst_percent` decimal(5,2) NOT NULL DEFAULT 0.00,
  `igst_percent` decimal(5,2) NOT NULL DEFAULT 0.00,
  `gst_amount` decimal(12,2) NOT NULL DEFAULT 0.00,
  `discount_percent` decimal(5,2) NOT NULL DEFAULT 0.00,
  `discount_amount` decimal(12,2) NOT NULL DEFAULT 0.00,
  `subtotal` decimal(12,2) NOT NULL,
  `total` decimal(12,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sale_items`
--

INSERT INTO `sale_items` (`id`, `sale_id`, `product_id`, `quantity`, `unit`, `selling_price`, `cost_price`, `gst_percent`, `cgst_percent`, `sgst_percent`, `igst_percent`, `gst_amount`, `discount_percent`, `discount_amount`, `subtotal`, `total`, `created_at`, `updated_at`) VALUES
(8, 8, 2, 2.000, 'pcs', 1325.00, 1000.00, 18.00, 9.00, 9.00, 0.00, 477.00, 0.00, 0.00, 2650.00, 3127.00, '2026-03-18 06:43:23', '2026-03-18 06:43:23'),
(9, 9, 2, 7.000, 'pcs', 1325.00, 1000.00, 18.00, 9.00, 9.00, 0.00, 1669.50, 0.00, 0.00, 9275.00, 10944.50, '2026-03-18 06:44:05', '2026-03-18 06:44:05'),
(10, 10, 2, 1.000, 'pcs', 1325.00, 1000.00, 18.00, 0.00, 0.00, 18.00, 238.50, 0.00, 0.00, 1325.00, 1563.50, '2026-03-18 06:45:54', '2026-03-18 06:45:54'),
(11, 11, 2, 1.000, 'pcs', 1325.00, 1000.00, 18.00, 9.00, 9.00, 0.00, 238.50, 0.00, 0.00, 1325.00, 1563.50, '2026-03-18 06:48:02', '2026-03-18 06:48:02');

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('w0EqaGyIlDLR1hVuueU6CpQo3uqHH3gPAJAzUF6q', 2, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiMzhWTlR5QnQ0cEp1dzZ1YVYwbm9LU0NId0JMOXNweFZMbEs1TWM0dSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NDE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9hZG1pbi9yZXBvcnRzL3N0b2NrIjtzOjU6InJvdXRlIjtzOjE5OiJhZG1pbi5yZXBvcnRzLnN0b2NrIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo1MDoibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6Mjt9', 1774611855);

-- --------------------------------------------------------

--
-- Table structure for table `settings`
--

CREATE TABLE `settings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `key` varchar(255) NOT NULL,
  `value` text DEFAULT NULL,
  `group` varchar(255) NOT NULL DEFAULT 'general',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `settings`
--

INSERT INTO `settings` (`id`, `key`, `value`, `group`, `created_at`, `updated_at`) VALUES
(1, 'company_name', 'My Utensils Showroom', 'company', '2026-03-18 01:54:34', '2026-03-18 01:54:34'),
(2, 'company_email', 'info@myshowroom.com', 'company', '2026-03-18 01:54:34', '2026-03-18 01:54:34'),
(3, 'company_phone', '9876543210', 'company', '2026-03-18 01:54:34', '2026-03-18 01:54:34'),
(4, 'company_address', '123, Market Street', 'company', '2026-03-18 01:54:34', '2026-03-18 01:54:34'),
(5, 'company_city', 'Mumbai', 'company', '2026-03-18 01:54:34', '2026-03-18 01:54:34'),
(6, 'company_state', 'Maharashtra', 'company', '2026-03-18 01:54:34', '2026-03-18 01:54:34'),
(7, 'company_pincode', '400001', 'company', '2026-03-18 01:54:34', '2026-03-18 01:54:34'),
(8, 'company_gst', '27ABCDE1234F1Z5', 'company', '2026-03-18 01:54:34', '2026-03-18 01:54:34'),
(9, 'company_pan', 'ABCDE1234F', 'company', '2026-03-18 01:54:34', '2026-03-18 01:54:34'),
(10, 'invoice_prefix', 'INV', 'billing', '2026-03-18 01:54:34', '2026-03-18 01:54:34'),
(11, 'purchase_prefix', 'PUR', 'billing', '2026-03-18 01:54:34', '2026-03-18 01:54:34'),
(12, 'currency_symbol', '₹', 'billing', '2026-03-18 01:54:34', '2026-03-18 01:54:34'),
(13, 'tax_type', 'inclusive', 'billing', '2026-03-18 01:54:34', '2026-03-18 01:54:34'),
(14, 'low_stock_threshold', '10', 'inventory', '2026-03-18 01:54:34', '2026-03-18 01:54:34'),
(15, 'receipt_footer', 'Thank you for your business! Goods once sold will not be taken back.', 'billing', '2026-03-18 01:54:34', '2026-03-18 01:54:34'),
(16, 'terms_conditions', 'Subject to local jurisdiction. E. & O.E.', 'billing', '2026-03-18 01:54:34', '2026-03-18 01:54:34');

-- --------------------------------------------------------

--
-- Table structure for table `stock_movements`
--

CREATE TABLE `stock_movements` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `created_by` bigint(20) UNSIGNED NOT NULL,
  `type` enum('purchase','sale','adjustment','return','damage','opening') NOT NULL,
  `direction` enum('in','out') NOT NULL,
  `quantity` decimal(10,3) NOT NULL,
  `before_quantity` int(11) NOT NULL,
  `after_quantity` int(11) NOT NULL,
  `unit_price` decimal(12,2) DEFAULT NULL,
  `reference_type` varchar(255) DEFAULT NULL,
  `reference_id` bigint(20) UNSIGNED DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `stock_movements`
--

INSERT INTO `stock_movements` (`id`, `product_id`, `created_by`, `type`, `direction`, `quantity`, `before_quantity`, `after_quantity`, `unit_price`, `reference_type`, `reference_id`, `notes`, `created_at`, `updated_at`) VALUES
(1, 2, 1, 'opening', 'in', 50.000, 0, 50, NULL, NULL, NULL, 'Opening stock entry', '2026-03-18 03:58:54', '2026-03-18 03:58:54'),
(2, 2, 1, 'purchase', 'in', 1.000, 50, 51, 1300.00, 'App\\Models\\Purchase', 3, NULL, '2026-03-18 05:20:31', '2026-03-18 05:20:31'),
(3, 2, 1, 'purchase', 'in', 1.000, 51, 52, 1300.00, 'App\\Models\\Purchase', 4, NULL, '2026-03-18 05:21:16', '2026-03-18 05:21:16'),
(4, 2, 2, 'sale', 'out', 2.000, 52, 50, 1325.00, 'App\\Models\\Sale', 8, 'Sale #INV-2026-00001', '2026-03-18 06:43:23', '2026-03-18 06:43:23'),
(5, 2, 2, 'sale', 'out', 7.000, 50, 43, 1325.00, 'App\\Models\\Sale', 9, 'Sale #INV-2026-00009', '2026-03-18 06:44:05', '2026-03-18 06:44:05'),
(6, 2, 2, 'sale', 'out', 1.000, 43, 42, 1325.00, 'App\\Models\\Sale', 10, 'Sale #INV-2026-00010', '2026-03-18 06:45:54', '2026-03-18 06:45:54'),
(7, 2, 2, 'sale', 'out', 1.000, 42, 41, 1325.00, 'App\\Models\\Sale', 11, 'Sale #INV-2026-00011', '2026-03-18 06:48:02', '2026-03-18 06:48:02');

-- --------------------------------------------------------

--
-- Table structure for table `suppliers`
--

CREATE TABLE `suppliers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `company_name` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `phone` varchar(255) NOT NULL,
  `alternate_phone` varchar(255) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `city` varchar(100) DEFAULT NULL,
  `state` varchar(100) DEFAULT NULL,
  `pincode` varchar(10) DEFAULT NULL,
  `gst_number` varchar(20) DEFAULT NULL,
  `pan_number` varchar(20) DEFAULT NULL,
  `opening_balance` decimal(12,2) NOT NULL DEFAULT 0.00,
  `balance_type` enum('payable','receivable') NOT NULL DEFAULT 'payable',
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `notes` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `suppliers`
--

INSERT INTO `suppliers` (`id`, `name`, `company_name`, `email`, `phone`, `alternate_phone`, `address`, `city`, `state`, `pincode`, `gst_number`, `pan_number`, `opening_balance`, `balance_type`, `status`, `notes`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'sankarbhai kansara', 'pegion', 'sdegdf@gmail.com', '9898989898', '89898989666', 'add one\r\nadd two', 'Alonj', 'Gujarat', '996653', NULL, NULL, 10000.00, 'payable', 'active', NULL, '2026-03-18 05:01:59', '2026-03-18 05:01:59', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `role_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `avatar` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `last_login_at` timestamp NULL DEFAULT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `role_id`, `name`, `email`, `phone`, `password`, `avatar`, `is_active`, `email_verified_at`, `last_login_at`, `remember_token`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 1, 'Super Admin', 'admin@showroom.com', '9999999999', '$2y$12$p3s8vbcSbW8fUWAJHEXkQu5BFUaGzkOl/aMfBbxcmjngWqraLigYG', NULL, 1, NULL, '2026-03-19 07:26:11', NULL, '2026-03-18 01:54:33', '2026-03-19 07:26:11', NULL),
(2, 2, 'Store Manager', 'manager@showroom.com', '9988776655', '$2y$12$3ZGj7RKh0h060jU.d0CKGepsaB9bRxal9izsMpLTVSUQd2rKx94UG', NULL, 1, NULL, '2026-03-27 06:06:16', NULL, '2026-03-18 01:54:33', '2026-03-27 06:06:16', NULL),
(3, 3, 'Billing Cashier', 'cashier@showroom.com', '9977665544', '$2y$12$DOej3M5bfq3F9JX7Zy3VYuX9DmyXaqWxmrbhoh.g49mcC2xkMG8M2', NULL, 1, NULL, NULL, NULL, '2026-03-18 01:54:33', '2026-03-18 01:54:33', NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `audit_logs`
--
ALTER TABLE `audit_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `audit_logs_model_type_model_id_index` (`model_type`,`model_id`),
  ADD KEY `audit_logs_user_id_index` (`user_id`),
  ADD KEY `audit_logs_created_at_index` (`created_at`);

--
-- Indexes for table `brands`
--
ALTER TABLE `brands`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `brands_slug_unique` (`slug`);

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_expiration_index` (`expiration`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_locks_expiration_index` (`expiration`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `categories_slug_unique` (`slug`),
  ADD KEY `categories_parent_id_index` (`parent_id`),
  ADD KEY `categories_status_index` (`status`);

--
-- Indexes for table `customers`
--
ALTER TABLE `customers`
  ADD PRIMARY KEY (`id`),
  ADD KEY `customers_phone_index` (`phone`),
  ADD KEY `customers_status_index` (`status`);

--
-- Indexes for table `expenses`
--
ALTER TABLE `expenses`
  ADD PRIMARY KEY (`id`),
  ADD KEY `expenses_created_by_foreign` (`created_by`),
  ADD KEY `expenses_expense_date_index` (`expense_date`),
  ADD KEY `expenses_category_index` (`category`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`),
  ADD KEY `personal_access_tokens_expires_at_index` (`expires_at`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `products_slug_unique` (`slug`),
  ADD UNIQUE KEY `products_sku_unique` (`sku`),
  ADD UNIQUE KEY `products_barcode_unique` (`barcode`),
  ADD KEY `products_category_id_index` (`category_id`),
  ADD KEY `products_brand_id_index` (`brand_id`),
  ADD KEY `products_sku_index` (`sku`),
  ADD KEY `products_barcode_index` (`barcode`),
  ADD KEY `products_status_index` (`status`),
  ADD KEY `products_stock_quantity_index` (`stock_quantity`);

--
-- Indexes for table `purchases`
--
ALTER TABLE `purchases`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `purchases_invoice_number_unique` (`invoice_number`),
  ADD KEY `purchases_created_by_foreign` (`created_by`),
  ADD KEY `purchases_supplier_id_index` (`supplier_id`),
  ADD KEY `purchases_purchase_date_index` (`purchase_date`),
  ADD KEY `purchases_payment_status_index` (`payment_status`);

--
-- Indexes for table `purchase_items`
--
ALTER TABLE `purchase_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `purchase_items_purchase_id_index` (`purchase_id`),
  ADD KEY `purchase_items_product_id_index` (`product_id`);

--
-- Indexes for table `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `roles_slug_unique` (`slug`);

--
-- Indexes for table `sales`
--
ALTER TABLE `sales`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `sales_invoice_number_unique` (`invoice_number`),
  ADD KEY `sales_created_by_foreign` (`created_by`),
  ADD KEY `sales_customer_id_index` (`customer_id`),
  ADD KEY `sales_sale_date_index` (`sale_date`),
  ADD KEY `sales_payment_status_index` (`payment_status`),
  ADD KEY `sales_status_index` (`status`);

--
-- Indexes for table `sale_items`
--
ALTER TABLE `sale_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sale_items_sale_id_index` (`sale_id`),
  ADD KEY `sale_items_product_id_index` (`product_id`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `settings_key_unique` (`key`),
  ADD KEY `settings_group_index` (`group`);

--
-- Indexes for table `stock_movements`
--
ALTER TABLE `stock_movements`
  ADD PRIMARY KEY (`id`),
  ADD KEY `stock_movements_created_by_foreign` (`created_by`),
  ADD KEY `stock_movements_product_id_index` (`product_id`),
  ADD KEY `stock_movements_reference_type_reference_id_index` (`reference_type`,`reference_id`),
  ADD KEY `stock_movements_type_index` (`type`),
  ADD KEY `stock_movements_created_at_index` (`created_at`);

--
-- Indexes for table `suppliers`
--
ALTER TABLE `suppliers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`),
  ADD KEY `users_role_id_foreign` (`role_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `audit_logs`
--
ALTER TABLE `audit_logs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `brands`
--
ALTER TABLE `brands`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `customers`
--
ALTER TABLE `customers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `expenses`
--
ALTER TABLE `expenses`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `purchases`
--
ALTER TABLE `purchases`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `purchase_items`
--
ALTER TABLE `purchase_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `sales`
--
ALTER TABLE `sales`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `sale_items`
--
ALTER TABLE `sale_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `settings`
--
ALTER TABLE `settings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `stock_movements`
--
ALTER TABLE `stock_movements`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `suppliers`
--
ALTER TABLE `suppliers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `audit_logs`
--
ALTER TABLE `audit_logs`
  ADD CONSTRAINT `audit_logs_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `categories`
--
ALTER TABLE `categories`
  ADD CONSTRAINT `categories_parent_id_foreign` FOREIGN KEY (`parent_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `expenses`
--
ALTER TABLE `expenses`
  ADD CONSTRAINT `expenses_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`);

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_brand_id_foreign` FOREIGN KEY (`brand_id`) REFERENCES `brands` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `products_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`);

--
-- Constraints for table `purchases`
--
ALTER TABLE `purchases`
  ADD CONSTRAINT `purchases_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `purchases_supplier_id_foreign` FOREIGN KEY (`supplier_id`) REFERENCES `suppliers` (`id`);

--
-- Constraints for table `purchase_items`
--
ALTER TABLE `purchase_items`
  ADD CONSTRAINT `purchase_items_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`),
  ADD CONSTRAINT `purchase_items_purchase_id_foreign` FOREIGN KEY (`purchase_id`) REFERENCES `purchases` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `sales`
--
ALTER TABLE `sales`
  ADD CONSTRAINT `sales_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `sales_customer_id_foreign` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `sale_items`
--
ALTER TABLE `sale_items`
  ADD CONSTRAINT `sale_items_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`),
  ADD CONSTRAINT `sale_items_sale_id_foreign` FOREIGN KEY (`sale_id`) REFERENCES `sales` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `stock_movements`
--
ALTER TABLE `stock_movements`
  ADD CONSTRAINT `stock_movements_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `stock_movements_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`);

--
-- Constraints for table `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `users_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
