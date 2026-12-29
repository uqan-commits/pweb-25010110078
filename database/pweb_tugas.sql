-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 29 Des 2026 pada 19.36
-- Versi server: 10.11.19-MariaDB
-- Versi PHP: 8.3.37

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Basis data: `pweb_tugas`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `kategori`
--

CREATE TABLE `kategori` (
  `kategori_id` int(11) NOT NULL,
  `kategori_name` varchar(50) NOT NULL,
  `kategori_keterangan` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `kategori`
--

INSERT INTO `kategori` (`kategori_id`, `kategori_name`, `kategori_keterangan`, `created_at`) VALUES
(1, 'Sepatu', 'Sepatu olahraga futsal, running, dan bola', '2026-12-29 14:03:42'),
(2, 'Bola', 'Bola futsal, sepak bola, basket, dan voli', '2026-12-29 14:03:42'),
(3, 'Jersey', 'Jersey dan pakaian olahraga', '2026-12-29 14:03:42'),
(5, 'Aksesoris ', '', '2026-12-29 18:24:08');

-- --------------------------------------------------------

--
-- Struktur dari tabel `produk`
--

CREATE TABLE `produk` (
  `produk_id` int(11) NOT NULL,
  `kategori_id` int(11) NOT NULL,
  `produk_kode` varchar(10) NOT NULL,
  `produk_name` varchar(100) NOT NULL,
  `produk_harga` int(10) UNSIGNED NOT NULL,
  `produk_stok` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `produk_kondisi` enum('baru','bekas') NOT NULL DEFAULT 'baru',
  `produk_deskripsi` text DEFAULT NULL,
  `produk_gambar` varchar(100) DEFAULT NULL,
  `produk_status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `produk`
--

INSERT INTO `produk` (`produk_id`, `kategori_id`, `produk_kode`, `produk_name`, `produk_harga`, `produk_stok`, `produk_kondisi`, `produk_deskripsi`, `produk_gambar`, `produk_status`, `created_at`) VALUES
(2, 2, '2233', 'bola adidas', 450000, 9, 'baru', '', '8a84545980148ac65f4ee13ac360d033.jpg', 1, '2026-12-29 18:00:28'),
(3, 3, '9099', 'jersey tarkam', 100000, 100, 'baru', '', '434903644e490e5df4e1ce53a56c8b97.jpg', 1, '2026-12-29 18:01:41'),
(4, 1, '22', 'NIKE', 500000, 10, 'bekas', '', '833598030c569b40e00f3b513742f556.jpg', 1, '2026-12-29 18:02:58'),
(5, 3, '223367', 'Home madrid', 150000, 23, 'bekas', '15 ucl yaa', '37c0c8a7aa77e99eb0e5991cee93dbcb.jpg', 1, '2026-12-29 18:11:51'),
(6, 2, '234', 'basket', 300000, 0, 'baru', '', 'c15aca468f0240b561be8bb0ed9ce8cd.jpg', 0, '2026-12-29 18:13:24'),
(7, 3, '677', 'Home king emyuuu', 87000, 0, 'bekas', 'nggak degradasi aja udah bersyukur', 'bd9c13466c8f6b4363929ac2d2b502bc.jpg', 0, '2026-12-29 18:14:52'),
(8, 1, '333', 'sepatu running', 500000, 25, 'baru', '', 'f334ea7f8e9435be29c3cba2baca81f3.jpg', 1, '2026-12-29 18:17:26'),
(9, 1, '111', 'specs reborn', 500000, 8, 'baru', '', '08f8850172326d694d6ef956deef8b79.jpg', 1, '2026-12-29 18:18:38'),
(10, 5, '1333', 'knipet', 99000, 10, 'baru', '', 'cfcd9862bd9cac426c4ab45cf5165022.jpg', 0, '2026-12-29 18:21:16'),
(11, 5, '000', 'tapping', 50000, 44, 'baru', '', '09bc44737c8797022e67a0b124a3c93e.jpg', 1, '2026-12-29 18:22:17');

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `user_name` varchar(100) NOT NULL,
  `user_email` varchar(100) NOT NULL,
  `user_password` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`user_id`, `user_name`, `user_email`, `user_password`, `created_at`) VALUES
(1, 'Muhammad Furqan Ash Dzuhri', 'admin@pweb.test', '$2y$10$oGbl5RmrRA6bdULlsLtMbO6rpS30sFEzW23F4V/gFpbHwMyCpgAzu', '2026-12-29 14:02:36');

--
-- Indeks untuk tabel yang dibuang
--

--
-- Indeks untuk tabel `kategori`
--
ALTER TABLE `kategori`
  ADD PRIMARY KEY (`kategori_id`),
  ADD UNIQUE KEY `kategori_name` (`kategori_name`);

--
-- Indeks untuk tabel `produk`
--
ALTER TABLE `produk`
  ADD PRIMARY KEY (`produk_id`),
  ADD UNIQUE KEY `produk_kode` (`produk_kode`),
  ADD KEY `fk_produk_kategori` (`kategori_id`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `user_email` (`user_email`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `kategori`
--
ALTER TABLE `kategori`
  MODIFY `kategori_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT untuk tabel `produk`
--
ALTER TABLE `produk`
  MODIFY `produk_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `produk`
--
ALTER TABLE `produk`
  ADD CONSTRAINT `fk_produk_kategori` FOREIGN KEY (`kategori_id`) REFERENCES `kategori` (`kategori_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
