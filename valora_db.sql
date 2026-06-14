-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 14, 2026 at 11:00 AM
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
-- Database: `valora_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `detail_transaksi`
--

CREATE TABLE `detail_transaksi` (
  `id_detail` int(11) NOT NULL,
  `id_transaksi` int(11) NOT NULL,
  `id_produk` int(11) NOT NULL,
  `id_penjual` int(11) NOT NULL,
  `jumlah` int(11) NOT NULL,
  `harga_satuan` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `kampus`
--

CREATE TABLE `kampus` (
  `id_kampus` int(11) NOT NULL,
  `nama_kampus` varchar(150) NOT NULL,
  `domisili` varchar(100) NOT NULL,
  `provinsi` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kampus`
--

INSERT INTO `kampus` (`id_kampus`, `nama_kampus`, `domisili`, `provinsi`) VALUES
(1, 'Universitas Airlangga (UNAIR)', 'Surabaya', 'Jawa Timur'),
(2, 'Institut Teknologi Sepuluh Nopember (ITS)', 'Surabaya', 'Jawa Timur'),
(3, 'Universitas Brawijaya (UB)', 'Malang', 'Jawa Timur'),
(4, 'Universitas Indonesia (UI)', 'Depok', 'Jawa Barat'),
(5, 'Institut Teknologi Bandung (ITB)', 'Bandung', 'Jawa Barat'),
(6, 'Universitas Gadjah Mada (UGM)', 'Sleman', 'DI Yogyakarta');

-- --------------------------------------------------------

--
-- Table structure for table `kategori_produk`
--

CREATE TABLE `kategori_produk` (
  `id_kategori` int(11) NOT NULL,
  `nama_kategori` varchar(100) NOT NULL,
  `icon_kategori` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kategori_produk`
--

INSERT INTO `kategori_produk` (`id_kategori`, `nama_kategori`, `icon_kategori`) VALUES
(1, 'Buku & Alat Tulis', 'fa-book'),
(2, 'Elektronik & Gadget', 'fa-laptop'),
(3, 'Pakaian Mahasiswa', 'fa-shirt'),
(4, 'Kebutuhan Kost', 'fa-bed');

-- --------------------------------------------------------

--
-- Table structure for table `keranjang`
--

CREATE TABLE `keranjang` (
  `id_keranjang` int(11) NOT NULL,
  `id_user` int(11) NOT NULL,
  `id_produk` int(11) NOT NULL,
  `jumlah` int(11) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `keranjang`
--

INSERT INTO `keranjang` (`id_keranjang`, `id_user`, `id_produk`, `jumlah`, `created_at`) VALUES
(17, 10, 8, 1, '2026-06-09 01:26:07'),
(18, 10, 6, 1, '2026-06-09 01:26:17'),
(20, 11, 11, 1, '2026-06-09 01:33:52'),
(21, 13, 12, 1, '2026-06-09 01:40:20'),
(23, 8, 10, 1, '2026-06-09 01:42:59'),
(30, 16, 12, 1, '2026-06-09 02:08:59');

-- --------------------------------------------------------

--
-- Table structure for table `layanan`
--

CREATE TABLE `layanan` (
  `id_layanan` int(11) NOT NULL,
  `nama_layanan` varchar(100) NOT NULL,
  `kategori` varchar(50) NOT NULL,
  `status` enum('Tersedia','Penuh','Tutup') DEFAULT 'Tersedia',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `produk`
--

CREATE TABLE `produk` (
  `id_produk` int(11) NOT NULL,
  `id_penjual` int(11) NOT NULL,
  `id_kategori` int(11) NOT NULL,
  `nama_produk` varchar(200) NOT NULL,
  `deskripsi` text NOT NULL,
  `harga` decimal(10,2) NOT NULL,
  `stok` int(11) NOT NULL DEFAULT 1,
  `kondisi` enum('Baru','Bekas','Pre-loved') DEFAULT 'Pre-loved',
  `gambar_utama` varchar(255) NOT NULL,
  `gambar_2` varchar(255) DEFAULT NULL,
  `gambar_3` varchar(255) DEFAULT NULL,
  `terjual` int(11) DEFAULT 0,
  `dilihat` int(11) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `produk`
--

INSERT INTO `produk` (`id_produk`, `id_penjual`, `id_kategori`, `nama_produk`, `deskripsi`, `harga`, `stok`, `kondisi`, `gambar_utama`, `gambar_2`, `gambar_3`, `terjual`, `dilihat`, `created_at`) VALUES
(1, 5, 1, 'Buku Riset Operasi', 'Kondisi barang bagus mulus baru dibeli, dijual karena kebeli 2', 30000.00, 1, 'Pre-loved', 'produk_1780933395_8581.jpeg', NULL, NULL, 0, 0, '2026-06-08 15:43:15'),
(2, 5, 4, 'Barbel', 'Barbel kualitas tinggi untuk olahraga mahasiswa', 100000.00, 1, 'Pre-loved', 'produk_1780934764_6439.jpeg', NULL, NULL, 0, 0, '2026-06-08 16:06:04'),
(3, 5, 4, 'Dompet kulit ular', 'DOMPET MAHAL IMPOR', 20000.00, 1, 'Pre-loved', 'produk_1780937285_7246.jpeg', NULL, NULL, 0, 0, '2026-06-08 16:48:05'),
(4, 5, 2, 'Headset', 'bagus', 45000.00, 1, 'Pre-loved', 'produk_1780937770_5813.jpeg', NULL, NULL, 0, 0, '2026-06-08 16:56:10'),
(5, 6, 4, 'Dispenser', 'Bagus', 200000.00, 1, 'Pre-loved', 'produk_1780965348_2268.webp', NULL, NULL, 0, 0, '2026-06-09 00:35:48'),
(6, 6, 4, 'Alat Makan', 'bagus', 10000.00, 1, 'Pre-loved', 'produk_1780965612_4090.jpg', NULL, NULL, 0, 0, '2026-06-09 00:40:12'),
(7, 6, 2, 'Sepaket Mixer dan Pemanggangan roti', 'Bagus', 200000.00, 1, 'Pre-loved', 'produk_1780965681_4248.jpg', NULL, NULL, 0, 0, '2026-06-09 00:41:21'),
(8, 6, 2, 'Setrika', 'Bagus canggih', 50000.00, 1, 'Pre-loved', 'produk_1780965736_1142.jpg', NULL, NULL, 0, 0, '2026-06-09 00:42:16'),
(9, 10, 2, 'Montor', '100% masih baru', 11999900.00, 1, 'Pre-loved', 'produk_1780968344_5973.webp', NULL, NULL, 0, 0, '2026-06-09 01:25:44'),
(10, 8, 1, 'Novel Laut Bercerita', 'kondisi 80% agak menguning', 70000.00, 0, 'Pre-loved', 'produk_1780968378_1947.jpg', NULL, NULL, 0, 0, '2026-06-09 01:26:18'),
(11, 11, 2, 'Handphone', 'iphone 13 6/128 \r\nwarna hitam \r\npemakaian 2 tahun\r\nbatery health 65%', 3500000.00, 1, 'Pre-loved', 'produk_1780968768_2744.jpg', NULL, NULL, 0, 0, '2026-06-09 01:32:48'),
(12, 12, 2, 'Tab Samsung', 'Kondisi barang 85%, pemakaian 1,5 tahun, no dent masih mulus, penggunaan daily buat kuliah', 4500000.00, 1, 'Pre-loved', 'produk_1780968932_3481.jpg', NULL, NULL, 0, 0, '2026-06-09 01:35:32'),
(13, 14, 2, 'pe es 5', 'konsol bagus, no minus kebelah dikit', 5000000.00, 1, 'Pre-loved', 'produk_1780969418_1762.jpg', NULL, NULL, 0, 0, '2026-06-09 01:43:38'),
(14, 12, 3, 'One Set', 'Ukuran shirt S\r\nUkuran skort\r\nLingkar Pinggang: maks 70\r\nLingkar Pinggul: maks 85\r\nLingkar Paha: maks 55\r\n Kondisi barang baru 2 kali pemakaian', 120000.00, 1, 'Pre-loved', 'produk_1780969651_9467.jpg', NULL, NULL, 0, 0, '2026-06-09 01:47:31'),
(15, 5, 3, 'helm', 'bagus', 200000.00, 0, 'Pre-loved', 'produk_1780970747_6001.jpeg', NULL, NULL, 0, 0, '2026-06-09 02:05:47'),
(16, 16, 2, 'Pancingan', 'sangat bagus untuk mancing ikan', 18900.00, 1, 'Pre-loved', 'produk_1780971018_8912.png', NULL, NULL, 0, 0, '2026-06-09 02:10:18');

-- --------------------------------------------------------

--
-- Table structure for table `transaksi`
--

CREATE TABLE `transaksi` (
  `id_transaksi` int(11) NOT NULL,
  `id_pembeli` int(11) NOT NULL,
  `total_harga` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `kode_invoice` varchar(50) NOT NULL,
  `metode_pembayaran` varchar(50) DEFAULT 'COD',
  `status_pesanan` varchar(50) DEFAULT 'Belum Bayar',
  `id_produk` int(11) NOT NULL,
  `jumlah_beli` int(11) DEFAULT 1,
  `harga_satuan` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `transaksi`
--

INSERT INTO `transaksi` (`id_transaksi`, `id_pembeli`, `total_harga`, `created_at`, `kode_invoice`, `metode_pembayaran`, `status_pesanan`, `id_produk`, `jumlah_beli`, `harga_satuan`) VALUES
(1, 5, 30000, '2026-06-09 23:05:47', 'INV-6A289C4B58283', 'COD (Ketemuan Kampus)', 'Belum Bayar', 1, 1, 30000),
(2, 5, 100000, '2026-06-09 23:06:15', 'INV-6A289C67788E5', 'COD (Ketemuan Kampus)', 'Belum Bayar', 2, 1, 100000),
(3, 5, 20000, '2026-06-09 23:17:56', 'INV-6A289F24754F0', 'COD (Ketemuan Kampus)', 'Pesanan Baru', 3, 1, 20000),
(4, 5, 100000, '2026-06-12 06:25:14', 'INV-6A2BA64A66CA3', 'COD (Ketemuan Kampus)', 'Pesanan Baru', 2, 1, 100000),
(5, 5, 200000, '2026-06-12 07:08:59', 'INV-6A2BB08BAC845', 'COD (Ketemuan Kampus)', 'Pesanan Baru', 15, 1, 200000),
(6, 5, 70000, '2026-06-12 07:14:18', 'INV-6A2BB1CA458B0', 'COD (Ketemuan Kampus)', 'Pesanan Baru', 10, 1, 70000);

-- --------------------------------------------------------

--
-- Table structure for table `ulasan`
--

CREATE TABLE `ulasan` (
  `id_ulasan` int(11) NOT NULL,
  `id_transaksi` int(11) NOT NULL,
  `id_pembeli` int(11) NOT NULL,
  `id_penjual` int(11) NOT NULL,
  `rating` int(11) NOT NULL CHECK (`rating` >= 1 and `rating` <= 5),
  `komentar` text DEFAULT NULL,
  `gambar_ulasan` varchar(255) DEFAULT NULL,
  `tanggal_ulasan` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id_user` int(11) NOT NULL,
  `id_kampus` int(11) NOT NULL,
  `nama_lengkap` varchar(150) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `no_hp` varchar(20) DEFAULT NULL,
  `foto_profil` varchar(255) DEFAULT 'default_profile.png',
  `role` enum('admin','mahasiswa') NOT NULL DEFAULT 'mahasiswa',
  `alamat_lengkap` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id_user`, `id_kampus`, `nama_lengkap`, `email`, `password`, `no_hp`, `foto_profil`, `role`, `alamat_lengkap`, `created_at`) VALUES
(1, 2, 'faza', '213091280491@student.its.ic.id', '$2y$10$eEtNaByx2j3858nBGZHOV.2Hv3EeIl/grP8y0QMWwHj.f6tPOuuIG', NULL, 'default_profile.png', 'mahasiswa', NULL, '2026-06-07 04:53:58'),
(2, 2, 'ipul', '1241241212412@gmail.com', '$2y$10$TUJlh.nllym6le1Kg2pZPeEjWdtB8kO.fmGnKcZC43WmWJY7s7YvW', NULL, 'default_profile.png', 'mahasiswa', NULL, '2026-06-08 02:06:44'),
(3, 2, 'M Faza Tsorayya', 'fazatsorayya@gmail.com', '$2y$10$gHfn.VIJq5XSIAn5Sf0gHusY/3vhzxLJa1dugMFqV8vZmCEoabEvu', NULL, 'default_profile.png', 'mahasiswa', NULL, '2026-06-08 15:30:17'),
(4, 2, 'M Faza Tsorayya', 'fazazi3426@gmail.com', '$2y$10$7qABtAhzec9ZoogH/6uW.eEfpMeaPjaCZdhRdAE5TmzfV.IB4ZMjC', NULL, 'default_profile.png', 'mahasiswa', NULL, '2026-06-08 15:30:59'),
(5, 2, 'M Faza Tsorayya', '2043251038@student.its.ac.id', '$2y$10$HLQj8HpkUHqtfAgm/zBVTe25UQH/DGEi9G5nCI9rhIXi4dH.pYf0G', NULL, 'default_profile.png', 'mahasiswa', NULL, '2026-06-08 15:36:24'),
(6, 4, 'Tsaqif Auzan Qashmal', 'fazazi3416@gmail.com', '$2y$10$mybxYGUh9OkbojDAE5hq/urrZEfLlOOI3zZ/7ortgAI1qpDUMlgsK', NULL, 'default_profile.png', 'mahasiswa', NULL, '2026-06-08 17:01:50'),
(7, 2, 'Anandita Fitri', 'ananditafitrii@gmail.com', '$2y$10$r6c1ezgneVp2go7vbGor2OCJbh6l.PIDqbUxT47PraW3vZLGLOzla', NULL, 'default_profile.png', 'mahasiswa', NULL, '2026-06-09 01:20:13'),
(8, 2, 'Anandita Fitri', '2043251008@student.its.ac.id', '$2y$10$1ZyvnQdv0l1j56drDY9j9OreMvnpvr5VUuJAlMAud1braIAdynZSS', NULL, 'default_profile.png', 'mahasiswa', NULL, '2026-06-09 01:21:58'),
(9, 2, 'Nasywa Ananda', 'nasywaananda29@gmail.com', '$2y$10$HrvSGC2fQkPyeuF08m98O.Gq/HKBCBGz5oBjlW9Ho0jii4Xb8Ztsm', NULL, 'default_profile.png', 'mahasiswa', NULL, '2026-06-09 01:22:33'),
(10, 2, 'Nasywa Ananda', 'nasywa1234@gmail.com', '$2y$10$tcnJnsQhXiVbiA1qjAj51e7NxknheC9PmNB1Bam2H3bvdQc/E0i3O', NULL, 'default_profile.png', 'mahasiswa', NULL, '2026-06-09 01:23:50'),
(11, 2, 'syahru dhani ramadhan', 'ramadhansyahrudhani@gmail.com', '$2y$10$s5pR1Xlu3qHuQ6oDxmRSxOFQ6UBu7QK8h1blgyogZKXH5MutDoreK', NULL, 'default_profile.png', 'mahasiswa', NULL, '2026-06-09 01:26:19'),
(12, 6, 'Kartika Febryanti', 'kartikafebyyy12@gmail.com', '$2y$10$I0s.RErUbEFTQBB4HOhAEeQwhqxCUaE0L1W1H4pNoGpo5KKcFRwze', NULL, 'default_profile.png', 'mahasiswa', NULL, '2026-06-09 01:29:30'),
(13, 2, 'cc', 'idashvania@gmail.com', '$2y$10$CR3dQx.HGsNp3yqmviecNuAEyOQ/9N4iNHkO5Wp0JZCy1yn0z.dty', NULL, 'default_profile.png', 'mahasiswa', NULL, '2026-06-09 01:39:17'),
(14, 4, 'Farrel', 'ceoferel@gmail.com', '$2y$10$pENPG7vzRhS1FNfVee5uouafowCFsr467M8QhvRf/UvYfAegaXuXy', NULL, 'default_profile.png', 'mahasiswa', NULL, '2026-06-09 01:40:14'),
(15, 3, 'Anandita', '2043251008@gmail.com', '$2y$10$nAQD1O/cyw9U3bwbOxdeJ.neVNuxQEXGdi76ZRJEmma1llFRHEg/O', NULL, 'default_profile.png', 'mahasiswa', NULL, '2026-06-09 02:02:49'),
(16, 2, 'Grace', 'gracechristy96@gmail.com', '$2y$10$mM12PmaC30kB3D9dRqz7je6dkCBD65ke.Gl922hxn2xH7CShLz4kq', NULL, 'default_profile.png', 'mahasiswa', NULL, '2026-06-09 02:07:55');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `detail_transaksi`
--
ALTER TABLE `detail_transaksi`
  ADD PRIMARY KEY (`id_detail`);

--
-- Indexes for table `kampus`
--
ALTER TABLE `kampus`
  ADD PRIMARY KEY (`id_kampus`);

--
-- Indexes for table `kategori_produk`
--
ALTER TABLE `kategori_produk`
  ADD PRIMARY KEY (`id_kategori`);

--
-- Indexes for table `keranjang`
--
ALTER TABLE `keranjang`
  ADD PRIMARY KEY (`id_keranjang`),
  ADD KEY `id_user` (`id_user`),
  ADD KEY `id_produk` (`id_produk`);

--
-- Indexes for table `layanan`
--
ALTER TABLE `layanan`
  ADD PRIMARY KEY (`id_layanan`);

--
-- Indexes for table `produk`
--
ALTER TABLE `produk`
  ADD PRIMARY KEY (`id_produk`),
  ADD KEY `id_penjual` (`id_penjual`),
  ADD KEY `id_kategori` (`id_kategori`);

--
-- Indexes for table `transaksi`
--
ALTER TABLE `transaksi`
  ADD PRIMARY KEY (`id_transaksi`);

--
-- Indexes for table `ulasan`
--
ALTER TABLE `ulasan`
  ADD PRIMARY KEY (`id_ulasan`),
  ADD KEY `id_transaksi` (`id_transaksi`),
  ADD KEY `id_pembeli` (`id_pembeli`),
  ADD KEY `id_penjual` (`id_penjual`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id_user`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `id_kampus` (`id_kampus`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `detail_transaksi`
--
ALTER TABLE `detail_transaksi`
  MODIFY `id_detail` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `kampus`
--
ALTER TABLE `kampus`
  MODIFY `id_kampus` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `kategori_produk`
--
ALTER TABLE `kategori_produk`
  MODIFY `id_kategori` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `keranjang`
--
ALTER TABLE `keranjang`
  MODIFY `id_keranjang` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=40;

--
-- AUTO_INCREMENT for table `layanan`
--
ALTER TABLE `layanan`
  MODIFY `id_layanan` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `produk`
--
ALTER TABLE `produk`
  MODIFY `id_produk` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `transaksi`
--
ALTER TABLE `transaksi`
  MODIFY `id_transaksi` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `ulasan`
--
ALTER TABLE `ulasan`
  MODIFY `id_ulasan` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id_user` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `keranjang`
--
ALTER TABLE `keranjang`
  ADD CONSTRAINT `keranjang_ibfk_1` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`) ON DELETE CASCADE,
  ADD CONSTRAINT `keranjang_ibfk_2` FOREIGN KEY (`id_produk`) REFERENCES `produk` (`id_produk`) ON DELETE CASCADE;

--
-- Constraints for table `produk`
--
ALTER TABLE `produk`
  ADD CONSTRAINT `produk_ibfk_1` FOREIGN KEY (`id_penjual`) REFERENCES `users` (`id_user`) ON DELETE CASCADE,
  ADD CONSTRAINT `produk_ibfk_2` FOREIGN KEY (`id_kategori`) REFERENCES `kategori_produk` (`id_kategori`);

--
-- Constraints for table `ulasan`
--
ALTER TABLE `ulasan`
  ADD CONSTRAINT `ulasan_ibfk_1` FOREIGN KEY (`id_transaksi`) REFERENCES `transaksi` (`id_transaksi`) ON DELETE CASCADE,
  ADD CONSTRAINT `ulasan_ibfk_2` FOREIGN KEY (`id_pembeli`) REFERENCES `users` (`id_user`) ON DELETE CASCADE,
  ADD CONSTRAINT `ulasan_ibfk_3` FOREIGN KEY (`id_penjual`) REFERENCES `users` (`id_user`) ON DELETE CASCADE;

--
-- Constraints for table `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `users_ibfk_1` FOREIGN KEY (`id_kampus`) REFERENCES `kampus` (`id_kampus`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
