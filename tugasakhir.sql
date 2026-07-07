-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 06 Des 2025 pada 10.17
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
-- Database: `tugasakhir`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `admin`
--

CREATE TABLE `admin` (
  `admin_ID` char(2) NOT NULL,
  `admin_USER` char(30) NOT NULL,
  `admin_PASS` char(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `admin`
--

INSERT INTO `admin` (`admin_ID`, `admin_USER`, `admin_PASS`) VALUES
('11', 'paes@yahoo.com', '123');

-- --------------------------------------------------------

--
-- Struktur dari tabel `bimbingan_skripsi`
--

CREATE TABLE `bimbingan_skripsi` (
  `dosen_NIDN` char(10) NOT NULL,
  `mhs_NPM` int(9) NOT NULL,
  `peserta_JUDUL` char(80) NOT NULL,
  `bimbingan_Tgl` date NOT NULL,
  `bimbingan_isi` varchar(1000) NOT NULL,
  `bimbingan_Dokumen` char(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `bimbingan_skripsi`
--

INSERT INTO `bimbingan_skripsi` (`dosen_NIDN`, `mhs_NPM`, `peserta_JUDUL`, `bimbingan_Tgl`, `bimbingan_isi`, `bimbingan_Dokumen`) VALUES
('2132435465', 825220394, 'Integrasi Sistem Antrian Klinik Berbasis Android dengan Notifikasi Real-Time', '2025-12-12', 'Perbaiki Use case diagram ', 'ERD&CD_825240034.pdf'),
('0918075603', 825240900, 'Implementasi Sistem Informasi Manajemen Aset dan Pemeliharaan (EAM)', '2025-12-26', 'Perbanyak bagian implementasi dan data lapangan', 'Web Development - Update - Delete - Search.pdf'),
('2132435465', 825250097, 'Perancangan dan Implementasi Sistem Informasi E-commerce Berbasis Web', '2026-01-08', 'Tambahkan fitur-fitur untuk webnya', 'Materi Memulai PHP - Sesi Asisten (1).pdf'),
('0011058001', 825230948, 'Pengembangan Aplikasi Mobile Guide Interaktif Berbasis Location-Based Service', '2025-12-20', 'Thanks sudah bagus', 'KSM.pdf'),
('3175091203', 825220837, 'Perancangan dan Implementasi Sistem Informasi E-commerce Berbasis Web', '2025-12-06', 'Thanks', '825240034_kelompok4.pdf');

-- --------------------------------------------------------

--
-- Struktur dari tabel `cuti_dosen`
--

CREATE TABLE `cuti_dosen` (
  `dosen_NIDN` int(9) NOT NULL,
  `tgl_mulai` date NOT NULL,
  `tgl_selesai` date NOT NULL,
  `keterangan_cuti` varchar(1000) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `cuti_dosen`
--

INSERT INTO `cuti_dosen` (`dosen_NIDN`, `tgl_mulai`, `tgl_selesai`, `keterangan_cuti`) VALUES
(11058001, '2026-01-02', '2026-01-09', 'Berkelana'),
(2132435465, '2025-12-03', '2025-12-10', 'bersama anak');

-- --------------------------------------------------------

--
-- Struktur dari tabel `dosen`
--

CREATE TABLE `dosen` (
  `dosen_NIDN` char(10) NOT NULL,
  `dosen_NIK` char(8) NOT NULL,
  `dosen_Nama` char(30) NOT NULL,
  `dosen_Ket` varchar(160) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `dosen`
--

INSERT INTO `dosen` (`dosen_NIDN`, `dosen_NIK`, `dosen_Nama`, `dosen_Ket`) VALUES
('0011058001', '19800511', 'Heero Yuy', 'Dosen Tetap'),
('0918075603', '39283235', 'Leyosdem', 'Sarjana ilmu Komputer'),
('1532098804', '31740812', 'LemNik', 'Sarjana Luar negeri'),
('2132435465', '12345678', 'Yosef', 'Sarjana S1'),
('3175091203', '07031285', 'Nikodes', 'Sarjana s3'),
('6402035303', '11530380', 'Lelouch', 'Dosen berprestasi');

-- --------------------------------------------------------

--
-- Struktur dari tabel `mahasiswa`
--

CREATE TABLE `mahasiswa` (
  `mhs_NPM` int(9) NOT NULL,
  `mhs_Nama` char(40) NOT NULL,
  `mhs_Alamat` varchar(100) NOT NULL,
  `mhs_DOB` date NOT NULL,
  `mhs_Ket` varchar(120) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `mahasiswa`
--

INSERT INTO `mahasiswa` (`mhs_NPM`, `mhs_Nama`, `mhs_Alamat`, `mhs_DOB`, `mhs_Ket`) VALUES
(82524500, 'Nikos', 'Papua', '2025-11-19', 'Malas'),
(825220394, 'Kira', 'Jepang', '2025-12-05', 'Gilaaa'),
(825220837, 'Britania', 'China', '2006-01-09', 'Sangat Pintar'),
(825230948, 'YosDem', 'Bandung', '2025-10-28', 'Rajin'),
(825240039, 'lemnik', 'Bekasi', '2025-10-19', 'berprestasi'),
(825240099, 'Yamato', 'Sumatra', '2025-10-26', '-'),
(825240900, 'Wijaya Hendrignes', 'Jl. Taman S. Parman, No.1, Grogol, Jakarta Barat', '2025-10-22', 'Mahasiswa berasal dari SMA luar Jakarta'),
(825250097, 'yowds', 'Semarang', '2025-11-21', 'Sopan');

-- --------------------------------------------------------

--
-- Struktur dari tabel `penasihat`
--

CREATE TABLE `penasihat` (
  `mhs_NPM` int(9) NOT NULL,
  `dosen_NIDN` char(10) NOT NULL,
  `penasihat_FILE` char(60) NOT NULL,
  `penasihat_KET` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `penasihat`
--

INSERT INTO `penasihat` (`mhs_NPM`, `dosen_NIDN`, `penasihat_FILE`, `penasihat_KET`) VALUES
(825220394, '0011058001', 'zero wi.jpg', 'Heero'),
(825220837, '2132435465', 'Cuplikan layar 2025-10-03 140153.png', 'bagus '),
(825240099, '1532098804', 'Cuplikan layar 2025-10-03 135058.png', 'Escoffier'),
(825250097, '2132435465', 'Screenshot (452).png', 'yesss');

-- --------------------------------------------------------

--
-- Struktur dari tabel `peserta_skripsi`
--

CREATE TABLE `peserta_skripsi` (
  `mhs_NPM` int(9) NOT NULL,
  `peserta_SMT` char(8) NOT NULL,
  `peserta_THAKD` char(9) NOT NULL,
  `peserta_TGLDAFTAR` date NOT NULL,
  `peserta_JUDUL` char(80) NOT NULL,
  `peserta_DOKUMEN` char(80) NOT NULL,
  `Penjelasan_singkat` varchar(2000) NOT NULL,
  `dosen_NIDN` char(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `peserta_skripsi`
--

INSERT INTO `peserta_skripsi` (`mhs_NPM`, `peserta_SMT`, `peserta_THAKD`, `peserta_TGLDAFTAR`, `peserta_JUDUL`, `peserta_DOKUMEN`, `Penjelasan_singkat`, `dosen_NIDN`) VALUES
(825220394, 'ganjil', '2020-2023', '2023-01-09', 'Integrasi Sistem Antrian Klinik Berbasis Android dengan Notifikasi Real-Time', 'Screenshot (123).png', 'Mengelola data pasien, riwayat diagnosa, tindakan, obat, dan laporan, serta mempermudah akses informasi bagi dokter & admin', '3175091203'),
(825230948, 'Genap', '2019-2026', '2026-10-10', 'Pengembangan Aplikasi Mobile Guide Interaktif Berbasis Location-Based Service', 'wisata.jpg', 'Wing Zero system', '6402035303'),
(825240039, 'ganjil', '2018-2020', '2020-01-09', 'Implementasi Sistem Informasi Manajemen Aset dan Pemeliharaan (EAM)', 'perusahaan.jpg', 'Sistem Manajemen', '1532098804'),
(825240900, 'genap', '2018-2024', '2024-01-09', 'Perancangan dan Implementasi Sistem Informasi E-commerce Berbasis Web', 'manu.jpg', 'Sistem untuk mengelola pendaftaran service, data kendaraan, progress perbaikan, dan transaksi pembayaran', '2132435465'),
(825250097, 'ganjil', '2020-2026', '2026-01-09', 'Rancang Bangun Sistem E-commerce Toko XYZ Berbasis Web', 'tokooo.jpg', 'UMKM dapat mencatat pemasukan', '3175091203');

-- --------------------------------------------------------

--
-- Struktur dari tabel `prodi`
--

CREATE TABLE `prodi` (
  `kode_prodi` varchar(50) NOT NULL,
  `mhs_NPM` int(9) NOT NULL,
  `nama_prodi` char(20) NOT NULL,
  `ketua_prodi` char(50) NOT NULL,
  `fakultas_prodi` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `prodi`
--

INSERT INTO `prodi` (`kode_prodi`, `mhs_NPM`, `nama_prodi`, `ketua_prodi`, `fakultas_prodi`) VALUES
('SI', 825230948, 'Sistem Informasi', 'DEDI TRISNAWARMAN (S.Si., M.Kom., Dr.)', 'Falkutas Teknologi Informasi'),
('TI', 825240900, 'Teknik Informatika', 'Viny Christanti Mawardi(S.Kom., M.Kom.)', 'Falkutas Teknologi Informasi');

-- --------------------------------------------------------

--
-- Struktur dari tabel `ruangan_skripsi`
--

CREATE TABLE `ruangan_skripsi` (
  `ruangan_id` int(5) NOT NULL,
  `mhs_NPM` int(9) NOT NULL,
  `dosen_NIDN` char(10) NOT NULL,
  `Nama_Ruangan` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `ruangan_skripsi`
--

INSERT INTO `ruangan_skripsi` (`ruangan_id`, `mhs_NPM`, `dosen_NIDN`, `Nama_Ruangan`) VALUES
(15, 825240099, '1532098804', 'R804'),
(55, 825240039, '2132435465', 'R701');

-- --------------------------------------------------------

--
-- Struktur dari tabel `ujian_skripsi`
--

CREATE TABLE `ujian_skripsi` (
  `mhs_NPM` int(9) NOT NULL,
  `dosen_NIDN` int(10) NOT NULL,
  `Tgl_Ujian` date NOT NULL,
  `Waktu` time NOT NULL,
  `Foto_Ujian` char(60) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `ujian_skripsi`
--

INSERT INTO `ujian_skripsi` (`mhs_NPM`, `dosen_NIDN`, `Tgl_Ujian`, `Waktu`, `Foto_Ujian`) VALUES
(825220394, 2132435465, '2025-12-06', '16:05:00', 'zero wi.jpg'),
(825220837, 11058001, '2027-10-06', '14:25:00', 'Zero.jpg'),
(825230948, 1532098804, '2026-01-16', '09:40:00', 'gund.jpg'),
(825240900, 918075603, '2025-12-06', '14:00:00', 'zerowing.jpg'),
(825250097, 918075603, '2025-12-05', '08:40:00', 'uni.jpg');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`admin_ID`);

--
-- Indeks untuk tabel `cuti_dosen`
--
ALTER TABLE `cuti_dosen`
  ADD PRIMARY KEY (`dosen_NIDN`);

--
-- Indeks untuk tabel `dosen`
--
ALTER TABLE `dosen`
  ADD PRIMARY KEY (`dosen_NIDN`);

--
-- Indeks untuk tabel `mahasiswa`
--
ALTER TABLE `mahasiswa`
  ADD PRIMARY KEY (`mhs_NPM`);

--
-- Indeks untuk tabel `penasihat`
--
ALTER TABLE `penasihat`
  ADD PRIMARY KEY (`mhs_NPM`);

--
-- Indeks untuk tabel `ruangan_skripsi`
--
ALTER TABLE `ruangan_skripsi`
  ADD PRIMARY KEY (`ruangan_id`);

--
-- Indeks untuk tabel `ujian_skripsi`
--
ALTER TABLE `ujian_skripsi`
  ADD PRIMARY KEY (`mhs_NPM`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
