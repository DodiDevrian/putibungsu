  <!-- Top Emergency Bar (Scrolls away naturally when scrolling) -->
  <div class="top-bar d-none d-md-block">
    <div class="container d-flex justify-content-between align-items-center">
      <div class="d-flex align-items-center gap-4">
        <span><i class="bi bi-clock me-1 text-warning"></i> Layanan IGD & Ambulans 24 Jam</span>
        <a href="tel:<?php echo html_escape(preg_replace('/[^0-9+]/', '', $about['phone'] ?? '0751123456')); ?>"><i class="bi bi-telephone-fill me-1 text-accent"></i> Emergency: <?php echo html_escape($about['phone'] ?? '(0751) 123456'); ?></a>
      </div>
      <div class="d-flex align-items-center gap-3">
        <a href="<?php echo site_url('tentang-kami'); ?>"><i class="bi bi-geo-alt-fill me-1"></i> <?php echo 'Bandar Jaya, Lampung Tengah'; ?></a>
        <a href="https://wa.me/6281234567890" target="_blank" class="badge bg-success text-white px-2 py-1"><i class="bi bi-whatsapp me-1"></i> Chat WA</a>
      </div>
    </div>
  </div>
