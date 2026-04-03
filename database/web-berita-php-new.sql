-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Apr 03, 2026 at 04:46 AM
-- Server version: 5.7.33
-- PHP Version: 7.4.19

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `web-berita-php-new`
--

-- --------------------------------------------------------

--
-- Table structure for table `berita`
--

CREATE TABLE `berita` (
  `id_berita` int(11) NOT NULL,
  `id_kategori` int(11) NOT NULL,
  `id_user` int(11) NOT NULL,
  `judul` varchar(255) NOT NULL,
  `isi_berita` text NOT NULL,
  `gambar` varchar(100) NOT NULL,
  `tgl_posting` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `berita`
--

INSERT INTO `berita` (`id_berita`, `id_kategori`, `id_user`, `judul`, `isi_berita`, `gambar`, `tgl_posting`) VALUES
(1, 10, 17, 'CR7 tidak ada dalam squad Timnas Portugal pada Laga Internasional 2026', 'Timnas Portugal merilis skuad untuk laga internasional akhir bulan ini. CR7 tidak di panggil Roberto Martinez.\r\nDalam skuad yang dirilis Portugal pada Jumat (20 Maret 2026), tidak ada nama Ronaldo di daftar pemain. Pemain Al Nassr itu sebelumnya sempat cedera hamstring dan masih dalam pemulihan.\r\n', '1775111843_Cristiano Ronaldo Portugal HIC (2).jpg', '2026-04-02 06:37:23'),
(2, 10, 17, 'CR7 tetap menjadi inspirasi Timnas Portugal', 'Tidak hadirnya CR7 dalam sejumlah pertandingan persahabatan terakhir memang sempat menimbulkan kekhawatiran di sejumlah penggemar. Walaupun demikian, staff pelatih tetap tenang dalam memantau setiap progres kondisi fisik CR7.\r\n\r\nSaat ini, prioritas utama tim adalah memastikan Ronaldo bisa kembali bugar di waktu yang tepat. Roberto Martinez percaya bahwa disiplin tinggi yang dimiliki pemain Al Nassr tersebut dapat mempercepat proses kembalinya ke lapangan hijau.', '1775112369_cristiano-ronaldo-of-portugal-during-the-uefa-nations-news-photo-1748359673.jpg', '2026-04-01 23:46:09'),
(3, 11, 17, 'Samsung menawarkan upgrade Samsung Galaxy S25 Ultra ke S26 Ultra tanpa biaya ', 'Samsung menggelar GSE (Galaxy Studi Experience) yang memungkinkan pemilik Galaxy S25 Ultra bisa menukarkannya menjadi Galaxy S26 Ultra keluaran terbaru tanpa biaya tambahan. Tawaran ini pun langsung diserbu konsumen.\r\nAcara tersebut digelar di Grand Indonesia, Jakarta, pada Kamis (2 April 2026). Konsumen sangat antusias menyambut tawaran tersebut dengan antrean yang mengular di depan pintu lobby East Mall Grand Indonesia.\r\n', '1775113085_Samsung-Galaxy-S26-Ultra-vs-Galaxy-S25-Ultra-All-the-differences.jpg', '2026-04-01 23:58:05'),
(4, 11, 17, 'Komdigi mengirimkan Surat Panggilan ke-2 untuk Meta dan YouTube', 'Kementerian Komunikasi dan Digital (KomDiGi) mengirimkan surat panggilan ke-2 kepada Google (YouTube) dan Meta (Facebook, Instagram, Threads) karena belum memenuhi panggilan pemeriksaan terkait pelanggaran kepatuhan terhadap regulasi pelindungan anak di ruang digital.\r\n\r\n', '1775113715_Untitled-design-28.jpg', '2026-04-02 00:08:35'),
(5, 12, 17, 'Harga BBM di pastikan tidak naik dalam waktu dekat', 'Pemerintah tidak akan menaikan harga bahan bakar minyak (BBM) dalam waktu dekat. Namun sebagai gantinya, kebijakan baru diterapkan dengan membatasi volume pembelian BBM bersubsidi seperti Pertalite dan Solar.\r\n\r\n\r\nMulai tanggal 1 April 2026, pembelian BBM bersubsidi untuk kendaraan roda empat maksimal hanya 50 liter per hari. Kebijakan ini menjadi langkah pengendalian konsumsi energi di tengah tekanan minyak secara global.', '1775114590_c3cd62c9-7c25-4694-9fe8-3260d44f184d.jpg', '2026-04-02 00:23:10'),
(6, 10, 17, 'CR7 berusaha meyakinkan Casemiro untuk bisa bergabung di Al-Nassr', 'Cristiano Ronaldo sedang berusaha meyakinkan mantan rekan setimnya di Manchester United dan Real Madrid, Casemiro, untuk bergabung dengannya di Al-Nassr. Pemain asal Brasil itu selalu dikaitkan dengan kepindahan ke Inter Miami pada bursa transfer musim panas ini seiring mendekatnya masa berakhir kontrak di Old Trafford.', '1775115128_library_upload_21_2022_08_645x430_cristiano-ronaldo_150d9cb.jpg', '2026-04-02 07:45:33'),
(7, 10, 17, 'Al-Nassr ingin mewujudkan reuni duet CR7 dan Casemiro', 'Casemiro dikabarkan telah menerima tawaran sebesar 650 ribu euro/minggu untuk meninggalkan Manchester United dan bereuni dengan Ronaldo di Al-Nassr. Gelandang bertahan itu mungkin akan meninggalkan Manchester United di pertengahan musim ini untuk bergabung dengan klub yang bermarkas di Riyadh. Langkah ini di usulkan oleh Michael Emenalo, yang bertekad untuk menambahkan bakat â€œkelas duniaâ€ pemain Brazil itu ke dalam skuad Al-Nassr yang bertabur bintang dan menjadikannya salah satu pemain dengan pendapatan tertinggi di Liga Pro Saudi.', '1775115843_1683811132000_6b4c7568-966a-4d8a-947e-3a9d9f8f9e50.jpg', '2026-04-02 07:54:08'),
(8, 10, 17, 'Usia tua di Piala Dunia 2026', 'CR7, Modric, Dzeko, mereka akan menjalani Piala Dunia ke-6 selama kariernya. Ronaldo jadi pemain paling tua di antara ketiganya yakni 41 tahun, Modric baru mencapai usia itu bulan September.\r\n\r\nSebelum ini hanya ada satu pemain non-kiper berusia 40 tahun yang tampil di Piala Dunia, yaitu Roger Milla bersama Kamerun di 1994. Roger Mila bahkan mencetak gol pada usia 42 tahun.\r\n\r\nJarang ada pemain non-kiper berusia minimal 40 tahun yang bermain di Piala Dunia. Sementara sisanya bermain sebagai kiper yakni Essam al Haddary (45 tahun) di 2018, Farryd Mondragon (43 tahun) di 2014, Pat Jennings (41 tahun) di 1986, Peter Shilton (40 tahun) di 1990, dan Ali Boumnijel (40 tahun) di 2006.\r\n', '1775117239_bcb9efa8b85b1c1a498b9785c825cc86.jpg', '2026-04-02 01:07:19');

-- --------------------------------------------------------

--
-- Table structure for table `kategori`
--

CREATE TABLE `kategori` (
  `id` int(11) NOT NULL,
  `nama_kategori` varchar(50) NOT NULL,
  `keterangan` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `kategori`
--

INSERT INTO `kategori` (`id`, `nama_kategori`, `keterangan`) VALUES
(10, 'Olahraga', 'Menyajikan Berita Sepak Bola dan Cabang Olahraga lainnya'),
(11, 'Teknologi', 'Menyajikan Berita seputar Teknologi, seperti AI, dan lainnya'),
(12, 'Politik', 'Menyajikan Berita seputar Politik seperti harga minyak dunia, dan lainnya');

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(50) NOT NULL,
  `level` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`id`, `username`, `password`, `level`) VALUES
(17, 'admin', 'e10adc3949ba59abbe56e057f20f883e', 'Administrator');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `berita`
--
ALTER TABLE `berita`
  ADD PRIMARY KEY (`id_berita`),
  ADD KEY `id_kategori` (`id_kategori`),
  ADD KEY `id_user` (`id_user`);

--
-- Indexes for table `kategori`
--
ALTER TABLE `kategori`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `berita`
--
ALTER TABLE `berita`
  MODIFY `id_berita` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `kategori`
--
ALTER TABLE `kategori`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `berita`
--
ALTER TABLE `berita`
  ADD CONSTRAINT `berita_ibfk_1` FOREIGN KEY (`id_kategori`) REFERENCES `kategori` (`id`),
  ADD CONSTRAINT `berita_ibfk_2` FOREIGN KEY (`id_user`) REFERENCES `user` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
