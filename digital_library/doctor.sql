-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 29, 2026 at 12:32 PM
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
-- Database: `doctor`
--

-- --------------------------------------------------------

--
-- Table structure for table `about_icon`
--

CREATE TABLE `about_icon` (
  `id` int(11) NOT NULL,
  `title` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `about_icon`
--

INSERT INTO `about_icon` (`id`, `title`) VALUES
(2, '8th folr'),
(3, 'first flor'),
(11, 'roni'),
(12, 'wqer');

-- --------------------------------------------------------

--
-- Table structure for table `about_skill`
--

CREATE TABLE `about_skill` (
  `id` int(11) NOT NULL,
  `title` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `about_skill`
--

INSERT INTO `about_skill` (`id`, `title`) VALUES
(3, 'normal'),
(12, 'frute'),
(16, 'kola'),
(17, 'frute');

-- --------------------------------------------------------

--
-- Table structure for table `asset_service_logs`
--

CREATE TABLE `asset_service_logs` (
  `id` bigint(20) NOT NULL,
  `asset_id` bigint(20) NOT NULL,
  `service_date` date NOT NULL,
  `problem` text NOT NULL,
  `action_taken` text NOT NULL,
  `service_by` varchar(255) DEFAULT NULL,
  `cost` decimal(10,2) DEFAULT 0.00,
  `next_service_date` date DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `asset_service_logs`
--

INSERT INTO `asset_service_logs` (`id`, `asset_id`, `service_date`, `problem`, `action_taken`, `service_by`, `cost`, `next_service_date`, `notes`, `created_at`, `updated_at`) VALUES
(4, 1, '2020-02-12', 'fqrq', 'qwer', 'bonna', 34.00, '2028-02-20', 'sf', '2026-01-27 10:46:10', NULL),
(5, 14, '2020-02-12', 'sdf', 'sdf', 'adfadf', 12.00, '2029-02-20', 'dfs', '2026-01-27 10:47:05', NULL),
(7, 1, '2020-12-12', 'kjaslfdkabflas', 'asdfasdf', 'adsf', 34.00, '2026-02-12', 'fdgdfsgbds', '2026-01-28 05:28:12', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `banner_icon`
--

CREATE TABLE `banner_icon` (
  `id` int(11) NOT NULL,
  `link` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `banner_icon`
--

INSERT INTO `banner_icon` (`id`, `link`) VALUES
(1, 'Name : Medicin\r\nroll: date over \r\n\r\nlThe standard lorem ipsum passage has been a printer\'s friend for centuries. Like stock photos today, it served as a placeholder for actual content. The original text comes from Cicero\'s philosophical work \"De Finibus Bonorum et Malorum,\" written in 45 BC.\r\n\r\nThe use of the lorem ipsum passage dates back to the 1500s. When printing presses required painstaking hand-setting of type, workers needed something to show clients how their pages would look. To save time, they turned to Cicero\'s words, creating sample books filled with preset paragraphs.'),
(2, 'Name : Khalil\r\nRoll : 34\r\n\r\nThe standard lorem ipsum passage has been a printer\'s friend for centuries. Like stock photos today, it served as a placeholder for actual content. The original text comes from Cicero\'s philosophical work \"De Finibus Bonorum et Malorum,\" written in 45 BC.\r\n\r\nThe use of the lorem ipsum passage dates back to the 1500s. When printing presses required painstaking hand-setting of type, workers needed something to show clients how their pages would look. To save time, they turned to Cicero\'s words, creating sample books filled with preset paragraphs.'),
(15, 'name: shomossa\r\nRoll:03');

-- --------------------------------------------------------

--
-- Table structure for table `cv`
--

CREATE TABLE `cv` (
  `id` int(11) NOT NULL,
  `name` text NOT NULL,
  `cvt` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cv`
--

INSERT INTO `cv` (`id`, `name`, `cvt`) VALUES
(7, 'Shafijur Rahman', '1769670195_Shafijur Rahman CV.pdf');

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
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
-- Table structure for table `first_anim`
--

CREATE TABLE `first_anim` (
  `id` int(11) NOT NULL,
  `title` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `first_anim`
--

INSERT INTO `first_anim` (`id`, `title`) VALUES
(4, 'office'),
(8, 'ss'),
(9, 'dep');

-- --------------------------------------------------------

--
-- Table structure for table `footer_icon`
--

CREATE TABLE `footer_icon` (
  `id` int(11) NOT NULL,
  `a_id` varchar(100) NOT NULL,
  `a_name` text NOT NULL,
  `a_catagori` text NOT NULL,
  `locatio` text NOT NULL,
  `dep` text NOT NULL,
  `suplay` text NOT NULL,
  `warenti` text NOT NULL,
  `price` text NOT NULL,
  `qr_code` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `footer_icon`
--

INSERT INTO `footer_icon` (`id`, `a_id`, `a_name`, `a_catagori`, `locatio`, `dep`, `suplay`, `warenti`, `price`, `qr_code`) VALUES
(1, '#AST-309', 'fab fa-facebook-f', 'normal', '8th folr', 'office', 'mamun', '2026-01-07', '22', NULL),
(2, 'sss', 'sss', 'drink', 'first flor', 'it', 'ss', '2222-02-22', '12', NULL),
(4, 'qr', 'as', 'normal', 'first flor', 'office', 'as', '2026-01-29', '45', NULL),
(6, '', 'sdg', 'sdg', '', '', '', '', '0', NULL),
(8, '12', 'afkahf', 'af', 'asdf', 'asf', 'asf', '12/04/2027', '56', NULL),
(9, 'ss', 'ss', 'active', 'ss', 'ss', 'dddddds', '12/04/2027', '12', NULL),
(14, 'mm', 'mm', 'normal', '8th folr', 'it', 'mm', '1111-11-11', '12', NULL),
(15, '343', '34', 'forog', 'first flor', 'doctor', 'qwrw', '2026-01-27', '23', NULL),
(16, 'mp', 'mp', 'rr', '8th folr', 'doctor', 'ss', '2026-12-12', '12', NULL),
(17, 'mp', 'mp', 'rr', '8th folr', 'doctor', 'ss', '2026-12-12', '12', NULL),
(18, 'dd', 'mm', 'drink', '8th folr', 'office', 'dddddds', '2027-12-12', '12', NULL),
(19, 'dd', 'mm', 'drink', '8th folr', 'office', 'dddddds', '2027-12-12', '12', NULL),
(20, 'dd', 'mm', 'drink', '8th folr', 'office', 'dddddds', '2027-12-12', '12', NULL),
(21, 'sdfg', 'sgf', 'drink', '8th folr', 'it', 'asf', '2027-12-12', '12', NULL),
(22, 'ddd', 'ddd', 'normal', 'first flor', 'doctor', 'dsg', '2027-12-12', '12', NULL),
(23, 'dd', 'sdf', 'drink', '8th folr', 'it', 'dsg', '2029-02-12', '12', NULL),
(24, 'dd', 'sdf', 'drink', '8th folr', 'it', 'dsg', '2029-02-12', '12', NULL),
(25, 'dd', 'sdf', 'drink', '8th folr', 'it', 'dsg', '2029-02-12', '12', NULL),
(26, 'dd', 'df', 'drink', '8th folr', 'it', 'dddddds', '2030-02-12', '34', NULL),
(28, 'dsfg', 'dgf', 'drink', '8th folr', 'doctor', 'asf', '2026-01-28', '23', NULL),
(29, 'dd', 'af', 'frute', '8th folr', 'office', 'sdf', '2026-12-12', '12', NULL),
(31, '#sdfds', 'hkasjdf', 'frute', '8th folr', 'office', 'dsf12', '2026-01-28', '34', NULL),
(32, 'dd', 'dd', 'normal', '8th folr', 'dep', 'mm', '2025-12-12', '12', NULL),
(33, 'dd', 'asf', 'normal', '8th folr', 'dep', 'raju', '2027-02-12', '12', NULL),
(34, 'wr', 'wer', 'normal', '8th folr', 'dep', 'raju', '2025-02-12', '23', NULL),
(35, 'dd', 'mm', 'normal', '8th folr', 'office', 'mamun', '2024-02-12', '12', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `footer_quik_link`
--

CREATE TABLE `footer_quik_link` (
  `id` int(11) NOT NULL,
  `title` varchar(100) NOT NULL,
  `link` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `footer_quik_link`
--

INSERT INTO `footer_quik_link` (`id`, `title`, `link`) VALUES
(1, 'Whatsapp', 'https://wa.me/8801942625398'),
(2, 'Telegram', 'https://t.me/Sjntr5'),
(3, 'Linkedin', 'https://www.linkedin.com/in/shafijurrahman-dev/'),
(4, 'Facebook', 'https://www.facebook.com/share/1Bf29aaoeE/'),
(5, '+8801942625398', 'tel:+8801942625398');

-- --------------------------------------------------------

--
-- Table structure for table `footer_qui_and_conta`
--

CREATE TABLE `footer_qui_and_conta` (
  `id` int(11) NOT NULL,
  `title1` varchar(100) NOT NULL,
  `title2` varchar(100) NOT NULL,
  `email` text NOT NULL,
  `phone` text NOT NULL,
  `phone_link` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `footer_qui_and_conta`
--

INSERT INTO `footer_qui_and_conta` (`id`, `title1`, `title2`, `email`, `phone`, `phone_link`) VALUES
(1, 'Quick Links', 'Contact', 'shafijura@gmail.com', '+8801942625398', 'tel:+8801942625398');

-- --------------------------------------------------------

--
-- Table structure for table `logo`
--

CREATE TABLE `logo` (
  `id` int(11) NOT NULL,
  `img` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `logo`
--

INSERT INTO `logo` (`id`, `img`) VALUES
(1, '1769599416.png');

-- --------------------------------------------------------

--
-- Table structure for table `massagee`
--

CREATE TABLE `massagee` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` text NOT NULL,
  `phone` varchar(100) NOT NULL,
  `massag` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `massagee`
--

INSERT INTO `massagee` (`id`, `name`, `email`, `phone`, `massag`, `created_at`) VALUES
(5, 'shatabdee', 'sayeda@gmail.com', '111111', 'dsdffd', '2025-11-28 16:50:38'),
(6, 'shatabdee', 'sayeda@gmail.com', '019544598594', 'dsfsg', '2025-11-28 16:53:26'),
(7, 'Muti3', 'sayeda@gmail.com', '019544598594', 'drgrgwertgwerqewergegergfrgfsdfgsdf', '2025-11-29 18:04:43'),
(8, 'Shafijur Rahman', 'shafijura@gmail.com', '0000', 'oooo', '2025-11-30 11:30:21'),
(9, 'মাছুম বিল্লাহ', 'cbali1359@gmail.com', '01741645541', 'sdfafasf', '2025-12-24 12:28:02');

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
(1, '2014_10_12_000000_create_users_table', 1),
(2, '2014_10_12_100000_create_password_reset_tokens_table', 1),
(3, '2014_10_12_100000_create_password_resets_table', 1),
(4, '2019_08_19_000000_create_failed_jobs_table', 1),
(5, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(6, '2026_01_27_172106_add_qr_code_to_footer_icon_table', 2);

-- --------------------------------------------------------

--
-- Table structure for table `password_resets`
--

CREATE TABLE `password_resets` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `password_reset_tokens`
--

INSERT INTO `password_reset_tokens` (`email`, `token`, `created_at`) VALUES
('muti@gmail.com', '$2y$12$o77S07pGndX3HAKzX/e9euBFAPuWxufA.r1ITaPZnQEx56TOxgqf6', '2025-11-28 06:20:21'),
('sayeda@gmail.com', '$2y$12$apS/H9AuTRZXCUa62aK6E.RotpF1H6C624zMsq7DhDVGL3y8Gd/YS', '2025-11-28 05:54:50'),
('shafijura@gmail.com', '$2y$12$HB75u3ZDhLfrVEe2CMiuVu6SqBn3OT5kIA7XYyAWyu1A/k.jLbFNa', '2025-12-24 06:32:20'),
('sharijursjntr@gmail.com', '$2y$12$jcKHQNTXu6F..QYjX4hjWeWoWXw4F00dWgGt/aERz7yJZ0yUSwHe6', '2025-11-28 15:08:10');

-- --------------------------------------------------------

--
-- Table structure for table `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) NOT NULL,
  `tokenable_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `token` varchar(64) NOT NULL,
  `abilities` text DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `supplier`
--

CREATE TABLE `supplier` (
  `id` int(11) NOT NULL,
  `title` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `supplier`
--

INSERT INTO `supplier` (`id`, `title`) VALUES
(1, 'raju'),
(2, 'mamun');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `role` int(4) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`, `role`) VALUES
(1, 'Shafijur Rahman', 'shafijura@gmail.com', '2026-01-29 11:28:23', '$2y$12$5zSoArAUvbLePoedWMB8p.Po/vHimK3uV4kTix9mmr2JqE9sVTni.', '4OXFSNOzq03MlQ5VUZIDYZJEQpUm9Rc2aCKF72dxCrudyDkRLKe0SesZzZSC', '2025-11-25 12:06:51', '2025-11-25 12:06:51', 1),
(8, 'Shatabdee Talukder', 'shatabdee@gmail.com', '2026-01-29 11:19:41', '$2y$12$o7rufqsjrv8p4VRzB0XZHuiY.k/Y644bbaYD4hHTS8JYuKuZWh1ce', 'p1adZcOjYWvtUGLBNdlTvOGP94QXXYZS7D5p8t6ruFhRt0qCEZayJuvYK9Lx', '2026-01-24 01:32:11', '2026-01-24 01:32:11', 2),
(11, 'mokbul', 'shafi@gmail.com', '2026-01-29 08:33:36', '$2y$12$KjCj0kF4sq3TkR9AStXnW.bYogxzccVrTsH4GtLJ6QZ1/N.DOnyda', 'K540n1BqNqH1Kc3a5McvsZhWmnevchLFutsNI0s13fnLBdciqQcpp9xvYwl4', '2026-01-28 05:06:02', '2026-01-28 05:06:02', 2);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `about_icon`
--
ALTER TABLE `about_icon`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `about_skill`
--
ALTER TABLE `about_skill`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `asset_service_logs`
--
ALTER TABLE `asset_service_logs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `banner_icon`
--
ALTER TABLE `banner_icon`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `cv`
--
ALTER TABLE `cv`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `first_anim`
--
ALTER TABLE `first_anim`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `footer_icon`
--
ALTER TABLE `footer_icon`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `footer_quik_link`
--
ALTER TABLE `footer_quik_link`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `footer_qui_and_conta`
--
ALTER TABLE `footer_qui_and_conta`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `logo`
--
ALTER TABLE `logo`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `massagee`
--
ALTER TABLE `massagee`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_resets`
--
ALTER TABLE `password_resets`
  ADD KEY `password_resets_email_index` (`email`);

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
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

--
-- Indexes for table `supplier`
--
ALTER TABLE `supplier`
  ADD PRIMARY KEY (`id`);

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
-- AUTO_INCREMENT for table `about_icon`
--
ALTER TABLE `about_icon`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `about_skill`
--
ALTER TABLE `about_skill`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `asset_service_logs`
--
ALTER TABLE `asset_service_logs`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `banner_icon`
--
ALTER TABLE `banner_icon`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `cv`
--
ALTER TABLE `cv`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `first_anim`
--
ALTER TABLE `first_anim`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `footer_icon`
--
ALTER TABLE `footer_icon`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=36;

--
-- AUTO_INCREMENT for table `footer_quik_link`
--
ALTER TABLE `footer_quik_link`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `footer_qui_and_conta`
--
ALTER TABLE `footer_qui_and_conta`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `logo`
--
ALTER TABLE `logo`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `massagee`
--
ALTER TABLE `massagee`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `supplier`
--
ALTER TABLE `supplier`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
