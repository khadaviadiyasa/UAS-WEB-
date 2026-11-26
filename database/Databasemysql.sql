-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 13 Nov 2026 pada 14.32
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `dbdavi`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `audit_logs`
--

CREATE TABLE `audit_logs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `action` varchar(255) NOT NULL,
  `entity_type` varchar(255) NOT NULL,
  `entity_id` bigint(20) UNSIGNED DEFAULT NULL,
  `old_values` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`old_values`)),
  `new_values` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`new_values`)),
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `audit_logs`
--

INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `entity_type`, `entity_id`, `old_values`, `new_values`, `ip_address`, `user_agent`, `created_at`, `updated_at`) VALUES
(1, 1, 'USER_REGISTER', 'User', 1, NULL, '{\"email\":\"alfariz@gmail.com\",\"role\":\"customer\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:159.0) Gecko/20100101 Firefox/159.0', '2026-11-08 10:38:49', '2026-11-08 10:38:49'),
(2, 1, 'USER_LOGOUT', 'User', 1, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:159.0) Gecko/20100101 Firefox/159.0', '2026-11-08 10:40:42', '2026-11-08 10:40:42'),
(3, 1, 'USER_LOGIN', 'User', 1, NULL, '{\"email\":\"alfariz@gmail.com\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:159.0) Gecko/20100101 Firefox/159.0', '2026-11-08 10:43:05', '2026-11-08 10:43:05'),
(4, 2, 'INISIALISASI_SISTEM', 'Sistem', 1, NULL, '{\"keterangan\":\"Platform CargoTrace Indonesia berhasil diinisialisasi.\"}', '127.0.0.1', 'Seeder Script Laravel', '2026-11-01 03:02:33', '2026-11-08 03:02:33'),
(5, 3, 'UPDATE_STATUS_PELAYARAN', 'Shipment', 1, '{\"current_status\":\"PICKED_UP\"}', '{\"current_status\":\"IN_TRANSIT\"}', '127.0.0.1', 'Google Chrome Windows', '2026-11-06 03:02:33', '2026-11-08 03:02:33'),
(6, 6, 'USER_REGISTER', 'User', 6, NULL, '{\"email\":\"al123@gmail.com\",\"role\":\"customer\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:159.0) Gecko/20100101 Firefox/159.0', '2026-11-08 04:22:06', '2026-11-08 04:22:06'),
(7, 2, 'USER_LOGIN', 'User', 2, NULL, '{\"email\":\"admin@cargotrace.com\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:159.0) Gecko/20100101 Firefox/159.0', '2026-11-08 10:25:29', '2026-11-08 10:25:29'),
(8, 2, 'USER_LOGIN', 'User', 2, NULL, '{\"email\":\"admin@cargotrace.com\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:159.0) Gecko/20100101 Firefox/159.0', '2026-11-13 05:20:53', '2026-11-13 05:20:53'),
(9, 2, 'USER_LOGOUT', 'User', 2, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:159.0) Gecko/20100101 Firefox/159.0', '2026-11-13 05:20:56', '2026-11-13 05:20:56'),
(10, 3, 'USER_LOGIN', 'User', 3, NULL, '{\"email\":\"operator@cargotrace.com\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:159.0) Gecko/20100101 Firefox/159.0', '2026-11-13 05:20:59', '2026-11-13 05:20:59'),
(11, 3, 'USER_LOGOUT', 'User', 3, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:159.0) Gecko/20100101 Firefox/159.0', '2026-11-13 05:25:30', '2026-11-13 05:25:30'),
(12, 2, 'USER_LOGIN', 'User', 2, NULL, '{\"email\":\"admin@cargotrace.com\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:159.0) Gecko/20100101 Firefox/159.0', '2026-11-13 05:25:33', '2026-11-13 05:25:33'),
(13, 2, 'USER_LOGOUT', 'User', 2, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:159.0) Gecko/20100101 Firefox/159.0', '2026-11-13 05:27:04', '2026-11-13 05:27:04'),
(14, 3, 'USER_LOGIN', 'User', 3, NULL, '{\"email\":\"operator@cargotrace.com\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:159.0) Gecko/20100101 Firefox/159.0', '2026-11-13 05:27:12', '2026-11-13 05:27:12'),
(15, 3, 'USER_LOGOUT', 'User', 3, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:159.0) Gecko/20100101 Firefox/159.0', '2026-11-13 05:27:25', '2026-11-13 05:27:25'),
(16, 4, 'USER_LOGIN', 'User', 4, NULL, '{\"email\":\"customer@globaltrade.com\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:159.0) Gecko/20100101 Firefox/159.0', '2026-11-13 05:27:35', '2026-11-13 05:27:35'),
(17, 4, 'USER_LOGOUT', 'User', 4, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:159.0) Gecko/20100101 Firefox/159.0', '2026-11-13 05:28:44', '2026-11-13 05:28:44'),
(18, 2, 'USER_LOGIN', 'User', 2, NULL, '{\"email\":\"admin@cargotrace.com\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:159.0) Gecko/20100101 Firefox/159.0', '2026-11-13 05:28:51', '2026-11-13 05:28:51'),
(19, 2, 'USER_LOGIN', 'User', 2, NULL, '{\"email\":\"admin@cargotrace.com\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Code/1.145.2 Chrome/150.0.7871.250 Electron/43.8.3 Safari/537.36', '2026-11-13 05:49:51', '2026-11-13 05:49:51'),
(20, 2, 'USER_LOGIN', 'User', 2, NULL, '{\"email\":\"admin@cargotrace.com\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:159.0) Gecko/20100101 Firefox/159.0', '2026-11-13 06:00:37', '2026-11-13 06:00:37'),
(21, 2, 'USER_LOGOUT', 'User', 2, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:159.0) Gecko/20100101 Firefox/159.0', '2026-11-13 06:00:40', '2026-11-13 06:00:40'),
(22, 2, 'USER_LOGIN', 'User', 2, NULL, '{\"email\":\"admin@cargotrace.com\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:159.0) Gecko/20100101 Firefox/159.0', '2026-11-13 06:01:27', '2026-11-13 06:01:27'),
(23, 2, 'USER_LOGOUT', 'User', 2, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:159.0) Gecko/20100101 Firefox/159.0', '2026-11-13 06:05:14', '2026-11-13 06:05:14'),
(24, 2, 'USER_LOGIN', 'User', 2, NULL, '{\"email\":\"admin@cargotrace.com\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:159.0) Gecko/20100101 Firefox/159.0', '2026-11-13 06:31:47', '2026-11-13 06:31:47'),
(25, 2, 'USER_LOGOUT', 'User', 2, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:159.0) Gecko/20100101 Firefox/159.0', '2026-11-13 06:32:26', '2026-11-13 06:32:26');

-- --------------------------------------------------------

--
-- Struktur dari tabel `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `carriers`
--

CREATE TABLE `carriers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `code` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `contact_email` varchar(255) DEFAULT NULL,
  `contact_phone` varchar(255) DEFAULT NULL,
  `website` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `carriers`
--

INSERT INTO `carriers` (`id`, `code`, `name`, `contact_email`, `contact_phone`, `website`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'SMDR', 'PT Samudera Indonesia Tbk', 'cs@samudera.id', '+62 21 5344 789', 'https://www.samudera.id', 1, '2026-11-08 03:02:33', '2026-11-08 03:02:33'),
(2, 'MRTS', 'PT Meratus Line', 'customer.care@meratusline.com', '+62 31 3555 777', 'https://www.meratusline.com', 1, '2026-11-08 03:02:33', '2026-11-08 03:02:33'),
(3, 'TNTO', 'PT Tanto Intim Line', 'support@tanto.co.id', '+62 21 6902 345', 'https://www.tanto.co.id', 1, '2026-11-08 03:02:33', '2026-11-08 03:02:33'),
(4, 'SPIL', 'PT Salam Pacific Indonesia Lines (SPIL)', 'cs@spil.co.id', '+62 31 3550 555', 'https://www.spil.co.id', 1, '2026-11-08 03:02:33', '2026-11-08 03:02:33'),
(5, 'PELNI', 'PT Pelni Logistics (Persero)', 'logistik@pelni.co.id', '+62 21 162', 'https://www.pelni.co.id', 1, '2026-11-08 03:02:33', '2026-11-08 03:02:33'),
(6, 'MSK', 'Maersk Line Indonesia', 'support.id@maersk.com', '+62 21 3006 5000', 'https://www.maersk.com', 1, '2026-11-08 03:02:33', '2026-11-08 03:02:33');

-- --------------------------------------------------------

--
-- Struktur dari tabel `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) UNSIGNED NOT NULL,
  `reserved_at` int(10) UNSIGNED DEFAULT NULL,
  `available_at` int(10) UNSIGNED NOT NULL,
  `created_at` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `locations`
--

CREATE TABLE `locations` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `code` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `city` varchar(255) NOT NULL,
  `country` varchar(255) NOT NULL,
  `type` varchar(255) NOT NULL DEFAULT 'PORT',
  `latitude` decimal(10,7) NOT NULL,
  `longitude` decimal(10,7) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `locations`
--

INSERT INTO `locations` (`id`, `code`, `name`, `city`, `country`, `type`, `latitude`, `longitude`, `created_at`, `updated_at`) VALUES
(1, 'IDJKT', 'Pelabuhan Tanjung Priok', 'Jakarta Utara', 'Indonesia', 'PORT', -6.1018000, 106.8833000, '2026-11-08 03:02:33', '2026-11-08 03:02:33'),
(2, 'IDSUB', 'Pelabuhan Tanjung Perak', 'Surabaya', 'Indonesia', 'PORT', -7.1994000, 112.7336000, '2026-11-08 03:02:33', '2026-11-08 03:02:33'),
(3, 'IDBLW', 'Pelabuhan Belawan', 'Medan', 'Indonesia', 'PORT', 3.7844000, 98.6853000, '2026-11-08 03:02:33', '2026-11-08 03:02:33'),
(4, 'IDMAK', 'Pelabuhan Soekarno-Hatta Makassar', 'Makassar', 'Indonesia', 'PORT', -5.1167000, 119.4167000, '2026-11-08 03:02:33', '2026-11-08 03:02:33'),
(5, 'IDBTM', 'Pelabuhan Batu Ampar', 'Batam', 'Indonesia', 'PORT', 1.1567000, 104.0042000, '2026-11-08 03:02:33', '2026-11-08 03:02:33'),
(6, 'SGSIN', 'Port of Singapore (PSA)', 'Singapore', 'Singapore', 'PORT', 1.2902700, 103.8519590, '2026-11-08 03:02:33', '2026-11-08 03:02:33'),
(7, 'NLRTM', 'Port of Rotterdam', 'Rotterdam', 'Netherlands', 'PORT', 51.9244000, 4.4777000, '2026-11-08 03:02:33', '2026-11-08 03:02:33');

-- --------------------------------------------------------

--
-- Struktur dari tabel `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2026_10_28_090212_create_personal_access_tokens_table', 1),
(5, '2026_11_08_000001_create_carriers_table', 1),
(6, '2026_11_08_000002_create_locations_table', 1),
(7, '2026_11_08_000003_create_shipments_table', 1),
(8, '2026_11_08_000004_create_shipment_items_table', 1),
(9, '2026_11_08_000005_create_tracking_events_table', 1),
(10, '2026_11_08_000006_create_shipment_exceptions_table', 1),
(11, '2026_11_08_000007_create_notifications_table', 1),
(12, '2026_11_08_000008_create_audit_logs_table', 1);

-- --------------------------------------------------------

--
-- Struktur dari tabel `notifications`
--

CREATE TABLE `notifications` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `shipment_id` bigint(20) UNSIGNED DEFAULT NULL,
  `title` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `type` varchar(255) NOT NULL DEFAULT 'STATUS_UPDATE',
  `is_read` tinyint(1) NOT NULL DEFAULT 0,
  `read_at` datetime DEFAULT NULL,
  `data` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`data`)),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `notifications`
--

INSERT INTO `notifications` (`id`, `user_id`, `shipment_id`, `title`, `message`, `type`, `is_read`, `read_at`, `data`, `created_at`, `updated_at`) VALUES
(1, 4, 1, 'Peringatan Cuaca Buruk BMKG: Keterlambatan 28 Jam', 'Pengiriman kargo #CT-202611-001 (Tanjung Priok ke Tanjung Perak) mengalami penyesuaian kecepatan akibat gelombang tinggi Laut Jawa.', 'DELAY_ALERT', 1, '2026-11-13 12:28:27', NULL, '2026-11-07 19:02:33', '2026-11-13 05:28:27'),
(2, 4, 5, 'Pemberitahuan Pemeriksaan Bea Cukai', 'Peti kemas ekspor #CT-202611-005 memerlukan pembaruan Surat Keterangan Asal (SKA) di otoritas pelabuhan.', 'EXCEPTION_LOGGED', 1, '2026-11-13 12:28:26', NULL, '2026-11-07 21:02:33', '2026-11-13 05:28:26'),
(3, 5, 3, 'Kargo Berhasil Diterima (Delivered)', 'Kargo #CT-202611-003 telah sukses tiba dan diserahterimakan di Pelabuhan Belawan Medan.', 'STATUS_UPDATE', 1, '2026-11-07 10:02:33', NULL, '2026-11-07 03:02:33', '2026-11-08 03:02:33');

-- --------------------------------------------------------

--
-- Struktur dari tabel `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `personal_access_tokens`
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
-- Struktur dari tabel `sessions`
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
-- Dumping data untuk tabel `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('HuUTF0CgAb8gfD4SIDj9ffBgZstd50eJDkKP5J7d', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Code/1.145.2 Chrome/150.0.7871.250 Electron/43.8.3 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiREVZWTk5UGZtWGVKM010cjVCc0QwZ2RKOVpuTzJJSzdPNlphaEVHSSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMCI7czo1OiJyb3V0ZSI7czo0OiJob21lIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1794194758),
('ig1mhzbxQeaqWyonBT2NfM8soE1CA9ybd8juYmnp', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:159.0) Gecko/20100101 Firefox/159.0', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiN2QxblRkSU5lcDdYR1RKRlY1SHphMHJIa1JWYmRCNWVhS0ZCMVFuZiI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJuZXciO2E6MDp7fXM6Mzoib2xkIjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9sb2dpbiI7czo1OiJyb3V0ZSI7czo1OiJsb2dpbiI7fX0=', 1794576746),
('JRmaY7JvAdxrRhVhiooe5WotUZEABuFpXpkU0TfP', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Code/1.145.2 Chrome/150.0.7871.250 Electron/43.8.3 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoidUJFblI5YWk4WEY5bngwWlBlbTdvbGQwdzBEb0lMUjBpMVpPaHBCbyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMCI7czo1OiJyb3V0ZSI7czo0OiJob21lIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1794161031),
('KbpNmctsTN1qkYmS21rqCSql0nWOA9zsQORzkdev', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:159.0) Gecko/20100101 Firefox/159.0', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiOUJXb2RzUlpXVjl6RHZwS2tXbDZ4M0dLSm9ZWkNqOU1qTVpnZ0twUyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMCI7czo1OiJyb3V0ZSI7czo0OiJob21lIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1794572210),
('VeuARRdMO5WhQykqdbq0Ey4dj2KfneYlgIFHc8ZK', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:159.0) Gecko/20100101 Firefox/159.0', 'YTo1OntzOjY6Il90b2tlbiI7czo0MDoiN2FUZURkWTJlRWhIM3pvNk51aDhQWGZpQ3RRUnRUUWJEMWlhRmFoTCI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJuZXciO2E6MDp7fXM6Mzoib2xkIjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMCI7czo1OiJyb3V0ZSI7czo0OiJob21lIjt9czo1MDoibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6MTtzOjE3OiJwYXNzd29yZF9oYXNoX3dlYiI7czo2NDoiYjRhMDIxN2JmYWVmYjg3NzdmZmNiMGFjNmY4YjU4NTgzYjRmNzQ1ZGM2NzcxYjQyMWM3MTc3OWMwNGJjOTRkOSI7fQ==', 1794160187);

-- --------------------------------------------------------

--
-- Struktur dari tabel `shipments`
--

CREATE TABLE `shipments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `shipment_number` varchar(255) NOT NULL,
  `customer_id` bigint(20) UNSIGNED NOT NULL,
  `carrier_id` bigint(20) UNSIGNED NOT NULL,
  `origin_id` bigint(20) UNSIGNED NOT NULL,
  `destination_id` bigint(20) UNSIGNED NOT NULL,
  `cargo_type` varchar(255) NOT NULL,
  `weight` decimal(10,2) NOT NULL COMMENT 'Weight in kilograms',
  `volume` decimal(10,2) NOT NULL COMMENT 'Volume in cubic meters',
  `expected_departure` datetime NOT NULL,
  `expected_arrival` datetime NOT NULL,
  `estimated_arrival` datetime NOT NULL,
  `actual_departure` datetime DEFAULT NULL,
  `actual_arrival` datetime DEFAULT NULL,
  `current_status` varchar(255) NOT NULL DEFAULT 'CREATED',
  `is_delayed` tinyint(1) NOT NULL DEFAULT 0,
  `delay_hours` int(11) NOT NULL DEFAULT 0,
  `delay_severity` varchar(255) NOT NULL DEFAULT 'NONE',
  `delay_reason` text DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `shipments`
--

INSERT INTO `shipments` (`id`, `shipment_number`, `customer_id`, `carrier_id`, `origin_id`, `destination_id`, `cargo_type`, `weight`, `volume`, `expected_departure`, `expected_arrival`, `estimated_arrival`, `actual_departure`, `actual_arrival`, `current_status`, `is_delayed`, `delay_hours`, `delay_severity`, `delay_reason`, `notes`, `created_at`, `updated_at`) VALUES
(1, 'CT-202611-001', 4, 1, 1, 2, 'Komponen Otomotif & Perangkat Elektronik Industri', 24500.00, 85.00, '2026-11-06 10:02:33', '2026-11-09 10:02:33', '2026-11-10 14:02:33', '2026-11-06 10:02:33', NULL, 'IN_TRANSIT', 1, 28, 'HIGH', 'Peringatan BMKG gelombang tinggi di Laut Jawa membatasi kecepatan kapal.', 'Kontainer refrigerasi berpendingin #SMDR-88912. Muatan prioritas pabrik perakitan.', '2026-11-08 03:02:33', '2026-11-08 03:02:33'),
(2, 'CT-202611-002', 4, 2, 2, 4, 'Logistik Sembako & Bahan Pangan Nusantara', 38000.00, 120.00, '2026-11-07 10:02:33', '2026-11-10 10:02:33', '2026-11-10 10:02:33', '2026-11-07 10:02:33', NULL, 'IN_TRANSIT', 0, 0, 'NONE', NULL, 'Rute Tol Laut Koridor Timur Indonesia. Berlayar lancar sesuai jadwal.', '2026-11-08 03:02:33', '2026-11-08 03:02:33'),
(3, 'CT-202611-003', 5, 3, 1, 3, 'Produk Tekstil & Garmen Konveksi Bandung', 19200.00, 70.00, '2026-11-02 10:02:33', '2026-11-07 10:02:33', '2026-11-07 10:02:33', '2026-11-02 10:02:33', '2026-11-07 10:02:33', 'DELIVERED', 0, 0, 'NONE', NULL, 'Status terminal: Telah diterima dengan baik oleh distributor Medan.', '2026-11-08 03:02:33', '2026-11-08 03:02:33'),
(4, 'CT-202611-004', 5, 4, 5, 6, 'Modul Solar Panel & Inverter Energi Terbarukan', 15600.00, 52.00, '2026-11-09 10:02:33', '2026-11-10 10:02:33', '2026-11-10 10:02:33', NULL, NULL, 'BOOKED', 0, 0, 'NONE', NULL, 'Ekspor Kawasan Perdagangan Bebas FTZ Batam.', '2026-11-08 03:02:33', '2026-11-08 03:02:33'),
(5, 'CT-202611-005', 4, 5, 1, 7, 'Ekspor Kopi Arabika Toraja & Rempah Nusantara', 21800.00, 68.00, '2026-11-04 10:02:33', '2026-11-20 10:02:33', '2026-11-21 04:02:33', '2026-11-04 10:02:33', NULL, 'IN_TRANSIT', 1, 18, 'MEDIUM', 'Verifikasi tambahan sertifikat fitosanitari dan karantina pelabuhan.', 'Kopi mutu ekspor grade 1 specialty toraja.', '2026-11-08 03:02:33', '2026-11-08 03:02:33');

-- --------------------------------------------------------

--
-- Struktur dari tabel `shipment_exceptions`
--

CREATE TABLE `shipment_exceptions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `shipment_id` bigint(20) UNSIGNED NOT NULL,
  `exception_type` varchar(255) NOT NULL,
  `severity` varchar(255) NOT NULL DEFAULT 'MEDIUM',
  `status` varchar(255) NOT NULL DEFAULT 'OPEN',
  `description` text NOT NULL,
  `detected_at` datetime NOT NULL,
  `resolved_at` datetime DEFAULT NULL,
  `resolution_notes` text DEFAULT NULL,
  `reported_by` bigint(20) UNSIGNED DEFAULT NULL,
  `resolved_by` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `shipment_exceptions`
--

INSERT INTO `shipment_exceptions` (`id`, `shipment_id`, `exception_type`, `severity`, `status`, `description`, `detected_at`, `resolved_at`, `resolution_notes`, `reported_by`, `resolved_by`, `created_at`, `updated_at`) VALUES
(1, 1, 'WEATHER_DELAY', 'HIGH', 'INVESTIGATING', 'Peringatan Dini BMKG Maritim: Tinggi gelombang 3.0 meter di Laut Jawa Tengah memaksa rute berlayar memutar mendekati pesisir.', '2026-11-08 00:02:33', NULL, NULL, 3, NULL, '2026-11-08 03:02:33', '2026-11-08 03:02:33'),
(2, 5, 'CUSTOMS_HOLD', 'MEDIUM', 'OPEN', 'Pemeriksaan kepabeanan memerlukan kelengkapan dokumen Certificate of Origin (SKA Form A) tambahan.', '2026-11-08 04:02:33', NULL, NULL, 3, NULL, '2026-11-08 03:02:33', '2026-11-08 03:02:33');

-- --------------------------------------------------------

--
-- Struktur dari tabel `shipment_items`
--

CREATE TABLE `shipment_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `shipment_id` bigint(20) UNSIGNED NOT NULL,
  `item_name` varchar(255) NOT NULL,
  `quantity` int(11) NOT NULL DEFAULT 1,
  `weight_kg` decimal(10,2) NOT NULL DEFAULT 0.00,
  `volume_cbm` decimal(10,2) NOT NULL DEFAULT 0.00,
  `hs_code` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `shipment_items`
--

INSERT INTO `shipment_items` (`id`, `shipment_id`, `item_name`, `quantity`, `weight_kg`, `volume_cbm`, `hs_code`, `description`, `created_at`, `updated_at`) VALUES
(1, 1, 'Modul Electronic Control Unit (ECU)', 1500, 12500.00, 42.00, '8537.10', 'Kemasan anti-statis bersertifikasi ISO 9001.', '2026-11-08 03:02:33', '2026-11-08 03:02:33'),
(2, 1, 'Baterai Industri Sealed Lead Acid', 800, 12000.00, 43.00, '8507.20', 'Muatan B3 Non-Flammable sesuai regulasi Ditjen Hubla.', '2026-11-08 03:02:33', '2026-11-08 03:02:33'),
(3, 2, 'Tepung Terigu & Minyak Nabati Kemasan', 1200, 38000.00, 120.00, '1101.00', 'Standar sertifikasi pangan BPOM dan SNI.', '2026-11-08 03:02:33', '2026-11-08 03:02:33'),
(4, 3, 'Kain Katun Rayon & Pakaian Jadi', 650, 19200.00, 70.00, '5208.11', 'Karton berlabel segel barcode barcode ekspedisi.', '2026-11-08 03:02:33', '2026-11-08 03:02:33'),
(5, 4, 'Panel Surya Monocrystalline 550W', 400, 15600.00, 52.00, '8541.40', 'Petikemas berpalet kayu fumigasi standar ISPM-15.', '2026-11-08 03:02:33', '2026-11-08 03:02:33'),
(6, 5, 'Biji Kopi Hijau Arabika Toraja Organik', 360, 21800.00, 68.00, '0901.11', 'Karung goni berlapis plastik kedap GrainPro.', '2026-11-08 03:02:33', '2026-11-08 03:02:33');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tracking_events`
--

CREATE TABLE `tracking_events` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `shipment_id` bigint(20) UNSIGNED NOT NULL,
  `event_type` varchar(255) NOT NULL,
  `status` varchar(255) DEFAULT NULL,
  `location_id` bigint(20) UNSIGNED DEFAULT NULL,
  `location_name` varchar(255) DEFAULT NULL,
  `latitude` decimal(10,7) DEFAULT NULL,
  `longitude` decimal(10,7) DEFAULT NULL,
  `description` text NOT NULL,
  `occurred_at` datetime NOT NULL,
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `tracking_events`
--

INSERT INTO `tracking_events` (`id`, `shipment_id`, `event_type`, `status`, `location_id`, `location_name`, `latitude`, `longitude`, `description`, `occurred_at`, `created_by`, `created_at`, `updated_at`) VALUES
(1, 1, 'CREATED', 'CREATED', 1, 'Pelabuhan Tanjung Priok', -6.1018000, 106.8833000, 'Surat Jalan & Manifest Elektronik diterbitkan di Terminal Priok.', '2026-11-05 10:02:33', 3, '2026-11-08 03:02:33', '2026-11-08 03:02:33'),
(2, 1, 'BOOKED', 'BOOKED', 1, 'Pelabuhan Tanjung Priok', -6.1018000, 106.8833000, 'Slot kontainer dikonfirmasi pada KM Sinar Praya (Samudera Indonesia).', '2026-11-05 22:02:33', 3, '2026-11-08 03:02:33', '2026-11-08 03:02:33'),
(3, 1, 'PICKED_UP', 'PICKED_UP', 1, 'Jakarta International Container Terminal (JICT)', -6.1080000, 106.8900000, 'Peti kemas masuk pintu gerbang terminal dermaga JICT (Gate-In).', '2026-11-06 07:02:33', 3, '2026-11-08 03:02:33', '2026-11-08 03:02:33'),
(4, 1, 'DEPARTED', 'IN_TRANSIT', 1, 'Alur Pelayaran Tanjung Priok', -6.0200000, 106.9500000, 'Kapal bertolak dari dermaga Pelabuhan Tanjung Priok menuju Tanjung Perak.', '2026-11-06 10:02:33', 3, '2026-11-08 03:02:33', '2026-11-08 03:02:33'),
(5, 1, 'CHECKPOINT', 'IN_TRANSIT', NULL, 'Perairan Laut Jawa (Utara Cirebon - Tegal)', -6.4500000, 108.9200000, 'Nakhoda menurunkan kecepatan jelajah menjadi 9 knot akibat peringatan cuaca BMKG.', '2026-11-08 02:02:33', 3, '2026-11-08 03:02:33', '2026-11-08 03:02:33'),
(6, 1, 'EXCEPTION', NULL, NULL, 'Perairan Laut Jawa', -6.4500000, 108.9200000, '[GANGGUAN - CUACA BURUK BMKG] Gelombang tinggi di perairan Laut Jawa menunda kedatangan perkiraan 28 jam.', '2026-11-08 00:02:33', 3, '2026-11-08 03:02:33', '2026-11-08 03:02:33'),
(7, 2, 'CREATED', 'CREATED', 2, 'Pelabuhan Tanjung Perak', -7.1994000, 112.7336000, 'Muatan didaftarkan di Depo Petikemas Tanjung Perak.', '2026-11-06 10:02:33', 3, '2026-11-08 03:02:33', '2026-11-08 03:02:33'),
(8, 2, 'DEPARTED', 'IN_TRANSIT', 2, 'Dermaga Mirah Tanjung Perak', -7.1850000, 112.7280000, 'Kapal Meratus Kupang bertolak menuju Pelabuhan Soekarno-Hatta Makassar.', '2026-11-07 10:02:33', 3, '2026-11-08 03:02:33', '2026-11-08 03:02:33'),
(9, 2, 'CHECKPOINT', 'IN_TRANSIT', NULL, 'Alur Laut Kepulauan Selat Madura - Selat Bali', -7.5000000, 114.8000000, 'Posisi kapal terpantau satelit AIS. Kecepatan 16 knot stabil, cuaca cerah.', '2026-11-08 06:02:33', 3, '2026-11-08 03:02:33', '2026-11-08 03:02:33'),
(10, 3, 'CREATED', 'CREATED', 1, 'Pelabuhan Tanjung Priok', -6.1018000, 106.8833000, 'Penerbitan Bill of Lading domestik.', '2026-11-01 10:02:33', 2, '2026-11-08 03:02:33', '2026-11-08 03:02:33'),
(11, 3, 'DEPARTED', 'IN_TRANSIT', 1, 'Pelabuhan Tanjung Priok', -6.1018000, 106.8833000, 'Kapal KM Tanto Bersinar bertolak melintasi Selat Sunda.', '2026-11-02 10:02:33', 3, '2026-11-08 03:02:33', '2026-11-08 03:02:33'),
(12, 3, 'ARRIVED_PORT', 'IN_TRANSIT', 3, 'Pelabuhan Belawan', 3.7844000, 98.6853000, 'Kapal sandar di Dermaga Petikemas Belawan Medan.', '2026-11-07 04:02:33', 3, '2026-11-08 03:02:33', '2026-11-08 03:02:33'),
(13, 3, 'DELIVERED', 'DELIVERED', 3, 'Kawasan Industri Medan (KIM 2)', 3.6800000, 98.7100000, 'Kargo telah serah terima dan ditandatangani oleh penerima: Bapak Gunawan.', '2026-11-07 10:02:33', 3, '2026-11-08 03:02:33', '2026-11-08 03:02:33'),
(14, 4, 'CREATED', 'CREATED', 5, 'Pelabuhan Batu Ampar', 1.1567000, 104.0042000, 'Pendaftaran kargo di Pelabuhan Batu Ampar Batam.', '2026-11-08 04:02:33', 3, '2026-11-08 03:02:33', '2026-11-08 03:02:33'),
(15, 4, 'BOOKED', 'BOOKED', 5, 'Pelabuhan Batu Ampar', 1.1567000, 104.0042000, 'Slot feeder berlayar terpesan pada tongkang SPIL Express 02.', '2026-11-08 09:02:33', 3, '2026-11-08 03:02:33', '2026-11-08 03:02:33'),
(16, 5, 'CREATED', 'CREATED', 1, 'Pelabuhan Tanjung Priok', -6.1018000, 106.8833000, 'Pendaftaran kargo ekspor dan karantina pertanian.', '2026-11-03 10:02:33', 3, '2026-11-08 03:02:33', '2026-11-08 03:02:33'),
(17, 5, 'DEPARTED', 'IN_TRANSIT', 1, 'Terminal Internasional Priok', -6.1018000, 106.8833000, 'Kapal bertolak menuju pelabuhan transshipment.', '2026-11-04 10:02:33', 3, '2026-11-08 03:02:33', '2026-11-08 03:02:33'),
(18, 5, 'CHECKPOINT', 'IN_TRANSIT', NULL, 'Selat Malaka Koridor Internasional', 2.2000000, 102.1000000, 'Pemeriksaan rutin kepabeanan jalur ekspor.', '2026-11-08 04:02:33', 3, '2026-11-08 03:02:33', '2026-11-08 03:02:33'),
(19, 5, 'EXCEPTION', NULL, NULL, 'Pospam Bea Cukai Selat Malaka', 2.2000000, 102.1000000, '[GANGGUAN - TAHAN BEA CUKAI] Klarifikasi dokumen karantina ekspor. ETA mundur 18 jam.', '2026-11-08 04:02:33', 3, '2026-11-08 03:02:33', '2026-11-08 03:02:33');

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role` varchar(255) NOT NULL DEFAULT 'customer',
  `phone` varchar(255) DEFAULT NULL,
  `company_name` varchar(255) DEFAULT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `role`, `phone`, `company_name`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'alfariz', 'alfariz@gmail.com', NULL, '$2y$12$/OTjx3rprr5ZEbCivsOuZewfhsOFKa4T8JXF5FrjzKjSMCLugtUGC', 'customer', '0882017075201', 'PT. 5audara', NULL, '2026-11-08 10:38:49', '2026-11-08 10:38:49'),
(2, 'Khadavi (Admin)', 'admin@cargotrace.com', NULL, '$2y$12$ZMU5VyYywdb.QjvPhIx.xOJ1/wvkctNXH2nR4gLZK59vRbU6d7cJy', 'admin', '+62 811-9988-771', 'CargoTrace Indonesia Headquarter', NULL, '2026-11-08 03:02:32', '2026-11-08 03:02:32'),
(3, 'khadavi adiaksa (Operator)', 'operator@cargotrace.com', NULL, '$2y$12$ubwYRBCW6DMxC6ys5hbkZOMLgaM/qmbiR7FBUr4.zVVPl9cVaDhnO', 'operator', '+62 811-2233-441', 'Terminal Petikemas Tanjung Priok', NULL, '2026-11-08 03:02:32', '2026-11-08 03:02:32'),
(4, 'PT Nusantara Makmur Sentosa', 'customer@globaltrade.com', NULL, '$2y$12$2jaePa9KHhKRLqW96iiLMOHreO/a82IV6nMw97Kd3Qr4FEmTFdK16', 'customer', '+62 812-3456-7890', 'PT Nusantara Makmur Sentosa Tbk', NULL, '2026-11-08 03:02:32', '2026-11-08 03:02:32'),
(5, 'CV Indo Kargo Pasifik', 'customer2@pacificlogistics.com', NULL, '$2y$12$RF6oDdTi..ED9lS6DI2Dje6rP.tKh8pkH4j64/btH/ZG9myGPC33q', 'customer', '+62 813-9876-5432', 'CV Indo Kargo Pasifik Jaya', NULL, '2026-11-08 03:02:33', '2026-11-08 03:02:33'),
(6, 'al', 'al123@gmail.com', NULL, '$2y$12$.NCOCOa4KBWWCitelq6.oeKL3rlDLZG0Jg3VFmdsvCVnXoUDvMuau', 'customer', '0882017075201', 'PT. 5audara', NULL, '2026-11-08 04:22:06', '2026-11-08 04:22:06');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `audit_logs`
--
ALTER TABLE `audit_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `audit_logs_user_id_foreign` (`user_id`),
  ADD KEY `audit_logs_action_index` (`action`),
  ADD KEY `audit_logs_entity_type_index` (`entity_type`),
  ADD KEY `audit_logs_entity_id_index` (`entity_id`);

--
-- Indeks untuk tabel `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`);

--
-- Indeks untuk tabel `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`);

--
-- Indeks untuk tabel `carriers`
--
ALTER TABLE `carriers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `carriers_code_unique` (`code`);

--
-- Indeks untuk tabel `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indeks untuk tabel `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indeks untuk tabel `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `locations`
--
ALTER TABLE `locations`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `locations_code_unique` (`code`);

--
-- Indeks untuk tabel `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `notifications_user_id_foreign` (`user_id`),
  ADD KEY `notifications_shipment_id_foreign` (`shipment_id`),
  ADD KEY `notifications_is_read_index` (`is_read`);

--
-- Indeks untuk tabel `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indeks untuk tabel `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`),
  ADD KEY `personal_access_tokens_expires_at_index` (`expires_at`);

--
-- Indeks untuk tabel `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indeks untuk tabel `shipments`
--
ALTER TABLE `shipments`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `shipments_shipment_number_unique` (`shipment_number`),
  ADD KEY `shipments_customer_id_foreign` (`customer_id`),
  ADD KEY `shipments_carrier_id_foreign` (`carrier_id`),
  ADD KEY `shipments_origin_id_foreign` (`origin_id`),
  ADD KEY `shipments_destination_id_foreign` (`destination_id`),
  ADD KEY `shipments_current_status_index` (`current_status`),
  ADD KEY `shipments_is_delayed_index` (`is_delayed`);

--
-- Indeks untuk tabel `shipment_exceptions`
--
ALTER TABLE `shipment_exceptions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `shipment_exceptions_shipment_id_foreign` (`shipment_id`),
  ADD KEY `shipment_exceptions_reported_by_foreign` (`reported_by`),
  ADD KEY `shipment_exceptions_resolved_by_foreign` (`resolved_by`),
  ADD KEY `shipment_exceptions_exception_type_index` (`exception_type`),
  ADD KEY `shipment_exceptions_status_index` (`status`);

--
-- Indeks untuk tabel `shipment_items`
--
ALTER TABLE `shipment_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `shipment_items_shipment_id_foreign` (`shipment_id`);

--
-- Indeks untuk tabel `tracking_events`
--
ALTER TABLE `tracking_events`
  ADD PRIMARY KEY (`id`),
  ADD KEY `tracking_events_shipment_id_foreign` (`shipment_id`),
  ADD KEY `tracking_events_location_id_foreign` (`location_id`),
  ADD KEY `tracking_events_created_by_foreign` (`created_by`),
  ADD KEY `tracking_events_event_type_index` (`event_type`),
  ADD KEY `tracking_events_occurred_at_index` (`occurred_at`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`),
  ADD KEY `users_role_index` (`role`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `audit_logs`
--
ALTER TABLE `audit_logs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT untuk tabel `carriers`
--
ALTER TABLE `carriers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT untuk tabel `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `locations`
--
ALTER TABLE `locations`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT untuk tabel `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT untuk tabel `notifications`
--
ALTER TABLE `notifications`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `shipments`
--
ALTER TABLE `shipments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT untuk tabel `shipment_exceptions`
--
ALTER TABLE `shipment_exceptions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `shipment_items`
--
ALTER TABLE `shipment_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT untuk tabel `tracking_events`
--
ALTER TABLE `tracking_events`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `audit_logs`
--
ALTER TABLE `audit_logs`
  ADD CONSTRAINT `audit_logs_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Ketidakleluasaan untuk tabel `notifications`
--
ALTER TABLE `notifications`
  ADD CONSTRAINT `notifications_shipment_id_foreign` FOREIGN KEY (`shipment_id`) REFERENCES `shipments` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `notifications_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `shipments`
--
ALTER TABLE `shipments`
  ADD CONSTRAINT `shipments_carrier_id_foreign` FOREIGN KEY (`carrier_id`) REFERENCES `carriers` (`id`),
  ADD CONSTRAINT `shipments_customer_id_foreign` FOREIGN KEY (`customer_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `shipments_destination_id_foreign` FOREIGN KEY (`destination_id`) REFERENCES `locations` (`id`),
  ADD CONSTRAINT `shipments_origin_id_foreign` FOREIGN KEY (`origin_id`) REFERENCES `locations` (`id`);

--
-- Ketidakleluasaan untuk tabel `shipment_exceptions`
--
ALTER TABLE `shipment_exceptions`
  ADD CONSTRAINT `shipment_exceptions_reported_by_foreign` FOREIGN KEY (`reported_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `shipment_exceptions_resolved_by_foreign` FOREIGN KEY (`resolved_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `shipment_exceptions_shipment_id_foreign` FOREIGN KEY (`shipment_id`) REFERENCES `shipments` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `shipment_items`
--
ALTER TABLE `shipment_items`
  ADD CONSTRAINT `shipment_items_shipment_id_foreign` FOREIGN KEY (`shipment_id`) REFERENCES `shipments` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `tracking_events`
--
ALTER TABLE `tracking_events`
  ADD CONSTRAINT `tracking_events_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `tracking_events_location_id_foreign` FOREIGN KEY (`location_id`) REFERENCES `locations` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `tracking_events_shipment_id_foreign` FOREIGN KEY (`shipment_id`) REFERENCES `shipments` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
