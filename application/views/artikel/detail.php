  <!-- Preview Notice for Admin if Draft -->
  <?php if (!empty($is_preview)): ?>
    <div class="bg-warning text-dark py-2.5 px-3 text-center fw-bold shadow-sm sticky-top" style="z-index: 1040; top: 0;">
      <i class="bi bi-eye-fill me-1"></i> MODE PRATINJAU ARTIKEL (Status: <span class="badge bg-dark text-white"><?php echo strtoupper($article['status']); ?></span>) &bull; Artikel ini hanya dapat dilihat oleh Admin yang telah terautentikasi.
    </div>
  <?php endif; ?>

  <!-- Breadcrumbs & Header Section -->
  <section class="subpage-header pb-4 fade-section">
    <div class="container">
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb breadcrumb-custom">
          <li class="breadcrumb-item"><a href="<?php echo site_url(); ?>">Beranda</a></li>
          <li class="breadcrumb-item"><a href="<?php echo site_url('artikel'); ?>">Artikel & Edukasi</a></li>
          <?php if (!empty($article['category_name'])): ?>
            <li class="breadcrumb-item"><a href="<?php echo site_url('artikel?kategori=' . urlencode($article['category_slug'])); ?>"><?php echo html_escape($article['category_name']); ?></a></li>
          <?php endif; ?>
          <li class="breadcrumb-item active text-truncate" aria-current="page" style="max-width: 280px;"><?php echo html_escape($article['title']); ?></li>
        </ol>
      </nav>

      <div class="row">
        <div class="col-lg-9">
          <?php if (!empty($article['category_name'])): ?>
            <a href="<?php echo site_url('artikel?kategori=' . urlencode($article['category_slug'])); ?>" class="badge bg-primary text-white text-decoration-none rounded-pill px-3 py-1.5 mb-3 fw-semibold">
              <i class="bi bi-tag-fill me-1"></i> <?php echo html_escape($article['category_name']); ?>
            </a>
          <?php endif; ?>

          <h1 class="fw-extrabold display-6 text-primary-dark mb-3 lh-sm">
            <?php echo html_escape($article['title']); ?>
          </h1>

          <div class="d-flex flex-wrap align-items-center gap-3 text-muted small pb-2">
            <div class="d-flex align-items-center gap-1.5">
              <i class="bi bi-person-circle text-primary fs-6"></i>
              <span class="fw-semibold text-dark"><?php echo html_escape($article['author_name'] ?: 'Tim Medis RSIA Puti Bungsu'); ?></span>
            </div>
            <span>&bull;</span>
            <div>
              <i class="bi bi-calendar3 text-primary me-1"></i>
              <?php echo date('d F Y', strtotime($article['published_at'] ?: $article['created_at'])); ?>
            </div>
            <span>&bull;</span>
            <div>
              <i class="bi bi-clock-history text-primary me-1"></i>
              Estimasi <?php echo $reading_time; ?> menit baca
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Article Body & Sidebar Section -->
  <section class="py-5 bg-white fade-section">
    <div class="container">
      <div class="row g-5">
        
        <!-- Main Article Content Column -->
        <div class="col-lg-8">
          <article class="article-content-wrapper">
            
            <!-- Featured Cover Image -->
            <?php if (!empty($article['cover_image'])): ?>
              <div class="article-featured-image-wrapper mb-4 rounded-4 overflow-hidden shadow-sm">
                <img src="<?php echo base_url($article['cover_image']); ?>" 
                     alt="<?php echo html_escape($article['cover_alt'] ?: $article['title']); ?>" 
                     class="img-fluid w-100 article-hero-img">
                <?php if (!empty($article['cover_alt'])): ?>
                  <div class="p-2 bg-light text-muted small text-center border-top">
                    <i class="bi bi-camera me-1"></i> <?php echo html_escape($article['cover_alt']); ?>
                  </div>
                <?php endif; ?>
              </div>
            <?php endif; ?>

            <!-- Article Excerpt Highlight Box -->
            <?php if (!empty($article['excerpt'])): ?>
              <div class="article-lead-box p-3.5 mb-4 rounded-3 border-start border-4 border-primary bg-soft-primary">
                <p class="lead mb-0 text-dark fw-medium" style="font-size: 1.08rem;">
                  <?php echo nl2br(html_escape($article['excerpt'])); ?>
                </p>
              </div>
            <?php endif; ?>

            <!-- Rendered Rich Text / Markdown Content -->
            <div class="article-body-text fs-6 lh-lg text-secondary">
              <?php echo $article_html; ?>
            </div>

            <!-- Medical Disclaimer Box -->
            <div class="alert alert-light border rounded-4 p-4 mt-5 d-flex gap-3 align-items-start shadow-sm" style="background-color: #fafbfc;">
              <div class="text-primary fs-3">
                <i class="bi bi-info-circle-fill"></i>
              </div>
              <div class="small text-muted">
                <strong class="text-dark d-block mb-1">Catatan Medis & Edukasi:</strong>
                Informasi dalam artikel ini dipublikasikan semata-mata untuk tujuan edukasi kesehatan dan tidak dimaksudkan untuk menggantikan diagnosis, pemeriksaan medis langsung, maupun rencana perawatan dari dokter spesialis Anda. Apabila Anda atau si kecil mengalami gejala atau kondisi kesehatan tertentu, segeralah berkonsultasi langsung ke poliklinik atau IGD RSIA PUTI BUNGSU.
              </div>
            </div>

            <!-- Social Share & Tags Section -->
            <div class="article-share-section pt-4 mt-4 border-top d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-3">
              <div class="fw-bold text-dark d-flex align-items-center gap-2">
                <i class="bi bi-share-fill text-primary"></i> Bagikan Artikel Ini:
              </div>
              <div class="d-flex align-items-center gap-2">
                <!-- WhatsApp -->
                <a href="https://api.whatsapp.com/send?text=<?php echo urlencode($article['title'] . ' ' . current_url()); ?>" 
                   target="_blank" 
                   class="btn btn-sm btn-success rounded-pill px-3 py-1.5 d-inline-flex align-items-center gap-1.5" 
                   title="Bagikan ke WhatsApp">
                  <i class="bi bi-whatsapp"></i> WhatsApp
                </a>
                <!-- Facebook -->
                <a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo urlencode(current_url()); ?>" 
                   target="_blank" 
                   class="btn btn-sm btn-outline-primary rounded-pill px-3 py-1.5 d-inline-flex align-items-center gap-1.5" 
                   title="Bagikan ke Facebook">
                  <i class="bi bi-facebook"></i> Facebook
                </a>
                <!-- Copy Link Button -->
                <button type="button" 
                        class="btn btn-sm btn-light border rounded-pill px-3 py-1.5 d-inline-flex align-items-center gap-1.5" 
                        id="btnCopyArticleUrl" 
                        data-url="<?php echo current_url(); ?>" 
                        title="Salin Tautan">
                  <i class="bi bi-link-45deg"></i> <span id="copyUrlText">Salin Tautan</span>
                </button>
              </div>
            </div>

            <!-- Author Card Box -->
            <div class="author-bio-card p-4 rounded-4 mt-4 bg-light border d-flex gap-3 align-items-center">
              <div class="author-avatar-wrapper rounded-circle bg-white shadow-sm p-1 flex-shrink-0" style="width: 64px; height: 64px;">
                <img src="<?php echo base_url('assets/logo/favicon.png'); ?>" alt="RSIA Puti Bungsu" class="img-fluid rounded-circle">
              </div>
              <div>
                <div class="text-muted small">Ditulis / Ditinjau Oleh:</div>
                <h5 class="fw-bold text-primary mb-1"><?php echo html_escape($article['author_name'] ?: 'Tim Medis RSIA Puti Bungsu'); ?></h5>
                <p class="small text-secondary mb-0">
                  Rumah Sakit Ibu dan Anak PUTI BUNGSU berkomitmen menghadirkan informasi kesehatan terkini, kredibel, dan berorientasi pada keselamatan serta kenyamanan pasien.
                </p>
              </div>
            </div>

          </article>
        </div>

        <!-- Sidebar Column -->
        <div class="col-lg-4">
          <aside class="article-sidebar sticky-top" style="top: 100px;">
            
            <!-- Quick Booking Callout -->
            <div class="card border-0 shadow-sm rounded-4 p-4 mb-4 text-white" style="background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-dark) 100%);">
              <span class="badge bg-warning text-dark fw-bold mb-2 align-self-start"><i class="bi bi-calendar-check-fill me-1"></i> KONSULTASI DOKTER</span>
              <h4 class="fw-bold mb-2">Jadwalkan Kunjungan Anda</h4>
              <p class="small text-white-50 mb-3">
                Daftar mudah dan cepat tanpa antre untuk pemeriksaan kandungan, USG 4D, atau imunisasi anak.
              </p>
              <div class="d-flex flex-column gap-2">
                <a href="<?php echo site_url('jadwal-dokter'); ?>" class="btn btn-light rounded-pill fw-bold text-primary btn-sm py-2">
                  <i class="bi bi-search me-1"></i> Cari Jadwal Dokter
                </a>
                <a href="https://wa.me/6281234567890?text=Halo%20RSIA%20Puti%20Bungsu,%20saya%20ingin%20mendaftar%20konsultasi" target="_blank" class="btn btn-success rounded-pill fw-bold btn-sm py-2">
                  <i class="bi bi-whatsapp me-1"></i> WhatsApp Pendaftaran
                </a>
              </div>
            </div>

            <!-- Categories Widget -->
            <div class="card border-0 shadow-sm rounded-4 p-4 mb-4 bg-white">
              <h5 class="fw-bold text-primary-dark mb-3 d-flex align-items-center gap-2">
                <i class="bi bi-folder2-open text-primary"></i> Kategori Artikel
              </h5>
              <div class="list-group list-group-flush">
                <?php if (!empty($categories)): ?>
                  <?php foreach ($categories as $cat): ?>
                    <a href="<?php echo site_url('artikel?kategori=' . urlencode($cat['slug'])); ?>" 
                       class="list-group-item list-group-item-action d-flex align-items-center justify-content-between px-0 py-2.5 border-light text-secondary <?php echo ($article['category_id'] == $cat['id']) ? 'fw-bold text-primary' : ''; ?>">
                      <span><i class="bi bi-chevron-right me-1 text-primary small"></i> <?php echo html_escape($cat['name']); ?></span>
                      <?php if (!empty($cat['article_count'])): ?>
                        <span class="badge bg-light text-primary rounded-pill"><?php echo $cat['article_count']; ?></span>
                      <?php endif; ?>
                    </a>
                  <?php endforeach; ?>
                <?php endif; ?>
              </div>
            </div>

            <!-- Recent Articles Widget -->
            <?php if (!empty($recent_articles)): ?>
              <div class="card border-0 shadow-sm rounded-4 p-4 mb-4 bg-white">
                <h5 class="fw-bold text-primary-dark mb-3 d-flex align-items-center gap-2">
                  <i class="bi bi-newspaper text-primary"></i> Artikel Terbaru
                </h5>
                <div class="d-flex flex-column gap-3">
                  <?php foreach ($recent_articles as $rec): ?>
                    <div class="d-flex gap-3 align-items-center">
                      <a href="<?php echo site_url('artikel/' . $rec['slug']); ?>" class="flex-shrink-0">
                        <img src="<?php echo base_url($rec['cover_image']); ?>" 
                             alt="<?php echo html_escape($rec['title']); ?>" 
                             class="rounded-3 object-fit-cover" 
                             style="width: 72px; height: 56px;">
                      </a>
                      <div class="overflow-hidden">
                        <h6 class="small fw-bold mb-1 line-clamp-2">
                          <a href="<?php echo site_url('artikel/' . $rec['slug']); ?>" class="text-dark text-decoration-none">
                            <?php echo html_escape($rec['title']); ?>
                          </a>
                        </h6>
                        <span class="text-muted" style="font-size: 0.75rem;">
                          <i class="bi bi-calendar3 me-1"></i> <?php echo date('d M Y', strtotime($rec['published_at'] ?: $rec['created_at'])); ?>
                        </span>
                      </div>
                    </div>
                  <?php endforeach; ?>
                </div>
              </div>
            <?php endif; ?>

          </aside>
        </div>

      </div>

      <!-- Related Articles Section -->
      <?php if (!empty($related_articles)): ?>
        <div class="related-articles-section pt-5 mt-5 border-top">
          <div class="section-header text-start mb-4">
            <span class="badge badge-custom mb-1"><i class="bi bi-stars"></i> Rekomendasi Terkait</span>
            <h3 class="section-title text-start mb-1">Artikel Terkait Lainnya</h3>
            <p class="text-muted small">Baca juga informasi seputar topik kesehatan serupa dari RSIA PUTI BUNGSU.</p>
          </div>

          <div class="row g-4">
            <?php foreach ($related_articles as $rel): ?>
              <div class="col-md-4">
                <div class="custom-card article-card h-100 d-flex flex-column">
                  <div class="card-img-wrapper">
                    <a href="<?php echo site_url('artikel/' . $rel['slug']); ?>">
                      <img src="<?php echo base_url($rel['cover_image']); ?>" 
                           alt="<?php echo html_escape($rel['title']); ?>" 
                           class="article-card-img" 
                           loading="lazy">
                    </a>
                  </div>
                  <div class="card-body-custom d-flex flex-column flex-grow-1 p-3.5">
                    <div class="small text-muted mb-2">
                      <i class="bi bi-calendar3 me-1 text-primary"></i> <?php echo date('d M Y', strtotime($rel['published_at'] ?: $rel['created_at'])); ?>
                    </div>
                    <h5 class="fw-bold mb-2 fs-6 line-clamp-2">
                      <a href="<?php echo site_url('artikel/' . $rel['slug']); ?>" class="text-dark text-decoration-none">
                        <?php echo html_escape($rel['title']); ?>
                      </a>
                    </h5>
                    <p class="text-muted small mb-3 flex-grow-1 line-clamp-2">
                      <?php echo html_escape($rel['excerpt']); ?>
                    </p>
                    <a href="<?php echo site_url('artikel/' . $rel['slug']); ?>" class="btn btn-sm btn-outline-custom mt-auto">
                      Baca Artikel <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                  </div>
                </div>
              </div>
            <?php endforeach; ?>
          </div>
        </div>
      <?php endif; ?>

    </div>
  </section>

  <!-- Script for Copy Link Toast -->
  <script>
    document.addEventListener('DOMContentLoaded', function() {
      const btnCopy = document.getElementById('btnCopyArticleUrl');
      const copyText = document.getElementById('copyUrlText');
      if (btnCopy) {
        btnCopy.addEventListener('click', function() {
          const url = this.getAttribute('data-url');
          if (navigator.clipboard) {
            navigator.clipboard.writeText(url).then(function() {
              copyText.textContent = 'Tersalin!';
              btnCopy.classList.remove('btn-light');
              btnCopy.classList.add('btn-success', 'text-white');
              setTimeout(function() {
                copyText.textContent = 'Salin Tautan';
                btnCopy.classList.remove('btn-success', 'text-white');
                btnCopy.classList.add('btn-light');
              }, 2500);
            });
          }
        });
      }
    });
  </script>

