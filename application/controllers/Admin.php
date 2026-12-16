<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Admin extends CI_Controller {

  public function __construct() {
    parent::__construct();
    $this->load->model('Auth_model');
    $this->load->model('Doctor_model');
    $this->load->model('Doctor_category_model');
    $this->load->model('Facility_model');
    $this->load->model('Gallery_model');
    $this->load->model('Testimonial_model');
    $this->load->model('About_model');
  }

  public function index() {
    if ($this->session->userdata('admin_logged_in')) {
      redirect('admin/dashboard');
    } else {
      redirect('admin/login');
    }
  }

  public function login() {
    if ($this->session->userdata('admin_logged_in')) {
      redirect('admin/dashboard');
    }

    if ($this->input->post()) {
      $username = $this->input->post('username', TRUE);
      $password = $this->input->post('password', TRUE);

      $user = $this->Auth_model->validate_login($username, $password);

      if ($user) {
        $this->session->set_userdata(array(
          'admin_id' => $user['id'],
          'admin_username' => $user['username'],
          'admin_name' => $user['full_name'],
          'admin_logged_in' => TRUE
        ));
        redirect('admin/dashboard');
      } else {
        $data['error'] = 'Username atau password yang Anda masukkan salah.';
      }
    }

    $data['title'] = 'Login Admin CMS - RSIA PUTI BUNGSU';
    $this->load->view('admin/login', isset($data) ? $data : NULL);
  }

  public function logout() {
    $this->session->unset_userdata(array('admin_id', 'admin_username', 'admin_name', 'admin_logged_in'));
    $this->session->sess_destroy();
    redirect('admin/login');
  }

  /* -------------------------------------------------------------------------
   * DASHBOARD OVERVIEW
   * ------------------------------------------------------------------------- */
  public function dashboard() {
    $this->_check_auth();

    $data['title'] = 'Dashboard Admin CMS - RSIA PUTI BUNGSU';
    $data['page_active'] = 'dashboard';
    $data['doctor_count'] = $this->Doctor_model->get_active_doctor_count();
    $data['facility_count'] = count($this->Facility_model->get_facilities());
    $data['gallery_count'] = count($this->Gallery_model->get_gallery_items());
    $data['article_stats'] = $this->Article_model->get_stats();
    $data['appointment_stats'] = $this->Appointment_model->get_stats();
    $data['recent_articles'] = array_slice($this->Article_model->get_all_admin_articles(null, null, null, 'created_at', 'DESC'), 0, 5);

    $this->load->view('admin/dashboard', $data);
  }

  /* -------------------------------------------------------------------------
   * DOCTORS & SCHEDULES MANAGEMENT
   * ------------------------------------------------------------------------- */
  public function doctors() {
    $this->_check_auth();

    $data['title'] = 'Kelola Dokter & Jadwal - Admin CMS';
    $data['page_active'] = 'doctors';
    $data['doctors'] = $this->Doctor_model->get_all_doctors_with_schedules(null, 'all');
    $data['categories'] = $this->Doctor_category_model->get_categories();

    $this->load->view('admin/doctors', $data);
  }

  public function doctor_add() {
    $this->_check_auth();

    if ($this->input->post()) {
      $uploaded_photo = $this->_upload_file('photo', 'assets/images/doctor_annisa.png');
      $category = trim((string)$this->input->post('category', TRUE));
      if ($category === '') {
        $cats = $this->Doctor_category_model->get_categories();
        $category = !empty($cats[0]['slug']) ? trim((string)$cats[0]['slug']) : 'sp-og';
      }

      $data = array(
        'name' => trim((string)$this->input->post('name', TRUE)),
        'specialty' => trim((string)$this->input->post('specialty', TRUE)),
        'category' => $category,
        'photo' => $uploaded_photo,
        'status' => 'active'
      );

      $days = trim((string)$this->input->post('days', TRUE));
      $time_slot = trim((string)$this->input->post('time_slot', TRUE));

      $doc_id = $this->Doctor_model->insert_doctor($data, $days, $time_slot);
      if ($doc_id) {
        $this->session->set_flashdata('success', 'Dokter baru berhasil ditambahkan.');
      } else {
        $this->session->set_flashdata('error', 'Gagal menyimpan data dokter baru. Silakan periksa input dan coba lagi.');
      }
    }

    redirect('admin/doctors');
  }

  public function doctor_edit() {
    $this->_check_auth();

    if ($this->input->post()) {
      $id = (int)$this->input->post('id', TRUE);
      $old_photo = $this->input->post('old_photo', TRUE);

      $uploaded_photo = $this->_upload_file('photo', $old_photo ?: 'assets/images/doctor_annisa.png');
      $category = trim((string)$this->input->post('category', TRUE));
      if ($category === '') {
        $cats = $this->Doctor_category_model->get_categories();
        $category = !empty($cats[0]['slug']) ? trim((string)$cats[0]['slug']) : 'sp-og';
      }

      $data = array(
        'name'      => trim((string)$this->input->post('name', TRUE)),
        'specialty' => trim((string)$this->input->post('specialty', TRUE)),
        'category'  => $category,
        'status'    => $this->input->post('status', TRUE) ?: 'active',
        'photo'     => $uploaded_photo
      );

      if ($id) {
        if ($this->Doctor_model->update_doctor($id, $data)) {
          $this->session->set_flashdata('success', 'Data dokter berhasil diperbarui.');
        } else {
          $this->session->set_flashdata('error', 'Gagal memperbarui data dokter.');
        }
      }
    }

    redirect('admin/doctors');
  }

  public function doctor_delete($id = NULL) {
    $this->_check_auth();
    $id = $id ?: $this->uri->segment(3);
    if ($id) {
      $this->Doctor_model->delete_doctor($id);
      $this->session->set_flashdata('success', 'Data dokter berhasil dihapus.');
    }
    redirect('admin/doctors');
  }

  public function schedule_add() {
    $this->_check_auth();

    if ($this->input->post()) {
      $doctor_id = $this->input->post('doctor_id', TRUE);
      $days = $this->input->post('days', TRUE);
      $time_slot = $this->input->post('time_slot', TRUE);

      if (!empty($doctor_id) && !empty($days) && !empty($time_slot)) {
        $this->Doctor_model->insert_schedule($doctor_id, $days, $time_slot);
        $this->session->set_flashdata('success', 'Jadwal praktik dokter berhasil ditambahkan.');
      }
    }

    redirect('admin/doctors');
  }

  public function schedule_delete($id = NULL) {
    $this->_check_auth();
    $id = $id ?: $this->uri->segment(3);
    if ($id) {
      $this->Doctor_model->delete_schedule($id);
      $this->session->set_flashdata('success', 'Jadwal praktik berhasil dihapus.');
    }
    redirect('admin/doctors');
  }

  /* -------------------------------------------------------------------------
   * DOCTOR CATEGORIES MANAGEMENT
   * ------------------------------------------------------------------------- */
  public function categories() {
    $this->_check_auth();

    $data['title'] = 'Kelola Kategori Spesialis - Admin CMS';
    $data['page_active'] = 'categories';
    $data['categories'] = $this->Doctor_category_model->get_categories();

    $this->load->view('admin/categories', $data);
  }

  public function category_add() {
    $this->_check_auth();

    if ($this->input->post()) {
      $name = trim((string)$this->input->post('name', TRUE));
      $raw_slug = $this->input->post('slug', TRUE);
      $description = trim((string)$this->input->post('description', TRUE));

      if ($name !== '') {
        $slug = $this->Doctor_category_model->sanitize_slug($raw_slug, $name);
        $data = array(
          'name' => $name,
          'slug' => $slug,
          'description' => $description
        );
        if ($this->Doctor_category_model->insert_category($data)) {
          $this->session->set_flashdata('success', 'Kategori spesialis baru berhasil ditambahkan.');
        } else {
          $this->session->set_flashdata('error', 'Gagal menambahkan kategori spesialis.');
        }
      }
    }

    redirect('admin/categories');
  }

  public function category_edit() {
    $this->_check_auth();

    if ($this->input->post()) {
      $id = (int)$this->input->post('id', TRUE);
      $name = trim((string)$this->input->post('name', TRUE));
      $raw_slug = $this->input->post('slug', TRUE);
      $description = trim((string)$this->input->post('description', TRUE));

      if ($id && $name !== '') {
        $old_category = $this->Doctor_category_model->get_category_by_id($id);
        $slug = $this->Doctor_category_model->sanitize_slug($raw_slug, $name, $id);
        $data = array(
          'name' => $name,
          'slug' => $slug,
          'description' => $description
        );
        if ($this->Doctor_category_model->update_category($id, $data)) {
          if (!empty($old_category['slug']) && $old_category['slug'] !== $slug) {
            $this->Doctor_model->update_doctors_category_slug($old_category['slug'], $slug);
          }
          $this->session->set_flashdata('success', 'Kategori spesialis berhasil diperbarui.');
        } else {
          $this->session->set_flashdata('error', 'Gagal memperbarui kategori spesialis.');
        }
      }
    }

    redirect('admin/categories');
  }

  public function category_delete($id = NULL) {
    $this->_check_auth();
    $id = $id ?: $this->uri->segment(3);
    if ($id) {
      $this->Doctor_category_model->delete_category($id);
      $this->session->set_flashdata('success', 'Kategori spesialis berhasil dihapus.');
    }
    redirect('admin/categories');
  }

  /* -------------------------------------------------------------------------
   * FACILITIES MANAGEMENT
   * ------------------------------------------------------------------------- */
  public function facilities() {
    $this->_check_auth();

    $data['title'] = 'Kelola Fasilitas & Pelayanan - Admin CMS';
    $data['page_active'] = 'facilities';
    $data['facilities'] = $this->Facility_model->get_facilities();

    $this->load->view('admin/facilities', $data);
  }

  public function facility_add() {
    $this->_check_auth();

    if ($this->input->post()) {
      $uploaded_photo = $this->_upload_file('photo', 'assets/images/service_usg4d.png');

      $data = array(
        'title' => $this->input->post('title', TRUE),
        'tag' => $this->input->post('tag', TRUE),
        'category' => $this->input->post('category', TRUE),
        'description' => $this->input->post('description', TRUE),
        'photo' => $uploaded_photo
      );

      $this->Facility_model->insert_facility($data);
      $this->session->set_flashdata('success', 'Fasilitas baru berhasil ditambahkan.');
    }

    redirect('admin/facilities');
  }

  public function facility_edit() {
    $this->_check_auth();

    if ($this->input->post()) {
      $id = (int)$this->input->post('id', TRUE);
      $old_photo = $this->input->post('old_photo', TRUE);
      $uploaded_photo = $this->_upload_file('photo', $old_photo ?: 'assets/images/service_usg4d.png');

      if ($id) {
        $data = array(
          'title' => $this->input->post('title', TRUE),
          'tag' => $this->input->post('tag', TRUE),
          'category' => $this->input->post('category', TRUE),
          'description' => $this->input->post('description', TRUE),
          'photo' => $uploaded_photo
        );

        $this->Facility_model->update_facility($id, $data);
        $this->session->set_flashdata('success', 'Data fasilitas berhasil diperbarui.');
      }
    }

    redirect('admin/facilities');
  }

  public function facility_delete($id = NULL) {
    $this->_check_auth();
    $id = $id ?: $this->uri->segment(3);
    if ($id) {
      $this->Facility_model->delete_facility($id);
      $this->session->set_flashdata('success', 'Data fasilitas berhasil dihapus.');
    }
    redirect('admin/facilities');
  }

  /* -------------------------------------------------------------------------
   * GALLERY MANAGEMENT
   * ------------------------------------------------------------------------- */
  public function gallery() {
    $this->_check_auth();

    $data['title'] = 'Kelola Galeri Dokumentasi - Admin CMS';
    $data['page_active'] = 'gallery';
    $data['gallery_items'] = $this->Gallery_model->get_gallery_items();

    $this->load->view('admin/gallery', $data);
  }

  public function gallery_add() {
    $this->_check_auth();

    if ($this->input->post()) {
      $uploaded_photo = $this->_upload_file('photo', 'assets/images/service_prenatal_yoga.png');

      $data = array(
        'title' => $this->input->post('title', TRUE),
        'category' => $this->input->post('category', TRUE),
        'photo' => $uploaded_photo
      );

      $this->Gallery_model->insert_gallery($data);
      $this->session->set_flashdata('success', 'Foto galeri dokumentasi berhasil ditambahkan.');
    }

    redirect('admin/gallery');
  }

  public function gallery_delete($id = NULL) {
    $this->_check_auth();
    $id = $id ?: $this->uri->segment(3);
    if ($id) {
      $this->Gallery_model->delete_gallery($id);
      $this->session->set_flashdata('success', 'Foto dokumentasi berhasil dihapus.');
    }
    redirect('admin/gallery');
  }

  /* -------------------------------------------------------------------------
   * TESTIMONIALS MANAGEMENT
   * ------------------------------------------------------------------------- */
  public function testimonials() {
    $this->_check_auth();

    $data['title'] = 'Kelola Testimoni Pasien - Admin CMS';
    $data['page_active'] = 'testimonials';
    $data['testimonials'] = $this->Testimonial_model->get_testimonials();

    $this->load->view('admin/testimonials', $data);
  }

  public function testimonial_add() {
    $this->_check_auth();

    if ($this->input->post()) {
      $uploaded_avatar = $this->_upload_file('avatar', 'assets/images/doctor_annisa.png');

      $data = array(
        'name' => $this->input->post('name', TRUE),
        'role' => $this->input->post('role', TRUE),
        'rating' => (int)$this->input->post('rating', TRUE) ?: 5,
        'testimonial' => $this->input->post('testimonial', TRUE),
        'avatar' => $uploaded_avatar
      );

      $this->Testimonial_model->insert_testimonial($data);
      $this->session->set_flashdata('success', 'Testimoni pasien berhasil ditambahkan.');
    }

    redirect('admin/testimonials');
  }

  public function testimonial_edit() {
    $this->_check_auth();

    if ($this->input->post()) {
      $id = (int)$this->input->post('id', TRUE);
      $old_avatar = $this->input->post('old_avatar', TRUE);
      $uploaded_avatar = $this->_upload_file('avatar', $old_avatar ?: 'assets/images/doctor_annisa.png');

      if ($id) {
        $data = array(
          'name' => $this->input->post('name', TRUE),
          'role' => $this->input->post('role', TRUE),
          'rating' => (int)$this->input->post('rating', TRUE) ?: 5,
          'testimonial' => $this->input->post('testimonial', TRUE),
          'avatar' => $uploaded_avatar
        );

        $this->Testimonial_model->update_testimonial($id, $data);
        $this->session->set_flashdata('success', 'Data testimoni berhasil diperbarui.');
      }
    }

    redirect('admin/testimonials');
  }

  public function testimonial_delete($id = NULL) {
    $this->_check_auth();
    $id = $id ?: $this->uri->segment(3);
    if ($id) {
      $this->Testimonial_model->delete_testimonial($id);
      $this->session->set_flashdata('success', 'Testimoni pasien berhasil dihapus.');
    }
    redirect('admin/testimonials');
  }


  /* -------------------------------------------------------------------------
   * TENTANG KAMI SETTINGS MANAGEMENT
   * ------------------------------------------------------------------------- */
  public function settings_about() {
    $this->_check_auth();

    $data['title'] = 'Pengaturan Tentang Kami - Admin CMS';
    $data['page_active'] = 'settings_about';
    $data['about'] = $this->About_model->get_about_info();

    $this->load->view('admin/settings_about', $data);
  }

  public function settings_about_update() {
    $this->_check_auth();

    if ($this->input->post()) {
      $current_info = $this->About_model->get_about_info();
      $uploaded_image = $this->_upload_file('image', $current_info['image'] ?? 'assets/images/hero_mother_baby.png');

      $data = array(
        'title'    => $this->input->post('title', TRUE),
        'p1'       => $this->input->post('p1', TRUE),
        'p2'       => $this->input->post('p2', TRUE),
        'vision'   => $this->input->post('vision', TRUE),
        'mission'  => $this->input->post('mission', TRUE),
        'address'  => $this->input->post('address', TRUE),
        'phone'    => $this->input->post('phone', TRUE),
        'email'    => $this->input->post('email', TRUE),
        'maps_url' => $this->input->post('maps_url', TRUE),
        'image'    => $uploaded_image
      );

      $this->About_model->update_about_info($data);
      $this->session->set_flashdata('success', 'Informasi Halaman Tentang Kami berhasil diperbarui.');
    }

    redirect('admin/settings_about');
  }

  /* -------------------------------------------------------------------------
   * ARTIKEL & EDUKASI KESEHATAN MANAGEMENT
   * ------------------------------------------------------------------------- */
  public function articles() {
    $this->_check_auth();

    $search      = $this->input->get('q', TRUE);
    $category_id = $this->input->get('category_id', TRUE);
    $status      = $this->input->get('status', TRUE);
    $order_by    = $this->input->get('sort', TRUE) ?: 'created_at';

    $data['title']       = 'Kelola Artikel & Edukasi Kesehatan - Admin CMS';
    $data['page_active'] = 'articles';
    $data['articles']    = $this->Article_model->get_all_admin_articles($search, $category_id, $status, $order_by, 'DESC');
    $data['categories']  = $this->Article_category_model->get_all_categories();
    $data['stats']       = $this->Article_model->get_stats();
    $data['filter_search'] = $search;
    $data['filter_category'] = $category_id;
    $data['filter_status'] = $status;
    $data['filter_sort'] = $order_by;

    $this->load->view('admin/articles', $data);
  }

  public function article_add() {
    $this->_check_auth();

    if ($this->input->post()) {
      $title = trim((string)$this->input->post('title', TRUE));
      $slug  = trim((string)$this->input->post('slug', TRUE));
      if (empty($slug)) {
        $slug = $this->Article_model->create_unique_slug($title);
      } else {
        $slug = $this->Article_model->create_unique_slug($slug);
      }

      $uploaded_cover = $this->_upload_file('cover_image', 'assets/images/hero_mother_baby.png');
      $status = in_array($this->input->post('status', TRUE), ['draft', 'published']) ? $this->input->post('status', TRUE) : 'draft';
      $pub_at = $this->input->post('published_at', TRUE);
      if ($status === 'published' && empty($pub_at)) {
        $pub_at = date('Y-m-d H:i:s');
      }

      $data = array(
        'category_id'      => $this->input->post('category_id', TRUE) ?: NULL,
        'admin_id'         => $this->session->userdata('admin_id'),
        'title'            => $title,
        'slug'             => $slug,
        'excerpt'          => $this->input->post('excerpt', TRUE),
        'cover_image'      => $uploaded_cover,
        'cover_alt'        => $this->input->post('cover_alt', TRUE),
        'content_markdown' => $this->input->post('content_markdown', FALSE), // Markdown raw text
        'author_name'      => $this->input->post('author_name', TRUE) ?: $this->session->userdata('admin_name'),
        'status'           => $status,
        'published_at'     => !empty($pub_at) ? $pub_at : NULL
      );

      $insert_id = $this->Article_model->insert($data);
      $this->session->set_flashdata('success', 'Artikel baru "' . html_escape($title) . '" berhasil disimpan.');
      redirect('admin/articles');
    }

    $data['title']       = 'Tambah Artikel Baru - Admin CMS';
    $data['page_active'] = 'article_add';
    $data['categories']  = $this->Article_category_model->get_all_categories();
    $data['article']     = null;

    $this->load->view('admin/article_form', $data);
  }

  public function article_edit($id = null) {
    $this->_check_auth();

    if (empty($id)) {
      redirect('admin/articles');
    }

    $article = $this->Article_model->get_by_id($id);
    if (!$article) {
      $this->session->set_flashdata('error', 'Artikel tidak ditemukan.');
      redirect('admin/articles');
    }

    if ($this->input->post()) {
      $title = trim((string)$this->input->post('title', TRUE));
      $slug  = trim((string)$this->input->post('slug', TRUE));
      if (empty($slug)) {
        $slug = $this->Article_model->create_unique_slug($title, $id);
      } else {
        $slug = $this->Article_model->create_unique_slug($slug, $id);
      }

      $uploaded_cover = $this->_upload_file('cover_image', $article['cover_image']);
      $status = in_array($this->input->post('status', TRUE), ['draft', 'published']) ? $this->input->post('status', TRUE) : 'draft';
      $pub_at = $this->input->post('published_at', TRUE);
      if ($status === 'published' && empty($pub_at)) {
        $pub_at = date('Y-m-d H:i:s');
      }

      $data = array(
        'category_id'      => $this->input->post('category_id', TRUE) ?: NULL,
        'title'            => $title,
        'slug'             => $slug,
        'excerpt'          => $this->input->post('excerpt', TRUE),
        'cover_image'      => $uploaded_cover,
        'cover_alt'        => $this->input->post('cover_alt', TRUE),
        'content_markdown' => $this->input->post('content_markdown', FALSE),
        'author_name'      => $this->input->post('author_name', TRUE) ?: $this->session->userdata('admin_name'),
        'status'           => $status,
        'published_at'     => !empty($pub_at) ? $pub_at : NULL
      );

      $this->Article_model->update($id, $data);
      $this->session->set_flashdata('success', 'Artikel "' . html_escape($title) . '" berhasil diperbarui.');
      redirect('admin/articles');
    }

    $data['title']       = 'Edit Artikel - Admin CMS';
    $data['page_active'] = 'articles';
    $data['categories']  = $this->Article_category_model->get_all_categories();
    $data['article']     = $article;

    $this->load->view('admin/article_form', $data);
  }

  public function article_delete($id = null) {
    $this->_check_auth();

    if (!empty($id)) {
      $article = $this->Article_model->get_by_id($id);
      if ($article) {
        $this->Article_model->delete($id);
        $this->session->set_flashdata('success', 'Artikel "' . html_escape($article['title']) . '" berhasil dihapus.');
      }
    }

    redirect('admin/articles');
  }

  public function article_upload_image() {
    $this->_check_auth();
    @set_time_limit(0);

    if (isset($_FILES['file']) && $_FILES['file']['error'] === UPLOAD_ERR_OK) {
      $file_tmp  = $_FILES['file']['tmp_name'];
      $file_name = $_FILES['file']['name'];
      $file_ext  = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
      $allowed   = ['jpg', 'jpeg', 'png', 'webp', 'gif', 'bmp', 'jfif', 'avif'];

      if (in_array($file_ext, $allowed)) {
        $upload_dir = FCPATH . 'assets/images/uploads/';
        if (!is_dir($upload_dir)) {
          @mkdir($upload_dir, 0775, TRUE);
        }
        $new_name = 'content_' . time() . '_' . rand(100, 999) . '.' . $file_ext;
        if (is_dir($upload_dir) && is_writable($upload_dir) && @move_uploaded_file($file_tmp, $upload_dir . $new_name)) {
          echo json_encode(['location' => base_url('assets/images/uploads/' . $new_name)]);
          return;
        }
      }
    }

    $this->output->set_status_header(400);
    echo json_encode(['error' => 'Gagal mengunggah gambar. Pastikan format gambar valid (JPG, PNG, WebP, GIF, BMP, AVIF).']);
  }

  /* -------------------------------------------------------------------------
   * ARTIKEL CATEGORIES MANAGEMENT
   * ------------------------------------------------------------------------- */
  public function article_categories() {
    $this->_check_auth();

    $data['title']       = 'Kelola Kategori Artikel - Admin CMS';
    $data['page_active'] = 'article_categories';
    $data['categories']  = $this->Article_category_model->get_categories();

    $this->load->view('admin/article_categories', $data);
  }

  public function article_category_add() {
    $this->_check_auth();

    if ($this->input->post()) {
      $name = trim((string)$this->input->post('name', TRUE));
      $slug = trim((string)$this->input->post('slug', TRUE));
      if (empty($slug)) {
        $slug = url_title(strtolower($name), '-', true);
      }

      $data = [
        'name'        => $name,
        'slug'        => $slug,
        'description' => $this->input->post('description', TRUE)
      ];

      $this->Article_category_model->insert($data);
      $this->session->set_flashdata('success', 'Kategori baru "' . html_escape($name) . '" berhasil ditambahkan.');
    }

    redirect('admin/article_categories');
  }

  public function article_category_edit($id = null) {
    $this->_check_auth();

    if (!empty($id) && $this->input->post()) {
      $name = trim((string)$this->input->post('name', TRUE));
      $slug = trim((string)$this->input->post('slug', TRUE));
      if (empty($slug)) {
        $slug = url_title(strtolower($name), '-', true);
      }

      $data = [
        'name'        => $name,
        'slug'        => $slug,
        'description' => $this->input->post('description', TRUE)
      ];

      $this->Article_category_model->update($id, $data);
      $this->session->set_flashdata('success', 'Kategori "' . html_escape($name) . '" berhasil diperbarui.');
    }

    redirect('admin/article_categories');
  }

  public function article_category_delete($id = null) {
    $this->_check_auth();

    if (!empty($id)) {
      $count = $this->Article_category_model->count_articles($id);
      $this->Article_category_model->delete($id);
      $this->session->set_flashdata('success', 'Kategori berhasil dihapus. Artikel di dalamnya kini berstatus tanpa kategori.');
    }

    redirect('admin/article_categories');
  }

  /* -------------------------------------------------------------------------
   * APPOINTMENTS / PENDAFTARAN ONLINE MANAGEMENT
   * ------------------------------------------------------------------------- */
  public function appointments() {
    $this->_check_auth();

    $status = $this->input->get('status', TRUE);
    $data['title'] = 'Kelola Pendaftaran Online - RSIA PUTI BUNGSU';
    $data['page_active'] = 'appointments';
    $data['current_status'] = $status ?: 'all';
    $data['appointments'] = $this->Appointment_model->get_all($status);
    $data['stats'] = $this->Appointment_model->get_stats();

    $this->load->view('admin/appointments', $data);
  }

  public function appointment_status($id = null) {
    $this->_check_auth();

    if (!empty($id) && $this->input->post()) {
      $status = $this->input->post('status', TRUE);
      $allowed = ['pending', 'confirmed', 'completed', 'cancelled'];
      if (in_array($status, $allowed)) {
        $this->Appointment_model->update_status($id, $status);
        $this->session->set_flashdata('success', 'Status pendaftaran berhasil diperbarui menjadi ' . ucfirst($status) . '.');
      }
    }
    redirect('admin/appointments');
  }

  public function appointment_delete($id = null) {
    $this->_check_auth();

    if (!empty($id)) {
      $this->Appointment_model->delete($id);
      $this->session->set_flashdata('success', 'Data pendaftaran online berhasil dihapus.');
    }
    redirect('admin/appointments');
  }

  /* Helper File Upload Function (Native PHP original-quality file upload handler without size cap) */
  private function _upload_file($field_name, $default_path = 'assets/images/service_usg4d.png') {
    @set_time_limit(0);

    if (isset($_FILES[$field_name]) && !empty($_FILES[$field_name]['name'])) {
      if ($_FILES[$field_name]['error'] === UPLOAD_ERR_OK) {
        $file_tmp  = $_FILES[$field_name]['tmp_name'];
        $file_name = $_FILES[$field_name]['name'];
        $file_ext  = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

        $allowed_exts = array('jpg', 'jpeg', 'png', 'webp', 'gif', 'bmp', 'jfif', 'avif');

        if (in_array($file_ext, $allowed_exts)) {
          $upload_dir = FCPATH . 'assets/images/uploads/';
          if (!is_dir($upload_dir)) {
            @mkdir($upload_dir, 0775, TRUE);
          }

          $new_filename = time() . '_' . rand(1000, 9999) . '.' . $file_ext;
          $target_path  = $upload_dir . $new_filename;

          if (is_dir($upload_dir) && is_writable($upload_dir) && @move_uploaded_file($file_tmp, $target_path)) {
            return 'assets/images/uploads/' . $new_filename;
          }
        }
      }
    }

    $url_input = $this->input->post($field_name, TRUE);
    if (is_string($url_input) && !empty($url_input)) {
      return $url_input;
    }

    return $default_path;
  }

  /* Helper Auth Check */
  private function _check_auth() {
    if (!$this->session->userdata('admin_logged_in')) {
      redirect('admin/login');
    }
  }
}
