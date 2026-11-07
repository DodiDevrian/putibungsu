<?php $this->view('admin/layouts/header'); ?>
<?php $this->view('admin/layouts/sidebar'); ?>
<main class="admin-content">
  <!-- Top Admin Header Bar -->
  <header class="admin-header d-flex flex-column flex-sm-row justify-content-between align-items-stretch align-items-sm-center gap-2">
    <div class="d-flex align-items-center gap-2">
      <button class="btn btn-outline-secondary btn-sm d-lg-none rounded-3 py-1 px-2 flex-shrink-0" id="adminSidebarToggle" aria-label="Toggle Menu">
        <i class="bi bi-list fs-5"></i>
      </button>
      <div class="overflow-hidden">
        <h4 class="fw-bold text-primary-dark mb-0 fs-5 fs-sm-4 text-truncate">Dashboard Ikhtisar CMS</h4>
        <p class="small text-muted mb-0 d-none d-sm-block">RSIA PUTI BUNGSU - Sistem Manajemen Konten & Layanan</p>
      </div>
    </div>
    <div class="d-flex align-items-center gap-2 align-self-start align-self-sm-center">
      <span class="badge bg-light text-dark px-3 py-2 border rounded-pill small">
        <i class="bi bi-shield-check me-1 text-success"></i> Status: Authorized Admin
      </span>
    </div>
  </header>

  <!-- Page Body Content -->
  <div class="admin-page-body">
    <?php if ($this->session->flashdata('success')): ?>
      <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-3 mb-4" role="alert">
        <i class="bi bi-check-circle-fill me-2"></i> <?php echo $this->session->flashdata('success'); ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
      </div>
    <?php endif; ?>

    <!-- Welcome Banner Card -->
    <div class="admin-welcome-card mb-4 position-relative">
      <div class="row align-items-center gy-4">
        
        <!-- Left Content Column -->
        <div class="col-lg-7 col-xl-8">
          <div class="pe-lg-2">
            <div class="d-inline-flex align-items-center gap-2 badge bg-white bg-opacity-20 text-black fw-bold mb-2.5 px-3 py-1.5 rounded-pill shadow-sm" style="font-size: 0.78rem;">
              <span class="admin-online-dot"></span> Admin Management Center &bull; RSIA PUTI BUNGSU
            </div>
            <h2 class="fw-extrabold text-white mb-2 fs-3 fs-md-2" style="letter-spacing: -0.02em;">
              Selamat Datang, <?php echo html_escape($this->session->userdata('admin_name') ?: 'Administrator'); ?>!
            </h2>
            <p class="mb-3.5 text-white text-opacity-75" style="max-width: 620px; font-size: 0.95rem; line-height: 1.65;">
              Sistem manajemen konten & publikasi resmi RSIA PUTI BUNGSU. Pantau operasional jadwal dokter, kelola fasilitas medis, dan terbitkan artikel edukasi kesehatan ibu & anak secara mudah dan terintegrasi.
            </p>
            <div class="d-flex flex-wrap gap-2 pt-1">
              <a href="<?php echo site_url('admin/article_add'); ?>" class="btn btn-warning rounded-pill btn-sm fw-bold px-3 py-2 text-dark shadow-sm d-inline-flex align-items-center gap-1.5">
                <i class="bi bi-file-earmark-plus-fill"></i>&nbsp;  Tulis Artikel Baru
              </a>
              <a href="<?php echo site_url('admin/doctors'); ?>" class="btn btn-light rounded-pill btn-sm fw-bold px-3 py-2 text-primary shadow-sm d-inline-flex align-items-center gap-1.5">
                <i class="bi bi-person-badge-fill"></i>&nbsp; Kelola Dokter & Jadwal
              </a>
              <a href="<?php echo site_url('admin/settings_about'); ?>" class="btn btn-outline-light rounded-pill btn-sm fw-semibold px-3 py-2 d-inline-flex align-items-center gap-1.5">
                <i class="bi bi-gear-fill"></i>&nbsp; Pengaturan Website
              </a>
              <a href="<?php echo site_url(); ?>" target="_blank" class="btn btn-outline-light rounded-pill btn-sm fw-semibold px-3 py-2 d-inline-flex align-items-center gap-1.5">
                <i class="bi bi-box-arrow-up-right"></i>&nbsp; Lihat Website
              </a>
            </div>
          </div>
        </div>

        <!-- Right Quick Overview Widget Column -->
        <div class="col-lg-5 col-xl-4 ms-auto">
          <div class="admin-welcome-widget p-3.5 rounded-4 text-white">
            <div class="d-flex align-items-center justify-content-between mb-3 pb-2 border-bottom border-white border-opacity-15">
              <div class="d-flex align-items-center gap-2">
                <i class="bi bi-clock-history text-warning fs-5"></i>
                <div>
                  <div class="fw-bold fs-6 lh-1" id="liveClockWidget"><?php echo date('H:i'); ?> WIB</div>
                  <div class="text-white text-opacity-75" style="font-size: 0.72rem;"><?php echo date('d F Y'); ?></div>
                </div>
              </div>
              <span class="badge bg-success bg-opacity-75 text-white rounded-pill px-2.5 py-1 small fw-semibold">
                <i class="bi bi-shield-check me-1"></i> Authorized
              </span>
            </div>

            <div class="row g-2 text-center mb-2.5">
              <div class="col-4">
                <div class="p-2 rounded-3 bg-white bg-opacity-10">
                  <div class="fw-extrabold fs-5 mb-0 text-white"><?php echo number_format($doctor_count); ?></div>
                  <div class="text-white text-opacity-75" style="font-size: 0.68rem;">Dokter Aktif</div>
                </div>
              </div>
              <div class="col-4">
                <div class="p-2 rounded-3 bg-white bg-opacity-10">
                  <div class="fw-extrabold fs-5 mb-0 text-warning"><?php echo number_format($article_stats['published'] ?? 0); ?></div>
                  <div class="text-white text-opacity-75" style="font-size: 0.68rem;">Artikel Terbit</div>
                </div>
              </div>
              <div class="col-4">
                <div class="p-2 rounded-3 bg-white bg-opacity-10">
                  <div class="fw-extrabold fs-5 mb-0 text-white">24/7</div>
                  <div class="text-white text-opacity-75" style="font-size: 0.68rem;">IGD & Ambulans</div>
                </div>
              </div>
            </div>

            <div class="pt-2 border-top border-white border-opacity-15 d-flex align-items-center justify-content-between" style="font-size: 0.72rem;">
              <span class="text-white text-opacity-75 text-truncate">
                <i class="bi bi-geo-alt-fill text-danger me-1"></i> Lampung Tengah
              </span>
              <span class="badge bg-white bg-opacity-15 text-white rounded-pill px-2 py-0.5">
                v1.1 Active
              </span>
            </div>
          </div>
        </div>

      </div>
    </div>

    <!-- Summary Metrics Grid -->
    <div class="row g-4 mb-4">
      <div class="col-6 col-lg-3">
        <div class="admin-stat-card">
          <div>
            <div class="small text-muted fw-bold text-uppercase" style="font-size: 0.72rem; letter-spacing: 0.05em;">Dokter Aktif</div>
            <h2 class="fw-bold text-dark mb-0 mt-1"><?php echo number_format($doctor_count); ?></h2>
            <span class="small text-success fw-semibold" style="font-size: 0.75rem;"><i class="bi bi-check-circle me-1"></i> Spesialis Active</span>
          </div>
          <div class="stat-icon-box stat-icon-green">
            <i class="bi bi-person-badge-fill"></i>
          </div>
        </div>
      </div>

      <div class="col-6 col-lg-3">
        <div class="admin-stat-card">
          <div>
            <div class="small text-muted fw-bold text-uppercase" style="font-size: 0.72rem; letter-spacing: 0.05em;">Fasilitas Medis</div>
            <h2 class="fw-bold text-dark mb-0 mt-1"><?php echo number_format($facility_count); ?></h2>
            <span class="small text-warning fw-semibold" style="font-size: 0.75rem;"><i class="bi bi-stars me-1"></i> Layanan Aktif</span>
          </div>
          <div class="stat-icon-box stat-icon-amber">
            <i class="bi bi-hospital-fill"></i>
          </div>
        </div>
      </div>

      <div class="col-6 col-lg-3">
        <div class="admin-stat-card">
          <div>
            <div class="small text-muted fw-bold text-uppercase" style="font-size: 0.72rem; letter-spacing: 0.05em;">Artikel & Berita</div>
            <h2 class="fw-bold text-dark mb-0 mt-1"><?php echo number_format($article_stats['total'] ?? 0); ?></h2>
            <span class="small text-primary fw-semibold" style="font-size: 0.75rem;"><i class="bi bi-check2-all me-1"></i> <?php echo ($article_stats['published'] ?? 0); ?> Diterbitkan</span>
          </div>
          <div class="stat-icon-box" style="background: rgba(95, 59, 119, 0.15); color: #5F3B77;">
            <i class="bi bi-journal-richtext"></i>
          </div>
        </div>
      </div>

      <div class="col-6 col-lg-3">
        <div class="admin-stat-card">
          <div>
            <div class="small text-muted fw-bold text-uppercase" style="font-size: 0.72rem; letter-spacing: 0.05em;">Dokumentasi</div>
            <h2 class="fw-bold text-dark mb-0 mt-1"><?php echo number_format($gallery_count); ?></h2>
            <span class="small text-info fw-semibold" style="font-size: 0.75rem;"><i class="bi bi-image me-1"></i> Foto Galeri</span>
          </div>
          <div class="stat-icon-box stat-icon-blue">
            <i class="bi bi-images"></i>
          </div>
        </div>
      </div>
    </div>

    <!-- Quick Article Management Row -->
    <div class="row g-4 mb-4">
      <div class="col-12">
        <div class="admin-card rounded-4 shadow-sm border bg-white p-4">
          <div class="d-flex align-items-center justify-content-between mb-3">
            <div>
              <h5 class="fw-bold text-primary-dark mb-0">Artikel Kesehatan Terbaru</h5>
              <p class="small text-muted mb-0">Publikasi edukasi kehamilan, anak, dan informasi rumah sakit yang baru dibuat.</p>
            </div>
            <div class="d-flex gap-2">
              <a href="<?php echo site_url('admin/article_add'); ?>" class="btn btn-primary-custom btn-sm rounded-pill px-3">
                <i class="bi bi-plus-circle me-1"></i> Tulis Artikel Baru
              </a>
              <a href="<?php echo site_url('admin/articles'); ?>" class="btn btn-outline-secondary btn-sm rounded-pill px-3">
                Lihat Semua Artikel <i class="bi bi-arrow-right ms-1"></i>
              </a>
            </div>
          </div>

          <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
              <thead class="table-light">
                <tr>
                  <th style="width: 50px;">Cover</th>
                  <th>Judul Artikel</th>
                  <th>Kategori</th>
                  <th>Status</th>
                  <th>Tanggal</th>
                  <th class="text-end">Aksi</th>
                </tr>
              </thead>
              <tbody>
                <?php if (!empty($recent_articles)): ?>
                  <?php foreach ($recent_articles as $r_art): ?>
                    <tr>
                      <td>
                        <img src="<?php echo base_url($r_art['cover_image']); ?>" alt="Cover" class="rounded-2 object-fit-cover" style="width: 44px; height: 32px;">
                      </td>
                      <td>
                        <div class="fw-bold text-primary-dark line-clamp-1"><?php echo html_escape($r_art['title']); ?></div>
                        <div class="small text-muted" style="font-size: 0.72rem;">/artikel/<?php echo html_escape($r_art['slug']); ?></div>
                      </td>
                      <td>
                        <span class="badge bg-soft-primary text-primary rounded-pill px-2.5 py-1">
                          <?php echo html_escape($r_art['category_name'] ?: 'Umum'); ?>
                        </span>
                      </td>
                      <td>
                        <?php if ($r_art['status'] === 'published'): ?>
                          <span class="badge bg-success text-white rounded-pill px-2 py-0.5 small">Published</span>
                        <?php else: ?>
                          <span class="badge bg-warning text-dark rounded-pill px-2 py-0.5 small">Draft</span>
                        <?php endif; ?>
                      </td>
                      <td class="small text-muted">
                        <?php echo date('d M Y', strtotime($r_art['created_at'])); ?>
                      </td>
                      <td class="text-end">
                        <a href="<?php echo site_url('admin/article_edit/' . $r_art['id']); ?>" class="btn btn-sm btn-outline-primary rounded-pill px-2 py-1">
                          <i class="bi bi-pencil"></i> Edit
                        </a>
                      </td>
                    </tr>
                  <?php endforeach; ?>
                <?php else: ?>
                  <tr>
                    <td colspan="6" class="text-center py-4 text-muted">Belum ada artikel yang ditulis.</td>
                  </tr>
                <?php endif; ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>
</main>
<script>
  function updateLiveClock() {
    const now = new Date();
    const hours = String(now.getHours()).padStart(2, '0');
    const minutes = String(now.getMinutes()).padStart(2, '0');
    const seconds = String(now.getSeconds()).padStart(2, '0');
    const clockEl = document.getElementById('liveClockWidget');
    if (clockEl) {
      clockEl.textContent = `${hours}:${minutes}:${seconds} WIB`;
    }
  }
  updateLiveClock();
  setInterval(updateLiveClock, 1000);
</script>
<?php $this->view('admin/layouts/footer'); ?>
