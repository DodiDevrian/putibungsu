  <!-- Main Navigation Menu (Fixes to top:0 when scrolled past top-bar) -->
  <header>
    <nav class="navbar navbar-expand-lg navbar-custom" id="mainNavbar">
      <div class="container">
        <a class="navbar-brand navbar-brand-logo" href="<?php echo site_url(); ?>">
          <img src="<?php echo base_url('assets/logo/logo.png'); ?>" alt="Logo RSIA PUTI BUNGSU" class="brand-logo-img">
        </a>

        <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent" aria-controls="navbarContent" aria-expanded="false" aria-label="Toggle navigation">
          <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarContent">
          <ul class="navbar-nav ms-auto align-items-lg-center gap-1 my-2 my-lg-0">
            <li class="nav-item">
              <a class="nav-link nav-link-custom <?php echo (isset($page_active) && $page_active === 'home') ? 'active' : ''; ?>" href="<?php echo site_url(); ?>">Beranda</a>
            </li>
            
            <li class="nav-item dropdown">
              <button type="button" class="nav-link nav-link-custom dropdown-toggle <?php echo (isset($page_active) && $page_active === 'fasilitas') ? 'active' : ''; ?>" id="fasilitasDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                Fasilitas & Pelayanan
              </button>
              <ul class="dropdown-menu" aria-labelledby="fasilitasDropdown">
                <li><a class="dropdown-item" href="<?php echo site_url('fasilitas#layanan-unggulan'); ?>"><i class="bi bi-star-fill me-2 text-warning"></i> Layanan Unggulan</a></li>
                <li><a class="dropdown-item" href="<?php echo site_url('fasilitas#rawat-jalan'); ?>"><i class="bi bi-clipboard-pulse me-2 text-primary"></i> Rawat Jalan (Poli)</a></li>
                <li><a class="dropdown-item" href="<?php echo site_url('fasilitas#rawat-inap'); ?>"><i class="bi bi-hospital me-2 text-primary"></i> Rawat Inap</a></li>
                <li><a class="dropdown-item" href="<?php echo site_url('fasilitas#radiologi'); ?>"><i class="bi bi-file-earmark-medical me-2 text-primary"></i> Radiologi</a></li>
                <li><a class="dropdown-item text-danger" href="<?php echo site_url('fasilitas#layanan-24jam'); ?>"><i class="bi bi-ambulance me-2"></i> Layanan 24 Jam</a></li>
              </ul>
            </li>

            <li class="nav-item dropdown">
              <button type="button" class="nav-link nav-link-custom dropdown-toggle <?php echo (isset($page_active) && in_array($page_active, ['alur-pendaftaran', 'jadwal-dokter'])) ? 'active' : ''; ?>" id="pendaftaranDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                Pendaftaran & Jadwal
              </button>
              <ul class="dropdown-menu" aria-labelledby="pendaftaranDropdown">
                <li><a class="dropdown-item <?php echo (isset($page_active) && $page_active === 'alur-pendaftaran') ? 'active' : ''; ?>" href="<?php echo site_url('alur-pendaftaran'); ?>"><i class="bi bi-diagram-3-fill me-2 text-primary"></i> Alur Pendaftaran</a></li>
                <li><a class="dropdown-item <?php echo (isset($page_active) && $page_active === 'jadwal-dokter') ? 'active' : ''; ?>" href="<?php echo site_url('jadwal-dokter'); ?>"><i class="bi bi-calendar-check me-2 text-primary"></i> Jadwal Dokter</a></li>
              </ul>
            </li>

            <li class="nav-item">
              <a class="nav-link nav-link-custom <?php echo (isset($page_active) && $page_active === 'dokumentasi') ? 'active' : ''; ?>" href="<?php echo site_url('dokumentasi'); ?>">Dokumentasi</a>
            </li>

            <li class="nav-item">
              <a class="nav-link nav-link-custom <?php echo (isset($page_active) && $page_active === 'artikel') ? 'active' : ''; ?>" href="<?php echo site_url('artikel'); ?>">Artikel</a>
            </li>

            <li class="nav-item">
              <a class="nav-link nav-link-custom <?php echo (isset($page_active) && $page_active === 'tentang-kami') ? 'active' : ''; ?>" href="<?php echo site_url('tentang-kami'); ?>">Tentang Kami</a>
            </li>

            <li class="nav-item ms-lg-2 mt-2 mt-lg-0">
              <a href="https://wa.me/628117911729?text=Halo%20RSIA%20Puti%20Bungsu,%20saya%20ingin%20berkonsultasi/menanyakan%20informasi%20layanan" target="_blank" class="btn btn-primary-custom py-2 px-3.5 d-inline-flex align-items-center gap-1.5 shadow-sm">
                <i class="bi bi-whatsapp"></i>
                <span>Hubungi Kami</span>
              </a>
            </li>
          </ul>
        </div>
      </div>
    </nav>
  </header>
