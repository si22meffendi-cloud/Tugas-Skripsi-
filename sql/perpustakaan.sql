-- ============================================
-- Database: perpustakaan
-- Katalog Buku Perpustakaan
-- ============================================

CREATE DATABASE IF NOT EXISTS `perpustakaan` CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `perpustakaan`;

-- ============================================
-- Table structure for table `buku`
-- ============================================

CREATE TABLE IF NOT EXISTS `buku` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `tanggal` VARCHAR(50) DEFAULT NULL,
    `tanggal_penerimaan` VARCHAR(50) DEFAULT NULL,
    `nomor_urut` VARCHAR(20) DEFAULT NULL,
    `nomor_induk` VARCHAR(50) DEFAULT NULL,
    `pengarang` VARCHAR(255) DEFAULT NULL,
    `judul` VARCHAR(500) NOT NULL,
    `cetakan` VARCHAR(50) DEFAULT NULL,
    `penerbit` VARCHAR(255) DEFAULT NULL,
    `tahun_terbit` VARCHAR(20) DEFAULT NULL,
    `sumber_asal` VARCHAR(100) DEFAULT NULL,
    `eksemplar` INT DEFAULT 1,
    `harga` VARCHAR(50) DEFAULT NULL,
    `isbn` VARCHAR(50) DEFAULT NULL,
    `keterangan` TEXT DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
