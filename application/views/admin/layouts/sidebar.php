<?php
  // Determine active menu item key dynamically (falls back to URL segment if $page_active is not set)
  $current_seg = $this->uri->segment(2) ?: 'dashboard';
  $active_key  = isset($page_active) && !empty($page_active) ? $page_active : $current_seg;
?>
  <!-- Sidebar Navigation Panel -->
  <aside class="admin-sidebar" id="adminSidebar">
    <!-- Brand Header -->
    <div class="admin-sidebar-brand d-flex align-items-center justify-content-between">
      <div class="d-flex align-items-center gap-2.5">
        <div class="admin-brand-icon-wrapper">
          <img src="<?php echo base_url('assets/logo/favicon.png'); ?>" alt="Logo RSIA Puti Bungsu" class="admin-sidebar-logo">
        </div>
        <div>
          <div class="fw-extrabold text-white fs-6 leading-none tracking-tight">PUTI BUNGSU</div>
          <div class="admin-sidebar-subtitle">ADMIN CONTROL PANEL</div>
        </div>
      </div>
      <button type="button" class="btn-close btn-close-white d-lg-none ms-2" id="adminSidebarClose" aria-label="Close"></button>
    </div>

    <!-- Logged in Admin Profile Card -->
    <div class="admin-sidebar-user">
      <div class="d-flex align-items-center gap-3">
        <div class="admin-user-avatar">
          <i class="bi bi-person-fill fs-5"></i>
        </div>
        <div class="overflow-hidden">
          <div class="fw-bold text-white text-truncate" style="font-size: 0.9rem;"><?php echo html_escape($this->session->userdata('admin_name') ?: 'Administrator'); ?></div>
          <div class="d-flex align-items-center gap-1.5 small text-success fw-semibold" style="font-size: 0.72rem;">
            <span class="admin-online-dot"></span> Online Authorized
          </div>
        </div>
      </div>
    </div>

    <!-- Navigation Links with Active Menu State -->
    <div class="admin-sidebar-menu">      
      <a class="nav-link <?php echo ($active_key === 'dashboard') ? 'active' : ''; ?>" href="<?php echo site_url('admin/dashboard'); ?>">
        <i class="bi bi-grid-1x2-fill"></i>
        <span>Dashboard Ikhtisar</span>
        <?php if ($active_key === 'dashboard'): ?>
          <span class="active-indicator ms-auto"></span>
        <?php endif; ?>
      </a>

      <a class="nav-link <?php echo (in_array($active_key, ['doctors', 'doctor_add', 'doctor_edit', 'doctor_update', 'schedule_add'])) ? 'active' : ''; ?>" href="<?php echo site_url('admin/doctors'); ?>">
        <i class="bi bi-person-badge-fill"></i>
        <span>Dokter & Jadwal</span>
        <?php if (in_array($active_key, ['doctors', 'doctor_add', 'doctor_edit', 'doctor_update', 'schedule_add'])): ?>
          <span class="active-indicator ms-auto"></span>
        <?php endif; ?>
      </a>

      <a class="nav-link <?php echo (in_array($active_key, ['categories', 'category_add', 'category_edit', 'category_update'])) ? 'active' : ''; ?>" href="<?php echo site_url('admin/categories'); ?>">
        <i class="bi bi-tags-fill"></i>
        <span>Kategori Spesialis</span>
        <?php if (in_array($active_key, ['categories', 'category_add', 'category_edit', 'category_update'])): ?>
          <span class="active-indicator ms-auto"></span>
        <?php endif; ?>
      </a>

      <a class="nav-link <?php echo (in_array($active_key, ['facilities', 'facility_add', 'facility_edit', 'facility_update'])) ? 'active' : ''; ?>" href="<?php echo site_url('admin/facilities'); ?>">
        <i class="bi bi-hospital-fill"></i>
        <span>Fasilitas & Layanan</span>
        <?php if (in_array($active_key, ['facilities', 'facility_add', 'facility_edit', 'facility_update'])): ?>
          <span class="active-indicator ms-auto"></span>
        <?php endif; ?>
      </a>

      <a class="nav-link <?php echo (in_array($active_key, ['gallery', 'gallery_add'])) ? 'active' : ''; ?>" href="<?php echo site_url('admin/gallery'); ?>">
        <i class="bi bi-images"></i>
        <span>Galeri Dokumentasi</span>
        <?php if (in_array($active_key, ['gallery', 'gallery_add'])): ?>
          <span class="active-indicator ms-auto"></span>
        <?php endif; ?>
      </a>

      <a class="nav-link <?php echo (in_array($active_key, ['testimonials', 'testimonial_add', 'testimonial_edit', 'testimonial_update'])) ? 'active' : ''; ?>" href="<?php echo site_url('admin/testimonials'); ?>">
        <i class="bi bi-chat-quote-fill"></i>
        <span>Testimoni Pasien</span>
        <?php if (in_array($active_key, ['testimonials', 'testimonial_add', 'testimonial_edit', 'testimonial_update'])): ?>
          <span class="active-indicator ms-auto"></span>
        <?php endif; ?>
      </a>

      <a class="nav-link <?php echo (in_array($active_key, ['articles', 'article_edit'])) ? 'active' : ''; ?>" href="<?php echo site_url('admin/articles'); ?>">
        <i class="bi bi-journal-richtext"></i>
        <span>Daftar Artikel</span>
        <?php if (in_array($active_key, ['articles', 'article_edit'])): ?>
          <span class="active-indicator ms-auto"></span>
        <?php endif; ?>
      </a>

      <a class="nav-link <?php echo ($active_key === 'article_add') ? 'active' : ''; ?>" href="<?php echo site_url('admin/article_add'); ?>">
        <i class="bi bi-file-earmark-plus"></i>
        <span>Tambah Artikel</span>
        <?php if ($active_key === 'article_add'): ?>
          <span class="active-indicator ms-auto"></span>
        <?php endif; ?>
      </a>

      <a class="nav-link <?php echo ($active_key === 'article_categories') ? 'active' : ''; ?>" href="<?php echo site_url('admin/article_categories'); ?>">
        <i class="bi bi-tags"></i>
        <span>Kategori Artikel</span>
        <?php if ($active_key === 'article_categories'): ?>
          <span class="active-indicator ms-auto"></span>
        <?php endif; ?>
      </a>
      
      <a class="nav-link <?php echo (in_array($active_key, ['settings_about', 'settings_about_update'])) ? 'active' : ''; ?>" href="<?php echo site_url('admin/settings_about'); ?>">
        <i class="bi bi-info-circle-fill"></i>
        <span>Tentang Kami</span>
        <?php if (in_array($active_key, ['settings_about', 'settings_about_update'])): ?>
          <span class="active-indicator ms-auto"></span>
        <?php endif; ?>
      </a>
    </div>

    <!-- Sidebar Footer Actions -->
    <div class="admin-sidebar-footer">
      <a href="<?php echo site_url(); ?>" target="_blank" class="admin-btn-preview mb-2">
        <i class="bi bi-globe me-2"></i>
        <span>Lihat Website Utama</span>
        <i class="bi bi-box-arrow-up-right ms-auto fs-7"></i>
      </a>
      <a href="<?php echo site_url('admin/logout'); ?>" class="btn btn-logout-danger w-100 rounded-pill py-2 btn-sm fw-semibold d-flex align-items-center justify-content-center gap-2">
        <i class="bi bi-box-arrow-right"></i>
        <span>Keluar (Logout)</span>
      </a>
    </div>
  </aside>
