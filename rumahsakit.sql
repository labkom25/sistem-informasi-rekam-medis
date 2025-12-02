-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 06, 2025 at 07:47 AM
-- Server version: 10.4.27-MariaDB
-- PHP Version: 8.1.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `rumahsakit`
--

-- --------------------------------------------------------

--
-- Table structure for table `tb_dokter`
--

CREATE TABLE `tb_dokter` (
  `id_dokter` varchar(50) NOT NULL,
  `nama_dokter` varchar(100) NOT NULL,
  `spesialis` varchar(100) NOT NULL,
  `alamat` text NOT NULL,
  `no_telp` varchar(15) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `tb_dokter`
--

INSERT INTO `tb_dokter` (`id_dokter`, `nama_dokter`, `spesialis`, `alamat`, `no_telp`) VALUES
('8de1a500-3663-457b-9a27-1644e0c17fa2', 'Dokter A', 'Penyakit Dalam', 'Pati', '088200110016'),
('e6bfe5eb-02b5-4ec1-b7f7-ce2e41547700', 'Dr. Yudi saputra', 'Penyakit Kulit', 'Kudus', '081275121552'),
('efec68a1-eb58-46ec-a7a4-694e934cb61e', 'Robi', 'Penyakit dalam', 'Cirebon', '097371838137');

-- --------------------------------------------------------

--
-- Table structure for table `tb_pasien`
--

CREATE TABLE `tb_pasien` (
  `id_pasien` varchar(50) NOT NULL,
  `nomor_identitas` varchar(100) NOT NULL,
  `nama_pasien` varchar(100) NOT NULL,
  `jenis_kelamin` enum('L','P') NOT NULL,
  `tgl_lahir` date NOT NULL,
  `alamat` text NOT NULL,
  `no_telp` varchar(15) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `tb_pasien`
--

INSERT INTO `tb_pasien` (`id_pasien`, `nomor_identitas`, `nama_pasien`, `jenis_kelamin`, `tgl_lahir`, `alamat`, `no_telp`) VALUES
('134e8ea8-2acc-4050-86bf-bfc276840f26', '3', 'Ananta', 'L', '2015-01-17', 'Cijoho', '084567892344'),
('17fb6502-8fbd-4179-be0e-96fc72ee04eb', '1', 'Juwan', 'L', '2025-03-06', 'Kuningan', '08224567845'),
('98026eca-2262-46c3-88be-4fd0c9823298', '2', 'Irvan', 'L', '2013-02-17', 'Ciniru', '0899765443'),
('b78feefc-a720-4344-8a47-a906326a96e1', '5', 'deni', 'L', '2000-01-03', 'Kuningan', '08083131318');

-- --------------------------------------------------------

--
-- Table structure for table `tb_poliklinik`
--

CREATE TABLE `tb_poliklinik` (
  `id_poli` varchar(50) NOT NULL,
  `nama_poli` varchar(100) NOT NULL,
  `lokasi` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `tb_poliklinik`
--

INSERT INTO `tb_poliklinik` (`id_poli`, `nama_poli`, `lokasi`) VALUES
('0e4998e7-4876-4d01-8cfd-839fe838b5f4', 'Poli Kulit', 'K, lt 4'),
('1632b926-4fb4-4d91-b449-f3c648b1f688', 'Poli Ibu', 'K, lt 6'),
('21019878-5704-4e3e-87ad-32e44763faa9', 'Poli Gigi', 'K, lt 6'),
('9b5ce7e9-a400-40e4-90cd-8134dc8009ca', 'Poli Anak', 'K, lt 5'),
('d07fe105-3939-4b3b-bdf1-7ff44f705210', 'Poli Dalam', 'K.lt 1 ground');

-- --------------------------------------------------------

--
-- Table structure for table `tb_rekammedis`
--

CREATE TABLE `tb_rekammedis` (
  `id_rm` varchar(50) NOT NULL,
  `tgl_periksa` date NOT NULL,
  `id_poli` varchar(50) NOT NULL,
  `id_pasien` varchar(50) NOT NULL,
  `keluhan` text NOT NULL,
  `id_dokter` varchar(50) NOT NULL,
  `diagnosa` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `tb_rekammedis`
--

INSERT INTO `tb_rekammedis` (`id_rm`, `tgl_periksa`, `id_poli`, `id_pasien`, `keluhan`, `id_dokter`, `diagnosa`) VALUES
('1e485279-a34b-4ac0-9317-863e747b1feb', '2025-03-06', '0e4998e7-4876-4d01-8cfd-839fe838b5f4', 'b78feefc-a720-4344-8a47-a906326a96e1', '<p>SAkit perut</p>\r\n', 'e6bfe5eb-02b5-4ec1-b7f7-ce2e41547700', 'Makan pedas'),
('618cc352-df21-4473-9cfe-914951fe1c6b', '2025-03-06', '0e4998e7-4876-4d01-8cfd-839fe838b5f4', 'b78feefc-a720-4344-8a47-a906326a96e1', '<p>sakit perut pusing sama lemes</p>\r\n', 'e6bfe5eb-02b5-4ec1-b7f7-ce2e41547700', 'Demam dan juga maag'),
('6335fd3b-0ba8-4f4c-a3e7-8a076bec1ebc', '2025-01-17', '21019878-5704-4e3e-87ad-32e44763faa9', '134e8ea8-2acc-4050-86bf-bfc276840f26', '<p>Mual</p>\r\n', 'e6bfe5eb-02b5-4ec1-b7f7-ce2e41547700', 'Demam'),
('810914a9-748a-4bc3-b5fc-f305f9f9c67a', '2025-01-08', '0e4998e7-4876-4d01-8cfd-839fe838b5f4', '17fb6502-8fbd-4179-be0e-96fc72ee04eb', '<p>A</p>\r\n', 'e6bfe5eb-02b5-4ec1-b7f7-ce2e41547700', 'Batuk\r\n'),
('a711b2f7-d3fc-4406-9e2d-e11f675db8f1', '2025-01-17', '1632b926-4fb4-4d91-b449-f3c648b1f688', '98026eca-2262-46c3-88be-4fd0c9823298', '<p>Pusing</p>\r\n', '5d4effc5-d8a5-42cd-b551-280fc319d4fd', 'Demam'),
('b3f39bcf-4cb7-450b-aaa0-a6c3d3435a1e', '2025-01-17', '9b5ce7e9-a400-40e4-90cd-8134dc8009ca', '17fb6502-8fbd-4179-be0e-96fc72ee04eb', '<p>Pusing</p>\r\n', '5d4effc5-d8a5-42cd-b551-280fc319d4fd', 'Darah tinggi');

-- --------------------------------------------------------

--
-- Table structure for table `tb_user`
--

CREATE TABLE `tb_user` (
  `id_user` varchar(50) NOT NULL,
  `nama_user` varchar(50) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(50) NOT NULL,
  `level` enum('1','2') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `tb_user`
--

INSERT INTO `tb_user` (`id_user`, `nama_user`, `username`, `password`, `level`) VALUES
('011c2595320d05c28179394a0afc35b17ac3bfff', 'Bayu', 'bayu', '37974419a792b5e2d44822522806bc70e45d7c1a', '2'),
('356a192b7913b04c54574d18c28d46e6395428ab', 'Ivan', 'Admin', 'd033e22ae348aeb5660fc2140aec35850c4da997', '1'),
('da39a3ee5e6b4b0d3255bfef95601890afd80709', 'Juwan', 'Dokter', '9d2878abdd504d16fe6262f17c80dae5cec34440', '2'),
('da4b9237bacccdf19c0760cab7aec4a8359010b0', 'Gani', 'RekamMedis', '90d7aee7451f64776a139e273112ef7b75e8c85b', '1'),
('e4779a86b58815aa5d694638e8a5fd1a1dd6b083', 'bbb', 'bbb', '5cb138284d431abd6a053a56625ec088bfb88912', '1'),
('f08802c31d17d189c3b5c0ae93e9821a9a5055d6', 'dwi', 'dwi', '40bd001563085fc35165329ea1ff5c5ecbdbbeef', '1');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `tb_dokter`
--
ALTER TABLE `tb_dokter`
  ADD PRIMARY KEY (`id_dokter`),
  ADD KEY `id_dokter` (`id_dokter`);

--
-- Indexes for table `tb_pasien`
--
ALTER TABLE `tb_pasien`
  ADD PRIMARY KEY (`id_pasien`),
  ADD KEY `id_pasien` (`id_pasien`);

--
-- Indexes for table `tb_poliklinik`
--
ALTER TABLE `tb_poliklinik`
  ADD PRIMARY KEY (`id_poli`),
  ADD KEY `id_poli` (`id_poli`);

--
-- Indexes for table `tb_rekammedis`
--
ALTER TABLE `tb_rekammedis`
  ADD PRIMARY KEY (`id_rm`),
  ADD KEY `tb_rekammedis_ibfk_1` (`id_pasien`),
  ADD KEY `tb_rekammedis_ibfk_2` (`id_dokter`),
  ADD KEY `tb_rekammedis_ibfk_3` (`id_poli`);

--
-- Indexes for table `tb_user`
--
ALTER TABLE `tb_user`
  ADD PRIMARY KEY (`id_user`);

--
-- Constraints for dumped tables
--

--
-- Constraints for table `tb_rekammedis`
--
ALTER TABLE `tb_rekammedis`
  ADD CONSTRAINT `tb_rekammedis_ibfk_1` FOREIGN KEY (`id_pasien`) REFERENCES `tb_pasien` (`id_pasien`),
  ADD CONSTRAINT `tb_rekammedis_ibfk_2` FOREIGN KEY (`id_dokter`) REFERENCES `tb_dokter` (`id_dokter`),
  ADD CONSTRAINT `tb_rekammedis_ibfk_3` FOREIGN KEY (`id_poli`) REFERENCES `tb_poliklinik` (`id_poli`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
