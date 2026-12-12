  <!-- Subpage Header Banner -->
  <section class="subpage-header fade-section">
    <div class="container">
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb breadcrumb-custom">
          <li class="breadcrumb-item"><a href="<?php echo site_url(); ?>">Beranda</a></li>
          <li class="breadcrumb-item active" aria-current="page">Fasilitas & Pelayanan</li>
        </ol>
      </nav>
      <h1 class="fw-bold display-5 text-primary-dark">Fasilitas & Pelayanan Medis</h1>
      <p class="text-muted lead mb-0" style="max-width: 650px;">
        Komitmen RSIA PUTI BUNGSU menghadirkan pelayanan kesehatan komprehensif ibu dan anak dengan fasilitas medis modern dan ruang perawatan yang nyaman.
      </p>
    </div>
  </section>

  <!-- Category Nav Pills -->
  <section class="py-4 bg-white border-bottom sticky-top fade-section" style="top: 70px; z-index: 1020; backdrop-filter: blur(10px);">
    <div class="container">
      <ul class="nav nav-pills custom-pills justify-content-center" id="facilityPillsTab" role="tablist">
        <li class="nav-item" role="presentation">
          <button class="nav-link active" id="pills-unggulan-tab" data-bs-toggle="pill" data-bs-target="#pills-unggulan" type="button" role="tab"><i class="bi bi-star-fill me-1"></i> Layanan Unggulan</button>
        </li>
        <li class="nav-item" role="presentation">
          <button class="nav-link" id="pills-rawat-jalan-tab" data-bs-toggle="pill" data-bs-target="#pills-rawat-jalan" type="button" role="tab"><i class="bi bi-clipboard2-pulse me-1"></i> Rawat Jalan (Poli)</button>
        </li>
        <li class="nav-item" role="presentation">
          <button class="nav-link" id="pills-rawat-inap-tab" data-bs-toggle="pill" data-bs-target="#pills-rawat-inap" type="button" role="tab"><i class="bi bi-door-open-fill me-1"></i> Rawat Inap</button>
        </li>
        <li class="nav-item" role="presentation">
          <button class="nav-link" id="pills-radiologi-tab" data-bs-toggle="pill" data-bs-target="#pills-radiologi" type="button" role="tab"><i class="bi bi-file-earmark-medical me-1"></i> Radiologi</button>
        </li>
        <li class="nav-item" role="presentation">
          <button class="nav-link text-danger" id="pills-24jam-tab" data-bs-toggle="pill" data-bs-target="#pills-24jam" type="button" role="tab"><i class="bi bi-heart-pulse-fill me-1"></i> Layanan 24 Jam</button>
        </li>
      </ul>
    </div>
  </section>

  <!-- Tab Content Area -->
  <section class="py-5 fade-section">
    <div class="container">
      <div class="tab-content" id="facilityPillsTabContent">
        
        <!-- Tab 1: Layanan Unggulan -->
        <div class="tab-pane fade show active" id="pills-unggulan" role="tabpanel">
          <div class="row g-4">
            <?php if (!empty($unggulan)): ?>
              <?php foreach ($unggulan as $item): ?>
                <div class="col-md-4">
                  <div class="custom-card">
                    <div class="card-img-wrapper">
                      <img src="<?php echo base_url($item['photo']); ?>" alt="<?php echo html_escape($item['title']); ?>">
                    </div>
                    <div class="card-body-custom">
                      <div class="card-tag"><?php echo html_escape($item['tag']); ?></div>
                      <h4 class="fw-bold mb-2 fs-5"><?php echo html_escape($item['title']); ?></h4>
                      <p class="text-muted small mb-4 flex-grow-1"><?php echo html_escape($item['description']); ?></p>
                    </div>
                  </div>
                </div>
              <?php endforeach; ?>
            <?php endif; ?>
          </div>
        </div>

        <!-- Tab 2: Rawat Jalan (Poliklinik) -->
        <div class="tab-pane fade" id="pills-rawat-jalan" role="tabpanel">
          <div class="row g-4">
            <div class="col-md-4">
              <div class="custom-card">
                <div class="card-body-custom p-4">
                  <div class="badge badge-custom mb-3"><i class="bi bi-gender-female"></i> Poli Kandungan</div>
                  <h4 class="fw-bold mb-2 fs-5">Poliklinik Kebidanan & Kandungan</h4>
                  <p class="text-muted small mb-3">Konsultasi kehamilan rutin, pemeriksaan pap smear, penanganan kehamilan risiko tinggi, dan program hamil (promil).</p>
                  <div class="schedule-item bg-light p-2 rounded mb-3">
                    <span class="small fw-semibold text-muted">Jadwal Operasional:</span>
                    <span class="badge bg-primary">Senin - Sabtu</span>
                  </div>
                  <a href="<?php echo site_url('jadwal-dokter'); ?>" class="btn btn-outline-custom w-100 justify-content-center">Cek Dokter Spesialis</a>
                </div>
              </div>
            </div>

            <div class="col-md-4">
              <div class="custom-card">
                <div class="card-body-custom p-4">
                  <div class="badge badge-custom mb-3"><i class="bi bi-emoji-smile"></i> Poli Anak</div>
                  <h4 class="fw-bold mb-2 fs-5">Poliklinik Anak & Tumbuh Kembang</h4>
                  <p class="text-muted small mb-3">Pemeriksaan kesehatan bayi/anak, imunisasi dasar & lanjutan, pemantauan gizi, serta konsultasi tumbuh kembang anak.</p>
                  <div class="schedule-item bg-light p-2 rounded mb-3">
                    <span class="small fw-semibold text-muted">Jadwal Operasional:</span>
                    <span class="badge bg-primary">Senin - Sabtu</span>
                  </div>
                  <a href="<?php echo site_url('jadwal-dokter'); ?>" class="btn btn-outline-custom w-100 justify-content-center">Cek Dokter Spesialis</a>
                </div>
              </div>
            </div>

            <div class="col-md-4">
              <div class="custom-card">
                <div class="card-body-custom p-4">
                  <div class="badge badge-custom mb-3"><i class="bi bi-hospital"></i> Poli Umum</div>
                  <h4 class="fw-bold mb-2 fs-5">Poliklinik Umum</h4>
                  <p class="text-muted small mb-3">Pelayanan kesehatan umum bagi keluarga, surat keterangan sehat, dan pertolongan pertama penyakit ringan.</p>
                  <div class="schedule-item bg-light p-2 rounded mb-3">
                    <span class="small fw-semibold text-muted">Jadwal Operasional:</span>
                    <span class="badge bg-success">Setiap Hari 24 Jam</span>
                  </div>
                  <a href="<?php echo site_url('jadwal-dokter'); ?>" class="btn btn-outline-custom w-100 justify-content-center">Cek Dokter Spesialis</a>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Tab 3: Rawat Inap -->
        <div class="tab-pane fade" id="pills-rawat-inap" role="tabpanel">
          <div class="row g-4">
            <?php if (!empty($rawat_inap)): ?>
              <?php foreach ($rawat_inap as $room): ?>
                <div class="col-md-4">
                  <div class="room-card position-relative">
                    <span class="room-badge"><?php echo html_escape($room['tag']); ?></span>
                    <div class="card-img-wrapper">
                      <img src="<?php echo base_url($room['photo']); ?>" alt="<?php echo html_escape($room['title']); ?>">
                    </div>
                    <div class="card-body-custom p-4">
                      <h4 class="fw-bold mb-2 fs-5"><?php echo html_escape($room['title']); ?></h4>
                      <p class="text-muted small mb-3"><?php echo html_escape($room['description']); ?></p>
                      
                      <ul class="facility-feature-list mb-4">
                        <li><i class="bi bi-check-circle-fill"></i> Bed Pasien Elektrik + Extra Sofa Bed</li>
                        <li><i class="bi bi-check-circle-fill"></i> AC, Smart TV, Refrigerator & Free WiFi</li>
                        <li><i class="bi bi-check-circle-fill"></i> Kamar Mandi Dalam Air Hangat</li>
                      </ul>

                      <button class="btn btn-outline-custom w-100 justify-content-center" data-bs-toggle="modal" data-bs-target="#modalRegistration">
                        Tanyakan Ketersediaan Kamar
                      </button>
                    </div>
                  </div>
                </div>
              <?php endforeach; ?>
            <?php endif; ?>
          </div>
        </div>

        <!-- Tab 4: Radiologi -->
        <div class="tab-pane fade" id="pills-radiologi" role="tabpanel">
          <div class="row g-4">
            <?php if (!empty($radiologi)): ?>
              <?php foreach ($radiologi as $rad): ?>
                <div class="col-md-4">
                  <div class="custom-card">
                    <div class="card-img-wrapper">
                      <img src="<?php echo base_url($rad['photo']); ?>" alt="<?php echo html_escape($rad['title']); ?>">
                    </div>
                    <div class="card-body-custom">
                      <div class="card-tag"><?php echo html_escape($rad['tag']); ?></div>
                      <h4 class="fw-bold mb-2 fs-5"><?php echo html_escape($rad['title']); ?></h4>
                      <p class="text-muted small mb-0 flex-grow-1"><?php echo html_escape($rad['description']); ?></p>
                    </div>
                  </div>
                </div>
              <?php endforeach; ?>
            <?php else: ?>
              <div class="col-md-4">
                <div class="custom-card h-100">
                  <div class="card-body-custom d-flex flex-column h-100 p-4">
                    <div class="badge badge-custom mb-3 align-self-start"><i class="bi bi-activity"></i> Pencitraan Ibu & Janin</div>
                    <h4 class="fw-bold mb-2 fs-5">Ultrasonografi (USG) 2D & 4D Diagnostik</h4>
                    <p class="text-muted small mb-3 flex-grow-1">Pemeriksaan pencitraan gelombang suara resolusi tinggi untuk memantau perkembangan janin, posisi plasenta, serta skrining organ reproduksi wanita secara akurat.</p>
                    <div class="schedule-item bg-light p-2 rounded mb-0 mt-auto">
                      <span class="small fw-semibold text-muted">Jadwal Layanan:</span>
                      <span class="badge bg-primary">Senin - Sabtu</span>
                    </div>
                  </div>
                </div>
              </div>

              <div class="col-md-4">
                <div class="custom-card h-100">
                  <div class="card-body-custom d-flex flex-column h-100 p-4">
                    <div class="badge badge-custom mb-3 align-self-start"><i class="bi bi-file-earmark-medical"></i> Radiografi Medis</div>
                    <h4 class="fw-bold mb-2 fs-5">Rontgen Digital (Digital X-Ray)</h4>
                    <p class="text-muted small mb-3 flex-grow-1">Layanan pemeriksaan radiografi digital cepat dan tajam dengan protokol proteksi radiasi ketat sesuai indikasi klinis dokter bagi pasien dewasa maupun anak.</p>
                    <div class="schedule-item bg-light p-2 rounded mb-0 mt-auto">
                      <span class="small fw-semibold text-muted">Jadwal Layanan:</span>
                      <span class="badge bg-success">Setiap Hari 24 Jam</span>
                    </div>
                  </div>
                </div>
              </div>

              <div class="col-md-4">
                <div class="custom-card h-100">
                  <div class="card-body-custom d-flex flex-column h-100 p-4">
                    <div class="badge badge-custom mb-3 align-self-start"><i class="bi bi-shield-plus"></i> Diagnostik Anak</div>
                    <h4 class="fw-bold mb-2 fs-5">USG Pediatri & Penunjang Medis</h4>
                    <p class="text-muted small mb-3 flex-grow-1">Pemeriksaan radiologi non-invasif yang nyaman dan ramah anak untuk membantu dokter spesialis menegakkan diagnosis secara cepat dan tepat.</p>
                    <div class="schedule-item bg-light p-2 rounded mb-0 mt-auto">
                      <span class="small fw-semibold text-muted">Jadwal Layanan:</span>
                      <span class="badge bg-primary">Senin - Sabtu</span>
                    </div>
                  </div>
                </div>
              </div>
            <?php endif; ?>
          </div>
        </div>

        <!-- Tab 5: Layanan 24 Jam -->
        <div class="tab-pane fade" id="pills-24jam" role="tabpanel">
          <div class="row g-4">
            <div class="col-md-6">
              <div class="custom-card p-4">
                <div class="d-flex align-items-center gap-3 mb-3">
                  <div class="stats-number text-danger fs-1 mb-0"><i class="bi bi-ambulance"></i></div>
                  <div>
                    <h4 class="fw-bold text-danger mb-0 fs-5">Unit Gawat Darurat (UGD) 24 Jam</h4>
                    <span class="small text-muted">Penanganan cepat & tepat oleh dokter jaga & perawat siaga</span>
                  </div>
                </div>
                <p class="text-muted small mb-4">UGD RSIA PUTI BUNGSU dilengkapi peralatan resusitasi kebidanan dan neonatal darurat serta siap melayani kasus kegawatdaruratan 24 jam.</p>
                <a href="tel:0751123456" class="btn btn-danger btn-lg rounded-pill fw-bold justify-content-center">
                  <i class="bi bi-telephone-fill me-2"></i> Panggil Ambulans: (0751) 123456
                </a>
              </div>
            </div>

            <div class="col-md-6">
              <div class="custom-card p-4">
                <div class="d-flex align-items-center gap-3 mb-3">
                  <div class="stats-number text-primary fs-1 mb-0"><i class="bi bi-heart-pulse"></i></div>
                  <div>
                    <h4 class="fw-bold text-primary mb-0 fs-5">Kamar Bersalin (VK) 24 Jam</h4>
                    <span class="small text-muted">Pendampingan persalinan aman & ramah keluarga</span>
                  </div>
                </div>
                <p class="text-muted small mb-4">Ruang persalinan privat dengan pengawasan ketat bidan dan dokter spesialis obgyn, didukung metode persalinan minim rasa sakit (ERACS).</p>
                <a href="https://wa.me/6281234567890" target="_blank" class="btn btn-success btn-lg rounded-pill fw-bold justify-content-center">
                  <i class="bi bi-whatsapp me-2"></i> Hubungi Bidan Jaga WA
                </a>
              </div>
            </div>
          </div>
        </div>

      </div>
    </div>
  </section>
