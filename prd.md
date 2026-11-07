# Product Requirements Document (PRD)
# Landing Page Website Rumah Sakit Ibu dan Anak (RSIA) PUTI BUNGSU

**Versi:** 1.1  
**Tanggal:** 03 Agustus 2026  
**Status:** Draft  
**Project Owner:** RSIA PUTI BUNGSU

---

# 1. Latar Belakang

Rumah Sakit Ibu dan Anak (RSIA) PUTI BUNGSU membutuhkan sebuah website landing page yang berfungsi sebagai media informasi resmi bagi masyarakat. Website ini bertujuan memberikan informasi mengenai layanan rumah sakit, jadwal dokter, fasilitas, alur pendaftaran pasien, dokumentasi kegiatan, serta profil rumah sakit dengan tampilan modern, profesional, dan ramah keluarga.

Website ini bukan merupakan sistem informasi rumah sakit (SIMRS), melainkan website company profile yang berfokus pada penyampaian informasi kepada calon pasien.

---

# 2. Tujuan

## Tujuan Bisnis

- Meningkatkan kepercayaan masyarakat terhadap RSIA PUTI BUNGSU.
- Menjadi media informasi resmi rumah sakit.
- Mempermudah masyarakat memperoleh informasi layanan.
- Meningkatkan jumlah pasien melalui promosi layanan unggulan.

## Tujuan Pengguna

Pengunjung website dapat:

- Mengenal RSIA PUTI BUNGSU.
- Melihat jadwal praktik dokter.
- Mengetahui layanan dan fasilitas rumah sakit.
- Memahami alur pendaftaran pasien.
- Melihat dokumentasi kegiatan rumah sakit.
- Menghubungi rumah sakit dengan mudah.

---

# 3. Target Pengguna

## Target Utama

- Ibu hamil
- Calon ibu
- Orang tua dengan bayi
- Keluarga pasien
- Masyarakat umum

## Target Sekunder

- Bidan
- Dokter
- Instansi kesehatan
- Mitra rumah sakit

---

# 4. Scope Project

Website Landing Page Responsive terdiri dari:

- Beranda
- Fasilitas & Pelayanan
- Alur Pendaftaran Pasien
- Dokumentasi Kegiatan
- Tentang Kami

Website harus dapat diakses melalui:

- Desktop
- Tablet
- Mobile

---

# 5. Struktur Navigasi

```
Navbar
│
├── Beranda
├── Fasilitas & Pelayanan
│   ├── Layanan Unggulan
│   ├── Rawat Jalan
│   ├── Rawat Inap
│   └── Layanan 24 Jam
├── Alur Pendaftaran Pasien
├── Dokumentasi Kegiatan
├── Artikel
└── Tentang Kami
```

Navbar bersifat **Sticky** ketika halaman di-scroll.

---

# 6. Sitemap

```
Home
│
├── Hero Section
├── Jadwal Praktik Dokter
├── Layanan Unggulan
└── Testimoni

Fasilitas & Pelayanan
│
├── Layanan Unggulan
│   ├── USG 4D
│   ├── Baby Spa
│   └── Prenatal Yoga
│
├── Rawat Jalan
├── Rawat Inap
└── Layanan 24 Jam

Alur Pendaftaran

Dokumentasi

Tentang Kami
```

---

# 7. Functional Requirements

## 7.1 Navbar

### Fitur

- Logo RSIA PUTI BUNGSU
- Sticky Navigation
- Responsive Menu
- Dropdown pada menu Fasilitas & Pelayanan
- Tombol CTA "Hubungi Kami"

### Menu

- Beranda
- Fasilitas & Pelayanan
- Alur Pendaftaran Pasien
- Dokumentasi Kegiatan
- Artikel
- Tentang Kami

---

## 7.2 Hero Section

### Tujuan

Menampilkan identitas utama rumah sakit.

### Komponen

- Headline utama
- Subheadline
- Tombol Daftar Sekarang
- Tombol Hubungi Kami
- Hero Image (ibu dan bayi)
- Background lembut

### Contoh Headline

> Pelayanan Terbaik untuk Ibu dan Buah Hati Anda

### CTA

- Hubungi Kami
- Lihat Layanan

---

## 7.3 Jadwal Praktik Dokter

### Menampilkan

- Nama Dokter
- Spesialis
- Hari Praktik
- Jam Praktik
- Foto Dokter

### Layout

Card Grid

Contoh

```
Dr. A
Sp.OG

Senin
08.00-12.00

Selasa
13.00-17.00
```

---

## 7.4 Layanan Unggulan

Menampilkan tiga layanan utama.

### USG 4D

Deskripsi singkat.

### Baby Spa

Deskripsi singkat.

### Prenatal Yoga

Deskripsi singkat.

Layout berupa card.

---

## 7.5 Testimoni

Menampilkan testimonial pasien.

Isi:

- Foto
- Nama
- Rating
- Testimoni

Layout Carousel.

---

# 8. Halaman Fasilitas & Pelayanan

Dropdown terdiri dari:

## 8.1 Layanan Unggulan

Menampilkan:

- USG 4D
- Baby Spa
- Prenatal Yoga

Setiap layanan memiliki:

- Foto
- Judul
- Deskripsi
- Tombol Hubungi Kami

---

## 8.2 Rawat Jalan

Menampilkan informasi:

- Poli Kandungan
- Poli Anak
- Poli Umum
- Jadwal Pelayanan

---

## 8.3 Rawat Inap

Informasi:

- Kelas Kamar
- Fasilitas
- Foto Ruangan

---

## 8.4 Layanan 24 Jam

Menampilkan:

- IGD
- Ambulance
- Persalinan
- Apotek

---

# 9. Halaman Alur Pendaftaran Pasien

Menampilkan alur pendaftaran pasien dalam bentuk langkah-langkah.

Contoh:

```
Datang ke Rumah Sakit

↓

Pendaftaran

↓

Verifikasi Data

↓

Pemeriksaan Dokter

↓

Pembayaran

↓

Pengambilan Obat
```

Setiap langkah memiliki icon.

---

# 10. Halaman Dokumentasi Kegiatan

Menampilkan galeri kegiatan rumah sakit.

Jenis kegiatan:

- Seminar
- Senam Hamil
- Baby Spa
- Penyuluhan
- Hari Besar Nasional
- Bakti Sosial

Layout Masonry/Grid.

---

# 11. Halaman Tentang Kami

Berisi:

## Profil Rumah Sakit

- Sejarah
- Visi
- Misi

## Nilai Perusahaan

- Profesional
- Ramah
- Cepat
- Aman

## Informasi Kontak

- Alamat
- Nomor Telepon
- Email
- Jam Operasional

## Maps

Google Maps Embed.

---

# 12. Footer

Berisi:

- Logo
- Tentang Singkat
- Menu Cepat
- Kontak
- Sosial Media
- Copyright

---

# 13. Non Functional Requirements

## Performance

- Load < 3 detik
- Optimasi gambar
- Lazy Loading
- Responsive Image

---

## Responsive

Minimal mendukung:

- Mobile
- Tablet
- Desktop

---

## Browser Support

- Chrome
- Edge
- Firefox
- Safari

---

## SEO

- Meta Title
- Meta Description
- Open Graph
- Sitemap XML
- Robots.txt
- Semantic HTML

---

## Accessibility

- Alt Image
- Keyboard Navigation
- Contrast WCAG AA
- ARIA Label

---

# 14. UI/UX Requirements

## Style

- Modern
- Clean
- Elegant
- Soft
- Family Friendly

---

## Border Radius

12px–20px

---

## Shadow

Soft Shadow

---

## Icon

Outline Style

---

## Animation

- Fade In
- Hover Effect
- Smooth Scroll
- Card Hover

---

# 15. Color Palette

## Primary Colors

| Nama | Hex | Penggunaan |
|------|------|------------|
| Primary | `#5F3B77` | Navbar, tombol utama |
| Primary Dark | `#391E49` | Header, Footer |
| Primary Light | `#8C6D9C` | Highlight |
| Accent | `#C9AFD3` | Secondary Button |
| Soft Background | `#F4E1F4` | Hero Section |

---

## Neutral Colors

| Nama | Hex |
|------|------|
| Background | `#FAFAFC` |
| Surface | `#FFFFFF` |
| Border | `#E8E6ED` |
| Text | `#222222` |
| Text Secondary | `#6B7280` |

---

## Status Colors

| Status | Hex |
|---------|------|
| Success | `#16A34A` |
| Warning | `#F59E0B` |
| Error | `#DC2626` |
| Info | `#2563EB` |

---

# 16. Typography

## Heading

- Font Weight: 700
- Line Height: 120%

## Body

- Font Weight: 400
- Line Height: 170%

## Font Recommendation

- Poppins
- Plus Jakarta Sans
- Inter

---

# 17. Call To Action (CTA)

CTA yang digunakan pada website:

- Hubungi Kami
- Lihat Jadwal Dokter
- Lihat Layanan
- Pelajari Selengkapnya

---

# 18. Future Enhancement

Fitur yang dapat ditambahkan pada pengembangan berikutnya:

- Pendaftaran Online
- Integrasi WhatsApp
- Live Chat
- Informasi Dokter Detail
- Download Brosur
- Lowongan Kerja
- FAQ
- Integrasi Google Review
- Form Konsultasi
- Multi Bahasa

---

# 19. Success Metrics

| KPI | Target |
|------|--------|
| Waktu Muat Halaman | < 3 detik |
| Mobile Responsiveness | 100% |
| Lighthouse Performance | ≥90 |
| Lighthouse Accessibility | ≥90 |
| Lighthouse Best Practices | ≥90 |
| Lighthouse SEO | ≥90 |

---

# 20. Deliverables

- Landing Page Responsive
- Desain UI Modern
- Responsive Desktop, Tablet, Mobile
- Optimasi SEO Dasar
- Struktur Navigasi yang Jelas
- Dokumentasi Pengembangan
- Source Code
- Asset Gambar dan Icon
- Panduan Deployment

# 21. Design
## Design Guidelines

Website harus mengusung konsep **Modern, Elegant, Clean, dan Professional** yang merepresentasikan citra Rumah Sakit Ibu dan Anak sebagai institusi kesehatan yang terpercaya, nyaman, dan ramah keluarga.

### Design Principles

- Menggunakan layout yang bersih (clean layout) dengan whitespace yang cukup agar informasi mudah dibaca.
- Mengutamakan pengalaman pengguna (User Experience) dengan navigasi yang sederhana dan intuitif.
- Menggunakan komponen UI modern seperti card, rounded corner, soft shadow, dan icon yang konsisten.
- Menampilkan visual yang hangat dan profesional untuk meningkatkan kepercayaan pengunjung.
- Mengutamakan desain yang responsif pada Desktop, Tablet, dan Mobile.
- Memiliki hierarki informasi yang jelas sehingga pengguna dapat menemukan informasi penting dengan cepat.

### Visual Style

- Modern
- Elegant
- Minimalist
- Professional
- Soft & Warm
- Family Friendly
- Clean Interface

### UI Components

- Rounded Corner (12–20px)
- Soft Shadow
- Smooth Hover Animation
- Gradient Accent (opsional dan tidak berlebihan)
- Card-based Layout
- Sticky Navigation Bar
- Hero Banner Full Width
- Icon dengan gaya Outline
- Button dengan transisi halus (200–300ms)

### Typography

- Font modern seperti **Plus Jakarta Sans**, **Poppins**, atau **Inter**.
- Heading menggunakan ukuran besar dengan penekanan yang jelas.
- Body text memiliki keterbacaan tinggi dengan line-height sekitar 1.6–1.8.
- Konsisten menggunakan maksimal dua jenis font.

### Imagery

- Menggunakan foto berkualitas tinggi dengan tema pelayanan ibu dan anak.
- Menampilkan tenaga medis yang profesional, fasilitas rumah sakit, serta aktivitas pelayanan.
- Gaya fotografi cerah, hangat, dan natural.

### Animation

Animasi digunakan secukupnya untuk meningkatkan pengalaman pengguna tanpa mengurangi performa website.

Meliputi:

- Fade In saat elemen muncul.
- Smooth Scrolling antar section.
- Hover Effect pada Card dan Button.
- Counter Animation (jika terdapat statistik).
- Carousel untuk Testimoni dan Dokumentasi.

### User Experience Goals

Pengunjung diharapkan dapat:

- Mengenali identitas RSIA PUTI BUNGSU dalam beberapa detik pertama.
- Menemukan informasi layanan dengan mudah.
- Mengakses jadwal dokter tanpa kebingungan.
- Memahami alur pendaftaran secara cepat.
- Merasakan kesan rumah sakit yang modern, elegan, profesional, dan terpercaya.

# 22. Tech Stack

## Backend

Framework yang digunakan:

- CodeIgniter 3 (CI3)
- PHP 8.1+ (minimal PHP 7.4 apabila diperlukan kompatibilitas)
- MVC (Model-View-Controller)

### Struktur

- Controller
- Model
- View
- Helper
- Library
- Config
- Routes

---

## Frontend

- HTML5
- CSS3
- JavaScript (ES6)
- Bootstrap 5
- jQuery
- AOS (Animate On Scroll)
- Swiper.js (Carousel Testimoni)
- Font Awesome / Bootstrap Icons

---

## Database

- MySQL 8.x / MariaDB 10.x

---

## Web Server

Development

- Apache
- XAMPP

Production

- Apache / Nginx

---

## Version Control

- Git
- GitHub / GitLab

---

## Dependency Management

- Composer (untuk package PHP jika diperlukan)

---

## Folder Structure

```
application/
├── config/
├── controllers/
├── core/
├── helpers/
├── hooks/
├── language/
├── libraries/
├── models/
├── third_party/
├── views/
│   ├── layouts/
│   ├── home/
│   ├── layanan/
│   ├── alur/
│   ├── dokumentasi/
│   └── tentang/
│
assets/
├── css/
├── js/
├── images/
├── icons/
├── fonts/
└── vendor/

system/

index.php
```

---

## Arsitektur

Website menggunakan arsitektur MVC bawaan CodeIgniter 3.

```
Browser
    │
    ▼
Apache / Nginx
    │
    ▼
CodeIgniter 3
    │
    ├── Controller
    │      │
    │      ▼
    │    Model
    │      │
    │      ▼
    │   Database
    │
    ▼
View
    │
    ▼
User
```

---

## Library yang Digunakan

| Library | Fungsi |
|----------|--------|
| Bootstrap 5 | Responsive Layout |
| jQuery | DOM Manipulation |
| Swiper.js | Slider & Carousel |
| AOS | Scroll Animation |
| Font Awesome / Bootstrap Icons | Icon |
| Google Maps Embed | Lokasi Rumah Sakit |

---

## Coding Standard

- Mengikuti standar MVC CodeIgniter 3.
- Menggunakan reusable layout (header, navbar, footer).
- CSS dan JavaScript dipisahkan dari file View.
- Menggunakan Helper dan Library untuk fungsi yang digunakan berulang.
- Query database menggunakan Query Builder CodeIgniter.
- Validasi form menggunakan Form Validation Library.
- URL menggunakan format SEO Friendly.

---

## Deployment

### Environment

- Development
- Staging
- Production

### Konfigurasi

- Base URL melalui `application/config/config.php`
- Database melalui `application/config/database.php`
- Environment menggunakan `ENVIRONMENT`
- Upload file pada folder `assets/uploads`

---

## Keamanan

- XSS Filtering
- CSRF Protection
- Input Validation
- SQL Injection Protection menggunakan Query Builder
- Escape Output
- Session Management bawaan CodeIgniter 3
- Konfigurasi `.htaccess` untuk menyembunyikan `index.php`

---

## Browser Support

- Google Chrome (Latest)
- Microsoft Edge (Latest)
- Mozilla Firefox (Latest)
- Safari (Latest)

---

## Target Performance

- First Contentful Paint < 2 detik
- Largest Contentful Paint < 2.5 detik
- Lighthouse Performance ≥ 90
- SEO ≥ 90
- Accessibility ≥ 90
- Best Practices ≥ 90


---

# 23. Modul Artikel

## 23.1 Tujuan

Modul Artikel digunakan sebagai media publikasi informasi, edukasi, dan berita kesehatan RSIA PUTRI BUNGSU. Artikel dikelola oleh Admin melalui Dashboard Admin dan ditampilkan kepada pengunjung website.

Konten artikel dapat mencakup edukasi kesehatan ibu dan anak, tips kehamilan, kesehatan bayi dan anak, informasi layanan, kegiatan rumah sakit, serta pengumuman.

## 23.2 Struktur Menu Artikel pada Website Publik

Menu **Artikel** ditampilkan pada navbar utama.

Halaman Artikel terdiri dari:

- **Daftar Artikel**: menampilkan artikel yang sudah dipublikasikan.
- **Detail Artikel**: menampilkan isi lengkap satu artikel.
- **Artikel Terkait**: menampilkan artikel lain yang relevan (opsional).
- **Pencarian Artikel**: mencari artikel berdasarkan judul atau kata kunci.
- **Kategori Artikel**: memfilter artikel berdasarkan kategori.

### Informasi pada Kartu Artikel

Setiap kartu artikel menampilkan:

- Gambar thumbnail/cover.
- Judul artikel.
- Ringkasan artikel.
- Kategori.
- Tanggal publikasi.
- Tombol atau tautan "Baca Selengkapnya".

### Informasi pada Halaman Detail Artikel

Halaman detail artikel menampilkan:

- Judul artikel.
- Gambar cover.
- Kategori.
- Nama penulis atau Admin (opsional, sesuai kebijakan rumah sakit).
- Tanggal publikasi.
- Estimasi waktu baca (opsional).
- Isi artikel dengan format teks kaya (rich text).
- Tombol berbagi artikel (opsional).
- Artikel terkait (opsional).

URL detail artikel harus SEO-friendly, misalnya `/artikel/judul-artikel`.

## 23.3 Dashboard Admin - Manajemen Artikel

Admin harus dapat mengelola artikel melalui Dashboard Admin dengan operasi CRUD (Create, Read, Update, Delete).

### Daftar Artikel pada Dashboard

Tabel daftar artikel menampilkan:

- Judul artikel.
- Kategori.
- Penulis/Admin.
- Status publikasi.
- Tanggal dibuat.
- Tanggal diperbarui.
- Tanggal publikasi.
- Aksi: Lihat, Edit, dan Hapus.

Admin dapat:

- Mencari artikel berdasarkan judul.
- Memfilter artikel berdasarkan kategori dan status.
- Mengurutkan daftar berdasarkan tanggal dibuat atau tanggal publikasi.
- Membuka preview artikel sebelum dipublikasikan.

### Form Tambah dan Edit Artikel

Form artikel memiliki field berikut:

| Field | Tipe | Wajib | Keterangan |
|------|------|------|------------|
| Judul | Text input | Ya | Judul utama artikel |
| Slug | Text input | Ya | URL artikel yang SEO-friendly; dapat dibuat otomatis dari judul dan diedit Admin |
| Kategori | Select | Ya | Kategori artikel |
| Ringkasan | Textarea | Ya | Ringkasan untuk kartu artikel dan metadata |
| Gambar Cover | Image upload | Ya | Gambar utama artikel |
| Alt Text Gambar | Text input | Tidak | Deskripsi gambar untuk aksesibilitas dan SEO |
| Isi Artikel | Rich Text Editor | Ya | Konten artikel dengan format seperti Microsoft Word |
| Penulis | Text input / akun Admin | Tidak | Nama penulis yang ditampilkan |
| Status | Select | Ya | Draft atau Published |
| Tanggal Publikasi | Datetime | Kondisional | Diisi saat artikel dipublikasikan atau dijadwalkan |

## 23.4 Rich Text Editor (WYSIWYG)

Field **Isi Artikel** harus menggunakan editor teks kaya (WYSIWYG) yang memberikan pengalaman penulisan seperti Microsoft Word. Admin mengedit konten melalui tampilan visual, tanpa harus menulis tag HTML secara manual.

Editor harus mendukung toolbar dan fitur berikut:

| Fitur | Fungsi |
|------|--------|
| Undo / Redo | Membatalkan atau mengulangi perubahan |
| Paragraph | Mengatur paragraf dan format teks |
| Heading | Memilih Heading 1, Heading 2, dan Heading 3 |
| Bold | Menebalkan teks |
| Italic | Memiringkan teks |
| Underline | Memberi garis bawah |
| Strikethrough | Mencoret teks |
| Text Color | Mengubah warna teks |
| Highlight | Memberi warna sorotan teks |
| Bulleted List | Membuat daftar bullet |
| Numbered List | Membuat daftar bernomor |
| Text Alignment | Rata kiri, tengah, kanan, dan justify |
| Indentation | Mengatur indentasi |
| Link | Menambahkan, mengubah, dan menghapus tautan |
| Image | Menyisipkan gambar ke dalam isi artikel |
| Table | Membuat dan mengedit tabel sederhana |
| Blockquote | Membuat kutipan |
| Horizontal Line | Menambahkan garis pemisah |
| Clear Formatting | Menghapus format teks |
| Preview | Melihat hasil artikel sebelum diterbitkan |

Ketentuan editor:

- Toolbar mudah digunakan dan memiliki ikon serta tooltip.
- Area penulisan menyediakan ruang yang cukup dan nyaman untuk artikel panjang.
- Mendukung paste teks dari Microsoft Word atau aplikasi pengolah kata lain dengan pembersihan format yang tidak diperlukan.
- Mendukung penyisipan gambar ke dalam konten, bukan hanya gambar cover.
- Gambar yang disisipkan dapat diberi alternative text jika editor mendukungnya.
- Tampilan hasil editor harus konsisten dengan tampilan artikel di website publik.
- Editor harus nyaman digunakan pada desktop dan tetap dapat digunakan pada tablet.
- Pada perangkat mobile, toolbar boleh disederhanakan agar tetap usable.
- Konten harus tersimpan dengan aman dan tidak boleh menjalankan script atau HTML berbahaya.

### Rekomendasi Implementasi Editor

Gunakan editor WYSIWYG yang kompatibel dengan stack CodeIgniter 3, PHP, Bootstrap 5, dan jQuery yang telah ditetapkan pada PRD.

Pilihan editor yang dapat dievaluasi:

- **TinyMCE**: menyediakan pengalaman rich text editor dengan toolbar yang dapat dikonfigurasi.
- **CKEditor 5**: menyediakan fitur pengeditan konten rich text dan toolbar yang dapat disesuaikan.

Pemilihan library final mempertimbangkan lisensi, kebutuhan fitur, kompatibilitas versi, ukuran bundle, dan kemudahan integrasi.

## 23.5 Format Penyimpanan Konten: Markdown

Konten artikel disimpan dalam database sebagai **Markdown**, bukan sebagai HTML mentah dari editor.

Ketentuan:

- Admin menulis menggunakan antarmuka WYSIWYG seperti Microsoft Word.
- Editor menerjemahkan format visual yang didukung menjadi Markdown saat konten disimpan.
- Saat artikel dibuka kembali untuk diedit, Markdown dikonversi kembali ke tampilan editor.
- Saat artikel ditampilkan kepada pengunjung, Markdown dirender menjadi HTML.
- HTML hasil render harus melalui sanitasi/allowlist untuk mencegah XSS.
- Fitur editor yang tidak dapat direpresentasikan dengan baik dalam Markdown standar harus dibatasi, atau menggunakan ekstensi Markdown yang ditetapkan secara konsisten.
- Gambar dalam artikel disimpan sebagai file di penyimpanan server; Markdown hanya menyimpan referensi/path gambar beserta alt text.
- Tautan, heading, daftar, blockquote, tabel, dan format dasar harus dipertahankan saat proses simpan dan edit.

Contoh Markdown yang disimpan:

```markdown
# Tips Menjaga Kesehatan Ibu Hamil

Kehamilan merupakan masa yang membutuhkan perhatian khusus terhadap kesehatan ibu dan janin.

## Beberapa hal yang perlu diperhatikan

- Konsumsi makanan bergizi seimbang.
- Lakukan pemeriksaan kehamilan secara rutin.
- Istirahat yang cukup.

**Konsultasikan kondisi kehamilan** kepada tenaga kesehatan.

> Informasi pada artikel ini bersifat edukatif dan tidak menggantikan konsultasi medis.
```

Catatan teknis: tidak semua fitur editor visual cocok disimpan dalam Markdown standar. Karena itu, implementasi harus menetapkan subset Markdown yang didukung dan menguji round-trip (Markdown → editor → Markdown) agar format tidak hilang ketika artikel diedit berulang kali.

## 23.6 Kategori Artikel

Admin dapat mengelola kategori artikel. Contoh kategori awal:

- Kehamilan.
- Kesehatan Ibu.
- Kesehatan Bayi dan Anak.
- Persalinan.
- Parenting.
- Informasi Rumah Sakit.
- Kegiatan Rumah Sakit.

Admin dapat menambah, mengubah, dan menghapus kategori. Kategori yang masih digunakan oleh artikel tidak boleh dihapus tanpa konfirmasi dan penanganan artikel terkait.

## 23.7 Status dan Alur Publikasi

Status artikel:

- **Draft**: artikel tersimpan dan hanya dapat dilihat Admin.
- **Published**: artikel tampil di website publik.
- **Scheduled** (opsional): artikel dipublikasikan otomatis pada tanggal dan waktu yang ditentukan.

Alur publikasi:

1. Admin membuka menu Manajemen Artikel.
2. Admin memilih Tambah Artikel.
3. Admin mengisi judul, kategori, ringkasan, gambar cover, dan isi artikel.
4. Admin menyimpan sebagai Draft atau memilih Published.
5. Sistem memvalidasi field wajib dan slug.
6. Admin dapat melihat Preview.
7. Jika dipublikasikan, artikel tampil pada halaman daftar artikel dan halaman detail artikel.
8. Admin dapat mengedit atau menarik artikel dari publikasi dengan mengubah status menjadi Draft.

Artikel Draft tidak boleh dapat diakses melalui halaman publik. Jika fitur Scheduled diterapkan, artikel hanya tampil setelah waktu publikasi tercapai.

## 23.8 Validasi dan Keamanan Konten

- Judul, slug, kategori, ringkasan, dan isi artikel wajib divalidasi sesuai ketentuan field.
- Slug harus unik.
- Upload hanya menerima format gambar yang diizinkan, misalnya JPG, JPEG, PNG, dan WebP.
- Validasi tipe file harus memeriksa MIME type dan ekstensi, bukan ekstensi saja.
- Batasi ukuran file upload sesuai konfigurasi server.
- Nama file upload dibuat aman dan unik.
- Terapkan CSRF Protection dan validasi input sesuai standar keamanan CodeIgniter 3.
- Sanitasi konten hasil render Markdown dengan allowlist elemen HTML yang diperbolehkan.
- Tolak script, event handler HTML, iframe yang tidak diizinkan, dan konten berbahaya lainnya.
- Hanya Admin yang memiliki hak akses dapat membuat, mengedit, menghapus, atau memublikasikan artikel.
- Pengunjung hanya dapat melihat artikel berstatus Published.

## 23.9 SEO Artikel

Setiap artikel harus mendukung:

- SEO-friendly slug.
- Meta title (default dari judul artikel).
- Meta description (default dari ringkasan).
- Open Graph title, description, dan image.
- Canonical URL.
- Semantic heading yang terstruktur.
- Alt text pada gambar.
- Artikel Published dapat masuk ke sitemap XML.
- Artikel Draft tidak boleh masuk ke sitemap dan tidak boleh terindeks mesin pencari.

## 23.10 Acceptance Criteria

Modul Artikel dinyatakan memenuhi kebutuhan apabila:

1. Menu Artikel tampil pada navbar website publik.
2. Pengunjung dapat melihat daftar artikel yang berstatus Published.
3. Pengunjung dapat membuka halaman detail artikel.
4. Artikel Draft tidak terlihat oleh pengunjung.
5. Admin dapat menambah, melihat, mengedit, dan menghapus artikel.
6. Admin dapat menyimpan artikel sebagai Draft dan memublikasikannya.
7. Admin dapat menulis isi artikel melalui editor visual dengan pengalaman menyerupai Microsoft Word.
8. Editor mendukung heading, bold, italic, underline, daftar, alignment, link, gambar, tabel, blockquote, undo, dan redo.
9. Isi artikel disimpan dalam format Markdown dan dapat dibuka kembali di editor tanpa kehilangan format yang didukung.
10. Hasil Markdown ditampilkan sebagai HTML yang telah disanitasi.
11. Admin dapat melihat preview sebelum publikasi.
12. Halaman artikel responsif pada desktop, tablet, dan mobile.
13. Slug artikel unik dan URL detail artikel SEO-friendly.
14. Hak akses dan validasi upload berjalan sesuai ketentuan keamanan.

---

# 24. Perubahan Database untuk Modul Artikel

Struktur berikut merupakan rancangan awal dan dapat disesuaikan saat implementasi.

## 24.1 Tabel `articles`

| Kolom | Tipe Data | Keterangan |
|------|-----------|------------|
| id | BIGINT, PK, AUTO_INCREMENT | ID artikel |
| category_id | BIGINT, FK, NULL | Relasi kategori |
| admin_id | BIGINT, NULL | ID Admin pembuat/pengelola |
| title | VARCHAR(255) | Judul artikel |
| slug | VARCHAR(255), UNIQUE | URL artikel |
| excerpt | TEXT | Ringkasan artikel |
| cover_image | VARCHAR(255) | Path gambar cover |
| cover_alt | VARCHAR(255), NULL | Alt text gambar cover |
| content_markdown | LONGTEXT | Isi artikel dalam Markdown |
| author_name | VARCHAR(150), NULL | Nama penulis yang ditampilkan |
| status | ENUM('draft','published') | Status artikel |
| published_at | DATETIME, NULL | Waktu publikasi |
| created_at | DATETIME | Waktu dibuat |
| updated_at | DATETIME | Waktu diperbarui |

## 24.2 Tabel `article_categories`

| Kolom | Tipe Data | Keterangan |
|------|-----------|------------|
| id | BIGINT, PK, AUTO_INCREMENT | ID kategori |
| name | VARCHAR(100) | Nama kategori |
| slug | VARCHAR(120), UNIQUE | Slug kategori |
| description | TEXT, NULL | Deskripsi kategori |
| created_at | DATETIME | Waktu dibuat |
| updated_at | DATETIME | Waktu diperbarui |

## 24.3 Catatan Relasi dan Implementasi

- Satu kategori dapat memiliki banyak artikel.
- Satu artikel dapat memiliki satu kategori utama.
- `category_id` dapat bernilai NULL jika artikel tidak menggunakan kategori, apabila kebijakan sistem mengizinkan.
- `admin_id` mengacu pada tabel akun Admin yang digunakan aplikasi; nama tabel final mengikuti implementasi autentikasi.
- Tambahkan index pada `status`, `published_at`, dan `category_id` untuk mendukung query daftar artikel.
- Jika fitur jadwal publikasi diterapkan, status `scheduled` dapat ditambahkan dan diproses melalui cron job.

---

# 25. Penyesuaian Struktur Navigasi dan Folder

## 25.1 Struktur View Frontend

Tambahkan folder:

```text
application/views/
├── artikel/
│   ├── index.php
│   └── detail.php
```

## 25.2 Struktur View Admin

Tambahkan struktur dashboard Admin (lokasi final mengikuti implementasi autentikasi dan layout Admin):

```text
application/views/admin/
└── artikel/
    ├── index.php
    ├── form.php
    └── preview.php
```

## 25.3 Controller dan Model

Rancangan komponen CI3:

- `Artikel.php`: halaman daftar dan detail artikel untuk pengunjung.
- `admin/Artikel.php`: manajemen artikel oleh Admin.
- `Article_model.php`: query dan operasi data artikel.
- `Article_category_model.php`: query dan operasi kategori artikel.
- Helper/library Markdown: konversi Markdown ke HTML dan sebaliknya bila didukung editor.
- Library sanitasi HTML: membersihkan hasil render sebelum ditampilkan.

Nama file dan class mengikuti aturan penamaan CodeIgniter 3 serta standar proyek.

---

# 26. Penyesuaian Deliverables

Tambahkan deliverables berikut:

- Halaman daftar artikel.
- Halaman detail artikel.
- Dashboard Admin untuk manajemen artikel.
- Form tambah dan edit artikel dengan WYSIWYG editor.
- Fitur preview artikel.
- Manajemen kategori artikel.
- Penyimpanan konten artikel dalam Markdown.
- Dokumentasi penggunaan editor dan alur publikasi artikel.
