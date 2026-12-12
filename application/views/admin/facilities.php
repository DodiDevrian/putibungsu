<?php $this->view('admin/layouts/header'); ?>
<?php $this->view('admin/layouts/sidebar'); ?>
<main class="admin-content">
  <header class="admin-header d-flex flex-column flex-sm-row justify-content-between align-items-stretch align-items-sm-center gap-2">
    <div class="d-flex align-items-center gap-2">
      <button class="btn btn-outline-secondary btn-sm d-lg-none rounded-3 py-1 px-2 flex-shrink-0" id="adminSidebarToggle" aria-label="Toggle Menu">
        <i class="bi bi-list fs-5"></i>
      </button>
      <div class="overflow-hidden">
        <h4 class="fw-bold text-primary-dark mb-0 fs-5 fs-sm-4 text-truncate">Fasilitas & Pelayanan</h4>
        <p class="small text-muted mb-0 d-none d-sm-block">Kelola fasilitas kebidanan, poliklinik, kamar inap, dan UGD 24 Jam.</p>
      </div>
    </div>
    <button class="btn btn-primary-custom btn-sm rounded-pill px-3 flex-shrink-0 align-self-start align-self-sm-center" data-bs-toggle="modal" data-bs-target="#modalAddFacility">
      <i class="bi bi-plus-circle-fill me-1"></i> + Tambah Fasilitas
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
              <th class="ps-3">Foto</th>
              <th>Nama Fasilitas / Layanan</th>
              <th>Tag / Badge</th>
              <th>Kategori</th>
              <th>Deskripsi Singkat</th>
              <th class="text-end pe-3 text-nowrap">Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php if (!empty($facilities)): ?>
              <?php foreach ($facilities as $item): ?>
                <tr>
                  <td class="ps-3">
                    <a href="<?php echo base_url($item['photo']); ?>" target="_blank" title="Lihat file foto original">
                      <img src="<?php echo base_url($item['photo']); ?>" alt="<?php echo html_escape($item['title']); ?>" class="rounded-3 shadow-sm" style="width: 56px; height: 42px; object-fit: cover;">
                    </a>
                  </td>
                  <td class="fw-bold text-primary-dark"><?php echo html_escape($item['title']); ?></td>
                  <td><span class="badge bg-secondary"><?php echo html_escape($item['tag']); ?></span></td>
                  <td><span class="badge bg-primary"><?php echo strtoupper(html_escape($item['category'])); ?></span></td>
                  <td class="small text-muted" style="max-width: 320px;"><?php echo html_escape($item['description']); ?></td>
                  <td class="text-end pe-3 text-nowrap">
                    <button type="button" class="btn btn-sm btn-outline-primary rounded-pill px-3 me-1 btn-edit-facility"
                      data-bs-toggle="modal"
                      data-bs-target="#modalEditFacility"
                      data-id="<?php echo $item['id']; ?>"
                      data-title="<?php echo html_escape($item['title']); ?>"
                      data-tag="<?php echo html_escape($item['tag']); ?>"
                      data-category="<?php echo html_escape($item['category']); ?>"
                      data-description="<?php echo html_escape($item['description']); ?>"
                      data-photo="<?php echo html_escape($item['photo']); ?>"
                      data-photo-url="<?php echo base_url($item['photo']); ?>">
                      <i class="bi bi-pencil-square me-1"></i> Edit
                    </button>
                    <a href="<?php echo site_url('admin/facility_delete/' . $item['id']); ?>" class="btn btn-sm btn-outline-danger rounded-pill px-3" onclick="return confirm('Hapus fasilitas ini?');">
                      <i class="bi bi-trash-fill me-1"></i> Hapus
                    </a>
                  </td>
                </tr>
              <?php endforeach; ?>
            <?php else: ?>
              <tr>
                <td colspan="6" class="text-center py-5 text-muted">Belum ada data fasilitas.</td>
              </tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</main>

<!-- Modal Add Facility -->
<div class="modal fade" id="modalAddFacility" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content rounded-4 border-0 shadow-lg">
      <div class="modal-header bg-primary-dark text-white p-4">
        <h5 class="modal-title fw-bold text-white mb-0"><i class="bi bi-plus-circle-fill me-2 text-accent"></i> Tambah Fasilitas Baru</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form action="<?php echo site_url('admin/facility_add'); ?>" method="POST" enctype="multipart/form-data">
        <div class="modal-body p-4">
          <div class="mb-3">
            <label class="form-label fw-semibold">Nama Layanan / Fasilitas <span class="text-danger">*</span></label>
            <input type="text" class="form-control rounded-3" name="title" placeholder="Contoh: USG 4D Real-Time" required>
          </div>
          <div class="mb-3">
            <label class="form-label fw-semibold">Tag Badge <span class="text-danger">*</span></label>
            <input type="text" class="form-control rounded-3" name="tag" placeholder="Teknologi HD" required>
          </div>
          <div class="mb-3">
            <label class="form-label fw-semibold">Kategori <span class="text-danger">*</span></label>
            <select class="form-select rounded-3" name="category" required>
              <option value="unggulan">Layanan Unggulan</option>
              <option value="rawat-jalan">Rawat Jalan (Poli)</option>
              <option value="rawat-inap">Rawat Inap</option>
              <option value="radiologi">Radiologi</option>
              <option value="24jam">Layanan 24 Jam</option>
            </select>
          </div>
          <div class="mb-3">
            <label class="form-label fw-semibold">Deskripsi Singkat</label>
            <textarea class="form-control rounded-3" name="description" rows="3" placeholder="Tulis deskripsi fasilitas..." required></textarea>
          </div>
          <div class="mb-3">
            <label class="form-label fw-semibold">Pilih File Foto Fasilitas <span class="text-danger">*</span></label>
            <input type="file" class="form-control rounded-3" name="photo" accept="image/*" required>
            <div class="form-text">Format: JPG, PNG, WEBP, GIF, BMP, AVIF. Tanpa batas ukuran file (kualitas original).</div>
          </div>
        </div>
        <div class="modal-footer border-0 px-4 pb-4">
          <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-primary-custom px-4">Upload & Simpan Fasilitas</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Modal Edit Facility -->
<div class="modal fade" id="modalEditFacility" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content rounded-4 border-0 shadow-lg">
      <div class="modal-header bg-primary-dark text-white p-4">
        <h5 class="modal-title fw-bold text-white mb-0"><i class="bi bi-pencil-square me-2 text-accent"></i> Edit Data Fasilitas</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form action="<?php echo site_url('admin/facility_edit'); ?>" method="POST" enctype="multipart/form-data">
        <input type="hidden" name="id" id="editFacilityId">
        <input type="hidden" name="old_photo" id="editFacilityOldPhoto">
        <div class="modal-body p-4">
          <div class="mb-3">
            <label class="form-label fw-semibold">Nama Layanan / Fasilitas <span class="text-danger">*</span></label>
            <input type="text" class="form-control rounded-3" name="title" id="editFacilityTitle" placeholder="Contoh: USG 4D Real-Time" required>
          </div>
          <div class="mb-3">
            <label class="form-label fw-semibold">Tag Badge <span class="text-danger">*</span></label>
            <input type="text" class="form-control rounded-3" name="tag" id="editFacilityTag" placeholder="Teknologi HD" required>
          </div>
          <div class="mb-3">
            <label class="form-label fw-semibold">Kategori <span class="text-danger">*</span></label>
            <select class="form-select rounded-3" name="category" id="editFacilityCategory" required>
              <option value="unggulan">Layanan Unggulan</option>
              <option value="rawat-jalan">Rawat Jalan (Poli)</option>
              <option value="rawat-inap">Rawat Inap</option>
              <option value="radiologi">Radiologi</option>
              <option value="24jam">Layanan 24 Jam</option>
            </select>
          </div>
          <div class="mb-3">
            <label class="form-label fw-semibold">Deskripsi Singkat</label>
            <textarea class="form-control rounded-3" name="description" id="editFacilityDescription" rows="3" placeholder="Tulis deskripsi fasilitas..." required></textarea>
          </div>
          <div class="mb-3">
            <label class="form-label fw-semibold">Foto Fasilitas</label>
            <div class="d-flex align-items-center gap-3 mb-2 p-2 border rounded-3 bg-light">
              <img id="editFacilityPhotoPreview" src="<?php echo base_url('assets/images/service_usg4d.png'); ?>" alt="Foto Fasilitas" class="rounded-3 shadow-sm" style="width: 56px; height: 42px; object-fit: cover;">
              <div>
                <div class="small text-muted">Foto saat ini. Unggah file baru jika ingin menggantinya.</div>
                <a id="editFacilityPhotoOriginalLink" href="<?php echo base_url('assets/images/service_usg4d.png'); ?>" target="_blank" class="small text-primary fw-semibold text-decoration-none"><i class="bi bi-box-arrow-up-right me-1"></i>Lihat File Original</a>
              </div>
            </div>
            <input type="file" class="form-control rounded-3" name="photo" id="editFacilityPhoto" accept="image/*">
            <div class="form-text">Biarkan kosong jika tidak ingin mengubah foto. Format: JPG, PNG, WEBP, GIF, BMP, AVIF. Tanpa batas ukuran file (kualitas original).</div>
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
  const modalEditFacility = document.getElementById('modalEditFacility');
  if (modalEditFacility) {
    modalEditFacility.addEventListener('show.bs.modal', function(e) {
      const trigger = e.relatedTarget;
      if (trigger) {
        document.getElementById('editFacilityId').value = trigger.getAttribute('data-id') || '';
        document.getElementById('editFacilityOldPhoto').value = trigger.getAttribute('data-photo') || '';
        document.getElementById('editFacilityTitle').value = trigger.getAttribute('data-title') || '';
        document.getElementById('editFacilityTag').value = trigger.getAttribute('data-tag') || '';
        document.getElementById('editFacilityCategory').value = trigger.getAttribute('data-category') || 'unggulan';
        document.getElementById('editFacilityDescription').value = trigger.getAttribute('data-description') || '';

        const photoUrl = trigger.getAttribute('data-photo-url');
        const preview = document.getElementById('editFacilityPhotoPreview');
        const origLink = document.getElementById('editFacilityPhotoOriginalLink');
        if (preview && photoUrl) {
          preview.src = photoUrl;
        }
        if (origLink && photoUrl) {
          origLink.href = photoUrl;
        }

        const photoInput = document.getElementById('editFacilityPhoto');
        if (photoInput) {
          photoInput.value = '';
        }
      }
    });

    const photoInput = document.getElementById('editFacilityPhoto');
    if (photoInput) {
      photoInput.addEventListener('change', function() {
        if (this.files && this.files[0]) {
          const fileUrl = URL.createObjectURL(this.files[0]);
          const preview = document.getElementById('editFacilityPhotoPreview');
          const origLink = document.getElementById('editFacilityPhotoOriginalLink');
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
