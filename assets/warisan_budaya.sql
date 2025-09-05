-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 05, 2025 at 04:58 AM
-- Server version: 10.4.25-MariaDB
-- PHP Version: 7.4.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `warisan_budaya`
--

-- --------------------------------------------------------

--
-- Table structure for table `pengajuan_warisan`
--

CREATE TABLE `pengajuan_warisan` (
  `id` int(11) NOT NULL,
  `id_user` int(11) NOT NULL,
  `nama` varchar(255) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `lokasi` varchar(100) DEFAULT NULL,
  `kategori` varchar(50) DEFAULT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `status` enum('pending','diterima','ditolak') DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `pengajuan_warisan`
--

INSERT INTO `pengajuan_warisan` (`id`, `id_user`, `nama`, `deskripsi`, `lokasi`, `kategori`, `foto`, `status`, `created_at`) VALUES
(1, 2, 'Aril', 'adalaha seorang manuasian dkdakla ', '-8.558304,116.323472', 'Benda', 'uploads/1756888986_Crabmeat.png', 'diterima', '2025-09-03 08:43:06'),
(2, 2, 'BQ diyah', 'adalah', '-8.775426,116.178205', 'Benda', 'uploads/1756889569_Diagram alir penelitian.png', 'ditolak', '2025-09-03 08:52:49'),
(3, 4, 'Batu belek', 'adsdd', '-8.587687,116.376850', 'Benda', 'uploads/1756953515_Screenshot (5).png', 'ditolak', '2025-09-04 02:38:35'),
(4, 2, 'dont', 'x,:,x:', '-8.590937,116.116047', 'Benda', 'uploads/1756960969_Screenshot (1).png', 'diterima', '2025-09-04 04:42:49'),
(5, 5, 'fsgha', 'Warisan adalah seluruh harta kekayaan, aset, dan utang yang ditinggalkan oleh seseorang setelah meninggal dunia, yang kemudian dialihkan kepada ahli waris berdasarkan hukum yang berlaku. Di Indonesia, ada tiga jenis hukum yang mengatur pembagian warisan: hukum waris Islam (Syariah), hukum waris adat, dan hukum perdata (KUH Perdata)', '-8.738722,116.404656', 'Non Benda', '', 'diterima', '2025-09-04 07:38:10'),
(6, 5, 'ffdfg', 'vbgffdsg', '-8.475952,116.067968', 'Non Benda', 'uploads/1756971618_klaten.png', 'pending', '2025-09-04 07:40:18'),
(7, 2, 'AA', 'Warisan adalah seluruh harta kekayaan, aset, dan utang yang ditinggalkan oleh seseorang setelah meninggal dunia, yang kemudian dialihkan kepada ahli waris berdasarkan hukum yang berlaku. Di Indonesia, ada tiga jenis hukum yang mengatur pembagian warisan: hukum waris Islam (Syariah), hukum waris adat, dan hukum perdata (KUH Perdata)', '-8.401649,116.672543', 'Non Benda', 'uploads/1756971928_839d7328b67396cdb29424f62618c0b6 (1).jpg', 'pending', '2025-09-04 07:45:28');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id_user` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `username` varchar(100) NOT NULL,
  `password` varchar(100) NOT NULL,
  `role` enum('admin','user') DEFAULT 'user'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id_user`, `nama`, `username`, `password`, `role`) VALUES
(2, 'YOGA', 'my@gmail.com', '123', 'user'),
(3, 'Administrator', 'admin@warisan.com', 'admin123', 'admin'),
(4, 'lina', 'lina@gmail.com', 'lina', 'user'),
(5, 'dina', 'dina@gmail.com', '1234', 'user');

-- --------------------------------------------------------

--
-- Table structure for table `warisan_budaya`
--

CREATE TABLE `warisan_budaya` (
  `id_warisan` int(11) NOT NULL,
  `nama` varchar(255) NOT NULL,
  `deskripsi` text NOT NULL,
  `latitude` decimal(10,7) NOT NULL,
  `longitude` decimal(10,7) NOT NULL,
  `kategori` enum('Benda','Non Benda') NOT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `id_pengajuan` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `warisan_budaya`
--

INSERT INTO `warisan_budaya` (`id_warisan`, `nama`, `deskripsi`, `latitude`, `longitude`, `kategori`, `foto`, `created_at`, `id_pengajuan`) VALUES
(1, 'BEU NYALE', 'BEU NYALE adalah tradisi Suku Sasak di Lombok yang artinya \"menangkap cacing laut\" (Nyale) \r\nyang merupakan sejenis cacing laut (annelida) yang muncul ke permukaan di \r\npantai, biasanya dilakukan di bulan ke-10 kalender Sasak, dan terhubung dengan \r\nlegenda Putri Mandalika. Tradisi ini adalah pesta rakyat besar yang melibatkan \r\nribuan wisatawan. ', '-8.8860946', '116.2758858', 'Non Benda', 'uploads/1756879617_Bau_Nyale_festival.jpg', '2025-09-03 06:06:57', NULL),
(2, 'daa', 'daljdlajd fafajljasf af;af', '-8.5195421', '116.3275931', 'Benda', 'uploads/1756881929_Asta Black Clover _3 (1).jpeg', '2025-09-03 06:45:29', NULL),
(3, 'Aril', 'dLDLmd', '-8.6634775', '116.4196296', 'Benda', 'uploads/1756882384_killua-gon-s2pf9w3qs51q8bzg.jpg', '2025-09-03 06:53:04', NULL),
(4, 'dbabdka', 'dam;dma;d adlamda', '-8.3910352', '116.1925361', 'Non Benda', 'uploads/1756882453_Crabmeat.png', '2025-09-03 06:54:13', NULL),
(5, 'yoga', 'faa', '-8.5073187', '116.1984672', 'Benda', 'uploads/1756882500_194837.png', '2025-09-03 06:55:00', NULL),
(8, 'dont', 'x,:,x:', '-8.5909370', '116.1160470', 'Benda', 'uploads/1756960969_Screenshot (1).png', '2025-09-04 04:43:18', NULL),
(9, 'fsgha', 'Warisan adalah seluruh harta kekayaan, aset, dan utang yang ditinggalkan oleh seseorang setelah meninggal dunia, yang kemudian dialihkan kepada ahli waris berdasarkan hukum yang berlaku. Di Indonesia, ada tiga jenis hukum yang mengatur pembagian warisan: hukum waris Islam (Syariah), hukum waris adat, dan hukum perdata (KUH Perdata)', '-8.7387220', '116.4046560', 'Non Benda', 'uploads/1756972756_839d7328b67396cdb29424f62618c0b6 (1).jpg', '2025-09-04 07:39:08', NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `pengajuan_warisan`
--
ALTER TABLE `pengajuan_warisan`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_pengajuan_user` (`id_user`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id_user`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `warisan_budaya`
--
ALTER TABLE `warisan_budaya`
  ADD PRIMARY KEY (`id_warisan`),
  ADD KEY `fk_warisan_pengajuan` (`id_pengajuan`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `pengajuan_warisan`
--
ALTER TABLE `pengajuan_warisan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id_user` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `warisan_budaya`
--
ALTER TABLE `warisan_budaya`
  MODIFY `id_warisan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `pengajuan_warisan`
--
ALTER TABLE `pengajuan_warisan`
  ADD CONSTRAINT `fk_pengajuan_user` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `warisan_budaya`
--
ALTER TABLE `warisan_budaya`
  ADD CONSTRAINT `fk_warisan_pengajuan` FOREIGN KEY (`id_pengajuan`) REFERENCES `pengajuan_warisan` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
