-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Feb 07, 2026 at 11:56 AM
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
-- Database: `digital_library`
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
(2, 'CI'),
(3, 'Instractor'),
(11, 'Head'),
(12, 'HR');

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
(3, '2020'),
(12, '2021'),
(16, '2022'),
(18, '2028');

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
  `mark` text DEFAULT NULL,
  `review` text DEFAULT NULL,
  `next_service_date` date DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `status` varchar(20) DEFAULT 'Pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `asset_service_logs`
--

INSERT INTO `asset_service_logs` (`id`, `asset_id`, `service_date`, `problem`, `action_taken`, `service_by`, `mark`, `review`, `next_service_date`, `notes`, `created_at`, `updated_at`, `status`) VALUES
(42, 36, '2026-02-05', 'IELTS', 'Online', 'english', '23', 'good', '2026-02-05', '1770247370_Shafijur Rahman CV.pdf', '2026-02-04 23:22:50', NULL, 'Not Approve'),
(44, 36, '2026-02-05', 'porishongkhan', 'math teacher', 'math', NULL, NULL, NULL, '1770248333_Frame 12.pdf', '2026-02-04 23:38:53', NULL, 'Pending'),
(46, 36, '2026-02-05', 'kobita', 'bangla teacher', 'bangla', '34', 'good', '2026-02-06', '1770252614_asset-card-11.pdf', '2026-02-05 00:50:14', NULL, 'Approve'),
(47, 36, '2026-02-06', 'kobita', 'live', 'bangla', '34', 'best', '2026-02-06', '1770386398_asset-card-11.pdf', '2026-02-06 13:59:58', NULL, 'Approve'),
(48, 40, '2026-02-06', 'kobita', 'fg', 'adfadf', '09', 'tr', '2026-02-07', '1770386641_Frame 12.pdf', '2026-02-06 14:04:01', NULL, 'Approve'),
(50, 40, '2026-02-07', 'rr', 'rr', 'bangla', NULL, 'sdfkshdfkla', '2026-02-07', '1770461227_WEWB_21XDTY7G-1.pdf', '2026-02-07 10:47:07', NULL, 'Approve');

-- --------------------------------------------------------

--
-- Table structure for table `banner_icon`
--

CREATE TABLE `banner_icon` (
  `id` int(11) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `link` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `banner_icon`
--

INSERT INTO `banner_icon` (`id`, `user_id`, `link`) VALUES
(1, NULL, 'Name : Medicin\r\nroll: date over \r\n\r\nlThe standard lorem ipsum passage has been a printer\'s friend for centuries. Like stock photos today, it served as a placeholder for actual content. The original text comes from Cicero\'s philosophical work \"De Finibus Bonorum et Malorum,\" written in 45 BC.\r\n\r\nThe use of the lorem ipsum passage dates back to the 1500s. When printing presses required painstaking hand-setting of type, workers needed something to show clients how their pages would look. To save time, they turned to Cicero\'s words, creating sample books filled with preset paragraphs.'),
(2, NULL, 'Name : Khalil\r\nRoll : 34\r\n\r\nThe standard lorem ipsum passage has been a printer\'s friend for centuries. Like stock photos today, it served as a placeholder for actual content. The original text comes from Cicero\'s philosophical work \"De Finibus Bonorum et Malorum,\" written in 45 BC.\r\n\r\nThe use of the lorem ipsum passage dates back to the 1500s. When printing presses required painstaking hand-setting of type, workers needed something to show clients how their pages would look. To save time, they turned to Cicero\'s words, creating sample books filled with preset paragraphs.'),
(15, NULL, 'name: shomossa\r\nRoll:03'),
(16, 12, 'asdfkafjd'),
(19, 13, 'sjsjsjs');

-- --------------------------------------------------------

--
-- Table structure for table `cv`
--

CREATE TABLE `cv` (
  `id` int(11) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `teacher_id` text NOT NULL,
  `t_name` text NOT NULL,
  `depart` text NOT NULL,
  `start_year` text NOT NULL,
  `phone` text NOT NULL,
  `t_email` text NOT NULL,
  `level` text NOT NULL,
  `role` text NOT NULL,
  `up_date` text NOT NULL,
  `cvt` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cv`
--

INSERT INTO `cv` (`id`, `user_id`, `teacher_id`, `t_name`, `depart`, `start_year`, `phone`, `t_email`, `level`, `role`, `up_date`, `cvt`) VALUES
(9, NULL, '#34', 'Shatabdee Talukder', 'Electrical', '2022', '+8801942625', 'shatabdee@gmail.com', 'CI', '2ss', '01-02-2026', '1769985851_Shafijur Rahman CV.pdf'),
(10, NULL, '#34', 'Shatabdee Talukder', 'Computer', '2021', '+8801942625398', 'shatabdee@gmail.com', 'CI', 'Teacher', '01-02-2026', '1769986131_Registration_form_1030899207 (1).pdf'),
(13, NULL, '#34', 'Shafijur Rahman', 'Food', '2020', '019544598594', 'shafijura@gmail.com', 'CI', 'Admin', '01-02-2026', '1769988015_Frame 12.pdf'),
(14, NULL, '#34', 'Bonna', 'Computer', '2020', '+880194262539', 'bonna@gamil.com', 'CI', 'Teacher', '02-02-2026', '1770024898_Frame 12.pdf'),
(15, NULL, '#36', 'Bonna', 'Computer', '2021', '023239', 'bonn@gamil.com', 'Instractor', 'Teacher', '05-02-2026', '1770313457_asset-card-11 (2).pdf'),
(16, NULL, '#343', 'Shamim', 'Computer', '2021', '45453', 'sadiqulislamshamim@gmail.com', 'Instractor', 'Admin', '07-02-2026', '1770460551_asset-card-11.pdf');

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
(4, 'Food'),
(8, 'Computer'),
(9, 'Electrical');

-- --------------------------------------------------------

--
-- Table structure for table `footer_icon`
--

CREATE TABLE `footer_icon` (
  `id` int(11) NOT NULL,
  `a_id` varchar(100) NOT NULL,
  `a_name` text NOT NULL,
  `email` text NOT NULL,
  `phone` text NOT NULL,
  `dep` text NOT NULL,
  `suplay` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `footer_icon`
--

INSERT INTO `footer_icon` (`id`, `a_id`, `a_name`, `email`, `phone`, `dep`, `suplay`) VALUES
(36, '112', 'Shafijur Rahmn', 'shafijura@gmail.com', '+880194262539', 'Computer', '2021-2022'),
(38, '#AST-309', 'Shafijur Rahman', 'shafijura@gmail.com', '454', 'Electrical', '2020-2021'),
(39, '1', 'Shafijur Rahman', 'shafijura@gmail.com', '019544598594', 'Food', '2020-2021'),
(40, '202', 'Sayeda Begum', 'sayeda@gmail.com', '0232394', 'Food', '2021-2022');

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
(1, '1770460323.png');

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
(6, '2026_01_27_172106_add_qr_code_to_footer_icon_table', 2),
(7, '2026_02_01_201817_create_cv_table', 3),
(8, '2026_02_01_203704_add_timestamps_to_cv_table', 4),
(9, '2026_02_01_203930_add_user_id_to_cv_table', 5),
(10, '2026_02_05_233217_add_user_id_to_banner_icon_table', 5);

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
('sadiqulislamshamim@gmail.com', '$2y$12$9zOtqC8oh5WXFj9Gl23W6.Bfm5u/iPpDgHPa25p4trRlDa9mMzE4q', '2026-02-07 10:53:31'),
('sayeda@gmail.com', '$2y$12$apS/H9AuTRZXCUa62aK6E.RotpF1H6C624zMsq7DhDVGL3y8Gd/YS', '2025-11-28 05:54:50'),
('shafijura@gmail.com', '$2y$12$5ZvzLmM2NR/Rc8E.QLEqoupu0ogDYZwAL0IPf7tsgDMFO05eM5lf6', '2026-02-06 16:41:02'),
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
(1, '2020-2021'),
(2, '2021-2022'),
(4, '2030-2031');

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
(1, 'Shafijur Rahman', 'shafijura@gmail.com', '2026-02-07 10:32:37', '$2y$12$5zSoArAUvbLePoedWMB8p.Po/vHimK3uV4kTix9mmr2JqE9sVTni.', 'Vim4vCSh79Ixv5dy6p7QMuEB48rXGvPImKGtsOIYKVAS2h97nn1d8jGHvhER', '2025-11-25 12:06:51', '2025-11-25 12:06:51', 1),
(8, 'Shatabdee Talukder', 'shatabdee@gmail.com', '2026-02-02 00:14:13', '$2y$12$o7rufqsjrv8p4VRzB0XZHuiY.k/Y644bbaYD4hHTS8JYuKuZWh1ce', 'If3mRuzt8FRDow3TLTK9b0jmxHrlbvvq8WyryTZvNm2djNLVpc0GdA1tLIkC', '2026-01-24 01:32:11', '2026-02-05 16:49:38', 3),
(12, 'Bonna', 'bonn@gamil.com', '2026-02-07 10:53:12', '$2y$12$tp9OIcZNR9iRDMJJIBY/K.fm7pKY6pf.xe7m3DA7uUC5XGAFQGlJW', '23YuXhNpazye4cKJJEyZ9EJJm8aa1eqhw9vTq4EAaNnj5GasZHHCxl5EVdGx', '2026-02-01 12:05:18', '2026-02-01 12:05:18', 2),
(13, 'Sayeda Begum', 'sayeda@gmail.com', '2026-02-07 10:48:11', '$2y$12$CmsSFxGUonQQo.aOFTG9n.ZPZ847XeYlKRVi/IsAWf6ce2pzzlHW2', 'zP0SOGitz3DFurvXEMMra4pPa4AbhTOcmKaDYVDXwsrqWcXyBNdncdT5VzuL', '2026-02-01 12:06:47', '2026-02-01 12:06:47', 3),
(14, 'Shamim', 'sadiqulislamshamim@gmail.com', '2026-02-07 10:41:30', '$2y$12$AfmD4HZUpzCkK.CgaQ0UWueUi3NrjhCes/QR4aABPL1PvzdvD6zlC', 'FZKdXZFEgSpL8zQBV8mDWD0BCh8sQnYlV5b1wnintGlzDVevWVaXv4FxoxMk', '2026-02-07 10:25:49', '2026-02-07 10:26:52', 1);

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
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `about_skill`
--
ALTER TABLE `about_skill`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `asset_service_logs`
--
ALTER TABLE `asset_service_logs`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=51;

--
-- AUTO_INCREMENT for table `banner_icon`
--
ALTER TABLE `banner_icon`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `cv`
--
ALTER TABLE `cv`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `first_anim`
--
ALTER TABLE `first_anim`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `footer_icon`
--
ALTER TABLE `footer_icon`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=41;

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
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `supplier`
--
ALTER TABLE `supplier`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
