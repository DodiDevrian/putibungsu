# RSIA PUTI BUNGSU - Official Web Profile & CMS

Website profil resmi dan Content Management System (CMS) untuk **Rumah Sakit Ibu dan Anak (RSIA) PUTI BUNGSU**, Bandar Jaya, Lampung Tengah. Dirancang menggunakan arsitektur MVC berbasis **CodeIgniter 3**, **Bootstrap 5**, **MySQL/MariaDB**, serta modul edukasi kesehatan berbasis **Markdown + WYSIWYG Editor**.

---

## 🌟 Fitur Utama

### 1. Website Publik (Landing Page)
- **Hero & Profil:** Profil rumah sakit, visi, misi, nilai perusahaan, dan call-to-action (CTA) darurat 24 jam.
- **Fasilitas & Pelayanan:** Penjelasan komprehensif layanan unggulan (USG 4D Real-Time, Baby Spa, Senam Hamil/Prenatal Yoga), rawat jalan, rawat inap VIP, dan IGD 24/7.
- **Jadwal Dokter Spesialis:** Filter interaktif jadwal dokter spesialis kandungan (Sp.OG), spesialis anak (Sp.A), dan dokter umum.
- **Alur Pendaftaran Pasien:** Panduan visual step-by-step alur pasien BPJS dan Pasien Umum.
- **Pendaftaran Online & Janji Temu Pasien:** Modal formulir registrasi online (`#modalRegistration`) yang otomatis tersimpan ke database dan mengarahkan konfirmasi ke WhatsApp Customer Care resmi RSIA Puti Bungsu.
- **Dokumentasi & Galeri:** Foto kegiatan medis, bakti sosial, dan fasilitas terkini dengan fitur filter kategori.
- **Testimoni Pasien:** Ulasan pengalaman pasien bersalin dan rawat inap.
- **Modul Artikel & Edukasi Kesehatan:**
  - Kategori artikel (Kehamilan, Ibu, Bayi & Anak, Persalinan, Parenting).
  - Penyimpanan konten dalam format **Markdown**.
  - Estimasi waktu baca (*Reading time*), tombol bagikan media sosial (*WhatsApp, Facebook, Twitter, Salin Tautan*), disclaimer medis, dan artikel terkait (*related articles*).
- **SEO & Sitemaps:** Meta tag Open Graph dinamis, robots.txt, dan XML sitemap otomatis (`/sitemap.xml`).

### 2. Admin Content Management System (CMS)
- **Dashboard Ikhtisar:** Desain modern dengan live digital clock WIB, status keamanan authorized admin, counter metrik cepat (Dokter Aktif, Artikel Terbit, IGD Siaga), dan daftar artikel terbaru.
- **Manajemen Dokter & Jadwal:** CRUD data dokter, kategori spesialisasi, dan slot hari/jam praktik.
- **Manajemen Fasilitas & Layanan:** Pengelolaan daftar fasilitas medis dan fasilitas umum rumah sakit.
- **Manajemen Dokumentasi & Galeri:** Unggah dan kelola foto kegiatan/fasilitas.
- **Manajemen Testimoni Pasien:** Kurasi testimoni pasien yang tampil di halaman depan.
- **Manajemen Publikasi Artikel:**
  - Rich Text Editor visual (WYSIWYG TinyMCE) dengan konversi dua arah otomatis ke format Markdown murni (*TurndownService*).
  - Unggah gambar sampul (*Cover Image*) dan unggah gambar langsung di dalam konten editor.
  - Kelola kategori artikel dan status publikasi (*Draft* / *Published*).
  - Preview artikel sebelum diterbitkan.
- **Manajemen Pendaftaran Online:** Pantau reservasi antrean pasien, ubah status (*Pending, Confirmed, Completed, Cancelled*), dan tombol langsung hubungi pasien via WhatsApp.
- **Pengaturan Profil Rumah Sakit:** Ubah kontak, alamat, nomor telepon darurat, dan deskripsi "Tentang Kami".

---

## 🛠️ Tech Stack

- **Backend:** PHP 7.4 / 8.0 / 8.1 / 8.2 (CodeIgniter 3 Custom Lightweight MVC)
- **Database:** MySQL 5.7+ / MariaDB 10.4+
- **Frontend:** HTML5, CSS3, JavaScript (ES6+), Bootstrap 5.3.2, Bootstrap Icons 1.11.1, Swiper.js 10
- **Editor Artikel:** TinyMCE 6 + Turndown.js (Markdown Engine)
- **Containerization:** Docker & Docker Compose

---

## 🚀 Panduan Menjalankan Proyek

### Opsi 1: Menjalankan dengan XAMPP (Localhost)
1. Salin atau clone repository ini ke folder `htdocs` XAMPP Anda:
   ```bash
   cd e:/xampp/htdocs/
   git clone https://github.com/RSIAPutiBungsu0/putibungsu.git
   ```
2. Pastikan Apache dan MySQL di XAMPP Control Panel sudah aktif.
3. Buat database baru bernama `db_putibungsu` di phpMyAdmin (`http://localhost/phpmyadmin`).
4. Impor file database [`db_putibungsu.sql`](db_putibungsu.sql) ke dalam database `db_putibungsu`.
5. Buka browser dan akses:
   - **Website Publik:** `http://localhost/putibungsu/`
   - **Admin CMS:** `http://localhost/putibungsu/admin`

---

### Opsi 2: Menjalankan dengan Docker & Docker Compose
Proyek ini telah dilengkapi dengan kontainerisasi siap pakai:
```bash
# 1. Jalankan seluruh container (Aplikasi + MariaDB + phpMyAdmin)
docker compose up -d --build

# 2. Cek status container
docker compose ps
```
Setelah berjalan:
- **Website Publik:** `http://localhost:8080/`
- **Admin CMS:** `http://localhost:8080/admin`
- **phpMyAdmin:** `http://localhost:8081/` (User: `puti_user`, Password: `puti_secret123`)

*Catatan: File `db_putibungsu.sql` akan otomatis diimpor ke kontainer database MariaDB saat pertama kali dijalankan.*

---

## 🔐 Kredensial Default Admin CMS

| Keterangan | Nilai |
| :--- | :--- |
| **URL Login** | `/admin` atau `/admin/login` |
| **Username** | `admin` |
| **Password** | `admin123` (atau `password123`) |

---

## 📁 Struktur Direktori

```text
putibungsu/
├── application/
│   ├── config/              # Konfigurasi autoload, database, routes, config
│   ├── controllers/         # Controller Publik (Home, Fasilitas, Artikel, dll.) & Admin
│   ├── helpers/             # Helper markdown, security, URL, file
│   ├── models/              # Model database (Article, Doctor, Appointment, Facility, dll.)
│   └── views/               # Template view publik & panel admin
├── assets/
│   ├── css/                 # Design system & CSS RSIA Puti Bungsu
│   ├── images/              # Gambar dokter, layanan, fasilitas, & uploads
│   ├── js/                  # JavaScript interaktif (Swiper, live clock, validasi)
│   └── logo/                # Logo resmi dan favicon rumah sakit
├── db_putibungsu.sql        # Database schema & seed data lengkap
├── Dockerfile               # Konfigurasi Docker PHP 8.1 Apache
├── docker-compose.yml       # Konfigurasi multi-container stack
├── prd.md                   # Dokumen Product Requirements Document (PRD)
├── robots.txt               # Aturan robot perayap mesin pencari
├── sitemap.xml              # Sitemap mesin pencari (Google, Bing)
└── index.php                # Front controller CodeIgniter 3
```

---

## 📄 Lisensi
Hak Cipta &copy; 2026 RSIA PUTI BUNGSU. Seluruh hak cipta dilindungi undang-undang.

