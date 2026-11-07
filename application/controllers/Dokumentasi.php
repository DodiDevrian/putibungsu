<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dokumentasi extends CI_Controller {

  public function __construct() {
    parent::__construct();
    $this->load->model('Gallery_model');
    $this->load->model('About_model');
  }

  public function index() {
    $data['title'] = 'Dokumentasi Kegiatan - RSIA PUTI BUNGSU';
    $data['page_active'] = 'dokumentasi';

    $data['gallery_items'] = $this->Gallery_model->get_gallery_items();
    $data['about'] = $this->About_model->get_about_info();

    $this->load->view('layouts/header', $data);
    $this->load->view('layouts/top_bar', $data);
    $this->load->view('layouts/navbar', $data);
    $this->load->view('dokumentasi/index', $data);
    $this->load->view('layouts/footer', $data);
  }
}
