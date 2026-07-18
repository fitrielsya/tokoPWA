CREATE DATABASE IF NOT EXISTS toko_pwa;
USE toko_pwa;

CREATE TABLE IF NOT EXISTS `barang` (
  `id` INT(11) AUTO_INCREMENT PRIMARY KEY,
  `nama_barang` VARCHAR(255) NOT NULL,
  `harga` DECIMAL(15,2) NOT NULL DEFAULT 0,
  `stok` INT(11) NOT NULL DEFAULT 0,
  `kategori` VARCHAR(100) DEFAULT NULL,
  `gambar` VARCHAR(255) DEFAULT NULL,
  `kode_qr` VARCHAR(255) NULL DEFAULT NULL,
  `latitude` VARCHAR(50) NULL DEFAULT NULL,
  `longitude` VARCHAR(50) NULL DEFAULT NULL
);

-- Masukkan data dummy
INSERT INTO `barang` (`nama_barang`, `harga`, `stok`, `kategori`, `kode_qr`, `latitude`, `longitude`) VALUES
('Laptop ASUS VivoBook', 8500000, 5, 'Elektronik', '123456789', '-6.2088', '106.8456'),
('Minyak Angin Cap Kapak', 12500, 35, 'Umum', '8994472000038', NULL, NULL);