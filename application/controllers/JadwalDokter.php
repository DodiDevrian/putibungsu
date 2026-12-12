<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class JadwalDokter extends CI_Controller {

  public function __construct() {
    parent::__construct();
    $this->load->model('Doctor_model');
    $this->load->model('Doctor_category_model');
    $this->load->model('About_model');
  }

  public function index() {
    $data['title'] = 'Jadwal Dokter - RSIA PUTI BUNGSU';
    $data['page_active'] = 'jadwal-dokter';

    $data['doctors'] = $this->Doctor_model->get_all_doctors_with_schedules();
    $data['categories'] = $this->Doctor_category_model->get_categories();
    $data['about'] = $this->About_model->get_about_info();

    $this->load->view('layouts/header', $data);
    $this->load->view('layouts/top_bar', $data);
    $this->load->view('layouts/navbar', $data);
    $this->load->view('jadwal/index', $data);
    $this->load->view('layouts/footer', $data);
  }
}
