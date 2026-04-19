-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 09 Des 2025 pada 16.33
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `gelangluxe`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `orders`
--

DROP TABLE IF EXISTS `orders`;
CREATE TABLE IF NOT EXISTS `orders` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `total_amount` decimal(10,2) NOT NULL,
  `status` enum('pending','paid','shipped','completed','cancelled') DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `total_amount`, `status`, `created_at`) VALUES
(1, 4, 150000.00, 'paid', '2025-12-09 07:14:23'),
(2, 4, 325000.00, 'pending', '2025-12-09 07:14:23'),
(3, 5, 75000.00, 'completed', '2025-12-09 07:14:23'),
(4, 5, 250000.00, 'shipped', '2025-12-09 07:14:23'),
(5, 9, 50000.00, 'paid', '2025-12-09 08:42:40'),
(6, 9, 50000.00, 'paid', '2025-12-09 08:51:00'),
(7, 9, 50000.00, 'paid', '2025-12-09 08:53:40'),
(8, 9, 50000.00, 'paid', '2025-12-09 08:56:01');

-- --------------------------------------------------------

--
-- Struktur dari tabel `order_items`
--

DROP TABLE IF EXISTS `order_items`;
CREATE TABLE IF NOT EXISTS `order_items` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `order_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `qty` int(11) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `order_id` (`order_id`),
  KEY `product_id` (`product_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `products`
--

DROP TABLE IF EXISTS `products`;
CREATE TABLE IF NOT EXISTS `products` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `seller_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `description` text DEFAULT NULL,
  `stock` int(11) DEFAULT 0,
  `image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `products`
--

INSERT INTO `products` (`id`, `seller_id`, `name`, `price`, `description`, `stock`, `image`, `created_at`) VALUES
(1, 2, 'Gelang Akik Premium', 150000.00, 'Gelang akik kualitas premium dengan warna elegan.', 20, 'akik1.jpg', '2025-12-09 07:14:23'),
(2, 2, 'Gelang Kulit Custom', 95000.00, 'Gelang kulit asli yang bisa diukir nama.', 35, 'kulit_custom.jpg', '2025-12-09 07:14:23'),
(3, 3, 'Gelang Titanium Hitam', 250000.00, 'Anti karat dan tampilan mewah.', 15, 'titanium.jpg', '2025-12-09 07:14:23'),
(4, 3, 'Gelang Kayu Cendana', 75000.00, 'Aroma khas cendana, ringan dipakai.', 50, 'cendana.jpg', '2025-12-09 07:14:23'),
(6, 10, 'Gelang Akik', 150000.00, 'Gelang Akik adalah perhiasan elegan yang terbuat dari batu akik alami berkualitas, diproses dengan detail dan dipoles hingga menghasilkan kilau yang memukau. Setiap butiran batu memiliki corak dan karakter unik, menjadikannya pilihan istimewa bagi siapa pun yang ingin tampil menawan sekaligus membawa energi positif dalam keseharian.', 33, '1765293472_gelang akik.png', '2025-12-09 15:17:52'),
(7, 10, 'Gelang Kulit Custom', 20000.00, 'Gelang Kulit Custom adalah gelang eksklusif yang dibuat dari kulit berkualitas tinggi dengan desain yang dapat disesuaikan sesuai permintaan. Tersedia pilihan nama, inisial, tanggal, atau simbol khusus yang dapat diukir untuk menciptakan gelang yang benar-benar personal dan unik. Tekstur kulitnya yang lembut namun kuat membuat gelang ini nyaman digunakan sehari-hari dan tahan lama.', 40, '1765293688_gelang cutom.png', '2025-12-09 15:21:28'),
(8, 10, 'Gelang Titanium Hitam', 300000.00, 'Gelang Titanium Hitam adalah aksesori premium dengan material titanium berkualitas tinggi yang dikenal ringan, kuat, dan tahan karat. Finishing hitam matte/glossy memberikan tampilan modern, elegan, dan maskulin, cocok untuk pemakaian sehari-hari maupun acara formal.', 10, '1765293745_gelang titanium.png', '2025-12-09 15:22:25'),
(9, 10, 'Gelang Kayu Cendana', 100000.00, 'Gelang Kayu Cendana adalah aksesori natural yang terbuat dari kayu cendana berkualitas tinggi, dikenal dengan aroma khas yang lembut dan menenangkan. Setiap butiran kayunya memiliki serat alami yang indah, memberikan kesan hangat, klasik, dan penuh karakter.', 40, '1765293822_gelang kayu cendana.png', '2025-12-09 15:23:42');

-- --------------------------------------------------------

--
-- Struktur dari tabel `roles`
--

DROP TABLE IF EXISTS `roles`;
CREATE TABLE IF NOT EXISTS `roles` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(20) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `name` (`name`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `roles`
--

INSERT INTO `roles` (`id`, `name`) VALUES
(2, 'admin'),
(1, 'superadmin'),
(3, 'user');

-- --------------------------------------------------------

--
-- Struktur dari tabel `system_logs`
--

DROP TABLE IF EXISTS `system_logs`;
CREATE TABLE IF NOT EXISTS `system_logs` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) DEFAULT NULL,
  `action` varchar(255) DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `system_logs`
--

INSERT INTO `system_logs` (`id`, `user_id`, `action`, `ip_address`, `created_at`) VALUES
(1, 1, 'Superadmin melakukan login', '127.0.0.1', '2025-12-09 07:14:23'),
(2, 2, 'Seller menambahkan produk baru', '192.168.1.11', '2025-12-09 07:14:23'),
(3, 3, 'Seller mengupdate stok produk', '192.168.1.22', '2025-12-09 07:14:23'),
(4, 4, 'User melakukan checkout produk', '36.77.12.44', '2025-12-09 07:14:23'),
(5, 5, 'User melihat detail produk', '36.83.19.55', '2025-12-09 07:14:23'),
(6, 7, 'Memblokir user ID: 5', '127.0.0.1', '2025-12-09 07:46:32'),
(7, 7, 'Membuka blokir user ID: 5', '127.0.0.1', '2025-12-09 07:46:45'),
(8, 7, 'Memblokir user ID: 5', '127.0.0.1', '2025-12-09 07:46:52'),
(9, 7, 'Membuka blokir user ID: 5', '127.0.0.1', '2025-12-09 07:47:06');

-- --------------------------------------------------------

--
-- Struktur dari tabel `transactions`
--

DROP TABLE IF EXISTS `transactions`;
CREATE TABLE IF NOT EXISTS `transactions` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `order_id` int(11) NOT NULL,
  `payment_method` varchar(50) DEFAULT NULL,
  `amount` decimal(12,2) DEFAULT NULL,
  `status` varchar(20) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `transactions`
--

INSERT INTO `transactions` (`id`, `order_id`, `payment_method`, `amount`, `status`, `created_at`) VALUES
(1, 1, 'bank_transfer', 150000.00, 'success', '2025-12-09 07:14:23'),
(2, 2, 'ewallet', 325000.00, 'pending', '2025-12-09 07:14:23'),
(3, 3, 'cod', 75000.00, 'success', '2025-12-09 07:14:23'),
(4, 4, 'bank_transfer', 250000.00, 'waiting_confirmation', '2025-12-09 07:14:23'),
(5, 5, 'QRIS', 50000.00, 'success', '2025-12-09 08:42:40'),
(6, 6, 'BCA_VA', 50000.00, 'success', '2025-12-09 08:51:00'),
(7, 7, 'BCA_VA', 50000.00, 'success', '2025-12-09 08:53:40'),
(8, 8, 'QRIS', 50000.00, 'success', '2025-12-09 08:56:01');

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

DROP TABLE IF EXISTS `users`;
CREATE TABLE IF NOT EXISTS `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `role_id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `store_name` varchar(100) DEFAULT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `google_id` varchar(255) DEFAULT NULL,
  `totp_secret` varchar(255) DEFAULT NULL,
  `is_2fa_enabled` tinyint(1) DEFAULT 0,
  `failed_attempts` int(11) DEFAULT 0,
  `last_failed_at` datetime DEFAULT NULL,
  `blocked_until` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `is_blocked_until` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`),
  KEY `role_id` (`role_id`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `role_id`, `username`, `store_name`, `email`, `password`, `google_id`, `totp_secret`, `is_2fa_enabled`, `failed_attempts`, `last_failed_at`, `blocked_until`, `created_at`, `is_blocked_until`) VALUES
(2, 2, 'seller1', NULL, 'seller1@gelangluxe.com', 'seller132', NULL, NULL, 0, 0, NULL, NULL, '2025-12-09 07:14:23', NULL),
(4, 3, 'Fildzha', NULL, 'wahyu@example.com', 'user123', NULL, NULL, 0, 0, NULL, NULL, '2025-12-09 07:14:23', NULL),
(5, 3, 'bagus99', NULL, 'bagus@example.com', 'bagus123', NULL, NULL, 0, 0, NULL, NULL, '2025-12-09 07:14:23', NULL),
(7, 1, 'superadmin', NULL, 'superadmin@gelangluxe.com', '$2y$10$xlShF8m5vyo9ScD2SiJfB.yfg46wr/NPG4JPhrwCukLDKa1A7cygi', NULL, NULL, 0, 0, '2025-12-09 22:00:41', NULL, '2025-12-09 07:25:29', NULL),
(8, 2, 'seller2', NULL, 'seller2@gelangluxe.com', '$2y$10$vWMNjiQis2yQW/tAH07GUOtjWwE4Ya3s3uvPc3wGf46XlgdQgrCV.', NULL, NULL, 0, 0, NULL, NULL, '2025-12-09 07:55:03', NULL),
(9, 3, 'user', NULL, 'user@gelangluxe.com', '$2y$10$/n/qZDeiu8s.Vtc3fICHb.Ni2GpubvsHO95StWUGt5/w4NDIHGKQ.', NULL, NULL, 0, 0, NULL, NULL, '2025-12-09 08:41:57', NULL),
(10, 2, 'seller3', 'soleh', 'seller3@gmail.com', '$2y$10$xnp5StExp7sypyz7yodENuKs7DEa192BeYnvhCaK2IEouR7KJ9ivu', NULL, NULL, 0, 0, NULL, NULL, '2025-12-09 15:11:43', NULL);

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE NO ACTION;

--
-- Ketidakleluasaan untuk tabel `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `users_ibfk_1` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
