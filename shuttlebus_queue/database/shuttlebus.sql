
-- =============================================
-- DATABASE: SISTEM ANTRIAN SHUTTLE BUS
-- =============================================

-- Hapus database jika sudah ada (opsional)
DROP DATABASE IF EXISTS `shuttlebus`;

-- Buat database baru
CREATE DATABASE `shuttlebus` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

-- Gunakan database
USE `shuttlebus`;

-- =============================================
-- TABEL: queue (Antrian)
-- =============================================
CREATE TABLE `queue` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `number` int(11) NOT NULL COMMENT 'Nomor antrian',
  `name` varchar(100) NOT NULL COMMENT 'Nama penumpang',
  `phone` varchar(20) DEFAULT NULL COMMENT 'Nomor telepon (opsional)',
  `destination` varchar(100) DEFAULT NULL COMMENT 'Tujuan bus',
  `departure_time` time DEFAULT NULL COMMENT 'Waktu keberangkatan',
  `status` enum('waiting','called','done') NOT NULL DEFAULT 'waiting' COMMENT 'Status antrian',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `called_at` timestamp NULL DEFAULT NULL COMMENT 'Waktu dipanggil',
  PRIMARY KEY (`id`),
  UNIQUE KEY `number` (`number`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =============================================
-- INSERT DATA SAMPLE (OPSIONAL)
-- =============================================
-- INSERT INTO `queue` (`number`, `name`, `phone`, `destination`, `departure_time`, `status`) VALUES
-- (1, 'John Doe', '08123456789', 'Bandara Soekarno-Hatta', '08:00:00', 'waiting'),
-- (2, 'Jane Smith', '08198765432', 'Stasiun Gambir', '10:30:00', 'waiting'),
-- (3, 'Bob Johnson', '08111222333', 'Bandara Soekarno-Hatta', '14:00:00', 'called');

-- =============================================
-- SELESAI
-- =============================================

-- =============================================
-- TABEL: users (Autentikasi)
-- =============================================
CREATE TABLE IF NOT EXISTS `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL UNIQUE,
  `password_hash` varchar(255) NOT NULL,
  `role` enum('admin','user') NOT NULL DEFAULT 'user',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Seed admin default (username: admin, password: admin123) - ganti di production
INSERT INTO `users` (`username`, `password_hash`, `role`) VALUES
('admin', '$2y$10$1xQ4m7yfxz3xw8gQ1q0OPOy8y6z1n6tq1XzJxwYyXk7m6xO8B2ZcW', 'admin')
ON DUPLICATE KEY UPDATE username = username;