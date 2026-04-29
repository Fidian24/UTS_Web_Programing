-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 29, 2026 at 09:32 AM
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
-- Database: `db_blog`
--

-- --------------------------------------------------------

--
-- Table structure for table `artikel`
--

CREATE TABLE `artikel` (
  `id` int(11) NOT NULL,
  `id_penulis` int(11) NOT NULL,
  `id_kategori` int(11) NOT NULL,
  `judul` varchar(255) NOT NULL,
  `isi` text NOT NULL,
  `gambar` varchar(255) NOT NULL,
  `hari_tanggal` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `artikel`
--

INSERT INTO `artikel` (`id`, `id_penulis`, `id_kategori`, `judul`, `isi`, `gambar`, `hari_tanggal`) VALUES
(2, 2, 1, 'Laut Bercerita', 'Jakarta, Maret 1998. Di sebuah rumah susun, mahasiswa bernama Biru Laut disergap oleh empat lelaki tak dikenal. Bersama kawan-kawannya, ia dibawa ke sebuah tempat yang tak dikenal. Berbulan-bulan mereka disekap, diinterogasi, dan disiksa agar bersedia menjawab satu pertanyaan penting: siapakah yang berdiri di balik gerakan aktivis tersebut?\r\n\r\nTahun 2000, Asmara Jati adik Laut bersama Tim Komisi Orang Hilang mencoba mencari jejak mereka yang lenyap. Di tengah ketidakpastian, keluarga para korban tetap menanti di meja makan, membiarkan satu piring tetap kosong, berharap sang tercinta suatu saat akan pulang.\r\n\r\nNovel ini merupakan sebuah pengingat akan sejarah kelam Indonesia, tentang cinta yang tak akan luntur, dan tentang mereka yang tak pernah menyerah mencari kebenaran.', 'gambar_69ee043e686714.79900877.jpg', 'Minggu, 26 April 2026 | 19:25'),
(3, 3, 2, 'Seporsi Mie Ayam Sebelum Mati', 'Jakarta. Di tengah hiruk-pikuk kota yang tak pernah tidur, seorang pemuda merasa telah sampai pada batas akhirnya. Ia merasa hidupnya hanyalah kumpulan kegagalan yang tak berujung. Sebelum benar-benar menyerah, ia memutuskan untuk mencari satu alasan terakhir sesuatu yang sederhana, seperti menikmati seporsi mie ayam yang barangkali bisa menahannya sedikit lebih lama di dunia ini.\r\n\r\nPerjalanan mencari \"alasan\" itu membawanya pada pertemuan-pertemuan tak terduga dengan orang-orang asing yang menyimpan luka serupa. Lewat dialog-dialog jujur di warung pinggir jalan, ia mulai menyadari bahwa setiap orang sedang berjuang dengan hantunya masing-masing, dan bahwa kebahagiaan terkadang terselip di antara helai mi dan hangatnya kuah kaldu.\r\n\r\nNovel ini merupakan sebuah pelukan hangat bagi siapa saja yang sedang merasa lelah, tentang berdamai dengan diri sendiri, dan tentang keberanian untuk terus melanjutkan hidup meski dalam langkah yang paling kecil sekalipun.', 'gambar_69ee070265ce35.56850254.jpg', 'Minggu, 26 April 2026 | 19:37'),
(4, 4, 3, 'Home Sweet Loan', 'Kaluna adalah seorang pejuang sandwich generation yang bekerja keras demi satu impian besar: memiliki rumah sendiri. Di tengah gaji yang pas-pasan dan kebutuhan keluarga yang tak ada habisnya, Kaluna harus memutar otak untuk menabung setiap rupiah. Bersama tiga sahabatnya yang memiliki masalah finansial berbeda, Kaluna berjuang menembus kerasnya realita properti di ibu kota yang harganya kian tak masuk akal.\r\n\r\nNovel ini merupakan potret jujur kehidupan dewasa muda di perkotaan, tentang dilema antara bakti kepada keluarga dan ambisi pribadi, serta perjuangan mencari tempat yang benar-benar bisa disebut sebagai \"pulang\".', 'gambar_69ee0974ed4be8.35142386.jpg', 'Minggu, 26 April 2026 | 19:47'),
(5, 5, 4, 'Nanti Kita Cerita Tentang Hari Ini', 'si Artikel:\r\nSetiap keluarga punya rahasia, dan setiap anak punya luka yang tidak diceritakan kepada orang tuanya. Lewat pesan-pesan singkat dari seorang ibu kepada anaknya, kita melihat bahwa apa yang tampak sempurna dari luar seringkali menyimpan patah hati di dalamnya. Tentang anak sulung yang harus selalu kuat, anak tengah yang sering terabaikan, dan anak bungsu yang selalu dilindungi namun ingin bebas.\r\n\r\nBuku ini adalah pelukan bagi mereka yang merasa \"asing\" di rumah sendiri. Mengingatkan kita bahwa tidak apa-apa untuk bersedih, dan bahwa komunikasi adalah satu-satunya jembatan untuk menyembuhkan luka lama dalam keluarga.', 'gambar_69ee0bb15ce387.56942441.jpg', 'Minggu, 26 April 2026 | 19:57'),
(6, 6, 5, 'Clean Code', 'Penjelasan algoritma dan struktur data yang dibuat sangat simpel menggunakan banyak ilustrasi gambar agar mudah dipahami mahasiswa IT.', 'gambar_69ee2d04b164c1.93852518.jpg', 'Minggu, 26 April 2026 | 22:19'),
(8, 8, 6, 'Ilmu Kesehatan Masyarakat', 'membahas tentang upaya terorganisir untuk mencegah penyakit, memperpanjang usia harapan hidup, dan meningkatkan derajat kesehatan masyarakat melalui intervensi berbasis komunitas.', 'gambar_69f1a1fd6bbff7.29666239.jpg', 'Rabu, 29 April 2026 | 13:15');

-- --------------------------------------------------------

--
-- Table structure for table `kategori_artikel`
--

CREATE TABLE `kategori_artikel` (
  `id` int(11) NOT NULL,
  `nama_kategori` varchar(100) NOT NULL,
  `keterangan` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `kategori_artikel`
--

INSERT INTO `kategori_artikel` (`id`, `nama_kategori`, `keterangan`) VALUES
(1, 'Novel Laut Bercerita', 'Novel fiksi sejarah yang mengangkat kisah tragis penculikan aktivis mahasiswa pada tahun 1998. Melalui sudut pandang korban (Biru Laut) dan keluarga yang ditinggalkan (Asmara Jati), novel ini mengeksplorasi tema persahabatan, pengkhianatan, dan perjuangan melawan lupa atas ketidakadilan di masa lalu.'),
(2, 'Novel Seporsi Mie Ayam Sebelum Mati', 'Novel ini menceritakan perjalanan emosional seorang pemuda yang berada di titik terendah hidupnya. Alih-alih menyerah, ia mencoba mencari alasan-alasan sederhana untuk tetap bertahan, salah satunya melalui filosofi dari semangkuk mie ayam. Ceritanya sangat relevan dengan isu kesehatan mental, quarter-life crisis, dan pencarian makna kebahagiaan dalam hal-hal kecil di sekitar kita.'),
(3, 'Novel Home Sweet Loan', 'Novel metropop yang memotret realitas kehidupan pekerja di Jakarta, khususnya mengenai perjuangan kelas menengah dalam memiliki hunian pribadi. Cerita ini menyoroti dilema sandwich generation yang harus membagi penghasilannya antara impian pribadi, kebutuhan hidup yang tinggi, dan beban finansial keluarga.'),
(4, 'Novel Nanti Kita Cerita Tentang Hari Ini', 'Sebuah buku visual novel yang berisi kumpulan pesan dari seorang ibu untuk anaknya di masa depan. Buku ini merangkum berbagai rasa tentang kegagalan, kebahagiaan, ketakutan, dan pertumbuhan. Sangat relevan bagi mereka yang sedang beranjak dewasa dan sering merasa \"sendirian\" dalam menghadapi konflik batin maupun rahasia di dalam keluarga.'),
(5, 'Tutorial Coding', 'Langkah-langkah membangun kebiasaan belajar koding dari durasi kecil, teknik mengatur meja kerja agar fokus, dan cara menjaga konsistensi belajar dalam jangka panjang.'),
(6, 'Kesehatan Masyarakat', 'membahas tentang upaya terorganisir untuk mencegah penyakit, memperpanjang usia harapan hidup, dan meningkatkan derajat kesehatan masyarakat melalui intervensi berbasis komunitas.'),
(9, 'Pendidikan', 'panduan komprehensif bagi orang tua untuk membentuk generasi berakhlak mulia sesuai syariat');

-- --------------------------------------------------------

--
-- Table structure for table `penulis`
--

CREATE TABLE `penulis` (
  `id` int(11) NOT NULL,
  `nama_depan` varchar(100) NOT NULL,
  `nama_belakang` varchar(100) NOT NULL,
  `user_name` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `foto` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `penulis`
--

INSERT INTO `penulis` (`id`, `nama_depan`, `nama_belakang`, `user_name`, `password`, `foto`) VALUES
(2, 'Leila S.', 'Chudori', 'Leila S.', '$2y$10$1PpfM8pRJndfNL/BrHxwguJEn9P8QBb.GU8hxPOlAbwjC2YJiW2Ra', 'foto_69ee03ff565a14.26184970.jpg'),
(3, 'Brian', 'Khrisna', 'Brian', '$2y$10$I2M4U18weolgQzUi2tgRh.cT6lu91C6yoJ6o59UhCUZH3QGfr6bmG', 'foto_69ee05e31dbd17.59791007.jpg'),
(4, 'Almira', 'Bastari', 'Almira', '$2y$10$t2p0ObjC8XDB9OA4ebBSju1AwY3duUtcOTElSeSqCYAJz9BFwAHci', 'foto_69ee09442e5062.26421967.jpg'),
(5, 'Marchella', 'FP', 'Marchella', '$2y$10$kE0fgZxhJN1CdSHaO30CsOue4.vvfqpJfuX3znCwJO1EFvPHbL7k.', 'foto_69ee0b85d74ad4.81762224.jpg'),
(6, 'Robert C.', 'Martin', 'Robert C.', '$2y$10$6z3ybYBN.cUuHtuSrwJWOuiSORHTNKds67OW7lVmkBrhfCZ/ZNV7a', 'foto_69ee189ca68d86.05269772.webp'),
(8, 'Soekidjo', 'Notoatmodjo', 'Soekidjo', '$2y$10$cT9.8fwDyvJt/gM1DyUD6OO0lsRfcyiBnuYFl.ZYCL7HFF1ghz9oi', 'foto_69f1a1cbe92107.60526662.jpg');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `artikel`
--
ALTER TABLE `artikel`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_artikel_penulis` (`id_penulis`),
  ADD KEY `fk_artikel_kategori` (`id_kategori`);

--
-- Indexes for table `kategori_artikel`
--
ALTER TABLE `kategori_artikel`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_nama_kategori` (`nama_kategori`);

--
-- Indexes for table `penulis`
--
ALTER TABLE `penulis`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_user_name` (`user_name`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `artikel`
--
ALTER TABLE `artikel`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `kategori_artikel`
--
ALTER TABLE `kategori_artikel`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `penulis`
--
ALTER TABLE `penulis`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `artikel`
--
ALTER TABLE `artikel`
  ADD CONSTRAINT `fk_artikel_kategori` FOREIGN KEY (`id_kategori`) REFERENCES `kategori_artikel` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_artikel_penulis` FOREIGN KEY (`id_penulis`) REFERENCES `penulis` (`id`) ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
