  <!-- Hero Section -->
  <section class="hero-section fade-section">
    <div class="container">
      <div class="row align-items-center gy-5">
        <div class="col-lg-6">
          <span class="badge badge-custom mb-3"><i class="bi bi-heart-pulse-fill me-1"></i> Rumah Sakit Ibu & Anak Terpercaya Lampung Tengah </span>
          <h1 class="hero-title">
            Pelayanan Terbaik untuk <span>Ibu & Buah Hati</span> Anda
          </h1>
          <p class="hero-subtitle">
            <?php echo html_escape($about['p1'] ?? 'RSIA PUTI BUNGSU menghadirkan pengalaman medis profesional, hangat, dan aman dengan standar kesehatan modern serta fasilitas kebidanan & anak terpadu.'); ?>
          </p>
          
          <div class="d-flex flex-wrap gap-3 mb-4">
            <a href="<?php echo site_url('fasilitas'); ?>" class="btn btn-secondary-custom">
              <i class="bi bi-grid-fill"></i> Lihat Layanan Kami
            </a>
            <a href="https://wa.me/628117911729?text=Halo%20RSIA%20Puti%20Bungsu,%20saya%20ingin%20berkonsultasi/menanyakan%20informasi%20layanan" target="_blank" rel="noopener noreferrer" class="btn btn-primary-custom">
              <i class="bi bi-whatsapp"></i> Hubungi Kami
            </a>
          </div>

          <div class="d-flex align-items-center gap-4 pt-2 border-top border-light">
            <div class="d-flex align-items-center gap-2">
              <i class="bi bi-shield-check text-success fs-4"></i>
              <span class="small text-muted fw-semibold">Terakreditasi KARS Paripurna</span>
            </div>
            <div class="d-flex align-items-center gap-2">
              <i class="bi bi-clock-history text-primary fs-4"></i>
              <span class="small text-muted fw-semibold">Layanan UGD 24 Jam</span>
            </div>
          </div>
        </div>

        <div class="col-lg-6">
          <div class="hero-image-wrapper">
            <div class="hero-image-card">
              <img src="<?php echo base_url($about['image'] ?? 'assets/images/hero_mother_baby.png'); ?>" alt="Ibu dan Bayi RSIA PUTI BUNGSU">
            </div>

            <div class="hero-floating-card">
              <div class="hero-floating-icon">
                <i class="bi bi-star-fill text-warning"></i>
              </div>
              <div>
                <div class="fw-bold text-dark fs-6">99% Pasien Puas</div>
                <div class="small text-muted">Pelayanan Ramah & Profesional</div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Statistics Counters -->
  <section class="py-5 bg-white border-bottom fade-section">
    <div class="container">
      <div class="row g-4">
        <div class="col-6 col-md-3">
          <div class="stats-card">
            <div class="stats-number">15+</div>
            <div class="stats-label">Dokter Spesialis Kebidanan & Anak</div>
          </div>
        </div>
        <div class="col-6 col-md-3">
          <div class="stats-card">
            <div class="stats-number">10.000+</div>
            <div class="stats-label">Bayi Lahir Selamat & Sehat</div>
          </div>
        </div>
        <div class="col-6 col-md-3">
          <div class="stats-card">
            <div class="stats-number">24/7</div>
            <div class="stats-label">UGD & Ambulans Siaga</div>
          </div>
        </div>
        <div class="col-6 col-md-3">
          <div class="stats-card">
            <div class="stats-number">4.9/5</div>
            <div class="stats-label">Rating Kepuasan Pasien</div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Featured Services Section -->
  <section class="py-5 fade-section">
    <div class="container">
      <div class="section-header">
        <span class="badge badge-custom"><i class="bi bi-stars"></i> Layanan Unggulan</span>
        <h2 class="section-title">Fasilitas Medis Modern RSIA Puti Bungsu</h2>
        <p class="section-subtitle">Didesain khusus untuk memberikan kenyamanan dan keamanan optimal selama masa kehamilan, persalinan, dan tumbuh kembang anak.</p>
      </div>

      <div class="row g-4">
        <?php if (!empty($featured_services)): ?>
          <?php foreach ($featured_services as $service): ?>
            <div class="col-md-4">
              <div class="custom-card">
                <div class="card-img-wrapper">
                  <img src="<?php echo base_url($service['photo']); ?>" alt="<?php echo html_escape($service['title']); ?>">
                </div>
                <div class="card-body-custom">
                  <div class="card-tag"><?php echo html_escape($service['tag']); ?></div>
                  <h4 class="fw-bold mb-2 fs-5"><?php echo html_escape($service['title']); ?></h4>
                  <p class="text-muted small mb-4 flex-grow-1"><?php echo html_escape($service['description']); ?></p>
                  <a href="<?php echo site_url('fasilitas#layanan-unggulan'); ?>" class="btn btn-outline-custom w-100 justify-content-center">
                    Pelajari Selengkapnya <i class="bi bi-arrow-right ms-1"></i>
                  </a>
                </div>
              </div>
            </div>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>
    </div>
  </section>

  <!-- Doctor Schedule Preview Section -->
  <section class="py-5 bg-white border-top border-bottom fade-section">
    <div class="container">
      <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end mb-4">
        <div>
          <span class="badge badge-custom mb-2"><i class="bi bi-person-badge-fill"></i> Tim Dokter Spesialis</span>
          <h2 class="section-title text-start mb-0">Jadwal Praktik Dokter</h2>
        </div>
        <a href="<?php echo site_url('jadwal-dokter'); ?>" class="btn btn-outline-custom mt-3 mt-md-0">
          Lihat Semua Jadwal Dokter <i class="bi bi-arrow-right ms-1"></i>
        </a>
      </div>

      <div class="row g-4">
        <?php if (!empty($doctors)): ?>
          <?php foreach (array_slice($doctors, 0, 2) as $doc): ?>
            <div class="col-md-6">
              <div class="doctor-card">
                <div class="doctor-header">
                  <button type="button"
                          class="doctor-avatar-btn"
                          data-bs-toggle="modal"
                          data-bs-target="#modalDoctorPhoto"
                          data-doctor-photo="<?php echo base_url($doc['photo']); ?>"
                          data-doctor-name="<?php echo html_escape($doc['name']); ?>"
                          data-doctor-specialty="<?php echo html_escape($doc['specialty']); ?>"
                          title="Klik untuk melihat foto <?php echo html_escape($doc['name']); ?>"
                          aria-label="Lihat foto <?php echo html_escape($doc['name']); ?>">
                    <img src="<?php echo base_url($doc['photo']); ?>" alt="<?php echo html_escape($doc['name']); ?>" class="doctor-avatar" width="96" height="96" loading="lazy">
                  </button>
                  <div class="doctor-info">
                    <h5><?php echo html_escape($doc['name']); ?></h5>
                    <div class="doctor-spec"><i class="bi bi-patch-check-fill me-1"></i> <?php echo html_escape($doc['specialty']); ?></div>
                  </div>
                </div>

                <div class="doctor-schedule-list">
                  <?php if (!empty($doc['schedules'])): ?>
                    <?php foreach ($doc['schedules'] as $sched): ?>
                      <div class="schedule-item">
                        <span class="schedule-day"><i class="bi bi-calendar-event me-2 text-primary"></i> <?php echo html_escape($sched['days']); ?></span>
                        <span class="schedule-time"><?php echo html_escape($sched['time_slot']); ?></span>
                      </div>
                    <?php endforeach; ?>
                  <?php endif; ?>
                </div>
              </div>
            </div>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>
    </div>
  </section>

  <!-- Testimonials Carousel Section -->
  <section class="py-5 fade-section">
    <div class="container">
      <div class="section-header mb-2">
        <span class="badge badge-custom"><i class="bi bi-chat-quote-fill"></i> Testimoni Pasien</span>
        <h2 class="section-title">Apa Kata Keluarga Pasien Kami?</h2>
        <p class="section-subtitle">Pengalaman nyata para ibu dan orang tua yang memercayakan persalinan dan perawatan kesehatan buah hati di RSIA PUTI BUNGSU.</p>
      </div>

      <div class="swiper swiper-testimonial">
        <div class="swiper-wrapper">
          <?php if (!empty($testimonials)): ?>
            <?php foreach ($testimonials as $testi): ?>
              <div class="swiper-slide">
                <div class="testimonial-card">
                  <i class="bi bi-quote quote-icon"></i>
                  <div class="rating-stars">
                    <?php for ($i = 0; $i < $testi['rating']; $i++): ?>
                      <i class="bi bi-star-fill"></i>
                    <?php endfor; ?>
                  </div>
                  <p class="testimonial-text">"<?php echo html_escape($testi['testimonial']); ?>"</p>
                  <div class="patient-profile">
                    <img src="<?php echo base_url($testi['avatar']); ?>" alt="<?php echo html_escape($testi['name']); ?>" class="patient-avatar">
                    <div>
                      <div class="patient-name"><?php echo html_escape($testi['name']); ?></div>
                      <div class="patient-role"><?php echo html_escape($testi['role']); ?></div>
                    </div>
                  </div>
                </div>
              </div>
            <?php endforeach; ?>
          <?php endif; ?>
        </div>
        <div class="swiper-pagination"></div>
      </div>
    </div>
  </section>

  <!-- Latest Health Education Articles Section -->
  <?php if (!empty($latest_articles)): ?>
    <section class="py-5 bg-white border-top border-bottom fade-section">
      <div class="container">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end mb-4">
          <div>
            <span class="badge badge-custom mb-2"><i class="bi bi-journal-bookmark-fill me-1"></i> Edukasi Medis</span>
            <h2 class="section-title text-start mb-0">Artikel & Tips Kesehatan Terkini</h2>
            <p class="section-subtitle text-start mb-0 mt-1">Panduan praktis menjaga kesehatan masa kehamilan, gizi anak, dan perawatan keluarga.</p>
          </div>
          <a href="<?php echo site_url('artikel'); ?>" class="btn btn-outline-custom mt-3 mt-md-0 flex-shrink-0">
            Lihat Semua Artikel <i class="bi bi-arrow-right ms-1"></i>
          </a>
        </div>

        <div class="row g-4">
          <?php foreach ($latest_articles as $l_art): ?>
            <div class="col-md-4">
              <article class="custom-card article-card h-100 d-flex flex-column">
                <div class="card-img-wrapper position-relative overflow-hidden">
                  <a href="<?php echo site_url('artikel/' . $l_art['slug']); ?>">
                    <img src="<?php echo base_url($l_art['cover_image']); ?>" 
                         alt="<?php echo html_escape($l_art['title']); ?>" 
                         class="article-card-img" 
                         loading="lazy">
                  </a>
                  <?php if (!empty($l_art['category_name'])): ?>
                    <a href="<?php echo site_url('artikel?kategori=' . urlencode($l_art['category_slug'])); ?>" 
                       class="position-absolute top-0 start-0 m-3 badge bg-primary text-white rounded-pill px-3 py-1 shadow-sm text-decoration-none fw-semibold article-card-badge">
                      <?php echo html_escape($l_art['category_name']); ?>
                    </a>
                  <?php endif; ?>
                </div>
                <div class="card-body-custom d-flex flex-column flex-grow-1 p-4">
                  <div class="d-flex align-items-center gap-2 small text-muted mb-2">
                    <span><i class="bi bi-calendar3 text-primary me-1"></i> <?php echo date('d M Y', strtotime($l_art['published_at'] ?: $l_art['created_at'])); ?></span>
                    <span>&bull;</span>
                    <span><i class="bi bi-clock text-primary me-1"></i> <?php echo estimate_reading_time($l_art['content_markdown']); ?> mnt</span>
                  </div>
                  <h4 class="fs-6 fw-bold mb-2 line-clamp-2">
                    <a href="<?php echo site_url('artikel/' . $l_art['slug']); ?>" class="text-dark text-decoration-none">
                      <?php echo html_escape($l_art['title']); ?>
                    </a>
                  </h4>
                  <p class="text-muted small mb-3 flex-grow-1 line-clamp-3">
                    <?php echo html_escape($l_art['excerpt']); ?>
                  </p>
                  <a href="<?php echo site_url('artikel/' . $l_art['slug']); ?>" class="btn btn-sm btn-outline-custom mt-auto w-100 justify-content-center">
                    Baca Artikel <i class="bi bi-arrow-right ms-1"></i>
                  </a>
                </div>
              </article>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </section>
  <?php endif; ?>

  <!-- Emergency Call Banner -->
  <section class="py-4 fade-section">
    <div class="container">
      <div class="emergency-banner d-flex flex-column flex-lg-row align-items-center justify-content-between gap-4">
        <div>
          <span class="badge bg-warning text-dark fw-bold mb-2"><i class="bi bi-exclamation-triangle-fill me-1"></i> Gawat Darurat Kebidanan & Anak</span>
          <h3 class="fw-bold text-white mb-1">Butuh Bantuan Medis Darurat Segera?</h3>
          <p class="text-white-50 mb-0">Tim UGD dan Armada Ambulans RSIA PUTI BUNGSU bersiap 24 jam nonstop melayani Anda.</p>
        </div>
        <div class="d-flex flex-wrap gap-3">
          <a href="tel:0751123456" class="btn btn-light btn-lg rounded-pill fw-bold text-primary px-4">
            <i class="bi bi-telephone-fill me-2 text-danger"></i> (0751) 123456
          </a>
          <a href="https://wa.me/6281234567890" target="_blank" class="btn btn-success btn-lg rounded-pill fw-bold px-4">
            <i class="bi bi-whatsapp me-2"></i> WhatsApp UGD 24 Jam
          </a>
        </div>
      </div>
    </div>
  </section>
