<?php $this->view('admin/layouts/header'); ?>
<?php $this->view('admin/layouts/sidebar'); ?>
<main class="admin-content">
  <!-- Top Admin Header Bar -->
  <header class="admin-header d-flex flex-column flex-sm-row justify-content-between align-items-stretch align-items-sm-center gap-2">
    <div class="d-flex align-items-center gap-2">
      <button class="btn btn-outline-secondary btn-sm d-lg-none rounded-3 py-1 px-2 flex-shrink-0" id="adminSidebarToggle" aria-label="Toggle Menu">
        <i class="bi bi-list fs-5"></i>
      </button>
      <div class="overflow-hidden">
        <h4 class="fw-bold text-primary-dark mb-0 fs-5 fs-sm-4 text-truncate">Pendaftaran Online Pasien</h4>
        <p class="small text-muted mb-0 d-none d-sm-block">Kelola janji temu dan reservasi antrean poli RSIA PUTI BUNGSU</p>
      </div>
    </div>
    <div class="d-flex align-items-center gap-2 align-self-start align-self-sm-center">
      <span class="badge bg-light text-dark px-3 py-2 border rounded-pill small">
        <i class="bi bi-calendar-event me-1 text-primary"></i> Total Registrasi: <?php echo number_format($stats['total'] ?? 0); ?>
      </span>
    </div>
  </header>

  <!-- Page Body Content -->
  <div class="admin-page-body">
    <?php if ($this->session->flashdata('success')): ?>
      <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-3 mb-4" role="alert">
        <i class="bi bi-check-circle-fill me-2"></i> <?php echo $this->session->flashdata('success'); ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
      </div>
    <?php endif; ?>

    <!-- Status Overview Cards -->
    <div class="row g-3 mb-4">
      <div class="col-6 col-md-3">
        <a href="<?php echo site_url('admin/appointments'); ?>" class="text-decoration-none">
          <div class="card border-0 shadow-sm rounded-4 p-3 <?php echo ($current_status === 'all') ? 'bg-primary text-white' : 'bg-white text-dark'; ?>">
            <div class="small fw-semibold opacity-75">Semua Pendaftaran</div>
            <div class="fs-4 fw-extrabold mb-0"><?php echo number_format($stats['total'] ?? 0); ?></div>
          </div>
        </a>
      </div>
      <div class="col-6 col-md-3">
        <a href="<?php echo site_url('admin/appointments?status=pending'); ?>" class="text-decoration-none">
          <div class="card border-0 shadow-sm rounded-4 p-3 <?php echo ($current_status === 'pending') ? 'bg-warning text-dark' : 'bg-white text-dark'; ?>">
            <div class="small fw-semibold <?php echo ($current_status === 'pending') ? '' : 'text-warning'; ?>">Menunggu Konfirmasi</div>
            <div class="fs-4 fw-extrabold mb-0"><?php echo number_format($stats['pending'] ?? 0); ?></div>
          </div>
        </a>
      </div>
      <div class="col-6 col-md-3">
        <a href="<?php echo site_url('admin/appointments?status=confirmed'); ?>" class="text-decoration-none">
          <div class="card border-0 shadow-sm rounded-4 p-3 <?php echo ($current_status === 'confirmed') ? 'bg-success text-white' : 'bg-white text-dark'; ?>">
            <div class="small fw-semibold <?php echo ($current_status === 'confirmed') ? '' : 'text-success'; ?>">Terkonfirmasi</div>
            <div class="fs-4 fw-extrabold mb-0"><?php echo number_format($stats['confirmed'] ?? 0); ?></div>
          </div>
        </a>
      </div>
      <div class="col-6 col-md-3">
        <a href="<?php echo site_url('admin/appointments?status=completed'); ?>" class="text-decoration-none">
          <div class="card border-0 shadow-sm rounded-4 p-3 <?php echo ($current_status === 'completed') ? 'bg-info text-white' : 'bg-white text-dark'; ?>">
            <div class="small fw-semibold <?php echo ($current_status === 'completed') ? '' : 'text-info'; ?>">Selesai Kunjungan</div>
            <div class="fs-4 fw-extrabold mb-0"><?php echo number_format($stats['completed'] ?? 0); ?></div>
          </div>
        </a>
      </div>
    </div>

    <!-- Appointments Table Card -->
    <div class="card border-0 shadow-sm rounded-4 p-4 bg-white">
      <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
          <h5 class="fw-bold text-primary-dark mb-1">Daftar Antrean & Janji Temu Pasien</h5>
          <p class="small text-muted mb-0">Klik nomor WhatsApp untuk mengirimkan konfirmasi jam hadir atau jadwal antrean.</p>
        </div>
      </div>

      <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
          <thead class="table-light">
            <tr>
              <th style="width: 50px;">#</th>
              <th>Nama Pasien</th>
              <th>Layanan / Poli Dituju</th>
              <th>Rencana Tanggal</th>
              <th>Kontak Pasien</th>
              <th>Status</th>
              <th class="text-end">Aksi & Konfirmasi</th>
            </tr>
          </thead>
          <tbody>
            <?php if (!empty($appointments)): ?>
              <?php foreach ($appointments as $idx => $app): ?>
                <tr>
                  <td class="text-muted small"><?php echo $idx + 1; ?></td>
                  <td>
                    <div class="fw-bold text-primary-dark"><?php echo html_escape($app['patient_name']); ?></div>
                    <div class="small text-muted" style="font-size: 0.75rem;">ID: #APP-<?php echo str_pad($app['id'], 4, '0', STR_PAD_LEFT); ?></div>
                  </td>
                  <td>
                    <span class="badge bg-soft-primary text-primary rounded-pill px-3 py-1.5 fw-semibold">
                      <?php echo html_escape($app['doctor_service']); ?>
                    </span>
                  </td>
                  <td>
                    <div class="fw-semibold text-dark"><i class="bi bi-calendar-check me-1 text-primary"></i><?php echo date('d M Y', strtotime($app['appointment_date'])); ?></div>
                    <div class="small text-muted" style="font-size: 0.72rem;">Didaftarkan: <?php echo date('d/m/Y H:i', strtotime($app['created_at'])); ?></div>
                  </td>
                  <td>
                    <?php 
                      $clean_phone = preg_replace('/[^0-9]/', '', $app['phone']);
                      if (substr($clean_phone, 0, 1) === '0') {
                        $clean_phone = '62' . substr($clean_phone, 1);
                      }
                      $wa_text = urlencode("Halo Ibu/Bpk " . $app['patient_name'] . ", kami dari RSIA PUTI BUNGSU mengonfirmasi rencana pendaftaran Anda untuk " . $app['doctor_service'] . " pada " . date('d F Y', strtotime($app['appointment_date'])) . ". Mohon konfirmasi kehadiran Anda. Terima kasih.");
                    ?>
                    <a href="https://wa.me/<?php echo $clean_phone; ?>?text=<?php echo $wa_text; ?>" target="_blank" class="btn btn-sm btn-outline-success rounded-pill px-2.5 py-1 d-inline-flex align-items-center gap-1">
                      <i class="bi bi-whatsapp"></i> <?php echo html_escape($app['phone']); ?>
                    </a>
                  </td>
                  <td>
                    <?php if ($app['status'] === 'confirmed'): ?>
                      <span class="badge bg-success text-white rounded-pill px-2.5 py-1 small">Confirmed</span>
                    <?php elseif ($app['status'] === 'completed'): ?>
                      <span class="badge bg-info text-white rounded-pill px-2.5 py-1 small">Completed</span>
                    <?php elseif ($app['status'] === 'cancelled'): ?>
                      <span class="badge bg-danger text-white rounded-pill px-2.5 py-1 small">Cancelled</span>
                    <?php else: ?>
                      <span class="badge bg-warning text-dark rounded-pill px-2.5 py-1 small">Pending</span>
                    <?php endif; ?>
                  </td>
                  <td class="text-end">
                    <div class="dropdown d-inline-block">
                      <button class="btn btn-sm btn-outline-secondary rounded-pill dropdown-toggle px-3 py-1" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                        Update Status
                      </button>
                      <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0">
                        <li>
                          <form action="<?php echo site_url('admin/appointment_status/' . $app['id']); ?>" method="POST">
                            <input type="hidden" name="status" value="confirmed">
                            <button type="submit" class="dropdown-item small text-success"><i class="bi bi-check-circle me-2"></i> Konfirmasi (Confirmed)</button>
                          </form>
                        </li>
                        <li>
                          <form action="<?php echo site_url('admin/appointment_status/' . $app['id']); ?>" method="POST">
                            <input type="hidden" name="status" value="completed">
                            <button type="submit" class="dropdown-item small text-info"><i class="bi bi-check2-all me-2"></i> Kunjungan Selesai (Completed)</button>
                          </form>
                        </li>
                        <li>
                          <form action="<?php echo site_url('admin/appointment_status/' . $app['id']); ?>" method="POST">
                            <input type="hidden" name="status" value="cancelled">
                            <button type="submit" class="dropdown-item small text-danger"><i class="bi bi-x-circle me-2"></i> Batalkan (Cancelled)</button>
                          </form>
                        </li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                          <a class="dropdown-item small text-muted" href="<?php echo site_url('admin/appointment_delete/' . $app['id']); ?>" onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?');">
                            <i class="bi bi-trash me-2 text-danger"></i> Hapus Rekaman
                          </a>
                        </li>
                      </ul>
                    </div>
                  </td>
                </tr>
              <?php endforeach; ?>
            <?php else: ?>
              <tr>
                <td colspan="7" class="text-center py-5 text-muted">
                  <i class="bi bi-calendar2-x fs-1 d-block mb-2 text-secondary opacity-50"></i>
                  Belum ada data pendaftaran online<?php echo ($current_status !== 'all') ? ' dengan status ini' : ''; ?>.
                </td>
              </tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</main>
<?php $this->view('admin/layouts/footer'); ?>
