
CREATE DATABASE IF NOT EXISTS `db_lspshop`
DEFAULT CHARACTER SET utf8mb4
COLLATE utf8mb4_general_ci;

USE `db_lspshop`;

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";

-- Tabel Produk
CREATE TABLE IF NOT EXISTS `produk` (
    `id_produk` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
    `kode_produk` VARCHAR(50) NOT NULL,
    `nama_produk` VARCHAR(100) NOT NULL,
    `harga` INT(11) NOT NULL,
    `stok` INT(11) NOT NULL DEFAULT 0,
    `created_at` DATETIME DEFAULT NULL,
    `updated_at` DATETIME DEFAULT NULL,
    PRIMARY KEY (`id_produk`),
    UNIQUE KEY `uq_produk_kode_produk` (`kode_produk`)
) ENGINE=InnoDB
DEFAULT CHARSET=utf8mb4
COLLATE=utf8mb4_general_ci;

-- Tabel Transaksi
CREATE TABLE IF NOT EXISTS `transaksi` (
    `id_transaksi` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
    `id_produk` INT(11) UNSIGNED NOT NULL,
    `jumlah` INT(11) NOT NULL,
    `total_harga` INT(11) NOT NULL,
    `created_at` DATETIME DEFAULT NULL,
    `updated_at` DATETIME DEFAULT NULL,
    PRIMARY KEY (`id_transaksi`),
    KEY `idx_transaksi_produk` (`id_produk`),
    CONSTRAINT `fk_transaksi_produk`
        FOREIGN KEY (`id_produk`)
        REFERENCES `produk` (`id_produk`)
        ON UPDATE CASCADE
        ON DELETE RESTRICT
) ENGINE=InnoDB
DEFAULT CHARSET=utf8mb4
COLLATE=utf8mb4_general_ci;
