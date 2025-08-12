-- phpMyAdmin SQL Dump
-- version 5.0.4
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 02, 2025 at 12:37 PM
-- Server version: 10.4.17-MariaDB
-- PHP Version: 7.2.34

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `website_cms`
--

-- --------------------------------------------------------

--
-- Table structure for table `artikel`
--

CREATE TABLE `artikel` (
  `artikel_id` int(11) NOT NULL,
  `artikel_tanggal` datetime NOT NULL,
  `artikel_judul` varchar(255) NOT NULL,
  `artikel_slug` varchar(255) NOT NULL,
  `artikel_konten` longtext NOT NULL,
  `artikel_sampul` varchar(255) NOT NULL,
  `artikel_author` int(11) NOT NULL,
  `artikel_kategori` int(11) NOT NULL,
  `artikel_status` enum('publish','draft') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `artikel`
--

INSERT INTO `artikel` (`artikel_id`, `artikel_tanggal`, `artikel_judul`, `artikel_slug`, `artikel_konten`, `artikel_sampul`, `artikel_author`, `artikel_kategori`, `artikel_status`) VALUES
(14, '2025-07-02 17:05:22', 'Strategi Belajar Efektif untuk Mahasiswa TI', 'strategi-belajar-efektif-untuk-mahasiswa-ti', '<p data-start=\"1392\" data-end=\"1769\" style=\"text-align: justify; \"><span style=\"font-family: &quot;Times New Roman&quot;;\">Menjadi mahasiswa Teknik Informatika tidak selalu mudah. Materi yang kompleks, tugas berlapis, dan deadline yang ketat bisa membuat stres jika tidak ditangani dengan strategi belajar yang tepat. Salah satu pendekatan yang cukup efektif adalah membagi waktu belajar ke dalam sesi-sesi pendek dengan jeda istirahat di antaranya, sehingga otak tetap fokus namun tidak cepat lelah.</span></p><p><span style=\"font-family: &quot;Times New Roman&quot;;\">\r\n</span></p><p data-start=\"1771\" data-end=\"2322\" style=\"text-align: justify; \"><span style=\"font-family: &quot;Times New Roman&quot;;\">Membuat proyek kecil secara mandiri juga membantu memperkuat pemahaman. Ketika kita praktik langsung, banyak hal teknis yang baru benar-benar kita pahami meski sebelumnya sudah membaca teorinya. Bergabung dalam komunitas pemrograman juga bisa jadi kunci untuk terus termotivasi karena kamu bisa bertukar ilmu dan mendapat insight baru. Dan yang paling penting, jangan takut dengan error saat coding, karena setiap error adalah guru yang mengajarkan kita hal baru secara nyata. Dalam dunia teknologi, konsistensi dan rasa ingin tahu adalah modal utama.</span><span style=\"font-family: &quot;Times New Roman&quot;;\">﻿</span></p>', 'books-5433432_1280.jpg', 1, 9, 'publish'),
(15, '2025-07-02 17:07:21', 'Panduan Lengkap Penggunaan Obat Herbal Modern', 'panduan-lengkap-penggunaan-obat-herbal-modern', '<p style=\"text-align: justify; \"><span style=\"font-family: &quot;Times New Roman&quot;;\">﻿</span><span style=\"font-family: &quot;Times New Roman&quot;;\">Obat herbal semakin populer di era modern ini karena dianggap lebih alami dan minim efek samping. Namun, penggunaan obat herbal tetap harus dilakukan secara bijak dan sesuai aturan. Meskipun berbahan dasar tumbuhan, bukan berarti obat herbal bebas dari risiko. Sebaiknya konsultasikan terlebih dahulu dengan tenaga medis atau apoteker sebelum mengonsumsi obat herbal, terutama jika kamu juga sedang mengonsumsi obat kimia.</span><br></p><span style=\"font-family: &quot;Times New Roman&quot;;\">\r\n</span><p data-start=\"2824\" data-end=\"3339\" style=\"text-align: justify; \"><span style=\"font-family: &quot;Times New Roman&quot;;\">Pastikan produk yang kamu konsumsi sudah terdaftar resmi di BPOM untuk menjamin keamanan dan kualitasnya. Perhatikan pula kandungan aktif dari bahan herbal yang digunakan. Misalnya, temulawak dikenal baik untuk menjaga kesehatan hati, sementara jahe memiliki sifat anti-inflamasi. Meski tampak sederhana, mencampur beberapa jenis herbal tanpa pemahaman yang cukup bisa menyebabkan efek yang tidak diinginkan. Dengan pendekatan yang tepat, obat herbal bisa menjadi bagian dari gaya hidup sehat yang alami dan modern.</span></p>', 'tablets-5620566_1280.jpg', 18, 10, 'publish'),
(16, '2025-07-02 17:09:49', 'Review Smartwatch XYZ: Fitur, Kelebihan, dan Harga', 'review-smartwatch-xyz-fitur-kelebihan-dan-harga', '<p data-start=\"3428\" data-end=\"3856\" style=\"text-align: justify; \">Smartwatch XYZ hadir dengan desain minimalis dan ringan, menjadikannya pilihan ideal untuk penggunaan sehari-hari maupun saat berolahraga. Tampilannya modern namun tetap nyaman digunakan, baik oleh pria maupun wanita. Dari sisi fitur, smartwatch ini dibekali dengan kemampuan pemantauan detak jantung, pelacak tidur, notifikasi instan dari aplikasi populer seperti WhatsApp, hingga remote kamera yang sangat berguna saat selfie.</p><p>\r\n</p><p data-start=\"3858\" data-end=\"4272\" style=\"text-align: justify; \">Baterainya juga cukup mengesankan, mampu bertahan hingga tujuh hari dalam pemakaian normal, dan waktu pengisian dayanya tergolong cepat. Dengan harga sekitar Rp 850.000, smartwatch ini menawarkan nilai yang cukup tinggi dibandingkan dengan pesaing sekelasnya. Jika kamu mencari perangkat wearable yang stylish, fungsional, dan tidak menguras dompet, maka Smartwatch XYZ layak untuk masuk dalam daftar pertimbangan.</p>', 'smart-watch-821559_1280.jpg', 14, 11, 'publish'),
(17, '2025-07-02 17:11:33', '5 Teknologi AI yang Mengubah Dunia Medis', '5-teknologi-ai-yang-mengubah-dunia-medis', '<p data-start=\"253\" data-end=\"670\" style=\"text-align: justify; \">Artificial Intelligence telah membawa perubahan besar dalam dunia medis modern. Salah satu contohnya adalah sistem diagnosis berbasis AI yang mampu membaca hasil MRI atau CT Scan dengan tingkat akurasi yang tinggi, bahkan bisa melampaui kemampuan manusia dalam beberapa kasus tertentu. Selain itu, kehadiran robot bedah seperti da Vinci Surgical System membuat prosedur operasi menjadi lebih presisi dan minim risiko.</p><p>\r\n</p><p data-start=\"672\" data-end=\"1313\" style=\"text-align: justify; \">Tak hanya di ruang operasi, AI juga hadir dalam bentuk asisten perawat virtual yang bisa mengingatkan pasien untuk minum obat, memantau gejala, hingga menjawab pertanyaan umum seputar kesehatan selama 24 jam penuh. Di bidang farmasi dan penelitian, AI mempercepat proses penemuan obat dengan memprediksi interaksi molekul sebelum uji laboratorium dilakukan. Bahkan, AI kini digunakan untuk memprediksi kemungkinan seseorang mengalami penyakit kronis dengan menganalisis gaya hidup dan riwayat kesehatan mereka. Meski begitu, AI bukanlah pengganti dokter, melainkan mitra untuk meningkatkan kualitas layanan medis yang lebih aman dan efisien.</p>', 'drone-8499903_1280.jpg', 13, 8, 'draft');

-- --------------------------------------------------------

--
-- Table structure for table `halaman`
--

CREATE TABLE `halaman` (
  `halaman_id` int(11) NOT NULL,
  `halaman_judul` varchar(255) NOT NULL,
  `halaman_slug` varchar(255) NOT NULL,
  `halaman_konten` longtext NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `halaman`
--

INSERT INTO `halaman` (`halaman_id`, `halaman_judul`, `halaman_slug`, `halaman_konten`) VALUES
(12, 'Contoh', 'contoh', '<p>Example</p>');

-- --------------------------------------------------------

--
-- Table structure for table `kategori`
--

CREATE TABLE `kategori` (
  `kategori_id` int(11) NOT NULL,
  `kategori_nama` varchar(255) NOT NULL,
  `kategori_slug` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `kategori`
--

INSERT INTO `kategori` (`kategori_id`, `kategori_nama`, `kategori_slug`) VALUES
(8, 'Teknologi', 'teknologi'),
(9, 'Pendidikan', 'pendidikan'),
(10, 'Farmasi', 'farmasi'),
(11, 'Review Produk', 'review-produk'),
(12, 'Opini Gagasan', 'opini-gagasan');

-- --------------------------------------------------------

--
-- Table structure for table `layanan`
--

CREATE TABLE `layanan` (
  `id` int(11) NOT NULL,
  `judul_layanan` varchar(255) NOT NULL,
  `slug_layanan` varchar(255) NOT NULL,
  `deskripsi_layanan` text NOT NULL,
  `icon_layanan` varchar(100) NOT NULL COMMENT 'Contoh: bi-palette, bi-gem',
  `urutan` int(11) NOT NULL DEFAULT 0,
  `status` enum('tampil','sembunyi') NOT NULL DEFAULT 'tampil'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `layanan`
--

INSERT INTO `layanan` (`id`, `judul_layanan`, `slug_layanan`, `deskripsi_layanan`, `icon_layanan`, `urutan`, `status`) VALUES
(2, 'Digitalisasi Resep Obat', 'digitalisasi-resep-obat', 'Transformasi proses pemberian resep secara manual menjadi sistem digital yang cepat, aman, dan terintegrasi. Membantu apotek dan klinik mengurangi risiko kesalahan pemberian obat.', 'fa-prescription-bottle-alt', 2, 'tampil'),
(3, 'Konten Edukasi Obat Herbal', 'konten-edukasi-obat-herbal', 'Layanan penyediaan artikel ilmiah populer tentang penggunaan fitofarmaka, manfaat tanaman obat, dan edukasi kesehatan berbasis sumber terpercaya untuk masyarakat umum.', 'fa-leaf', 3, 'tampil'),
(4, 'Sistem Stok Obat Berbasis IoT', 'sistem-stok-obat-berbasis-iot', 'Sistem monitoring stok obat secara real-time dengan sensor berat terintegrasi, memudahkan tenaga farmasi dalam mengecek ketersediaan obat dan menghindari kekosongan.', 'fa-microchip', 4, 'tampil');

-- --------------------------------------------------------

--
-- Table structure for table `pengaturan`
--

CREATE TABLE `pengaturan` (
  `nama` varchar(255) NOT NULL,
  `deskripsi` text NOT NULL,
  `logo` varchar(255) NOT NULL,
  `link_facebook` varchar(255) NOT NULL,
  `link_twitter` varchar(255) NOT NULL,
  `link_instagram` varchar(255) NOT NULL,
  `link_github` varchar(255) NOT NULL,
  `keyword` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `pengaturan`
--

INSERT INTO `pengaturan` (`nama`, `deskripsi`, `logo`, `link_facebook`, `link_twitter`, `link_instagram`, `link_github`, `keyword`) VALUES
('Harits', 'Teknik Informatika', 'logo_website_1750852886.png', 'facebook.com/danlswdhwau', 'x.com/dajwdhw', 'instagram.com/evryuare_', 'github.com/wfdakwd', ''),
('Harits', 'Teknik Informatika', 'logo_website_1750852886.png', 'facebook.com/danlswdhwau', 'x.com/dajwdhw', 'instagram.com/evryuare_', 'github.com/wfdakwd', '');

-- --------------------------------------------------------

--
-- Table structure for table `pengguna`
--

CREATE TABLE `pengguna` (
  `pengguna_id` int(11) NOT NULL,
  `pengguna_nama` varchar(255) DEFAULT NULL,
  `pengguna_email` varchar(255) DEFAULT NULL,
  `pengguna_username` varchar(255) DEFAULT NULL,
  `pengguna_password` varchar(255) DEFAULT NULL,
  `pengguna_level` enum('admin','penulis') DEFAULT NULL,
  `pengguna_status` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `pengguna`
--

INSERT INTO `pengguna` (`pengguna_id`, `pengguna_nama`, `pengguna_email`, `pengguna_username`, `pengguna_password`, `pengguna_level`, `pengguna_status`) VALUES
(1, 'Harits', 'alharitsu@yahoo.com', 'admin', '9ab2bb12c9b0e651eec8db350221f199', 'admin', 1),
(13, 'Dimas Putra', 'dimas.penulis@example.com', 'dimasputra', '25d55ad283aa400af464c76d713c07ad', 'penulis', 1),
(14, 'Ayu Lestari', 'ayu.lestari@example.com', 'ayulestari', '841ee361a114b83bc041cdddc6998234', 'penulis', 1),
(15, 'Budi Santoso', 'budi.santoso@example.com', 'budisnt', 'bfe84f9b258404dde399993f2933a7d9', 'penulis', 0),
(16, 'Rahma Aditya', 'rahmadm@example.com', 'rahmaadmin', '8a4e458209c996f30af423c4b354d989', 'admin', 1),
(17, 'Farhan Nugroho', 'farhann@example.com', 'farhann', '25e4ee4e9229397b6b17776bfceaf8e7', 'admin', 0),
(18, 'Lismalindo', 'lismalindo1@gmail.com', 'lismalindoo', '9ab2bb12c9b0e651eec8db350221f199', 'admin', 1);

-- --------------------------------------------------------

--
-- Table structure for table `portfolio`
--

CREATE TABLE `portfolio` (
  `id` int(11) NOT NULL,
  `judul` varchar(255) NOT NULL,
  `deskripsi` text NOT NULL,
  `id_kategori` int(11) NOT NULL,
  `klien` varchar(255) DEFAULT NULL,
  `tanggal_proyek` date DEFAULT NULL,
  `gambar_utama` varchar(255) NOT NULL,
  `tema` varchar(50) NOT NULL COMMENT 'Contoh: light, dark, gradient',
  `link_proyek` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `portfolio`
--

INSERT INTO `portfolio` (`id`, `judul`, `deskripsi`, `id_kategori`, `klien`, `tanggal_proyek`, `gambar_utama`, `tema`, `link_proyek`) VALUES
(6, 'Aplikasi Resep Obat Digital', 'Aplikasi berbasis web untuk membantu apoteker mencatat dan mencetak resep digital yang aman dan terstruktur. Fitur termasuk input resep manual & scan QR dari dokter, pencocokan otomatis obat, dan riwayat pasien.', 3, 'Apotek Sehat Sentosa', '2025-02-18', 'medical-563427_1280.jpg', 'dark', 'https://resepsehat.dev'),
(7, 'Website Edukasi Obat Herbal \"Fitofarmaka\"', 'Platform edukasi daring yang menyajikan informasi ilmiah mengenai tanaman obat dan fitofarmaka, disertai artikel blog, infografis, dan direktori produk herbal bersertifikat. Seluruh konten ditulis berdasarkan referensi akademik.', 5, 'Komunitas Fitofarmaka Indonesia', '2025-01-22', 'tablets-5620566_1280.jpg', 'light', 'https://fitofarmaka.id'),
(8, 'Website CV Interaktif \"Usamah Al Harits\"', 'Sebuah website personal yang menampilkan data diri, pengalaman organisasi, keterampilan, dan kontak profesional. Menggunakan toggle dark/light mode, pengaturan bahasa, dan animasi smooth scrolling. Desain dibuat super simpel dan profesional, cocok untuk branding mahasiswa TI dan writer.', 4, 'Usamah Al Harits', '2025-07-02', 'Screenshot_2025-07-02_172505.png', 'dark', 'https://cv-harits.vercel.app/');

-- --------------------------------------------------------

--
-- Table structure for table `portfolio_gambar`
--

CREATE TABLE `portfolio_gambar` (
  `id` int(11) NOT NULL,
  `id_portfolio` int(11) NOT NULL,
  `nama_file` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `portfolio_kategori`
--

CREATE TABLE `portfolio_kategori` (
  `id` int(11) NOT NULL,
  `nama_kategori` varchar(255) NOT NULL,
  `slug_kategori` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `portfolio_kategori`
--

INSERT INTO `portfolio_kategori` (`id`, `nama_kategori`, `slug_kategori`) VALUES
(3, 'Farmasi', 'farmasi'),
(4, 'Biodata', 'biodata'),
(5, 'Teknologi', 'teknologi');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `artikel`
--
ALTER TABLE `artikel`
  ADD PRIMARY KEY (`artikel_id`);

--
-- Indexes for table `halaman`
--
ALTER TABLE `halaman`
  ADD PRIMARY KEY (`halaman_id`);

--
-- Indexes for table `kategori`
--
ALTER TABLE `kategori`
  ADD PRIMARY KEY (`kategori_id`);

--
-- Indexes for table `layanan`
--
ALTER TABLE `layanan`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `pengguna`
--
ALTER TABLE `pengguna`
  ADD PRIMARY KEY (`pengguna_id`);

--
-- Indexes for table `portfolio`
--
ALTER TABLE `portfolio`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `portfolio_gambar`
--
ALTER TABLE `portfolio_gambar`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `portfolio_kategori`
--
ALTER TABLE `portfolio_kategori`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `artikel`
--
ALTER TABLE `artikel`
  MODIFY `artikel_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `halaman`
--
ALTER TABLE `halaman`
  MODIFY `halaman_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `kategori`
--
ALTER TABLE `kategori`
  MODIFY `kategori_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `layanan`
--
ALTER TABLE `layanan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `pengguna`
--
ALTER TABLE `pengguna`
  MODIFY `pengguna_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `portfolio`
--
ALTER TABLE `portfolio`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `portfolio_gambar`
--
ALTER TABLE `portfolio_gambar`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `portfolio_kategori`
--
ALTER TABLE `portfolio_kategori`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
