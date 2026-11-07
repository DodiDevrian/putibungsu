-- phpMyAdmin SQL Dump
-- version 4.9.0.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 07 Nov 2026 pada 07.24
-- Versi server: 10.4.6-MariaDB
-- Versi PHP: 7.2.22

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_putibungsu`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `about_settings`
--

CREATE TABLE `about_settings` (
  `id` int(11) NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `p1` text DEFAULT NULL,
  `p2` text DEFAULT NULL,
  `vision` text DEFAULT NULL,
  `mission` text DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `phone` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `maps_url` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data untuk tabel `about_settings`
--

INSERT INTO `about_settings` (`id`, `title`, `p1`, `p2`, `vision`, `mission`, `address`, `phone`, `email`, `maps_url`, `image`, `updated_at`) VALUES
(8, 'Dedikasi Kesehatan Ibu & Anak Sejak Pertama Berdiri', 'RSIA PUTI BUNGSU merupakan rumah sakit khusus ibu dan anak yang berkomitmen memberikan pelayanan kesehatan berkualitas tinggi, mengedepankan keamanan pasien (patient safety), serta mengusung pendekatan hangat kekeluargaan.', 'Dengan dukungan tim dokter spesialis kebidanan (Sp.OG), dokter spesialis anak (Sp.A), dokter umum, bidan terampil, serta fasilitas ruang kebidanan modern, kami selalu siap mendampingi perjalanan tumbuh kembang sang buah hati sejak masa awal kehamilan.', 'MENJADI RUMAH SAKIT IBU DAN ANAK DENGAN PELAYANAN BERMUTU TINGGI DAN DIPERCAYA MASYARAKAT LAMPUNG TENGAH', 'MEMBERIKAN PELAYANAN KESEHATAN YANG DIDUKUNG\r\n1. TENAGA KERJA PROFESIONAL DAN BERKUALITAS TINGGI\r\n2. SARANA DAN PRASARANA YANG ANDAL\r\n3. DENGAN MUTU PELAYANAN PRIMA', 'Jl. S. Parman No.2, Bandar Jaya Timur Kec. Terbanggi Besar, Kabupaten Lampung Tengah, Lampung 34163', '(0751) 123456 / (0751) 654321', 'info@rsiaputibungsu.co.id', 'https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d7950.05144435054!2d105.21585473121523!3d-4.935345642848854!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e40a80097633e7f%3A0xe9937c907f113cdf!2sRSIA%20Puti%20Bungsu!5e0!3m2!1sid!2sid!4v1786076963076!5m2!1sid!2sid', 'assets/images/hero_mother_baby.png', '2026-08-18 03:35:20');

-- --------------------------------------------------------

--
-- Struktur dari tabel `admin_users`
--

CREATE TABLE `admin_users` (
  `id` int(11) NOT NULL,
  `username` varchar(60) NOT NULL,
  `password` varchar(255) NOT NULL,
  `full_name` varchar(120) NOT NULL,
  `email` varchar(120) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `admin_users`
--

INSERT INTO `admin_users` (`id`, `username`, `password`, `full_name`, `email`, `created_at`) VALUES
(1, 'admin', '$2y$10$4n9/Y7w94K.2zZc/d2gWj.R/m5b4yqXy42q2u5t3r.f6e7d8c9a0b', 'Administrator RSIA Puti Bungsu', 'admin@rsiaputibungsu.co.id', '2026-08-05 03:05:14');

-- --------------------------------------------------------

--
-- Struktur dari tabel `appointments`
--

CREATE TABLE `appointments` (
  `id` int(11) NOT NULL,
  `patient_name` varchar(150) NOT NULL,
  `doctor_service` varchar(150) NOT NULL,
  `appointment_date` date NOT NULL,
  `phone` varchar(30) NOT NULL,
  `status` enum('pending','confirmed','completed','cancelled') NOT NULL DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `appointments`
--

INSERT INTO `appointments` (`id`, `patient_name`, `doctor_service`, `appointment_date`, `phone`, `status`, `created_at`) VALUES
(1, 'Anita Wijaya', 'dr. Annisa Rahma, Sp.OG', '2026-08-10', '081234567890', 'confirmed', '2026-08-05 03:05:14'),
(2, 'Bambang Perkasa', 'dr. Budi Santoso, Sp.A', '2026-08-11', '081298765432', 'completed', '2026-08-05 03:05:14'),
(3, 'Ibu Siti Khodijah', 'Poli Kebidanan & Kandungan (Sp.OG)', '2026-11-09', '81298765432', 'pending', '2026-11-07 05:07:18'),
(4, 'Ibu Siti Khodijah', 'Poli Kebidanan & Kandungan (Sp.OG)', '2026-11-09', '81298765432', 'pending', '2026-11-07 05:07:38');

-- --------------------------------------------------------

--
-- Struktur dari tabel `articles`
--

CREATE TABLE `articles` (
  `id` bigint(20) NOT NULL,
  `category_id` bigint(20) DEFAULT NULL,
  `admin_id` bigint(20) DEFAULT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `excerpt` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `cover_image` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `cover_alt` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `content_markdown` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `author_name` varchar(150) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` enum('draft','published') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'draft',
  `published_at` datetime DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `articles`
--

INSERT INTO `articles` (`id`, `category_id`, `admin_id`, `title`, `slug`, `excerpt`, `cover_image`, `cover_alt`, `content_markdown`, `author_name`, `status`, `published_at`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 'Tips Menjaga Kesehatan Ibu Hamil di Trimester Pertama', 'tips-menjaga-kesehatan-ibu-hamil-di-trimester-pertama', 'Trimester pertama adalah masa krusial dalam pembentukan organ janin. Ketahui langkah tepat menjaga nutrisi dan mengatasi morning sickness.', 'assets/images/hero_mother_baby.png', 'Ibu hamil bahagia berkonsultasi kesehatan', '# Tips Menjaga Kesehatan Ibu Hamil di Trimester Pertama\n\nKehamilan merupakan anugerah yang membahagiakan sekaligus fase penting yang membutuhkan perhatian ekstra, terutama pada **trimester pertama** (usia kehamilan 1â€“13 minggu). Pada fase inilah pembentukan organ-organ vital janin seperti jantung, otak, dan sumsum tulang belakang berlangsung.\n\n---\n\n## 1. Penuhi Kebutuhan Nutrisi dan Asam Folat\n\nAsam folat sangat penting untuk mencegah risiko cacat tabung saraf (*neural tube defect*) pada janin. Disarankan mengonsumsi 400â€“600 mcg asam folat setiap hari.\n\n- **Sayuran hijau**: Bayam, brokoli, dan selada air.\n- **Kacang-kacangan & biji-bijian**: Kacang merah, edamame, almond.\n- **Buah segar**: Jeruk, alpukat, dan pisang.\n- **Suplemen kehamilan**: Konsultasikan dengan dokter spesialis obgyn untuk dosis yang tepat.\n\n---\n\n## 2. Mengatasi Mual dan Muntah (*Morning Sickness*)\n\nKeluhan mual dan muntah wajar dialami karena peningkatan hormon *human Chorionic Gonadotropin* (hCG). Berikut kiat meredakannya:\n\n1. Makan dengan porsi kecil namun sering (5â€“6 kali sehari).\n2. Hindari makanan yang terlalu berlemak, pedas, atau beraroma menyengat.\n3. Minum air jahe hangat atau teh chamomile untuk meredakan rasa mual di lambung.\n4. Jangan langsung bangkit terburu-buru dari tempat tidur saat bangun pagi.\n\n---\n\n## 3. Istirahat yang Cukup dan Batasi Stres\n\nKelelahan ekstrem sering melanda ibu di awal kehamilan akibat lonjakan hormon progesteron. Pastikan tidur malam 7â€“8 jam dan sempatkan tidur siang singkat jika memungkinkan.\n\n> **Pesan Dokter Obgyn:**\n> \"Pemeriksaan kehamilan pertama (*Ante Natal Care*) sebaiknya dilakukan segera setelah hasil tes kehamilan positif. Dokter akan memastikan kantung kehamilan berada di dalam rahim dan mendeteksi detak jantung janin sedini mungkin.\"\n\n---\n\n## Kapan Harus Segera ke Rumah Sakit?\n\nSegera hubungi IGD RSIA PUTI BUNGSU bila mengalami:\n- Perdarahan atau flek yang tidak kunjung berhenti.\n- Kram perut hebat di satu sisi.\n- Mual muntah berlebihan hingga tidak bisa minum sama sekali (*hiperemesis gravidarum*).\n- Demam tinggi di atas 38Â°C.', 'dr. Annisa Rahma, Sp.OG', 'published', '2026-11-02 05:28:47', '2026-11-07 11:28:47', '2026-11-07 11:28:47'),
(2, 1, 1, 'Pentingnya Pemeriksaan USG 4D untuk Memantau Tumbuh Kembang Janin', 'pentingnya-pemeriksaan-usg-4d-untuk-memantau-tumbuh-kembang-janin', 'Teknologi USG 4D menghadirkan visualisasi bergerak secara real-time. Membantu dokter mendeteksi kelainan anatomis sekaligus mempererat ikatan orang tua.', 'assets/images/service_usg4d.png', 'Pemeriksaan USG 4D di Poli Kebidanan', '# Pentingnya Pemeriksaan USG 4D untuk Memantau Tumbuh Kembang Janin\n\nSeiring kemajuan teknologi medis obstetri, pemeriksaan ultrasonografi kini tidak lagi terbatas pada gambar hitam putih 2D yang sulit dipahami orang awam. Di **RSIA PUTI BUNGSU**, fasilitas **USG 4D Real-Time HD Live** hadir memberikan gambaran visual bergerak yang sangat jernih dan mendetail.\n\n---\n\n## Apa Perbedaan USG 2D, 3D, dan 4D?\n\n| Jenis USG | Hasil Gambar | Dimensi Waktu | Manfaat Utama |\n|---|---|---|---|\n| **USG 2D** | Hitam Putih (Potongan Melintang) | Statis / 2D | Skrining dasar organ internal & usia kehamilan |\n| **USG 3D** | Foto berwarna realistis | Statis (Foto) | Melihat bentuk wajah, bibir, dan anggota tubuh |\n| **USG 4D** | Video bergerak warna tajam | Dinamis (Video Real-time) | Melihat mimik wajah, gerakan menguap, hisap jempol, serta aliran darah organ |\n\n---\n\n## Manfaat Medis USG 4D\n\nBukan sekadar untuk melihat kelucuan wajah janin, USG 4D memiliki peran diagnostik yang sangat signifikan:\n\n1. **Deteksi Kelainan Morfologi:** Mengidentifikasi kelainan struktural bibir sumbing (*cleft lip*), jumlah jari, serta bentuk tempurung kepala.\n2. **Evaluasi Jantung dan Sirkulasi Janin:** Dilengkapi teknologi fetal doppler untuk memantau ritme denyut jantung janin dan pasokan darah plasenta.\n3. **Pemeriksaan Cairan Ketuban:** Mengukur kecukupan air ketuban (*Amniotic Fluid Index*) demi keselamatan persalinan.\n4. **Membangun Bonding Emosional:** Momen mengharukan bagi calon ayah dan ibu saat pertama kali melihat senyuman atau kedipan mata sang buah hati.\n\n---\n\n## Kapan Waktu Terbaik Menjalani USG 4D?\n\nWaktu paling ideal untuk USG 4D adalah antara **usia kehamilan 26 hingga 32 minggu**. Pada periode ini:\n- Lemak bawah kulit janin sudah mulai terbentuk sehingga wajah tampak padat dan jelas.\n- Ruang gerak janin dan volume air ketuban masih mencukupi untuk transmisi gelombang suara yang optimal.\n\nJadwalkan pemeriksaan USG 4D Anda bersama dokter spesialis kebidanan dan kandungan RSIA Puti Bungsu sekarang juga!', 'dr. Clara Dewi, Sp.OG', 'published', '2026-11-04 05:28:47', '2026-11-07 11:28:47', '2026-11-07 11:28:47'),
(3, 5, 1, 'Manfaat Baby Spa & Hydrotherapy bagi Stimulasi Motorik Bayi', 'manfaat-baby-spa-dan-hydrotherapy-bagi-stimulasi-motorik-bayi', 'Aktivitas berenang di air hangat steril dan pijatan terapis bersertifikat membantu optimasi motorik kasar, melancarkan sirkulasi darah, dan memperbaiki pola tidur si kecil.', 'assets/images/service_babyspa.png', 'Bayi menikmati baby spa di kolam hangat steril', '# Manfaat Baby Spa & Hydrotherapy bagi Stimulasi Motorik Bayi\n\nBayi memiliki refleks alami untuk bergerak di dalam air, mengingat mereka telah terbiasa berada di dalam cairan ketuban selama 9 bulan dalam kandungan. Layanan **Baby Spa & Hydrotherapy** di RSIA PUTI BUNGSU dirancang secara profesional oleh bidan dan fisioterapis anak terlatih untuk merangsang pertumbuhan optimal si kecil.\n\n---\n\n## Rangkaian Sesi Baby Spa\n\nSesi baby spa di RSIA Puti Bungsu terdiri dari dua tahapan utama:\n\n### 1. Hydrotherapy (Berenang Air Hangat)\nBayi dipasangi pelampung leher (*neck ring*) khusus yang aman dan ergonomis, lalu berenang santai di kolam air hangat bersuhu 35â€“37Â°C. Air kolam menggunakan sistem filtrasi higienis tanpa kaporit atau bahan kimia keras.\n\n### 2. Baby Massage (Pijat Bayi Sensori)\nSetelah berenang selama 15â€“20 menit, bayi dihanduki dan diberikan pijatan lembut dari kepala hingga ujung kaki menggunakan minyak organik alami (*grape seed* / minyak zaitun murni).\n\n---\n\n## Manfaat Nyata bagi Perkembangan Anak\n\n- **Melatih Kekuatan Otot & Keseimbangan:** Resistensi air membantu melatih otot tungkai, lengan, dan leher secara alami tanpa risiko cedera sendi.\n- **Meningkatkan Kualitas Tidur:** Efek relaksasi dari hydrotherapy menurunkan kadar hormon kortisol (stres), sehingga bayi tidur lebih lelap dan jarang rewel di malam hari.\n- **Membantu Masalah Pencernaan:** Gerakan kaki saat berenang dan pijatan perut teknik *I Love You* (ILU) efektif membantu mengeluarkan gas dan meredakan kolik.\n- **Meningkatkan Nafsu Makan:** Aktivitas fisik yang menyenangkan meningkatkan metabolisme tubuh sehingga si kecil lebih bersemangat saat menyusu atau makan MPASI.\n\n---\n\n> **Catatan Dokter Spesialis Anak:**\n> Baby Spa aman dilakukan mulai bayi berusia **3 bulan** atau ketika berat badan minimal telah mencapai **5 kg** dan leher sudah mulai kuat menegakkan kepala.', 'dr. Budi Santoso, Sp.A', 'published', '2026-11-05 05:28:47', '2026-11-07 11:28:47', '2026-11-07 11:28:47'),
(4, 3, 1, 'Panduan Lengkap Imunisasi Dasar Anak Usia 0-12 Bulan', 'panduan-lengkap-imunisasi-dasar-anak-usia-0-12-bulan', 'Imunisasi adalah benteng pertahanan terbaik buah hati dari berbagai penyakit menular berbahaya. Simak jadwal imunisasi wajib IDAI terbaru.', 'assets/images/hero_mother_baby.png', 'Pemeriksaan dan imunisasi bayi di poliklinik anak', '# Panduan Lengkap Imunisasi Dasar Anak Usia 0-12 Bulan\n\nKesehatan buah hati adalah prioritas utama setiap orang tua. Salah satu wujud kasih sayang terbaik yang dapat diberikan adalah melengkapi **imunisasi dasar** tepat waktu sesuai anjuran Ikatan Dokter Anak Indonesia (IDAI) dan Kementerian Kesehatan RI.\n\n---\n\n## Mengapa Imunisasi Begitu Penting?\n\nVaksin bekerja dengan cara melatih sistem kekebalan tubuh bayi untuk mengenali dan melawan bakteri maupun virus penyebab penyakit mematikan, seperti hepatitis B, tuberkulosis, polio, difteri, pertusis, tetanus, dan campak.\n\n---\n\n## Jadwal Imunisasi Wajib Usia 0-12 Bulan\n\n1. **Usia 0 Bulan (Saat Lahir):**\n   - *Hepatitis B0* (diberikan kurang dari 24 jam setelah bayi lahir).\n   - *Polio 0* tetes.\n2. **Usia 1 Bulan:**\n   - *BCG* (pencegahan tuberkulosis/TBC).\n3. **Usia 2 Bulan:**\n   - *DPT-HepB-Hib 1* (Pentavalen 1).\n   - *Polio 1*.\n   - *PCV 1* (Pneumokokus) & *Rotavirus 1*.\n4. **Usia 3 Bulan:**\n   - *DPT-HepB-Hib 2*.\n   - *Polio 2*.\n   - *Rotavirus 2*.\n5. **Usia 4 Bulan:**\n   - *DPT-HepB-Hib 3*.\n   - *Polio 3* & *IPV* (Polio suntik).\n   - *PCV 2*.\n6. **Usia 9 Bulan:**\n   - *Campak-Rubella (MR 1)*.\n7. **Usia 12 Bulan:**\n   - *PCV 3* (Booster) & *Varisela / Hepatitis A*.\n\n---\n\n## Tips Mempersiapkan Bayi Sebelum dan Sesudah Imunisasi\n\n- Pastikan si kecil dalam kondisi fit dan tidak sedang demam tinggi.\n- Susui bayi sebelum penyuntikan agar merasa lebih tenang dan nyaman.\n- Jika timbul reaksi demam ringan pasca imunisasi, berikan ASI sesering mungkin dan kompres hangat pada area bekas suntikan. Bila perlu, berikan obat penurun panas sesuai resep dokter.\n\nPoliklinik Anak RSIA PUTI BUNGSU menyediakan vaksinasi lengkap dengan rantai dingin (*cold chain*) berstandar internasional demi menjamin efektivitas vaksin.', 'dr. Dian Pratama, Sp.A', 'published', '2026-11-06 05:28:47', '2026-11-07 11:28:47', '2026-11-07 11:28:47'),
(5, 4, 1, 'Mengenal Metode Persalinan ERACS: Pulih Lebih Cepat dan Minim Nyeri', 'mengenal-metode-persalinan-eracs-pulih-lebih-cepat-dan-minim-nyeri', 'Metode persalinan Enhanced Recovery After Cesarean Surgery (ERACS) memungkinkan ibu sudah bisa duduk dan berjalan hanya beberapa jam setelah operasi caesar.', 'assets/images/room_vip.png', 'Ruang persalinan dan perawatan modern RSIA Puti Bungsu', '# Mengenal Metode Persalinan ERACS: Pulih Lebih Cepat dan Minim Nyeri\n\nOperasi caesar tradisional sering kali membuat calon ibu cemas akan rasa nyeri pascaoperasi dan waktu pemulihan yang lama. Kini, **RSIA PUTI BUNGSU** telah menerapkan protokol **ERACS (*Enhanced Recovery After Cesarean Surgery*)**, inovasi medis yang dirancang agar ibu dapat pulih dan beraktivitas normal jauh lebih cepat.\n\n---\n\n## Apa Itu Metode ERACS?\n\nERACS adalah protokol bedah modern terintegrasi antara dokter spesialis kebidanan (Sp.OG), dokter spesialis anestesi (Sp.An), dokter spesialis anak (Sp.A), serta tim perawat ruang operasi.\n\n### Keunggulan Utama Metode ERACS:\n\n- **Puasa Lebih Singkat:** Ibu tidak perlu puasa panjang berjam-jam. Hingga 2 jam sebelum tindakan, ibu masih diperbolehkan meminum cairan berkarbohidrat khusus.\n- **Anestesi Menggunakan Jarum Super Halus:** Mengurangi risiko sakit kepala pascaanestesi dan meminimalkan trauma jaringan saraf punggung.\n- **Kombinasi Manajemen Nyeri Multimodal:** Penggunaan obat antinyeri non-opioid berefisiensi tinggi membuat rasa sakit pascaoperasi berkurang drastis tanpa efek pusing atau mual hebat.\n- **Mobilisasi Cepat (Early Mobilization):** Hanya dalam 2 jam pascaoperasi, ibu sudah dapat belajar duduk. Dalam 4â€“6 jam, kateter urin dapat dilepas dan ibu sudah dapat berdiri serta berjalan perlahan ke kamar mandi.\n\n---\n\n## Mengapa Pemulihan Cepat Sangat Penting bagi Ibu?\n\nKecepatan pemulihan bukan sekadar soal kenyamanan fisik, tetapi juga mempercepat momen **Inisiasi Menyusu Dini (IMD)** dan ikatan batin dengan bayi baru lahir. Ibu dapat langsung menggendong dan menyusui si kecil tanpa terhalang rasa nyeri yang melumpuhkan.\n\n---\n\nKonsultasikan rencana persalinan Anda dengan tim dokter obgyn RSIA PUTI BUNGSU untuk mengetahui apakah kondisi kehamilan Anda memenuhi syarat untuk metode ERACS.', 'Tim Medis RSIA Puti Bungsu', 'published', '2026-11-07 05:28:47', '2026-11-07 11:28:47', '2026-11-07 11:28:47');

-- --------------------------------------------------------

--
-- Struktur dari tabel `article_categories`
--

CREATE TABLE `article_categories` (
  `id` bigint(20) NOT NULL,
  `name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `article_categories`
--

INSERT INTO `article_categories` (`id`, `name`, `slug`, `description`, `created_at`, `updated_at`) VALUES
(1, 'Kehamilan', 'kehamilan', 'Artikel seputar edukasi, nutrisi, dan tips menjaga kehamilan sehat.', '2026-11-07 11:28:02', '2026-11-07 11:28:02'),
(2, 'Kesehatan Ibu', 'kesehatan-ibu', 'Informasi kesehatan wanita, pascamelahirkan, dan kebugaran ibu.', '2026-11-07 11:28:02', '2026-11-07 11:28:02'),
(3, 'Kesehatan Bayi dan Anak', 'kesehatan-bayi-dan-anak', 'Panduan tumbuh kembang si kecil, jadwal imunisasi, dan nutrisi anak.', '2026-11-07 11:28:02', '2026-11-07 11:28:02'),
(4, 'Persalinan', 'persalinan', 'Persiapan melahirkan, metode persalinan modern, dan kenyamanan ibu.', '2026-11-07 11:28:02', '2026-11-07 11:28:02'),
(5, 'Parenting', 'parenting', 'Tips pengasuhan anak, stimulasi sensorik-motorik, dan ikatan keluarga.', '2026-11-07 11:28:02', '2026-11-07 11:28:02'),
(6, 'Informasi Rumah Sakit', 'informasi-rumah-sakit', 'Berita resmi, fasilitas terbaru, dan alur layanan RSIA Puti Bungsu.', '2026-11-07 11:28:02', '2026-11-07 11:28:02'),
(7, 'Kegiatan Rumah Sakit', 'kegiatan-rumah-sakit', 'Dokumentasi seminar, bakti sosial, dan kelas edukasi kesehatan.', '2026-11-07 11:28:02', '2026-11-07 11:28:02');

-- --------------------------------------------------------

--
-- Struktur dari tabel `doctors`
--

CREATE TABLE `doctors` (
  `id` int(11) NOT NULL,
  `name` varchar(120) NOT NULL,
  `specialty` varchar(150) NOT NULL,
  `category` enum('sp-og','sp-a') NOT NULL DEFAULT 'sp-og',
  `photo` varchar(255) NOT NULL DEFAULT 'assets/images/doctor_annisa.png',
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `doctors`
--

INSERT INTO `doctors` (`id`, `name`, `specialty`, `category`, `photo`, `status`, `created_at`) VALUES
(1, 'dr. Annisa Rahma, Sp.OG', 'Spesialis Kebidanan & Kandungan', 'sp-og', 'assets/images/doctor_annisa.png', 'active', '2026-08-05 03:05:14'),
(2, 'dr. Budi Santoso, Sp.A', 'Spesialis Anak & Tumbuh Kembang', 'sp-a', 'assets/images/doctor_budi.png', 'active', '2026-08-05 03:05:14'),
(3, 'dr. Clara Dewi, Sp.OG', 'Spesialis Obstetri & Ginekologi', 'sp-og', 'assets/images/doctor_annisa.png', 'active', '2026-08-05 03:05:14'),
(4, 'dr. Dian Pratama, Sp.A', 'Spesialis Kesehatan Anak', 'sp-a', 'assets/images/doctor_budi.png', 'active', '2026-08-05 03:05:14');

-- --------------------------------------------------------

--
-- Struktur dari tabel `doctor_categories`
--

CREATE TABLE `doctor_categories` (
  `id` int(11) NOT NULL,
  `slug` varchar(100) NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data untuk tabel `doctor_categories`
--

INSERT INTO `doctor_categories` (`id`, `slug`, `name`, `description`, `created_at`) VALUES
(1, 'sp-og', 'Spesialis Kebidanan & Kandungan (Sp.OG)', 'Pemeriksaan kehamilan, persalinan, dan organ reproduksi wanita.', '2026-08-07 04:40:32'),
(2, 'sp-a', 'Spesialis Anak (Sp.A)', 'Pelayanan kesehatan bayi, anak, imunisasi, dan tumbuh kembang.', '2026-08-07 04:40:32');

-- --------------------------------------------------------

--
-- Struktur dari tabel `doctor_schedules`
--

CREATE TABLE `doctor_schedules` (
  `id` int(11) NOT NULL,
  `doctor_id` int(11) NOT NULL,
  `days` varchar(100) NOT NULL,
  `time_slot` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `doctor_schedules`
--

INSERT INTO `doctor_schedules` (`id`, `doctor_id`, `days`, `time_slot`) VALUES
(1, 1, 'Senin - Rabu', '08.00 - 12.00 WIB'),
(2, 1, 'Kamis - Sabtu', '13.00 - 17.00 WIB'),
(3, 2, 'Senin - Jumat', '09.00 - 13.00 WIB'),
(4, 2, 'Sabtu', '08.00 - 12.00 WIB'),
(5, 3, 'Selasa & Kamis', '14.00 - 18.00 WIB'),
(6, 3, 'Sabtu', '09.00 - 13.00 WIB'),
(7, 4, 'Senin & Rabu', '13.00 - 17.00 WIB'),
(8, 4, 'Jumat', '08.00 - 12.00 WIB');

-- --------------------------------------------------------

--
-- Struktur dari tabel `facilities`
--

CREATE TABLE `facilities` (
  `id` int(11) NOT NULL,
  `title` varchar(150) NOT NULL,
  `tag` varchar(100) NOT NULL,
  `category` enum('unggulan','rawat-jalan','rawat-inap','24jam') NOT NULL DEFAULT 'unggulan',
  `description` text NOT NULL,
  `photo` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `facilities`
--

INSERT INTO `facilities` (`id`, `title`, `tag`, `category`, `description`, `photo`, `created_at`) VALUES
(1, 'USG 4D Real-Time', 'Teknologi HD', 'unggulan', 'Pemeriksaan ultrasonografi 4D berteknologi tinggi untuk melihat ekspresi wajah dan gerakan janin secara nyata dan jernih.', 'assets/images/service_usg4d.png', '2026-08-05 03:05:14'),
(2, 'Baby Spa & Hydrotherapy', 'Relaksasi Bayi', 'unggulan', 'Perawatan berenang bayi dalam air hangat steril dan pijat bayi profesional untuk merangsang motorik dan membuat tidur nyenyak.', 'assets/images/service_babyspa.png', '2026-08-05 03:05:14'),
(3, 'Prenatal Yoga & Senam Hamil', 'Wellness Ibu', 'unggulan', 'Olahraga prenatal terbimbing untuk mempersiapkan panggul, pernapasan, dan mental menuju persalinan lancar.', 'assets/images/service_prenatal_yoga.png', '2026-08-05 03:05:14'),
(4, 'Kamar VIP Puti Bungsu', 'VIP Room', 'rawat-inap', 'Ruang perawatan privat dan tenang dengan fasilitas bed elektrik, sofa bed, AC, Smart TV 43 Inch & WiFi kencang.', 'assets/images/room_vip.png', '2026-08-05 03:05:14'),
(5, 'VVIP President Suite', 'VVIP Suite', 'rawat-inap', 'Fasilitas terbaik dengan ruang tamu terpisah, kulkas 2 pintu, microwave, dan layanan bidan standby 24 jam.', 'assets/images/room_vip.png', '2026-08-05 03:05:14'),
(6, 'Kamar Kelas 1 Standard', 'Kelas 1', 'rawat-inap', 'Ruangan berkapasitas 2 bed dengan sekat privasi kain gorden higienis, AC, dan kamar mandi dalam.', 'assets/images/room_vip.png', '2026-08-05 03:05:14');

-- --------------------------------------------------------

--
-- Struktur dari tabel `gallery`
--

CREATE TABLE `gallery` (
  `id` int(11) NOT NULL,
  `title` varchar(150) NOT NULL,
  `category` enum('senam','spa','seminar') NOT NULL DEFAULT 'seminar',
  `photo` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `gallery`
--

INSERT INTO `gallery` (`id`, `title`, `category`, `photo`, `created_at`) VALUES
(1, 'Kelas Prenatal Yoga Mingguan', 'senam', 'assets/images/service_prenatal_yoga.png', '2026-08-05 03:05:14'),
(2, 'Pijat & Berenang Bayi Hydrotherapy', 'spa', 'assets/images/service_babyspa.png', '2026-08-05 03:05:14'),
(3, 'Seminar Edukasi ASI Eksklusif & MPASI', 'seminar', 'assets/images/hero_mother_baby.png', '2026-08-05 03:05:14'),
(4, 'Workshop Skrining Obgyn 4D', 'seminar', 'assets/images/service_usg4d.png', '2026-08-05 03:05:14'),
(5, 'Relaksasi & Teknik Olah Napas Persalinan', 'senam', 'assets/images/service_prenatal_yoga.png', '2026-08-05 03:05:14'),
(6, 'Stimulasi Tumbuh Kembang Bayi', 'spa', 'assets/images/service_babyspa.png', '2026-08-05 03:05:14');

-- --------------------------------------------------------

--
-- Struktur dari tabel `testimonials`
--

CREATE TABLE `testimonials` (
  `id` int(11) NOT NULL,
  `name` varchar(120) NOT NULL,
  `role` varchar(120) NOT NULL,
  `rating` int(11) NOT NULL DEFAULT 5,
  `testimonial` text NOT NULL,
  `avatar` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `testimonials`
--

INSERT INTO `testimonials` (`id`, `name`, `role`, `rating`, `testimonial`, `avatar`, `created_at`) VALUES
(1, 'Ibu Rahmawati', 'Pasien Persalinan VIP', 5, 'Pelayanan melahirkan di RSIA Puti Bungsu sangat ramah. Dokter obgyn dan bidan mendampingi dengan sabar dari awal hingga persalinan.', 'assets/images/doctor_annisa.png', '2026-08-05 03:05:14'),
(2, 'Fitri & Hendra', 'Pasien USG 4D', 5, 'Pemeriksaan USG 4D sangat memuaskan, dokternya sangat komunikatif dan penjelasannya detail sekali.', 'assets/images/doctor_annisa.png', '2026-08-05 03:05:14'),
(3, 'Rian Kurnia', 'Orang Tua Pasien Poli Anak', 5, 'Layanan IGD 24 jam responsif cepat saat anak demam tinggi di tengah malam. Sangat tenang berobat di sini.', 'assets/images/doctor_budi.png', '2026-08-05 03:05:14');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `about_settings`
--
ALTER TABLE `about_settings`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `admin_users`
--
ALTER TABLE `admin_users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indeks untuk tabel `appointments`
--
ALTER TABLE `appointments`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `articles`
--
ALTER TABLE `articles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug_unique` (`slug`),
  ADD KEY `idx_status` (`status`),
  ADD KEY `idx_published_at` (`published_at`),
  ADD KEY `idx_category_id` (`category_id`);

--
-- Indeks untuk tabel `article_categories`
--
ALTER TABLE `article_categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug_unique` (`slug`);

--
-- Indeks untuk tabel `doctors`
--
ALTER TABLE `doctors`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `doctor_categories`
--
ALTER TABLE `doctor_categories`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `doctor_schedules`
--
ALTER TABLE `doctor_schedules`
  ADD PRIMARY KEY (`id`),
  ADD KEY `doctor_id` (`doctor_id`);

--
-- Indeks untuk tabel `facilities`
--
ALTER TABLE `facilities`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `gallery`
--
ALTER TABLE `gallery`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `testimonials`
--
ALTER TABLE `testimonials`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `about_settings`
--
ALTER TABLE `about_settings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT untuk tabel `admin_users`
--
ALTER TABLE `admin_users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `appointments`
--
ALTER TABLE `appointments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT untuk tabel `articles`
--
ALTER TABLE `articles`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT untuk tabel `article_categories`
--
ALTER TABLE `article_categories`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT untuk tabel `doctors`
--
ALTER TABLE `doctors`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT untuk tabel `doctor_categories`
--
ALTER TABLE `doctor_categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `doctor_schedules`
--
ALTER TABLE `doctor_schedules`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT untuk tabel `facilities`
--
ALTER TABLE `facilities`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT untuk tabel `gallery`
--
ALTER TABLE `gallery`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT untuk tabel `testimonials`
--
ALTER TABLE `testimonials`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `articles`
--
ALTER TABLE `articles`
  ADD CONSTRAINT `fk_articles_category` FOREIGN KEY (`category_id`) REFERENCES `article_categories` (`id`) ON DELETE SET NULL;

--
-- Ketidakleluasaan untuk tabel `doctor_schedules`
--
ALTER TABLE `doctor_schedules`
  ADD CONSTRAINT `doctor_schedules_ibfk_1` FOREIGN KEY (`doctor_id`) REFERENCES `doctors` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
