-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 08, 2026 at 07:04 AM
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
-- Database: `siseruft`
--

-- --------------------------------------------------------

--
-- Table structure for table `bookings`
--

CREATE TABLE `bookings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `room_id` bigint(20) UNSIGNED NOT NULL,
  `booking_code` varchar(255) NOT NULL,
  `purpose` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `booking_date` date NOT NULL,
  `start_time` time NOT NULL,
  `end_time` time NOT NULL,
  `attendees` int(11) NOT NULL DEFAULT 1,
  `status` enum('pending','approved','rejected','cancelled') NOT NULL DEFAULT 'pending',
  `admin_notes` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `bookings`
--

INSERT INTO `bookings` (`id`, `user_id`, `room_id`, `booking_code`, `purpose`, `description`, `booking_date`, `start_time`, `end_time`, `attendees`, `status`, `admin_notes`, `created_at`, `updated_at`) VALUES
(1, 2, 1, 'BK-20260523-4508', 'Kuliah Pengganti', 'Deskripsi kegiatan 1', '2026-05-24', '08:00:00', '10:00:00', 15, 'approved', NULL, '2026-05-23 11:42:03', '2026-05-23 11:42:03'),
(2, 3, 2, 'BK-20260523-5167', 'Rapat Organisasi', 'Deskripsi kegiatan 2', '2026-05-25', '10:00:00', '12:00:00', 18, 'approved', NULL, '2026-05-23 11:42:03', '2026-05-23 11:42:03'),
(3, 4, 3, 'BK-20260523-59F7', 'Seminar', 'Deskripsi kegiatan 3', '2026-05-26', '12:00:00', '14:00:00', 13, 'rejected', 'Dokumen Tidak Lengkap', '2026-05-23 11:42:03', '2026-05-23 11:48:33'),
(6, 4, 1, 'BK-20260523-7DB7', 'Kuliah Pengganti', 'Deskripsi kegiatan 6', '2026-05-28', '08:00:00', '10:00:00', 11, 'approved', NULL, '2026-05-23 11:42:03', '2026-05-23 11:42:03'),
(7, 3, 1, 'BK-20260523-09DE', 'Rapat Hima', NULL, '2026-05-25', '08:00:00', '10:00:00', 30, 'approved', NULL, '2026-05-23 11:46:58', '2026-05-23 11:47:37'),
(8, 5, 1, 'BK-20260523-229D', 'Seminar', NULL, '2026-05-25', '10:01:00', '11:00:00', 35, 'approved', NULL, '2026-05-23 11:51:48', '2026-05-23 11:52:05'),
(9, 2, 1, 'BK-20260525-CCAA', 'Kuliah Pengganti', 'Kuliah pengganti mata kuliah PemWeb', '2026-05-28', '10:01:00', '12:00:00', 33, 'approved', NULL, '2026-05-25 00:06:04', '2026-05-25 00:06:41'),
(10, 2, 1, 'BK-20260601-02AD', 'Rapat Hima', 'Rapat IFest', '2026-06-02', '08:00:00', '10:00:00', 40, 'approved', NULL, '2026-06-01 08:51:33', '2026-06-01 08:57:15'),
(11, 7, 1, 'BK-20260601-8756', 'Seminar Fotografi', 'Seminar Fotografi', '2026-06-03', '08:00:00', '10:00:00', 40, 'rejected', 'Fotografi Di Taman FKIP aja', '2026-06-01 08:56:32', '2026-06-01 08:57:40'),
(12, 2, 1, 'BK-20260608-3575', 'Presentasi PemWeb', NULL, '2026-06-08', '12:00:00', '14:00:00', 33, 'approved', NULL, '2026-06-07 19:58:34', '2026-06-07 19:59:21');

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
(1, '2024_01_01_000000_create_users_table', 1),
(2, '2024_01_01_000001_create_rooms_table', 1),
(3, '2024_01_01_000002_create_bookings_table', 1);

-- --------------------------------------------------------

--
-- Table structure for table `rooms`
--

CREATE TABLE `rooms` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `code` varchar(255) NOT NULL,
  `type` varchar(255) NOT NULL,
  `capacity` int(11) NOT NULL,
  `description` text DEFAULT NULL,
  `location` varchar(255) NOT NULL,
  `facilities` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`facilities`)),
  `status` enum('available','maintenance','inactive') NOT NULL DEFAULT 'available',
  `image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `rooms`
--

INSERT INTO `rooms` (`id`, `name`, `code`, `type`, `capacity`, `description`, `location`, `facilities`, `status`, `image`, `created_at`, `updated_at`) VALUES
(1, 'Kelas FT401', 'FT401', 'classroom', 40, 'Ruang kelas standar dengan fasilitas lengkap.', 'Lantai 4', '[\"Proyektor\",\"AC\",\"Papan Tulis\",\"WiFi\"]', 'available', NULL, '2026-05-23 11:42:03', '2026-05-24 23:44:38'),
(2, 'Kelas FT402', 'FT402', 'classroom', 35, 'Ruang kelas standar dengan fasilitas lengkap.', 'Lantai 4', '[\"Proyektor\",\"AC\",\"Papan Tulis\",\"WiFi\"]', 'available', NULL, '2026-05-23 11:42:03', '2026-05-24 23:45:23'),
(3, 'Lab FTTI1', 'FTTI1', 'lab', 30, 'Lab komputer dengan 30 unit PC spesifikasi tinggi.', 'Lantai 2', '[\"Proyektor\",\"AC\",\"Papan Tulis\",\"WiFi\"]', 'available', NULL, '2026-05-23 11:42:03', '2026-05-24 23:45:55');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `nim_nip` varchar(255) DEFAULT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `role` enum('admin','user') NOT NULL DEFAULT 'user',
  `department` varchar(255) DEFAULT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `nim_nip`, `phone`, `role`, `department`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Administrator', 'admin@uhamka.ac.id', 'ADMIN001', '081234567890', 'admin', 'IT Department', NULL, '$2y$12$TXIM3JwauKn/5js7x4USfuFEUM93MeLD9YJ6Ft7J7UMuo3m1ycfpm', NULL, '2026-05-23 11:42:02', '2026-05-23 11:42:02'),
(2, 'Perdylasta', 'perdylasta@uhamka.ac.id', '2403015006', '085029859734', 'user', 'Teknik Informatika', NULL, '$2y$12$uS4q3wkRifHL6KJRoC9f4Ozud3adR/leUhCPHSNjR24lKLf84RhsC', NULL, '2026-05-23 11:42:03', '2026-05-23 11:42:03'),
(3, 'Rahmawati Fauziah', 'rahmawati@uhamka.ac.id', '2403015103', '088990798365', 'user', 'Teknik Informatika', NULL, '$2y$12$/YwizEyn85jb131AtWfAW.dHSRbHE3TmiVijEBw4czFA1rkeHcikq', NULL, '2026-05-23 11:42:03', '2026-05-23 11:42:03'),
(4, 'Aan', 'aan@uhamka.ac.id', '2403015013', '087802521913', 'user', 'Teknik Informatika', NULL, '$2y$12$q8bbtHlzIEY6/Kf3gVBct.XfANT0GDbbRLOkvw8ZElc5uRW7k7j/e', NULL, '2026-05-23 11:42:03', '2026-05-23 11:42:03'),
(5, 'Taufik Hidayat', 'tfkhdyt@uhamka.ac.id', '2403015010', '088888888888', 'user', 'Teknik Informatika', NULL, '$2y$12$ginqnBL7uJJfSLTv8QbgjOgCfiOdbkoVTLBKCFOxtvmquBROWHQsC', NULL, '2026-05-23 11:50:33', '2026-05-23 11:50:33'),
(6, 'Farhan', 'farhan@uhamka.ac.id', '2403015200', '088888888888', 'user', 'Teknik Informatika', NULL, '$2y$12$7v8knAsxk52NLUJwOJWePucyNqDp2VKzQ9.C/.KaxiUEBJske32ma', NULL, '2026-05-24 04:36:43', '2026-05-24 04:36:43'),
(7, 'Muhammad Rafif Abdillah', 'rafif@uhamka.ac.id', '2403015086', '112', 'user', 'Teknik Informatika', NULL, '$2y$12$4PzFHu6faMI5Akm/oNlxougN0vRAIOh6f4xDZ348K.jK/DmVlQEnq', NULL, '2026-06-01 08:54:52', '2026-06-01 08:54:52'),
(8, 'Muhammad Wildan Faiz', 'wildan@uhamka.ac.id', '2403015078', '087856481593', 'user', 'Teknik Informatika', NULL, '$2y$12$v.t3h0e8Cz.NlJpgsa3hwuO8x7ymltlDSh3QBWVWgXNIPIiL5WMEO', NULL, '2026-06-07 19:50:51', '2026-06-07 19:50:51');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `bookings`
--
ALTER TABLE `bookings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `bookings_booking_code_unique` (`booking_code`),
  ADD KEY `bookings_user_id_foreign` (`user_id`),
  ADD KEY `bookings_room_id_foreign` (`room_id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `rooms`
--
ALTER TABLE `rooms`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `rooms_code_unique` (`code`);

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
-- AUTO_INCREMENT for table `bookings`
--
ALTER TABLE `bookings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `rooms`
--
ALTER TABLE `rooms`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `bookings`
--
ALTER TABLE `bookings`
  ADD CONSTRAINT `bookings_room_id_foreign` FOREIGN KEY (`room_id`) REFERENCES `rooms` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `bookings_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
