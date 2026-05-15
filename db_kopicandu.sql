-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: May 14, 2026 at 04:14 PM
-- Server version: 8.0.30
-- PHP Version: 8.3.29

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_kopicandu`
--

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `galleries`
--

CREATE TABLE `galleries` (
  `id` bigint UNSIGNED NOT NULL,
  `judul` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `gambar` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `galleries`
--

INSERT INTO `galleries` (`id`, `judul`, `gambar`, `created_at`, `updated_at`) VALUES
(2, 'Our Grand Opening At Belengguk Point', 'galleries/39Gx8dhnT3TiAj8LmQc0d0xUXMHwrA1Dvm7yikBl.jpg', '2026-05-14 08:25:23', '2026-05-14 08:28:36'),
(3, 'Our Business Hours', 'galleries/FcEPcd2mPqGJISA8w2OrrOlQ4YwZp8RlTH9adUaT.jpg', '2026-05-14 08:26:20', '2026-05-14 08:26:20'),
(4, 'A Beautiful Night At Belengguk Point', 'galleries/EKRHnUoQvnQPuUvL17y8Q8rq1sTTMYLcTapxIoxK.jpg', '2026-05-14 08:26:46', '2026-05-14 09:05:56'),
(5, 'Come and Visit Us', 'galleries/3SwTUWSispxSlgazNqHoTc4VA2PEa6gj1gmEodTm.jpg', '2026-05-14 08:27:22', '2026-05-14 08:27:22');

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` smallint UNSIGNED NOT NULL,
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
(4, '2026_05_13_195411_create_products_table', 1),
(5, '2026_05_13_195418_create_galleries_table', 1);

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
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` bigint UNSIGNED NOT NULL,
  `nama_produk` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `harga` int NOT NULL,
  `deskripsi` text COLLATE utf8mb4_unicode_ci,
  `gambar` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `nama_produk`, `harga`, `deskripsi`, `gambar`, `created_at`, `updated_at`) VALUES
(2, 'Americcano', 10000, 'Americano merupakan minuman kopi hitam yang dibuat dari perpaduan espresso dan air panas sehingga menghasilkan rasa kopi yang kuat namun tetap ringan diminum. Menu ini cocok bagi pecinta kopi dengan cita rasa pahit alami dan aroma kopi yang khas.', 'products/wrYF7gaSkUpYnXZpBVBoQtXVSRvd8MjwH7ZpQ1lN.jpg', '2026-05-14 07:42:52', '2026-05-14 07:42:52'),
(3, 'Coffee Latte', 13000, 'Coffee Latte adalah kombinasi espresso dengan susu creamy yang menghasilkan rasa lembut dan seimbang. Minuman ini memiliki tekstur halus dengan rasa kopi yang tidak terlalu kuat sehingga cocok untuk semua kalangan.', 'products/nqgZJPwcKYkomHL8V0sKNqXg0nLwLG0FryRpg3GT.png', '2026-05-14 07:43:52', '2026-05-14 07:43:52'),
(5, 'Gula Aren', 15000, 'Gula Aren menghadirkan perpaduan kopi susu dengan manis alami dari gula aren. Rasanya creamy, legit, dan memiliki aroma khas gula aren yang membuat minuman ini terasa lebih hangat dan nikmat.', 'products/E8rIjHg3RTCvwGVMi7cpNUXrFrOogu0P9NFGTXSs.png', '2026-05-14 07:46:08', '2026-05-14 07:46:08'),
(6, 'Butterscotch', 18000, 'Butterscotch merupakan minuman kopi dengan tambahan sirup butterscotch yang memberikan rasa manis karamel dan creamy. Menu ini cocok untuk pecinta kopi manis dengan sensasi lembut dan aroma caramel yang khas.', 'products/mqsZbRiBWP3CJDoMRyMpXsPehKvbUoPMYiRcL1G4.png', '2026-05-14 07:46:29', '2026-05-14 07:46:29'),
(7, 'Caramel Latte', 18000, 'Caramel Latte memadukan espresso, susu, dan sirup karamel sehingga menghasilkan rasa manis yang lembut dengan aroma caramel yang menggoda. Minuman ini cocok dinikmati saat santai maupun menemani aktivitas sehari-hari.', 'products/CVY5IKagICHYJFWMs6ioZdJGMWtdKELxgsfuNIGP.png', '2026-05-14 07:47:16', '2026-05-14 07:47:16'),
(9, 'Kopi Susu Candu', 18000, 'Kopi Susu Candu adalah signature drink dengan perpaduan kopi pilihan dan susu creamy yang menghasilkan rasa manis, lembut, dan nagih. Menu ini menjadi favorit karena cita rasanya yang khas dan mudah dinikmati.', 'products/xFbozG8xZY2owX1yOperUWTrbPaJFhKs9ueTpMl9.png', '2026-05-14 07:48:52', '2026-05-14 07:48:52'),
(10, 'Kopi Susu Merindu', 18000, 'Kopi Susu Merindu menghadirkan perpaduan kopi susu dengan rasa yang lembut dan aroma kopi yang menenangkan. Minuman ini cocok untuk dinikmati saat bersantai karena memberikan sensasi hangat dan nyaman di setiap tegukan.', 'products/ZvQ7IU3lycjISXMFARun5AYtMDd2EishAjtnFyzw.png', '2026-05-14 07:49:21', '2026-05-14 07:49:21'),
(11, 'Chocolate', 10000, 'Coklat merupakan minuman manis dengan rasa coklat yang creamy dan lembut. Cocok dinikmati oleh pecinta minuman manis karena memberikan sensasi hangat dan rasa coklat yang kaya di setiap tegukan.', 'products/HRKyn0bJNrxgaWHDViSeu8foas9Bg04B8VoDzQNa.png', '2026-05-14 07:51:15', '2026-05-14 08:39:30'),
(12, 'Matcha', 10000, 'Matcha adalah minuman berbahan dasar teh hijau khas Jepang dengan rasa lembut dan aroma yang khas. Perpaduan rasa creamy dan sedikit pahit membuat minuman ini terasa segar dan menenangkan.', 'products/neHimij7xawITsd3elL3RTuELJVJm6RnO9p5rZ70.jpg', '2026-05-14 07:51:37', '2026-05-14 07:51:37'),
(13, 'Red Velvet', 10000, 'Red Velvet memiliki rasa manis creamy dengan aroma khas red velvet yang lembut. Warna merah yang menarik serta rasa yang unik membuat minuman ini cocok untuk dinikmati saat santai.', 'products/5DqgPWoJIZYfslnoXef8cyg39ot729zeO7wIRCtI.png', '2026-05-14 07:51:55', '2026-05-14 07:51:55'),
(14, 'Mango', 10000, 'Mango merupakan minuman segar dengan rasa manis alami buah mangga. Sensasi dingin dan rasa buah yang menyegarkan membuat menu ini cocok diminum saat cuaca panas.', 'products/G7YCABVUSLeJpbwrqJj5KWpCYPCMdBfUXFM2ZVe0.png', '2026-05-14 07:52:19', '2026-05-14 07:52:19'),
(15, 'Lechie Tea', 5000, 'Lechie Tea adalah perpaduan teh segar dengan rasa manis dan aroma khas leci. Minuman ini memberikan sensasi ringan, harum, dan menyegarkan untuk menemani waktu santai.', 'products/CPuDZPvKZfnVTZBvWDDp9ZQk07PmI5lC0G4cmtip.png', '2026-05-14 07:52:41', '2026-05-14 07:52:41'),
(16, 'Lemon Tea', 5000, 'Lemon Tea menghadirkan perpaduan teh dan lemon segar dengan rasa manis serta sedikit asam yang menyegarkan. Cocok diminum untuk melepas dahaga dan memberikan sensasi fresh sepanjang hari.', 'products/Y6Iu3fnJcVsfKJXRDZti48qbYIh75tO0Yii4YsY7.jpg', '2026-05-14 07:53:01', '2026-05-14 07:53:01');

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
('BRhpddHbz66VzpdAFUOZZS2JooARxuUp6VVpfVm7', 2, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiJaWVczUXlJaDBvc3plZmhMUXFxZFlKeFdUUHE1TUpiMFRoOU1ubUhBIiwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119LCJfcHJldmlvdXMiOnsidXJsIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDBcL2dhbGVyaSIsInJvdXRlIjpudWxsfSwibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiOjJ9', 1778774761);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` enum('admin','public') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'public',
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `role`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(2, 'Admin', 'admin@gmail.com', 'admin', NULL, '$2y$12$mb3gDyWTUMu5EYEwmaG4Z.gNlbZ6Sdm98vdipXnsva0/oKihJkdFa', NULL, '2026-05-13 20:27:29', '2026-05-13 13:27:44');

--
-- Indexes for dumped tables
--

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
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`),
  ADD KEY `failed_jobs_connection_queue_failed_at_index` (`connection`,`queue`,`failed_at`);

--
-- Indexes for table `galleries`
--
ALTER TABLE `galleries`
  ADD PRIMARY KEY (`id`);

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
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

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
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `galleries`
--
ALTER TABLE `galleries`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
