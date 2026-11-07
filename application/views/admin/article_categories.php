<?php $this->view('admin/layouts/header'); ?>
<?php $this->view('admin/layouts/sidebar'); ?>
<main class="admin-content">
  <header class="admin-header d-flex flex-column flex-lg-row justify-content-between align-items-stretch align-items-lg-center gap-3">
    <div class="d-flex align-items-center gap-2">
      <button class="btn btn-outline-secondary btn-sm d-lg-none rounded-3 py-1 px-2 flex-shrink-0" id="adminSidebarToggle" aria-label="Toggle Menu">
        <i class="bi bi-list fs-5"></i>
      </button>
      <div class="overflow-hidden">
        <h4 class="fw-bold text-primary-dark mb-0 fs-5 fs-sm-4 text-truncate">Kelola Kategori Artikel</h4>
        <p class="small text-muted mb-0 d-none d-sm-block">Kategori untuk mengelompokkan topik edukasi dan publikasi kesehatan.</p>
      </div>
    </div>
    <div class="d-flex flex-wrap gap-2 align-items-center">
      <a href="<?php echo site_url('admin/articles'); ?>" class="btn btn-outline-secondary btn-sm rounded-pill px-3">
        <i class="bi bi-arrow-left me-1"></i> Kembali ke Artikel
      </a>
      <button class="btn btn-primary-custom btn-sm rounded-pill px-3" data-bs-toggle="modal" data-bs-target="#modalAddCategory">
        <i class="bi bi-plus-circle-fill me-1"></i> + Kategori Baru
      </button>
    </div>
  </header>

  <div class="admin-page-body">
    <?php if ($this->session->flashdata('success')): ?>
      <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-3 mb-4" role="alert">
        <i class="bi bi-check-circle-fill me-2"></i> <?php echo $this->session->flashdata('success'); ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
      </div>
    <?php endif; ?>

    <div class="admin-card rounded-4 shadow-sm border bg-white overflow-hidden">
      <div class="table-responsive">
        <table class="table table-hover align-middle mb-0" style="min-width: 600px;">
          <thead class="table-light">
            <tr>
              <th class="ps-3" style="width: 60px;">No</th>
              <th>Nama Kategori</th>
              <th>Slug URL</th>
              <th>Deskripsi</th>
              <th>Jumlah Artikel</th>
              <th class="text-end pe-3 text-nowrap" style="width: 120px;">Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php if (!empty($categories)): ?>
              <?php $no = 1; foreach ($categories as $cat): ?>
                <tr>
                  <td class="ps-3 text-muted"><?php echo $no++; ?></td>
                  <td class="fw-bold text-primary-dark">
                    <?php echo html_escape($cat['name']); ?>
                  </td>
                  <td>
                    <code>/artikel?kategori=<?php echo html_escape($cat['slug']); ?></code>
                  </td>
                  <td class="small text-muted" style="max-width: 280px;">
                    <?php echo html_escape($cat['description'] ?: '-'); ?>
                  </td>
                  <td>
                    <span class="badge bg-soft-primary text-primary rounded-pill px-3 py-1 fw-bold">
                      <?php echo (int)($cat['article_count'] ?? 0); ?> Artikel
                    </span>
                  </td>
                  <td class="text-end pe-3 text-nowrap">
                    <div class="d-inline-flex gap-1">
                      <!-- Edit Modal Button -->
                      <button type="button" 
                              class="btn btn-outline-primary btn-sm rounded-circle d-inline-flex align-items-center justify-content-center" 
                              style="width: 32px; height: 32px;" 
                              data-bs-toggle="modal" 
                              data-bs-target="#modalEditCategory<?php echo $cat['id']; ?>" 
                              title="Edit Kategori">
                        <i class="bi bi-pencil-fill"></i>
                      </button>

                      <!-- Delete Modal Button -->
                      <button type="button" 
                              class="btn btn-outline-danger btn-sm rounded-circle d-inline-flex align-items-center justify-content-center" 
                              style="width: 32px; height: 32px;" 
                              data-bs-toggle="modal" 
                              data-bs-target="#modalDeleteCategory<?php echo $cat['id']; ?>" 
                              title="Hapus Kategori">
                        <i class="bi bi-trash-fill"></i>
                      </button>
                    </div>

                    <!-- Modal Edit Category -->
                    <div class="modal fade" id="modalEditCategory<?php echo $cat['id']; ?>" tabindex="-1" aria-hidden="true">
                      <div class="modal-dialog modal-dialog-centered text-start">
                        <div class="modal-content rounded-4 border-0 shadow">
                          <form action="<?php echo site_url('admin/article_category_edit/' . $cat['id']); ?>" method="post">
                            <div class="modal-header border-0 pb-0">
                              <h5 class="modal-title fw-bold text-primary-dark">Edit Kategori Artikel</h5>
                              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body py-3">
                              <div class="mb-3">
                                <label class="form-label small fw-bold">Nama Kategori <span class="text-danger">*</span></label>
                                <input type="text" name="name" class="form-control rounded-3" value="<?php echo html_escape($cat['name']); ?>" required>
                              </div>
                              <div class="mb-3">
                                <label class="form-label small fw-bold">Slug URL</label>
                                <input type="text" name="slug" class="form-control form-control-sm rounded-3" value="<?php echo html_escape($cat['slug']); ?>">
                              </div>
                              <div class="mb-0">
                                <label class="form-label small fw-bold">Deskripsi</label>
                                <textarea name="description" rows="3" class="form-control rounded-3"><?php echo html_escape($cat['description']); ?></textarea>
                              </div>
                            </div>
                            <div class="modal-footer border-0 pt-0">
                              <button type="button" class="btn btn-light rounded-pill px-3" data-bs-dismiss="modal">Batal</button>
                              <button type="submit" class="btn btn-primary-custom rounded-pill px-4">Simpan Perubahan</button>
                            </div>
                          </form>
                        </div>
                      </div>
                    </div>

                    <!-- Modal Delete Category -->
                    <div class="modal fade" id="modalDeleteCategory<?php echo $cat['id']; ?>" tabindex="-1" aria-hidden="true">
                      <div class="modal-dialog modal-dialog-centered text-start">
                        <div class="modal-content rounded-4 border-0 shadow">
                          <div class="modal-header border-0 pb-0">
                            <h5 class="modal-title fw-bold text-danger"><i class="bi bi-exclamation-triangle-fill me-2"></i> Konfirmasi Hapus</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                          </div>
                          <div class="modal-body py-3">
                            <p class="mb-2">Hapus kategori <strong>"<?php echo html_escape($cat['name']); ?>"</strong>?</p>
                            <small class="text-muted d-block">Artikel yang menggunakan kategori ini tidak akan terhapus, melainkan diubah menjadi tanpa kategori.</small>
                          </div>
                          <div class="modal-footer border-0 pt-0">
                            <button type="button" class="btn btn-light rounded-pill px-3" data-bs-dismiss="modal">Batal</button>
                            <a href="<?php echo site_url('admin/article_category_delete/' . $cat['id']); ?>" class="btn btn-danger rounded-pill px-4">
                              Hapus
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
                <td colspan="6" class="text-center py-5 text-muted">Belum ada kategori artikel.</td>
              </tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</main>

<!-- Modal Add Category -->
<div class="modal fade" id="modalAddCategory" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content rounded-4 border-0 shadow">
      <form action="<?php echo site_url('admin/article_category_add'); ?>" method="post">
        <div class="modal-header border-0 pb-0">
          <h5 class="modal-title fw-bold text-primary-dark">Tambah Kategori Artikel Baru</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body py-3">
          <div class="mb-3">
            <label class="form-label small fw-bold">Nama Kategori <span class="text-danger">*</span></label>
            <input type="text" name="name" class="form-control rounded-3" placeholder="Contoh: Nutrisi & Gizi Bayi" required>
          </div>
          <div class="mb-3">
            <label class="form-label small fw-bold">Slug URL (Opsional)</label>
            <input type="text" name="slug" class="form-control form-control-sm rounded-3" placeholder="nutrisi-gizi-bayi">
            <div class="form-text text-muted" style="font-size: 0.72rem;">Jika dikosongkan, slug dibuat otomatis dari nama kategori.</div>
          </div>
          <div class="mb-0">
            <label class="form-label small fw-bold">Deskripsi</label>
            <textarea name="description" rows="3" class="form-control rounded-3" placeholder="Penjelasan singkat kategori..."></textarea>
          </div>
        </div>
        <div class="modal-footer border-0 pt-0">
          <button type="button" class="btn btn-light rounded-pill px-3" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-primary-custom rounded-pill px-4">Tambah Kategori</button>
        </div>
      </form>
    </div>
  </div>
</div>

<?php $this->view('admin/layouts/footer'); ?>

