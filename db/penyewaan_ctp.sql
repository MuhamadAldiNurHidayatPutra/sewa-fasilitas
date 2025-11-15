-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 20 Okt 2025 pada 17.28
-- Versi server: 10.4.28-MariaDB
-- Versi PHP: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `penyewaan_ctp`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `assets`
--

CREATE TABLE `assets` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `kode_barang` varchar(50) DEFAULT NULL,
  `nama` varchar(255) NOT NULL,
  `merk` varchar(50) DEFAULT NULL,
  `deskripsi` text DEFAULT NULL,
  `jumlah` text DEFAULT NULL,
  `stok` int(11) DEFAULT NULL,
  `tahun_pembelian` text DEFAULT NULL,
  `harga` int(11) DEFAULT NULL,
  `kategori` varchar(50) DEFAULT NULL,
  `lokasi` varchar(255) NOT NULL,
  `kondisi` enum('baik','rusak ringan','sebagian rusak','rusak berat','sebagian baik') NOT NULL DEFAULT 'baik',
  `status` enum('tersedia','tidak tersedia','dipinjam','dikembalikan','nonaktif') NOT NULL DEFAULT 'tersedia',
  `foto` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `assets`
--

INSERT INTO `assets` (`id`, `kode_barang`, `nama`, `merk`, `deskripsi`, `jumlah`, `stok`, `tahun_pembelian`, `harga`, `kategori`, `lokasi`, `kondisi`, `status`, `foto`, `created_at`, `updated_at`) VALUES
(903, NULL, 'Printer Epson L1110', NULL, NULL, '2', 2, NULL, 0, 'Elektronik / Komputer', 'SEKRE', 'baik', 'tersedia', NULL, '2025-10-08 08:14:55', '2025-10-08 10:13:32'),
(904, '1.3.2.10.02.03.003.', 'Printer Epson L3110', NULL, NULL, '1', 1, '2018', 2700000, 'Elektronik / Komputer', 'SEKRE', 'baik', 'tersedia', NULL, '2025-10-08 08:14:55', '2025-10-08 08:14:55'),
(905, NULL, 'Printer L565', NULL, NULL, '2', 2, NULL, 0, 'Elektronik / Komputer', 'SEKRE', 'baik', 'tersedia', NULL, '2025-10-08 08:14:55', '2025-10-08 08:14:55'),
(906, '1.3.2.10.02.02.017.', 'Printer L310', NULL, NULL, '2', 2, '2018', 2092000, 'Elektronik / Komputer', 'SEKRE', 'baik', 'tersedia', NULL, '2025-10-08 08:14:55', '2025-10-08 08:14:55'),
(907, NULL, 'Scanner brother ADS20010 E', NULL, NULL, '1', 1, NULL, 0, 'Elektronik / Komputer', 'SEKRE', 'baik', 'tersedia', NULL, '2025-10-08 08:14:55', '2025-10-08 08:14:55'),
(908, NULL, 'Scaner Brother Ads-1200', NULL, NULL, '1', 1, NULL, 0, 'Elektronik / Komputer', 'SEKRE', 'baik', 'tersedia', NULL, '2025-10-08 08:14:55', '2025-10-08 08:14:55'),
(909, '1.3.2.05.01.05.010.', 'Alat penghancur kertas kertas securemaxi 34 ccm', NULL, NULL, '1', 1, '2018', 4345000, 'Elektronik / Peralatan Kantor', 'SEKRE', 'baik', 'tersedia', NULL, '2025-10-08 08:14:55', '2025-10-08 08:14:55'),
(910, NULL, 'Telepon panasonic KX-FP701', NULL, NULL, '1', 1, NULL, 0, 'Elektronik / Komunikasi', 'SEKRE', 'baik', 'tersedia', NULL, '2025-10-08 08:14:55', '2025-10-08 08:14:55'),
(911, NULL, 'Monitor Advan (monitor-keyboard-mouse-mouse)', NULL, NULL, '4', 4, NULL, 0, 'Elektronik / Monitor Komputer', 'SEKRE', 'baik', 'tersedia', NULL, '2025-10-08 08:14:55', '2025-10-08 08:14:55'),
(912, NULL, 'Monitor Asus', NULL, NULL, '3', 3, NULL, 0, 'Elektronik / Monitor Komputer', 'SEKRE', 'baik', 'tersedia', NULL, '2025-10-08 08:14:55', '2025-10-08 08:14:55'),
(913, NULL, 'Monitor Axio', NULL, NULL, '1', 1, NULL, 0, 'Elektronik / Monitor Komputer', 'SEKRE', 'baik', 'tersedia', NULL, '2025-10-08 08:14:55', '2025-10-08 08:14:55'),
(914, '1.3.2.05.02.06.038.', 'Dispenser polytron', NULL, NULL, '1', 1, '2018', 2800000, 'Elektronik', 'SEKRE', 'baik', 'tersedia', NULL, '2025-10-08 08:14:55', '2025-10-08 08:14:55'),
(915, '1.3.2.05.02.04.015.', 'AC + Remote Panasonic', NULL, NULL, '1', 1, '2018', 6644250, 'Elektronik / Pendingin Ruangan', 'SEKRE', 'baik', 'tersedia', NULL, '2025-10-08 08:14:55', '2025-10-08 08:14:55'),
(916, NULL, 'Set Pc Dan Monitor ', NULL, NULL, '1', 1, NULL, 0, 'Elektronik / komputer', 'SEKRE', 'baik', 'tersedia', NULL, '2025-10-08 08:14:55', '2025-10-08 08:14:55'),
(917, '1.3.2.10.01.02.010.', 'UPS Computer', NULL, NULL, '1', 1, '2018', 1349925, 'Elektronik / komputer', 'SEKRE', 'baik', 'tersedia', NULL, '2025-10-08 08:14:55', '2025-10-08 08:14:55'),
(918, NULL, 'Lemari putih 3 slot ', NULL, NULL, '4', 4, NULL, 0, 'Furniture', 'SEKRE', 'baik', 'tersedia', NULL, '2025-10-08 08:14:55', '2025-10-08 08:14:55'),
(919, NULL, 'Kipas  Angin LunaLife', NULL, NULL, '1', 1, NULL, 0, 'Elektronik / Pendingin Ruangan', 'SEKRE', 'baik', 'tersedia', NULL, '2025-10-08 08:14:55', '2025-10-08 08:14:55'),
(920, '1.3.2.05.01.04.002.', 'Lemari coklat 3 slot venus pro', NULL, NULL, '1', 1, '2018', 4000000, 'Furniture', 'SEKRE', 'baik', 'tersedia', NULL, '2025-10-08 08:14:55', '2025-10-08 08:14:55'),
(921, NULL, 'Rak Berkas Hitam 3 Susun Chitose', NULL, NULL, '2', 2, NULL, 0, 'Furniture', 'SEKRE', 'baik', 'tersedia', NULL, '2025-10-08 08:14:55', '2025-10-08 08:14:55'),
(922, NULL, 'Kursi hitam roda', NULL, NULL, '7', 7, NULL, 0, 'Furniture', 'SEKRE', 'baik', 'tersedia', NULL, '2025-10-08 08:14:55', '2025-10-08 08:14:55'),
(923, NULL, 'Meja Kerja CS', NULL, NULL, '1', 1, NULL, 0, 'Furniture', 'AREA DEPAN LOBBY', 'baik', 'tersedia', NULL, '2025-10-08 08:14:56', '2025-10-08 08:14:56'),
(924, NULL, 'Kursi Stramm Roda', NULL, NULL, '2', 2, NULL, 0, 'Furniture', 'AREA DEPAN LOBBY', 'baik', 'tersedia', NULL, '2025-10-08 08:14:56', '2025-10-08 08:14:56'),
(925, '1.3.2.10.01.02.001.', 'PC Asus', NULL, NULL, '1', 1, '2018', 19998875, 'Elektronik / komputer', 'AREA DEPAN LOBBY', 'baik', 'tersedia', NULL, '2025-10-08 08:14:56', '2025-10-08 08:14:56'),
(926, NULL, 'Keyboard Axioo', NULL, NULL, '1', 1, NULL, 0, 'Elektronik / komputer', 'AREA DEPAN LOBBY', 'baik', 'tersedia', NULL, '2025-10-08 08:14:56', '2025-10-08 08:14:56'),
(927, NULL, 'Mouse Dell', NULL, NULL, '1', 1, NULL, 0, 'Elektronik / komputer', 'AREA DEPAN LOBBY', 'baik', 'tersedia', NULL, '2025-10-08 08:14:56', '2025-10-08 08:14:56'),
(928, '1.3.2.05.02.01.003.', 'Kursi Hitam Chitose', NULL, NULL, '5', 5, '2018', 400000, 'Furniture', 'AREA DEPAN LOBBY', 'baik', 'tersedia', NULL, '2025-10-08 08:14:56', '2025-10-08 08:14:56'),
(929, '1.3.2.05.01.05.012.', 'Mesin Absensi Face Thermal Hikvision', NULL, NULL, '1', 1, '2018', 4000000, 'Elektronik', 'AREA DEPAN LOBBY', 'baik', 'tersedia', NULL, '2025-10-08 08:14:56', '2025-10-08 08:14:56'),
(930, NULL, 'Mesin Absensi Finger Print', NULL, NULL, '1', 1, NULL, 0, 'Elektronik', 'AREA DEPAN LOBBY', 'baik', 'tersedia', NULL, '2025-10-08 08:14:56', '2025-10-08 08:14:56'),
(931, NULL, 'Meja Kaca Bulat', NULL, NULL, '1', 1, NULL, 0, 'Furniture', 'AREA DEPAN LOBBY', 'baik', 'tersedia', NULL, '2025-10-08 08:14:56', '2025-10-08 08:14:56'),
(932, '1.3.2.05.02.07.001.', 'Apar ', NULL, '2 masih ada isinya , 1 kosong', '3', 3, '2018', 262000, 'Keselamatan & Keamanan', 'AREA DEPAN LOBBY', 'baik', 'tersedia', NULL, '2025-10-08 08:14:56', '2025-10-08 08:14:56'),
(933, '1.3.2.05.02.01.048.', 'Sofa Hitam 1 Set ( Kursi 3 + 1 Meja)', NULL, NULL, '1', 1, '2018', 7000000, 'Furniture', 'AREA DEPAN LOBBY', 'baik', 'tersedia', NULL, '2025-10-08 08:14:56', '2025-10-08 08:14:56'),
(934, '1.3.2.05.02.06.002.', 'Tv Sony KDL-43W660F + Remot', NULL, NULL, '1', 1, '2018', 10750000, 'Elektronik / TV', 'AREA DEPAN LOBBY', 'baik', 'tersedia', NULL, '2025-10-08 08:14:56', '2025-10-08 08:14:56'),
(935, NULL, 'Tong Sampah Sedang warna Abu', NULL, NULL, '1', 1, NULL, 0, 'Peralatan Kebersihan', 'AREA DEPAN LOBBY', 'baik', 'tersedia', NULL, '2025-10-08 08:14:56', '2025-10-08 08:14:56'),
(936, NULL, 'Stopkontak Luar 3 Lubang', NULL, NULL, '1', 1, NULL, 0, 'Peralatan Listrik', 'AREA DEPAN LOBBY', 'baik', 'tersedia', NULL, '2025-10-08 08:14:56', '2025-10-08 08:14:56'),
(937, NULL, 'Kabel HDMI', NULL, NULL, '1', 1, NULL, 0, 'Perlengkapan Pendukung / Perkabelan', 'AREA DEPAN LOBBY', 'baik', 'tersedia', NULL, '2025-10-08 08:14:56', '2025-10-08 08:14:56'),
(938, NULL, 'Banner', NULL, NULL, '1', 1, NULL, 0, 'Alat Promosi', 'AREA DEPAN LOBBY', 'baik', 'tersedia', NULL, '2025-10-08 08:14:56', '2025-10-08 08:14:56'),
(939, '1.3.2.05.02.01.048.', 'Sofa Hitam 4 + 2 Meja ( 1 Set)', NULL, '1 Set', '1', 1, '2018', 7800000, 'Furniture', 'AREA DALAM LOBBY', 'baik', 'tersedia', NULL, '2025-10-08 08:14:58', '2025-10-08 08:14:58'),
(940, '1.3.2.05.02.07.001.', 'Apar ', NULL, NULL, '2', 2, '2018', 262000, 'Keselamatan & Keamanan', 'AREA DALAM LOBBY', 'baik', 'tersedia', NULL, '2025-10-08 08:14:58', '2025-10-08 08:14:58'),
(941, NULL, 'Rak Besi Sampah', NULL, NULL, '2', 2, NULL, 0, 'Peralatan Kebersihan', 'AREA DALAM LOBBY', 'baik', 'tersedia', NULL, '2025-10-08 08:14:58', '2025-10-08 08:14:58'),
(942, NULL, 'Lemari Panjang Putih BPPT', NULL, NULL, '1', 1, NULL, 0, 'Furniture', 'AREA DALAM LOBBY', 'baik', 'tersedia', NULL, '2025-10-08 08:14:58', '2025-10-08 08:14:58'),
(943, NULL, 'Laci Inola', NULL, NULL, '1', 1, NULL, 0, 'Furniture', 'AREA DALAM LOBBY', 'baik', 'tersedia', NULL, '2025-10-08 08:14:58', '2025-10-08 08:14:58'),
(944, NULL, 'Rak 4 Susun ', NULL, NULL, '1', 1, NULL, 0, 'Furniture', 'AREA DALAM LOBBY', 'baik', 'tersedia', NULL, '2025-10-08 08:14:58', '2025-10-08 08:14:58'),
(945, NULL, 'Lemari Kaca', NULL, NULL, '1', 1, NULL, 0, 'Furniture', 'AREA DALAM LOBBY', 'baik', 'tersedia', NULL, '2025-10-08 08:14:58', '2025-10-08 08:14:58'),
(946, NULL, 'Meja Rapat', NULL, NULL, '1', 1, NULL, 0, 'Furniture', 'AREA DALAM LOBBY', 'baik', 'tersedia', NULL, '2025-10-08 08:14:58', '2025-10-08 08:14:58'),
(947, NULL, 'Kursi Chitose Hitam', NULL, NULL, '6', 6, NULL, 0, 'Furniture', 'AREA DALAM LOBBY', 'baik', 'tersedia', NULL, '2025-10-08 08:14:58', '2025-10-08 08:14:58'),
(948, NULL, 'Sofa Lipat Hitam ', NULL, NULL, '2', 2, NULL, 0, 'Furniture', 'AREA DALAM LOBBY', 'baik', 'tersedia', NULL, '2025-10-08 08:14:58', '2025-10-08 08:14:58'),
(949, NULL, 'Whiteboard', NULL, NULL, '1', 1, NULL, 0, 'Peralatan Presentasi / Pendidikan', 'RUANG KELAS 1 ', 'baik', 'tersedia', NULL, '2025-10-08 08:14:59', '2025-10-08 08:14:59'),
(950, NULL, 'Speaker Behriger', NULL, NULL, '1', 1, NULL, 0, 'Elektronik /Audio', 'RUANG KELAS 1 ', 'baik', 'tersedia', NULL, '2025-10-08 08:14:59', '2025-10-08 08:14:59'),
(951, NULL, 'Mic Receiver JK Coustic', NULL, NULL, '1', 1, NULL, 0, 'Elektronik / Audio Visual', 'RUANG KELAS 1 ', 'baik', 'tersedia', NULL, '2025-10-08 08:14:59', '2025-10-08 08:14:59'),
(952, NULL, 'Microphone', NULL, NULL, '2', 2, NULL, 0, 'Elektronik / Audio Visual', 'RUANG KELAS 1 ', 'baik', 'tersedia', NULL, '2025-10-08 08:14:59', '2025-10-08 08:14:59'),
(953, NULL, 'Remote LG', NULL, NULL, '1', 1, NULL, 0, 'Elektronik / Perlengkapan TV', 'RUANG KELAS 1 ', 'baik', 'tersedia', NULL, '2025-10-08 08:14:59', '2025-10-08 08:14:59'),
(954, NULL, 'Kursi Merah', NULL, NULL, '2', 2, NULL, 0, 'Furniture', 'RUANG KELAS 1 ', 'baik', 'tersedia', NULL, '2025-10-08 08:14:59', '2025-10-08 08:14:59'),
(955, NULL, 'Kursi Chitose Hitam ', NULL, NULL, '43', 43, NULL, 0, 'Furniture', 'RUANG KELAS 1 ', 'baik', 'tersedia', NULL, '2025-10-08 08:14:59', '2025-10-08 08:14:59'),
(956, NULL, 'Layar Infocus', NULL, NULL, '1', 1, NULL, 0, 'Elektronik / Presentasi / Audio Visual', 'RUANG KELAS 1 ', 'baik', 'tersedia', NULL, '2025-10-08 08:14:59', '2025-10-08 08:14:59'),
(957, NULL, 'AC Daikin', NULL, NULL, '1', 1, NULL, 0, 'Elektronik / Pendingin Ruangan', 'RUANG KELAS 1 ', 'baik', 'tersedia', NULL, '2025-10-08 08:14:59', '2025-10-08 08:14:59'),
(958, NULL, 'LED Smart TV LG', NULL, NULL, '1', 1, NULL, 0, 'Elektronik / Audio Visual', 'RUANG KELAS 1 ', 'baik', 'tersedia', NULL, '2025-10-08 08:14:59', '2025-10-08 08:14:59'),
(959, NULL, 'Stopkontak Luar Datar 4 Lubang', NULL, NULL, '1', 1, NULL, 0, 'Peralatan Listrik / Instalasi', 'RUANG KELAS 1 ', 'baik', 'tersedia', NULL, '2025-10-08 08:14:59', '2025-10-08 08:14:59'),
(960, NULL, 'Kursi Kerja Stramm', NULL, NULL, '2', 2, NULL, 0, 'Furniture', 'RUANG KELAS 1 ', 'baik', 'tersedia', NULL, '2025-10-08 08:14:59', '2025-10-08 08:14:59'),
(961, NULL, 'Bracket TV', NULL, NULL, '1', 1, NULL, 0, 'Perlengkapan Pendukung / Aksesoris Elektronik', 'RUANG KELAS 1 ', 'baik', 'tersedia', NULL, '2025-10-08 08:14:59', '2025-10-08 08:14:59'),
(962, NULL, 'Kabel HDMI', NULL, NULL, '1', 1, NULL, 0, 'Perlengkapan Pendukung / Perkabelan', 'RUANG KELAS 1 ', 'baik', 'tersedia', NULL, '2025-10-08 08:14:59', '2025-10-08 08:14:59'),
(963, NULL, 'Kursi Kuning', NULL, NULL, '1', 1, NULL, 0, 'Furniture', 'RUANG KELAS 1 ', 'baik', 'tersedia', NULL, '2025-10-08 08:14:59', '2025-10-08 08:14:59'),
(964, NULL, 'Stand Speaker Merk Audiense', NULL, NULL, '1', 1, NULL, 0, 'Perlengkapan Pendukung / Audio Visual', 'RUANG KELAS 1 ', 'baik', 'tersedia', NULL, '2025-10-08 08:14:59', '2025-10-08 08:14:59'),
(965, NULL, 'Meja Kaca Bulat', NULL, NULL, NULL, 0, NULL, 0, 'Furniture', 'RUANG KELAS 1 ', 'baik', 'tidak tersedia', NULL, '2025-10-08 08:14:59', '2025-10-08 08:14:59'),
(966, NULL, 'LED Smart TV LG', NULL, NULL, '1', 1, NULL, 0, 'Elektronik / Audio Visual', 'RUANG KELAS 2', 'baik', 'tersedia', NULL, '2025-10-08 08:15:00', '2025-10-08 08:15:00'),
(967, NULL, 'Remote LG', NULL, NULL, '1', 1, NULL, 0, 'Elektronik / Perlengkapan TV', 'RUANG KELAS 2', 'baik', 'tersedia', NULL, '2025-10-08 08:15:00', '2025-10-08 08:15:00'),
(968, NULL, 'Microhone 802 MA', NULL, NULL, '1', 1, NULL, 0, 'Elektronik / Audio Visual', 'RUANG KELAS 2', 'baik', 'tersedia', NULL, '2025-10-08 08:15:00', '2025-10-08 08:15:00'),
(969, NULL, 'Stopkontak 3 Lubang', NULL, NULL, '1', 1, NULL, 0, 'Peralatan Listrik / Instalasi', 'RUANG KELAS 2', 'baik', 'tersedia', NULL, '2025-10-08 08:15:00', '2025-10-08 08:15:00'),
(970, NULL, 'Kabel HDMI', NULL, NULL, '1', 1, NULL, 0, 'Perlengkapan Pendukung / Perkabelan', 'RUANG KELAS 2', 'baik', 'tersedia', NULL, '2025-10-08 08:15:00', '2025-10-08 08:15:00'),
(971, NULL, 'Braket TV', NULL, NULL, '1', 1, NULL, 0, 'Perlengkapan Pendukung / Aksesoris Elektronik', 'RUANG KELAS 2', 'baik', 'tersedia', NULL, '2025-10-08 08:15:00', '2025-10-08 08:15:00'),
(972, NULL, 'Meja Venus Pro', NULL, NULL, '1', 1, NULL, 0, 'Furniture', 'RUANG KELAS 2', 'baik', 'tersedia', NULL, '2025-10-08 08:15:00', '2025-10-08 08:15:00'),
(973, NULL, 'Kursi Kerja Stram', NULL, NULL, '1', 1, NULL, 0, 'Furniture', 'RUANG KELAS 2', 'baik', 'tersedia', NULL, '2025-10-08 08:15:00', '2025-10-08 08:15:00'),
(974, NULL, 'Kursi Kerja Vios', NULL, NULL, '2', 2, NULL, 0, 'Furniture', 'RUANG KELAS 2', 'baik', 'tersedia', NULL, '2025-10-08 08:15:00', '2025-10-08 08:15:00'),
(975, NULL, 'Kursi Kuning', NULL, NULL, '1', 1, NULL, 0, 'Furniture', 'RUANG KELAS 2', 'baik', 'tersedia', NULL, '2025-10-08 08:15:00', '2025-10-08 08:15:00'),
(976, NULL, 'Meja Chitose ', NULL, NULL, '10', 10, NULL, 0, 'Furniture', 'RUANG KELAS 2', 'baik', 'tersedia', NULL, '2025-10-08 08:15:00', '2025-10-08 08:15:00'),
(977, NULL, 'AC Daikin', NULL, NULL, '1', 1, NULL, 0, 'Elektronik / Pendingin Ruangan', 'RUANG KELAS 2', 'baik', 'tersedia', NULL, '2025-10-08 08:15:00', '2025-10-08 08:15:00'),
(978, NULL, 'Panaboard Panasonic', NULL, NULL, '1', 1, NULL, 0, 'Peralatan Presentasi / Audio Visual', 'MULTIMEDIA 1', 'baik', 'tersedia', NULL, '2025-10-08 08:15:01', '2025-10-08 08:15:01'),
(979, NULL, 'AC Daikin 2 PK', NULL, NULL, '1', 1, NULL, 0, 'Elektronik / Pendingin Ruangan', 'MULTIMEDIA 1', 'baik', 'tersedia', NULL, '2025-10-08 08:15:01', '2025-10-08 08:15:01'),
(980, NULL, 'CPU HP', NULL, NULL, '12', 12, NULL, 0, 'Elektronik / Komputer', 'MULTIMEDIA 1', 'baik', 'tersedia', NULL, '2025-10-08 08:15:01', '2025-10-08 08:15:01'),
(981, NULL, 'LED TV Samsung 32\"', NULL, NULL, '9', 9, NULL, 0, 'Elektronik / Audio Visual', 'MULTIMEDIA 1', 'baik', 'tersedia', NULL, '2025-10-08 08:15:01', '2025-10-08 08:15:01'),
(982, NULL, 'Keyboard HP', NULL, NULL, '8', 8, NULL, 0, 'Elektronik / Komputer', 'MULTIMEDIA 1', 'baik', 'tersedia', NULL, '2025-10-08 08:15:01', '2025-10-08 08:15:01'),
(983, NULL, 'Mouse HP', NULL, NULL, '12', 12, NULL, 0, 'Elektronik / Komputer', 'MULTIMEDIA 1', 'baik', 'tersedia', NULL, '2025-10-08 08:15:01', '2025-10-08 08:15:01'),
(984, NULL, 'Mouse Acer', NULL, NULL, NULL, 0, NULL, 0, 'Elektronik / Komputer', 'MULTIMEDIA 1', 'baik', 'tidak tersedia', NULL, '2025-10-08 08:15:01', '2025-10-08 08:15:01'),
(985, NULL, 'Mouse Logitech', NULL, NULL, NULL, 0, NULL, 0, 'Elektronik / Komputer', 'MULTIMEDIA 1', 'baik', 'tidak tersedia', NULL, '2025-10-08 08:15:01', '2025-10-08 08:15:01'),
(986, NULL, 'Switch Hub', NULL, NULL, NULL, 0, NULL, 0, 'Elektronik / Jaringan', 'MULTIMEDIA 1', 'baik', 'tidak tersedia', NULL, '2025-10-08 08:15:01', '2025-10-08 08:15:01'),
(987, NULL, 'LED TV LG 65\"', NULL, NULL, NULL, 0, NULL, 0, 'Elektronik / Audio Visual', 'MULTIMEDIA 1', 'baik', 'tidak tersedia', NULL, '2025-10-08 08:15:01', '2025-10-08 08:15:01'),
(988, NULL, 'Speaker Behringer', NULL, NULL, NULL, 0, NULL, 0, 'Elektronik / Audio Visual', 'MULTIMEDIA 1', 'baik', 'tidak tersedia', NULL, '2025-10-08 08:15:01', '2025-10-08 08:15:01'),
(989, NULL, 'Meja Komputer Partisi', NULL, NULL, '7', 7, NULL, 0, 'Furniture', 'MULTIMEDIA 1', 'baik', 'tersedia', NULL, '2025-10-08 08:15:01', '2025-10-08 08:15:01'),
(990, NULL, 'Kursi Chitose', NULL, NULL, NULL, 0, NULL, 0, 'Furniture', 'MULTIMEDIA 1', 'baik', 'tidak tersedia', NULL, '2025-10-08 08:15:01', '2025-10-08 08:15:01'),
(991, NULL, 'Rak 3 Susun', NULL, NULL, NULL, 0, NULL, 0, 'Furniture', 'MULTIMEDIA 1', 'baik', 'tidak tersedia', NULL, '2025-10-08 08:15:01', '2025-10-08 08:15:01'),
(992, NULL, 'Stabilizer Powerlite 20.000', NULL, NULL, NULL, 0, NULL, 0, 'Elektronik / Perlengkapan Listrik', 'MULTIMEDIA 1', 'baik', 'tidak tersedia', NULL, '2025-10-08 08:15:01', '2025-10-08 08:15:01'),
(993, NULL, 'Analog mixing', NULL, NULL, NULL, 0, NULL, 0, 'Elektronik / Audio Visual', 'MULTIMEDIA 1', 'baik', 'tidak tersedia', NULL, '2025-10-08 08:15:01', '2025-10-08 08:15:01'),
(994, NULL, 'MIC Wireless', NULL, NULL, NULL, 0, NULL, 0, 'Elektronik / Audio Visual', 'MULTIMEDIA 1', 'baik', 'tidak tersedia', NULL, '2025-10-08 08:15:01', '2025-10-08 08:15:01'),
(995, NULL, 'Reciever MIC Wireless', NULL, NULL, NULL, 0, NULL, 0, 'Elektronik / Audio Visual', 'MULTIMEDIA 1', 'baik', 'tidak tersedia', NULL, '2025-10-08 08:15:01', '2025-10-08 08:15:01'),
(996, NULL, 'Stand Speaker', NULL, NULL, NULL, 0, NULL, 0, 'Perlengkapan Pendukung / Audio Visual', 'MULTIMEDIA 1', 'baik', 'tidak tersedia', NULL, '2025-10-08 08:15:01', '2025-10-08 08:15:01'),
(997, NULL, 'Subwoofer', NULL, NULL, NULL, 0, NULL, 0, 'Elektronik / Audio Visual', 'MULTIMEDIA 1', 'baik', 'tidak tersedia', NULL, '2025-10-08 08:15:01', '2025-10-08 08:15:01'),
(998, NULL, 'Keyboard Logitech', NULL, NULL, NULL, 0, NULL, 0, 'Elektronik / Komputer', 'MULTIMEDIA 1', 'baik', 'tidak tersedia', NULL, '2025-10-08 08:15:01', '2025-10-08 08:15:01'),
(999, NULL, 'Keyboard Dell', NULL, NULL, NULL, 0, NULL, 0, 'Elektronik / Komputer', 'MULTIMEDIA 1', 'baik', 'tidak tersedia', NULL, '2025-10-08 08:15:01', '2025-10-08 08:15:01'),
(1000, NULL, 'Keyboard Asus', NULL, NULL, NULL, 0, NULL, 0, 'Elektronik / Komputer', 'MULTIMEDIA 1', 'baik', 'tidak tersedia', NULL, '2025-10-08 08:15:01', '2025-10-08 08:15:01'),
(1001, NULL, 'Alas CPU ', NULL, NULL, NULL, 0, NULL, 0, 'Elektronik / Komputer', 'MULTIMEDIA 1', 'baik', 'tidak tersedia', NULL, '2025-10-08 08:15:01', '2025-10-08 08:15:01'),
(1002, NULL, 'Jam Dinding', NULL, NULL, NULL, 0, NULL, 0, 'Peralatan Kantor / Umum', 'MULTIMEDIA 1', 'baik', 'tidak tersedia', NULL, '2025-10-08 08:15:01', '2025-10-08 08:15:01'),
(1003, NULL, 'LED TV Samsung 32\" Seri UA32FH400312', NULL, NULL, '12', 12, NULL, 0, 'Elektronik / Audio Visual', 'MULTIMEDIA II', 'baik', 'tersedia', NULL, '2025-10-08 08:15:02', '2025-10-08 08:15:02'),
(1004, NULL, 'LED TV LG 65\" Seri 65UJ632T', NULL, NULL, '1', 1, NULL, 0, 'Elektronik / Audio Visual', 'MULTIMEDIA II', 'baik', 'tersedia', NULL, '2025-10-08 08:15:02', '2025-10-08 08:15:02'),
(1005, NULL, 'Keyboard HP K4-1156', NULL, NULL, '11', 11, NULL, 0, 'Elektronik / Komputer', 'MULTIMEDIA II', 'baik', 'tersedia', NULL, '2025-10-08 08:15:02', '2025-10-08 08:15:02'),
(1006, NULL, 'Mouse HP ', NULL, NULL, '9', 9, NULL, 0, 'Elektronik / Komputer', 'MULTIMEDIA II', 'baik', 'tersedia', NULL, '2025-10-08 08:15:02', '2025-10-08 08:15:02'),
(1007, NULL, 'Mouse Logitech', NULL, NULL, '2', 2, NULL, 0, 'Elektronik / Komputer', 'MULTIMEDIA II', 'baik', 'tersedia', NULL, '2025-10-08 08:15:02', '2025-10-08 08:15:02'),
(1008, NULL, 'Mouse Asus', NULL, NULL, '1', 1, NULL, 0, 'Elektronik / Komputer', 'MULTIMEDIA II', 'baik', 'tersedia', NULL, '2025-10-08 08:15:02', '2025-10-08 08:15:02'),
(1009, NULL, 'CPU HP Z440', NULL, NULL, '12', 12, NULL, 0, 'Elektronik / Komputer', 'MULTIMEDIA II', 'baik', 'tersedia', NULL, '2025-10-08 08:15:02', '2025-10-08 08:15:02'),
(1010, NULL, 'CPU HP Z620', NULL, NULL, '1', 1, NULL, 0, 'Elektronik / Komputer', 'MULTIMEDIA II', 'baik', 'tersedia', NULL, '2025-10-08 08:15:02', '2025-10-08 08:15:02'),
(1011, NULL, 'Meja Komputer', NULL, NULL, '7', 7, NULL, 0, 'Furniture', 'MULTIMEDIA II', 'baik', 'tersedia', NULL, '2025-10-08 08:15:02', '2025-10-08 08:15:02'),
(1012, NULL, 'Kursi Chitose', NULL, NULL, '12', 12, NULL, 0, 'Furniture', 'MULTIMEDIA II', 'baik', 'tersedia', NULL, '2025-10-08 08:15:02', '2025-10-08 08:15:02'),
(1013, NULL, 'Kursi Kerja Chitose', NULL, NULL, '1', 1, NULL, 0, 'Furniture', 'MULTIMEDIA II', 'baik', 'tersedia', NULL, '2025-10-08 08:15:02', '2025-10-08 08:15:02'),
(1014, NULL, 'AC Daikin 2 PK', NULL, NULL, '1', 1, NULL, 0, 'Elektronik / Pendingin Ruangan', 'MULTIMEDIA II', 'baik', 'tersedia', NULL, '2025-10-08 08:15:02', '2025-10-08 08:15:02'),
(1015, NULL, 'Standing Bracket', NULL, NULL, '1', 1, NULL, 0, 'Perlengkapan Pendukung / Audio Visual', 'MULTIMEDIA II', 'baik', 'tersedia', NULL, '2025-10-08 08:15:02', '2025-10-08 08:15:02'),
(1016, NULL, 'Meja Bundar', NULL, NULL, NULL, 0, NULL, 0, 'Furniture', 'MULTIMEDIA II', 'baik', 'tidak tersedia', NULL, '2025-10-08 08:15:02', '2025-10-08 08:15:02'),
(1017, NULL, 'Tong Sampah', NULL, NULL, NULL, 0, NULL, 0, 'Peralatan Kebersihan', 'MULTIMEDIA II', 'baik', 'tidak tersedia', NULL, '2025-10-08 08:15:02', '2025-10-08 08:15:02'),
(1018, NULL, 'Meja Kerja Indachi', NULL, NULL, '5', 5, NULL, 0, 'Furniture', 'CREATIVE CORNER 1', 'baik', 'tersedia', NULL, '2025-10-08 08:15:03', '2025-10-08 08:15:03'),
(1019, NULL, 'White Board', NULL, NULL, '1', 1, NULL, 0, 'Peralatan Presentasi / Pendidikan', 'CREATIVE CORNER 1', 'baik', 'tersedia', NULL, '2025-10-08 08:15:03', '2025-10-08 08:15:03'),
(1020, NULL, 'LED Smart TV LG 65\"', NULL, NULL, '1', 1, NULL, 0, 'Elektronik / Audio Visual', 'CREATIVE CORNER 1', 'baik', 'tersedia', NULL, '2025-10-08 08:15:03', '2025-10-08 08:15:03'),
(1021, NULL, 'Remote LG', NULL, NULL, '1', 1, NULL, 0, 'Elektronik / Audio Visual', 'CREATIVE CORNER 1', 'baik', 'tersedia', NULL, '2025-10-08 08:15:03', '2025-10-08 08:15:03'),
(1022, NULL, 'Bracket TV', NULL, NULL, '1', 1, NULL, 0, 'Perlengkapan Pendukung / Audio Visual', 'CREATIVE CORNER 1', 'baik', 'tersedia', NULL, '2025-10-08 08:15:03', '2025-10-08 08:15:03'),
(1023, NULL, 'belum ada nama', NULL, NULL, '1', 1, NULL, 0, NULL, 'CREATIVE CORNER 1', 'baik', 'tersedia', NULL, '2025-10-08 08:15:03', '2025-10-08 08:15:03'),
(1024, NULL, 'belum ada nama', NULL, NULL, '1', 1, NULL, 0, NULL, 'CREATIVE CORNER 1', 'baik', 'tersedia', NULL, '2025-10-08 08:15:03', '2025-10-08 08:15:03'),
(1025, NULL, 'Apar', NULL, NULL, '1', 1, NULL, 0, 'Keselamatan & Keamanan', 'CREATIVE CORNER 1', 'baik', 'tersedia', NULL, '2025-10-08 08:15:03', '2025-10-08 08:15:03'),
(1026, NULL, 'Kursi Chitose Hitam ', NULL, NULL, '10', 10, NULL, 0, 'Furniture', 'CREATIVE CORNER 1', 'baik', 'tersedia', NULL, '2025-10-08 08:15:03', '2025-10-08 08:15:03'),
(1027, NULL, 'Kursi Stramm', NULL, NULL, '14', 14, NULL, 0, 'Furniture', 'CREATIVE CORNER 1', 'baik', 'tersedia', NULL, '2025-10-08 08:15:03', '2025-10-08 08:15:03'),
(1028, NULL, 'Wadah Tisu', NULL, NULL, '1', 1, NULL, 0, 'Peralatan Kantor / Kebersihan', 'CREATIVE CORNER 1', 'baik', 'tersedia', NULL, '2025-10-08 08:15:03', '2025-10-08 08:15:03'),
(1029, NULL, 'Kabel HDMI', NULL, NULL, '1', 1, NULL, 0, 'Elektronik / Perkabelan', 'CREATIVE CORNER 1', 'baik', 'tersedia', NULL, '2025-10-08 08:15:03', '2025-10-08 08:15:03'),
(1030, NULL, 'Toa', NULL, NULL, '1', 1, NULL, 0, 'Elektronik / Audio Visual', 'CREATIVE CORNER 1', 'baik', 'tersedia', NULL, '2025-10-08 08:15:03', '2025-10-08 08:15:03'),
(1031, NULL, 'White Board', NULL, NULL, '1', 1, NULL, 0, 'Peralatan Presentasi / Pendidikan', 'CREATIVE CORNER 2', 'baik', 'tersedia', NULL, '2025-10-08 08:15:04', '2025-10-08 08:15:04'),
(1032, NULL, 'LED Smart TV LG', NULL, NULL, '1', 1, NULL, 0, 'Elektronik / Audio Visual', 'CREATIVE CORNER 2', 'baik', 'tersedia', NULL, '2025-10-08 08:15:04', '2025-10-08 08:15:04'),
(1033, NULL, 'Remote LG', NULL, NULL, '1', 1, NULL, 0, 'Perlengkapan Pendukung / Audio Visual', 'CREATIVE CORNER 2', 'baik', 'tersedia', NULL, '2025-10-08 08:15:04', '2025-10-08 08:15:04'),
(1034, NULL, 'Bracket TV', NULL, NULL, '1', 1, NULL, 0, 'Perlengkapan Pendukung / Audio Visual', 'CREATIVE CORNER 2', 'baik', 'tersedia', NULL, '2025-10-08 08:15:04', '2025-10-08 08:15:04'),
(1035, NULL, 'Pengapus Board Marker', NULL, NULL, '1', 1, NULL, 0, 'Peralatan Kantor / Pendidikan', 'CREATIVE CORNER 2', 'baik', 'tersedia', NULL, '2025-10-08 08:15:04', '2025-10-08 08:15:04'),
(1036, NULL, 'Boadmarker Snowman', NULL, NULL, '1', 1, NULL, 0, 'Peralatan Kantor / Pendidikan', 'CREATIVE CORNER 2', 'baik', 'tersedia', NULL, '2025-10-08 08:15:04', '2025-10-08 08:15:04'),
(1037, NULL, 'Apar', NULL, NULL, '1', 1, NULL, 0, 'Keselamatan & Keamanan', 'CREATIVE CORNER 2', 'baik', 'tersedia', NULL, '2025-10-08 08:15:04', '2025-10-08 08:15:04'),
(1038, NULL, 'Kursi Chitose Hitam ', NULL, NULL, '10', 10, NULL, 0, 'Furniture', 'CREATIVE CORNER 2', 'baik', 'tersedia', NULL, '2025-10-08 08:15:04', '2025-10-08 08:15:04'),
(1039, NULL, 'Kursi Gantung', NULL, NULL, '1', 1, NULL, 0, 'Furniture', 'CREATIVE CORNER 2', 'baik', 'tersedia', NULL, '2025-10-08 08:15:04', '2025-10-08 08:15:04'),
(1040, NULL, 'Wadah Tisu', NULL, NULL, '1', 1, NULL, 0, 'Peralatan Kantor / Kebersihan', 'CREATIVE CORNER 2', 'baik', 'tersedia', NULL, '2025-10-08 08:15:04', '2025-10-08 08:15:04'),
(1041, NULL, 'Toa', NULL, NULL, '1', 1, NULL, 0, 'Elektronik / Audio Visual', 'CREATIVE CORNER 2', 'baik', 'tersedia', NULL, '2025-10-08 08:15:04', '2025-10-08 08:15:04'),
(1042, NULL, 'MEJA RAK ', NULL, 'ARKADIA', '1', 1, NULL, 0, 'Furniture', 'MUSOLA WANITA', 'baik', 'tersedia', NULL, '2025-10-08 08:15:05', '2025-10-08 08:15:05'),
(1043, NULL, 'SEJADAH PANJANG', NULL, NULL, '4', 4, NULL, 0, 'Peralatan Ibadah / Keagamaan', 'MUSOLA WANITA', 'baik', 'tersedia', NULL, '2025-10-08 08:15:05', '2025-10-08 08:15:05'),
(1044, NULL, 'KESET KAIN', NULL, NULL, '2', 2, NULL, 0, 'Peralatan Kebersihan', 'MUSOLA WANITA', 'baik', 'tersedia', NULL, '2025-10-08 08:15:05', '2025-10-08 08:15:05'),
(1045, NULL, 'KESET KARET HITAM', NULL, NULL, '1', 1, NULL, 0, 'Peralatan Kebersihan', 'TOILET WANITA LANTAI 1', 'baik', 'tersedia', NULL, '2025-10-08 08:15:06', '2025-10-08 08:15:06'),
(1046, NULL, 'TEMPAT SAMPAH', NULL, 'MERK YUTAKA', '4', 4, NULL, 0, 'Peralatan Kebersihan', 'TOILET WANITA LANTAI 1', 'baik', 'tersedia', NULL, '2025-10-08 08:15:06', '2025-10-08 08:15:06'),
(1047, NULL, 'LUKISAN BESAR', NULL, NULL, '2', 2, NULL, 0, 'Dekorasi / Hiasan Ruangan', 'TOILET WANITA LANTAI 1', 'baik', 'tersedia', NULL, '2025-10-08 08:15:06', '2025-10-08 08:15:06'),
(1048, NULL, 'Sofa Panjang Informa', NULL, NULL, '1', 1, NULL, 0, 'Furniture', 'MUSOLA PRIA', 'baik', 'tersedia', NULL, '2025-10-08 08:15:07', '2025-10-08 08:15:07'),
(1049, NULL, 'Sofa Lipat Panjang Informa', NULL, NULL, '1', 1, NULL, 0, 'Furniture', 'MUSOLA PRIA', 'baik', 'tersedia', NULL, '2025-10-08 08:15:07', '2025-10-08 08:15:07'),
(1050, NULL, 'Sofa Kotak Ikea', NULL, NULL, '3', 3, NULL, 0, 'Furniture', 'MUSOLA PRIA', 'baik', 'tersedia', NULL, '2025-10-08 08:15:07', '2025-10-08 08:15:07'),
(1051, NULL, 'Keset Karet Panjang Lubang', NULL, NULL, '3', 3, NULL, 0, 'Peralatan Kebersihan', 'MUSOLA PRIA', 'baik', 'tersedia', NULL, '2025-10-08 08:15:07', '2025-10-08 08:15:07'),
(1052, NULL, 'Keset Karet Hitam Pendek', NULL, NULL, '1', 1, NULL, 0, 'Peralatan Kebersihan', 'MUSOLA PRIA', 'baik', 'tersedia', NULL, '2025-10-08 08:15:07', '2025-10-08 08:15:07'),
(1053, NULL, 'Rak 5 Susun', NULL, NULL, '1', 1, NULL, 0, 'Furniture', 'MUSOLA PRIA', 'baik', 'tersedia', NULL, '2025-10-08 08:15:07', '2025-10-08 08:15:07'),
(1054, NULL, 'Bufet Arkadia', NULL, NULL, '1', 1, NULL, 0, 'Furniture', 'MUSOLA PRIA', 'baik', 'tersedia', NULL, '2025-10-08 08:15:07', '2025-10-08 08:15:07'),
(1055, NULL, 'Hiasan Kaligrafi', NULL, NULL, '1', 1, NULL, 0, 'Dekorasi / Hiasan Ruangan', 'MUSOLA PRIA', 'baik', 'tersedia', NULL, '2025-10-08 08:15:07', '2025-10-08 08:15:07'),
(1056, NULL, 'Karpet Sejadah', NULL, NULL, '2', 2, NULL, 0, 'Peralatan Ibadah', 'MUSOLA PRIA', 'baik', 'tersedia', NULL, '2025-10-08 08:15:07', '2025-10-08 08:15:07'),
(1057, NULL, 'Sejadah Kecil', NULL, NULL, '2', 2, NULL, 0, 'Peralatan Ibadah', 'MUSOLA PRIA', 'baik', 'tersedia', NULL, '2025-10-08 08:15:07', '2025-10-08 08:15:07'),
(1058, NULL, 'Tempat Sampah Besar Merk Yutaka', NULL, NULL, '1', 1, NULL, 0, 'Peralatan Kebersihan', 'TOILET PRIA LANTAI 1', 'baik', 'tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1059, NULL, 'Tempat Sampah Sedang Merk Komet Star', NULL, NULL, '1', 1, NULL, 0, 'Peralatan Kebersihan', 'TOILET PRIA LANTAI 1', 'baik', 'tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1060, NULL, 'Lukisan Kecil', NULL, NULL, '6', 6, NULL, 0, 'Dekorasi / Hiasan Ruangan', 'TOILET PRIA LANTAI 1', 'baik', 'tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1061, NULL, 'Lukisan Besar', NULL, NULL, '1', 1, NULL, 0, 'Dekorasi / Hiasan Ruangan', 'TOILET PRIA LANTAI 1', 'baik', 'tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1062, NULL, 'Sapu', NULL, NULL, '2', 2, NULL, 0, 'Peralatan Kebersihan', 'TOILET PRIA LANTAI 1', 'baik', 'tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1063, NULL, 'Pengki', NULL, NULL, '1', 1, NULL, 0, 'Peralatan Kebersihan', 'TOILET PRIA LANTAI 1', 'baik', 'tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1064, NULL, 'Sapu Pel', NULL, NULL, '1', 1, NULL, 0, 'Peralatan Kebersihan', 'TOILET PRIA LANTAI 1', 'baik', 'tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1065, NULL, 'Keset Karet Hitam', NULL, NULL, '1', 1, NULL, 0, 'Peralatan Kebersihan', 'TOILET PRIA LANTAI 1', 'baik', 'tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1066, NULL, 'Meja Kerja ', NULL, NULL, '1', 1, NULL, 0, 'Furniture', 'Ruang Jaringan', 'baik', 'tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1067, NULL, 'Kursi Kerja', 'Informa', NULL, '1', 1, NULL, 0, 'Furniture', 'Ruang Jaringan', 'baik', 'tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1068, NULL, '1 Set Monitor +  CPU', 'Alcatroz', NULL, '3', 3, NULL, 0, 'Elektronik / Komputer', 'Ruang Jaringan', 'baik', 'tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1069, NULL, 'Wallmount Rack', 'Lokal 19\" 8U-450mm', NULL, '1', 1, NULL, 0, 'Peralatan Jaringan / IT', 'Ruang Jaringan', 'baik', 'tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1070, NULL, 'Router Gateway Internet', 'Mikrotik CCR 1009-8g-1st-1s+', NULL, '1', 1, NULL, 0, 'Peralatan Jaringan / IT', 'Ruang Jaringan', 'baik', 'tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1071, NULL, 'Switch Manageable ', 'DLINK DGS-1210-20', NULL, '1', 1, NULL, 0, 'Peralatan Jaringan / IT', 'Ruang Jaringan', 'baik', 'tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1072, NULL, 'Switch Hub 16 Port Gigabit', 'DLINK DGS 1016 D', NULL, '1', 1, NULL, 0, 'Peralatan Jaringan / IT', 'Ruang Jaringan', 'baik', 'tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1073, NULL, 'Switch Hub 16 Port Gigabit', 'DLINK DGS 1016 C', NULL, '1', 1, NULL, 0, 'Peralatan Jaringan / IT', 'Ruang Jaringan', 'baik', 'tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1074, NULL, 'Switch Hub 16 Port  ', 'DLINK DES-1016A', NULL, '1', 1, NULL, 0, 'Peralatan Jaringan / IT', 'Ruang Jaringan', 'baik', 'tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1075, NULL, 'Switch UNIFI POE Gigabit, 24 Port, Managed', 'Ubiquity US-24-500W', NULL, '1', 1, NULL, 0, 'Peralatan Jaringan / IT', 'Ruang Jaringan', 'baik', 'tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1076, NULL, 'Switch Manageable 8 Port', 'DLINK DGS-1100-08 V2', NULL, '1', 1, NULL, 0, 'Peralatan Jaringan / IT', 'Ruang Jaringan', 'baik', 'tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1077, NULL, 'Power Supply Box', 'Lokal 12 v 30 A', NULL, '1', 1, NULL, 0, 'Peralatan Jaringan / IT', 'Ruang Jaringan', 'baik', 'tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1078, NULL, 'Stabilizer', 'POWER Lite SH-20000', '1 Baik 1 Kurang baik', '2', 2, NULL, 0, 'Peralatan Jaringan / IT', 'Ruang Jaringan', 'sebagian rusak', 'tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1079, NULL, 'Filling Cabinets 3 Laci', 'Barata', NULL, '1', 1, NULL, 0, 'Furniture', 'Ruang Jaringan', 'baik', 'tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1080, NULL, 'Locker 6 Pintu', 'Krisbow', NULL, '1', 1, NULL, 0, 'Furniture', 'Ruang Jaringan', 'baik', 'tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1081, NULL, 'Server', 'Proliant ML150 Gen 9', NULL, '1', 1, NULL, 0, 'Elektronik / Komputer', 'Ruang Jaringan', 'baik', 'tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1082, NULL, 'Stop Kontak 4 Lubang', NULL, NULL, '1', 1, NULL, 0, 'Peralatan Listrik', 'Ruang Jaringan', 'baik', 'tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1083, NULL, 'Kursi  ', 'Chitose', NULL, '1', 1, NULL, 0, 'Furniture', 'Ruang Jaringan', 'baik', 'tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1084, NULL, 'Lemari Besi', 'Barata', NULL, '1', 1, NULL, 0, 'Furniture', 'Ruang Jaringan', 'baik', 'tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1085, NULL, 'Kursi Chitose Hitam', NULL, NULL, '530', 530, NULL, 0, 'Furniture', 'Area Luar Hall', 'baik', 'tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1086, NULL, 'Meja Chitose Lipat Hitam', NULL, NULL, '6', 6, NULL, 0, 'Furniture', 'Area Luar Hall', 'baik', 'tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1087, NULL, 'Tempat Sampah Abu Sedang', 'Yutaka', NULL, '2', 2, NULL, 0, 'Peralatan Kebersihan', 'Area Luar Hall', 'baik', 'tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1088, NULL, 'Keset Karet Hitam', NULL, NULL, '4', 4, NULL, 0, 'Peralatan Kebersihan / Alas Kaki', 'Area Luar Hall', 'baik', 'tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1089, NULL, 'Sofa Kotak Kecil', NULL, NULL, '2', 2, NULL, 0, 'Furniture', 'Area Luar Hall', 'baik', 'tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1090, NULL, 'Rak Trash Bag', NULL, NULL, '8', 8, NULL, 0, 'Furniture / Penyimpanan', 'Area Luar Hall', 'baik', 'tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1091, NULL, 'Digital Mixing', 'Soundcraft', NULL, '1', 1, NULL, 0, 'Elektronik / Audio Profesional', 'Convention Hall', 'baik', 'tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1092, NULL, 'Amplifier', 'Crown', NULL, '4', 4, NULL, 0, 'Elektronik / Audio Profesional', 'Convention Hall', 'baik', 'tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1093, NULL, 'Sound System', 'JBL', NULL, '8', 8, NULL, 0, 'Elektronik / Audio Profesional', 'Convention Hall', 'baik', 'tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1094, NULL, 'Sound System', 'RCF', NULL, '2', 2, NULL, 0, 'Elektronik / Audio Profesional', 'Convention Hall', 'baik', 'tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1095, NULL, 'Sound System', 'Behringer', NULL, '4', 4, NULL, 0, 'Elektronik / Audio Profesional', 'Convention Hall', 'baik', 'tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1096, NULL, 'Monitor Sound', 'JBL', NULL, '2', 2, NULL, 0, 'Elektronik / Audio Profesional', 'Convention Hall', 'baik', 'tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1097, NULL, 'LED Videotron', NULL, NULL, '66', 66, NULL, 0, 'Elektronik / Display', 'Convention Hall', 'baik', 'tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1098, NULL, 'MIC Wireless', 'AKG', NULL, '4', 4, NULL, 0, 'Elektronik / Audio Profesional', 'Convention Hall', 'baik', 'tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1099, NULL, 'PSU dan Antena Splitter', 'AKG', NULL, '3', 3, NULL, 0, 'Elektronik / Audio Profesional', 'Convention Hall', 'baik', 'tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1100, NULL, 'Driverack', 'DBX', NULL, '2', 2, NULL, 0, 'Elektronik / Audio Profesional', 'Convention Hall', 'baik', 'tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1101, NULL, 'Subwoofer', 'JBL', NULL, '4', 4, NULL, 0, 'Elektronik / Audio Profesional', 'Convention Hall', 'baik', 'tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1102, NULL, 'Mouse', 'Axioo', NULL, '1', 1, NULL, 0, 'Elektronik / Komputer', 'Convention Hall', 'baik', 'tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1103, NULL, 'Keyboard ', 'Logitech', NULL, '1', 1, NULL, 0, 'Elektronik / Komputer', 'Convention Hall', 'baik', 'tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1104, NULL, 'PC HP Pavillion 20 FI', NULL, NULL, '1', 1, NULL, 0, 'Elektronik / Komputer', 'Convention Hall', 'baik', 'tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1105, NULL, 'CPU ', 'Dell XPS', NULL, '1', 1, NULL, 0, 'Elektronik / Komputer', 'Convention Hall', 'baik', 'tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1106, NULL, 'Meja Innola', NULL, NULL, '4', 4, NULL, 0, 'Furniture', 'Convention Hall', 'baik', 'tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1107, NULL, 'Stabilizer Matrix 5000 VA', 'Matrix', NULL, '1', 1, NULL, 0, 'Elektronik / Listrik', 'Convention Hall', 'baik', 'tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1108, NULL, 'Wi-Fi Receiver', 'TP Link', NULL, '1', 1, NULL, 0, 'Elektronik / Jaringan', 'Convention Hall', 'baik', 'tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1109, NULL, 'APAR', NULL, NULL, '2', 2, NULL, 0, 'Keselamatan & Keamanan', 'Convention Hall', 'baik', 'tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1110, NULL, 'Hydrant', NULL, NULL, '1', 1, NULL, 0, 'Keselamatan & Keamanan', 'Convention Hall', 'baik', 'tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1111, NULL, 'Tempat Sampah Besar Abu', 'Yutaka', NULL, '3', 3, NULL, 0, 'Peralatan Kebersihan', 'Convention Hall', 'baik', 'tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1112, NULL, 'Tempat Sampah Kecil Abu', 'Komet Star', NULL, '1', 1, NULL, 0, 'Peralatan Kebersihan', 'Convention Hall', 'baik', 'tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1113, NULL, 'Tempat Sampah Sedang Abu', 'Komet Star', NULL, '3', 3, NULL, 0, 'Peralatan Kebersihan', 'Convention Hall', 'baik', 'tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1114, NULL, 'Meja Kaca BPPT', NULL, NULL, '1', 1, NULL, 0, 'Furniture', 'Convention Hall', 'baik', 'tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1115, NULL, 'Mimbar', NULL, NULL, '1', 1, NULL, 0, 'Furniture', 'Convention Hall', 'baik', 'tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1116, NULL, 'Standing AC', 'Daikin', NULL, '6', 6, NULL, 0, 'Elektronik / Pendingin Ruangan', 'Convention Hall', 'baik', 'tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1117, NULL, 'White Board', NULL, NULL, '1', 1, NULL, 0, 'Peralatan Kantor / Presentasi', 'Convention Hall', 'baik', 'tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1118, NULL, 'Penghapus White Board', NULL, NULL, '1', 1, NULL, 0, 'Peralatan Kantor / Presentasi', 'Convention Hall', 'baik', 'tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1119, NULL, 'Mic Receiver', 'JK Coustic', NULL, '3', 3, NULL, 0, 'Elektronik / Audio Profesional', 'Convention Hall', 'baik', 'tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1120, NULL, 'LED Video Processor', NULL, NULL, '1', 1, NULL, 0, 'Elektronik / Display', 'Convention Hall', 'baik', 'tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1121, NULL, 'Meja Chitose Lipat Coklat', NULL, NULL, '1', 1, NULL, 0, 'Furniture', 'Convention Hall', 'baik', 'tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1122, NULL, 'Sofa Bulat', 'Stramm', NULL, '4', 4, NULL, 0, 'Furniture', 'Convention Hall', 'baik', 'tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1123, NULL, 'Sofa Panjang 3 Seater', NULL, NULL, '1', 1, NULL, 0, 'Furniture', 'Convention Hall', 'baik', 'tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1124, NULL, 'Lukisan Kecil ', NULL, NULL, '3', 3, NULL, 0, 'Dekorasi / Hiasan', 'Convention Hall', 'baik', 'tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1125, NULL, 'Lukisan Besar', NULL, NULL, '2', 2, NULL, 0, 'Dekorasi / Hiasan', 'Convention Hall', 'baik', 'tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1126, NULL, 'Stationary Receiver', 'AKG', NULL, '6', 6, NULL, 0, 'Elektronik / Audio Profesional', 'Convention Hall', 'baik', 'tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1127, NULL, 'Mini Stage Box', NULL, NULL, '1', 1, NULL, 0, 'Elektronik / Audio Profesional', 'Convention Hall', 'baik', 'tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1128, NULL, 'Mesin Bor Duduk', 'Westlake ZQ 4116', NULL, '1', 1, NULL, 0, 'Peralatan Bengkel / Elektronik Industri', 'Workshop', 'baik', 'tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1129, NULL, 'Mesin Las Listrik', 'Lakoni 160', NULL, '1', 1, NULL, 0, 'Peralatan Bengkel / Elektronik Industri', 'Workshop', 'rusak ringan', 'tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1130, NULL, 'Gerinda Tangan', 'Bosch GWS 700', 'Min. Safety Cover', '1', 1, NULL, 0, 'Peralatan Bengkel / Elektronik Industri', 'Workshop', 'baik', 'tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1131, NULL, 'Kompresor', 'Bison 30 L', NULL, '1', 1, NULL, 0, 'Peralatan Bengkel / Elektronik Industri', 'Workshop', 'rusak ringan', 'tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1132, NULL, 'Tangga Lipat', NULL, NULL, '1', 1, NULL, 0, 'Peralatan Kantor / Bangunan', 'Workshop', 'baik', 'tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1133, NULL, 'Circle Saw', 'Maktec', NULL, '1', 1, NULL, 0, 'Peralatan Bengkel / Elektronik Industri', 'Workshop', 'baik', 'tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1134, NULL, 'Circle Saw Duduk', NULL, NULL, '1', 1, NULL, 0, 'Peralatan Bengkel / Elektronik Industri', 'Workshop', 'baik', 'tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1135, NULL, 'Router Kayu', 'Maktec', NULL, '1', 1, NULL, 0, 'Peralatan Bengkel / Elektronik Industri', 'Workshop', 'baik', 'tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1136, NULL, 'Spray Gun', NULL, NULL, '1', 1, NULL, 0, 'Peralatan Bengkel / Elektronik Industri', 'Workshop', 'rusak ringan', 'tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1137, NULL, 'Kunci Pipa', 'Tekiro', NULL, '2', 2, NULL, 0, 'Peralatan Bengkel / Tools Manual', 'Workshop', 'baik', 'tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1138, NULL, 'Bor Cordles', 'Makita', NULL, '1', 1, NULL, 0, 'Peralatan Bengkel / Elektronik Industri', 'Workshop', 'baik', 'tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1139, NULL, 'Gerinda Tangan', 'Maktech 4 Inch', NULL, '1', 1, NULL, 0, 'Peralatan Bengkel / Elektronik Industri', 'Workshop', 'baik', 'tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1140, NULL, 'Mesin Potong Besi', NULL, NULL, '1', 1, NULL, 0, 'Peralatan Bengkel / Elektronik Industri', 'Workshop', 'baik', 'tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1141, NULL, 'Bor Tangan', NULL, NULL, '1', 1, NULL, 0, 'Peralatan Bengkel / Tools Manual', 'Workshop', 'baik', 'tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1142, NULL, 'Kunci Pas 6-22 mm', NULL, 'Kurang Lengkap', '1', 1, NULL, 0, 'Peralatan Bengkel / Tools Manual', 'Workshop', 'baik', 'tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1143, NULL, 'Kunci Pas 18-32 mm', NULL, 'Kurang Lengkap', '1', 1, NULL, 0, 'Peralatan Bengkel / Tools Manual', 'Workshop', 'baik', 'tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1144, NULL, 'Genset Portabel', 'Maestro', NULL, '1', 1, NULL, 0, 'Peralatan Listrik / Generator', 'Workshop', 'baik', 'tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1145, NULL, 'Catok/Ketam', NULL, NULL, '1', 1, NULL, 0, 'Peralatan Bengkel / Tools Manual', 'Workshop', 'baik', 'tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1146, NULL, 'Kunci Shock T', 'Tekiro', NULL, '2', 2, NULL, 0, 'Peralatan Bengkel / Tools Manual', 'Workshop', 'baik', 'tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1147, NULL, 'Pompa Sedot Air', 'Honda', NULL, '1', 1, NULL, 0, 'Peralatan Bengkel / Pompa / Elektronik Industri', 'Workshop', 'baik', 'tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1148, NULL, 'Rak Toolkit 7 Susun', 'Tenka', NULL, '1', 1, NULL, 0, 'Peralatan Bengkel / Storage', 'Workshop', 'baik', 'tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1149, NULL, 'Siku', NULL, NULL, '1', 1, NULL, 0, 'Peralatan Bengkel / Tools Manual', 'Workshop', 'baik', 'tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1150, NULL, 'Selang Kompresor', NULL, NULL, '1', 1, NULL, 0, 'Peralatan Bengkel / Tools Manual', 'Workshop', 'baik', 'tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1151, NULL, 'Jangka Sorong', NULL, NULL, '1', 1, NULL, 0, 'Peralatan Bengkel / Tools Manual', 'Workshop', 'baik', 'tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1152, NULL, 'Tang Ampere ', 'Krisbow', NULL, '1', 1, NULL, 0, 'Peralatan Bengkel / Tools Manual', 'Workshop', 'baik', 'tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1153, NULL, 'Tang Skun', NULL, NULL, '1', 1, NULL, 0, 'Peralatan Bengkel / Tools Manual', 'Workshop', 'baik', 'tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1154, NULL, 'Lemari 4 Susun', 'Hanka', NULL, '1', 1, NULL, 0, 'Furniture', 'Workshop', 'baik', 'tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1155, NULL, 'Monitor', 'Lenovo', NULL, '1', 1, NULL, 0, 'Elektronik / Komputer', 'Workshop', 'baik', 'tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1156, NULL, 'Keyboard', 'Logitech', NULL, '1', 1, NULL, 0, 'Elektronik / Komputer', 'Workshop', 'baik', 'tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1157, NULL, 'Mouse', 'Logitech', NULL, '1', 1, NULL, 0, 'Elektronik / Komputer', 'Workshop', 'baik', 'tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1158, NULL, 'CPU', 'HP Pavilion', NULL, '1', 1, NULL, 0, 'Elektronik / Komputer', 'Workshop', 'baik', 'tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1159, NULL, 'Mesin Rumput ', 'Tasco 4 Tak', NULL, '3', 3, NULL, 0, 'Peralatan Pertamanan / Mesin Taman', 'Ruang Kebersihan (Basement)', 'baik', 'tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1160, NULL, 'Mesin Chainsaw', 'Firman', NULL, '1', 1, NULL, 0, 'Peralatan Pertamanan / Mesin Taman', 'Ruang Kebersihan (Basement)', 'baik', 'tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1161, NULL, 'Gunting Rumput', NULL, NULL, '1', 1, NULL, 0, 'Peralatan Pertamanan / Alat Manual', 'Ruang Kebersihan (Basement)', 'baik', 'tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1162, NULL, 'Gunting Impact Kecil', NULL, NULL, '2', 2, NULL, 0, 'Peralatan Pertamanan / Alat Manual', 'Ruang Kebersihan (Basement)', 'baik', 'tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1163, NULL, 'Sekor', NULL, NULL, '2', 2, NULL, 0, 'Peralatan Pertamanan / Alat Manual', 'Ruang Kebersihan (Basement)', 'baik', 'tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1164, NULL, 'Cangkul', NULL, NULL, '1', 1, NULL, 0, 'Peralatan Pertamanan / Alat Manual', 'Ruang Kebersihan (Basement)', 'baik', 'tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1165, NULL, 'Golok', NULL, NULL, '1', 1, NULL, 0, 'Peralatan Pertamanan / Alat Manual', 'Ruang Kebersihan (Basement)', 'baik', 'tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1166, NULL, 'Mesin Semprot Rumput', NULL, NULL, '1', 1, NULL, 0, 'Peralatan Pertamanan / Mesin Taman', 'Ruang Kebersihan (Basement)', 'baik', 'tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1167, NULL, 'Penyiram Rumput Emerald', NULL, NULL, '1', 1, NULL, 0, 'Peralatan Pertamanan / Alat Manual', 'Ruang Kebersihan (Basement)', 'baik', 'tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1168, NULL, 'Wearpack', NULL, '2 baik 2 rusak', '4', 4, NULL, 0, 'Peralatan Keselamatan / APD', 'Ruang Kebersihan (Basement)', 'baik', 'tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1169, NULL, 'Sepatu Boot', NULL, '2 baik 2 rusak', '4', 4, NULL, 0, 'Peralatan Keselamatan / APD', 'Ruang Kebersihan (Basement)', 'baik', 'tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1170, NULL, 'Mesin Steam Biru', NULL, NULL, '1', 1, NULL, 0, 'Peralatan Pertamanan / Mesin Taman', 'Ruang Kebersihan (Basement)', 'baik', 'tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1171, NULL, 'Lemari Besi Kaca Arsip', NULL, NULL, '1', 1, NULL, 0, 'Furniture', 'Ruang Kepala UPT', 'baik', 'tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1172, NULL, 'Meja Kerja', NULL, NULL, '3', 3, NULL, 0, 'Furniture', 'Ruang Kepala UPT', 'baik', 'tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1173, NULL, 'Layar Komputer', 'LG 27MP500', NULL, '1', 1, NULL, 0, 'Elektronik / Monitor Komputer', 'Ruang Kepala UPT', 'baik', 'tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1174, NULL, 'CPU Render', NULL, NULL, '1', 1, NULL, 0, 'Elektronik / Komputer', 'Ruang Kepala UPT', 'baik', 'tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1175, NULL, 'Keyboard', 'Logitech', NULL, '1', 1, NULL, 0, 'Elektronik / Aksesoris Komputer', 'Ruang Kepala UPT', 'baik', 'tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1176, NULL, 'Lemari Kayu Putih Kaca', NULL, NULL, '1', 1, NULL, 0, 'Furniture', 'Ruang Kepala UPT', 'baik', 'tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1177, NULL, 'Mouse', 'Logitech', NULL, '1', 1, NULL, 0, 'Elektronik / Aksesoris Komputer', 'Ruang Kepala UPT', 'baik', 'tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1178, NULL, 'Oculus Rift', 'Oculus', NULL, '2', 2, NULL, 0, 'Elektronik / Virtual Reality', 'Ruang Kepala UPT', 'baik', 'tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09');
INSERT INTO `assets` (`id`, `kode_barang`, `nama`, `merk`, `deskripsi`, `jumlah`, `stok`, `tahun_pembelian`, `harga`, `kategori`, `lokasi`, `kondisi`, `status`, `foto`, `created_at`, `updated_at`) VALUES
(1179, NULL, 'AC Panasonic + Remot', 'Panasonic', NULL, '1', 1, NULL, 0, 'Elektronik / Pendingin Ruangan', 'Ruang Kepala UPT', 'baik', 'tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1180, NULL, 'Terminal Listrik', NULL, NULL, '1', 1, NULL, 0, 'Elektronik / Peralatan Listrik', 'Ruang Kepala UPT', 'baik', 'tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1181, NULL, 'Mangkuk Saus Keramik', NULL, NULL, '1', 1, NULL, 0, 'Peralatan Dapur', 'Ruang Studio Foto', 'baik', 'tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1182, NULL, 'Piring Kue Keramik', NULL, NULL, '1', 1, NULL, 0, 'Peralatan Dapur', 'Ruang Studio Foto', 'baik', 'tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1183, NULL, 'Photo Studio Box Large @4 Background', NULL, NULL, '1', 1, NULL, 0, 'Peralatan Studio / Fotografi', 'Ruang Studio Foto', 'baik', 'tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1184, NULL, 'Bunga Hias', NULL, NULL, '2', 2, NULL, 0, 'Dekorasi / Hiasan', 'Ruang Studio Foto', 'baik', 'tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1185, NULL, 'Piring Sushi Oval Kayu Set', NULL, NULL, '1', 1, NULL, 0, 'Peralatan Dapur', 'Ruang Studio Foto', 'baik', 'tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1186, NULL, 'Mangkuk Wooden Oval', NULL, NULL, '1', 1, NULL, 0, 'Peralatan Dapur', 'Ruang Studio Foto', 'baik', 'tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1187, NULL, 'Piring Kotak Segi Empat Mahoni', NULL, NULL, '1', 1, NULL, 0, 'Peralatan Dapur', 'Ruang Studio Foto', 'baik', 'tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1188, NULL, 'Mangkuk Kayu Mahoni', NULL, NULL, '1', 1, NULL, 0, 'Peralatan Dapur', 'Ruang Studio Foto', 'baik', 'tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1189, NULL, 'Set Kayu Minimalis', NULL, NULL, '1', 1, NULL, 0, 'Peralatan Dapur', 'Ruang Studio Foto', 'baik', 'tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1190, NULL, 'Talenan Kayu', NULL, NULL, '2', 2, NULL, 0, 'Peralatan Dapur', 'Ruang Studio Foto', 'baik', 'tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1191, NULL, 'Superior Seamless Background (White, Green, Black)', NULL, NULL, '3', 3, NULL, 0, 'Peralatan Studio / Fotografi', 'Ruang Studio Foto', 'baik', 'tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1192, NULL, 'Manual Chains Background Kits', NULL, NULL, '3', 3, NULL, 0, 'Peralatan Studio / Fotografi', 'Ruang Studio Foto', 'baik', 'tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1193, NULL, 'Terminal Listrik 5 Lubang', NULL, NULL, '1', 1, NULL, 0, 'Peralatan Listrik', 'Ruang Studio Foto', 'baik', 'tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1194, NULL, 'Meja Kerja ', 'Venus Pro', NULL, '1', 1, NULL, 0, 'Furniture', 'Ruang Studio Foto', 'baik', 'tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1195, NULL, 'Kursi ', 'Chitose', NULL, '3', 3, NULL, 0, 'Furniture', 'Ruang Studio Foto', 'baik', 'tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1196, NULL, 'Terminal Listrik 3 Lubang', NULL, NULL, '1', 1, NULL, 0, 'Peralatan Listrik', 'Ruang Studio Foto', 'baik', 'tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1197, NULL, 'Tong Sampah Besar Abu', NULL, NULL, '1', 1, NULL, 0, 'Peralatan Kebersihan', 'Ruang Studio Foto', 'baik', 'tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1198, NULL, 'Ring Fill Light', NULL, NULL, '1', 1, NULL, 0, 'Peralatan Studio / Fotografi', 'Ruang Musik', 'baik', 'tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1199, NULL, 'Sound System', 'JBL 500  RON', NULL, '1', 1, NULL, 0, 'Elektronik / Audio', 'Ruang Musik', 'baik', 'tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1200, NULL, 'Superior Seamless Background (White, Green, Black)', NULL, 'White Habis', '1', 1, NULL, 0, 'Peralatan Studio / Fotografi', 'Ruang Musik', 'baik', 'tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1201, NULL, 'Lighting Set Studio', 'Godox', NULL, '2', 2, NULL, 0, 'Peralatan Studio / Fotografi', 'Ruang Musik', 'baik', 'tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1202, NULL, 'Sofa Panjang Hitam', 'Informa', NULL, '2', 2, NULL, 0, 'Furniture', 'Ruang Musik', 'baik', 'tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1203, NULL, 'Rak Lemari 4 Susun', 'Innola', NULL, '1', 1, NULL, 0, 'Furniture', 'Ruang Musik', 'baik', 'tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1204, NULL, 'AC + Remot', 'Panasonic', NULL, '1', 1, NULL, 0, 'Elektronik / Pendingin Ruangan', 'Ruang Musik', 'baik', 'tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1205, NULL, 'Kursi', 'Chitose', NULL, '2', 2, NULL, 0, 'Furniture', 'Ruang Musik', 'baik', 'tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1206, NULL, 'Terminal 3 Lubang', NULL, NULL, '1', 1, NULL, 0, 'Peralatan Listrik', 'Ruang Musik', 'baik', 'tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1207, NULL, 'Speaker', 'JBL', NULL, '2', 2, NULL, 0, 'Elektronik / Audio', 'Ruang Musik', 'baik', 'tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1208, NULL, 'Stand Speaker', NULL, NULL, '2', 2, NULL, 0, 'Elektronik / Audio', 'Ruang Musik', 'baik', 'tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1209, NULL, 'Lemari 8 Laci', 'Innola', NULL, '1', 1, NULL, 0, 'Furniture', 'Ruang Musik', 'baik', 'tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1210, NULL, 'Lemari Coklat 5 Laci', NULL, NULL, '1', 1, NULL, 0, 'Furniture', 'Ruang Musik', 'baik', 'tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1211, NULL, 'DTX Drums ', 'Yamaha', NULL, '1', 1, NULL, 0, 'Alat Musik / Elektronik', 'Ruang Musik', 'baik', 'tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1212, NULL, 'Meja Lipat', NULL, NULL, '1', 1, NULL, 0, 'Furniture', 'Ruang Musik', 'baik', 'tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1213, NULL, 'Speaker', 'Behringer U Phoria', NULL, '1', 1, NULL, 0, 'Elektronik / Audio', 'Ruang Musik', 'baik', 'tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1214, NULL, 'Speaker', 'Behringer', NULL, '2', 2, NULL, 0, 'Elektronik / Audio', 'Ruang Musik', 'baik', 'tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1215, NULL, 'Screen Projector', NULL, NULL, '1', 1, NULL, 0, 'Peralatan Studio / Proyeksi', 'Ruang Musik', 'baik', 'tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1216, NULL, 'Rak Wallmount Lokal 450 mm', 'Wallmount', NULL, '1', 1, NULL, 0, 'Furniture', 'Ruang Musik', 'baik', 'tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1217, NULL, 'Speaker', 'Logitech 2213', NULL, '1', 1, NULL, 0, 'Elektronik / Audio', 'Aset Kamera', 'baik', 'tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1218, NULL, 'Charger Kamera', 'Sony BC-QZ1', NULL, '1', 1, NULL, 0, 'Peralatan Fotografi / Aksesoris', 'Aset Kamera', 'baik', 'tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1219, NULL, 'Kamera', 'Sony A7C', NULL, '1', 1, NULL, 0, 'eralatan Fotografi / Kamera', 'Aset Kamera', 'baik', 'tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1220, NULL, 'Baterai Kamera', 'Sony NPZ100', NULL, '3', 3, NULL, 0, 'Peralatan Fotografi / Aksesoris', 'Aset Kamera', 'baik', 'tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1221, NULL, 'Charger Kamera', 'Fujifilm BC-W126', NULL, '1', 1, NULL, 0, 'Peralatan Fotografi / Aksesoris', 'Aset Kamera', 'baik', 'tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1222, NULL, 'Kamera', 'Fujifilm XT20', NULL, '1', 1, NULL, 0, 'Peralatan Fotografi / Aksesoris', 'Aset Kamera', 'baik', 'tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1223, NULL, 'Baterai Kamera', 'Fujifilm NP-W1235', NULL, '1', 1, NULL, 0, 'Peralatan Fotografi / Kamera', 'Aset Kamera', 'baik', 'tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1224, NULL, 'Charger Kamera', 'Nikon MH-25', NULL, '1', 1, NULL, 0, 'Peralatan Fotografi / Aksesoris', 'Aset Kamera', 'baik', 'tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1225, NULL, 'Kamera', 'Nikon D7100 DSLR', NULL, '1', 1, NULL, 0, 'Peralatan Fotografi / Kamera', 'Aset Kamera', 'baik', 'tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1226, NULL, 'Baterai Kamera', 'Nikon EN-EL15', NULL, '1', 1, NULL, 0, 'Peralatan Fotografi / Aksesoris', 'Aset Kamera', 'baik', 'tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1227, NULL, 'SD Card Extreme', 'Sandisk', NULL, '2', 2, NULL, 0, 'Peralatan Fotografi / Penyimpanan', 'Aset Kamera', 'baik', 'tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1228, NULL, 'Stabilizer Kamera', 'DJI RS2', NULL, '1', 1, NULL, 0, 'Peralatan Fotografi / Aksesoris', 'Aset Kamera', 'baik', 'tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1229, NULL, 'Tripod Kamera', 'Velbon', NULL, '1', 1, NULL, 0, 'Peralatan Fotografi / Aksesoris', 'Aset Kamera', 'baik', 'tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1230, NULL, 'Tripod Kamera', 'QZSD', NULL, '1', 1, NULL, 0, 'Peralatan Fotografi / Aksesoris', 'Aset Kamera', 'baik', 'tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1231, NULL, 'Electric Dry Cabinet', 'Andbon', NULL, '2', 2, NULL, 0, 'Peralatan Fotografi / Penyimpanan', 'Aset Kamera', 'baik', 'tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1232, NULL, 'Microphone  Video Mic', 'Rode', NULL, '1', 1, NULL, 0, 'Peralatan Fotografi / Audio', 'Aset Kamera', 'baik', 'tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1233, NULL, 'Lensa Kamera 35MM Full Frame F4-5.6', 'Sony', NULL, '1', 1, NULL, 0, 'Peralatan Fotografi / Lensa', 'Aset Kamera', 'baik', 'tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1234, NULL, 'Lensa Kamera DX Nikon 18-140mm f/3.5-5.6', 'Nikon', NULL, '1', 1, NULL, 0, 'Peralatan Fotografi / Lensa', 'Aset Kamera', 'baik', 'tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1235, NULL, 'Sony Adaptor AC-UUE12', 'Sony', NULL, '1', 1, NULL, 0, 'Peralatan Fotografi / Aksesoris', 'Aset Kamera', 'baik', 'tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1236, NULL, 'Hardisk', 'Mybook WD 16 TB', NULL, '2', 2, NULL, 0, 'Peralatan Fotografi / Penyimpanan', 'Aset Kamera', 'baik', 'tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1237, NULL, 'DJI Phantom W323 Camera', 'DJI Panthom', NULL, '1', 1, NULL, 0, 'Peralatan Fotografi / Drone', 'Aset Kamera', 'baik', 'tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1238, NULL, 'DJI Phantom Charger ADE019', 'DJI Panthom', NULL, '1', 1, NULL, 0, 'Peralatan Fotografi / Aksesoris', 'Aset Kamera', 'baik', 'tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1239, NULL, 'DJI Phantom Remote GL300B', 'DJI Panthom', NULL, '1', 1, NULL, 0, 'Peralatan Fotografi / Aksesoris', 'Aset Kamera', 'baik', 'tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1240, NULL, 'Plug Adapter Switch On/Off SKU', 'DJI Panthom', NULL, '1', 1, NULL, 0, 'Peralatan Fotografi / Aksesoris', 'Aset Kamera', 'baik', 'tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1241, NULL, 'DJI Phantom Propeller Pain 9450 CW', 'DJI Panthom', NULL, '2', 2, NULL, 0, 'Peralatan Fotografi / Aksesoris', 'Aset Kamera', 'baik', 'tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1242, NULL, 'Sandisk 32 GB Extreme Pro', 'Sandisk', NULL, '1', 1, NULL, 0, 'Peralatan Fotografi / Penyimpanan', 'Aset Kamera', 'baik', 'tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1243, NULL, 'Layar Monitor', 'HP Pavilion 20 Fi', NULL, NULL, 0, NULL, 0, 'Elektronik / Komputer', 'Ruang CCTV', 'baik', 'tidak tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1244, NULL, 'Layar Monitor', 'LG 22M47 VQ-P', NULL, NULL, 0, NULL, 0, 'Elektronik / Komputer', 'Ruang CCTV', 'baik', 'tidak tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1245, NULL, 'LED TV', 'Coocaa', NULL, NULL, 0, NULL, 0, 'Elektronik / TV', 'Ruang CCTV', 'baik', 'tidak tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1246, NULL, 'NVR 16 CH', 'Dahua', NULL, NULL, 0, NULL, 0, 'Elektronik / Keamanan', 'Ruang CCTV', 'baik', 'tidak tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1247, NULL, 'NVR 16 CH', 'EZIP NVR2A16', NULL, NULL, 0, NULL, 0, 'Elektronik / Keamanan', 'Ruang CCTV', 'baik', 'tidak tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1248, NULL, 'DVR 8 CH', 'EDGE', NULL, NULL, 0, NULL, 0, 'Elektronik / Keamanan', 'Ruang CCTV', 'baik', 'tidak tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1249, NULL, 'DVR 16 CH', 'EDGE', NULL, NULL, 0, NULL, 0, 'Elektronik / Keamanan', 'Ruang CCTV', 'baik', 'tidak tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1250, NULL, 'Switch Hub 24 Port', 'DLINK', NULL, NULL, 0, NULL, 0, 'Elektronik / Jaringan', 'Ruang CCTV', 'baik', 'tidak tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1251, NULL, 'Power Supply Box', 'Local 12 V 30 A', NULL, NULL, 0, NULL, 0, 'Elektronik / Listrik', 'Ruang CCTV', 'baik', 'tidak tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1252, NULL, 'UPS', 'APC 1100', NULL, NULL, 0, NULL, 0, 'Elektronik / Listrik', 'Ruang CCTV', 'baik', 'tidak tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1253, NULL, 'Meja', NULL, NULL, NULL, 0, NULL, 0, 'Furniture', 'Ruang CCTV', 'baik', 'tidak tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1254, NULL, 'Kursi', 'Informa', NULL, NULL, 0, NULL, 0, 'Furniture', 'Ruang CCTV', 'baik', 'tidak tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1255, NULL, 'Sound System Portabel', 'Crezz', NULL, NULL, 0, NULL, 0, 'Elektronik / Audio', 'Ruang CCTV', 'baik', 'tidak tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1256, NULL, 'Laci Kantor 3 Susun', NULL, NULL, NULL, 0, NULL, 0, 'Furniture', 'Ruang CCTV', 'baik', 'tidak tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1257, NULL, 'Stabilizer Power SH 20.000', NULL, NULL, NULL, 0, NULL, 0, 'Elektronik / Listrik', 'Ruang CCTV', 'baik', 'tidak tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1258, NULL, 'Meja Partisi', NULL, NULL, '32', 32, NULL, 0, 'Furniture', 'Working Space (CMS)', 'baik', 'tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1259, NULL, 'Kursi Kerja', 'Stramm', '1 rusak', '43', 43, NULL, 0, 'Furniture', 'Working Space (CMS)', 'baik', 'tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1260, NULL, 'PC All In One', 'Dell', NULL, '5', 5, NULL, 0, 'Elektronik / Komputer', 'Working Space (CMS)', 'baik', 'tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1261, NULL, 'CPU', 'Asuspro', NULL, '9', 9, NULL, 0, 'Elektronik / Komputer', 'Working Space (CMS)', 'baik', 'tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1262, NULL, 'CPU', 'Alcatroz', NULL, '3', 3, NULL, 0, 'Elektronik / Komputer', 'Working Space (CMS)', 'baik', 'tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1263, NULL, 'Monitor ', 'Asus', NULL, '10', 10, NULL, 0, 'Elektronik / Komputer', 'Working Space (CMS)', 'baik', 'tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1264, NULL, 'Monitor ', 'Lenovo', NULL, '1', 1, NULL, 0, 'Elektronik / Komputer', 'Working Space (CMS)', 'baik', 'tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1265, NULL, 'PC All In One', 'Advan', NULL, '10', 10, NULL, 0, 'Elektronik / Komputer', 'Working Space (CMS)', 'baik', 'tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1266, NULL, 'Keyboard', 'Asus', NULL, '9', 9, NULL, 0, 'Elektronik / Aksesoris Komputer', 'Working Space (CMS)', 'baik', 'tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1267, NULL, 'Keyboard', 'Logitech', NULL, '8', 8, NULL, 0, 'Elektronik / Aksesoris Komputer', 'Working Space (CMS)', 'baik', 'tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1268, NULL, 'Keyboard', 'Dell', NULL, '1', 1, NULL, 0, 'Elektronik / Aksesoris Komputer', 'Working Space (CMS)', 'baik', 'tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1269, NULL, 'Mouse', 'Asus', NULL, '4', 4, NULL, 0, 'Elektronik / Aksesoris Komputer', 'Working Space (CMS)', 'baik', 'tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1270, NULL, 'Mouse', 'Logitech', NULL, '10', 10, NULL, 0, 'Elektronik / Aksesoris Komputer', 'Working Space (CMS)', 'baik', 'tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1271, NULL, 'Kursi Kerja', 'Vios', NULL, '5', 5, NULL, 0, 'Furniture', 'Working Space (CMS)', 'baik', 'tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1272, NULL, 'Meja Sekat', NULL, NULL, '5', 5, NULL, 0, 'Furniture', 'Working Space (CMS)', 'baik', 'tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1273, NULL, 'Meja Sekat Trigonal', NULL, NULL, '3', 3, NULL, 0, 'Furniture', 'Working Space (CMS)', 'baik', 'tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1274, NULL, 'Kursi Kerja ', 'Informa', NULL, '2', 2, NULL, 0, 'Furniture', 'Working Space (CMS)', 'baik', 'tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1275, NULL, 'Meja Kerja', 'Indachi', NULL, '10', 10, NULL, 0, 'Furniture', 'Working Space (CMS)', 'baik', 'tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1276, NULL, 'Kursi Susun', 'Chitose', NULL, '5', 5, NULL, 0, 'Furniture', 'Working Space (CMS)', 'baik', 'tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1277, NULL, 'Holobox', 'Asus', NULL, '1', 1, NULL, 0, 'Elektronik / Komputer', 'Working Space (CMS)', 'baik', 'tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1278, NULL, 'Mouse', 'Advan', NULL, '10', 10, NULL, 0, 'Elektronik / Aksesoris Komputer', 'Working Space (CMS)', 'baik', 'tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1279, NULL, 'Mouse', 'HP', NULL, '1', 1, NULL, 0, 'Elektronik / Aksesoris Komputer', 'Working Space (CMS)', 'baik', 'tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1280, NULL, 'Keyboard', 'Advan', NULL, '8', 8, NULL, 0, 'Elektronik / Aksesoris Komputer', 'Working Space (CMS)', 'baik', 'tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1281, NULL, 'Rak Galon', NULL, NULL, '1', 1, NULL, 0, 'Furniture / Peralatan Kantor', 'Working Space (CMS)', 'baik', 'tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1282, NULL, 'Meja', NULL, NULL, '1', 1, NULL, 0, 'Furniture', 'Ruang Security', 'baik', 'tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1283, NULL, 'Kursi', 'Chitose', NULL, '2', 2, NULL, 0, 'Furniture', 'Ruang Security', 'baik', 'tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1284, NULL, 'Monitor ', 'Lenovo', NULL, '1', 1, NULL, 0, 'Elektronik / Komputer', 'Ruang Security', 'baik', 'tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1285, NULL, 'Mouse ', 'Asus', NULL, '1', 1, NULL, 0, 'Elektronik / Aksesoris Komputer', 'Ruang Security', 'baik', 'tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1286, NULL, 'Handy Talky', 'Motorola', NULL, '2', 2, NULL, 0, 'Elektronik / Komunikasi', 'Ruang Security', 'baik', 'tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1287, NULL, 'Charger Handy Talky', NULL, NULL, '1', 1, NULL, 0, 'Elektronik / Aksesoris Komunikasi', 'Ruang Security', 'baik', 'tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1288, NULL, 'Perangkat Wi-Fi', 'Alhua', NULL, '1', 1, NULL, 0, 'Elektronik / Jaringan', 'Ruang Security', 'baik', 'tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1289, NULL, 'Stop Kontak Lubang 4', NULL, NULL, '1', 1, NULL, 0, 'Peralatan Listrik', 'Ruang Security', 'baik', 'tersedia', NULL, '2025-10-08 08:15:09', '2025-10-08 08:15:09'),
(1290, NULL, 'Round Table', NULL, NULL, '4', 4, NULL, 0, 'Furniture', 'Stopover', 'baik', 'tersedia', NULL, '2025-10-08 08:15:10', '2025-10-08 08:15:10'),
(1291, NULL, 'Kursi', 'Chitose', NULL, '22', 22, NULL, 0, 'Furniture', 'Stopover', 'baik', 'tersedia', NULL, '2025-10-08 08:15:10', '2025-10-08 08:15:10'),
(1292, NULL, 'Cover/Sarung Kursi', NULL, NULL, '19', 19, NULL, 0, 'Aksesoris Furniture', 'Stopover', 'baik', 'tersedia', NULL, '2025-10-08 08:15:10', '2025-10-08 08:15:10'),
(1293, NULL, 'CPU', 'Asus VV 28', NULL, '1', 1, NULL, 0, 'Elektronik / Komputer', 'Ruang Koordinator Gedung', 'baik', 'tersedia', NULL, '2025-10-08 08:15:10', '2025-10-08 08:15:10'),
(1294, NULL, 'Keyboard', 'Logitech', NULL, '1', 1, NULL, 0, 'Elektronik / Aksesoris Komputer', 'Ruang Koordinator Gedung', 'baik', 'tersedia', NULL, '2025-10-08 08:15:10', '2025-10-08 08:15:10'),
(1295, NULL, 'Speaker', 'Kisonli', NULL, '1', 1, NULL, 0, 'Elektronik / Audio', 'Ruang Koordinator Gedung', 'baik', 'tersedia', NULL, '2025-10-08 08:15:10', '2025-10-08 08:15:10'),
(1296, NULL, 'Mouse', 'Asus  ', NULL, '1', 1, NULL, 0, 'Elektronik / Aksesoris Komputer', 'Ruang Koordinator Gedung', 'baik', 'tersedia', NULL, '2025-10-08 08:15:10', '2025-10-08 08:15:10'),
(1297, NULL, 'Monitor ', 'HP', 'BPPT', '1', 1, NULL, 0, 'Elektronik / Monitor Komputer', 'Ruang Koordinator Gedung', 'baik', 'tersedia', NULL, '2025-10-08 08:15:10', '2025-10-08 08:15:10'),
(1298, NULL, 'Speaker', 'Logitech', 'BPPT', '1', 1, NULL, 0, 'Elektronik / Audio', 'Ruang Koordinator Gedung', 'baik', 'tersedia', NULL, '2025-10-08 08:15:10', '2025-10-08 08:15:10'),
(1299, NULL, 'Keyboard', 'HP', NULL, '1', 1, NULL, 0, 'Elektronik / Aksesoris Komputer', 'Ruang Koordinator Gedung', 'baik', 'tersedia', NULL, '2025-10-08 08:15:10', '2025-10-08 08:15:10'),
(1300, NULL, 'Lemari', 'Arkadia', NULL, '1', 1, NULL, 0, 'Furniture', 'Ruang Koordinator Gedung', 'baik', 'tersedia', NULL, '2025-10-08 08:15:10', '2025-10-08 08:15:10'),
(1301, NULL, 'Meja Coklat', NULL, NULL, '2', 2, NULL, 0, 'Furniture', 'Ruang Koordinator Gedung', 'baik', 'tersedia', NULL, '2025-10-08 08:15:10', '2025-10-08 08:15:10'),
(1302, NULL, 'Partisi', NULL, 'Dekranasda', '1', 1, NULL, 0, 'Furniture', 'Ruang Koordinator Gedung', 'baik', 'tersedia', NULL, '2025-10-08 08:15:10', '2025-10-08 08:15:10'),
(1303, NULL, 'Lemari 4 Laci', 'Venus Pro', NULL, '1', 1, NULL, 0, 'Furniture', 'Ruang Koordinator Gedung', 'baik', 'tersedia', NULL, '2025-10-08 08:15:10', '2025-10-08 08:15:10'),
(1304, NULL, 'Kursi', 'Informa', NULL, '2', 2, NULL, 0, 'Furniture', 'Ruang Koordinator Gedung', 'baik', 'tersedia', NULL, '2025-10-08 08:15:10', '2025-10-08 08:15:10'),
(1305, NULL, 'Kursi Beroda', 'Dacka', NULL, '1', 1, NULL, 0, 'Furniture', 'Ruang Koordinator Gedung', 'baik', 'tersedia', NULL, '2025-10-08 08:15:10', '2025-10-08 08:15:10'),
(1306, NULL, 'Kursi Besi Hijau', NULL, NULL, '1', 1, NULL, 0, 'Furniture', 'Ruang Koordinator Gedung', 'baik', 'tersedia', NULL, '2025-10-08 08:15:10', '2025-10-08 08:15:10'),
(1307, NULL, 'AC', 'Panasonic', NULL, '1', 1, NULL, 0, 'Elektronik / Pendingin Ruangan', 'Ruang Koordinator Gedung', 'baik', 'tersedia', NULL, '2025-10-08 08:15:10', '2025-10-08 08:15:10'),
(1308, NULL, 'Stop Kontak 4 Lubang', NULL, NULL, '2', 2, NULL, 0, 'Elektronik / Perlengkapan Listrik', 'Ruang Koordinator Gedung', 'baik', 'tersedia', NULL, '2025-10-08 08:15:10', '2025-10-08 08:15:10'),
(1309, NULL, 'Motor', 'Yamaha NMAX 2018', NULL, NULL, 0, NULL, 0, 'Kendaraan', 'Kendaraan', 'baik', 'tidak tersedia', NULL, '2025-10-08 08:15:11', '2025-10-08 08:15:11'),
(1310, NULL, 'Motor', 'Honda Vario 125 2019', NULL, NULL, 0, NULL, 0, 'Kendaraan', 'Kendaraan', 'baik', 'tidak tersedia', NULL, '2025-10-08 08:15:11', '2025-10-08 08:15:11'),
(1311, NULL, 'Mobil', 'Toyota Innova 2016', NULL, NULL, 0, NULL, 0, 'Kendaraan', 'Kendaraan', 'baik', 'tidak tersedia', NULL, '2025-10-08 08:15:11', '2025-10-08 08:15:11'),
(1312, NULL, 'Mobil', 'Suzuki Mega Carry 2018', NULL, NULL, 0, NULL, 0, 'Kendaraan', 'Kendaraan', 'baik', 'tidak tersedia', NULL, '2025-10-08 08:15:11', '2025-10-08 08:15:11'),
(1313, NULL, 'Apar', NULL, NULL, NULL, 0, NULL, 0, 'Keselamatan & Keamanan', 'Community Center', 'baik', 'tidak tersedia', NULL, '2025-10-08 08:15:11', '2025-10-08 08:15:11'),
(1314, NULL, 'Sofa Hitam Lipat', NULL, NULL, NULL, 0, NULL, 0, 'Furniture', 'Community Center', 'baik', 'tidak tersedia', NULL, '2025-10-08 08:15:11', '2025-10-08 08:15:11'),
(1315, NULL, 'Kursi Rotan', NULL, NULL, '2', 2, NULL, 0, 'Furniture', 'Community Center', 'baik', 'tersedia', NULL, '2025-10-08 08:15:11', '2025-10-08 08:15:11'),
(1316, NULL, 'Meja Rotan', NULL, NULL, NULL, 0, NULL, 0, 'Furniture', 'Community Center', 'baik', 'tidak tersedia', NULL, '2025-10-08 08:15:11', '2025-10-08 08:15:11'),
(1317, NULL, 'Sofa  ', 'Ikea Knopparp', NULL, NULL, 0, NULL, 0, 'Furniture', 'Community Center', 'baik', 'tidak tersedia', NULL, '2025-10-08 08:15:11', '2025-10-08 08:15:11'),
(1318, NULL, 'Meja Hitam Panjang', NULL, NULL, NULL, 0, NULL, 0, 'Furniture', 'Community Center', 'baik', 'tidak tersedia', NULL, '2025-10-08 08:15:11', '2025-10-08 08:15:11'),
(1319, NULL, 'Meja Lipat', NULL, NULL, NULL, 0, NULL, 0, 'Furniture', 'Community Center', 'baik', 'tidak tersedia', NULL, '2025-10-08 08:15:11', '2025-10-08 08:15:11'),
(1320, NULL, 'Kursi  ', NULL, NULL, NULL, 0, NULL, 0, 'Furniture', 'Community Center', 'baik', 'tidak tersedia', NULL, '2025-10-08 08:15:11', '2025-10-08 08:15:11'),
(1321, NULL, 'Kulkas ', NULL, NULL, NULL, 0, NULL, 0, 'Elektronik / Pendingin', 'Community Center', 'baik', 'tidak tersedia', NULL, '2025-10-08 08:15:11', '2025-10-08 08:15:11'),
(1322, NULL, 'TV ', 'Sony KD-65X750OH', NULL, NULL, 0, NULL, 0, 'Elektronik / TV', 'Community Center', 'baik', 'tidak tersedia', NULL, '2025-10-08 08:15:11', '2025-10-08 08:15:11'),
(1323, NULL, 'Bracket TV', NULL, NULL, NULL, 0, NULL, 0, 'Elektronik / Aksesoris TV', 'Community Center', 'baik', 'tidak tersedia', NULL, '2025-10-08 08:15:11', '2025-10-08 08:15:11'),
(1324, NULL, 'Mac Book All In One', NULL, NULL, NULL, 0, NULL, 0, 'Elektronik ', 'Community Center', 'baik', 'tidak tersedia', NULL, '2025-10-08 08:15:11', '2025-10-08 08:15:11'),
(1325, NULL, 'AC', 'Panasonic CS-YNIBAKJ', NULL, NULL, 0, NULL, 0, 'Elektronik / Pendingin Ruangan', 'Community Center', 'baik', 'tidak tersedia', NULL, '2025-10-08 08:15:11', '2025-10-08 08:19:46'),
(1326, NULL, 'Blower', NULL, NULL, NULL, 0, NULL, 0, 'Elektronik ', 'Community Center', 'baik', 'tidak tersedia', NULL, '2025-10-08 08:15:11', '2025-10-08 08:15:11'),
(1327, NULL, 'Monitor', 'Dell', 'BPPT', NULL, 0, NULL, 0, 'Elektronik / Monitor', 'Community Center', 'baik', 'tidak tersedia', NULL, '2025-10-08 08:15:11', '2025-10-08 08:15:11'),
(1328, NULL, 'Keyboard', 'Logitech', NULL, NULL, 0, NULL, 0, 'Elektronik / Aksesoris Komputer', 'Community Center', 'baik', 'tidak tersedia', NULL, '2025-10-08 08:15:11', '2025-10-08 08:15:11'),
(1329, NULL, 'PC All In One', 'Lenovo', NULL, NULL, 0, NULL, 0, 'Elektronik / Komputer', 'Community Center', 'baik', 'tidak tersedia', NULL, '2025-10-08 08:15:11', '2025-10-08 08:15:11'),
(1330, NULL, 'Kipas Angin', 'Advanced', NULL, NULL, 0, NULL, 0, 'Elektronik / Pendingin Ruangan', 'Community Center', 'baik', 'tidak tersedia', NULL, '2025-10-08 08:15:11', '2025-10-08 08:15:11'),
(1331, NULL, 'UPS', NULL, NULL, NULL, 0, NULL, 0, 'Elektronik / Komputer', 'Community Center', 'baik', 'tidak tersedia', NULL, '2025-10-08 08:15:11', '2025-10-08 08:15:11');

-- --------------------------------------------------------

--
-- Struktur dari tabel `fasilitas`
--

CREATE TABLE `fasilitas` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama` varchar(255) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `kapasitas` text DEFAULT NULL,
  `status` enum('tersedia','tidak tersedia','digunakan') NOT NULL DEFAULT 'tersedia',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `kategori_id` bigint(20) UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `fasilitas`
--

INSERT INTO `fasilitas` (`id`, `nama`, `deskripsi`, `kapasitas`, `status`, `created_at`, `updated_at`, `kategori_id`) VALUES
(3, 'Convention Hall', 'Merupakan suatu wadah yang dipergunakan oleh sekelompok orang untuk melakukan kegiatan dalam bidang tertentu sesuai jenis aktifitas', '500', 'tersedia', '2025-09-04 03:24:05', '2025-10-08 10:13:32', NULL),
(4, 'Pojok Kreatif', 'Ruangan yang kamu bisa gunakan untuk melakukan Meeting, tanpa harus merasa bosan, dengan berbagai warna dan juga fasilitas yang sangat mendukung, membantu kamu nyaman dan konsentrasi dalam melakukan pertemuan apapun.', '20', 'tersedia', '2025-09-04 03:24:43', '2025-09-04 03:24:43', NULL),
(5, 'Multimedia Room', 'Ruangan dimana terdapat berbagai peralatan komunikasi elektronik guna menunjang proses pembelajaran.', '50', 'tersedia', '2025-09-04 03:25:01', '2025-09-04 03:25:34', NULL),
(6, 'Class Room', 'Ruangan dalam bangunan Cimahi Techno Park, yang berfungsi sebagai tempat untuk kegiatan tatap muka dalam proses kegiatan belajar mengajar / pelatihan.', '100', 'tersedia', '2025-09-04 03:25:19', '2025-09-04 03:25:25', NULL),
(7, 'Gerai Produk dan Klinik Bisnis UMKM', 'Gerai produk hasil UMKM di Kota Cimahi, serta tempat konsultasi bisnis untuk UMKM.', '200', 'tersedia', '2025-09-04 03:26:14', '2025-09-04 03:26:14', NULL),
(8, 'Taman Fitness', 'Sebuah tempat yang disediakan untuk berbagai macam olahraga ringan', '20', 'tersedia', '2025-09-04 03:27:06', '2025-10-08 10:08:08', NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `kategori_fasilitas`
--

CREATE TABLE `kategori_fasilitas` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `kategori_fasilitas`
--

INSERT INTO `kategori_fasilitas` (`id`, `nama`, `created_at`, `updated_at`) VALUES
(1, 'Periklanan', '2025-08-31 07:32:57', '2025-09-17 04:02:20'),
(2, 'Arsitektur', '2025-08-31 07:32:57', '2025-09-17 04:02:30'),
(3, 'Pasar Barang Seni', '2025-08-31 07:32:58', '2025-09-17 04:02:40'),
(4, 'Kerajinan (Kriya)', '2025-09-04 03:27:39', '2025-09-17 04:02:52'),
(5, 'Desain', '2025-09-04 03:28:18', '2025-09-17 04:03:01'),
(6, 'Fashion', '2025-09-17 04:03:09', '2025-09-17 04:03:09'),
(7, 'Video, Film, dan Fotografi', '2025-09-17 04:03:18', '2025-09-17 04:03:18'),
(8, 'Permainan Interaktif (Game)', '2025-09-17 04:03:26', '2025-09-17 04:03:26'),
(9, 'Musik', '2025-09-17 04:03:34', '2025-09-17 04:03:34'),
(10, 'Seni Pertunjukan (Performing Arts)', '2025-09-17 04:03:42', '2025-09-17 04:03:42'),
(11, 'Penerbitan dan Percetakan', '2025-09-17 04:03:50', '2025-09-17 04:03:50'),
(12, 'Layanan Komputer dan Piranti Lunak', '2025-09-17 04:04:00', '2025-09-17 04:04:00'),
(13, 'Televisi dan Radio', '2025-09-17 04:04:13', '2025-09-17 04:04:13'),
(14, 'Riset dan Pengembangan (R&D)', '2025-09-17 04:04:27', '2025-09-17 04:04:27'),
(15, 'Kuliner', '2025-09-17 04:04:35', '2025-09-17 04:04:35'),
(16, 'Fotografi', '2025-09-17 04:04:43', '2025-09-17 04:04:43'),
(17, 'Aplikasi', '2025-09-17 04:04:52', '2025-09-17 04:04:52');

-- --------------------------------------------------------

--
-- Struktur dari tabel `kerusakan`
--

CREATE TABLE `kerusakan` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `fasilitas_id` bigint(20) UNSIGNED DEFAULT NULL,
  `asset_id` bigint(20) UNSIGNED DEFAULT NULL,
  `deskripsi` text NOT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `status` enum('diperbaiki','diproses','selesai') NOT NULL DEFAULT 'diproses',
  `diperbaiki_oleh` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '2025_08_29_172615_create_users_table', 1),
(2, '2025_08_29_172629_create_fasilitas_table', 1),
(3, '2025_08_29_172642_create_asset_table', 1),
(4, '2025_08_30_225125_create_kategori_fasilitas_table', 2),
(5, '2025_08_29_172717_create_kerusakan_table', 3),
(6, '2025_08_29_212921_create_peminjamanbarang_table', 4),
(7, '2025_08_31_033806_create_peminjaman_assets_table', 5),
(8, '2025_08_31_135040_create_peminjamanbarang_detail_table', 6);

-- --------------------------------------------------------

--
-- Struktur dari tabel `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `peminjaman`
--

CREATE TABLE `peminjaman` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `fasilitas_id` bigint(20) UNSIGNED NOT NULL,
  `nama_acara` varchar(255) NOT NULL,
  `kategori_id` bigint(20) UNSIGNED DEFAULT NULL,
  `asset_id` bigint(20) UNSIGNED DEFAULT NULL,
  `tanggal_mulai` date NOT NULL,
  `tanggal_selesai` date NOT NULL,
  `kondisi_awal` enum('baik','rusak') DEFAULT 'baik',
  `kondisi_akhir` enum('baik','rusak') DEFAULT 'baik',
  `foto_awal` varchar(255) DEFAULT NULL,
  `foto_akhir` varchar(255) DEFAULT NULL,
  `keterangan` text DEFAULT NULL,
  `deskripsi` text DEFAULT NULL,
  `status` enum('digunakan','pending','disetujui','selesai','ditolak') NOT NULL DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `peminjaman`
--

INSERT INTO `peminjaman` (`id`, `user_id`, `fasilitas_id`, `nama_acara`, `kategori_id`, `asset_id`, `tanggal_mulai`, `tanggal_selesai`, `kondisi_awal`, `kondisi_akhir`, `foto_awal`, `foto_akhir`, `keterangan`, `deskripsi`, `status`, `created_at`, `updated_at`) VALUES
(25, 5, 3, 'sdafsdf', 13, NULL, '2025-10-09', '2025-10-10', 'baik', 'baik', NULL, NULL, NULL, 'asdsadas', 'selesai', '2025-10-08 10:09:24', '2025-10-08 10:13:32');

-- --------------------------------------------------------

--
-- Struktur dari tabel `peminjamanbarang`
--

CREATE TABLE `peminjamanbarang` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `asset_id` bigint(20) UNSIGNED DEFAULT NULL,
  `nama_peminjam` varchar(255) DEFAULT NULL,
  `tanggal_pinjam` date NOT NULL,
  `tanggal_kembali` date DEFAULT NULL,
  `tanggal_diterima` date DEFAULT NULL,
  `kondisi_awal` enum('baik','rusak') DEFAULT 'baik',
  `kondisi_akhir` enum('baik','rusak') DEFAULT 'baik',
  `foto_awal` varchar(255) DEFAULT NULL,
  `foto_akhir` varchar(255) DEFAULT NULL,
  `status` enum('dipinjam','pending','disetujui','ditolak','dikembalikan') NOT NULL DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `peminjamanbarang_detail`
--

CREATE TABLE `peminjamanbarang_detail` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `peminjamanbarang_id` bigint(20) UNSIGNED NOT NULL,
  `asset_id` bigint(20) UNSIGNED NOT NULL,
  `jumlah` int(11) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `peminjaman_assets`
--

CREATE TABLE `peminjaman_assets` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `peminjaman_ruangan_id` bigint(20) UNSIGNED NOT NULL,
  `asset_id` bigint(20) UNSIGNED NOT NULL,
  `jumlah` int(11) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `peminjaman_assets`
--

INSERT INTO `peminjaman_assets` (`id`, `user_id`, `peminjaman_ruangan_id`, `asset_id`, `jumlah`, `created_at`, `updated_at`) VALUES
(33, 5, 25, 903, 1, '2025-10-08 10:09:24', '2025-10-08 10:09:24');

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `username` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `nik` varchar(16) NOT NULL,
  `alamat` text NOT NULL,
  `no_hp` varchar(15) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','staff','user','pengelola') NOT NULL DEFAULT 'user',
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `username`, `name`, `nik`, `alamat`, `no_hp`, `email`, `email_verified_at`, `password`, `role`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'admin1', 'Admin', '1234567890123456', 'Jl. Merdeka No.1, Kota Contoh', '081234567890', 'admin@example.com', NULL, '$2y$12$vduE5Eif6HJE5lLWUTc2DeLx13MuiymkWASwmF1eZIyy.nOp0QaBy', 'admin', NULL, '2025-08-31 07:32:50', '2025-09-03 22:23:20'),
(2, 'user1', 'User Contoh', '6543210987654321', 'Jl. Contoh No.2, Kota Contoh', '089876543210', 'user@example.com', NULL, '$2y$12$3o1L3HnYTYvWER8gW454HOvednNMvuGeMALYXc.1cRYrlB8ZwxNZO', 'user', NULL, '2025-08-31 07:32:51', '2025-08-31 07:32:51'),
(4, 'asepkarbu', 'asep', '1', 'asda', '11', 'asepkarbu@gmail.com', NULL, '$2y$12$xJ1Xvt3hOoJpwbdKKqr18.oS3EH9AzREgBSSo1TNHL82ywWuBv442', 'staff', NULL, '2025-09-01 02:03:19', '2025-09-01 02:03:19'),
(5, 'wawan', 'wawan', '123214', 'jl.wakanda', '089833243223', 'wawan@gmail.com', NULL, '$2y$12$MvoecF91BDp96Dmb0RyAqelg3z4nmtNtBpsBCHmoCF5YyHMWxnIQy', 'user', NULL, '2025-09-01 03:30:03', '2025-09-01 03:30:03'),
(11, 'pratama', 'azrack pratama', '232132131', 'jl.wakanda', '089833243223', 'tama@gmail.com', NULL, '$2y$12$ECwCW/ZmDDUuxZ4JIu1tvO5N5CVpIR0Ci8NOOd3cMl6Zmsp0MuEcy', 'pengelola', NULL, '2025-10-01 19:54:48', '2025-10-01 19:54:48'),
(12, 'schultz.vincenza', 'Test User', '8471547957691559', '4407 Eda Landing\nBreanneview, VA 84344-4963', '+1.469.562.1821', 'test@example.com', '2025-10-08 10:33:23', '$2y$12$OwwrOjV7rJM10Ylprd95yuACDEiawd5CBVDcMYg1KBMvn.4m9H./C', 'user', 'jQz8NYE59y', '2025-10-08 10:33:23', '2025-10-08 10:33:23');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `assets`
--
ALTER TABLE `assets`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `fasilitas`
--
ALTER TABLE `fasilitas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fasilitas_kategori_id_foreign` (`kategori_id`);

--
-- Indeks untuk tabel `kategori_fasilitas`
--
ALTER TABLE `kategori_fasilitas`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `kerusakan`
--
ALTER TABLE `kerusakan`
  ADD PRIMARY KEY (`id`),
  ADD KEY `kerusakan_user_id_foreign` (`user_id`),
  ADD KEY `kerusakan_fasilitas_id_foreign` (`fasilitas_id`),
  ADD KEY `kerusakan_asset_id_foreign` (`asset_id`);

--
-- Indeks untuk tabel `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indeks untuk tabel `peminjaman`
--
ALTER TABLE `peminjaman`
  ADD PRIMARY KEY (`id`),
  ADD KEY `peminjaman_user_id_foreign` (`user_id`),
  ADD KEY `peminjaman_fasilitas_id_foreign` (`fasilitas_id`);

--
-- Indeks untuk tabel `peminjamanbarang`
--
ALTER TABLE `peminjamanbarang`
  ADD PRIMARY KEY (`id`),
  ADD KEY `peminjamanbarang_user_id_foreign` (`user_id`),
  ADD KEY `peminjamanbarang_assets_id_foreign` (`asset_id`);

--
-- Indeks untuk tabel `peminjamanbarang_detail`
--
ALTER TABLE `peminjamanbarang_detail`
  ADD PRIMARY KEY (`id`),
  ADD KEY `peminjamanbarang_detail_peminjamanbarang_id_foreign` (`peminjamanbarang_id`),
  ADD KEY `peminjamanbarang_detail_asset_id_foreign` (`asset_id`);

--
-- Indeks untuk tabel `peminjaman_assets`
--
ALTER TABLE `peminjaman_assets`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `peminjaman_assets_peminjaman_ruangan_id_asset_id_unique` (`peminjaman_ruangan_id`,`asset_id`),
  ADD KEY `peminjaman_assets_user_id_foreign` (`user_id`),
  ADD KEY `peminjaman_assets_asset_id_foreign` (`asset_id`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_username_unique` (`username`),
  ADD UNIQUE KEY `users_nik_unique` (`nik`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `assets`
--
ALTER TABLE `assets`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1334;

--
-- AUTO_INCREMENT untuk tabel `fasilitas`
--
ALTER TABLE `fasilitas`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT untuk tabel `kategori_fasilitas`
--
ALTER TABLE `kategori_fasilitas`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT untuk tabel `kerusakan`
--
ALTER TABLE `kerusakan`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT untuk tabel `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT untuk tabel `peminjaman`
--
ALTER TABLE `peminjaman`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT untuk tabel `peminjamanbarang`
--
ALTER TABLE `peminjamanbarang`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT untuk tabel `peminjamanbarang_detail`
--
ALTER TABLE `peminjamanbarang_detail`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=57;

--
-- AUTO_INCREMENT untuk tabel `peminjaman_assets`
--
ALTER TABLE `peminjaman_assets`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=34;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `fasilitas`
--
ALTER TABLE `fasilitas`
  ADD CONSTRAINT `fasilitas_kategori_id_foreign` FOREIGN KEY (`kategori_id`) REFERENCES `kategori_fasilitas` (`id`) ON DELETE SET NULL;

--
-- Ketidakleluasaan untuk tabel `kerusakan`
--
ALTER TABLE `kerusakan`
  ADD CONSTRAINT `kerusakan_asset_id_foreign` FOREIGN KEY (`asset_id`) REFERENCES `assets` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `kerusakan_fasilitas_id_foreign` FOREIGN KEY (`fasilitas_id`) REFERENCES `fasilitas` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `kerusakan_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `peminjaman`
--
ALTER TABLE `peminjaman`
  ADD CONSTRAINT `peminjaman_fasilitas_id_foreign` FOREIGN KEY (`fasilitas_id`) REFERENCES `fasilitas` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `peminjaman_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `peminjamanbarang`
--
ALTER TABLE `peminjamanbarang`
  ADD CONSTRAINT `peminjamanbarang_assets_id_foreign` FOREIGN KEY (`asset_id`) REFERENCES `assets` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `peminjamanbarang_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `peminjamanbarang_detail`
--
ALTER TABLE `peminjamanbarang_detail`
  ADD CONSTRAINT `peminjamanbarang_detail_asset_id_foreign` FOREIGN KEY (`asset_id`) REFERENCES `assets` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `peminjamanbarang_detail_peminjamanbarang_id_foreign` FOREIGN KEY (`peminjamanbarang_id`) REFERENCES `peminjamanbarang` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `peminjaman_assets`
--
ALTER TABLE `peminjaman_assets`
  ADD CONSTRAINT `peminjaman_assets_asset_id_foreign` FOREIGN KEY (`asset_id`) REFERENCES `assets` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `peminjaman_assets_peminjaman_ruangan_id_foreign` FOREIGN KEY (`peminjaman_ruangan_id`) REFERENCES `peminjaman` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `peminjaman_assets_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
