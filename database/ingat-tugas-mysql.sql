-- ============================================================
-- Ingat Tugas - Skema database MySQL untuk InfinityFree
-- Impor file ini lewat phpMyAdmin (tab Import) setelah
-- database MySQL dibuat di control panel InfinityFree.
--
-- PERINGATAN: file ini menghapus tabel `tugas` yang sudah ada
-- lalu membuatnya ulang, sehingga seluruh data tugas lama ikut
-- terhapus. Jangan diimpor ulang setelah aplikasi dipakai.
-- ============================================================

SET NAMES utf8mb4;
SET time_zone = '+08:00';

DROP TABLE IF EXISTS `tugas`;

CREATE TABLE `tugas` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `mata_kuliah` VARCHAR(100) NOT NULL,
    `judul` VARCHAR(150) NOT NULL,
    `deadline` DATE NOT NULL,
    `kesulitan` TINYINT UNSIGNED NOT NULL DEFAULT 2,
    `selesai` TINYINT(1) NOT NULL DEFAULT 0,
    `created_at` TIMESTAMP NULL DEFAULT NULL,
    `updated_at` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- Data contoh (opsional).
-- Tanggal dibuat relatif terhadap hari impor agar statusnya
-- langsung beragam: Terlambat, Hari ini, Mendesak, Aman, Selesai.
-- Hapus blok INSERT ini jika ingin mulai dari database kosong.
-- ------------------------------------------------------------

INSERT INTO `tugas` (`mata_kuliah`, `judul`, `deadline`, `kesulitan`, `selesai`, `created_at`, `updated_at`) VALUES
('Statistika', 'Tugas regresi linear', DATE_SUB(CURDATE(), INTERVAL 3 DAY), 3, 0, NOW(), NOW()),
('Algoritma dan Pemrograman', 'Analisis kompleksitas algoritma sorting', DATE_SUB(CURDATE(), INTERVAL 1 DAY), 3, 0, NOW(), NOW()),
('Jaringan Komputer', 'Laporan praktikum subnetting', CURDATE(), 2, 0, NOW(), NOW()),
('Basis Data', 'ERD sistem perpustakaan', DATE_ADD(CURDATE(), INTERVAL 1 DAY), 1, 0, NOW(), NOW()),
('Struktur Data', 'Implementasi linked list', DATE_ADD(CURDATE(), INTERVAL 3 DAY), 2, 0, NOW(), NOW()),
('Pemrograman Web', 'Membuat aplikasi CRUD Laravel', DATE_ADD(CURDATE(), INTERVAL 14 DAY), 3, 0, NOW(), NOW()),
('Sistem Operasi', 'Resume manajemen memori', DATE_SUB(CURDATE(), INTERVAL 1 DAY), 1, 1, NOW(), NOW());
