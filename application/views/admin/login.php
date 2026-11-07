<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?php echo isset($title) ? html_escape($title) : 'Login Admin CMS'; ?></title>
  <link rel="icon" type="image/png" href="<?php echo base_url('assets/logo/favicon.png'); ?>">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
  <link rel="stylesheet" href="<?php echo base_url('assets/css/style.css'); ?>">
</head>
<body class="bg-light d-flex align-items-center justify-content-center min-vh-100 p-3">

  <div class="card border-0 shadow-lg p-3 p-sm-4 rounded-4" style="max-width: 420px; width: 100%;">
    <div class="text-center mb-3 mb-sm-4">
      <img src="<?php echo base_url('assets/logo/logo.png'); ?>" alt="Logo RSIA Puti Bungsu" class="mb-3" style="height: 48px; max-width: 100%; object-fit: contain;">
      <h4 class="fw-bold text-primary-dark fs-5 fs-sm-4">Admin CMS Panel</h4>
      <p class="small text-muted mb-0">Masuk untuk mengelola data dokter, fasilitas, dan website.</p>
    </div>

    <?php if (isset($error)): ?>
      <div class="alert alert-danger py-2 px-3 small border-0 mb-3">
        <i class="bi bi-exclamation-triangle-fill me-1"></i> <?php echo html_escape($error); ?>
      </div>
    <?php endif; ?>

    <form action="<?php echo site_url('admin/login'); ?>" method="POST">
      <div class="mb-3">
        <label for="username" class="form-label fw-semibold small">Username Admin</label>
        <div class="input-group">
          <span class="input-group-text bg-white border-end-0"><i class="bi bi-person text-muted"></i></span>
          <input type="text" class="form-control border-start-0" id="username" name="username" placeholder="Masukkan username" required>
        </div>
      </div>

      <div class="mb-4">
        <label for="password" class="form-label fw-semibold small">Password</label>
        <div class="input-group">
          <span class="input-group-text bg-white border-end-0"><i class="bi bi-lock text-muted"></i></span>
          <input type="password" class="form-control border-start-0" id="password" name="password" placeholder="Masukkan password" required>
        </div>
      </div>

      <button type="submit" class="btn btn-primary-custom w-100 justify-content-center py-2">
        <i class="bi bi-box-arrow-in-right me-1"></i> Masuk Ke Dashboard
      </button>
    </form>

    <div class="text-center mt-4">
      <a href="<?php echo site_url(); ?>" class="small text-muted text-decoration-none"><i class="bi bi-arrow-left me-1"></i> Kembali ke Website Utama</a>
    </div>
  </div>

</body>
</html>
