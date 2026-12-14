-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 14, 2026 at 04:03 AM
-- Server version: 8.0.30
-- PHP Version: 8.3.37

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_explore_karawang`
--

-- --------------------------------------------------------

--
-- Table structure for table `favorit`
--

-- BASIS DATA - DDL: mendefinisikan struktur tabel.
CREATE TABLE `favorit` (
  `id_user` int NOT NULL,
  `id_wisata` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `favorit`
--

-- BASIS DATA - DML (Create): memasukkan data awal.
INSERT INTO `favorit` (`id_user`, `id_wisata`) VALUES
(6, 21),
(1, 29);

-- --------------------------------------------------------

--
-- Table structure for table `kategori`
--

-- BASIS DATA - DDL: mendefinisikan struktur tabel.
CREATE TABLE `kategori` (
  `id_kategori` int NOT NULL,
  `nama_kategori` varchar(100) NOT NULL,
  `kode_kategori` varchar(10) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `kategori`
--

-- BASIS DATA - DML (Create): memasukkan data awal.
INSERT INTO `kategori` (`id_kategori`, `nama_kategori`, `kode_kategori`) VALUES
(6, 'Sejarah & Religi', 'K01'),
(7, 'Wisata Alam', 'K02'),
(8, 'Wisata Air & Keluarga', 'K03'),
(9, 'Belanja & Mall', 'K04'),
(10, 'Taman & Wisata Kreatif', 'K05');

-- --------------------------------------------------------

--
-- Table structure for table `kecamatan`
--

-- BASIS DATA - DDL: mendefinisikan struktur tabel.
CREATE TABLE `kecamatan` (
  `id_kecamatan` int NOT NULL,
  `kode_kecamatan` varchar(10) NOT NULL,
  `nama_kecamatan` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `kecamatan`
--

-- BASIS DATA - DML (Create): memasukkan data awal.
INSERT INTO `kecamatan` (`id_kecamatan`, `kode_kecamatan`, `nama_kecamatan`) VALUES
(1, 'KC01', 'Batujaya'),
(2, 'KC02', 'Ciampel'),
(3, 'KC03', 'Cibuaya'),
(4, 'KC04', 'Karawang Barat'),
(5, 'KC05', 'Karawang Timur'),
(6, 'KC06', 'Lemahabang'),
(7, 'KC07', 'Pakisjaya'),
(8, 'KC08', 'Pangkalan'),
(9, 'KC09', 'Rawamerta'),
(10, 'KC10', 'Rengasdengklok'),
(11, 'KC11', 'Tegalwaru'),
(12, 'KC12', 'Telukjambe Barat'),
(13, 'KC13', 'Telukjambe Timur'),
(14, 'KC14', 'Tempuran');

-- --------------------------------------------------------

--
-- Table structure for table `password_resets`
--

-- BASIS DATA - DDL: mendefinisikan struktur tabel.
CREATE TABLE `password_resets` (
  `id_reset` int NOT NULL,
  `id_user` int NOT NULL,
  `token_hash` char(64) NOT NULL,
  `expires_at` datetime NOT NULL,
  `used_at` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `password_resets`
--

-- BASIS DATA - DML (Create): memasukkan data awal.
INSERT INTO `password_resets` (`id_reset`, `id_user`, `token_hash`, `expires_at`, `used_at`, `created_at`) VALUES
(1, 1, 'f8807fc2e82f14b371eaa45cb79f3c34ec8fd618f9bf0316c32ecb07ad418bde', '2026-12-09 15:43:12', '2026-12-09 17:11:45', '2026-12-09 08:13:12'),
(2, 1, '502ef21a0e29073ad1b1b765d1833b7ae18fe5151fec277d3b7be59b02e9c1eb', '2026-12-09 15:45:15', '2026-12-09 17:11:45', '2026-12-09 08:15:15'),
(3, 1, '3fd5fda655a32ffea65e41dc9871a697dbbef534ef1d5a681ae8ea193a40645d', '2026-12-09 15:47:42', '2026-12-09 17:11:45', '2026-12-09 08:17:42'),
(4, 1, '93b824ff5d876204cef2440f9a54d1c838f0686128343a4afc85de33b4aa793b', '2026-12-09 15:48:51', '2026-12-09 17:11:45', '2026-12-09 08:18:51'),
(5, 1, '5ce86d2bab333d09ea112bdaa56ebd3930fb1632afc21739e8de44ac691cd2d3', '2026-12-09 16:15:35', '2026-12-09 17:11:45', '2026-12-09 08:45:35'),
(6, 1, '7a68d82a1949bf428acbe85329fd04c55d71152f22d9779e1b75e498f32f8693', '2026-12-09 16:17:00', '2026-12-09 17:11:45', '2026-12-09 08:47:00'),
(7, 1, '29aa97cb4bb3c3a65f91c5ac902605f76f2fe1b16e31987d8979a91de3e632f5', '2026-12-09 16:21:58', '2026-12-09 17:11:45', '2026-12-09 08:51:58'),
(8, 1, '69e49d48214f39620cde9b4ab4699a3e8a83faaf8be1506c22bc339e8443c0fb', '2026-12-09 16:26:21', '2026-12-09 17:11:45', '2026-12-09 08:56:21'),
(9, 1, '5c991042dc9521087a84335f9ce07d1206de8e376a9b4b7e09bea61dd0103711', '2026-12-09 16:30:44', '2026-12-09 17:11:45', '2026-12-09 09:00:44'),
(10, 1, '09d3f773bba31dd3bb1d5cd2931f65cf8979c70ce9ed992c49b083b3266261e5', '2026-12-09 16:31:49', '2026-12-09 17:11:45', '2026-12-09 09:01:49'),
(11, 1, 'bdfb185b1f8c586d93e9ff701ca65d5489dbaa0b081b39b93c2aeeab8c233886', '2026-12-09 16:41:39', '2026-12-09 17:11:45', '2026-12-09 09:11:39'),
(12, 1, '418591fbc27fe2a025293d33d1da6ede98b8422536dc428327b5786da62eddaf', '2026-12-09 16:46:07', '2026-12-09 17:11:45', '2026-12-09 09:16:07'),
(13, 1, '40988aff3f44cce8f932fb14e236f51067e7a8e89456e309df0b874a62137cbf', '2026-12-09 16:47:56', '2026-12-09 17:11:45', '2026-12-09 09:17:56'),
(14, 1, '1327c6cbf451bd3c8862f7cfc4544b9a693b1e3d9505bc49f28d271d5dd3800f', '2026-12-09 16:48:58', '2026-12-09 17:11:45', '2026-12-09 09:18:58'),
(15, 1, 'cab98b1a479e5e23a65d2a96121228ada225aebc3f46a8b8b380f1b75349d9cb', '2026-12-09 16:51:06', '2026-12-09 17:11:45', '2026-12-09 09:21:06'),
(16, 1, '30f767127cfd8480e344c474da290f8dd162de406f9655d71d20f55520ef7ce5', '2026-12-09 16:59:26', '2026-12-09 17:11:45', '2026-12-09 09:29:26'),
(17, 1, '2cb906c6918e58c7276dc468a78e7feffae594f0479bd27a1420c2ce9ec34196', '2026-12-09 17:01:01', '2026-12-09 17:11:45', '2026-12-09 09:31:01'),
(18, 1, 'd49615eae3116b304a5b6fd8d5f5ed02cdf2092f993fe6ab32e4bf74db3a4409', '2026-12-09 17:02:09', '2026-12-09 17:11:45', '2026-12-09 09:32:09'),
(19, 1, 'cd7c430823630950523cf4cee75940452013401ae662892fadb3d32a9f66fe2f', '2026-12-09 17:04:21', '2026-12-09 17:11:45', '2026-12-09 09:34:21'),
(20, 1, '32f438c1d73f54c6543576f9fca3d96c793eb18092eebe6e2dcba1784ac5f8a0', '2026-12-09 17:08:34', '2026-12-09 17:11:45', '2026-12-09 09:38:34'),
(21, 1, 'a6a86555fce16b5221079e0b0a10183a98e80cb020649f12c54c3d6ce0fbd15f', '2026-12-09 17:09:45', '2026-12-09 17:11:45', '2026-12-09 09:39:45'),
(22, 1, 'dca37789efef4f645d9bbe1854cd49bad1b89f6666a02668a2e5539fc5d7fe8b', '2026-12-09 17:16:19', '2026-12-09 17:11:45', '2026-12-09 09:46:19'),
(23, 1, '0a352cccc8071a854450ff52a05cf0e85f679f473e2e150e6ddeebdd84a56922', '2026-12-09 17:18:28', '2026-12-09 17:11:45', '2026-12-09 09:48:28'),
(24, 1, 'e907e555ae75a314c68bd9819a7375d35536ae4b8da4e3747d54b7e62bffeaa0', '2026-12-09 17:42:15', '2026-12-09 17:12:43', '2026-12-09 10:12:15'),
(25, 1, '4145bfa3911ba273c7968f3ee00b9283f8daf0fa09ba5039781b05b8720d1977', '2026-12-09 17:59:11', '2026-12-09 17:29:37', '2026-12-09 10:29:11');

-- --------------------------------------------------------

--
-- Table structure for table `ulasan`
--

-- BASIS DATA - DDL: mendefinisikan struktur tabel.
CREATE TABLE `ulasan` (
  `id_ulasan` int NOT NULL,
  `id_user` int NOT NULL,
  `id_wisata` int NOT NULL,
  `rating` tinyint NOT NULL,
  `komentar` text NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `ulasan`
--

-- BASIS DATA - DML (Create): memasukkan data awal.
INSERT INTO `ulasan` (`id_ulasan`, `id_user`, `id_wisata`, `rating`, `komentar`, `created_at`) VALUES
(18, 5, 12, 5, 'yyy', '2026-12-07 07:18:43'),
(19, 5, 28, 3, 'ttt', '2026-12-07 07:31:47'),
(20, 2, 4, 4, 'bb', '2026-12-07 07:49:59');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

-- BASIS DATA - DDL: mendefinisikan struktur tabel.
CREATE TABLE `users` (
  `id_user` int NOT NULL,
  `nama` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` varchar(20) NOT NULL DEFAULT 'pengguna',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `users`
--

-- BASIS DATA - DML (Create): memasukkan data awal.
INSERT INTO `users` (`id_user`, `nama`, `email`, `password`, `role`, `created_at`) VALUES
(1, 'arbie santiko', 'arbiesantiko05@gmail.com', '$2y$10$9v1y5C0q4..P/mwyzIbWRujO/PPijvC4HNX5rCbkARXtzR4aUlb9a', 'admin', '2026-11-21 07:08:18'),
(2, 'aiueo', 'aiueo@gmail.com', '$2y$10$OuV.IyLMXWqaNSvyz6NSW.rq1t9eqm6Z3yASK5FVAYMJY8JjpBYWC', 'pengguna', '2026-11-21 07:27:03'),
(3, 'bbb', 'bbb@gmail.com', '$2y$10$.SL2j7xrwnMdWWPameEBLe0e/m09nnvqbzS2Duq4EySOTZhKMY4dq', 'pengguna', '2026-11-21 08:50:22'),
(4, 'bbb', 'aaaa@gmail.com', '$2y$10$bznoetgpZ0xLWod/jfUcx.OpDQ8yzyK/GfeGUJs9IyKMGsrzH/5Mq', 'pengguna', '2026-11-26 07:04:06'),
(5, 'uye', 'abc@gmail.com', '$2y$10$f21MBjkbktCZ4lgdC.DHx.Vp/11ITxMsJh9gNKFeazLoGtsjWDnya', 'pengguna', '2026-12-07 05:41:10'),
(6, 'uss', 'qqq@gmail.com', '$2y$10$iTYADkUY8p52P.06Y8txH.lphU7ijfv1scI42cZHFmGs7W8A8154i', 'pengguna', '2026-12-07 06:55:09');

-- --------------------------------------------------------

--
-- Table structure for table `wisata`
--

-- BASIS DATA - DDL: mendefinisikan struktur tabel.
CREATE TABLE `wisata` (
  `id_wisata` int NOT NULL,
  `id_kategori` int NOT NULL,
  `nama_wisata` varchar(150) NOT NULL,
  `alamat` text NOT NULL,
  `jam_operasional` varchar(100) DEFAULT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `deskripsi` text,
  `kode_wisata` varchar(10) DEFAULT NULL,
  `id_kecamatan` int DEFAULT NULL,
  `kode_pos` varchar(10) DEFAULT NULL,
  `rating` decimal(2,1) DEFAULT NULL,
  `jumlah_ulasan` int DEFAULT NULL,
  `latitude` decimal(10,6) DEFAULT NULL,
  `longitude` decimal(10,6) DEFAULT NULL,
  `link_maps` text
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `wisata`
--

-- BASIS DATA - DML (Create): memasukkan data awal.
INSERT INTO `wisata` (`id_wisata`, `id_kategori`, `nama_wisata`, `alamat`, `jam_operasional`, `foto`, `deskripsi`, `kode_wisata`, `id_kecamatan`, `kode_pos`, `rating`, `jumlah_ulasan`, `latitude`, `longitude`, `link_maps`) VALUES
(1, 6, 'Candi Jiwa', 'Segaran, Kec. Batujaya, Karawang, Jawa Barat 41354', '08.00-17.00', 'https://lh3.googleusercontent.com/grass-cs/AABkmLfzxwJP9U1h-4NH3fsvGbiu6gX4mPoP772UY1r0zu0SJ_Q_UEh4UzKVnzrTCbRx6skACpaLzaXqBtoh5_52oukJaZcGXBkKgaqd4syKkh7ZqPgkKoACDQprp8cpYjE6GueUULXRgg=w408-h255-k-no', 'Peninggalan Kerajaan Tarumanagara berupa kompleks candi bata tertua di Jawa Barat.', 'W001', 1, '41354', '4.5', 2373, '-6.056611', '107.154958', 'https://www.google.com/maps/search/?api=1&query=Candi+Jiwa+Karawang'),
(2, 7, 'Pantai Tanjung Pakis', 'Tanjungpakis, Kec. Pakisjaya, Karawang, Jawa Barat 41355', '08.00-18.00', 'https://petualangmuda.com/wp-content/uploads/2023/07/1-600x450-1.jpg', 'Pantai di pesisir utara Karawang dengan suasana tenang dan hamparan hutan mangrove.', 'W002', 7, '41355', '4.0', 3899, '-5.970865', '107.128409', 'https://www.google.com/maps/search/?api=1&query=Pantai+Tanjung+Pakis+Karawang'),
(3, 7, 'Curug Cigentis', 'Mekarbuana, Kec. Tegalwaru, Karawang, Jawa Barat 41362', '07.00-17.00', 'https://www.tempatwisata.pro/users_media/3091/Hunting%20Foto%20di%20Curug%20Cigentis.jpg', 'Air terjun di kawasan perbukitan Tegalwaru dengan suasana sejuk dan alami.', 'W003', 11, '41362', '4.4', 4172, '-6.579524', '107.230475', 'https://www.google.com/maps/search/?api=1&query=Curug+Cigentis+Karawang'),
(4, 7, 'Pantai Sedari Karawang', 'Jl. Pulau Putri, Sedari, Kec. Cibuaya, Karawang, Jawa Barat 41356', '24.00', 'https://www.faktajabar.co.id/wp-content/uploads/2025/05/IMG-20250527-WA0093-1.jpg', 'Pantai pesisir utara Karawang yang populer untuk menikmati sunset dan kuliner seafood.', 'W004', 3, '41356', '4.1', 3352, '-5.959328', '107.309749', 'https://www.google.com/maps/search/?api=1&query=Pantai+Sedari+Karawang+Karawang'),
(5, 7, 'Curug Bandung', 'Mekarbuana, Kec. Tegalwaru, Karawang, Jawa Barat 41362', '07.00-17.00', 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSGYcr6pNTdHiEh-qnl4upyroeugH0q7_SrrinBQ2XuRSKRGCPPObQXD2U&s=10', 'Air terjun di kawasan Tegalwaru dengan jalur trekking dan pemandangan hijau.', 'W005', 11, '41362', '4.4', 696, '-6.571953', '107.238053', 'https://www.google.com/maps/search/?api=1&query=Curug+Bandung+Karawang'),
(6, 7, 'Gunung Sanggabuana', 'Perbatasan Tanjungsari, Jonggol, Mekarbuana, Kec. Tegalwaru, Karawang, Jawa Barat 41382', '24.00', 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTW9zT9cOQjqGpVQIuxgd302LFXK5hbbK0Lx25vGvt--qd73mdVh4IAEjB6&s=10', 'Pegunungan tertinggi di Karawang, tujuan pendakian dan camping dengan panorama alam.', 'W006', 11, '41382', '4.7', 287, '-6.589604', '107.222579', 'https://www.google.com/maps/search/?api=1&query=Gunung+Sanggabuana+Karawang'),
(7, 7, 'Bendungan Walahar', 'Kutapohaci, Kec. Ciampel, Karawang, Jawa Barat 41363', '24.00', 'https://sda.pu.go.id/balai/bbwscitarum/storage/posts/bendung-walahar-warisan-satu-abad-penopang-ketahanan-pangan-bangsa_2025-10-29_03-04-21.jpg', 'Bendung bersejarah di Sungai Citarum yang menjadi tempat bersantai dan melihat aliran air.', 'W007', 2, '41363', '4.2', 678, '-6.383237', '107.361340', 'https://www.google.com/maps/search/?api=1&query=Bendungan+Walahar+Karawang'),
(8, 6, 'Monumen Rawagede', 'Mekarjaya, Kec. Rawamerta, Karawang, Jawa Barat 41382', '08.00-16.00', 'https://awsimages.detik.net.id/community/media/visual/2024/10/07/monumen-rawagede_169.jpeg?w=700&q=90', 'Monumen peringatan peristiwa pembantaian Rawagede oleh tentara Belanda tahun 1947.', 'W008', 9, '41382', '4.7', 300, '-6.240194', '107.319842', 'https://www.google.com/maps/search/?api=1&query=Monumen+Rawagede+Karawang'),
(9, 6, 'Rumah Soekarno (Rumah Djiauw Kie Siong)', 'Jl. Perintis Kemerdekaan No.33, Rengasdengklok Utara, Karawang, Jawa Barat 41352', '08.00-17.00', 'https://jnewsonline.com/wp-content/uploads/2024/08/Foto-Rumah-Rengasdengklok-okkk-1024x640.jpg', 'Rumah tempat Soekarno-Hatta diamankan sebelum proklamasi kemerdekaan 1945.', 'W009', 10, '41352', '4.7', 340, '-6.156170', '107.290309', 'https://www.google.com/maps/search/?api=1&query=Rumah+Soekarno+%28Rumah+Djiauw+Kie+Siong%29+Karawang'),
(10, 6, 'Situs Cibuaya', 'Cibuaya, Kec. Cibuaya, Karawang, Jawa Barat 41356', '08.00-17.00', 'https://asset.kompas.com/crops/qWDmkmgJTvmzobhCa7RWFTPEy_E=/0x0:640x427/1200x800/data/photo/2023/03/11/640c3feca6bb0.jpg', 'Situs arkeologi peninggalan Hindu berupa candi dan arca Wisnu dari masa kuno.', 'W010', 3, '41356', '4.4', 19, '-6.049829', '107.358636', 'https://www.google.com/maps/search/?api=1&query=Situs+Cibuaya+Karawang'),
(11, 6, 'Makam Syekh Quro', 'Kampung Pulobata, Pulokelapa, Kec. Lemahabang, Karawang, Jawa Barat 41383', '00:00-23.59', 'https://sinerginkri.com/wp-content/uploads/2022/07/images-15.jpeg', 'Makam ulama penyebar Islam pertama di Karawang, tujuan wisata religi.', 'W011', 6, '41383', '4.5', 585, '-6.251158', '107.482175', 'https://www.google.com/maps/search/?api=1&query=Makam+Syekh+Quro+Karawang'),
(12, 10, 'Alun-Alun Karawang', 'Jl. K.H. Ahmad Dahlan, Karawang Kulon, Kec. Karawang Bar., Karawang, Jawa Barat 41311', '00:00-23.59', 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcT74QMdQdBrxAQzi7CZvduC3U1RZrFU1VZK7MSN7d21_N09fLBUMQjc4KGY&s=10', 'Ruang terbuka publik modern yang berada di kawasan titik nol kilometer di Karawang Kulon, Kecamatan Karawang Barat, tepat di depan Masjid Agung Syekh Quro.', 'W012', 11, '41362', '4.3', 8700, '-6.310051', '107.293169', 'https://www.google.com/maps/place/Alun-Alun+Kota+Karawang/@-6.3102589,107.2931265,17z/data=!3m1!4b1!4m6!3m5!1s0x2e6977d8e02abf37:0x50b195da1eb55221!8m2!3d-6.3102589!4d107.2931265!16s%2Fg%2F11b72shkjb?entry=ttu&g_ep=EgoyMDI2MTEyMy4wIKXMDSoASAFQAw%3D%3D'),
(13, 7, 'Pantai Pulau Putri', 'Segarjaya, Karawang, Jawa Barat', '00:00-23.59', 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcS8qrIGthpqpXsF8bSCH66G0lQbEadhaKUic6nVVDRBHGRKzE38au4J1xY&s=10', 'Pantai di pesisir Karawang dengan pemandangan laut dan dermaga nelayan.', 'W013', 14, '41385', '4.0', 35, '-6.159090', '107.496737', 'https://www.google.com/maps/search/?api=1&query=Pantai%20Pulau%20Putri%20Cikeong%20257G%2B74%2C%20Segarjaya%2C%20Karawang%2C%20West%20Java%2041354%2C%20Indonesia'),
(14, 8, 'Kolam Renang M Nuhi Lubis', 'Jl. Menati 1 No.139, Sirnabaya, Telukjambe Timur, Karawang, Jawa Barat 41361', '05.00-21.00', 'https://d2kihw5e8drjh5.cloudfront.net/eyJidWNrZXQiOiJ1dGEtaW1hZ2VzIiwia2V5IjoicGxhY2VfaW1nLy0xbTVYdHQ4UkJtSTJweVQtUFpyTUEiLCJlZGl0cyI6eyJyZXNpemUiOnsid2lkdGgiOjY0MCwiaGVpZ2h0Ijo2NDAsImZpdCI6Imluc2lkZSJ9LCJyb3RhdGUiOm51bGwsInRvRm9ybWF0IjogIndlYnAifX0=', 'Kolam renang umum untuk rekreasi keluarga.', 'W014', 13, '41361', '4.7', 186, '-6.337287', '107.302167', 'https://www.google.com/maps/search/?api=1&query=Kolam+Renang+M+Nuhi+Lubis+Karawang'),
(15, 8, 'Taruma Leisure Waterpark', 'Perum Grand Taruma Jalan Raya Tol, Sukamakmur, Telukjambe Timur, Karawang, Jawa Barat 41361', '08.00-17.30', 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSM2F1McObZ6POEk5ND1QdhASQCTYj1ZJCbI1UzSnZ_utpadLClh0rWDm1N&s=10', 'Waterpark dengan berbagai seluncuran dan kolam untuk keluarga.', 'W015', 13, '41361', '4.3', 2125, '-6.306322', '107.279655', 'https://www.google.com/maps/search/?api=1&query=Taruma+Leisure+Waterpark+Karawang'),
(16, 8, 'Kolam Renang PD Prakasa', 'M7RX+MC2, Nagasari, Kec. Karawang Barat, Karawang, Jawa Barat 41312', '08.00-17.00', 'https://lh3.googleusercontent.com/grass-cs/AABkmLeondLgvEt3ezMa3z8deKv-EYyLMgd48QgIMDcxdxAfTIsjV48-7ys_XgZJUxibh1zrwhHRnYTxXyuNspbNtIszuVX_YHDZ6-Z9uYB7xhVeOIebdBr2313f6ZdIyb3A4EnajZEAIw=w408-h306-k-no', 'Kolam renang umum untuk rekreasi keluarga di kawasan Nagasari, Karawang Barat.', 'W016', 4, '41312', '4.3', 406, '-6.308129', '107.299116', 'https://www.google.com/maps/search/?api=1&query=Kolam+Renang+PD+Prakasa+Karawang'),
(17, 8, 'Kolam Renang Antic', 'Jl. Manunggal VII No.33, Palumbonsari, Kec. Karawang Timur, Karawang, Jawa Barat 41314', '09.00-17.00', 'https://lh3.googleusercontent.com/grass-cs/AABkmLdSi_UuU5iGxk3xR1hhJJ-KBn_tu-PODytXkPMuvMJtHqGK9n70pGxVoEQk7BEm74edGPZOwpZBSiinZWlC1NnPKfaru5hHMD7GdpeqLhbnKZhfKculh_oSEH2_PeVkl8YD0OjvLg=w426-h240-k-no', 'Kolam renang dengan konsep antik atau klasik untuk rekreasi keluarga.', 'W017', 5, '41314', '3.9', 177, '-6.293679', '107.329931', 'https://www.google.com/maps/search/?api=1&query=Kolam+Renang+Antic+Karawang'),
(18, 8, 'Wonderland Adventure Waterpark', 'Jl. Akses Waterpark Galuh Mas No.1, Telukjambe Timur, Karawang, Jawa Barat 41361', '09.00-16.00', 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQYW_V22EcWlLYhC2-rPpJZlKHDtK-AWgeMiFefXJ-k0xep_TQtaENc63k&s=10', 'Taman bermain dan wahana rekreasi keluarga di kawasan Galuh Mas.', 'W018', 13, '41361', '4.3', 6345, '-6.326200', '107.291385', 'https://www.google.com/maps/search/?api=1&query=Wonderland+Adventure+Waterpark+Karawang'),
(19, 9, 'Grand Outlet Karawang', 'Jl. Trans Hexa Karawang, Wanasari, Kec. Telukjambe Barat, Karawang, Jawa Barat 41361', '10.00-22.00', 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcR9XDYcnGDUtB19DzmJSzLWg2ThgEIOmQG1YOPrTnOpr39svaIgoolx09mt&s=10', 'Pusat belanja outlet dengan berbagai merek dan tempat makan.', 'W019', 12, '41361', '4.6', 3949, '-6.356725', '107.244511', 'https://www.google.com/maps/search/?api=1&query=Grand+Outlet+Karawang+Karawang'),
(20, 9, 'Karawang Central Plaza', 'Jl. Galuh Mas Raya, Sukaharja, Telukjambe Timur, Karawang, Jawa Barat 41361', '10.00-22.00', 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQBPxA_04sJLyMq8RTOrJrNKACsBgs2n3jQ3rwDaeGRGbY3pPsFMr0SsRs', 'Pusat perbelanjaan di pusat kota Karawang dengan toko, bioskop, dan food court.', 'W020', 13, '41361', '4.5', 29833, '-6.326929', '107.292022', 'https://www.google.com/maps/search/?api=1&query=Karawang+Central+Plaza+Karawang'),
(21, 9, 'Resinda Park Mall', 'Jl. Resinda Raya No.2, Purwadana, Telukjambe Timur, Karawang, Jawa Barat 41338', '10.00-22.00', 'https://cdn-web-2.ruangguru.com/landing-pages/assets/16a87ea0-83b8-4341-a9da-28325a356ddd.png?convert=web&h=360', 'Mal di kawasan Resinda dengan pusat belanja dan hiburan keluarga.', 'W021', 13, '41338', '4.8', 4409, '-6.300871', '107.279741', 'https://www.google.com/maps/search/?api=1&query=Resinda+Park+Mall+Karawang'),
(22, 9, 'Summarecon Mall Karawang', 'Jl. Bulevar Summarecon Emerald Blk. A No.Kav.1, Kondangjaya, Kec. Karawang Timur, Karawang, Jawa Barat 41371', '10.00-22.00', 'https://www.villaggiooutlets.com/assets/new/img/villa/about-2.jpg', 'Mall modern di kawasan Summarecon dengan tenant belanja dan kuliner.', 'W022', 5, '41371', '4.7', 105, '-6.324077', '107.340834', 'https://www.google.com/maps/search/?api=1&query=Summarecon+Mall+Karawang+Karawang'),
(23, 7, 'Tebing Dindari Karawang', 'Jl. Raya Puncak Sempur, Cintalaksana, Kec. Tegalwaru, Karawang, Jawa Barat 41362', '24.00', 'https://assets.pikiran-rakyat.com/crop/0x0:0x0/750x500/photo/2021/10/02/2166868729.jpeg', 'Spot wisata puncak bukit dengan pemandangan alam dan area berkemah.', 'W023', 11, '41362', '4.6', 912, '-6.541225', '107.255787', 'https://www.google.com/maps/search/?api=1&query=Tebing+Dindari+Karawang+Karawang'),
(24, 7, 'Green Canyon Karawang', 'Medalsari, Kec. Pangkalan, Karawang, Jawa Barat 41362', '06.00-18.00', 'https://travelspromo.com/wp-content/uploads/2024/08/Papan-nama-green-canyon-karawang-Lathif-Baska.jpg', 'Wisata alam bertema ngarai atau tebing hijau untuk berfoto dan petualangan.', 'W024', 8, '41362', '4.4', 1101, '-6.542625', '107.178547', 'https://www.google.com/maps/search/?api=1&query=Green+Canyon+Karawang+Karawang'),
(25, 10, 'Hutan Kertas Karawang', 'Jl. Seberangan Citarum, Kutamekar, Kec. Ciampel, Karawang, Jawa Barat 41363', '10.00-22.00', 'https://assets-a1.kompasiana.com/items/album/2021/11/10/hutankertas-post-2019-12-20-19-42-618b733cffe7b51e00329dc2.jpg', 'Wisata hutan kreatif dengan instalasi dan spot foto bertema kertas.', 'W025', 2, '41363', '4.0', 3631, '-6.363282', '107.331961', 'https://www.google.com/maps/search/?api=1&query=Hutan+Kertas+Karawang+Karawang'),
(26, 10, 'Kampung Turis Karawang', 'Parakan Badak, Mekarbuana, Kec. Tegalwaru, Karawang, Jawa Barat 41362', '09.00-17.30', 'https://www.beritadaerah.co.id/wp-content/uploads/2022/05/Kampung-turis-1.jpg', 'Kampung wisata dengan spot foto dan suasana kreatif untuk wisatawan.', 'W026', 11, '41362', '4.3', 3672, '-6.545661', '107.235077', 'https://www.google.com/maps/search/?api=1&query=Kampung+Turis+Karawang+Karawang'),
(27, 10, 'Taman Hud-Hud', 'Ponpes Al Bagdadi, Jl. Proklamasi, Amansari, Rengasdengklok, Karawang, Jawa Barat 41352', '08.00-17.00', 'https://hotelier.id/wp-content/uploads/2023/03/Kolam-Renang-Taman-Hud-Hud-630x380.jpg', 'Taman rekreasi keluarga dengan area bermain dan spot foto.', 'W027', 10, '41352', '4.5', 959, '-6.181077', '107.293431', 'https://www.google.com/maps/search/?api=1&query=Taman+Hud-Hud+Karawang'),
(28, 10, 'The Nice Playland Karawang', 'Jl. Siliwangi No.8, Nagasari, Kec. Karawang Barat, Karawang, Jawa Barat 41314', '09.00-17.45', 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSwXUYFlszQLqzWNsMY22NRTOSij-EmfTdDImd_Xk6j0OAqXq_X3izfJN4&s=10', 'Taman bermain anak dan keluarga dengan berbagai wahana.', 'W028', 4, '41314', '4.9', 4650, '-6.291748', '107.310706', 'https://www.google.com/maps/search/?api=1&query=The+Nice+Playland+Karawang+Karawang'),
(29, 10, 'Wisata Taman Mandar', 'Jl. Adung No.Ds, Kalen Asem, Pagadungan, Kec. Tempuran, Karawang, Jawa Barat 41385', '08.00-17.00', 'https://th.bing.com/th/id/OIP.6OLxzUE11CvP9uSEKjMGFgHaEK?w=306&h=180&c=7&r=0&o=7&dpr=1.3&pid=1.7&rm=3', 'Taman wisata untuk rekreasi dan bersantai bersama keluarga.', 'W029', 14, '41385', '4.5', 186, '-6.188134', '107.461658', 'https://www.google.com/maps/search/?api=1&query=Wisata+Taman+Mandar+Karawang'),
(30, 9, 'Ramayana Ciplaz Karawang', 'Jl. Tuparev, Nagasari, Kec. Karawang Barat, Karawang, Jawa Barat 41314', '10.00-22.00', 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSYCAmt8Wk6SnrNViVbtSe2doKK9pcnosylT3lU99ewLpLk5UlxgbN-lase&s=10', 'Pusat perbelanjaan Ramayana di pusat kota Karawang.', 'W030', 4, '41314', '4.4', NULL, '-6.308723', '107.308067', 'https://www.google.com/maps/search/?api=1&query=Ramayana+Ciplaz+Karawang+Karawang');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `favorit`
--
-- BASIS DATA - DDL: mengatur struktur, indeks atau constraint tabel.
ALTER TABLE `favorit`
  ADD PRIMARY KEY (`id_user`,`id_wisata`),
  ADD KEY `fk_favorit_wisata` (`id_wisata`);

--
-- Indexes for table `kategori`
--
-- BASIS DATA - DDL: mengatur struktur, indeks atau constraint tabel.
ALTER TABLE `kategori`
  ADD PRIMARY KEY (`id_kategori`),
  ADD UNIQUE KEY `nama_kategori` (`nama_kategori`),
  ADD UNIQUE KEY `kode_kategori` (`kode_kategori`);

--
-- Indexes for table `kecamatan`
--
-- BASIS DATA - DDL: mengatur struktur, indeks atau constraint tabel.
ALTER TABLE `kecamatan`
  ADD PRIMARY KEY (`id_kecamatan`),
  ADD UNIQUE KEY `kode_kecamatan` (`kode_kecamatan`);

--
-- Indexes for table `password_resets`
--
-- BASIS DATA - DDL: mengatur struktur, indeks atau constraint tabel.
ALTER TABLE `password_resets`
  ADD PRIMARY KEY (`id_reset`),
  ADD UNIQUE KEY `token_hash` (`token_hash`),
  ADD KEY `id_user` (`id_user`);

--
-- Indexes for table `ulasan`
--
-- BASIS DATA - DDL: mengatur struktur, indeks atau constraint tabel.
ALTER TABLE `ulasan`
  ADD PRIMARY KEY (`id_ulasan`),
  ADD KEY `fk_ulasan_user` (`id_user`),
  ADD KEY `fk_ulasan_wisata` (`id_wisata`);

--
-- Indexes for table `users`
--
-- BASIS DATA - DDL: mengatur struktur, indeks atau constraint tabel.
ALTER TABLE `users`
  ADD PRIMARY KEY (`id_user`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `wisata`
--
-- BASIS DATA - DDL: mengatur struktur, indeks atau constraint tabel.
ALTER TABLE `wisata`
  ADD PRIMARY KEY (`id_wisata`),
  ADD UNIQUE KEY `kode_wisata` (`kode_wisata`),
  ADD KEY `fk_wisata_kategori` (`id_kategori`),
  ADD KEY `fk_wisata_kecamatan` (`id_kecamatan`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `kategori`
--
-- BASIS DATA - DDL: mengatur struktur, indeks atau constraint tabel.
ALTER TABLE `kategori`
  MODIFY `id_kategori` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `kecamatan`
--
-- BASIS DATA - DDL: mengatur struktur, indeks atau constraint tabel.
ALTER TABLE `kecamatan`
  MODIFY `id_kecamatan` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `password_resets`
--
-- BASIS DATA - DDL: mengatur struktur, indeks atau constraint tabel.
ALTER TABLE `password_resets`
  MODIFY `id_reset` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `ulasan`
--
-- BASIS DATA - DDL: mengatur struktur, indeks atau constraint tabel.
ALTER TABLE `ulasan`
  MODIFY `id_ulasan` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `users`
--
-- BASIS DATA - DDL: mengatur struktur, indeks atau constraint tabel.
ALTER TABLE `users`
  MODIFY `id_user` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `wisata`
--
-- BASIS DATA - DDL: mengatur struktur, indeks atau constraint tabel.
ALTER TABLE `wisata`
  MODIFY `id_wisata` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `favorit`
--
-- BASIS DATA - DDL: mengatur struktur, indeks atau constraint tabel.
ALTER TABLE `favorit`
  ADD CONSTRAINT `fk_favorit_user` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_favorit_wisata` FOREIGN KEY (`id_wisata`) REFERENCES `wisata` (`id_wisata`) ON DELETE CASCADE;

--
-- Constraints for table `password_resets`
--
-- BASIS DATA - DDL: mengatur struktur, indeks atau constraint tabel.
ALTER TABLE `password_resets`
  ADD CONSTRAINT `password_resets_ibfk_1` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `ulasan`
--
-- BASIS DATA - DDL: mengatur struktur, indeks atau constraint tabel.
ALTER TABLE `ulasan`
  ADD CONSTRAINT `fk_ulasan_user` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_ulasan_wisata` FOREIGN KEY (`id_wisata`) REFERENCES `wisata` (`id_wisata`) ON DELETE CASCADE;

--
-- Constraints for table `wisata`
--
-- BASIS DATA - DDL: mengatur struktur, indeks atau constraint tabel.
ALTER TABLE `wisata`
  ADD CONSTRAINT `fk_wisata_kategori` FOREIGN KEY (`id_kategori`) REFERENCES `kategori` (`id_kategori`) ON DELETE RESTRICT ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_wisata_kecamatan` FOREIGN KEY (`id_kecamatan`) REFERENCES `kecamatan` (`id_kecamatan`) ON DELETE RESTRICT ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
