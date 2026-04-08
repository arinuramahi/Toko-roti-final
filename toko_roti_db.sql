-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 08 Apr 2026 pada 08.10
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
-- Database: `toko_roti_db`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `admin`
--

CREATE TABLE `admin` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `admin`
--

INSERT INTO `admin` (`id`, `username`, `password`, `created_at`) VALUES
(1, 'admin', '$2a$12$ZYKquzcLDWQywh7H4bUbi.Rww4UJu2yC4EZVOD1CBFblof8mZH80i', '2026-04-02 07:53:17');

-- --------------------------------------------------------

--
-- Struktur dari tabel `kategori`
--

CREATE TABLE `kategori` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `kategori`
--

INSERT INTO `kategori` (`id`, `nama`, `deskripsi`, `created_at`) VALUES
(1, 'Roti', 'Berbagai jenis roti tradisional dan modern', '2026-04-02 07:53:17'),
(2, 'Kue', 'Kue-kue manis dan pastry', '2026-04-02 07:53:17'),
(3, 'Pastry', 'Pastry dan croissant', '2026-04-02 07:53:17');

-- --------------------------------------------------------

--
-- Struktur dari tabel `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `total` int(11) DEFAULT NULL,
  `ongkir` int(11) DEFAULT 0,
  `status` enum('pending','diproses','selesai') DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `nama` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `alamat` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `total`, `ongkir`, `status`, `created_at`, `nama`, `email`, `alamat`) VALUES
(1, 2, 12000, 10000, 'diproses', '2026-04-03 04:11:46', NULL, NULL, NULL),
(2, 2, 30000, 10000, 'pending', '2026-04-03 05:46:33', 'arini', 'example@mail.com', 'tanah baru'),
(3, 2, 32000, 10000, 'pending', '2026-04-03 05:48:29', 'arini', 'example@mail.com', 'tanah baru'),
(4, NULL, 25000, 10000, 'pending', '2026-04-03 07:00:21', 'aryan', 'example@mail.com', 'cilandak'),
(5, 2, 40000, 10000, 'pending', '2026-04-06 04:17:51', 'arini', 'arinuramahi@gmail.com', 'tanah baru'),
(6, 2, 40000, 10000, 'pending', '2026-04-06 05:19:35', 'arini', 'arinuramahi@gmail.com', 'tanah baru'),
(7, 2, 25000, 10000, 'pending', '2026-04-06 05:20:26', 'arini', 'arinuramahi@gmail.com', 'aa');

-- --------------------------------------------------------

--
-- Struktur dari tabel `order_items`
--

CREATE TABLE `order_items` (
  `id` int(11) NOT NULL,
  `order_id` int(11) DEFAULT NULL,
  `produk_id` int(11) DEFAULT NULL,
  `qty` int(11) DEFAULT NULL,
  `harga` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `produk_id`, `qty`, `harga`) VALUES
(1, 1, 10, 1, 12000),
(2, 2, 12, 1, 20000),
(3, 3, 5, 1, 22000),
(4, 4, 7, 1, 15000),
(5, 5, 13, 2, 15000),
(6, 6, 13, 2, 15000),
(7, 7, 13, 1, 15000);

-- --------------------------------------------------------

--
-- Struktur dari tabel `produk`
--

CREATE TABLE `produk` (
  `id` int(11) NOT NULL,
  `nama` varchar(255) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `harga` decimal(10,2) NOT NULL,
  `gambar` varchar(255) DEFAULT NULL,
  `kategori` varchar(100) DEFAULT NULL,
  `stok` int(11) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `produk`
--

INSERT INTO `produk` (`id`, `nama`, `deskripsi`, `harga`, `gambar`, `kategori`, `stok`, `created_at`, `updated_at`) VALUES
(2, 'Roti Tawar Gandum', 'Roti tawar sehat yang dibuat dari 100% gandum utuh, kaya serat.', 25000.00, 'assets/roti_tawar_gandum.jpg', 'Roti', 30, '2026-04-02 07:53:17', '2026-04-02 07:53:17'),
(3, 'Donat Cokelat Klasik', 'Donat empuk dengan glasir cokelat tebal dan taburan meses warna-warni.', 9000.00, 'assets/donat_cokelat_klasik.jpg', 'Kue', 100, '2026-04-02 07:53:17', '2026-04-02 07:53:17'),
(4, 'Sourdough Loaf', 'Roti sourdough otentik dengan kulit renyah dan rasa asam yang khas.', 45000.00, 'assets/sourdough_loaf.jpg', 'Roti', 20, '2026-04-02 07:53:17', '2026-04-02 07:53:17'),
(5, 'Red Velvet Cupcake', 'Cupcake red velvet lembut dengan topping cream cheese frosting yang manis.', 22000.00, 'assets/red_velvet_cupcake.jpg', 'Kue', 72, '2026-04-02 07:53:17', '2026-04-03 05:48:29'),
(6, 'Cinnamon Roll', 'Gulungan kayu manis hangat dengan glasir vanila yang meleleh di mulut.', 20000.00, 'assets/cinnamon_roll.jpg', 'Pastry', 60, '2026-04-02 07:53:17', '2026-04-02 07:53:17'),
(7, 'Baguette Perancis', 'Baguette tradisional Perancis dengan kulit yang sangat renyah dan bagian dalam yang kenyal.', 15000.00, 'assets/baguette_perancis.jpg', 'Roti', 39, '2026-04-02 07:53:17', '2026-04-03 07:00:21'),
(8, 'Blueberry Muffin', 'Muffin lembut yang diisi dengan buah blueberry segar dan taburan gula.', 17000.00, 'assets/blueberry_muffin.jpg', 'Kue', 80, '2026-04-02 07:53:17', '2026-04-02 07:53:17'),
(9, 'Banana Bread', 'Banana bread yang lembut dan manis, sempurna untuk sarapan atau camilan.', 25000.00, 'assets/banana_bread.jpg', 'Roti', 35, '2026-04-02 07:53:17', '2026-04-02 07:53:17'),
(10, 'Cookies', 'Kue kering klasik dengan potongan cokelat yang meleleh di mulut.', 12000.00, 'assets/chocolate_chip_cookies.jpg', 'Kue', 119, '2026-04-02 07:53:17', '2026-04-03 04:11:46'),
(11, 'Apple Pie', 'Pai apel tradisional dengan kulit yang renyah dan isian apel manis.', 30000.00, 'assets/apple_pie.jpg', 'Kue', 25, '2026-04-02 07:53:17', '2026-04-02 07:53:17'),
(12, 'Cheese Danish', 'Pastry lembut dengan isian krim keju yang manis dan renyah di bagian luar.', 20000.00, 'assets/cheese_danish.jpg', 'Pastry', 43, '2026-04-02 07:53:17', '2026-04-03 05:46:33'),
(13, 'Croissant Butter', 'Pastry berlapis dengan tekstur renyah di luar dan lembut di dalam.', 15000.00, 'assets/produk_1775390161_69d24dd15b8aa.jpg', 'Pastry', 30, '2026-04-05 11:56:01', '2026-04-06 05:20:26');

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `nama`, `email`, `password`, `created_at`) VALUES
(2, 'arini', 'example@mail.com', '$2y$10$.lzRoGadRss/JpC6SeU61uoZTF7B/AI5qwhOA8pnv.k0tCif8NkXm', '2026-04-02 14:04:44');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indeks untuk tabel `kategori`
--
ALTER TABLE `kategori`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `produk`
--
ALTER TABLE `produk`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `kategori`
--
ALTER TABLE `kategori`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT untuk tabel `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT untuk tabel `produk`
--
ALTER TABLE `produk`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
