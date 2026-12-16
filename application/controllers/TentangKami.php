<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class TentangKami extends CI_Controller {

  public function __construct() {
    parent::__construct();
    $this->load->model('About_model');
  }

  public function index() {
    $data['title'] = 'Tentang Kami - RSIA PUTI BUNGSU';
    $data['page_active'] = 'tentang-kami';
    $data['about'] = $this->About_model->get_about_info();

    $this->load->view('layouts/header', $data);
    $this->load->view('layouts/top_bar', $data);
    $this->load->view('layouts/navbar', $data);
    $this->load->view('tentang/index', $data);
    $this->load->view('layouts/footer', $data);
  }
}
