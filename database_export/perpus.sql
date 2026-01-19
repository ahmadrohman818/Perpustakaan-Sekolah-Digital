-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Jan 19, 2026 at 10:22 AM
-- Server version: 8.0.30
-- PHP Version: 8.3.25

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `perpus`
--

-- --------------------------------------------------------

--
-- Table structure for table `bukus`
--

CREATE TABLE `bukus` (
  `id` bigint UNSIGNED NOT NULL,
  `category_id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Tersedia',
  `author` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `location` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `photo` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `unique_code` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `release_year` int DEFAULT NULL,
  `condition` enum('Baru','Baik','Rusak') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Baru',
  `stock` int NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `bukus`
--

INSERT INTO `bukus` (`id`, `category_id`, `name`, `status`, `author`, `location`, `description`, `photo`, `unique_code`, `release_year`, `condition`, `stock`, `created_at`, `updated_at`) VALUES
(9, 9, 'Laskar Pelangi', 'Dipinjam', 'Andrea Hirata', 'Rak 09', NULL, '1768130103_69638637a06c0.jpg', 'SA-09-002', 2005, 'Baik', 5, '2025-12-29 05:07:38', '2026-01-18 00:05:49'),
(10, 5, 'Yuk Belajar Otodidak Bahasa Inggris', 'Tersedia', 'Bernard Chandra', 'Rak 05', NULL, '1767834580.jpg', 'BA-05-001', 2019, 'Baik', 5, '2025-12-29 05:12:05', '2026-01-18 00:05:03'),
(11, 9, 'Cinta Dalam Ikhlas', 'Tersedia', 'Abay Adhitya', 'Rak 09', NULL, '1767834567.jpg', 'SA-09-001', 2017, 'Baik', 6, '2025-12-29 05:13:19', '2026-01-18 05:31:49'),
(12, 1, 'ATLAS National Geographic', 'Tersedia', 'Alexander M. Tait', 'Rak 01', NULL, '1767834553.jpg', 'KU-01-001', 2019, 'Baik', 5, '2025-12-29 05:37:14', '2026-01-18 05:30:31'),
(13, 10, 'Sejarah Peradaban Islam', 'Tersedia', 'Abdurrahman Mas\'ud', 'Rak 10', NULL, '1767834539.jpg', 'SB-10-002', 2010, 'Baik', 6, '2025-12-29 05:38:10', '2026-01-18 05:02:31'),
(14, 10, 'SUKARNO | Sebuah Biografi Politik', 'Tersedia', 'J.D. LEGGE', 'Rak 10', NULL, '1768130052_69638604b8c70.jpg', 'SB-10-001', 2023, 'Baik', 5, '2025-12-29 05:39:19', '2026-01-18 01:17:11'),
(18, 1, 'ENSIKLOPEDIA Nasional Indonesia', 'Tersedia', 'Lukman Juhadendro', 'Rak 01', NULL, '1768723921_696c95d12e81b.jpg', 'KU-01-002', 1988, 'Baik', 5, '2026-01-18 01:12:01', '2026-01-18 01:12:01'),
(19, 1, 'Menulis Karya Ilmiah', 'Tersedia', 'Mulasih', 'Rak 01', NULL, '1768724021_696c9635b8741.jpg', 'KU-01-003', 2020, 'Baik', 5, '2026-01-18 01:13:41', '2026-01-18 01:13:41'),
(20, 10, 'Berdirinya Kerajaan-Kerajaan Islam', 'Tersedia', 'Peri Mardiyono', 'Rak 10', NULL, '1768724210_696c96f2ec955.jpg', 'SB-10-003', 2021, 'Baik', 5, '2026-01-18 01:16:50', '2026-01-18 01:16:50'),
(21, 2, 'Filosofi Teras', 'Tersedia', 'Henry Manampiring', 'Rak 02', NULL, '1768724395_696c97ab28198.jpg', 'FP-02-001', 2018, 'Baik', 5, '2026-01-18 01:19:55', '2026-01-18 01:19:55'),
(22, 2, 'Dunia Sophie', 'Tersedia', 'Jostein Gaarder', 'Rak 02', NULL, '1768724533_696c9835e2d3f.jpg', 'FP-02-002', 1996, 'Baik', 5, '2026-01-18 01:22:13', '2026-01-18 01:22:13'),
(23, 2, 'Man\'s Search for Meaning', 'Tersedia', 'Viktor E. Frankl', 'Rak 02', NULL, '1768724664_696c98b814a95.jpg', 'FP-02-003', 1946, 'Baik', 5, '2026-01-18 01:24:24', '2026-01-18 01:24:50'),
(24, 3, 'Juz \'Amma Tafsir Al-Azhar', 'Tersedia', 'Buya Hamka', 'Rak 03', NULL, '1768724790_696c99367167e.jpg', 'AG-03-001', 1967, 'Baik', 4, '2026-01-18 01:26:30', '2026-01-18 05:30:18'),
(25, 3, 'Intisari Kitab Ihya Ulumuddin', 'Tersedia', 'Imam Al-Ghazali', 'Rak 03', NULL, '1768724948_696c99d42225b.jpg', 'AG-03-002', 1998, 'Baik', 5, '2026-01-18 01:29:08', '2026-01-18 01:29:08'),
(26, 3, 'Rihlah Ibnu Batutah', 'Tersedia', 'Ibnu Batutah', 'Rak 03', NULL, '1768725067_696c9a4bca029.jpg', 'AG-03-003', 2012, 'Baik', 4, '2026-01-18 01:31:07', '2026-01-18 05:30:24'),
(30, 4, 'The Social Contract', 'Tersedia', 'Jean-Jacques Rousseau', 'Rak 04', NULL, '1768739899_696cd43b5030f.jpg', 'IS-04-001', 1976, 'Baik', 5, '2026-01-18 05:38:19', '2026-01-18 05:38:19'),
(31, 4, 'The Prince (Sang Penguasa)', 'Tersedia', 'Niccolo Machiavelli', 'Rak 04', NULL, '1768740059_696cd4db05464.jpg', 'IS-04-002', 2008, 'Baik', 5, '2026-01-18 05:40:59', '2026-01-18 05:40:59'),
(32, 4, 'Agama Jawa: Abangan, Santri, Priyayi', 'Tersedia', 'Clifford Geertz', 'Rak 04', NULL, '1768740160_696cd5405e4c7.jpg', 'IS-04-003', 2013, 'Baik', 5, '2026-01-18 05:42:40', '2026-01-18 05:42:40'),
(33, 5, 'Kamus Besar Bahasa Indonesia (Edisi Terbaru)', 'Tersedia', 'Tim Prima Pena', 'Rak 05', NULL, '1768740276_696cd5b48ee91.jpg', 'BA-05-002', 2005, 'Baik', 5, '2026-01-18 05:44:36', '2026-01-18 05:44:36'),
(34, 5, 'PUEBI (Pedoman Umum Ejaan Bahasa Indonesia)', 'Tersedia', 'Peraturan Mendikbud RI', 'Rak 05', NULL, '1768740402_696cd632eaf73.jpg', 'BA-05-003', 2016, 'Baik', 5, '2026-01-18 05:46:42', '2026-01-18 05:46:42'),
(35, 6, 'The Joy of x: A Guided Tour of Math', 'Tersedia', 'Steven Strogatz', 'Rak 06', NULL, '1768740500_696cd694d8041.jpg', 'IPAM-06-001', 2012, 'Baik', 5, '2026-01-18 05:48:20', '2026-01-18 05:48:20'),
(36, 7, 'The Digital Transformation Canvas', 'Tersedia', 'Prof. Marc K. Peter', 'Rak 07', NULL, '1768740653_696cd72dd6db6.png', 'TE-07-001', 2021, 'Baik', 5, '2026-01-18 05:50:53', '2026-01-18 05:50:53'),
(37, 8, 'Filosofi Rumah Tradisional Jawa', 'Tersedia', 'Asti Musman', 'Rak 08', NULL, '1768740755_696cd7938de62.png', 'SR-08-002', 2017, 'Baik', 5, '2026-01-18 05:52:35', '2026-01-18 06:05:51'),
(38, 6, 'Kosmos (Cosmos)', 'Tersedia', 'Carl Sagan', 'Rak 06', NULL, '1768740976_696cd8700c2c2.jpg', 'IPAM-06-002', 2016, 'Baik', 5, '2026-01-18 05:56:16', '2026-01-18 05:56:16'),
(39, 6, 'A Brief History of Time (Sejarah Singkat Waktu)', 'Tersedia', 'Stephen Hawking', 'Rak 06', NULL, '1768741109_696cd8f5626ee.jpg', 'IPAM-06-003', 2013, 'Baik', 5, '2026-01-18 05:58:29', '2026-01-18 05:58:29'),
(40, 7, 'A Biography of Cancer)', 'Tersedia', 'Siddhartha Mukherjee', 'Rak 07', NULL, '1768741375_696cd9fff1831.jpg', 'TE-07-002', 2020, 'Baik', 5, '2026-01-18 06:02:55', '2026-01-18 06:02:55'),
(41, 7, 'The Lean Startup', 'Tersedia', 'Eric Ries', 'Rak 07', NULL, '1768741439_696cda3fbf61f.jpg', 'TE-07-003', 2016, 'Baik', 5, '2026-01-18 06:03:59', '2026-01-18 06:03:59'),
(42, 9, 'Bumi Manusia', 'Tersedia', 'Pramoedya Ananta Toer', 'Rak 09', NULL, '1768741867_696cdbeb0d40d.jpg', 'SA-09-003', 2005, 'Baik', 5, '2026-01-18 06:05:10', '2026-01-18 06:11:07'),
(43, 8, 'The Mamba Mentality: How I Play', 'Tersedia', 'Kobe Bryant', 'Rak 08', NULL, '1768741767_696cdb87c6930.jpg', 'SR-08-003', 2018, 'Baik', 5, '2026-01-18 06:09:27', '2026-01-18 06:09:27'),
(44, 8, 'Understanding Exposure (Revised Edition)', 'Tersedia', 'Bryan Peterson', 'Rak 08', NULL, '1768742063_696cdcaf7bc17.jpg', 'SR-08-001', 2012, 'Baik', 5, '2026-01-18 06:14:23', '2026-01-18 06:14:42');

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cache`
--

INSERT INTO `cache` (`key`, `value`, `expiration`) VALUES
('laravel-cache-arohman123@gmail.comrohman|127.0.0.1', 'i:1;', 1768131757),
('laravel-cache-arohman123@gmail.comrohman|127.0.0.1:timer', 'i:1768131756;', 1768131756),
('laravel-cache-boost.roster.scan', 'a:2:{s:6:\"roster\";O:21:\"Laravel\\Roster\\Roster\":3:{s:13:\"\0*\0approaches\";O:29:\"Illuminate\\Support\\Collection\":2:{s:8:\"\0*\0items\";a:0:{}s:28:\"\0*\0escapeWhenCastingToString\";b:0;}s:11:\"\0*\0packages\";O:32:\"Laravel\\Roster\\PackageCollection\":2:{s:8:\"\0*\0items\";a:10:{i:0;O:22:\"Laravel\\Roster\\Package\":6:{s:9:\"\0*\0direct\";b:1;s:13:\"\0*\0constraint\";s:5:\"^12.0\";s:10:\"\0*\0package\";E:37:\"Laravel\\Roster\\Enums\\Packages:LARAVEL\";s:14:\"\0*\0packageName\";s:17:\"laravel/framework\";s:10:\"\0*\0version\";s:7:\"12.42.0\";s:6:\"\0*\0dev\";b:0;}i:1;O:22:\"Laravel\\Roster\\Package\":6:{s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:6:\"v0.3.8\";s:10:\"\0*\0package\";E:37:\"Laravel\\Roster\\Enums\\Packages:PROMPTS\";s:14:\"\0*\0packageName\";s:15:\"laravel/prompts\";s:10:\"\0*\0version\";s:5:\"0.3.8\";s:6:\"\0*\0dev\";b:0;}i:2;O:22:\"Laravel\\Roster\\Package\":6:{s:9:\"\0*\0direct\";b:1;s:13:\"\0*\0constraint\";s:4:\"^2.3\";s:10:\"\0*\0package\";E:36:\"Laravel\\Roster\\Enums\\Packages:BREEZE\";s:14:\"\0*\0packageName\";s:14:\"laravel/breeze\";s:10:\"\0*\0version\";s:5:\"2.3.8\";s:6:\"\0*\0dev\";b:1;}i:3;O:22:\"Laravel\\Roster\\Package\":6:{s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:6:\"v0.4.2\";s:10:\"\0*\0package\";E:33:\"Laravel\\Roster\\Enums\\Packages:MCP\";s:14:\"\0*\0packageName\";s:11:\"laravel/mcp\";s:10:\"\0*\0version\";s:5:\"0.4.2\";s:6:\"\0*\0dev\";b:1;}i:4;O:22:\"Laravel\\Roster\\Package\":6:{s:9:\"\0*\0direct\";b:1;s:13:\"\0*\0constraint\";s:5:\"^1.24\";s:10:\"\0*\0package\";E:34:\"Laravel\\Roster\\Enums\\Packages:PINT\";s:14:\"\0*\0packageName\";s:12:\"laravel/pint\";s:10:\"\0*\0version\";s:6:\"1.26.0\";s:6:\"\0*\0dev\";b:1;}i:5;O:22:\"Laravel\\Roster\\Package\":6:{s:9:\"\0*\0direct\";b:1;s:13:\"\0*\0constraint\";s:5:\"^1.41\";s:10:\"\0*\0package\";E:34:\"Laravel\\Roster\\Enums\\Packages:SAIL\";s:14:\"\0*\0packageName\";s:12:\"laravel/sail\";s:10:\"\0*\0version\";s:6:\"1.51.0\";s:6:\"\0*\0dev\";b:1;}i:6;O:22:\"Laravel\\Roster\\Package\":6:{s:9:\"\0*\0direct\";b:1;s:13:\"\0*\0constraint\";s:4:\"^4.1\";s:10:\"\0*\0package\";E:34:\"Laravel\\Roster\\Enums\\Packages:PEST\";s:14:\"\0*\0packageName\";s:12:\"pestphp/pest\";s:10:\"\0*\0version\";s:5:\"4.1.6\";s:6:\"\0*\0dev\";b:1;}i:7;O:22:\"Laravel\\Roster\\Package\":6:{s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:6:\"12.4.4\";s:10:\"\0*\0package\";E:37:\"Laravel\\Roster\\Enums\\Packages:PHPUNIT\";s:14:\"\0*\0packageName\";s:15:\"phpunit/phpunit\";s:10:\"\0*\0version\";s:6:\"12.4.4\";s:6:\"\0*\0dev\";b:1;}i:8;O:22:\"Laravel\\Roster\\Package\":6:{s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:10:\"\0*\0package\";E:38:\"Laravel\\Roster\\Enums\\Packages:ALPINEJS\";s:14:\"\0*\0packageName\";s:8:\"alpinejs\";s:10:\"\0*\0version\";s:6:\"3.15.2\";s:6:\"\0*\0dev\";b:1;}i:9;O:22:\"Laravel\\Roster\\Package\":6:{s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:10:\"\0*\0package\";E:41:\"Laravel\\Roster\\Enums\\Packages:TAILWINDCSS\";s:14:\"\0*\0packageName\";s:11:\"tailwindcss\";s:10:\"\0*\0version\";s:6:\"3.4.19\";s:6:\"\0*\0dev\";b:1;}}s:28:\"\0*\0escapeWhenCastingToString\";b:0;}s:21:\"\0*\0nodePackageManager\";E:43:\"Laravel\\Roster\\Enums\\NodePackageManager:NPM\";}s:9:\"timestamp\";i:1765712684;}', 1765799084),
('laravel-cache-rohman123@gmail.com|127.0.0.1', 'i:1;', 1768197223),
('laravel-cache-rohman123@gmail.com|127.0.0.1:timer', 'i:1768197223;', 1768197223),
('laravel-cache-siswa@smkn2-mjk.sch.id|127.0.0.1', 'i:1;', 1768739506),
('laravel-cache-siswa@smkn2-mjk.sch.id|127.0.0.1:timer', 'i:1768739506;', 1768739506);

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `slug`, `description`, `created_at`, `updated_at`) VALUES
(1, 'Karya Umum', NULL, NULL, NULL, NULL),
(2, 'Filsafat dan Psikologi', NULL, NULL, NULL, NULL),
(3, 'Agama', NULL, NULL, NULL, NULL),
(4, 'Ilmu Sosial', NULL, NULL, NULL, NULL),
(5, 'Bahasa', NULL, NULL, NULL, NULL),
(6, 'Ilmu Pengetahuan Alam dan Matematika', NULL, NULL, NULL, NULL),
(7, 'Teknologi', NULL, NULL, NULL, NULL),
(8, 'Seni dan Rekreasi', NULL, NULL, NULL, NULL),
(9, 'Sastra', NULL, NULL, NULL, NULL),
(10, 'Sejarah dan Biografi', NULL, NULL, NULL, '2026-01-18 00:10:17');

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` tinyint UNSIGNED NOT NULL,
  `reserved_at` int UNSIGNED DEFAULT NULL,
  `available_at` int UNSIGNED NOT NULL,
  `created_at` int UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `loans`
--

CREATE TABLE `loans` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `buku_id` bigint UNSIGNED NOT NULL,
  `loan_date` timestamp NOT NULL,
  `return_date` timestamp NULL DEFAULT NULL,
  `actual_return_date` timestamp NULL DEFAULT NULL,
  `notes` text COLLATE utf8mb4_unicode_ci,
  `status` enum('Pending','Dipinjam','Dikembalikan','Ditolak') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Pending',
  `fine` decimal(10,0) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `loans`
--

INSERT INTO `loans` (`id`, `user_id`, `buku_id`, `loan_date`, `return_date`, `actual_return_date`, `notes`, `status`, `fine`, `created_at`, `updated_at`) VALUES
(36, 36, 11, '2026-01-10 17:00:00', '2026-01-17 17:00:00', '2026-01-17 17:00:00', NULL, 'Dikembalikan', 0, '2026-01-11 04:59:07', '2026-01-18 05:15:40'),
(37, 36, 9, '2025-12-31 17:00:00', '2026-01-07 17:00:00', '2026-01-11 17:00:00', NULL, 'Dikembalikan', -4000, '2026-01-11 05:01:55', '2026-01-12 00:21:50'),
(38, 36, 14, '2026-01-11 06:00:23', '2026-01-18 06:00:23', NULL, NULL, 'Pending', 0, '2026-01-11 06:00:23', '2026-01-11 06:00:23'),
(39, 36, 13, '2026-01-11 19:04:35', '2026-01-18 19:04:35', NULL, NULL, 'Dipinjam', 0, '2026-01-11 19:03:51', '2026-01-11 19:04:35'),
(41, 36, 11, '2026-01-11 22:58:20', '2026-01-18 22:58:20', NULL, NULL, 'Dipinjam', 0, '2026-01-11 22:55:24', '2026-01-11 22:58:20'),
(42, 36, 13, '2026-01-11 23:05:45', '2026-01-18 23:05:45', NULL, NULL, 'Pending', 0, '2026-01-11 23:05:45', '2026-01-11 23:05:45'),
(43, 36, 12, '2026-01-12 00:19:42', '2026-01-19 00:19:42', '2026-01-17 17:00:00', NULL, 'Dikembalikan', 0, '2026-01-12 00:19:00', '2026-01-18 05:09:00'),
(44, 36, 13, '2026-01-12 17:22:44', '2026-01-19 17:22:44', NULL, NULL, 'Pending', 0, '2026-01-12 17:22:44', '2026-01-12 17:22:44'),
(45, 36, 12, '2026-01-12 17:22:44', '2026-01-19 17:22:44', NULL, NULL, 'Pending', 0, '2026-01-12 17:22:44', '2026-01-12 17:22:44'),
(46, 36, 11, '2026-01-12 17:22:44', '2026-01-19 17:22:44', NULL, NULL, 'Pending', 0, '2026-01-12 17:22:44', '2026-01-12 17:22:44'),
(47, 36, 13, '2026-01-13 21:29:21', '2026-01-20 21:29:21', '2026-01-17 17:00:00', NULL, 'Dikembalikan', 0, '2026-01-13 21:28:48', '2026-01-18 05:02:31'),
(48, 42, 12, '2026-01-18 05:30:31', '2026-01-25 05:30:31', NULL, NULL, 'Dipinjam', 0, '2026-01-17 05:28:16', '2026-01-18 05:30:31'),
(49, 42, 24, '2026-01-18 05:30:18', '2026-01-25 05:30:18', NULL, NULL, 'Dipinjam', 0, '2026-01-18 04:57:57', '2026-01-18 05:30:18'),
(50, 42, 26, '2026-01-18 05:30:24', '2026-01-25 05:30:24', NULL, NULL, 'Dipinjam', 0, '2026-01-18 04:57:57', '2026-01-18 05:30:24'),
(51, 35, 24, '2025-12-31 17:00:00', '2026-01-07 17:00:00', '2026-01-17 17:00:00', NULL, 'Dikembalikan', -10000, '2026-01-18 05:20:35', '2026-01-18 05:21:00'),
(52, 42, 11, '2026-01-18 05:30:12', '2026-01-25 05:30:12', '2026-01-17 17:00:00', NULL, 'Dikembalikan', 0, '2026-01-18 05:24:33', '2026-01-18 05:31:49');

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int UNSIGNED NOT NULL,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2025_12_13_222144_create_categories_table', 1),
(5, '2025_12_13_222225_create_bukus_table', 1),
(6, '2025_12_13_222238_create_loans_table', 1),
(7, '2025_12_14_081007_create_activities_table', 2),
(8, '2025_12_29_030448_update_condition_enum_in_bukus_table', 3),
(9, '2025_12_29_040716_add_kelas_to_users_table', 4),
(10, '2025_12_29_045416_rename_nis_to_nisn_in_users_table', 5),
(11, '2025_12_29_115451_add_release_year_to_bukus_table', 6),
(13, '2025_12_29_130208_add_fine_to_loans_table', 7),
(14, '2025_12_31_010712_add_status_to_bukus_table', 7),
(15, '2026_01_07_061859_rename_nisn_to_nip_in_users_table', 7),
(16, '2026_01_09_113839_add_stock_to_bukus_table', 8),
(17, '2026_01_14_135056_add_location_to_bukus_table', 9);

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('KWqRbjQn1jPrZMq4Kvjp4wFnwCDi86EzFknPV5lz', 4, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiMFF6N1lMMnYxMVpWT0J0OWd3ZmNlZmdhaVBQVG5aSGhNYVRLTGxMMSI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjY6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9idWt1IjtzOjU6InJvdXRlIjtzOjEwOiJidWt1LmluZGV4Ijt9czo1MDoibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6NDt9', 1768786777),
('Urcl0wXS3uufTRSAMmiL3TObuYqL8wXnCZPucdkt', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoidzBpanRVWXNoMlk5WlNFbW5KMWloQTdNa1RQUXJNQlFDRldCYUt2ciI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzQ6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC8/Y2F0ZWdvcnk9MTAiO3M6NToicm91dGUiO3M6NDoiaG9tZSI7fX0=', 1768742157),
('Vbu6jB6BnX5ASg5UyOKm9y1GgkbeMlQgyU3Tv8Jw', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiczEwMmQyMXA5ZlpwbWhjWHR0R1daWWJDeFQxeDR6UDJaRDd3TlF2ZiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMCI7czo1OiJyb3V0ZSI7czo0OiJob21lIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1768736185);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nip` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `kelas` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `nip`, `email_verified_at`, `password`, `role`, `kelas`, `is_active`, `remember_token`, `created_at`, `updated_at`) VALUES
(4, 'Admin LIBRARY', 'admin@smkn2-mjk.sch.id', '0082712540', NULL, '$2y$12$gvoyzIviSBwnQaLSU9VF7OC2SaCEVLxJIZ4BK42pJnsM2nAz.YjKa', 'Admin', NULL, 1, NULL, '2025-12-13 15:41:22', '2025-12-28 22:15:10'),
(34, 'Muhammad Farel', 'mfarel1234@gmail.com', NULL, NULL, '$2y$12$3CdYKaVxqjKgFueG275yKOAEcUX.G5UWz0fbCcviuKrVDzbFcxTFu', 'Siswa', 'XII LPS 1', 1, NULL, '2025-12-29 04:20:55', '2025-12-29 04:20:55'),
(35, 'Muhammad Rizky', 'rizky123@gmail.com', NULL, NULL, '$2y$12$U0EZmokrv5WcN7ef.TUTYOzyTdYNlmwC..CrYyEfl8ePGzv7wReOG', 'Siswa', 'XII LPS 2', 1, NULL, '2025-12-29 04:21:42', '2025-12-29 04:21:42'),
(36, 'Akhmad Rohman', 'arohman123@gmail.com', NULL, NULL, '$2y$12$ItKw9zQEjoixEIlPutTjHeWEC9j.CBdmbUjdMaOnXPAeizi.Je4Tq', 'Siswa', 'XII RPL 3', 1, NULL, '2025-12-29 04:22:47', '2026-01-06 23:41:36'),
(42, 'siswa', 'siswa@gmail.com', NULL, NULL, '$2y$12$g.kMskyw2ptZX04P9t8c/ukaSaddgi3RTeSe9ldR2Dz6Kj.Fm3b/e', 'Siswa', 'xii aphp 2', 1, NULL, '2026-01-17 04:21:39', '2026-01-17 05:02:02');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `bukus`
--
ALTER TABLE `bukus`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `bukus_unique_code_unique` (`unique_code`),
  ADD UNIQUE KEY `unique_code_unique` (`unique_code`),
  ADD KEY `bukus_category_id_foreign` (`category_id`);

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `categories_name_unique` (`name`),
  ADD UNIQUE KEY `slug` (`slug`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indexes for table `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `loans`
--
ALTER TABLE `loans`
  ADD PRIMARY KEY (`id`),
  ADD KEY `loans_user_id_foreign` (`user_id`),
  ADD KEY `loans_buku_id_foreign` (`buku_id`);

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
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`),
  ADD UNIQUE KEY `nis` (`nip`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `bukus`
--
ALTER TABLE `bukus`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=45;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `loans`
--
ALTER TABLE `loans`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=53;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=44;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `bukus`
--
ALTER TABLE `bukus`
  ADD CONSTRAINT `bukus_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `loans`
--
ALTER TABLE `loans`
  ADD CONSTRAINT `loans_buku_id_foreign` FOREIGN KEY (`buku_id`) REFERENCES `bukus` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `loans_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
