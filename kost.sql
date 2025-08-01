-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 30, 2025 at 05:58 AM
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
-- Database: `kost`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id_admin` int(11) NOT NULL,
  `username_admin` varchar(50) DEFAULT NULL,
  `no_hp_admin` int(11) DEFAULT NULL,
  `nama_admin` varchar(40) DEFAULT NULL,
  `password_admin` varchar(40) DEFAULT NULL,
  `alamat_admin` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id_admin`, `username_admin`, `no_hp_admin`, `nama_admin`, `password_admin`, `alamat_admin`) VALUES
(1, 'lanesra@gmail.com', 87187639, 'a5375c7f48244c8f4876ee6f97bbda4d91fe1665', NULL, NULL),
(2, 'lanesra@gmail.com', 8757824, 'lanesraaa', 'a5375c7f48244c8f4876ee6f97bbda4d91fe1665', 'situbondo'),
(3, 'admin@gmail.com', 8757824, 'admin', 'd033e22ae348aeb5660fc2140aec35850c4da997', 'sleman');

-- --------------------------------------------------------

--
-- Table structure for table `bayar`
--

CREATE TABLE `bayar` (
  `id_pembayaran` int(11) NOT NULL,
  `id_kamar` int(11) NOT NULL,
  `bulan` varchar(2) NOT NULL,
  `tahun` varchar(4) NOT NULL,
  `status` enum('Belum Bayar','Sudah Bayar') DEFAULT 'Belum Bayar',
  `tanggal_pembayaran` date NOT NULL,
  `jumlah_pembayaran` int(11) NOT NULL,
  `bukti_pembayaran` varchar(255) NOT NULL,
  `id_pelanggan` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `kamar`
--

CREATE TABLE `kamar` (
  `id_kamar` int(11) NOT NULL,
  `no` int(11) NOT NULL,
  `fasilitas` text NOT NULL,
  `foto_kamar` varchar(255) NOT NULL,
  `harga` int(11) NOT NULL,
  `status` enum('Kosong','Terisi','','') NOT NULL,
  `id_pelanggan` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `pelanggan`
--

CREATE TABLE `pelanggan` (
  `id_pelanggan` int(11) NOT NULL,
  `username_pelanggan` varchar(50) DEFAULT NULL,
  `no_hp_pelanggan` int(11) DEFAULT NULL,
  `nama_pelanggan` varchar(40) DEFAULT NULL,
  `password_pelanggan` varchar(40) DEFAULT NULL,
  `alamat_pelanggan` varchar(100) DEFAULT NULL,
  `ruangan/kamar` int(11) NOT NULL,
  `id_kamar` int(11) DEFAULT NULL,
  `durasi` int(11) DEFAULT NULL,
  `tanggal_keluar` date DEFAULT NULL,
  `tanggal_masuk` date DEFAULT NULL,
  `sisa_waktu` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pelanggan`
--

INSERT INTO `pelanggan` (`id_pelanggan`, `username_pelanggan`, `no_hp_pelanggan`, `nama_pelanggan`, `password_pelanggan`, `alamat_pelanggan`, `ruangan/kamar`, `id_kamar`, `durasi`, `tanggal_keluar`, `tanggal_masuk`, `sisa_waktu`) VALUES
(1, 'melza@gmail.com', 876874382, 'melza', 'e751ea6148027309f2312afcadcbb49577e52185', 'condong catur', 0, NULL, 1, '2025-07-23', '2025-07-22', NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id_admin`);

--
-- Indexes for table `bayar`
--
ALTER TABLE `bayar`
  ADD PRIMARY KEY (`id_pembayaran`),
  ADD KEY `fk_bayar_pelanggan` (`id_pelanggan`),
  ADD KEY `fk_bayar_kamar` (`id_kamar`);

--
-- Indexes for table `kamar`
--
ALTER TABLE `kamar`
  ADD PRIMARY KEY (`id_kamar`),
  ADD UNIQUE KEY `id_kamar` (`id_kamar`);

--
-- Indexes for table `pelanggan`
--
ALTER TABLE `pelanggan`
  ADD PRIMARY KEY (`id_pelanggan`),
  ADD KEY `fk_pelanggan_kamar` (`id_kamar`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id_admin` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `bayar`
--
ALTER TABLE `bayar`
  MODIFY `id_pembayaran` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `kamar`
--
ALTER TABLE `kamar`
  MODIFY `id_kamar` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `pelanggan`
--
ALTER TABLE `pelanggan`
  MODIFY `id_pelanggan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
