  <!-- Footer Section -->
  <footer class="footer">
    <div class="container">
      <div class="row gy-4">
        <div class="col-lg-4">
          <div class="d-flex align-items-center justify-content-center justify-content-lg-start mb-3">
            <img src="<?php echo base_url('assets/logo/favicon.png'); ?>" alt="Logo RSIA PUTI BUNGSU" class="footer-logo-img">
          </div>
          <p class="small text-white-50">
            <?php echo html_escape($about['p1'] ?? 'Rumah Sakit Ibu dan Anak terpercaya dengan standar pelayanan kesehatan profesional, hangat, dan aman.'); ?>
          </p>
          <div class="d-flex gap-2 mt-3">
            <a target="_blank" href="https://www.facebook.com/rsia.bungsu/" class="social-icon-btn" aria-label="Facebook"><i class="bi bi-facebook"></i></a>
            <a target="_blank" href="https://www.instagram.com/rsiaputi/" class="social-icon-btn" aria-label="Instagram"><i class="bi bi-instagram"></i></a>
            <a target="_blank" href="https://www.youtube.com/@putibungsutv7720" class="social-icon-btn" aria-label="YouTube"><i class="bi bi-youtube"></i></a>
            <a target="_blank" href="https://wa.me/628117911729" class="social-icon-btn" aria-label="WhatsApp"><i class="bi bi-whatsapp"></i></a>
          </div>
        </div>

        <div class="col-lg-2 col-md-4">
          <h5>Menu Cepat</h5>
          <ul class="footer-links">
            <li><a href="<?php echo site_url(); ?>"><i class="bi bi-chevron-right me-1 text-accent small"></i> Beranda</a></li>
            <li><a href="<?php echo site_url('fasilitas'); ?>"><i class="bi bi-chevron-right me-1 text-accent small"></i> Fasilitas</a></li>
            <li><a href="<?php echo site_url('jadwal-dokter'); ?>"><i class="bi bi-chevron-right me-1 text-accent small"></i> Jadwal Dokter</a></li>
            <li><a href="<?php echo site_url('alur-pendaftaran'); ?>"><i class="bi bi-chevron-right me-1 text-accent small"></i> Alur Pendaftaran</a></li>
            <li><a href="<?php echo site_url('dokumentasi'); ?>"><i class="bi bi-chevron-right me-1 text-accent small"></i> Dokumentasi</a></li>
            <li><a href="<?php echo site_url('artikel'); ?>"><i class="bi bi-chevron-right me-1 text-accent small"></i> Artikel & Berita</a></li>
            <li><a href="<?php echo site_url('tentang-kami'); ?>"><i class="bi bi-chevron-right me-1 text-accent small"></i> Tentang Kami</a></li>
          </ul>
        </div>

        <div class="col-lg-3 col-md-4">
          <h5>Layanan Unggulan</h5>
          <ul class="footer-links">
            <li><a href="<?php echo site_url('fasilitas#layanan-unggulan'); ?>"><i class="bi bi-check2 me-1 text-accent"></i> USG 4D Real-Time</a></li>
            <li><a href="<?php echo site_url('fasilitas#layanan-unggulan'); ?>"><i class="bi bi-check2 me-1 text-accent"></i> Baby Spa & Hydrotherapy</a></li>
            <li><a href="<?php echo site_url('fasilitas#layanan-unggulan'); ?>"><i class="bi bi-check2 me-1 text-accent"></i> Prenatal Yoga & Senam Hamil</a></li>
            <li><a href="<?php echo site_url('fasilitas#rawat-inap'); ?>"><i class="bi bi-check2 me-1 text-accent"></i> Kamar Perawatan VIP</a></li>
            <li><a href="<?php echo site_url('fasilitas#layanan-24jam'); ?>"><i class="bi bi-check2 me-1 text-accent"></i> UGD & Ambulans 24 Jam</a></li>
          </ul>
        </div>

        <div class="col-lg-3 col-md-4">
          <h5>Kontak & Lokasi</h5>
          <ul class="footer-links small">
            <li class="d-flex gap-2">
              <i class="bi bi-geo-alt-fill text-accent fs-5"></i>
              <span><?php echo html_escape($about['address'] ?? 'Bandar Jaya, Lampung Tengah'); ?></span>
            </li>
            <li class="d-flex gap-2 align-items-center">
              <i class="bi bi-telephone-fill text-accent fs-5"></i>
              <span><?php echo html_escape($about['phone'] ?? '(0751) 123456'); ?></span>
            </li>
            <li class="d-flex gap-2 align-items-center">
              <i class="bi bi-whatsapp text-success fs-5"></i>
              <span>0812-3456-7890 (WA Registration)</span>
            </li>
            <li class="d-flex gap-2 align-items-center">
              <i class="bi bi-envelope-fill text-accent fs-5"></i>
              <span><?php echo html_escape($about['email'] ?? 'info@rsiaputibungsu.co.id'); ?></span>
            </li>
          </ul>
        </div>
      </div>

      <div class="footer-bottom d-flex flex-column flex-md-row justify-content-between align-items-center gap-2">
        <div>&copy; <?php echo date('Y'); ?> RSIA PUTI BUNGSU. All Rights Reserved.</div>
        <div class="text-white-50 small">Powered by Tim IT RSIA Puti Bungsu</div>
      </div>
    </div>
  </footer>

  <!-- Modal Pendaftaran Online & Janji Temu -->
  <div class="modal fade" id="modalRegistration" tabindex="-1" aria-labelledby="modalRegistrationLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-md">
      <div class="modal-content rounded-4 border-0 shadow-lg">
        <div class="modal-header border-0 pb-0 pt-4 px-4">
          <div>
            <span class="badge bg-soft-primary text-primary rounded-pill px-3 py-1 small fw-semibold mb-2">
              <i class="bi bi-calendar-check me-1"></i> Registrasi Online Pasien
            </span>
            <h5 class="modal-title fw-bold text-primary-dark" id="modalRegistrationLabel">Pendaftaran & Janji Temu Dokter</h5>
            <p class="small text-muted mb-0">Isi data pasien berikut untuk mendapatkan nomor antrean dan konfirmasi jadwal.</p>
          </div>
          <button type="button" class="btn-close align-self-start" data-bs-dismiss="modal" aria-label="Tutup"></button>
        </div>
        
        <form action="<?php echo site_url('alur-pendaftaran/submit'); ?>" method="POST" id="formRegistration">
          <div class="modal-body px-4 py-3">
            <div id="regAlertBox" class="d-none alert alert-danger py-2 px-3 small rounded-3 mb-3"></div>

            <div class="mb-3">
              <label for="regPatientName" class="form-label small fw-bold text-dark">Nama Lengkap Pasien <span class="text-danger">*</span></label>
              <div class="input-group">
                <span class="input-group-text bg-light border-end-0"><i class="bi bi-person text-muted"></i></span>
                <input type="text" class="form-control border-start-0" id="regPatientName" name="patient_name" placeholder="Nama lengkap ibu / anak" required>
              </div>
            </div>

            <div class="mb-3">
              <label for="regPhone" class="form-label small fw-bold text-dark">Nomor WhatsApp Aktif <span class="text-danger">*</span></label>
              <div class="input-group">
                <span class="input-group-text bg-light border-end-0"><i class="bi bi-whatsapp text-muted"></i></span>
                <input type="tel" class="form-control border-start-0" id="regPhone" name="phone" placeholder="Contoh: 081234567890" required>
              </div>
              <div class="form-text text-muted" style="font-size: 0.75rem;">Konfirmasi jadwal akan dikirimkan ke nomor WhatsApp ini.</div>
            </div>

            <div class="mb-3">
              <label for="regDoctorService" class="form-label small fw-bold text-dark">Poli / Layanan Medis Dituju <span class="text-danger">*</span></label>
              <div class="input-group">
                <span class="input-group-text bg-light border-end-0"><i class="bi bi-hospital text-muted"></i></span>
                <select class="form-select border-start-0" id="regDoctorService" name="doctor_service" required>
                  <option value="" disabled selected>Pilih Poliklinik atau Layanan Medis</option>
                  <option value="Poli Kebidanan & Kandungan (Sp.OG)">Poli Kebidanan & Kandungan (Sp.OG)</option>
                  <option value="Poli Kesehatan Anak & Pediatri (Sp.A)">Poli Kesehatan Anak & Pediatri (Sp.A)</option>
                  <option value="Pelayanan USG 4D Fetomaternal">Pelayanan USG 4D Real-Time</option>
                  <option value="Baby Spa & Hydrotherapy">Baby Spa & Pijat Stimulasi Bayi</option>
                  <option value="Prenatal Yoga & Senam Hamil">Prenatal Yoga & Senam Hamil</option>
                  <option value="Poli Gigi & Mulut">Poli Gigi & Mulut</option>
                  <option value="Poli Umum & Medical Checkup">Poli Umum & Medical Checkup</option>
                  <option value="Layanan Radiologi & Diagnostik">Layanan Radiologi & Diagnostik</option>
                  <option value="Layanan Persalinan & Rawat Inap">Layanan Persalinan & Rawat Inap</option>
                </select>
              </div>
            </div>

            <div class="mb-3">
              <label for="regAppointmentDate" class="form-label small fw-bold text-dark">Rencana Tanggal Kunjungan <span class="text-danger">*</span></label>
              <div class="input-group">
                <span class="input-group-text bg-light border-end-0"><i class="bi bi-calendar-event text-muted"></i></span>
                <input type="date" class="form-control border-start-0" id="regAppointmentDate" name="appointment_date" min="<?php echo date('Y-m-d'); ?>" value="<?php echo date('Y-m-d'); ?>" required>
              </div>
            </div>

            <div class="p-3 bg-light rounded-3 text-muted small border" style="font-size: 0.78rem; line-height: 1.5;">
              <i class="bi bi-info-circle-fill text-primary me-1"></i> Setelah formulir dikirim, sistem akan membuka WhatsApp Customer Care RSIA PUTI BUNGSU untuk konfirmasi nomor antrean dokter secara instan.
            </div>
          </div>

          <div class="modal-footer border-0 px-4 pb-4 pt-0">
            <button type="button" class="btn btn-outline-secondary rounded-pill px-4" data-bs-dismiss="modal">Tutup</button>
            <button type="submit" id="regSubmitBtn" class="btn btn-primary-custom rounded-pill px-4 fw-bold">
              <i class="bi bi-whatsapp me-1.5"></i> Kirim & Konfirmasi WA
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <!-- Modal View Foto Dokter Spesialis -->
  <div class="modal fade" id="modalDoctorPhoto" tabindex="-1" aria-labelledby="doctorPhotoModalName" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 480px;">
      <div class="modal-content rounded-4 border-0 shadow-lg overflow-hidden">
        <div class="modal-header border-0 pb-2 pt-3 px-4 d-flex align-items-start justify-content-between gap-2">
          <div class="overflow-hidden">
            <h5 class="modal-title fw-bold text-primary-dark mb-1" id="doctorPhotoModalName">Foto Dokter</h5>
            <div class="doctor-spec small" id="doctorPhotoModalSpecWrap">
              <i class="bi bi-patch-check-fill me-1"></i><span id="doctorPhotoModalSpec"></span>
            </div>
          </div>
          <button type="button" class="btn-close mt-1 flex-shrink-0" data-bs-dismiss="modal" aria-label="Tutup"></button>
        </div>
        <div class="modal-body px-4 py-2 text-center">
          <div class="rounded-4 overflow-hidden bg-light border d-flex align-items-center justify-content-center" style="min-height: 260px;">
            <img id="doctorPhotoModalImg" src="" alt="" class="img-fluid w-100" style="max-height: 70vh; object-fit: contain;">
          </div>
        </div>
        <div class="modal-footer border-0 px-4 pb-3 pt-2 d-flex justify-content-end align-items-center">
          <button type="button" class="btn btn-sm btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Tutup</button>
        </div>
      </div>
    </div>
  </div>

  <!-- Bootstrap 5 JS Bundle -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <!-- Swiper.js Bundle -->
  <script src="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.min.js"></script>
  <!-- Custom JS -->
  <script src="<?php echo base_url('assets/js/main.js?v=' . (file_exists(FCPATH . 'assets/js/main.js') ? filemtime(FCPATH . 'assets/js/main.js') : '1')); ?>"></script>
  <script>
    // Handle Registration Modal AJAX submission
    const formReg = document.getElementById('formRegistration');
    if (formReg) {
      formReg.addEventListener('submit', function(e) {
        e.preventDefault();
        const submitBtn = document.getElementById('regSubmitBtn');
        const alertBox = document.getElementById('regAlertBox');
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Memproses...';
        alertBox.classList.add('d-none');

        const formData = new FormData(formReg);
        fetch('<?php echo site_url("alur-pendaftaran/submit"); ?>', {
          method: 'POST',
          body: formData,
          headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(res => res.json())
        .then(data => {
          if (data.success && data.whatsapp_url) {
            window.open(data.whatsapp_url, '_blank');
            formReg.reset();
            const modalEl = document.getElementById('modalRegistration');
            const modalInstance = bootstrap.Modal.getInstance(modalEl);
            if (modalInstance) {
              modalInstance.hide();
            }
            alert('Pendaftaran berhasil disimpan! Halaman konfirmasi WhatsApp dibuka.');
          } else {
            alertBox.textContent = data.message || 'Terjadi kesalahan, silakan coba lagi.';
            alertBox.classList.remove('d-none');
          }
        })
        .catch(err => {
          // Fallback submit regular form
          formReg.submit();
        })
        .finally(() => {
          submitBtn.disabled = false;
          submitBtn.innerHTML = '<i class="bi bi-whatsapp me-1.5"></i> Kirim & Konfirmasi WA';
        });
      });
    }
  </script>
</body>
</html>
