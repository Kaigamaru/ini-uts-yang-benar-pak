-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 29, 2025 at 06:27 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `gili_pesona`
--

-- --------------------------------------------------------

--
-- Table structure for table `about_section`
--

CREATE TABLE `about_section` (
  `id` int(11) NOT NULL,
  `tipe` enum('sejarah','visi','misi') NOT NULL,
  `konten` text NOT NULL,
  `foto` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `about_section`
--

INSERT INTO `about_section` (`id`, `tipe`, `konten`, `foto`) VALUES
(1, 'sejarah', 'Desa Wisata Gili Pesona berawal dari inisiatif masyarakat Dusun Jrakah, Desa Kebondowo, Kecamatan Banyubiru, yang melihat potensi besar desa mereka di bidang pariwisata alam dan budaya. Terinspirasi oleh keindahan alam di kaki Gunung Telomoyo dan pemandangan Rawa Pening, masyarakat mulai menata sebuah punthuk (bukit kecil) menjadi tempat wisata yang kini dikenal sebagai \"Gili Pesona\". Dengan semangat gotong royong, warga desa mengembangkan kawasan ini menjadi destinasi wisata berbasis ekowisata yang tetap menjaga kelestarian lingkungan, nilai budaya, serta memberi manfaat ekonomi bagi masyarakat lokal.', 'umum_1751121562.jpg'),
(2, 'visi', 'Menjadi desa wisata unggulan berbasis alam, budaya, dan edukasi yang berkelanjutan serta berdaya saing di tingkat regional maupun nasional.', 'umum_1751121562.jpg'),
(3, 'misi', 'Mengembangkan potensi wisata alam dan budaya secara kreatif dan berkelanjutan\r\nMemberdayakan masyarakat lokal melalui keterlibatan aktif dalam kegiatan pariwisata\r\nMeningkatkan kualitas sarana dan prasarana desa wisata\r\nMenyediakan pengalaman wisata yang edukatif, ramah lingkungan, dan berkesan bagi setiap pengunjung.', 'umum_1751121562.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `username`, `password`) VALUES
(2, 'admin', 'admin123');

-- --------------------------------------------------------

--
-- Table structure for table `admin_profil`
--

CREATE TABLE `admin_profil` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `foto` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin_profil`
--

INSERT INTO `admin_profil` (`id`, `nama`, `email`, `foto`) VALUES
(1, 'Deswita Gili Pesona', 'kebondowo@gmail.com', 'admin_1751119610.png');

-- --------------------------------------------------------

--
-- Table structure for table `contact_us`
--

CREATE TABLE `contact_us` (
  `id` int(11) NOT NULL,
  `alamat` text DEFAULT NULL,
  `telepon` varchar(20) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `ig` varchar(100) DEFAULT NULL,
  `tiktok` varchar(100) DEFAULT NULL,
  `wa` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `contact_us`
--

INSERT INTO `contact_us` (`id`, `alamat`, `telepon`, `email`, `ig`, `tiktok`, `wa`) VALUES
(1, 'Jrakah, Kebonsari, Kebondowo, Banyubiru, Semarang Regency, Central Java 50664', '(0298) 6053358', 'kebondowo@gmail.com', 'https://www.instagram.com/deswita_gilipesona?utm_source=ig_web_button_share_sheet&igsh=ZDNlZDc0MzIxN', 'https://www.tiktok.com/@desawisatagilipesona', '6283838481835');

-- --------------------------------------------------------

--
-- Table structure for table `destinasi`
--

CREATE TABLE `destinasi` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `gambar` varchar(255) DEFAULT NULL,
  `video` varchar(255) DEFAULT NULL,
  `kategori` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `destinasi`
--

INSERT INTO `destinasi` (`id`, `nama`, `deskripsi`, `gambar`, `video`, `kategori`) VALUES
(1, 'Tradisi Budaya Malam Syuro', 'Penampilan kuda lumping pada perayaan malam satu syuro', 'uploads/suro.jpg', NULL, 'Wisata Budaya'),
(2, 'Gardu Pandang', 'Menikmati indahnya rawa pening dari atas gardu pandang', 'uploads/gardu_pandang.jpg', NULL, 'Wisata Alam'),
(4, 'Peringatan 10 Muharram', 'Memperingati 10 Muharram bersama warga sekitar', 'uploads/muharam.jpg', NULL, 'Wisata Budaya'),
(11, 'Camping Ground', 'Menikmati indahnya malam hari dan City Light di Gili Pesona', 'uploads/WhatsApp Image 2025-06-27 at 11.23.43_ef95378d.jpg', NULL, 'Wisata Alam'),
(12, 'Kuda Lumping', 'Melihat atraksi kuda lumping pada malam satu syuro', 'uploads/WhatsApp Image 2025-06-27 at 11.23.44_dc4cdeee.jpg', NULL, 'Wisata Budaya'),
(13, 'Punthuk (Bukit Kecil)', 'View rawa Pening dan gunung Ungaran dari atas Punthuk', 'uploads/IMG-20250520-WA0027.jpg', NULL, 'Wisata Alam'),
(14, ' Keindahan Alam Gili Pesona – Harmoni Flora dan Panorama', 'Nikmati ketenangan alam di Gili Pesona, tempat di mana bunga-bunga cantik bermekaran di antara hijaunya pepohonan yang rimbun', 'uploads/IMG-20250627-WA0019.jpg', NULL, 'Wisata Alam'),
(15, 'Camping Ground (Drone)', 'Dokumentasi kegiatan camping Semarang Drone Community', '', 'uploads/videos/6860ed963deda.mp4', 'Wisata Alam');

-- --------------------------------------------------------

--
-- Table structure for table `paket_wisata`
--

CREATE TABLE `paket_wisata` (
  `id` int(11) NOT NULL,
  `nama` varchar(255) NOT NULL,
  `deskripsi` text NOT NULL,
  `harga` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `paket_wisata`
--

INSERT INTO `paket_wisata` (`id`, `nama`, `deskripsi`, `harga`) VALUES
(2, 'Menginap + Edukasi', 'Home Stay\r\nMakan 2 kali', 'Rp 100.000 / orang + Rp 100.000 / edukasi'),
(3, 'Menginap Non-Edukasi', 'Home Stay\r\nMakan 2 kali', 'Rp 100.000 / orang');

-- --------------------------------------------------------

--
-- Table structure for table `produk`
--

CREATE TABLE `produk` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `harga` decimal(10,2) NOT NULL,
  `gambar` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `produk`
--

INSERT INTO `produk` (`id`, `nama`, `deskripsi`, `harga`, `gambar`) VALUES
(7, 'Jalaran Jahe', 'Jahe laras tenan minuman herbal siap seduh', 25000.00, 'uploads/WhatsApp Image 2025-06-27 at 10.31.11_a846acf5.jpg'),
(8, 'Jalaran Temulawak', 'Temulawak asli Jrakah minuman herbal temulawak instan siap seduh', 25000.00, 'uploads/IMG-20250520-WA0029.jpg'),
(9, 'Gulamas', 'Gula semut manis asli dusun Jrakah', 25000.00, 'uploads/IMG-20250520-WA0021.jpg');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `about_section`
--
ALTER TABLE `about_section`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `admin_profil`
--
ALTER TABLE `admin_profil`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `contact_us`
--
ALTER TABLE `contact_us`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `destinasi`
--
ALTER TABLE `destinasi`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `paket_wisata`
--
ALTER TABLE `paket_wisata`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `produk`
--
ALTER TABLE `produk`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `about_section`
--
ALTER TABLE `about_section`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `admin_profil`
--
ALTER TABLE `admin_profil`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `contact_us`
--
ALTER TABLE `contact_us`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `destinasi`
--
ALTER TABLE `destinasi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `paket_wisata`
--
ALTER TABLE `paket_wisata`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `produk`
--
ALTER TABLE `produk`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
