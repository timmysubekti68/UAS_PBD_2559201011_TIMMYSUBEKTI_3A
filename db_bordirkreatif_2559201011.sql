-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 31, 2026 at 02:30 AM
-- Server version: 10.11.16-MariaDB
-- PHP Version: 8.5.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_bordirkreatif_2559201011`
--

-- --------------------------------------------------------

--
-- Table structure for table `tbl_detail_pesanan_1011`
--

CREATE TABLE `tbl_detail_pesanan_1011` (
  `id_detail` varchar(5) NOT NULL,
  `id_pesanan` varchar(5) NOT NULL,
  `id_layanan` varchar(5) NOT NULL,
  `keterangan_desain` text NOT NULL,
  `jumlah` int(11) NOT NULL,
  `tarif` decimal(12,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_detail_pesanan_1011`
--

INSERT INTO `tbl_detail_pesanan_1011` (`id_detail`, `id_pesanan`, `id_layanan`, `keterangan_desain`, `jumlah`, `tarif`) VALUES
('D001', 'O001', 'L001', 'Bordir nama Andi', 2, 8000.00),
('D002', 'O001', 'L002', 'Logo sekolah warna biru', 1, 15000.00),
('D003', 'O002', 'L003', 'Logo perusahaan', 2, 20000.00),
('D004', 'O003', 'L005', 'Bordir topi hitam', 3, 25000.00),
('D005', 'O003', 'L006', 'Bordir tas sekolah', 1, 35000.00);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_kategori_1011`
--

CREATE TABLE `tbl_kategori_1011` (
  `id_kategori` varchar(5) NOT NULL,
  `nama_kategori` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_kategori_1011`
--

INSERT INTO `tbl_kategori_1011` (`id_kategori`, `nama_kategori`) VALUES
('K001', 'Identitas'),
('K002', 'Seragam'),
('K003', 'Produk kreatif');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_layanan_1011`
--

CREATE TABLE `tbl_layanan_1011` (
  `id_layanan` varchar(5) NOT NULL,
  `id_kategori` varchar(5) NOT NULL,
  `nama_layanan` varchar(50) NOT NULL,
  `tarif` decimal(12,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_layanan_1011`
--

INSERT INTO `tbl_layanan_1011` (`id_layanan`, `id_kategori`, `nama_layanan`, `tarif`) VALUES
('L001', 'K001', 'Bordir nama', 8000.00),
('L002', 'K001', 'Bordir logo sekolah', 15000.00),
('L003', 'K002', 'Bordir logo perusahaan', 20000.00),
('L004', 'K002', 'Bordir atribut organisasi', 18000.00),
('L005', 'K003', 'Bordir topi', 25000.00),
('L006', 'K003', 'Bordir tas', 35000.00);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_pelanggan_1011`
--

CREATE TABLE `tbl_pelanggan_1011` (
  `id_pelanggan` varchar(5) NOT NULL,
  `nama_pelanggan` varchar(50) NOT NULL,
  `alamat` text NOT NULL,
  `no_hp` varchar(15) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_pelanggan_1011`
--

INSERT INTO `tbl_pelanggan_1011` (`id_pelanggan`, `nama_pelanggan`, `alamat`, `no_hp`) VALUES
('P001', 'Andi Saputra', 'Kotabumi, Lampung Utara', '081234567890'),
('P002', 'Budi Santoso', 'Abung Selatan, Lampung Utara', '082345678901'),
('P003', 'Siti Amelia', 'Bukit Kemuning, Lampung Utara', '083456789012');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_pembayaran_1011`
--

CREATE TABLE `tbl_pembayaran_1011` (
  `id_pembayaran` varchar(5) NOT NULL,
  `id_pesanan` varchar(5) NOT NULL,
  `tanggal_bayar` date NOT NULL,
  `metode_bayar` varchar(20) NOT NULL,
  `jumlah_bayar` decimal(12,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_pembayaran_1011`
--

INSERT INTO `tbl_pembayaran_1011` (`id_pembayaran`, `id_pesanan`, `tanggal_bayar`, `metode_bayar`, `jumlah_bayar`) VALUES
('B001', 'O001', '2026-12-20', 'Tunai', 20000.00),
('B002', 'O001', '2026-12-21', 'Transfer', 40000.00),
('B003', 'O003', '2026-12-22', 'QRIS', 50000.00);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_pesanan_1011`
--

CREATE TABLE `tbl_pesanan_1011` (
  `id_pesanan` varchar(5) NOT NULL,
  `id_pelanggan` varchar(5) NOT NULL,
  `tanggal_pesanan` date NOT NULL,
  `tanggal_selesai` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_pesanan_1011`
--

INSERT INTO `tbl_pesanan_1011` (`id_pesanan`, `id_pelanggan`, `tanggal_pesanan`, `tanggal_selesai`) VALUES
('O001', 'P001', '2026-12-20', '2026-12-25'),
('O002', 'P002', '2026-12-21', '2026-12-26'),
('O003', 'P003', '2026-12-22', '2026-12-27');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `tbl_detail_pesanan_1011`
--
ALTER TABLE `tbl_detail_pesanan_1011`
  ADD PRIMARY KEY (`id_detail`),
  ADD KEY `id_pesanan` (`id_pesanan`),
  ADD KEY `id_layanan` (`id_layanan`);

--
-- Indexes for table `tbl_kategori_1011`
--
ALTER TABLE `tbl_kategori_1011`
  ADD PRIMARY KEY (`id_kategori`);

--
-- Indexes for table `tbl_layanan_1011`
--
ALTER TABLE `tbl_layanan_1011`
  ADD PRIMARY KEY (`id_layanan`),
  ADD KEY `id_kategori` (`id_kategori`);

--
-- Indexes for table `tbl_pelanggan_1011`
--
ALTER TABLE `tbl_pelanggan_1011`
  ADD PRIMARY KEY (`id_pelanggan`);

--
-- Indexes for table `tbl_pembayaran_1011`
--
ALTER TABLE `tbl_pembayaran_1011`
  ADD PRIMARY KEY (`id_pembayaran`),
  ADD KEY `id_pesanan` (`id_pesanan`);

--
-- Indexes for table `tbl_pesanan_1011`
--
ALTER TABLE `tbl_pesanan_1011`
  ADD PRIMARY KEY (`id_pesanan`),
  ADD KEY `id_pelanggan` (`id_pelanggan`);

--
-- Constraints for dumped tables
--

--
-- Constraints for table `tbl_detail_pesanan_1011`
--
ALTER TABLE `tbl_detail_pesanan_1011`
  ADD CONSTRAINT `tbl_detail_pesanan_1011_ibfk_1` FOREIGN KEY (`id_pesanan`) REFERENCES `tbl_pesanan_1011` (`id_pesanan`),
  ADD CONSTRAINT `tbl_detail_pesanan_1011_ibfk_2` FOREIGN KEY (`id_layanan`) REFERENCES `tbl_layanan_1011` (`id_layanan`);

--
-- Constraints for table `tbl_layanan_1011`
--
ALTER TABLE `tbl_layanan_1011`
  ADD CONSTRAINT `tbl_layanan_1011_ibfk_1` FOREIGN KEY (`id_kategori`) REFERENCES `tbl_kategori_1011` (`id_kategori`);

--
-- Constraints for table `tbl_pembayaran_1011`
--
ALTER TABLE `tbl_pembayaran_1011`
  ADD CONSTRAINT `tbl_pembayaran_1011_ibfk_1` FOREIGN KEY (`id_pesanan`) REFERENCES `tbl_pesanan_1011` (`id_pesanan`);

--
-- Constraints for table `tbl_pesanan_1011`
--
ALTER TABLE `tbl_pesanan_1011`
  ADD CONSTRAINT `tbl_pesanan_1011_ibfk_1` FOREIGN KEY (`id_pelanggan`) REFERENCES `tbl_pelanggan_1011` (`id_pelanggan`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
