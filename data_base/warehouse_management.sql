-- phpMyAdmin SQL Dump
-- نظام إدارة المخازن (Warehouse Management System)
-- قاعدة البيانات: warehouse_management

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

CREATE DATABASE IF NOT EXISTS `warehouse_management` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `warehouse_management`;

-- --------------------------------------------------------

--
-- بنية الجدول `users` (المستخدمون: مدير مخزن / موظف مخزن)
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','employee') NOT NULL,
  `branch` varchar(50) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- بيانات تجريبية لجدول `users`
-- كلمة مرور المدير: Admin@123   |   كلمة مرور الموظف: Employee@123
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `role`, `branch`, `created_at`) VALUES
(1, 'مدير النظام', 'admin@warehouse.com', '$2b$10$uPBgXr36Y7W5IfgR6YKc7O.pfwbmd3OSikkWiIzQL1ryalDY6Lu6S', 'admin', 'المخزن الرئيسي', current_timestamp()),
(2, 'محمد العطار', 'employee@warehouse.com', '$2b$10$IdGAaR8q4wq.153nWYBogumSi/1XJBBLX1VF.5SYx0NFgWTZGr5dy', 'employee', 'شمال غزة', current_timestamp());

-- --------------------------------------------------------

--
-- بنية الجدول `products` (المنتجات / الأصناف المخزنية)
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `name` varchar(150) NOT NULL,
  `category` varchar(100) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `unit` varchar(30) NOT NULL DEFAULT 'قطعة',
  `quantity` int(11) NOT NULL DEFAULT 0,
  `min_quantity` int(11) NOT NULL DEFAULT 10,
  `price` decimal(10,2) NOT NULL DEFAULT 0.00,
  `branch` varchar(50) NOT NULL,
  `status` enum('متوفر','منخفض','نفذ') NOT NULL DEFAULT 'متوفر',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- بيانات تجريبية لجدول `products`
--

INSERT INTO `products` (`id`, `name`, `category`, `description`, `unit`, `quantity`, `min_quantity`, `price`, `branch`, `status`, `created_at`) VALUES
(1, 'جهاز حاسوب مكتبي', 'أجهزة إلكترونية', 'جهاز حاسوب مكتبي بمواصفات متوسطة', 'قطعة', 45, 10, 350.00, 'المخزن الرئيسي', 'متوفر', current_timestamp()),
(2, 'طابعة ليزر', 'أجهزة إلكترونية', 'طابعة ليزر أبيض وأسود', 'قطعة', 8, 10, 180.00, 'المخزن الرئيسي', 'منخفض', current_timestamp()),
(3, 'ورق طباعة A4', 'قرطاسية', 'رزمة ورق طباعة 500 ورقة', 'رزمة', 300, 50, 4.50, 'شمال غزة', 'متوفر', current_timestamp()),
(4, 'أقلام حبر', 'قرطاسية', 'علبة أقلام حبر جاف', 'علبة', 0, 20, 6.00, 'شمال غزة', 'نفذ', current_timestamp()),
(5, 'كرسي مكتبي', 'أثاث', 'كرسي مكتبي دوار قابل للتعديل', 'قطعة', 25, 5, 90.00, 'جنوب غزة', 'متوفر', current_timestamp()),
(6, 'طاولة اجتماعات', 'أثاث', 'طاولة اجتماعات تتسع لـ 8 أشخاص', 'قطعة', 4, 2, 450.00, 'جنوب غزة', 'متوفر', current_timestamp()),
(7, 'شاشة عرض', 'أجهزة إلكترونية', 'شاشة عرض 24 بوصة', 'قطعة', 60, 15, 210.00, 'المخزن الرئيسي', 'متوفر', current_timestamp()),
(8, 'مواد تعقيم وتنظيف', 'مستلزمات عامة', 'مطهرات ومواد تنظيف عامة', 'كرتون', 12, 15, 25.00, 'غرب غزة', 'منخفض', current_timestamp());

-- --------------------------------------------------------

--
-- بنية الجدول `inventory_transactions` (حركات الإدخال والإخراج)
--

CREATE TABLE `inventory_transactions` (
  `id` int(11) NOT NULL,
  `product_id` int(11) DEFAULT NULL,
  `employee_id` int(11) DEFAULT NULL,
  `type` enum('إدخال','إخراج') NOT NULL,
  `quantity` int(11) NOT NULL,
  `transaction_date` date NOT NULL,
  `branch` varchar(50) NOT NULL,
  `notes` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- بيانات تجريبية لجدول `inventory_transactions`
--

INSERT INTO `inventory_transactions` (`id`, `product_id`, `employee_id`, `type`, `quantity`, `transaction_date`, `branch`, `notes`, `created_at`) VALUES
(1, 1, 2, 'إدخال', 50, '2025-06-01', 'المخزن الرئيسي', 'شحنة جديدة من المورد', current_timestamp()),
(2, 1, 2, 'إخراج', 5, '2025-06-10', 'المخزن الرئيسي', 'تحويل لفرع شمال غزة', current_timestamp()),
(3, 3, 2, 'إخراج', 20, '2025-06-15', 'شمال غزة', 'صرف للإدارة', current_timestamp());

-- --------------------------------------------------------

--
-- بنية الجدول `contact_messages` (رسائل التواصل)
--

CREATE TABLE `contact_messages` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `sent_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- الفهارس للجداول
--

ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

ALTER TABLE `inventory_transactions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `product_id` (`product_id`),
  ADD KEY `employee_id` (`employee_id`);

ALTER TABLE `contact_messages`
  ADD PRIMARY KEY (`id`);

--
-- ترقيم تلقائي للجداول
--

ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

ALTER TABLE `inventory_transactions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

ALTER TABLE `contact_messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1;

--
-- القيود التابعة (Foreign Keys)
--

ALTER TABLE `inventory_transactions`
  ADD CONSTRAINT `fk_transactions_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_transactions_employee` FOREIGN KEY (`employee_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
