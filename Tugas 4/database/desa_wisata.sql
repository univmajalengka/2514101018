-- Database: `desa_wisata`
-- Untuk dijalankan di MariaDB / MySQL (XAMPP / phpMyAdmin)

CREATE DATABASE IF NOT EXISTS `desa_wisata` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `desa_wisata`;

-- --------------------------------------------------------
-- Struktur tabel `paket_wisata`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `paket_wisata`;
CREATE TABLE `paket_wisata` (
  `id_paket` INT(11) NOT NULL AUTO_INCREMENT,
  `nama_paket` VARCHAR(100) NOT NULL,
  `deskripsi` TEXT NOT NULL,
  `gambar_url` VARCHAR(255) NOT NULL,
  `youtube_embed` VARCHAR(255) DEFAULT NULL,
  PRIMARY KEY (`id_paket`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `paket_wisata` (`id_paket`, `nama_paket`, `deskripsi`, `gambar_url`, `youtube_embed`) VALUES
(1, 'Tour Package 2 hari', 'Tour Package 2 Hari 1 peserta include pelayanan, penginapan dan transportasi.', 'https://images.unsplash.com/photo-1506744038136-46273834b3fb?auto=format&fit=crop&w=800&q=80', 'https://www.youtube.com/embed/dQw4w9WgXcQ'),
(2, 'Tour Package 2', 'Nikmati keindahan danau dan pegunungan hijau dengan suasana sejuk khas desa wisata.', 'https://images.unsplash.com/photo-1501785888041-af3ef285b470?auto=format&fit=crop&w=800&q=80', 'https://www.youtube.com/embed/tgbNymZ7vqY'),
(3, 'Paket Tour 2 Hari', 'Eksplorasi pesisir pantai eksotis dengan pemandangan laut biru jernih dan kuliner lokal.', 'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=800&q=80', NULL),
(4, 'Tour Package 2', 'Petualangan pulau dan perahu tradisional mengelilingi spot foto terbaik di kawasan wisata.', 'https://images.unsplash.com/photo-1537996194471-e657df975ab4?auto=format&fit=crop&w=800&q=80', NULL);

-- --------------------------------------------------------
-- Struktur tabel `pesanan`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `pesanan`;
CREATE TABLE `pesanan` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `nama` VARCHAR(100) NOT NULL,
  `phone` VARCHAR(30) NOT NULL,
  `tanggal_pesan` DATE NOT NULL,
  `jumlah_hari` INT(11) NOT NULL,
  `jumlah_peserta` INT(11) NOT NULL,
  `penginapan` ENUM('Y','N') NOT NULL DEFAULT 'N',
  `transportasi` ENUM('Y','N') NOT NULL DEFAULT 'N',
  `makanan` ENUM('Y','N') NOT NULL DEFAULT 'N',
  `harga_paket` BIGINT(20) NOT NULL,
  `total_tagihan` BIGINT(20) NOT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Contoh data awal sesuai PPT
INSERT INTO `pesanan` (`nama`, `phone`, `tanggal_pesan`, `jumlah_hari`, `jumlah_peserta`, `penginapan`, `transportasi`, `makanan`, `harga_paket`, `total_tagihan`) VALUES
('LSP INFORMATIKA', '085719195627', '2024-01-29', 2, 1, 'N', 'Y', 'Y', 1700000, 3400000),
('Muhaemin Test', '08125678', '2024-01-28', 1, 5, 'Y', 'N', 'Y', 1500000, 7500000),
('Sudirman', '08128663807', '2024-01-27', 1, 2, 'Y', 'Y', 'N', 2200000, 4400000),
('buana', '081286638888', '2024-01-26', 2, 3, 'Y', 'Y', 'Y', 2700000, 16200000),
('Muhaemin', '081286638888', '2024-01-25', 2, 2, 'Y', 'Y', 'Y', 2700000, 10800000);
