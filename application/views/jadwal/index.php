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
        <button class="btn btn-outline-custom" data-doctor-filter="sp-og"><i class="bi bi-gender-female me-1"></i> Spesialis Obgyn (Sp.OG)</button>
        <button class="btn btn-outline-custom" data-doctor-filter="sp-a"><i class="bi bi-emoji-smile me-1"></i> Spesialis Anak (Sp.A)</button>
      </div>

      <!-- Doctors Grid -->
      <div class="row g-4" id="doctorsGrid">
        <?php if (!empty($doctors)): ?>
          <?php foreach ($doctors as $doc): ?>
            <div class="col-md-6 col-lg-6 doctor-item" data-category="<?php echo html_escape($doc['category']); ?>">
              <div class="doctor-card">
                <div class="doctor-header">
                  <img src="<?php echo base_url($doc['photo']); ?>" alt="<?php echo html_escape($doc['name']); ?>" class="doctor-avatar">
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
    </div>
  </section>
