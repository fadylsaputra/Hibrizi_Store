-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Jan 01, 2027 at 03:10 PM
-- Server version: 8.4.3
-- PHP Version: 8.3.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `hibrizi_database`
--

-- --------------------------------------------------------

--
-- Table structure for table `banners`
--

CREATE TABLE `banners` (
  `id` int NOT NULL,
  `jenis` enum('Promosi Produk','Promo Toko','Pengumuman Event','Iklan Beranda') NOT NULL,
  `product_id` int DEFAULT NULL,
  `judul` varchar(150) NOT NULL,
  `deskripsi` text,
  `gambar` varchar(255) NOT NULL,
  `link` varchar(255) DEFAULT NULL,
  `status` enum('Aktif','Nonaktif') DEFAULT 'Aktif',
  `urutan` int DEFAULT '0',
  `mulai_tampil` datetime DEFAULT NULL,
  `selesai_tampil` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `banners`
--

INSERT INTO `banners` (`id`, `jenis`, `product_id`, `judul`, `deskripsi`, `gambar`, `link`, `status`, `urutan`, `mulai_tampil`, `selesai_tampil`, `created_at`) VALUES
(1, 'Promo Toko', NULL, 'tets', '', '9f96d6f6801c5f63c05484d64f04890b.webp', NULL, 'Aktif', 0, NULL, NULL, '2027-01-01 11:51:50'),
(2, 'Promosi Produk', NULL, 'hp baru guys', '', '8ba2e5884493df92912b8fa5d55e5235.webp', NULL, 'Aktif', 0, NULL, NULL, '2027-01-01 12:24:35');

-- --------------------------------------------------------

--
-- Table structure for table `keranjang`
--

CREATE TABLE `keranjang` (
  `id` int UNSIGNED NOT NULL,
  `user_id` int UNSIGNED NOT NULL,
  `product_id` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `keranjang`
--

INSERT INTO `keranjang` (`id`, `user_id`, `product_id`, `created_at`) VALUES
(2, 19, 1, '2027-01-01 12:32:33');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int NOT NULL,
  `user_id` int NOT NULL,
  `product_id` int NOT NULL,
  `nama_penerima` varchar(50) NOT NULL,
  `alamat` text NOT NULL,
  `no_hp` varchar(20) NOT NULL,
  `metode_pembayaran` enum('COD','Transfer') NOT NULL DEFAULT 'COD',
  `bank_tujuan` varchar(50) DEFAULT NULL,
  `bukti_pembayaran` varchar(255) DEFAULT NULL,
  `harga` decimal(15,2) NOT NULL,
  `harga_modal` decimal(15,2) DEFAULT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'menunggu',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `product_id`, `nama_penerima`, `alamat`, `no_hp`, `metode_pembayaran`, `bank_tujuan`, `bukti_pembayaran`, `harga`, `harga_modal`, `status`, `created_at`) VALUES
(1, 19, 1, 'Administrator', 'jalan dadad ata', '0812312312321', 'Transfer', 'BRI', '69830c12b89de5ada81df19f3453c7f8.jpg', 1700000.00, NULL, 'diproses', '2027-01-01 12:07:39'),
(2, 19, 1, 'Administrator', 'jalan kebo', '082281009991', 'Transfer', 'Seabank', '51e327446200bd461b892d4a9fc6077e.jpg', 1700000.00, 600000.00, 'menunggu', '2027-01-01 12:10:43');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int NOT NULL,
  `nama_produk` varchar(150) NOT NULL,
  `merek` enum('Apple','Samsung','Xiaomi','Oppo','Vivo','Realme','Infinix') NOT NULL,
  `harga` decimal(12,2) NOT NULL,
  `harga_modal` decimal(12,2) DEFAULT NULL,
  `stok` int UNSIGNED NOT NULL DEFAULT '1',
  `kondisi` enum('Baru','Bekas') NOT NULL,
  `warna` varchar(50) DEFAULT NULL,
  `ram` enum('2GB','3GB','4GB','6GB','8GB','12GB','16GB','18GB','24GB','1TB') DEFAULT NULL,
  `ram_tambahan` varchar(10) DEFAULT NULL,
  `memori_internal` enum('16GB','32GB','64GB','128GB','256GB','512GB','1TB','2TB') NOT NULL,
  `battery_health` tinyint UNSIGNED DEFAULT NULL,
  `deskripsi` text,
  `foto` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `kategori` enum('iPhone','Android') NOT NULL,
  `garansi` enum('iBox','Inter','Ex Inter','Distributor','Tidak Ada') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `nama_produk`, `merek`, `harga`, `harga_modal`, `stok`, `kondisi`, `warna`, `ram`, `ram_tambahan`, `memori_internal`, `battery_health`, `deskripsi`, `foto`, `created_at`, `kategori`, `garansi`) VALUES
(1, 'iphone11', 'Apple', 1700000.00, 600000.00, 1, 'Baru', 'biru', NULL, NULL, '512GB', 83, '', 'oppo-reno-13f-91f2ab.webp', '2027-01-01 11:59:04', 'iPhone', 'iBox'),
(2, 'Vivo Y16', 'Vivo', 1300000.00, NULL, 1, 'Bekas', 'Kuning', '4GB', NULL, '32GB', NULL, 'Minus dos', 'vivo-y16-4785bc.webp', '2027-01-01 02:40:00', 'Android', 'Tidak Ada'),
(3, 'Samsung Galaxy A04e', 'Samsung', 850000.00, NULL, 1, 'Bekas', 'Hitam', '3GB', NULL, '32GB', NULL, 'Minus dos', 'samsung-galaxy-a04e-8881d5.webp', '2027-01-01 02:48:35', 'Android', 'Tidak Ada'),
(4, 'Realme Note 50', 'Realme', 1400000.00, NULL, 1, 'Bekas', 'Biru', '4GB', NULL, '64GB', NULL, 'Realme Note 50 ram 4+4/64GB', 'realme-note-50-3ca78b.webp', '2027-01-01 03:11:00', 'Android', 'Tidak Ada'),
(5, 'Vivo Y100 ', 'Vivo', 2600000.00, NULL, 1, 'Bekas', 'Ungu', '8GB', NULL, '128GB', NULL, 'Vivo Y100 ram 8+8/128 GB', 'vivo-y100-89e43b.webp', '2027-01-01 03:17:24', 'Android', 'Tidak Ada'),
(6, 'Oppo A6x', 'Oppo', 2000000.00, NULL, 1, 'Bekas', 'Ungu', '4GB', NULL, '64GB', NULL, 'Oppo A6x ram 4+8/64GB', 'oppo-a6x-8433a2.webp', '2027-01-01 03:18:42', 'Android', 'Tidak Ada'),
(7, 'Vivo Y91', 'Vivo', 600.00, NULL, 1, 'Bekas', '', '2GB', NULL, '32GB', NULL, '', 'vivo-y91-629a36.webp', '2027-01-01 03:27:24', 'Android', 'Tidak Ada'),
(8, 'Samsung Galaxy A07 ', 'Samsung', 1400000.00, NULL, 1, 'Bekas', 'Hujau', '4GB', NULL, '64GB', NULL, 'Samsung Galaxy A07 ram 4+4/64GB ', 'samsung-galaxy-a07-e2a514.webp', '2027-01-01 03:29:24', 'Android', 'Tidak Ada'),
(9, 'Vivo Y03T', 'Vivo', 1400000.00, NULL, 1, 'Bekas', 'Hitam', '4GB', NULL, '64GB', NULL, 'Vivo Y03t ram 4+4/64GB Minus Dos', 'e95a6a2e9962f4f3556f76d2b0f9a0f1.webp', '2027-01-01 03:32:37', 'Android', 'Tidak Ada'),
(10, 'Oppo A3x', 'Oppo', 1800000.00, NULL, 1, 'Bekas', 'Biru', '4GB', NULL, '64GB', NULL, '', 'oppo-a3x-21ba57.webp', '2027-01-01 03:35:09', 'Android', 'Tidak Ada'),
(11, 'Vivo Y05', 'Vivo', 2000000.00, NULL, 1, 'Bekas', 'hitam', '4GB', NULL, '64GB', NULL, 'Vivo Y05 ram 4+4/64Gb harga 2.000.000', '16f454c8ea79f533ee00fae1dadb7f61.webp', '2027-01-01 03:36:32', 'Android', 'Tidak Ada');

-- --------------------------------------------------------

--
-- Table structure for table `product_images`
--

CREATE TABLE `product_images` (
  `id` int NOT NULL,
  `product_id` int NOT NULL,
  `foto` varchar(255) NOT NULL,
  `urutan` int NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `product_images`
--

INSERT INTO `product_images` (`id`, `product_id`, `foto`, `urutan`, `created_at`) VALUES
(6, 1, 'apple-iphone11-77cca8.webp', 0, '2027-01-01 13:35:08');

-- --------------------------------------------------------

--
-- Table structure for table `testimonials`
--

CREATE TABLE `testimonials` (
  `id` int UNSIGNED NOT NULL,
  `nama_pelanggan` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `ulasan` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `foto` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` enum('Aktif','Nonaktif') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Aktif',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int UNSIGNED NOT NULL,
  `nama` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `hp` varchar(20) NOT NULL DEFAULT ' ',
  `role` enum('admin','pelanggan') CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL DEFAULT 'pelanggan',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `nama`, `email`, `password`, `hp`, `role`, `created_at`) VALUES
(19, 'Administrator', 'admin@gmail.com', '$2y$10$oZtsnj9EsQ4PQnaS6e5YBulRg1VnpwKpswUxr4JzBuwtiwLuWUwQO', '', 'admin', '2026-12-05 08:04:54'),
(20, 'fadyl saputra', 'tes@gmail.com', '$2y$10$Tn2llNcYmWbOlvW3qX6h5eF5XmmlySrQBOE6C1Z.sIqreCE/I.d2G', ' ', 'pelanggan', '2027-01-01 12:27:47');

-- --------------------------------------------------------

--
-- Table structure for table `user_addresses`
--

CREATE TABLE `user_addresses` (
  `id` int UNSIGNED NOT NULL,
  `user_id` int UNSIGNED NOT NULL,
  `nama_depan` varchar(50) NOT NULL,
  `nama_belakang` varchar(50) NOT NULL DEFAULT '',
  `alamat` varchar(255) NOT NULL,
  `kota` varchar(100) NOT NULL,
  `no_unit` varchar(50) NOT NULL DEFAULT '',
  `kelurahan` varchar(100) NOT NULL,
  `kecamatan` varchar(100) NOT NULL,
  `kode_pos` varchar(10) NOT NULL,
  `provinsi` varchar(100) NOT NULL,
  `no_wa` varchar(20) NOT NULL,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `banners`
--
ALTER TABLE `banners`
  ADD PRIMARY KEY (`id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `keranjang`
--
ALTER TABLE `keranjang`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uniq_wishlist_user_product` (`user_id`,`product_id`),
  ADD KEY `idx_wishlist_product` (`product_id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_orders_user` (`user_id`),
  ADD KEY `idx_orders_product` (`product_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `product_images`
--
ALTER TABLE `product_images`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_product_images_product` (`product_id`);

--
-- Indexes for table `testimonials`
--
ALTER TABLE `testimonials`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_email` (`email`);

--
-- Indexes for table `user_addresses`
--
ALTER TABLE `user_addresses`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uniq_address_user` (`user_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `banners`
--
ALTER TABLE `banners`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `keranjang`
--
ALTER TABLE `keranjang`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `product_images`
--
ALTER TABLE `product_images`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `testimonials`
--
ALTER TABLE `testimonials`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `user_addresses`
--
ALTER TABLE `user_addresses`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `banners`
--
ALTER TABLE `banners`
  ADD CONSTRAINT `banners_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `keranjang`
--
ALTER TABLE `keranjang`
  ADD CONSTRAINT `fk_wishlist_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_wishlist_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `product_images`
--
ALTER TABLE `product_images`
  ADD CONSTRAINT `fk_product_images_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `user_addresses`
--
ALTER TABLE `user_addresses`
  ADD CONSTRAINT `fk_address_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
