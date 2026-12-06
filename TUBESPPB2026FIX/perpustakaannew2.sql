-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Dec 06, 2026 at 06:39 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `perpustakaannew2`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` int(10) UNSIGNED NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `username`, `password`) VALUES
(1, 'admin', '$2y$12$ddHMTVQcM/dGlMOzgWqffuLBo9S5JUoBXSbgOS6vacDu6sUjDyXam');

-- --------------------------------------------------------

--
-- Table structure for table `authors`
--

CREATE TABLE `authors` (
  `id` int(10) UNSIGNED NOT NULL,
  `nama` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `authors`
--

INSERT INTO `authors` (`id`, `nama`) VALUES
(8, 'Aditya'),
(4, 'Dee Lestari'),
(6, 'Eka Kurniawan'),
(7, 'Ika Natassa');

-- --------------------------------------------------------

--
-- Table structure for table `books`
--

CREATE TABLE `books` (
  `id` int(10) UNSIGNED NOT NULL,
  `cover_path` varchar(255) NOT NULL DEFAULT '',
  `judul` varchar(200) NOT NULL,
  `author_id` int(10) UNSIGNED NOT NULL,
  `sinopsis` text NOT NULL,
  `isbn` varchar(30) NOT NULL,
  `halaman` int(11) NOT NULL DEFAULT 0,
  `penerbit` varchar(100) NOT NULL,
  `edisi` varchar(50) NOT NULL DEFAULT '',
  `isi_ebook` longtext NOT NULL,
  `stok` int(11) NOT NULL DEFAULT 0,
  `arsip` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `books`
--

INSERT INTO `books` (`id`, `cover_path`, `judul`, `author_id`, `sinopsis`, `isbn`, `halaman`, `penerbit`, `edisi`, `isi_ebook`, `stok`, `arsip`) VALUES
(8, 'uploads/covers/cover_9b97e84baddcf6b1.jpg', 'Cantik Itu Luka', 6, 'Saga keluarga yang bermula dari kembalinya Dewi Ayu dari kubur setelah dua puluh satu tahun.', '978-602-0000-08-0', 520, 'Gramedia Pustaka Utama', '', 'BAB 1\n\nIni adalah contoh isi ebook \"Cantik Itu Luka\" pada bagian 1.1. Teks ini hanya data contoh agar fitur membaca ebook dapat diuji. Ganti dengan isi buku asli melalui menu Kelola Buku (Admin) dengan menempelkan teks atau mengimpor berkas .txt. Pengunjung hanya dapat membaca isi ini selama masa peminjaman masih aktif.\n\nIni adalah contoh isi ebook \"Cantik Itu Luka\" pada bagian 1.2. Teks ini hanya data contoh agar fitur membaca ebook dapat diuji. Ganti dengan isi buku asli melalui menu Kelola Buku (Admin) dengan menempelkan teks atau mengimpor berkas .txt. Pengunjung hanya dapat membaca isi ini selama masa peminjaman masih aktif.\n\nIni adalah contoh isi ebook \"Cantik Itu Luka\" pada bagian 1.3. Teks ini hanya data contoh agar fitur membaca ebook dapat diuji. Ganti dengan isi buku asli melalui menu Kelola Buku (Admin) dengan menempelkan teks atau mengimpor berkas .txt. Pengunjung hanya dapat membaca isi ini selama masa peminjaman masih aktif.\n\nBAB 2\n\nIni adalah contoh isi ebook \"Cantik Itu Luka\" pada bagian 2.1. Teks ini hanya data contoh agar fitur membaca ebook dapat diuji. Ganti dengan isi buku asli melalui menu Kelola Buku (Admin) dengan menempelkan teks atau mengimpor berkas .txt. Pengunjung hanya dapat membaca isi ini selama masa peminjaman masih aktif.\n\nIni adalah contoh isi ebook \"Cantik Itu Luka\" pada bagian 2.2. Teks ini hanya data contoh agar fitur membaca ebook dapat diuji. Ganti dengan isi buku asli melalui menu Kelola Buku (Admin) dengan menempelkan teks atau mengimpor berkas .txt. Pengunjung hanya dapat membaca isi ini selama masa peminjaman masih aktif.\n\nIni adalah contoh isi ebook \"Cantik Itu Luka\" pada bagian 2.3. Teks ini hanya data contoh agar fitur membaca ebook dapat diuji. Ganti dengan isi buku asli melalui menu Kelola Buku (Admin) dengan menempelkan teks atau mengimpor berkas .txt. Pengunjung hanya dapat membaca isi ini selama masa peminjaman masih aktif.\n\nBAB 3\n\nIni adalah contoh isi ebook \"Cantik Itu Luka\" pada bagian 3.1. Teks ini hanya data contoh agar fitur membaca ebook dapat diuji. Ganti dengan isi buku asli melalui menu Kelola Buku (Admin) dengan menempelkan teks atau mengimpor berkas .txt. Pengunjung hanya dapat membaca isi ini selama masa peminjaman masih aktif.\n\nIni adalah contoh isi ebook \"Cantik Itu Luka\" pada bagian 3.2. Teks ini hanya data contoh agar fitur membaca ebook dapat diuji. Ganti dengan isi buku asli melalui menu Kelola Buku (Admin) dengan menempelkan teks atau mengimpor berkas .txt. Pengunjung hanya dapat membaca isi ini selama masa peminjaman masih aktif.\n\nIni adalah contoh isi ebook \"Cantik Itu Luka\" pada bagian 3.3. Teks ini hanya data contoh agar fitur membaca ebook dapat diuji. Ganti dengan isi buku asli melalui menu Kelola Buku (Admin) dengan menempelkan teks atau mengimpor berkas .txt. Pengunjung hanya dapat membaca isi ini selama masa peminjaman masih aktif.\n', 0, 0),
(9, 'uploads/covers/cover_56edef417013c7ea.jpg', 'CRITICAL ELEVEN', 7, 'Dalam dunia penerbangan, dikenal dengan istilah critical eleven, sebelas menit paling kritis di dalam pesawat—tiga menit setelah take off dan delapan menit sebelum landing—karena secara statistik delapan puluh persen kecelakaan pesawat umumnya terjadi dalam rentang waktu sebelas menit itu. It’s when the aircraft is most vulnerble to any danger.', '978-602-03-1892-9', 300, 'Gramedia', '2018', 'CRITICAL ELEVEN\n\nBy Ika Natassa\n\nKisah asmara antara Tanya Laetitia Baskoro (Anya) dengan Aldebaran Risjad (Ale) dimulai dari pertemuan singkat mereka didalam pesawat dalam penerbangan menuju Sydney. Hal tersebut juga menjadi latar belakang dari dinamainya Critical Eleven, dalam sebuah teori dikatakan bahwa saat-saat mendebarkan dalam penerbangan terjadi pada delapan menit masa take off dan tiga menit masa landing. Saat-saat tersebut bisa dikatan sebagai masa kritis karena pada umumnya kecelakaan pesawat terjadi pada sebelas menit tersebut.\n\nAnya adalah seorang wanita karir yang bekerja sebagai jasa konsultan bagi perusahaan- perusahaan nasional maupun internasional. Baginya bolak-balik ke luar negeri, aktivitas bandara, dan naik pesawat telah menjadi rutinitas dan tuntutan profesi. Sementara, Ale adalah seorang insinyur minyak yang bekerja di rig yang terletak di NOLA, Amerika Serikat. Baginya pemandangan laut lepas dan aktivitas penambangan telah menjadi hal yang biasa. Masa kerjanya adalah lima minggu di perantauan dan lima minggu di Jakarta sebagai pengangguran.\n\nKehidupan Anya dan Ale sebagai sepasang kekasih bisa dibilang sempurna. Pertemuannya dengan Anya membuat Ale sangat yakin bahwa sosok Anya adalah wanita yang sangat dia inginkan. Bagi Anya, ia sama sekali tak menduga bahwa penerbangannya ke Sydney kali ini akan duduk bersebelahan dengan seorang pemuda. Seringkali dia bersebelahan dengan om-om maupun anak kecil yang rewel bersama ibunya. Pada awalnya memang dirinya menduga sosok Ale adalah pria yang dingin, namun melalui percakapan santai yang terjadi hal tersebut entah tiba-tiba membuatnya merasa nyaman.\n\nMasa pacaran keduanya berlangsung kurang lebih satu tahun. Ale melamar Anya didalam mobil saat perjalanannya menuju bandara untuk kembali ke Amerika. Hal itu adalah unik dan tidak terduga. Sebelumnya, Anya berpikir mengenai apa yang pernah dikatakan oleh kedua sahabatnya yakni Tara dan Agnes, bagaimana ia akan bisa menjalin hubungan dengan seorang lelaki yang bekerja nun jauh. Kedepannya pastilah Anya akan mengalami beberapa kali masa kesepian dimana dia masih tetap mandiri. Namun, dengan segala pertimbangannya dan konsekuensinya Anya pun menerima lamaran Ale.', 1, 0),
(10, 'uploads/covers/cover_bf7057fdbaeb11b5.jpg', 'HEARTBREAK MOTEL', 7, 'Dalam hidup yang tidak pernah berhenti menyimpan misteri dan menyembunyikan arti, tidak selalu memberikan jawaban atas setiap pertanyaan, dan waktu bergulir satu jam, satu momen, satu hari, satu minggu, satu bulan pertanyaan dan permasalahan baru terus lahir sebelum yang lama sempat terurai, Ava menemukan panggilan hati sebagai aktris sejak usianya enam belas tahun.\nBerpindah dari satu pemain ke pemain lain ada yang dia pilih, ada yang memilihnya Ava berupaya membuat semua yang tidak dipahaminya tentang takdir menjadi terasa masuk akal. Dia tidak peduli bahwa setiap selesai memikul peran, dia harus menyepi, jungkir balik memulihkan diri di satu tempat yang disebutnya Heartbreak Motel. Di ulang tahunnya yang ketiga puluh, dimulai dari tempat itu, pertanyaan-pertanyaan baru menyergapnya tumpang-tindih, dihadirkan oleh tiga lelaki yang mengisyaratkan sekaligus mengecoh masa lalu, masa kini, dan masa depannya.', '9786020658841', 400, 'Gramedia Pustaka Utama', '', 'BAB 1\n\nKAU tidak tahu apa itu rasa sakit sampai sakit adalah satu-satunya hal yang kau tahu. Orang-orang yang bilang begitu. Sebagai seseorang yang mengenal rasa sakit mungkin lebih dari siapa pun, aku bisa bertitah bahwa jika rasa sakit adalah satu-satunya perkara yang kau tahu, kau sesungguhnya sudah hilang kemampuan untuk merasa. Kau hanya ada.\n\nBegitu terempas di lantai kayu yang baru dipoles pagi tadi sedemikian kerasnya sehingga mengguncang meja sudut dekat robohnya tubuhku dan menjatuhkan jam tangannya yang tadi dia letakkan di situ, aku tahu umurku mungkin akan berakhir dalam hitungan menit. Ruangan itu hening, cuma ada deru napasku yang berselang-seling dengan suara halus jarum detik yang bergerak.\n\nBanyak hal dalam hidup yang tidak mungkin kauketahui rasanya secara fisik, emosi, dan spiritual\n\nsampai kau mengalami sendiri. Jatuh cinta, kehilangan, mengandung, melahirkan, kebanggaan menjadi orangtua, dijatuhi vonis penyakit yang tidak dapat disembuhkan oleh dokter, bangga bercampur takut yang selalu menghantui tentara di medan perang. Banyak.\n\nTermasuk sekarat.\n\nSeperti aku sekarang.\n\nIni bukan yang pertama kalinya. Aku dulu pernah tekun menghitung. Satu kali, dua kali, tiga kali, aku menganggap diriku kucing dengan mitos sembilan nyawa, berkira mundur menuju jatah terakhirku. Angka sembilan itu sudah lama terlampaui dan aku putuskan berhenti menghitung. Mencatat kejadian ini dalam memori tidak akan menjadikannya berhenti. Kau hanya perlu mencatat hal-hal yang luar biasa dan setelah tiga bulan, aku sudah menerima bahwa ini sudah', 3, 0),
(11, 'uploads/covers/cover_6bf283fcccab4f46.jpg', 'Lelah Tapi Untuk Masa Depan', 8, 'lelah tapi untuk masa depan, hari ini sidang ppb', '128908761600', 200, 'Gramedia', '', 'LELAH, TAPI UNTUK MASA DEPAN Buku motivasi singkat\n\nPenulis: Adits Genre: Motivasi dan pengembangan diri\n\nPENGANTAR\n\nAda hari-hari ketika langkah terasa berat. Tugas menumpuk, harapan belum\ntercapai, dan hasil usaha belum terlihat. Pada saat seperti itu, kita\nmungkin bertanya: sampai kapan harus berjuang?\n\nIngatlah bahwa merasa lelah bukan berarti gagal. Beristirahatlah jika\nperlu, tetapi jangan buru-buru menyerah pada masa depan yang sedang kamu\nbangun. Buku singkat ini mengajak kita melihat perjuangan dengan lebih\nsabar dan menghargai kemajuan kecil.\n\nBAB 1 — TIDAK APA-APA MERASA LELAH\n\nKita tidak harus selalu kuat setiap waktu. Ada kalanya tubuh membutuhkan\nistirahat dan pikiran membutuhkan ketenangan. Mengakui rasa lelah bukan\ntanda kelemahan. Justru, itu cara kita memahami batas diri.\n\nSaat lelah, berhentilah sejenak. Minum air, tarik napas perlahan, tidur\nyang cukup, atau ceritakan bebanmu kepada orang yang kamu percaya.\nSetelah lebih tenang, pilih satu hal kecil yang bisa diselesaikan. Tidak\nperlu menuntaskan semuanya dalam satu hari.\n\nBAB 2 — LANGKAH KECIL TETAPLAH KEMAJUAN\n\nMasa depan tidak dibangun hanya oleh keputusan besar. Ia juga dibentuk\noleh kebiasaan sederhana yang dilakukan berulang kali: belajar sedikit\ndemi sedikit, datang tepat waktu, menabung, membaca, berlatih, dan\nberani mencoba lagi.\n\nJangan meremehkan kemajuan kecil. Satu halaman yang dibaca, satu tugas\nyang selesai, atau satu kebiasaan baik yang dijaga adalah bukti bahwa\nkamu sedang bergerak. Bandingkan dirimu dengan dirimu yang kemarin,\nbukan dengan perjalanan orang lain.\n\nBAB 3 — JANGAN TERJEBAK DALAM PERBANDINGAN\n\nSetiap orang memiliki waktu, keadaan, dan tantangan yang berbeda. Ada\norang yang terlihat lebih cepat berhasil, tetapi kita tidak selalu\nmengetahui perjuangan di balik pencapaiannya.\n\nGunakan keberhasilan orang lain sebagai inspirasi, bukan alasan untuk\nmerendahkan diri. Fokuslah pada tujuan yang benar-benar penting bagimu.\nSusun langkah yang masuk akal dan jalani sesuai kemampuanmu.\n\nBAB 4 — DISIPLIN SAAT MOTIVASI MENURUN\n\nMotivasi bisa datang dan pergi. Karena itu, buatlah rutinitas sederhana\nagar kamu tetap bergerak meskipun sedang tidak bersemangat.\n\nTentukan satu tujuan utama. Pecah tujuan itu menjadi tugas kecil.\nTetapkan waktu untuk mengerjakannya, kurangi gangguan, lalu catat\nkemajuanmu. Jika rencana tidak berjalan, evaluasi dan mulai lagi.\nPerubahan arah bukan berarti semua usahamu sia-sia.\n\n— Selesai —\n', 9, 0);

-- --------------------------------------------------------

--
-- Table structure for table `loans`
--

CREATE TABLE `loans` (
  `id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `book_id` int(10) UNSIGNED NOT NULL,
  `tgl_pinjam` datetime NOT NULL,
  `tgl_berakhir` datetime NOT NULL,
  `tgl_dikembalikan` datetime DEFAULT NULL,
  `status` enum('Aktif','Selesai') NOT NULL DEFAULT 'Aktif'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `loans`
--

INSERT INTO `loans` (`id`, `user_id`, `book_id`, `tgl_pinjam`, `tgl_berakhir`, `tgl_dikembalikan`, `status`) VALUES
(3, 3, 9, '2026-12-04 08:12:35', '2026-12-11 08:12:35', '2026-12-04 08:13:33', 'Selesai'),
(4, 3, 10, '2026-12-04 08:13:11', '2026-12-11 08:13:11', '2026-12-04 08:13:28', 'Selesai'),
(5, 3, 8, '2026-12-04 08:14:12', '2026-12-11 08:14:12', NULL, 'Aktif'),
(6, 3, 11, '2026-12-04 08:14:24', '2026-12-11 08:14:24', NULL, 'Aktif'),
(7, 2, 9, '2026-12-04 08:43:39', '2026-12-11 08:43:39', NULL, 'Aktif');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(10) UNSIGNED NOT NULL,
  `nama` varchar(100) NOT NULL,
  `no_hp` varchar(20) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `nama`, `no_hp`, `email`, `password`, `created_at`) VALUES
(2, 'Juliana Perriwi', '087875641775', 'julianapkp12@gmail.com', '$2y$10$rLD07aJs5ghTG4vTnK/bOuu9iRbe0asCzyn8dEyeNh9dWiz2YJXoW', '2026-11-29 02:17:17'),
(3, 'Budi Utama Jaya', '08123456987', 'budiutama123@gmail.com', '$2y$10$g2LdfwJTfKD.wLh0yQhmL.a30t0CG88BwBBwGwtuqqeaVWEgaxylC', '2026-12-04 01:06:17');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `authors`
--
ALTER TABLE `authors`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nama` (`nama`);

--
-- Indexes for table `books`
--
ALTER TABLE `books`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_books_author` (`author_id`);

--
-- Indexes for table `loans`
--
ALTER TABLE `loans`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_loans_user` (`user_id`,`status`),
  ADD KEY `idx_loans_book` (`book_id`,`status`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `authors`
--
ALTER TABLE `authors`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `books`
--
ALTER TABLE `books`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `loans`
--
ALTER TABLE `loans`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `books`
--
ALTER TABLE `books`
  ADD CONSTRAINT `fk_books_author` FOREIGN KEY (`author_id`) REFERENCES `authors` (`id`);

--
-- Constraints for table `loans`
--
ALTER TABLE `loans`
  ADD CONSTRAINT `fk_loans_book` FOREIGN KEY (`book_id`) REFERENCES `books` (`id`),
  ADD CONSTRAINT `fk_loans_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
