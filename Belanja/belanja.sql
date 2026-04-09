-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Feb 26, 2026 at 06:19 AM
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
-- Database: `belanja`
--

-- --------------------------------------------------------

--
-- Table structure for table `detail_transaksi`
--

CREATE TABLE `detail_transaksi` (
  `id` int(11) NOT NULL,
  `transaksi_id` int(11) NOT NULL,
  `produk_id` int(11) NOT NULL,
  `jumlah` int(11) NOT NULL,
  `harga` int(11) NOT NULL,
  `subtotal` int(11) NOT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `detail_transaksi`
--

INSERT INTO `detail_transaksi` (`id`, `transaksi_id`, `produk_id`, `jumlah`, `harga`, `subtotal`, `created_at`) VALUES
(1, 2, 2, 1, 159, 159, '2026-02-18 11:35:01'),
(2, 3, 2, 1, 159, 159, '2026-02-18 11:35:57'),
(3, 4, 2, 1, 159, 159, '2026-02-18 11:39:08'),
(4, 5, 3, 1, 49, 49, '2026-02-18 13:01:13'),
(5, 5, 2, 2, 159, 318, '2026-02-18 13:01:13'),
(6, 6, 3, 1, 49, 49, '2026-02-19 04:24:49'),
(7, 7, 3, 1, 49, 49, '2026-02-20 14:42:11'),
(8, 7, 2, 1, 159, 159, '2026-02-20 14:42:11');

-- --------------------------------------------------------

--
-- Table structure for table `produk`
--

CREATE TABLE `produk` (
  `id` int(11) NOT NULL,
  `nama_produk` varchar(100) DEFAULT NULL,
  `harga` int(11) DEFAULT NULL,
  `stok` int(11) DEFAULT NULL,
  `kategori` varchar(100) DEFAULT NULL,
  `deskripsi` text DEFAULT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `terjual` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `produk`
--

INSERT INTO `produk` (`id`, `nama_produk`, `harga`, `stok`, `kategori`, `deskripsi`, `foto`, `created_at`, `updated_at`, `terjual`) VALUES
(2, 'Selly Bag', 159, 1, 'Tas', 'Dengan bahan Kulit Sintetis grade A serta dengan warna-wana yang menawan dan keindahan yang memukau! Sally bag sempurna untuk kamu yang selalu mencari yang terbaik. Bisa untuk acara formal maupun non formal, tas serba bisa ini akan memancarkan keanggunan bagi penggunanya😍', '1770870278_df6a7f159b48b9f7f3139f78a1e34cce.jpg', '2026-02-12 11:24:38', '2026-02-20 12:05:47', 0),
(3, 'Anya Wallet', 49, 12, 'Dompet', 'Dompet cantik dengan sentuhan croco look yang classy dan berkarakter! ANYA WALLET hadir dengan desain elegan yang simple tapi tetap standout—cocok buat kamu yang suka tampil rapi dan stylish dari ujung kepala sampai detail terkecil.', '1771389747_f653940795697071c4abd1ff8bf0d3d0.jpg', '2026-02-18 11:42:27', '2026-02-20 12:01:02', 0),
(4, 'Rachel Bag', 100, 12, 'Tas', 'tas terbaru bagus dan elegan', '1772074949_96a79fd540fd03357e11ebd1bd7277fa.jpg', '2026-02-26 10:02:29', '2026-02-26 12:00:15', 0);

-- --------------------------------------------------------

--
-- Table structure for table `transaksi`
--

CREATE TABLE `transaksi` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `total` int(11) DEFAULT NULL,
  `status` enum('menunggu','terverifikasi','ditolak') DEFAULT NULL,
  `tanggal` datetime DEFAULT current_timestamp(),
  `bukti_pembayaran` varchar(255) DEFAULT NULL,
  `nama_penerima` varchar(100) DEFAULT NULL,
  `telepon` varchar(20) DEFAULT NULL,
  `alamat` text DEFAULT NULL,
  `pengiriman` varchar(20) DEFAULT NULL,
  `pembayaran` varchar(20) DEFAULT NULL,
  `kode_unik` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `transaksi`
--

INSERT INTO `transaksi` (`id`, `user_id`, `total`, `status`, `tanggal`, `bukti_pembayaran`, `nama_penerima`, `telepon`, `alamat`, `pengiriman`, `pembayaran`, `kode_unik`) VALUES
(1, 8, 159, NULL, '2026-02-18 11:23:41', NULL, NULL, NULL, NULL, NULL, NULL, '0'),
(2, 8, 0, NULL, '2026-02-18 11:35:01', NULL, NULL, NULL, NULL, NULL, NULL, '0'),
(3, 8, 0, NULL, '2026-02-18 11:35:57', NULL, NULL, NULL, NULL, NULL, NULL, '0'),
(4, 8, 0, NULL, '2026-02-18 11:39:08', NULL, NULL, NULL, NULL, NULL, NULL, '0'),
(5, 8, 0, NULL, '2026-02-18 13:01:13', NULL, NULL, NULL, NULL, NULL, NULL, '0'),
(6, 8, 0, NULL, '2026-02-19 04:24:49', NULL, NULL, NULL, NULL, NULL, NULL, '0'),
(7, 8, 0, NULL, '2026-02-20 14:42:10', NULL, NULL, NULL, NULL, NULL, NULL, '0'),
(9, 8, 74000, '', '2026-02-24 11:59:08', NULL, 'Jaya Wijaya', '0813-2564-7892', 'Jalan Mekar Sari No.78', 'express', 'tf', 'TRX202602240558445199'),
(10, 8, 169000, 'ditolak', '2026-02-24 12:37:07', NULL, 'Jaya Wijaya', '0813-2564-7892', 'Jalan Mekar Sari No.78', 'reguler', 'tf', 'TRX202602240636467768'),
(11, 8, 59000, '', '2026-02-25 07:31:36', '1771979496_4797aa7d70d8fe1e141935acd811b027.jpg', 'Jaya Wijaya', '0813-2564-7892', 'Jalan Mekar Sari No.78', 'reguler', 'tf', 'TRX202602250125062020'),
(12, 8, 59000, '', '2026-02-26 09:08:34', '1772071714_34d178712bbd44acfc3daf0f1141603a.jpg', 'Jaya Wijaya', '0813-2564-7892', 'Jalan Mekar Sari No.78', 'reguler', 'tf', 'TRX202602260308092618'),
(13, 8, 169000, 'terverifikasi', '2026-02-26 09:19:07', '', 'Jaya Wijaya', '0813-2564-7892', 'Jalan Mekar Sari No.78', 'reguler', 'cod', ''),
(14, 8, 233000, 'ditolak', '2026-02-26 09:32:09', '', 'Jaya Wijaya', '0813-2564-7892', 'Jalan Mekar Sari No.78', 'express', 'cod', ''),
(15, 8, 169000, 'terverifikasi', '2026-02-26 11:31:39', '', 'Jaya Wijaya', '0813-2564-7892', 'Jalan Mekar Sari No.78', 'reguler', 'cod', ''),
(16, 8, 110000, 'terverifikasi', '2026-02-26 12:00:45', '', 'Jaya Wijaya', '0813-2564-7892', 'Jalan Mekar Sari No.78', 'reguler', 'cod', '');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `role` enum('admin','petugas','user') DEFAULT NULL,
  `no_hp` varchar(20) DEFAULT NULL,
  `status` enum('aktif','nonaktif') DEFAULT 'aktif',
  `created_at` datetime DEFAULT current_timestamp(),
  `telepon` varchar(20) DEFAULT NULL,
  `alamat` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `nama`, `email`, `password`, `role`, `no_hp`, `status`, `created_at`, `telepon`, `alamat`) VALUES
(1, 'Admin', 'admin@gmail.com', 'admin123', 'admin', '081234567891', 'aktif', '2026-02-12 11:57:11', NULL, NULL),
(2, 'Maya Sari', 'mayasari@gmail.com', '$2y$10$5wzXka/jyW/O5pSCnBqdI.2uxA5DvCQw/4u199HlWg/WWnCl4SLP6', 'petugas', '089721436587', 'aktif', '2026-02-12 13:22:29', NULL, NULL),
(6, 'Chaca', 'chaca@gmail.com', '2ffaec6939cdae6194f2d70c40c81c4d', NULL, NULL, 'aktif', '2026-02-18 06:46:20', NULL, NULL),
(7, 'Ocha', 'ocha@gmail.com', 'ba27fc58c4dea315e26f2cf8a5fa52f2', NULL, NULL, 'aktif', '2026-02-18 07:16:55', NULL, NULL),
(8, 'Jaya Wijaya', 'jaya@gmail.com', 'jaya123', 'user', '0813-2564-7892', 'aktif', '2026-02-18 07:38:07', '', 'Jalan Mekar Sari No.78');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `detail_transaksi`
--
ALTER TABLE `detail_transaksi`
  ADD PRIMARY KEY (`id`),
  ADD KEY `transaksi_id` (`transaksi_id`),
  ADD KEY `produk_id` (`produk_id`);

--
-- Indexes for table `produk`
--
ALTER TABLE `produk`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `transaksi`
--
ALTER TABLE `transaksi`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `detail_transaksi`
--
ALTER TABLE `detail_transaksi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `produk`
--
ALTER TABLE `produk`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `transaksi`
--
ALTER TABLE `transaksi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `detail_transaksi`
--
ALTER TABLE `detail_transaksi`
  ADD CONSTRAINT `detail_transaksi_ibfk_1` FOREIGN KEY (`transaksi_id`) REFERENCES `transaksi` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `detail_transaksi_ibfk_2` FOREIGN KEY (`produk_id`) REFERENCES `produk` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
