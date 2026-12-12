<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Fasilitas extends CI_Controller {

  public function __construct() {
    parent::__construct();
    $this->load->model('Facility_model');
    $this->load->model('About_model');
  }

  public function index() {
    $data['title'] = 'Fasilitas & Pelayanan - RSIA PUTI BUNGSU';
    $data['page_active'] = 'fasilitas';

    $data['unggulan'] = $this->Facility_model->get_facilities('unggulan');
    $data['rawat_jalan'] = $this->Facility_model->get_facilities('rawat-jalan');
    $data['rawat_inap'] = $this->Facility_model->get_facilities('rawat-inap');
    $data['radiologi'] = $this->Facility_model->get_facilities('radiologi');
    $data['layanan_24jam'] = $this->Facility_model->get_facilities('24jam');
    $data['about'] = $this->About_model->get_about_info();

    $this->load->view('layouts/header', $data);
    $this->load->view('layouts/top_bar', $data);
    $this->load->view('layouts/navbar', $data);
    $this->load->view('layanan/index', $data);
    $this->load->view('layouts/footer', $data);
  }
}
