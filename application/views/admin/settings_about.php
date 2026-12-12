<?php $this->view('admin/layouts/header'); ?>
<?php $this->view('admin/layouts/sidebar'); ?>
<main class="admin-content">
  <header class="admin-header d-flex flex-column flex-sm-row justify-content-between align-items-stretch align-items-sm-center gap-2">
    <div class="d-flex align-items-center gap-2">
      <button class="btn btn-outline-secondary btn-sm d-lg-none rounded-3 py-1 px-2 flex-shrink-0" id="adminSidebarToggle" aria-label="Toggle Menu">
        <i class="bi bi-list fs-5"></i>
      </button>
      <div class="overflow-hidden">
        <h4 class="fw-bold text-primary-dark mb-0 fs-5 fs-sm-4 text-truncate">Pengaturan Tentang Kami</h4>
        <p class="small text-muted mb-0 d-none d-sm-block">Kelola profil, visi misi, alamat, dan kontak RSIA Puti Bungsu.</p>
      </div>
    </div>
    <a href="<?php echo site_url('tentang-kami'); ?>" target="_blank" class="btn btn-outline-secondary btn-sm rounded-pill px-3 align-self-start align-self-sm-center">
      <i class="bi bi-eye-fill me-1"></i> Pratinjau Halaman
    </a>
  </header>

  <div class="admin-page-body">
    <?php if ($this->session->flashdata('success')): ?>
      <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-3 mb-4" role="alert">
        <i class="bi bi-check-circle-fill me-2"></i> <?php echo $this->session->flashdata('success'); ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
      </div>
    <?php endif; ?>

    <form action="<?php echo site_url('admin/settings_about_update'); ?>" method="POST" enctype="multipart/form-data">
      <div class="row g-4">
        <!-- Main Content Settings -->
        <div class="col-lg-8">
          <div class="admin-card mb-4">
            <h5 class="fw-bold text-primary-dark mb-3"><i class="bi bi-building-fill me-2 text-primary"></i> Profil & Sejarah Singkat</h5>
            
            <div class="mb-3">
              <label class="form-label fw-semibold">Judul Utam Profil <span class="text-danger">*</span></label>
              <input type="text" class="form-control rounded-3" name="title" value="<?php echo html_escape($about['title'] ?? ''); ?>" required>
            </div>

            <div class="mb-3">
              <label class="form-label fw-semibold">Paragraf Deskripsi 1 <span class="text-danger">*</span></label>
              <textarea class="form-control rounded-3" name="p1" rows="3" required><?php echo html_escape($about['p1'] ?? ''); ?></textarea>
            </div>

            <div class="mb-3">
              <label class="form-label fw-semibold">Paragraf Deskripsi 2</label>
              <textarea class="form-control rounded-3" name="p2" rows="3"><?php echo html_escape($about['p2'] ?? ''); ?></textarea>
            </div>
          </div>

          <div class="admin-card mb-4">
            <h5 class="fw-bold text-primary-dark mb-3"><i class="bi bi-award-fill me-2 text-primary"></i> Visi & Misi Rumah Sakit</h5>

            <div class="mb-3">
              <label class="form-label fw-semibold">Visi Kami <span class="text-danger">*</span></label>
              <textarea class="form-control rounded-3" name="vision" rows="3" required><?php echo html_escape($about['vision'] ?? ''); ?></textarea>
            </div>

            <div class="mb-3">
              <label class="form-label fw-semibold">Misi Kami <span class="text-danger">*</span></label>
              <textarea class="form-control rounded-3" name="mission" rows="5" required placeholder="Contoh:&#10;1. Memberikan pelayanan ramah&#10;2. Meningkatkan fasilitas medis..."><?php echo html_escape($about['mission'] ?? ''); ?></textarea>
              <div class="form-text text-muted">Tekan <kbd>Enter</kbd> (baris baru) untuk memisahkan setiap poin misi.</div>
            </div>
          </div>

          <div class="admin-card">
            <h5 class="fw-bold text-primary-dark mb-3"><i class="bi bi-geo-alt-fill me-2 text-primary"></i> Lokasi & Kontak Medis</h5>

            <div class="mb-3">
              <label class="form-label fw-semibold">Alamat Lengkap Rumah Sakit <span class="text-danger">*</span></label>
              <input type="text" class="form-control rounded-3" name="address" value="<?php echo html_escape($about['address'] ?? ''); ?>" required>
            </div>

            <div class="row g-3 mb-3">
              <div class="col-md-6">
                <label class="form-label fw-semibold">Nomor Telepon / WhatsApp <span class="text-danger">*</span></label>
                <input type="text" class="form-control rounded-3" name="phone" value="<?php echo html_escape($about['phone'] ?? ''); ?>" required>
              </div>
              <div class="col-md-6">
                <label class="form-label fw-semibold">Alamat Email Resmi <span class="text-danger">*</span></label>
                <input type="email" class="form-control rounded-3" name="email" value="<?php echo html_escape($about['email'] ?? ''); ?>" required>
              </div>
            </div>

            <div class="mb-3">
              <label class="form-label fw-semibold">Google Maps Embed URL</label>
              <textarea class="form-control rounded-3" name="maps_url" rows="3"><?php echo html_escape($about['maps_url'] ?? ''); ?></textarea>
            </div>
          </div>
        </div>

        <!-- Sidebar Actions & Image Preview -->
        <div class="col-lg-4">
          <div class="admin-card admin-sticky-card mb-4">
            <h5 class="fw-bold text-primary-dark mb-3"><i class="bi bi-image-fill me-2 text-primary"></i> Gambar Foto Profil</h5>

            <div class="mb-3 text-center">
              <?php $about_img_url = base_url($about['image'] ?? 'assets/images/hero_mother_baby.png'); ?>
              <a id="aboutImageOriginalLink" href="<?php echo $about_img_url; ?>" target="_blank" title="Klik untuk lihat file foto original">
                <img id="aboutImagePreview" src="<?php echo $about_img_url; ?>" alt="Foto Profil" class="img-fluid rounded-3 shadow-sm border mb-2" style="max-height: 200px; width: 100%; object-fit: cover;">
              </a>
              <div>
                <a id="aboutImageOriginalBtn" href="<?php echo $about_img_url; ?>" target="_blank" class="small text-primary fw-semibold text-decoration-none">
                  <i class="bi bi-box-arrow-up-right me-1"></i>Lihat File Original
                </a>
              </div>
            </div>

            <div class="mb-4">
              <label class="form-label fw-semibold">Ganti Gambar Profil</label>
              <input type="file" class="form-control rounded-3" name="image" id="aboutImageInput" accept="image/*">
              <div class="form-text">Format: JPG, PNG, WEBP, GIF, BMP, AVIF. Tanpa batas ukuran file (kualitas original).</div>
            </div>

            <button type="submit" class="btn btn-primary-custom w-100 py-3 justify-content-center fw-bold fs-6">
              <i class="bi bi-check-circle-fill me-2"></i> Simpan Perubahan
            </button>
          </div>
        </div>
      </div>
    </form>
  </div>
</main>

<script>
document.addEventListener('DOMContentLoaded', function() {
  const aboutInput = document.getElementById('aboutImageInput');
  if (aboutInput) {
    aboutInput.addEventListener('change', function() {
      if (this.files && this.files[0]) {
        const fileUrl = URL.createObjectURL(this.files[0]);
        const preview = document.getElementById('aboutImagePreview');
        const link1 = document.getElementById('aboutImageOriginalLink');
        const link2 = document.getElementById('aboutImageOriginalBtn');
        if (preview) preview.src = fileUrl;
        if (link1) link1.href = fileUrl;
        if (link2) link2.href = fileUrl;
      }
    });
  }
});
</script>

<?php $this->view('admin/layouts/footer'); ?>
