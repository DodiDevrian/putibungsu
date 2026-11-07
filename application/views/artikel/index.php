  <!-- Subpage Header Banner -->
  <section class="subpage-header fade-section">
    <div class="container">
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb breadcrumb-custom">
          <li class="breadcrumb-item"><a href="<?php echo site_url(); ?>">Beranda</a></li>
          <li class="breadcrumb-item active" aria-current="page">Artikel & Edukasi Kesehatan</li>
        </ol>
      </nav>
      <h1 class="fw-bold display-5 text-primary-dark">Artikel & Edukasi Kesehatan</h1>
      <p class="text-muted lead mb-0" style="max-width: 680px;">
        Pusat informasi kesehatan terpercaya, tips kehamilan, panduan tumbuh kembang buah hati, dan berita kegiatan dari tim medis RSIA PUTI BUNGSU.
      </p>
    </div>
  </section>

  <!-- Filter & Search Section -->
  <section class="py-4 bg-white border-bottom sticky-top fade-section" style="top: 70px; z-index: 1020; backdrop-filter: blur(10px);">
    <div class="container">
      <div class="row g-3 align-items-center justify-content-between">
        
        <!-- Category Filter Pills -->
        <div class="col-lg-8">
          <div class="d-flex flex-wrap gap-2 align-items-center">
            <span class="small fw-bold text-muted me-1 d-none d-sm-inline"><i class="bi bi-funnel-fill"></i> Kategori:</span>
            <a href="<?php echo site_url('artikel' . (!empty($search) ? '?cari=' . urlencode($search) : '')); ?>" 
               class="badge rounded-pill text-decoration-none px-3 py-2 <?php echo empty($category_slug) ? 'bg-primary text-white shadow-sm' : 'bg-light text-secondary border'; ?>">
              Semua Artikel
            </a>
            <?php if (!empty($categories)): ?>
              <?php foreach ($categories as $cat): ?>
                <a href="<?php echo site_url('artikel?kategori=' . urlencode($cat['slug']) . (!empty($search) ? '&cari=' . urlencode($search) : '')); ?>" 
                   class="badge rounded-pill text-decoration-none px-3 py-2 <?php echo ($category_slug === $cat['slug']) ? 'bg-primary text-white shadow-sm' : 'bg-light text-secondary border'; ?>">
                  <?php echo html_escape($cat['name']); ?>
                  <?php if (!empty($cat['article_count'])): ?>
                    <span class="badge rounded-pill bg-white text-primary ms-1 px-1.5 py-0.5"><?php echo $cat['article_count']; ?></span>
                  <?php endif; ?>
                </a>
              <?php endforeach; ?>
            <?php endif; ?>
          </div>
        </div>

        <!-- Search Input -->
        <div class="col-lg-4">
          <form action="<?php echo site_url('artikel'); ?>" method="get" class="search-form d-flex">
            <?php if (!empty($category_slug)): ?>
              <input type="hidden" name="kategori" value="<?php echo html_escape($category_slug); ?>">
            <?php endif; ?>
            <div class="input-group">
              <span class="input-group-text bg-light border-end-0 text-muted"><i class="bi bi-search"></i></span>
              <input type="text" name="cari" class="form-control bg-light border-start-0" placeholder="Cari artikel kesehatan..." value="<?php echo html_escape($search); ?>">
              <button class="btn btn-primary" type="submit">Cari</button>
            </div>
          </form>
        </div>

      </div>
    </div>
  </section>

  <!-- Article Grid & Content Section -->
  <section class="py-5 fade-section">
    <div class="container">
      
      <!-- Current Filter Summary (if any) -->
      <?php if (!empty($search) || !empty($current_category)): ?>
        <div class="alert alert-light border rounded-4 d-flex align-items-center justify-content-between p-3 mb-4 shadow-sm">
          <div class="d-flex align-items-center gap-2">
            <i class="bi bi-info-circle-fill text-primary fs-5"></i>
            <div>
              Menampilkan hasil untuk:
              <?php if (!empty($current_category)): ?>
                <strong class="text-primary">Kategori: <?php echo html_escape($current_category['name']); ?></strong>
              <?php endif; ?>
              <?php if (!empty($search)): ?>
                <?php echo !empty($current_category) ? ' dan ' : ''; ?>kata kunci <strong class="text-primary">"<?php echo html_escape($search); ?>"</strong>
              <?php endif; ?>
              <span class="badge bg-secondary ms-2"><?php echo $total_articles; ?> artikel ditemukan</span>
            </div>
          </div>
          <a href="<?php echo site_url('artikel'); ?>" class="btn btn-sm btn-outline-secondary rounded-pill px-3">
            <i class="bi bi-x-circle me-1"></i> Reset
          </a>
        </div>
      <?php endif; ?>

      <?php if (!empty($articles)): ?>
        <div class="row g-4">
          <?php foreach ($articles as $art): ?>
            <div class="col-md-6 col-lg-4">
              <article class="custom-card article-card h-100 d-flex flex-column">
                <div class="card-img-wrapper position-relative overflow-hidden">
                  <a href="<?php echo site_url('artikel/' . $art['slug']); ?>" class="d-block">
                    <img src="<?php echo base_url($art['cover_image']); ?>" 
                         alt="<?php echo html_escape($art['cover_alt'] ?: $art['title']); ?>" 
                         class="article-card-img" 
                         loading="lazy">
                  </a>
                  <?php if (!empty($art['category_name'])): ?>
                    <a href="<?php echo site_url('artikel?kategori=' . urlencode($art['category_slug'])); ?>" 
                       class="position-absolute top-3 start-3 badge bg-primary text-white rounded-pill px-3 py-1.5 shadow-sm text-decoration-none fw-semibold">
                      <?php echo html_escape($art['category_name']); ?>
                    </a>
                  <?php endif; ?>
                </div>

                <div class="card-body-custom d-flex flex-column flex-grow-1 p-4">
                  <!-- Meta Info -->
                  <div class="d-flex align-items-center gap-3 small text-muted mb-2.5">
                    <span><i class="bi bi-calendar3 me-1 text-primary"></i> <?php echo date('d M Y', strtotime($art['published_at'] ?: $art['created_at'])); ?></span>
                    <?php if (!empty($art['author_name'])): ?>
                      <span><i class="bi bi-person me-1 text-primary"></i> <?php echo html_escape($art['author_name']); ?></span>
                    <?php endif; ?>
                  </div>

                  <!-- Title -->
                  <h3 class="fs-5 fw-bold mb-2.5 line-clamp-2">
                    <a href="<?php echo site_url('artikel/' . $art['slug']); ?>" class="text-dark text-decoration-none article-title-link">
                      <?php echo html_escape($art['title']); ?>
                    </a>
                  </h3>

                  <!-- Excerpt -->
                  <p class="text-secondary small mb-4 flex-grow-1 line-clamp-3">
                    <?php echo html_escape($art['excerpt']); ?>
                  </p>

                  <!-- Card Action Footer -->
                  <div class="pt-3 border-top mt-auto d-flex align-items-center justify-content-between">
                    <span class="small text-muted">
                      <i class="bi bi-clock me-1"></i> <?php echo estimate_reading_time($art['content_markdown']); ?> mnt baca
                    </span>
                    <a href="<?php echo site_url('artikel/' . $art['slug']); ?>" class="btn btn-sm btn-outline-custom">
                      Baca Selengkapnya <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                  </div>
                </div>
              </article>
            </div>
          <?php endforeach; ?>
        </div>

        <!-- Pagination -->
        <?php if ($total_pages > 1): ?>
          <nav aria-label="Page navigation" class="mt-5">
            <ul class="pagination justify-content-center gap-1">
              <?php if ($current_page > 1): ?>
                <li class="page-item">
                  <a class="page-link rounded-pill px-3" href="<?php echo site_url('artikel?page=' . ($current_page - 1) . (!empty($category_slug) ? '&kategori=' . urlencode($category_slug) : '') . (!empty($search) ? '&cari=' . urlencode($search) : '')); ?>">
                    <i class="bi bi-chevron-left me-1"></i> Sebelumnya
                  </a>
                </li>
              <?php endif; ?>

              <?php for ($p = 1; $p <= $total_pages; $p++): ?>
                <li class="page-item <?php echo ($p === $current_page) ? 'active' : ''; ?>">
                  <a class="page-link rounded-circle mx-1 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;" href="<?php echo site_url('artikel?page=' . $p . (!empty($category_slug) ? '&kategori=' . urlencode($category_slug) : '') . (!empty($search) ? '&cari=' . urlencode($search) : '')); ?>">
                    <?php echo $p; ?>
                  </a>
                </li>
              <?php endfor; ?>

              <?php if ($current_page < $total_pages): ?>
                <li class="page-item">
                  <a class="page-link rounded-pill px-3" href="<?php echo site_url('artikel?page=' . ($current_page + 1) . (!empty($category_slug) ? '&kategori=' . urlencode($category_slug) : '') . (!empty($search) ? '&cari=' . urlencode($search) : '')); ?>">
                    Berikutnya <i class="bi bi-chevron-right ms-1"></i>
                  </a>
                </li>
              <?php endif; ?>
            </ul>
          </nav>
        <?php endif; ?>

      <?php else: ?>
        <!-- Empty State -->
        <div class="text-center py-5">
          <div class="empty-state-icon bg-light rounded-circle mx-auto d-flex align-items-center justify-content-center mb-3" style="width: 90px; height: 90px;">
            <i class="bi bi-journal-x fs-1 text-muted"></i>
          </div>
          <h4 class="fw-bold text-dark">Belum Ada Artikel Ditemukan</h4>
          <p class="text-muted" style="max-width: 480px; margin: 0 auto 1.5rem;">
            Tidak ditemukan artikel yang sesuai dengan filter atau kata kunci pencarian Anda. Silakan coba kata kunci lain atau lihat seluruh artikel kami.
          </p>
          <a href="<?php echo site_url('artikel'); ?>" class="btn btn-primary-custom">
            <i class="bi bi-arrow-repeat me-1"></i> Tampilkan Semua Artikel
          </a>
        </div>
      <?php endif; ?>

      <!-- Newsletter / Consultation Callout -->
      <div class="emergency-banner mt-5 d-flex flex-column flex-lg-row align-items-center justify-content-between p-4 p-lg-5 gap-4">
        <div>
          <span class="badge bg-warning text-dark fw-bold mb-2"><i class="bi bi-chat-heart-fill me-1"></i> Konsultasi Dokter</span>
          <h3 class="fw-bold text-white mb-1">Punya Pertanyaan Seputar Kesehatan Ibu & Bayi?</h3>
          <p class="text-white-50 mb-0">Tim dokter spesialis kebidanan dan spesialis anak RSIA PUTI BUNGSU siap memberikan konsultasi terbaik.</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
          <a href="<?php echo site_url('jadwal-dokter'); ?>" class="btn btn-light rounded-pill px-4 fw-bold text-primary">
            <i class="bi bi-calendar-event me-2"></i> Jadwal Dokter
          </a>
          <a href="https://wa.me/6281234567890?text=Halo%20RSIA%20Puti%20Bungsu,%20saya%20ingin%20konsultasi%20kesehatan" target="_blank" class="btn btn-success rounded-pill px-4 fw-bold">
            <i class="bi bi-whatsapp me-2"></i> Chat Dokter via WA
          </a>
        </div>
      </div>

    </div>
  </section>

