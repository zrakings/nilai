-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 22, 2026 at 04:57 AM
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
-- Database: `db_raport_ezra`
--

-- --------------------------------------------------------

--
-- Table structure for table `absensi_ezra`
--

CREATE TABLE `absensi_ezra` (
  `id_absen` int(11) NOT NULL,
  `nis` varchar(20) NOT NULL,
  `sakit` int(11) NOT NULL,
  `izin` int(11) NOT NULL,
  `alfa` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `absensi_ezra`
--

INSERT INTO `absensi_ezra` (`id_absen`, `nis`, `sakit`, `izin`, `alfa`) VALUES
(1, '10243315', 1, 0, 0),
(2, '10243311', 1, 0, 0),
(3, '10243313', 0, 1, 0),
(4, '10243305', 0, 1, 0);

-- --------------------------------------------------------

--
-- Table structure for table `kelas_ezra`
--

CREATE TABLE `kelas_ezra` (
  `id_kelas` int(11) NOT NULL,
  `nama_kelas` varchar(20) NOT NULL,
  `nama_guru` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kelas_ezra`
--

INSERT INTO `kelas_ezra` (`id_kelas`, `nama_kelas`, `nama_guru`) VALUES
(1, 'XI PPLG A', 'Gigin'),
(2, 'XI PPLG B', 'Kiki'),
(3, 'X PPLG A', 'Ida'),
(4, 'X PPLG B', 'Ghani');

-- --------------------------------------------------------

--
-- Table structure for table `mapel_ezra`
--

CREATE TABLE `mapel_ezra` (
  `id_mapel` int(11) NOT NULL,
  `nama_mapel` varchar(20) NOT NULL,
  `kkm` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `mapel_ezra`
--

INSERT INTO `mapel_ezra` (`id_mapel`, `nama_mapel`, `kkm`) VALUES
(1, 'Matematika', 75),
(2, 'B.Inggris', 75),
(3, 'B.Indonesia', 75),
(4, 'B.Sunda', 75);

-- --------------------------------------------------------

--
-- Table structure for table `nilai_ezra`
--

CREATE TABLE `nilai_ezra` (
  `id_nilai` varchar(5) NOT NULL,
  `nis` varchar(20) NOT NULL,
  `id_mapel` int(11) NOT NULL,
  `nilai_tugas` int(11) NOT NULL,
  `nilai_uts` int(11) NOT NULL,
  `nilai_uas` int(11) NOT NULL,
  `nilai_akhir` int(11) NOT NULL,
  `deskripsi` varchar(255) NOT NULL,
  `semester` int(11) NOT NULL,
  `tahun_ajaran` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `nilai_ezra`
--

INSERT INTO `nilai_ezra` (`id_nilai`, `nis`, `id_mapel`, `nilai_tugas`, `nilai_uts`, `nilai_uas`, `nilai_akhir`, `deskripsi`, `semester`, `tahun_ajaran`) VALUES
('NP001', '10243315', 1, 90, 90, 89, 0, 'Perlu Ditingkatkan', 1, 2026),
('NP002', '10243313', 1, 79, 83, 60, 0, 'Kurang Baik', 1, 2026),
('NP003', '10243311', 1, 90, 88, 80, 0, 'Baik', 2, 2026),
('NP004', '10243305', 1, 90, 85, 88, 0, 'Kembangkan lagi', 2, 2025),
('NP005', '10243305', 1, 90, 90, 90, 0, 'Kembangkan lagi', 2, 2025),
('NP006', '10243315', 1, 90, 90, 90, 0, 'Mantap', 1, 2024);

-- --------------------------------------------------------

--
-- Table structure for table `siswa_ezra`
--

CREATE TABLE `siswa_ezra` (
  `nis` varchar(20) NOT NULL,
  `nama` varchar(50) NOT NULL,
  `tempat_lahir` varchar(20) NOT NULL,
  `tgl_lahir` date NOT NULL,
  `alamat` varchar(255) NOT NULL,
  `id_kelas` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `siswa_ezra`
--

INSERT INTO `siswa_ezra` (`nis`, `nama`, `tempat_lahir`, `tgl_lahir`, `alamat`, `id_kelas`) VALUES
('10243305', 'Muhammad Ezra', 'Cimahi', '2009-02-21', 'Cibaligo', 2),
('10243311', 'Rahma Khoirul', 'Cimahi', '2008-07-17', 'Cigugur Tengah', 2),
('10243313', 'Rayhan Rizky', 'Cimahi', '2008-06-09', 'Jl.Ciawitali', 2),
('10243315', 'Rizki Ahmad Maulana', 'Cimahi', '2009-02-23', 'Gg.Arisantir', 2);

-- --------------------------------------------------------

--
-- Table structure for table `user_ezra`
--

CREATE TABLE `user_ezra` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(50) NOT NULL,
  `role` enum('admin','guru','walikelas') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user_ezra`
--

INSERT INTO `user_ezra` (`id`, `username`, `password`, `role`) VALUES
(1, 'rizkiahmad', '10243315', 'admin'),
(2, 'rayhanrizky', '10243313', 'guru'),
(3, 'rahma', '10243311', 'guru'),
(4, 'ezra', '10243305', 'admin');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `absensi_ezra`
--
ALTER TABLE `absensi_ezra`
  ADD PRIMARY KEY (`id_absen`),
  ADD KEY `nis` (`nis`);

--
-- Indexes for table `kelas_ezra`
--
ALTER TABLE `kelas_ezra`
  ADD PRIMARY KEY (`id_kelas`);

--
-- Indexes for table `mapel_ezra`
--
ALTER TABLE `mapel_ezra`
  ADD PRIMARY KEY (`id_mapel`);

--
-- Indexes for table `nilai_ezra`
--
ALTER TABLE `nilai_ezra`
  ADD PRIMARY KEY (`id_nilai`);

--
-- Indexes for table `siswa_ezra`
--
ALTER TABLE `siswa_ezra`
  ADD PRIMARY KEY (`nis`),
  ADD KEY `id_kelas` (`id_kelas`);

--
-- Indexes for table `user_ezra`
--
ALTER TABLE `user_ezra`
  ADD PRIMARY KEY (`id`);

--
-- Constraints for dumped tables
--

--
-- Constraints for table `absensi_ezra`
--
ALTER TABLE `absensi_ezra`
  ADD CONSTRAINT `nis` FOREIGN KEY (`nis`) REFERENCES `siswa_ezra` (`nis`);

--
-- Constraints for table `siswa_ezra`
--
ALTER TABLE `siswa_ezra`
  ADD CONSTRAINT `id_kelas` FOREIGN KEY (`id_kelas`) REFERENCES `kelas_ezra` (`id_kelas`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
