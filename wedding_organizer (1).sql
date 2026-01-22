-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 22, 2026 at 06:29 PM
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
-- Database: `wedding_organizer`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `username`, `password`, `nama`, `created_at`) VALUES
(1, 'admin', '$2y$10$cWXLkqFuZVabljMBmr3aAO8TZyJHDZ7DTrAFaBW7f./fjJlomKKW6', 'Administrator', '2025-12-27 06:32:43');

-- --------------------------------------------------------

--
-- Table structure for table `chat_messages`
--

CREATE TABLE `chat_messages` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `sender_type` enum('customer','admin') NOT NULL,
  `sender_id` int(11) NOT NULL,
  `message` text NOT NULL,
  `is_read` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `chat_messages`
--

INSERT INTO `chat_messages` (`id`, `order_id`, `sender_type`, `sender_id`, `message`, `is_read`, `created_at`) VALUES
(1, 3, 'customer', 2, 'hallo', 1, '2026-01-22 16:57:36'),
(2, 3, 'admin', 1, 'hy', 1, '2026-01-22 17:19:38'),
(3, 3, 'admin', 1, 'ada yang bisa di bantu kak', 1, '2026-01-22 17:21:46');

-- --------------------------------------------------------

--
-- Table structure for table `customers`
--

CREATE TABLE `customers` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `no_telpon` varchar(20) NOT NULL,
  `email` varchar(100) NOT NULL,
  `alamat` text NOT NULL,
  `password` varchar(255) NOT NULL,
  `is_verified` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `customers`
--

INSERT INTO `customers` (`id`, `nama`, `no_telpon`, `email`, `alamat`, `password`, `is_verified`, `created_at`, `updated_at`) VALUES
(1, 'apeng', '085133131579', 'admin@gmail.com', 'jl. kh wahid hasyim , gang awab Rt03/05 no 36 cipadu jaya, larangan, tangerang, banten', '$2y$10$gaN7Fddtfj38DBycsepIM.bk7rHYeuG/.iJD.1eFmDyw.uz2/7fNK', 1, '2025-12-27 06:58:41', '2025-12-27 06:58:41'),
(2, 'Demo Customer', '08123456789', 'demo@example.com', 'Alamat Demo', '', 1, '2026-01-22 14:42:44', '2026-01-22 14:42:44');

-- --------------------------------------------------------

--
-- Table structure for table `gallery`
--

CREATE TABLE `gallery` (
  `id` int(11) NOT NULL,
  `judul` varchar(100) DEFAULT NULL,
  `deskripsi` text DEFAULT NULL,
  `foto` varchar(255) NOT NULL,
  `urutan` int(11) DEFAULT 0,
  `status` enum('aktif','nonaktif') DEFAULT 'aktif',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `gallery`
--

INSERT INTO `gallery` (`id`, `judul`, `deskripsi`, `foto`, `urutan`, `status`, `created_at`) VALUES
(4, 'paket judol', '', '69721f38c4f42_1769086776.png', 0, 'aktif', '2026-01-22 12:59:36');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `customer_id` int(11) NOT NULL,
  `paket_id` int(11) NOT NULL,
  `tanggal_acara` date NOT NULL,
  `lokasi_acara` text NOT NULL,
  `jumlah_tamu` int(11) DEFAULT NULL,
  `total_harga` decimal(15,2) NOT NULL,
  `bukti_dp` varchar(255) DEFAULT NULL,
  `dp_verified` tinyint(1) DEFAULT 0,
  `status_order` enum('pending','confirmed','paid','completed','cancelled') DEFAULT 'pending',
  `catatan` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `customer_id`, `paket_id`, `tanggal_acara`, `lokasi_acara`, `jumlah_tamu`, `total_harga`, `bukti_dp`, `dp_verified`, `status_order`, `catatan`, `created_at`, `updated_at`) VALUES
(1, 2, 2, '2026-02-28', 'hauhsa', 9000, 30000000.00, NULL, 0, 'pending', 'kami', '2026-01-22 15:02:11', '2026-01-22 15:02:11'),
(2, 2, 1, '2026-02-27', 'mereda', 8000, 15000000.00, NULL, 0, 'paid', 'jaja', '2026-01-22 15:20:03', '2026-01-22 16:59:06'),
(3, 2, 3, '2026-02-26', 'aa', 9000, 50000000.00, 'dp_1769101002_2.pdf', 1, 'paid', 'kajska', '2026-01-22 16:56:42', '2026-01-22 16:59:35');

-- --------------------------------------------------------

--
-- Table structure for table `paket_wedding`
--

CREATE TABLE `paket_wedding` (
  `id` int(11) NOT NULL,
  `nama_paket` varchar(100) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `harga` decimal(15,2) NOT NULL,
  `fasilitas` text DEFAULT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `status` enum('aktif','nonaktif') DEFAULT 'aktif',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `paket_wedding`
--

INSERT INTO `paket_wedding` (`id`, `nama_paket`, `deskripsi`, `harga`, `fasilitas`, `foto`, `status`, `created_at`) VALUES
(1, 'Paket Silver', 'Paket wedding ekonomis untuk 100-200 tamu', 15000000.00, 'Dekorasi pelaminan,Sound system,Fotografer,Video shooting,Make up pengantin', 'paket_1769102625.png', 'aktif', '2025-12-27 06:32:43'),
(2, 'Paket Gold', 'Paket wedding menengah untuk 200-400 tamu', 30000000.00, 'Dekorasi pelaminan & backdrop,Sound system premium,Fotografer & videografer,Drone shooting,Make up & busana pengantin,Catering 400 pax,MC profesional', 'paket_1769102647.png', 'aktif', '2025-12-27 06:32:43'),
(3, 'Paket Platinum', 'Paket wedding premium untuk 400-600 tamu', 50000000.00, 'Dekorasi full venue,Sound & lighting premium,Fotografer & videografer team,Drone & cinematic video,Make up & busana pengantin lengkap,Catering 600 pax,MC & entertainment,Wedding car,Souvenir', NULL, 'aktif', '2025-12-27 06:32:43');

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `metode_pembayaran` enum('transfer','qris') NOT NULL,
  `jumlah_bayar` decimal(15,2) NOT NULL,
  `bukti_pembayaran` varchar(255) DEFAULT NULL,
  `status_pembayaran` enum('pending','verified','rejected') DEFAULT 'pending',
  `tanggal_bayar` timestamp NOT NULL DEFAULT current_timestamp(),
  `verified_at` timestamp NULL DEFAULT NULL,
  `verified_by` int(11) DEFAULT NULL,
  `keterangan` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `payments`
--

INSERT INTO `payments` (`id`, `order_id`, `metode_pembayaran`, `jumlah_bayar`, `bukti_pembayaran`, `status_pembayaran`, `tanggal_bayar`, `verified_at`, `verified_by`, `keterangan`) VALUES
(1, 2, 'transfer', 15000000.00, '6972575a7495b_1769101146.jpg', 'pending', '2026-01-22 16:59:06', NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `settings`
--

CREATE TABLE `settings` (
  `id` int(11) NOT NULL,
  `setting_key` varchar(50) NOT NULL,
  `setting_value` text DEFAULT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `settings`
--

INSERT INTO `settings` (`id`, `setting_key`, `setting_value`, `updated_at`) VALUES
(1, 'company_name', 'Perfect Wedding Organizer', '2025-12-27 06:32:43'),
(2, 'company_phone', '08978223198', '2025-12-27 06:32:43'),
(3, 'company_email', 'info@perfectwedding.com', '2025-12-27 06:32:43'),
(4, 'company_address', 'Jl. Pernikahan Bahagia No. 123, Jakarta', '2025-12-27 06:32:43'),
(5, 'qris_image', 'qris.jpg', '2025-12-27 06:32:43'),
(6, 'bank_account', 'BCA 1234567890 a.n Perfect Wedding', '2025-12-27 06:32:43'),
(7, 'wa_api_token', 'YOUR_WHATSAPP_API_TOKEN', '2025-12-27 06:32:43');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `chat_messages`
--
ALTER TABLE `chat_messages`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`);

--
-- Indexes for table `customers`
--
ALTER TABLE `customers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `no_telpon` (`no_telpon`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `gallery`
--
ALTER TABLE `gallery`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `customer_id` (`customer_id`),
  ADD KEY `paket_id` (`paket_id`);

--
-- Indexes for table `paket_wedding`
--
ALTER TABLE `paket_wedding`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `verified_by` (`verified_by`);

--
-- Indexes for table `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `setting_key` (`setting_key`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `chat_messages`
--
ALTER TABLE `chat_messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `customers`
--
ALTER TABLE `customers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `gallery`
--
ALTER TABLE `gallery`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `paket_wedding`
--
ALTER TABLE `paket_wedding`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `settings`
--
ALTER TABLE `settings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `chat_messages`
--
ALTER TABLE `chat_messages`
  ADD CONSTRAINT `chat_messages_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `orders_ibfk_2` FOREIGN KEY (`paket_id`) REFERENCES `paket_wedding` (`id`);

--
-- Constraints for table `payments`
--
ALTER TABLE `payments`
  ADD CONSTRAINT `payments_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `payments_ibfk_2` FOREIGN KEY (`verified_by`) REFERENCES `admin` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
