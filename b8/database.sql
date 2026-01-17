-- ===================================================================
-- Laravel Queue Email System - MySQL Database Schema
-- Tạo ngày: 2026-01-14
-- Mô tả: Tạo bảng jobs (queue) và email_logs (tracking)
-- ===================================================================

-- Sử dụng database (thay 'laravel_queue' bằng tên database của bạn)
-- CREATE DATABASE IF NOT EXISTS laravel_queue CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
-- USE laravel_queue;

-- Tắt foreign key check tạm thời để tránh lỗi
SET FOREIGN_KEY_CHECKS=0;

-- ===================================================================
-- 0. Bảng: users (Nếu chưa có)
-- Mục đích: Bảng users cơ bản cho Laravel
-- ===================================================================

CREATE TABLE IF NOT EXISTS `users` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- ===================================================================
-- 1. Bảng: jobs (Queue Storage)
-- Mục đích: Lưu trữ các job trong queue
-- ===================================================================

DROP TABLE IF EXISTS `jobs`;

CREATE TABLE `jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) unsigned NOT NULL,
  `reserved_at` int(10) unsigned DEFAULT NULL,
  `available_at` int(10) unsigned NOT NULL,
  `created_at` int(10) unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- ===================================================================
-- 2. Bảng: email_logs (Email Tracking)
-- Mục đích: Ghi log toàn bộ quá trình gửi email
-- ===================================================================

DROP TABLE IF EXISTS `email_logs`;

CREATE TABLE `email_logs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `recipient_email` varchar(255) NOT NULL,
  `subject` varchar(255) NOT NULL,
  `body` longtext DEFAULT NULL,
  `status` enum('pending','sent','failed') NOT NULL DEFAULT 'pending',
  `error_message` text DEFAULT NULL,
  `queue_job_id` varchar(255) DEFAULT NULL,
  `retry_count` int(11) NOT NULL DEFAULT 0,
  `sent_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `email_logs_user_id_index` (`user_id`),
  KEY `email_logs_status_created_at_index` (`status`,`created_at`),
  CONSTRAINT `email_logs_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- Bật lại foreign key check
SET FOREIGN_KEY_CHECKS=1;


-- ===================================================================
-- 3. Insert Sample Data (Optional - Xóa nếu không cần)
-- ===================================================================

-- Sample user (uncomment để test)
-- INSERT INTO `users` (`name`, `email`, `password`, `created_at`, `updated_at`) 
-- VALUES ('Test User', 'test@example.com', '$2y$12$abcdefghijklmnopqrstuvwxyz', NOW(), NOW());

-- Sample email log (uncomment để test)
-- INSERT INTO `email_logs` 
-- (`user_id`, `recipient_email`, `subject`, `body`, `status`, `sent_at`, `created_at`, `updated_at`) 
-- VALUES 
-- (1, 'test@example.com', 'Welcome to our app!', '<h1>Welcome!</h1>', 'sent', NOW(), NOW(), NOW());


-- ===================================================================
-- 4. Verify Tables Created
-- ===================================================================

-- Xem cấu trúc bảng
-- DESCRIBE users;
-- DESCRIBE jobs;
-- DESCRIBE email_logs;

-- Đếm records
-- SELECT 'users' as table_name, COUNT(*) as count FROM users
-- UNION ALL
-- SELECT 'jobs', COUNT(*) FROM jobs
-- UNION ALL
-- SELECT 'email_logs', COUNT(*) FROM email_logs;


-- ===================================================================
-- HƯỚNG DẪN SỬ DỤNG:
-- ===================================================================
-- 
-- Cách 1: Import qua phpMyAdmin
-- 1. Mở phpMyAdmin: http://localhost/phpmyadmin
-- 2. Chọn database của bạn (hoặc tạo mới)
-- 3. Click tab "Import"
-- 4. Click "Choose File" → chọn file database.sql này
-- 5. Click "Go" để import
--
-- Cách 2: Import qua Command Line
-- mysql -u root -p your_database_name < database.sql
--
-- Cách 3: Import qua MySQL Workbench
-- 1. Mở MySQL Workbench
-- 2. File → Run SQL Script
-- 3. Chọn file database.sql
-- 4. Execute
--
-- ===================================================================
-- LƯU Ý QUAN TRỌNG:
-- ===================================================================
--
-- 1. Đảm bảo bảng 'users' đã tồn tại trước (vì có foreign key)
-- 2. Nếu bảng users chưa có, comment dòng CONSTRAINT trong bảng email_logs
-- 3. Database charset phải là utf8mb4 để hỗ trợ emoji
-- 4. Nếu import lỗi foreign key, chạy lệnh:
--    SET FOREIGN_KEY_CHECKS=0;
--    (import)
--    SET FOREIGN_KEY_CHECKS=1;
--
-- ===================================================================
-- SAU KHI IMPORT:
-- ===================================================================
--
-- 1. Cấu hình .env:
--    DB_CONNECTION=mysql
--    DB_HOST=127.0.0.1
--    DB_PORT=3306
--    DB_DATABASE=your_database_name
--    DB_USERNAME=root
--    DB_PASSWORD=
--
-- 2. Test connection:
--    php artisan tinker
--    >>> DB::connection()->getPdo();
--
-- 3. Chạy queue worker:
--    php artisan queue:work
--
-- ===================================================================

-- End of file
