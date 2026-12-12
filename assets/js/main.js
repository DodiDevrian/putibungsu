/**
 * RSIA PUTI BUNGSU - CodeIgniter 3 Interactive JavaScript
 * Fixed Navbar on Scroll, Pure Section Fade-In Observer, Dynamic Filters, Lightbox Modal & Swiper Carousel
 */

document.addEventListener('DOMContentLoaded', () => {
  // 1. Mobile Admin Sidebar Offcanvas Toggle Handler
  const adminSidebar = document.getElementById('adminSidebar');
  const adminSidebarToggle = document.getElementById('adminSidebarToggle');
  const adminSidebarClose = document.getElementById('adminSidebarClose');
  const adminSidebarBackdrop = document.getElementById('adminSidebarBackdrop');

  const toggleAdminSidebar = (show) => {
    if (adminSidebar && adminSidebarBackdrop) {
      if (show) {
        adminSidebar.classList.add('show');
        adminSidebarBackdrop.classList.add('show');
      } else {
        adminSidebar.classList.remove('show');
        adminSidebarBackdrop.classList.remove('show');
      }
    }
  };

  adminSidebarToggle?.addEventListener('click', () => toggleAdminSidebar(true));
  adminSidebarClose?.addEventListener('click', () => toggleAdminSidebar(false));
  adminSidebarBackdrop?.addEventListener('click', () => toggleAdminSidebar(false));

  // 2. Active Navbar Highlight
  const normalizePathname = (pathname) => pathname.replace(/\/+$/, '') || '/';
  const currentPathname = normalizePathname(window.location.pathname);
  const navLinks = document.querySelectorAll('.nav-link-custom');

  navLinks.forEach(link => {
    const rawHref = link.getAttribute('href') || '';
    if (!rawHref || rawHref.startsWith('#') || rawHref.startsWith('javascript:')) {
      return;
    }
    const linkUrl = new URL(rawHref, window.location.origin);
    if (normalizePathname(linkUrl.pathname) === currentPathname) {
      link.classList.add('active');
    }
  });

  const updateActiveDropdownItems = (targetHash = window.location.hash) => {
    const dropdownItems = document.querySelectorAll('.navbar-custom .dropdown-item[href]');
    dropdownItems.forEach(item => {
      const rawHref = item.getAttribute('href') || '';
      if (!rawHref || rawHref.startsWith('#') || rawHref.startsWith('javascript:')) {
        return;
      }
      const itemUrl = new URL(rawHref, window.location.origin);
      const samePage = normalizePathname(itemUrl.pathname) === currentPathname;
      const hashMatches = !itemUrl.hash || targetHash === itemUrl.hash;
      if (samePage && hashMatches) {
        item.classList.add('active');
        const parentToggle = item.closest('.dropdown')?.querySelector('.dropdown-toggle');
        parentToggle?.classList.add('active');
      } else if (samePage && itemUrl.hash) {
        item.classList.remove('active');
      }
    });
  };

  updateActiveDropdownItems();

  // 3. Hash Tab Switcher Logic for Fasilitas & Pelayanan Page
  const handleFasilitasHashTab = (explicitHash = '') => {
    const hash = explicitHash || window.location.hash;
    if (!hash) return;

    let targetTabId = '';
    if (hash === '#layanan-unggulan') targetTabId = 'pills-unggulan-tab';
    else if (hash === '#rawat-jalan') targetTabId = 'pills-rawat-jalan-tab';
    else if (hash === '#rawat-inap') targetTabId = 'pills-rawat-inap-tab';
    else if (hash === '#radiologi') targetTabId = 'pills-radiologi-tab';
    else if (hash === '#layanan-24jam') targetTabId = 'pills-24jam-tab';

    if (targetTabId) {
      const tabBtn = document.getElementById(targetTabId);
      if (tabBtn && typeof bootstrap !== 'undefined') {
        const tabInstance = bootstrap.Tab.getOrCreateInstance(tabBtn);
        tabInstance.show();
      }
    }
  };

  handleFasilitasHashTab();
  window.addEventListener('hashchange', () => {
    handleFasilitasHashTab();
    updateActiveDropdownItems();
  });

  // Handle clicking same-page hash items in navbar dropdown
  const navbarCollapseEl = document.getElementById('navbarContent');
  document.querySelectorAll('.navbar-custom .dropdown-item[href*="#"]').forEach(item => {
    item.addEventListener('click', () => {
      const rawHref = item.getAttribute('href') || '';
      const itemUrl = new URL(rawHref, window.location.origin);
      if (itemUrl.hash && normalizePathname(itemUrl.pathname) === currentPathname) {
        handleFasilitasHashTab(itemUrl.hash);
        updateActiveDropdownItems(itemUrl.hash);
        if (navbarCollapseEl?.classList.contains('show') && typeof bootstrap !== 'undefined') {
          bootstrap.Collapse.getOrCreateInstance(navbarCollapseEl).hide();
        }
      }
    });
  });

  // 5. Smooth Fixed Navbar Menu Transition on Scroll (Top Bar Hides)
  const navbar = document.querySelector('.navbar-custom');
  const topBar = document.querySelector('.top-bar');

  const checkScrollNavbar = () => {
    const threshold = (topBar && window.getComputedStyle(topBar).display !== 'none') ? topBar.offsetHeight : 0;
    if (window.scrollY > threshold) {
      navbar?.classList.add('is-fixed');
    } else {
      navbar?.classList.remove('is-fixed');
    }
  };

  window.addEventListener('scroll', checkScrollNavbar, { passive: true });
  checkScrollNavbar();

  // 6. Pure Section Fade-In Intersection Observer for Public Pages
  if (!window.location.pathname.includes('admin')) {
    const observerOptions = {
      root: null,
      rootMargin: '0px 0px -40px 0px',
      threshold: 0.05
    };

    const fadeObserver = new IntersectionObserver((entries, observer) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          entry.target.classList.add('is-visible');
          observer.unobserve(entry.target);
        }
      });
    }, observerOptions);

    const sections = document.querySelectorAll('section, .subpage-header, .emergency-banner, .footer');
    sections.forEach(sec => {
      sec.classList.add('fade-section');
      fadeObserver.observe(sec);
    });
  }

  // 7. Doctor Schedule Specialty Filter Transition (Matching Home Page Animation)
  const doctorFilterBtns = document.querySelectorAll('[data-doctor-filter]');
  const doctorCards = document.querySelectorAll('.doctor-item');
  const doctorsEmptyFilterState = document.getElementById('doctorsEmptyFilterState');

  doctorFilterBtns.forEach(btn => {
    btn.addEventListener('click', (e) => {
      e.preventDefault();
      doctorFilterBtns.forEach(b => b.classList.remove('active'));
      btn.classList.add('active');

      const filterValue = (btn.getAttribute('data-doctor-filter') || '').trim().toLowerCase();
      let visibleIdx = 0;

      doctorCards.forEach(card => {
        const cardCategory = (card.getAttribute('data-category') || '').trim().toLowerCase();
        if (filterValue === 'all' || cardCategory === filterValue) {
          card.style.display = 'block';
          const innerCard = card.querySelector('.doctor-card');
          if (innerCard) {
            innerCard.style.animation = 'none';
            innerCard.offsetHeight;
            innerCard.style.animation = `facilityCardPop 0.5s cubic-bezier(0.16, 1, 0.3, 1) ${visibleIdx * 0.08}s forwards`;
          }
          visibleIdx++;
        } else {
          card.style.display = 'none';
        }
      });

      if (doctorsEmptyFilterState && doctorCards.length > 0) {
        doctorsEmptyFilterState.classList.toggle('d-none', visibleIdx > 0);
      }
    });
  });

  // 8. Documentation Activity Gallery Filter Transition
  const galleryFilterBtns = document.querySelectorAll('[data-gallery-filter]');
  const galleryItems = document.querySelectorAll('.gallery-grid-item');

  galleryFilterBtns.forEach(btn => {
    btn.addEventListener('click', () => {
      galleryFilterBtns.forEach(b => b.classList.remove('active'));
      btn.classList.add('active');

      const filterValue = btn.getAttribute('data-gallery-filter');
      let visibleIdx = 0;

      galleryItems.forEach(item => {
        if (filterValue === 'all' || item.getAttribute('data-category') === filterValue) {
          item.style.display = 'block';
          item.style.animation = 'none';
          item.offsetHeight;
          item.style.animation = `facilityCardPop 0.5s cubic-bezier(0.16, 1, 0.3, 1) ${visibleIdx * 0.06}s forwards`;
          visibleIdx++;
        } else {
          item.style.display = 'none';
        }
      });
    });
  });

  // 9. Lightbox Modal Image Preview Handler
  const lightboxModal = document.getElementById('modalLightbox');
  if (lightboxModal) {
    lightboxModal.addEventListener('show.bs.modal', (e) => {
      const triggerEl = e.relatedTarget;
      if (triggerEl) {
        const imgSrc = triggerEl.getAttribute('data-img');
        const imgTitle = triggerEl.getAttribute('data-title');
        const modalImg = document.getElementById('lightboxImg');
        const modalTitle = document.getElementById('lightboxTitle');
        const modalOrigLink = document.getElementById('lightboxOriginalLink');

        if (modalImg && imgSrc) modalImg.src = imgSrc;
        if (modalTitle && imgTitle) modalTitle.textContent = imgTitle;
        if (modalOrigLink && imgSrc) modalOrigLink.href = imgSrc;
      }
    });
  }

  // 9b. Doctor Avatar Photo Modal Preview Handler
  const doctorPhotoModal = document.getElementById('modalDoctorPhoto');
  if (doctorPhotoModal) {
    doctorPhotoModal.addEventListener('show.bs.modal', (e) => {
      const triggerEl = e.relatedTarget;
      if (!triggerEl) return;

      const photoSrc = triggerEl.getAttribute('data-doctor-photo') || '';
      const docName = triggerEl.getAttribute('data-doctor-name') || 'Dokter Spesialis';
      const docSpec = triggerEl.getAttribute('data-doctor-specialty') || '';

      const modalImg = document.getElementById('doctorPhotoModalImg');
      const modalName = document.getElementById('doctorPhotoModalName');
      const modalSpec = document.getElementById('doctorPhotoModalSpec');
      const modalSpecWrap = document.getElementById('doctorPhotoModalSpecWrap');

      if (modalImg) {
        modalImg.src = photoSrc;
        modalImg.alt = docName;
      }
      if (modalName) {
        modalName.textContent = docName;
      }
      if (modalSpec) {
        modalSpec.textContent = docSpec;
      }
      if (modalSpecWrap) {
        modalSpecWrap.classList.toggle('d-none', !docSpec);
      }
    });

    doctorPhotoModal.addEventListener('hidden.bs.modal', () => {
      const modalImg = document.getElementById('doctorPhotoModalImg');
      if (modalImg) {
        modalImg.src = '';
      }
    });
  }

  // 10. Initialize Swiper Carousel for Testimonials
  if (typeof Swiper !== 'undefined' && document.querySelector('.swiper-testimonial')) {
    new Swiper('.swiper-testimonial', {
      slidesPerView: 1,
      spaceBetween: 24,
      loop: true,
      autoplay: {
        delay: 4500,
        disableOnInteraction: false,
      },
      pagination: {
        el: '.swiper-pagination',
        clickable: true,
      },
      breakpoints: {
        640: { slidesPerView: 1 },
        768: { slidesPerView: 2 },
        1024: { slidesPerView: 3 },
      },
    });
  }

  // 11. CodeIgniter 3 Registration Form & WhatsApp Launcher Logic
  const regForm = document.getElementById('quickRegForm');
  if (regForm) {
    regForm.addEventListener('submit', (e) => {
      e.preventDefault();

      const patientName = document.getElementById('regPatientName')?.value.trim();
      const doctorSelect = document.getElementById('regDoctorSelect')?.value;
      const regDate = document.getElementById('regDate')?.value;
      const regPhone = document.getElementById('regPhone')?.value.trim();

      if (!patientName || !doctorSelect || !regDate || !regPhone) {
        showToast('Mohon lengkapi semua kolom pendaftaran.', 'danger');
        return;
      }

      const formData = new FormData(regForm);
      const actionUrl = regForm.getAttribute('action');

      fetch(actionUrl, {
        method: 'POST',
        body: formData
      })
        .then(res => res.json())
        .then(data => {
          if (data.status === 'success') {
            const modalEl = document.getElementById('modalRegistration');
            if (modalEl && typeof bootstrap !== 'undefined') {
              const modalInstance = bootstrap.Modal.getInstance(modalEl);
              modalInstance?.hide();
            }

            showToast(data.message, 'success');
            setTimeout(() => {
              if (data.wa_url) {
                window.open(data.wa_url, '_blank');
              }
            }, 1000);
          } else {
            showToast(data.message || 'Gagal mengirim pendaftaran.', 'danger');
          }
        })
        .catch(() => {
          const waNumber = '6281234567890';
          const message = `Halo RSIA PUTI BUNGSU, saya ingin mendaftar janji dokter via Website:%0A%0A` +
            `*Nama Pasien:* ${encodeURIComponent(patientName)}%0A` +
            `*Pilihan Dokter/Layanan:* ${encodeURIComponent(doctorSelect)}%0A` +
            `*Rencana Tanggal:* ${encodeURIComponent(regDate)}%0A` +
            `*Nomor Telepon:* ${encodeURIComponent(regPhone)}`;

          const modalEl = document.getElementById('modalRegistration');
          if (modalEl && typeof bootstrap !== 'undefined') {
            const modalInstance = bootstrap.Modal.getInstance(modalEl);
            modalInstance?.hide();
          }

          showToast('Menghubungkan ke WhatsApp Pendaftaran Online...', 'success');
          setTimeout(() => {
            window.open(`https://wa.me/${waNumber}?text=${message}`, '_blank');
          }, 1000);
        });
    });
  }

  // Helper Toast Alert Function
  function showToast(message, type = 'info') {
    let container = document.querySelector('.toast-container-custom');
    if (!container) {
      container = document.createElement('div');
      container.className = 'toast-container-custom';
      document.body.appendChild(container);
    }

    const toast = document.createElement('div');
    toast.className = `alert alert-${type} shadow-lg rounded-3 d-flex align-items-center gap-2 mb-2`;
    toast.style.minWidth = '280px';
    toast.innerHTML = `
      <i class="bi ${type === 'success' ? 'bi-check-circle-fill' : type === 'danger' ? 'bi-exclamation-triangle-fill' : 'bi-info-circle-fill'} fs-5"></i>
      <div>${message}</div>
    `;

    container.appendChild(toast);

    setTimeout(() => {
      toast.style.opacity = '0';
      toast.style.transition = 'opacity 0.3s ease';
      setTimeout(() => toast.remove(), 300);
    }, 4000);
  }
});
