-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 11, 2025 at 07:07 AM
-- Server version: 8.4.3
-- PHP Version: 8.3.16

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `lelangonline`
--

-- --------------------------------------------------------

--
-- Table structure for table `history_lelang`
--

CREATE TABLE `history_lelang` (
  `id_history` int NOT NULL,
  `id_lelang` int NOT NULL,
  `id_barang` int NOT NULL,
  `id_user` int NOT NULL,
  `penawaran_harga` int NOT NULL,
  `status` enum('tunda','pemenang','kalah') DEFAULT 'tunda'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `history_lelang`
--

INSERT INTO `history_lelang` (`id_history`, `id_lelang`, `id_barang`, `id_user`, `penawaran_harga`, `status`) VALUES
(12, 1, 34, 5, 45000, 'kalah'),
(13, 1, 34, 6, 50000, 'pemenang'),
(14, 3, 36, 6, 12000, 'kalah'),
(15, 2, 35, 5, 100000, 'pemenang'),
(16, 3, 36, 5, 45000, 'pemenang');

-- --------------------------------------------------------

--
-- Table structure for table `tb_barang`
--

CREATE TABLE `tb_barang` (
  `id_barang` int NOT NULL,
  `nama_barang` varchar(255) NOT NULL,
  `tgl` date NOT NULL,
  `harga_awal` int NOT NULL,
  `deskripsi_barang` text NOT NULL,
  `foto` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `tb_barang`
--

INSERT INTO `tb_barang` (`id_barang`, `nama_barang`, `tgl`, `harga_awal`, `deskripsi_barang`, `foto`) VALUES
(34, ' Wallpaper HD', '2025-09-17', 40000, 'hd', '[\"1758120946_68cacbf2b558c.jpeg\",\"1758120946_68cacbf2b606d.jpg\",\"1758120946_68cacbf2b6df5.jpg\",\"1758120946_68cacbf2b7fe3.jpeg\"]'),
(35, 'Sketsa Gelombang Agung', '2025-09-17', 10000, 'Ini adalah interpretasi minimalis dari karya seni Jepang yang ikonik, The Great Wave off Kanagawa oleh Hokusai. Dengan skema warna hitam-putih, gambar ini berfokus pada garis-garis halus yang membentuk gelombang besar, perahu-perahu nelayan, dan Gunung Fuji yang jauh. Kesederhanaan desainnya memberikan tampilan yang modern dan elegan, cocok untuk mereka yang menyukai seni klasik dengan sentuhan kontemporer.', '[\"1758120874_68cacbaa46888.jpeg\"]'),
(36, 'Gerbang Torii Merah Darah', '2025-09-17', 10000, 'Ilustrasi yang memukau ini menampilkan suasana mistis dan sedikit suram. Sebuah gerbang torii tradisional Jepang berdiri di tengah lanskap bersalju yang diterangi cahaya bulan. Yang paling menonjol adalah pepohonan dengan daun merah menyala yang kontras dengan warna biru gelap di sekitarnya, menciptakan nuansa yang dramatis. Di kejauhan, siluet seorang samurai terlihat, menambah kesan misterius dan heroik.', '[\"1758121083_68cacc7b4376b.jpeg\"]'),
(37, 'Kastil Langit Malam', '2025-09-17', 10000, '\r\nWallpaper ini menggambarkan sebuah kompleks istana megah yang berada di puncak gunung, seolah-olah mengambang di atas awan. Langit malam yang diterangi oleh bulan dan lampion-lampion yang mengambang menciptakan suasana yang magis dan damai. Pemandangan dari atas bukit ini menampilkan arsitektur tradisional Tiongkok yang detail dan megah, memberikan kesan dongeng dan agung', '[\"1758121129_68cacca924fd1.jpg\"]'),
(38, 'Kota Musim Semi di Atas Awan', '2025-09-17', 10000, '\r\nSebuah pemandangan fantastis dari kota tradisional Tiongkok yang besar, dikelilingi oleh pegunungan dan awan. Gambar ini dipenuhi dengan warna-warna cerah dari pohon-pohon sakura yang sedang mekar, menciptakan suasana yang indah dan penuh harapan. Kompleks bangunan istana dan jembatan yang rumit menunjukkan kemakmuran dan keagungan. Cahaya matahari yang menyinari dari kejauhan menambah kesan cerah dan damai pada seluruh lanskap.', '[\"1758121180_68caccdcd7796.jpg\"]'),
(39, 'Wallpaper HD', '2025-09-22', 30000, 'hd', '[\"1758503577_68d0a2995660b.gif\"]');

-- --------------------------------------------------------

--
-- Table structure for table `tb_foto`
--

CREATE TABLE `tb_foto` (
  `id` int NOT NULL,
  `foto` text NOT NULL,
  `namafoto` varchar(255) NOT NULL,
  `deskripsi` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `tb_foto`
--

INSERT INTO `tb_foto` (`id`, `foto`, `namafoto`, `deskripsi`) VALUES
(12, '175790512268c780e2039302.17478178.jpeg', 'Sketsa Gelombang Agung', 'Ini adalah interpretasi minimalis dari karya seni Jepang yang ikonik, The Great Wave off Kanagawa oleh Hokusai. Dengan skema warna hitam-putih, gambar ini berfokus pada garis-garis halus yang membentuk gelombang besar, perahu-perahu nelayan, dan Gunung Fuji yang jauh. Kesederhanaan desainnya memberikan tampilan yang modern dan elegan, cocok untuk mereka yang menyukai seni klasik dengan sentuhan kontemporer.'),
(13, '175811955268cac680a47fb3.81756731.jpeg', 'Gerbang Torii Merah Darah', ' Ilustrasi yang memukau ini menampilkan suasana mistis dan sedikit suram. Sebuah gerbang torii tradisional Jepang berdiri di tengah lanskap bersalju yang diterangi cahaya bulan. Yang paling menonjol adalah pepohonan dengan daun merah menyala yang kontras dengan warna biru gelap di sekitarnya, menciptakan nuansa yang dramatis. Di kejauhan, siluet seorang samurai terlihat, menambah kesan misterius dan heroik.'),
(14, '175811959068cac6a6c07761.17068705.jpg', 'Kastil Langit Malam', 'Wallpaper ini menggambarkan sebuah kompleks istana megah yang berada di puncak gunung, seolah-olah mengambang di atas awan. Langit malam yang diterangi oleh bulan dan lampion-lampion yang mengambang menciptakan suasana yang magis dan damai. Pemandangan dari atas bukit ini menampilkan arsitektur tradisional Tiongkok yang detail dan megah, memberikan kesan dongeng dan agung'),
(15, '175811964968cac6e142bd03.95618685.jpg', ' Kota Musim Semi di Atas Awan', 'Sebuah pemandangan fantastis dari kota tradisional Tiongkok yang besar, dikelilingi oleh pegunungan dan awan. Gambar ini dipenuhi dengan warna-warna cerah dari pohon-pohon sakura yang sedang mekar, menciptakan suasana yang indah dan penuh harapan. Kompleks bangunan istana dan jembatan yang rumit menunjukkan kemakmuran dan keagungan. Cahaya matahari yang menyinari dari kejauhan menambah kesan cerah dan damai pada seluruh lanskap.');

-- --------------------------------------------------------

--
-- Table structure for table `tb_lelang`
--

CREATE TABLE `tb_lelang` (
  `id_lelang` int NOT NULL,
  `id_barang` int NOT NULL,
  `tgl_lelang` date NOT NULL,
  `harga_akhir` int DEFAULT NULL,
  `id_user` int DEFAULT NULL,
  `id_petugas` int DEFAULT NULL,
  `status` enum('dibuka','ditutup','batal') DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `tb_lelang`
--

INSERT INTO `tb_lelang` (`id_lelang`, `id_barang`, `tgl_lelang`, `harga_akhir`, `id_user`, `id_petugas`, `status`) VALUES
(1, 34, '2025-09-18', 50000, NULL, NULL, 'ditutup'),
(2, 35, '2025-09-18', 100000, NULL, NULL, 'dibuka'),
(3, 36, '2025-09-18', 45000, NULL, NULL, 'dibuka');

-- --------------------------------------------------------

--
-- Table structure for table `tb_masyarakat`
--

CREATE TABLE `tb_masyarakat` (
  `id_user` int NOT NULL,
  `nama_lengkap` varchar(255) NOT NULL,
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `password` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `telp` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `tb_masyarakat`
--

INSERT INTO `tb_masyarakat` (`id_user`, `nama_lengkap`, `email`, `password`, `telp`) VALUES
(5, 'saya', 'user@gm.cm', '$2y$10$g7m6kHySs1QaAnsmKZCrVeO1DHStC3CXh6jnBqPEX1rye7CHR35cm', '08123'),
(6, 'user1', 'user1@gm.cm', '$2y$10$zL9EnWyWuWcyGD.KhjD9/ewBKIc9NwkWo0C.V8NqHR.yj7MH7p63m', '08123');

-- --------------------------------------------------------

--
-- Table structure for table `tb_petugas`
--

CREATE TABLE `tb_petugas` (
  `id_petugas` int NOT NULL,
  `nama_petugas` varchar(255) NOT NULL,
  `username` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `level` enum('administrator','petugas') CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `tb_petugas`
--

INSERT INTO `tb_petugas` (`id_petugas`, `nama_petugas`, `username`, `password`, `level`) VALUES
(7, 'admin', 'admin@gm.com', 'admin123', 'administrator'),
(9, 'peguas', 'petugas@gm.com', '1234', 'petugas'),
(10, 'admin2', 'admin2@gm.cm', '123', 'administrator');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `history_lelang`
--
ALTER TABLE `history_lelang`
  ADD PRIMARY KEY (`id_history`),
  ADD KEY `id_lelang` (`id_lelang`),
  ADD KEY `id_barang` (`id_barang`,`id_user`),
  ADD KEY `id_user` (`id_user`);

--
-- Indexes for table `tb_barang`
--
ALTER TABLE `tb_barang`
  ADD PRIMARY KEY (`id_barang`);

--
-- Indexes for table `tb_foto`
--
ALTER TABLE `tb_foto`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tb_lelang`
--
ALTER TABLE `tb_lelang`
  ADD PRIMARY KEY (`id_lelang`),
  ADD KEY `id_user` (`id_user`),
  ADD KEY `id_petugas` (`id_petugas`),
  ADD KEY `id_barang` (`id_barang`);

--
-- Indexes for table `tb_masyarakat`
--
ALTER TABLE `tb_masyarakat`
  ADD PRIMARY KEY (`id_user`),
  ADD UNIQUE KEY `unique_email` (`email`);

--
-- Indexes for table `tb_petugas`
--
ALTER TABLE `tb_petugas`
  ADD PRIMARY KEY (`id_petugas`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `history_lelang`
--
ALTER TABLE `history_lelang`
  MODIFY `id_history` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `tb_barang`
--
ALTER TABLE `tb_barang`
  MODIFY `id_barang` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=40;

--
-- AUTO_INCREMENT for table `tb_foto`
--
ALTER TABLE `tb_foto`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `tb_lelang`
--
ALTER TABLE `tb_lelang`
  MODIFY `id_lelang` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `tb_masyarakat`
--
ALTER TABLE `tb_masyarakat`
  MODIFY `id_user` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `tb_petugas`
--
ALTER TABLE `tb_petugas`
  MODIFY `id_petugas` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `history_lelang`
--
ALTER TABLE `history_lelang`
  ADD CONSTRAINT `history_lelang_ibfk_2` FOREIGN KEY (`id_barang`) REFERENCES `tb_barang` (`id_barang`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `history_lelang_ibfk_3` FOREIGN KEY (`id_user`) REFERENCES `tb_masyarakat` (`id_user`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `tb_lelang`
--
ALTER TABLE `tb_lelang`
  ADD CONSTRAINT `tb_lelang_ibfk_1` FOREIGN KEY (`id_user`) REFERENCES `tb_masyarakat` (`id_user`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `tb_lelang_ibfk_2` FOREIGN KEY (`id_petugas`) REFERENCES `tb_petugas` (`id_petugas`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `tb_lelang_ibfk_3` FOREIGN KEY (`id_barang`) REFERENCES `tb_barang` (`id_barang`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
