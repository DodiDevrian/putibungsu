  <!-- Subpage Header Banner -->
  <section class="subpage-header article-list-header fade-section">
    <div class="container">
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb breadcrumb-custom">
          <li class="breadcrumb-item"><a href="<?php echo site_url(); ?>">Beranda</a></li>
          <li class="breadcrumb-item active" aria-current="page">Artikel & Edukasi Kesehatan</li>
        </ol>
      </nav>
      <h1 class="fw-bold display-5 text-primary-dark article-page-title">Artikel & Edukasi Kesehatan</h1>
      <p class="text-muted lead mb-0 article-page-subtitle" style="max-width: 680px;">
        Pusat informasi kesehatan terpercaya, tips kehamilan, panduan tumbuh kembang buah hati, dan berita kegiatan dari tim medis RSIA PUTI BUNGSU.
      </p>
    </div>
  </section>

  <!-- Filter & Search Section -->
  <section class="py-3 py-lg-4 bg-white border-bottom article-filter-bar fade-section">
    <div class="container">
      <div class="row g-2 g-lg-3 align-items-center justify-content-between">
        
        <!-- Search Input (First on mobile for quick access, right column on desktop) -->
        <div class="col-12 col-lg-4 order-1 order-lg-2">
          <form action="<?php echo site_url('artikel'); ?>" method="get" class="search-form d-flex">
            <?php if (!empty($category_slug)): ?>
              <input type="hidden" name="kategori" value="<?php echo html_escape($category_slug); ?>">
            <?php endif; ?>
            <div class="input-group article-search-group">
              <span class="input-group-text bg-light border-end-0 text-muted"><i class="bi bi-search"></i></span>
              <input type="text" name="cari" class="form-control bg-light border-start-0" placeholder="Cari artikel kesehatan..." value="<?php echo html_escape($search); ?>">
              <?php if (!empty($search)): ?>
                <a href="<?php echo site_url('artikel' . (!empty($category_slug) ? '?kategori=' . urlencode($category_slug) : '')); ?>" class="btn btn-light border-top border-bottom text-muted px-2" title="Hapus pencarian" aria-label="Hapus pencarian">
                  <i class="bi bi-x-lg"></i>
                </a>
              <?php endif; ?>
              <button class="btn btn-primary px-3 fw-semibold" type="submit">Cari</button>
            </div>
          </form>
        </div>

        <!-- Category Filter Pills (Horizontal swipe on mobile, wrapped on desktop) -->
        <div class="col-12 col-lg-8 order-2 order-lg-1">
          <div class="article-category-scroll d-flex align-items-center gap-2">
            <span class="small fw-bold text-muted me-1 d-none d-lg-inline flex-shrink-0"><i class="bi bi-funnel-fill"></i> Kategori:</span>
            <a href="<?php echo site_url('artikel' . (!empty($search) ? '?cari=' . urlencode($search) : '')); ?>" 
               class="article-cat-pill badge rounded-pill text-decoration-none <?php echo empty($category_slug) ? 'bg-primary text-white shadow-sm' : 'bg-light text-secondary border'; ?>">
              Semua Artikel
            </a>
            <?php if (!empty($categories)): ?>
              <?php foreach ($categories as $cat): ?>
                <a href="<?php echo site_url('artikel?kategori=' . urlencode($cat['slug']) . (!empty($search) ? '&cari=' . urlencode($search) : '')); ?>" 
                   class="article-cat-pill badge rounded-pill text-decoration-none <?php echo ($category_slug === $cat['slug']) ? 'bg-primary text-white shadow-sm' : 'bg-light text-secondary border'; ?>">
                  <span><?php echo html_escape($cat['name']); ?></span>
                  <?php if (!empty($cat['article_count'])): ?>
                    <span class="article-cat-count badge rounded-pill <?php echo ($category_slug === $cat['slug']) ? 'bg-white text-primary' : 'bg-white text-secondary border'; ?> ms-1"><?php echo $cat['article_count']; ?></span>
                  <?php endif; ?>
                </a>
              <?php endforeach; ?>
            <?php endif; ?>
          </div>
        </div>

      </div>
    </div>
  </section>

  <!-- Article Grid & Content Section -->
  <section class="py-4 py-md-5 fade-section">
    <div class="container">
      
      <!-- Current Filter Summary (if any) -->
      <?php if (!empty($search) || !empty($current_category)): ?>
        <div class="alert alert-light border rounded-4 d-flex flex-column flex-sm-row align-items-stretch align-items-sm-center justify-content-between gap-2 p-3 mb-4 shadow-sm">
          <div class="d-flex align-items-start align-items-sm-center gap-2 small">
            <i class="bi bi-info-circle-fill text-primary fs-5 flex-shrink-0 mt-1 mt-sm-0"></i>
            <div class="lh-base">
              Menampilkan hasil untuk
              <?php if (!empty($current_category)): ?>
                <strong class="text-primary">Kategori: <?php echo html_escape($current_category['name']); ?></strong>
              <?php endif; ?>
              <?php if (!empty($search)): ?>
                <?php echo !empty($current_category) ? ' dan ' : ''; ?>kata kunci <strong class="text-primary">"<?php echo html_escape($search); ?>"</strong>
              <?php endif; ?>
              <span class="badge bg-secondary ms-1"><?php echo $total_articles; ?> artikel</span>
            </div>
          </div>
          <a href="<?php echo site_url('artikel'); ?>" class="btn btn-sm btn-outline-secondary rounded-pill px-3 align-self-start align-self-sm-center flex-shrink-0">
            <i class="bi bi-x-circle me-1"></i> Reset Filter
          </a>
        </div>
      <?php endif; ?>

      <?php if (!empty($articles)): ?>
        <div class="row g-3 g-md-4">
          <?php foreach ($articles as $art): ?>
            <div class="col-12 col-md-6 col-lg-4">
              <article class="custom-card article-card h-100 d-flex flex-column">
                <div class="card-img-wrapper article-card-media position-relative overflow-hidden">
                  <a href="<?php echo site_url('artikel/' . $art['slug']); ?>" class="d-block">
                    <img src="<?php echo base_url($art['cover_image']); ?>" 
                         alt="<?php echo html_escape($art['cover_alt'] ?: $art['title']); ?>" 
                         class="article-card-img" 
                         loading="lazy">
                  </a>
                  <?php if (!empty($art['category_name'])): ?>
                    <a href="<?php echo site_url('artikel?kategori=' . urlencode($art['category_slug'])); ?>" 
                       class="position-absolute top-0 start-0 m-3 badge bg-primary text-white rounded-pill px-3 py-1 shadow-sm text-decoration-none fw-semibold article-card-badge">
                      <?php echo html_escape($art['category_name']); ?>
                    </a>
                  <?php endif; ?>
                </div>

                <div class="card-body-custom article-card-body d-flex flex-column flex-grow-1">
                  <!-- Meta Info -->
                  <div class="article-card-meta d-flex flex-wrap align-items-center text-muted mb-2">
                    <span class="text-nowrap"><i class="bi bi-calendar3 me-1 text-primary"></i><?php echo date('d M Y', strtotime($art['published_at'] ?: $art['created_at'])); ?></span>
                    <?php if (!empty($art['author_name'])): ?>
                      <span class="article-meta-dot">&bull;</span>
                      <span class="text-truncate" style="max-width: 190px;"><i class="bi bi-person me-1 text-primary"></i><?php echo html_escape($art['author_name']); ?></span>
                    <?php endif; ?>
                  </div>

                  <!-- Title -->
                  <h3 class="article-card-title fw-bold mb-2 line-clamp-2">
                    <a href="<?php echo site_url('artikel/' . $art['slug']); ?>" class="text-dark text-decoration-none article-title-link">
                      <?php echo html_escape($art['title']); ?>
                    </a>
                  </h3>

                  <!-- Excerpt -->
                  <p class="text-secondary small mb-3 flex-grow-1 line-clamp-3 article-card-excerpt">
                    <?php echo html_escape($art['excerpt']); ?>
                  </p>

                  <!-- Card Action Footer -->
                  <div class="pt-3 border-top mt-auto d-flex align-items-center justify-content-between gap-2 flex-wrap">
                    <span class="small text-muted text-nowrap">
                      <i class="bi bi-clock me-1 text-primary"></i><?php echo estimate_reading_time($art['content_markdown']); ?> mnt baca
                    </span>
                    <a href="<?php echo site_url('artikel/' . $art['slug']); ?>" class="btn btn-sm btn-outline-custom rounded-pill px-3">
                      Baca Artikel <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                  </div>
                </div>
              </article>
            </div>
          <?php endforeach; ?>
        </div>

        <!-- Pagination -->
        <?php if ($total_pages > 1): ?>
          <nav aria-label="Page navigation" class="mt-4 mt-md-5">
            <ul class="pagination justify-content-center flex-wrap gap-1 mb-0">
              <?php if ($current_page > 1): ?>
                <li class="page-item">
                  <a class="page-link rounded-pill px-3" href="<?php echo site_url('artikel?page=' . ($current_page - 1) . (!empty($category_slug) ? '&kategori=' . urlencode($category_slug) : '') . (!empty($search) ? '&cari=' . urlencode($search) : '')); ?>">
                    <i class="bi bi-chevron-left me-1"></i> <span class="d-none d-sm-inline">Sebelumnya</span>
                  </a>
                </li>
              <?php endif; ?>

              <?php for ($p = 1; $p <= $total_pages; $p++): ?>
                <li class="page-item <?php echo ($p === $current_page) ? 'active' : ''; ?>">
                  <a class="page-link rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;" href="<?php echo site_url('artikel?page=' . $p . (!empty($category_slug) ? '&kategori=' . urlencode($category_slug) : '') . (!empty($search) ? '&cari=' . urlencode($search) : '')); ?>">
                    <?php echo $p; ?>
                  </a>
                </li>
              <?php endfor; ?>

              <?php if ($current_page < $total_pages): ?>
                <li class="page-item">
                  <a class="page-link rounded-pill px-3" href="<?php echo site_url('artikel?page=' . ($current_page + 1) . (!empty($category_slug) ? '&kategori=' . urlencode($category_slug) : '') . (!empty($search) ? '&cari=' . urlencode($search) : '')); ?>">
                    <span class="d-none d-sm-inline">Berikutnya</span> <i class="bi bi-chevron-right ms-1"></i>
                  </a>
                </li>
              <?php endif; ?>
            </ul>
          </nav>
        <?php endif; ?>

      <?php else: ?>
        <!-- Empty State -->
        <div class="text-center py-5">
          <div class="empty-state-icon bg-light rounded-circle mx-auto d-flex align-items-center justify-content-center mb-3" style="width: 84px; height: 84px;">
            <i class="bi bi-journal-x fs-1 text-muted"></i>
          </div>
          <h4 class="fw-bold text-dark fs-5">Belum Ada Artikel Ditemukan</h4>
          <p class="text-muted small" style="max-width: 460px; margin: 0 auto 1.5rem;">
            Tidak ditemukan artikel yang sesuai dengan filter atau kata kunci pencarian Anda. Silakan coba kata kunci lain atau lihat seluruh artikel kami.
          </p>
          <a href="<?php echo site_url('artikel'); ?>" class="btn btn-primary-custom rounded-pill px-4">
            <i class="bi bi-arrow-repeat me-1"></i> Tampilkan Semua Artikel
          </a>
        </div>
      <?php endif; ?>

      <!-- Consultation Callout -->
      <div class="emergency-banner mt-4 mt-md-5 d-flex flex-column flex-lg-row align-items-start align-items-lg-center justify-content-between p-4 p-lg-5 gap-3 gap-lg-4">
        <div>
          <span class="badge bg-warning text-dark fw-bold mb-2"><i class="bi bi-chat-heart-fill me-1"></i> Konsultasi Dokter</span>
          <h3 class="fw-bold text-white mb-1 fs-4">Punya Pertanyaan Seputar Kesehatan Ibu & Bayi?</h3>
          <p class="text-white-50 mb-0 small">Tim dokter spesialis kebidanan dan spesialis anak RSIA PUTI BUNGSU siap memberikan konsultasi terbaik.</p>
        </div>
        <div class="d-flex flex-column flex-sm-row gap-2 article-cta-actions">
          <a href="<?php echo site_url('jadwal-dokter'); ?>" class="btn btn-light rounded-pill px-4 py-2 fw-bold text-primary justify-content-center d-inline-flex align-items-center">
            <i class="bi bi-calendar-event me-2"></i> Jadwal Dokter
          </a>
          <a href="https://wa.me/6281234567890?text=Halo%20RSIA%20Puti%20Bungsu,%20saya%20ingin%20konsultasi%20kesehatan" target="_blank" class="btn btn-success rounded-pill px-4 py-2 fw-bold justify-content-center d-inline-flex align-items-center">
            <i class="bi bi-whatsapp me-2"></i> Chat Dokter via WA
          </a>
        </div>
      </div>

    </div>
  </section>

