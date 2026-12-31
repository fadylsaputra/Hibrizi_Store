-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 31, 2026 at 08:15 AM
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
(1, 'Promosi Produk', NULL, 'Promo Spesial Hibrizi Store', 'Temukan smartphone impianmu dengan harga terbaik!', '3ad3735bcc2ff01733404352a8421a90.jpg', NULL, 'Aktif', 2, NULL, NULL, '2026-12-01 17:06:31'),
(3, 'Pengumuman Event', NULL, 'hp vivo promo berat', 'vivo y12 s hp terbaik untuk main freefire dan mobile legend', 'da525c887d162bb4fa9343ff4ceb4484.jpg', NULL, 'Aktif', 0, NULL, NULL, '2026-12-05 03:08:10'),
(4, 'Promo Toko', NULL, 'JUAL BELI HP DAN SERVICE', '- JUAL BELI HP SECOND DAN BARU\r\n- MELAYANI TUKAR TAMBAH\r\n- MENERIMA SERVICE IPHONE DAN ANDROID', '505b4a14d6f9f256375f45c925d2388e.jpg', NULL, 'Aktif', 0, NULL, NULL, '2026-12-05 04:18:27'),
(5, 'Pengumuman Event', NULL, 'sou sou no frieren', 'nonton frieren anime terbaik', 'cc58e957b08ee73bfe2cda47552836a2.jpg', NULL, 'Aktif', 0, NULL, NULL, '2026-12-05 05:26:40');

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
(2, 20, 14, '2026-12-13 13:26:08'),
(6, 19, 10, '2026-12-16 16:30:27');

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
(1, 9, 14, 'ayam', 'sulawesi selatan', '0897654321', 'COD', NULL, NULL, 7700000.00, NULL, 'menunggu', '2026-12-03 17:01:00'),
(2, 9, 10, 'ikan', 'sulawesi selatan', '0897654321', 'COD', NULL, NULL, 5400000.00, NULL, 'menunggu', '2026-12-03 17:56:58'),
(3, 9, 15, 'sizky', 'sulawesi selatan', '0897654321', 'COD', NULL, NULL, 2900000.00, NULL, 'menunggu', '2026-12-04 07:05:56'),
(4, 19, 15, 'Administrator', 'sulawesi selatan', '0897654321', 'COD', NULL, NULL, 2900000.00, NULL, 'selesai', '2026-12-09 14:39:47'),
(5, 19, 14, 'Administrator', 'jalan euasa', '08333333333', 'COD', NULL, NULL, 7700000.00, NULL, 'selesai', '2026-12-10 07:09:20'),
(6, 20, 14, 'fadyl saputra', 'massappa, No/Unit no 12, Kel. none, Kec. sabbangparu, wajo, sul sel 90961', '082271009991', 'COD', NULL, NULL, 7700000.00, NULL, 'selesai', '2026-12-13 13:26:32'),
(7, 19, 2, 'Administrator', 'jalan rusa', '082271999999', 'COD', NULL, NULL, 5500000.00, 4500000.00, 'dikirim', '2026-12-13 13:57:43'),
(8, 19, 13, 'Administrator', 'sabbangparu', '082271999999', 'Transfer', NULL, '71f14661cc802b83ba261fea4ddc8490.jpg', 6700004.00, NULL, 'selesai', '2026-12-13 16:11:19'),
(9, 19, 12, 'Administrator', 'jalan rusa', '08821288282', 'COD', NULL, NULL, 9500000.00, NULL, 'selesai', '2026-12-16 12:56:27'),
(10, 19, 11, 'Administrator', 'jslsn ajaj', '083838333', 'COD', NULL, NULL, 1700000.00, NULL, 'menunggu', '2026-12-16 16:31:45'),
(11, 19, 15, 'Administrator', 'jalan kenangan', '08231312312', 'Transfer', 'BRI', 'ebeaae6d44b5b3a05925a07ba8612cc2.jpg', 2900000.00, NULL, 'menunggu', '2026-12-31 07:53:33');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int NOT NULL,
  `nama_produk` varchar(150) NOT NULL,
  `merek` varchar(100) NOT NULL,
  `harga` decimal(12,2) NOT NULL,
  `harga_modal` decimal(12,2) DEFAULT NULL,
  `stok` int UNSIGNED NOT NULL DEFAULT '1',
  `kondisi` enum('Baru','Bekas') NOT NULL,
  `warna` varchar(50) DEFAULT NULL,
  `ram` enum('2GB','3GB','4GB','6GB','8GB','12GB','16GB','18GB','24GB') NOT NULL,
  `memori_internal` enum('16GB','32GB','64GB','128GB','256GB','512GB','1TB','2TB') NOT NULL,
  `deskripsi` text,
  `foto` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `kategori` enum('iPhone','Android') NOT NULL,
  `garansi` enum('iBox','Inter','Ex Inter','Distributor','Tidak Ada') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `nama_produk`, `merek`, `harga`, `harga_modal`, `stok`, `kondisi`, `warna`, `ram`, `memori_internal`, `deskripsi`, `foto`, `created_at`, `kategori`, `garansi`) VALUES
(1, 'iPhone 18', 'Apple', 8500000.00, NULL, 1, 'Bekas', 'Midnight', '4GB', '128GB', 'iPhone 13 kondisi bekas, masih berfungsi normal.', 'ip13.png', '2026-12-01 15:47:07', 'iPhone', 'iBox'),
(2, 'Samsung Galaxy A55', 'Samsung', 5500000.00, 4500000.00, 4, 'Baru', 'Awesome Navy', '8GB', '256GB', 'Samsung Galaxy A55 kondisi baru.', 'sm26.png', '2026-12-01 15:47:07', 'Android', 'Tidak Ada'),
(3, 'Xiaomi Redmi Note 13', 'Xiaomi', 2800000.00, NULL, 3, 'Baru', 'Midnight Black', '8GB', '128GB', 'Redmi Note 13 kondisi baru.', 'xm17.png', '2026-12-01 15:47:07', 'Android', 'Tidak Ada'),
(5, 'asda', 'asds', 1122.00, NULL, 1, 'Baru', 'das', '3GB', '16GB', '', '747037c2b1af983383e4e22089bf5f47.jpg', '2026-12-02 12:52:55', 'iPhone', 'iBox'),
(6, 'rog 10000', '10000', 2000000.00, NULL, 1, 'Bekas', 'burgundy', '24GB', '16GB', 'yang paham paham aja', '4912d6b091e9d9b3a6fac6b56929973b.jpg', '2026-12-03 07:58:14', 'iPhone', 'Inter'),
(7, 'samsung galaxy s26 ultra', 'Samsung', 6700000.00, NULL, 1, 'Bekas', 'black', '16GB', '512GB', '', 'af35e3e36dc2a7cff0356a1d6f47066f.jpg', '2026-12-03 15:56:27', 'Android', 'Tidak Ada'),
(8, 'vivo y12 ', 'vivo', 2100000.00, NULL, 1, 'Baru', 'white', '4GB', '128GB', '', '46f28b16e2398e8cb5339b5bd6636e1c.jpg', '2026-12-03 15:57:18', 'Android', 'Tidak Ada'),
(9, 'oppo reno 10', 'oppo', 3200000.00, NULL, 1, 'Bekas', 'bluesky', '6GB', '128GB', '', 'ab5cbd1bc070d85dc32c259cb9f982cd.jpg', '2026-12-03 15:58:17', 'Android', 'Tidak Ada'),
(10, 'poco x7 pro', 'Xiaomi', 5400000.00, NULL, 1, 'Bekas', 'black', '16GB', '256GB', '', '769f1a832d0eef1136c4fb7742ea8d34.jpg', '2026-12-03 15:59:10', 'Android', 'Tidak Ada'),
(11, 'oppo reno 7', 'oppo', 1700000.00, NULL, 1, 'Bekas', 'black', '6GB', '128GB', '', '1af4bed4a5451774c736ab49f3293bec.jpg', '2026-12-03 16:00:34', 'Android', 'Tidak Ada'),
(12, 'iphone 15 pro', 'apple', 9500000.00, NULL, 0, 'Bekas', '', '6GB', '256GB', '', 'f9164b7308698ef047678d47ce2d9070.jpg', '2026-12-03 16:01:36', 'iPhone', 'iBox'),
(13, 'iphone 12 pro', 'apple', 6700004.00, NULL, 0, 'Bekas', '', '6GB', '128GB', '', '3a85098a9cba30f6238fee168d72bdbb.jpg', '2026-12-03 16:02:26', 'iPhone', 'iBox'),
(14, 'iphone 14 pro', 'apple', 7700000.00, 7000000.00, 0, 'Bekas', '', '6GB', '128GB', '', '76c9a78b6f532fbb79d49e4a885781b9.jpg', '2026-12-03 16:03:05', 'iPhone', 'Inter'),
(15, 'iphone 11', 'apple', 2900000.00, NULL, 1, 'Bekas', 'black', '6GB', '64GB', '', '2b8d2f34e47988870440240f815bb6f0.jpg', '2026-12-03 16:03:45', 'iPhone', 'Ex Inter');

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
(1, 1, 'ip13.png', 0, '2026-12-31 06:55:06'),
(2, 2, 'sm26.png', 0, '2026-12-31 06:55:06'),
(3, 3, 'xm17.png', 0, '2026-12-31 06:55:06'),
(4, 5, '747037c2b1af983383e4e22089bf5f47.jpg', 0, '2026-12-31 06:55:06'),
(5, 6, '4912d6b091e9d9b3a6fac6b56929973b.jpg', 0, '2026-12-31 06:55:06'),
(6, 7, 'af35e3e36dc2a7cff0356a1d6f47066f.jpg', 0, '2026-12-31 06:55:06'),
(7, 8, '46f28b16e2398e8cb5339b5bd6636e1c.jpg', 0, '2026-12-31 06:55:06'),
(8, 9, 'ab5cbd1bc070d85dc32c259cb9f982cd.jpg', 0, '2026-12-31 06:55:06'),
(9, 10, '769f1a832d0eef1136c4fb7742ea8d34.jpg', 0, '2026-12-31 06:55:06'),
(10, 11, '1af4bed4a5451774c736ab49f3293bec.jpg', 0, '2026-12-31 06:55:06'),
(11, 12, 'f9164b7308698ef047678d47ce2d9070.jpg', 0, '2026-12-31 06:55:06'),
(12, 13, '3a85098a9cba30f6238fee168d72bdbb.jpg', 0, '2026-12-31 06:55:06'),
(13, 14, '76c9a78b6f532fbb79d49e4a885781b9.jpg', 0, '2026-12-31 06:55:06'),
(14, 15, '2b8d2f34e47988870440240f815bb6f0.jpg', 0, '2026-12-31 06:55:06'),
(16, 15, '92e9cc35fc09bf9aa62e24063e5fbe41.jpg', 1, '2026-12-31 07:11:49');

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

--
-- Dumping data for table `testimonials`
--

INSERT INTO `testimonials` (`id`, `nama_pelanggan`, `ulasan`, `foto`, `status`, `created_at`) VALUES
(1, 'kilyan', 'bagus hp nya', '244130d083dfa3c0a2001690ff439a87.jpg', 'Aktif', '2026-12-06 05:54:06'),
(3, 'asahi', 'keren banget', '9e475bf5f95c227734bf5c7e27274f9f.jpg', 'Aktif', '2026-12-06 05:55:00'),
(4, 'cylla', 'ini sih bagus banget', 'eb2deb4c2fdad00167757ff3012e3ae9.jpg', 'Aktif', '2026-12-06 05:55:20'),
(5, 'ronaldo', 'terimakasih hp kerennya', '514603084c6c8899e961e4e00099f415.jpg', 'Aktif', '2026-12-06 05:55:43');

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
(11, 'kyoya', 'pelanggan@gmail.com', '$2y$10$evAF/xSyiEGE3hPj8qz7wu0N/6wgNKQ/WBz2ZXIQXkI4e1Ahzo/Ke', ' ', 'pelanggan', '2026-12-05 07:31:17'),
(19, 'Administrator', 'admin@gmail.com', '$2y$10$oZtsnj9EsQ4PQnaS6e5YBulRg1VnpwKpswUxr4JzBuwtiwLuWUwQO', '', 'admin', '2026-12-05 08:04:54'),
(20, 'fadyl saputra', 'fadyl@gmail.com', '$2y$10$KWgUF/pdoIdfJ//WH/imf.iIzpD0fB2fGFimArsyZeGFtxzUxWefy', ' ', 'pelanggan', '2026-12-13 13:23:50');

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
-- Dumping data for table `user_addresses`
--

INSERT INTO `user_addresses` (`id`, `user_id`, `nama_depan`, `nama_belakang`, `alamat`, `kota`, `no_unit`, `kelurahan`, `kecamatan`, `kode_pos`, `provinsi`, `no_wa`, `updated_at`) VALUES
(1, 20, 'fadyl', 'saputra', 'massappa', 'wajo', 'no 12', 'none', 'sabbangparu', '90961', 'sul sel', '082271009991', '2026-12-13 13:25:55');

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
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `keranjang`
--
ALTER TABLE `keranjang`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `product_images`
--
ALTER TABLE `product_images`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `testimonials`
--
ALTER TABLE `testimonials`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `user_addresses`
--
ALTER TABLE `user_addresses`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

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
