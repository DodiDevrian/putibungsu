  <!-- Subpage Header Banner -->
  <section class="subpage-header fade-section">
    <div class="container">
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb breadcrumb-custom">
          <li class="breadcrumb-item"><a href="<?php echo site_url(); ?>">Beranda</a></li>
          <li class="breadcrumb-item active" aria-current="page">Tentang Kami</li>
        </ol>
      </nav>
      <h1 class="fw-bold display-5 text-primary-dark">Tentang RSIA Puti Bungsu</h1>
      <p class="text-muted lead mb-0" style="max-width: 650px;">
        Mengenal sejarah singkat, visi, misi, nilai dasar, serta fasilitas lokasi layanan Rumah Sakit Ibu dan Anak Puti Bungsu.
      </p>
    </div>
  </section>

  <!-- Profile & Sejarah Section -->
  <section class="py-5 fade-section">
    <div class="container">
      <div class="row align-items-center gy-5">
        <div class="col-lg-6">
          <div class="pe-lg-3">
            <span class="badge badge-custom mb-3"><i class="bi bi-building-fill me-1"></i> Profil Singkat</span>
            <h2 class="section-title text-start mb-3"><?php echo html_escape($about['title'] ?? 'Dedikasi Kesehatan Ibu & Anak Sejak Pertama Berdiri'); ?></h2>
            <p class="text-muted">
              <?php echo nl2br(html_escape($about['p1'] ?? '')); ?>
            </p>
            <?php if (!empty($about['p2'])): ?>
              <p class="text-muted">
                <?php echo nl2br(html_escape($about['p2'])); ?>
              </p>
            <?php endif; ?>

            <div class="row g-3 mt-2">
              <div class="col-6">
                <div class="p-3 bg-white rounded-3 border h-100">
                  <h4 class="fw-bold text-primary mb-1">Visi</h4>
                  <div class="small text-muted mb-0"><?php echo nl2br(html_escape($about['vision'] ?? '')); ?></div>
                </div>
              </div>
              <div class="col-6">
                <div class="p-3 bg-white rounded-3 border h-100">
                  <h4 class="fw-bold text-primary mb-1">Misi</h4>
                  <div class="small text-muted mb-0"><?php echo nl2br(html_escape($about['mission'] ?? '')); ?></div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="col-lg-6">
          <div class="hero-image-card">
            <img src="<?php echo base_url($about['image'] ?? 'assets/images/hero_mother_baby.png'); ?>" alt="Gedung & Pelayanan RSIA PUTI BUNGSU">
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Corporate Values Section -->
  <section class="py-5 bg-white border-top border-bottom fade-section">
    <div class="container">
      <div class="section-header text-center mb-5">
        <span class="badge badge-custom mb-2"><i class="bi bi-shield-heart me-1"></i> Nilai Dasar</span>
        <h2 class="section-title">Nilai Dasar RSIA Puti Bungsu</h2>
      </div>

      <div class="row g-4">
        <div class="col-md-3">
          <div class="stats-card h-100">
            <div class="stats-number fs-1 text-primary"><i class="bi bi-award-fill"></i></div>
            <h4 class="fw-bold fs-5 mt-2 mb-1">Prima</h4>
            <p class="small text-muted mb-0">Tenaga medis bersertifikasi resmi yang bekerja sesuai standar operasional prosedur kesehatan terbaru.</p>
          </div>
        </div>

        <div class="col-md-3">
          <div class="stats-card h-100">
            <div class="stats-number fs-1 text-primary"><i class="bi bi-emoji-smile-fill"></i></div>
            <h4 class="fw-bold fs-5 mt-2 mb-1">Unggul</h4>
            <p class="small text-muted mb-0">Senyum, salam, dan sapa ramah dari seluruh staf demi menciptakan suasana berobat yang menenangkan.</p>
          </div>
        </div>

        <div class="col-md-3">
          <div class="stats-card h-100">
            <div class="stats-number fs-1 text-primary"><i class="bi bi-lightning-charge-fill"></i></div>
            <h4 class="fw-bold fs-5 mt-2 mb-1">Tanggung Jawab</h4>
            <p class="small text-muted mb-0">Alur pendaftaran digital dan layanan obat cepat untuk meminimalkan waktu tunggu pasien.</p>
          </div>
        </div>

        <div class="col-md-3">
          <div class="stats-card h-100">
            <div class="stats-number fs-1 text-primary"><i class="bi bi-shield-check"></i></div>
            <h4 class="fw-bold fs-5 mt-2 mb-1">Integritas</h4>
            <p class="small text-muted mb-0">Pencegahan infeksi ketat, sterilisasi alat medis terkontrol, serta lingkungan rumah sakit yang bersih.</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Location Map & Contact Section -->
  <section class="py-5 fade-section">
    <div class="container">
      <div class="row gy-5">
        <div class="col-lg-6">
          <div class="section-header text-start mb-4">
            <span class="badge badge-custom mb-2"><i class="bi bi-geo-alt-fill me-1"></i> Lokasi & Maps</span>
            <h2 class="section-title">Kunjungi Rumah Sakit Kami</h2>
            <p class="section-subtitle text-start mb-0">Lokasi strategis di pusat kota, mudah dijangkau dari berbagai penjuru wilayah.</p>
          </div>

          <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4">
            <div class="ratio ratio-16x9">
              <iframe src="<?php echo html_escape($about['maps_url'] ?? 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3989.2887640283896!2d100.35824931475397!3d-0.9529249993047249!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2fd4b94f1b8a9cfd%3A0x6b8f9e6b4e7e6f8b!2sPadang%2C%20Sumatera%20Barat!5e0!3m2!1sid!2sid!4v1620000000000!5m2!1sid!2sid'); ?>" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
            </div>
          </div>

          <div class="d-flex align-items-center gap-3 p-3 bg-white rounded-3 border">
            <i class="bi bi-geo-alt-fill text-danger fs-3"></i>
            <div>
              <div class="fw-bold text-dark">Alamat Lengkap</div>
              <div class="small text-muted"><?php echo html_escape($about['address'] ?? ''); ?></div>
            </div>
          </div>
        </div>

        <div class="col-lg-6">
          <div class="custom-card p-4">
            <h4 class="fw-bold mb-3 fs-5"><i class="bi bi-envelope-heart me-2 text-primary"></i> Hubungi Kami / Masukan Pasien</h4>
            <p class="small text-muted mb-4">Punya pertanyaan atau masukan seputar pelayanan kami? Kirimkan pesan melalui form di bawah ini.</p>
            
            <form id="contactForm">
              <div class="mb-3">
                <label for="contactName" class="form-label fw-semibold small">Nama Lengkap</label>
                <input type="text" class="form-control rounded-3" id="contactName" placeholder="Masukkan nama Anda" required>
              </div>

              <div class="mb-3">
                <label for="contactEmail" class="form-label fw-semibold small">Alamat Email / Nomor HP</label>
                <input type="text" class="form-control rounded-3" id="contactEmail" placeholder="email@contoh.com atau 0812xxxx" required>
              </div>

              <div class="mb-3">
                <label for="contactMessage" class="form-label fw-semibold small">Pesan / Pertanyaan</label>
                <textarea class="form-control rounded-3" id="contactMessage" rows="4" placeholder="Tuliskan pesan Anda di sini..." required></textarea>
              </div>

              <button type="submit" class="btn btn-primary-custom w-100 justify-content-center">
                <i class="bi bi-send-fill me-1"></i> Kirim Pesan
              </button>
            </form>
          </div>
        </div>
      </div>
    </div>
  </section>
