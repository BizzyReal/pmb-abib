-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 21 Apr 2026 pada 08.33
-- Versi server: 10.4.27-MariaDB
-- Versi PHP: 8.2.0

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `universitas_pmb`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `biodata_camaba`
--

CREATE TABLE `biodata_camaba` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `jurusan_id` int(11) DEFAULT NULL,
  `nama_lengkap` varchar(100) NOT NULL,
  `nik` varchar(20) DEFAULT NULL,
  `tempat_lahir` varchar(50) NOT NULL,
  `tanggal_lahir` date DEFAULT NULL,
  `jenis_kelamin` enum('L','P') NOT NULL,
  `alamat` text NOT NULL,
  `no_hp` varchar(15) NOT NULL,
  `asal_sekolah` varchar(100) NOT NULL,
  `tahun_lulus` int(4) NOT NULL,
  `nama_ortu` varchar(100) NOT NULL,
  `pekerjaan_ortu` varchar(50) DEFAULT NULL,
  `foto_path` varchar(255) DEFAULT NULL,
  `status_verifikasi` enum('pending','verified','rejected') DEFAULT 'pending',
  `verified_at` datetime DEFAULT NULL,
  `verified_by` int(11) DEFAULT NULL,
  `tanggal_daftar` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `biodata_camaba`
--

INSERT INTO `biodata_camaba` (`id`, `user_id`, `jurusan_id`, `nama_lengkap`, `nik`, `tempat_lahir`, `tanggal_lahir`, `jenis_kelamin`, `alamat`, `no_hp`, `asal_sekolah`, `tahun_lulus`, `nama_ortu`, `pekerjaan_ortu`, `foto_path`, `status_verifikasi`, `verified_at`, `verified_by`, `tanggal_daftar`) VALUES
(6, 11, 4, 'ahha', '1919191919191919', 'Cirebon', '2005-06-07', 'L', 'KP. JEMBATAN', '081387221775', 'SMKN 65 JAKARTA', 2025, 'uhhu', 'buruh', NULL, 'verified', '2026-03-28 05:03:20', 1, '2026-03-27 21:34:34'),
(7, 12, 1, 'akal', '5555555555555555', 'jakarta', '2024-02-15', 'L', 'adalah', '0895411929294', 'ciamis', 2024, 'walid', 'buruh', NULL, 'verified', '2026-03-28 21:32:29', 1, '2026-03-27 23:13:05'),
(8, 13, 1, 'etam', '555555555555554', 'condet', '2008-06-20', 'L', 'KP. JEMBATAN', '081387221770', 'palat', 2023, 'adul', 'buruh', NULL, 'verified', '2026-03-28 21:20:44', 1, '2026-03-28 09:33:22'),
(9, 14, 4, 'wah', '1919191919191911', 'waduk', '2019-06-10', 'L', 'KP. JEMBATAN', '081387221777', 'di', 2020, 'paler', 'buruh', NULL, 'verified', '2026-03-28 21:32:31', 1, '2026-03-28 14:30:00'),
(10, 15, 4, 'bersin', '5555555555555557', 'wadalah', '2008-02-20', 'L', 'KP. JEMBATAN', '081387221776', 'ho', 2021, 'loh', 'buruh', NULL, 'verified', '2026-03-29 01:13:19', 1, '2026-03-28 16:08:54'),
(11, 16, 1, 'au', '5555555555555559', 'CIREBON', '2026-03-04', 'L', 'KP. JEMBATAN', '081387221772', 'ciamis', 2019, 'walid', 'buruh', NULL, 'verified', '2026-03-29 05:51:29', 1, '2026-03-28 22:41:18');

-- --------------------------------------------------------

--
-- Struktur dari tabel `daftar_ulang`
--

CREATE TABLE `daftar_ulang` (
  `id` int(11) NOT NULL,
  `biodata_id` int(11) NOT NULL,
  `tanggal_daftar_ulang` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` enum('pending','approved') DEFAULT 'pending',
  `nim` varchar(20) DEFAULT NULL,
  `tanggal_approved` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `daftar_ulang`
--

INSERT INTO `daftar_ulang` (`id`, `biodata_id`, `tanggal_daftar_ulang`, `status`, `nim`, `tanggal_approved`) VALUES
(1, 6, '2026-03-27 23:03:04', 'approved', '123456', '2026-03-27 23:10:48'),
(2, 10, '2026-03-28 19:40:14', 'approved', '123455', '2026-03-28 20:37:55'),
(3, 11, '2026-03-28 23:04:32', 'approved', '121212', '2026-03-28 23:04:55');

-- --------------------------------------------------------

--
-- Struktur dari tabel `hasil_ujian`
--

CREATE TABLE `hasil_ujian` (
  `id` int(11) NOT NULL,
  `biodata_id` int(11) NOT NULL,
  `jurusan_id` int(11) DEFAULT NULL,
  `token_id` int(11) NOT NULL,
  `jumlah_soal` int(11) NOT NULL,
  `jawaban_benar` int(11) NOT NULL,
  `jawaban_salah` int(11) NOT NULL,
  `nilai` decimal(5,2) NOT NULL,
  `status` enum('lulus','tidak_lulus') NOT NULL,
  `waktu_mulai` timestamp NOT NULL DEFAULT current_timestamp(),
  `waktu_selesai` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `hasil_ujian`
--

INSERT INTO `hasil_ujian` (`id`, `biodata_id`, `jurusan_id`, `token_id`, `jumlah_soal`, `jawaban_benar`, `jawaban_salah`, `nilai`, `status`, `waktu_mulai`, `waktu_selesai`) VALUES
(1, 6, 4, 1, 20, 13, 3, '70.59', 'lulus', '2026-03-27 22:32:26', '2026-03-27 22:35:28'),
(2, 8, 1, 2, 20, 13, 2, '66.67', 'tidak_lulus', '2026-03-28 14:22:07', '2026-03-28 14:24:00'),
(3, 10, 4, 4, 20, 16, 3, '80.28', 'lulus', '2026-03-28 18:38:41', '2026-03-28 18:44:29'),
(4, 11, 1, 5, 20, 14, 0, '72.06', 'lulus', '2026-03-28 22:56:32', '2026-03-28 23:04:12');

-- --------------------------------------------------------

--
-- Struktur dari tabel `jawaban_camaba`
--

CREATE TABLE `jawaban_camaba` (
  `id` int(11) NOT NULL,
  `hasil_ujian_id` int(11) NOT NULL,
  `soal_id` int(11) NOT NULL,
  `jawaban_pilihan` enum('a','b','c','d') DEFAULT NULL,
  `status` enum('benar','salah') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `jawaban_camaba`
--

INSERT INTO `jawaban_camaba` (`id`, `hasil_ujian_id`, `soal_id`, `jawaban_pilihan`, `status`) VALUES
(1, 1, 6, 'a', 'benar'),
(2, 1, 15, 'a', 'benar'),
(3, 1, 19, 'c', 'benar'),
(4, 1, 9, 'c', 'benar'),
(5, 1, 18, 'b', 'benar'),
(6, 1, 17, 'b', 'benar'),
(7, 1, 10, 'b', 'benar'),
(8, 1, 12, NULL, 'salah'),
(9, 1, 16, NULL, 'salah'),
(10, 1, 14, 'a', 'salah'),
(11, 1, 25, 'd', 'benar'),
(12, 1, 2, 'b', 'benar'),
(13, 1, 26, 'c', 'salah'),
(14, 1, 1, 'a', 'benar'),
(15, 1, 4, 'a', 'benar'),
(16, 1, 23, 'c', 'salah'),
(17, 1, 22, NULL, 'salah'),
(18, 1, 7, NULL, 'salah'),
(19, 1, 21, 'b', 'benar'),
(20, 1, 3, 'b', 'benar'),
(21, 2, 20, NULL, 'salah'),
(22, 2, 19, 'c', 'benar'),
(23, 2, 18, 'b', 'benar'),
(24, 2, 26, 'c', 'salah'),
(25, 2, 14, NULL, 'salah'),
(26, 2, 3, 'b', 'benar'),
(27, 2, 6, NULL, 'salah'),
(28, 2, 23, NULL, 'salah'),
(29, 2, 5, 'b', 'benar'),
(30, 2, 11, 'a', 'benar'),
(31, 2, 7, 'a', 'benar'),
(32, 2, 17, 'b', 'benar'),
(33, 2, 13, 'b', 'benar'),
(34, 2, 15, 'a', 'benar'),
(35, 2, 24, 'a', 'benar'),
(36, 2, 12, 'c', 'salah'),
(37, 2, 10, 'b', 'benar'),
(38, 2, 22, NULL, 'salah'),
(39, 2, 1, 'a', 'benar'),
(40, 2, 25, 'd', 'benar'),
(41, 3, 16, 'b', 'benar'),
(42, 3, 24, 'a', 'benar'),
(43, 3, 2, 'b', 'benar'),
(44, 3, 15, 'a', 'benar'),
(45, 3, 5, 'b', 'benar'),
(46, 3, 23, 'd', 'salah'),
(47, 3, 3, 'b', 'benar'),
(48, 3, 18, 'b', 'benar'),
(49, 3, 26, 'c', 'salah'),
(50, 3, 6, 'a', 'benar'),
(51, 3, 12, 'c', 'salah'),
(52, 3, 13, 'b', 'benar'),
(53, 3, 19, NULL, 'salah'),
(54, 3, 4, 'a', 'benar'),
(55, 3, 1, 'a', 'benar'),
(56, 3, 20, 'c', 'benar'),
(57, 3, 14, 'b', 'benar'),
(58, 3, 21, 'b', 'benar'),
(59, 3, 25, 'd', 'benar'),
(60, 3, 17, 'b', 'benar'),
(61, 4, 16, 'b', 'benar'),
(62, 4, 19, NULL, 'salah'),
(63, 4, 9, 'c', 'benar'),
(64, 4, 12, 'b', 'benar'),
(65, 4, 4, NULL, 'salah'),
(66, 4, 6, NULL, 'salah'),
(67, 4, 7, 'a', 'benar'),
(68, 4, 21, 'b', 'benar'),
(69, 4, 20, 'c', 'benar'),
(70, 4, 25, 'd', 'benar'),
(71, 4, 17, 'b', 'benar'),
(72, 4, 1, 'a', 'benar'),
(73, 4, 22, NULL, 'salah'),
(74, 4, 15, 'a', 'benar'),
(75, 4, 24, 'a', 'benar'),
(76, 4, 8, 'b', 'benar'),
(77, 4, 3, 'b', 'benar'),
(78, 4, 2, NULL, 'salah'),
(79, 4, 18, 'b', 'benar'),
(80, 4, 13, NULL, 'salah');

-- --------------------------------------------------------

--
-- Struktur dari tabel `jurusan`
--

CREATE TABLE `jurusan` (
  `id` int(11) NOT NULL,
  `kode_jurusan` varchar(10) NOT NULL,
  `nama_jurusan` varchar(100) NOT NULL,
  `kuota` int(11) DEFAULT 50,
  `jumlah_soal` int(11) DEFAULT 20,
  `waktu_ujian` int(11) DEFAULT 120,
  `passing_grade` int(11) DEFAULT 70,
  `aktif` enum('1','0') DEFAULT '1',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `jurusan`
--

INSERT INTO `jurusan` (`id`, `kode_jurusan`, `nama_jurusan`, `kuota`, `jumlah_soal`, `waktu_ujian`, `passing_grade`, `aktif`, `created_at`) VALUES
(1, 'RPL', 'Rekayasa Perangkat Lunak', 100, 20, 120, 70, '1', '2026-02-07 18:05:17'),
(2, 'SI', 'Sistem Informasi', 80, 20, 120, 70, '1', '2026-02-07 18:05:17'),
(3, 'TI', 'Teknik Informatika', 120, 20, 120, 70, '1', '2026-02-07 18:05:17'),
(4, 'AI', 'Artificial Intelligence', 60, 20, 120, 70, '1', '2026-02-07 18:05:17');

-- --------------------------------------------------------

--
-- Struktur dari tabel `jurusan_mapel`
--

CREATE TABLE `jurusan_mapel` (
  `id` int(11) NOT NULL,
  `jurusan_id` int(11) NOT NULL,
  `mapel_id` int(11) NOT NULL,
  `jumlah_soal` int(11) DEFAULT 5
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `jurusan_mapel`
--

INSERT INTO `jurusan_mapel` (`id`, `jurusan_id`, `mapel_id`, `jumlah_soal`) VALUES
(1, 1, 1, 4),
(2, 1, 2, 3),
(3, 1, 3, 3),
(4, 1, 4, 5),
(5, 1, 5, 5),
(6, 2, 1, 4),
(7, 2, 2, 4),
(8, 2, 3, 4),
(9, 2, 4, 4),
(10, 2, 6, 4),
(11, 3, 1, 5),
(12, 3, 4, 5),
(13, 3, 5, 5),
(14, 3, 6, 5),
(15, 4, 1, 5),
(16, 4, 3, 5),
(17, 4, 4, 5),
(18, 4, 5, 5);

-- --------------------------------------------------------

--
-- Struktur dari tabel `krs`
--

CREATE TABLE `krs` (
  `id` int(11) NOT NULL,
  `mahasiswa_id` int(11) NOT NULL,
  `mata_kuliah_id` int(11) NOT NULL,
  `semester` int(11) NOT NULL,
  `status` enum('aktif','batal') DEFAULT 'aktif'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `mapel`
--

CREATE TABLE `mapel` (
  `id` int(11) NOT NULL,
  `kode_mapel` varchar(10) NOT NULL,
  `nama_mapel` varchar(100) NOT NULL,
  `bobot_nilai` int(11) DEFAULT 1,
  `aktif` enum('1','0') DEFAULT '1',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `mapel`
--

INSERT INTO `mapel` (`id`, `kode_mapel`, `nama_mapel`, `bobot_nilai`, `aktif`, `created_at`) VALUES
(1, 'MTK', 'Matematika', 3, '1', '2026-02-07 18:05:18'),
(2, 'BIN', 'Bahasa Indonesia', 2, '1', '2026-02-07 18:05:18'),
(3, 'BIG', 'Bahasa Inggris', 2, '1', '2026-02-07 18:05:18'),
(4, 'LOG', 'Logika', 4, '1', '2026-02-07 18:05:18'),
(5, 'ALG', 'Algoritma', 4, '1', '2026-02-07 18:05:18'),
(6, 'PD', 'Pemrograman Dasar', 5, '1', '2026-02-07 18:05:18');

-- --------------------------------------------------------

--
-- Struktur dari tabel `mata_kuliah`
--

CREATE TABLE `mata_kuliah` (
  `id` int(11) NOT NULL,
  `kode` varchar(10) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `sks` int(11) NOT NULL,
  `semester` int(11) NOT NULL,
  `dosen` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `mata_kuliah`
--

INSERT INTO `mata_kuliah` (`id`, `kode`, `nama`, `sks`, `semester`, `dosen`) VALUES
(1, 'MK001', 'Pemrograman Web', 3, 1, 'Dr. Ahmad'),
(2, 'MK002', 'Basis Data', 3, 1, 'Dr. Siti'),
(3, 'MK003', 'Matematika Diskrit', 2, 1, 'Prof. Budi');

-- --------------------------------------------------------

--
-- Struktur dari tabel `pengumuman`
--

CREATE TABLE `pengumuman` (
  `id` int(11) NOT NULL,
  `judul` varchar(200) NOT NULL,
  `isi` text NOT NULL,
  `tipe` enum('umum','penting','jadwal') DEFAULT 'umum',
  `created_by` int(11) NOT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `soal_ujian`
--

CREATE TABLE `soal_ujian` (
  `id` int(11) NOT NULL,
  `mapel_id` int(11) DEFAULT NULL,
  `jurusan_id` int(11) DEFAULT NULL,
  `pertanyaan` text NOT NULL,
  `pilihan_a` text NOT NULL,
  `pilihan_b` text NOT NULL,
  `pilihan_c` text NOT NULL,
  `pilihan_d` text NOT NULL,
  `jawaban_benar` enum('a','b','c','d') NOT NULL,
  `poin` int(11) DEFAULT 1,
  `aktif` enum('1','0') DEFAULT '1',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `soal_ujian`
--

INSERT INTO `soal_ujian` (`id`, `mapel_id`, `jurusan_id`, `pertanyaan`, `pilihan_a`, `pilihan_b`, `pilihan_c`, `pilihan_d`, `jawaban_benar`, `poin`, `aktif`, `created_at`) VALUES
(1, 4, NULL, 'siapa aku?', 'abib', 'epan', 'setu', 'hamka', 'a', 10, '1', '2026-03-27 19:00:19'),
(2, 1, NULL, 'Hasil dari 2 + 3 × 4 adalah...', '20', '14', '24', '12', 'b', 3, '1', '2026-03-27 22:12:32'),
(3, 1, NULL, 'Jika x + 5 = 12, maka nilai x adalah...', '5', '7', '17', '12', 'b', 3, '1', '2026-03-27 22:12:32'),
(4, 1, NULL, 'Luas persegi dengan sisi 7 cm adalah...', '49 cm²', '28 cm²', '14 cm²', '56 cm²', 'a', 3, '1', '2026-03-27 22:12:32'),
(5, 1, NULL, 'Nilai dari 5³ adalah...', '15', '125', '25', '625', 'b', 3, '1', '2026-03-27 22:12:32'),
(6, 1, NULL, 'Bentuk sederhana dari 8/12 adalah...', '2/3', '4/6', '3/4', '1/2', 'a', 3, '1', '2026-03-27 22:12:32'),
(7, 2, NULL, 'Kata baku dari \"ijin\" adalah...', 'izin', 'ijin', 'idzin', 'ijin', 'a', 2, '1', '2026-03-27 22:12:32'),
(8, 2, NULL, 'Sinonim dari kata \"cerdas\" adalah...', 'bodoh', 'pintar', 'lambat', 'rajin', 'b', 2, '1', '2026-03-27 22:12:32'),
(9, 2, NULL, 'Kalimat yang menggunakan kata tanya \"mengapa\" bertujuan untuk menanyakan...', 'tempat', 'waktu', 'sebab', 'cara', 'c', 2, '1', '2026-03-27 22:12:32'),
(10, 2, NULL, 'Contoh kalimat pasif adalah...', 'Aku membaca buku', 'Buku dibaca olehku', 'Buku itu milikku', 'Aku membeli buku', 'b', 2, '1', '2026-03-27 22:12:32'),
(11, 2, NULL, 'Pantun termasuk jenis puisi...', 'lama', 'baru', 'bebas', 'modern', 'a', 2, '1', '2026-03-27 22:12:32'),
(12, 3, NULL, 'What is the past tense of \"go\"?', 'goed', 'went', 'gone', 'goes', 'b', 2, '1', '2026-03-27 22:12:32'),
(13, 3, NULL, 'Which one is a fruit?', 'carrot', 'apple', 'potato', 'spinach', 'b', 2, '1', '2026-03-27 22:12:32'),
(14, 3, NULL, 'Choose the correct sentence: She ___ to school every day.', 'go', 'goes', 'going', 'gone', 'b', 2, '1', '2026-03-27 22:12:32'),
(15, 3, NULL, 'The opposite of \"cheap\" is...', 'expensive', 'affordable', 'low', 'costly', 'a', 2, '1', '2026-03-27 22:12:32'),
(16, 3, NULL, 'How do you say \"selamat pagi\" in English?', 'Good afternoon', 'Good morning', 'Good evening', 'Good night', 'b', 2, '1', '2026-03-27 22:12:32'),
(17, 4, NULL, 'Jika semua A adalah B, dan beberapa B adalah C, maka...', 'Semua A adalah C', 'Beberapa A adalah C', 'Tidak ada A yang C', 'Semua C adalah A', 'b', 4, '1', '2026-03-27 22:12:33'),
(18, 4, NULL, 'Pernyataan \"Jika hari hujan maka jalan basah\". Jika jalan tidak basah, maka...', 'Hari hujan', 'Hari tidak hujan', 'Jalan basah', 'Tidak dapat disimpulkan', 'b', 4, '1', '2026-03-27 22:12:33'),
(19, 4, NULL, 'Manakah yang merupakan bilangan prima?', '4', '6', '7', '9', 'c', 4, '1', '2026-03-27 22:12:33'),
(20, 4, NULL, 'Jika 2x = 8, maka x = ...', '2', '3', '4', '5', 'c', 4, '1', '2026-03-27 22:12:33'),
(21, 4, NULL, 'Dalam deret angka: 2, 4, 8, 16, ... angka berikutnya adalah...', '24', '32', '30', '64', 'b', 4, '1', '2026-03-27 22:12:33'),
(22, 5, NULL, 'Algoritma adalah...', 'Urutan langkah-langkah logis untuk memecahkan masalah', 'Bahasa pemrograman', 'Perangkat keras komputer', 'Sistem operasi', 'a', 4, '1', '2026-03-27 22:12:33'),
(23, 5, NULL, 'Struktur data yang menggunakan prinsip LIFO (Last In First Out) adalah...', 'Queue', 'Stack', 'Array', 'Linked List', 'b', 4, '1', '2026-03-27 22:12:33'),
(24, 5, NULL, 'Apa kepanjangan dari HTML?', 'Hyper Text Markup Language', 'High Text Markup Language', 'Hyper Transfer Markup Language', 'Home Tool Markup Language', 'a', 4, '1', '2026-03-27 22:12:33'),
(25, 5, NULL, 'Bahasa pemrograman yang paling umum digunakan untuk pengembangan web adalah...', 'C++', 'Java', 'Python', 'JavaScript', 'd', 4, '1', '2026-03-27 22:12:33'),
(26, 5, NULL, 'Apa yang dimaksud dengan \"debugging\"?', 'Proses menulis kode', 'Proses menghapus error', 'Proses menjalankan program', 'Proses menguji program', 'b', 4, '1', '2026-03-27 22:12:33');

-- --------------------------------------------------------

--
-- Struktur dari tabel `token_ujian`
--

CREATE TABLE `token_ujian` (
  `id` int(11) NOT NULL,
  `biodata_id` int(11) NOT NULL,
  `token` varchar(20) NOT NULL,
  `digunakan` enum('0','1') DEFAULT '0',
  `tanggal_dibuat` timestamp NOT NULL DEFAULT current_timestamp(),
  `tanggal_digunakan` timestamp NULL DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `token_ujian`
--

INSERT INTO `token_ujian` (`id`, `biodata_id`, `token`, `digunakan`, `tanggal_dibuat`, `tanggal_digunakan`, `created_at`) VALUES
(1, 6, '6CXPJATH79', '1', '2026-03-27 22:17:54', '2026-03-27 22:35:28', '2026-03-28 05:17:54'),
(2, 8, 'BYS6NTZC78', '1', '2026-03-28 14:21:30', '2026-03-28 14:24:00', '2026-03-28 21:21:30'),
(3, 9, 'X0CNEHYQFL', '0', '2026-03-28 14:32:47', NULL, '2026-03-28 21:32:47'),
(4, 10, '8UZ4WF3MG9', '1', '2026-03-28 18:13:36', '2026-03-28 18:44:29', '2026-03-29 01:13:36'),
(5, 11, 'ISRAPG0QJV', '1', '2026-03-28 22:56:14', '2026-03-28 23:04:12', '2026-03-29 05:56:14');

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `email` varchar(100) NOT NULL,
  `role` enum('admin','camaba','mahasiswa') DEFAULT 'camaba',
  `status` enum('active','inactive') DEFAULT 'active',
  `last_login` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `email`, `role`, `status`, `last_login`, `created_at`) VALUES
(1, 'admin', '$2a$12$mZrJHAmYa5pZGQRYxZoak.WzZ1z8KOQhki.5IyhHiAXkL8Y0yuU6K', 'admin@universitas.ac.id', 'admin', 'active', '2026-03-29 06:04:43', '2026-02-05 07:08:44'),
(2, 'iya', '$2y$10$gBijwRbYePyoDxc8lz2DHuDF9vdfzqQB31PN41poNGtxxkQznRpIe', 'iya@gmail.com', 'camaba', 'active', NULL, '2026-02-05 07:41:18'),
(4, 'aduh', '$2y$10$s/MXeNu6ugy4rJ0SxF2.iOazWxYmia1CqMNHdn6JxEZdhGYkkJ6ZO', 'aduh@gmail.com', 'camaba', 'active', NULL, '2026-02-07 16:33:39'),
(5, 'epan', '$2y$10$eHqJz7g.dCt9fUD4wviHfu.5ZrnOBhbsYT.xfKFHOSjqqxdMI8HEW', 'epan@gmail.com', 'camaba', 'active', NULL, '2026-02-07 20:59:38'),
(6, 'udin', '$2y$10$7RhNLPM4UMu7qUUkjLLir.7UsZR5KJhvDmgVra/hxNf7SRAhD/LAi', 'udin@gmail.com', 'camaba', 'active', NULL, '2026-02-09 11:15:14'),
(7, 'mas', '$2y$10$aIL1i15fDhmVVJUnqcpWmutPQd2YgB/OWl0Eylqe0yJoinTBXaKQG', 'mas@gmail.com', 'camaba', 'active', NULL, '2026-03-27 07:45:06'),
(8, 'akulah', '$2y$10$Qi.VbX/IGYb90POk8KuIfOSF78Nh8CZ9uTVHKpYG10Dy/GNvZX3Z6', 'aku@gmail.com', 'camaba', 'active', NULL, '2026-03-27 08:50:15'),
(9, 'saya', '$2y$10$GfO0G6.kUNJEoY4c0fEli.nxibXtTkQcCBfEmwWvkgIhBMEogr7Pa', 'saya@gmail.com', 'camaba', 'active', '2026-03-28 02:22:29', '2026-03-27 09:03:06'),
(10, 'aman', '$2y$10$HcWIWrEyX2L2WoSMXnKt7.o6DPRZqGZ5rf4wTftZf0K.SrLxnz3Jy', 'aman@gmail.com', 'camaba', 'active', NULL, '2026-03-27 21:31:02'),
(11, 'ahha', '$2y$10$GxhClossfKt8q0.jCCYn1uCjSqib2Mm9ZLALrou3ag6VrR20NZzzK', 'ahha@gmail.com', 'camaba', 'active', '2026-03-28 06:11:03', '2026-03-27 21:34:34'),
(12, 'akal', '$2y$10$a7DSZ770jun5EXARqf1N2O5RQW7UQ/pXoGYKXBeaWR.kl.vwa76T6', 'akal@gmail.com', 'camaba', 'active', '2026-03-28 06:13:16', '2026-03-27 23:13:05'),
(13, 'etam', '$2y$10$pfyZ2mwHBcFcOdJ8gY7t0.DcTVJYYzBJWbGkAZQSDck7tnkuQ/hPK', 'etam@gmail.com', 'camaba', 'active', '2026-03-28 21:22:04', '2026-03-28 09:33:22'),
(14, 'wah', '$2y$10$gt53Ifu0d7nzxo.PrDO2BeFXr/zT1Uj0qMx3KqcgpUM4Lutqxvh1a', 'wah@gmail.com', 'camaba', 'active', '2026-03-28 21:32:55', '2026-03-28 14:30:00'),
(15, 'bersin', '$2y$10$be6lrGFxfDv8kbIN9CliiOO0p6MvVNXuN7LfOBiVuoJzAOnjoVHM.', 'bersin@gmail.com', 'camaba', 'active', '2026-03-29 05:35:59', '2026-03-28 16:08:54'),
(16, 'au', '$2y$10$fySWlMkO5nxj/q.JIF3Q6.UoviRnzgs1GryvTr8ZaLivvCNcX6kVW', 'au@gmail.com', 'mahasiswa', 'active', '2026-03-29 06:05:05', '2026-03-28 22:41:18');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `biodata_camaba`
--
ALTER TABLE `biodata_camaba`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `fk_biodata_jurusan` (`jurusan_id`);

--
-- Indeks untuk tabel `daftar_ulang`
--
ALTER TABLE `daftar_ulang`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `biodata_id` (`biodata_id`),
  ADD UNIQUE KEY `nim` (`nim`);

--
-- Indeks untuk tabel `hasil_ujian`
--
ALTER TABLE `hasil_ujian`
  ADD PRIMARY KEY (`id`),
  ADD KEY `biodata_id` (`biodata_id`),
  ADD KEY `token_id` (`token_id`);

--
-- Indeks untuk tabel `jawaban_camaba`
--
ALTER TABLE `jawaban_camaba`
  ADD PRIMARY KEY (`id`),
  ADD KEY `hasil_ujian_id` (`hasil_ujian_id`),
  ADD KEY `soal_id` (`soal_id`);

--
-- Indeks untuk tabel `jurusan`
--
ALTER TABLE `jurusan`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `kode_jurusan` (`kode_jurusan`);

--
-- Indeks untuk tabel `jurusan_mapel`
--
ALTER TABLE `jurusan_mapel`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_jurusan_mapel` (`jurusan_id`,`mapel_id`),
  ADD KEY `mapel_id` (`mapel_id`);

--
-- Indeks untuk tabel `krs`
--
ALTER TABLE `krs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `mahasiswa_id` (`mahasiswa_id`),
  ADD KEY `mata_kuliah_id` (`mata_kuliah_id`);

--
-- Indeks untuk tabel `mapel`
--
ALTER TABLE `mapel`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `kode_mapel` (`kode_mapel`);

--
-- Indeks untuk tabel `mata_kuliah`
--
ALTER TABLE `mata_kuliah`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `pengumuman`
--
ALTER TABLE `pengumuman`
  ADD PRIMARY KEY (`id`),
  ADD KEY `created_by` (`created_by`);

--
-- Indeks untuk tabel `soal_ujian`
--
ALTER TABLE `soal_ujian`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_soal_mapel` (`mapel_id`),
  ADD KEY `fk_soal_jurusan` (`jurusan_id`);

--
-- Indeks untuk tabel `token_ujian`
--
ALTER TABLE `token_ujian`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `token` (`token`),
  ADD KEY `biodata_id` (`biodata_id`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `biodata_camaba`
--
ALTER TABLE `biodata_camaba`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT untuk tabel `daftar_ulang`
--
ALTER TABLE `daftar_ulang`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `hasil_ujian`
--
ALTER TABLE `hasil_ujian`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT untuk tabel `jawaban_camaba`
--
ALTER TABLE `jawaban_camaba`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=81;

--
-- AUTO_INCREMENT untuk tabel `jurusan`
--
ALTER TABLE `jurusan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT untuk tabel `jurusan_mapel`
--
ALTER TABLE `jurusan_mapel`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT untuk tabel `krs`
--
ALTER TABLE `krs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `mapel`
--
ALTER TABLE `mapel`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT untuk tabel `mata_kuliah`
--
ALTER TABLE `mata_kuliah`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `pengumuman`
--
ALTER TABLE `pengumuman`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `soal_ujian`
--
ALTER TABLE `soal_ujian`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT untuk tabel `token_ujian`
--
ALTER TABLE `token_ujian`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `biodata_camaba`
--
ALTER TABLE `biodata_camaba`
  ADD CONSTRAINT `biodata_camaba_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `fk_biodata_jurusan` FOREIGN KEY (`jurusan_id`) REFERENCES `jurusan` (`id`);

--
-- Ketidakleluasaan untuk tabel `daftar_ulang`
--
ALTER TABLE `daftar_ulang`
  ADD CONSTRAINT `daftar_ulang_ibfk_1` FOREIGN KEY (`biodata_id`) REFERENCES `biodata_camaba` (`id`);

--
-- Ketidakleluasaan untuk tabel `hasil_ujian`
--
ALTER TABLE `hasil_ujian`
  ADD CONSTRAINT `hasil_ujian_ibfk_1` FOREIGN KEY (`biodata_id`) REFERENCES `biodata_camaba` (`id`),
  ADD CONSTRAINT `hasil_ujian_ibfk_2` FOREIGN KEY (`token_id`) REFERENCES `token_ujian` (`id`);

--
-- Ketidakleluasaan untuk tabel `jawaban_camaba`
--
ALTER TABLE `jawaban_camaba`
  ADD CONSTRAINT `jawaban_camaba_ibfk_1` FOREIGN KEY (`hasil_ujian_id`) REFERENCES `hasil_ujian` (`id`),
  ADD CONSTRAINT `jawaban_camaba_ibfk_2` FOREIGN KEY (`soal_id`) REFERENCES `soal_ujian` (`id`);

--
-- Ketidakleluasaan untuk tabel `jurusan_mapel`
--
ALTER TABLE `jurusan_mapel`
  ADD CONSTRAINT `jurusan_mapel_ibfk_1` FOREIGN KEY (`jurusan_id`) REFERENCES `jurusan` (`id`),
  ADD CONSTRAINT `jurusan_mapel_ibfk_2` FOREIGN KEY (`mapel_id`) REFERENCES `mapel` (`id`);

--
-- Ketidakleluasaan untuk tabel `krs`
--
ALTER TABLE `krs`
  ADD CONSTRAINT `krs_ibfk_1` FOREIGN KEY (`mahasiswa_id`) REFERENCES `biodata_camaba` (`id`),
  ADD CONSTRAINT `krs_ibfk_2` FOREIGN KEY (`mata_kuliah_id`) REFERENCES `mata_kuliah` (`id`);

--
-- Ketidakleluasaan untuk tabel `pengumuman`
--
ALTER TABLE `pengumuman`
  ADD CONSTRAINT `pengumuman_ibfk_1` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `soal_ujian`
--
ALTER TABLE `soal_ujian`
  ADD CONSTRAINT `fk_soal_jurusan` FOREIGN KEY (`jurusan_id`) REFERENCES `jurusan` (`id`),
  ADD CONSTRAINT `fk_soal_mapel` FOREIGN KEY (`mapel_id`) REFERENCES `mapel` (`id`);

--
-- Ketidakleluasaan untuk tabel `token_ujian`
--
ALTER TABLE `token_ujian`
  ADD CONSTRAINT `token_ujian_ibfk_1` FOREIGN KEY (`biodata_id`) REFERENCES `biodata_camaba` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
