-- =============================================
-- MIGRATION: Tambah Field departure_time ke Tabel queue
-- =============================================
-- File ini digunakan untuk menambahkan field departure_time (waktu keberangkatan)
-- pada database yang sudah ada tanpa menghapus data
--
-- CARA MENGGUNAKAN:
-- 1. Pastikan database 'shuttlebus' sudah ada
-- 2. Jalankan file ini melalui phpMyAdmin atau command line MySQL
-- 3. Jika kolom sudah ada, akan muncul error - itu normal, abaikan saja

USE `shuttlebus`;

-- Tambahkan kolom departure_time
-- Jika kolom sudah ada, jalankan query ini akan error - itu normal
-- Untuk menghindari error, cek dulu apakah kolom sudah ada:
-- SELECT COLUMN_NAME FROM INFORMATION_SCHEMA.COLUMNS 
-- WHERE TABLE_SCHEMA = 'shuttlebus' AND TABLE_NAME = 'queue' AND COLUMN_NAME = 'departure_time';

ALTER TABLE `queue` 
ADD COLUMN `departure_time` time DEFAULT NULL COMMENT 'Waktu keberangkatan' AFTER `destination`;

-- =============================================
-- SELESAI
-- =============================================
