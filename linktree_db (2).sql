-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 07, 2026 at 11:09 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `linktree_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `email` varchar(150) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `status` tinyint(4) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `name`, `email`, `password`, `status`, `created_at`) VALUES
(1, 'Super Admin', 'admin@gmail.com', '$2y$10$kcM0KppWUMICyUaqkTi.1.dwflSOI.ukElxnbgFy8MCkxxThVnsny', 1, '2026-01-01 13:26:21');

-- --------------------------------------------------------

--
-- Table structure for table `admin_logs`
--

CREATE TABLE `admin_logs` (
  `id` int(11) NOT NULL,
  `admin_id` int(11) DEFAULT NULL,
  `action` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `leads`
--

CREATE TABLE `leads` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `email` varchar(150) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `message` text DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `is_spam` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `leads`
--

INSERT INTO `leads` (`id`, `user_id`, `name`, `email`, `phone`, `message`, `ip_address`, `created_at`, `is_spam`) VALUES
(1, 5, 'prem patil', 'prem@gmail.com', '7267564323', 'hello dear', '::1', '2026-01-06 10:19:26', 0),
(2, 5, 'esha sharma', 'esha@gmail.com', '', 'hello \r\n', '::1', '2026-01-06 11:10:48', 0),
(3, 5, 'radha patil', 'radha@gmail.com', '7634323423', 'today meeting\r\n', '::1', '2026-01-06 11:11:19', 0),
(4, 5, 'prem patil', 'prem@gmail.com', '9845432343', 'ok pooja\r\n', '::1', '2026-01-06 11:11:42', 0),
(5, 5, 'karan kale', 'karan@gmail.com', '9834332223', 'help me\r\n', '::1', '2026-01-06 11:13:09', 0),
(6, 5, 'seema pawar', 'seema@gmail.com', '8945432343', 'visit my web\r\n', '::1', '2026-01-06 11:13:37', 0),
(7, 1, 'krishna pimparwar', 'krishna@gmail.com', '9612345678', 'hi  i am krishna ', '::1', '2026-01-06 11:23:07', 0),
(8, 2, 'kiran deshmukh', 'kiran@gmail.com', '8976456372', 'ok\r\n', '::1', '2026-01-06 12:39:41', 0);

-- --------------------------------------------------------

--
-- Table structure for table `qr_scans`
--

CREATE TABLE `qr_scans` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `scanned_url` varchar(255) DEFAULT NULL,
  `ip_address` varchar(50) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `scanned_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `username` varchar(100) DEFAULT NULL,
  `email` varchar(150) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `status` tinyint(4) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `username`, `email`, `password`, `status`, `created_at`) VALUES
(1, 'anal gore', 'anal_gore', 'anal@gmail.com', '$2y$10$T78zSz0wciVmWTwlAV06ReqDa.E.k0En4QlYLWNr6xLccqiTUsUFi', 1, '2026-01-02 06:47:08'),
(2, 'Ramesh Yadav', 'ramesh_yadav', 'ramesh@gmail.com', '$2y$10$DmbEtkm4FTLbHG/CsIJt3O1KEHZTYzskO3kceI40.8EFQPU.M4UeW', 1, '2026-01-02 07:04:37'),
(3, 'ram gore', 'ram_gore', 'ram@gmail.com', '$2y$10$tvLW5xCj1FmC/QGu5D6LSeO8hFRoVdcT5iQWM8VgcZ8E1urPCcVCu', 1, '2026-01-03 05:56:16'),
(5, 'pooja patil', 'pooja_patil', 'pooja@gmail.com', '$2y$10$E0KrWS0qvnNuMyzkF1UVRuoHRQUUVtjuSGSsb2txFtEXU2cWLxqHS', 1, '2026-01-05 05:10:31');

-- --------------------------------------------------------

--
-- Table structure for table `user_links`
--

CREATE TABLE `user_links` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `title` varchar(100) DEFAULT NULL,
  `icon` varchar(50) DEFAULT NULL,
  `url` varchar(255) DEFAULT NULL,
  `position` int(11) DEFAULT 1,
  `is_active` tinyint(4) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `click_count` int(11) DEFAULT 0,
  `last_clicked` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user_links`
--

INSERT INTO `user_links` (`id`, `user_id`, `title`, `icon`, `url`, `position`, `is_active`, `created_at`, `click_count`, `last_clicked`) VALUES
(2, 1, 'youtube', NULL, 'https://youtu.be/F9gq_0HXoRI?si=h3CflLsojXtfdk6P', 3, 1, '2026-01-02 12:18:46', 0, NULL),
(3, 1, 'whatapps', NULL, 'https://wa.me/919876543210', 1, 1, '2026-01-02 12:20:02', 0, NULL),
(4, 1, 'website', 'link', 'http://theautomateapp.com/', 2, 1, '2026-01-03 05:44:49', 1, '2026-01-05 12:02:03'),
(5, 3, 'twitters', 'twitter', 'https://x.com/stillgray/status/1636871484403761152', 1, 1, '2026-01-03 06:00:53', 0, NULL),
(6, 3, 'youtube', 'youtube', 'https://youtu.be/F9gq_0HXoRI?si=h3CflLsojXtfdk6P', 2, 1, '2026-01-03 06:44:06', 0, NULL),
(7, 2, 'insta', 'instagram', 'https://www.instagram.com/ram_yadav1111/?hl=en', 1, 1, '2026-01-03 11:05:19', 0, NULL),
(8, 2, 'facebook', 'facebook', 'https://www.facebook.com/public/Ram-Yadav/', 2, 1, '2026-01-03 11:05:55', 0, NULL),
(9, 2, 'twitter', 'twitter', 'https://twitter.com/ramyadav_', 3, 1, '2026-01-03 11:09:11', 1, '2026-01-05 14:17:11'),
(10, 5, 'facebook', 'facebook', 'https://www.facebook.com/pooja8912/', 1, 1, '2026-01-05 05:12:52', 1, '2026-01-05 14:17:26'),
(11, 5, 'instagram', 'instagram', 'https://www.instagram.com/impoojapatil_/', 2, 1, '2026-01-05 05:14:13', 1, '2026-01-05 14:17:30');

-- --------------------------------------------------------

--
-- Table structure for table `user_profiles`
--

CREATE TABLE `user_profiles` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `display_name` varchar(100) DEFAULT NULL,
  `bio` text DEFAULT NULL,
  `profile_image` varchar(255) DEFAULT NULL,
  `cover_image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `lead_form_enabled` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user_profiles`
--

INSERT INTO `user_profiles` (`id`, `user_id`, `display_name`, `bio`, `profile_image`, `cover_image`, `created_at`, `lead_form_enabled`) VALUES
(1, 1, 'anal gore', 'Polished, realistic UI suitable for a real SaaS product', '1767356204_ben-den-engelsen-eNyXK17so6A-unsplash.jpg', '1767358115_cover_ben-den-engelsen-eNyXK17so6A-unsplash.jpg', '2026-01-02 11:10:05', 1),
(2, 3, 'ram gore', 'Code. Automate. Innovate. AI • Automation • Development Let’s build the future ↓ I’m a passionate developer with a strong focus on crafting', '1767419984_them-snapshots-Tp0DalYO_2U-unsplash.jpg', '1767419984_cover_sherry-christian-8Myh76_3M2U-unsplash.jpg', '2026-01-03 05:59:44', 1),
(3, 2, 'ramesh', '🌟 Welcome to my little corner of the internet!   💻 Tech enthusiast | 🎨 Creative soul   📌 Sharing my projects, socials, and favorite links   👇 Check out everything below!', '1767438202_mijanur-rahman-niloy-zwwFxPiZBuk-unsplash.jpg', '1767438204_cover_josh-berquist-_4sWbzH5fp8-unsplash.jpg', '2026-01-03 11:03:24', 1),
(4, 5, 'pooja patil', 'Just a girl with big dreams & a kind heart ✨  Living my best life 💖  Smiling through everything 😊  Chasing sunsets & dreams 🌅', '1767589934_anway-pawar-IqdXalnpt2o-unsplash.jpg', '1767589934_cover_happy-surani-xussNdYVeys-unsplash.jpg', '2026-01-05 05:12:14', 1);

-- --------------------------------------------------------

--
-- Table structure for table `user_promotions`
--

CREATE TABLE `user_promotions` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `action_link` varchar(255) DEFAULT NULL,
  `button_text` varchar(50) DEFAULT 'View',
  `type` enum('product','video','service','offer') DEFAULT 'product',
  `is_active` tinyint(1) DEFAULT 1,
  `position` int(11) DEFAULT 0,
  `clicks` int(11) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user_promotions`
--

INSERT INTO `user_promotions` (`id`, `user_id`, `title`, `description`, `image`, `action_link`, `button_text`, `type`, `is_active`, `position`, `clicks`, `created_at`) VALUES
(2, 1, 'Peacock Decorative ', 'Urli Bowl Handcrafted Bowl for Floating Flowers T Light Candle for Home and Diwali Gift -7 ', '1767765747_1.webp', 'https://amzn.in/d/cr4m8AXq', 'buy now', 'product', 1, 0, 0, '2026-01-07 06:02:27');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `admin_logs`
--
ALTER TABLE `admin_logs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `leads`
--
ALTER TABLE `leads`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `qr_scans`
--
ALTER TABLE `qr_scans`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `user_links`
--
ALTER TABLE `user_links`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `user_profiles`
--
ALTER TABLE `user_profiles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `user_id` (`user_id`);

--
-- Indexes for table `user_promotions`
--
ALTER TABLE `user_promotions`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `admin_logs`
--
ALTER TABLE `admin_logs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `leads`
--
ALTER TABLE `leads`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `qr_scans`
--
ALTER TABLE `qr_scans`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `user_links`
--
ALTER TABLE `user_links`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `user_profiles`
--
ALTER TABLE `user_profiles`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `user_promotions`
--
ALTER TABLE `user_promotions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
