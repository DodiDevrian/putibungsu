  <!-- Subpage Header Banner -->
  <section class="subpage-header fade-section">
    <div class="container">
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb breadcrumb-custom">
          <li class="breadcrumb-item"><a href="<?php echo site_url(); ?>">Beranda</a></li>
          <li class="breadcrumb-item active" aria-current="page">Dokumentasi Kegiatan</li>
        </ol>
      </nav>
      <h1 class="fw-bold display-5 text-primary-dark">Dokumentasi & Galeri Kegiatan</h1>
      <p class="text-muted lead mb-0" style="max-width: 680px;">
        Kumpulan dokumentasi aktivitas medis, pelayanan pasien, kelas senam hamil, baby spa, serta edukasi kesehatan RSIA PUTI BUNGSU.
      </p>
    </div>
  </section>

  <!-- Filter & Gallery Grid Section -->
  <section class="py-5 fade-section">
    <div class="container">
      
      <!-- Gallery Category Filters -->
      <div class="d-flex flex-wrap justify-content-center gap-2 mb-5">
        <button class="gallery-filter-btn active" data-gallery-filter="all"><i class="bi bi-grid-fill me-1"></i> Semua Dokumentasi</button>
        <button class="gallery-filter-btn" data-gallery-filter="layanan"><i class="bi bi-star-fill me-1"></i> Layanan Unggulan</button>
        <button class="gallery-filter-btn" data-gallery-filter="senam"><i class="bi bi-person-walking me-1"></i> Senam Hamil & Yoga</button>
        <button class="gallery-filter-btn" data-gallery-filter="spa"><i class="bi bi-water me-1"></i> Baby Spa & Hydrotherapy</button>
        <button class="gallery-filter-btn" data-gallery-filter="fasilitas"><i class="bi bi-hospital-fill me-1"></i> Fasilitas & Kamar</button>
      </div>

      <!-- Gallery Grid -->
      <div class="row g-4" id="galleryGrid">
        <?php if (!empty($gallery_items)): ?>
          <?php foreach ($gallery_items as $item): ?>
            <div class="col-md-6 col-lg-4 gallery-grid-item" data-category="<?php echo html_escape($item['category']); ?>">
              <div class="gallery-item" data-bs-toggle="modal" data-bs-target="#modalLightbox" data-img="<?php echo base_url($item['photo']); ?>" data-title="<?php echo html_escape($item['title']); ?>">
                <img src="<?php echo base_url($item['photo']); ?>" alt="<?php echo html_escape($item['title']); ?>">
                <div class="gallery-overlay">
                  <span class="badge bg-warning text-dark mb-2 align-self-start fw-bold"><i class="bi bi-tag-fill me-1"></i> <?php echo strtoupper(html_escape($item['category'])); ?></span>
                  <h5 class="fw-bold text-white mb-1"><?php echo html_escape($item['title']); ?></h5>
                  <p class="small text-white-50 mb-0"><i class="bi bi-arrows-angle-expand me-1"></i> Klik untuk memperbesar</p>
                </div>
              </div>
            </div>
          <?php endforeach; ?>
        <?php else: ?>
          <!-- Fallback Visual Cards if Gallery DB Table Empty -->
          <div class="col-md-6 col-lg-4 gallery-grid-item" data-category="layanan">
            <div class="gallery-item" data-bs-toggle="modal" data-bs-target="#modalLightbox" data-img="<?php echo base_url('assets/images/service_usg4d.png'); ?>" data-title="Pemeriksaan USG 4D Real-Time">
              <img src="<?php echo base_url('assets/images/service_usg4d.png'); ?>" alt="USG 4D">
              <div class="gallery-overlay">
                <span class="badge bg-warning text-dark mb-2 align-self-start fw-bold"><i class="bi bi-tag-fill me-1"></i> LAYANAN UNGGULAN</span>
                <h5 class="fw-bold text-white mb-1">Pemeriksaan USG 4D Real-Time</h5>
                <p class="small text-white-50 mb-0"><i class="bi bi-arrows-angle-expand me-1"></i> Klik untuk memperbesar</p>
              </div>
            </div>
          </div>

          <div class="col-md-6 col-lg-4 gallery-grid-item" data-category="spa">
            <div class="gallery-item" data-bs-toggle="modal" data-bs-target="#modalLightbox" data-img="<?php echo base_url('assets/images/service_babyspa.png'); ?>" data-title="Baby Spa & Hydrotherapy">
              <img src="<?php echo base_url('assets/images/service_babyspa.png'); ?>" alt="Baby Spa">
              <div class="gallery-overlay">
                <span class="badge bg-warning text-dark mb-2 align-self-start fw-bold"><i class="bi bi-tag-fill me-1"></i> BABY SPA</span>
                <h5 class="fw-bold text-white mb-1">Sesi Hydrotherapy & Pijat Bayi</h5>
                <p class="small text-white-50 mb-0"><i class="bi bi-arrows-angle-expand me-1"></i> Klik untuk memperbesar</p>
              </div>
            </div>
          </div>

          <div class="col-md-6 col-lg-4 gallery-grid-item" data-category="senam">
            <div class="gallery-item" data-bs-toggle="modal" data-bs-target="#modalLightbox" data-img="<?php echo base_url('assets/images/service_prenatal_yoga.png'); ?>" data-title="Kelas Prenatal Yoga Ibu Hamil">
              <img src="<?php echo base_url('assets/images/service_prenatal_yoga.png'); ?>" alt="Senam Hamil">
              <div class="gallery-overlay">
                <span class="badge bg-warning text-dark mb-2 align-self-start fw-bold"><i class="bi bi-tag-fill me-1"></i> SENAM HAMIL</span>
                <h5 class="fw-bold text-white mb-1">Kelas Prenatal Yoga Terbimbing</h5>
                <p class="small text-white-50 mb-0"><i class="bi bi-arrows-angle-expand me-1"></i> Klik untuk memperbesar</p>
              </div>
            </div>
          </div>

          <div class="col-md-6 col-lg-4 gallery-grid-item" data-category="fasilitas">
            <div class="gallery-item" data-bs-toggle="modal" data-bs-target="#modalLightbox" data-img="<?php echo base_url('assets/images/room_vip.png'); ?>" data-title="Kamar Perawatan VIP Ibu & Anak">
              <img src="<?php echo base_url('assets/images/room_vip.png'); ?>" alt="Kamar VIP">
              <div class="gallery-overlay">
                <span class="badge bg-warning text-dark mb-2 align-self-start fw-bold"><i class="bi bi-tag-fill me-1"></i> FASILITAS</span>
                <h5 class="fw-bold text-white mb-1">Kamar Perawatan Rawat Inap VIP</h5>
                <p class="small text-white-50 mb-0"><i class="bi bi-arrows-angle-expand me-1"></i> Klik untuk memperbesar</p>
              </div>
            </div>
          </div>
        <?php endif; ?>
      </div>

      <!-- Callout Banner -->
      <div class="emergency-banner mt-5 text-center d-flex flex-column align-items-center justify-content-center p-5">
        <span class="badge bg-warning text-dark fw-bold mb-3 px-3 py-2"><i class="bi bi-camera-fill me-1"></i> RSIA PUTI BUNGSU</span>
        <h3 class="fw-bold text-white mb-2">Ingin Informasi Layanan Lebih Lanjut?</h3>
        <p class="text-white-50 mb-4" style="max-width: 600px;">
          Konsultasikan kebutuhan perawatan kesehatan kebidanan & anak Anda secara langsung bersama tim medis profesional kami.
        </p>
        <div class="d-flex flex-wrap gap-3 justify-content-center">
          <button class="btn btn-light btn-lg rounded-pill fw-bold text-primary px-5 py-3 shadow-sm" data-bs-toggle="modal" data-bs-target="#modalRegistration">
            <i class="bi bi-calendar2-check-fill me-2 text-primary"></i> Buat Janji Dokter Online
          </button>
        </div>
      </div>

    </div>
  </section>

  <!-- Lightbox Modal Window -->
  <div class="modal fade" id="modalLightbox" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
      <div class="modal-content bg-dark border-0 rounded-4 overflow-hidden shadow-lg">
        <div class="modal-header border-0 bg-transparent text-white p-3">
          <h5 id="lightboxTitle" class="modal-title fw-bold text-white fs-6"></h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body p-0 text-center bg-black position-relative">
          <img src="" id="lightboxImg" class="img-fluid" alt="Preview Foto Dokumentasi" style="max-height: 80vh; width: 100%; object-fit: contain;">
        </div>
      </div>
    </div>
  </div>
