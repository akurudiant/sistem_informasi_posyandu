-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 12 Agu 2025 pada 06.22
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
-- Database: `posyandu_krengih`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `anak`
--

CREATE TABLE `anak` (
  `id` int(11) NOT NULL,
  `nik` varchar(20) DEFAULT NULL,
  `nama` varchar(100) DEFAULT NULL,
  `jenis_kelamin` enum('Laki-laki','Perempuan') DEFAULT NULL,
  `tanggal_lahir` date DEFAULT NULL,
  `nama_ibu` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `anak`
--

INSERT INTO `anak` (`id`, `nik`, `nama`, `jenis_kelamin`, `tanggal_lahir`, `nama_ibu`) VALUES
(9, '-', 'SULTAN', 'Laki-laki', '2020-07-05', 'Miftahul'),
(10, '-', 'MAS ADAH', 'Perempuan', '2020-09-15', 'Luluk'),
(11, '-', 'MAULIDIA', 'Perempuan', '2020-09-12', 'Holila'),
(12, '-', 'FAIZATUS', 'Perempuan', '2021-01-21', 'Mastiyah'),
(13, '-', 'SOBIRIN', 'Laki-laki', '2021-02-05', 'Soliha'),
(14, '-', 'AZRIL', 'Laki-laki', '2021-02-24', 'Siti Alfiah'),
(15, '-', 'M. ADAM', 'Laki-laki', '2021-05-01', 'Lailatul'),
(16, '-', 'M. KHOLILUR R.', 'Laki-laki', '2021-06-12', 'Ainun'),
(17, '-', 'HABIBATUS SOLIKHA', 'Perempuan', '2021-09-18', 'Auliyatun'),
(18, '-', 'M. ABDULLOH', 'Laki-laki', '2021-10-28', 'Iamilah'),
(19, '-', 'HULIYATUL ASFIYA', 'Perempuan', '2021-04-03', 'Nahdiyah'),
(20, '-', 'QODIBUL BAN', 'Laki-laki', '2021-05-04', 'Nurul'),
(21, '-', 'HILMI FUADI', 'Laki-laki', '2021-05-22', 'Zainab'),
(22, '-', 'SABILATUL MUKAROMAH', 'Perempuan', '2021-09-22', 'Nurchumaidah'),
(23, '-', 'NABILATUS', 'Perempuan', '2021-06-15', 'Fitriyah'),
(24, '-', 'KHOLILUR ROHMAN', 'Laki-laki', '2022-05-28', 'Sofiah'),
(25, '-', 'AL ULA', 'Perempuan', '2022-05-06', 'Nabi\'ah'),
(26, '-', 'M. LABIB', 'Laki-laki', '2022-06-29', 'Khoila'),
(27, '-', 'NUBZATUL KARIMAH', 'Perempuan', '2022-12-02', 'Risalatul'),
(28, '-', 'ARTAL MUNAWAROH', 'Perempuan', '2022-12-12', 'Ririn'),
(29, '-', 'NAILUL IRFAN', 'Laki-laki', '2022-03-15', 'Vuilana'),
(30, '-', 'M. MAHFUD', 'Laki-laki', '2022-04-21', 'Rufiah'),
(31, '-', 'SHANUM AZKADINA', 'Perempuan', '2022-05-12', 'Wasiah'),
(32, '-', 'M. NASIHIN', 'Laki-laki', '2023-08-12', '-'),
(33, '-', 'SITI AISYAH', 'Perempuan', '2023-09-29', '-'),
(34, '-', 'SIFAUDIN', 'Perempuan', '2024-07-27', 'Afi'),
(35, '-', 'NURUL NAHARI', 'Laki-laki', '2022-09-11', 'Zulfatus'),
(36, '-', 'AQILA', 'Perempuan', '2024-10-02', 'Komariah');

-- --------------------------------------------------------

--
-- Struktur dari tabel `ibu`
--

CREATE TABLE `ibu` (
  `id` int(11) NOT NULL,
  `nik` varchar(20) DEFAULT NULL,
  `nama` varchar(100) DEFAULT NULL,
  `tanggal_lahir` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `ibu`
--

INSERT INTO `ibu` (`id`, `nik`, `nama`, `tanggal_lahir`) VALUES
(4, '3514166307050001', 'NURUL INAYAH', '2005-07-23'),
(5, '3514156138980002', 'ROBIATUL ', '1989-03-16'),
(6, '3514166406030003', 'SITI HABIBA', '2003-06-24'),
(7, '3515046208000005', 'PUPUT DWI', '2000-08-22'),
(8, '3514075403980002', 'SITI HABIBA', '1998-03-13');

-- --------------------------------------------------------

--
-- Struktur dari tabel `lansia`
--

CREATE TABLE `lansia` (
  `id` int(11) NOT NULL,
  `nik` varchar(20) DEFAULT NULL,
  `nama` varchar(100) DEFAULT NULL,
  `jenis_kelamin` enum('Laki-laki','Perempuan') DEFAULT NULL,
  `tanggal_lahir` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `lansia`
--

INSERT INTO `lansia` (`id`, `nik`, `nama`, `jenis_kelamin`, `tanggal_lahir`) VALUES
(4, '3514155804600003', 'SUKARSIH', 'Perempuan', '1960-04-18'),
(5, '3514150803530002', 'HANAN', 'Laki-laki', '1953-03-08'),
(6, '3514155201600002', 'ALIYAH', 'Perempuan', '1960-01-12'),
(7, '3514155303611001', 'AISYAH', 'Perempuan', '1961-03-13');

-- --------------------------------------------------------

--
-- Struktur dari tabel `pemeriksaan_anak`
--

CREATE TABLE `pemeriksaan_anak` (
  `id` int(11) NOT NULL,
  `anak_id` int(11) DEFAULT NULL,
  `tanggal_pemeriksaan` date DEFAULT NULL,
  `umur` int(11) DEFAULT NULL,
  `bb` decimal(5,2) DEFAULT NULL,
  `tb` decimal(5,2) DEFAULT NULL,
  `vaksin_id` int(11) DEFAULT NULL,
  `pos_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `pemeriksaan_anak`
--

INSERT INTO `pemeriksaan_anak` (`id`, `anak_id`, `tanggal_pemeriksaan`, `umur`, `bb`, `tb`, `vaksin_id`, `pos_id`) VALUES
(10, 9, '2025-06-02', 59, 14.00, 104.00, NULL, 1),
(11, 10, '2025-06-02', 57, 14.50, 102.20, NULL, 1),
(12, 11, '2025-06-02', 57, 14.50, 100.20, NULL, 1),
(13, 12, '2025-06-02', 53, 12.80, 102.40, NULL, 1),
(14, 13, '2025-06-02', 52, 13.00, 103.00, NULL, 1),
(15, 14, '2025-06-02', 52, 13.00, 104.00, NULL, 1),
(16, 15, '2025-06-02', 49, 12.30, 102.40, NULL, 1),
(17, 16, '2025-06-02', 48, 14.00, 97.40, NULL, 1),
(18, 17, '2025-06-02', 45, 13.90, 102.40, NULL, 1),
(19, 18, '2025-06-02', 44, 12.50, 97.50, NULL, 1),
(20, 19, '2025-06-03', 50, 12.00, 102.40, NULL, 2),
(21, 20, '2025-06-03', 49, 12.00, 102.40, NULL, 2),
(22, 21, '2025-06-03', 49, 12.00, 102.40, NULL, 2),
(23, 22, '2025-06-03', 45, 11.00, 96.40, NULL, 2),
(24, 23, '2025-06-03', 48, 11.60, 98.40, NULL, 2),
(25, 24, '2025-06-03', 37, 11.10, 92.80, NULL, 2),
(26, 25, '2025-06-03', 37, 11.00, 96.00, 5, 2),
(27, 26, '2025-06-03', 36, 10.00, 87.80, NULL, 2),
(28, 27, '2025-06-03', 30, 9.40, 90.40, NULL, 2),
(29, 28, '2025-06-03', 30, 10.70, 93.20, NULL, 2),
(30, 29, '2025-06-04', 39, 12.40, 94.80, NULL, 3),
(31, 30, '2025-06-04', 38, 12.00, 90.80, NULL, 3),
(32, 31, '2025-06-04', 30, 10.20, 85.20, NULL, 3),
(33, 32, '2025-06-04', 22, 11.00, 82.90, NULL, 3),
(34, 33, '2025-06-04', 21, 10.00, 81.00, NULL, 3),
(35, 34, '2025-06-04', 11, 8.00, 76.50, 7, 3),
(36, 35, '2025-06-05', 33, 12.00, 89.00, NULL, NULL),
(37, 36, '2025-06-05', 8, 8.00, 73.70, 5, NULL),
(38, 14, '2025-07-09', 53, 15.20, 105.00, 8, 1),
(39, 12, '2025-07-09', 54, 13.00, 103.00, 6, 1);

-- --------------------------------------------------------

--
-- Struktur dari tabel `pemeriksaan_ibu`
--

CREATE TABLE `pemeriksaan_ibu` (
  `id` int(11) NOT NULL,
  `ibu_id` int(11) DEFAULT NULL,
  `tanggal_pemeriksaan` date DEFAULT NULL,
  `bb` decimal(5,2) DEFAULT NULL,
  `tb` decimal(5,2) DEFAULT NULL,
  `usia_kandungan` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `pemeriksaan_ibu`
--

INSERT INTO `pemeriksaan_ibu` (`id`, `ibu_id`, `tanggal_pemeriksaan`, `bb`, `tb`, `usia_kandungan`) VALUES
(4, 4, '2025-05-13', 55.00, 155.00, 38),
(5, 5, '2025-05-08', 76.00, 150.00, 37),
(6, 6, '2025-05-04', 52.00, 150.00, 34),
(7, 7, '2025-05-14', 72.00, 151.00, 33),
(8, 8, '2025-05-08', 43.00, 148.00, 31);

-- --------------------------------------------------------

--
-- Struktur dari tabel `pemeriksaan_lansia`
--

CREATE TABLE `pemeriksaan_lansia` (
  `id` int(11) NOT NULL,
  `lansia_id` int(11) DEFAULT NULL,
  `tanggal_pemeriksaan` date DEFAULT NULL,
  `umur` int(11) DEFAULT NULL,
  `bb` decimal(5,2) DEFAULT NULL,
  `tb` decimal(5,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `pemeriksaan_lansia`
--

INSERT INTO `pemeriksaan_lansia` (`id`, `lansia_id`, `tanggal_pemeriksaan`, `umur`, `bb`, `tb`) VALUES
(4, 4, '2025-07-14', 65, 60.00, 145.00),
(5, 5, '2025-07-14', 72, 50.00, 160.00),
(6, 6, '2025-07-14', 65, 55.00, 160.00),
(7, 7, '2025-07-14', 64, 47.00, 146.00);

-- --------------------------------------------------------

--
-- Struktur dari tabel `petugas`
--

CREATE TABLE `petugas` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) DEFAULT NULL,
  `jabatan` varchar(100) DEFAULT NULL,
  `username` varchar(50) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `petugas`
--

INSERT INTO `petugas` (`id`, `nama`, `jabatan`, `username`, `password`) VALUES
(1, 'Admin Posyandu', 'Ketua ', 'admin', '$2y$10$sjl8I1PyvFEAWMS8Wc9GSeQBQajLZ9eTNBiMQ0a.LeWZJmm9v62va');

-- --------------------------------------------------------

--
-- Struktur dari tabel `pos_pelayanan`
--

CREATE TABLE `pos_pelayanan` (
  `id` int(11) NOT NULL,
  `nama_pos` varchar(100) DEFAULT NULL,
  `keterangan` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `pos_pelayanan`
--

INSERT INTO `pos_pelayanan` (`id`, `nama_pos`, `keterangan`) VALUES
(1, 'KENANGA 1', 'POS 1'),
(2, 'KENANGA 2', 'POS 2'),
(3, 'KENANGA 3', 'POS 3'),
(6, 'KENANGA 4', 'POS 4'),
(7, 'KENANGA 5', 'POS 5');

-- --------------------------------------------------------

--
-- Struktur dari tabel `vaksin`
--

CREATE TABLE `vaksin` (
  `id` int(11) NOT NULL,
  `nama_vaksin` varchar(100) DEFAULT NULL,
  `jenis_vaksin` varchar(100) DEFAULT NULL,
  `keterangan` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `vaksin`
--

INSERT INTO `vaksin` (`id`, `nama_vaksin`, `jenis_vaksin`, `keterangan`) VALUES
(4, 'BCG (Bacillus Calmette–Guérin)', 'Wajib', 'Diberikan saat bayi usia 1 bulan'),
(5, 'Polio', 'Wajib', 'Diberikan beberapa kali mulai dari usia 1 bulan'),
(6, 'DPT-HB-Hib (Pentabio)', 'Wajib', 'Kombinasi vaksin DPT (Difteri, Pertusis, Tetanus), Hepatitis B, dan Hib\r\n\r\nDiberikan 3 kali (usia 2, 3, dan 4 bulan)'),
(7, 'Campak-Rubella (MR)', 'Tambahan', 'Diberikan pada usia 9 bulan dan booster saat 18 bulan\r\n\r\nMencegah campak dan rubella'),
(8, 'Hepatitis B (HB-0)', 'Wajib', 'Diberikan segera setelah lahir (maksimal 24 jam)\r\n\r\nMencegah infeksi hepatitis B'),
(9, 'Rotavirus', 'Tambahan', 'Mencegah diare berat'),
(10, 'Pneumokokus (PCV)', 'Tambahan', 'Mencegah infeksi paru-paru (pneumonia)'),
(11, 'Influenza', 'Tambahan', 'Diberikan saat anak rentan flu berat'),
(13, 'Sudah Vaksin', 'Tambahan', 'Sudah menerima semua vaksin'),
(14, 'Tidak ada', 'Tambahan', 'Belum menerima vaksin');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `anak`
--
ALTER TABLE `anak`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `ibu`
--
ALTER TABLE `ibu`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `lansia`
--
ALTER TABLE `lansia`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `pemeriksaan_anak`
--
ALTER TABLE `pemeriksaan_anak`
  ADD PRIMARY KEY (`id`),
  ADD KEY `anak_id` (`anak_id`),
  ADD KEY `vaksin_id` (`vaksin_id`),
  ADD KEY `pos_id` (`pos_id`);

--
-- Indeks untuk tabel `pemeriksaan_ibu`
--
ALTER TABLE `pemeriksaan_ibu`
  ADD PRIMARY KEY (`id`),
  ADD KEY `ibu_id` (`ibu_id`);

--
-- Indeks untuk tabel `pemeriksaan_lansia`
--
ALTER TABLE `pemeriksaan_lansia`
  ADD PRIMARY KEY (`id`),
  ADD KEY `lansia_id` (`lansia_id`);

--
-- Indeks untuk tabel `petugas`
--
ALTER TABLE `petugas`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indeks untuk tabel `pos_pelayanan`
--
ALTER TABLE `pos_pelayanan`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `vaksin`
--
ALTER TABLE `vaksin`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `anak`
--
ALTER TABLE `anak`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=37;

--
-- AUTO_INCREMENT untuk tabel `ibu`
--
ALTER TABLE `ibu`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT untuk tabel `lansia`
--
ALTER TABLE `lansia`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT untuk tabel `pemeriksaan_anak`
--
ALTER TABLE `pemeriksaan_anak`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=40;

--
-- AUTO_INCREMENT untuk tabel `pemeriksaan_ibu`
--
ALTER TABLE `pemeriksaan_ibu`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT untuk tabel `pemeriksaan_lansia`
--
ALTER TABLE `pemeriksaan_lansia`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT untuk tabel `petugas`
--
ALTER TABLE `petugas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT untuk tabel `pos_pelayanan`
--
ALTER TABLE `pos_pelayanan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT untuk tabel `vaksin`
--
ALTER TABLE `vaksin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `pemeriksaan_anak`
--
ALTER TABLE `pemeriksaan_anak`
  ADD CONSTRAINT `pemeriksaan_anak_ibfk_1` FOREIGN KEY (`anak_id`) REFERENCES `anak` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `pemeriksaan_anak_ibfk_2` FOREIGN KEY (`vaksin_id`) REFERENCES `vaksin` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `pemeriksaan_anak_ibfk_3` FOREIGN KEY (`pos_id`) REFERENCES `pos_pelayanan` (`id`) ON DELETE SET NULL;

--
-- Ketidakleluasaan untuk tabel `pemeriksaan_ibu`
--
ALTER TABLE `pemeriksaan_ibu`
  ADD CONSTRAINT `pemeriksaan_ibu_ibfk_1` FOREIGN KEY (`ibu_id`) REFERENCES `ibu` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `pemeriksaan_lansia`
--
ALTER TABLE `pemeriksaan_lansia`
  ADD CONSTRAINT `pemeriksaan_lansia_ibfk_1` FOREIGN KEY (`lansia_id`) REFERENCES `lansia` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
