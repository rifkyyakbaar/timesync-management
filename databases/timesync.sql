-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 24, 2025 at 09:42 AM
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
-- Database: `timesync`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `admin_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`admin_id`, `user_id`) VALUES
(1, 1);

-- --------------------------------------------------------

--
-- Table structure for table `anggota_ukm`
--

CREATE TABLE `anggota_ukm` (
  `anggota_ukm_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `ukm_id` int(11) NOT NULL,
  `status` enum('aktif','nonaktif') DEFAULT 'aktif'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `anggota_ukm`
--

INSERT INTO `anggota_ukm` (`anggota_ukm_id`, `user_id`, `ukm_id`, `status`) VALUES
(1, 3, 1, 'aktif');

-- --------------------------------------------------------

--
-- Table structure for table `jadwal_gambar`
--

CREATE TABLE `jadwal_gambar` (
  `jadwal_gambar_id` int(11) NOT NULL,
  `kegiatan_id` int(11) NOT NULL,
  `image_url` varchar(255) NOT NULL,
  `keterangan` varchar(100) DEFAULT NULL,
  `uploaded_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `jadwal_gambar`
--

INSERT INTO `jadwal_gambar` (`jadwal_gambar_id`, `kegiatan_id`, `image_url`, `keterangan`, `uploaded_at`) VALUES
(1, 1, 'jadwalUkmSenbud.png', 'jadwal UKMU SENBUD', '2025-06-18 07:38:58'),
(2, 2, 'jadwalPrima.png', 'jadwal UKM PRIMA', '2025-06-19 07:40:07');

-- --------------------------------------------------------

--
-- Table structure for table `kalender_kegiatan`
--

CREATE TABLE `kalender_kegiatan` (
  `kalender_id` int(11) NOT NULL,
  `kegiatan_id` int(11) NOT NULL,
  `ukm_id` int(11) NOT NULL,
  `periode` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kalender_kegiatan`
--

INSERT INTO `kalender_kegiatan` (`kalender_id`, `kegiatan_id`, `ukm_id`, `periode`) VALUES
(1, 1, 1, '2025'),
(2, 2, 2, '2025');

-- --------------------------------------------------------

--
-- Table structure for table `kegiatan`
--

CREATE TABLE `kegiatan` (
  `kegiatan_id` int(11) NOT NULL,
  `ukm_id` int(11) NOT NULL,
  `nama_kegiatan` varchar(150) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `tanggal_mulai` date DEFAULT NULL,
  `tanggal_selesai` date DEFAULT NULL,
  `lokasi` varchar(100) DEFAULT NULL,
  `link_pendaftaran` varchar(255) DEFAULT NULL,
  `deadline_pendaftaran` date DEFAULT NULL,
  `gambar` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kegiatan`
--

INSERT INTO `kegiatan` (`kegiatan_id`, `ukm_id`, `nama_kegiatan`, `deskripsi`, `tanggal_mulai`, `tanggal_selesai`, `lokasi`, `link_pendaftaran`, `deadline_pendaftaran`, `gambar`) VALUES
(1, 1, 'PKM UKMU SENBUD', 'acara penerimaan anggota SENBUD', '2025-06-01', '2025-06-04', 'Mataram', 'laskdfeudfnvsekjgmrdseu', '2025-05-31', NULL),
(2, 2, 'PKM UKM PRIMA', 'penerimaan anggota UKM PRIMA', '2025-06-05', '2025-06-07', 'KLU', 'ksjdhfkjsberksvubrs', '2025-06-04', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `notifikasi`
--

CREATE TABLE `notifikasi` (
  `notifikasi_id` int(11) NOT NULL,
  `isi_pesan` text DEFAULT NULL,
  `tanggal_kirim` timestamp NOT NULL DEFAULT current_timestamp(),
  `ukm_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `notifikasi`
--

INSERT INTO `notifikasi` (`notifikasi_id`, `isi_pesan`, `tanggal_kirim`, `ukm_id`) VALUES
(1, 'selamat pagi', '2025-06-02 13:36:57', 1),
(2, 'selamat malam', '2025-06-03 13:38:50', 2);

-- --------------------------------------------------------

--
-- Table structure for table `pendaftaran_kegiatan`
--

CREATE TABLE `pendaftaran_kegiatan` (
  `pendaftaran_id` int(11) NOT NULL,
  `kegiatan_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `status_pendaftaran` enum('pending','diterima','ditolak') DEFAULT 'pending',
  `tanggal_daftar` date DEFAULT curdate()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `pengurus_ukm`
--

CREATE TABLE `pengurus_ukm` (
  `pengurus_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `ukm_id` int(11) NOT NULL,
  `periode_kepengurusan` varchar(20) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `plaintext_password` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pengurus_ukm`
--

INSERT INTO `pengurus_ukm` (`pengurus_id`, `user_id`, `ukm_id`, `periode_kepengurusan`, `created_at`, `plaintext_password`) VALUES
(1, 2, 1, '2025', '2025-06-22 20:56:24', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `struktur_kepengurusan`
--

CREATE TABLE `struktur_kepengurusan` (
  `struktur_id` int(11) NOT NULL,
  `pengurus_id` int(11) NOT NULL,
  `jabatan` varchar(50) NOT NULL,
  `divisi` varchar(100) DEFAULT NULL,
  `periode` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `struktur_kepengurusan`
--

INSERT INTO `struktur_kepengurusan` (`struktur_id`, `pengurus_id`, `jabatan`, `divisi`, `periode`) VALUES
(1, 1, 'Ketua Umum', 'Pengurus Inti', '2025');

-- --------------------------------------------------------

--
-- Table structure for table `ukm`
--

CREATE TABLE `ukm` (
  `ukm_id` int(11) NOT NULL,
  `nama_ukm` varchar(100) NOT NULL,
  `logo_url` varchar(255) DEFAULT NULL,
  `tentang` text DEFAULT NULL,
  `visi` text DEFAULT NULL,
  `misi` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `ukm`
--

INSERT INTO `ukm` (`ukm_id`, `nama_ukm`, `logo_url`, `tentang`, `visi`, `misi`) VALUES
(1, 'UKMU Seni dan Budaya', 'logo-senbud.png', 'UKMU Seni dan Budaya Universitas Mataram adalah salah satu unit kegiatan mahasiswa yang bergerak di bidang seni dan budaya di lingkungan Universitas Mataram. UKM ini menjadi wadah bagi mahasiswa yang memiliki minat dan bakat dalam berbagai bentuk kesenian, baik tradisional maupun modern. Melalui UKMU Seni, mahasiswa dapat menyalurkan ekspresi kreatif mereka dalam bidang seperti musik, tari, teater, seni rupa, dan lainnya. Selain itu, UKM ini juga turut berperan dalam melestarikan budaya lokal serta memperkenalkannya kepada khalayak yang lebih luas, baik melalui pertunjukan, pameran, maupun kegiatan seni lainnya. UKMU Seni bersifat terbuka untuk semua mahasiswa dari berbagai jurusan, dan menjadi ruang yang mendorong pengembangan diri, kerja sama tim, serta semangat berkesenian di lingkungan kampus. Seiring berjalannya waktu, UKMU Seni dan Budaya juga berkembang menjadi komunitas yang aktif dalam merespons isu-isu sosial dan budaya melalui karya seni. Kegiatan yang diinisiasi tidak hanya berorientasi pada hiburan, tetapi juga memiliki nilai edukatif, reflektif, dan inspiratif. Dalam beberapa kesempatan, UKM ini turut serta dalam kegiatan seni di tingkat daerah maupun nasional, sehingga mampu membawa nama baik Universitas Mataram di kancah yang lebih luas. Dengan semangat kolektif, kekeluargaan, dan profesionalitas, UKMU Seni terus berkomitmen untuk menjadi garda depan dalam menjaga semangat berkesenian dan keberagaman budaya di kalangan mahasiswa.', 'Menjadi wadah unggul, inklusif, dan progresif dalam pengembangan seni dan budaya di lingkungan mahasiswa Universitas Mataram yang berlandaskan pada semangat pelestarian budaya, ekspresi kreatif, dan kontribusi sosial.', 'Mewadahi dan mengembangkan minat serta bakat mahasiswa dalam berbagai bidang seni, baik tradisional maupun modern, melalui kegiatan yang terstruktur dan berkelanjutan.'),
(2, 'PRIMA', 'prima.jpg', 'UKM PRIMA adalah Unit Kegiatan Mahasiswa Penalaran dan Riset Ilmiah Mahasiswa Universitas Mataram, sebuah organisasi yang berfokus pada pengembangan kemampuan penalaran dan riset ilmiah mahasiswa, melalui berbagai kegiatan seperti workshop, seminar, kompetisi ilmiah, dan diskusi rutin, guna menumbuhkan budaya riset dan inovasi di kalangan mahasiswa.', 'membangun budaya riset yang kondusif dengan proses berpikir kreatif dan inovatif yang siap berkarya untuk bangsa', 'mengembangkan penalaran, meningkatkan kemampuan riset dan publikasi ilmiah, memacu kreativitas dan inovasi mahasiswa, mempererat hubungan dengan lembaga internal dan eksternal, serta menjadi wadah aspirasi dan pengembangan potensi mahasiswa.');

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `user_id` int(11) NOT NULL,
  `nama` varchar(60) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `role` enum('admin','pengurus','anggota') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`user_id`, `nama`, `username`, `password_hash`, `email`, `role`) VALUES
(1, 'Irfan Jayadi', 'irfan', '$2y$10$GmeCqgQDMqU0BxqAQtvz.uJRjJ5DDl5kTOyaqbd5wuvjI8Ul5QAa2', 'irfan@gmail.com', 'admin'),
(2, 'Rifky Akbar Utomo Putra', 'rifky', '$2y$10$SHpn3/JmjzbB1pJ.Icf1wO5V8DLAiVrTBXF1qXv1YBNk/bt3r8paq', 'rifky@gmail.com', 'pengurus'),
(3, 'Danang Adiwijaya', 'danang', '$2y$10$1zx5aWjV.4TZe9u23ehsK.3.TARcSDsFzBS4CZKU5dNqsNn0sEpdu', 'danang@gmail.com', 'anggota');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`admin_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `anggota_ukm`
--
ALTER TABLE `anggota_ukm`
  ADD PRIMARY KEY (`anggota_ukm_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `ukm_id` (`ukm_id`);

--
-- Indexes for table `jadwal_gambar`
--
ALTER TABLE `jadwal_gambar`
  ADD PRIMARY KEY (`jadwal_gambar_id`),
  ADD KEY `kegiatan_id` (`kegiatan_id`);

--
-- Indexes for table `kalender_kegiatan`
--
ALTER TABLE `kalender_kegiatan`
  ADD PRIMARY KEY (`kalender_id`),
  ADD KEY `kegiatan_id` (`kegiatan_id`),
  ADD KEY `ukm_id` (`ukm_id`);

--
-- Indexes for table `kegiatan`
--
ALTER TABLE `kegiatan`
  ADD PRIMARY KEY (`kegiatan_id`),
  ADD KEY `ukm_id` (`ukm_id`);

--
-- Indexes for table `notifikasi`
--
ALTER TABLE `notifikasi`
  ADD PRIMARY KEY (`notifikasi_id`),
  ADD KEY `ukm_id` (`ukm_id`);

--
-- Indexes for table `pendaftaran_kegiatan`
--
ALTER TABLE `pendaftaran_kegiatan`
  ADD PRIMARY KEY (`pendaftaran_id`),
  ADD KEY `kegiatan_id` (`kegiatan_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `pengurus_ukm`
--
ALTER TABLE `pengurus_ukm`
  ADD PRIMARY KEY (`pengurus_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `ukm_id` (`ukm_id`);

--
-- Indexes for table `struktur_kepengurusan`
--
ALTER TABLE `struktur_kepengurusan`
  ADD PRIMARY KEY (`struktur_id`),
  ADD KEY `pengurus_id` (`pengurus_id`);

--
-- Indexes for table `ukm`
--
ALTER TABLE `ukm`
  ADD PRIMARY KEY (`ukm_id`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `admin_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `anggota_ukm`
--
ALTER TABLE `anggota_ukm`
  MODIFY `anggota_ukm_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `jadwal_gambar`
--
ALTER TABLE `jadwal_gambar`
  MODIFY `jadwal_gambar_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `kalender_kegiatan`
--
ALTER TABLE `kalender_kegiatan`
  MODIFY `kalender_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `kegiatan`
--
ALTER TABLE `kegiatan`
  MODIFY `kegiatan_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `notifikasi`
--
ALTER TABLE `notifikasi`
  MODIFY `notifikasi_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `pendaftaran_kegiatan`
--
ALTER TABLE `pendaftaran_kegiatan`
  MODIFY `pendaftaran_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `pengurus_ukm`
--
ALTER TABLE `pengurus_ukm`
  MODIFY `pengurus_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `struktur_kepengurusan`
--
ALTER TABLE `struktur_kepengurusan`
  MODIFY `struktur_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `ukm`
--
ALTER TABLE `ukm`
  MODIFY `ukm_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `admin`
--
ALTER TABLE `admin`
  ADD CONSTRAINT `admin_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `user` (`user_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `anggota_ukm`
--
ALTER TABLE `anggota_ukm`
  ADD CONSTRAINT `anggota_ukm_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `user` (`user_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `anggota_ukm_ibfk_2` FOREIGN KEY (`ukm_id`) REFERENCES `ukm` (`ukm_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `jadwal_gambar`
--
ALTER TABLE `jadwal_gambar`
  ADD CONSTRAINT `jadwal_gambar_ibfk_1` FOREIGN KEY (`kegiatan_id`) REFERENCES `kegiatan` (`kegiatan_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `kalender_kegiatan`
--
ALTER TABLE `kalender_kegiatan`
  ADD CONSTRAINT `kalender_kegiatan_ibfk_1` FOREIGN KEY (`kegiatan_id`) REFERENCES `kegiatan` (`kegiatan_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `kalender_kegiatan_ibfk_2` FOREIGN KEY (`ukm_id`) REFERENCES `ukm` (`ukm_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `kegiatan`
--
ALTER TABLE `kegiatan`
  ADD CONSTRAINT `kegiatan_ibfk_1` FOREIGN KEY (`ukm_id`) REFERENCES `ukm` (`ukm_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `pendaftaran_kegiatan`
--
ALTER TABLE `pendaftaran_kegiatan`
  ADD CONSTRAINT `pendaftaran_kegiatan_ibfk_1` FOREIGN KEY (`kegiatan_id`) REFERENCES `kegiatan` (`kegiatan_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `pendaftaran_kegiatan_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `user` (`user_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `pengurus_ukm`
--
ALTER TABLE `pengurus_ukm`
  ADD CONSTRAINT `pengurus_ukm_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `user` (`user_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `pengurus_ukm_ibfk_2` FOREIGN KEY (`ukm_id`) REFERENCES `ukm` (`ukm_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `struktur_kepengurusan`
--
ALTER TABLE `struktur_kepengurusan`
  ADD CONSTRAINT `struktur_kepengurusan_ibfk_1` FOREIGN KEY (`pengurus_id`) REFERENCES `pengurus_ukm` (`pengurus_id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
