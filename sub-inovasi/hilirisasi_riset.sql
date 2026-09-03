-- phpMyAdmin SQL Dump
-- version 4.8.5
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 28 Okt 2023 pada 14.46
-- Versi server: 10.1.38-MariaDB
-- Versi PHP: 7.3.2

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `hilirisasi_riset`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `abouts`
--

CREATE TABLE `abouts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `image` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `konten_1` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `benefit` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `benefit_1` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `benefit_2` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `benefit_3` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `konten_2` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `konten_3` text COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `abouts`
--

INSERT INTO `abouts` (`id`, `image`, `konten_1`, `benefit`, `benefit_1`, `benefit_2`, `benefit_3`, `konten_2`, `konten_3`) VALUES
(1, '1697685890.jpg', '<ul>\r\n	<li style=\"text-align:justify\"><span style=\"font-size:20px\">Hilirisasi Riset Universitas Andalas memecahkan&nbsp;tantangan&nbsp;ilmiah, teknis, dan keberlanjutan dengan membangun dan mengulang&nbsp;pengalaman inovasi yang sukses untuk klien, mempercepat pipa bisnis mereka, dan meningkatkan kontribusi mereka dalam&nbsp;memecahkan masalah sosial global.</span></li>\r\n	<li style=\"text-align:justify\">&nbsp;</li>\r\n	<li style=\"text-align:justify\"><span style=\"font-size:20px\">Pemimpin&nbsp;global&nbsp;dalam inovasi dengan pengalaman lebih dari 20 tahun.</span></li>\r\n	<li style=\"text-align:justify\">&nbsp;</li>\r\n	<li style=\"text-align:justify\"><span style=\"font-size:20px\">Tim yang penuh semangat yang memungkinkan orang lain untuk menjelajahi ruang ilmiah,&nbsp;teknologi, dan komersial baru, membangun&nbsp;ekosistem mitra baru, dan menemukan peluang bisnis&nbsp;baru.</span></li>\r\n</ul>', '<h1 style=\"text-align:center\"><span style=\"font-size:28px\"><strong>Bekerja dengan perusahaan besar, usaha kecil dan menengah (SMEs), startup, dan organisasi nirlaba, kami mempercepat inovasi dan keberlanjutan dengan cara berikut :</strong></span></h1>', '<h2><span style=\"font-size:20px\"><strong>Membantu Anda memahami lingkungan eksternal dan membuat keputusan strategis</strong></span></h2>\r\n\r\n<p style=\"text-align:justify\"><span style=\"font-size:20px\">Memanfaatkan pengetahuan tentang lingkungan eksternal untuk menciptakan pandangan masa depan yang obyektif dan menemukan peluang baru untuk organisasi Anda. Kami bekerja mundur dari proyeksi ini dan &quot;backcast&quot; apa yang dapat Anda lakukan hari ini, strategi yang harus Anda adopsi, dan di mana Anda harus berinvestasi agar sukses dalam jangka waktu 1, 3, 5, atau 10 tahun ke depan.</span></p>', '<h2><span style=\"font-size:20px\"><strong>Menghubungkan Anda dengan mitra baru, start-up, pemasok, produsen</strong></span></h2>\r\n\r\n<p style=\"text-align:justify\"><span style=\"font-size:20px\">Mengidentifikasi cara untuk memperkuat kelebihan Anda dan menemukan keterampilan atau keahlian yang Anda tidak miliki. Anda dapat menggunakan keterampilan komplementer dari luar organisasi Anda untuk menyelesaikan masalah dalam penelitian dan pengembangan (R&amp;D), manufaktur, atau regulasi, dan meluncurkan produk dan layanan baru ke pasar. Ini bisa berupa satu produk atau seluruh area bisnis baru.</span></p>', '<h2><span style=\"font-size:20px\"><strong>Menemukan dan menguji penawaran produk dan layanan baru B2B</strong></span></h2>\r\n\r\n<p style=\"text-align:justify\"><span style=\"font-size:20px\">Menguji dan mengembangkan gagasan produk baru di pasar B2B merupakan tantangan yang menantang. Sejak tahun 2020, kami telah mengembangkan, menguji, dan meningkatkan penawaran produk dan layanan baru untuk klien kami menggunakan jaringan yang luas dari pelanggan bisnis kami di perusahaan-perusahaan kecil, menengah, dan besar di seluruh dunia.</span></p>', '<h5 style=\"text-align:center\"><span style=\"font-size:20px\"><strong>Hilirisasi Riset Universitas Andalas menjadi terkenal berkat tantangan teknis yang kami publikasikan.</strong></span></h5>\r\n\r\n<p style=\"text-align:center\"><span style=\"font-size:20px\">Hari ini, banyak klien kami mencari proyek eksplorasi yang lebih rahasia dan tertutup. Kini, 50% dari pekerjaan kami tidak pernah diumumkan secara publik. Pendekatan yang bersifat pribadi dan tertarget digunakan untuk membantu klien melihat ke masa depan, merencanakan kesuksesan, dan mengembangkan peluang bisnis baru.</span></p>\r\n\r\n<p style=\"text-align:center\"><span style=\"font-size:20px\">Melalui evolusi konstan dalam pendekatan kami, kehadiran global, cinta terhadap ilmu pengetahuan dan teknologi, dan dua jaringan global yang unik, NineSigma berada dalam posisi yang baik untuk membantu Anda berkembang, sukses, dan mengubah bisnis Anda.</span></p>', '<p><span style=\"font-size:20px\">Hilirisasi Riset Universitas Andalas percaya bahwa menggunakan &quot;intelejensi kolektif&quot; secara global adalah kunci untuk memecahkan tantangan&nbsp;<strong>teknis,&nbsp;bisnis,</strong> dan<strong>&nbsp;keberlanjutan</strong>&nbsp;yang kompleks dengan:</span></p>\r\n\r\n<p><span style=\"font-size:20px\">1.&nbsp;<strong>Membentuk&nbsp;</strong>gambaran objektif tentang apa yang masa depan bisa menjadi.<br />\r\n2.&nbsp;<strong>Menjelajahi&nbsp;</strong>ekosistem global untuk menemukan ide-ide yang tidak terlihat dan solusi-solusi yang sedang muncul.<br />\r\n3.&nbsp;<strong>Memberikan&nbsp;</strong>kesempatan kepada inovator untuk mengimplementasikan teknologi mereka dan berkontribusi kepada masyarakat.<br />\r\n4.&nbsp;<strong>Memungkinkan&nbsp;</strong>klien kami membangun dan mengulang pengalaman inovasi yang sukses.</span></p>\r\n\r\n<p><span style=\"font-size:20px\">Misi Hilirisasi Riset Universitas Andalas adalah&nbsp;<strong>menggunakan ilmu pengetahuan dan teknologi untuk membentuk masa depan,</strong> berkontribusi kepada masyarakat, dan mencapai&nbsp;<strong>Tujuan Pembangunan Berkelanjutan (SDGs) PBB.</strong></span></p>');

-- --------------------------------------------------------

--
-- Struktur dari tabel `banners`
--

CREATE TABLE `banners` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `deskripsi` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `button_url` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `button_text` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `beritas`
--

CREATE TABLE `beritas` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` int(11) NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `konten` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `view_berita` int(11) DEFAULT NULL,
  `thumbnail` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tglberita` date NOT NULL,
  `slug` text COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `beritas`
--

INSERT INTO `beritas` (`id`, `user_id`, `title`, `konten`, `view_berita`, `thumbnail`, `tglberita`, `slug`) VALUES
(2, 1, 'Mahasiswa Unand Ciptakan Sistem Pendeteksi Kanker Kulit', '<p style=\"text-align:justify\"><span style=\"font-size:14px\">PADANG &ndash;&nbsp;Mahasiswa Universitas Andalas (Unand) berhasil menciptakan sistem pendeteksi dini kanker kulit yang diklasifikasikan oleh algoritma kecerdasan buatan yang dinamakan Melanospy.</span></p>\r\n\r\n<p style=\"text-align:justify\"><span style=\"font-size:14px\">Melanospy ini diketahui diciptakan oleh lima mahasiswa dari tiga fakultas berbeda. Mereka yaitu, M. Qolbi Al-Zikri (Teknik Elektro 2020), Muhammad Rizieq Rizaldi (Teknik Elektro 2020), Ilham Hanafi (Pendidikan Dokter 2021), Defri Ananda (Teknik Industri 2020), dan Elandra Maulana (Teknik Komputer 2020) di bawah bimbingan Prof. Dr. Eng Muhammad Ilhamdi Rusydi.</span></p>', 30, '1697212733.png', '2023-10-30', 'mahasiswa-unand-ciptakan-sistem-pendeteksi-kanker-kulit'),
(3, 1, 'Tim PSB Unand Lakukan Peninjauan Infrastruktur Rusak Pasca Gempa Mamuju Majene', '<p style=\"text-align:justify\"><span style=\"font-size:14px\"><strong>Padang, gentaandalas.com-</strong>&nbsp;Tim Pusat Studi Bencana (PSB) Universitas Andalas (Unand) yang berada di bawah Lembaga Penelitian dan Pengabdian Kepada Masyarakat (LP2M) Unand telah sampai di Mamuju, Provinsi Sulawesi Barat (Sulbar) kemarin sore, (4/2/2021). Mereka terdiri dari empat orang yakni Profesor Fauzan selaku pemimpin tim, Febrin Anas Ismail selaku ahli struktur bangunan, Nasir Sonni selaku ahli jaringan, dan Abdul Hakam sebagai ahli bidang Geoteknik.</span></p>\r\n\r\n<p style=\"text-align:justify\"><span style=\"font-size:14px\">Kedatangan Tim PSB tersebut dalam rangka membantu pemerintah Provinsi Sulbar pasca gempa di daerah Mamuju dan Mejene, khususnya pada infrastrukur bangunan dan jaringan yang rusak. Hari ini, Jumat (5/2/2021), Tim PSB akan mulai melakukan survei dan sosialisasi mengenai pengalaman menghadapi gempa Sumatera Barat (Sumbar) tahun 2009 lalu, serta melakukan peninjauan bangunan yang rusak baik rumah masyarakat maupun infrastruktur lainnya dan menentukan kategori kerusakan bangunan tersebut.</span></p>\r\n\r\n<p style=\"text-align:justify\"><span style=\"font-size:14px\">Mereka juga berkoordinasi dengan pihak Dinas Perumahan Umum (PU) untuk melakukan sosialisasi kepada masyarakat, serta bekerja sama dengan perguruan tinggi lokal, Universitas Sulbar untuk membantu proses peninjauan. Tim PSB Unand juga menjadi tempat bertanya lebih lanjut jika dalam pelaksanaan peninjauan mengalami kendala.</span></p>', 6, '1697213046.png', '2023-10-09', 'tim-psb-unand-lakukan-peninjauan-infrastruktur-rusak-pasca-gempa-mamuju-majene'),
(4, 1, 'Liga PTN BH, Universitas Andalas Raih Penghargaan IKU 5 dari Kemdikbudristek', '<p><span style=\"font-size:14px\"><strong>SUMBARKITA.ID</strong>&nbsp;&mdash; Plt Direktur Jenderal Pendidikan Tinggi Riset dan Teknologi Prof. Nizam memberikan penghargaan kepada Universitas Andalas (Unand) sebagai Perguruan Tinggi Negeri Badan Hukum (PTNBH) yang memperoleh capaian Indikator Kinerja Utama pada pilar 5 (IKU 5) yaitu jumlah terbanyak hasil kerja dosen digunakan oleh masyarakat.</span></p>\r\n\r\n<p><span style=\"font-size:14px\">Penghargaan ini diberikan secara langsung oleh Dirjen Diktiristek kepada Rektor UNAND, Prof. Yuliandri pada Rapat koordinasi Evaluasi Terhadap Pelaksanaan Program, Kegiatan dan Anggaran Triwulan II Tahun 2023 di lingkungan Kementerian Pendidikan, Kebudayaan, Riset, dan Teknologi di JW Marriot Hotel Jakarta, Jumat (21/7).</span></p>', 19, '1697213431.png', '2023-10-22', 'liga-ptn-bh-universitas-andalas-raih-penghargaan-iku-5-dari-kemdikbudristek'),
(5, 1, 'NITA BERDISKUSI DENGAN FRANKA CADEE (PRESIDEN ICM) DAN PESERTA YML DALAM 21ST INTERNATIONAL NORMAL', '<p style=\"text-align:justify\"><span style=\"font-size:14px\">Memperoleh kesempatan untuk berpartisipasi dalam program di kancah internasional merupakan salah satu prestasi tersendiri dari seorang dosen. Pasalnya, tidak semua orang mendapatkan kesempatan tersebut. Feri Anita Wijayanti (34), salah satu dosen prodi Sarjana Kebidanan, Fakultas Kedokteran, Universitas Andalas menjadi salah satu perwakilan Indonesia yang terpilih dalam&nbsp;<em>International Young Midwife Leader</em>&nbsp;(YML) oleh<em>&nbsp;International Confederation of Midwives</em>&nbsp;2021-2023.</span></p>\r\n\r\n<p style=\"text-align:justify\"><span style=\"font-size:14px\">Program YML berlangsung selama 2 tahun diperuntukkan kepada 15 orang bidan muda dan 5 orang bidan yang bekerja di top manajemen asosiasi kebidanan anggota ICM yang terpilih dari berbagai negara. Program ini bertujuan untuk membekali bidan muda untuk membangun keterampilan, pengetahuan, dan kepercayaan diri dalam kepemimpinan dan advokasi serta membangun komunitas global di antara bidan muda untuk mendorong dukungan dan pembelajaran serta menciptakan peluang untuk penelitian, inovasi, dan advokasi.</span></p>\r\n\r\n<p style=\"text-align:justify\"><span style=\"font-size:14px\">Pada bulan September 2022, perempuan lulusan Master of Midwifery Program, Flinders University, Australia ini berkesempatan menghadiri 21st&nbsp;<em>International Normal Labour and Birth Research Conference</em>&nbsp;di Aarhus, Denmark atas undangan dari ICM dan sekaligus pertemuan dengan sesama peserta program YML.&nbsp;</span></p>\r\n\r\n<p style=\"text-align:justify\"><span style=\"font-size:14px\">&ldquo;Saya sangat bersyukur menjadi bagian dari program YML program dan diberi kesempatan untuk menghadiri konferensi ini. Saya banyak belajar dan mendapat pengetahuan baru berbasis evidence-based practice dalam masa persalinan. Di samping itu, saya juga dipertemukan peneliti terkemuka di dunia di bidang normal labor and birth serta membangun jejaring dengan bidan di berbagai negara. Sungguh pengalaman yang tak terlupakan&rdquo;, kata perempuan yang akrab dipanggil Nita dalam kesehariannya.&nbsp;</span></p>\r\n\r\n<p style=\"text-align:justify\"><span style=\"font-size:14px\">Dari konferensi di Denmark, Nita melanjutkan perjalanannya ke Nairobi, Kenya karena terpilih sebagai salah satu dari 12 peserta workshop the Moth Storytelling. Workshop ini merupakan workshop internasional yang ditujukan kepada bidan dan wanita yang pernah mendapatkan pelayanan kebidanan dan didanai dengan&nbsp;<em>funding</em>&nbsp;dari the Bill &amp; Melinda Gates Foundation. Peserta workshop datang dari berbagai negara seperti Indonesia, Nepal, Zambia, Sierra Leone, Uganda, Ethiopia, Kenya dll. Workshop ini berfokus pada bagaimana bidan dapat mengembangkan cerita dan menggunakannya untuk mengadvokasi dirinya sendiri dan bidan secara global.&nbsp;</span></p>\r\n\r\n<p style=\"text-align:justify\"><span style=\"font-size:14px\">Nita berpegang salah satu kutipan yang menginspirasi selama perjalanan hidupnya.&nbsp;</span></p>\r\n\r\n<p style=\"text-align:justify\"><span style=\"font-size:14px\">&ldquo;Life is like riding a bicycle. To keep your balance you must keep moving.&rdquo;&nbsp; -Albert Einstein</span></p>\r\n\r\n<p style=\"text-align:justify\"><span style=\"font-size:14px\">&ldquo;Saya sering melihat kutipan ini dalam poster yang digantung di dinding kantin Fakultas Kedokteran, Universitas Andalas. Sambil menunggu makanan disajikan, saya mulai berpikir mendalam tentang kutipan ini dan menyadari, saya perlu mendayung dan terus bergerak untuk mencapai tujuan saya dalam situasi apa pun. Sebagai bidan dan dosen bidan, saya harus selalu melangkah ke depan dan terus mengupgrade diri untuk anak didik saya khususnya dan profesi saya pada umumnya&rdquo; ujar Nita.&nbsp;</span></p>', 14, '1697287254.png', '2023-10-14', 'nita-berdiskusi-dengan-franka-cadee-presiden-icm-dan-peserta-yml-dalam-21st-international-normal'),
(6, 1, 'Hilirisasi dan komersialisasikan Hasil Riset, UNAND Gelar Workshop Persiapan Proposal Prototipe', '<p><span style=\"font-size:14px\">Universitas Andalas sudah memiliki luaran hasil riset berupa publikasi dan paten yang dapat dilanjutkan ke proses hilirisasi dan komersialisasi,&rdquo; ungkap Direktur Kerja Sama</span></p>', 4, '1697557365.png', '2023-10-18', 'hilirisasi-dan-komersialisasikan-hasil-riset-unand-gelar-workshop-persiapan-proposal-prototipe'),
(7, 1, 'Farmasi UNAND Luluskan 111 Apoteker Baru', '<p><span style=\"font-size:14px\">&ldquo;Padang (UNAND) - Fakultas Farmasi Universitas Andalas meluluskan 111 orang apoteker baru melalui sidang pengambilan sumpah/janji Apoteker Angkatan I tahun 2022, yang berlangsung</span></p>', NULL, '1697557466.png', '2023-10-17', 'farmasi-unand-luluskan-111-apoteker-baru'),
(8, 1, 'UNAND - UMPSA Kembali Perkuat Kerja Sama', '<p>Padang (UNAND) - Dalam rangka mempererat hubungan kerja sama riset dan kolaborasi internasional, Universiti Malaysia Pahang Sultan Abdullah (UMPSA) menyambangi Universitas Andalas</p>', 1, '1697557588.png', '2023-10-17', 'unand-umpsa-kembali-perkuat-kerja-sama'),
(9, 1, '912 Pemilih, Ini Hasil Penjaringan Bacalon Rektor UNAND di Tingkat Dosen', '<p><span style=\"font-size:14px\">Padang (UNAND) &ndash; Setelah ditetapkan nomor urut Bakal Calon (Bacalon) Rektor oleh Majelis Wali Amanat (MWA) Universitas Andalas, Panitia Pemilihan Rektor (Pilrek)</span></p>', 4, '1697557675.png', '2023-10-17', '912-pemilih-ini-hasil-penjaringan-bacalon-rektor-unand-di-tingkat-dosen');

-- --------------------------------------------------------

--
-- Struktur dari tabel `clients`
--

CREATE TABLE `clients` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `logo` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `clients`
--

INSERT INTO `clients` (`id`, `logo`, `url`) VALUES
(1, '1697215036.svg', 'ssssas'),
(2, '1697215074.svg', 'ujian'),
(3, '1697215118.svg', NULL),
(4, '1697286199.svg', 'https://www.unand.ac.id/'),
(5, '1697554286.svg', NULL),
(6, '1697554349.svg', NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `kategoris`
--

CREATE TABLE `kategoris` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama_kategori` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `kategoris`
--

INSERT INTO `kategoris` (`id`, `nama_kategori`) VALUES
(1, 'Produk Inovasi'),
(2, 'Jasa'),
(3, 'Hak Cipta'),
(4, 'Paten'),
(5, 'Desain Industri'),
(6, 'Merek'),
(7, 'Kekayaan Intelektual'),
(8, 'Komunal');

-- --------------------------------------------------------

--
-- Struktur dari tabel `keahlians`
--

CREATE TABLE `keahlians` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama_keahlian` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `number_keahlian` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `foto_keahlian` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `keahlians`
--

INSERT INTO `keahlians` (`id`, `nama_keahlian`, `number_keahlian`, `foto_keahlian`) VALUES
(1, 'Projects', '10K', '1697770731.png'),
(2, 'Clients', '2K', '1697771140.png'),
(3, 'Years of Experience', '22', '1697771181.png'),
(4, 'Contacts Reached', '4M+', '1697771215.png');

-- --------------------------------------------------------

--
-- Struktur dari tabel `masa_depans`
--

CREATE TABLE `masa_depans` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `konten` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `masa_depans`
--

INSERT INTO `masa_depans` (`id`, `title`, `konten`, `image`) VALUES
(7, 'Percepatkan Inovasi Anda', 'Percepatkan peta jalan teknologi Anda dengan mengintegrasikan teknologi baru dari mitra inovatif.', '1698031706.jpg'),
(8, 'Percepatkan Inovasi Anda', 'Percepatkan peta jalan teknologi Anda dengan mengintegrasikan teknologi baru dari mitra inovatif.', '1698032093.png'),
(9, 'Jelajahi Ruang Teknologi Baru', 'Mengantisipasi tren masa depan dan lanskap teknologi yang sedang muncul untuk membuat keputusan strategis dan mengidentifikasi peluang-peluang baru.', '1698032204.png'),
(10, 'Percepatkan Inovasi Anda', 'Percepatkan peta jalan teknologi Anda dengan mengintegrasikan teknologi baru dari mitra inovatif.', '1698032261.png'),
(11, 'Membentuk Masa Depan  Berkelanjutan Anda', 'Temukan solusi transformasional untuk tantangan-tantangan sosial, lingkungan, keberlanjutan, dan dekarbonisasi.', '1698032350.png'),
(12, 'Percepatkan Inovasi Anda', 'Percepatkan peta jalan teknologi Anda dengan mengintegrasikan teknologi baru dari mitra inovatif.', '1698032409.png');

-- --------------------------------------------------------

--
-- Struktur dari tabel `menus`
--

CREATE TABLE `menus` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `parent_id` int(11) DEFAULT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `url` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `menus`
--

INSERT INTO `menus` (`id`, `parent_id`, `title`, `url`) VALUES
(6, NULL, 'Berita', '/beritas');

-- --------------------------------------------------------

--
-- Struktur dari tabel `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '2014_10_12_000000_create_users_table', 1),
(2, '2014_10_12_100000_create_password_resets_table', 1),
(3, '2019_08_19_000000_create_failed_jobs_table', 1),
(4, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(5, '2023_10_11_082250_create_kategoris_table', 1),
(6, '2023_10_11_183319_create_produks_table', 1),
(7, '2023_10_12_044849_create_produk_images_table', 2),
(8, '2023_10_12_071532_create_clients_table', 3),
(9, '2023_10_12_091126_create_settings_table', 4),
(10, '2023_10_12_134755_create_beritas_table', 5),
(11, '2023_10_13_022635_create_banners_table', 6),
(12, '2023_10_13_073625_create_abouts_table', 7),
(13, '2023_10_13_073715_create_pages_table', 7),
(14, '2023_10_14_033232_add_tglberita_column_to_beritas_table', 8),
(15, '2023_10_14_045045_add_slug_column_to_beritas_table', 9),
(16, '2023_10_14_113130_add_slug_column_to_produks_table', 10),
(17, '2023_10_20_022842_create_keahlians_table', 11),
(18, '2023_10_21_115125_create_masa_depans_table', 12),
(19, '2023_10_21_122243_add_image_column_to_masa_depans_table', 13),
(20, '2023_10_21_185839_create_menus_table', 14),
(21, '2023_10_23_043532_create_visits_table', 15),
(22, '2023_10_23_052555_create_visits_table', 16);

-- --------------------------------------------------------

--
-- Struktur dari tabel `pages`
--

CREATE TABLE `pages` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` int(11) NOT NULL,
  `menu_id` int(11) NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tanggal` date NOT NULL,
  `konten` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `view_page` int(11) DEFAULT '0',
  `thumbnail` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `password_resets`
--

CREATE TABLE `password_resets` (
  `email` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tokenable_type` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tokenable_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `abilities` text COLLATE utf8mb4_unicode_ci,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `produks`
--

CREATE TABLE `produks` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` int(11) NOT NULL,
  `kategori_id` int(11) NOT NULL,
  `nama_produk` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `konten_produk` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `view_produk` int(11) DEFAULT '0',
  `slug` text COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `produks`
--

INSERT INTO `produks` (`id`, `user_id`, `kategori_id`, `nama_produk`, `konten_produk`, `view_produk`, `slug`) VALUES
(1, 1, 1, 'Batik Kitap Kuno', '<p style=\"text-align:justify\"><span style=\"font-size:14px\"><strong>Deskripsi Produk :</strong><br />\r\nBatik naskah kuno merupakan pengembangan produk batik berbasis naskah kuno minangkabau dari berbagi daerah batik ini juga dapat menjadi sarana peningkatan keterampilan dalam pemanfaatan kahazanah warisan budaya, khususnya pemanfaatan naskah kuno untuk pengayaan desain motif batik.</span></p>\r\n\r\n<p style=\"text-align:justify\"><span style=\"font-size:14px\"><strong>Invendor :</strong><br />\r\nPramono, S.S., M.Si., Ph.D.</span></p>\r\n\r\n<p style=\"text-align:justify\"><span style=\"font-size:14px\"><strong>Spesifikasi Produk :</strong><br />\r\nBerupa kain bermotif naskah kuno minangkabau</span></p>\r\n\r\n<p style=\"text-align:justify\"><span style=\"font-size:14px\">Hal Spesifik dan Keunggulan Inovasi :<br />\r\n1. Menghasilkan narasi esksotis terhadap ratusan desain motif batik Minangkabau berbasis naskah kuno.<br />\r\n2. Menghasilkan produk batik Minangkabau berbasis naskah kuno<br />\r\n3. Beberapa produksi dari iluminasi naskah kuno pernah ditampilkan di New York Fashion Week 2019.</span></p>\r\n\r\n<p style=\"text-align:justify\"><span style=\"font-size:14px\">Beberapa produksi dari iluminasi naskah kuno pernah ditampilkan di New York Fashion Week 2019.</span></p>', 155, 'batik-kitap-kuno'),
(3, 1, 2, 'Cream Barya Jahe', '<p style=\"text-align:justify\"><span style=\"font-size:14px\"><strong>Deskripsi Produk :</strong><br />\r\nBatik naskah kuno merupakan pengembangan produk batik berbasis naskah kuno minangkabau dari berbagi daerah batik ini juga dapat menjadi sarana peningkatan keterampilan dalam pemanfaatan kahazanah warisan budaya, khususnya pemanfaatan naskah kuno untuk pengayaan desain motif batik.</span></p>\r\n\r\n<p style=\"text-align:justify\"><span style=\"font-size:14px\"><strong>Invendor :</strong><br />\r\nPramono, S.S., M.Si., Ph.D.</span></p>\r\n\r\n<p style=\"text-align:justify\"><span style=\"font-size:14px\"><strong>Spesifikasi Produk :</strong><br />\r\nBerupa kain bermotif naskah kuno minangkabau</span></p>\r\n\r\n<p style=\"text-align:justify\"><span style=\"font-size:14px\">Hal Spesifik dan Keunggulan Inovasi :<br />\r\n1. Menghasilkan narasi esksotis terhadap ratusan desain motif batik Minangkabau berbasis naskah kuno.<br />\r\n2. Menghasilkan produk batik Minangkabau berbasis naskah kuno<br />\r\n3. Beberapa produksi dari iluminasi naskah kuno pernah ditampilkan di New York Fashion Week 2019.</span></p>\r\n\r\n<p style=\"text-align:justify\"><span style=\"font-size:14px\">Beberapa produksi dari iluminasi naskah kuno pernah ditampilkan di New York Fashion Week 2019.</span></p>', 110, 'cream-barya-jahe'),
(4, 1, 1, 'Pirolisator', '<p style=\"text-align:justify\"><span style=\"font-size:14px\"><strong>Deskripsi Produk :</strong><br />\r\nBatik naskah kuno merupakan pengembangan produk batik berbasis naskah kuno minangkabau dari berbagi daerah batik ini juga dapat menjadi sarana peningkatan keterampilan dalam pemanfaatan kahazanah warisan budaya, khususnya pemanfaatan naskah kuno untuk pengayaan desain motif batik.</span></p>\r\n\r\n<p style=\"text-align:justify\"><span style=\"font-size:14px\"><strong>Invendor :</strong><br />\r\nPramono, S.S., M.Si., Ph.D.</span></p>\r\n\r\n<p style=\"text-align:justify\"><span style=\"font-size:14px\"><strong>Spesifikasi Produk :</strong><br />\r\nBerupa kain bermotif naskah kuno minangkabau</span></p>\r\n\r\n<p style=\"text-align:justify\"><span style=\"font-size:14px\">Hal Spesifik dan Keunggulan Inovasi :<br />\r\n1. Menghasilkan narasi esksotis terhadap ratusan desain motif batik Minangkabau berbasis naskah kuno.<br />\r\n2. Menghasilkan produk batik Minangkabau berbasis naskah kuno<br />\r\n3. Beberapa produksi dari iluminasi naskah kuno pernah ditampilkan di New York Fashion Week 2019.</span></p>\r\n\r\n<p style=\"text-align:justify\"><span style=\"font-size:14px\">Beberapa produksi dari iluminasi naskah kuno pernah ditampilkan di New York Fashion Week 2019.</span></p>', 3, 'pirolisator'),
(5, 1, 1, 'Benih Jagung', '<p style=\"text-align:justify\"><span style=\"font-size:14px\"><strong>Deskripsi Produk :</strong><br />\r\nBatik naskah kuno merupakan pengembangan produk batik berbasis naskah kuno minangkabau dari berbagi daerah batik ini juga dapat menjadi sarana peningkatan keterampilan dalam pemanfaatan kahazanah warisan budaya, khususnya pemanfaatan naskah kuno untuk pengayaan desain motif batik.</span></p>\r\n\r\n<p style=\"text-align:justify\"><span style=\"font-size:14px\"><strong>Invendor :</strong><br />\r\nPramono, S.S., M.Si., Ph.D.</span></p>\r\n\r\n<p style=\"text-align:justify\"><span style=\"font-size:14px\"><strong>Spesifikasi Produk :</strong><br />\r\nBerupa kain bermotif naskah kuno minangkabau</span></p>\r\n\r\n<p style=\"text-align:justify\"><span style=\"font-size:14px\">Hal Spesifik dan Keunggulan Inovasi :<br />\r\n1. Menghasilkan narasi esksotis terhadap ratusan desain motif batik Minangkabau berbasis naskah kuno.<br />\r\n2. Menghasilkan produk batik Minangkabau berbasis naskah kuno<br />\r\n3. Beberapa produksi dari iluminasi naskah kuno pernah ditampilkan di New York Fashion Week 2019.</span></p>\r\n\r\n<p style=\"text-align:justify\"><span style=\"font-size:14px\">Beberapa produksi dari iluminasi naskah kuno pernah ditampilkan di New York Fashion Week 2019.</span></p>', 2, 'benih-jagung'),
(6, 1, 1, 'Polisator', '<p style=\"text-align:justify\"><span style=\"font-size:14px\"><strong>Deskripsi Produk :</strong><br />\r\nBatik naskah kuno merupakan pengembangan produk batik berbasis naskah kuno minangkabau dari berbagi daerah batik ini juga dapat menjadi sarana peningkatan keterampilan dalam pemanfaatan kahazanah warisan budaya, khususnya pemanfaatan naskah kuno untuk pengayaan desain motif batik.</span></p>\r\n\r\n<p style=\"text-align:justify\"><span style=\"font-size:14px\"><strong>Invendor :</strong><br />\r\nPramono, S.S., M.Si., Ph.D.</span></p>\r\n\r\n<p style=\"text-align:justify\"><span style=\"font-size:14px\"><strong>Spesifikasi Produk :</strong><br />\r\nBerupa kain bermotif naskah kuno minangkabau</span></p>\r\n\r\n<p style=\"text-align:justify\"><span style=\"font-size:14px\">Hal Spesifik dan Keunggulan Inovasi :<br />\r\n1. Menghasilkan narasi esksotis terhadap ratusan desain motif batik Minangkabau berbasis naskah kuno.<br />\r\n2. Menghasilkan produk batik Minangkabau berbasis naskah kuno<br />\r\n3. Beberapa produksi dari iluminasi naskah kuno pernah ditampilkan di New York Fashion Week 2019.</span></p>\r\n\r\n<p style=\"text-align:justify\"><span style=\"font-size:14px\">Beberapa produksi dari iluminasi naskah kuno pernah ditampilkan di New York Fashion Week 2019.</span></p>', 0, 'polisator'),
(7, 1, 1, 'Cream Zinzana', '<p style=\"text-align:justify\"><span style=\"font-size:14px\"><strong>Deskripsi Produk :</strong><br />\r\nBatik naskah kuno merupakan pengembangan produk batik berbasis naskah kuno minangkabau dari berbagi daerah batik ini juga dapat menjadi sarana peningkatan keterampilan dalam pemanfaatan kahazanah warisan budaya, khususnya pemanfaatan naskah kuno untuk pengayaan desain motif batik.</span></p>\r\n\r\n<p style=\"text-align:justify\"><span style=\"font-size:14px\"><strong>Invendor :</strong><br />\r\nPramono, S.S., M.Si., Ph.D.</span></p>\r\n\r\n<p style=\"text-align:justify\"><span style=\"font-size:14px\"><strong>Spesifikasi Produk :</strong><br />\r\nBerupa kain bermotif naskah kuno minangkabau</span></p>\r\n\r\n<p style=\"text-align:justify\"><span style=\"font-size:14px\">Hal Spesifik dan Keunggulan Inovasi :<br />\r\n1. Menghasilkan narasi esksotis terhadap ratusan desain motif batik Minangkabau berbasis naskah kuno.<br />\r\n2. Menghasilkan produk batik Minangkabau berbasis naskah kuno<br />\r\n3. Beberapa produksi dari iluminasi naskah kuno pernah ditampilkan di New York Fashion Week 2019.</span></p>\r\n\r\n<p style=\"text-align:justify\"><span style=\"font-size:14px\">Beberapa produksi dari iluminasi naskah kuno pernah ditampilkan di New York Fashion Week 2019.</span></p>', 2, 'cream-zinzana'),
(8, 1, 7, 'Teh Gambir', '<p style=\"text-align:justify\"><span style=\"font-size:14px\"><strong>Deskripsi Produk :</strong><br />\r\nBatik naskah kuno merupakan pengembangan produk batik berbasis naskah kuno minangkabau dari berbagi daerah batik ini juga dapat menjadi sarana peningkatan keterampilan dalam pemanfaatan kahazanah warisan budaya, khususnya pemanfaatan naskah kuno untuk pengayaan desain motif batik.</span></p>\r\n\r\n<p style=\"text-align:justify\"><span style=\"font-size:14px\"><strong>Invendor :</strong><br />\r\nPramono, S.S., M.Si., Ph.D.</span></p>\r\n\r\n<p style=\"text-align:justify\"><span style=\"font-size:14px\"><strong>Spesifikasi Produk :</strong><br />\r\nBerupa kain bermotif naskah kuno minangkabau</span></p>\r\n\r\n<p style=\"text-align:justify\"><span style=\"font-size:14px\">Hal Spesifik dan Keunggulan Inovasi :<br />\r\n1. Menghasilkan narasi esksotis terhadap ratusan desain motif batik Minangkabau berbasis naskah kuno.<br />\r\n2. Menghasilkan produk batik Minangkabau berbasis naskah kuno<br />\r\n3. Beberapa produksi dari iluminasi naskah kuno pernah ditampilkan di New York Fashion Week 2019.</span></p>\r\n\r\n<p style=\"text-align:justify\"><span style=\"font-size:14px\">Beberapa produksi dari iluminasi naskah kuno pernah ditampilkan di New York Fashion Week 2019.</span></p>', 7, 'teh-gambir'),
(9, 1, 5, 'Alat Pres Daun Gambir', '<p style=\"text-align:justify\"><span style=\"font-size:14px\"><strong>Deskripsi Produk :</strong><br />\r\nBatik naskah kuno merupakan pengembangan produk batik berbasis naskah kuno minangkabau dari berbagi daerah batik ini juga dapat menjadi sarana peningkatan keterampilan dalam pemanfaatan kahazanah warisan budaya, khususnya pemanfaatan naskah kuno untuk pengayaan desain motif batik.</span></p>\r\n\r\n<p style=\"text-align:justify\"><span style=\"font-size:14px\"><strong>Invendor :</strong><br />\r\nPramono, S.S., M.Si., Ph.D.</span></p>\r\n\r\n<p style=\"text-align:justify\"><span style=\"font-size:14px\"><strong>Spesifikasi Produk :</strong><br />\r\nBerupa kain bermotif naskah kuno minangkabau</span></p>\r\n\r\n<p style=\"text-align:justify\"><span style=\"font-size:14px\">Hal Spesifik dan Keunggulan Inovasi :<br />\r\n1. Menghasilkan narasi esksotis terhadap ratusan desain motif batik Minangkabau berbasis naskah kuno.<br />\r\n2. Menghasilkan produk batik Minangkabau berbasis naskah kuno<br />\r\n3. Beberapa produksi dari iluminasi naskah kuno pernah ditampilkan di New York Fashion Week 2019.</span></p>\r\n\r\n<p style=\"text-align:justify\"><span style=\"font-size:14px\">Beberapa produksi dari iluminasi naskah kuno pernah ditampilkan di New York Fashion Week 2019.</span></p>', 2, 'alat-pres-daun-gambir');

-- --------------------------------------------------------

--
-- Struktur dari tabel `produk_images`
--

CREATE TABLE `produk_images` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `produk_id` int(11) NOT NULL,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `produk_images`
--

INSERT INTO `produk_images` (`id`, `produk_id`, `image`) VALUES
(6, 1, '1697129853.png'),
(7, 3, '1697550709.png'),
(8, 1, '1697130602.jpg'),
(9, 1, '1697284219.jpg'),
(10, 1, '1697420850.jpg'),
(11, 3, '1697550307.jpg'),
(12, 1, '1697552614.jpg'),
(13, 4, '1697620717.png'),
(14, 5, '1697621200.png'),
(15, 6, '1697621449.png'),
(16, 7, '1697621475.png'),
(17, 8, '1697621517.png'),
(18, 9, '1698467593.png');

-- --------------------------------------------------------

--
-- Struktur dari tabel `settings`
--

CREATE TABLE `settings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `alamat` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `maps` text COLLATE utf8mb4_unicode_ci,
  `phone` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `instagram` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `facebook` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `whatsapp` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `youtube` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `settings`
--

INSERT INTO `settings` (`id`, `alamat`, `maps`, `phone`, `email`, `instagram`, `facebook`, `whatsapp`, `youtube`) VALUES
(1, 'Limau Manis Kec. Pauh, Kota Padang, Sumatera Barat, 25163', 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d7978.615547850133!2d100.45451771385079!3d-0.9166073136285301!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2fd4b7969c6d51df%3A0xe826014ce459af90!2sAndalas%20University!5e0!3m2!1sen!2sid!4v1697014522681!5m2!1sen!2sid', '+62-8116686000', 'rektor@unand.ac.id', '@unandofficial', 'UniversitasAndalas', '+62-751-71181', 'UniversitasAndalas');

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'M. Suhairie', 'admin@gmail.com', '$2y$10$SITR6essEgjirPeTuFUmReadPpkIFANfgH8PywXmzPnidSSC/VLqm', NULL, NULL, '2023-10-13 00:23:32');

-- --------------------------------------------------------

--
-- Struktur dari tabel `visits`
--

CREATE TABLE `visits` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `view` bigint(20) NOT NULL DEFAULT '0',
  `tglview` date NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `visits`
--

INSERT INTO `visits` (`id`, `view`, `tglview`, `created_at`, `updated_at`) VALUES
(1, 7, '2023-10-23', '2023-10-22 22:48:29', '2023-10-23 01:07:02'),
(3, 2, '2023-10-24', '2023-10-24 01:17:40', '2023-10-24 03:01:18'),
(8, 68, '2023-10-25', '2023-10-25 07:43:04', '2023-10-25 03:09:14'),
(9, 30, '2023-09-06', '2023-10-25 19:16:18', '2023-10-25 19:54:29'),
(10, 1, '2023-10-26', '2023-10-25 19:57:33', '2023-10-25 19:57:33'),
(11, 2, '2023-10-27', '2023-10-26 20:35:56', '2023-10-27 01:25:08'),
(12, 8, '2023-10-28', '2023-10-27 21:29:33', '2023-10-27 21:40:50');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `abouts`
--
ALTER TABLE `abouts`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `banners`
--
ALTER TABLE `banners`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `beritas`
--
ALTER TABLE `beritas`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `clients`
--
ALTER TABLE `clients`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indeks untuk tabel `kategoris`
--
ALTER TABLE `kategoris`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `keahlians`
--
ALTER TABLE `keahlians`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `masa_depans`
--
ALTER TABLE `masa_depans`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `menus`
--
ALTER TABLE `menus`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `pages`
--
ALTER TABLE `pages`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `password_resets`
--
ALTER TABLE `password_resets`
  ADD KEY `password_resets_email_index` (`email`);

--
-- Indeks untuk tabel `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

--
-- Indeks untuk tabel `produks`
--
ALTER TABLE `produks`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `produk_images`
--
ALTER TABLE `produk_images`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- Indeks untuk tabel `visits`
--
ALTER TABLE `visits`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `abouts`
--
ALTER TABLE `abouts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `banners`
--
ALTER TABLE `banners`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `beritas`
--
ALTER TABLE `beritas`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT untuk tabel `clients`
--
ALTER TABLE `clients`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT untuk tabel `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `kategoris`
--
ALTER TABLE `kategoris`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT untuk tabel `keahlians`
--
ALTER TABLE `keahlians`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT untuk tabel `masa_depans`
--
ALTER TABLE `masa_depans`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT untuk tabel `menus`
--
ALTER TABLE `menus`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT untuk tabel `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT untuk tabel `pages`
--
ALTER TABLE `pages`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `produks`
--
ALTER TABLE `produks`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT untuk tabel `produk_images`
--
ALTER TABLE `produk_images`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT untuk tabel `settings`
--
ALTER TABLE `settings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `visits`
--
ALTER TABLE `visits`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
