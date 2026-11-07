<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Home extends CI_Controller {

  public function __construct() {
    parent::__construct();
    $this->load->model('Doctor_model');
    $this->load->model('Facility_model');
    $this->load->model('Testimonial_model');
    $this->load->model('About_model');
  }

  public function index() {
    $data['title'] = 'Beranda - RSIA PUTI BUNGSU';
    $data['page_active'] = 'home';
    
    // Fetch dynamic data from models
    $data['doctors'] = $this->Doctor_model->get_all_doctors_with_schedules();
    $data['featured_services'] = $this->Facility_model->get_featured_services();
    $data['testimonials'] = $this->Testimonial_model->get_testimonials();
    $data['doctor_count'] = $this->Doctor_model->get_active_doctor_count();
    $data['about'] = $this->About_model->get_about_info();
    $data['latest_articles'] = $this->Article_model->get_recent_articles(3);

    $this->load->view('layouts/header', $data);
    $this->load->view('layouts/top_bar', $data);
    $this->load->view('layouts/navbar', $data);
    $this->load->view('home/index', $data);
    $this->load->view('layouts/footer', $data);
  }
}
