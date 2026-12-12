<?php $this->view('admin/layouts/header'); ?>
<?php $this->view('admin/layouts/sidebar'); ?>
<main class="admin-content">
  <header class="admin-header d-flex flex-column flex-lg-row justify-content-between align-items-stretch align-items-lg-center gap-3">
    <div class="d-flex align-items-center gap-2">
      <button class="btn btn-outline-secondary btn-sm d-lg-none rounded-3 py-1 px-2 flex-shrink-0" id="adminSidebarToggle" aria-label="Toggle Menu">
        <i class="bi bi-list fs-5"></i>
      </button>
      <div class="overflow-hidden">
        <h4 class="fw-bold text-primary-dark mb-0 fs-5 fs-sm-4 text-truncate">Kelola Dokter & Jadwal Praktik</h4>
        <p class="small text-muted mb-0 d-none d-sm-block">Tambah, edit, dan kelola profil dokter spesialis serta jam kerja.</p>
      </div>
    </div>
    <div class="d-flex flex-wrap gap-2 align-items-center">
      <a href="<?php echo site_url('admin/categories'); ?>" class="btn btn-outline-secondary btn-sm rounded-pill px-3 flex-grow-1 flex-sm-grow-0 text-center">
        <i class="bi bi-tags-fill me-1"></i> Kategori
      </a>
      <button class="btn btn-outline-custom btn-sm rounded-pill px-3 flex-grow-1 flex-sm-grow-0 text-center" data-bs-toggle="modal" data-bs-target="#modalAddSchedule">
        <i class="bi bi-calendar-plus-fill me-1"></i> + Jadwal
      </button>
      <button class="btn btn-primary-custom btn-sm rounded-pill px-3 flex-grow-1 flex-sm-grow-0 text-center" data-bs-toggle="modal" data-bs-target="#modalAddDoctor">
        <i class="bi bi-person-plus-fill me-1"></i> + Dokter Baru
      </button>
    </div>
  </header>

  <div class="admin-page-body">
    <?php
      $category_map = array();
      if (!empty($categories)) {
        foreach ($categories as $cat_item) {
          $cat_key = strtolower(trim((string)$cat_item['slug']));
          $category_map[$cat_key] = array(
            'slug' => trim((string)$cat_item['slug']),
            'name' => $cat_item['name']
          );
        }
      }
    ?>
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
        <table class="table table-hover align-middle mb-0" style="min-width: 680px;">
          <thead class="table-light">
            <tr>
              <th class="ps-3">Foto</th>
              <th>Nama Dokter</th>
              <th>Spesialisasi</th>
              <th>Kategori</th>
              <th>Jadwal Praktik</th>
              <th>Status</th>
              <th class="text-end pe-3 text-nowrap">Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php if (!empty($doctors)): ?>
              <?php foreach ($doctors as $doc): ?>
                <tr>
                  <td class="ps-3">
                    <a href="<?php echo base_url($doc['photo']); ?>" target="_blank" title="Lihat file foto original">
                      <img src="<?php echo base_url($doc['photo']); ?>" alt="<?php echo html_escape($doc['name']); ?>" class="rounded-3 shadow-sm" style="width: 48px; height: 48px; object-fit: cover;">
                    </a>
                  </td>
                  <td class="fw-bold text-primary-dark"><?php echo html_escape($doc['name']); ?></td>
                  <td><span class="badge bg-soft-primary text-primary"><?php echo html_escape($doc['specialty']); ?></span></td>
                  <?php
                    $doc_cat_raw = trim((string)($doc['category'] ?? ''));
                    $doc_cat_key = strtolower($doc_cat_raw);
                    $doc_cat_slug = isset($category_map[$doc_cat_key]) ? $category_map[$doc_cat_key]['slug'] : $doc_cat_raw;
                    $doc_cat_title = isset($category_map[$doc_cat_key]) ? $category_map[$doc_cat_key]['name'] : $doc_cat_raw;
                  ?>
                  <td>
                    <?php if ($doc_cat_slug !== ''): ?>
                      <span class="badge bg-light text-dark border text-nowrap" title="<?php echo html_escape($doc_cat_title); ?>"><?php echo html_escape($doc_cat_slug); ?></span>
                    <?php else: ?>
                      <span class="badge bg-warning text-dark">Belum Diatur</span>
                    <?php endif; ?>
                  </td>
                  <td>
                    <?php if (!empty($doc['schedules'])): ?>
                      <div class="d-flex flex-column gap-1">
                        <?php foreach ($doc['schedules'] as $sched): ?>
                          <div class="d-flex align-items-center justify-content-between bg-light rounded px-2 py-1 small border">
                            <span><i class="bi bi-clock-history me-1 text-primary"></i> <strong><?php echo html_escape($sched['days']); ?>:</strong> <?php echo html_escape($sched['time_slot']); ?></span>
                            <?php if (isset($sched['id'])): ?>
                              <a href="<?php echo site_url('admin/schedule_delete/' . $sched['id']); ?>" class="text-danger ms-2" title="Hapus Jam Praktik Ini" onclick="return confirm('Hapus jam praktik ini?');">
                                <i class="bi bi-x-circle-fill"></i>
                              </a>
                            <?php endif; ?>
                          </div>
                        <?php endforeach; ?>
                      </div>
                    <?php else: ?>
                      <span class="text-muted small">Belum ada jadwal</span>
                    <?php endif; ?>
                    <button class="btn btn-link btn-sm p-0 text-primary mt-1 text-decoration-none btn-add-sched-for-doc" data-bs-toggle="modal" data-bs-target="#modalAddSchedule" data-doctor-id="<?php echo $doc['id']; ?>">
                      <i class="bi bi-plus-circle me-1"></i>+ Tambah Jam Praktik
                    </button>
                  </td>
                  <td>
                    <?php if (($doc['status'] ?? 'active') === 'active'): ?>
                      <span class="badge bg-success">AKTIF</span>
                    <?php else: ?>
                      <span class="badge bg-secondary">NONAKTIF</span>
                    <?php endif; ?>
                  </td>
                  <td class="text-end pe-3 text-nowrap">
                    <button type="button" class="btn btn-sm btn-outline-primary rounded-pill px-3 me-1 btn-edit-doctor" 
                      data-bs-toggle="modal" 
                      data-bs-target="#modalEditDoctor" 
                      data-id="<?php echo $doc['id']; ?>"
                      data-name="<?php echo html_escape($doc['name']); ?>"
                      data-specialty="<?php echo html_escape($doc['specialty']); ?>"
                      data-category="<?php echo html_escape($doc['category']); ?>"
                      data-status="<?php echo html_escape($doc['status'] ?? 'active'); ?>"
                      data-photo="<?php echo html_escape($doc['photo']); ?>"
                      data-photo-url="<?php echo base_url($doc['photo']); ?>">
                      <i class="bi bi-pencil-square me-1"></i> Edit
                    </button>
                    <a href="<?php echo site_url('admin/doctor_delete/' . $doc['id']); ?>" class="btn btn-sm btn-outline-danger rounded-pill px-3" onclick="return confirm('Yakin ingin menghapus dokter beserta seluruh jadwalnya?');">
                      <i class="bi bi-trash-fill me-1"></i> Hapus
                    </a>
                  </td>
                </tr>
              <?php endforeach; ?>
            <?php else: ?>
              <tr>
                <td colspan="7" class="text-center py-5 text-muted">Belum ada data dokter.</td>
              </tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</main>

<!-- Modal Add Doctor -->
<div class="modal fade" id="modalAddDoctor" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content rounded-4 border-0 shadow-lg">
      <div class="modal-header bg-primary-dark text-white p-4">
        <h5 class="modal-title fw-bold text-white mb-0"><i class="bi bi-person-plus-fill me-2 text-accent"></i> Tambah Dokter Baru</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form action="<?php echo site_url('admin/doctor_add'); ?>" method="POST" enctype="multipart/form-data">
        <div class="modal-body p-4">
          <div class="mb-3">
            <label class="form-label fw-semibold">Nama Lengkap & Gelar <span class="text-danger">*</span></label>
            <input type="text" class="form-control rounded-3" name="name" placeholder="dr. Annisa Rahma, Sp.OG" required>
          </div>
          <div class="mb-3">
            <label class="form-label fw-semibold">Spesialisasi <span class="text-danger">*</span></label>
            <input type="text" class="form-control rounded-3" name="specialty" placeholder="Spesialis Kebidanan & Kandungan" required>
          </div>
          <div class="mb-3">
            <label class="form-label fw-semibold">Kategori Spesialis <span class="text-danger">*</span></label>
            <select class="form-select rounded-3" name="category" required>
              <?php if (!empty($categories)): ?>
                <?php foreach ($categories as $cat): ?>
                  <option value="<?php echo html_escape(trim((string)$cat['slug'])); ?>"><?php echo html_escape($cat['name']); ?></option>
                <?php endforeach; ?>
              <?php else: ?>
                <option value="sp-og">Spesialis Obgyn (Sp.OG)</option>
                <option value="sp-a">Spesialis Anak (Sp.A)</option>
              <?php endif; ?>
            </select>
          </div>
          <div class="mb-3">
            <label class="form-label fw-semibold">Hari Praktik Awal</label>
            <input type="text" class="form-control rounded-3" name="days" placeholder="Senin - Rabu">
          </div>
          <div class="mb-3">
            <label class="form-label fw-semibold">Jam Praktik Awal</label>
            <input type="text" class="form-control rounded-3" name="time_slot" placeholder="08.00 - 12.00 WIB">
          </div>
          <div class="mb-3">
            <label class="form-label fw-semibold">Pilih Foto Dokter <span class="text-danger">*</span></label>
            <input type="file" class="form-control rounded-3" name="photo" accept="image/*" required>
            <div class="form-text">Format: JPG, PNG, WEBP, GIF, BMP, AVIF. Tanpa batas ukuran file (kualitas original).</div>
          </div>
        </div>
        <div class="modal-footer border-0 px-4 pb-4">
          <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-primary-custom px-4">Upload & Simpan Dokter</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Modal Edit Doctor -->
<div class="modal fade" id="modalEditDoctor" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content rounded-4 border-0 shadow-lg">
      <div class="modal-header bg-primary-dark text-white p-4">
        <h5 class="modal-title fw-bold text-white mb-0"><i class="bi bi-pencil-square me-2 text-accent"></i> Edit Data Dokter</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form action="<?php echo site_url('admin/doctor_edit'); ?>" method="POST" enctype="multipart/form-data">
        <input type="hidden" name="id" id="editDoctorId">
        <input type="hidden" name="old_photo" id="editDoctorOldPhoto">
        <div class="modal-body p-4">
          <div class="mb-3">
            <label class="form-label fw-semibold">Nama Lengkap & Gelar <span class="text-danger">*</span></label>
            <input type="text" class="form-control rounded-3" name="name" id="editDoctorName" placeholder="dr. Annisa Rahma, Sp.OG" required>
          </div>
          <div class="mb-3">
            <label class="form-label fw-semibold">Spesialisasi <span class="text-danger">*</span></label>
            <input type="text" class="form-control rounded-3" name="specialty" id="editDoctorSpecialty" placeholder="Spesialis Kebidanan & Kandungan" required>
          </div>
          <div class="mb-3">
            <label class="form-label fw-semibold">Kategori Spesialis <span class="text-danger">*</span></label>
            <select class="form-select rounded-3" name="category" id="editDoctorCategory" required>
              <?php if (!empty($categories)): ?>
                <?php foreach ($categories as $cat): ?>
                  <option value="<?php echo html_escape(trim((string)$cat['slug'])); ?>"><?php echo html_escape($cat['name']); ?></option>
                <?php endforeach; ?>
              <?php else: ?>
                <option value="sp-og">Spesialis Obgyn (Sp.OG)</option>
                <option value="sp-a">Spesialis Anak (Sp.A)</option>
              <?php endif; ?>
            </select>
          </div>
          <div class="mb-3">
            <label class="form-label fw-semibold">Status Dokter <span class="text-danger">*</span></label>
            <select class="form-select rounded-3" name="status" id="editDoctorStatus" required>
              <option value="active">Aktif (Ditampilkan di Website)</option>
              <option value="inactive">Nonaktif (Disembunyikan)</option>
            </select>
          </div>
          <div class="mb-3">
            <label class="form-label fw-semibold">Foto Dokter</label>
            <div class="d-flex align-items-center gap-3 mb-2 p-2 border rounded-3 bg-light">
              <img id="editDoctorPhotoPreview" src="<?php echo base_url('assets/images/doctor_annisa.png'); ?>" alt="Foto Dokter" class="rounded-3 shadow-sm" style="width: 56px; height: 56px; object-fit: cover;">
              <div>
                <div class="small text-muted">Foto saat ini. Unggah file baru di bawah jika ingin mengubah foto.</div>
                <a id="editDoctorPhotoOriginalLink" href="<?php echo base_url('assets/images/doctor_annisa.png'); ?>" target="_blank" class="small text-primary fw-semibold text-decoration-none"><i class="bi bi-box-arrow-up-right me-1"></i>Lihat File Original</a>
              </div>
            </div>
            <input type="file" class="form-control rounded-3" name="photo" id="editDoctorPhoto" accept="image/*">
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

<!-- Modal Add Schedule -->
<div class="modal fade" id="modalAddSchedule" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content rounded-4 border-0 shadow-lg">
      <div class="modal-header bg-primary-dark text-white p-4">
        <h5 class="modal-title fw-bold text-white mb-0"><i class="bi bi-calendar-plus-fill me-2 text-accent"></i> Tambah Jadwal Praktik</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form action="<?php echo site_url('admin/schedule_add'); ?>" method="POST">
        <div class="modal-body p-4">
          <div class="mb-3">
            <label class="form-label fw-semibold">Pilih Dokter Spesialis <span class="text-danger">*</span></label>
            <select class="form-select rounded-3" id="selectScheduleDoctorId" name="doctor_id" required>
              <option value="" disabled selected>-- Pilih Dokter --</option>
              <?php if (!empty($doctors)): ?>
                <?php foreach ($doctors as $d): ?>
                  <option value="<?php echo $d['id']; ?>"><?php echo html_escape($d['name']); ?> (<?php echo html_escape($d['specialty']); ?>)</option>
                <?php endforeach; ?>
              <?php endif; ?>
            </select>
          </div>
          <div class="mb-3">
            <label class="form-label fw-semibold">Hari Praktik <span class="text-danger">*</span></label>
            <input type="text" class="form-control rounded-3" name="days" placeholder="Contoh: Kamis - Sabtu / Minggu" required>
          </div>
          <div class="mb-3">
            <label class="form-label fw-semibold">Jam Praktik <span class="text-danger">*</span></label>
            <input type="text" class="form-control rounded-3" name="time_slot" placeholder="Contoh: 13.00 - 17.00 WIB" required>
          </div>
        </div>
        <div class="modal-footer border-0 px-4 pb-4">
          <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-primary-custom px-4">Simpan Jadwal</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
  const modalSchedule = document.getElementById('modalAddSchedule');
  if (modalSchedule) {
    modalSchedule.addEventListener('show.bs.modal', function(e) {
      const trigger = e.relatedTarget;
      if (trigger) {
        const docId = trigger.getAttribute('data-doctor-id');
        const select = document.getElementById('selectScheduleDoctorId');
        if (select && docId) {
          select.value = docId;
        }
      }
    });
  }

  const modalEditDoctor = document.getElementById('modalEditDoctor');
  if (modalEditDoctor) {
    modalEditDoctor.addEventListener('show.bs.modal', function(e) {
      const trigger = e.relatedTarget;
      if (trigger) {
        document.getElementById('editDoctorId').value = trigger.getAttribute('data-id') || '';
        document.getElementById('editDoctorOldPhoto').value = trigger.getAttribute('data-photo') || '';
        document.getElementById('editDoctorName').value = trigger.getAttribute('data-name') || '';
        document.getElementById('editDoctorSpecialty').value = trigger.getAttribute('data-specialty') || '';
        const rawCat = (trigger.getAttribute('data-category') || '').trim();
        const catSelect = document.getElementById('editDoctorCategory');
        if (catSelect) {
          catSelect.value = rawCat;
          if (!catSelect.value && rawCat) {
            const matchedOption = Array.from(catSelect.options).find(
              opt => opt.value.trim().toLowerCase() === rawCat.toLowerCase()
            );
            if (matchedOption) {
              catSelect.value = matchedOption.value;
            }
          }
          if (!catSelect.value && catSelect.options.length > 0) {
            catSelect.selectedIndex = 0;
          }
        }
        document.getElementById('editDoctorStatus').value = trigger.getAttribute('data-status') || 'active';

        const photoUrl = trigger.getAttribute('data-photo-url');
        const preview = document.getElementById('editDoctorPhotoPreview');
        const origLink = document.getElementById('editDoctorPhotoOriginalLink');
        if (preview && photoUrl) {
          preview.src = photoUrl;
        }
        if (origLink && photoUrl) {
          origLink.href = photoUrl;
        }

        const photoInput = document.getElementById('editDoctorPhoto');
        if (photoInput) {
          photoInput.value = '';
        }
      }
    });

    const photoInput = document.getElementById('editDoctorPhoto');
    if (photoInput) {
      photoInput.addEventListener('change', function() {
        if (this.files && this.files[0]) {
          const fileUrl = URL.createObjectURL(this.files[0]);
          const preview = document.getElementById('editDoctorPhotoPreview');
          const origLink = document.getElementById('editDoctorPhotoOriginalLink');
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
