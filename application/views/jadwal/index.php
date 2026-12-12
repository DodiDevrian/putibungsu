  <!-- Subpage Header Banner -->
  <section class="subpage-header fade-section">
    <div class="container">
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb breadcrumb-custom">
          <li class="breadcrumb-item"><a href="<?php echo site_url(); ?>">Beranda</a></li>
          <li class="breadcrumb-item active" aria-current="page">Jadwal Dokter</li>
        </ol>
      </nav>
      <h1 class="fw-bold display-5 text-primary-dark">Jadwal Praktik Dokter</h1>
      <p class="text-muted lead mb-0" style="max-width: 650px;">
        Temukan jadwal konsultasi dokter spesialis kebidanan, kandungan, dan spesialis anak RSIA PUTI BUNGSU.
      </p>
    </div>
  </section>

  <!-- Filter & Doctors Grid -->
  <section class="py-5 fade-section">
    <div class="container">
      
      <!-- Filter Buttons -->
      <div class="d-flex flex-wrap justify-content-center gap-2 mb-5">
        <button class="btn btn-outline-custom active" data-doctor-filter="all">Semua Spesialis</button>
        <?php if (!empty($categories)): ?>
          <?php foreach ($categories as $cat): ?>
            <?php
              $cat_slug = trim((string)($cat['slug'] ?? ''));
              if ($cat_slug === '') {
                continue;
              }
              $cat_slug_lower = strtolower($cat_slug);
              if ($cat_slug_lower === 'sp-og') {
                $cat_icon = 'bi-gender-female';
              } elseif ($cat_slug_lower === 'sp-a') {
                $cat_icon = 'bi-emoji-smile';
              } else {
                $cat_icon = 'bi-person-badge';
              }
            ?>
            <button class="btn btn-outline-custom" data-doctor-filter="<?php echo html_escape($cat_slug); ?>">
              <i class="bi <?php echo $cat_icon; ?> me-1"></i> <?php echo html_escape($cat['name']); ?>
            </button>
          <?php endforeach; ?>
        <?php else: ?>
          <button class="btn btn-outline-custom" data-doctor-filter="sp-og"><i class="bi bi-gender-female me-1"></i> Spesialis Obgyn (Sp.OG)</button>
          <button class="btn btn-outline-custom" data-doctor-filter="sp-a"><i class="bi bi-emoji-smile me-1"></i> Spesialis Anak (Sp.A)</button>
        <?php endif; ?>
      </div>

      <!-- Doctors Grid -->
      <div class="row g-4" id="doctorsGrid">
        <?php if (!empty($doctors)): ?>
          <?php foreach ($doctors as $doc): ?>
            <div class="col-md-6 col-lg-6 doctor-item" data-category="<?php echo html_escape(trim((string)$doc['category'])); ?>">
              <div class="doctor-card">
                <div class="doctor-header">
                  <button type="button"
                          class="doctor-avatar-btn"
                          data-bs-toggle="modal"
                          data-bs-target="#modalDoctorPhoto"
                          data-doctor-photo="<?php echo base_url($doc['photo']); ?>"
                          data-doctor-name="<?php echo html_escape($doc['name']); ?>"
                          data-doctor-specialty="<?php echo html_escape($doc['specialty']); ?>"
                          title="Klik untuk melihat foto <?php echo html_escape($doc['name']); ?>"
                          aria-label="Lihat foto <?php echo html_escape($doc['name']); ?>">
                    <img src="<?php echo base_url($doc['photo']); ?>" alt="<?php echo html_escape($doc['name']); ?>" class="doctor-avatar" width="96" height="96" loading="lazy">
                  </button>
                  <div class="doctor-info">
                    <h5><?php echo html_escape($doc['name']); ?></h5>
                    <div class="doctor-spec"><i class="bi bi-patch-check-fill me-1"></i> <?php echo html_escape($doc['specialty']); ?></div>
                  </div>
                </div>

                <div class="doctor-schedule-list">
                  <?php if (!empty($doc['schedules'])): ?>
                    <?php foreach ($doc['schedules'] as $sched): ?>
                      <div class="schedule-item">
                        <span class="schedule-day"><i class="bi bi-calendar-event me-2 text-primary"></i> <?php echo html_escape($sched['days']); ?></span>
                        <span class="schedule-time"><?php echo html_escape($sched['time_slot']); ?></span>
                      </div>
                    <?php endforeach; ?>
                  <?php endif; ?>
                </div>
              </div>
            </div>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>
      <div id="doctorsEmptyFilterState" class="d-none text-center py-5 text-muted">
        <i class="bi bi-person-badge fs-1 d-block mb-2 opacity-50"></i>
        Belum ada jadwal dokter untuk kategori spesialis ini.
      </div>
    </div>
  </section>
