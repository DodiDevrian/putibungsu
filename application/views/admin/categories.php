<?php $this->view('admin/layouts/header'); ?>
<?php $this->view('admin/layouts/sidebar'); ?>
<main class="admin-content">
  <header class="admin-header d-flex flex-column flex-sm-row justify-content-between align-items-stretch align-items-sm-center gap-2">
    <div class="d-flex align-items-center gap-2">
      <button class="btn btn-outline-secondary btn-sm d-lg-none rounded-3 py-1 px-2 flex-shrink-0" id="adminSidebarToggle" aria-label="Toggle Menu">
        <i class="bi bi-list fs-5"></i>
      </button>
      <div class="overflow-hidden">
        <h4 class="fw-bold text-primary-dark mb-0 fs-5 fs-sm-4 text-truncate">Kategori Spesialis Dokter</h4>
        <p class="small text-muted mb-0 d-none d-sm-block">Tambah, edit, dan atur daftar kategori spesialisasi dokter.</p>
      </div>
    </div>
    <button class="btn btn-primary-custom btn-sm rounded-pill px-3 flex-shrink-0 align-self-start align-self-sm-center" data-bs-toggle="modal" data-bs-target="#modalAddCategory">
      <i class="bi bi-plus-circle-fill me-1"></i> + Tambah Kategori
    </button>
  </header>

  <div class="admin-page-body">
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

    <div class="admin-card">
      <div class="table-responsive">
        <table class="table table-hover align-middle mb-0" style="min-width: 600px;">
          <thead class="table-light">
            <tr>
              <th class="ps-3">ID</th>
              <th>Nama Kategori Spesialis</th>
              <th>Kode Slug Filter</th>
              <th>Deskripsi Singkat</th>
              <th class="text-end pe-3 text-nowrap">Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php if (!empty($categories)): ?>
              <?php foreach ($categories as $cat): ?>
                <tr>
                  <td class="ps-3 fw-semibold text-muted">#<?php echo html_escape($cat['id']); ?></td>
                  <td class="fw-bold text-primary-dark">
                    <i class="bi bi-patch-check-fill text-primary me-2"></i><?php echo html_escape($cat['name']); ?>
                  </td>
                  <td><span class="badge bg-soft-primary text-primary border fw-mono"><?php echo html_escape($cat['slug']); ?></span></td>
                  <td class="small text-muted" style="max-width: 380px;"><?php echo html_escape($cat['description'] ?? '-'); ?></td>
                  <td class="text-end pe-3 text-nowrap">
                    <button type="button" class="btn btn-sm btn-outline-primary rounded-pill px-3 me-1 btn-edit-category"
                      data-bs-toggle="modal"
                      data-bs-target="#modalEditCategory"
                      data-id="<?php echo $cat['id']; ?>"
                      data-name="<?php echo html_escape($cat['name']); ?>"
                      data-slug="<?php echo html_escape($cat['slug']); ?>"
                      data-description="<?php echo html_escape($cat['description'] ?? ''); ?>">
                      <i class="bi bi-pencil-square me-1"></i> Edit
                    </button>
                    <a href="<?php echo site_url('admin/category_delete/' . $cat['id']); ?>" class="btn btn-sm btn-outline-danger rounded-pill px-3" onclick="return confirm('Yakin ingin menghapus kategori spesialis ini?');">
                      <i class="bi bi-trash-fill me-1"></i> Hapus
                    </a>
                  </td>
                </tr>
              <?php endforeach; ?>
            <?php else: ?>
              <tr>
                <td colspan="5" class="text-center py-5 text-muted">Belum ada kategori spesialis.</td>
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
    <div class="modal-content rounded-4 border-0 shadow-lg">
      <div class="modal-header bg-primary-dark text-white p-4">
        <h5 class="modal-title fw-bold text-white mb-0"><i class="bi bi-plus-circle-fill me-2 text-accent"></i> Tambah Kategori Spesialis Baru</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form action="<?php echo site_url('admin/category_add'); ?>" method="POST">
        <div class="modal-body p-4">
          <div class="mb-3">
            <label class="form-label fw-semibold">Nama Kategori Spesialis <span class="text-danger">*</span></label>
            <input type="text" class="form-control rounded-3" name="name" placeholder="Contoh: Spesialis Kebidanan & Kandungan (Sp.OG)" required>
          </div>
          <div class="mb-3">
            <label class="form-label fw-semibold">Kode Slug (Opsional)</label>
            <input type="text" class="form-control rounded-3" name="slug" placeholder="sp-og">
            <div class="form-text">Digunakan untuk filter JavaScript (contoh: sp-og, sp-a). Jika kosong akan terisi otomatis.</div>
          </div>
          <div class="mb-3">
            <label class="form-label fw-semibold">Deskripsi Kategori</label>
            <textarea class="form-control rounded-3" name="description" rows="3" placeholder="Deskripsi singkat seputar spesialisasi medis ini..."></textarea>
          </div>
        </div>
        <div class="modal-footer border-0 px-4 pb-4">
          <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-primary-custom px-4">Simpan Kategori</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Modal Edit Category -->
<div class="modal fade" id="modalEditCategory" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content rounded-4 border-0 shadow-lg">
      <div class="modal-header bg-primary-dark text-white p-4">
        <h5 class="modal-title fw-bold text-white mb-0"><i class="bi bi-pencil-square me-2 text-accent"></i> Edit Kategori Spesialis</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form action="<?php echo site_url('admin/category_edit'); ?>" method="POST">
        <input type="hidden" name="id" id="editCategoryId">
        <div class="modal-body p-4">
          <div class="mb-3">
            <label class="form-label fw-semibold">Nama Kategori Spesialis <span class="text-danger">*</span></label>
            <input type="text" class="form-control rounded-3" name="name" id="editCategoryName" placeholder="Contoh: Spesialis Kebidanan & Kandungan (Sp.OG)" required>
          </div>
          <div class="mb-3">
            <label class="form-label fw-semibold">Kode Slug Filter <span class="text-danger">*</span></label>
            <input type="text" class="form-control rounded-3" name="slug" id="editCategorySlug" placeholder="sp-og" required>
            <div class="form-text">Digunakan untuk filter JavaScript (contoh: sp-og, sp-a).</div>
          </div>
          <div class="mb-3">
            <label class="form-label fw-semibold">Deskripsi Kategori</label>
            <textarea class="form-control rounded-3" name="description" id="editCategoryDescription" rows="3" placeholder="Deskripsi singkat seputar spesialisasi medis ini..."></textarea>
          </div>
        </div>
        <div class="modal-footer border-0 px-4 pb-4">
          <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-primary-custom px-4">Simpan Perubahan</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
  const modalEditCategory = document.getElementById('modalEditCategory');
  if (modalEditCategory) {
    modalEditCategory.addEventListener('show.bs.modal', function(e) {
      const trigger = e.relatedTarget;
      if (trigger) {
        document.getElementById('editCategoryId').value = trigger.getAttribute('data-id') || '';
        document.getElementById('editCategoryName').value = trigger.getAttribute('data-name') || '';
        document.getElementById('editCategorySlug').value = trigger.getAttribute('data-slug') || '';
        document.getElementById('editCategoryDescription').value = trigger.getAttribute('data-description') || '';
      }
    });
  }
});
</script>

<?php $this->view('admin/layouts/footer'); ?>
