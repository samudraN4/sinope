-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 22, 2026 at 02:55 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.1.25

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `sinope`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `nama_lengkap` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `username`, `password`, `nama_lengkap`) VALUES
(1, 'admin', 'password123', 'Administrator sInoPey');

-- --------------------------------------------------------

--
-- Table structure for table `course_description`
--

CREATE TABLE `course_description` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `content` text NOT NULL,
  `image_path` varchar(255) DEFAULT NULL,
  `total_lo_prodi` int(11) DEFAULT 0,
  `total_cpmk` int(11) DEFAULT 0,
  `total_sub_cpmk` int(11) DEFAULT 0,
  `total_assessment` int(11) DEFAULT 0,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `course_description`
--

INSERT INTO `course_description` (`id`, `title`, `content`, `image_path`, `total_lo_prodi`, `total_cpmk`, `total_sub_cpmk`, `total_assessment`, `updated_at`) VALUES
(1, 'Deskripsi Matakuliah Inovasi Pembelajaran Biologi', 'Mata kuliah Inovasi Pembelajaran Biologi berbasis digital adalah salah satu mata kuliah pilihan profil peneliti pendidikan biologi. Dalam perkuliahan inovasi pembelajaran menyajikan konsep dasar inovasi pembelajaran berbasis digital, memberikan gambaran proses inovasi pembelajaran, karakteristik inovasi pembelajaran, strategi inovasi pembelajaran, dan inovasi teknologi pembelajaran serta melakukan observasi pembelajaran biologi di sekolah menengah dan menganalisis perkembangan penelitian pembelajaran biologi untuk menghasilkan inovasi pembelajaran biologi berbasis digital yang dikembangkan mahasiswa.', NULL, 16, 3, 16, 4, '2026-01-10 05:32:59');

-- --------------------------------------------------------

--
-- Table structure for table `course_outcomes`
--

CREATE TABLE `course_outcomes` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `icon_class` varchar(100) DEFAULT NULL,
  `bg_color` varchar(20) DEFAULT NULL,
  `sort_order` int(11) DEFAULT 0,
  `is_active` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `course_outcomes`
--

INSERT INTO `course_outcomes` (`id`, `title`, `description`, `icon_class`, `bg_color`, `sort_order`, `is_active`) VALUES
(1, 'Konsep Inovasi', 'Mahasiswa mampu menunjukkan sikap mandiri, bertanggung jawab, memiliki kepekaan sosial dan profesional dalam menguasai konsep dasar inovasi pembelajaran biologi berbasis digital.', 'graduation-cap', '#3498db', 1, 1),
(2, 'Landasan modernisasi', 'Mahasiswa mampu menguasai konsep landasan pentingnya inovasi pembelajaran berbasis digital ', 'book', 'red', 2, 1),
(3, 'Ragam Inovasi Pembelajaran Biologi', 'Mahasiswa mampu menunjukkan kinerja mandiri, bermutu, dan terukur dalam menganalisis ragam inovasi pembelajaran biologi berbasis digital dengan mengaplikasikan keterampilan proses sains', 'lightbulb', 'green', 3, 1),
(4, 'Merancang Inovasi', 'Mahasiswa mampu menerapkan pemikiran logis, kritis, sistematis, kreatif, dan novatif dalam merancang inovasi pembelajaran biologi berbasis digital', 'cog', 'black', 4, 1);

-- --------------------------------------------------------

--
-- Table structure for table `files`
--

CREATE TABLE `files` (
  `id` int(11) NOT NULL,
  `judul_materi` varchar(255) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `nama_file` varchar(255) NOT NULL,
  `kategori` varchar(100) DEFAULT NULL,
  `tanggal_upload` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `files`
--

INSERT INTO `files` (`id`, `judul_materi`, `deskripsi`, `nama_file`, `kategori`, `tanggal_upload`) VALUES
(1, 'RPS', 'Rencana Pembelajaran Semester', 'RPS.pdf', 'RPS', '2026-01-16 07:39:31'),
(2, 'TPACK', 'TPACK dalam Pembelajaran Biologi', 'tpack.pdf', 'Materi', '2026-01-16 07:39:31'),
(3, 'Abad 21', 'Keterampilan Abad 21', 'abad21.pdf', 'Materi', '2026-01-16 07:39:31'),
(4, 'Revolusi Industri', 'Revolusi Industri 4.0 dan Society 5.0', 'industri40.pdf', 'Materi', '2026-01-16 07:39:31'),
(5, 'Integrasi TPACK', 'Integrasi TPACK dalam Pembelajaran Biologi', 'tpackin.pdf', 'Materi', '2026-01-16 07:39:31'),
(6, 'Analisis Abad 21', 'Analisis Keterampilan Abad 21 dalam Pembelajaran Biologi', 'anaabad21.pdf', 'Materi', '2026-01-16 07:39:31'),
(7, 'HOTS', 'HOTS dan Literasi Sains', 'hots.pdf', 'Materi', '2026-01-16 07:39:31'),
(8, 'STEM', 'Integrasi STEM dalam Pembelajaran Bilogi', 'stem.pdf', 'Materi', '2026-01-16 07:39:31'),
(10, 'tes lagii', 'tes aja dulu', 'RPS(5).pdf', 'Materi', '2026-01-16 10:22:43');

-- --------------------------------------------------------

--
-- Table structure for table `hero`
--

CREATE TABLE `hero` (
  `id` int(11) NOT NULL,
  `hero_title` varchar(255) NOT NULL,
  `hero_subtitle` varchar(255) DEFAULT NULL,
  `hero_bg_image` varchar(255) DEFAULT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `hero`
--

INSERT INTO `hero` (`id`, `hero_title`, `hero_subtitle`, `hero_bg_image`, `updated_at`) VALUES
(1, 'Inovasi Pembelajaran Biologi', 'Learn Together - Success Forever', NULL, '2026-01-10 05:29:16'),
(2, 'RPS', 'Rencacana Pembelajaran Semester', '1768036444_Entity Component System (ECS)_ A Visual Guide to Game Development.jpg', '2026-01-19 10:49:35'),
(4, 'Courses', 'Bahan Kajian Perkuliahan', '1768556558_page-header.jpg', '2026-01-16 09:42:38'),
(5, 'Referensi', 'Beberapa Referensi atau Bahan Belajar yang bisa dimanfaatkan', '1768808323_coffe town.avif', '2026-01-19 07:38:43'),
(6, 'Latihan', 'Kerjakanlah Latihan Berikut', '1768808356_coffe town.avif', '2026-01-19 07:39:16'),
(7, 'Our Lecturer', 'Ade Dewi Maharani, M.Pd', '1768808383_coffe town.avif', '2026-01-19 07:39:43');

-- --------------------------------------------------------

--
-- Table structure for table `home_content`
--

CREATE TABLE `home_content` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `content` text NOT NULL,
  `image_path` varchar(255) DEFAULT NULL,
  `total_lo_prodi` int(11) DEFAULT 0,
  `total_cpmk` int(11) DEFAULT 0,
  `total_sub_cpmk` int(11) DEFAULT 0,
  `total_assessment` int(11) DEFAULT 0,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `home_content`
--

INSERT INTO `home_content` (`id`, `title`, `content`, `image_path`, `total_lo_prodi`, `total_cpmk`, `total_sub_cpmk`, `total_assessment`, `updated_at`) VALUES
(1, 'Deskripsi Matakuliah Inovasi Pembelajaran Biologi', 'Mata kuliah Inovasi Pembelajaran Biologi berbasis digital adalah salah satu mata kuliah pilihan profil peneliti pendidikan biologi. Dalam perkuliahan inovasi pembelajaran menyajikan konsep dasar inovasi pembelajaran berbasis digital, memberikan gambaran proses inovasi pembelajaran, karakteristik inovasi pembelajaran, strategi inovasi pembelajaran, dan inovasi teknologi pembelajaran serta melakukan observasi pembelajaran biologi di sekolah menengah dan menganalisis perkembangan penelitian pembelajaran biologi untuk menghasilkan inovasi pembelajaran biologi berbasis digital yang dikembangkan mahasiswa.', NULL, 5, 4, 9, 5, '2026-01-10 10:17:52');

-- --------------------------------------------------------

--
-- Table structure for table `latihan`
--

CREATE TABLE `latihan` (
  `id` int(11) NOT NULL,
  `nama_latihan` varchar(100) NOT NULL,
  `tipe` varchar(50) DEFAULT NULL,
  `embed_code` text NOT NULL,
  `urutan` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `latihan`
--

INSERT INTO `latihan` (`id`, `nama_latihan`, `tipe`, `embed_code`, `urutan`) VALUES
(1, 'Latihan 1', 'LiveWorksheet', '<div id=\"liveworksheet58388\" style=\"width:100%;\">\n      <span id=\"lwslink58388\">\n        <a href=\"https://www.liveworksheets.com\">Biology: Symbiosis HW</a>, an interactive worksheet by <a href=\"https://www.liveworksheets.com/u/dnash13\">dnash13</a>\n        <br><a href=\"https://www.liveworksheets.com\">live<b>worksheets.com</b></a>\n      </span>\n    </div>\n    <script src=\"https://www.liveworksheets.com/embed/embed-link.js?v=1\"></script>\n    <script>\n      loadliveworksheetEmbed(58388, \'biox\', 2802, \'www\', \'new\', \'https://www.liveworksheets.com/embed/c?a=s&t=JSFUjWTagT&sr=n&l=bi&i=fotoo&r=ox&f=dzdxzuux&ms=uz&cd=p----q--db-lfoejzjjjmngnmgxxmxg&mw=hs\');\n    </script>', 0),
(2, 'Latihan 2', 'LiveWorksheet', '<div id=\"liveworksheet613676\" style=\"width:100%;\">\n      <span id=\"lwslink613676\">\n        <a href=\"https://www.liveworksheets.com\">The Male Reproductive System</a>, an interactive worksheet by <a href=\"https://www.liveworksheets.com/u/carly\">Carly_Mc</a>\n        <br><a href=\"https://www.liveworksheets.com\">live<b>worksheets.com</b></a>\n      </span>\n    </div>\n    <script src=\"https://www.liveworksheets.com/embed/embed-link.js?v=1\"></script>\n    <script>\n      loadliveworksheetEmbed(613676, \'lfpc\', 944, \'www\', \'new\', \'https://www.liveworksheets.com/embed/c?a=s&t=JSFUjWTagT&sr=n&l=lf&i=xutxsx&r=pc&f=dzdxzuux&ms=uz&cd=p----q--db-laemxzmpmhkngnmgxxmxg&mw=hs\');\n    </script>', 0);

-- --------------------------------------------------------

--
-- Table structure for table `lecturer_info`
--

CREATE TABLE `lecturer_info` (
  `id` int(11) NOT NULL,
  `nama_dosen` varchar(255) NOT NULL,
  `gelar` varchar(100) DEFAULT NULL,
  `prodi` varchar(255) DEFAULT NULL,
  `organisasi` varchar(255) DEFAULT NULL,
  `lokasi` text DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `foto` varchar(255) DEFAULT 'default_dosen.jpg',
  `last_updated` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `lecturer_info`
--

INSERT INTO `lecturer_info` (`id`, `nama_dosen`, `gelar`, `prodi`, `organisasi`, `lokasi`, `email`, `foto`, `last_updated`) VALUES
(1, 'Ade Dewi Maharani', 'M.Pd', 'Pendidikan Biologi', 'Universitas PGRI Sumatera Barat', 'Jl. Gunung Pangilun', 'sinope@gmail.com', 'default_dosen.jpg', '2026-01-19 07:58:39');

-- --------------------------------------------------------

--
-- Table structure for table `navigation`
--

CREATE TABLE `navigation` (
  `id` int(11) NOT NULL,
  `label` varchar(100) NOT NULL,
  `url` varchar(255) DEFAULT '#',
  `parent_id` int(11) DEFAULT NULL,
  `sort_order` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `page_content`
--

CREATE TABLE `page_content` (
  `id` int(11) NOT NULL,
  `section_name` varchar(50) NOT NULL,
  `judul` varchar(255) NOT NULL,
  `image_path` varchar(255) DEFAULT NULL,
  `content_text` text DEFAULT NULL,
  `last_updated` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `page_content`
--

INSERT INTO `page_content` (`id`, `section_name`, `judul`, `image_path`, `content_text`, `last_updated`) VALUES
(1, 'referensi_utama', 'Inovasi Pembelajaran', '21st.jpg', 'Untuk mengatasi berbagai keterbatasan dalam pendidikan, inovasi dalam proses pembelajaran merupakan suatu kebutuhan, bahkan keharusan yang tidak terhindarkan. Perubahan dan inovasi perlu diintegrasikan dan dikembangkan di berbagai organisasi, terutama ketika pendidikan harus menjawab kebutuhan untuk mengantarkan anak didik hidup dalam masyarakat yang dinamis dan modern. Inovasi dalam pendidikan sangat erat hubungannya dengan era revolusi industri 4.0 dimana pada umumnya dalam era ini inovasi lebih dikembangkan kepada pembaharuan yang melibatkan Teknologi Informasi. Teknologi Informasi itu sendiri juga merupakan salah satu unsur keterampilan penting yang harus dikuasai dalam keterampilan abad 21.', '2026-01-16 10:54:36');

-- --------------------------------------------------------

--
-- Table structure for table `referensi_list`
--

CREATE TABLE `referensi_list` (
  `id` int(11) NOT NULL,
  `teks_referensi` text NOT NULL,
  `nama_file` varchar(255) DEFAULT NULL,
  `tanggal_input` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `referensi_list`
--

INSERT INTO `referensi_list` (`id`, `teks_referensi`, `nama_file`, `tanggal_input`) VALUES
(1, 'Berita S. Haug, Sonja M. Mork. 2021. Taking 21st century skills from vision to classroom: What teachers highlight as supportive professional development in the light of new demands from educational reforms. Elsevier Journal - Teaching and Teacher Education.', 'ref_haug_2021.pdf', '2026-01-16 10:41:39'),
(2, 'H.B.A JAYAWARDANA, R.S.D GITA. 2020. Inovasi Pembelajaran Biologi di Era Revolusi Industri 4.0. Prosiding Seminar Nasional Biologi di Era Pandemi COVID-19.', 'ref_jayawardana_2020.pdf', '2026-01-16 10:41:39'),
(3, 'Todd R. Kelley, and J. Geoff Knowles. 2016. A conceptual framework for integrated STEM education. International Journal of STEM Education.', 'ref_kelley_2016.pdf', '2026-01-16 10:41:39'),
(4, 'Sri Rahayu. 2017. Techonological Pedagogical Content Knowledge (TPACK) : Integrasi ICT Dalam Pembelajaran IPA abad 21. Prosiding Seminar Nasional Pendidikan IPA IX.', 'ref_rahayu_2017.pdf', '2026-01-16 10:41:39'),
(5, 'Sutrisno. 2011. Pengantar Pembelajaran Inovatif Berbasis Teknologi Informasi dan Komunikasi. Gaung Persada: Jakarta', 'ref_sutrisno_2011.pdf', '2026-01-16 10:41:39');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `course_description`
--
ALTER TABLE `course_description`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `course_outcomes`
--
ALTER TABLE `course_outcomes`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `files`
--
ALTER TABLE `files`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `hero`
--
ALTER TABLE `hero`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `home_content`
--
ALTER TABLE `home_content`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `latihan`
--
ALTER TABLE `latihan`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `lecturer_info`
--
ALTER TABLE `lecturer_info`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `navigation`
--
ALTER TABLE `navigation`
  ADD PRIMARY KEY (`id`),
  ADD KEY `parent_id` (`parent_id`);

--
-- Indexes for table `page_content`
--
ALTER TABLE `page_content`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `referensi_list`
--
ALTER TABLE `referensi_list`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `course_description`
--
ALTER TABLE `course_description`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `course_outcomes`
--
ALTER TABLE `course_outcomes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `files`
--
ALTER TABLE `files`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `hero`
--
ALTER TABLE `hero`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `home_content`
--
ALTER TABLE `home_content`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `latihan`
--
ALTER TABLE `latihan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `lecturer_info`
--
ALTER TABLE `lecturer_info`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `navigation`
--
ALTER TABLE `navigation`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `page_content`
--
ALTER TABLE `page_content`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `referensi_list`
--
ALTER TABLE `referensi_list`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `navigation`
--
ALTER TABLE `navigation`
  ADD CONSTRAINT `navigation_ibfk_1` FOREIGN KEY (`parent_id`) REFERENCES `navigation` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
