<?php $this->view('admin/layouts/header'); ?>
<?php $this->view('admin/layouts/sidebar'); ?>
<main class="admin-content">
  <header class="admin-header d-flex flex-column flex-sm-row justify-content-between align-items-stretch align-items-sm-center gap-2">
    <div class="d-flex align-items-center gap-2">
      <button class="btn btn-outline-secondary btn-sm d-lg-none rounded-3 py-1 px-2 flex-shrink-0" id="adminSidebarToggle" aria-label="Toggle Menu">
        <i class="bi bi-list fs-5"></i>
      </button>
      <div class="overflow-hidden">
        <h4 class="fw-bold text-primary-dark mb-0 fs-5 fs-sm-4 text-truncate">Testimoni Pasien</h4>
        <p class="small text-muted mb-0 d-none d-sm-block">Kelola review dan ulasan pasien yang tampil pada website.</p>
      </div>
    </div>
    <button class="btn btn-primary-custom btn-sm rounded-pill px-3 flex-shrink-0 align-self-start align-self-sm-center" data-bs-toggle="modal" data-bs-target="#modalAddTestimonial">
      <i class="bi bi-chat-left-quote-fill me-1"></i> + Tambah Testimoni
    </button>
  </header>

  <div class="admin-page-body">
    <?php if ($this->session->flashdata('success')): ?>
      <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-3 mb-4" role="alert">
        <i class="bi bi-check-circle-fill me-2"></i> <?php echo $this->session->flashdata('success'); ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
      </div>
    <?php endif; ?>

    <div class="admin-card">
      <div class="table-responsive">
        <table class="table table-hover align-middle mb-0" style="min-width: 680px;">
          <thead class="table-light">
            <tr>
              <th class="ps-3">Avatar</th>
              <th>Nama Pasien</th>
              <th>Status / Layanan</th>
              <th>Rating</th>
              <th>Isi Ulasan Testimoni</th>
              <th class="text-end pe-3 text-nowrap">Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php if (!empty($testimonials)): ?>
              <?php foreach ($testimonials as $testi): ?>
                <tr>
                  <td class="ps-3">
                    <a href="<?php echo base_url($testi['avatar']); ?>" target="_blank" title="Lihat file foto original">
                      <img src="<?php echo base_url($testi['avatar']); ?>" alt="<?php echo html_escape($testi['name']); ?>" class="rounded-circle shadow-sm" style="width: 44px; height: 44px; object-fit: cover;">
                    </a>
                  </td>
                  <td class="fw-bold text-primary-dark"><?php echo html_escape($testi['name']); ?></td>
                  <td><span class="badge bg-soft-primary text-primary"><?php echo html_escape($testi['role']); ?></span></td>
                  <td class="text-warning fs-6">
                    <?php for ($i = 0; $i < $testi['rating']; $i++): ?>
                      <i class="bi bi-star-fill"></i>
                    <?php endfor; ?>
                  </td>
                  <td class="small fst-italic text-muted" style="max-width: 340px;">"<?php echo html_escape($testi['testimonial']); ?>"</td>
                  <td class="text-end pe-3 text-nowrap">
                    <button type="button" class="btn btn-sm btn-outline-primary rounded-pill px-3 me-1 btn-edit-testimonial"
                      data-bs-toggle="modal"
                      data-bs-target="#modalEditTestimonial"
                      data-id="<?php echo $testi['id']; ?>"
                      data-name="<?php echo html_escape($testi['name']); ?>"
                      data-role="<?php echo html_escape($testi['role']); ?>"
                      data-rating="<?php echo html_escape($testi['rating']); ?>"
                      data-testimonial="<?php echo html_escape($testi['testimonial']); ?>"
                      data-avatar="<?php echo html_escape($testi['avatar']); ?>"
                      data-avatar-url="<?php echo base_url($testi['avatar']); ?>">
                      <i class="bi bi-pencil-square me-1"></i> Edit
                    </button>
                    <a href="<?php echo site_url('admin/testimonial_delete/' . $testi['id']); ?>" class="btn btn-sm btn-outline-danger rounded-pill px-3" onclick="return confirm('Hapus ulasan testimoni ini?');">
                      <i class="bi bi-trash-fill me-1"></i> Hapus
                    </a>
                  </td>
                </tr>
              <?php endforeach; ?>
            <?php else: ?>
              <tr>
                <td colspan="6" class="text-center py-5 text-muted">Belum ada testimoni pasien.</td>
              </tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</main>

<!-- Modal Add Testimonial -->
<div class="modal fade" id="modalAddTestimonial" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content rounded-4 border-0 shadow-lg">
      <div class="modal-header bg-primary-dark text-white p-4">
        <h5 class="modal-title fw-bold text-white mb-0"><i class="bi bi-chat-left-quote-fill me-2 text-accent"></i> Tambah Testimoni Baru</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form action="<?php echo site_url('admin/testimonial_add'); ?>" method="POST" enctype="multipart/form-data">
        <div class="modal-body p-4">
          <div class="mb-3">
            <label class="form-label fw-semibold">Nama Pasien <span class="text-danger">*</span></label>
            <input type="text" class="form-control rounded-3" name="name" placeholder="Ny. Rahmawati" required>
          </div>
          <div class="mb-3">
            <label class="form-label fw-semibold">Status / Perawatan <span class="text-danger">*</span></label>
            <input type="text" class="form-control rounded-3" name="role" placeholder="Masukkan Perawatan" required>
          </div>
          <div class="mb-3">
            <label class="form-label fw-semibold">Rating Bintang (1 - 5)</label>
            <select class="form-select rounded-3" name="rating">
              <option value="5" selected>5 Bintang (Sangat Puas)</option>
              <option value="4">4 Bintang (Puas)</option>
              <option value="3">3 Bintang (Cukup)</option>
            </select>
          </div>
          <div class="mb-3">
            <label class="form-label fw-semibold">Isi Ulasan Testimoni <span class="text-danger">*</span></label>
            <textarea class="form-control rounded-3" name="testimonial" rows="3" placeholder="Tuliskan ulasan pasien..." required></textarea>
          </div>
          <div class="mb-3">
            <label class="form-label fw-semibold">Pilih Foto Avatar Pasien <span class="text-danger">*</span></label>
            <input type="file" class="form-control rounded-3" name="avatar" accept="image/*" required>
            <div class="form-text">Format: JPG, PNG, WEBP, GIF, BMP, AVIF. Tanpa batas ukuran file (kualitas original).</div>
          </div>
        </div>
        <div class="modal-footer border-0 px-4 pb-4">
          <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-primary-custom px-4">Upload & Simpan Testimoni</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Modal Edit Testimonial -->
<div class="modal fade" id="modalEditTestimonial" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content rounded-4 border-0 shadow-lg">
      <div class="modal-header bg-primary-dark text-white p-4">
        <h5 class="modal-title fw-bold text-white mb-0"><i class="bi bi-pencil-square me-2 text-accent"></i> Edit Testimoni Pasien</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form action="<?php echo site_url('admin/testimonial_edit'); ?>" method="POST" enctype="multipart/form-data">
        <input type="hidden" name="id" id="editTestimonialId">
        <input type="hidden" name="old_avatar" id="editTestimonialOldAvatar">
        <div class="modal-body p-4">
          <div class="mb-3">
            <label class="form-label fw-semibold">Nama Pasien <span class="text-danger">*</span></label>
            <input type="text" class="form-control rounded-3" name="name" id="editTestimonialName" placeholder="Ny. Rahmawati" required>
          </div>
          <div class="mb-3">
            <label class="form-label fw-semibold">Status / Perawatan <span class="text-danger">*</span></label>
            <input type="text" class="form-control rounded-3" name="role" id="editTestimonialRole" placeholder="Masukkan Perawatan" required>
          </div>
          <div class="mb-3">
            <label class="form-label fw-semibold">Rating Bintang (1 - 5)</label>
            <select class="form-select rounded-3" name="rating" id="editTestimonialRating">
              <option value="5">5 Bintang (Sangat Puas)</option>
              <option value="4">4 Bintang (Puas)</option>
              <option value="3">3 Bintang (Cukup)</option>
              <option value="2">2 Bintang (Kurang)</option>
              <option value="1">1 Bintang (Sangat Kurang)</option>
            </select>
          </div>
          <div class="mb-3">
            <label class="form-label fw-semibold">Isi Ulasan Testimoni <span class="text-danger">*</span></label>
            <textarea class="form-control rounded-3" name="testimonial" id="editTestimonialText" rows="3" placeholder="Tuliskan ulasan pasien..." required></textarea>
          </div>
          <div class="mb-3">
            <label class="form-label fw-semibold">Foto Avatar Pasien</label>
            <div class="d-flex align-items-center gap-3 mb-2 p-2 border rounded-3 bg-light">
              <img id="editTestimonialAvatarPreview" src="<?php echo base_url('assets/images/doctor_annisa.png'); ?>" alt="Avatar Pasien" class="rounded-circle shadow-sm" style="width: 48px; height: 48px; object-fit: cover;">
              <div>
                <div class="small text-muted">Avatar saat ini. Unggah file baru jika ingin menggantinya.</div>
                <a id="editTestimonialAvatarOriginalLink" href="<?php echo base_url('assets/images/doctor_annisa.png'); ?>" target="_blank" class="small text-primary fw-semibold text-decoration-none"><i class="bi bi-box-arrow-up-right me-1"></i>Lihat File Original</a>
              </div>
            </div>
            <input type="file" class="form-control rounded-3" name="avatar" id="editTestimonialAvatar" accept="image/*">
            <div class="form-text">Biarkan kosong jika tidak ingin mengubah avatar. Format: JPG, PNG, WEBP, GIF, BMP, AVIF. Tanpa batas ukuran file (kualitas original).</div>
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
  const modalEditTestimonial = document.getElementById('modalEditTestimonial');
  if (modalEditTestimonial) {
    modalEditTestimonial.addEventListener('show.bs.modal', function(e) {
      const trigger = e.relatedTarget;
      if (trigger) {
        document.getElementById('editTestimonialId').value = trigger.getAttribute('data-id') || '';
        document.getElementById('editTestimonialOldAvatar').value = trigger.getAttribute('data-avatar') || '';
        document.getElementById('editTestimonialName').value = trigger.getAttribute('data-name') || '';
        document.getElementById('editTestimonialRole').value = trigger.getAttribute('data-role') || '';
        document.getElementById('editTestimonialRating').value = trigger.getAttribute('data-rating') || '5';
        document.getElementById('editTestimonialText').value = trigger.getAttribute('data-testimonial') || '';

        const avatarUrl = trigger.getAttribute('data-avatar-url');
        const preview = document.getElementById('editTestimonialAvatarPreview');
        const origLink = document.getElementById('editTestimonialAvatarOriginalLink');
        if (preview && avatarUrl) {
          preview.src = avatarUrl;
        }
        if (origLink && avatarUrl) {
          origLink.href = avatarUrl;
        }

        const avatarInput = document.getElementById('editTestimonialAvatar');
        if (avatarInput) {
          avatarInput.value = '';
        }
      }
    });

    const avatarInput = document.getElementById('editTestimonialAvatar');
    if (avatarInput) {
      avatarInput.addEventListener('change', function() {
        if (this.files && this.files[0]) {
          const fileUrl = URL.createObjectURL(this.files[0]);
          const preview = document.getElementById('editTestimonialAvatarPreview');
          const origLink = document.getElementById('editTestimonialAvatarOriginalLink');
          if (preview) {
            preview.src = fileUrl;
          }
          if (origLink) {
            origLink.href = fileUrl;
          }
        }
      });
    }
  }
});
</script>

<?php $this->view('admin/layouts/footer'); ?>
