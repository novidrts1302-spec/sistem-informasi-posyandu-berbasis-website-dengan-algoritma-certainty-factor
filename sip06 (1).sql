-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 04, 2026 at 02:09 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `sip06`
--

-- --------------------------------------------------------

--
-- Table structure for table `balita`
--

CREATE TABLE `balita` (
  `id` int(11) NOT NULL,
  `orang_tua_id` int(11) NOT NULL,
  `nik_balita` varchar(16) NOT NULL,
  `nama_balita` varchar(100) NOT NULL,
  `jenis_kelamin` enum('Laki-Laki','Perempuan') NOT NULL,
  `tanggal_lahir` date NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `balita`
--

INSERT INTO `balita` (`id`, `orang_tua_id`, `nik_balita`, `nama_balita`, `jenis_kelamin`, `tanggal_lahir`, `created_at`) VALUES
(1, 1, '3204335340502003', 'Aisyah ', 'Perempuan', '2023-11-13', '2026-09-03 21:12:26');

-- --------------------------------------------------------

--
-- Table structure for table `orang_tua`
--

CREATE TABLE `orang_tua` (
  `id` int(11) NOT NULL,
  `nama_orang_tua` varchar(100) NOT NULL,
  `no_hp` varchar(15) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orang_tua`
--

INSERT INTO `orang_tua` (`id`, `nama_orang_tua`, `no_hp`, `created_at`) VALUES
(1, 'Ibu ros', NULL, '2026-09-03 21:12:26');

-- --------------------------------------------------------

--
-- Table structure for table `pemeriksaan_balita`
--

CREATE TABLE `pemeriksaan_balita` (
  `id` int(11) NOT NULL,
  `balita_id` int(11) NOT NULL,
  `kader_id` int(11) DEFAULT NULL,
  `tanggal_pemeriksaan` date NOT NULL,
  `umur_bulan` int(11) NOT NULL,
  `tinggi_badan` decimal(5,2) NOT NULL,
  `berat_badan` decimal(5,2) NOT NULL,
  `lingkar_kepala` decimal(5,2) DEFAULT NULL,
  `indikasi_status` enum('Risiko','Stunting','Normal') NOT NULL DEFAULT 'Normal',
  `analisis_stunting` enum('Normal','Terindikasi Stunting') NOT NULL DEFAULT 'Normal',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pemeriksaan_balita`
--

INSERT INTO `pemeriksaan_balita` (`id`, `balita_id`, `kader_id`, `tanggal_pemeriksaan`, `umur_bulan`, `tinggi_badan`, `berat_badan`, `lingkar_kepala`, `indikasi_status`, `analisis_stunting`, `created_at`) VALUES
(5, 1, NULL, '2026-09-04', 0, 100.00, 1.90, 15.00, 'Normal', 'Normal', '2026-09-04 00:35:37');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `email` varchar(100) NOT NULL,
  `telepon` varchar(20) DEFAULT NULL,
  `no_kk` varchar(20) DEFAULT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `akses` enum('kader','admin','orang_tua') NOT NULL DEFAULT 'kader',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `email`, `telepon`, `no_kk`, `username`, `password`, `akses`, `created_at`) VALUES
(1, 'ndrts1213@gmail.com', '0895398511152', '3204335311020005', 'ndrts1213@gmail.com', '$2y$10$thJlE10cd./s3Wfu3aY2dOJSW9ePLsGqgMjlrCgwLwez7DU5RSLLq', 'kader', '2026-09-03 14:05:08'),
(4, 'novidrts1311@gmail.com', '0895398511153', '32043354120204', 'novidrts1311@gmail.com', '$2y$10$943zcNFuI//PI224rizugOvUrO5RNL90QenbqICV7FeE2uZZ06zxK', 'orang_tua', '2026-09-03 19:49:58'),
(5, 'novidrts13@gmail.com', '0895398511153', '320433541202008', 'novidrts13@gmail.com', '$2y$10$jwgWtTWXNak9rhP/mEw3ouNVVjRb/obl6IWupqMbHzjTRYJrmw.A.', 'orang_tua', '2026-09-03 20:06:41');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `balita`
--
ALTER TABLE `balita`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nik_balita` (`nik_balita`),
  ADD KEY `orang_tua_id` (`orang_tua_id`);

--
-- Indexes for table `orang_tua`
--
ALTER TABLE `orang_tua`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `pemeriksaan_balita`
--
ALTER TABLE `pemeriksaan_balita`
  ADD PRIMARY KEY (`id`),
  ADD KEY `balita_id` (`balita_id`),
  ADD KEY `kader_id` (`kader_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `balita`
--
ALTER TABLE `balita`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `orang_tua`
--
ALTER TABLE `orang_tua`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `pemeriksaan_balita`
--
ALTER TABLE `pemeriksaan_balita`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `balita`
--
ALTER TABLE `balita`
  ADD CONSTRAINT `balita_ibfk_1` FOREIGN KEY (`orang_tua_id`) REFERENCES `orang_tua` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `pemeriksaan_balita`
--
ALTER TABLE `pemeriksaan_balita`
  ADD CONSTRAINT `pemeriksaan_balita_ibfk_1` FOREIGN KEY (`balita_id`) REFERENCES `balita` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `pemeriksaan_balita_ibfk_2` FOREIGN KEY (`kader_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
