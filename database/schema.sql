-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 06, 2026 at 09:09 AM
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
-- Database: `ehaya_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` int(11) NOT NULL,
  `name` varchar(120) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `role_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `name`, `email`, `password`, `created_at`, `role_id`) VALUES
(1, 'Platform Admin', 'admin@ehaya.local', '$2y$10$L6X5Gspaf8qCmMRei.7M4.w8KBMtpNGYQ6p3oUBNCT3vOtLnM/E.q', '2026-06-03 22:48:11', 3),
(2, 'Platform Admin', 'admin@ehaya.com', '$2y$10$dcjQ8CU4hbh5bbTQOVl8Muoe6xqT1JYzeS2baZOn18ZT86yEOe8vG', '2026-06-04 06:36:41', 1),
(5, 'P0d0x', 'admin1@ehaya.com', '$2y$10$IoJYc3NZ9KoRwNhpTZvRVOi5t5avdLy0anbqmlHH9AdvusIi5cLzW', '2026-06-04 23:25:15', 2);

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `name` varchar(120) NOT NULL,
  `description` varchar(255) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `description`, `created_at`) VALUES
(1, 'Electronics', 'Phones, laptops and gaming items', '2026-04-25 13:07:11'),
(2, 'Fashion', 'Clothes, shoes and bags', '2026-04-25 13:12:33'),
(3, 'Home', 'Furniture and room items', '2026-04-25 13:15:41'),
(4, 'Transport', 'Cars, bikes and travel items', '2026-04-25 13:31:06');

-- --------------------------------------------------------

--
-- Table structure for table `messages`
--

CREATE TABLE `messages` (
  `id` int(11) NOT NULL,
  `from_user_id` int(11) NOT NULL,
  `to_user_id` int(11) NOT NULL,
  `subject` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `messages`
--

INSERT INTO `messages` (`id`, `from_user_id`, `to_user_id`, `subject`, `message`, `created_at`) VALUES
(1, 5, 2, 'Negotiations', 'Is there a way to negotiate the price of the kicks?', '2026-06-04 22:37:01');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `buyer_id` int(11) NOT NULL,
  `total` decimal(10,2) NOT NULL,
  `status` enum('paid','collected') DEFAULT 'paid',
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `product_id`, `buyer_id`, `total`, `status`, `created_at`) VALUES
(1, 3, 5, 600.00, 'paid', '2026-06-05 17:34:21');

-- --------------------------------------------------------

--
-- Table structure for table `permissions`
--

CREATE TABLE `permissions` (
  `id` int(11) NOT NULL,
  `name` varchar(120) NOT NULL,
  `description` varchar(255) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `permissions`
--

INSERT INTO `permissions` (`id`, `name`, `description`, `created_at`) VALUES
(1, 'view_dashboard', 'View admin dashboard', '2026-06-04 22:56:58'),
(2, 'manage_users', 'Create, read, update, delete users', '2026-06-04 22:56:58'),
(3, 'manage_products', 'Create, read, update, delete products', '2026-06-04 22:56:58'),
(4, 'manage_categories', 'Create, read, update, delete categories', '2026-06-04 22:56:58'),
(5, 'manage_roles', 'Create, read, update, delete roles and permissions', '2026-06-04 22:56:58'),
(6, 'view_reports', 'View analytics and reports', '2026-06-04 22:56:58'),
(7, 'manage_admins', 'Manage admin accounts', '2026-06-04 22:56:58'),
(8, 'view_users', 'View registered users', '2026-06-05 00:28:28'),
(9, 'create_users', 'Create new users', '2026-06-05 00:28:28'),
(10, 'edit_users', 'Edit user records', '2026-06-05 00:28:28'),
(11, 'delete_users', 'Delete user records', '2026-06-05 00:28:28'),
(12, 'view_products', 'View product listings', '2026-06-05 00:28:28'),
(13, 'edit_products', 'Edit product listings', '2026-06-05 00:28:28'),
(14, 'delete_products', 'Delete or remove product listings', '2026-06-05 00:28:28'),
(15, 'view_categories', 'View categories', '2026-06-05 00:28:28'),
(16, 'create_categories', 'Create categories', '2026-06-05 00:28:28'),
(17, 'edit_categories', 'Edit categories', '2026-06-05 00:28:28'),
(18, 'delete_categories', 'Delete categories', '2026-06-05 00:28:28'),
(19, 'view_roles', 'View roles and permissions', '2026-06-05 00:28:28'),
(20, 'create_roles', 'Create new roles', '2026-06-05 00:28:28'),
(21, 'edit_roles', 'Edit existing roles', '2026-06-05 00:28:28'),
(22, 'delete_roles', 'Delete roles', '2026-06-05 00:28:28'),
(23, 'view_admins', 'View admin users', '2026-06-05 00:28:28'),
(24, 'create_admins', 'Create admin users', '2026-06-05 00:28:28'),
(25, 'edit_admins', 'Edit admin users', '2026-06-05 00:28:28'),
(26, 'delete_admins', 'Delete admin users', '2026-06-05 00:28:28');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `category_id` int(11) DEFAULT NULL,
  `title` varchar(200) NOT NULL,
  `description` text NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `status` enum('active','sold','removed') DEFAULT 'active',
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `user_id`, `category_id`, `title`, `description`, `price`, `status`, `created_at`) VALUES
(1, 1, 1, 'Samsung Galaxy S24', 'Clean phone, works well, includes charger.', 9500.00, 'active', '2026-05-01 00:00:00'),
(2, 2, 2, 'Nike Airmax', 'Good condition sneakers for campus wear.', 850.00, 'active', '2026-05-01 00:00:00'),
(3, 1, 3, 'Study Table', 'Small table suitable for a student room.', 600.00, 'sold', '2026-05-01 00:00:00'),
(4, 5, 2, 'Nike AF1s bundle (Negotiable)', 'Nike Air Force 1 Bundle - White & Black. Classic streetwear staples in one package. This bundle includes a pair of crisp white AF1s and a sleek black edition, both featuring the iconic low-top silhouette, durable leather uppers, and cushioned midsoles for everyday comfort. Perfect for rotation - clean whites for a fresh look, bold blacks for versatile style.', 3200.00, 'active', '2026-06-05 15:40:37');

-- --------------------------------------------------------

--
-- Table structure for table `product_images`
--

CREATE TABLE `product_images` (
  `id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `image_path` varchar(255) NOT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `product_images`
--

INSERT INTO `product_images` (`id`, `product_id`, `image_path`, `created_at`) VALUES
(1, 1, 'uploads/products/Samsung Galaxy S24.jpg', '2026-05-01 00:00:00'),
(2, 2, 'uploads/products/Nike Airmax.jpg', '2026-05-01 00:00:00'),
(3, 3, 'uploads/products/table1.jpg', '2026-06-01 00:00:00'),
(4, 4, 'uploads/products/1780669761_download__3_.jpg', '2026-06-05 15:40:37');

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

CREATE TABLE `roles` (
  `id` int(11) NOT NULL,
  `name` varchar(120) NOT NULL,
  `description` varchar(255) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `roles`
--

INSERT INTO `roles` (`id`, `name`, `description`, `created_at`) VALUES
(1, 'Super Admin', 'Full system access', '2026-05-13 22:55:00'),
(2, 'Admin', 'Can manage users and products', '2026-05-13 00:00:00'),
(3, 'Moderator', 'Can manage content and reports', '2026-06-04 12:30:00');

-- --------------------------------------------------------

--
-- Table structure for table `role_permissions`
--

CREATE TABLE `role_permissions` (
  `id` int(11) NOT NULL,
  `role_id` int(11) NOT NULL,
  `permission_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `role_permissions`
--

INSERT INTO `role_permissions` (`id`, `role_id`, `permission_id`) VALUES
(6, 1, 1),
(5, 1, 2),
(3, 1, 3),
(2, 1, 4),
(4, 1, 5),
(7, 1, 6),
(1, 1, 7),
(36, 1, 8),
(21, 1, 9),
(31, 1, 10),
(26, 1, 11),
(34, 1, 12),
(29, 1, 13),
(24, 1, 14),
(33, 1, 15),
(19, 1, 16),
(28, 1, 17),
(23, 1, 18),
(35, 1, 19),
(20, 1, 20),
(30, 1, 21),
(25, 1, 22),
(32, 1, 23),
(18, 1, 24),
(27, 1, 25),
(22, 1, 26),
(11, 2, 1),
(10, 2, 2),
(9, 2, 3),
(8, 2, 4),
(58, 2, 5),
(12, 2, 6),
(57, 2, 7),
(61, 2, 8),
(50, 2, 9),
(56, 2, 10),
(53, 2, 11),
(60, 2, 12),
(55, 2, 13),
(52, 2, 14),
(59, 2, 15),
(49, 2, 16),
(54, 2, 17),
(51, 2, 18),
(16, 3, 1),
(15, 3, 3),
(17, 3, 6),
(65, 3, 12),
(64, 3, 13);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(120) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password` varchar(255) NOT NULL,
  `avatar` varchar(255) DEFAULT 'uploads/profiles/p.jpg',
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `avatar`, `created_at`) VALUES
(1, 'Thabo Ndlovu', 'thabo@ehaya.com', '$2y$10$UpnchKCpPDE.i96PUx3kIOPbmkpUNZhw06XinYLmuvgqV8I9e7nTO', 'uploads/profiles/p.jpg', '2026-05-30 00:00:00'),
(2, 'Ayesha Patel', 'ayesha@ehaya.com', '$2y$10$UpnchKCpPDE.i96PUx3kIOPbmkpUNZhw06XinYLmuvgqV8I9e7nTO', 'uploads/profiles/p.jpg', '2026-06-01 00:00:00'),
(3, 'Sipho Khumalo', 'sipho@ehaya.com', '$2y$10$UpnchKCpPDE.i96PUx3kIOPbmkpUNZhw06XinYLmuvgqV8I9e7nTO', 'uploads/profiles/p.jpg', '2026-06-01 00:00:00'),
(5, 'p0d0x', 'test@ehaya.com', '$2y$10$YjJcyv2VIGjausKt.JZGUOjKVJi9iErGK2GX8MLXt2Kb8KFAiUWDu', 'uploads/profiles/p.jpg', '2026-05-30 00:00:00');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `role_id` (`role_id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`);

--
-- Indexes for table `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`id`),
  ADD KEY `from_user_id` (`from_user_id`),
  ADD KEY `to_user_id` (`to_user_id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `product_id` (`product_id`),
  ADD KEY `buyer_id` (`buyer_id`);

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
  ADD KEY `user_id` (`user_id`),
  ADD KEY `category_id` (`category_id`);

--
-- Indexes for table `product_images`
--
ALTER TABLE `product_images`
  ADD PRIMARY KEY (`id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`);

--
-- Indexes for table `role_permissions`
--
ALTER TABLE `role_permissions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_role_permission` (`role_id`,`permission_id`),
  ADD KEY `permission_id` (`permission_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `messages`
--
ALTER TABLE `messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `permissions`
--
ALTER TABLE `permissions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=35;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `product_images`
--
ALTER TABLE `product_images`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `role_permissions`
--
ALTER TABLE `role_permissions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=70;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `admins`
--
ALTER TABLE `admins`
  ADD CONSTRAINT `admins_ibfk_1` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `admins_ibfk_2` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `admins_ibfk_3` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `admins_ibfk_4` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `messages`
--
ALTER TABLE `messages`
  ADD CONSTRAINT `messages_ibfk_1` FOREIGN KEY (`from_user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `messages_ibfk_2` FOREIGN KEY (`to_user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `orders_ibfk_2` FOREIGN KEY (`buyer_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `products_ibfk_2` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `product_images`
--
ALTER TABLE `product_images`
  ADD CONSTRAINT `product_images_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `role_permissions`
--
ALTER TABLE `role_permissions`
  ADD CONSTRAINT `role_permissions_ibfk_1` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `role_permissions_ibfk_2` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
