<?php $this->view('admin/layouts/header'); ?>
<?php $this->view('admin/layouts/sidebar'); ?>
<main class="admin-content">
  <header class="admin-header d-flex flex-column flex-lg-row justify-content-between align-items-stretch align-items-lg-center gap-3">
    <div class="d-flex align-items-center gap-2">
      <button class="btn btn-outline-secondary btn-sm d-lg-none rounded-3 py-1 px-2 flex-shrink-0" id="adminSidebarToggle" aria-label="Toggle Menu">
        <i class="bi bi-list fs-5"></i>
      </button>
      <div class="overflow-hidden">
        <h4 class="fw-bold text-primary-dark mb-0 fs-5 fs-sm-4 text-truncate">Manajemen Artikel & Berita</h4>
        <p class="small text-muted mb-0 d-none d-sm-block">Publikasikan edukasi kesehatan kehamilan, persalinan, dan tumbuh kembang anak.</p>
      </div>
    </div>
    <div class="d-flex flex-wrap gap-2 align-items-center">
      <a href="<?php echo site_url('admin/article_categories'); ?>" class="btn btn-outline-secondary btn-sm rounded-pill px-3">
        <i class="bi bi-tags-fill me-1"></i> Kelola Kategori
      </a>
      <a href="<?php echo site_url('admin/article_add'); ?>" class="btn btn-primary-custom btn-sm rounded-pill px-3">
        <i class="bi bi-plus-circle-fill me-1"></i> + Tambah Artikel Baru
      </a>
    </div>
  </header>

  <div class="admin-page-body">
    <!-- Flash Notifications -->
    <?php if ($this->session->flashdata('success')): ?>
      <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-3 mb-4" role="alert">
        <i class="bi bi-check-circle-fill me-2"></i> <?php echo $this->session->flashdata('success'); ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
      </div>
    <?php endif; ?>
    <?php if ($this->session->flashdata('error')): ?>
      <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm rounded-3 mb-4" role="alert">
        <i class="bi bi-exclamation-triangle-fill me-2"></i> <?php echo $this->session->flashdata('error'); ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
      </div>
    <?php endif; ?>

    <!-- Overview Stats Cards -->
    <div class="row g-3 mb-4">
      <div class="col-sm-4">
        <div class="admin-stat-card d-flex align-items-center gap-3 p-3 rounded-4 bg-white shadow-sm border">
          <div class="stat-icon-wrapper rounded-3 bg-soft-primary text-primary fs-3 p-2.5 d-flex align-items-center justify-content-center" style="width: 52px; height: 52px;">
            <i class="bi bi-journal-text"></i>
          </div>
          <div>
            <div class="fs-4 fw-extrabold text-primary-dark mb-0"><?php echo $stats['total']; ?></div>
            <div class="small text-muted fw-medium">Total Artikel</div>
          </div>
        </div>
      </div>
      <div class="col-sm-4">
        <div class="admin-stat-card d-flex align-items-center gap-3 p-3 rounded-4 bg-white shadow-sm border">
          <div class="stat-icon-wrapper rounded-3 bg-success-subtle text-success fs-3 p-2.5 d-flex align-items-center justify-content-center" style="width: 52px; height: 52px;">
            <i class="bi bi-check2-circle"></i>
          </div>
          <div>
            <div class="fs-4 fw-extrabold text-success mb-0"><?php echo $stats['published']; ?></div>
            <div class="small text-muted fw-medium">Artikel Diterbitkan</div>
          </div>
        </div>
      </div>
      <div class="col-sm-4">
        <div class="admin-stat-card d-flex align-items-center gap-3 p-3 rounded-4 bg-white shadow-sm border">
          <div class="stat-icon-wrapper rounded-3 bg-warning-subtle text-warning-emphasis fs-3 p-2.5 d-flex align-items-center justify-content-center" style="width: 52px; height: 52px;">
            <i class="bi bi-file-earmark-text"></i>
          </div>
          <div>
            <div class="fs-4 fw-extrabold text-dark mb-0"><?php echo $stats['draft']; ?></div>
            <div class="small text-muted fw-medium">Artikel Draf</div>
          </div>
        </div>
      </div>
    </div>

    <!-- Filter & Search Toolbar -->
    <div class="admin-card mb-4 p-3 bg-white rounded-4 shadow-sm border">
      <form action="<?php echo site_url('admin/articles'); ?>" method="get" class="row g-2 align-items-center">
        <div class="col-md-4">
          <div class="input-group input-group-sm">
            <span class="input-group-text bg-light border-end-0"><i class="bi bi-search text-muted"></i></span>
            <input type="text" name="q" class="form-control border-start-0" placeholder="Cari judul artikel..." value="<?php echo html_escape($filter_search); ?>">
          </div>
        </div>

        <div class="col-md-3">
          <select name="category_id" class="form-select form-select-sm">
            <option value="">-- Semua Kategori --</option>
            <?php foreach ($categories as $cat): ?>
              <option value="<?php echo $cat['id']; ?>" <?php echo ($filter_category == $cat['id']) ? 'selected' : ''; ?>>
                <?php echo html_escape($cat['name']); ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="col-md-2">
          <select name="status" class="form-select form-select-sm">
            <option value="">-- Semua Status --</option>
            <option value="published" <?php echo ($filter_status === 'published') ? 'selected' : ''; ?>>Published</option>
            <option value="draft" <?php echo ($filter_status === 'draft') ? 'selected' : ''; ?>>Draft</option>
          </select>
        </div>

        <div class="col-md-2">
          <select name="sort" class="form-select form-select-sm">
            <option value="created_at" <?php echo ($filter_sort === 'created_at') ? 'selected' : ''; ?>>Terbaru Dibuat</option>
            <option value="published_at" <?php echo ($filter_sort === 'published_at') ? 'selected' : ''; ?>>Tanggal Publikasi</option>
            <option value="title" <?php echo ($filter_sort === 'title') ? 'selected' : ''; ?>>Judul (A-Z)</option>
          </select>
        </div>

        <div class="col-md-1 d-flex gap-1">
          <button type="submit" class="btn btn-primary btn-sm w-100" title="Filter"><i class="bi bi-funnel-fill"></i></button>
          <?php if (!empty($filter_search) || !empty($filter_category) || !empty($filter_status)): ?>
            <a href="<?php echo site_url('admin/articles'); ?>" class="btn btn-outline-secondary btn-sm" title="Reset Filter"><i class="bi bi-x-circle"></i></a>
          <?php endif; ?>
        </div>
      </form>
    </div>

    <!-- Articles Table Card -->
    <div class="admin-card rounded-4 shadow-sm border bg-white overflow-hidden">
      <div class="table-responsive">
        <table class="table table-hover align-middle mb-0" style="min-width: 820px;">
          <thead class="table-light">
            <tr>
              <th class="ps-3" style="width: 70px;">Cover</th>
              <th>Judul & Ringkasan</th>
              <th>Kategori</th>
              <th>Penulis</th>
              <th>Status</th>
              <th>Tanggal</th>
              <th class="text-end pe-3 text-nowrap" style="width: 140px;">Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php if (!empty($articles)): ?>
              <?php foreach ($articles as $art): ?>
                <tr>
                  <!-- Cover Thumbnail -->
                  <td class="ps-3">
                    <img src="<?php echo base_url($art['cover_image']); ?>" 
                         alt="<?php echo html_escape($art['title']); ?>" 
                         class="rounded-3 shadow-sm object-fit-cover" 
                         style="width: 56px; height: 42px;">
                  </td>

                  <!-- Title & Excerpt -->
                  <td>
                    <div class="fw-bold text-primary-dark line-clamp-1" title="<?php echo html_escape($art['title']); ?>">
                      <?php echo html_escape($art['title']); ?>
                    </div>
                    <div class="small text-muted line-clamp-1" style="max-width: 380px;">
                      <?php echo html_escape($art['excerpt']); ?>
                    </div>
                    <div class="text-muted" style="font-size: 0.72rem;">
                      <code>/artikel/<?php echo html_escape($art['slug']); ?></code>
                    </div>
                  </td>

                  <!-- Category -->
                  <td>
                    <?php if (!empty($art['category_name'])): ?>
                      <span class="badge bg-soft-primary text-primary rounded-pill px-2.5 py-1">
                        <?php echo html_escape($art['category_name']); ?>
                      </span>
                    <?php else: ?>
                      <span class="badge bg-light text-muted border">Tanpa Kategori</span>
                    <?php endif; ?>
                  </td>

                  <!-- Author -->
                  <td>
                    <div class="small fw-semibold text-dark">
                      <?php echo html_escape($art['author_name'] ?: 'Admin'); ?>
                    </div>
                  </td>

                  <!-- Status -->
                  <td>
                    <?php if ($art['status'] === 'published'): ?>
                      <span class="badge bg-success text-white rounded-pill px-2.5 py-1">
                        <i class="bi bi-check-circle-fill me-1"></i> Published
                      </span>
                    <?php else: ?>
                      <span class="badge bg-warning text-dark rounded-pill px-2.5 py-1">
                        <i class="bi bi-clock-history me-1"></i> Draft
                      </span>
                    <?php endif; ?>
                  </td>

                  <!-- Date -->
                  <td>
                    <div class="small text-dark fw-medium">
                      <?php echo date('d M Y', strtotime($art['created_at'])); ?>
                    </div>
                    <div class="text-muted" style="font-size: 0.72rem;">
                      <?php echo date('H:i', strtotime($art['created_at'])); ?> WIB
                    </div>
                  </td>

                  <!-- Actions -->
                  <td class="text-end pe-3 text-nowrap">
                    <div class="d-inline-flex gap-1">
                      <!-- Live or Preview Link -->
                      <?php if ($art['status'] === 'published'): ?>
                        <a href="<?php echo site_url('artikel/' . $art['slug']); ?>" 
                           target="_blank" 
                           class="btn btn-outline-info btn-sm rounded-circle d-inline-flex align-items-center justify-content-center" 
                           style="width: 32px; height: 32px;" 
                           title="Lihat Artikel di Website">
                          <i class="bi bi-box-arrow-up-right"></i>
                        </a>
                      <?php else: ?>
                        <a href="<?php echo site_url('artikel/preview/' . $art['id']); ?>" 
                           target="_blank" 
                           class="btn btn-outline-secondary btn-sm rounded-circle d-inline-flex align-items-center justify-content-center" 
                           style="width: 32px; height: 32px;" 
                           title="Pratinjau Draf">
                          <i class="bi bi-eye"></i>
                        </a>
                      <?php endif; ?>

                      <!-- Edit Button -->
                      <a href="<?php echo site_url('admin/article_edit/' . $art['id']); ?>" 
                         class="btn btn-outline-primary btn-sm rounded-circle d-inline-flex align-items-center justify-content-center" 
                         style="width: 32px; height: 32px;" 
                         title="Edit Artikel">
                        <i class="bi bi-pencil-fill"></i>
                      </a>

                      <!-- Delete Button with Modal Trigger -->
                      <button type="button" 
                              class="btn btn-outline-danger btn-sm rounded-circle d-inline-flex align-items-center justify-content-center" 
                              style="width: 32px; height: 32px;" 
                              data-bs-toggle="modal" 
                              data-bs-target="#modalDeleteArticle<?php echo $art['id']; ?>" 
                              title="Hapus Artikel">
                        <i class="bi bi-trash-fill"></i>
                      </button>
                    </div>

                    <!-- Modal Delete Confirmation -->
                    <div class="modal fade" id="modalDeleteArticle<?php echo $art['id']; ?>" tabindex="-1" aria-hidden="true">
                      <div class="modal-dialog modal-dialog-centered text-start">
                        <div class="modal-content rounded-4 border-0 shadow">
                          <div class="modal-header border-0 pb-0">
                            <h5 class="modal-title fw-bold text-danger"><i class="bi bi-exclamation-triangle-fill me-2"></i> Konfirmasi Hapus</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                          </div>
                          <div class="modal-body py-3">
                            <p class="mb-2">Apakah Anda yakin ingin menghapus artikel ini secara permanen?</p>
                            <div class="p-3 bg-light rounded-3 fw-bold text-primary-dark">
                              "<?php echo html_escape($art['title']); ?>"
                            </div>
                            <small class="text-danger mt-2 d-block">Tindakan ini tidak dapat dibatalkan.</small>
                          </div>
                          <div class="modal-footer border-0 pt-0">
                            <button type="button" class="btn btn-light rounded-pill px-3" data-bs-dismiss="modal">Batal</button>
                            <a href="<?php echo site_url('admin/article_delete/' . $art['id']); ?>" class="btn btn-danger rounded-pill px-4">
                              Ya, Hapus Sekarang
                            </a>
                          </div>
                        </div>
                      </div>
                    </div>

                  </td>
                </tr>
              <?php endforeach; ?>
            <?php else: ?>
              <tr>
                <td colspan="7" class="text-center py-5 text-muted">
                  <i class="bi bi-journal-x fs-1 d-block mb-2 text-secondary"></i>
                  Tidak ada artikel yang cocok dengan filter.
                </td>
              </tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>

  </div>
</main>
<?php $this->view('admin/layouts/footer'); ?>

