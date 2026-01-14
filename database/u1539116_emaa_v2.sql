-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Jan 13, 2026 at 02:05 PM
-- Server version: 10.11.14-MariaDB-cll-lve
-- PHP Version: 8.4.14

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `u1539116_emaa_v2`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id_admin` varchar(11) NOT NULL,
  `nm_admin` varchar(255) NOT NULL,
  `username_admin` varchar(255) NOT NULL,
  `password_admin` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `akhwat`
--

CREATE TABLE `akhwat` (
  `id_akhwat` varchar(11) NOT NULL,
  `nm_akhwat` varchar(255) NOT NULL,
  `tempatlahir_akhwat` varchar(255) DEFAULT NULL,
  `tanggallahir_akhwat` date DEFAULT NULL,
  `goldar_akhwat` varchar(3) DEFAULT NULL,
  `suku_akhwat` varchar(255) DEFAULT NULL,
  `status_akhwat` varchar(255) DEFAULT NULL,
  `pendidikan_akhwat` varchar(255) DEFAULT NULL,
  `pekerjaan_akhwat` varchar(255) DEFAULT NULL,
  `hobi_akhwat` varchar(255) DEFAULT NULL,
  `motto_akhwat` varchar(255) DEFAULT NULL,
  `kriteria_akhwat` varchar(255) DEFAULT NULL,
  `hp_akhwat` varchar(20) DEFAULT NULL,
  `email_akhwat` varchar(255) DEFAULT NULL,
  `alamat_akhwat` varchar(255) DEFAULT NULL,
  `password_akhwat` varchar(255) NOT NULL,
  `foto_akhwat` varchar(255) DEFAULT NULL,
  `tanggaldaftar_akhwat` date DEFAULT NULL,
  `statusdaftar_akhwat` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `akhwat`
--

INSERT INTO `akhwat` (`id_akhwat`, `nm_akhwat`, `tempatlahir_akhwat`, `tanggallahir_akhwat`, `goldar_akhwat`, `suku_akhwat`, `status_akhwat`, `pendidikan_akhwat`, `pekerjaan_akhwat`, `hobi_akhwat`, `motto_akhwat`, `kriteria_akhwat`, `hp_akhwat`, `email_akhwat`, `alamat_akhwat`, `password_akhwat`, `foto_akhwat`, `tanggaldaftar_akhwat`, `statusdaftar_akhwat`) VALUES
('EA899', 'Julia Aningsih', 'Kupang', '1991-12-09', 'b', 'Jambi', 'lajang', 'sma', 'Wiraswasta', 'Memasak dan Membuat Kue', 'Selalu Tersenyum', 'Ingin mendapatkan jodoh yang baik, soleh dan sayang kepada ibu saya', '0812789465465', 'aningsig@gmail.com', 'Jalan kupang raya ', '1234567', '63bd6091aefcd.png', '2023-01-10', ''),
('NI775', 'Dinda Kirana', 'Jakarta', '1954-10-05', 'a', 'Kalimantan', 'lajang', 'srata1', 'Karyawan Swasta', 'Olahraga dan Musik', 'Selalu ingin senang dan riang', 'Mencari Laki Laki yang soleh', '08124578965', 'dindakirana@gmail.com', 'Jalan Sisingamangaraja Kebayoran Baru Jakarta Selatan', '1234', '63bd53633a074.png', '2023-01-10', '');

-- --------------------------------------------------------

--
-- Table structure for table `ikhwan`
--

CREATE TABLE `ikhwan` (
  `id_ikhwan` varchar(11) NOT NULL,
  `nm_ikhwan` varchar(255) NOT NULL,
  `tempatlahir_ikhwan` varchar(255) DEFAULT NULL,
  `tanggallahir_ikhwan` date DEFAULT NULL,
  `goldar_ikhwan` varchar(3) DEFAULT NULL,
  `suku_ikhwan` varchar(255) DEFAULT NULL,
  `status_ikhwan` varchar(255) DEFAULT NULL,
  `pendidikan_ikhwan` varchar(255) DEFAULT NULL,
  `pekerjaan_ikhwan` varchar(255) DEFAULT NULL,
  `hobi_ikhwan` varchar(255) DEFAULT NULL,
  `motto_ikhwan` varchar(255) DEFAULT NULL,
  `kriteria_ikhwan` varchar(255) DEFAULT NULL,
  `hp_ikhwan` varchar(20) DEFAULT NULL,
  `email_ikhwan` varchar(255) DEFAULT NULL,
  `alamat_ikhwan` varchar(255) DEFAULT NULL,
  `password_ikhwan` varchar(255) NOT NULL,
  `foto_ikhwan` varchar(255) DEFAULT NULL,
  `tanggaldaftar_ikhwan` date DEFAULT NULL,
  `statusdaftar_ikhwan` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `ikhwan`
--

INSERT INTO `ikhwan` (`id_ikhwan`, `nm_ikhwan`, `tempatlahir_ikhwan`, `tanggallahir_ikhwan`, `goldar_ikhwan`, `suku_ikhwan`, `status_ikhwan`, `pendidikan_ikhwan`, `pekerjaan_ikhwan`, `hobi_ikhwan`, `motto_ikhwan`, `kriteria_ikhwan`, `hp_ikhwan`, `email_ikhwan`, `alamat_ikhwan`, `password_ikhwan`, `foto_ikhwan`, `tanggaldaftar_ikhwan`, `statusdaftar_ikhwan`) VALUES
('FN710', 'Agus Soni Setiawan', 'Pamulang', '1030-12-29', 'b', 'Sumatera', 'duda', 'diploma', 'Marbot Masjid', 'Bermain Gitar dan Bernyanyi', 'Semoga semua berjalan baik', 'Mencari yang baik dan sopan', '0812456899236', 'agussoni@gmail.com', 'Jalan Pamulang Raya', '123456', '63bd53cb9a773.png', '2023-01-10', ''),
('UZ757', 'Fian Sopian', 'Jambi', '1987-12-09', 'a', 'Jawa', 'lajang', 'sma', 'Teknisi', 'Sepakbola dan Renang', 'Selalu Beribahah kepada Allah', 'Semoga mendapatkan wanita yang soleha', '0812456789', 'fiansopian@gmail.com', 'Jalan haji unai Cengkareng', '123456', '63bd603293b59.png', '2023-01-10', ''),
('YP892', 'Yudha Pratama', 'Surabaya', '2002-02-02', 'ab', 'Sulawesi', 'lajang', 'sma', 'Pemain Bola', 'Bermain Musik', 'Santai ajh lah kalo hidup itu', 'Mencari yang baik ajh lah', '081245789541', 'yudha@gmail.com', 'Jalan Pejuang Jakarta Selatan', '123456', '63bd5d28a2c08.png', '2023-01-10', '');

-- --------------------------------------------------------

--
-- Table structure for table `inventaris_bagian`
--

CREATE TABLE `inventaris_bagian` (
  `id_bagian` int(11) UNSIGNED NOT NULL,
  `nama_bagian` varchar(255) DEFAULT NULL,
  `keterangan_bagian` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;

--
-- Dumping data for table `inventaris_bagian`
--

INSERT INTO `inventaris_bagian` (`id_bagian`, `nama_bagian`, `keterangan_bagian`) VALUES
(3, 'Ruang Marbout', 'Ruangan Khusus Marbout Istirahat'),
(4, 'Ruang ABH', 'Ruangan Aula Buya Hamka tempat Resepsi Pernikahan'),
(5, 'Ruang Kantor ', 'Ruangan Kantor Masjid Agung Al Azhar'),
(6, 'Ruang Utama ', 'Ruang Utama Shalat Masjid'),
(7, 'Ruang Kelas Kursus', 'Ruang Kelas Kursus Al Azhar'),
(8, 'Ruang Gudang', 'Ruangan Gudang Teknisi'),
(9, 'Ruang Masjid', 'Masjid Agung Al Azhar ');

-- --------------------------------------------------------

--
-- Table structure for table `inventaris_datainventaris`
--

CREATE TABLE `inventaris_datainventaris` (
  `id_datainventaris` int(11) UNSIGNED NOT NULL,
  `nama_datainventaris` varchar(255) DEFAULT NULL,
  `jenis_datainventaris` varchar(255) DEFAULT NULL,
  `stok_datainventaris` int(25) DEFAULT NULL,
  `keterangan_datainventaris` varchar(255) DEFAULT NULL,
  `tgl_datainventaris` varchar(25) DEFAULT NULL,
  `foto_datainventaris` varchar(255) DEFAULT NULL,
  `ukuran_file` int(25) DEFAULT NULL,
  `id_kategori` int(25) DEFAULT NULL,
  `id_merk` int(25) DEFAULT NULL,
  `id_satuan` int(25) DEFAULT NULL,
  `id_bagian` int(25) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;

--
-- Dumping data for table `inventaris_datainventaris`
--

INSERT INTO `inventaris_datainventaris` (`id_datainventaris`, `nama_datainventaris`, `jenis_datainventaris`, `stok_datainventaris`, `keterangan_datainventaris`, `tgl_datainventaris`, `foto_datainventaris`, `ukuran_file`, `id_kategori`, `id_merk`, `id_satuan`, `id_bagian`) VALUES
(3, 'LCD Proyektor Lumance 5000', 'Bergerak Lambat', 1, 'LCD yang berada diruang utama ada yang sudah rusak', '2021-07-07', '1625130722_e093b519b5e97f3ffe80.jpg', 4108, 4, 1, 7, 3),
(4, 'HP Tablet Samsung', 'Bergerak Lambat', 1, '1.) Kondisi Barang masih Bagus\r\n2.) Digunakan untuk Layanan WA Center\r\n3.) Berada di ruang ICT', '2021-07-29', '1625130694_72fdb45e0915426d8baf.jpg', 7686, 5, 7, 7, 5),
(9, 'AC Panasonic ', 'Bergerak Lambat', 1, '1.) Spek AC 4 pk\r\n2.) Kondisi Barang Masih Bagus\r\n3.) Berada di ruang kantor Takmir Masjid Agung Al Azhar\r\n4.) Perawatan Berkala 6 Bulan sekali', '2021-11-03', '1635925358_9ce83f931faf5e796d15.jpg', 2121, 4, 1, 7, 5),
(11, 'TV Panasonic', 'Bergerak Lambat', 3, '1.) Kondisi Barang Bagus\r\n2.) Ukuran TV 32 Inch\r\n3.) Berada di Ruang Multimedia Kantor Takmir MAA\r\n4.) Digunakan untuk monitor CCTV', '2021-12-30', '1640835250_115d9a5614c43bbe9b8a.jpg', 1236878, 5, 1, 6, 5),
(12, 'Wireless Broadband Router ', 'Bergerak Lambat', 1, 'Di ruang Multimedia ', '2021-12-30', '1640835412_42016e874610371946e7.jpg', 1029601, 5, 6, 6, 5),
(13, 'Monitor S19D300', 'Bergerak Lambat', 1, 'Di Ruang Multimedia ', '2021-12-30', '1640835628_a9860fdbe6318800b0e0.jpg', 1103061, 5, 7, 6, 5),
(14, 'Edirol By Roland ', 'Bergerak Lambat', 1, 'Di Ruang Multimedia ', '2021-12-30', '1640835784_0bcfdcd702b44536ef9f.jpg', 1349830, 5, 8, 6, 5),
(15, 'Panasonic WV -CU650', 'Bergerak Lambat', 1, 'Di Ruang Multimedia ', '2021-12-30', '1640835951_c22beea3f60432dd7f13.jpg', 1320847, 5, 1, 6, 5),
(16, 'Monitor FLATRON L1742SE', 'Bergerak Lambat', 1, 'Di Ruang Multimedia ', '2021-12-30', '1640836154_7af0e576ccbb6005910a.jpg', 1013695, 5, 9, 6, 5),
(17, 'Jam Seiko', 'Bergerak Lambat', 1, 'Di Ruang Multimedia ', '2021-12-30', '1640836349_357ed0c630499ca0588c.jpg', 1038268, 5, 10, 6, 5),
(18, 'DVR CCTV ', 'Bergerak Lambat', 2, '1.) Kondisi Barang Bagus\r\n2.) Berada di Ruang Multimedia Kantor Takmir MAA\r\n3.) Digunakan untuk Media Keamanan di lingkungan MAA', '2021-12-30', '1640836440_cbb111b5097c86fdf58a.jpg', 1205525, 5, 16, 6, 5),
(19, 'Mesin Foto Copy DC S2320', 'Bergerak Lambat', 1, '1.) Kondisi Barang Masih Bagus\r\n2.) Berada di ruang Multimedia', '2021-12-30', '1640836644_51afe96e2c013633b91e.jpg', 1192309, 5, 11, 6, 5),
(20, 'Monitor PC Ruang Multimedia', 'Bergerak Lambat', 1, '1.) Kondisi Barang Masih Bagus\r\n2.) Ukuran TV 21 Inch\r\n', '2021-12-30', '1640837036_75f61dd563ae3b422266.jpg', 993617, 5, 9, 6, 5),
(21, 'Monitor PC Livestreaming', 'Bergerak Lambat', 1, '1.) Kondisi Barang Masih Bagus\r\n2.) Berada di ruang Multimedia\r\n3.) Ukuran TV 32 Inch', '2021-12-30', '1640837215_bd5a4b079693e88a160f.jpg', 1408457, 5, 9, 6, 5),
(24, 'PC Unit Ruang Multimedia', 'Bergerak Lambat', 1, '1.) Spek Motherboard Intel, Processor Core2(Duo), RAM 2 Gb, Harddisk 500 Gb\r\n2.) Kondisi Masih Bagus\r\n3.) Perawatan Berkala 1 Tahun', '2021-12-30', '1640837599_401f363f05b7f0701859.jpg', 1152077, 5, 14, 6, 5),
(25, 'PC Unit Live Streaming ', 'Bergerak Lambat', 1, '1.) Spek Motherboard ASUS, Prcessor I5, RAM 8 GB, Harddisk 1 TB\r\n2.) Kondisi Masih Bagus\r\n3.) Perawatan Berkala 1 Tahun sekali', '2021-12-30', '1640837767_6ea2d95412da588181cf.jpg', 1207640, 5, 15, 6, 5),
(26, 'Mouse', 'Bergerak Lambat', 1, 'Di Ruang Multimedia', '2021-12-30', '1640837975_828c2ed0eda2f6d92b87.jpg', 1363574, 5, 16, 6, 5),
(27, 'Mouse', 'Bergerak Lambat', 1, 'Ruang Multimedia', '2021-12-30', '1640838095_68de8e4efb716a915885.jpg', 1545674, 5, 17, 6, 5),
(29, 'Kamera Mirrorless Canon EOS M6', 'Bergerak Lambat', 1, '1.) Kondisi Barang Masih Bagus\r\n2.) Wakaf dari Ustad Ahidin\r\n3.) Perawatan Berkala 1 Tahun sekali', '2021-12-30', '1640838505_e3fc295e83971791c057.jpg', 1472333, 5, 19, 6, 5),
(30, 'Mic Wireless Hollyland', 'Bergerak Lambat', 1, '1.) Kondisi Barang masih bagus\r\n2.) Digunakan untuk kegiatan Podcast dan Livestreaming\r\n3.) Dirawat dengan baik\r\n4.) 1 unit terdiri dari 2 Mic dan 1 Receiver', '2021-12-30', '1640838622_7b6ad4c9377ea0c3866e.jpg', 1192408, 5, 20, 7, 5),
(31, 'Tripod No Merk', 'Bergerak Lambat', 1, '1.) Kondisi Barang sudah rusak namun masih dapat digunakan\r\n2.) Jarang digunakan karena perekat sudah rusak', '2021-12-30', '1640845295_5a1cb6d21aa5145bc899.jpg', 1131248, 5, 16, 6, 5),
(32, 'Tripod Fotopro X2 LIte', 'Bergerak Lambat', 2, '1.) Kondisi Barang Masih Bagus\r\n2.) Digunakan untuk kegiatan Livestreaming', '2021-12-30', '1640845372_9bdeb6db809cda81f1ff.jpg', 1116577, 5, 21, 6, 5),
(34, 'Lensa Kamera DSLR 75-300mm ', 'Bergerak Lambat', 1, '1.) Kondisi Barang Masih Bagus\r\n2.) Jarang sekali digunakan \r\n3.) Perawatan berkala 1 Tahun sekali', '2021-12-30', '1640845741_16cb5931a65ffc0abd09.jpg', 1208914, 5, 23, 6, 5),
(35, 'Kamera DSLR Canon EOS 80D', 'Bergerak Lambat', 1, '1.) Kondisi Barang Masih Bagus\r\n2.) Lensa 110/120mm\r\n3.) Perawatan Berkala 1 Tahun sekali', '2021-12-30', '1640845910_cebf049349fc5b2528f4.jpg', 1156113, 5, 24, 6, 5),
(36, 'Kamera DSLR Canon 550D', 'Bergerak Lambat', 1, '1.) Kondisi Barang Masih Bagus\r\n2.) Lensa Kamera 100/80mm\r\n3.) Perawatan Berkala 1 Tahun sekali', '2021-12-30', '1640846077_09576b16e9fbfe112888.jpg', 1127931, 5, 25, 6, 5),
(37, 'Modem Telkom Orbit', 'Bergerak Lambat', 1, '1.) Kondisi Barang Masih Bagus\r\n2.) Digunakan untuk backup Internet \r\n3.) Untuk kegiatan Live Streaming', '2021-12-30', '1640846257_a230e7c0ee18c1436fbb.jpg', 1127242, 5, 26, 6, 5),
(39, 'Mini Mixer Interface  ', 'Bergerak Lambat', 1, '1.) Kondisi Masih Bagus\r\n2.) Digunakan untuk kegiatan Zoom Meeting Staf ICT\r\n3.) Perawatan 1 Tahun sekali', '2021-12-30', '1640846538_678eb1573eefb955f500.jpg', 1426654, 5, 28, 6, 5),
(41, 'PC Unit Staf ICT ', 'Bergerak Lambat', 1, '1.) Spek AMD Ryzen 5 3400G with Radeon Vega Graphics 3.70 GHz, RAM 16 GB, Harddisk 2 TB\r\n2.) Kondisi Masih Bagus\r\n3.) Perawatan Berkala 1 Tahun sekali', '2021-12-30', '1640846933_d58a210c38c2ed159bdc.jpg', 1048834, 5, 30, 6, 5),
(42, 'Mini PC Unit Zotach', 'Bergerak Lambat', 1, '1.) Spek Motherboard Processor Intel 2957,vga 1gb,  Harddisk 500gb\r\n2.) Kondisi Masih Bagus\r\n3.) Digunakan untuk tayangan Aplikasi E-MAA ', '2021-12-30', '1640847047_73942f009fca72814b36.jpg', 1316065, 5, 31, 6, 5),
(43, 'Monitor Staf ICT', 'Bergerak Lambat', 1, '1.) Kondisi Masih Bagus\r\n2.) Ukuran Monitor 32 Inch\r\n3.) Berada di Ruang ICT', '2021-12-30', '1640847152_6855f0a68f94c896f8f0.jpg', 1081063, 5, 32, 6, 5),
(45, 'Printer Epson L300', 'Bergerak Lambat', 1, '1.) Kondisi Masih Bagus\r\n2.) Sudah pernah 1 kali service karena Rollingnya rusak\r\n3.) Berada di meja Staf ICT', '2021-12-30', '1640847424_b42a334f3388aae1851f.jpg', 1118381, 5, 34, 6, 5),
(47, 'Jam Bandul Junghans', 'Bergerak Lambat', 1, '1.) Kondisi Barang Masih Bagus\r\n2.) Sudah pernah 1 kali service\r\n3.) Perawatan Berkala 5 tahun sekali', '2021-12-30', '1640847721_05e562a2643f25b65b7d.jpg', 1388693, 5, 36, 6, 5),
(48, 'TV Samsung', 'Bergerak Lambat', 1, '1.) Kondisi Barang Bagus\r\n2.) Ukuran TV 32 Inch\r\n3.) Berada di Ruang Tamu Kantor Takmir MAA\r\n', '2021-12-30', '1640847787_47d83fd7a164b530aba0.jpg', 1075811, 5, 7, 6, 5),
(50, 'Kursi Kayu Jati', 'Bergerak Lambat', 1, '1.) Kursi masih sangat kokoh dan bagus\r\n2.) Inventaris lama \r\n3.) Berada di Ruang Tamu Kantor Takmir MAA', '2021-12-30', '1640848033_48a82d63fce65b2f2d8f.jpg', 1140412, 5, 16, 6, 5),
(51, 'PC Unit ASUS All In One', 'Bergerak Lambat', 1, '1.) Spek Motherboard Asus, Processor I3, RAM 4 GB, Harddisk 500GB\r\n2.) Kondisi Barang Masih Bagus\r\n3.) Perawatan Berkala 1 tahun sekali ', '2021-12-30', '1640848098_db960d18b06bcd30f91a.jpg', 1175233, 5, 13, 6, 5),
(52, 'Telpon Kantor ', 'Bergerak Lambat', 2, 'Ruang Mas Basar ', '2021-12-30', '1640848178_60bb56bc7e28d3c8cc3d.jpg', 1162303, 5, 1, 6, 5),
(55, 'Scanner Plustek SmartOffice PS3150U', 'Bergerak Lambat', 1, '1.) Kondisi Barang Masih Bagus\r\n2.) Saat ini jarang dipakai\r\n3.) Berada di ruang Multimedia', '2021-12-30', '1640848546_8a5b9535b73430865fc4.jpg', 1199737, 5, 39, 6, 5),
(56, 'Monitor Kepala Kantor', 'Bergerak Lambat', 1, '1.) Kondisi Barang Masih Bagus\r\n2.) Ukuran 24 Inch', '2021-12-30', '1640848670_536d0f67ffc558b2a8d6.jpg', 956873, 5, 7, 6, 5),
(59, 'Speaker PC Kepala Kantor MAA', 'Bergerak Lambat', 1, '1.) Kondisi Masih Bagus\r\n2.) Kabel Jak sudah rusak namun masih berfungsi \r\n3.) Speaker Aktiv', '2021-12-30', '1640848987_d6f25c8fd197780234fa.jpg', 1205254, 5, 40, 6, 5),
(60, 'PC Unit Kepala Kantor MAA', 'Bergerak Lambat', 1, '1.) Spek Motherboard Sim X, Processor Core 2 (Duo), RAM 3 GB, Harddisk 160 GB\r\n2.) Kondisi Masih Bagus\r\n3.) Perawatan 1 Tahun sekali', '2021-12-30', '1640849125_9ceeb2b6164dad790b9b.jpg', 1142920, 5, 41, 6, 5),
(61, 'Printer Epson L120', 'Bergerak Lambat', 1, '1.) Kondisi Barang Masih Bagus\r\n2.) Tinta Full Colour\r\n3.) Perawatan Berkala 1 Tahun sekali', '2021-12-30', '1640849258_ec2f13b4026158af9450.jpg', 1102346, 5, 42, 6, 5),
(63, 'Monitor Staf  Penerimaan', 'Bergerak Lambat', 1, '1.) Kondisi Masih Bagus\r\n2.) Ukuran 21 Inch', '2021-12-30', '1640849426_ac6c6da74ec2ffa0abeb.jpg', 1100617, 5, 43, 6, 5),
(64, 'PC Unit Staf Penerimaan', 'Bergerak Lambat', 1, '1.) Spek Motherboard ASUS, Processor I3, RAM 4 GB, Harddisk 450GB\r\n2.) Terinstal Windows 10 \r\n3.) Perawatan PC 1 tahun sekali ', '2022-10-25', '1666663829_1518118b7a57643302ff.jpg', 19973, 5, 13, 6, 5),
(65, 'Mesin Hitung Uang', 'Bergerak Lambat', 1, '1.) Kondisi Masih Bagus\r\n2.) Berada di Ruang Staf Bagian Penerimaan', '2021-12-30', '1640849596_edcf7aa511e044a59aca.jpg', 1325600, 5, 44, 6, 5),
(66, 'Bukti Kas Pengeluaran PEKAPEMA', 'Bergerak Lambat', 26, 'Di Lemari Bawah ', '2022-01-04', '1641259817_d5d660295910356fa5ef.jpg', 1014291, 5, 46, 6, 5),
(67, 'Buku Catatan Kosong ', 'Bergerak Lambat', 153, 'Di Ruang Lemari Bawah ', '2022-01-04', '1641260180_5f553b341d7f60870982.jpg', 978599, 5, 47, 6, 5),
(68, 'Kertas HVS Kopsurat Masjid', 'Bergerak Lambat', 6, 'Lemari Bawah LB 3', '2022-01-04', '1641260472_db5b71429155d58281e6.jpg', 1077130, 5, 48, 6, 5),
(69, 'Serifikat Pengislaman Biru', 'Bergerak Lambat', 1, 'Diruang Lemari Bawah LB 1', '2022-01-04', '1641260564_22fbd2d7f5f80277bd9b.jpg', 1294028, 5, 49, 14, 5),
(70, 'Kertas Cover Biru Kuning', 'Bergerak Lambat', 2, 'Di Lemari Bawah LB 1', '2022-01-04', '1641260891_a081231ddaa80235aca2.jpg', 1325831, 5, 50, 14, 5),
(71, 'Amplop Besar A4 Coklat', 'Bergerak Lambat', 2, 'Di Lemari Bawah LB 2', '2022-01-04', '1641261024_c033ad5505c71cd78209.jpg', 1228198, 5, 51, 14, 5),
(72, 'Amplop Besar Folio Coklat', 'Bergerak Lambat', 2, 'Di Lemari Bawah LB 1', '2022-01-04', '1641261152_e25e272c029929764e8e.jpg', 1100688, 5, 51, 14, 5),
(73, 'Kertas DP4 Warna Hijau', 'Bergerak Lambat', 2, 'Di Lemari Bawah LB 1', '2022-01-04', '1641261275_7251c2f98e56ba9b0014.jpg', 1135717, 5, 50, 14, 5),
(74, 'Bukti Kas Penerimaan Masjid', 'Bergerak Lambat', 5, 'Di Lemari Bawah LB 2', '2022-01-04', '1641262002_6a17f3a550e607c33c51.jpg', 1131829, 5, 52, 6, 5),
(75, 'Bukti Kas Pengeluaran Masjid', 'Bergerak Lambat', 5, 'Di Lemari Bawah LB 2', '2022-01-04', '1641262092_bea8cdc3c5c8fbd9e603.jpg', 1115249, 5, 53, 6, 5),
(76, 'Bukti Pengeluaran Kas Kecil Masjid', 'Bergerak Lambat', 94, 'Di Lemari Bawah LB 2', '2022-01-04', '1641262224_d0e4ae48ca1889baaaca.jpg', 1093486, 5, 54, 6, 5),
(77, 'Formulir Pendaftaran ABH ', 'Bergerak Lambat', 14, 'Di Lemari Bawah LB 2', '2022-01-04', '1641262426_104f1cef8ba750d42d70.jpg', 1279432, 5, 55, 6, 5),
(78, 'Tanda Terima Sumbangan / Waqaf Masjid', 'Bergerak Lambat', 5, 'Di Lemari Bawah LB 2', '2022-01-04', '1641262676_b1babfbbc41c6336e57c.jpg', 1082230, 5, 56, 6, 5),
(79, 'TV Sharp', 'Bergerak Lambat', 3, '1.) Kondisi Barang masih Bagus namun Standing Bracket rodanya sudah ada yang  rusak\r\n2.) Perawatan 1 Tahun sekali\r\n3.) Berada di Ruang Aula Buya Hamka\r\n', '2022-10-25', '1666663540_d6186f009a8c863e2a6b.jpg', 453318, 5, 57, 6, 4),
(80, 'Projector Panasonic', 'Bergerak Lambat', 2, '1.) Kondisi Barang masih Bagus\r\n2.) Berada di Aula Buya Hamka\r\n3.) Perawatan 1 tahun sekali', NULL, '1666662648_d6f82852ebb346a58b31.jpg', 121788, 5, 58, 6, 4),
(81, 'TV LG', 'Bergerak Lambat', 2, '1.) Kondisi Masih Bagus\r\n2.) Berada di Ruang Utama Masjid\r\n3.) Perawatan 6 Bulan sekali', '2022-10-25', '1666662450_cda73271aa11d53311f0.jpg', 288750, 5, 9, 6, 9),
(82, 'AC Daikin', 'Bergerak Lambat', 1, '1.) Kondisi masih Bagus\r\n2.) Perawatn Berkala 6 bulan sekali\r\n3.) Berada di Ruang Tamu Kantor Takmir', NULL, '1678444362_7333734e75140e0c7b38.jpg', 2041915, 2, 37, 6, 5);

-- --------------------------------------------------------

--
-- Table structure for table `inventaris_kategori`
--

CREATE TABLE `inventaris_kategori` (
  `id_kategori` int(11) UNSIGNED NOT NULL,
  `nama_kategori` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;

--
-- Dumping data for table `inventaris_kategori`
--

INSERT INTO `inventaris_kategori` (`id_kategori`, `nama_kategori`) VALUES
(1, 'Inventaris Kebersihan'),
(2, 'Inventaris Kelistrikan'),
(4, 'Inventaris Gedung'),
(5, 'Inventaris Perkantoran'),
(6, 'Inventaris Sound System');

-- --------------------------------------------------------

--
-- Table structure for table `inventaris_merk`
--

CREATE TABLE `inventaris_merk` (
  `id_merk` int(11) UNSIGNED NOT NULL,
  `nama_merk` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;

--
-- Dumping data for table `inventaris_merk`
--

INSERT INTO `inventaris_merk` (`id_merk`, `nama_merk`) VALUES
(1, 'Panasonic'),
(2, 'Seenheizer'),
(3, 'Toa'),
(4, 'Hewlett Packard'),
(5, 'Koperasi'),
(6, 'Linksys'),
(7, 'Samsung'),
(8, 'Roland'),
(9, 'LG'),
(10, 'Seiko'),
(11, 'Fuji Xerox'),
(12, 'Genius'),
(13, 'Asus'),
(14, 'Predator'),
(15, 'Dazumba'),
(16, 'No Merk'),
(17, 'Deluxe'),
(18, 'Komic Gaming Gfar'),
(19, 'Canon EOS M6'),
(20, 'Hollyland'),
(21, 'Fotopro X2 Lite'),
(22, 'Expansion'),
(23, 'Canon'),
(24, 'Canon EOS 80D '),
(25, 'Canon 550D'),
(26, 'Huawei'),
(27, 'DBE Accoustics'),
(28, 'Ashley Speed Up6'),
(29, 'Soncear'),
(30, 'Raptor'),
(31, 'Zotach'),
(32, 'SPC'),
(33, 'ClipTech'),
(34, 'Epson L300'),
(35, 'Logitech'),
(36, 'Junghans'),
(37, 'Daikin '),
(38, 'Komic'),
(39, 'Plustek'),
(40, 'Simbadda'),
(41, 'Sim-X'),
(42, 'Epson'),
(43, 'View Sonic'),
(44, 'Dynamic 993ev'),
(46, 'Pekapema'),
(47, 'Buku Catatan '),
(48, 'Kertas Kosong Uk Folio'),
(49, 'Sertifikat Pengislaman'),
(50, 'Kertas Cover Uk Folio'),
(51, 'Amplop'),
(52, 'Buku Bukti Kas Penerimaan'),
(53, 'Buku Bukti Kas Pengeluaran'),
(54, 'Buku Bukti Pengeluaran Kas Kecil'),
(55, 'Buku Formulir Pendaftaran '),
(56, 'Buku Tanda Terima Sumbangan'),
(57, 'Sharp');

-- --------------------------------------------------------

--
-- Table structure for table `inventaris_perawatan`
--

CREATE TABLE `inventaris_perawatan` (
  `id_perawatan` int(25) NOT NULL,
  `keterangan_perawatan` varchar(255) DEFAULT NULL,
  `tgl_perawatan` varchar(25) DEFAULT NULL,
  `tgl_update` varchar(25) DEFAULT NULL,
  `id_datainventaris` int(24) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;

--
-- Dumping data for table `inventaris_perawatan`
--

INSERT INTO `inventaris_perawatan` (`id_perawatan`, `keterangan_perawatan`, `tgl_perawatan`, `tgl_update`, `id_datainventaris`) VALUES
(2, 'Membersihkan Layar dan Mesin LCD', '2021-07-01', '2022-01-01', 3),
(3, 'Membersihkan area dalam Tablet', '2021-07-01', '2021-12-01', 4),
(4, 'Pembersihan indoor AC dan Outdoor', '2021-11-03', '2021-12-03', 9);

-- --------------------------------------------------------

--
-- Table structure for table `inventaris_satuan`
--

CREATE TABLE `inventaris_satuan` (
  `id_satuan` int(11) UNSIGNED NOT NULL,
  `nama_satuan` varchar(255) DEFAULT NULL,
  `keterangan_satuan` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;

--
-- Dumping data for table `inventaris_satuan`
--

INSERT INTO `inventaris_satuan` (`id_satuan`, `nama_satuan`, `keterangan_satuan`) VALUES
(4, 'Pcs', 'Pcs'),
(5, 'Btl', 'Botol'),
(6, 'Bh', 'Buah'),
(7, 'Unit', 'Unit'),
(8, 'Eks', 'Eksemplar'),
(9, 'Kg', 'Kilogram'),
(10, 'Mtr', 'Meter'),
(11, 'Ltr', 'Liter'),
(12, 'Box', 'Box'),
(13, 'Bks', 'Bungkus'),
(14, 'Duz', 'Duz'),
(15, 'Lsn', 'Lusin');

-- --------------------------------------------------------

--
-- Table structure for table `marbout_bahasa`
--

CREATE TABLE `marbout_bahasa` (
  `id_bahasa` int(11) UNSIGNED NOT NULL,
  `jenisbahasa` varchar(30) DEFAULT NULL,
  `bahasa` varchar(50) DEFAULT NULL,
  `kemampuan` varchar(15) DEFAULT NULL,
  `id_marbout` int(10) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;

--
-- Dumping data for table `marbout_bahasa`
--

INSERT INTO `marbout_bahasa` (`id_bahasa`, `jenisbahasa`, `bahasa`, `kemampuan`, `id_marbout`) VALUES
(1, 'Asing', 'Bahasa Inggris', 'Aktif', 1),
(2, 'Daerah', 'Bahasa Jawa', 'Pasif', 1),
(3, 'Nasional', 'Bahasa Indonesia', 'Aktif', 1);

-- --------------------------------------------------------

--
-- Table structure for table `marbout_datakel`
--

CREATE TABLE `marbout_datakel` (
  `id_datakel` int(25) NOT NULL,
  `nik` int(25) DEFAULT NULL,
  `namadatakel` varchar(255) DEFAULT NULL,
  `tempat_lahir` varchar(25) DEFAULT NULL,
  `tgl_lahir` varchar(25) DEFAULT NULL,
  `pendidikan` varchar(25) DEFAULT NULL,
  `pekerjaan` varchar(25) DEFAULT NULL,
  `status_hub` varchar(25) DEFAULT NULL,
  `id_marbout` int(25) DEFAULT NULL,
  `foto` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;

--
-- Dumping data for table `marbout_datakel`
--

INSERT INTO `marbout_datakel` (`id_datakel`, `nik`, `namadatakel`, `tempat_lahir`, `tgl_lahir`, `pendidikan`, `pekerjaan`, `status_hub`, `id_marbout`, `foto`) VALUES
(1, 2147483647, 'Puspita Suswanti', 'Jakarta', '2021-06-01', 'S1', 'Karyawan Swasta', 'Istri', 1, NULL),
(2, 2147483647, 'Callysta Rizqia Kamila', 'Jakarta', '2021-06-28', 'S1', 'Ibu Rumah Tangga', 'Istri', 2, NULL),
(3, 0, 'Evy Yulia', '-', '1969-07-31', 'SLTA', 'Ibu Rumah Tangga', 'Istri', 6, NULL),
(4, 0, 'Al Mardiati', '-', '1966-05-13', 'SLTA', 'Ibu Rumah Tangga', 'Istri', 7, NULL),
(5, 0, 'Rina Rostiani', 'Sumedang', '1987-11-30', 'SLTA', 'Ibu Rumah Tangga', 'Istri', 9, NULL),
(6, 0, 'Endah Rahayu', 'Banyumas ', '1992-03-22', 'SLTA', 'Ibu Rumah Tangga', 'Istri', 10, NULL),
(7, 0, 'Aan Anisah ', '-', '1978-06-27', 'SLTA', 'Ibu Rumah Tangga', 'Istri', 11, NULL),
(8, 0, 'Sugito', 'Grobogan', '1978-04-12', 'SLTA', 'Karyawan Swasta ', 'Suami', 12, NULL),
(9, 0, 'Neni Haryani ', 'Jakarta', '1984-04-17', 'SLTA', 'Ibu Rumah Tangga', 'Istri', 15, NULL),
(10, 123456, 'Istri Januar', 'Jakarta', '2024-01-11', 'D3', 'Ibu Rumah Tangga', 'Istri', 16, 'd8a6a52571a3b7604db845e09.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `marbout_datakel2`
--

CREATE TABLE `marbout_datakel2` (
  `id_datakel2` int(11) UNSIGNED NOT NULL,
  `nik2` varchar(30) DEFAULT NULL,
  `namadatakel2` varchar(255) DEFAULT NULL,
  `tempat_lahir2` varchar(25) DEFAULT NULL,
  `tgl_lahir2` varchar(25) DEFAULT NULL,
  `jenkel2` varchar(10) DEFAULT NULL,
  `pendidikan2` varchar(25) DEFAULT NULL,
  `pekerjaan2` varchar(25) DEFAULT NULL,
  `status_hub2` varchar(25) DEFAULT NULL,
  `foto2` varchar(255) DEFAULT NULL,
  `id_marbout` int(10) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;

--
-- Dumping data for table `marbout_datakel2`
--

INSERT INTO `marbout_datakel2` (`id_datakel2`, `nik2`, `namadatakel2`, `tempat_lahir2`, `tgl_lahir2`, `jenkel2`, `pendidikan2`, `pekerjaan2`, `status_hub2`, `foto2`, `id_marbout`) VALUES
(1, '92983989238923', 'Callysta Rizqia Kamila', 'Jakarta', '2021-06-22', 'Laki-laki', 'SD', 'Belum Bekerja', 'Anak Kandung', NULL, 1),
(2, '92983989238922', 'Rizqi Azhar Kamil', 'Jakarta', '2021-06-04', 'Laki-laki', 'SD', 'Belum Bekerja', 'Anak Kandung', NULL, 1),
(3, '92983989238923', 'Rizqi Azhar Kamil', 'Jakarta', '2021-06-05', 'Laki-laki', 'SD', 'Belum Bekerja', 'Anak Kandung', NULL, 2),
(4, '-', 'Aulia Rahmah', '-', '1994-08-27', 'Perempuan', 'SD', '-', 'Anak Kandung', NULL, 6),
(5, '-', 'Mudatul Al Giyaa', '-', '2000-04-15', 'Perempuan', 'SD', '-', 'Anak Kandung', NULL, 6),
(6, '-', 'Zora Aghnia', '-', '2009-01-13', 'Perempuan', 'SD', '-', 'Anak Kandung', NULL, 6),
(7, '-', 'Tsalita Anwar Hanafi', 'Bogor', '1997-06-30', 'Laki-laki', 'S1', 'Mahasiswa', 'Anak Kandung', NULL, 7),
(8, '-', 'Tata Hilma Sakinati', 'Bogor', '2002-06-12', 'Perempuan', 'S1', 'Mahasiswa', 'Anak Kandung', NULL, 7),
(9, '-', 'Hana Khusnul Khawatimi', 'Bogor', '2007-02-12', 'Perempuan', 'SLTP', 'Pelajar', 'Anak Kandung', NULL, 7),
(10, '-', 'Sarah Aprilia', 'Sumedang', '2009-04-13', 'Perempuan', 'SLTP', 'Pelajar', 'Anak Kandung', NULL, 9),
(11, '-', 'Muhammad Irsyad Ash Shidiq', 'Jakarta ', '2013-10-16', 'Laki-laki', 'SD', '-', 'Anak Kandung', NULL, 9),
(12, '-', 'Muhamad Arifin Sulthoni', 'Tangerang ', '2015-03-28', 'Laki-laki', 'SD', '-', 'Anak Kandung', NULL, 10),
(13, '-', 'Naureen Allysia Azzahra ', 'Tangerang', '2017-11-02', 'Perempuan', 'SD', '-', 'Anak Kandung', NULL, 10),
(14, '-', 'Ikhbar Sabillilah', '-', '2004-01-30', 'Laki-laki', 'SLTA', '-', 'Anak Kandung', NULL, 11),
(15, '-', 'Nadhira Putri Saefanisa', '-', '2006-02-19', 'Perempuan', 'SLTP', '-', 'Anak Kandung', NULL, 11),
(16, '-', 'Zalfa Muthia Muthi', 'Jakarta ', '1978-02-12', 'Perempuan', 'SLTA', 'Pelajar', 'Anak Kandung', NULL, 12),
(17, '-', 'Akbar Maulana ', 'Jakarta', '2007-09-17', 'Laki-laki', 'SLTA', 'Pelajar', 'Anak Kandung', NULL, 12),
(18, '-', 'Aulia Raaya Islami', 'Jakarta', '2006-11-11', 'Perempuan', 'SLTP', 'Pelajar', 'Anak Kandung', NULL, 15),
(19, '-', 'Nadia Azhar Maulana ', 'Jakarta ', '2010-06-28', 'Perempuan', 'SLTP', 'pelajar', 'Anak Kandung', NULL, 15),
(20, '-', 'Muhammad Yusuf Al Ghifari', 'Tangerang', '2015-11-23', 'Laki-laki', 'SD', '-', 'Anak Kandung', NULL, 15);

-- --------------------------------------------------------

--
-- Table structure for table `marbout_datakel3`
--

CREATE TABLE `marbout_datakel3` (
  `id_datakel3` int(11) UNSIGNED NOT NULL,
  `nik3` varchar(30) DEFAULT NULL,
  `namadatakel3` varchar(255) DEFAULT NULL,
  `tempat_lahir3` varchar(25) DEFAULT NULL,
  `tgl_lahir3` varchar(25) DEFAULT NULL,
  `pendidikan3` varchar(25) DEFAULT NULL,
  `pekerjaan3` varchar(25) DEFAULT NULL,
  `status_hub3` varchar(25) DEFAULT NULL,
  `foto3` varchar(255) DEFAULT NULL,
  `id_marbout` int(10) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;

--
-- Dumping data for table `marbout_datakel3`
--

INSERT INTO `marbout_datakel3` (`id_datakel3`, `nik3`, `namadatakel3`, `tempat_lahir3`, `tgl_lahir3`, `pendidikan3`, `pekerjaan3`, `status_hub3`, `foto3`, `id_marbout`) VALUES
(1, '92983989238923', 'Martiyem', 'Jakarta', '2021-06-04', 'SLTP', 'Ibu Rumah Tangga', 'Ibu Kandung', NULL, 1),
(2, '92983989238923', 'Supardi ', 'Jakarta', '2021-06-02', 'SLTA', 'Karyawan Swasta', 'Ayah Kandung', NULL, 1);

-- --------------------------------------------------------

--
-- Table structure for table `marbout_jabatan`
--

CREATE TABLE `marbout_jabatan` (
  `id_jabatan` int(11) UNSIGNED NOT NULL,
  `nosk_jabatan` varchar(30) DEFAULT NULL,
  `tglsk_jabatan` varchar(50) DEFAULT NULL,
  `filesk_jabatan` varchar(255) DEFAULT NULL,
  `ukuran_file` int(11) DEFAULT NULL,
  `id_marbout` int(10) DEFAULT NULL,
  `id_katjabatan` int(25) DEFAULT NULL,
  `id_kateselon` int(15) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;

--
-- Dumping data for table `marbout_jabatan`
--

INSERT INTO `marbout_jabatan` (`id_jabatan`, `nosk_jabatan`, `tglsk_jabatan`, `filesk_jabatan`, `ukuran_file`, `id_marbout`, `id_katjabatan`, `id_kateselon`) VALUES
(1, '10', '2021-06-20', '1624795829_6086165ee31959b24977.pdf', 13283, 2, 2, 4),
(2, '10', '2021-06-16', '1624795848_4dd86af91c5209f20eb4.pdf', 13283, 1, 1, 1),
(3, '10', '2021-06-28', '1624798893_207fb695f21d36447ba3.pdf', 13283, 1, 2, 2),
(4, '10', '2021-06-28', '1624798976_cac319721efced0ba473.pdf', 13283, 2, 4, 1),
(5, '241/IV/KEP-SEK/1440.2019', '2019-04-16', '1640750230_0da6a8c57db6455f3bcc.pdf', 35206, 5, 3, 1),
(6, '654/XII/KEP/YPIA/GEK/1439, 201', '2017-12-01', '1640750683_1bc498762dd68f6172e2.pdf', 35206, 5, 3, 1),
(7, '2259/X/C/YPIA/GEK/1439, 2017', '2016-10-01', '1640751159_b4dd5ad8f6170536d1ed.pdf', 35206, 5, 3, 1),
(8, '745/IX/C/YPIA/GEK/1435, 2015', '2014-12-22', '1640751694_1510a4e490839ebb7c82.pdf', 35206, 5, 3, 1),
(9, '22/VI/C/YPIA/GEK/1434, 2013', '2013-06-01', '1640752082_d88b1103395ffbe086c4.pdf', 35206, 5, 3, 1),
(10, '241/IV/KEP-SEK/1440.2019', '2019-04-06', '1640752327_4f40c1dadf9b6b39c255.pdf', 35206, 5, 7, 6),
(11, 'SS4/Pend/Sek/1995', '1995-10-14', '1640752743_accc688f00eab8cf60f8.pdf', 35206, 6, 3, 1),
(12, '1870/YPI/PEND/1996', '1996-01-30', '1640753097_548408e6bc88a5001fbb.pdf', 35206, 6, 3, 1),
(13, '1870/YPI/PEND/1996', '1998-06-10', '1640753293_5c012ab98647161a7397.pdf', 35206, 6, 3, 1),
(14, '29.09/PEND/YPI/20.99', '1999-08-10', '1640753468_b41bfc4362e9571907f1.pdf', 35206, 6, 3, 1),
(15, '145.11/PH-YPI/KEP/1421-2000', '2000-11-01', '1640753673_c33e1ab189e042f60102.pdf', 35206, 6, 3, 1),
(16, '35/I/KEP/YPIA-PH/1423.2003', '2003-01-25', '1640759545_5bd2999c53bf8fa857cc.pdf', 35206, 6, 3, 1),
(17, '095/XI/KEP/YPIA-PH/1429.2008', '2008-11-20', '1640759805_681a08405f160d895ec7.pdf', 35206, 6, 7, 6),
(18, '100/XII/KEP/YPIA-P/1434.2012', '2012-12-19', '1640760187_42adcae65a19ac3f2346.pdf', 35206, 6, 7, 6),
(19, '99/XII/KEP/YPIA-P/1434.2012', '2012-12-19', '1640760598_a2e651b9979334ec7483.pdf', 35206, 6, 3, 6),
(20, '56/1/KBP/YPIA-P/1435.2014', '2014-01-15', '1640760810_2abf938cc913a4f7b944.pdf', 35206, 6, 3, 6),
(21, '01/1/KBP/YPIA-P/1436.2015', '2015-01-15', '1640761073_c5ac0d90ef7155940a7b.pdf', 35206, 6, 7, 6),
(22, '166/VIII/KEP/YPIA-P/1436.2015', '2015-09-01', '1640761228_027659b52155f8ce7fb0.pdf', 35206, 6, 7, 6),
(23, '166/VIII/KEP/YPIA-P/1436.2015', '2015-09-01', '1640761289_4f3b24ffff2bc4ee0740.pdf', 35206, 6, 7, 6),
(24, '236/VIII/KEP/YPIA-P/1439,2018', '2018-09-01', '1640761367_6ab286f42c94b14abf22.pdf', 35206, 6, 7, 6),
(25, '237/VIII/KEP/YPIA-P/1439,2018', '2018-09-01', '1640761442_fcf2b6681115345548e9.pdf', 35206, 6, 7, 6),
(26, '76/VIII/KEP/YPIA.P/1442,2020', '2020-09-01', '1640761516_e689fd1d576fffe87072.pdf', 35206, 6, 7, 6),
(27, '77/VIII/KEP/YPIA-P/1442,2020', '2020-09-01', '1640761578_eba43e94c1894da2bc36.pdf', 35206, 6, 7, 6),
(28, '131/VIII/KEP/YPIA-P/1443,2021', '2021-09-01', '1640761633_5716f0689cb995b3dd85.pdf', 35206, 6, 7, 6),
(29, '155/Pend/Cek/VIII/1990', '1990-08-20', '1640761967_0c898257bb6c6ee59e89.pdf', 35206, 7, 4, 6),
(30, '772/YPI/PEND/XXI/1991', '1991-12-05', '1640762131_3d9c34c246c259f06b89.pdf', 35206, 7, 4, 6),
(31, '239/YPI/PEND/VI/1996', '1996-06-03', '1640762256_0e16d1db5d793013a34c.pdf', 35206, 7, 4, 6),
(32, '105/PEND/CEK/VII/1999', '1999-07-07', '1640762387_e21e3c7f7ac675673b24.pdf', 35206, 7, 4, 6),
(33, '109/XII/KEP/YPIA-P/1434.2o12', '2012-12-28', '1640762491_02258e2c5769127a87ae.pdf', 35206, 7, 4, 6),
(34, '64/II/KEP/YPIA-P/1435.2012', '2014-02-06', '1640762673_7db0e65978e57679a0f6.pdf', 35206, 7, 4, 6),
(35, '99/VIII/KEP/YPIA-P/1435.2014', '2014-08-22', '1640762845_83fa5416333ed2f0ff14.pdf', 35206, 7, 4, 6),
(36, '98/VIII/KEP/YPIA-P/1436.2015', '2014-08-22', '1640763065_da0098a4a90abf52260d.pdf', 35206, 7, 4, 6),
(37, '185/VIII/KEP/YPIA-P/1436,2015', '2015-08-06', '1640763201_b31351f971436cef4ccf.pdf', 35206, 7, 4, 6),
(38, '186/VIII/KEP/YPIA-P/1436,2015', '2015-08-06', '1640763328_8444c084f43cd946acf9.pdf', 35206, 7, 4, 6),
(39, '204/XI/KEP/YPIA-P/1439,2017', '2017-09-30', '1640763453_efa11d627348d98a7b51.pdf', 35206, 7, 4, 6),
(40, '205/XI/KEP/YPIA-P/1439,2017', '2017-11-30', '1640763629_fcf2e334450425995811.pdf', 35206, 7, 4, 6),
(41, '064/VII/KEP/YPIA-P/1439,2018', '2018-08-01', '1640763731_9f7c883ba8cc78634fcb.pdf', 35206, 7, 4, 6),
(42, '460/VII/KEP/YPIA-P/1439,2018', '2018-08-01', '1640763806_6e3b47659a329d8fa8c5.pdf', 35206, 7, 3, 1),
(43, '260/VIII/KEP/YPIA-P/1439,2018', '2018-08-27', '1640763888_1caa86deaea50db6778f.pdf', 35206, 7, 2, 6),
(44, '202/VIII/KEP/YPIA-P/1440,2019', '2021-08-27', '1640763962_eb62fad74092303f083d.pdf', 35206, 7, 2, 6),
(45, '1293/VI/B/YPIA/SEK/1425,2005', '2004-05-01', '1641182588_67907ff25974c60c37c2.pdf', 35206, 8, 1, 1),
(46, '019/VI/B/YPIA/SEK/1426,2006', '2004-07-01', '1641182691_ccb8272aec637a092f46.pdf', 35206, 8, 1, 1),
(47, '361/VII/B/YPIA/SEK/1427,2006', '2006-08-01', '1641182768_fed1d2952be892ab2f91.pdf', 35206, 8, 1, 1),
(48, '363/VIII/B/YPIA/SEK/1428,2007', '2007-08-01', '1641182833_c93e13de6782b135b5eb.pdf', 35206, 8, 1, 1),
(49, '469/VIII/B/YPIA/SEK/1429,2008', '2008-08-01', '1641182904_7c5d8d1f11778d1856f4.pdf', 35206, 8, 1, 1),
(50, '1841/VI/B/YPIA/SEK/1433,2012', '2011-08-01', '1641182965_ac7a20af043cb1dd6fbe.pdf', 35206, 8, 1, 1),
(51, '751/IX/O/YPIA/SEK/1434,2012', '2013-10-01', '1641183021_64a3afc96cdf90c95f54.pdf', 35206, 8, 1, 1),
(52, '469/1/KEP/YPIA/SEK/1435,2014', '2014-01-01', '1641183093_8a663d6f70fea8971bb5.pdf', 35206, 8, 1, 1),
(53, '133/III/KEP/YPIA/SEK/1438,2017', '2017-03-16', '1641183203_f027214e2a8552f6a05d.pdf', 35206, 9, 8, 1),
(54, '203/VIII/KEP/YPIA/SEK/1431,201', '2013-08-26', '1641183385_4d6e0b1a7854fe30e022.pdf', 35206, 10, 8, 1),
(55, '294/IX/KEP/YPIA/SEK/1437,2016', '2013-09-06', '1641183572_a035c0a391be0601fe55.pdf', 35206, 10, 8, 1),
(56, '591/IX/KEP/YPIA-SEK/1440,2019', '2016-09-28', '1641183658_7a74d2c9547ab7dad654.pdf', 35206, 10, 8, 1),
(57, '514/VIII/KEP/YPIA-SEK/1440,201', '2019-08-05', '1641183845_f77038d889f3c263ec0d.pdf', 35206, 10, 8, 1),
(58, '375/IV/C/YPIA/SEK/1430,2009', '2009-05-01', '1641183948_16ba5305aed6dfa4b8ca.pdf', 35206, 10, 7, 1),
(59, '371/VIII/C/YPIA/SEK/1430,2009', '2009-08-01', '1641184137_c6e586b2895e9a5bea3e.pdf', 35206, 10, 7, 1),
(60, '203/VIII/KEP/YPIA/SEK/1431,201', '2010-09-01', '1641184206_aec12fb78bb68a00b27d.pdf', 35206, 10, 7, 1),
(61, '756/IX/KEP/YPIA/SEK/1436,2015', '2015-09-01', '1641184342_f88ddcb60d2f2860a8a6.pdf', 35206, 10, 7, 1),
(62, '1224/YPI/SEK/X/1998', '1999-10-01', '1641184471_9d70a284d44c972416c0.pdf', 35206, 11, 8, 2),
(63, '370/II/KEP/YPIA/SEK/1424,2007', '2004-02-19', '1641192503_263c38e6b9549315d47a.pdf', 35206, 11, 8, 4),
(64, '554/II/KEP/YPIA/SEK/1426,2007', '2007-02-19', '1641192579_78e36554d1d60792659d.pdf', 35206, 11, 8, 1),
(65, '567/IV/KEP/YPIA/SEK/1421,2010', '2010-04-12', '1641192640_aa67a9cc3e385e88b92f.pdf', 35206, 11, 8, 1),
(66, '453/II/KEP/YPIA/SEK/1424,2013', '2013-02-12', '1641192715_43df744ee5ec83c8af15.pdf', 35206, 11, 8, 1),
(67, '1702/IV/B/YPIA/GEK/1426,2005', '2004-04-01', '1641193275_1bd85075744ee5b4aa44.pdf', 35206, 12, 3, 1),
(68, '1459/IV/B/YPIA/GEK/1426,2005', '2005-01-01', '1641193587_69f6c49ef2fec386f0a9.pdf', 35206, 12, 3, 1),
(69, '459/VIII/B/YPIA/GEK/1426,2005', '2005-08-01', '1641193728_342cf067ec4308d573ca.pdf', 35206, 12, 3, 1),
(70, '352/VIII/B/YPIA/GEK/1427,2006', '2009-08-01', '1641194171_dc14c28b8a46b44e6374.pdf', 35206, 12, 3, 1),
(71, '506/VIII/B/YPIA/GEK/1430,2009', '2009-08-01', '1641194263_711f8ccaa024e0621163.pdf', 35206, 12, 3, 1),
(72, '719/IX/B/YPIA/GEK/1431,2010', '2010-09-01', '1641194393_85412b004d14ee59d3e2.pdf', 35206, 12, 3, 1),
(73, '755/IX/B/YPIA/GEK/1433,2012', '2012-09-01', '1641194499_1694c478d7df5b2cd87c.pdf', 35206, 12, 3, 1),
(74, '725/IX/B/YPIA/GEK/1435,2014', '2014-09-01', '1641194592_8c2efdd7f8915e59ad89.pdf', 35206, 12, 3, 1),
(75, '134/III/KEP/YPIA/GEK/1438,2017', '2017-03-01', '1641194669_89690bf9c89379c160fb.pdf', 35206, 12, 3, 1),
(76, '1705/IV/B/YPIA/SEK/1425,2004', '2004-04-01', '1641194832_e4dcd4f7bf085d10657b.pdf', 35206, 13, 1, 1),
(77, '1477/IV/B/YPIA/SEK/1426,2005', '2005-01-01', '1641194899_c283b407938743888d4a.pdf', 35206, 13, 3, 1),
(78, '463/VIII/B/YPIA/SEK/1426,2005', '2005-08-01', '1641194958_d18f051124580011e210.pdf', 35206, 13, 3, 1),
(79, '353/VII/B/YPIA/SEK/1427,2008', '2006-08-01', '1641195015_bb7fee27ba4c3d0d7719.pdf', 35206, 13, 3, 1),
(80, '523/VIII/B/YPIA/SEK/1430,2003', '2009-08-01', '1641195074_c9eb38072c73908f5092.pdf', 35206, 13, 3, 1),
(81, '720/IX/B/YPIA/SEK/1433,2010', '2010-09-01', '1641195144_1025a8de09bed008c6a7.pdf', 35206, 13, 3, 1),
(82, '754/IX/B/YPIA/SEK/1433,2012', '2012-10-01', '1641195216_2054151fee3291c47a26.pdf', 35206, 13, 3, 1),
(83, '726/IX/O/YPIA/SEK/1435,2014', '2014-09-01', '1641195281_396b669fecf037bb8122.pdf', 35206, 13, 3, 1),
(84, '150/III/KEP/YPIA/SEK/1438,2017', '2017-03-01', '1641195332_7c1fe732b062a01cbba7.pdf', 35206, 13, 3, 1),
(85, '016/I/C/YPIA/SEK/1441,2020', '2019-12-01', '1641195396_4a8ff577082c560c93a4.pdf', 35206, 14, 3, 1),
(86, '540/X/KEP/YPIA/SEK/1442,2020', '2020-09-01', '1641195446_0e07ca26c85e9a41c13e.pdf', 35206, 14, 3, 1),
(87, '737/X/KEP/YPIA/SEK/1443,2021', '2021-10-01', '1641195495_c8240ec33cc31ff35dc4.pdf', 35206, 14, 3, 1),
(88, '725/IX/B/YPIA/SEK/1431,2010', '2010-09-01', '1641195639_65f9078bbf6a72c49110.pdf', 35206, 15, 3, 1),
(89, '756/IX/B/YPIA/SEK/1433,2012', '2012-10-01', '1641195740_31bcdd6af54412c5099f.pdf', 35206, 15, 3, 1),
(90, '730/IX/C/YPIA/SEK/1435,2014', '2014-09-01', '1641195837_33625bee0bdb92a67d11.pdf', 35206, 15, 3, 1),
(91, '149/III/KEP/YPIA/SEK/1438,2017', '2017-03-01', '1641195939_714e151018dbccc62243.pdf', 35206, 15, 3, 1),
(92, '2025/X/C/YPIA-SEK/1442,2020', '2020-10-19', '1641196026_b7763a9ddc1806c6fa9b.pdf', 35206, 15, 3, 1);

-- --------------------------------------------------------

--
-- Table structure for table `marbout_kategori_eselon`
--

CREATE TABLE `marbout_kategori_eselon` (
  `id_kateselon` int(11) UNSIGNED NOT NULL,
  `namaeselon` varchar(30) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;

--
-- Dumping data for table `marbout_kategori_eselon`
--

INSERT INTO `marbout_kategori_eselon` (`id_kateselon`, `namaeselon`) VALUES
(1, 'III/D'),
(2, 'II/D'),
(3, 'I/D'),
(4, 'III/A'),
(5, 'II/A'),
(6, 'IV/A');

-- --------------------------------------------------------

--
-- Table structure for table `marbout_kategori_jabatan`
--

CREATE TABLE `marbout_kategori_jabatan` (
  `id_katjabatan` int(11) UNSIGNED NOT NULL,
  `namajabatan` varchar(30) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;

--
-- Dumping data for table `marbout_kategori_jabatan`
--

INSERT INTO `marbout_kategori_jabatan` (`id_katjabatan`, `namajabatan`) VALUES
(1, 'Marbout'),
(2, 'Kepala Kantor'),
(3, 'Staf Kantor'),
(4, 'Kepala Bagian'),
(5, 'Staf Ahli'),
(7, 'Kepala Sub Bagian'),
(8, 'Kepala Urusan');

-- --------------------------------------------------------

--
-- Table structure for table `marbout_mutasi`
--

CREATE TABLE `marbout_mutasi` (
  `id_mutasi` int(25) NOT NULL,
  `jenis_mutasi` varchar(50) DEFAULT NULL,
  `nosk_mutasi` varchar(30) DEFAULT NULL,
  `tglsk_mutasi` varchar(50) DEFAULT NULL,
  `keterangan_mutasi` varchar(255) DEFAULT NULL,
  `filesk_mutasi` varchar(255) DEFAULT NULL,
  `ukuran_file` int(11) DEFAULT NULL,
  `id_marbout` int(25) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;

--
-- Dumping data for table `marbout_mutasi`
--

INSERT INTO `marbout_mutasi` (`id_mutasi`, `jenis_mutasi`, `nosk_mutasi`, `tglsk_mutasi`, `keterangan_mutasi`, `filesk_mutasi`, `ukuran_file`, `id_marbout`) VALUES
(1, 'Pindah Antar Instansi', '001/YPI-Mutasi/2021.21	', '2021-06-20', 'Pindah ke Masjid Sentra Primer Jakarta Timur', '1624865195_3dfe5883a45a9113ab04.pdf', 13283, 1),
(2, 'Kenaikan Pangkat', '001/YPI-NaikPangkat/2021.21	', '2021-06-29', 'Naik Pangkat menjadi Kepala Sub Bagian IT', '1624865417_07c8806593f784ea4844.pdf', 13283, 2);

-- --------------------------------------------------------

--
-- Table structure for table `marbout_pelanggaran`
--

CREATE TABLE `marbout_pelanggaran` (
  `id_pelanggaran` int(11) UNSIGNED NOT NULL,
  `nama_pelanggaran` varchar(50) DEFAULT NULL,
  `no_pelanggaran` varchar(25) DEFAULT NULL,
  `tgl_pelanggaran` varchar(50) DEFAULT NULL,
  `keterangan_pelanggaran` varchar(255) DEFAULT NULL,
  `file_pelanggaran` varchar(255) DEFAULT NULL,
  `ukuran_file` int(11) DEFAULT NULL,
  `id_marbout` int(10) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;

--
-- Dumping data for table `marbout_pelanggaran`
--

INSERT INTO `marbout_pelanggaran` (`id_pelanggaran`, `nama_pelanggaran`, `no_pelanggaran`, `tgl_pelanggaran`, `keterangan_pelanggaran`, `file_pelanggaran`, `ukuran_file`, `id_marbout`) VALUES
(1, 'Teguran Lisan', '11', '2021-06-27', 'asdasdas', '1624805461_1920d61703ed701a1d0a.pdf', 13283, 1),
(2, 'Teguran Tertulis 1', '11', '2021-06-15', 'Melanggar absensi selama sebulan', '1624809520_88702a139f872d7a3687.pdf', 13283, 1),
(3, 'Teguran Tertulis 2', 'SK001', '2021-07-02', 'SP ke 2', '1625115383_7e93e5a63624d4542b60.pdf', 13283, 1);

-- --------------------------------------------------------

--
-- Table structure for table `marbout_penghargaan`
--

CREATE TABLE `marbout_penghargaan` (
  `id_penghargaan` int(11) UNSIGNED NOT NULL,
  `nama_penghargaan` varchar(50) DEFAULT NULL,
  `tahun_penghargaan` varchar(25) DEFAULT NULL,
  `instansi_penghargaan` varchar(50) DEFAULT NULL,
  `file_penghargaan` varchar(255) DEFAULT NULL,
  `ukuran_file` int(11) DEFAULT NULL,
  `id_marbout` int(10) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;

--
-- Dumping data for table `marbout_penghargaan`
--

INSERT INTO `marbout_penghargaan` (`id_penghargaan`, `nama_penghargaan`, `tahun_penghargaan`, `instansi_penghargaan`, `file_penghargaan`, `ukuran_file`, `id_marbout`) VALUES
(1, 'Eka Setia Panca Karsa', '2021', 'Kemen PUPR Jakarta', '1624803727_fa72930fd8eb12bcf23f.pdf', 13283, 1),
(2, 'Sapta Marga Kusuma', '2010', 'Kepolisian RI ', '1624804020_b7f877a04e810945dd46.pdf', 13283, 1);

-- --------------------------------------------------------

--
-- Table structure for table `marbout_penugasan`
--

CREATE TABLE `marbout_penugasan` (
  `id_penugasan` int(11) UNSIGNED NOT NULL,
  `tempat_penugasan` varchar(255) DEFAULT NULL,
  `tahun_penugasan` varchar(5) DEFAULT NULL,
  `lama_penugasan` varchar(10) DEFAULT NULL,
  `keterangan_penugasan` varchar(255) DEFAULT NULL,
  `id_marbout` int(10) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;

--
-- Dumping data for table `marbout_penugasan`
--

INSERT INTO `marbout_penugasan` (`id_penugasan`, `tempat_penugasan`, `tahun_penugasan`, `lama_penugasan`, `keterangan_penugasan`, `id_marbout`) VALUES
(1, 'Sekretariat YPI Al Azhar', '2017', '2 Bulan', 'Menggantikan Tugas Pak Ali yang sedang cuti', 1);

-- --------------------------------------------------------

--
-- Table structure for table `marbout_sekolah`
--

CREATE TABLE `marbout_sekolah` (
  `id_sekolah` int(11) UNSIGNED NOT NULL,
  `tingkat` varchar(30) DEFAULT NULL,
  `namasekolah` varchar(255) DEFAULT NULL,
  `lokasi` varchar(255) DEFAULT NULL,
  `jurusan` varchar(50) DEFAULT NULL,
  `nomorijazah` varchar(25) DEFAULT NULL,
  `tgl_ijazah` varchar(25) DEFAULT NULL,
  `namakepsek` varchar(255) DEFAULT NULL,
  `id_marbout` int(10) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;

--
-- Dumping data for table `marbout_sekolah`
--

INSERT INTO `marbout_sekolah` (`id_sekolah`, `tingkat`, `namasekolah`, `lokasi`, `jurusan`, `nomorijazah`, `tgl_ijazah`, `namakepsek`, `id_marbout`) VALUES
(1, 'Sekolah Dasar', 'SD Negeri 07 Siang', 'Jakarta Selatan', 'SD', '100', '2021-06-22', 'Kepala Sekolah', 1),
(2, 'Sekolah Menengah Pertama', 'SMP 110 ', 'Jakarta Selatan', 'SMP', '100', '2021-06-26', 'Kepala Sekolah', 1),
(3, 'SMA', 'Smk Sasmita Jaya 2 Pamulang', 'Tangerang', 'Teknik Mesin', '-', '2005-06-30', '-', 5),
(4, 'S1', 'Universitas Pamulang', 'Tangerang Selatan', 'Pendidikan Pancasila Dan Kewarganegaraan ', '-', '2018-04-02', '-', 5),
(5, 'Sd', 'Sekolah Dasar Gn. Sahari Utara 01 Pagi', 'Jakarta', '-', '-', '1982-06-01', '-', 6),
(6, 'Smp', 'Smp Negeri 4', 'Jakarta', '-', '-', '1985-05-18', '-', 6),
(7, 'SMA', 'Sma Negeri 77', 'Jakarta', '-', '-', '1988-05-13', '-', 6),
(8, 'S1', 'Sekolah Tinggi Manajemen Informatika Dan Komputer Gunadarma ', 'Jakarta', 'Manajemen Informatika', '-', '1985-08-28', '-', 6),
(9, 'Sd', 'Sd Tegalsari No.2', 'Wanaraja', '-', '-', '1975-12-06', '-', 7),
(10, 'SMP', 'Madrasah Tsanawiyah Swasta Darussalam ', 'Garut', '-', '-', '1980-06-02', '-', 7),
(11, 'SMA', 'SMA Negeri Cibatu', 'Cibatu', '-', '-', '1990-06-06', '-', 11),
(12, 'S1', 'Institut Agama Islam Negeri Syarif Hidayatullah Jakarta ', 'Jakarta', 'Tadris Matematika ', '-', '1990-01-06', '-', 7),
(13, 'S2', 'Universitas Muhammadiyah PROF. DR.HAMKA ', 'Jakarta ', 'Magister Penelitian Dan Evaluasi Pendidikan ', '-', '2000-12-29', '-', 7),
(14, 'Sd', 'Madrasah Ibtidaiyah Nggira', 'Bima', '-', '-', '1983-05-30', '-', 8),
(15, 'Smp ', 'Madrasah Tsanawiyah  Negeri Bima ', 'Bima ', '-', '-', '1986-04-28', '-', 8),
(16, 'SMA', 'Madrasah Aliyah Negeri Bima ', 'Bima ', '-', '-', '1989-04-26', '-', 8),
(17, 'S2', 'Sekolah Tinggi Keguruan Dan Ilmu Pendidikan Purnama Jakarta', 'Jakarta', 'Pendidikan Ekonomi (PDU)/ Administrasi Perkantoran', '-', '2006-02-25', '-', 8),
(18, 'SMA', 'SMA Negeri 1, Cimalaka', 'Sumedang', 'Ilmu Pengetahuan Sosial', '-', '2004-06-14', '-', 9),
(19, 'SMA', 'Sekolah Teknologi Menengah Islam Blitar', 'Blitar', '-', '-', '1996-05-27', '-', 10),
(20, 'Sd', 'Sd Negeri Cibunar 1', 'Cisaat', '-', '-', '1982-05-29', '-', 11),
(21, 'SMA', 'Sekolah Menengah Kesejahteraan Keluarga Negeri, Sukabumi', 'Sukabumi', '-', '-', '1988-05-13', '-', 11),
(22, 'SMA', 'Sekolah Teknik Negeri 2, Sukabumi', 'Sukabumi ', '-', '-', '1985-05-14', '-', 11),
(23, 'SMK', 'Madrasah Tsanawiyah Negeri Rongga', 'Bandung', '-', '-', '1992-06-24', '-', 12),
(24, 'SMK', 'Madrasah Tsanawiyah Salafiyah Tanggung Harjo', 'Tanggung Harjo', '-', '-', '1997-06-04', '-', 13),
(25, 'S1', 'Sekolah Tinggi Ilmu Ekonomi Indonesia ', 'Jakarta ', 'Akuntansi', '-', '2017-08-30', '-', 14);

-- --------------------------------------------------------

--
-- Table structure for table `marbout_seminar`
--

CREATE TABLE `marbout_seminar` (
  `id_seminar` int(11) UNSIGNED NOT NULL,
  `nama_seminar` varchar(30) DEFAULT NULL,
  `tempat_seminar` varchar(255) DEFAULT NULL,
  `penyelenggara_seminar` varchar(255) DEFAULT NULL,
  `tgl_seminar` varchar(25) DEFAULT NULL,
  `file_seminar` varchar(255) DEFAULT NULL,
  `ukuran_file` int(11) DEFAULT NULL,
  `id_marbout` int(10) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;

--
-- Dumping data for table `marbout_seminar`
--

INSERT INTO `marbout_seminar` (`id_seminar`, `nama_seminar`, `tempat_seminar`, `penyelenggara_seminar`, `tgl_seminar`, `file_seminar`, `ukuran_file`, `id_marbout`) VALUES
(1, 'IT sebagai Solusi Dunia Kerja', 'Hotel Pacifik Jakarta', 'PT. Agung Podomoro ', '2021-06-28', '1624802103_45d1aff7a5ee32195153.pdf', 13283, 1);

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `version` varchar(255) NOT NULL,
  `class` text NOT NULL,
  `group` varchar(255) NOT NULL,
  `namespace` varchar(255) NOT NULL,
  `time` int(11) NOT NULL,
  `batch` int(11) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `version`, `class`, `group`, `namespace`, `time`, `batch`) VALUES
(1, '2020-10-07-125856', 'App\\Database\\Migrations\\Orang', 'default', 'App', 1602075968, 1),
(2, '2020-10-08-033323', 'App\\Database\\Migrations\\Strukturorganisasi', 'default', 'App', 1602128558, 2),
(3, '2020-10-08-041332', 'App\\Database\\Migrations\\Strukturorganisasi', 'default', 'App', 1602130443, 3),
(4, '2020-10-10-075057', 'App\\Database\\Migrations\\Login', 'default', 'App', 1602316688, 4),
(5, '2020-10-10-160900', 'App\\Database\\Migrations\\Departemen', 'default', 'App', 1602346234, 5),
(6, '2020-10-10-161536', 'App\\Database\\Migrations\\Kategori', 'default', 'App', 1602347164, 6),
(7, '2020-10-10-161952', 'App\\Database\\Migrations\\Arsip', 'default', 'App', 1602347581, 7);

-- --------------------------------------------------------

--
-- Table structure for table `murobi`
--

CREATE TABLE `murobi` (
  `id_murobi` int(11) NOT NULL,
  `nm_murobi` varchar(255) NOT NULL,
  `hp_murobi` varchar(255) NOT NULL,
  `photo` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `pasangan`
--

CREATE TABLE `pasangan` (
  `id_pasangan` int(11) NOT NULL,
  `tanggal_pasangan` date NOT NULL,
  `id_pilihan_pasangan` int(11) NOT NULL,
  `proses_pasangan` varchar(255) DEFAULT NULL,
  `id_murobi_pasangan` int(11) DEFAULT NULL,
  `id_admin_pasangan` int(11) DEFAULT NULL,
  `tanggal_verifikasi_pasangan` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `pilihan`
--

CREATE TABLE `pilihan` (
  `id_pilihan` int(11) NOT NULL,
  `tanggal_pilihan` date NOT NULL,
  `id_pilihan_ikhwan` varchar(11) DEFAULT NULL,
  `id_pilihan_akhwat` varchar(11) DEFAULT NULL,
  `pilihan_ikhwan` int(11) DEFAULT NULL,
  `pilihan_akhwat` int(11) DEFAULT NULL,
  `total_pilihan` int(11) DEFAULT NULL,
  `status_pilihan` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `presensi_laporkerja`
--

CREATE TABLE `presensi_laporkerja` (
  `id_laporkerja` int(25) NOT NULL,
  `judul_laporkerja` varchar(50) DEFAULT NULL,
  `isi_laporkerja` varchar(255) DEFAULT NULL,
  `id_user` int(25) DEFAULT NULL,
  `ukuran_file` int(11) DEFAULT NULL,
  `ukuran_file2` int(11) DEFAULT NULL,
  `ukuran_file3` int(11) DEFAULT NULL,
  `ukuran_file4` int(11) DEFAULT NULL,
  `ukuran_file5` int(11) DEFAULT NULL,
  `foto_laporkerja` varchar(255) DEFAULT NULL,
  `foto_laporkerja2` varchar(255) DEFAULT NULL,
  `foto_laporkerja3` varchar(255) DEFAULT NULL,
  `foto_laporkerja4` varchar(255) DEFAULT NULL,
  `foto_laporkerja5` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `presensi_laporkerja`
--

INSERT INTO `presensi_laporkerja` (`id_laporkerja`, `judul_laporkerja`, `isi_laporkerja`, `id_user`, `ukuran_file`, `ukuran_file2`, `ukuran_file3`, `ukuran_file4`, `ukuran_file5`, `foto_laporkerja`, `foto_laporkerja2`, `foto_laporkerja3`, `foto_laporkerja4`, `foto_laporkerja5`) VALUES
(9, 'Implementasi Server Emaa', 'Mengupload File aplikasi, Menginstal Database, Memperbaiki Bug yang terjadi di Hosting', 11, 2545686, 2109551, 1543295, 2757857, 2545686, '1633671554_ba9a327679c75d0d9743.jpg', '1633671554_c582e20f432e7e91cf77.jpg', '1633671554_3f52fc52468bd5ecab9b.jpg', '1633671554_519579624ab406a5569f.jpg', '1633671554_42fda1a4db31617bc3eb.jpg'),
(10, 'Pengimplemantasian TV Touchscreen Sebagai Dashboar', 'Memasang Server, Memasang TV, Memasang Panel Touchscreen, Memasang kabel yang dibutuhkan. ', 11, 1864866, 1922487, 2304041, 2999113, 1769276, '1633671717_3140a413b7d35f0c6544.jpg', '1633671717_80bc546e50a44dc44afd.jpg', '1633671717_67e0af1bae3825c7ab6b.jpg', '1633671717_be6f107d4813bf6a12a8.jpg', '1633671717_8f9775371fd89d3572d0.jpg'),
(11, 'Shooting Podcast Episode 1 Masjid Agung Al Azhar M', 'Proses shooting dengan KH Shobahussurur dan Moderator Mas Ishlah staf bagian kehumasan YPI Al Azhar, untuk tema \"Pembarharuan Pendidikan Islam Hamka\" bertempat di Taman Masjid ', 11, 2681837, 3604189, 1843660, 3149183, 2681837, '1633671944_e5c9971ee25cb7dc05ee.jpg', '1633671944_3c22e5b0206c7539e576.jpg', '1633671944_c17ee84ed3719be1c6a5.jpg', '1633671944_485ad526a4893fce7b68.jpg', '1633671944_189d727204ff15ddf4eb.jpg'),
(12, 'Prosesi Pengislaman atas nama Ibu Mainunah', 'Pemberkasan Administrasi calon muallaf, Dokumentasi kegiatan pengislaman, Pemberian souvenir kepada calon muallaf. ', 11, 1752177, 2252839, 1946678, 1778210, 1878039, '1633673845_b67bd1b8ae798d55cd6f.jpg', '1633673845_a03f7212475f88cea880.jpg', '1633673845_4fa595ffbbd40680e41f.jpg', '1633673846_bd294314dcdaa354ad71.jpg', '1633673846_3339247d42876f2b9156.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_arsip`
--

CREATE TABLE `tbl_arsip` (
  `id_arsip` int(11) UNSIGNED NOT NULL,
  `id_kategori` int(11) DEFAULT NULL,
  `no_arsip` varchar(30) DEFAULT NULL,
  `nama_arsip` varchar(255) DEFAULT NULL,
  `deskripsi` text DEFAULT NULL,
  `asal` varchar(255) DEFAULT NULL,
  `tgl_upload` date DEFAULT NULL,
  `tgl_update` date DEFAULT NULL,
  `file_arsip` varchar(255) DEFAULT NULL,
  `ukuran_file` int(11) DEFAULT NULL,
  `id_unitkerja` int(11) DEFAULT NULL,
  `id_user` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;

--
-- Dumping data for table `tbl_arsip`
--

INSERT INTO `tbl_arsip` (`id_arsip`, `id_kategori`, `no_arsip`, `nama_arsip`, `deskripsi`, `asal`, `tgl_upload`, `tgl_update`, `file_arsip`, `ukuran_file`, `id_unitkerja`, `id_user`) VALUES
(13, 12, '2021.06-gqkx', 'SPK an Syakieb Arselan', 'Surat perpanjangan kontrak Bpk. Syakieb Arselan', 'Bagian Kepegawaian YPI Al Azhar', '2021-06-21', '2021-07-01', '1624276976_6637815f18e1bb89413d.pdf', 13283, NULL, 11),
(14, 12, '2021.06-T6qx', 'Arsip Penting', 'Deskripsi yang sudah tercatata', 'SDIA Al Azhar 1', '2021-06-22', '2021-06-22', '1624421478_4ae6935d2ef3e48267ce.pdf', 13283, 2, 8);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_asalsurat`
--

CREATE TABLE `tbl_asalsurat` (
  `id_asalsurat` int(5) NOT NULL,
  `kode_asalsurat` varchar(50) DEFAULT NULL,
  `nama_asalsurat` varchar(100) DEFAULT NULL,
  `deskripsi` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;

--
-- Dumping data for table `tbl_asalsurat`
--

INSERT INTO `tbl_asalsurat` (`id_asalsurat`, `kode_asalsurat`, `nama_asalsurat`, `deskripsi`) VALUES
(18, 'MAA1', 'Surat Internal', 'Surat berasal dari Internal YPI Al Azhar'),
(19, 'MAA2', 'Surat Eksternal', 'Surat berasal dari Eksternal Al Azhar');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_bahasa`
--

CREATE TABLE `tbl_bahasa` (
  `id_bahasa` int(20) NOT NULL,
  `nama_bahasa` varchar(100) DEFAULT NULL,
  `deskripsi` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;

--
-- Dumping data for table `tbl_bahasa`
--

INSERT INTO `tbl_bahasa` (`id_bahasa`, `nama_bahasa`, `deskripsi`) VALUES
(1, 'Bahasa Inggris Percakapan', 'Menguasai Bahasa Inggris percakapan'),
(2, 'Bahasa Inggris Terapan Pendidikan', 'Menguasai Bahasa Inggris Terapan untuk Pendidikan');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_formulirkonsultasi`
--

CREATE TABLE `tbl_formulirkonsultasi` (
  `id_fk` int(11) NOT NULL,
  `tgl_fk` varchar(25) DEFAULT NULL,
  `jam_fk` varchar(11) DEFAULT NULL,
  `hari_fk` varchar(10) DEFAULT NULL,
  `nama_fk` varchar(255) DEFAULT NULL,
  `jenkel_fk` varchar(10) DEFAULT NULL,
  `ttl_fk` varchar(100) DEFAULT NULL,
  `alamat_fk` varchar(255) DEFAULT NULL,
  `alamat2_fk` varchar(100) DEFAULT NULL,
  `nohp_fk` varchar(14) DEFAULT NULL,
  `pendidikan_fk` varchar(25) DEFAULT NULL,
  `pekerjaan_fk` varchar(50) DEFAULT NULL,
  `email_fk` varchar(255) DEFAULT NULL,
  `id_imam` int(11) DEFAULT NULL,
  `id_jeniskonsultasi` int(11) DEFAULT NULL,
  `deskripsi_fk` varchar(255) DEFAULT NULL,
  `status` int(2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_hakakses`
--

CREATE TABLE `tbl_hakakses` (
  `id_hakakses` int(3) NOT NULL,
  `nama_hakakses` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;

--
-- Dumping data for table `tbl_hakakses`
--

INSERT INTO `tbl_hakakses` (`id_hakakses`, `nama_hakakses`) VALUES
(1, 'Admin'),
(3, 'Ka Urusan'),
(2, 'Kepala'),
(4, 'Staf ');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_imam`
--

CREATE TABLE `tbl_imam` (
  `id_imam` int(5) NOT NULL,
  `nama_imam` varchar(100) DEFAULT NULL,
  `nohp_imam` varchar(25) DEFAULT NULL,
  `keterangan` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;

--
-- Dumping data for table `tbl_imam`
--

INSERT INTO `tbl_imam` (`id_imam`, `nama_imam`, `nohp_imam`, `keterangan`) VALUES
(18, 'H. Agus Nur Qowim,  SQ., M.Pd.I', '081289898989', 'Imam Masjid Agung Al Azhar'),
(19, 'Dr. H. Shobahussurur, MA', '081289389989', 'Takmir Masjid Agung Al Azhar'),
(28, 'H. Achmad Khotib, SQ., MA', '0816950543', 'Imam Masjid Agung Al Azhar'),
(29, 'H. Mukhtar Ibnu, M.Pd.I', '0818790462', 'Imam Masjid Agung Al Azhar'),
(30, 'H. Risdin Zein Said', '081310797167', 'Takmir Masjid Agung Al Azhar'),
(31, 'Dr. H. Yusup Hidayat, S.Ag., M.H', '081297712267', 'Takmir Masjid Agung Al Azhar'),
(32, 'H. Bukhari Muslim, SQ., MH', '081273543399', 'Imam Rawatib Masjid Agung Al Azhar'),
(33, 'H. Tatang Komara, M.A.', '081210283291', 'Takmir Masjid Agung Al Azhar'),
(34, 'H. Makmuri Dawud, S.Ag', '0812345678', 'Konsultan Kursus');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_infaq`
--

CREATE TABLE `tbl_infaq` (
  `id_infaq` int(5) NOT NULL,
  `email` varchar(255) DEFAULT NULL,
  `pesan` varchar(255) DEFAULT NULL,
  `infaqkonsultasi` varchar(255) DEFAULT NULL,
  `infaqpengislaman` varchar(255) DEFAULT NULL,
  `infaqoperasional` varchar(255) DEFAULT NULL,
  `infaqyatim` varchar(255) DEFAULT NULL,
  `infaqbukapuasa` varchar(255) DEFAULT NULL,
  `jumlah` int(15) DEFAULT NULL,
  `created_at` date DEFAULT NULL,
  `snap_token` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `tbl_infaq`
--

INSERT INTO `tbl_infaq` (`id_infaq`, `email`, `pesan`, `infaqkonsultasi`, `infaqpengislaman`, `infaqoperasional`, `infaqyatim`, `infaqbukapuasa`, `jumlah`, `created_at`, `snap_token`) VALUES
(1, 'alva@gmail.com', 'Minta doa utk kakak', '50,000', '0', '0', NULL, NULL, 50000, '2024-02-02', '4696f9da-0077-45c5-90df-a15ef625adc4'),
(2, 'alva@gmail.com', 'Minta doa biar saya sehat', '0', '0', '20,000', NULL, NULL, 20000, '2024-02-02', '7f032c7d-175f-46d2-a1bf-8f33e375aa11'),
(3, 'alva@gmail.com', 'minta doa selamat', '25,000', '0', '0', NULL, NULL, 25000, '2024-02-03', 'ebb80d1d-622e-49b3-9506-444237fb506e'),
(4, 'alva@gmail.com', 'Doakan saya selamat dunia akhirat', '1,000', '1,000', '1,000', '1,000', '1,000', 5000, '2024-02-05', '324e4416-ddcd-493a-b838-5fc603d67bbd'),
(5, 'alva@gmail.com', 'Doa', '0', '0', '0', '20,000', '0', 20000, '2024-02-06', '9afc0444-6210-4c16-b617-54bce941741f');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_jamaah`
--

CREATE TABLE `tbl_jamaah` (
  `id_user` int(11) UNSIGNED NOT NULL,
  `nama_user` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `nohp` varchar(255) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `level` int(1) DEFAULT NULL,
  `foto_user` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;

--
-- Dumping data for table `tbl_jamaah`
--

INSERT INTO `tbl_jamaah` (`id_user`, `nama_user`, `email`, `nohp`, `password`, `level`, `foto_user`) VALUES
(1, 'Puspita Suswanti', 'puspita@gmail.com', '081287871245', '$2y$12$uRUj7te1WJZW2wdj5PGB3eHaYAY7HVn4F/p4QOypTTkkiiRA6Na5K', NULL, NULL),
(2, 'Zaenal Arifin', 'zaenal@gmail.com', '081234567234', '$2y$12$4qOeTQxusliF9LLkeXneA.guy3tFiLWQXFdnKy6rn6RJbNoZ6Babi', NULL, NULL),
(5, 'Basar Udin', 'basar@gmail.com', '081275845478', '$2y$12$mLEcclCAu1xMLpbd8BLmFO7YV.XcjJ9WFZ16szoed/mGK86vH06bS', NULL, NULL),
(6, 'Alva Asba Putra', 'alva@gmail.com', '081234567234', '$2y$12$Or70sfsKnWOdXgZjQo29ROCAbLEXEEZJixcE/r8.GZIOrxfCOP9Aa', NULL, NULL),
(7, 'midtrans', 'hd722875@gmail.com', '085162987101', '$2y$12$vlR8txumlDcihROJZbGfleGi9VG.s4bV8jamvKqic4nTiSG6vEAre', NULL, NULL),
(8, 'Sofyanus Sauri', 'sauri@gmail.com', '081265780927', '$2y$12$pzfAU9OQ4gA1Ldus3.qVtu3O9qo1LEnOez8FD8ITXyu1XoAR19dA2', NULL, NULL),
(9, NULL, NULL, NULL, '$2y$12$d8dC4gHEqx0ImUaOS4quoOelLKcJJPK19tXTy3T79Sj4Qg8EvmWd6', NULL, NULL),
(10, 'Khairul Basar', 'kbasar9155@gmail.com', '081218502786', '$2y$12$fDuWwzDgaANRaFu6JYgIVOZlpjUS2nNOIJ3HfNd0GUSNXJPd8LA0y', NULL, NULL),
(11, 'Ahmad Iyong', 'iyong@gmail.com', '08127890989', '$2y$12$V9yuA3.O1VB2AmKB3K7Ozev2wq8RvBn3/LEE5xQq7qkPtQbUoJDI6', NULL, NULL),
(12, 'Anna', 'annadiputri@gmail.com', '081808755858', '$2y$12$o2kOP0G8WG9F4NhIp/KR9um31Sp4cX7SmSvhtKfd2amBfbku4KJZS', NULL, NULL),
(13, 'Herman', 'herman.super@gmail.com', '08129427904', '$2y$12$3uZawbWKz5AnjBdSbozrxePX18fOgsT6yMgWg4V636LxACPCJovwK', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_jeniskonsultasi`
--

CREATE TABLE `tbl_jeniskonsultasi` (
  `id_jeniskonsultasi` int(5) NOT NULL,
  `nama_jeniskonsultasi` varchar(100) DEFAULT NULL,
  `deskripsi` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;

--
-- Dumping data for table `tbl_jeniskonsultasi`
--

INSERT INTO `tbl_jeniskonsultasi` (`id_jeniskonsultasi`, `nama_jeniskonsultasi`, `deskripsi`) VALUES
(18, 'Hukum Waris', 'Jenis Konsultasi mengenai Hukum Waris'),
(19, 'Rumah Tangga & Bimbingan Muallaf', 'Jenis Konsultasi mengenai Rumah Tangga & Bimbingan Muallaf'),
(22, 'Hukum Islam', 'Jenis Konsultasi mengenai Hukum Islam Umum');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_jenispengislaman`
--

CREATE TABLE `tbl_jenispengislaman` (
  `id_jenispengislaman` int(5) NOT NULL,
  `nama_jenispengislaman` varchar(100) DEFAULT NULL,
  `deskripsi` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;

--
-- Dumping data for table `tbl_jenispengislaman`
--

INSERT INTO `tbl_jenispengislaman` (`id_jenispengislaman`, `nama_jenispengislaman`, `deskripsi`) VALUES
(18, 'WNI', 'Pengislaman Warga Negara Indonesia / Pribumi'),
(19, 'WNA', 'Pengislaman Warga Negara Asing / Luar Pribumi');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_jobtitle`
--

CREATE TABLE `tbl_jobtitle` (
  `id_jobtitle` int(20) UNSIGNED NOT NULL,
  `kode_jobtitle` varchar(10) NOT NULL DEFAULT '',
  `nama_jobtitle` varchar(100) DEFAULT NULL,
  `deskripsi` varchar(200) DEFAULT NULL,
  `spesifikasi` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;

--
-- Dumping data for table `tbl_jobtitle`
--

INSERT INTO `tbl_jobtitle` (`id_jobtitle`, `kode_jobtitle`, `nama_jobtitle`, `deskripsi`, `spesifikasi`) VALUES
(1, 'Pengurus', 'Pengurus YPI Al Azhar', 'Pekerjaan tertinggi di YPI Al Azhar', 'Pengurus YPI Al Azhar'),
(14, 'Eselon 1', 'Eselon 1 Al Azhar', 'Pekerjaan dibawah segaris pengurus YPI Al Azhar', 'Eselon 1 Al Azhar'),
(15, 'Eselon 2', 'Eselon 2 Al Azhar', 'Pekerjaan dibawah dua garis pengurus YPI Al Azhar', 'Eselon 2 Al Azhar'),
(16, 'Eselon 3', 'Eselon 3 Al Azhar', 'Pekerjaan dibawah tiga garis pengurus YPI Al Azhar', 'Eselon 3 Al Azhar'),
(17, 'Eselon 4', 'Eselon 4 Al Azhar', 'Pekerjaan dibawah empat garis pengurus YPI Al Azhar', 'Eselon 4 Al Azhar'),
(18, 'Ka. Kantor', 'Kepala Kantor', 'Pekerjaan dibawah lima garis pengurus YPI Al Azhar', 'Kepala Kantor'),
(19, 'Ka. Urusan', 'Kepala Urusan', 'Pekerjaan dibawah enam garis pengurus YPI Al Azhar', 'Kepala Urusan'),
(20, 'Staf ', 'Staf ', 'Pekerjaan dibawah tujuh garis pengurus YPI Al Azhar', 'Staf '),
(21, 'Kebersihan', 'Kebersihan', 'Pekerjaan dibawah delapan garis pengurus YPI Al Azhar', 'Kebersihan');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_kategori`
--

CREATE TABLE `tbl_kategori` (
  `id_kategori` int(11) UNSIGNED NOT NULL,
  `nama_kategori` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;

--
-- Dumping data for table `tbl_kategori`
--

INSERT INTO `tbl_kategori` (`id_kategori`, `nama_kategori`) VALUES
(12, 'Surat Biasa'),
(13, 'Surat Penting'),
(15, 'Surat Rahasiaa');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_kategorilayanan`
--

CREATE TABLE `tbl_kategorilayanan` (
  `id_kategorilayanan` int(5) NOT NULL,
  `nama_kategorilayanan` varchar(100) DEFAULT NULL,
  `deskripsi` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;

--
-- Dumping data for table `tbl_kategorilayanan`
--

INSERT INTO `tbl_kategorilayanan` (`id_kategorilayanan`, `nama_kategorilayanan`, `deskripsi`) VALUES
(19, 'Konsultasi', 'Konsultasi di Masjid Agung Al Azhar'),
(22, 'Aula Buya Hamka', 'Pengelolaan Aula Buya Hamka di Masjid Agung Al Azhar');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_komik`
--

CREATE TABLE `tbl_komik` (
  `id` int(11) NOT NULL,
  `judul` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `penulis` varchar(255) DEFAULT NULL,
  `penerbit` varchar(255) DEFAULT NULL,
  `sampul` varchar(255) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_komik`
--

INSERT INTO `tbl_komik` (`id`, `judul`, `slug`, `penulis`, `penerbit`, `sampul`, `created_at`, `updated_at`) VALUES
(34, 'Juz 30 Tafsir Al Azhar', 'juz-30-tafsir-al-azhar', 'Buya Hamka', 'Gema Insani Publishing', 'default.jpg', '2020-10-07 07:29:41', '2020-10-08 11:05:34'),
(35, 'Tafsir Al Azhar 30 Juz Lengkap', 'tafsir-al-azhar-30-juz-lengkap', 'Buya Hamka', 'Gema Insani Publishing', '1602074643_dc615e02f88434a1b975.jpg', '2020-10-07 07:30:17', '2020-10-08 10:09:10');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_level`
--

CREATE TABLE `tbl_level` (
  `id_level` int(11) NOT NULL,
  `nama_level` int(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_marbout`
--

CREATE TABLE `tbl_marbout` (
  `id_marbout` int(11) UNSIGNED NOT NULL,
  `nip` varchar(25) DEFAULT NULL,
  `tempat_lahir` varchar(25) DEFAULT NULL,
  `tgl_lahir` varchar(25) DEFAULT NULL,
  `jenkel` varchar(10) DEFAULT NULL,
  `goldar` varchar(2) DEFAULT NULL,
  `status_nikah` varchar(25) DEFAULT NULL,
  `status_kepeg` varchar(25) DEFAULT NULL,
  `alamat` text DEFAULT NULL,
  `id_user` int(10) DEFAULT NULL,
  `id_unitkerja` int(10) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;

--
-- Dumping data for table `tbl_marbout`
--

INSERT INTO `tbl_marbout` (`id_marbout`, `nip`, `tempat_lahir`, `tgl_lahir`, `jenkel`, `goldar`, `status_nikah`, `status_kepeg`, `alamat`, `id_user`, `id_unitkerja`) VALUES
(1, '82312021001', 'Jakarta', '2021-06-04', 'Laki-laki', 'A', 'Nikah', 'KTD', 'Jl. H. Umar Rt. 007 Rw. 02 No. 56 Petukangan Selatan', 11, 2),
(4, '12345678', 'Jakarta', '2021-12-24', 'Laki-laki', 'O', 'Belum Nikah', 'Honorer', 'Kompleks Al Azhar, Cipadu, Kreo ', 13, 2),
(5, '2061132674', 'Bogor', '1986-10-07', 'Laki-laki', 'O', 'Belum Nikah', 'KTD', 'Jl. Pasiron Rt:002/Rw:10 No. 32A, Curug BojongSari', 17, 2),
(6, '202960503', 'Jakarta', '1969-06-04', 'Laki-laki', 'O', 'Nikah', 'KTD', 'Jl. Kameswara 8 No.2, Rt:002/Rw:03, Kel.Cibodas Baru, Kec.Cibodas', 18, 2),
(7, '108900260', 'Garut', '1963-06-21', 'Laki-laki', 'B', 'Nikah', 'KTD', 'KP. Kebon Duren RT:002/Rw:03, Kalimulya Cilodong Depok', 19, 2),
(8, '41954', 'Rupe Wawo', '1970-12-01', 'Laki-laki', '-', 'Nikah', 'KTD', 'Komp. Al-Azhar No. 51,Tangerang', 20, 2),
(9, '301062273', 'Sumedang', '1986-01-08', 'Laki-laki', '-', 'Belum Nikah', 'KTD', 'Jl. Sawo Dalam 3, RT: 006/Rw: 07, Cipete Utara, Kebayoran Baru, Jakarta Selatan', 21, 2),
(10, '305091711', 'Jakarta', '1976-07-05', 'Laki-laki', '-', 'Nikah', 'KTD', 'Jl. Kebon Kopi Rt: 001/Rw: 04, No.135, Tangerang', 22, 2),
(11, '309950511', 'Sukabumi', '1967-01-16', 'Laki-laki', '-', 'Nikah', 'KTD', 'Jl. Tulodong Bawah 5 No.50, Rt:007/Rw:02, Jakarta Selatan', 23, 2),
(12, '304042270', 'Bandung', '1975-10-06', 'Perempuan', 'B', 'Nikah', 'KTD', 'JL. Taman Asri Lama, Gg Al -Azhar,RT:006/Rw:08,No.38,Kreo Ciledug', 24, 2),
(13, '304042271', 'Grobogan', '1982-09-16', 'Perempuan', '-', 'Nikah', 'KTD', 'Jl. H.Mean Rt:004/Rw:10 Kel: Karang Timur,Kec: Karang Tengah ', 25, 2),
(14, '212193183', 'Indramayu', '1994-02-06', 'Laki-laki', '-', 'Nikah', 'KTD', 'Blok NNN7 NO:2, Rt:01/Rw:26. Pondok Ungu Permai,Bekasi', 26, 2),
(15, '311072272', 'Tasikmalaya', '1981-11-03', 'Laki-laki', 'B', 'Nikah', 'KTD', 'Jl. H. Zakaria 1, Rt:001/Rw:08 Lenteng Agung, Jagakarsa,Jakarta Selatan', 27, 2),
(16, '123456', 'Jakarta', '2024-01-10', 'Laki-laki', 'B', 'Nikah', 'KTD', 'Lorem Ipsum is simply dummy text of the printing and typesetting industry', 51, 2),
(18, '23456', 'Jakarta', '2024-01-04', 'Laki-laki', 'A', 'Nikah', 'KTY', 'Lorem Ipsum is simply dummy text of the printing and typesetting industry', 48, 2);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_orang`
--

CREATE TABLE `tbl_orang` (
  `id` int(11) UNSIGNED NOT NULL,
  `nama` varchar(255) DEFAULT NULL,
  `alamat` text DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;

--
-- Dumping data for table `tbl_orang`
--

INSERT INTO `tbl_orang` (`id`, `nama`, `alamat`, `created_at`, `updated_at`) VALUES
(1, 'Faizah Paris Zulaika', 'Jr. Bakaru No. 253, Dumai 26633, Bengkulu', '1995-07-02 09:02:48', '2020-10-07 08:49:37'),
(2, 'Mumpuni Nyoman Setiawan', 'Jln. Karel S. Tubun No. 630, Balikpapan 42318, SumSel', '1991-05-18 18:53:34', '2020-10-07 08:49:37'),
(3, 'Mahesa Nababan', 'Gg. Jend. A. Yani No. 528, Padangsidempuan 72843, NTB', '2017-11-06 23:45:11', '2020-10-07 08:49:37'),
(4, 'Kalim Suryono', 'Ds. Urip Sumoharjo No. 572, Lhokseumawe 23834, MalUt', '1986-10-16 22:26:57', '2020-10-07 08:49:37'),
(5, 'Shakila Ifa Widiastuti S.Pd', 'Jln. Bagonwoto  No. 498, Makassar 25256, KalTim', '1999-12-01 11:05:25', '2020-10-07 08:49:37'),
(6, 'Uchita Mandasari S.I.Kom', 'Ki. Soekarno Hatta No. 248, Kupang 33488, JaTeng', '2012-11-30 14:24:44', '2020-10-07 08:49:37'),
(7, 'Gabriella Nadine Padmasari', 'Gg. Flora No. 177, Balikpapan 88593, Aceh', '1982-09-08 06:02:55', '2020-10-07 08:49:37'),
(8, 'Yessi Eva Hartati S.E.I', 'Ds. Badak No. 448, Kotamobagu 65354, Bengkulu', '1992-10-07 12:08:19', '2020-10-07 08:49:37'),
(9, 'Uda Wijaya', 'Jr. Laswi No. 130, Banda Aceh 65429, KalSel', '1994-06-11 21:25:45', '2020-10-07 08:49:37'),
(10, 'Icha Winarsih S.T.', 'Dk. Sutoyo No. 597, Cirebon 55613, SumBar', '1984-06-20 13:02:43', '2020-10-07 08:49:37'),
(11, 'Raditya Kariman Natsir M.M.', 'Ki. Pattimura No. 536, Pagar Alam 46828, KalTim', '2001-06-25 20:27:28', '2020-10-07 08:49:37'),
(12, 'Caturangga Opung Dabukke', 'Jr. Bambu No. 481, Mojokerto 21271, DKI', '1987-07-09 02:58:23', '2020-10-07 08:49:37'),
(13, 'Imam Thamrin', 'Ki. Tambak No. 73, Tangerang Selatan 59564, KalTim', '1971-08-18 03:12:21', '2020-10-07 08:49:38'),
(14, 'Eman Prakasa', 'Kpg. Industri No. 937, Batu 82698, KalSel', '2007-05-16 04:38:55', '2020-10-07 08:49:38'),
(15, 'Kamila Maryati', 'Ki. Siliwangi No. 906, Malang 24956, Riau', '2019-11-25 04:07:26', '2020-10-07 08:49:38'),
(16, 'Olivia Agustina', 'Jln. Baing No. 144, Serang 24728, BaBel', '1994-11-12 20:36:31', '2020-10-07 08:49:38'),
(17, 'Bahuwarna Mariadi Mahendra S.Ked', 'Psr. Yos No. 7, Palu 31949, SumUt', '2000-10-17 13:28:53', '2020-10-07 08:49:38'),
(18, 'Parman Mahendra M.M.', 'Jln. Abdul Muis No. 268, Pagar Alam 87646, Banten', '2006-04-01 12:21:26', '2020-10-07 08:49:38'),
(19, 'Nova Namaga S.E.', 'Dk. Baranang Siang Indah No. 547, Madiun 24720, SumBar', '1993-06-08 18:15:39', '2020-10-07 08:49:38'),
(20, 'Caturangga Sihotang S.Gz', 'Ki. Bakau Griya Utama No. 922, Depok 40844, Gorontalo', '1993-07-11 10:13:23', '2020-10-07 08:49:38'),
(21, 'Ade Widiastuti', 'Gg. Sutarto No. 887, Sibolga 43417, KepR', '2011-12-24 10:01:14', '2020-10-07 08:49:38'),
(22, 'Rizki Wacana', 'Jln. Bak Air No. 77, Yogyakarta 22807, SumBar', '1984-04-20 09:17:46', '2020-10-07 08:49:38'),
(23, 'Raden Kariman Latupono S.Gz', 'Jr. Bah Jaya No. 493, Depok 12172, Bengkulu', '2003-02-22 21:59:40', '2020-10-07 08:49:38'),
(24, 'Kayla Lailasari S.Sos', 'Kpg. Bakhita No. 129, Banda Aceh 82205, KalBar', '2009-05-13 18:48:10', '2020-10-07 08:49:38'),
(25, 'Lega Salahudin', 'Gg. Eka No. 432, Magelang 27277, DKI', '2018-01-10 13:00:26', '2020-10-07 08:49:38'),
(26, 'Tugiman Kusumo', 'Psr. Badak No. 196, Magelang 21858, NTT', '2005-12-22 02:53:49', '2020-10-07 08:49:38'),
(27, 'Cahyadi Nasab Hidayanto', 'Jr. Flores No. 419, Balikpapan 84812, SulSel', '1979-12-20 14:06:02', '2020-10-07 08:49:38'),
(28, 'Agnes Nasyidah', 'Ds. Bakti No. 600, Probolinggo 31550, DIY', '2016-12-28 21:37:16', '2020-10-07 08:49:38'),
(29, 'Ulya Yuliarti', 'Gg. Basoka Raya No. 122, Makassar 47734, NTB', '2012-12-09 18:44:34', '2020-10-07 08:49:38'),
(30, 'Emil Hakim M.Pd', 'Jr. Diponegoro No. 496, Surakarta 36736, KepR', '1981-11-21 11:49:31', '2020-10-07 08:49:38'),
(31, 'Jindra Mangunsong', 'Ds. Abdul. Muis No. 2, Banda Aceh 50718, Banten', '2010-05-22 11:58:19', '2020-10-07 08:49:38'),
(32, 'Eluh Aris Maheswara M.Pd', 'Kpg. Sutarto No. 25, Dumai 39061, NTB', '1974-11-22 23:31:11', '2020-10-07 08:49:38'),
(33, 'Wawan Bakda Maulana S.H.', 'Ki. Setia Budi No. 24, Sibolga 88902, Banten', '1971-09-28 14:08:19', '2020-10-07 08:49:38'),
(34, 'Vino Baktiono Wibisono S.Pt', 'Jln. Suryo Pranoto No. 19, Kendari 73541, SumSel', '2004-09-02 03:59:30', '2020-10-07 08:49:38'),
(35, 'Shania Rahayu', 'Jln. Uluwatu No. 630, Probolinggo 70346, Gorontalo', '1977-01-13 18:33:14', '2020-10-07 08:49:38'),
(36, 'Umay Hartana Putra S.E.', 'Jr. Yogyakarta No. 740, Banjarmasin 35960, MalUt', '2017-01-28 12:48:42', '2020-10-07 08:49:39'),
(37, 'Drajat Pradana', 'Dk. K.H. Wahid Hasyim (Kopo) No. 206, Cirebon 67857, KalBar', '1997-07-02 13:27:35', '2020-10-07 08:49:39'),
(38, 'Gangsa Wardaya Maryadi S.Pd', 'Ds. Yohanes No. 26, Cimahi 31618, KalBar', '2014-10-11 17:58:57', '2020-10-07 08:49:39'),
(39, 'Lasmono Ramadan M.Kom.', 'Jr. Dipenogoro No. 750, Sungai Penuh 26477, JaTeng', '1993-03-09 06:20:21', '2020-10-07 08:49:39'),
(40, 'Raisa Oktaviani', 'Gg. Siliwangi No. 17, Mojokerto 54601, MalUt', '2000-10-31 17:37:50', '2020-10-07 08:49:39'),
(41, 'Tedi Budiyanto', 'Gg. Sutami No. 96, Bandar Lampung 32458, Lampung', '2003-02-10 02:10:20', '2020-10-07 08:49:39'),
(42, 'Hani Permata', 'Psr. Sutan Syahrir No. 818, Singkawang 34719, Lampung', '2008-07-28 11:50:48', '2020-10-07 08:49:39'),
(43, 'Kambali Sirait', 'Jr. Samanhudi No. 955, Jayapura 75988, KalTeng', '1993-09-09 15:03:34', '2020-10-07 08:49:39'),
(44, 'Prakosa Galuh Sitompul S.Gz', 'Ds. Dahlia No. 76, Tasikmalaya 17741, SulUt', '2012-12-08 13:31:52', '2020-10-07 08:49:39'),
(45, 'Latif Gaiman Pratama', 'Jln. Samanhudi No. 23, Pariaman 24509, Banten', '1982-08-17 01:41:53', '2020-10-07 08:49:39'),
(46, 'Okta Irawan', 'Ki. Ki Hajar Dewantara No. 537, Jayapura 21038, SumUt', '2012-06-24 08:51:32', '2020-10-07 08:49:39'),
(47, 'Gina Rahimah', 'Jr. Gegerkalong Hilir No. 155, Sungai Penuh 79915, Maluku', '1991-01-19 07:07:08', '2020-10-07 08:49:39'),
(48, 'Devi Zaenab Laksmiwati', 'Kpg. Tubagus Ismail No. 582, Administrasi Jakarta Selatan 52341, SulUt', '1978-01-01 21:22:32', '2020-10-07 08:49:39'),
(49, 'Sakti Caraka Ardianto', 'Psr. Bazuka Raya No. 143, Medan 46617, Lampung', '2015-06-10 10:11:11', '2020-10-07 08:49:39'),
(50, 'Kayla Aryani', 'Ds. Basudewo No. 157, Depok 54910, KalTim', '1972-05-20 19:47:23', '2020-10-07 08:49:39'),
(51, 'Maida Zalindra Anggraini S.Ked', 'Jr. Gajah Mada No. 500, Bengkulu 50358, Banten', '1989-09-26 20:05:39', '2020-10-07 08:49:39'),
(52, 'Ira Tina Yuniar S.I.Kom', 'Jr. Kalimalang No. 954, Subulussalam 87877, SulUt', '2010-12-27 00:48:17', '2020-10-07 08:49:39'),
(53, 'Pia Wahyuni', 'Ds. Baiduri No. 658, Banjar 13249, SulUt', '1974-06-18 15:49:32', '2020-10-07 08:49:39'),
(54, 'Amelia Nadia Maryati S.E.', 'Jr. Gedebage Selatan No. 695, Pagar Alam 15957, SulTra', '1980-12-17 00:25:11', '2020-10-07 08:49:39'),
(55, 'Sakura Wahyuni', 'Dk. Kyai Mojo No. 571, Surakarta 43532, KalBar', '1994-10-24 12:34:05', '2020-10-07 08:49:39'),
(56, 'Gangsar Iswahyudi', 'Gg. Sugiono No. 122, Sungai Penuh 96605, KalBar', '2015-09-04 12:04:29', '2020-10-07 08:49:39'),
(57, 'Mala Novi Padmasari S.Psi', 'Jr. Supono No. 930, Tual 66071, KalTim', '2018-02-11 09:37:16', '2020-10-07 08:49:39'),
(58, 'Anastasia Zulaika', 'Kpg. Karel S. Tubun No. 805, Blitar 51646, SulBar', '1997-10-21 04:32:16', '2020-10-07 08:49:39'),
(59, 'Timbul Saptono', 'Psr. Salak No. 87, Kediri 19906, JaBar', '2012-11-04 01:35:21', '2020-10-07 08:49:39'),
(60, 'Cici Puput Nasyiah', 'Jr. Bakhita No. 883, Batam 24955, KalSel', '1977-03-17 19:48:38', '2020-10-07 08:49:39'),
(61, 'Kasiran Pangestu', 'Psr. Ketandan No. 103, Lhokseumawe 62483, SulBar', '2005-05-21 21:47:39', '2020-10-07 08:49:39'),
(62, 'Winda Zizi Farida S.Farm', 'Ds. Jend. A. Yani No. 752, Cirebon 54534, SumSel', '1974-03-22 17:45:34', '2020-10-07 08:49:39'),
(63, 'Jagaraga Dongoran', 'Kpg. Yogyakarta No. 540, Administrasi Jakarta Pusat 62965, JaTim', '1998-05-31 00:10:42', '2020-10-07 08:49:39'),
(64, 'Shania Pertiwi', 'Jr. Bakau Griya Utama No. 608, Bandung 15086, JaTeng', '1977-05-13 07:22:45', '2020-10-07 08:49:39'),
(65, 'Asmianto Lanang Wacana', 'Psr. Wahid Hasyim No. 477, Balikpapan 71198, SulTeng', '2013-05-12 08:49:39', '2020-10-07 08:49:40'),
(66, 'Ulya Anggraini', 'Kpg. Mahakam No. 779, Ambon 67623, SumUt', '1987-12-14 18:28:01', '2020-10-07 08:49:40'),
(67, 'Gamanto Winarno', 'Jln. Arifin No. 173, Samarinda 22512, SumBar', '2011-04-27 20:09:29', '2020-10-07 08:49:40'),
(68, 'Wardi Waluyo S.Kom', 'Dk. Sadang Serang No. 1, Bontang 68278, KepR', '1981-11-09 21:09:35', '2020-10-07 08:49:40'),
(69, 'Dalima Zulaika', 'Dk. Eka No. 511, Salatiga 49958, KalBar', '2019-05-04 20:55:35', '2020-10-07 08:49:40'),
(70, 'Lidya Ulya Maryati S.H.', 'Jln. Madrasah No. 330, Makassar 83254, SumSel', '2015-11-24 20:59:45', '2020-10-07 08:49:40'),
(71, 'Suci Suartini', 'Kpg. Wahidin No. 824, Pasuruan 60297, Papua', '1996-07-20 22:26:30', '2020-10-07 08:49:40'),
(72, 'Jayadi Bancar Rajata', 'Kpg. Peta No. 341, Administrasi Jakarta Barat 95496, JaTim', '1970-10-23 11:20:05', '2020-10-07 08:49:40'),
(73, 'Muni Nugroho', 'Gg. Basket No. 750, Balikpapan 35180, PapBar', '2003-04-02 06:50:06', '2020-10-07 08:49:40'),
(74, 'Aurora Melani', 'Jln. Bappenas No. 751, Bandar Lampung 98250, BaBel', '1973-02-25 23:10:13', '2020-10-07 08:49:40'),
(75, 'Gawati Ira Suartini', 'Ki. Peta No. 545, Manado 76840, Maluku', '2006-12-06 10:46:15', '2020-10-07 08:49:40'),
(76, 'Dinda Handayani S.I.Kom', 'Ds. Banal No. 622, Cirebon 14141, SulSel', '1973-01-29 10:53:33', '2020-10-07 08:49:40'),
(77, 'Agnes Umi Namaga', 'Ki. Kebangkitan Nasional No. 4, Bekasi 36424, JaTim', '2012-10-25 01:13:32', '2020-10-07 08:49:40'),
(78, 'Paramita Usada', 'Gg. Gremet No. 21, Sabang 66348, Papua', '1986-11-09 00:58:21', '2020-10-07 08:49:40'),
(79, 'Jagaraga Ghani Lazuardi', 'Ki. Batako No. 685, Makassar 47452, Maluku', '1986-01-20 05:24:49', '2020-10-07 08:49:40'),
(80, 'Eva Melani', 'Kpg. Babadan No. 434, Cirebon 75540, KalSel', '2016-02-03 09:13:01', '2020-10-07 08:49:40'),
(81, 'Tania Lalita Rahayu M.Farm', 'Kpg. Rajawali Barat No. 132, Blitar 44868, DIY', '2008-09-17 15:44:27', '2020-10-07 08:49:40'),
(82, 'Limar Nainggolan', 'Jln. Lumban Tobing No. 477, Bandar Lampung 17214, DKI', '2016-10-25 08:22:26', '2020-10-07 08:49:40'),
(83, 'Bakijan Sitompul', 'Jln. Sunaryo No. 231, Denpasar 86807, Lampung', '2005-06-28 07:55:18', '2020-10-07 08:49:40'),
(84, 'Maman Dongoran', 'Jln. Reksoninten No. 318, Depok 79285, Papua', '1992-01-05 19:20:24', '2020-10-07 08:49:40'),
(85, 'Kacung Samosir', 'Ds. Dewi Sartika No. 242, Surakarta 28861, Banten', '1993-11-10 17:05:14', '2020-10-07 08:49:40'),
(86, 'Rahmi Yulianti', 'Gg. Veteran No. 893, Bandung 21726, KepR', '2001-08-23 01:25:38', '2020-10-07 08:49:40'),
(87, 'Ami Purnawati', 'Dk. Ters. Pasir Koja No. 193, Tidore Kepulauan 94983, Banten', '1975-07-22 22:07:50', '2020-10-07 08:49:40'),
(88, 'Simon Radit Ardianto S.Ked', 'Kpg. B.Agam 1 No. 277, Prabumulih 31417, Maluku', '1999-04-13 16:29:34', '2020-10-07 08:49:40'),
(89, 'Viman Nashiruddin', 'Dk. Imam Bonjol No. 145, Pasuruan 59059, Lampung', '1978-11-19 17:34:41', '2020-10-07 08:49:40'),
(90, 'Cecep Prayoga', 'Ds. Ciumbuleuit No. 498, Surakarta 66486, Bengkulu', '1998-11-02 01:18:59', '2020-10-07 08:49:41'),
(91, 'Talia Pudjiastuti', 'Jln. Raya Setiabudhi No. 745, Cimahi 33905, DIY', '2017-08-18 01:18:01', '2020-10-07 08:49:41'),
(92, 'Cayadi Pranowo S.Pd', 'Dk. Bacang No. 60, Samarinda 75492, SumSel', '2005-07-13 14:05:25', '2020-10-07 08:49:41'),
(93, 'Rina Hafshah Hartati S.Ked', 'Ds. Baranang Siang Indah No. 789, Cimahi 62327, Banten', '2019-05-10 23:03:32', '2020-10-07 08:49:41'),
(94, 'Dian Nasyiah M.M.', 'Ds. Banda No. 418, Solok 48767, Bali', '1990-12-11 13:07:22', '2020-10-07 08:49:41'),
(95, 'Heru Irsad Zulkarnain', 'Psr. Bagas Pati No. 39, Pangkal Pinang 26827, JaTim', '1997-07-13 04:53:24', '2020-10-07 08:49:41'),
(96, 'Irnanto Okta Mustofa M.M.', 'Gg. Jamika No. 216, Binjai 34234, Riau', '1972-12-30 10:24:16', '2020-10-07 08:49:41'),
(97, 'Yusuf Hamzah Najmudin', 'Psr. Gremet No. 541, Bekasi 64903, KepR', '1985-10-31 21:26:51', '2020-10-07 08:49:41'),
(98, 'Cornelia Melani M.M.', 'Ki. Salam No. 818, Madiun 31416, MalUt', '1993-05-15 09:32:32', '2020-10-07 08:49:41'),
(99, 'Cici Ratih Wijayanti S.I.Kom', 'Jln. Krakatau No. 305, Jambi 43964, Aceh', '1984-01-04 22:22:51', '2020-10-07 08:49:41'),
(100, 'Jindra Uwais S.E.I', 'Ds. Bahagia No. 562, Bandar Lampung 84727, Gorontalo', '1999-07-10 13:50:51', '2020-10-07 08:49:41');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_pendidikan`
--

CREATE TABLE `tbl_pendidikan` (
  `id_pendidikan` int(20) NOT NULL,
  `nama_pendidikan` varchar(50) DEFAULT NULL,
  `deskripsi` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;

--
-- Dumping data for table `tbl_pendidikan`
--

INSERT INTO `tbl_pendidikan` (`id_pendidikan`, `nama_pendidikan`, `deskripsi`) VALUES
(1, 'SMA Sederajat', 'SMA Sederajat'),
(2, 'Diploma', 'Diploma'),
(3, 'Sarjana S1', 'Sarjana S1'),
(4, 'Magister ', 'Magister ');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_program`
--

CREATE TABLE `tbl_program` (
  `id_program` int(5) NOT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `judul` text DEFAULT NULL,
  `subjudul` text DEFAULT NULL,
  `isi` text DEFAULT NULL,
  `link` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_program`
--

INSERT INTO `tbl_program` (`id_program`, `foto`, `judul`, `subjudul`, `isi`, `link`) VALUES
(1, '0c4cf3c99f378069109415766.png', 'Mengenal Lebih Dekat Masjid Agung Al Azhar', 'Mau kenal lebih dekat dengan Masjid Agung Al Azhar ? Jamaah akan lebih dekat dengan Masjid Agung Al Azhar', '<p>Masjid Agung Al Azhar merupakan salah satu masjid yang terletak di Jakarta, Indonesia. Masjid ini memiliki sejarah yang panjang dan penting dalam konteks keberagaman dan kehidupan beragama di Indonesia. Dibangun pada tahun 1958, Masjid Agung Al Azhar menjadi salah satu landmark di ibu kota.</p>\r\n<p>Masjid ini dioperasikan oleh Yayasan Al Azhar Indonesia dan menjadi pusat kegiatan keagamaan dan sosial masyarakat Islam. Dengan arsitektur yang megah dan luas, masjid ini mampu menampung ribuan jamaah dalam satu waktu. Selain sebagai tempat ibadah, Masjid Agung Al Azhar juga menjadi pusat kegiatan keagamaan, termasuk pelaksanaan berbagai kegiatan dakwah, pendidikan, dan kesejahteraan sosial.</p>\r\n<p>Keberadaan Masjid Agung Al Azhar turut memberikan kontribusi dalam memperkuat harmoni antarumat beragama di Indonesia, mencerminkan semangat toleransi dan kerukunan antar umat beragama. Masjid ini menjadi simbol penting dalam mempromosikan nilai-nilai kasih sayang, kedamaian, dan saling pengertian di tengah-tengah masyarakat.</p>', '/panel/blogprogram/1'),
(2, '139a0fb5e9f6212e1553e4f6a.png', 'Konsultasikan Permasalah Anda', 'Ingin mengetahui hal menurut anda perlu diketahui tentang islam, silahkan klik menu jadwal untuk mendapatkan jadwal konsultasi.', '<p>Selamat datang di Layanan Konsultasi Keislaman! Kami senang Anda tertarik untuk mengetahui lebih banyak tentang Islam. Dengan mengklik menu jadwal, Anda akan dapat melihat jadwal konsultasi yang tersedia. Konsultasi ini dirancang untuk memberikan wadah bagi Anda untuk menanyakan pertanyaan, mendapatkan klarifikasi, atau mendiskusikan hal-hal terkait Islam.</p>\r\n<p>Tim konsultan kami yang berpengalaman akan dengan senang hati membantu Anda dalam menjelaskan berbagai aspek Islam, mulai dari keyakinan, praktik ibadah, hingga nilai-nilai dan etika. Jadwal konsultasi dapat memberikan Anda kesempatan untuk mendapatkan pemahaman yang lebih mendalam mengenai ajaran-ajaran Islam, menjawab pertanyaan-pertanyaan yang mungkin Anda miliki, atau bahkan membahas topik-topik spesifik yang menjadi perhatian Anda.</p>\r\n<p>Kami percaya bahwa konsultasi ini dapat menjadi langkah awal yang baik untuk memahami Islam secara lebih komprehensif dan memberikan jawaban atas pertanyaan-pertanyaan yang mungkin timbul. Silakan pilih jadwal yang sesuai dengan waktu Anda, dan kami siap membantu Anda melalui proses ini dengan ramah dan informatif. Terima kasih atas minat Anda dalam menjelajahi lebih lanjut mengenai Islam melalui layanan konsultasi kami.</p>', '/panel/blogprogram/2'),
(3, '90d103b42b6b0c26a054295ae.png', 'Kajian Online Dakwah Digital', 'Official Youtube Masjid Agung Al Azhar, Media Penyebaran dakwah kepada umat islam di Indonesia', '<p>Selamat datang di Official YouTube Masjid Agung Al Azhar, saluran resmi tempat penyebaran dakwah Islam kepada umat di Indonesia. Melalui platform ini, Masjid Agung Al Azhar berkomitmen untuk menyajikan konten-konten informatif, inspiratif, dan edukatif yang bertujuan untuk memperluas pemahaman dan kecintaan umat Islam terhadap ajaran agama.</p>\r\n<p>Dengan menghadirkan khutbah-khutbah, ceramah-ceramah, dan kegiatan-kegiatan keagamaan, Official YouTube Masjid Agung Al Azhar menjadi sarana efektif untuk mencapai jamaah yang lebih luas, termasuk mereka yang tidak dapat menghadiri langsung ke masjid. Disini, Anda dapat menemukan video-video berkualitas yang membahas berbagai aspek kehidupan beragama, menjawab pertanyaan-pertanyaan umum, dan memberikan panduan praktis dalam menjalani kehidupan sehari-hari sesuai dengan ajaran Islam.</p>\r\n<p>Melalui media ini, Masjid Agung Al Azhar berupaya menciptakan ruang yang inklusif dan bersahaja untuk membentuk masyarakat yang lebih sadar akan nilai-nilai Islam. Kami mengundang Anda untuk berlangganan, menyukai, dan berbagi konten-konten bermanfaat ini, sehingga pesan kearifan dan kedamaian Islam dapat tersebar luas dan memberikan manfaat positif bagi masyarakat. Terima kasih atas dukungan Anda dalam mendukung misi dakwah kami melalui Official YouTube Masjid Agung Al Azhar.</p>', '/panel/blogprogram/3'),
(4, '3202e4e9b342808e0569539eb.jpg', 'Ramadan Mubarak 1445 H Masjid Agung Al Azhar', 'Indahnya Beribadah di Masjid Agung Al Azhar', '<p>Puji syukur kita panjatkan kepada Allah yang Maha Pengasih dan Maha Penyayang, yang telah memberikan kita anugerah untuk kembali menyambut bulan Ramadhan. Bulan yang tidak hanya istimewa di mata-Nya, tetapi juga menjadi waktu yang penuh keberkahan bagi setiap jiwa yang merenung. Dalam bulan yang penuh berkah ini, kita diundang sebagai tamu Allah, di mana setiap langkah kita dianggap sebagai bentuk ibadah dan setiap tindakan kebaikan memiliki nilai yang melampaui batas dunia ini.</p>\r\n<p>Bulan Ramadhan bukan hanya tentang menahan lapar dan haus, tetapi juga tentang mengasah kesabaran, memperkuat iman, dan mendalami nilai-nilai keikhlasan dalam beribadah. Hari-hari yang dipenuhi dengan doa dan tadarus, malam-malam yang dihiasi dengan sujud dan taubat, semuanya menjadi pemandangan indah di panorama spiritualitas kita. Sebagai tamu-Nya, kita diselimuti oleh rahmat dan maghfirah-Nya, di mana dosa-dosa kita dihapuskan dan hati kita diberkahi dengan ketenangan yang luar biasa.</p>\r\n<p>Seiring berjalannya waktu di bulan Ramadhan, setiap detik menjadi lebih berharga. Nafas yang kita hembuskan menjadi tasbih, menyuarakan kebesaran-Nya, dan setiap amalan kecil yang kita lakukan diangkat menjadi tanda kesetiaan kita kepada-Nya. Ini adalah bulan di mana kita berusaha lebih dekat kepada Allah, memperbaiki diri, dan membangun ikatan yang kuat dengan sesama. Semoga bulan ini membawa keberkahan, perdamaian, dan cahaya spiritual yang menerangi setiap sudut hati kita.</p>\r\n<p>Sebagai insan yang tengah merayakan bulan paling mulia ini, mari kita saling berbagi kebaikan, berbuat baik kepada sesama, dan menjalankan ibadah dengan penuh keikhlasan. Kita adalah bagian dari umat yang bersyukur, yang merayakan rahmat-Nya dalam setiap sujud dan doa. Selamat menikmati momen-momen berharga di bulan Ramadhan ini, di mana setiap langkah kita dihitung sebagai langkah menuju keberkahan dan keselamatan yang abadi.</p>\r\n<p>Infaq semua program Ramadan Mubarak 1445 jamaah bisa masuk kemenu INFAQ.</p>', '/panel/blogprogram/4');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_sertifikasi`
--

CREATE TABLE `tbl_sertifikasi` (
  `id_sertifikasi` int(20) NOT NULL,
  `nama_sertifikasi` varchar(100) DEFAULT NULL,
  `deskripsi` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;

--
-- Dumping data for table `tbl_sertifikasi`
--

INSERT INTO `tbl_sertifikasi` (`id_sertifikasi`, `nama_sertifikasi`, `deskripsi`) VALUES
(2, 'GIAC Secure Software Programmer -Java', 'GIAC Secure Software Programmer -Java'),
(3, 'Risk Management Professional (PMI)', 'Risk Management Professional (PMI)'),
(4, 'IT Infrastructure Library (ITIL) Expert Certification', 'IT Infrastructure Library (ITIL) Expert Certification'),
(5, 'Microsoft Certified Architect', 'Microsoft Certified Architect'),
(6, 'Oracle Exadata 11g Certified Implementation Specialist', 'Oracle Exadata 11g Certified Implementation Specialist'),
(7, 'Cisco Certified Design Professional (CCDP)', 'Cisco Certified Design Professional (CCDP)'),
(8, 'Cisco Certified Internetwork Expert (CCIE)', 'Cisco Certified Internetwork Expert (CCIE)'),
(9, 'Cisco Certified Network Associate', 'Cisco Certified Network Associate'),
(10, 'HP/Master Accredited Solutions Expert (MASE)', 'HP/Master Accredited Solutions Expert (MASE)'),
(11, 'HP/Master Accredited Systems Engineer (Master ASE)', 'HP/Master Accredited Systems Engineer (Master ASE)'),
(12, 'Certified Information Security Manager (CISM)', 'Certified Information Security Manager (CISM)'),
(13, 'Certified Information Systems Auditor (CISA)', 'Certified Information Systems Auditor (CISA)'),
(14, 'CyberSecurity Forensic Analyst (CSFA)', 'CyberSecurity Forensic Analyst (CSFA)'),
(15, 'Open Group Certified Architect (OpenCA)', 'Open Group Certified Architect (OpenCA)'),
(16, 'Oracle DBA Administrator Certified Master OCM', 'Oracle DBA Administrator Certified Master OCM'),
(17, 'Project Management Professional', 'Project Management Professional'),
(18, 'Apple Certified Support Professional', 'Apple Certified Support Professional'),
(19, 'Certified Public Accountant (CPA)', 'Certified Public Accountant (CPA)'),
(20, 'Chartered Financial Analyst', 'Chartered Financial Analyst'),
(21, 'Professional in Human Resources (PHR)', 'Professional in Human Resources (PHR)');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_sertifikatpengislaman`
--

CREATE TABLE `tbl_sertifikatpengislaman` (
  `id_sp` int(5) NOT NULL,
  `no_sp` varchar(25) DEFAULT NULL,
  `tgl_sp` varchar(50) DEFAULT NULL,
  `hari_sp` varchar(10) DEFAULT NULL,
  `nama_sp` varchar(50) DEFAULT NULL,
  `jenkel_sp` varchar(10) DEFAULT NULL,
  `ttl_sp` varchar(100) DEFAULT NULL,
  `agamasemula_sp` varchar(25) DEFAULT NULL,
  `pekerjaan_sp` varchar(50) DEFAULT NULL,
  `alamat_sp` varchar(100) DEFAULT NULL,
  `alamat2_sp` varchar(100) DEFAULT NULL,
  `jam_sp` varchar(25) DEFAULT NULL,
  `namabaru_sp` varchar(50) DEFAULT NULL,
  `tglmasehi_sp` varchar(25) DEFAULT NULL,
  `tahunmasehi_sp` varchar(10) DEFAULT NULL,
  `tglhijriyah_sp` varchar(25) DEFAULT NULL,
  `tahunhijriyah_sp` varchar(10) DEFAULT NULL,
  `id_imam` int(10) DEFAULT NULL,
  `id_jenispengislaman` int(11) DEFAULT NULL,
  `saksi_sp` varchar(50) DEFAULT NULL,
  `saksi2_sp` varchar(50) DEFAULT NULL,
  `saksi3_sp` varchar(50) DEFAULT NULL,
  `alasan_sp` varchar(100) DEFAULT NULL,
  `nohp_sp` varchar(25) DEFAULT NULL,
  `email_sp` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_skill`
--

CREATE TABLE `tbl_skill` (
  `id_skill` int(20) NOT NULL,
  `nama_skill` varchar(50) DEFAULT NULL,
  `deskripsi` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;

--
-- Dumping data for table `tbl_skill`
--

INSERT INTO `tbl_skill` (`id_skill`, `nama_skill`, `deskripsi`) VALUES
(1, 'Programming and Application Development', 'Programming and Application Development'),
(2, 'Project Management', 'Project Management'),
(3, 'Help Desk/Technical Support', 'Help Desk/Technical Support'),
(4, 'Networking', 'Networking'),
(5, 'Databases', 'Databases'),
(6, 'Business Intelligence', 'Business Intelligence'),
(7, 'Cloud Computing', 'Cloud Computing'),
(8, 'Information Security', 'Information Security'),
(9, 'HTML Skills', 'HTML Skills'),
(10, 'Graphic Designing', 'Graphic Designing');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_sorgan`
--

CREATE TABLE `tbl_sorgan` (
  `id` int(11) UNSIGNED NOT NULL,
  `nama` varchar(255) DEFAULT NULL,
  `alamat` varchar(255) DEFAULT NULL,
  `unitkerja` varchar(255) DEFAULT NULL,
  `strukinduk` varchar(255) DEFAULT NULL,
  `slug` varchar(255) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;

--
-- Dumping data for table `tbl_sorgan`
--

INSERT INTO `tbl_sorgan` (`id`, `nama`, `alamat`, `unitkerja`, `strukinduk`, `slug`, `created_at`, `updated_at`) VALUES
(1, 'YPI Al Azhar', 'Jl. Sisingamangaraja Kebayoran Baru Jakarta Selatan', 'Yayasan Utama', 'Yayasan Utama', 'ypi-al-azhar', '2020-10-08 02:56:15', '2020-10-08 11:50:04'),
(2, 'Direktorat Daksos', 'Jl. Sisingamangaraja Kebayoran Baru Jakarta Selatan', 'Direktorat', 'YPI Al Azhar', 'direktorat-daksos', '2020-10-08 02:57:29', '2020-10-08 02:57:29'),
(3, 'Kabid Dakwah Dirat Daksos', 'Jl. Sisingamangaraja Kebayoran Baru Jakarta Selatan', 'Bidang', 'Direktorat Daksos', 'kabid-dakwah-dirat-daksos', '2020-10-08 02:58:03', '2020-10-08 02:58:03'),
(4, 'Masjid Agung Al Azhar', 'Jl. Sisingamangaraja Kebayoran Baru Jakarta Selatan', 'Kantor Masjid', 'Kabid Dakwah Dirat Daksos', 'masjid-agung-al-azhar', '2020-10-08 02:58:38', '2020-10-08 11:23:54'),
(19, 'Kursus Al Azhar', 'Jl. Sisingamangaraja Kebayoran Baru Jakarta Selatan', 'Unit Layanan', 'Kabid Dakwah Dirat Daksos', 'kursus-al-azhar', '2020-10-08 11:51:44', '2020-10-08 11:52:08'),
(20, 'UPJ Al Azhar', 'Jl. Sisingamangaraja Kebayoran Baru Jakarta Selatan', 'Unit Layanan', 'Kabid Sosial Dirat Daksos', 'upj-al-azhar', '2020-10-08 11:52:28', '2020-10-08 11:52:28'),
(21, 'kjhghkjgkj', 'khklhkl', 'kjkjj', 'hkljjl', 'kjhghkjgkj', '2020-10-09 07:28:15', '2020-10-09 07:28:15');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_statuspgw`
--

CREATE TABLE `tbl_statuspgw` (
  `id_statuspgw` int(20) NOT NULL,
  `nama_statuspgw` varchar(100) DEFAULT NULL,
  `deskripsi` varchar(400) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;

--
-- Dumping data for table `tbl_statuspgw`
--

INSERT INTO `tbl_statuspgw` (`id_statuspgw`, `nama_statuspgw`, `deskripsi`) VALUES
(1, 'Karyawan Tetap Yayasan', 'Karyawan Tetap Yayasan'),
(2, 'Karyawan Tetap Definitif', 'Karyawan Tetap Definitif'),
(3, 'Calon Karyawan Definitif', 'Calon Karyawan Definitif'),
(4, 'Karyawan Kontrak', 'Karyawan Kontrak'),
(5, 'Karyawan Magang', 'Karyawan Magang');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_tamu`
--

CREATE TABLE `tbl_tamu` (
  `id_tamu` int(11) NOT NULL,
  `tgl_tamu` date DEFAULT NULL,
  `nama_tamu` varchar(255) DEFAULT NULL,
  `alamat_tamu` varchar(255) DEFAULT NULL,
  `nohp_tamu` varchar(14) DEFAULT NULL,
  `email_tamu` varchar(255) DEFAULT NULL,
  `keperluan_tamu` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_tamu`
--

INSERT INTO `tbl_tamu` (`id_tamu`, `tgl_tamu`, `nama_tamu`, `alamat_tamu`, `nohp_tamu`, `email_tamu`, `keperluan_tamu`) VALUES
(22, '2022-04-19', 'Meinar', 'Pondok Cabe Indah', '085717752357', 'meilia27018gmail.com', 'Sewa Aula'),
(23, '2022-04-19', 'Hanifiah', 'Jl. Caringin Utara', '081280607973', '-', 'Konsultasi'),
(24, '2022-04-19', 'Pony Mustia N.', 'Keb. Baru', '081808088601', 'ponymn.18@gmail.com', 'Survei Aula Masjid & Aula'),
(25, '2022-04-19', 'Gani', 'Setia Budi', '083877260133', 'ganyguns535@gmail.com', '-'),
(26, '2022-04-19', 'Titus', 'Jl. Apwala I', '081519551717', 'titusyounbagus0501@gmail.com', 'Prosesi Mualafa'),
(27, '2022-04-19', 'Faiz', 'Jl. RM. Kahfi I No.27', '083872640282', 'faizmakki95@gmail.com', 'Survei Aula'),
(28, '2022-04-19', 'Salamun Ababil', 'Kedoya Raya No. 20', '08498047831', 'ababilsalamun@gmail.com', 'Survei Aula'),
(29, '2022-04-19', 'Budi', 'HPC', '08122527720', 'admin@hendrapelangi.com', 'DP. Gedung'),
(30, '2022-04-19', 'Aya', 'Indragana Catering', '087877154556', 'riz.aya36@yahoo.co.id', '-'),
(31, '2022-04-19', 'Bpk. Robir', 'Al Azhar Kemang Pratama', '085770074764', 'robby.ajja108@gmail.com', 'Ambil Al-Qur\'an'),
(32, '2022-04-19', 'Yogi Surya', 'Jl. Musholla Kelapa Dua', '085772638034', 'suryayogi@gmail.com', 'Survei Aula'),
(33, '2022-04-19', 'Pony Mustia N.', 'Keb. Baru', '081808088601', 'ponymn.18@gmail.com', 'Survei'),
(34, '2022-04-19', 'Tary', 'Vila Dago Pamulang', '08118899053', 'n.r.oktariad@gmail.com', 'Konsultasi Keluarga'),
(35, '2022-04-19', 'Dedi', '-', '081210437620', '-', 'Iuran Sampah'),
(36, '2022-04-19', 'Ika', 'Bintaro Tengah', '0817792999', '-', 'Survei'),
(37, '2022-04-19', 'Rizki', 'PT. Louserinalo', '089653948838', '-', 'Sevice Lift'),
(38, '2022-04-19', 'Abitama', 'PT. Bank DKI Syariah Fatmawati', '087888549416', '-', 'Mengantar Kalendar'),
(39, '2022-04-19', 'M. Alpi Putra', 'PT. Sra', '089415468942', '-', '-'),
(40, '2022-04-19', 'Tirta Jaya', 'Jl. Garou Tinggi No.12', '085819848423', '-', 'Pengislamanan'),
(41, '2022-04-19', 'Andreilie P.', 'Pesanggrahan', '0819847315', '-', 'Konsultasi Mualaf'),
(42, '2022-04-19', 'Reza Ardiansa', 'Cibubur', '0819847315', '-', 'Konsultasi Mualaf'),
(43, '2022-04-19', 'Jawara', 'Permata Bank Melawai', '081908201361', '-', 'Drop Dokumen'),
(44, '2022-04-19', 'Yan Aliansyah', 'Jl. Gardu Bintaro III No. 8', '0813117641387', 'yanaliansyah12345@gmail.com', 'Daftar PMA'),
(45, '2022-04-19', 'Rinilda A.', 'Jl. Kebon Raya IV/69', '0811969257', 'amelia.aktab@gmail.co.id', 'Konsultasi Waris'),
(46, '2022-04-19', 'Miftah F. Ramadhan', 'Jl. Menteng Raya 58', '085162751947', '-', '-'),
(47, '2022-04-19', 'Fahimah', 'Wu Dananir', '-', '-', '-'),
(48, '2022-04-19', 'Ismail', 'Jl. Manunggal II', '081382108727', '-', 'Ketemu Pak Fifih'),
(49, '2022-04-19', 'Budi', '08151678816', 'Kp. dukuh', '-', '-'),
(50, '2022-04-19', 'Tomi', 'Blok M', '081364951587', '-', 'Survei'),
(51, '2022-04-19', 'Sumarto', 'Jl. Kepadang No. 9', '081218189990', '-', 'Pengambilan Al-Qur\'an'),
(52, '2022-04-19', 'Ancha', 'Jl. Dasa Raya No.37', '081527745395', '-', 'Survei Ruangan'),
(53, '2022-04-19', 'Indra Bayu Aji', 'Kebayoran Lama', '085694177215', '-', 'Service Lift'),
(54, '2022-04-19', 'Rami', 'Belean', '081295774774', '-', 'Ketemu Pak Arifin'),
(55, '2022-04-19', 'Syifa', 'Saudia Airlines Jakarta', '082260016700', '-', 'Ketinggalan Dompet'),
(56, '2022-04-19', 'Arif', 'Gg. Pepaya No. 332', '088989772689', '-', 'Tes Food Nasi'),
(57, '2022-04-19', 'Andini', 'SMK 15', '-', '-', '-'),
(58, '2022-04-19', 'Ahmad Fauzi', 'Jl. Palbatu I', '-', '-', '-'),
(59, '2022-04-19', 'Abas Ajaya', 'Jl. Pedati TMR', '082111381457', '-', 'Konsultasi Waris'),
(60, '2022-04-19', 'Suherni', 'Jl. Rambutan No. 102', '082299367938', '-', '-'),
(61, '2022-04-19', 'Yogi', 'Taman Kota', '08568322289', '-', 'Sewa Gedung'),
(62, '2022-04-19', 'Hj. Arsih', 'Jl. Gotong Royong 2 No.40', '081388245454', '-', 'Tes Food Nasi'),
(63, '2022-04-19', 'Mira Fahmi', 'Jl. Kebon Sirsak Timur', '081291614436', '-', 'Tes Food'),
(64, '2022-04-19', 'Rahmi', 'Viladago Blok 53', '0811959140', '-', 'Konsultasi Waris'),
(65, '2022-04-19', 'Rido', 'Kebun Kalong 7', '085880207443', '-', 'Tes Food'),
(66, '2022-04-19', 'Rizka Noor M.U', 'Jl. Menteng Raya No.58', '085642319463', '-', 'Catering'),
(67, '2022-04-19', 'Wahyu', 'Jl. H. Irun', '087888085711', '-', '-'),
(68, '2022-04-19', 'Pamdi', 'Jahtu', '081317923678', '-', 'Jadwal Tarawih'),
(69, '2022-04-19', 'Maya', 'Harian Kompas Palmerah', '085695394781', '-', 'Jadwal Tarawih'),
(70, '2022-04-19', 'Rizky', 'Jakarta Pusat', '081322511107', '-', '-'),
(71, '2022-04-19', 'Herman P.', 'Jl. Ciputat Raya', '081287753824', '-', 'Pengislamanan'),
(72, '2022-04-19', 'Sandy', 'SMA Al-Azhar 2', '081310433951', '-', 'Wisuda'),
(73, '2022-06-07', 'Arifianto', 'Jl. H. Dilan No.46', '08123225173', '-', 'Konsultasi Waris'),
(74, '2023-02-16', 'asdasd', 'asdasd', 'asdasd', 'asdasd', 'asdasd'),
(75, '2024-01-29', 'Zaenal', 'Jalan apalah', '081286072703', 'zaenal@gmail.com', 'Konsultasi');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_transaksisurat`
--

CREATE TABLE `tbl_transaksisurat` (
  `id_transaksisurat` int(5) NOT NULL,
  `no_transaksisurat` varchar(50) DEFAULT NULL,
  `tgl_masuksurat` varchar(12) DEFAULT NULL,
  `perihal` varchar(100) DEFAULT NULL,
  `id_kategori` int(11) DEFAULT NULL,
  `id_asalsurat` int(11) DEFAULT NULL,
  `suratdari` varchar(50) DEFAULT NULL,
  `disposisi` varchar(255) DEFAULT NULL,
  `status` varchar(12) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_transaksisurat`
--

INSERT INTO `tbl_transaksisurat` (`id_transaksisurat`, `no_transaksisurat`, `tgl_masuksurat`, `perihal`, `id_kategori`, `id_asalsurat`, `suratdari`, `disposisi`, `status`) VALUES
(33, '001/436/FUND-LAZ/DEKJK/XI/1443.2021', '2021-11-03', 'Permohonan Izin Aksi Peduli Banjir Lebak di Area Masjid', 12, 18, 'Lembaga Amil Zakat Al Azhar', '- mohon disposisi\r\n- Bisa dilakanakan\r\n- sudah dikomuniksikan', '3'),
(34, '002/126/YISC/XI/2021', '2021-11-04', 'Izin Menggunakan Tempat', 12, 18, 'YISC Al Azhar', NULL, '1'),
(35, '003/127/YISC/XI/2021', '2021-11-04', 'Izin Menggunakan Tempat', 12, 18, 'YISC Al Azhar', NULL, '1'),
(36, '004/2649/X/B/YPIA-Sek/1443.2021', '2021-11-05', 'Undangan Shalat Shubuh di MAsjid Agung Al Azhar', 12, 18, 'Sekretariat YPI Al Azhar', NULL, '1'),
(37, '005/2658/XI/E/YPIA-Sek/1443.2021', '2021-11-05', 'Check up Kesehatan Pegawai YPI Al Azhar a.n H. Iding, Saefudin dan Darpin', 12, 18, 'Kepegawaian YPI Al Azhar', '', '1'),
(38, '006/121/X/YPIA/TKIA-1/1443.2021', '2021-11-11', 'Peminjaman Halaman Parkir untuk Kegiatan Drive Thru', 12, 18, 'TK Islam Al Azhar 1 Kebayoran Baru', NULL, '1'),
(39, '007/230/XI/YPIA-SMPIA-1/1443.2021', '2021-11-11', 'Pemakaian Aula Buya Hamka', 12, 18, 'SMP Islam Al Azhar 1 Kebayoran Baru', NULL, '1'),
(40, '008/75/02/AWG-HQ/SPm/III/1443', '2021-11-11', 'Permohonan Izin Pemakaian Aula Buya Hamka', 12, 19, 'AQSA Working Group (AWG)', NULL, '1'),
(41, '009', '2021-11-11', 'Permohonan Izin Photoshoot', 12, 19, 'Greenism (Sulastri)', NULL, '1'),
(42, '010/509/SPR/SR/LMP/XI/2021', '2021-11-11', 'Penawaran Harga', 12, 19, 'PT. Louserindo Megah Permai', NULL, '1'),
(43, '011/126/X/YPIA/TKIA-1/1443.2021', '2021-11-25', 'Peminjaman Halaman Parkir untuk kegiatan Drive Thru', 12, 18, 'TK Islam Al Azhar 1 Kebayoran Baru', NULL, '1'),
(44, '012/393/PO/BAGUM/X/2021', '2021-11-25', 'Purchase Order (PO) Mushaf Al Qur\'an', 12, 18, 'Bagian Umum YPI Al Azhar', NULL, '1'),
(45, '013/100/FORSIPA/XI/21', '2021-11-25', 'Permohonan Penggunaan Aula Buya Hamka', 12, 18, 'FORSIPA', NULL, '1'),
(46, '014/89/02/AWG-HQ/Spm/IV/1443', '2021-11-25', 'Pemberitahuan Penundaan Kegiatan', 12, 19, 'AQSA Working Group', NULL, '1'),
(47, '015/1283/S.Pm/DIR/LAZHAR/XI/1443.2021', '2021-11-25', 'Peminjaman dan Utilisasi Aula Buya Hamka', 12, 18, 'LAZWAF BMT Al Azhar', NULL, '1'),
(48, '016/077/IOI.4/YYS.AH/SMK.I/KN/2021-2022', '2021-11-26', 'Permohonan Praktek Kerja', 12, 19, 'SMK Islam Al Hikmah', NULL, '1'),
(49, '017/450FUND-LAZ/DEKJK/XII/1443.2021', '2021-12-09', 'Permohonan IZin Aksi Peduli Bencana di Indonesia', 12, 18, 'LAZWAF BMT Al Azhar', NULL, '1'),
(50, '018/234/CQF/SP/Jumadil Awal/1443H', '2021-12-09', 'Permohonan Penggunaan Tempat', 12, 19, 'Cinta Qur\'an Foundation', NULL, '1'),
(51, '019', '2021-12-09', 'Permohonan Peminjaman Meja & Kursi', 12, 18, 'SMP Islam Al Azhar 1', NULL, '1'),
(52, '020/143/X/YPIA/TKIA-1/1443.2021', '2021-12-14', 'Peminjaman Halaman Parkir untuk kegiatan Drive Thru', 12, 18, 'TK Islam Al Azhar 1 Kebayoran Baru', NULL, '1'),
(53, '021/1286/S.Pb/DIR/LAZHAR/XII/1443.2021', '2021-12-16', 'Konfirmasi Tagihan Listrik Masjid Agung Al Azhar', 12, 18, 'LAZWAF BMT Al Azhar', NULL, '1'),
(54, '022', '2021-12-17', 'Penawaran Harga', 12, 19, 'Jawa Advertising', NULL, '1'),
(55, '023/2302/DJPM/COMC/XII/2021', '2021-12-17', 'Undangan Rekrutmen Pegawai', 12, 19, 'PT. Djakarta Pro Madaniah', NULL, '1'),
(56, '024/142/BKPG-UAI/XII/2021', '2021-12-22', 'Pemberitahuan KWH Meter dan Perhitungan bulan November 2021', 12, 18, 'BKPG Universitas Al Azhar Indonesia', NULL, '1'),
(57, '0164/PNW-MI/XII/2021', '2021-12-22', 'Pengajuan Harga Penambahan Harga CSO', 12, 19, 'PT. Mata Intan', '', '1'),
(58, '026/002/FORSIPA/XII/21', '2021-12-22', 'Permohonan Peminjaman Aula Buya Hamka', 12, 18, 'FORSIPA', NULL, '1'),
(59, '027/265/F-07/UAI/XII/2021', '2021-12-23', 'Permohonan Peminjaman Aula Buya Hamka', 12, 18, 'Fakultas Hukum Universitas Al Azhar Indonesia', NULL, '1'),
(60, '028/0001/I/SP/2022', '2021-12-24', 'Penawaran Sajadah Masjid', 12, 19, 'Al Barkat', NULL, '1'),
(61, '029', '2021-12-28', 'Permohonan Pembuatan Aplikasi Sistem Keuangan Masjid', 12, 19, 'Agus Soni Setiawan', NULL, '1'),
(62, '030', '2021-12-28', 'Penwaran Kerjasama', 12, 19, 'PT. Dwi Unggul Abadi', NULL, '1'),
(63, '031', '2021-12-28', 'Penawaran Kurma', 12, 19, 'Dellysh Delight', NULL, '1'),
(64, '032/01/IKAYISC/12/2021', '2021-12-28', 'Izin Menggunakan Tempat', 12, 18, 'Ikatan Alumni YISC Al Azhar', NULL, '1'),
(65, '033/325/XII/K2/YPIA.SMPIA-1/1443.2021', '2021-12-30', 'Permohonan Peminjaman Aula Buya Hamka', 12, 18, 'SMP Islam Al Azhar 1', NULL, '1'),
(66, '136/YISC/SEKUM/I/2022', '2022-01-03', 'Permohonan Penggunaan Ruangan', 12, 19, 'YISC Al Azhar', NULL, '1'),
(67, '-', '2022-01-03', 'Permohonan Parkir Gratis Kendaraan Pegawai', 12, 18, 'Dirat Dikdasmen YPI Al Azhar', NULL, '1'),
(68, '268/I/E/YPIA-SDIA/1443.2022', '2022-01-04', 'Pemakaian Area Parkir Timur', 12, 18, 'SD Islam Al Azhar 1', NULL, '1'),
(69, '-', '2022-01-06', 'Penawaran sajadah masjid', 12, 19, 'Al Karim Orientals Karpet', NULL, '1'),
(70, '024/YDH/I/2022', '2022-01-06', 'Permohonan pemakaian ABH', 12, 19, 'Yayasan Daarul Hidayah PPTI', NULL, '1'),
(71, '56/I/E/YPIA-SMAIA-2/1443.2022', '2022-01-06', 'Permohonan Penggunaan Aula Buya Hamka', 12, 18, 'SMA Islam Al Azhar 2 Pejaten', NULL, '1'),
(72, '30.B.JATIQU.01.2022M', '2022-01-10', 'Pemberitahuan Harga', 12, 19, 'JATIQU', NULL, '1'),
(73, '05/I/B/Panpel-Milad ke-70/1443.2022', '2022-01-10', 'Izin Penggunaan Lapangan Hijau', 12, 18, 'Panitia Milad YPI Al Azhar ke-70', NULL, '1'),
(74, '003/MAA-Unit Kursus/I/1443.2022', '2022-01-11', 'Penawaran Pembelian Laptop', 12, 18, 'Kursus Bahasa Arab Dan Al Qur\'an', NULL, '1'),
(75, '003/BKPG-UAI/I/2022', '2022-01-12', 'Pemberitahuan KWH Meter dan Perhitungan bulan Desember 2021', 12, 18, 'BKPG Universitas Al Azhar Indonesia', NULL, '1'),
(76, '32.B/JATIQU.01.2022 M', '2022-01-13', 'Pemberitahuan Harga', 12, 19, 'JATIQU', NULL, '1'),
(77, '35.B.JATIQU.IV.2022 M', '2022-01-13', 'Pemberitahuan Harga', 12, 19, 'JATIQU', NULL, '1'),
(78, '93/S.Pm/D.LAZWAF.BMT/I/1443.2022', '2022-01-13', 'Permohonan Izin Penggunaan Area Lapangan / Parkir Masjid Agung Al Azhar', 12, 18, 'LAZWAF BMT Al Azhar', NULL, '1'),
(79, '74/SPH/AMJ-AN/V/2021', '2022-01-13', 'Penawaran Harga', 12, 19, 'Agung Multi Jasa', NULL, '1'),
(80, '138/YISC//I/2022', '2022-01-14', 'Izin Menggunakan Tempat', 12, 18, 'YISC Al Azhar', NULL, '1'),
(81, '824/I/B/Dikdasmen-YPIA/1443.2022', '2022-01-14', 'Izin Penggunaan Aula Buya Hamka', 12, 18, 'Direktorat Dikdasmen YPI Al Azhar', NULL, '1'),
(82, '50', '2022-01-18', 'Permohonan Pemasangan QRIS (Barkot) Donasi', 12, 19, 'Bank Sinarmas Syariah', NULL, '1'),
(83, '001/LD-PPI/I/1443.2022', '2022-01-20', 'Permohonan Penggunaan Tempat', 12, 19, 'Lajnah Daimah PPI', NULL, '1'),
(84, '363/I/KI/YPIA.SMPIA-1/1443.2021', '2022-01-24', 'Permohonan Penggunaan Aula Buya Hamka', 12, 18, 'SMP Islam Al Azhar 1 Keb. Baru', NULL, '1'),
(85, '53', '2022-01-24', 'Kerjasama Media Partner', 12, 19, 'Cinta Qur\'an Foundation', NULL, '1'),
(86, '46/YPIA-Dirdaksos/B/I/1443.2022', '2022-01-26', 'Pemberitahuan', 12, 18, 'Direktorat Dakwah dan Sosial', NULL, '1'),
(87, '04/B /LDMDD-Sekr/01/2022', '2022-01-28', 'Penawaran Mengikuti Dauroh Muslimat Dewan Da\'wah', 12, 19, 'Lembaga Dauroh PP Muslimat Dewan Da\'wah', NULL, '1'),
(88, '56', '2022-01-31', 'Penawaran Harga Karpet', 12, 19, 'Subhanallah Carpet', NULL, '1'),
(89, '005/E-Rumah Zakat/I/2022', '2022-01-31', 'Permohonan Penggunaan Aula Buya Hamka', 12, 19, 'Rumah Zakat', NULL, '1'),
(90, '004/MAA-Unit Kursus/01/1443.2022', '2022-01-31', 'Pengajuan Petty Cash', 12, 18, 'Kursus Bahasa Arab Dan Al Qur\'an', NULL, '1'),
(91, 'S-005/PP/ASBD/2022', '2022-02-02', 'Permohonan Peminjaman Lapangan', 12, 18, 'ASBD', NULL, '1'),
(92, '003/II/wakaf-A/1443.2022', '2022-02-03', 'Peminjaman Tempat (Aula Buya Hamka)', 12, 18, 'Wakaf Al Azhar', NULL, '1'),
(93, '240/S.Pm/DIR-LAZWAF.BMT/II/1443.2022', '2022-02-16', 'Permohonan Data Penghimpunan/Penerimaan Dana Masjid Agung dan Masjid Raya Al Azhar', 12, 18, 'LAZWAF BMT Al Azhar', NULL, '1'),
(94, '013/PSP/UAI/II/2022', '2022-02-21', 'Pemberitahuan KWH Meter dan Perhitungannya bulan Januari 2022', 12, 18, 'Pengelola Sarana dan Prasarana dan Inventaris Gedu', NULL, '1'),
(95, '02/142-3/8032', '2022-02-21', 'Permohonan Open Booth Program Gemar', 12, 19, 'Bank Syariah Indonesia (BSI)', NULL, '1'),
(96, '363/II/B/YPIA-Sek/1443.2022', '2022-02-22', 'Pengangkatan Calon Pegawai', 12, 18, 'Bagian Kepegawaian YPI Al Azhar', NULL, '1'),
(97, '205/II/YPIA/TKIA-1/1443.2022', '2022-02-23', 'Peminjaman Halaman Parkir untuk Drive Thru', 12, 18, 'TK Islam Al Azhar 1', NULL, '1'),
(98, 'DA/LO/02/22', '2022-02-24', 'Penawaran Jasa Boga / Catering', 12, 19, 'Dian Angkasa Catering Service', NULL, '1'),
(99, '255/III/A/YPIA-SMAIA.3/1443.2022', '2022-03-02', 'Pemberitahuan Vaksin', 12, 18, 'SMA Islam Al Azhar 3 Keb. Baru', NULL, '1'),
(100, '1017/III/B/Dikdasmen-YPIA/1443.2022', '2022-03-05', 'Izin Penggunaan Aula Buya Hamka', 12, 18, 'Direktorat Dikdasmen YPI Al Azhar', NULL, '1'),
(101, '147/Eks/PMS-Jkt-Wil/III/2022', '2022-03-07', 'Permohonan Pemasangan Media Publikasi', 12, 19, 'PRODIA', NULL, '1'),
(102, '032APH/LED/III-2022', '2022-03-07', 'Penawaran Harga Lampu PJU', 12, 19, 'PT. Abadi Banua Cemerlang', NULL, '1'),
(103, '032PH/LED/III-2022', '2022-03-07', 'Penawaran Harga Lampu PJU', 12, 19, 'PT. Abadi Banua Cemerlang', NULL, '1'),
(104, '223/III/YPIA/TKIA-1/1443.2022', '2022-03-08', 'Peminjaman Halaman Parkir untuk Drive Thru', 12, 19, 'TK Islam Al Azhar 1', NULL, '1'),
(105, '021/III/B/Panpel-Milad-ke70/1443.2022', '2022-03-08', 'Permohonan pemakaian ABH', 12, 19, 'Panitia Milad YPI Al Azhar ke-70', NULL, '1'),
(106, '106/03/III/2022', '2022-03-11', 'Penawaran Kamera Mimbar', 12, 19, 'Mutiara Solution', NULL, '1'),
(107, '75', '2022-03-14', 'Pernohonan Dana', 12, 18, 'DKM / Pengurus Mushola Al Azhar', NULL, '1'),
(108, '431/QI/C-SPK/EX/II/2022', '2022-03-14', 'Penwaran Kerjasama', 12, 19, 'Qudwah Indonesia', NULL, '1'),
(109, '077', '2022-03-14', 'Permohonan Beras Zakat Fitrah', 12, 19, 'H.M. Nur Yasin', NULL, '1'),
(110, '024/III/B/Panpel_Milad ke-70/1443.2022', '2022-03-15', 'Kegiatan Milad', 12, 18, 'Panitia Milad YPI Al Azhar ke-70', NULL, '1'),
(111, '010/IV.0/ C/2022', '2022-03-15', 'Permohonan ZIS', 12, 19, 'Pimpinan Cabang Muhammadiyah Tanah Abang 1', NULL, '1'),
(112, '035PH/LED/III-2022', '2022-03-15', 'Penawaran Harga Lampu PJU', 12, 19, 'PT. Abadi Banua Cemerlang', NULL, '1'),
(113, '106/03/III/2022', '2022-03-16', 'Penawaran Pemasangan HDMI', 12, 19, 'Mutiara Solution', NULL, '1'),
(114, '-', '2022-03-16', 'Permohonan Shooting ', 12, 19, 'Creanio Creative', NULL, '1'),
(115, '021/PSP/UAI/III/2022', '2022-03-11', 'PERHITUNGAN KHW METER', 12, 18, 'PENGELOLA GEDUNG UAI', NULL, '1'),
(116, '005/MAA-UNIT-KURSUS/III/1443.2022', '2022-03-19', 'PENGAJUAN SERAGAM GURU', 12, 18, 'KURSUS AL AZHAR', NULL, '1'),
(117, '041PH/TS-LED/III-2022', '2022-03-17', 'PENAWARAN HARGA PSU-TS', 12, 19, 'PT. ABADI BUANA CEMERLANG', NULL, '1'),
(118, '001/HRM/03/2022', '2022-03-29', 'Pewaran Jasa Cleaning', 12, 19, 'PT. Hollaindo Resik Mulia', NULL, '1'),
(119, '147/1856/13', '2022-03-29', 'Undangan Diskusi Islam', 12, 19, 'Pusat Pengkajian & Pengembangan Islam Jakarta', NULL, '1'),
(120, '42/PO.SNR/ABC/III-2022', '2022-03-29', 'PURCHASE ORDER', 12, 19, 'PT. ABADI BUANA CEMERLANG', NULL, '1'),
(121, '027/PSP-UAI/III/2022', '2022-03-29', 'IJIN PERBAIKAN LAPANGAN', 12, 19, 'PENGELOLA SARANA DAN PRASARANA UAI', NULL, '1'),
(122, '-', '2022-03-29', 'IZIN PEMBAGIAN TAKJIL BUKA PUASA', 12, 19, 'AYUBERGA', NULL, '1'),
(123, '121/SPI/0/BWM/III/2022', '2022-03-29', 'IZIN KEGIATAN', 12, 19, 'PESANTREN KILAT RIKO', NULL, '1'),
(124, '82/YPIA-DIRDAKSOS/B/III/1443.2022', '2022-03-30', 'RUNDOWN ACARA KHATMUL QURAN', 12, 18, 'DIRAT DAKSOS YPIA ', NULL, '1'),
(125, '510/iii/k5/ypia.smpia-1/1443.2022', '2022-03-30', 'PEMAKAIAN AULA BUYA HAMKA', 12, 18, 'SMP ISLAM AL AZHAR 1', NULL, '1'),
(126, '195/III/A/YPIA-SMAIA-3/1443.2022', '2022-03-30', 'PEMAKAIAN AULA BUYA HAMKA', 12, 18, 'SMA ISLAM AL AZHAR 3', NULL, '1'),
(127, '82/YPIA-DIRDAKSOS/B/III/1443.2022', '2022-04-05', 'RUNDOWN ACARA KHATMUL QURAN', 12, 18, 'DIRAT DAKSOS YPI AL AZHAR', NULL, '1'),
(128, '127/PO/BAGUS/III/2022', '2022-04-05', 'PURCHASE ORDER', 12, 18, 'BAGUM YPI AL AZHAR', NULL, '1'),
(129, '0311/VI/PANPEL-MILAD 70/1443.2022', '2022-04-05', 'PERMOHONAN RUANG UTAMA', 12, 18, 'PANITIA MILAD 70', NULL, '1'),
(130, '86/YPIA-DIRDAKSOS/B/IV/1443.2022', '2022-04-05', 'SURAT TUGAS (TEMBUSAN)', 12, 18, 'DIRAT DAKSOS YPI AL AZHAR', NULL, '1'),
(131, 'B/271/IV/HUK.10.1/2022/Sek.Keb.Baru', '2022-04-05', 'Vaksin Booster', 12, 19, 'Polsek Metro Jakarta Selatan', NULL, '1'),
(132, '695/IV/B/YPIA.Sek/1443.2022', '2022-04-05', 'Undangan', 12, 18, 'Sekretariat YPI Al Azhar', NULL, '1'),
(133, '008/YISC/IV/2022', '2022-04-06', 'Permohonan Bantuan Dana', 12, 18, 'YISC AL Azhar', '', '1'),
(134, '99/PIA/04/2022', '2022-04-06', 'Permohonan Bantuan Hadiah Idul Fitri', 12, 18, 'Pendidikan Islam Al Azhar (PIA)', NULL, '1'),
(135, '006/SK-SLS/SMI/IV/2022', '2022-04-07', 'Permohonan Open Booth Laukita', 12, 19, 'PT. Solusi Makanan Indonesia', NULL, '1'),
(136, '009/IV/B/Jam-SMAIA3/2022', '2022-04-08', 'Permohonan Izin Tempat', 12, 18, 'Jam\'iyyah SMA Islam Al Azhar 3 Keb. Baru', NULL, '1'),
(137, '-', '2022-04-09', 'Bantuan Air Minum', 13, 19, 'Paguyuban Oto Group', NULL, '1'),
(138, '-', '2022-04-12', 'Permohonan Izin Tempat', 13, 19, 'TVRI', NULL, '1'),
(139, 'e-0112/PW.02.02', '2022-04-13', 'PERMOHONAN IJIN KUNJUNGAN', 12, 18, 'PEMPROV DKI JAKARTA', NULL, '1'),
(140, '108', '2022-04-15', 'Permohonan Izin Tempat', 12, 19, 'No Name Communication', NULL, '1'),
(141, '0008/DJPM/SRT/IV/2022', '2022-04-15', 'Pemasangan Kanopi & Jalur Keluar Motor', 12, 19, 'Djakpro', NULL, '1'),
(142, '057/AHPP-MKT/QUO/ROOM/IV/2022', '2022-04-18', 'Penawaran Kerjasama', 12, 19, 'Amaris Hotel Panglima Polim', NULL, '1'),
(143, '04/SPK/IV/2022/EventShell', '2022-04-18', 'Permohonan Perizinan Event Aktivasi', 12, 19, 'Kopi Panas', NULL, '1'),
(144, '112', '2022-04-21', 'Penawaran Harga Cetak', 12, 19, 'Gema Insani', NULL, '1'),
(145, '03/EC/DTP-JKT/IV/22', '2022-04-21', 'Permohonan Safari Dakwah Syeikh', 12, 19, 'Daarut Tauhid Peduli', NULL, '1'),
(146, '041/PSP/UAI/IV/2022', '2022-04-21', 'Pemberitahuan KWH Meter bulan Maret 2022', 12, 18, 'Pengelola Sarana Prasarana dan Inventaris Gedung U', NULL, '1'),
(147, '010/FORSIPA/IV/22', '2022-04-21', 'Permohonan Penggunaan Aula Buya Hamka', 12, 18, 'FORSIPA', NULL, '1'),
(148, '274/IV/YPIA-SMAIA-3/1443.2022', '2022-04-21', 'Peminjaman Aula Buya Hamka', 12, 18, 'SMA Islam Al Azhar 3 Kebayoran Baru', NULL, '1'),
(149, '010/GLO/05022022', '2022-04-21', 'Penawaran Harga Audio System', 12, 19, 'PT. Gloipid Putra Indonesia', NULL, '1'),
(150, '153/SL262//MA-S/LMP/IV/2022', '2022-04-26', 'Perpanjang kontrak pemeliharaan Lift', 13, 19, 'PT. Louserindo Megah Permai', NULL, '1'),
(151, '114/IV/E/YPIA-SMAIA-2/1443.2022', '2022-04-27', 'Perubahan Penggunaan Aula Buya Hamka', 12, 18, 'SMA Islam Al Azhar 2 Pejaten', NULL, '1'),
(152, '98B/Dirdaksos-YPIA/B/IV/1443.2022', '2022-05-12', 'Undangan', 12, 18, 'Direktorat Dakwah & Sosial YPI Al Azhar', NULL, '1'),
(153, '035/YISC/SEKUM/IV/2022', '2022-05-18', 'Kegiatan Dakwah PAYISC YISC Al Azhar', 12, 18, 'YISC AL Azhar', NULL, '1'),
(154, '035/YISC/V/2022', '2022-05-18', 'Pertmohonan Bantuan Dana', 12, 18, 'YISC AL Azhar', NULL, '1'),
(155, '359/S/V/YPIA-SDIA.8/1443.2022', '2022-05-19', 'Permohonan Peminjaman Aula Buya Hamka', 12, 18, 'SD Islam Al Azhar 8 Kembangan', NULL, '1'),
(156, 'B-033388E/F.5/PPO.09/05/2022', '2022-05-20', 'PERMOHONAN DATA / WAWANCARA', 12, 19, 'TITA AGUSTINA (MAHASISWA UIN JAKARTA)', NULL, '1'),
(157, '540/V/E/YPIA-SDIA.1/1443.2022', '2022-05-20', 'Permohonan Penggunaan Aula Buya Hamka', 12, 18, 'SD Islam Al Azhar 1 Kebayoran Baru', NULL, '1'),
(158, '147/LAZALAZHAR/RGI/V/2022.1443H', '2022-05-23', 'PENGAJUAN MAGANG', 12, 18, 'RGI', NULL, '1'),
(159, '774/V/K3/YPIA-SMAIA1/1443.2022', '2022-05-26', 'Pemakaian Aula Buya Hamka', 12, 18, 'SMA Islam Al Azhar 1 Kebayoran Baru', NULL, '1'),
(160, '1223/PH.03.00', '2022-05-26', 'Permohonan Izin Penempatan Alat Pemantau Kualitas Udara', 12, 19, 'Suku Dinas Lingkungan Hidup Jakarta Selatan', NULL, '1'),
(161, '21/V/Ket/Sekjur/2022', '2022-05-30', 'Survey dan Permintaan Data', 12, 19, 'Salsabila Mazaya Khaerunisa', NULL, '1'),
(162, '039/V/YPIA/KBIHU-A/1443.2022', '2022-05-30', 'Peminjaman Ruang Kelas (Tembusan)', 12, 18, 'KBIH Al Azhar', NULL, '1'),
(163, '040/V/YPIA/KBIHU-A/1443.2022', '2022-05-30', 'Peminjaman Aula Buya Hamka', 12, 18, 'KBIH Al Azhar', NULL, '1'),
(164, '377/V/YPIA-SDIA8/1443.2022', '2022-05-31', 'Permohonan Pembelian Al Qur\'an', 12, 18, 'SD Islam Al Azhar 8 Kembangan', NULL, '1'),
(165, '133', '2022-05-30', 'Penawaran Pengadaan Hewan Qurban', 12, 19, 'Ust. Habib', NULL, '1'),
(166, '038/YISC/Bid.KAJIAN/V/2022', '2022-05-31', 'Permohonan Peminjaman Ruangan', 12, 18, 'YISC Al Azhar', NULL, '1'),
(167, '047/V/YPIA-A/KBIHU-A/1443.2022', '2022-05-31', 'Undangan Keberangkatan Kafilah Haji', 12, 18, 'KBIH Al Azhar', NULL, '1'),
(168, '011/MAA-Kursus/VI/1443.2022', '2022-06-07', 'Pengajuan Pinjaman Biaya Cetak/pengadaan Buku ajar unit Kursus \"Al-Daurah\"', 12, 18, 'Kursus Masjid Agung Al Azhar', NULL, '1'),
(169, '010/HCM-CSF/V/2022', '2022-06-07', 'Penawaran Kerjasama untuk Kegiatan Khitan', 12, 19, 'Klinik Pratama \"Cita Sehat\"', NULL, '1'),
(170, '1272/VI/B/YPIA/Dir.Dikdasmen/1443.2022', '2022-06-08', 'Peminjaman Aula Buya Hamka', 12, 18, 'Direktorat Dikdasmen YPI Al Azhar', NULL, '1'),
(171, '139', '2022-06-08', 'Proposal Penawaran Hewan Qurban', 12, 19, 'CV. Karya Mandiri', NULL, '1'),
(172, '140', '2022-06-08', 'Proposal Penawaran Hewan Qurban', 12, 19, 'Berkah Qurban', NULL, '1'),
(173, '141', '2022-06-08', 'Proposal Penawaran Hewan Qurban', 12, 19, 'Peternakan Kambing Bukit Biak (KH. Cholil Ridwan)', NULL, '1'),
(174, '1280/VI/B/Dikdasmen-YPIA/1443.2022', '2022-06-09', 'Izin Penggunaan Aula Buya Hamka', 12, 18, 'Direktorat Dikdasmen YPI Al Azhar', NULL, '1'),
(175, '143', '2022-06-10', 'Pemberitahuan Polis Asuransi Parkir Masjid Agung Al Azhar', 12, 19, 'PT. Asuransi Purna Artanugraha', NULL, '1'),
(176, '298/VI/YPIA/TKIA-1/1443.2022', '2022-06-10', 'Peminjaman Lapangan Basket', 12, 18, 'TK Islam Al Azhar 1', NULL, '1'),
(177, '205/R-02/UAI/VI/2022', '2022-06-13', 'Permohonan bebas biaya Parkir', 12, 18, 'Universitas Al Azhar Indonesia', NULL, '1'),
(178, '393/D/YPI.SDIA.8/VI/1443.2022', '2022-06-15', 'Permohonan Dispensasi Parkir', 12, 18, 'SD Islam Al Azhar 8 Kembangan', NULL, '1'),
(179, '309/VI/YPIA/TKIA-1/1443.2022', '2022-06-15', 'Peminjaman Lapangan Basket UAI', 12, 18, 'TK Islam Al Azhar 1', NULL, '1'),
(180, '640/VI/K5/YPIA.SMPIA-1/1443.2022', '2022-06-17', 'Permohonan penggunaan Aula Buya Hamka', 12, 18, 'SMP Islam Al Azhar 1 Keb. Baru', NULL, '1'),
(181, '03/VI/KKBH-YPIA/2022', '2022-06-17', 'Permohonan Bebas Tarif Parkir', 12, 18, 'KKBH Al Azhar', NULL, '1'),
(182, '13/VI/FJ-Alpus/1443.2022', '2022-06-17', 'Permohonan Izin Peminjaman Ruang Utama Masjid', 12, 18, 'Forum Komunikasi Jam\'iyyah Al Azhar', NULL, '1'),
(183, '151', '2022-06-20', 'Penawaran Kerjasama Catering', 12, 19, 'Guci Pari Catering', NULL, '1'),
(184, '046/YISC/Bid.KAJIAN/VI/2022', '2022-06-20', 'Permohonan Pencairan Dana', 12, 18, 'YISC Al Azhar', NULL, '1'),
(185, 'PDC/.01/D-5/VI/2022', '2022-06-21', 'Penawaran Kerjasama', 12, 19, 'Parahita Diagnostic Center', NULL, '1'),
(186, '011/MAA-UnitKursus/VI/1443.2022', '2022-06-21', 'Permohonan Cetak Kartu Pembayaran Kursus', 12, 18, 'Kursus Masjid Agung Al Azhar', NULL, '1'),
(187, '155', '2022-06-21', 'Penawaran Hewan Qurban', 12, 19, 'CV. Puput Bersaudara', NULL, '1'),
(188, '156', '2022-06-23', 'Proposal Penawaran Hewan Qurban', 12, 19, 'Boqorutuna Farm', NULL, '1'),
(189, '157', '2022-06-23', 'Penawran Sablon & Konveksi', 12, 19, 'Surya Cipta Kreasi', NULL, '1'),
(190, '158', '2022-06-23', 'Penawaran Hewan Qurban', 12, 19, 'Amira Fattah Farm', NULL, '1'),
(191, '159', '2022-06-23', 'Penawaran Qurban', 12, 19, 'Qurbani Help', NULL, '1'),
(192, '160', '2022-06-23', 'Penawaran Jasa Pemotongan Hewan Qurban', 12, 19, 'Kopasgalwi', NULL, '1'),
(193, '387/-074', '2022-06-23', 'Permohonan Menjadi Peserta', 12, 19, 'Jakarta Islamic Center', NULL, '1'),
(194, '1166/VI/E/YPIA-Sek/1443.2022', '2022-06-23', 'Undangan Pelatihan Kehumasan', 12, 18, 'Sekretariat YPI Al Azhar', NULL, '1'),
(195, '1162/VI/B/YPIA-Sek/1443.2022', '2022-06-23', 'Libur Hari Raya Idul Adha 1443 H', 12, 18, 'Sekretariat YPI Al Azhar', NULL, '1'),
(196, '053/INM/RDNF/VI/2022', '2022-06-23', 'Permohonan Izin', 12, 19, 'Nusantara Foundation', NULL, '1'),
(197, '003/PUMU/ID/2306/2022', '2022-06-24', 'Permohonan Izin Pemasangan Banner', 12, 19, 'Nusantics', NULL, '1'),
(198, '166', '2022-06-24', 'Lamaran Kerja', 12, 19, 'Bapak Mulyadi', NULL, '1'),
(199, '055/YISC/VI/2022', '2022-06-24', 'Permohonan Kerjasama Sponsorship', 12, 18, 'YISC Al Azhar', NULL, '1'),
(200, '019/WisudaXXVI/UAI/VI/2022', '2022-06-24', 'Permohonan Penggunaan Ruang Utama Masjid Agung Al Azhar', 12, 18, 'Universitas Al Azhar Indonesia', NULL, '1'),
(201, '388/-074', '2022-06-24', 'Permohonan Menjadi Peserta', 12, 19, 'Jakarta Islamic Center', NULL, '1'),
(202, '293/VI/A/YPIA-SMAIA-3/1443.2022', '2022-06-28', 'Permohonan Peminjaman Lapangan Hijau dan Basket', 12, 18, 'SMA Islam Al Azhar 3 Kebayoran Baru', NULL, '1'),
(203, '860/VI/K3/YPIA-SMAIA1/1443.2022', '2022-06-28', 'Pemakaian Aula Buya Hamka', 12, 18, 'SMP Islam Al Azhar 1 Keb. Baru', NULL, '1'),
(204, '798/S.Pm/DIR/LAZWAF.BMT/VI/1443.2022', '2022-06-29', 'Permohonan Sebagai Pemateri', 12, 18, 'LAZWAF BMT Al Azhar', NULL, '1'),
(205, '603PO.SNR/ABC/VI-2022', '2022-06-29', 'Purchase Order', 12, 19, 'PT. Abadi Banua Cemerlang', NULL, '1'),
(206, '012/MMM/06/2022', '2022-06-29', 'Permohonan Pemakaian lapangan Bola', 12, 19, '3M (Komunitas Muda Mudi Minangkabau)', NULL, '1'),
(207, '01/SPH/KA/VI/2022', '2022-06-29', 'Penawaran Harga', 12, 19, 'Karya Abadi', NULL, '1'),
(208, '051/DAAITV-JKT/PRG/6/2022', '2022-06-30', 'Surat Izin Liputan', 12, 19, 'DAAI TV', NULL, '1'),
(209, '29/PB-MAA/VI/22', '2022-06-30', 'Penawaran Kerjasama Loker PopBox', 12, 19, 'PT. PopBox Asia Services', NULL, '1'),
(210, '178', '2022-07-01', 'Permohonan Surat Permohonan Benar pernah Masuk Islam Di MAA', 13, 19, 'Yeanie Ratnawati', NULL, '1'),
(211, '179', '2022-07-01', 'Izin Cuti Kerja', 12, 18, 'H. Mukhtar Ibnu', NULL, '1'),
(212, '057/YISC/Bid.KAJIAN/VI/2022', '2022-07-01', 'Permohonan Peminjaman Ruangan', 12, 18, 'YISC Al Azhar', NULL, '1'),
(213, '181', '2022-07-04', 'Daftar Uang Transport Guru PIA', 12, 18, 'Pendidikan Islam Al Azhar (PIA)', NULL, '1'),
(214, '01/GNAI/SP/VI/2022', '2022-07-05', 'Permohonan Peminjaman Tempat', 12, 18, 'Gerakan Nasional Anti Islamofobia', NULL, '1'),
(215, '01/VII/E/YPIA-SDIA-1/1443.2022', '2022-07-14', 'Permohonan Peminjaman Panggung', 12, 18, 'SD Islam Al Azhar 1 Keb. Baru', NULL, '1'),
(216, '184', '2022-07-14', 'Pemawaran Kerjasama', 12, 19, 'Astro Introduction', NULL, '1'),
(217, '185', '2022-07-14', 'Permohonan Peminjaman Tempat', 12, 19, 'Edy Soehartono', NULL, '1'),
(218, '1438/VII/B/YPIA-Sek/1443.2022', '2022-07-14', 'Undangan', 13, 18, 'Sekretariat YPI Al Azhar', NULL, '1'),
(219, '187', '2022-07-14', 'Loker PopBox', 12, 19, 'PopBox Indonesia', NULL, '1'),
(220, '001/TA/1R/I/2022', '2022-07-14', 'Penawaran Harga', 12, 19, 'Kharisma Nusantara', NULL, '1'),
(221, '006/VII/YPIA/TKIA-1/1443.2022', '2022-07-14', 'Pemakaian Lapangan Parkir', 12, 18, 'TK Islam Al Azhar 1', NULL, '1'),
(222, '077/VII/YPIA/KBIHU-A/1443.2022', '2022-07-14', 'Izin Penggunaan Ruang Utama dan Selasar Sisi Utara Masjid Agung Al Azhar', 12, 18, 'KBIHU Al Azhar', NULL, '1'),
(223, '0199/PNW-MI/VII/2022', '2022-07-14', 'Pengajuan Harga Penambahan Jasa CSO', 12, 19, 'PT. Mata Intan', NULL, '1'),
(224, '049/SP/WAKAFALAZHAR/VII/1443.2022', '2022-07-20', 'Peminjaman Ruang Utama Masjid Agung Al Azhar', 12, 18, 'Wakaf - BMT', NULL, '1'),
(225, '089/PSP/UAI/VII/2022', '2022-07-20', 'Pemberitahuan KWH Meter dan Perhitungannya bulan Juni 2022', 12, 18, 'Pengelola Sarana Prasarana dan Inventaris Gedung U', NULL, '1'),
(226, '07/A.02/ME/1/2022', '2022-07-22', 'Penelitian Tesis', 12, 19, 'Faruk Rahman (Univ. Trisakti) ', NULL, '1'),
(227, '013/MAA-Unit Kursus/VII/1443.2022', '2022-07-25', 'Undangan Rapat Kursus', 12, 18, 'Kursus Masjid Agung Al Azhar', NULL, '1'),
(228, '859/U/DIR-LAZWAF.BMT/VII/1443.2022', '2022-07-25', 'Permohonan Peminjaman Aula Buya Hamka', 12, 18, 'LAZWAF BMT Al Azhar', NULL, '1'),
(229, '09/VII/E/YPIA-SDIA-1/1443.2022', '2022-07-25', 'Permohonan Pemakaian Lapangan Hijau', 12, 18, 'SD Islam Al Azhar 1 Keb. Baru', NULL, '1'),
(230, '767/R/UAI/VII/2022', '2022-07-27', 'Permohonan Pengadaan Al Qur\'an', 12, 18, 'Universitas Al Azhar Indonesia (UAI)', NULL, '1'),
(231, '048/VII/K3/YPIA-SMAIA1/1443.2022', '2022-07-28', 'Pemakaian Lapangan Hijau dan Basket', 12, 18, 'SMA Islam Al Azhar 1 Keb. Baru', NULL, '1'),
(232, '200', '2022-07-28', 'Permohonan Wakaf Al Qur\'an', 12, 18, 'M. Teguh Kriswanto, BKa', NULL, '1'),
(233, '061/VII/K1/YPIA.SMPIA-1/1443.2022', '2022-07-28', 'Permohonan Pemakaian Aula Buya Hamka', 12, 18, 'SMP Islam Al Azhar 1 Keb. Baru', NULL, '1'),
(234, '042/VIII/YPIA/TKIA-1/1444.2022', '2022-08-04', 'Peminjaman Lapangan Basket', 12, 18, 'TK Islam Al Azhar 1', NULL, '1'),
(235, '11/KBKSJAYA/VIII/2022', '2022-08-04', 'Pernohonan Penggunaan Lapangan Al Azhar', 12, 18, 'Keluarga Besar Kota Solok (KBKS)', NULL, '1'),
(236, '204', '2022-08-04', 'Penerima Transport Guru & Karyawan PIA', 12, 18, 'Pendidikan Islam Al Azhar (PIA)', NULL, '1'),
(237, '938/S.Pm/DIR/LAZWAF.BMT/VIII/1444.2022', '2022-08-05', 'Permohonan Peminjaman Ruangan Meeting', 12, 18, 'LAZWAF BMT Al Azhar', NULL, '1'),
(238, '002/ATH/TKMR/VIII/2022', '2022-08-11', 'Pengajuan Study Banding', 12, 19, 'Masjid At - Thohir', NULL, '1'),
(239, '005/VIII/B/Pan-HUT.RI/1444.2022', '2022-08-12', 'Peminajaman Ministage dan Kursi Futura', 12, 18, 'Panitia HUT Ke-77 RI ', NULL, '1'),
(240, '2003/VIII/B/YPIA-SEK/1444.2022', '2022-08-15', 'IZIN PENGGUNAAN AULA', 12, 18, 'SEKRETARIAT YPI AL AZHAR (BAG. KEPEGAWAIAN)', NULL, '1'),
(241, '124/K/A1-PKS/VIII/2022', '2022-08-16', 'PEMINJAMAN TEMPAT/LAPANGAN', 12, 19, 'DPP PKS DKI JAKARTA', NULL, '2'),
(242, '006/VIII/B/Pan-HUT.RI/1444.2022', '2022-08-19', 'Ucapan Terima Kasih', 12, 18, 'Panitia HUT Ke-77 RI ', NULL, '1'),
(243, '059/VII/YPIA/TKIA-1/1444.2022', '2022-08-22', 'Permohonan Penggunaan Masjid', 12, 18, 'TK Islam Al Azhar 1', NULL, '1'),
(244, '001', '2022-08-22', 'Permohonan Izin Pemasangan Spanduk', 12, 19, 'Lima Events', NULL, '1'),
(245, '30/VIII/Fj-Alpus/1443.2022', '2022-08-23', 'Permohonan Izin Penggunaan Lapangan Hijau', 12, 18, 'Forum Komunikasi Jam\'Iyyah Al Azhar', NULL, '1'),
(246, '115/VIII/K5/YPIA.SMPIA-1/1444.2022', '2022-08-24', 'Permohonan Pemakaian Aula Buya Hamka', 12, 18, 'SMP Islam Al Azhar 1 Keb. Baru', NULL, '1'),
(247, '14/VIII/E/YPIA-SDIA-1/1444.2022', '2022-08-25', 'Permohonan Pemakaian Lapangan Basket & Hijau', 12, 18, 'SD Islam Al Azhar 1 Keb. Baru', NULL, '1'),
(248, '004/A/ASIA-EDU/VIII/2022', '2022-08-30', 'Permohonan Izin Pemakaian Lapangan Hijau', 12, 18, 'ASIA EDU', NULL, '1'),
(249, '175/YPIA-Dirdaksos/B/VIII/1444.2022', '2022-08-31', 'Peminjaman Aula Buya Hamka', 12, 18, 'Direktorat Dakwah & Sosial YPI Al Azhar', NULL, '1'),
(250, 'S-049/PP/ASBD/2022', '2022-08-31', 'Peminjaman Lapangan Hijau', 12, 18, 'Al Azhar Seni Bela Diri (ASBD)', NULL, '1'),
(251, '168/IM-Ext/Fundship/VIII/1443.2022', '2022-09-01', 'Permohonan Gelar Sorban', 12, 18, 'LAZWAF BMT Al Azhar', NULL, '1'),
(252, '016/MAA-UnitKursus/IX/1444.2022', '2022-09-01', 'Permohonan Komputer', 12, 18, 'Kursus Masjid Agung  Al Azhar', NULL, '1'),
(253, '112/YISC/SEKUM/IX/2022', '2022-09-02', 'Kegiatan Dakwah YISC Al Azhar', 12, 18, 'YISC Al Azhar', NULL, '1'),
(254, 'e-1230/RB.02.05', '2022-09-02', 'Pelaksanaan Survei dan Input data SISPARNAS', 12, 19, 'Dinas Pariwisata dan Ekonomi Kreatif', NULL, '1'),
(255, '260/IX/B/YPIA-Dir.Diktirenbangdiklat/1444.2022', '2022-09-02', 'Permohonan Penggunaan Aula Buya Hamka', 12, 18, 'Direktorat Dikti Renbang Diklat YPI Al Azhar', NULL, '1'),
(256, '35.57/LB-TREK/IFEB/IX/22', '2022-09-03', 'IZIN KEGIATAN JALAN SANTAI', 12, 19, 'ILUNI FEB UI', NULL, '1'),
(257, '114/PSP/UAI/VIII/2022', '2022-09-05', 'Pemberitahuan KWH Meter dan Perhitungannya bulan Juli 2022', 12, 18, 'Pengelola Sarana Prasarana dan Inventaris Gedung U', NULL, '1'),
(258, '030/PKKMV/UAI/IX/2022', '2022-09-05', 'Permohonan Peminjaman Lapangan Hijau', 12, 18, 'Universitas Al Azhar Indonesia (UAI)', NULL, '1'),
(259, '031/PKKMB/UAI/IX/2022', '2022-09-05', 'Permohonan Izin Penggunaan Ruang Utama Masjid', 12, 18, 'Universitas Al Azhar Indonesia (UAI)', NULL, '1'),
(260, '465/IX/B/Dikdasmen-YPIA/1444.2022', '2022-09-08', 'Izin Penggunaan Aula Buya Hamka', 12, 18, 'Direktorat Dikdasmen YPI Al Azhar', NULL, '1'),
(261, '229', '2022-09-08', 'Izin Open Display / Open Table', 12, 19, 'PT. Wahana Auto Mobil', NULL, '1'),
(262, '1867/R-03/UAI/IX/2022', '2022-09-09', 'Permohonan Dukungan', 12, 18, 'Universitas Al Azhar Indonesia (UAI)', NULL, '1'),
(263, 'PP.03.04/2/770/2022', '2022-09-12', 'Permohonan Izin Lokasi Praktek Kerja Lapangan', 12, 19, 'Kementerian Kesehatan RI (Politeknik Kesehatan Jak', NULL, '1'),
(264, '2488/IX/B/YPIA-SEK/1444.2022', '2022-09-14', 'UPDATE DATA BPJS KETENAGAKERJAAN', 13, 18, 'YPI AL AZHAR', NULL, '1'),
(265, 'UKM.PMFPI/100-9/4/5', '2022-09-14', 'Izin Kunjungan', 12, 19, 'Universiti Kebangsaan Malaysia', NULL, '1'),
(266, '233/IX/K3/YPIA-SMAIA1/1444.2022', '2022-09-15', 'Pemakaian Aula Buya Hamka', 12, 18, 'SMA Islam Al Azhar 1 Kebayoran Baru', NULL, '1'),
(267, '237/IX/K3/YPIA-SMAIA1/1444.2022', '2022-09-15', 'Pemakaian Lapangan Hijau & Basket', 12, 18, 'SMA Islam Al Azhar 1 Kebayoran Baru', NULL, '1'),
(268, '011/MC-MASK/K/IX/2022', '2022-09-15', 'Permohonan Menjadi Media Partner', 12, 19, 'Muallaf Center Masjid Agung Sunda Kelapa', NULL, '1'),
(269, '0676/FMI-BS/IX/2022', '2022-09-15', 'Pengajuan Kegiatan Branding di Masjid Agung Al Azhar', 12, 19, 'PT. Focus Media Indonesia', NULL, '1'),
(270, '114/IX/A/YPIA-SMAIA-3/1444.2022', '2022-09-15', 'Permohonan Peminjaman Aula Buya Hamka (GR)', 12, 18, 'SMA Islam Al Azhar 3 Kebayoran Baru', '', '1'),
(271, '114/IX/A/YPIA-SMAIA-3/1444.2022', '2022-09-15', 'Permohonan Peminjaman Aula Buya Hamka', 12, 18, 'SMA Islam Al Azhar 3 Kebayoran Baru', NULL, '1'),
(272, 'PP.03.04/2/916/2022', '2022-09-19', 'Permohonan Izin Lokasi Praktek Kerja Lapangan', 12, 19, 'Kementerian Kesehatan RI (Politeknik Kesehatan Jak', NULL, '1'),
(273, '679/B-07/UAI/IX/2022', '2022-09-20', 'Permohonan Peminjaman Area Masjid', 12, 18, 'Universitas Al Azhar Indonesia (UAI)', NULL, '1'),
(274, '423/KOP-SAA/IX/2022', '2022-09-26', 'PENGURANGAN RESTITUSI PARKIR', 12, 18, 'KOPERASI AL AZHAR', NULL, '1'),
(275, '507/IX/B/YPIA-DIR.DIKDASMEN/1444.2022', '2022-09-27', 'SURAT PERMOHONAN PEMINJAMAN', 12, 18, 'DIRAT DIKDASMEN', NULL, '1'),
(276, '568/IX/B/Dikdasmen-YPIA/1444.2022', '2022-09-28', 'Izin Penggunaan Aula Buya Hamka', 12, 19, 'Direktorat Dikdasmen YPI Al Azhar', NULL, '1'),
(277, '507/IX/B/YPIA-Dir.Dikdasmen/1444.2022', '2022-09-30', 'Permohonan Peminjaman', 12, 18, 'Direktorat Dikdasmen YPI Al Azhar', NULL, '1'),
(278, '117/YISC/Bid.KAJIAN/IX/2022', '2022-09-30', 'Permohonan Peminjaman Ruangan', 12, 18, 'YISC Al Azhar', NULL, '1'),
(279, '480/Eks/PMS-Jkt-Wil/X/2022', '2022-10-03', 'Permohonan Pemasangan Media Publikasi', 12, 19, 'PRODIA', NULL, '1'),
(280, '248', '2022-10-06', 'Permohonan Sewa Tempat', 12, 19, 'Magada & co', NULL, '1'),
(281, '23/IX/FJ-Alpus/1444.2022', '2022-10-07', 'Permohonan Izin Peminjaman Ruang Utama Masjid', 12, 18, 'Forum Komunikasi Jam\'iyyah Al Azhar', NULL, '1'),
(282, '726/X/B/YPIA-Dir.Dikdasmen/1444.2022', '2022-10-12', 'Surat Permohonan Peminjaman', 12, 18, 'Direktorat Dikdasmen YPI Al Azhar', NULL, '1'),
(283, '728/X/B/YPIA-Dir.Dikdasmen/1444.2022', '2022-10-12', 'Surat Permohonan', 12, 18, 'Direktorat Dikdasmen YPI Al Azhar', NULL, '1'),
(284, 'SR(033)682/21.JLD.6', '2022-10-13', 'Kunjungan Studi Banding Delegasi Masjid Tuanku Mizan Zainal Abidin Putrajaya', 12, 19, 'Kedutaan Besar Malaysia', NULL, '1'),
(285, '092/IOI.4/YYS.AH/SMK.I/KN/2022-2023', '2022-10-17', 'Permohonan Praktik Kerja', 12, 19, 'SMK Islam Al Hikmah', NULL, '1'),
(286, '138/PSP/UAI/X/2022', '2022-10-17', 'Pemberitahuan KWH Meter dan Perhitungannya Bulan September 2022', 12, 18, 'Pengelola Sarana Prasarana dan Inventaris Gedung U', NULL, '1'),
(287, '9900/UD.02.01', '2022-10-18', 'Konfirmasi Pembayaran Setoran Masa', 13, 19, 'Badan Pendapatan Daerah Unit Pelayanan Pemungutan ', NULL, '1'),
(288, '801/X/B/YPIA-Dir.Dikdasmen/1444.2022', '2022-10-21', 'Surat Permohonan Peminjaman', 12, 18, 'Direktorat Dikdasmen YPI Al Azhar', NULL, '1'),
(289, '36/K3TK/X/2022M.1444H', '2022-10-21', 'Pemberitahuan Pemasangan Videotron dan Permohonan Tenaga Tekhnisi', 12, 18, 'Kelompok Kerja Kepala Taman Kanak-kanak (K3TK)', NULL, '1'),
(290, '086/TG/X/2022', '2022-10-26', 'Penawaran Harga Barang', 12, 19, 'PT. Turkindo Galeria', NULL, '1'),
(291, 'MJAT.043/X/2022', '2022-10-26', 'Undangan Acara Maulid Nabi Muhammad', 12, 19, 'Yayasan Masjid Jami At Taqwa Sriwijaya', NULL, '1'),
(292, '178/X/A/YPIA-SMAIA-3/1444.2022', '2022-10-27', 'Peminjaman Lapangan Hijau & Basket', 12, 18, 'SMA Islam Al Azhar 3 ', NULL, '1'),
(293, '1223/PH.03.00', '2022-10-27', 'Permohonan Ijin Penempatan Alat Kualitas Udara', 12, 19, 'Suku Dinas Lingkungan Hidup Kota Adm. Jakarta Sela', NULL, '1'),
(294, '02/XI/B/Pan-RakerGabungan/1444.2022', '2022-11-03', 'Penggunaan Ruangan', 12, 18, 'Panitia Rapat Kerja Gabungan Tahun 2022', NULL, '1'),
(295, '01/M/10/2022', '2022-11-10', 'Permohonan Bantuan Dana', 12, 19, 'Musholla Rohmatul Abror', NULL, '1'),
(296, '3090/3091/3092/XI/C/YPIA-Sek/1444.2022', '2022-11-10', '3 Surat Permohonan untuk PT. Djakarta Pro Madaniah', 13, 18, 'Bendahara YPI Al Azhar & Kepala Sub. Bagian Keuang', NULL, '1'),
(297, 'No.S.2022.1023/PRESDIR-Community Distribution', '2022-11-11', 'Permohonan Sosialisasi Literasi Keuangan Syariah', 12, 19, 'PT. May Bank Indonesia KC. Juanda', NULL, '1'),
(298, '231/YPIA-Dirdaksos/B/XI/1444.2022', '2022-11-11', 'Undangan Pra Rapat Kerja Dirdaksos', 12, 18, 'Direktorat Dakwah & Sosial YPI Al Azhar', NULL, '1'),
(299, '0533/Survey.02.02/FSRD/XI/2022', '2022-11-12', 'Izin Memotret', 12, 19, 'Fakultas Seni Rupa dan Desain Universitas Trisakti', NULL, '1'),
(300, '268', '2022-11-12', 'Permohonan Menjadi Khatib Jum\'at 2023', 12, 19, 'Dinil Abrar Sulthani, M.Pd.I', NULL, '1'),
(301, '800/-074.22', '2022-11-15', 'Undangan', 12, 19, 'Pusat Pengkajian dan Pengembangan Islam Jakarta', NULL, '1'),
(302, '018/MAA-UnitKursus/XI/1444.2022', '2022-11-15', 'Permohonan Pembelian AC', 12, 18, 'Kursus Masjid Agung Al Azhar', NULL, '1'),
(303, 'B/SD/962/UM.00.00/D.6.2/2022', '2022-11-18', 'Permohonan', 12, 19, 'Kementrian Pariwisata dan Ekonomi Kreatif Republik', NULL, '1'),
(304, '450/XI/K3/YPIA-SMAIA1/1444.2022', '2022-11-22', 'Pemakaian Lapangan Hijau & Basket', 12, 18, 'SMA Islam Al Azhar 1 Kebayoran Baru', NULL, '1'),
(305, '162/PSP/UAI/XI/2022', '2022-11-23', 'Pemberitahuan KWH Meter dan Perhitungannya bulan Oktober 2022', 12, 18, 'Pengelola Sarana Prasarana dan Inventaris Gedung U', NULL, '1'),
(306, '169/IM-Ext/Fundship/XI/1443.2022', '2022-11-23', 'Permohonan Gelar Sorban', 12, 18, 'LAZWAF BMT Al Azhar', NULL, '1'),
(307, '207/XI/E/YPIA-SDIA.1/1444.2022', '2022-11-23', 'Permohonan Peminjaman Kursi & Sarung Kursi', 12, 18, 'SD Islam Al Azhar 1 Keb.Baru', NULL, '1'),
(308, '3224/XI/B/YPIA-Sek/1444.2022', '2022-11-23', 'Perizinan Pemasangan Banner', 12, 18, 'Sekretariat YPI Al Azhar', NULL, '1'),
(309, '277', '2022-11-23', 'Laporan Kehilangan', 12, 18, 'Kasubag Keamanan YPI Al Azhar', NULL, '1'),
(310, '1178/PH.11.05', '2022-11-23', 'Permohonan Penggunaan Lapangan & Parkir Masjid Agung Al Azhar', 12, 19, 'Sekretariat Kota Administrasi Jakarta Selatan', NULL, '1'),
(311, '2991/PH-01-00', '2022-11-25', 'Permohonan Ijin Penempatan Alat Kualitas Udara', 12, 19, 'Suku Dinas Lingkungan Hidup Kota Adm. Jakarta Sela', NULL, '1'),
(312, '280', '2022-11-25', 'Permohonan Wawancara', 12, 19, 'Mahasiswa & Mahasiswi Atma Jaya', NULL, '1'),
(313, '1212/S.Pm/DIR-LAZHAR/XI/1444.2022', '2022-12-01', 'Permohonan  Peminjaman dan Utilisasi Aula Buya Hamka', 12, 18, 'LAZWAF BMT Al Azhar', NULL, '1'),
(314, '-', '2022-12-06', 'Penawaran Biznet Metronet', 12, 19, 'PT. Biznet', NULL, '1'),
(315, '377/XII/K2/YPIA.SMPIA-1/1444.2022', '2022-12-06', 'PEMAKAIAN LAPANGAN', 12, 18, 'SMPIA 1 ', NULL, '1'),
(316, '217/XII/E/YPIA-SDIA.I/1444.2022', '2022-12-06', 'PENGGUNAAN LAPANGAN BASKET', 12, 18, 'SDIA 1', NULL, '1'),
(317, '12/MTR/XIII/2022', '2022-12-08', 'Permohonan Bantuan Biaya MT. Rabu Pagi', 12, 18, 'MT. Rabu Pagi', NULL, '1'),
(318, '453/PI/Marcomm/Eks/SB/XI-2022', '2022-12-08', 'Permohonan Penyediaan Lahan Kantung Parkir', 12, 19, 'Super Ball Kompas Gramedia', NULL, '1'),
(319, '12/YTM-MAA/I/1444/2022', '2022-12-08', 'Pengajuan Anggaran Yatim bulan Desember 2022', 12, 18, 'Seksi santunan Anak Asuh Yatim & Dhuafa', NULL, '1'),
(320, '225/XII/E/YPIA-SDIA.1/1444.2022', '2022-12-09', 'Permohonan Peminjaman Lapangan Hijau', 12, 18, 'SD Islam Al Azhar 1 Keb. Baru', NULL, '1'),
(321, '59/MC-MASK/K/XII/2022', '2022-12-10', 'PERMOHONAN MENJADI MEDIA PARTNER', 12, 19, 'MASJID SUNDA KELAPA', NULL, '1'),
(322, 'B/11465/122022', '2022-12-13', 'Pemberitahuan Tagihan Iuran', 12, 19, 'BPJS Ketenagakerjaan', NULL, '1'),
(323, '3390/XII/B/YPIA-Sek/1444.2022', '2022-12-13', 'Undangan ', 12, 18, 'Sekretariat YPI Al Azhar', NULL, '1'),
(324, '0021/DJPM/SRT/XI/2022', '2022-12-14', 'Usulan Penambahan Tenaga Kerja di Parkiran Motor', 12, 19, 'PT. Djakarta Pro Madaniah', NULL, '1'),
(325, '-', '2022-12-15', 'Pembatalan Pemakaian Aula Buya Hamka', 12, 19, 'Rama Arfian', '', '1'),
(326, '173/PSP/UAI/XII/2022', '2022-12-12', 'PEMBERITAHUAN KWH METER BLN DES 2022', 12, 18, 'PSP UAI ', NULL, '1'),
(327, '012/PTSV/2022', '2022-12-12', 'PERMOHONAN IZIN SHOOTING', 12, 18, 'STARVISION', NULL, '1'),
(328, '167/YISC/XII/2022', '2022-12-14', 'PERMOHONAN BANTUAN DANA KEGIATAN', 12, 18, 'YISC AL AZHAR', NULL, '1'),
(329, '256/XII/A/YPIA-SMAIA-3/1444.2022', '2022-12-21', 'PERM. PEMINJAMAN AULA', 12, 18, 'SMAIA 3', NULL, '1'),
(330, '254/XII/A/YPIA-SMAIA-3/1444.2022', '2022-12-21', 'PERM. PEMINJAMAN AULA', 12, 18, 'SMAIA 3', NULL, '1'),
(331, '255/XII/A/YPIA-SMAIA-3/1444.2022', '2022-12-21', 'PERM. PEMINJAMAN AULA', 12, 18, 'SMAIA 3', NULL, '1'),
(332, '300/R-01/UAI/XII/2022', '2022-12-29', 'Permohonan Izin Penggunaan Ruang Utama Masjid', 12, 18, 'Universitas Al Azhar Indonesia (UAI)', NULL, '1'),
(333, '096/ADM/GPFI/XII/2022', '2022-12-26', 'PERMOHONAN IZIN KEGIATAN', 12, 19, 'GLOBAL PEACE FOUNDATION', NULL, '1'),
(334, '06.016/Assalam/I/2023', '2023-01-11', 'PROPOSAL PROFIL BPRS AS SALAM', 12, 19, 'BPRS AS SALAM', NULL, '1'),
(335, '255/I/E/YPI.SDIA1/1444.2023', '2023-01-11', 'PERMOHONAN ', 12, 18, 'SDIA 1', NULL, '1'),
(336, '2003/PPG/AQC/I/2023', '2023-01-11', 'PERMOHONAN PEMINJAMAN GEDUNG', 12, 18, 'MUDIR AR-RAHMAN QUR\'ANIC COLLEGE', NULL, '1'),
(337, '214/I/YPIA/TKIA1/1444/2023', '2023-01-16', 'PEMINJAMAN AULA BUYA HAMKA', 12, 18, 'TKIA 1', NULL, '1'),
(338, '096/ADM/GPFI/XII/2022', '2023-01-20', 'Permohonan Izin Kegiatan', 12, 19, 'Global Peace Foundation Indonesia', NULL, '1'),
(339, '009/PSP/UAI/I/2023', '2023-01-20', 'Pemberitahuan KWH Meter dan Perhitungannya bulan Desember 2022', 12, 18, 'Pengelola Sarana Prasarana dan Inventaris Gedung U', NULL, '1'),
(340, '192/YISC/I/2023', '2023-01-20', 'Kegiatan Latihan Panahan Tambahan YISC Archery', 12, 18, 'YISC Al Azhar', NULL, '1'),
(341, '03/01/FEST-EDU/23', '2023-01-24', 'Permohonan Penggunaan Tempat', 12, 19, 'Festival Edu Fitrah', NULL, '1'),
(342, '001/AMI/SK/I/1444.2023', '2023-01-27', 'PERMOHOAN DANA', 12, 18, 'LEMBAGA MUHTADIN AL AZHAR', NULL, '1'),
(343, 'E0038/LH.02.00', '2023-01-27', 'PERMOHONAN IZIN ALAT UDARA', 12, 19, 'DINAS LINGKUNGAN HIDUP PEMPROV DKI JAKARTA', NULL, '1'),
(344, '194/YISC/Bid.KAJIAN/XI/2023', '2023-01-29', 'Permohonan Peminjaman Ruangan', 12, 18, 'YISC Al Azhar', NULL, '1'),
(345, '018/I/YPIA/KBIHU-A/1444.2023', '2023-01-30', 'Izin Penggunaan Lapangan Hijau KBIHU Al Azhar', 12, 18, 'Kelompok Bimbingan Ibadah Haji dan Umroh YPI Al Az', NULL, '1'),
(346, '244/I/YPIA/TKIA-1/1444.2023', '2023-01-30', 'Pemakaian Lapangan Basket', 12, 18, 'TK Islam Al Azhar 1 Keb. Baru', NULL, '1'),
(347, '613/II/K4/YPIA-SMAIA1/1444.2023', '2023-02-01', 'Peminjaman Termos Air', 12, 18, 'SMA Islam Al Azhar 1 Keb. Baru', NULL, '1'),
(348, '0123-01/MOST/HUDHUD/001', '2023-02-03', 'Permohonan Kerjasama', 12, 19, 'HudHud PT. Jagad Kreatif Indonesia', NULL, '1'),
(349, '015/SK-RB-DCMB/I/2023', '2023-02-03', 'Informasi Pembaharuan Syarat dan Ketentuan Umum (SKU) Kerjasama Merchant Permata EDC', 12, 19, 'Permata Bank', NULL, '1'),
(350, '203/YISC/SEKUM/II/2023', '2023-02-03', 'Kegiatan Dakwah YISC Al Azhar', 12, 18, 'YISC Al Azhar', NULL, '1'),
(351, '526/II/K5/YPIA.SMPIA-1/1444.2023', '2023-02-06', 'Permohonan Pemakaian Aula Buya Hamka', 12, 18, 'SMP Islam Al Azhar 1 Keb. Baru', NULL, '1'),
(352, '001/AEB/01/23', '2023-02-09', 'Perm. Peminjaman Aula Buya Hamka', 15, 19, 'Gema Shalahudin Berilmu', NULL, '1'),
(353, '320', '2023-02-07', 'Permohonan Pemakaian Tempat', 12, 19, 'Dewan Kerja Pramuka Penegak & Pandega Kwartir Caba', NULL, '1'),
(354, '011/AA/IS/GWO/I/2023', '2023-02-09', 'Pengajuan Rekanan di Aula Buya Hamka', 12, 19, 'Indahsari Catering by GWO', NULL, '1'),
(355, '138/SPH/HI/X/2022', '2023-02-10', 'Perkenalan dan Penawaran Air Minum', 12, 19, 'PT. Cirill Indonesia', NULL, '1'),
(356, '036/R-02/UAI/II/2023', '2023-02-13', 'USULAN TATA KELOLA PARKIR UAI', 12, 18, 'UAI ', NULL, '1'),
(357, '140/FUND-LAZ/COMM/II/1444.2023', '2023-02-13', 'IZIN KEGIATAN TABLIGH AKBAR', 12, 18, 'LAZNAS AL AZHAR', NULL, '1'),
(358, '024/II/YPIA/KBIHU-A/1444.2023', '2023-02-14', 'Undangan Pembukaan Manasik Haji', 12, 18, 'Kelompok Bimbingan Ibadah Haji dan Umroh (KBIHU) ', NULL, '1'),
(359, '271/II/YPIA/TKIA-1/1444.2023', '2023-02-15', 'Pemakaian Lingkungan Masjid', 12, 18, 'KB/TK Islam Al Azhar 1 Keb. Baru', NULL, '1'),
(360, '01', '2023-02-15', 'Permohonan Izin Tempat', 12, 18, 'Alumni Sekolah Islam Al Azhar (ASIA)', NULL, '1'),
(361, '-', '2023-02-17', 'Proposal Kegiatan Ramadhan', 12, 19, 'CNN Indonesia', '', '1'),
(362, 'Istimewa/B/OIC-YI/II/23', '2023-02-17', 'Permohonan Peminjaman Tempat', 12, 19, 'Pemuda Organisasi Kerjasama Islam - Indonesia', NULL, '1'),
(363, '043/II/YPIA/KBIHU-A/1444.2023', '2023-02-17', 'Peminjaman Peralatan Zoom Meeting untuk Manasik Haji', 12, 18, 'Kelompok Bimbingan Ibadah Haji dan Umroh YPI Al Az', NULL, '1'),
(364, '-', '2023-02-17', 'Lamaran Menjadi Muazin', 12, 19, 'Bpk. Anton', '', '1'),
(365, '044/UB/PKS/DPS/II/2023', '2023-02-22', 'KERJASAMA LOKASI TABLIGH AKBAR', 12, 19, 'MS GLOW', NULL, '1'),
(366, '020/II/B/YPIA-DIR.KEU/1444.2023', '2023-02-24', 'PERMOHONAN PEMBUATAN SURAT', 12, 18, 'DIREKTORAT KEUANGAN YPI AL AZHAR', NULL, '1'),
(367, 'e-0038/LH.02.00', '2023-12-24', 'PERMOHONAN ALAT PEMANTAU KUALITAS UDARA', 12, 19, 'SUDIN LH KOTA JAKARTA SELATAN', NULL, '1'),
(368, '-', '2022-08-01', 'KING FAISAL PRIZE', 12, 19, 'KING FAISAL', NULL, '1'),
(369, '-', '2023-02-09', 'SERTIFIKAT UCAPAN TERIMA KASIH', 12, 19, 'PALANG MERAH INDONESIA', NULL, '1'),
(370, '247/DPP.FBN/P.II/2023', '2023-02-12', 'CERAMAH MOTIVASI', 12, 19, 'FORUM KOMUNIKASI & KONSULTASI NASIONAL', NULL, '1'),
(371, '025/PSP/UAI/II/2023', '2023-02-14', 'PEMBERITAHUAN KWH METER BULAN JANUARI 2023', 12, 18, 'PENGELOLA SARPRAS UAI', NULL, '1'),
(372, '-', '2023-02-20', 'PENAWARAN HARGA TAKJIL', 12, 19, 'CV. PUSPA KARTIKA DEWI', NULL, '1'),
(373, '06/GEW/SPPP/2/2023', '2023-02-22', 'PERMOHONAN PEMASANGAN POSTER', 12, 19, 'YAYASAN GELORA ENERGI WAKAF', NULL, '1'),
(374, '-', '2023-02-21', 'PEMINJAMAN LOKASI', 12, 19, 'GERAKAN NASIONAL ANTI ISLAMOPHOBIA', NULL, '1'),
(375, '343', '2023-03-02', 'Penawaran Takjil Ramadhan 1444 H', 12, 19, 'Bpk. Sukarso', NULL, '1'),
(376, 'Ramadhan.01.03.1444H', '2023-03-06', 'Bantuan Dana Operasional Ramadhan', 12, 19, 'DKM Mushala Al Azhar', NULL, '1'),
(377, '005/EAI/MS/LET/III/23', '2023-03-09', 'Permohonan Penggunaan Tempat Parkir', 12, 19, 'ALVA (PT. Electra Auto Indonesia)', NULL, '1'),
(378, '152/III/B/YPIA-DIRKEU/1444.2023', '2023-03-10', 'Rapat Sosialisasi Program Sistem Keuangan', 12, 18, 'Pengurus YPI Al Azhar (Bendahara) Direktorat Keuan', NULL, '1'),
(379, '-', '2023-03-11', 'PERMOHONAN SHOOTING', 12, 19, 'THINK THANK PRODUCTION', NULL, '1'),
(380, 'GI/OC/III/23030008-B', '2023-03-11', 'PENAWARAN HARGA CETAK', 12, 19, 'GEMA INSANI', NULL, '1'),
(381, '-', '0023-11-03', 'pendakian gunung ciremai', 13, 19, 'Panitia Milad Ke 17', NULL, '1'),
(382, '104/OL/MC/III/2023', '2023-03-12', 'Permohonan Perizinan Penggunaan Tempat', 12, 19, 'Mitra Comm Activation', NULL, '1'),
(383, '-', '2023-03-13', 'PERMOHONAN PENGGUNAAN MASJID', 12, 19, 'PEMPROV JAYAPURA', NULL, '1'),
(384, '307/III/E/YPIA-SDIA.1/144.2023', '2023-12-03', 'PERMOHONAN PEMINJAMAN PANGGUNG', 12, 18, 'SDIA.1', '', '1'),
(385, '-', '2023-03-14', 'Penawaran Jasa Cuci Karpet', 12, 19, 'Bestari Jaya Cleaning', NULL, '1'),
(386, '-', '2023-03-14', 'Permohonan Bantuan Santunan Yatim', 12, 19, 'Komunias Pecinta Anak Shaleh', NULL, '1'),
(388, '-', '2023-03-15', 'Lamaran Pekerjaan (Muadzin)', 12, 19, 'Bpk. Undang Nur', NULL, '1'),
(389, '030/SPh-Kpl/B.01/RTC-YAQLB/III/2023', '2023-03-15', 'Permohonan Izin Tempat', 12, 19, 'Rumah Tahfizh Center', NULL, '1'),
(390, '-', '2023-03-15', 'PERMOHONAN PENGGUNAAN TEMPAT', 12, 19, 'UNIVERSITAS MH. THAMRIN', NULL, '1'),
(391, 'AIO-BCE/PS/01/03-2023', '2023-03-16', 'PENAWARAN KEGIATAN', 12, 19, 'PT. AMERTA INDAH OTSUKA', NULL, '1'),
(392, '-', '2023-03-20', 'Permohonan Kegiatan Ramadhan', 12, 19, 'PT PASIDHA SOLUSI WIRANIAGA', '', '1'),
(393, '044/UB/PKS/DPS/II/2023', '2023-03-16', 'PERIZINAN OPEN BOOTH', 12, 19, 'RECKITT (DETTOL)', NULL, '1'),
(394, '-', '2023-03-23', 'PERIZINAN PEMOTRETAN IKLAN', 12, 19, 'SALVO (PT. GUDANG GARAM)', NULL, '1'),
(395, '-', '2023-03-26', 'IZIN DOKUMENTASI & SAMPLING PRODUK', 12, 19, 'SAKHA COFFEE', NULL, '1'),
(396, '227/YISC/VIII/2022', '2023-03-24', 'PERMOHONAN BANTUAN PENDANAAN', 12, 18, 'YISC AL AZHAR', NULL, '1'),
(397, '22/YISC/SEKUM/III/2023', '2023-03-24', 'LATIHAN ARCHERY CLUB', 12, 18, 'YISC AL AZHAR', NULL, '1'),
(398, '003/FORSIPA/III/2023', '2023-03-27', 'PENGGUNAAN AULA &  RUANG MASJID', 12, 18, 'FORSIPA', NULL, '1'),
(399, '021/MAA-KURSUS/III/1444.2023', '2023-03-28', 'PENGAJUAN HADIAH IDUL FITRI', 12, 18, 'KURSUS AL AZHAR', NULL, '1'),
(400, '367', '2023-03-28', 'SAMPLING PRODUK NESTLE BEARBRAND', 12, 19, 'IRIS ', NULL, '1'),
(401, '033/PSP/UAI/III/2023', '2023-03-16', 'KWH METER BULAN FEB 2023', 12, 18, 'PENGELOLA SARPRAS', NULL, '1'),
(402, '255/B-07/UAI/III/2023', '2023-03-28', 'IZIN KEGIATAN', 12, 18, 'UAI', NULL, '1'),
(403, '259/B-07/UAI/III/2023', '2023-03-30', 'PERMOHONAN PENYEDIAAN TAKJIL', 12, 18, 'UAI', NULL, '1'),
(404, '014/B/F-08.2/UAI/IV/2023', '2023-04-01', 'PERMOHONAN IZIN ', 12, 18, 'FAKULTAS FISIP UAI', NULL, '1'),
(405, '0148/PNW-MI/IV/23', '2023-04-05', 'PENAWARAN JASA CLEANING SERVICE', 12, 18, 'PT. MATA INTAN', NULL, '1'),
(406, '231/LAZ-AA/FUND/IV/1444.2023', '2023-04-10', 'PENGGUNAAN RUANG UTAMA', 12, 18, 'LAZNAS AL AZHAR', NULL, '1'),
(407, 'SPN/2023/APRIL-06', '2023-04-10', 'PERMOHONAN KUNJUNGAN ', 12, 19, 'JAKARTA GOOD GUIDE', NULL, '1'),
(408, '071/IV/B/YPIA-DIR.DDPU/1444.2023', '2023-04-10', 'PERMOHONAN PENGGUNAAN AULA', 12, 18, 'DIRAT DIKTI DAN USAHA', NULL, '1'),
(409, '336/IV/E/YPIA-SDIA.1/1444.2023', '2023-04-13', 'PEMINJAMAN AULA', 12, 18, 'SDIA 1', NULL, '1'),
(410, '425/U/DIR/LAZHAR/IV/1444.2023', '2023-04-19', 'PENGGUNAAN AREA MASJID', 12, 18, 'LAZ AL AZHAR', NULL, '1'),
(411, '009/NET/OUT/DVTM/V/2023', '2023-05-08', 'IZIN SHOOTING', 12, 19, 'NET MEDIATAMA', NULL, '1'),
(412, '032/AMW/V/1444/2023', '2023-05-08', 'PEMAKAIAN LISTRIK', 12, 18, 'PT. ARFINA MARGI WISATA', NULL, '1'),
(413, '314/B-07/UAI/V/2023', '2023-05-08', 'IZIN KEGIATAN', 12, 18, 'UAI', NULL, '1'),
(414, '381', '2023-05-09', 'UNDANGANAN PENGURUS TAKMIR', 12, 19, 'DEWAN DAKWAH ISLAMIYAH INDONESIA DDII', NULL, '1'),
(415, '055/B-11/UAI/IV/2023', '2023-04-11', 'TAGIHAN LISTRIK BULAN MARET 2023', 12, 18, 'UAI', NULL, '1'),
(416, '20050375', '2023-05-11', 'PENAWARAN JASA HARGA CETAK', 12, 19, 'GRAMEDIA PRINTING GROUP', NULL, '1'),
(417, '-', '2023-05-12', 'PENAWARAN PENGADAAN HEWAN QURBAN', 12, 19, 'WAROENG QURBAN', NULL, '1'),
(418, 'YPI/JAM-TKIA1/2023/05/16', '2023-12-16', 'PEMINJAMAN AULA BUYA HAMKA', 12, 18, 'FORKOM JAMIYYAH PUSAT', NULL, '1'),
(419, '330/B-07/UAI/V/2023', '2023-05-17', 'PEMINJAMAN RUANG UTAMA', 12, 18, 'UAI / KARISMA UAI', NULL, '1'),
(420, '283/YISC/V/2023', '2023-05-07', 'PERMOHONAN DUKUNGAN', 12, 18, 'YISC AL AZHAR', NULL, '1'),
(421, '17/HB/IV/2023', '2023-05-22', 'PERMOHONAN NASI KOTAK', 12, 19, 'GEMPITA 2045', NULL, '1'),
(422, '088/V/B/YPIA-DIR.DDPU/1444.2023', '2023-05-22', 'PERMOHONAN BANTUAN PERSONIL', 12, 18, 'DIREKTORAT DDPU', NULL, '1'),
(423, '-', '2023-05-23', 'PERBAIKAN KAMAR IMAM MUADZIN', 12, 19, 'H. SUPRAMU SANTOSA', NULL, '1'),
(424, 'YPI/JAMM-TKIA1/2023/05/45', '2023-05-24', 'PERMINJAMAN ABH', 12, 18, 'FORKOM JAMIYYAH PUSAT', NULL, '1'),
(425, '309/YISC/V/2023', '2023-05-22', 'PERMOHONAN IZIN ', 12, 18, 'YISC AL AZHAR', NULL, '1'),
(426, '266/PEND/V/TKIA-9/1444-2023', '2023-05-24', 'PEMESANAN AL QURAN', 12, 18, 'TKIA 9 KEMBANGAN', NULL, '1'),
(428, '079/B-11/UAI/V/2023', '2023-05-25', 'TAGIHAN LISTRIK BULAN APRIL 2023', 12, 18, 'SARPRAS UAI', NULL, '1'),
(429, '17/HB/IV/2023', '2023-05-25', 'PERMOHONAN BANTUAN NASI KOTAK ACARA VETERAN HALBIL', 12, 19, 'VETERAN PEJUANG 45', NULL, '1'),
(430, '083/V/B/YPIA-DIR-DDPU/1444.2023', '2023-05-26', 'PENGGUNAAN AULA BUYA HAMKA', 12, 18, 'DIREKTORAT DIKTI, DDPU AL AZHAR', '', '1'),
(431, '321/YISC/SEKUM/V/2023', '2023-05-26', 'PERMOHONAN PERIZINAN PUBLIKASI KEGIATAN', 12, 18, 'YISC AL AZHAR', NULL, '1'),
(432, '322/YISC/SEKUM/V/2023', '2023-05-26', 'KEGIATAN MILAD YISC AL AZHAR', 12, 18, 'YISC AL AZHAR', NULL, '1'),
(433, 'YPI/JAM-TKIA1/2023/05/47', '2023-05-26', 'PERMOHONAN PEMINJAMAN FASILITAS & PERIZINAN LOADING BARANG DI AULA BUYA HAMKA', 12, 18, 'FORKOM JAM\'IYYAH AL AZHAR PUSAT', NULL, '1');
INSERT INTO `tbl_transaksisurat` (`id_transaksisurat`, `no_transaksisurat`, `tgl_masuksurat`, `perihal`, `id_kategori`, `id_asalsurat`, `suratdari`, `disposisi`, `status`) VALUES
(434, 'e-0038/LH.02.00', '2023-05-26', 'PERMOHONAN IZIN PENEMPATAN ALAT PEMANTAU KUALITAS UDARA', 12, 19, 'SUKU DINAS LINGKUNGAN HIDUP KOTA ADMINISTRASI JAKA', NULL, '1'),
(435, '092/SS/MKT-AIA/V/2023', '2023-05-29', 'PENAWARAN ASURANSI  PARKIR(PARKING LIABILITY INSURANCE)PERPANJANGAN POLIS ASPAN NO 0509012200110', 12, 19, 'PT. ASURANSI INTRA ASIA', NULL, '1'),
(436, '32/ADD/PARKING/DJPM/III/23', '2023-05-31', 'ADDENDUM PERJANJIAN KERJASAMA PENGELOLAAN PERPARKIRAN ANATAR YPIA DAN PT.DPM', 12, 19, 'PT.DJAKARTA  PRO MADANIAH', NULL, '1'),
(437, '019/LMP/DKI/PANPEL/V/2023', '2023-06-05', 'PERMOHONANBANTUAN HEWAN QURABN/DANA', 12, 19, 'BADAN PENGURUS MARKAS BESAR  LASKAR MERAH PUTIH', NULL, '1'),
(438, '371/V/YPIA/TKIA-1/1444.2023', '2023-06-06', 'PEMAKAIAN LAPANGAN BASKET', 12, 18, 'KEPALA SEKOLAH KB/TK ISLAM AL AZHAR 1', NULL, '1'),
(439, '055/C-05/UAI/VI/2023', '2023-06-07', 'PERMOHONAN IZIN MELAKSANAKAN KEGIATAN', 12, 18, 'UNIVERSITAS AL AZHAR INDONESIA', NULL, '1'),
(440, '127/VI/YPIA/KBIHU-A/1444.2023', '2023-06-08', 'IZIN PENGGUNAAN RUANG UTAMA MASJID AGUNG AL AZHAR', 12, 18, 'KELOMPOK BIMBINGAN IBADAH HAJI DAN UMRAH', NULL, '1'),
(441, '128/VI/YPIA/KBIHU-A/1444.2023', '2023-06-08', 'PEMINJAMAN RUANG KELAS KURSUS AL AZHAR', 12, 18, 'KELOMPOK BIMBINGAN IBADAH HAJI DAN UMRAH', NULL, '1'),
(442, 'PTIQ/FD/686/A.1/V/2023', '2023-06-09', 'PERMOHONAN PENELITIAN', 12, 19, 'INSTITUT PTIQ JAKARTA FAKULTAS DAKWAH', NULL, '1'),
(443, '030/YAP/KHQ/V/2023', '2023-06-09', 'PERMOHONAN HEWAN QURBAN', 12, 19, 'YAYASAN AL MUANAH PASKAM', NULL, '1'),
(444, '02/FKPPI/VI/2023', '2023-06-10', 'PERMOHONAN HEWAN QURBAN', 12, 19, 'PENGURUS CABANG 0905/JT', NULL, '1'),
(445, '14/008/06/VI/2023', '2023-06-10', 'PERMOHONAN DAGING QURBAN', 12, 19, 'PENGURUS RUKUN TETANGGA 008/06', NULL, '1'),
(446, '387/VYPIA/TKIA-A/1443.2023', '2023-06-14', 'PEMINJAMAN LEKAR', 12, 18, 'KEPALA TAKMIR MASJID AGUNG AL AZHAR', NULL, '1'),
(447, '1346/VI/B/YPIA-SEK/1444.2023', '2023-06-14', 'UNDANGAN', 12, 18, 'KEPALA SEKRETARIAT  , ub. KEPALA BAGIAN KEPEGAWAIA', NULL, '1'),
(448, '109/YPIA-DIRDAKSOS/B/', '2023-06-14', 'REKOMENDASI DAN PARTISIPASI', 12, 18, 'KEPALA DIREKTORAT DAKWAH DAN SOSIAL YPIA ', NULL, '1'),
(449, '01/VI//MT RABU PAGI AA/2023', '2023-06-19', 'PERMOHONAN PENYESUAIAN TRANSP', 12, 18, 'MAJELIS TAKLIM RABU PAGI', NULL, '1'),
(450, 'khusus', '2023-06-22', 'PERMOHONAN CUTI', 12, 18, 'USTADZ MUKHTAR IBNU', NULL, '1'),
(451, '189/R-02/UAI/VI/2023', '2023-06-24', 'PERMOHONAN BEBAS BIAYA DAN AREA PARKIR', 12, 18, 'UNIVERSITAS AL AZHAR INDONESIA', NULL, '1'),
(452, '189/R-02/UAI/VI/2023', '2023-06-24', 'PERMOHONAN BEBAS BIAYA DAN AREA PARKIR', 12, 18, 'UNIVERSITAS AL AZHAR INDONESIA', NULL, '1'),
(453, '0627/UDD/VI/2023', '2023-06-24', 'UNDANGAN PESERTA KEGIATAN HARI DONOR DARAH SEDUNIA TAHUN 2023', 12, 19, 'PALANG MERAH INDONESIA', NULL, '1'),
(454, 'e-0037/LH.02.00', '2023-06-26', 'PERMOHONAN KHUSUS PEMASANGAN LISTRIK', 12, 19, 'SUKU DINAS LINGKUNGAN HIDUP KOTA ADMINISTRASI JAKA', NULL, '1'),
(455, '474/VI/A/YPIA-SMAIA-3/1444/2023', '2023-06-26', 'PERMOHONAN PINJAM AULA BUYA HAMKA', 12, 18, 'SEKOLAH MENENGAH ATAS ISLAM AL AZHAR 3', NULL, '1'),
(456, 'KCS23070302#0', '2023-07-03', 'PENAWARAN PENJUALAN', 12, 19, 'ORIENT', NULL, '1'),
(457, 'KHUSUS', '2023-07-03', 'PENAWARAN JASA CUCI KARPET', 12, 19, 'BESTARI JAYA CLEANING', NULL, '1'),
(458, '009/VII/K2/YPIA.SMPIA-1/1444.2023', '2023-07-04', 'PERMOHONAN PEMAKAIAN LAPANGAN BASKET', 12, 18, 'SEKOLAH MENENGAH PERTAMA ISLAM AL AZHAR 1', NULL, '1'),
(459, '473/VI/A/YPIA-SMAIA-3/1444.2023', '2023-07-05', 'PERMOHONAN PINJAM AULA BUYA HAMKA', 12, 18, 'SEKOLAH MENENGAH ATAS ISLAM AL AZHAR 3', NULL, '1'),
(460, '466/B/-07/UAI/VII/2023', '2023-07-06', 'PERMOHONAN', 12, 18, 'UNIVERSITAS AL AZHAR INDONESIA', NULL, '1'),
(461, '4/VII/E/YPIA-SDIA-1/1444.2023', '2023-07-07', 'PERMOHONAN', 12, 18, 'SEKOLAH DASAR ISLAM AL AZHAR 1', NULL, '1'),
(462, '128/YPIA-DIRDAKSOS/B/VII/VIII/1444.2023', '2023-07-07', 'LAPORAN KEGIATAN', 12, 18, 'KEPALA DIREKTORAT DAKWAH DAN SOSIAL YPIA ', NULL, '1'),
(463, '006/PA-DN/AYLI/VII/2023', '2023-07-07', 'PERMOHONAN BANTUAN DANA', 12, 18, 'AL AZHAR YOUTH LEADER INSTITUTE( AYLI)', NULL, '1'),
(464, '1424/VI/B/YPIA-SEK/1444.2023', '2023-07-07', 'ABSENSI PEGAWAI', 12, 18, 'KEPALA SEKRETARIAT YPI AL AZHAR', NULL, '1'),
(465, 'KHUSUS', '2023-07-07', 'IZIN CUTI', 12, 18, 'DONARSI YOSIANTO', NULL, '1'),
(466, '685/S.Pm/DIR-LAZWAF/VII/1444.2023', '2023-07-11', 'PERMOHONAN PINJAM AULA BUYA HAMKA', 12, 18, 'KEPALA LAZWAF AL AZHAR', NULL, '1'),
(467, '015/VII/YPIA/TKIA-1/1444.2023', '2023-07-11', 'PEMAKAIAN LAPANGAN', 12, 18, 'KB/TK ISLAM AL AZHAR 1', NULL, '1'),
(468, '016/VII/YPIA/TKIA-1/1444.2023', '2023-07-11', 'PEMINJAMAN PANGGUNG', 12, 18, 'KB/TK ISLAM AL AZHAR 1', NULL, '1'),
(469, '024/VII/YPIA/TKIA-1/1444.2023', '2023-07-11', 'PERMOHONAN PEMINJAMAN KURSI', 12, 18, 'KB/TK ISLAM AL AZHAR 1', NULL, '1'),
(470, '014/VII/K2/YPIA.SMPIA-1/1444.2023', '2023-07-11', 'PERMOHONAN PEMAKAIAN AULA BUYA HAMKA', 12, 18, 'SEKOLAH MENENGAH PERTAMA ISLAM AL AZHAR 1', NULL, '1'),
(471, '1556/VII/B/YPIA-SEK/1444.2023', '2023-07-13', 'IZIN PENGGUNAAN AULA', 12, 18, 'KEPALA BAGIAN KEPEGAWAIAN', NULL, '1'),
(472, '604/R/UAI/VII/2023', '2023-07-13', 'IZIN PENGGUNAAN RUANG UTAMA MASJID AGUNG AL AZHAR', 12, 18, 'UNIVERSITAS AL AZHAR INDONESIA', NULL, '1'),
(473, '369/YISC/VII/2023', '2023-07-13', 'PERMOHONAN DUKUNGAN', 12, 18, 'YISC AL AZHAR', NULL, '1'),
(474, '002/DJPM-SRT/VI/23', '2023-07-14', 'PEMBERITAHUAN JAM OPERASIONAL PERPARKIRAN', 12, 18, 'DJAKPRO', NULL, '1'),
(475, '003/DJPM-SRT/VI/23', '2023-07-14', 'PEMBERITAHUAN JAM OPERASIONAL PERPARKIRAN', 12, 18, 'DJAKPRO', NULL, '1'),
(476, '005/DJPM-SRT/VII/2023', '2023-07-14', 'SURAT PENGINGAT KE 1 PERUBAHAN PENGURUSAN IZIN PARKIR AL AZHAR', 12, 18, 'DJAKPRO', NULL, '1'),
(477, '11/VII/E/YPIA-SDIA-1/1444.2023', '2023-07-14', 'PERMOHONAN', 12, 18, 'SEKOLAH DASAR ISLAM AL AZHAR 1', NULL, '1'),
(478, '023/C-10/UAI/VI/2023', '2023-07-17', 'PEMBERITAHUAN TAGIHAN LISTRIK BULAN MEI 2023', 12, 18, 'UNIVERSITAS AL AZHAR INDONESIA', NULL, '1'),
(479, '052/C-10/UAI/VII/2023', '2023-07-17', 'PEMBERITAHUAN TAGIHAN LISTRIK BULAN JUNI 2023', 12, 18, 'UNIVERSITAS AL AZHAR INDONESIA', NULL, '1'),
(480, '168/VII/YPIA/KBIH-A/1444.2023', '2023-07-20', 'IZIN PENGGUNAAN RUANG UTAMA MASJID AGUNG AL AZHAR', 12, 18, 'KELOMPOK BIMBINGAN IBADAH HAJI DAN UMRAH', NULL, '1'),
(481, '58/VII/IB/YPIA-SMAIA-3/1444.2023', '2023-07-20', 'PERMOHONAN PINJAM AULA BUYA HAMKA', 12, 18, 'SEKOLAH MENENGAH ATAS ISLAM AL AZHAR 3', NULL, '1'),
(482, '26/VII/E/YPIA-SDIA-1/1445.2023', '2023-07-20', 'PERMOHONAN', 12, 18, 'SEKOLAH DASAR ISLAM AL AZHAR 1', NULL, '1'),
(483, '170/IM-EXT/FUNDSHIP/XI/1444.2023', '2023-07-20', 'PERMOHONAN GELAR SORBAN', 12, 18, 'LEMBAGA AMIL ZAKAT AL AZHAR', NULL, '1'),
(484, '160/FAI.UDN/J/VII/2023', '2023-07-24', 'PERMOHONAN IZIN OBSERVASI', 12, 19, 'UNIVERSITAS DARUNNAJAH', NULL, '1'),
(485, '006/DJPM-SRT/VII/23', '2023-07-25', 'PEMBERITAHUAN TINDAKAN LANJUTAN PEGAWAI FRAUD', 12, 19, 'DJAKPRO', NULL, '1'),
(486, '059/VII/K3/YPIA-SMAIA1/1445.2023', '2023-07-27', 'PEMAKAIAN LAPANGAN HIJAU', 12, 18, 'SEKOLAH MENENGAH PERTAMA ISLAM AL AZHAR 1', NULL, '1'),
(487, '379/YISC/SEKUM/VII/2023', '2023-07-27', 'KEGIATAN MAPERABA JULI 2023 YISC AL AZHAR', 12, 18, 'YISC AL AZHAR', NULL, '1'),
(488, '068/VII/K3/YPIA-SMAIA1/1445.2023', '2023-07-27', 'PEMAKAIAN LAPANGAN HIJAU', 12, 18, 'SEKOLAH MENENGAH PERTAMA ISLAM AL AZHAR 1', NULL, '1'),
(489, '37/VII/E/YPIA-SDIA-1/1445.2023', '2023-07-27', 'PERMOHONAN', 12, 18, 'SEKOLAH DASAR ISLAM AL AZHAR 1', NULL, '1'),
(490, 'e-0038/LH.02.00', '2023-07-28', 'PERMOHONAN IZIN PENEMPATAN ALAT PEMANTAU KUALITAS UDARA', 12, 19, 'SUKU DINAS LINGKUNGAN HIDUP KOTA ADMINISTRASI JAKA', NULL, '1'),
(491, '074/VIII/K2/YPIA.SMPIA-1/1445.2023', '2023-08-02', 'PERMOHONAN PEMAKAIAN LAPANGAN BASKET', 12, 18, 'SEKOLAH MENENGAH PERTAMA ISLAM AL AZHAR 1', NULL, '1'),
(492, '099/VIII/K3/YPIA-SMAIA1/1445.2023', '2023-08-02', 'PEMAKAIAN LAPANGAN HIJAU', 12, 18, 'SEKOLAH MENENGAH ATAS ISLAM AL AZHAR 1', NULL, '1'),
(493, 'KHUSUS', '2023-08-02', 'ASURANSI', 12, 18, 'TAKAFUL UMUM', NULL, '1'),
(494, '074/VIII/K2/YPIA.SMPIA-1/1445.2023', '2023-08-04', 'PERMOHONAN PEMAKAIAN LAPANGAN BASKET', 12, 18, 'SEKOLAH MENENGAH PERTAMA ISLAM AL AZHAR 1', NULL, '1'),
(495, '02/VIII/OSIS.SMAIA1/1445/2023', '2023-08-04', 'SURAT PENGAJUAN', 12, 18, 'OSIS SEKOLAH MENENGAH PERTAMA ISLAM AL AZHAR 1', NULL, '1'),
(496, '006/VIII/B/PAN-HUT RI/1445.2023', '2023-08-05', 'PERMOHONAN PEMINJAMAN PANGGUNG', 12, 18, 'PANITIA HUT RI KE 78 RI', NULL, '1'),
(497, '43/VIII/E/YPIA-SDIA-1/1445.2023', '2023-08-07', 'PERMOHONAN', 12, 18, 'SEKOLAH DASAR ISLAM AL AZHAR 1', NULL, '1'),
(498, '111/VIII/K3/YPIA-SMAIA1/1445.2023', '2023-08-07', 'REVISI PEMAKAIAN LAPANGAN HIJAU', 12, 18, 'SEKOLAH MENENGAH ATAS ISLAM AL AZHAR 1', NULL, '1'),
(499, '112/VIII/K3/YPIA-SMAIA1/1445/2023', '2023-08-07', 'PEMAKAIAN RUANG MASJID', 12, 18, 'SEKOLAH MENENGAH ATAS ISLAM AL AZHAR 1', NULL, '1'),
(500, '382/yisc/sekum/VIII/2023', '2023-08-09', 'KEGIATAN DAKWAH YISC AL AZHAR', 12, 18, 'YISC AL AZHAR', NULL, '1'),
(501, '383/YISC/SEKUM/VIII/2023', '2023-08-09', 'KEGIATAN DAKWAH YISC AL AZHAR', 12, 18, 'YISC AL AZHAR', NULL, '1'),
(502, '423/VIII/UPJ/YPIA/1445.2023', '2023-08-10', 'INFAQ BULANAN UPJ AL AZHAR BULAN APRIL  S.D. JUNI 2023', 12, 18, 'URUSAN PENYELENGGARAAN JENAZAH', NULL, '1'),
(503, 'KHUSUS', '2023-08-10', 'PERMOHONAN CUTI', 12, 18, 'H. RUSLIN ABDURRAHMAN, SQ', NULL, '1'),
(504, '51/VIII/E/YPIA-SDIA-1/1445.2023', '2023-08-11', 'PERMOHONAN', 12, 18, 'SEKOLAH DASAR ISLAM AL AZHAR 1', NULL, '1'),
(505, '013/PSN-DMD/VIII/2023', '2023-08-11', 'PERMOHONAN IZIN DAUROH', 12, 19, 'PT. PESONA DIAMOND', NULL, '1'),
(506, 'KHUSUS', '2023-08-12', 'PROPOSAL PERMOHONAN BANTUAN DANA', 12, 19, 'MAJELIS TAKLIM KAUM IBU DAN REMAJA \" AD-DINIYYAH\"', NULL, '1'),
(507, '206/VIII/B/YPIA-DIR.DIKDASMEN/1445.2023', '2023-08-16', 'SURAT PERMOHONAN PEMINJAMAN', 12, 18, 'KEPALA DIREKTORAT DIKDASMEN YPI AL AZHAR', NULL, '1'),
(508, '61/VIII/E/YPIA-SDIA-1/1445.2023', '2023-08-16', 'PERMOHONAN', 12, 18, 'SEKOLAH DASAR ISLAM AL AZHAR 1', NULL, '1'),
(509, '598/B/-07/UAI/VIII/2023', '2023-08-19', 'PERMOHONAN PINJAM AULA BUYA HAMKA', 12, 18, 'UNIVERSITAS AL AZHAR INDONESIA', NULL, '1'),
(510, '596/B-07/UAI/VIII/2023', '2023-08-19', 'PERMOHONAN PEMINJAMAN LAHAN PARKIR DIAREA SEKITAR LAPANGAN HIJAU', 12, 18, 'UNIVERSITAS AL AZHAR INDONESIA', NULL, '1'),
(511, '088/C-10/UAI/VIII/2023', '2023-08-19', 'PEMBERITAHUAN TAGIHAN LISTRIK BULAN JLNI 2023', 12, 18, 'UNIVERSITAS AL AZHAR INDONESIA', NULL, '1'),
(512, '01/DKM/MJNA/VIII/2023', '2023-08-19', 'PERMOHONAN BANTUAN MUSHAF AL QUR\'AN', 12, 18, 'DKM JAMI\'NURUL AMAL', NULL, '1'),
(513, '112/VIII/K2/YPIA.SMPIA-1/1445.2023', '2023-08-22', 'PERMOHONAN PEMAKAIAN  AULA BUYA HAMKA', 12, 18, 'SEKOLAH MENENGAH PERTAMA ISLAM AL AZHAR 1', NULL, '1'),
(514, '115/VIII/K1/YPIA.SMPIA-1/1445.2023', '2023-08-22', 'UNDANGAN', 12, 18, 'SEKOLAH MENENGAH PERTAMA ISLAM AL AZHAR 1', NULL, '1'),
(515, '25/DKM-BM/01-10/1445.2023', '2023-08-22', 'KUNJUNGAN', 12, 18, 'MASJID BAITUL MAQDIS', NULL, '1'),
(516, '837/r/uai/viii/2023', '2023-08-23', 'PERMOHONAN', 12, 18, 'UNIVERSITAS AL AZHAR INDONESIA', NULL, '1'),
(517, 'KHUSUS', '2023-08-23', 'PERMOHONAN CUTI', 12, 18, 'A. ALI IMPRON', NULL, '1'),
(518, '426/VIII/UPJ-YPIA/1445.2023', '2023-08-24', 'PERMOHONAN IZIN AREA PARKIR', 12, 18, 'URUSAN PENYELENGGARAAN JENAZAH', NULL, '1'),
(519, '005/PEMREK/MCL.23', '2023-08-25', 'PERMOHONAN KERJASAMA PEMASARAN TABUNGAN TAHAPAN IB', 12, 19, 'BCA SYARIAH', NULL, '1'),
(520, 'KHUSUS', '2023-08-25', 'PRIVATE DRIVING', 12, 19, 'C.V REDA MOHAMED ELSAYED DAOUD', NULL, '1'),
(521, '2411/VII/YPIA-SEK/1445.2023', '2023-08-28', 'PENGGUNAAN ABH', 12, 18, 'SEKRETARIAT YPI AL AZHAR', NULL, '1'),
(522, 'e-0038/LH.02.00', '2023-08-30', 'PERMOHONAN IJIN PENEMPATAN ALAT PEMANTAU KUALITAS UDARA', 12, 18, 'SUKU DINAS LINGKUNGAN HIDUP KOTA ADMINISTRASI JAKA', NULL, '1'),
(523, '026/VIII/B/PANPEL-GEMILANG EXPO 2023/1445.2023', '2023-08-30', 'PERMOHONAN MENGISI BOOTH EXPO', 12, 18, 'PANITIA PELAKSANA GEMILANG EXPO 2023', NULL, '1'),
(524, '057/VIII/B/YPIA-DERKEU/1445.2023', '2023-08-30', 'UNDANGAN', 12, 18, 'KEPALA DEREKTORAT KEUANGAN YPI AL AZHAR', NULL, '1'),
(525, '2459/VIII/PIA-SEK/1445.2023', '2023-08-31', 'KERJA BAKTI DILINGKUNGAN MASJID AGUNG AL AZHAR', 12, 18, 'KEPALA SEKRETARIAT YPI AL AZHAR', NULL, '1'),
(526, '431/VIII/UPJ-YPIA/1445.2023', '2023-08-31', 'INFAQ BULANAN UPJ AL AZHAR BULAN JULI  S.D. DESEMBER  2023', 12, 18, 'URUSAN PENYELENGGARAAN JENAZAH', NULL, '1'),
(527, '005/PKKMB/UAI/VIII/2023', '2023-09-01', 'IZIN PENGGUNAAN RUANG UTAMA MASJID AGUNG AL AZHAR', 12, 18, 'UNIVERSITAS AL AZHAR INDONESIA', NULL, '1'),
(528, '2465/VIII/B/YPIA-SEK/1445.2023', '2023-09-03', 'WFH DAN WFO PEGAWAI', 13, 18, 'YPI AL AZHAR', NULL, '1'),
(529, '75/IX/E/YPIA-SDIA-1/1445.2023', '2023-09-05', 'PERMOHONAN', 12, 18, 'SEKOLAH DASAR ISLAM AL AZHAR 1', NULL, '1'),
(530, '011/SRT-DPM/VIII/23', '2023-09-05', 'PERMINTAAN QR CODE', 12, 18, 'PT.DJAKARTA  PRO MADANIAH', NULL, '1'),
(531, '012/SRT-DPM/VIII/23', '2023-09-05', 'KERUSAKAN JARINGAN', 12, 18, 'PT.DJAKARTA  PRO MADANIAH', NULL, '1'),
(532, '80/IX/E/YPIA-SDIA-1/1445.2023', '2023-09-07', 'PERMOHONAN', 12, 18, 'SEKOLAH DASAR ISLAM AL AZHAR 1', NULL, '1'),
(533, '013/DJPM-SRT/IX/23', '2023-09-07', 'PEMBERITAHUAN TINDAKAN LANJUTAN PEGAWAI FRAUD', 12, 18, 'DJAKPRO', NULL, '1'),
(534, 'istimewa', '2023-09-12', 'MOHON BANTUAN DANA KULIAH', 12, 19, 'ISRATUL HIDAYAH', NULL, '1'),
(535, '020/NK/IX/2023', '2023-09-12', 'PERMOHONAN KUNJUNGAN', 12, 19, 'NARA KREATIF', NULL, '1'),
(536, '171/IX/A/YPI-MAIA.3/1445.2023', '2023-09-12', 'PERMOHONAN PINJAM AULA BUYA HAMKA', 12, 18, 'SEKOLAH MENENGAH ATAS ISLAM AL AZHAR 3', NULL, '1'),
(537, '435/yisc/sekum/IX/2023', '2023-09-23', 'KEGIATAN KEPOIN ANGDAS', 12, 18, 'YISC AL AZHAR', NULL, '1'),
(538, '002/AL-AC/AZCYUI/IX/23/REV.1', '2023-09-25', 'SURAT PENAWARAN', 12, 19, 'PT. AZ CITRA YUDHA UTAMA GENERAL CONTRACTOR', NULL, '1'),
(539, '0780/IX/C/YPIA-SEK/1445.2023', '2023-09-25', 'SURAT TUGAS', 12, 18, 'KEPALA BAGIAN KEPEGAWAIAN', NULL, '1'),
(540, '2778/IX/C/YPIA-SEK/1445/2023', '2023-09-25', 'SURAT TUGAS', 12, 18, 'KEPALA BAGIAN KEPEGAWAIAN', NULL, '1'),
(541, '02/MAA-KURSUS/IX/1445.2023', '2023-09-25', 'LAMARAN GURU KURSUS', 12, 18, 'KETUA  KURSUS BHS, ARAB, AL QURAN DAN PENGETAHUAN ', NULL, '1'),
(542, '117/4P-AMG/IX/23', '2023-09-26', 'SOSIALISASI PEMAKAMAN MUSLIM AL AZHAR MEMORIAL GARDEN', 12, 18, 'AL AZHAR MEMORIAL GARDEN', NULL, '1'),
(543, 'e-0038/LH.02.00', '2023-09-26', 'PERMOHONAN IJIN PENEMPATAN ALAT PEMANTAU KUALITAS UDARA', 12, 19, 'SUKU DINAS LINGKUNGAN HIDUP KOTA ADMINISTRASI JAKA', NULL, '1'),
(544, 'KHUSUS', '2023-09-29', 'PERMOHONAN CUTI', 12, 18, 'AGUS SONI SETIAWAN', NULL, '1'),
(545, '28', '2023-09-29', 'SURAT TUGAS', 12, 18, 'KEPALA BAGIAN KEPEGAWAIAN', NULL, '1'),
(546, 'KHUSUS', '2023-10-02', 'RINCIAN HARGA  TANAMAN TAMAN BARAT', 12, 18, 'NOVI KARYAWAN PERTANAMAN MASJID', NULL, '1'),
(547, 'KHUSUS', '2023-10-03', 'PERMOHONAN DANA KEGIATAN', 12, 19, 'PENGAJIAN POLITIK ISLAM', NULL, '1'),
(548, '860/IX/KEP/YPI-SEK/1445.2023', '2023-10-03', 'MUTASI PEGAWAI AN. MARGONO DARMO UTOMO', 12, 18, 'KEPALA BAGIAN KEPEGAWAIAN', NULL, '1'),
(549, '252/X/SD/YPIA.SDIA-2/1445.2023', '2023-10-04', 'SURAT KETERANGAN AN. NIDA KHONSA  IZZATI SUDIRMAN', 12, 18, 'SEKOLAH DASAR ISLAM AL AZHAR 2 PASAR MINGGU', NULL, '1'),
(550, '52/HMT-Kt/X/2023', '2023-10-04', 'PERMOHONAN IZIN TEMPAT', 12, 19, 'HARAKAH MAJELIS TAKLIM', NULL, '1'),
(551, '009/KULIAH UMUM/PROGRAM/X/2023', '2023-10-04', 'PERMOHONAN PENGGUNAAN GEDUNG', 12, 19, 'PT. ASTHA NAWASENA INDONESIA', NULL, '1'),
(552, '098/C-05/UAI/X/2023', '2023-10-04', 'PERMOHONAN PEMINJAMAN RUANG UTAMA MASJID AGUNG AL AZHAR', 12, 18, 'UNIVERSITAS AL AZHAR INDONESIA', NULL, '1'),
(553, '335/X/B/YPIA-DIR.DIKDASMEN/1445.2023', '2023-10-06', 'SURAT PERMOHONAN PEMINJAMAN', 12, 18, 'KEPALA  DIREKTORAT DIKDASMEN YPI AL AZHAR', NULL, '1'),
(554, '206/X/B/YPIA-DIR.DIKDASMEN/1445.2023', '2023-10-06', 'SURAT PERMOHONAN PEMINJAMAN', 12, 18, 'KEPALA  DIREKTORAT DIKDASMEN YPI AL AZHAR', NULL, '1'),
(555, '072.piDPPMR-eVII/2023', '2023-10-09', 'PERMOHONAN PENGGUNAAN TEMPAT , LAPANGAN MASJID', 12, 19, 'MAJELIS RASULULLAH SAW', NULL, '1'),
(556, '009/KULIAH UMUM/PROGRAM/X/2023', '2023-10-09', 'PERMOHONAN PENGGUNAAN GEDUNG', 12, 19, 'PT. ASTHA NAWASENA INDONESIA', NULL, '1'),
(557, '127/X/E/YPIA-SDIA-1/1445/2023', '2023-10-09', 'PERMOHONAN PINJAM AULA BUYA HAMKA', 12, 18, 'SEKOLAH DASAR ISLAM AL AZHAR 1', NULL, '1'),
(558, '178/X/A/YPIA-MAIA.3/1445/2023', '2023-10-10', 'PERMOHONAN PINJAM AULA BUYA HAMKA', 12, 18, 'SEKOLAH MENENGAH ATAS ISLAM AL AZHAR 3', NULL, '1'),
(559, '01/ZW/2023', '2023-10-11', 'PERMOHONAN PENCAIRAN DANA', 12, 19, 'ZAHIRA WEDDING', NULL, '1'),
(560, '114/X/YPIA/TKIA-1/1445.2023', '2023-10-12', 'PERMOHONAN PENGGUNAAN MASJID', 12, 18, 'KB/TK ISLAM AL AZHAR 1', NULL, '1'),
(561, '01/PT/DPPDARAM/VI/2023', '2023-10-12', 'PEMINJAMAN TEMPAT', 12, 19, 'PANITIA PELANTIKAN DAN PENGUKUHAN PENGURUS/DPP DAR', NULL, '1'),
(562, '02/KIBBM/X/2023', '2023-10-12', 'MOHON DUKUNGAN AKSI BELA AQSA', 12, 19, 'KOALISI INDONESIA BELA BAITUL MAQDIS', NULL, '1'),
(563, '450/X/UPJ-YPIA/1445/2023', '2023-10-13', 'PENAWARAN PELATIHAN MEMULIAKAN JENAZAH', 12, 18, 'URUSAN PENYELENGGARAAN JENAZAH', NULL, '1'),
(564, '254/X/K2/YPIA.SMPIA-1/1445.2023', '2023-10-16', 'Permohonan Pemakaian Aula Buya Hamka', 12, 18, 'SMP Islam Al Azhar 1 Kebayoran Baru', NULL, '1'),
(565, '005/PIL/MARCOMM-EKST/SB/X-2023', '2023-10-17', 'PERMOHONAN IZIN LOKASI', 12, 19, 'WARTA KOTA SUPER BALL KOMPAS GRAMEDIA', NULL, '1'),
(566, '149/C-10/UAI/X/2023', '2023-10-17', 'PEMBERITAHUAN TAGIHAN LISTRIK BULAN SEPTEMBER 2023', 12, 18, 'UNIVERSITAS AL AZHAR INDONESIA', NULL, '1'),
(567, '272/C-01/UAI/X/2023', '2023-10-17', 'PERMOHONAN', 12, 18, 'UNIVERSITAS AL AZHAR INDONESIA', NULL, '1'),
(568, '003/YKBH/X/2023', '2023-10-18', 'PENGGUNAAN RUANG UTAMA MASJID', 12, 19, 'YAYASAN KELUARGA BESAR   HAMKA', NULL, '1'),
(569, '1173/B.04.02/2023', '2023-10-18', 'IZIN OBSERVASI', 12, 19, 'UNIVERSITAS MUHAMMADIYAH PROF.DR.HAMKA SEKOLAH PAS', NULL, '1'),
(570, '104/02/AWG-HQ/SPB/IV/1445', '2023-10-19', 'PERMOHONAN IZIN TEMPAT', 12, 19, 'AQSA WARKING GROUP', NULL, '1'),
(571, '787/X/B/YPIA-DIR.DIKDASMEN/1445.2023', '2023-10-19', 'SURAT PERMOHONAN', 12, 18, 'KEPALA  DIREKTORAT DIKDASMEN YPI AL AZHAR', NULL, '1'),
(572, '007/A-K/BOD/SR/X/2023', '2023-10-20', 'PENAWARAN KERJASAMA', 12, 19, 'SEKOLAH RELAWAN', NULL, '1'),
(573, '583/PRODUKSI/X/2023', '2023-10-20', 'IZIN LOKASI SHOOTING CAHAYA HATI INDONESIA', 12, 19, 'iNews', NULL, '1'),
(574, '024/10/JAM.SDIA-1/2023', '2023-10-20', 'PERMOHONAN', 12, 18, 'JAMIYYAH SEKOLAH DASAR ISLAM AL AZHAR 01', NULL, '1'),
(575, '024/10/JAM.SDIA-1/2023', '2023-10-21', 'PERMOHONAN', 12, 18, 'JAMIYYAH SEKOLAH DASAR ISLAM AL AZHAR 01', NULL, '1'),
(576, '005/LD-PPI/X/1445.2023', '2023-10-23', 'PERMOHONAN PENGGUNAAN TEMPAT', 12, 19, 'PENGAJIAN POLITIK ISLAM', NULL, '1'),
(577, '797/X/B/YPIA-DIR.DIKDASMEN/1445.2023', '2023-10-24', 'SURAT PERMOHONAN PEMINJAMAN', 12, 18, 'KEPALA  DIREKTORAT DIKDASMEN YPI AL AZHAR', NULL, '1'),
(578, '150/X/E/YPIA-SDIA-1/1445.2023', '2023-10-24', 'PERMOHONAN', 12, 18, 'SEKOLAH DASAR ISLAM AL AZHAR 1', NULL, '1'),
(579, '0375/X/K3/YPIA.SMAIA1/1445/2023', '2023-10-25', 'PEMINJAMAN RUANG TRANSIT PEMBICARA', 12, 18, 'SEKOLAH MENENGAH ATAS ISLAM AL AZHAR 1', NULL, '1'),
(580, '290/X/K2/YPIA.SMPIA-1/1445.2023', '2023-10-25', 'PERMOHONAN PINJAM AULA BUYA HAMKA', 12, 18, 'SEKOLAH MENENGAH PERTAMA ISLAM AL AZHAR 1', NULL, '1'),
(581, '291/X/K2/YPIA.SMPIA-1/1445.2023', '2023-10-25', 'PERMOHONAN PINJAM AULA BUYA HAMKA', 12, 18, 'SEKOLAH MENENGAH PERTAMA ISLAM AL AZHAR 1', NULL, '1'),
(582, '025/YNJI/X/2023', '2023-10-26', 'SURAT PERIZINAN', 12, 19, 'YAYASAN NASI JUMAT INDONESIA', NULL, '1'),
(583, '490/YISC/SEKUM/X/2023', '2023-10-26', 'KEGIATAN DAKWAH YISC AL AZHAR', 12, 18, 'YISC AL AZHAR', NULL, '1'),
(584, '014/LD-PPI/X/1445.2023', '2023-10-26', 'PERMOHONAN PENGGUNAAN MASJID', 12, 19, 'PENGAJIAN POLITIK ISLAM', NULL, '1'),
(585, '19/LOC/SPB/SP/X/23', '2023-10-26', 'PERMOHONAN IZIN LOKASI SHOOTING', 12, 19, 'SCREENPLAY PRODUCTION', NULL, '1'),
(586, '261/CQF/SP/RABIUL AKHIR/1445. H', '2023-10-26', 'PERMOHONAN IZIN TEMPAT', 12, 19, 'CINTA QURAN FOUNDATION', NULL, '1'),
(587, 'e-0038/LH.02.00', '2023-10-27', 'PERMOHONAN IZIN PENEMPATAN ALAT PEMANTAU KUALITAS UDARA', 12, 19, 'SUKU DINAS LINGKUNGAN HIDUP KOTA ADMINISTRASI JAKA', NULL, '1'),
(588, '018/DJPM-SRT/X/23', '2023-10-31', 'PENGAJUAN TEMPAT PENITIPAN HELM DAN PEMASANGAN UNIT CCTV', 12, 18, 'PT.DJAKARTA  PRO MADANIAH', NULL, '1'),
(589, '806/X/B/YPIA-DIR.DIKDASMEN/1445/2023', '2023-11-01', 'UNDANGAN KEGIATAN MANASIK HAJI', 12, 18, 'KEPALA  DIREKTORAT DIKDASMEN YPI AL AZHAR', NULL, '1'),
(590, '897/SI/YBM-SIDIK/XI/2023', '2023-11-01', 'PERMOHONAN IZIN TEMPAT', 12, 19, 'SEKOLAH DASAR ISLAM KAFFAH', NULL, '1'),
(591, 'khusus', '2023-11-02', 'PERMOHONAN IZIN TEMPAT', 12, 19, 'PT. KINO INDONESIA TBK', NULL, '1'),
(592, '1133/S.PM/DIR/LAZHAR/X/1445.2023', '2023-11-02', 'PERMOHONAN ESTIMASI PENGHIMPUNAN DANA ZISWAF DSKL AL AZHAR', 12, 18, 'KEPALA LAZWAF AL AZHAR', NULL, '1'),
(593, '019/DJPM-SRT/X/23', '2023-11-03', 'BERITA ACARA PENGGANTIAN HELM', 12, 19, 'PT.DJAKARTA  PRO MADANIAH', NULL, '1'),
(594, '858/B-07/UAI/XI/2023', '2023-11-06', 'PERMOHONAN', 12, 18, 'UNIVERSITAS AL AZHAR INDONESIA', NULL, '1'),
(595, '273/XI/B/YPIA-SMAIA.3/1445.2023', '2023-11-06', 'PERMOHONAN PINJAM AULA BUYA HAMKA', 12, 18, 'SEKOLAH MENENGAH ATAS ISLAM AL AZHAR 3', NULL, '1'),
(596, 'KHUSUS', '2023-11-06', 'UNDANGAN PERNIKAHAN', 12, 18, 'RUDI HARTONO SATPAM AL AZHAR PUSAT', NULL, '1'),
(597, '227/YPIA-DIRDAKSOS/B/X/1445.2023', '2023-11-07', 'PEMBERITAHUAN', 12, 18, 'KEPALA DIREKTORAT DAKWAH DAN SOSIAL YPIA ', NULL, '1'),
(598, '499/YISC/SEKUM/X/2023', '2023-11-07', 'KEGIATAN  YISC ARCHERY CLUB', 12, 18, 'YISC AL AZHAR', NULL, '1'),
(599, '364/XI/K1/YPIA.SMPIA-1/1445.2023', '2023-11-08', 'PERMOHONAN PINJAM AULA BUYA HAMKA', 12, 18, 'SEKOLAH MENENGAH PERTAMA ISLAM AL AZHAR 1', NULL, '1'),
(600, '03/1436-3/BSU', '2023-11-13', 'TINDAKLANJUT RENCANA PEMBANGUNAN STADIUN PENGISIAN KENDARAAN LISTRIK UMUM(SPKLU) DI LINGKUNGAN MAA', 12, 19, 'BANK SYARIAH INDONESIA', NULL, '1'),
(601, '198/2023', '2023-11-13', 'PERMOHONAN JADI IMAM SHOLAT JUMAT TGL 24 NOVEMBER 2023', 12, 19, 'EMBASSY OF THE SULTANATE OF OMAN', NULL, '1'),
(602, '030/SI/SDIT-NY/XI/2023', '2023-11-15', 'PERMOHONAN PINJAM AULA BUYA HAMKA', 12, 19, 'YAYASAN NURUL YAQIN CONDET', NULL, '1'),
(603, 'KHUSUS', '2023-11-17', 'PERMOHONAN IZIN PENGGUNAAN LAHAN PARKIR', 12, 19, 'PT. INDO SAKTI COMMUNICATIONS', NULL, '1'),
(604, '3470/XI/C/YPIA-SEK/1445.2023', '2023-11-20', 'PERJANJIAN KERJA', 12, 18, 'KEPALA SEKRETARIAT YPI AL AZHAR', NULL, '1'),
(605, '885/B-07/UAI/XI/2023', '2023-11-20', 'PERMOHONAN', 12, 18, 'UNIVERSITAS AL AZHAR INDONESIA', NULL, '1'),
(606, '899/B-07/UAI/XI/2023', '2023-11-20', 'PERMOHONAN', 12, 18, 'UNIVERSITAS AL AZHAR INDONESIA', NULL, '1'),
(607, '399/XI/K2/YPIA.SMPIA-1/1445.2023', '2023-11-20', 'INFORMASI KEGIATAN APPUS CUP', 12, 18, 'SEKOLAH MENENGAH PERTAMA ISLAM AL AZHAR 1', NULL, '1'),
(608, '3450/XI/C/YPIA-SEK/1445.2023', '2023-11-22', 'PERJANJIAN KERJA', 12, 18, 'KEPALA SEKRETARIAT YPI AL AZHAR', NULL, '1'),
(609, '3451/XI/C/YPIA-SEK/1445.2023', '2023-11-22', 'PERJANJIAN KERJA', 12, 18, 'KEPALA SEKRETARIAT YPI AL AZHAR', NULL, '1'),
(610, '241/YPIA-DIRDAKSOS/B/XI/1445.2023', '2023-11-22', 'UNDANGAN', 12, 18, 'KEPALA DIREKTORAT DAKWAH DAN SOSIAL YPIA ', NULL, '1'),
(611, '3539/XI/B/YPIA-SEK/1445.2023', '2023-11-22', 'UNDANGAN', 12, 18, 'KEPALA SEKRETARIAT YPI AL AZHAR', NULL, '1'),
(612, 'KHUSUS', '2023-11-25', 'PROPOSAL KERJASAMA WAKAF DAN BUKU', 12, 19, 'DARUSSUNNAH', NULL, '1'),
(613, 'e-0038/LH.02.00', '2023-11-25', 'PERMOHONAN IJIN PENEMPATAN ALAT PEMANTAU KUALITAS UDARA', 12, 19, 'SUKU DINAS LINGKUNGAN HIDUP KOTA ADMINISTRASI JAKA', NULL, '1'),
(614, '03.001/BN/XI/2023', '2023-11-27', 'PERMOHONAN IZIN TEMPAT', 12, 19, 'BAROKAH NETWORKS', NULL, '1'),
(615, '508/KNSM/BPS/VI/1445', '2023-11-27', 'PERMOHONAN PINJAM AULA BUYA HAMKA', 12, 19, 'PANITIA BULAN SOLIDARITAS PALESTINA', NULL, '1'),
(616, 'KHUSUS', '2023-11-27', 'PERMOHONAN CUTI TAHUNAN', 12, 18, 'AGUS SONI SETIAWAN', NULL, '1'),
(617, '11/YKBH/XI/2023', '2023-11-28', 'PERMOHONAN PINJAM AULA BUYA HAMKA', 12, 19, 'YAYASAN KELUARGA BESAR   HAMKA', NULL, '1'),
(618, 'KHUSUS', '2023-11-29', 'IZIN CUTI', 12, 18, 'ZAKARIA ', NULL, '1'),
(619, 'KHUSUS', '2023-11-29', 'IZIN PENGGUNAAN FASILITAS MASJID', 12, 19, 'SOLIDARITAS MITRA DRIVER GOJEK UNTUK PALESTINA', NULL, '1'),
(620, '0486/XI/K3/YPIA.SMAIA1/1445.2023', '2023-11-30', 'PEMINJAMAN LAPANGAN HIJAU', 12, 18, 'SEKOLAH MENENGAH ATAS ISLAM AL AZHAR 1', NULL, '1'),
(621, '2311/TGPK/JKT/065', '2023-12-01', 'PENAWARAN HARGA MAINTENANCE SOUND', 12, 19, 'PT. TOA GALVA PRIMA KARYA', NULL, '1'),
(622, '0489/XII/K3/YPIA.SMAIA1/1445.2023', '2023-12-01', 'PEMAKAIAN AULA BUYA HAMKA', 12, 18, 'SEKOLAH MENENGAH ATAS ISLAM AL AZHAR 1', NULL, '1'),
(623, '015/LD-PPI/XII/1445.2023', '2023-12-01', 'PERMOHONAN PENGGUNAAN TEMPAT', 12, 19, 'PENGAJIAN POLITIK ISLAM', NULL, '1'),
(624, 'KHUSUS', '2023-12-01', 'PERMOHONAN DANA KEGIATAN', 12, 19, 'PENGAJIAN POLITIK ISLAM', NULL, '1'),
(625, '006/KMJ3/CBN/X/2023', '2023-12-05', 'UNDANGAN', 12, 19, 'BERBAGI KITA MULIA INDONESIA', NULL, '1'),
(626, '0504/XII/K3/YPIA.SMAIA/1445.2023', '2023-12-06', 'PEMAKAIAN AULA BUYA HAMKA', 12, 18, 'SEKOLAH MENENGAH ATAS ISLAM AL AZHAR 1', NULL, '1'),
(627, '171/SP/E/INC/XI/2023', '2023-12-06', 'PERMOHONAN IZIN TEMPAT', 12, 19, 'PT. INDONESIA NEWS CENTER', NULL, '1'),
(628, '031/RUMAH NGAJI AL HIDAYAH/XI/2023', '2023-12-06', 'PERMOHONAN SPONSORSHIP MASJID AGUNG AL AZHAR', 12, 19, 'RUMAH NGAJI AL HIDAYAH', NULL, '1'),
(629, '025/JCS-BEN/XII/2023', '2023-12-07', 'PENAWARAN JASA PEMBERSIH LANTAI', 12, 19, 'M. ABDULLAH', NULL, '1'),
(630, '247/C-11/UAI/XII/2023', '2023-12-08', 'PERMOHONAN IZIN PENGGUNAAN FASILITAS MASJID AGUNG AL AZHAR DAN STERILISASI PARKIR', 12, 18, 'UNIVERSITAS AL AZHAR INDONESIA', NULL, '1'),
(631, '152e/F-03/UAI/XII/2023', '2023-12-12', 'PERMOHONAN PEMINJAMAN RUANG AULA BUYA HAMKA', 12, 18, 'UNIVERSITAS AL AZHAR INDONESIA', NULL, '1'),
(632, '024/DJPM-SRT/XII/23', '2023-12-12', 'LAPORAN UANG MANUAL', 12, 19, 'PT.DJAKARTA  PRO MADANIAH', NULL, '1'),
(633, '025/DJPM-SRT/XII/23', '2023-12-13', 'SURAT PEMBERITAHUAN', 12, 19, 'PT.DJAKARTA  PRO MADANIAH', NULL, '1'),
(634, '0250/PP/XII/MI/2023', '2023-12-14', 'PERMOHONAN PERPANJANGAN SPK', 12, 19, 'PT. MATA INTAN', NULL, '1'),
(635, 'KHUSUS', '2023-12-14', 'PERMOHONAN CUTI', 12, 18, 'SOLIKIN KARYAWAN KEBERSIHAN', NULL, '1'),
(636, '1011/B/-07/UAI/XII/2023', '2023-12-14', 'PERMOHONAN FASILITAS TAMBAHAN', 12, 18, 'UNIVERSITAS AL AZHAR INDONESIA', NULL, '1'),
(637, '579/YISC/XII/2023', '2023-12-19', 'UNDANGAN ', 12, 18, 'YISC AL AZHAR', NULL, '1'),
(638, '032/B/F-08/UAI/XII/2023', '2023-12-19', 'PERMOHONAN PINJAM AULA BUYA HAMKA', 12, 18, 'UNIVERSITAS AL AZHAR INDONESIA', NULL, '1'),
(639, '227XII/YPIA/KBIHU-A/1445.2023', '2023-12-20', 'IZIN PENGGUNAAN LAPANGAN HIJAU', 12, 18, 'KELOMPOK BIMBINGAN IBADAH HAJI DAN UMRAH', NULL, '1'),
(640, '460/XII/K1/YPIA.SMPIA-1/1445.2023', '2023-12-22', 'PERMOHONAN PEMAKAIAN LAPANGAN BASKET', 12, 18, 'SEKOLAH MENENGAH PERTAMA ISLAM AL AZHAR 1', NULL, '1'),
(641, '0362/SSC/ACA/ESMOD/E/S/XI/2023', '2023-12-22', 'SURAT IZIN TUGAS PENDIDIKAN AGAMA', 12, 19, 'ESMOD JAKARTA', NULL, '1'),
(642, 'KHUSUS', '2023-12-22', 'PERMOHONAN CUTI', 12, 18, 'IMAM RAWATIB', NULL, '1'),
(643, 'KHUSUS', '2023-12-22', 'PERMOHONAN BANTUAN 9UANG SAKU DAN AKOMODASI', 12, 18, 'IMAM RAWATIB', NULL, '1'),
(644, 'KHUSUS', '2023-12-30', 'PERMOHONAN CUTI', 12, 18, 'ABDUR ROHIM', NULL, '1'),
(645, '004/I/YPIA/KBIHU-A/1445.2024', '2024-01-04', 'PEMINJAMAN PERANGKAT ZOOM MEETING UNTUK MANASIK HAJI REGULER 2024', 12, 18, 'KELOMPOK BIMBINGAN IBADAH HAJI DAN UMRAH', NULL, '1'),
(646, '473/I/K2/YPIA.SMPIA-1/1445.2024', '2024-01-05', 'PERMOHONAN PEMAKAIAN LAPANGAN BASKET', 12, 18, 'SEKOLAH MENENGAH PERTAMA ISLAM AL AZHAR 1', NULL, '1'),
(647, '001/LD-PPI/I/1445.2024', '2024-01-05', 'PERMOHONAN PENGGUNAAN TEMPAT', 12, 18, 'PENGAJIAN POLITIK ISLAM', NULL, '1'),
(648, '242/I/E/YPIA-SDIA-1/1445.2024', '2024-01-08', 'Permohonan', 12, 18, 'SD Islam Al Azhar 1 Keb. Baru', NULL, '1'),
(649, '1180/I/B/Dikdasmen-YPIA/1445.2024', '2024-01-09', 'Permohonan Izin Peminjaman Lapangan', 12, 18, 'Direktorat DIKDASMEN YPI Al Azhar', NULL, '1'),
(650, '616', '2024-01-09', 'Permohonan Izin Tempat', 12, 18, 'Dekan FISIP Universitas Al Azhar Indonesia', NULL, '1'),
(651, ' 005/SPK-LT/I/2024', '2024-01-10', 'PERMOHONAN AUDIENSI DAN PRESENTASI', 15, 19, 'LAH TUBE ISLAMIC VIDEO SHARING', NULL, '1'),
(652, '004Q/PDT-27/I/2024', '2024-01-10', 'PENAWARAN HARGA SERVICE GENSET 250 KVA', 12, 19, 'PT. PRIDA DENIA TEKNINDO', NULL, '1'),
(653, 'ISTIMEWA', '2024-01-11', 'PEMINJAMAN TEMPAT', 12, 19, 'PERHIMPUNAN MAHASISWA INDONESIA', NULL, '1'),
(654, '007/R-01/UAI/I/2024', '2024-01-12', 'PERMOHONAN IZIN PENGGUNAAN RUANG UTAMA MASJID DAN AULA', 12, 18, 'UNIVERSITAS AL AZHAR INDONESIA', NULL, '1'),
(655, '009/R-01/UAI/I/2024', '2024-01-13', 'PERMOHONAN PINJAM AULA BUYA HAMKA', 12, 18, 'UNIVERSITAS AL AZHAR INDONESIA', NULL, '1'),
(656, '006/I/MGMP-PJOK/1445.2024', '2024-01-16', 'PERMOHONAN PEMINJAMAN LAPANGAN', 12, 18, 'MGMP/PJOK TK .SMPIA', NULL, '1'),
(657, '012/C-10/UAI/I/2024', '2024-01-17', 'PEMBERITAHUAN TAGUHAN LISTRIK DESEMBER 2023', 12, 18, 'UNIVERSITAS AL AZHAR INDONESIA', NULL, '1'),
(658, '240/I/B/YPIA-SEK/1445.2024', '2024-01-17', 'PENGGUNAAN AULA BUYA HAMKA', 12, 18, 'KEPALA SEKRETARIAT YPI AL AZHAR', NULL, '1'),
(659, 'KHUSUS', '2024-01-17', 'SURAT PENGANTAR PROPOSAL KEGIATAN PENDAKIAN GUNUNG', 12, 18, 'KEPALA SEKRETARIAT YPI AL AZHAR', NULL, '1'),
(660, '003/DJPM-SRT/I/24', '2024-01-17', 'SURAT PEMBERITAHUAN KEJADADIAN 09 JANUARI 2024', 12, 19, 'PT.DJAKARTA  PRO MADANIAH', NULL, '1'),
(661, '597/YISC/SEKUM/I/2024', '2024-01-20', 'PERIZINAN LOKASI  KEGIATAN PRA MASA PERKENALAN', 12, 18, 'YISC AL AZHAR', NULL, '1'),
(662, '11/YIC-SU/XI/2024', '2024-01-20', 'KERJASAMA SOSIALISASI PROGRAM PEMBINAAN MUALLAF', 12, 19, 'YASASAN IRENE CENTER', NULL, '1'),
(663, '002/SIKAMAL-MAA/B/1445.2024', '2024-01-22', 'Pendebitan Rekening', 15, 18, 'KESRA SIKAMAL', NULL, '1'),
(664, '034/PAY-BAP2024/I/2024', '2024-01-22', 'IZIN PENGGUNAAN AULA', 12, 19, 'PANITIA BUKBERAKBARPAY', NULL, '1'),
(665, 'e-0002/LH.02.00', '2024-01-22', 'PERMOHONAN IJIN PENEMPATAN ALAT PEMANTAU KUALITAS UDARA', 12, 19, 'SUKU DINAS LINGKUNGAN HIDUP KOTA ADMINISTRASI JAKA', NULL, '1'),
(666, '014/I/WAKAF-A/1445.2024', '2024-01-24', 'PERMOHONAN PASANG BOOTH PORTABLE', 12, 18, 'WAKAF AL AZHAR', NULL, '1'),
(667, '057/B-07/UAI/I/2024', '2024-01-24', 'PERMOHONAN', 12, 18, 'UNIVERSITAS AL AZHAR INDONESIA', NULL, '1'),
(668, '236/I/YPIA/TKIA-1/1445.2024', '2024-01-24', 'PEMAKAIAN AULA BUYA HAMKA', 12, 18, 'KB/TK ISLAM AL AZHAR 1', NULL, '1'),
(669, '0023/SPK/DREAM/EVENT/I/2024', '2024-01-26', 'PERMOHONAN IZIN PELAKSANAAN EVENT', 12, 19, 'PT.DREAM BAHAGIA INDONESIA', NULL, '1'),
(670, 'KHUSUS', '2024-01-26', 'PERMOHONAN PRAKTEK KERJA', 12, 19, 'UNIVERSITAS BUDI LUHUR', NULL, '1'),
(671, '10164/-1.851.6', '2024-01-26', 'PERMOHONAN IJIN PENELITIAN', 12, 19, 'KEPALA SMA ANGKASA 1', NULL, '1'),
(672, '280/I/YPIA-SEK/1445.2024', '2024-01-26', 'PEMASANGAN BANNER /SPANDUK', 12, 18, 'KEPALA SEKRETARIAT YPI AL AZHAR', NULL, '1'),
(673, '290/I/E/YPIA-SDIA-1/1445.2024', '2024-01-26', 'PERMOHONAN PINJAM AULA BUYA HAMKA', 12, 18, 'SEKOLAH DASAR ISLAM AL AZHAR 1', NULL, '1'),
(674, 'e-002/LH.02.00', '2024-01-30', 'PERMOHONAN IJIN PENEMPATAN ALAT PEMANTAU KUALITAS UDARA', 12, 19, 'SUKU DINAS LINGKUNGAN HIDUP KOTA ADMINISTRASI JAKA', NULL, '1'),
(675, '024/I/C/YPIA-HUMAS/1445.2024', '2024-01-30', 'PERMOHONAN PEMINJAMAN RUANG UTAMA MASJID AGUNG AL AZHAR', 12, 19, 'BAGIAN HUMAS YPI AL AZHAR', NULL, '1'),
(676, '389/I/B/YPIA-SEK/1445.2024', '2024-01-30', 'KEGIATAN PENDAKIAN GUNUNG MERBABU', 12, 18, 'KEPALA SEKRETARIAT YPI AL AZHAR', NULL, '1'),
(677, '01/LEI/SPIT/1/2024', '2024-01-31', 'PERMOHONAN IZIN TEMPAT', 12, 19, 'DEWAN PIMPINAN PUSAT LEMBAGA EKONOMI ISLAM', NULL, '1'),
(678, '047/I/B/YPIA-P/1445.2024', '2024-02-02', 'PENGAKHIRAN KERJASAMA', 12, 18, 'PENGURUS YAYASAN PESANTREN ISLAM AL AZHAR', NULL, '1'),
(679, 'KHUSUS', '2024-02-05', 'PERMOHONAN PENGGUNAAN MASJID', 12, 19, 'GRAB INDONESIA', NULL, '1'),
(680, '254/II/YPIA/TKIA-1/1445.2024', '2024-02-05', 'PEMAKAIAN MASJID AGUNG AL AZHAR', 12, 18, 'KB/TK ISLAM AL AZHAR   1', NULL, '1'),
(681, '.../IX/KEP/YPIA-P/1445.2023', '2024-02-06', 'PENGGESAHAN ANGGARAN DAN  PENDAPATAN MAA TH. 2024', 12, 18, 'PENGURUS YAYASAN PESANTREN ISLAM AL AZHAR', NULL, '1'),
(682, 'KHUSUS', '2024-02-06', 'PERMOHONAN', 12, 18, 'SEKOLAH DASAR ISLAM AL AZHAR 1', NULL, '1'),
(683, 'KHUSUS', '2024-02-12', 'PERMOHONAN IZIN AKTIVITAS SAMPLING NESTLE BEAR BRAND', 12, 19, 'IRIS ', NULL, '1'),
(684, '3/JAKARTA/2024', '2024-02-12', 'PROGRAM KEBERSIHAN KARPET MASJID', 12, 19, 'HEALTH HOME & OFFECE CARE SERVICE', NULL, '1'),
(685, '01/PH/JKT/VIIII/44', '2024-02-12', 'MOHON ZAKAT, INFAQ, SHODAQOH SUMBANGAN', 12, 19, 'PONDOK PESANTREN HUSNAYAIN ', NULL, '1'),
(686, '316/II/E/YPIA-SDIA-1/1445.2024', '2024-02-16', 'PERMOHONAN', 12, 18, 'SEKOLAH DASAR ISLAM AL AZHAR 1', NULL, '1'),
(687, '522/II/B/YPI-SEK/1445.2024', '2024-02-16', 'LANGKAH LANGKAH PENILAIAN ASPEK REKAN SEJAWAT', 12, 18, 'KEPALA SEKRETARIAT YPI AL AZHAR', NULL, '1'),
(688, '319/II/E/YPIA-SDIA-1/1445.2024', '2024-02-19', 'PERMOHONAN', 12, 18, 'SEKOLAH DASAR ISLAM AL AZHAR 1', NULL, '1'),
(689, '038/c-10/UAI/II/2024', '2024-02-21', 'PEMBERITAHUAN TAGIHAN LISTRIK BULAN JANUARI 2024', 12, 18, 'UNIVERSITAS AL AZHAR INDONESIA', NULL, '1'),
(690, '144/IOI.4.YYS.AH/SMK.I/KN/2023-2024', '2024-02-21', 'PERMOHONAN PRAKTIK KERJA', 12, 19, 'YAYASAN AL HIKMAH JAKARTA', NULL, '1'),
(691, '010/YISC/II/2024', '2024-02-21', 'PERIZINAN RUANGAN KEGIATAN YISC AL   AZHAR', 12, 18, 'YISC AL AZHAR', NULL, '1'),
(692, '019/II/UPJ-YPIA/1445.2024', '2024-02-22', 'INFAQ BULANAN UPJ AL AZHAR BULAN JANUARI S.D. JUNI 2024', 12, 18, 'URUSAN PENYELENGGARAAN JENAZAH', NULL, '1'),
(693, '0174/B/SPPT/SDM-BP/II/2024', '2024-02-24', 'PERMOHONAN PINJAM AULA BUYA HAMKA', 12, 19, 'PT. BINTANG PELAJAR', NULL, '1'),
(694, 'KHUSUS', '2024-02-26', 'PERMOHONAN BANTUAN DANA', 12, 19, 'KETUA DKM MUSHOLLA AL AZHAR CIPADU', NULL, '1'),
(695, '0106/PNW-MI/II/2024', '2024-02-26', 'PENAWARAN JASA SHAMPOING  KARPET', 12, 19, 'PT. MATA INTAN', NULL, '1'),
(696, 'e-0002/LH.02.00', '2024-02-28', 'PERMOHONAN IJIN', 12, 19, 'Suku Dinas LH DKI Jakarta', NULL, '1'),
(697, '614/II/K2/YPIA.SMPIA-1/1445.2024', '2024-02-28', 'PERMOHONAN PEMAKAIAN AULA BUYA HAMKA', 12, 18, 'SEKOLAH MENENGAH PERTAMA ISLAM AL AZHAR 1', NULL, '1'),
(698, '016/YISC/II/2024', '2024-02-28', 'IZIN PENGGUNAAN LAPANGAN', 12, 18, 'YISC AL AZHAR', NULL, '1'),
(699, '015/YISC/II/2024', '2024-02-28', 'UNDANGAN', 12, 18, 'YISC AL AZHAR', NULL, '1'),
(700, '023/F-04.1/UAI/II/2024', '2024-03-01', 'SURAT KETERANGAN PENELITIAN', 12, 18, 'UNIVERSITAS AL AZHAR INDONESIA', NULL, '1'),
(701, '001/Converse/III/2024', '2024-03-04', 'Permohonan Kerjasama', 12, 19, 'Permohonan Kerjasama', NULL, '1'),
(702, '113/YPIA.TKIA19/II/\';1445.2024', '2024-03-05', 'PEMINJAMAN AULA', 12, 18, 'TKIA 19', NULL, '1'),
(703, '273/III/B/YPIA-SMAIA.3/1445.2024', '2024-03-05', 'PEMINJAMAN AULA', 12, 18, 'SMIA 3', NULL, '1'),
(704, '01/PAN/PUASA/DUTA ANAK/iL/2024', '2024-03-05', 'PERMOHONAN BANTUAN DANA', 12, 19, 'PONDOK PESANTREN TSAQOPAH', NULL, '1'),
(705, '02/JB.ASR/II/2024', '2024-03-05', 'PERMOHONAN DANA', 12, 19, 'JUMBAR BILIK AL ANSHOR', NULL, '1'),
(706, 'API(BG)0057/2024/MI', '2024-03-05', 'SAFARI RAMADHAN IMAM PALESTINA', 12, 19, 'AMAN PALESTINA', NULL, '1'),
(707, '001/SGF/MASJIDALAZHAR/I/2024', '2024-03-05', 'PERMOHONAN ACARA KAJIAN', 12, 19, 'FARREL ARDAVA', NULL, '1'),
(708, '348/III/E/YPIA-SDIA-1/1445.2024', '2024-03-05', 'PERMOHONAN', 12, 18, 'SDIA1', NULL, '1'),
(709, '349/III/E/YPIA-SDIA-1/1445.2024', '2024-03-06', 'PERMOHONAN', 12, 18, 'SEKOLAH DASAR ISLAM AL AZHAR 1', NULL, '1'),
(710, '350/III/E/YPIA-SDIA-1/1445.2024', '2024-03-06', 'PERMOHONAN', 12, 18, 'SEKOLAH DASAR ISLAM AL AZHAR 1', NULL, '1'),
(711, 'KHUSUS', '2024-03-07', 'PERMOHONAN', 12, 19, 'REUTERS NEWS & MEDIA', NULL, '1'),
(712, '023/YISC/III/2024', '2024-03-07', 'SURAT KETERANGAN', 12, 18, 'YISC AL AZHAR', NULL, '1'),
(713, '009/DJPM-SRT/III/24', '2024-03-07', 'TANGGAPAN SURAT', 12, 19, 'DJAKPRO', NULL, '1'),
(714, '003/QW/PROGRAM/III/2024', '2024-03-07', 'PENGGUNAAN GEDUNG', 12, 19, 'PT. ASTHA', NULL, '1'),
(715, 'KHUSUS', '2024-03-09', 'PENAWARAN', 12, 19, 'UD. JUL JOL', NULL, '1'),
(716, 'B.267/S/EKS/PW.DMI-DKI/III/2024', '2024-03-11', 'SURAT TUGAS', 12, 19, 'DEWAN MASJID INDONESIA', NULL, '1'),
(717, '47/k3tk/III/2024/1445', '2024-03-14', 'PEMINJAMAN AULA', 12, 18, 'K3TK', NULL, '1'),
(718, '204/AKMI/LEGAL/III/2024', '2024-03-14', 'PERMOHONAN IZIN TEMPAT', 12, 19, 'PT. ALIA', NULL, '1'),
(719, '004/FORSIPA/III/24', '2024-03-14', 'PERMOHONAN', 12, 18, 'FORSIPA', NULL, '1'),
(720, 'KHUSUS', '2024-03-14', 'PERMOHONAN PENGGUNAAN TEMPAT', 12, 19, 'sman 24 jakarta', NULL, '1'),
(721, '49/YPI-DIRDAKSOS/B/III/1445.2024', '2024-03-14', 'PROGRAM AMALIAH RAMADHAN 1445', 12, 18, 'DIRDAKSOS', NULL, '1'),
(722, 'KHUSUS', '2024-03-17', 'MENGISI AZAN', 12, 19, 'WORLD MOSQUE', NULL, '1'),
(723, 'KHUSUS', '2024-03-17', 'BANTUAN', 12, 19, 'ANNA YULIANTI', NULL, '1'),
(724, '119/PC/KB/II/2024', '2024-03-18', 'PROPOSAL BANTUAN', 12, 19, 'PERTUNI', NULL, '1'),
(725, '242/U/KEL-LAZHAR/III/1445.2024', '2024-03-18', 'UNDANGAN', 12, 18, 'AL AZHAR WAKAF', NULL, '1'),
(726, '004/PENGKOT/WBA-JAKSEL/III/2024', '2024-03-18', 'PERMOHONAN', 12, 19, 'IWBA', NULL, '1'),
(727, '206/B-07/UAI/III/2024', '2024-03-18', 'PERMOHONAN TAKJIL', 12, 18, 'UNIVERSITAS AL AZHAR INDONESIA', NULL, '1'),
(728, '149/PIA/04/2024', '2024-03-18', 'PERMOHONAN BANTUAN DANA', 12, 18, 'PIA', NULL, '1'),
(729, '010/RBA/03-2024', '2024-03-19', 'IZIN KERJASAMA', 12, 19, 'ARRAYYAN', NULL, '1'),
(730, '055/C-10/UAI/III/2024', '2024-03-19', 'TAGIHAN', 12, 18, 'UNIVERSITAS AL AZHAR INDONESIA', NULL, '1'),
(731, '003/YPD-ECTC/III/24', '2024-03-20', 'IZIN SEBAR AMLPOP', 12, 19, 'YAYASAN PANTI ASUHAN YATIM', NULL, '1'),
(732, '315/DPP.FBN/P.III/2024', '2024-03-20', 'CERAMAH MOTIVASI', 12, 19, 'FORUM KOMUNIKASI', NULL, '1'),
(733, '518/PUSPEM.RRI/X.HM.01.02/03/2024', '2024-03-21', 'PERMOHONAN', 12, 19, 'RRI', NULL, '1'),
(734, '010/i/c/ypia-p/1445.2024', '2024-03-22', 'SURAT PERINTAH KERJA', 12, 18, 'YPI AL AZHAR', NULL, '1'),
(735, '324/S-EKA/SBI-SMA/III/2024', '2024-03-25', 'PERMOHONAN', 12, 19, 'SMA LANJUTAN', NULL, '1'),
(736, 'KHUSUS', '2024-03-27', 'PERMOHONAN', 12, 19, 'PANITIA PEMBANGUNAN', NULL, '1'),
(737, 'KHUSUS', '2024-03-29', 'PERMOHONAN PINJAM AULA BUYA HAMKA', 12, 19, 'SMAN', NULL, '1'),
(738, 'KHUSUS', '2024-03-30', 'PERMOHONAN', 12, 19, 'jamaah subuh', NULL, '1'),
(739, '013/DJPM-SRT/IV/24', '2024-04-04', 'TANGGAPAN SURAT', 12, 19, 'DJAKPRO', NULL, '1'),
(740, '021/TAA/IV/2024', '2024-04-06', 'OPERASIONAL PARKIR', 12, 18, 'TANMIYAH AL AZHAR', NULL, '1'),
(741, '370/IV/E/YPIA-SDIA-1/1445.2024', '2024-04-23', 'PERMOHONAN', 12, 18, 'SEKOLAH DASAR ISLAM AL AZHAR 1', NULL, '1'),
(742, '680/IVK2/YPIA.SMPIA-1/1445.2023', '2024-04-23', 'PERMOHONAN', 12, 18, 'SEKOLAH MENENGAH PERTAMA ISLAM AL AZHAR 1', NULL, '1'),
(743, '008/FORSIPA/IV/24', '2024-04-24', 'UNDANGAN', 12, 18, 'FORSIPA', NULL, '1'),
(744, '55/IV/B/YPIA-HUMAS/1445.2024', '2024-04-24', 'PERMOHONAN', 12, 18, 'HUMAS', NULL, '1'),
(745, '1624/IV/B/YPIA-DIR.DIKDASMEN/1445/2024', '2024-04-30', 'PERMOHONAN PINJAM AULA BUYA HAMKA', 12, 18, 'KEPALA  DIREKTORAT DIKDASMEN YPI AL AZHAR', NULL, '1'),
(746, '1646/IV/B/DIR.DIKDASMEN-YPIA/1445.2024', '2024-05-02', 'PERMOHONAN IZIN TEMPAT', 12, 18, 'KEPALA  DIREKTORAT DIKDASMEN YPI AL AZHAR', NULL, '1'),
(747, '387/V/E/YPIA-SDIA-1/1445.2024', '2024-05-02', 'PERMOHONAN PINJAM AULA BUYA HAMKA', 12, 18, 'SEKOLAH DASAR ISLAM AL AZHAR 1', NULL, '1'),
(748, '382/V/E/YPIA-SDIA-1/1445.2024', '2024-05-02', 'PERMOHONAN', 12, 18, 'SEKOLAH DASAR ISLAM AL AZHAR 1', NULL, '1'),
(749, '003/STUDEKS/HIMARS FATHIRISTA BEM FT-UMJ/V/2024', '2024-05-03', 'PERMOHONAN', 12, 19, 'UNIVERSITAS MUHAMMADIYAH JAKARTA', NULL, '1'),
(750, '062/YISC/V/2024', '2024-05-06', 'KEGIATAN DAKWAH YISC AL AZHAR', 12, 18, 'YISC AL AZHAR', NULL, '1'),
(752, '065/YISC/V/2024', '2024-05-11', 'PERMOHONAN', 12, 18, 'YISC AL AZHAR', NULL, '1'),
(753, 'KHUSUS', '2024-05-11', 'PERMOHONAN', 12, 18, 'TUTIK', NULL, '1'),
(754, 'KHUSUS', '2024-05-17', 'PERMOHONAN', 12, 19, 'HOLIDAY MUSLIM', NULL, '1'),
(755, '028/TAA/V/2024', '2024-05-17', 'PERMOHONAN', 12, 18, 'TANMIYAH AL AZHAR', NULL, '1'),
(756, '267/V/YPIA-KBIHU-A/1445.2024', '2024-05-17', 'PEMIMJAMAN RUANG KELAS', 12, 18, 'KEPALA KBIH AL AZHAR', NULL, '1'),
(757, '106/IM-EXT/FUNDSHIP/V/1445.2024', '2024-05-17', 'PERMOHONAN', 12, 18, 'LEMBAGA AMIL ZAKAT AL AZHAR', NULL, '1'),
(758, '118/SL262/PP/HY-S/LMP/V2024', '2024-05-20', 'SURAT PERPANJANGAN HARGA', 12, 19, 'PT. LOUSERINDO MEGAH PERMAI', NULL, '1'),
(759, 'KHUSUS', '2024-05-20', 'SURAT PENAWARAN HARGA', 12, 19, 'CV. MITRA BISNIS SOLUTION', NULL, '1'),
(760, '107/YISC/V/2024', '2024-05-25', 'KEGIATAN DAKWAH', 12, 18, 'YISC AL AZHAR', NULL, '1'),
(761, '097/YISC/V/2024', '2024-05-25', 'KEGIATAN KEPOIN ANGDAS', 12, 18, 'YISC AL AZHAR', NULL, '1'),
(762, '273/V/YPIA/KBIHU-A/1445.2024', '2024-05-28', 'IZIN PENGGUNAAN RUANG UTAMA', 12, 18, 'KELOMPOK BIMBINGAN IBADAH HAJI DAN UMRAH', NULL, '1'),
(763, '109/YISC/V/2024', '2024-05-28', 'PERMOHONAN BANTUAN DANA KEGIATAN', 12, 18, 'YISC AL AZHAR', NULL, '1'),
(764, '504/U/DIR/LAZHAR/V/1445.2024', '2024-05-28', 'UNDANGAN KEGIATAN', 12, 18, 'KEPALA LAZWAF AL AZHAR', NULL, '1'),
(765, '076/HC-HIJUP/SPP/V/2024', '2024-05-29', 'PERMOHONAN', 12, 19, 'PT.HIJUP', NULL, '1'),
(766, '078/EXT-PANITIAQURBAN/BANOM-HSY/V/24', '2024-06-01', 'SURAT KERJASAMA KOLABORASI IDUL  ADHA', 12, 19, 'HIPMI SYARIAH', NULL, '1'),
(767, '26.CII/SPK.MKT/307/VI/2024', '2024-06-04', 'PEMBERIAN DONASI WATER PURIFER', 12, 19, 'PT.COWAY INTERNASIONAL INDONESIA', NULL, '1'),
(768, 'KHUSUS', '2024-06-07', 'PERMOHONAN CUTI', 12, 18, 'H. MUKHTAR IBNU', NULL, '1'),
(769, 'KHUSUS', '2024-06-13', 'PERMOHONAN SPACE PEMASANGAN BANNER DAN SPANDUK', 12, 19, 'PANITIA PEMBANGUNAN MASJID', NULL, '1'),
(770, '041/PAC/MST/V/2024', '2024-06-13', 'PENAWARAN PENGADAAN AC', 12, 19, 'PENAWARAN PENGADAAN AC', NULL, '1'),
(771, '01/VI/MT RABU& JUMAT/2024', '2024-06-13', 'PENGAJUAN SUSUNAN PENGURUS', 12, 18, 'MAJELIS TAKLIM RABU PAGI', NULL, '1'),
(772, '01/IV/UNIT YATIM DHUAFA/2024', '2024-06-13', 'PENGAJUAN SUSUNAN PENGURUS', 12, 18, 'SEKSI SANTUNAN ANAK ASUH YATIM-DHUFA', NULL, '1'),
(773, 'KHUSUS', '2024-06-14', 'PERMOHONAN CUTI', 12, 18, 'Januar Yazid', NULL, '1'),
(774, '103/IM-Ext/Program /VI/ 1445.2024', '2024-06-27', 'PERMOHONAN PEMBANGUNAN TENDA LAYANAN MUSTAHIK', 12, 18, 'LAZ AL AZHAR', NULL, '1'),
(775, 'KHUSUS', '2024-06-27', 'PERMOHONAN SEWA GEDUNG ABH', 12, 19, 'AHIEB REBORN OFFICIAL', NULL, '1'),
(776, 'KHUSUS', '2024-06-27', 'PENGUNDURAN DIRI', 12, 18, 'RINO FANORATI', NULL, '1'),
(777, '444/VI/E/YPIA-SDIA-1/1445.2024', '2024-07-01', 'PERMOHONAN', 12, 18, 'SEKOLAH DASAR ISLAM AL AZHAR 1', NULL, '1'),
(778, '002/VIII/K2/YPIA.SMPIA-1/1445.2024', '2024-07-02', 'PERMOHONAN', 12, 18, 'SEKOLAH MENENGAH PERTAMA ISLAM AL AZHAR 1', NULL, '1'),
(779, 'KHUSUS', '2024-07-03', 'PROPOSAL KHUTBAHUL ARSY 2024', 12, 19, 'PONDOK MODERN ASSALAM', NULL, '1'),
(780, '649/U/DIR/LAZHAR/VII/1445.2024', '2024-07-03', 'PERMOHONAN PEMINJAMAN ABH', 12, 18, 'AL AZHAR WAKAF', NULL, '1'),
(781, 'KHUSUS', '2024-07-04', 'PENAWARAN', 12, 19, 'PT.COWAY INTERNATIONAL', NULL, '1'),
(782, '453/VII/E/YPIA-SDIA-1/1446/2024', '2024-07-09', 'PERMOHONAN', 12, 18, 'SEKOLAH DASAR ISLAM AL AZHAR 1', NULL, '1'),
(783, '152/IM-GM/FUNDSHIP/VII/1446.2024', '2024-07-09', 'PERMOHONAN', 12, 18, 'LAZ AL AZHAR', NULL, '1'),
(784, '1/VII/E/YPIA-SDIA-1/1446.2024', '2024-07-10', 'PERMOHONAN', 12, 18, 'SEKOLAH DASAR ISLAM AL AZHAR 1', NULL, '1'),
(785, '431/RPR/SR/LMP/VII/2024', '2024-07-10', 'PENAWARAN HARGA', 12, 19, 'PT. LOUSERINDO MEGAH PERMAI', NULL, '1'),
(786, '242/R/-01/UAI/VII/2024', '2024-07-11', 'PERMOHONAN', 12, 18, 'UNIVERSITAS AL AZHAR INDONESIA', NULL, '1'),
(787, '022/VII/K2/YPI.SMPIA-1/1445.2024', '2024-07-11', 'PERMOHONAN', 12, 18, 'SEKOLAH MENENGAH PERTAMA ISLAM AL AZHAR 1', NULL, '1'),
(788, 'KHUSUS', '2024-07-15', 'PERMOHONAN', 12, 18, 'muamar raihan', NULL, '1'),
(789, '395/B-07/UAI/VII/2024', '2024-07-15', 'PERMOHONAN', 12, 18, 'UNIVERSITAS AL AZHAR INDONESIA', NULL, '1'),
(790, '090/PER/JSIT/VII/2024', '2024-07-15', 'PERMOHONAN TEMPAT', 12, 19, 'JARINGAN SEKOLAH ISLAM TERPADU INDONESIA', NULL, '1'),
(791, '155/YISC/VII/2024', '2024-07-17', 'PERMOHONAN IZIN TEMPAT', 12, 18, 'YISC AL AZHAR', NULL, '1'),
(792, '1141/IMK.MKT/VII/2024', '2024-07-18', 'FASILITAS LAYANAN PENGELOLAAN EV PARKING SPOTS', 12, 19, 'PT. ISIDAYA MITRA KUALIVA', NULL, '1'),
(793, '21/VII/E/YPIA-SDIA-1/1446.2024', '2024-07-20', 'PERMOHONAN', 12, 18, 'SEKOLAH DASAR ISLAM AL AZHAR 1', NULL, '1'),
(794, '61/VII/A/YPIA-SMAIA-3/1446.2024', '2024-07-22', 'PEMINJAMAN LAPANGAN HIJAU', 12, 18, 'SEKOLAH MENENGAH ATAS ISLAM AL AZHAR 3', NULL, '1'),
(795, '156/YISC/VII/2024', '2024-07-23', 'PERMOHONAN IZIN', 12, 18, 'YISC AL AZHAR', NULL, '1'),
(796, '168/YISC/VII/2024', '2024-07-24', 'PERMOHONAN PEMINJAMAN BARANG', 12, 18, 'YISC AL AZHAR', NULL, '1'),
(797, '161/YISC/VII/2024', '2024-07-24', 'PERMOHONAN', 12, 18, 'YISC AL AZHAR', NULL, '1'),
(798, 'KHUSUS', '2024-07-24', 'PERMOHONAN PEMINJAMAN KURSI DAN LAPANGAN', 12, 18, 'PANITIA HUT RI KE 79 RI', NULL, '1'),
(799, 'KHUSUS', '2024-07-29', 'PENAWARAN HARGA', 12, 19, 'INDOGUNA AL MUNIUM', NULL, '1'),
(800, 'KHUSUS', '2024-07-29', 'PENAWARAN HARGA', 12, 19, 'INDOGUNA AL MUNIUM', NULL, '1'),
(801, '0112/VIII/K3/YPIA-SMAIA1/1446.2024', '2024-08-01', 'PEMAKAIAN LAPANGAN HIJAU', 12, 18, 'SEKOLAH MENENGAH ATAS ISLAM AL AZHAR 1', NULL, '1'),
(802, '315/KOP-SAA/VIII/2024', '2024-08-01', 'PEMBERITAHUAN', 12, 18, 'KOPERASI SYARIAH AL AZHAR', NULL, '1'),
(803, '315/KOP-SAA/VIII/2024', '2024-08-01', 'PEMBERITAHUAN', 12, 18, 'KOPERASI SYARIAH AL AZHAR', NULL, '1'),
(804, '01/VII/OSIS.SMAIA1/1446.2024', '2024-08-02', 'PERMOHONAN IZIN PENGGUNAAN LAPANGAN', 12, 18, 'SEKOLAH MENENGAH ATAS ISLAM AL AZHAR 1', NULL, '1'),
(805, '059/MES/VII/2024', '2024-08-03', 'PEMINJAMAN RUANGAN DAN SARANA', 12, 19, 'MASYARAKAT EKONOMI SYARIAH', NULL, '1'),
(806, 'KHUSUS', '2024-08-03', 'PERMOHONAN PINJAM AULA BUYA HAMKA', 12, 19, 'TREETAN EXPO 2024', NULL, '1'),
(807, '002/PR-DKM-HI/VII/2024', '2024-08-05', 'PERMOHONAN GELAR AMAL JUMAT', 12, 19, 'DKM HIDAYATUL IMAN', NULL, '1'),
(808, 'KHUSUS', '2024-08-06', 'PENAWARAN HARGA', 12, 19, 'INDOGUNA AL MUNIUM', NULL, '1'),
(809, 'KHUSUS', '2024-08-06', 'PENAWARAN HARGA', 12, 19, 'INDOGUNA AL MUNIUM', NULL, '1'),
(810, 'KHUSUS', '2024-08-06', 'PENAWARAN HARGA', 12, 19, 'INDOGUNA AL MUNIUM', NULL, '1'),
(811, '81/VIII/A/YPIA-SMAIA-3/1446/2024', '2024-08-06', 'PEMINJAMAN LAPANGAN HIJAU', 12, 18, 'SEKOLAH MENENGAH ATAS ISLAM AL AZHAR 3', NULL, '1'),
(812, '017/PPTK/MI/VII/2024', '2024-08-06', 'PEMBERITAHUAN', 12, 19, 'PT. MATA INTAN', NULL, '1'),
(813, 'KHUSUS', '2024-08-06', 'PERMOHONAN CUTI', 12, 18, 'DONARSI YOSIANTO', NULL, '1'),
(814, 'B-140/DP-P XI/VII/2024', '2024-08-07', 'PERMOHONAN FASILITAS TEMPAT', 12, 19, 'MAJELIS ULAMA INDONESIA DKI JAKARTA', NULL, '1'),
(815, '42/VIII/E/YPIA-SDIA-1/1446/2024', '2024-08-08', 'PERMOHONAN', 12, 18, 'SEKOLAH DASAR ISLAM AL AZHAR 1', NULL, '1'),
(816, '44/VIII/E/YPIA-SDIA-1/1446.2024', '2024-08-13', 'PERMOHONAN', 12, 18, 'SEKOLAH DASAR ISLAM AL AZHAR 1', NULL, '1'),
(817, '469/B-07/UAI/VIII/2024', '2024-08-13', 'PERMOHONAN', 12, 18, 'UNIVERSITAS AL AZHAR INDONESIA', NULL, '1'),
(818, '180/YISC/VIII/2024', '2024-08-15', 'PERMOHONAN IZIN KEGIATAN KAJIAN', 12, 18, 'YISC AL AZHAR', NULL, '1'),
(819, '0110/VIII/K3/YPIA.SMAIA1/1446.2024', '2024-08-15', 'PERMOHONAN PINJAM AULA BUYA HAMKA', 12, 18, 'SEKOLAH MENENGAH ATAS ISLAM AL AZHAR 1', NULL, '1'),
(820, '2298/VIII/B/YPIA-SEK/1446.2024', '2024-08-15', 'PEMBERITAHUAN MASA PURNABAKTI', 12, 18, 'KEPALA BAGIAN KEPEGAWAIAN', NULL, '1'),
(821, '082/08/JAM.SDIA-A/2024', '2024-08-19', 'PERMOHONAN', 12, 18, 'JAMIYYAH SEKOLAH DASAR ISLAM AL AZHAR 01', NULL, '1'),
(822, '071/MES/VIII/2024', '2024-08-19', 'PEMBERITAHUAN', 12, 19, 'MES DKI JAKARTA', NULL, '1'),
(823, 'KHUSUS', '2024-08-19', 'PENAWARAN HARGA', 12, 19, 'NOPI', NULL, '1'),
(824, '003/08/FORKOM-1/2024', '2024-08-19', 'PERMOHONAN', 12, 18, 'FORUM KOMUNIKASI  JAMIYYAH', NULL, '1'),
(825, '004/08/FORKOM-1/2024', '2024-08-19', 'PERMOHONAN PERIZINAN', 12, 18, 'FORUM KOMUNIKASI  JAMIYYAH', NULL, '1'),
(826, '003/pkkmb/uai/viii/2024', '2024-08-20', 'PEMINJAMAN AULA DAN LAPANGAN HIJAU', 12, 18, 'UNIVERSITAS AL AZHAR INDONESIA', NULL, '1'),
(827, '004/PKKMB/UAI/VIII/2024', '2024-08-20', 'PERMOHONAN AL QUR\'AN', 12, 18, 'UNIVERSITAS AL AZHAR INDONESIA', NULL, '1'),
(828, '242/R-01/UAI/VII/2024', '2024-08-20', 'PERMOHONAN IZIN PENGGUNAAN RUANG UTAMA MASJID', 12, 18, 'UNIVERSITAS AL AZHAR INDONESIA', NULL, '1'),
(829, '114/F-07/UAI/VIII/2024', '2024-08-20', 'PERMOHONAN PEMINJAMAN', 12, 18, 'UNIVERSITAS AL AZHAR INDONESIA', NULL, '1'),
(830, '22/PANPEL/ARI-BP/VIII/2024', '2024-08-20', 'PERMOHONAN', 12, 19, 'ALIANSI RAKYAT INDONESIA BELA PALESTINA', NULL, '1'),
(831, '186/YISC/VIII/2024', '2024-08-21', 'PERMOHONAN KEGIATAN YISC AL AZHAR', 12, 18, 'YISC AL AZHAR', NULL, '1'),
(832, '189/YISC/VIII/2024', '2024-08-21', 'PERMOHONAN IZIN', 12, 18, 'YISC AL AZHAR', NULL, '1'),
(833, '033/YPIA.TKIA19/VIII/1446.2024', '2024-08-22', 'PERMOHONAN PINJAM AULA BUYA HAMKA', 12, 18, 'TAMAN KANAK KANAK ISLAM AL AZHAR 19', NULL, '1'),
(834, '071/VIII/UPJ-YPIA/1446.2024', '2024-08-23', 'INFAQ BULANAN UPJ AL AZHAR BULAN JULI  S.D. DESEMBER  2024', 12, 18, 'URUSAN PENYELENGGARAAN JENAZAH', NULL, '1'),
(835, '14/VIII/JAMYY-SMAIA-1/1446.2024', '2024-08-23', 'IZIN BAZAR', 12, 18, 'JAMIYYAH SMA ISLAM AL AZHAR 1', NULL, '1'),
(836, '31/VIIII/2024', '2024-08-24', 'PENGAJUAN KERSAMA HANDLING TOUR', 12, 19, 'PT. SANTAFI SUKSES MANDIRI', NULL, '1');
INSERT INTO `tbl_transaksisurat` (`id_transaksisurat`, `no_transaksisurat`, `tgl_masuksurat`, `perihal`, `id_kategori`, `id_asalsurat`, `suratdari`, `disposisi`, `status`) VALUES
(837, 'KHUSUS', '2024-08-24', 'PERMOHONAN CUTI', 12, 18, 'RAKA MAULANA', NULL, '1'),
(838, '2669/VIII/B/YPIA-SEK/1446.2024', '2024-08-26', 'IZIN PENGGUNAAN AULA', 12, 18, 'KEPALA BAGIAN KEPEGAWAIAN', NULL, '1'),
(839, '195/B/CIF2024/KOMIK/UAI/VIII/2024', '2024-08-27', 'PENYEWAAN AULA BUYA HAMKA', 12, 18, 'UNIVERSITAS AL AZHAR INDONESIA', NULL, '1'),
(840, '170/IM-EXT/FUNDSHIP/XIII/1446/2024', '2024-08-29', 'PERMOHONAN GELAR SORBAN', 12, 18, 'LEMBAGA AMIL ZAKAT AL AZHAR', NULL, '1'),
(841, '2735/IX/YPI-SEK/1446.2024', '2024-09-04', 'PELAKSANAAN KERJA PEGAWAI', 12, 18, 'KEPALA SEKRETARIAT YPI AL AZHAR', NULL, '1'),
(842, '-', '2024-09-06', 'Peminjaman Ruang Kursus', 12, 18, 'Panitia PMB', NULL, '1'),
(843, '-', '2024-09-08', 'Kunjungan Al Azhar Mesir', 12, 19, 'Ustadz Luqman Hakim', NULL, '1'),
(844, '-', '2024-08-28', 'Permohonan Prakerin', 12, 19, 'SMK Kemala Bhayangkara', NULL, '1'),
(845, '-', '2024-09-11', 'PERMOHONAN CUTI', 12, 18, 'Sdr. Ahmad', NULL, '1'),
(846, '091/09/JAM.SDIA-1/2024', '2024-09-11', 'PERMOHONAN PEMAKAIAN AULA BUYA HAMKA', 12, 18, 'Jam\'iyyah SD Islam Al Azhar 1', NULL, '1'),
(847, '092/09/JAM.SDIA-1/2024', '2024-09-11', 'PERMOHONAN PEMAKAIAN AULA BUYA HAMKA', 12, 18, 'Jam\'iyyah SD Islam Al Azhar 1', NULL, '1'),
(849, '017/PKKMB/UAI/IX/2024', '2024-09-12', 'Pemberitahuan', 12, 18, 'UNIVERSITAS AL AZHAR INDONESIA', NULL, '1'),
(850, '027/PKKMB/UAI/IX/2024', '2024-09-13', 'Permohonan Plotting Parkir', 12, 18, 'UNIVERSITAS AL AZHAR INDONESIA', NULL, '1'),
(851, '003/AMM/IX/MAP/2024', '2024-09-14', 'Permohonan Izin Shooting', 12, 19, 'Merak Abadi Productions', NULL, '1'),
(852, '202/YISC/IX/2024', '2024-09-14', 'Kegiatan Dakwah YISC Al Azhar', 12, 18, 'YISC AL AZHAR', NULL, '1'),
(853, '204/YISC/IX/2024', '2024-09-14', 'Permohonan Kegiatan PAYISC', 12, 18, 'YISC AL AZHAR', NULL, '1'),
(854, '0364/PP/IX/MI/2024', '2024-09-18', 'Permohonan Perpanjangan SPK', 12, 19, 'PT. MATA INTAN', NULL, '1'),
(855, '153/VIII/B/YPIA-SMAIA.3/1446.2024', '2024-09-18', 'Perizinan', 12, 18, 'SMA Islam Al Azhar 3 Keb. Baru', NULL, '1'),
(856, 'B.431/Un.09/VII.I/KS.02/10/2023', '2024-09-19', 'Permohonan Izin Penelitian Mahasiswa', 12, 19, 'UIN Raden Fatah Palembang', NULL, '1'),
(857, '2421/PD-PMI/HDD/VIII/2024', '2024-09-20', 'Ucapan Terima Kasih', 12, 19, 'PMI (Palang Merah Indonesia)', NULL, '1'),
(858, '208/YISC/IX/2024', '2024-09-21', 'PERMOHONAN KEGIATAN YISC AL AZHAR', 12, 18, 'YISC AL AZHAR', NULL, '1'),
(859, '213/IX/YPIA-MRAC/1446.2024', '2024-09-23', 'UNDANGAN', 12, 18, 'Masjid Raya Al Azhar Cikarang', NULL, '1'),
(860, '466/RPR/SR/LMP/VII/2024', '2024-09-26', 'PENAWARAN HARGA', 12, 19, 'PT. LOUSERINDO MEGAH PERMAI', NULL, '1'),
(861, '3000/IX/B/YPIA-Sek/1446.2024', '2024-09-26', 'Tanggapan Program Konsultasi Hukum Gratis', 12, 18, 'Sekretariat YPI Al Azhar', NULL, '1'),
(862, 'e-0002/LH.02.00', '2024-09-26', 'PERMOHONAN IJIN PENEMPATAN ALAT PEMANTAU KUALITAS UDARA', 12, 19, 'P KOTA ADMINISTRASI JAKARTA SELATAN', NULL, '1'),
(863, '179/IX/K4/YPIA.SMPIA-1/2024.1446', '2024-09-27', 'Permohonan Menjadi Juri ALPUS CUP 2024 (H. Agus Nur Qowim, SQ)', 12, 18, 'SMP Islam Al Azhar 1 Kebayoran Baru', NULL, '1'),
(864, '224/YISC/IX/2024', '2024-09-27', 'PERMOHONAN BANTUAN DANA KEGIATAN', 12, 18, 'YISC AL AZHAR', NULL, '1'),
(865, '3002/IX/C/YPIA-Sek/1446.2024', '2024-09-27', 'TEMBUSAN MUTASI AHMAD SAICHU', 12, 18, 'BAGIAN KEPEGAWAIAN YPI AL AZHAR', NULL, '1'),
(866, '926/IX/KEP/YPIA-Sek/1446.2024', '2024-09-27', 'TEMBUSAN MUTASI TUBAGUS SUMTANA', 12, 18, 'BAGIAN KEPEGAWAIAN YPI AL AZHAR', NULL, '1'),
(867, '111/APA-DKJ/9/2024', '2024-09-28', 'Permohonan Izin Tempat Acara dan Izin Kegiatan Sosial', 12, 19, 'Angkatan Putri Al Washliyah (APA)', NULL, '1'),
(868, '153/IX/B/YPIA-SMAIA.3/1446.2024', '2024-09-30', 'Izin Penggunaan Lahan Parkir Utara Masjid Agung Al Azhar', 12, 18, 'SEKOLAH MENENGAH ATAS ISLAM AL AZHAR 3', NULL, '1'),
(869, 'B-6333/Un.10.1/K/PP.00.09/9/2023', '2024-09-30', 'Permohonan Pra - Riset', 12, 19, 'KEMENAG RI UIN Wali Songo Semarang', NULL, '1'),
(870, '153/IX/B/YPIA-SMAIA.3/1446.2024', '2024-09-30', 'Peminjaman Cone Barrier', 12, 18, 'SEKOLAH MENENGAH ATAS ISLAM AL AZHAR 3', NULL, '1'),
(871, '658/IX/B/YPIA-Dir.Dikdasmen/1446.2024', '2024-10-03', 'Permohonan Peminjaman', 12, 18, 'Direktorat Dikdasmen YPI Al Azhar', NULL, '1'),
(872, '228/YISC/X/2024', '2024-10-04', 'Kegiatan Tafaqquh Fiddin - Pilkortan', 12, 18, 'YISC AL AZHAR', NULL, '1'),
(873, '23/X/JAMYY-SMAIA-1/1446.2024', '2024-10-08', 'Izin Pemakaian Masjid Agung Al Azhar', 12, 18, 'Jam\'iyyah SMA Islam Al Azhar 1', NULL, '1'),
(874, '001/AMI/SK/IX/1446.2024', '2024-10-09', 'PERMOHONAN PENGAJUAN STRUKTUR BARU', 12, 18, 'LEMBAGA MUHTADIN AL AZHAR', NULL, '1'),
(875, '211//K2/YPIA.SMPIA-1/1445.2024', '2024-10-11', 'Permohonan Izin Pemotretan Buku Tahunan Sekolah', 12, 18, 'SMP Islam Al Azhar 1 Kebayoran Baru', NULL, '1'),
(876, '211//K2/YPIA.SMPIA-1/1445.2024', '2024-10-11', 'Permohonan Izin Pemotretan Buku Tahunan Sekolah', 12, 18, 'SMP Islam Al Azhar 1 Kebayoran Baru', NULL, '1'),
(877, '190/LAZ-AA/FUND-CORP/X/1446.2024', '2024-10-14', 'UNDANGAN', 12, 18, 'LAZ AL AZHAR', NULL, '1'),
(878, '246/IFA-AWARD/VIII/2024', '2024-10-15', 'Undangan Nominasi Indonesia Fundraising Award 2024', 12, 19, 'Indonesia Fubdraising Award 2024', NULL, '1'),
(879, '07-10/ACL-AZR/2024', '2024-10-15', 'Izin Penggunaan Lapangan', 12, 19, 'PT. Armada Cipta Lestari', NULL, '1'),
(880, '745/X/B/YPIA-Dir.Dikdasmen/1446.2024', '2024-10-15', 'Undangan Kegiatan Manasik Haji', 12, 18, 'Direktorat', NULL, '1'),
(881, '8506/UD.02.01', '2024-10-17', 'Himbauan Pemanfaatan Hak Perbaikan Setoran Masa dan Pembetulan SPTPD PBJT Jasa Parkir', 13, 19, 'Badan Pendapatan Pajak Kebayoran Baru', NULL, '1'),
(882, '-', '2024-10-21', 'Penawaran Harga Karpet Aula', 12, 19, 'Haz Karpet', NULL, '1'),
(883, '249/YISC/X/2024', '2024-10-23', 'Permohonan Izin Kegiatan Kajian', 12, 18, 'YISC AL AZHAR', NULL, '1'),
(884, '36/X/JAMYY-SMAIA-1/1446.2024', '2024-10-23', 'Izin Bazar di Acara Kajian Dakwah', 12, 18, 'SMA Islam Al Azhar 1 Kebayoran Baru', NULL, '1'),
(885, '-', '2024-10-23', 'Permohonan Izin Shooting', 12, 19, 'ScreenPlay Sinema Film', NULL, '1'),
(886, '1429/KB.01.02', '2024-10-23', 'Permohonan Audiensi', 12, 19, 'Suku Dinas Kebudayaan Kota Adm. Jakarta Selatan', NULL, '1'),
(887, '276-K/VP-SO/MI/X/2024', '2024-10-23', 'Permohonan Kolaborasi Event Seminar Infertilitas', 12, 19, 'Morula IVf Indonesia', NULL, '1'),
(888, '252/YISC/X/2024', '2024-10-24', 'KEGIATAN DAKWAH YISC AL AZHAR', 12, 18, 'YISC AL AZHAR', NULL, '1'),
(889, '658/IX/B/YPIA-Dir.Dikdasmen/1446.2024', '2024-10-25', 'Surat Permohonan Peminjaman', 12, 18, 'Direktorat Dikdasmen YPI Al Azhar', NULL, '1'),
(890, '266/X/K2/YPIA.SMPIA-1/1446.2024', '2024-10-25', 'PERMOHONAN PEMAKAIAN AULA BUYA HAMKA', 12, 18, 'SMP Islam Al Azhar 1 Kebayoran Baru', NULL, '1'),
(891, '253/YISC/X/2024', '2024-10-25', 'Perizinan Kegiatan Donor Darah YISC Al Azhar', 12, 18, 'YISC AL AZHAR', NULL, '1'),
(892, 'e-0002/LH.02.00', '2024-10-25', 'PERMOHONAN IJIN PENEMPATAN ALAT PEMANTAU KUALITAS UDARA', 12, 19, 'SUKU DINAS LINGKUNGAN HIDUP JAKARTA SELATAN', NULL, '1'),
(893, '02.E3/020-E/YPPI/X/2024', '2024-10-31', 'Kunjungan Da\'i dan Imam Maldives', 12, 19, 'AQL (Yayasan Pusat Peradaban Islam)', NULL, '1'),
(894, '-', '2024-10-31', 'Proposal Super Camp', 12, 18, 'YISC AL AZHAR', NULL, '1'),
(895, '/10/JAM.SDIA-1/2024', '2024-10-31', 'Permohoan Izin', 13, 18, 'Jam\'iyyah SD Islam Al Azhar 1', NULL, '1'),
(896, '257/YISC/X/2024', '2024-10-31', 'Permohonan Pemateri Super Camp', 12, 18, 'YISC AL AZHAR', NULL, '1'),
(897, '723/B-07/UAI/X/2024', '2024-10-31', 'Peminjaman Ruang Utama Masjid Agung Al Azhar', 12, 18, 'UNIVERSITAS AL AZHAR INDONESIA', NULL, '1'),
(898, '304/X/K2/YPIA.SMPIA-1/1446.2024', '2024-10-31', 'Penggunaan Lapangan Hijau & Basket', 12, 18, 'SMP Islam Al Azhar 1 Kebayoran Baru', NULL, '1'),
(899, 'B-6333/Un.10.1/K/PP.00.09/9/2023', '2024-10-31', 'Pengantar Pra-Riset', 12, 19, 'KEMENAG RI UIN Wali Songo Semarang', NULL, '1'),
(900, '042/pa-10/GPMU/X/2024', '2024-11-01', 'Permohonan Audiensi', 12, 19, 'Gerakan Pemuda Muhajirin', NULL, '1'),
(901, '1063/S.Pm/DIR/LAZHAR/X/1446.2024', '2024-11-04', 'Permohonan Peminjaman Aula Buya Hamka', 12, 18, 'LAZWAF Al Azhar', NULL, '1'),
(902, '3383/XI/B/YPIA-Sek/1446.2024', '2024-11-05', 'Peminjaman Lapangan', 12, 18, 'Sekretariat YPI Al Azhar', NULL, '1'),
(903, '-', '2024-11-05', 'Daftar Hadir & Daftar Penerima Transport', 12, 18, 'PIA Al Azhar', NULL, '1'),
(904, 'MJAT.053/X/2024', '2024-11-06', 'Undangan Maulid Nabi Muhammad SAW', 12, 19, 'Yayasan Masjid Jami\' Attaqwa Sriwijaya', NULL, '1'),
(905, '-', '2024-11-08', 'Undangan', 12, 18, 'LAZWAF Al Azhar', NULL, '1'),
(906, '-', '2024-11-09', 'Permohonan Cuti', 12, 18, 'Sdri. Tutiek Syafi\'iyah Rohmani', NULL, '1'),
(907, '114/XI/B/YPIA-Dir.Keu/1446.2024', '2024-11-12', 'Konfirmasi Pengembalian Dana', 12, 18, 'Direktorat Keuangan', NULL, '1'),
(908, '034/FORSIPA/XI/24', '2024-11-12', 'Permohonan Penggunaan Aula Buya Hamka', 12, 18, 'FORSIPA', NULL, '1'),
(909, 'YPI/JAM-TKIA1/2024/11/26', '2024-11-12', 'Permohonan Fasilitas Kajian Akbar', 12, 18, 'Jami\'yyah TK Islam Al Azhar 1 Keb. Baru', NULL, '1'),
(910, '754/PROD-AP/XI/2024', '2024-11-13', 'Undangan Sebagai Juri Tamu pada Program Hafiz Indonesia', 12, 19, 'RCTI', NULL, '1'),
(911, '198/YPIA-Dirdaksos/B/XI/1446.2024', '2024-11-13', 'Undangan Pra Raker 2025', 12, 18, 'Direktorat Dakwah & Sosial YPI Al Azhar', NULL, '1'),
(912, '377/SI/YPKI-JKT/XII/24', '2024-11-13', 'Permohonan Izin Sosialisasi Kanker', 12, 19, 'Yayasan Pemerhati Kanker Indonesia', NULL, '1'),
(913, '-', '2024-11-13', 'Permohonan Anggaran November', 12, 18, 'Lembaga Muhtadin Al Azhar', NULL, '1'),
(914, '-', '2024-11-13', 'Permohonan Anggaran Desember', 12, 18, 'Lembaga Muhtadin Al Azhar', NULL, '1'),
(915, '107/IM-Ext/Fundship/V/1445.2024', '2024-11-14', 'Permohonan Gelar Sorban', 12, 18, 'LAZ AL AZHAR', NULL, '1'),
(916, '05/SPem/PB-MCMI/XI/2024', '2024-11-14', 'Permohonan Kerjasama Kegiatan', 12, 19, 'Pengurus Besar Masyarakat Cinta Masjid Indonesia', NULL, '1'),
(917, '12/SPSK/AYLI/XI/2024', '2024-11-15', 'Permohonan Penerbitan Surat Keputusan Pengurus AYLI', 12, 18, 'AYLI (Al Azhar Youth Leadership Institute)', NULL, '1'),
(918, '339/K2/YPIA.SMPIA-1/1446.2024', '2024-11-15', 'Permohonan Pemakaian Ruang Utama Masjid', 12, 18, 'SMP Islam Al Azhar 1 Kebayoran Baru', NULL, '1'),
(919, '3554/XI/B/YPIA-Sek/1446.2024', '2024-11-15', 'Peminjaman Lapangan', 12, 18, 'Sekretariat YPI Al Azhar', NULL, '1'),
(920, '421.2/51/SD-11crp/2024', '2024-11-18', 'Permohonan Bantuan Al Qur\'an', 12, 19, 'SDN 1 Cirompang - Lebak', NULL, '1'),
(922, '363/XI/B/YPIA-SMAIA.3/1446.2024', '2024-11-18', 'Permohonan Pemakaian Tempat', 12, 18, 'SMA Islam Al Azhar 3 Keb. Baru', NULL, '1'),
(923, '109/11/JAM.SDIA-1/2024', '2024-11-19', 'Permohonan Peminjaman Fasilitas', 12, 18, 'SD Islam Al Azhar 1 Keb. Baru', NULL, '1'),
(924, '413/IFA-AWARD/XI/2024', '2024-11-19', 'Penerahan Indonesia Fundrising Award 2024', 12, 19, 'Institut Fundraising Indonesia', NULL, '1'),
(925, '1190/KG.11.00', '2024-11-19', 'Pemutakhiran Data Objek', 12, 19, 'Dinas Kebudayaan DKI Jakarta', NULL, '1'),
(926, '814/B-07/UAI/XI/2024', '2024-11-20', 'Peminjaman Ruang Utama Masjid Agung Al Azhar', 12, 18, 'UNIVERSITAS AL AZHAR INDONESIA', NULL, '1'),
(927, 'B-09586E/F.5/PP0.09/11/2024', '2024-11-20', 'Permohonan Data / Wawancara', 12, 19, 'Fakultas Dakwah dan Ilmu Komunikasi UIN', NULL, '1'),
(928, '279/YISC/XI/2024', '2024-11-22', 'Kegiatan Dakwah YISC Al Azhar', 12, 18, 'YISC Al Azhar', NULL, '1'),
(929, '03/B/F-06.4/UAI/XI/2024', '2024-11-22', 'Rekomendasi', 12, 18, 'UNIVERSITAS AL AZHAR INDONESIA', NULL, '1'),
(930, 'e-0002/LH.02.00', '2024-11-25', 'PERMOHONAN IJIN PENEMPATAN ALAT PEMANTAU KUALITAS UDARA', 12, 19, 'Suku Dinas LH DKI Jakarta', NULL, '1'),
(931, '-', '2024-11-25', 'Lampiran Ijazah Discount ABH 23/02/2025 Pagi', 12, 19, 'Hana Hanifah', NULL, '1'),
(932, '0406/PNW-MI/XI/2024', '2024-11-25', 'Penawaran Jasa Shampoing Karpet', 12, 19, 'PT. Mata Intan', NULL, '1'),
(933, '13/SPD/AYLI/XI/2024', '2024-11-26', 'Permohonan Pelampiran Dokumen Akta Pendirian Masjid', 12, 18, 'Al Azhar Youth Leadership Institute (AYLI)', NULL, '1'),
(934, '14/SPSR/AYLI/XI/2024', '2024-11-26', 'Permohonan Surat Rekomendasi Pembukaan Rekening', 12, 18, 'Al Azhar Youth Leadership Institute (AYLI)', NULL, '1'),
(935, '-', '2024-11-29', 'Permohonan Cuti', 12, 18, 'Agus Soni Setiawan', NULL, '1'),
(936, '191/SP/E/INC/XI/2023', '2024-11-29', 'Permohonan Ijin', 12, 19, 'PT. Indonesia News Center (Inilah.com)', NULL, '1'),
(937, '341/XII/YPIA/KBIHU-A/1446.2024', '2024-12-03', 'Izin Penggunaan Lapangan Hijau Praktik Manasik Haji KBIHU Al Azhar', 12, 18, 'KBIHU (Kelompok Bimbingan Ibadah Haji dan Umrah)', NULL, '1'),
(938, '-', '2024-12-04', 'Permohonan Mushaf & Tafsir Al Qur\'an', 12, 19, 'SMPN Satu Atap 2 Bungbulang', NULL, '1'),
(939, '3690/XII/B/YPIA-Sek/1446.2024', '2024-12-04', 'Undangan Shalat Shubuh di Masjid Agung Al Azhar', 12, 18, 'Sekretariat', NULL, '1'),
(940, '0518/XII/K3/YPIA.SMAIA1/1446.2024', '2024-12-04', 'Pemakaian Lapangan Hijau', 12, 18, 'SMA Islam Al Azhar 1 Kebayoran Baru', NULL, '1'),
(941, 'S-007/PP/ASBD/12/2024', '2024-12-04', 'Pemakaian Lapangan Hijau & Bantuan Tenaga Kebersihan', 12, 18, 'ASBD (Al Azhar Seni Bela Diri)', NULL, '1'),
(942, '-', '2024-12-04', 'Permohonan Izin Kegiatan Pemasaran Mukena', 12, 19, 'PT. Cahaya Surga Hijab', NULL, '1'),
(943, '814/B-07/UAI/XI/2024', '2024-12-05', 'Peminjaman Ruang Utama Masjid Agung Al Azhar', 12, 18, 'UNIVERSITAS AL AZHAR INDONESIA', NULL, '1'),
(944, '075/KUTJ/12/24', '2024-12-05', 'Permohonan Izin Penggunaan Masjid Agung Al Azhar', 12, 19, 'The Jak Mania', NULL, '1'),
(945, '-', '2024-12-05', 'Permohonan Izin Tempat', 12, 18, 'FISIP Universitas Al Azhar Indonesia', NULL, '1'),
(947, '216/YPIA-Dirdaksos/B/XII/1446.2024', '2024-12-06', 'Pemberitahuan', 12, 18, 'Direktorat Dakwah & Sosial YPI Al Azhar', NULL, '1'),
(948, '209/IM-Ext/Fundship/XII/1446.2024', '2024-12-06', 'Permohonan Gelar Sorban', 12, 18, 'LAZ AL AZHAR', NULL, '1'),
(949, '52/XII/JAMYY-SMAIA-1/1446.2024', '2024-12-06', 'Izin Pemakaian', 12, 18, 'Jami\'iyyah SMA Islam Al Azhar 1', NULL, '1'),
(950, '-', '2024-12-11', 'Permohonan Cuti', 12, 18, 'Asep Komara', NULL, '1'),
(951, '004/AMI/SK/XII/1446.2024', '2024-12-14', 'Permohonan Anggaran Januari 2025', 12, 18, 'Lembaga Muhtadin Al Azhar', NULL, '1'),
(952, '301/YISC/XII/2024', '2024-12-18', 'Permohonan Bantuan Dana Kegiatan', 12, 18, 'YISC Al Azhar', NULL, '1'),
(953, '-', '2024-12-18', 'Permohonan Cuti', 12, 18, 'Dr. H. Agus Nur Qowim, SQ., M.Pd.I', NULL, '1'),
(954, '005/AMI/SK/XII/1446.2024', '2024-12-19', 'Pelaporan Kegiatan AMI 2024 & Rencana Program 2025', 12, 18, 'Lembaga Muhtadin Al Azhar', NULL, '1'),
(955, '-', '2024-12-23', 'Permohonan Cuti', 12, 18, 'Januar Yazid', NULL, '1'),
(956, '01/03.1.25/MA', '2025-01-03', 'Permohonan Pemakaian Ruang Utama Masjid', 12, 19, 'The Lightify Project', NULL, '1'),
(957, '001/R-01/E/UAI/I/2025', '2025-01-04', 'Permohonan Pemakaian Ruang Utama Masjid', 12, 18, 'UNIVERSITAS AL AZHAR INDONESIA', NULL, '1'),
(959, '-', '2025-01-08', 'Laporan Kehilangan Barang', 12, 18, 'Ustadz Muamar Raihan', NULL, '1'),
(960, '-', '2025-01-08', 'Permohonan Izin Wawancara', 12, 18, 'Universitas Al Azhar Indonesia (UAI)', NULL, '1'),
(961, '15/LT/LM/DF/XII/2024', '2025-01-11', 'Permohonan Ijin Kegiatan Shooting Film', 12, 19, 'Dapur Film Indonesia', NULL, '1'),
(962, '121/1/JAM.SDIA-1/2025', '2025-01-10', 'PERMOHONAN', 12, 18, 'JAMIYYAH SEKOLAH DASAR ISLAM AL AZHAR 01', NULL, '1'),
(963, '007/I/UPJ-YPIA/1446.2025', '2025-01-10', 'INFAQ BULANAN UPJ AL AZHAR', 12, 18, 'URUSAN PENYELENGGARAAN JENAZAH', NULL, '1'),
(964, '0016/I/B/YPIA-SeK/1446.2025', '2025-01-10', 'CUTI TAHUNAN A.N JANUAR YAZID', 12, 18, 'KEPALA BAGIAN KEPEGAWAIAN', NULL, '1'),
(965, '0042/I/B/YPIA-Sek/1446.2025', '2025-01-10', 'CUTI TAHUNAN A.N ASEP KOMARA', 12, 18, 'KEPALA BAGIAN KEPEGAWAIAN', NULL, '1'),
(966, '008/AMI/SK/I/1446.2025', '2025-01-10', 'PEMBAHASAN RENCANA PROGRAM AMI 2025', 12, 18, 'LEMBAGA MUHTADIN AL AZHAR', NULL, '1'),
(967, '-', '2025-01-13', 'Permohonan Pencairan Dana Kegiatan Majelis Taklim', 12, 18, 'MT. Senin Pagi', NULL, '1'),
(968, '105/PNW-MI/I/2025', '2025-01-15', 'Penawaran Harga', 12, 19, 'PT. MATA INTAN', NULL, '1'),
(969, '007/I/YPIA/KBIHU-A/1446.2025', '2025-01-15', 'Permohonan Pembacaan Doa', 12, 18, 'kbihu', NULL, '1'),
(970, '363/XII/YPIA/KBIHU-A/1446.2024', '2025-01-15', 'Undangan Pembukaan Manasik Haji', 12, 18, 'KBIHU', NULL, '1'),
(971, '0138/I/YPIA-Sek/1446.2025', '2025-01-15', 'Pemberitahuan Pertandingan Milad ke-73', 12, 18, 'Sekretariat YPI Al Azhar', NULL, '1'),
(972, '0167/I/B/YPIA-Sek/1446.2025', '2025-01-15', 'Cuti Bersama Tahun Baru Imlek', 12, 18, 'Sekretariat YPI Al Azhar', NULL, '1'),
(973, '0106/PNW-MI/I/2025', '2025-01-15', 'Penawaran Jasa Pembersihan Tangga', 12, 19, 'PT. MATA INTAN', NULL, '1'),
(974, '-', '2025-01-17', 'Permohonan Izin Berkunjung (Tour)', 12, 19, 'Walk Indies', NULL, '1'),
(975, '11/YPIA-Dirdaksos/B/I/1446.2025', '2025-01-16', 'Undangan', 12, 18, 'Direktorat Dakwah & Sosial YPI Al Azhar', NULL, '1'),
(976, '12/YPIA-Dirdaksos/B/I/1446.2025', '2025-01-16', 'Undangan', 12, 18, 'Direktorat Dakwah & Sosial YPI Al Azhar', NULL, '1'),
(977, '-', '2025-01-20', 'Gerakan Masjid Bersih', 12, 19, 'Gerakan Masjid Bersih', NULL, '1'),
(978, '009//AMI/SK/I/1446.2025', '2025-01-20', 'Permohonan Anggaran Biaya bulan Februari 2025', 12, 18, 'Lembaga Muhtadin Al Azhar', NULL, '1'),
(979, '006/Per.cer/DKMJ.AlBarkah/I/2025', '2025-01-20', 'Permohonan Seperangkat Alat Marawis', 12, 19, 'Masjid Jami Al Barkah (UP Dr. H. Zahruddin )', NULL, '1'),
(980, 'AIH/01/2025/01', '2025-01-20', 'Permohonan Izin Penyelenggraaan Maulid Nabi Muhammad SAW', 12, 19, 'Al Husna Community', NULL, '1'),
(981, '005/DKM-NI/I/2025', '2025-01-20', 'Permohonan Pengajuan Al Qur\'an', 12, 19, 'DKM Nurul Ihsan', NULL, '1'),
(982, '033/YPIA-KB-TKIA-24/0/I/1446.2025', '2025-01-21', 'Permohonan Izin', 12, 18, 'KB TKIA 24', NULL, '1'),
(983, '555/I/K2/YPIA.SMPIA-1/1446.2025', '2025-01-22', 'Permohonan Pemakaian Aula Buya Hamka', 12, 18, 'SMP', NULL, '1'),
(984, '-', '2025-01-22', 'Permohonan Izin Area', 12, 19, 'KURMA (Ming Media Promotion)', NULL, '1'),
(985, '-', '2025-01-22', 'Permohonan Izin Penempatan Alat', 12, 19, 'Stick Vend', NULL, '1'),
(986, '-', '2025-01-22', 'Permohonan Izin Penempatan Alat Pengisian Baterai', 12, 19, 'Go Cas', NULL, '1'),
(987, '15/SPD/AYLI/II/2025', '2025-01-23', 'Permohonan Bantuan Dana', 12, 18, 'AYLI (Al Azhar Youth Leadership Institute)', NULL, '1'),
(988, '033/LAZ-AA/FUND-CORP/I/1446.2025', '2025-01-23', 'Undangan', 12, 18, 'LAZWAF Al Azhar', NULL, '1'),
(989, '009/YISC/X/2025', '2025-01-30', 'Permohonan Izin Kajian', 12, 18, 'YISC AL AZHAR', NULL, '1'),
(990, '010/YISC/I/2025', '2025-01-30', 'Permohonan Sambutan Maperaba', 12, 18, 'YISC AL AZHAR', NULL, '1'),
(991, '-', '2025-01-30', 'Permohonan Kerja', 12, 19, 'GRAB', NULL, '1'),
(992, '3546/LH.02.00', '2025-01-31', 'Permohonan Ijin Penempatan Alat Pemantau Kualitas Udara', 12, 19, 'Suku Dinas Lingkungan Hidup DKI Jakarta', NULL, '1'),
(993, '587/I/K2/YPIA.SMPIA-1/1446.2025', '2025-01-31', 'Permohonan Pemakaian Aula Buya Hamka', 12, 18, 'SMP Islam Al Azhar 1 Kebayoran Baru', NULL, '1'),
(994, '0246/II/B/YPIA-Sek/1446.2025', '2025-02-03', 'Ketentuan Kerja Dan Libur Ramadhan & Idul Fitri 1446 H', 12, 18, 'Sekretariat YPI Al Azhar', NULL, '1'),
(995, '-', '2025-02-05', 'Permohonan Peminjaman Alat', 12, 18, 'HUMAS YPI Al Azhar', NULL, '1'),
(996, '23/B/YPIA-Dirdaksos/B/II/1446.2025', '2025-02-06', 'Undangan Silaturahmi dan Pembinaan', 12, 18, 'Direktorat Dakwah & Sosial YPI Al Azhar', NULL, '1'),
(997, '23/B/YPIA-Dirdaksos/B/II/1446.2025', '2025-02-06', 'Undangan Silaturahmi dan Pembinaan', 12, 18, 'Direktorat Dakwah & Sosial YPI Al Azhar', NULL, '1'),
(998, '424/PM.02.01/EKST/II/2025', '2025-02-07', 'Permohonan Izin Pembongkaran dan Penarikan Unit Drinking Water', 12, 19, 'PAM Jaya', NULL, '1'),
(999, '0265/I/YPIA-Sek/1446.2025', '2025-02-08', 'Pemberitahuan Lomba Optimasi Website', 12, 18, 'Sekretariat YPI Al Azhar', NULL, '1'),
(1000, '269/II/e/YPIA-SDIA-1/1446.2025', '2025-02-10', 'Permohonan', 12, 18, 'SD Islam Al Azhar 1 Keb. Baru', NULL, '1'),
(1001, '27/YPIA-Dirdaksos/B/II/1446.2025', '2025-02-12', 'Lomba Optimasi Website', 12, 18, 'Direktorat Dakwah & Sosial YPI Al Azhar', NULL, '1'),
(1002, '27/5/DPU-DLK/Srt/B', '2025-02-12', 'Penggunaan Lahan Parkir', 12, 19, 'Bank Indonesia (BI)', NULL, '1'),
(1003, '-', '2025-02-14', 'Permohonan Bantuan Dana Kegiatan Ramadhan', 12, 19, 'Mushala Al Azhar Cipadu', NULL, '1'),
(1004, '-', '2025-02-14', 'Permohonan Cuti', 12, 18, 'H. Ruslin Abdurrahman', NULL, '1'),
(1005, '096/R/E/UAI/II/2025', '2025-02-17', 'Permohonan Pemakaian Lapangan Hijau', 12, 18, 'UNIVERSITAS AL AZHAR INDONESIA', NULL, '1'),
(1006, '22/YPIA-Dirdaksos/B/II/1446.2025', '2025-02-17', 'Surat Pemberitahuan', 12, 18, 'Direktorat Dakwah & Sosial YPI Al Azhar', NULL, '1'),
(1007, '011/II/C/YPIA-Sek/1446.2025', '2025-02-17', 'Surat Perintah Kerja', 12, 18, 'Sekretariat YPI Al Azhar', NULL, '1'),
(1008, '0455/II/B/YPIA-Sek/1446.2025', '2025-02-18', 'Pemberitahuan Masa Purnabakti', 12, 18, 'Bagian Kepegawaian YPI Al Azhar', NULL, '1'),
(1009, '087/KOP-SAA/II/2025', '2025-02-18', 'Undangan Perwakilan Anggota', 12, 18, 'KOPERASI SYARIAH AL AZHAR', NULL, '1'),
(1010, '1010', '2025-02-24', 'Permohonan Pemakaian Tempat', 12, 19, 'Squad', NULL, '1'),
(1011, '186/S.Pm/DIR/LAZHAR/II/1446.2025', '2025-02-24', 'Permohonan Peminjaman Ruangan', 12, 18, 'LAZ AL AZHAR', NULL, '1'),
(1012, '3546', '2025-02-25', 'PERMOHONAN IJIN PENEMPATAN ALAT PEMANTAU KUALITAS UDARA', 12, 19, 'Suku Dinas Kebudayaan Kota Adm. Jakarta Selatan', NULL, '1'),
(1013, '73/SO.02.00', '2025-02-26', 'Undangan', 12, 19, 'Camat Kecamatan Kebayoran Baru', NULL, '1'),
(1014, '29/K3TK/II/2025/1446', '2025-02-26', 'Permohonan Peminjaman Aula', 12, 18, 'Kelompok Kerja Kepala Taman Kanak-Kanak (K3TK)', NULL, '1'),
(1015, '-', '2025-03-06', 'Permohonan Membaca Al Qur\'an', 12, 18, 'Panitia Milad Ke-73 YPI Al Azhar', NULL, '1'),
(1016, '012/AMI/SK/II/1446.2025', '2025-03-05', 'PERMOHONAN PEMINJAMAN RUANG UTAMA MASJID AGUNG AL AZHAR', 12, 18, 'Lembaga Muhtadin Al Azhar', NULL, '1'),
(1017, '664/PU.03.03', '2025-03-05', 'Tindak Lanjut Aduan Masyarakat', 13, 19, 'Camat Kebon Jeruk, Jakarta Barat', NULL, '1'),
(1018, '175/PIA/03/2025', '2025-03-06', 'Bantuan THR Guru PIA', 12, 18, 'PIA Al Azhar', NULL, '1'),
(1019, '02/CRR-PBZF/III/2025', '2025-03-07', 'Permohonan Sebagai Supllier Beras Zakat Fitrah', 12, 19, 'CV Rochman Rochim', NULL, '1'),
(1020, '-', '2025-03-07', 'Permohonan Hadiah Idul Fitri', 12, 18, 'MT', NULL, '1'),
(1021, '-', '2025-03-07', 'Permohonan Pencairan Dana bulab April 2025', 12, 18, 'MT. Senin Pagi', NULL, '1'),
(1022, '001/B/YPIA-Dir.Daksos-PMA/II/1446.2025', '2025-03-07', 'Permohonan Bantuan Dana/Subsidi bulan Januari 2025', 12, 18, 'PMA (Pendidikan Mubaligh Al Azhar)', NULL, '1'),
(1023, '003/B/YPIA-Dir.Daksos-PMA/II/1446.2025', '2025-03-07', 'Permohonan Bantuan Dana/Subsidi bulan Februari 2025', 12, 18, 'PMA (Pendidikan Mubaligh Al Azhar)', NULL, '1'),
(1024, '005/B/YPIA-Dir.Daksos-PMA/II/1446.2025', '2025-03-07', 'Permohonan Bantuan Dana/Subsidi bulan Maret 2025', 12, 18, 'PMA (Pendidikan Mubaligh Al Azhar)', NULL, '1'),
(1025, '006/B/YPIA-Dir.Daksos-PMA/II/1446.2025', '2025-03-07', 'Permohonan Bantuan Dana/Subsidi bulan April 2025', 12, 18, 'PMA (Pendidikan Mubaligh Al Azhar)', NULL, '1'),
(1026, 'S-1038/UN2.F7.DI/PDP.04.01/2025', '2025-03-08', 'Permohonan Mengadakan Penelitian', 12, 19, 'Sdr. Erlangga Alfianto (Universitas Indonesia)', NULL, '1'),
(1027, '005/TAA/III/2025', '2025-03-12', 'Pengelolaan Parkir Masjid Agung Al Azhar pada Bulan Ramadhan', 12, 18, 'PT. Tanmiyah Al Azhar', NULL, '1'),
(1028, 'YPI/JAM-TKIA1/2025/03/13', '2025-03-14', 'Permohonan Fasilitasi Jam\'iyyah TK Alpus', 12, 18, 'Jami\'yyah TK Islam Al Azhar 1 Keb. Baru', NULL, '1'),
(1029, '02/SPH/KA/III/2025', '2025-03-14', 'Penawaran Harga', 12, 19, 'Bpk. Salimin', NULL, '1'),
(1030, '014/AMI/SK/III/1446.2025', '2025-03-14', 'Permohonan Izin & Dana', 12, 18, 'Lembaga Muhtadin Al Azhar', NULL, '1'),
(1031, '028/SK-LF/III/2025', '2025-03-15', 'Permohonan Penggunaan Tempat', 12, 19, 'LOKATARU Foundation', NULL, '1'),
(1032, '01/MCOUNTY/A-a/III/2025', '2025-03-17', 'Permohonan Menggunakan Masjid Agung Al Azhar', 12, 19, 'Badan Eksekutif Santri Multazam', NULL, '1'),
(1033, '01/SEKRE/PPAT-a/DNC/II/2025', '2025-03-17', 'Permohonan Izin (titik Transit)', 12, 19, 'Panitia Kepulangan Antar Konsultat Pes Darunnajah', NULL, '1'),
(1034, '011/TAA/III/2025', '2025-03-24', 'Operasional Parkir Selama Idul Fitri', 12, 18, 'PT. Tanmiyah Al Azhar', NULL, '1'),
(1035, '1608/III/B/YPIA-Dir.Dikdasmen/1446.2025', '2025-03-24', 'Surat Peminjaman', 12, 18, 'Direktorat Dikdasmen YPI Al Azhar', NULL, '1'),
(1036, '346/S.Pm/DIR/LAZWAF/III/1446.2025', '2025-03-25', 'Permohonan Peminjaman Area Masjid', 12, 18, 'LAZ AL AZHAR', NULL, '1'),
(1037, '007/FORSIPA/III/2025-1446', '2025-03-27', 'Peminjaman Aula Buya Hamka', 12, 18, 'FORSIPA', NULL, '1'),
(1038, '76/09.07-C', '2025-04-17', 'Permohonan Perizinan', 12, 19, 'Gerakan Pramuka Kwartir Cabang Ciamis', NULL, '1'),
(1039, '-', '2025-04-17', 'Permohonan Izin Wawancara', 12, 19, 'Sdr. Rafi Ahnaf Fauzan', NULL, '1'),
(1040, '08/FORSIPA/IV/2025-1446H', '2025-04-21', 'Permohonan Pemakaian Kelas 104', 12, 18, 'FORSIPA', NULL, '1'),
(1041, '225/KOP-SAA/IV/2025', '2025-04-21', 'Undangan', 12, 18, 'KOPERASI SYARIAH AL AZHAR', NULL, '1'),
(1042, '902/Pend/SMAIA-8/IV/2025', '2025-04-22', 'Permohonan Izin Penelitian', 12, 18, 'SMA Islam Al Azhar 8 Bekasi', NULL, '1'),
(1043, '086/BU/III-2025', '2025-04-22', 'Permohonan Presentasi Safety Electrical', 12, 19, 'INHATEK', NULL, '1'),
(1045, '0779/IV/B/YPIA-Sek/1446.2025', '2025-04-22', 'Pemberitahuan Pelaksanaan Stock Opname Barang Inventaris', 13, 18, 'Sekretariat YPI Al Azhar', NULL, '1'),
(1046, '150/IV/YPIA/SMAIA-2/1446.2025', '2025-04-24', 'Pembatalan Pemakaian Aula Buya Hamka', 12, 18, 'SMA Islam Al Azhar 2', NULL, '1'),
(1047, '001/SPK/IV/2025', '2025-04-25', 'Penawaran Kerjasama Qurban', 12, 19, 'CV. Rahmat Berkah Abadi', NULL, '1'),
(1048, '-', '2025-04-29', 'Proposal Pembangunan Masjid Assyakir', 12, 19, 'Panitia Pembangunan Masjid Assyakir (UP: Iyonk)', NULL, '1'),
(1049, '67/YPIA-Dirdaksos/B/IV/1446.2025', '2025-04-30', 'Undangan', 12, 18, 'Direktorat Dakwah & Sosial YPI Al Azhar', NULL, '1'),
(1050, '30/LC15/SPT/AYLI/V/2025', '2025-05-06', 'Permohonan Izin Pemakaian Lahan Masjid', 12, 18, 'AYLI', NULL, '1'),
(1051, '308/V/YPIA/TKIA-1/1446.2025', '2025-05-08', 'Peminjaman Barang', 12, 18, 'TK Islam Al Azhar 1 Keb. Baru', NULL, '1'),
(1052, '401/V/E/YPIA-SDIA-1/1446.2025', '2025-05-08', 'Permohonan Peminjaman Lapangan Hijau', 12, 18, 'SD Islam Al Azhar 1 Keb. Baru', NULL, '1'),
(1053, '167/C/Contact/Komik/UAI/V/2025', '2025-05-08', 'Peminjaman Lapangan Hijau', 12, 18, 'Korps Mahasiswa Ilmu Komunikasi  (KOMIK)', NULL, '1'),
(1054, '007/BA.PWK/PT-EXT/V/2025', '2025-05-08', 'Peminjaman Lapangan Hijau', 12, 19, 'Penerbit Bumi aksara', NULL, '1'),
(1055, '016/TAA/V/2025', '2025-05-09', 'Persetujuan Penggunaan Sisa Paving Blok', 12, 18, 'Tanmiyah Al Azhar', NULL, '1'),
(1056, 'S-203//PP/ASBD/', '2025-05-09', 'Permohonan Peminjaman Lapangan Hijau', 12, 18, 'ASBD', NULL, '1'),
(1057, '-', '2025-05-10', 'Permohonan Sewa Lapangan Hijau', 12, 19, 'OICO Sofbol Maesa', NULL, '1'),
(1058, '36/SPSK/AYLI/V/2025', '2025-05-14', 'Permohonan Penerbitan SK Pengurus AYLI', 12, 18, 'AYLI (Al Azhar Youth Leadership Institute)', NULL, '1'),
(1059, '1046/V/B/YPIA-SMAIA.3/1446.2025', '2025-05-15', 'Permohonan Pemakaian Tempat', 12, 18, 'SMA Islam Al Azhar 3 Keb. Baru', NULL, '1'),
(1060, '01/TKJ/Yalmus/SMK/V/2025', '2025-05-15', 'Permohonan Izin Praktik Kerja Lapangan (PKL)', 12, 19, 'SMK Plus Al Musyarrofah', NULL, '1'),
(1061, '01001/V/B/YPIA-Sek/1446.2025', '2025-05-16', 'Libur Hari Raya Idul Adha', 12, 18, 'Sekretariat YPI Al Azhar', NULL, '1'),
(1062, '039/V/YPIA/KBIHU-A/1446.2025', '2025-05-17', 'Peminjaman Ruang Kelas Kursus 101', 12, 18, 'KBIHU Al Azhar', NULL, '1'),
(1063, '043/V/YPIA/KBIHU-A/1446.2025', '2025-05-17', 'Izin Penggunaan Ruang Utama Masjid', 12, 18, 'KBIHU Al Azhar', NULL, '1'),
(1064, '056/XII/YPIA/KBIHU-A/1446.2024', '2025-05-19', 'Upacara Pelepasan Kafilah Haji KBIHU', 12, 18, 'KBIHU Al Azhar', NULL, '1'),
(1065, '436/V/EYPIA-SDIA-1/1446.2025', '2025-05-19', 'Permohonan Peminjaman Lapangan Hijau', 12, 18, 'SD Islam Al Azhar 1 Keb. Baru', NULL, '1'),
(1066, '1875/V/B/YPIA-Dir-Dikdasmen/1446.2025', '2025-05-20', 'Permohonan Peminjaman Aula Buya Hamka', 12, 18, 'Direktorat Dikdasmen YPI Al Azhar', NULL, '1'),
(1067, '062/YISC/V/2025', '2025-05-20', 'Permohonan Izin Kegiatan Tafaqquh Fiddin', 12, 18, 'YISC Al Azhar', NULL, '1'),
(1068, '93/YPIA-Dirdaksos/B/V/1446.2025', '2025-05-27', 'Penguji Munaqasyah Tahfizh', 12, 18, 'Direktorat Dakwah & Sosial YPI Al Azhar', NULL, '1'),
(1069, '069/YISC/V/2025', '2025-05-27', 'Permohonan Izin Kegiatan Kajian', 12, 18, 'YISC Al Azhar', NULL, '1'),
(1070, '069/YISC/V/2025', '2025-05-27', 'Permohonan Izin Kegiatan Kajian', 12, 18, 'YISC Al Azhar', NULL, '1'),
(1071, '1114/V/B/YPIA-Sek/1446.2025', '2025-05-28', 'Undangan', 12, 18, 'Kabag Kepegawaian YPI Al Azhar', NULL, '1'),
(1072, '919/V/K4/YPIA.SMPIA-/1446.2025', '2025-05-28', 'Penggunaan Lapangan Hijau', 12, 18, 'SMP Islam Al Azhar 1 Keb. Baru', NULL, '1'),
(1073, '920/V/K4/YPIA.SMPIA-1/1446.2025', '2025-05-28', 'Penggunaan Lapangan Hijau', 12, 18, 'SMP Islam Al Azhar 1 Keb. Baru', NULL, '1'),
(1074, '935/VI/K4/YPIA.SMPIA-1/1446.2025', '2025-06-03', 'Penggunaan Lapangan Hijau', 12, 18, 'SMP Islam Al Azhar 1 Kebayoran Baru', NULL, '1'),
(1075, '006/Pan.Mus/05/2025', '2025-06-03', 'Permohonan Dana', 12, 19, 'Pesantren Tahfizul Qur\'an H. Zahrudin', NULL, '1'),
(1076, '70/LC15/SPI/AYLI/VI/2025', '2025-06-10', 'Permohonan Izin Pemasangan Banner', 12, 18, 'AYLI', NULL, '1'),
(1077, '71/LC15/SPI/AYLI/VI/2025', '2025-06-10', 'Permohonan Izin Instalasi Sponsor', 12, 18, 'AYLI', NULL, '1'),
(1078, '172/R-01/E/UAI/VI/2025', '2025-06-11', 'Permohonan Izin Penggunaan Ruang Utama', 12, 18, 'UAI', NULL, '1'),
(1079, '268/B-07/UAI/VI/2025', '2025-06-11', 'Permohonan Izin', 12, 18, 'UAI', NULL, '1'),
(1080, '-', '2025-06-11', 'Permohonan Peminjaman Lapangan Hijau', 12, 18, 'Panitia Al Azhar Soccer Cup 2025', NULL, '1'),
(1081, '1278/VI/B/Sek-YPIA/1446.2025', '2025-06-11', 'Informasi Pembaharuan Data Pegawai YPI Al Azhar untuk Bantuan Subsidi Upah (BSU)', 12, 18, 'Sekretariat YPI Al Azhar', NULL, '1'),
(1082, '-', '2025-06-16', 'Permohonan Peminjaman Lapangan Hijau', 12, 18, 'Panitia Al Azhar Soccer Cup 2025', NULL, '1'),
(1083, '76/LC15/SPI/AYLI/VI/2025', '2025-06-17', 'Permohonan Izin Pemakaian Aula Buya Hamka (Sebagian)', 12, 18, 'AYLI (Al Azhar Youth Leadership Institute)', NULL, '1'),
(1084, '200-3-0062/1404', '2025-06-17', 'Permohonan Agenda Khotbah & Doa', 12, 19, 'Embassy Of The Islamic Republic Of Iran', NULL, '1'),
(1085, '1093/AGA.04..01/F06030000/2025', '2025-06-17', 'Permohonan Acara Pemasaran Keliling', 12, 19, 'PLN UID Jakarta Raya UP3 Bulungan', NULL, '1'),
(1086, '78/LC15/SU/AYLI/VI/2025', '2025-06-18', 'Undangan Pembukaan Leadership Camp 15', 12, 18, 'AYLI (Al Azhar Youth Leadership Institute)', NULL, '1'),
(1087, '992/VI/K2/YPIA.SMPIA-1/1446.2025', '2025-06-18', 'Permohonan Peminjaman Kursi 60 Buah Plus Cover', 12, 18, 'SMP Islam Al Azhar 1 Keb. Baru', NULL, '1'),
(1088, '-', '2025-06-19', 'Permohonan Izin Berkunjung', 12, 19, 'Walk Indies', NULL, '1'),
(1089, '07/MJAW/VI/2025', '2025-06-19', 'Permohonan Studi Banding', 12, 19, 'DKM Jami Al Wustho', NULL, '1'),
(1090, '002.003.275./ALM-ALH/VI/2025', '2025-06-23', 'Undangan Silaturahim', 12, 19, 'Yayasan Pendidikan Al Madaniyah', NULL, '1'),
(1091, '80/LC15/SU/AYLI/VI/2025', '2025-06-23', 'Undangan Pemateri Leadership Camp 15 AYLI', 12, 18, 'AYLI (Al Azhar Youth Leadership Institute)', NULL, '1'),
(1092, '358/VI/YPIA/TKIA-1/1446.2025', '2025-06-26', 'Permohonan Izin Pemakaian Area Parkir', 12, 18, 'TK Islam Al Azhar 1 Keb. Baru', NULL, '1'),
(1093, '490/VI/E/YPIA-SDIA-1/1446.2025', '2025-06-26', 'Permohonan Peminjaman Lapangan Hijau', 12, 18, 'SD Islam Al Azhar 1 Keb. Baru', NULL, '1'),
(1094, '1404/VI/B/YPIA-Sek/1446.2025', '2025-06-26', 'Undangan Pertemuan Awal Tahun Ajaran 2025/2026', 12, 18, 'Sekretariat YPI Al Azhar', NULL, '1'),
(1095, '074/YISC/VII/2025', '2025-07-04', 'Permohonan Bantuan Dana Kegiatan', 12, 18, 'YISC Al Azhar', NULL, '1'),
(1096, '086/YISC/VI/2025', '2025-07-04', 'Perizinan Kegiatan Super Camp', 12, 18, 'YISC Al Azhar', NULL, '1'),
(1097, '497/VI/E/YPIA-SDIA-1/1447.2025', '2025-07-04', 'Permohonan Peminjaman Panggung', 12, 18, 'SD Islam Al Azhar 1 Keb. Baru', NULL, '1'),
(1098, '111/YPIA-Dirdaksos/B/VII/1447.2025', '2025-07-04', 'Undangan Edukasi Asurasi', 12, 18, 'Direktorat Dakwah & Sosial YPI Al Azhar', NULL, '1'),
(1099, '121/YPIA-Dirdaksos/B/VI/1446.2025', '2025-07-04', 'Undangan Presentasi', 12, 18, 'Direktorat Dakwah & Sosial YPI Al Azhar', NULL, '1'),
(1100, '120/YPIA-Dirdaksos/B/VI/1446.2025', '2025-07-04', 'Permohonan Dukungan dan Rekomendasi', 12, 18, 'Direktorat Dakwah & Sosial YPI Al Azhar', NULL, '1'),
(1101, '019/PPTK/MI/VII/2025', '2025-07-07', 'Permberitahuan Penempatanj Tenaga Kerja', 12, 18, 'PT. Mata Intan', NULL, '1'),
(1102, '1553/VII/C/YPIA-Sek/1447.2025', '2025-07-09', 'Permohonan Peminjaman Lapangan Hijau', 12, 18, 'Sekretariat YPI Al Azhar', NULL, '1'),
(1103, '125/YPIA-Dirdaksos/B/VII/1447.2025', '2025-07-09', 'Undangan Rapat Koordinasi', 12, 18, 'Direktorat Dakwah & Sosial YPI Al Azhar', NULL, '1'),
(1104, '007/VII/K4/YPIA.SMPIA-1/1447.2025', '2025-07-09', 'Penggunaan Lapangan Hijau', 12, 18, 'SMP Islam Al Azhar 1 Keb. Baru', NULL, '1'),
(1105, '81/VII/B/YPIA-SMAIA.3/1447.2025', '2025-07-09', 'Permohonan Pemakaian Tempat', 12, 18, 'SMA Islam Al Azhar 3 Keb. Baru', NULL, '1'),
(1106, '87/LC15/SLPJ/AYLI/VII/2025', '2025-07-10', 'LPJ Kegiatan Leadership Camp 15', 12, 18, 'AYLI', NULL, '1'),
(1107, '80/VII/B/YPIA-SMAIA.3/1447.2025', '2025-07-11', 'Permohonan Pemakaian Tempat', 12, 18, 'SMA Islam Al Azhar 3 Keb. Baru', NULL, '1'),
(1108, '028/VII/K4/YPIA.SMPIA-1/1447.2025', '2025-07-17', 'Penggunaan Lapangan Hijau', 12, 18, 'SMP Islam Al Azhar 1 Keb. Baru', NULL, '1'),
(1109, '133/YPIA-Dirdaksos/B/VII/1447.2025', '2025-07-17', 'Undangan', 12, 18, 'Direktorat Dakwah & Sosial YPI Al Azhar', NULL, '1'),
(1110, '133/YPIA-Dirdaksos/B/VII/1447.2025', '2025-07-17', 'Undangan', 12, 18, 'Direktorat Dakwah & Sosial YPI Al Azhar', NULL, '1'),
(1111, '062/D-10/E/UAI/VII/2025', '2025-07-18', 'Undangan Menghadiri Acara FATS 2025', 12, 18, 'Universitas Al Azhar Indonesia (UAI)', NULL, '1'),
(1112, '097/VII/YPIA/KBIHU-A/1446.2025', '2025-07-18', 'Undangan Tasyakuran Haji 2025', 12, 18, 'KBIHU Al Azhar', NULL, '1'),
(1113, '197/VII/B/YPIA-SMAIA.3/1447.2025', '2025-07-21', 'Permohonan Pemakaian Tempat', 12, 18, 'SMA Islam Al Azhar 3 Keb. Baru', NULL, '1'),
(1114, '067/VII/B/YPIA-Dir.Dikdasmen/1447.2025', '2025-07-21', 'Peminjaman Aula Buya Hamka', 12, 18, 'Direktorat Dikdasmen YPI Al Azhar', NULL, '1'),
(1115, '1837/VII/B/YPIA-Sek/1447.2025', '2025-07-21', 'Peminjaman Kursi & Penggunaan Lapangan Hijau', 12, 18, 'Sekretariat YPI Al Azhar', NULL, '1'),
(1116, '017/VIII/YPIA/TKIA-1/1447.2025', '2025-07-22', 'Permohonan Izin Pemakaian Area Parkir', 12, 18, 'TK Islam Al Azhar 1 Keb. Baru', NULL, '1'),
(1117, 'B.001/PP.JSFW/VII/2025', '2025-07-23', 'Permohonan Penggunaan Tempat Acara Jaksel Funwalk 2025', 12, 19, 'Panitia Jaksel Funwalk 2025', NULL, '1'),
(1118, '244/VII/B/YPIA-SMAIA.3/1447.2025', '2025-07-24', 'Permohonan Pemakaian Tempat', 12, 18, 'SMA Islam Al Azhar 3 Keb. Baru', NULL, '1'),
(1119, '250/VII/B/YPIA-SMAIA.3/1447.2025', '2025-07-25', 'Permohonan Pemakaian Tempat', 12, 18, 'SMA Islam Al Azhar 3 Keb. Baru', NULL, '1'),
(1120, '056/VII/K2/YPIA.SMPIA-1/1447.2025', '2025-07-25', 'Permohonan Pemakaian Aula Buya Hamka', 12, 18, 'SMP Islam Al Azhar 1 Keb. Baru', NULL, '1'),
(1121, '140/YPIA-Dirdaksos/B/VII/1447.2025', '2025-07-25', 'Permohonan Bantuan', 12, 18, 'Direktorat Dakwah & Sosial YPI Al Azhar', NULL, '1'),
(1122, '1926/VII/B/YPIA-Sek/1447.2025', '2025-07-25', 'Undangan', 12, 18, 'Bagian Kepegawaian YPI Al Azhar', NULL, '1'),
(1123, '1926/VII/B/YPIA-Sek/1447.2025', '2025-07-25', 'Undangan', 12, 18, 'Bagian Kepegawaian YPI Al Azhar', NULL, '1'),
(1124, '1927/VII/BYPIA-Sek/1447.2025', '2025-07-29', 'Undangan Shalat Shubuh di Masjid Agung Al Azhar', 12, 18, 'Sekretariat YPI Al Azhar', NULL, '1'),
(1125, '1729/VII/B/YPIA-Sek/1447.2025', '2025-07-29', 'Cuti Tahunan', 12, 18, 'Kepegawaian YPI Al Azhar', NULL, '1'),
(1126, '1762/VII/B/YPIA-Sek/1447.2025', '2025-07-29', 'Cuti Tahunan a.n H. Mukhtar Ibnu', 12, 18, 'Bagian Kepegawaian YPI Al Azhar', NULL, '1'),
(1127, '1942/VII/B/YPIA-Sek/1447.2025', '2025-07-29', 'Peminjaman Tenda', 12, 18, 'Sekretariat YPI Al Azhar', NULL, '1'),
(1128, '270/VII/B/YPIA-SMAIA.3/1447.2025', '2025-07-29', 'Permohonan Pemakaian Tempat', 12, 18, 'SMA Islam Al Azhar 3 Keb. Baru', NULL, '1'),
(1129, '375/PP/ASBD/VII/2025', '2025-07-30', 'Peminjaman Lapangan Hijau', 12, 18, 'ASBD', NULL, '1'),
(1130, '095/VIII/K2/YPIA.SMPIA-1/1447.2025', '2025-08-04', 'Permohonan Penggunaan Aula Buya Hamka', 12, 18, 'SMP Islam Al Azhar 1 Keb. Baru', NULL, '1'),
(1131, '69/VIII/E/YPIA-SDIA-1/1447.2025', '2025-08-04', 'Permohonan Peminjaman Lapangan Hijau', 12, 18, 'SD Islam Al Azhar 1 Keb. Baru', NULL, '1'),
(1132, '2016/VIII/B/YPIA-Sek/1447.2025', '2025-08-04', 'Undangan H. Tatang Komara, M.A', 12, 18, 'Sekretariat YPI Al Azhar', NULL, '1'),
(1133, '2016/VIII/B/YPIA-Sek/1447.2025', '2025-08-04', 'Undangan', 12, 18, 'Sekretariat YPI Al Azhar', NULL, '1'),
(1134, '218/C/CSW/KOMIK/VII/2025', '2025-08-07', 'Peminjaman Lapangan Hijau MAA', 12, 18, 'CSW Ilmu Komunikasi UAI', NULL, '1'),
(1135, '/8/JAM.SDIA-1/2025', '2025-08-07', 'Permohonan', 12, 18, 'SD Islam Al Azhar 1 Keb. Baru', NULL, '1'),
(1136, '008/08/FORKOM-JAM/2025', '2025-08-07', 'Permohonan Izin Penggunaan Sarpras', 12, 18, 'FORKOM Jam\'iyyah Al Azhar Keb. Baru', NULL, '1'),
(1137, '211/VIII/B/YPIA-Dir.Dikdasmen/1447.2025', '2025-08-08', 'Permohonan Narasumber', 12, 18, 'Direktorat Dikdasmen YPI Al Azhar', NULL, '1'),
(1138, '69/VIII/E/YPIA-SDIA-1/1447.2025', '2025-08-08', 'Peminjaman Lapangan Hijau MAA', 12, 18, 'SD Islam Al Azhar 1 Keb. Baru', NULL, '1'),
(1139, '2801/P2P/Dinkes-DKI/VIII/2025', '2025-08-09', 'Pemberitahuan Surveilans Resiko Legionella', 12, 19, 'Dinas Kesehatan Provinsi DKI Jakarta', NULL, '1'),
(1140, '2116/VIII/B/YPIA-Sek/1447.2025', '2025-08-09', 'Revisi Pakaian HUT RI Ke-80', 12, 18, 'Sekretariat YPI Al Azhar', NULL, '1'),
(1141, '2131/VIII/B/YPIA-Sek/1447.2025', '2025-08-11', 'Pengangkatan Pegawai Tetap Yayasan', 12, 18, 'Kepegawaian YPI Al Azhar', NULL, '1'),
(1142, '90/VIII/E/YPIA-SDIA-1/1447.2025', '2025-08-14', 'Permohonan Peminjaman Panggung', 12, 18, 'SD Islam Al Azhar 1 Keb. Baru', NULL, '1'),
(1143, '047/BD/AYLI/VIII/2025', '2025-08-14', 'Permohonan Bantuan Dana', 12, 18, 'AYLI', NULL, '1'),
(1144, '01MUS/AYLI/VIII/2025', '2025-08-14', 'Berita Acara Musyawarah Kepengurusan', 12, 18, 'AYLI', NULL, '1'),
(1145, '0166/VIII/K3/YPIA-SMAIA1/1447.2025', '2025-08-15', 'Penggunaan Ruang Masjid', 12, 18, 'SMA Islam Al Azhar 1', NULL, '1'),
(1146, '541/RPR/SR/LMP/VIII/2025', '2025-08-19', 'Penawaran Harga', 12, 18, 'PT. Louserundo Megah Permai', NULL, '1'),
(1147, '0193/VIII/K3/YPIA.SMAIA1/1447.2025', '2025-08-19', 'Pemakaian Lapangan Hijau', 12, 18, 'SMA Islam Al Azhar 1', NULL, '1'),
(1148, '0194/VIII/K3/YPIA-SMAIA1/1447.2025', '2025-08-19', 'Pemakaian Lapangan Hijau', 12, 18, 'SMA Islam Al Azhar 1', NULL, '1'),
(1149, '070/VIII/UPJ-YPIA/1447.2025', '2025-08-19', 'Infaq Bulanan UPJ Januari - Juli 2025', 12, 18, 'UPJ Al Azhar', NULL, '1'),
(1150, '56/BHW/VIII/2025', '2025-08-19', 'Izin Kunjungan Sejarah', 12, 19, 'Bogor Historical Walk', NULL, '1'),
(1151, '155/YPIA-Dirdaksos/B/VIII/1447.2025', '2025-08-20', 'Undangan H. Tatang Komara, M.A', 12, 18, 'Direktorat Dakwah & Sosial YPI Al Azhar', NULL, '1'),
(1152, '155/YPIA-Dirdaksos/B/VIII/1447.2025', '2025-08-20', 'Undangan Sdr. Danly Hasyim', 12, 18, 'Direktorat Dakwah & Sosial YPI Al Azhar', NULL, '1'),
(1153, '155/YPIA-Dirdaksos/B/VIII/1447.2025', '2025-08-20', 'Undangan Ketua MT. Senin Pagi', 12, 18, 'Direktorat Dakwah & Sosial YPI Al Azhar', NULL, '1'),
(1154, '155/YPIA-Dirdaksos/B/VIII/1447.2025', '2025-08-20', 'Undangan Ketua MT. Sabtu Pagi', 12, 18, 'Direktorat Dakwah & Sosial YPI Al Azhar', NULL, '1'),
(1155, '50/LC16/SPI/AYLI/VIII/2025', '2025-08-20', 'Permohonan Izin Pemakaian Aula Buya Hamka (Sebagian)', 12, 18, 'AYLI', NULL, '1'),
(1156, '51/LC16/SU/AYLI/VIII/2025', '2025-08-20', 'Undangan Pembukaan Leadership Camp 16', 12, 18, 'AYLI', NULL, '1'),
(1157, '-', '2025-08-22', 'Proposal Vending Machine Jumpstart', 12, 19, 'PT. Muata Juara Kreasi Indonesia', NULL, '1'),
(1158, '-', '2025-08-27', 'Permohonan Bantuan Dana Renovasi Masjid', 12, 19, 'DKM Mushola At-Taubah', NULL, '1'),
(1159, '-', '2025-08-28', 'Permohonan Bantuan Dana Biaya Pengobatan Jantung', 12, 19, 'Bpk. Yono Sudiono', NULL, '1'),
(1160, '02/Yayasan Abbas/VII/2025', '2025-08-28', 'Permohonan Bantuan Dana', 12, 19, 'Yayasan Abu Bakar Ash Shiddiq', NULL, '1'),
(1161, '021/PKKMB/E/UAI/VIII/2025', '2025-08-29', 'Peminjaman Aula Buya Hamka', 12, 18, 'Universitas Al Azhar Indonesia (UAI)', NULL, '1'),
(1162, '022/PKKMB/E/UAI/VIII/2025', '2025-08-29', 'Informasi Penggunaan Ruang Utama Masjid Agung Al Azhar', 12, 18, 'Universitas Al Azhar Indonesia (UAI)', NULL, '1'),
(1163, '-', '2025-09-04', 'Permohonan Bantuan Dana Pembangunan Masjid', 12, 19, 'DKM Mushola At-Taubah', NULL, '1'),
(1164, '202/LDK/VIII/2025', '2025-09-04', 'Permohonan Peminjaman Masjid', 12, 18, 'LDK Karisma UAI', NULL, '1'),
(1165, '7/31.74.07.1004.25.SPU-1.d,1/1/TM.13.30/e/25', '2025-09-04', 'Izin Penyelenggaraan Perparkiran 3/N.21.7/31.74.07.1004.25.SPU-1.d,1/1/TM.13.30/e/25', 12, 19, 'Dinas Penanaman Modal & Pelayanan Terpadu DKI', NULL, '1'),
(1166, '655/B/28.02/02/YYM/IX/2025', '2025-09-04', 'Permohonan Peminjaman Tempat', 12, 19, 'Laznas Yatim Mandiri', NULL, '1'),
(1167, '089/R-03/E/UAI/IX/2025', '2025-09-04', 'Permohonan Bantuan Dana', 12, 18, 'Universitas Al Azhar Indonesia (UAI)', NULL, '1'),
(1168, '050/TAA/IX/2025', '2025-09-08', 'Penutupan Sementara Operasional Parkir', 12, 18, 'PT. Tanmiyah Al Azhar', NULL, '1'),
(1169, '-', '2025-09-08', 'Permohonan Peminjaman Ruang Kursus', 12, 18, 'Panitia Launching PMB', NULL, '1'),
(1170, '168/Dirdaksos-YPIA/B/IX/1447.2025', '2025-09-08', 'Undangan Sertijab', 12, 18, 'Direktorat Dakwah & Sosial YPI Al Azhar', NULL, '1'),
(1171, '2608/IX/B/YPIA-Sek/1447.2025', '2025-09-09', 'Undangan Shalat Shubuh di Masjid Agung Al Azhar', 12, 18, 'Sekretariat YPI Al Azhar', NULL, '1'),
(1172, '09/Tahfidz-RQ/IX/2025', '2025-09-09', 'Pemberitahuan Permohonan', 12, 19, 'Yayasan Rihabul Qur\'an Al Karim', NULL, '1'),
(1173, '108/YISC/IX/2025', '2025-09-09', 'Kegiatan Dakwah YISC Al Azhar', 12, 18, 'YISC Al Azhar', NULL, '1'),
(1174, '012/EXH/IX/2025', '2025-09-12', 'Permohonan Izin Display Kendaraan & Distributor Brosur', 12, 18, 'BYD Pasar Minggu', NULL, '1'),
(1175, '077/Sek/YPAK/IX/2025', '2025-09-12', 'Permohonan Bantuan Safari Da\'wah', 12, 19, 'Yayasan Pembangunan Al Kautsar', NULL, '1'),
(1176, '2092/PW.02.02', '2025-09-15', 'Permohonan Dukungan', 12, 19, 'Suku Dinas Pariwisata dan Ekonomi Kreatif', NULL, '1'),
(1177, '-', '2025-09-16', 'Permohonan Izin mengadakan Pertemuan Fotografi', 12, 19, 'Pexels APAC Community', NULL, '1'),
(1178, '232/IX/K2/YPIA.SMPIA-1/1447.2025', '2025-09-17', 'Permohonan Pemakaian Aula Buya Hamka', 12, 18, 'SMP Islam Al Azhar 1', NULL, '1'),
(1179, '0281/PP/IX/MI/2025', '2025-09-19', 'Permohonan Perpanjangan SPK', 12, 19, 'PT. Mata Intan', NULL, '1'),
(1180, '007/09/JAM.SDIA-1/2025', '2025-09-19', 'Permohonan Peminjaman Fasilitas', 12, 18, 'Jam\'iyyah SD Islam Al Azhar 1', NULL, '1'),
(1181, '-', '2025-09-20', 'Permohonan Bantuan Dana Pendidikan', 12, 18, 'Bpk. Muamar Raihan', NULL, '1'),
(1182, '581/KOP-SAA/IX/2025', '2025-09-22', 'Pemberitahuan Penutupan Sementara dan Layanan Toko Koperasi', 12, 18, 'Koperasi Syari\'ah Al Azhar', NULL, '1'),
(1183, '179/YPIA-Dirdaksos/B/IX/1447.2025', '2025-09-23', 'Pemberitahuan', 12, 18, 'Direktorat Dakwah & Sosial YPI Al Azhar', NULL, '1'),
(1184, '181/YPIA-Dirdaksos/B/IX/1447.2025', '2025-09-24', 'Undangan', 12, 18, 'Direktorat Dakwah & Sosial YPI Al Azhar', NULL, '1'),
(1185, '030/JKTLOOP/IX/2025', '2025-09-25', 'Permohonan Penggunaan Tempat', 12, 19, 'Betawi Satu Foundation', NULL, '1'),
(1186, '-', '2025-09-26', 'Permohonan Cuti Tahunan', 12, 18, 'Sdr. H. Agus Nur Qowim', NULL, '1'),
(1187, '575/IX/B/YPIA-SAMAIA.3/1447.2025', '2025-09-27', 'Rekomendasi & Izin Pelaksanaan', 12, 18, 'SMA Islam Al Azhar 3 Keb. Baru', NULL, '1'),
(1188, '642/IX/B/YPIA-Dir.Dikdasmen/1447.2025', '2025-09-29', 'Permohonan Peminjaman', 12, 18, 'Direktorat Dikdasmen YPI Al Azhar', NULL, '1'),
(1189, '004/SOC/LMP/IX/2025', '2025-09-29', 'Permohonan Izin Kegiatan Pengambilan Gambar', 12, 19, 'PT. Louserindo Megah Permai', NULL, '1'),
(1190, '-', '2025-10-03', 'Permohonan Peminjaman Aula Buya Hamka', 12, 18, 'Panitia Pemilihan Calon Rektor UAI', NULL, '1'),
(1191, '255/JTS/SPK/SAQ/IX/2025', '2025-10-06', 'Penawaran Kerja Sama', 12, 19, 'Recharge Indonesia', NULL, '1'),
(1192, '113/YISC/X/2025', '2025-10-06', 'Permohonan Izin Kegiatan Kajian', 12, 18, 'YISC Al Azhar', NULL, '1'),
(1193, '29/X/JAMYY-SMAIA-1/1446.2024', '2025-10-08', 'Permohonan Pemakaian Aula Buya Hamka', 12, 18, 'Jam\'iyyah SMA ISlam AL Azhar 1 Keb. Baru', NULL, '1'),
(1194, '0356/X/K3/YPIA-SMAIA1/1447.2025', '2025-10-10', 'Permohonan Izin Pemasangan Banner', 12, 18, 'SMA Islam Al Azhar 1', NULL, '1'),
(1195, '118/B/P/JQH/UAI/X/2025', '2025-10-10', 'Permohonan Audiensi', 12, 18, 'Jam\'iyatul Quro\' Wal Huffadz (UAI)', NULL, '1'),
(1196, '301/X/K2/YPIA.SMPIA-1/1447.2025', '2025-10-13', 'Permohonan Pemakaian Aula Buya Hamka', 12, 18, 'SMP Islam Al Azhar 1', NULL, '1'),
(1197, '014/185/KCPSAA/X/2025', '2025-10-13', 'Permohonan Izin Open Booth', 12, 19, 'Permata Bank', NULL, '1'),
(1198, '173/X/B/YPIA-Dir.Keu/1447.2025', '2025-10-13', 'Konfirmasi Pengembalian Dana (Hubungan Rekening)', 13, 18, 'Direktorat Keuangan YPIA', NULL, '1'),
(1199, '0389/X/K3/YPIA-SMAIA1/1447.2025', '2025-10-22', 'Pemakaian Lapangan Hijau', 12, 18, 'SMA Islam Al Azhar 1', NULL, '1'),
(1200, '566/B-07/UAI/X/2025', '2025-10-22', 'Pemakaian Lapangan Hijau', 12, 18, 'Universitas Al Azhar Indonesia (UAI)', NULL, '1'),
(1201, '197/YPIA-Dirdaksos/B/X/1447.2025', '2025-10-23', 'Pemberitahuan', 12, 18, 'Direktorat Dakwah & Sosial YPI Al Azhar', NULL, '1'),
(1202, '198/YPIA-Dirdaksos/B/X/1447.2025', '2025-10-23', 'Imbauan', 12, 18, 'Direktorat Dakwah & Sosial YPI Al Azhar', NULL, '1'),
(1203, '-', '2025-10-24', 'Perizinan', 12, 18, 'YISC Al Azhar', NULL, '1'),
(1204, '-', '2025-10-24', 'Perizinan', 12, 18, 'YISC Al Azhar', NULL, '1'),
(1205, '401/X/K2/YPIA.SMPIA-1/1447.2025', '2025-10-29', 'Permohonan Pemakaian Aula Buya Hamka', 12, 18, 'SMP Islam Al Azhar 1', NULL, '1'),
(1206, '-', '2025-10-29', 'Permohonan Pemakaian Aula Buya Hamka', 12, 19, 'Untaian Qalbu Basmala Indonesia', NULL, '1'),
(1207, '96/SP-R/AYLI/X/2025', '2025-10-30', 'Peminjaman Ruangan', 12, 18, 'AYLI', NULL, '1'),
(1208, '899/X/B/YPIA-Dir-dikdasmen/1447.2025', '2025-10-31', 'Permohonan Pemakaian ABH & Bazar', 12, 18, 'Direktorat Dikdasmen YPI Al Azhar', NULL, '1'),
(1209, '0458/XI/K3/YPIA-SMAIA1/1447.2025', '2025-11-04', 'Izin Pemakaian Pedestrian Lapangan Hijau', 12, 18, 'SMA Islam Al Azhar 1 Keb. Baru', NULL, '1'),
(1210, '119/YISC/X/2025', '2025-11-05', 'Permohonan Dana Kegiatan', 12, 18, 'YISC Al Azhar', NULL, '1'),
(1211, '5042-DIR.PBL/UNTAR/SPM/XI/2025', '2025-11-05', 'Permohonan Kunjungan', 12, 19, 'Universitas Tarumanegara', NULL, '1'),
(1212, '208/YPIA-Dirdaksos/B/XI/1447.2025', '2025-11-06', 'Undangan Pra Raker', 12, 18, 'Direktorat Dakwah & Sosial YPIA', NULL, '1'),
(1213, '210/YPIA-Dirdaksos/B/XI/1447.2025', '2025-11-06', 'Peminjaman Ruang Aula Buya Hamka', 12, 18, 'Direktorat Dakwah & Sosial YPIA', NULL, '1'),
(1214, '208/YPIA-Dirdaksos/B/XI/1447.2025', '2025-11-07', 'Undangan Pra Raker', 12, 18, 'Direktorat Dakwah & Sosial YPIA', NULL, '1'),
(1215, '152/XI/YPIA/KBIHU-A/1447.2025', '2025-11-07', 'Undangan Pembukaan Manasik Haji', 12, 18, 'KBIHU Al Azhar', NULL, '1'),
(1216, '144/XI/YPIA/KBIHU-A/1447.2025', '2025-11-07', 'Permohonan Pembaca Doa', 12, 18, 'KBIHU Al Azhar', NULL, '1'),
(1217, '115/VII/Wakaf-A/1447.2025', '2025-11-10', 'Permohonan Peminjaman Ruang Utama Masjid', 12, 18, 'Wakaf Al Azhar', NULL, '1'),
(1218, '409/XI/E/YPIA-SDIA-1/1447.2025', '2025-11-11', 'Permohonan Pemakaian Lapangan Hijau', 12, 18, 'SD Islam Al Azhar 1', NULL, '1'),
(1219, '0477/XI/K3/YPIA-SMAIA1/1447.2025', '2025-11-11', 'Permohonan Pemakaian Lapangan Hijau', 12, 18, 'SMA Islam Al Azhar 1 Keb. Baru', NULL, '1'),
(1220, '1732/KB.02.01', '2025-11-12', 'Permohonan Izin Peliputan', 12, 19, 'Suku Dinas Kebudayaan Jakarta Selatan', NULL, '1'),
(1221, '479/XI/K2/YPIA-SMPIA.1/1447.2025', '2025-11-12', 'Undangan Pembukaan ALPUS Cup', 12, 18, 'SMP Islam Al Azhar 1', NULL, '1'),
(1222, '121/RAMA-DKI/EXT/XI/2025', '2025-11-12', 'Permohonan Peminjaman Aula Buya Hamka', 12, 19, 'Rakyat Advokasi Mandiri (RAMA)', NULL, '1'),
(1223, '006/XI/B/Pan-Raker/1447.2025', '2025-11-12', 'Permohonan Penggunaan Lapangan MAA', 12, 18, 'Panitia Rapat Kerja Gabungan', NULL, '1'),
(1224, '080/IFA/IFI/XI/2025', '2025-11-14', 'Nominasi Indonesia Fundraising Award (IFA) 2025', 12, 19, 'Indonesia Fundraising Award 2025', NULL, '1'),
(1225, '07/Kb.B-2/XI/25', '2025-11-14', 'Penawaran Jasa Laundry', 12, 19, 'Cakra Carpet Laundry', NULL, '1'),
(1226, '501/PP/ASBD/XI/2025', '2025-11-14', 'Al Azhar Seni Bela Diri (ASBD)', 12, 18, 'ASBD', NULL, '1'),
(1227, '031/PKS/INS-SD/VIII/25', '2025-11-14', 'Permohonan Izin Open Table', 12, 19, 'Insira Memorial Park', NULL, '1'),
(1228, '-', '2025-11-15', 'Undangan Silaturahmi', 12, 19, 'Amana.id', NULL, '1');
INSERT INTO `tbl_transaksisurat` (`id_transaksisurat`, `no_transaksisurat`, `tgl_masuksurat`, `perihal`, `id_kategori`, `id_asalsurat`, `suratdari`, `disposisi`, `status`) VALUES
(1229, '509/XI/K5/YPIA-SMPIA-1/1447.2025', '2025-11-18', 'Undangan Kegiatan Closing Alpus Cup', 12, 18, 'SMP Islam Al Azhar 1', NULL, '1'),
(1230, '046/S.7/PPAMKI/-1447', '2025-11-20', 'Undangan Simposium Ilmiah Masjid VII x Adiwidya 2025', 12, 19, 'Asosiasi Masjid Kampus Indonesia (AMKI)', NULL, '1'),
(1231, '941/XI/B/YPIA-SMAIA.3/1447.2025', '2025-11-21', 'Permohonan Peminjaman Lapangan Hijau', 12, 18, 'SMA Islam Al Azhar 3 Keb. Baru', NULL, '1'),
(1232, '532/XI/K2/YPIA.SMPIA-1/1447.2025', '2025-11-26', 'Permohonan Pemakaian Aula Buya Hamka', 12, 19, 'SMP Islam Al Azhar 1', NULL, '1'),
(1233, '016/11JAM.SDIA-1/2025', '2025-11-27', 'Permohonan Penggunaan Conblock MAA', 12, 18, 'Jam\'iyyah SD Islam Al Azhar 1', NULL, '1'),
(1234, '3600/XI/B/YPIA-Sek/1447.2025', '2025-11-27', 'Undangan Sdr. Mukhtar', 12, 18, 'Kepegawaian YPIA', NULL, '1'),
(1235, '-', '2025-11-27', 'Kerjasama Penyediaan Locker', 12, 19, 'Pop Box Indonesia', NULL, '1'),
(1236, '073/II/RSI/XI/2025', '2025-11-28', 'Permohonan Dana', 12, 19, 'PUSDOK TAMADDUN', NULL, '1'),
(1237, '019/11JAM.SDIA-1/2025', '2025-11-28', 'Permohonan', 12, 18, 'Jam\'iyyah SD Islam Al Azhar 1', NULL, '1'),
(1238, '3707/XII/B/YPIA-Sek/1447.2025', '2025-12-01', 'Undangan Shalat Shubuh di Masjid Agung Al Azhar', 12, 18, 'Sekretariat YPI Al Azhar', NULL, '1'),
(1239, '-', '2025-12-02', 'Permohonan Izin', 12, 19, 'Brilian Indonesia', NULL, '1'),
(1240, '002/LED-S/X/2025', '2025-12-02', 'Penawaran Harga', 12, 19, 'PT. Berkat Sempurna Rahmat', NULL, '1'),
(1241, '003/LED-S/X/2025', '2025-12-02', 'Penawaran Harga', 12, 19, 'PT. Berkat Sempurna Rahmat', NULL, '1'),
(1242, '002/SP/XI/2025', '2025-12-02', 'Permohonan Izin Kegiatan Flyering', 12, 19, 'Musholaku', NULL, '1'),
(1243, '1263/XI/KEP/YPIA-Sek/1447.2025', '2025-12-03', 'Surat Keputusan Pemberhentian Pegawai', 12, 18, 'Sekretariat YPI Al Azhar', NULL, '1'),
(1244, '3590/XI/B/YPIA-Sek/1447.2025', '2025-12-03', 'Surat Keterangan a.n H. Mukhtar Ibnu', 12, 18, 'Kepegawaian YPIA', NULL, '1'),
(1245, '3712/XII/B/YPIA-Sek/1447.2025', '2025-12-03', 'Pembinaan Awal Pegawai a.n Abdul Rohim', 12, 18, 'Kepegawaian YPIA', NULL, '1'),
(1246, '227/YPIA-Dirdaksos/B/XI/1447.2025', '2025-12-04', 'Undangan', 12, 18, 'Direktorat Dakwah & Sosial YPIA', NULL, '1'),
(1247, '127/YISC/XII/2025', '2025-12-04', 'Kegiatan Kajian Super', 12, 18, 'YISC Al Azhar', NULL, '1'),
(1248, '167/XII/YPIA/KBIHU-A/1447.2025', '2025-12-08', 'Izin Penggunan Lapangan Hijau', 12, 18, 'KBIHU Al Azhar', NULL, '1'),
(1249, '95/XII/JAMYY-SMAIA-1/1447.2025', '2025-12-08', 'Permohonan Peminjaman Fasilitas & Ruangan', 12, 18, 'Jam\'iyyah SMA Islam Al Azhar 1', NULL, '1'),
(1250, '276/C-12/UAI/XII/2025', '2025-12-09', 'Permohonan Koordinasi Parkir dan Gerbang', 12, 18, 'Universitas Al Azhar Indonesia', NULL, '1'),
(1251, '168/XII/YPIA/KBIHU-A/1447.2025', '2025-12-12', 'Peminjaman Layar Proyektor', 12, 18, 'KBIHU Al Azhar', NULL, '1'),
(1252, '-', '2025-12-12', 'Proposal Pembangunan Mushala', 12, 19, 'Pesantren Tahfizul Qur\'an Abdullah bin Mas\'ud', NULL, '1'),
(1253, '-', '2025-12-12', 'Undangan Silaturahmi', 12, 19, 'Mosque to Mosque (M2M)', NULL, '1'),
(1254, '11/PIA-MAA/X1447/2025', '2025-12-15', 'Permohonan Proposal Pembuatan Website PIA', 12, 18, 'PIA Al Azhar', NULL, '1'),
(1255, '046/PHBI/MT.MAN/2025', '2025-12-15', 'Undangan & Pengajuan Proposal', 12, 19, 'MT. Wal Mudzakaroh', NULL, '1'),
(1256, '-', '2025-12-16', 'Permohonan Cuti Tahunan', 12, 18, 'Khairul Basar', NULL, '1'),
(1257, '237/YPIA-Dirdaksos/B/XII/1447.2025', '2025-12-17', 'Undangan', 12, 18, 'Direktorat Dakwah & Sosial YPIA', NULL, '1'),
(1258, '421.3/636/009/MTs-IM/XII/2025', '2025-12-23', 'Permohonan Wakaf Al Qur\'an', 12, 19, 'Madrasah Tsanawiyah Ibnu Majah', NULL, '1'),
(1259, 'B-5610/Un.05/III.5/PP.00.9/12/2025', '2025-12-23', 'Pengantar Izin Penelitian Skripsi', 12, 19, 'UIN Sunan Gunung Djati Bandung', NULL, '1'),
(1260, '-', '2025-12-23', 'Permohonan Izin Kunjungan Tour di Masjid Agung Al Azhar', 12, 19, 'Walk Indies', NULL, '1'),
(1261, '-', '2025-12-24', 'Penawaran Instalasi CCTV', 12, 19, 'TV Shop', NULL, '1'),
(1262, '-', '2025-12-24', 'Permohonan Diskon Gedung', 12, 19, 'Nur Syafinatusyikah', NULL, '1'),
(1263, '421.3/636/009/MTs-IM/XII/2025', '2025-12-24', 'Permohonan Wakaf Al Qur\'an', 12, 19, 'Madrasah Tsanawiyah \"Ibnu Majah\"', NULL, '1'),
(1264, '090/TAA/XII/2025', '2025-12-24', 'Penutupan Sementara Operasional Parkir', 12, 18, 'Tanmiyah Al Azhar', NULL, '1'),
(1265, '007/B/TUM-ASIA/XII/2025', '2025-12-26', 'Permohonan Izin Pemanfaatan Lahan Parkir untuk Kegiatan Kampung Ramadhan ASIA', 12, 18, 'ASIA', NULL, '1'),
(1266, '-', '2025-12-27', 'Permohonan Izin Pengambilan Gambar', 12, 19, 'Jonathan Laskar', NULL, '1'),
(1267, '0598/I/K3/YPIA.SMAIA1/1447.2025', '2026-01-05', 'Pemakaian Aula Buya Hamka', 12, 18, 'SMA Islam Al Azhar 1', NULL, '1'),
(1268, '-', '2026-01-05', 'Penawaran Konsumsi Makanan Ramadhan 1447', 12, 19, 'Delmira Catering', NULL, '1'),
(1269, '097/I/YPIA/TKIA-1/1447.2026', '2026-01-07', 'Permohonan Kunjungan', 12, 18, 'KB/TK Islam Al Azhar 1 Keb. Baru', NULL, '1'),
(1270, '-', '2026-01-08', 'Penawaran Harga Jasa Cuci Lampu', 12, 19, 'Alvaro-Crystal', NULL, '1'),
(1271, '007/R-01/E/UAI/I/2026', '2026-01-09', 'Permohonan Izin Penggunaan Ruang Utama Masjid', 12, 18, 'Universitas Al Azhar Indonesia (UAI)', NULL, '1'),
(1272, '48/S.Pm/DIR/LAZWAF/I/1447.2026', '2026-01-09', 'Permohonan Peminjaman Area Masjid', 12, 18, 'LAZWAF Al Azhar', NULL, '1'),
(1273, '0101/PNW-MI/I/2026', '2026-01-09', 'Penawaran Jasa Shampoing Karpet', 12, 19, 'PT. Mata Intan', NULL, '1'),
(1274, '016/LAZ-AA/FUND-DIG/I/1447/2026', '2026-01-09', 'Permohonan Peminjaman Aula Buya Hamka', 12, 18, 'LAZWAF Al Azhar', NULL, '1'),
(1275, '-', '2026-01-09', 'Permohonan Izin Pengambilan Foto', 12, 19, 'Troveast Indonesia', NULL, '1'),
(1276, '664/I/K2/YPIA.SMPIA-1/1447.2026', '2026-01-12', 'Permohonan Pemakaian Ruang Utama Masjid', 12, 18, 'SMP Islam Al Azhar 1 Keb. Baru', NULL, '1'),
(1277, '015/FS/PPP/U/I/26', '2026-01-13', 'Permohonan Izin Pemotretan', 12, 19, 'Faraway Studios', NULL, '1'),
(1278, '1291/I/B/YPIA-Dir.Dikdasmen/1447', '2026-01-13', 'Peminjaman Aula Buya Hamka', 12, 18, 'Dikdasmen YPI Al Azhar', NULL, '1');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_unitkerja`
--

CREATE TABLE `tbl_unitkerja` (
  `id_unitkerja` int(11) UNSIGNED NOT NULL,
  `nama_unitkerja` varchar(255) DEFAULT NULL,
  `alamat_unitkerja` varchar(255) DEFAULT NULL,
  `n_unitkerja` varchar(255) DEFAULT NULL,
  `s_unitkerja` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;

--
-- Dumping data for table `tbl_unitkerja`
--

INSERT INTO `tbl_unitkerja` (`id_unitkerja`, `nama_unitkerja`, `alamat_unitkerja`, `n_unitkerja`, `s_unitkerja`) VALUES
(2, 'Masjid Agung Al Azhar', 'Jl. Sisingamangaraja Kebayoran Baru Jakarta Selatan 12110', 'Kemasjidan', 'Kabid Dakwah Dirat Daksos YPI Al Azhar'),
(3, 'YPI Al Azhar', 'Jalan Sisangamangaraja, Kebayoran Baru Jakarta Selatan', 'Sekretariat YPI Al Azhar', 'YPI Al Azhar');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_user`
--

CREATE TABLE `tbl_user` (
  `id_user` int(11) UNSIGNED NOT NULL,
  `nama_user` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `nohp` varchar(255) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `level` int(1) DEFAULT NULL,
  `foto_user` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;

--
-- Dumping data for table `tbl_user`
--

INSERT INTO `tbl_user` (`id_user`, `nama_user`, `email`, `nohp`, `password`, `level`, `foto_user`) VALUES
(11, 'Donarsi  Yosianto', 'donarazhar@gmail.com', '081286072703', '$2y$12$tzom8K9o0QTdaQ72LrYLs.i14Wyq/b9Q7RslUxGN3WSfStq6ZyZu.', 1, 'aee897d3b964255bd99ac9764.jpg'),
(13, 'Khairul Basar', 'khairulbasar@gmail.com', '081234567890', '$2y$12$tzom8K9o0QTdaQ72LrYLs.i14Wyq/b9Q7RslUxGN3WSfStq6ZyZu.', 1, '1635582638_d7e8b7247a0df89d9755.jpg'),
(17, 'Agus Soni Setiawan', 'agus@email.com', '082113761461', '$2y$12$tzom8K9o0QTdaQ72LrYLs.i14Wyq/b9Q7RslUxGN3WSfStq6ZyZu.', 3, 'preview.png'),
(18, 'Tubagus Adji Darma', 'tubagus@email.com', '08111393134', '123456', 3, 'preview.png'),
(19, 'Iding', 'iding@email.com', '087881595419', '123456', 3, 'preview.png'),
(20, 'Mukhtar', 'mukhtar@email.com', '0812345678', '123456', 3, 'preview.png'),
(21, 'Asep Komara', 'asepkomara@email.com', '081381449181', '123456', 3, 'preview.png'),
(22, 'Margono Darmo Utamo', 'margonodarmo@email.com', '085716408991', '123456', 3, 'preview.png'),
(23, 'Saepudin', 'saepudin@email.com', '0812345678', '123456', 3, 'preview.png'),
(24, 'Rohaeni', 'rohaeni@email.com', '081318446195', '123456', 3, 'preview.png'),
(25, 'Tutik Syafilyah R', 'tutik@email.com', '082114118682', '123456', 3, 'preview.png'),
(26, 'Dimas Gunarso S', 'dimasgunarso@email.com', '081315157994', '123456', 3, 'preview.png'),
(27, 'Acum Maulana', 'acummaulana@email.com', '081285910792', '123456', 3, 'preview.png'),
(28, 'Lelly', 'lelly.andriani@gmail.com', '0818767404', 'alazhar123', 3, 'preview.png'),
(29, 'Lelly Andriani', 'llelly.andriani@gmail.com', '0818767404', 'alazhar', 3, 'preview.png'),
(30, 'Elang', 'aldorivaldo046@gmail.com', '089524387208', 'jendralsudirman24', 3, 'preview.png'),
(31, 'AGUS SONI SETIAWAN', 'agussoni86@gmail.com', '08992883077', '123456', 3, 'preview.png'),
(34, 'Bachrizaldi Prayoga', 'bachrizaldipr@gmail.com', '082246773657', 'maydaymayday', 3, 'preview.png'),
(48, 'Haji Tatang Komara', 'tatangkomara@gmail.com', '081247854125', '$2y$12$WBLmG55EQwoHPO4JUr7eMOsM6bdlHpLPDFs06URI40DGnYSwh/wtq', NULL, '18012024.jpg'),
(51, 'Januar Yazid', 'januar@gmail.com', '081247854125', '$2y$12$fHQBIxTyDZf2ZxKkpnxTt.tvodKzchVgg9uRYxJ8HzuJC30hrCAXS', NULL, '634774792cb3f76b5b2ca0e95.jpg'),
(52, 'Kamil Azhar', 'kamil@email.com', '08812872838', '$2y$12$feksEcnRS49aS//mMjg7tefR3vzfN1JL47b/kMrXXmdXiOQ7d1Ab2', NULL, '898ac276d0f25f65b29623212.jpg');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id_admin`);

--
-- Indexes for table `akhwat`
--
ALTER TABLE `akhwat`
  ADD PRIMARY KEY (`id_akhwat`);

--
-- Indexes for table `ikhwan`
--
ALTER TABLE `ikhwan`
  ADD PRIMARY KEY (`id_ikhwan`);

--
-- Indexes for table `inventaris_bagian`
--
ALTER TABLE `inventaris_bagian`
  ADD PRIMARY KEY (`id_bagian`);

--
-- Indexes for table `inventaris_datainventaris`
--
ALTER TABLE `inventaris_datainventaris`
  ADD PRIMARY KEY (`id_datainventaris`);

--
-- Indexes for table `inventaris_kategori`
--
ALTER TABLE `inventaris_kategori`
  ADD PRIMARY KEY (`id_kategori`);

--
-- Indexes for table `inventaris_merk`
--
ALTER TABLE `inventaris_merk`
  ADD PRIMARY KEY (`id_merk`);

--
-- Indexes for table `inventaris_perawatan`
--
ALTER TABLE `inventaris_perawatan`
  ADD PRIMARY KEY (`id_perawatan`);

--
-- Indexes for table `inventaris_satuan`
--
ALTER TABLE `inventaris_satuan`
  ADD PRIMARY KEY (`id_satuan`);

--
-- Indexes for table `marbout_bahasa`
--
ALTER TABLE `marbout_bahasa`
  ADD PRIMARY KEY (`id_bahasa`);

--
-- Indexes for table `marbout_datakel`
--
ALTER TABLE `marbout_datakel`
  ADD PRIMARY KEY (`id_datakel`),
  ADD UNIQUE KEY `id_marbout` (`id_marbout`);

--
-- Indexes for table `marbout_datakel2`
--
ALTER TABLE `marbout_datakel2`
  ADD PRIMARY KEY (`id_datakel2`);

--
-- Indexes for table `marbout_datakel3`
--
ALTER TABLE `marbout_datakel3`
  ADD PRIMARY KEY (`id_datakel3`);

--
-- Indexes for table `marbout_jabatan`
--
ALTER TABLE `marbout_jabatan`
  ADD PRIMARY KEY (`id_jabatan`);

--
-- Indexes for table `marbout_kategori_eselon`
--
ALTER TABLE `marbout_kategori_eselon`
  ADD PRIMARY KEY (`id_kateselon`);

--
-- Indexes for table `marbout_kategori_jabatan`
--
ALTER TABLE `marbout_kategori_jabatan`
  ADD PRIMARY KEY (`id_katjabatan`);

--
-- Indexes for table `marbout_mutasi`
--
ALTER TABLE `marbout_mutasi`
  ADD PRIMARY KEY (`id_mutasi`);

--
-- Indexes for table `marbout_pelanggaran`
--
ALTER TABLE `marbout_pelanggaran`
  ADD PRIMARY KEY (`id_pelanggaran`);

--
-- Indexes for table `marbout_penghargaan`
--
ALTER TABLE `marbout_penghargaan`
  ADD PRIMARY KEY (`id_penghargaan`);

--
-- Indexes for table `marbout_penugasan`
--
ALTER TABLE `marbout_penugasan`
  ADD PRIMARY KEY (`id_penugasan`);

--
-- Indexes for table `marbout_sekolah`
--
ALTER TABLE `marbout_sekolah`
  ADD PRIMARY KEY (`id_sekolah`);

--
-- Indexes for table `marbout_seminar`
--
ALTER TABLE `marbout_seminar`
  ADD PRIMARY KEY (`id_seminar`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `murobi`
--
ALTER TABLE `murobi`
  ADD PRIMARY KEY (`id_murobi`);

--
-- Indexes for table `pasangan`
--
ALTER TABLE `pasangan`
  ADD PRIMARY KEY (`id_pasangan`),
  ADD KEY `id_pilihan_pasangan` (`id_pilihan_pasangan`);

--
-- Indexes for table `pilihan`
--
ALTER TABLE `pilihan`
  ADD PRIMARY KEY (`id_pilihan`),
  ADD KEY `id_pilihan_ikhwan` (`id_pilihan_ikhwan`),
  ADD KEY `id_pilihan_akhwat` (`id_pilihan_akhwat`);

--
-- Indexes for table `presensi_laporkerja`
--
ALTER TABLE `presensi_laporkerja`
  ADD PRIMARY KEY (`id_laporkerja`);

--
-- Indexes for table `tbl_arsip`
--
ALTER TABLE `tbl_arsip`
  ADD PRIMARY KEY (`id_arsip`);

--
-- Indexes for table `tbl_asalsurat`
--
ALTER TABLE `tbl_asalsurat`
  ADD PRIMARY KEY (`id_asalsurat`);

--
-- Indexes for table `tbl_bahasa`
--
ALTER TABLE `tbl_bahasa`
  ADD PRIMARY KEY (`id_bahasa`);

--
-- Indexes for table `tbl_formulirkonsultasi`
--
ALTER TABLE `tbl_formulirkonsultasi`
  ADD PRIMARY KEY (`id_fk`);

--
-- Indexes for table `tbl_hakakses`
--
ALTER TABLE `tbl_hakakses`
  ADD PRIMARY KEY (`id_hakakses`),
  ADD UNIQUE KEY `name` (`nama_hakakses`);

--
-- Indexes for table `tbl_imam`
--
ALTER TABLE `tbl_imam`
  ADD PRIMARY KEY (`id_imam`);

--
-- Indexes for table `tbl_infaq`
--
ALTER TABLE `tbl_infaq`
  ADD PRIMARY KEY (`id_infaq`);

--
-- Indexes for table `tbl_jamaah`
--
ALTER TABLE `tbl_jamaah`
  ADD PRIMARY KEY (`id_user`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `tbl_jeniskonsultasi`
--
ALTER TABLE `tbl_jeniskonsultasi`
  ADD PRIMARY KEY (`id_jeniskonsultasi`);

--
-- Indexes for table `tbl_jenispengislaman`
--
ALTER TABLE `tbl_jenispengislaman`
  ADD PRIMARY KEY (`id_jenispengislaman`);

--
-- Indexes for table `tbl_jobtitle`
--
ALTER TABLE `tbl_jobtitle`
  ADD PRIMARY KEY (`id_jobtitle`);

--
-- Indexes for table `tbl_kategori`
--
ALTER TABLE `tbl_kategori`
  ADD PRIMARY KEY (`id_kategori`);

--
-- Indexes for table `tbl_kategorilayanan`
--
ALTER TABLE `tbl_kategorilayanan`
  ADD PRIMARY KEY (`id_kategorilayanan`);

--
-- Indexes for table `tbl_komik`
--
ALTER TABLE `tbl_komik`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_level`
--
ALTER TABLE `tbl_level`
  ADD PRIMARY KEY (`id_level`);

--
-- Indexes for table `tbl_marbout`
--
ALTER TABLE `tbl_marbout`
  ADD PRIMARY KEY (`id_marbout`),
  ADD UNIQUE KEY `nip` (`nip`);
ALTER TABLE `tbl_marbout` ADD FULLTEXT KEY `nip_2` (`nip`);

--
-- Indexes for table `tbl_orang`
--
ALTER TABLE `tbl_orang`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_pendidikan`
--
ALTER TABLE `tbl_pendidikan`
  ADD PRIMARY KEY (`id_pendidikan`);

--
-- Indexes for table `tbl_program`
--
ALTER TABLE `tbl_program`
  ADD PRIMARY KEY (`id_program`);

--
-- Indexes for table `tbl_sertifikasi`
--
ALTER TABLE `tbl_sertifikasi`
  ADD PRIMARY KEY (`id_sertifikasi`);

--
-- Indexes for table `tbl_sertifikatpengislaman`
--
ALTER TABLE `tbl_sertifikatpengislaman`
  ADD PRIMARY KEY (`id_sp`);

--
-- Indexes for table `tbl_skill`
--
ALTER TABLE `tbl_skill`
  ADD PRIMARY KEY (`id_skill`);

--
-- Indexes for table `tbl_sorgan`
--
ALTER TABLE `tbl_sorgan`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_statuspgw`
--
ALTER TABLE `tbl_statuspgw`
  ADD PRIMARY KEY (`id_statuspgw`);

--
-- Indexes for table `tbl_tamu`
--
ALTER TABLE `tbl_tamu`
  ADD PRIMARY KEY (`id_tamu`);

--
-- Indexes for table `tbl_transaksisurat`
--
ALTER TABLE `tbl_transaksisurat`
  ADD PRIMARY KEY (`id_transaksisurat`);

--
-- Indexes for table `tbl_unitkerja`
--
ALTER TABLE `tbl_unitkerja`
  ADD PRIMARY KEY (`id_unitkerja`);

--
-- Indexes for table `tbl_user`
--
ALTER TABLE `tbl_user`
  ADD PRIMARY KEY (`id_user`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `inventaris_bagian`
--
ALTER TABLE `inventaris_bagian`
  MODIFY `id_bagian` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `inventaris_datainventaris`
--
ALTER TABLE `inventaris_datainventaris`
  MODIFY `id_datainventaris` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=83;

--
-- AUTO_INCREMENT for table `inventaris_kategori`
--
ALTER TABLE `inventaris_kategori`
  MODIFY `id_kategori` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `inventaris_merk`
--
ALTER TABLE `inventaris_merk`
  MODIFY `id_merk` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=59;

--
-- AUTO_INCREMENT for table `inventaris_perawatan`
--
ALTER TABLE `inventaris_perawatan`
  MODIFY `id_perawatan` int(25) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `inventaris_satuan`
--
ALTER TABLE `inventaris_satuan`
  MODIFY `id_satuan` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `marbout_bahasa`
--
ALTER TABLE `marbout_bahasa`
  MODIFY `id_bahasa` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `marbout_datakel`
--
ALTER TABLE `marbout_datakel`
  MODIFY `id_datakel` int(25) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `marbout_datakel2`
--
ALTER TABLE `marbout_datakel2`
  MODIFY `id_datakel2` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `marbout_datakel3`
--
ALTER TABLE `marbout_datakel3`
  MODIFY `id_datakel3` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `marbout_jabatan`
--
ALTER TABLE `marbout_jabatan`
  MODIFY `id_jabatan` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=93;

--
-- AUTO_INCREMENT for table `marbout_kategori_eselon`
--
ALTER TABLE `marbout_kategori_eselon`
  MODIFY `id_kateselon` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `marbout_kategori_jabatan`
--
ALTER TABLE `marbout_kategori_jabatan`
  MODIFY `id_katjabatan` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `marbout_mutasi`
--
ALTER TABLE `marbout_mutasi`
  MODIFY `id_mutasi` int(25) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `marbout_pelanggaran`
--
ALTER TABLE `marbout_pelanggaran`
  MODIFY `id_pelanggaran` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `marbout_penghargaan`
--
ALTER TABLE `marbout_penghargaan`
  MODIFY `id_penghargaan` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `marbout_penugasan`
--
ALTER TABLE `marbout_penugasan`
  MODIFY `id_penugasan` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `marbout_sekolah`
--
ALTER TABLE `marbout_sekolah`
  MODIFY `id_sekolah` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `marbout_seminar`
--
ALTER TABLE `marbout_seminar`
  MODIFY `id_seminar` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `presensi_laporkerja`
--
ALTER TABLE `presensi_laporkerja`
  MODIFY `id_laporkerja` int(25) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `tbl_arsip`
--
ALTER TABLE `tbl_arsip`
  MODIFY `id_arsip` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `tbl_asalsurat`
--
ALTER TABLE `tbl_asalsurat`
  MODIFY `id_asalsurat` int(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT for table `tbl_bahasa`
--
ALTER TABLE `tbl_bahasa`
  MODIFY `id_bahasa` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `tbl_formulirkonsultasi`
--
ALTER TABLE `tbl_formulirkonsultasi`
  MODIFY `id_fk` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=40;

--
-- AUTO_INCREMENT for table `tbl_hakakses`
--
ALTER TABLE `tbl_hakakses`
  MODIFY `id_hakakses` int(3) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `tbl_imam`
--
ALTER TABLE `tbl_imam`
  MODIFY `id_imam` int(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=35;

--
-- AUTO_INCREMENT for table `tbl_infaq`
--
ALTER TABLE `tbl_infaq`
  MODIFY `id_infaq` int(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `tbl_jamaah`
--
ALTER TABLE `tbl_jamaah`
  MODIFY `id_user` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `tbl_jeniskonsultasi`
--
ALTER TABLE `tbl_jeniskonsultasi`
  MODIFY `id_jeniskonsultasi` int(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT for table `tbl_jenispengislaman`
--
ALTER TABLE `tbl_jenispengislaman`
  MODIFY `id_jenispengislaman` int(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT for table `tbl_jobtitle`
--
ALTER TABLE `tbl_jobtitle`
  MODIFY `id_jobtitle` int(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `tbl_kategori`
--
ALTER TABLE `tbl_kategori`
  MODIFY `id_kategori` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `tbl_kategorilayanan`
--
ALTER TABLE `tbl_kategorilayanan`
  MODIFY `id_kategorilayanan` int(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT for table `tbl_komik`
--
ALTER TABLE `tbl_komik`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=39;

--
-- AUTO_INCREMENT for table `tbl_level`
--
ALTER TABLE `tbl_level`
  MODIFY `id_level` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_marbout`
--
ALTER TABLE `tbl_marbout`
  MODIFY `id_marbout` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `tbl_orang`
--
ALTER TABLE `tbl_orang`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=101;

--
-- AUTO_INCREMENT for table `tbl_pendidikan`
--
ALTER TABLE `tbl_pendidikan`
  MODIFY `id_pendidikan` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `tbl_program`
--
ALTER TABLE `tbl_program`
  MODIFY `id_program` int(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `tbl_sertifikasi`
--
ALTER TABLE `tbl_sertifikasi`
  MODIFY `id_sertifikasi` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `tbl_sertifikatpengislaman`
--
ALTER TABLE `tbl_sertifikatpengislaman`
  MODIFY `id_sp` int(5) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_skill`
--
ALTER TABLE `tbl_skill`
  MODIFY `id_skill` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `tbl_sorgan`
--
ALTER TABLE `tbl_sorgan`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `tbl_statuspgw`
--
ALTER TABLE `tbl_statuspgw`
  MODIFY `id_statuspgw` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `tbl_tamu`
--
ALTER TABLE `tbl_tamu`
  MODIFY `id_tamu` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=76;

--
-- AUTO_INCREMENT for table `tbl_transaksisurat`
--
ALTER TABLE `tbl_transaksisurat`
  MODIFY `id_transaksisurat` int(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1279;

--
-- AUTO_INCREMENT for table `tbl_unitkerja`
--
ALTER TABLE `tbl_unitkerja`
  MODIFY `id_unitkerja` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `tbl_user`
--
ALTER TABLE `tbl_user`
  MODIFY `id_user` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=53;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `pasangan`
--
ALTER TABLE `pasangan`
  ADD CONSTRAINT `pasangan_ibfk_1` FOREIGN KEY (`id_pilihan_pasangan`) REFERENCES `pilihan` (`id_pilihan`);

--
-- Constraints for table `pilihan`
--
ALTER TABLE `pilihan`
  ADD CONSTRAINT `pilihan_ibfk_1` FOREIGN KEY (`id_pilihan_ikhwan`) REFERENCES `ikhwan` (`id_ikhwan`),
  ADD CONSTRAINT `pilihan_ibfk_2` FOREIGN KEY (`id_pilihan_akhwat`) REFERENCES `akhwat` (`id_akhwat`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
