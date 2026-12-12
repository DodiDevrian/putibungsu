<?php $this->view('admin/layouts/header'); ?>
<?php $this->view('admin/layouts/sidebar'); ?>
<main class="admin-content">
  <header class="admin-header d-flex flex-column flex-sm-row justify-content-between align-items-stretch align-items-sm-center gap-2">
    <div class="d-flex align-items-center gap-2">
      <button class="btn btn-outline-secondary btn-sm d-lg-none rounded-3 py-1 px-2 flex-shrink-0" id="adminSidebarToggle" aria-label="Toggle Menu">
        <i class="bi bi-list fs-5"></i>
      </button>
      <div class="overflow-hidden">
        <h4 class="fw-bold text-primary-dark mb-0 fs-5 fs-sm-4 text-truncate">Galeri Dokumentasi</h4>
        <p class="small text-muted mb-0 d-none d-sm-block">Upload & kelola foto kegiatan senam hamil, baby spa, dan fasilitas.</p>
      </div>
    </div>
    <button class="btn btn-primary-custom btn-sm rounded-pill px-3 flex-shrink-0 align-self-start align-self-sm-center" data-bs-toggle="modal" data-bs-target="#modalAddGallery">
      <i class="bi bi-cloud-upload-fill me-1"></i> + Tambah Foto
    </button>
  </header>

  <div class="admin-page-body">
    <?php if ($this->session->flashdata('success')): ?>
      <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-3 mb-4" role="alert">
        <i class="bi bi-check-circle-fill me-2"></i> <?php echo $this->session->flashdata('success'); ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
      </div>
    <?php endif; ?>

    <!-- Category Filter Bar -->
    <div class="card border-0 shadow-sm rounded-4 p-3 mb-4 bg-white">
      <div class="d-flex flex-column flex-md-row align-items-start align-items-md-center justify-content-between gap-2.5">
        <div class="d-flex align-items-center gap-2">
          <i class="bi bi-funnel-fill text-primary fs-5"></i>
          <span class="fw-bold text-dark small">Filter Kategori Foto:</span>
        </div>
        <div class="admin-filter-scroll w-100 w-md-auto" id="galleryFilterButtons">
          <button type="button" class="btn btn-sm btn-primary-custom rounded-pill active" data-gallery-filter="all">
            <i class="bi bi-grid-fill me-1"></i> Semua Kategori
          </button>
          <button type="button" class="btn btn-sm btn-outline-custom rounded-pill" data-gallery-filter="senam">
            <i class="bi bi-heart-pulse-fill me-1"></i> Senam Hamil & Yoga
          </button>
          <button type="button" class="btn btn-sm btn-outline-custom rounded-pill" data-gallery-filter="spa">
            <i class="bi bi-water me-1"></i> Baby Spa & Hydrotherapy
          </button>
          <button type="button" class="btn btn-sm btn-outline-custom rounded-pill" data-gallery-filter="layanan">
            <i class="bi bi-stars me-1"></i> Layanan Unggulan
          </button>
          <button type="button" class="btn btn-sm btn-outline-custom rounded-pill" data-gallery-filter="fasilitas">
            <i class="bi bi-hospital-fill me-1"></i> Fasilitas & Kamar
          </button>
        </div>
      </div>
    </div>

    <!-- Gallery Grid Items -->
    <div class="row g-4" id="adminGalleryGrid">
      <?php if (!empty($gallery_items)): ?>
        <?php foreach ($gallery_items as $item): ?>
          <div class="col-12 col-sm-6 col-lg-4 gallery-admin-item" data-category="<?php echo html_escape($item['category']); ?>">
            <div class="admin-card overflow-hidden h-100 p-0 hover-card-up">
              <div style="height: 200px; overflow: hidden;" class="position-relative">
                <a href="<?php echo base_url($item['photo']); ?>" target="_blank" class="d-block w-100 h-100" title="Klik untuk lihat file foto original">
                  <img src="<?php echo base_url($item['photo']); ?>" alt="<?php echo html_escape($item['title']); ?>" style="width: 100%; height: 100%; object-fit: cover;">
                </a>
                <span class="position-absolute top-0 start-0 m-3 badge bg-primary shadow-sm"><?php echo strtoupper(html_escape($item['category'])); ?></span>
              </div>
              <div class="p-3 d-flex flex-column justify-content-between">
                <h6 class="fw-bold text-primary-dark mb-3"><?php echo html_escape($item['title']); ?></h6>
                <div class="d-flex gap-2">
                  <a href="<?php echo base_url($item['photo']); ?>" target="_blank" class="btn btn-sm btn-outline-primary flex-grow-1 rounded-pill">
                    <i class="bi bi-box-arrow-up-right me-1"></i> Lihat Original
                  </a>
                  <a href="<?php echo site_url('admin/gallery_delete/' . $item['id']); ?>" class="btn btn-sm btn-outline-danger rounded-pill px-3" onclick="return confirm('Hapus foto ini?');">
                    <i class="bi bi-trash-fill"></i>
                  </a>
                </div>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      <?php else: ?>
        <div class="col-12 text-center py-5 text-muted">Belum ada foto dalam galeri dokumentasi.</div>
      <?php endif; ?>
    </div>

    <!-- Empty State Notice for Filter -->
    <div id="noFilterResults" class="text-center py-5 text-muted d-none">
      <i class="bi bi-image-alt display-4 text-muted opacity-50 mb-3 d-block"></i>
      <h6 class="fw-bold">Tidak Ada Foto Ditemukan</h6>
      <p class="small mb-0">Belum ada foto yang diupload pada kategori yang Anda pilih.</p>
    </div>
  </div>
</main>

<!-- Modal Add Gallery -->
<div class="modal fade" id="modalAddGallery" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content rounded-4 border-0 shadow-lg">
      <div class="modal-header bg-primary-dark text-white p-4">
        <h5 class="modal-title fw-bold text-white mb-0"><i class="bi bi-cloud-upload-fill me-2 text-accent"></i> Tambah Foto Galeri</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form action="<?php echo site_url('admin/gallery_add'); ?>" method="POST" enctype="multipart/form-data">
        <div class="modal-body p-4">
          <div class="mb-3">
            <label class="form-label fw-semibold">Judul Kegiatan Foto <span class="text-danger">*</span></label>
            <input type="text" class="form-control rounded-3" name="title" placeholder="Kelas Senam Hamil & Yoga" required>
          </div>
          <div class="mb-3">
            <label class="form-label fw-semibold">Kategori Kegiatan <span class="text-danger">*</span></label>
            <select class="form-select rounded-3" name="category" required>
              <option value="senam">Senam Hamil & Yoga</option>
              <option value="spa">Baby Spa & Hydrotherapy</option>
              <option value="layanan">Layanan Unggulan</option>
              <option value="fasilitas">Fasilitas & Kamar</option>
            </select>
          </div>
          <div class="mb-3">
            <label class="form-label fw-semibold">Pilih File Foto Gambar <span class="text-danger">*</span></label>
            <input type="file" class="form-control rounded-3" name="photo" accept="image/*" required>
            <div class="form-text">Format: JPG, PNG, WEBP, GIF, BMP, AVIF. Tanpa batas ukuran file (kualitas original).</div>
          </div>
        </div>
        <div class="modal-footer border-0 px-4 pb-4">
          <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-primary-custom px-4">Upload & Simpan</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
  const filterBtns = document.querySelectorAll('[data-gallery-filter]');
  const galleryItems = document.querySelectorAll('.gallery-admin-item');
  const emptyFilterNotice = document.getElementById('noFilterResults');

  filterBtns.forEach(btn => {
    btn.addEventListener('click', function () {
      filterBtns.forEach(b => {
        b.classList.remove('active', 'btn-primary-custom');
        b.classList.add('btn-outline-custom');
      });

      this.classList.remove('btn-outline-custom');
      this.classList.add('active', 'btn-primary-custom');

      const selectedCategory = this.getAttribute('data-gallery-filter');
      let visibleCount = 0;

      galleryItems.forEach(item => {
        const itemCategory = item.getAttribute('data-category');
        if (selectedCategory === 'all' || itemCategory === selectedCategory) {
          item.style.display = 'block';
          visibleCount++;
        } else {
          item.style.display = 'none';
        }
      });

      if (emptyFilterNotice) {
        if (visibleCount === 0) {
          emptyFilterNotice.classList.remove('d-none');
        } else {
          emptyFilterNotice.classList.add('d-none');
        }
      }
    });
  });
});
</script>

<?php $this->view('admin/layouts/footer'); ?>
