<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class AlurPendaftaran extends CI_Controller {

  public function __construct() {
    parent::__construct();
    $this->load->model('About_model');
    $this->load->model('Appointment_model');
  }

  public function index() {
    $data['title'] = 'Alur Pendaftaran Pasien - RSIA PUTI BUNGSU';
    $data['page_active'] = 'alur-pendaftaran';
    $data['about'] = $this->About_model->get_about_info();

    $this->load->view('layouts/header', $data);
    $this->load->view('layouts/top_bar', $data);
    $this->load->view('layouts/navbar', $data);
    $this->load->view('alur/index', $data);
    $this->load->view('layouts/footer', $data);
  }

  public function submit() {
    if ($this->input->post()) {
      $patient_name     = trim((string)$this->input->post('patient_name', TRUE));
      $phone            = trim((string)$this->input->post('phone', TRUE));
      $doctor_service   = trim((string)$this->input->post('doctor_service', TRUE));
      $appointment_date = trim((string)$this->input->post('appointment_date', TRUE));

      if (empty($patient_name) || empty($phone) || empty($doctor_service) || empty($appointment_date)) {
        if ($this->input->is_ajax_request()) {
          header('Content-Type: application/json');
          echo json_encode(['success' => false, 'message' => 'Mohon lengkapi semua kolom formulir pendaftaran.']);
          return;
        }
        $this->session->set_flashdata('error', 'Mohon lengkapi semua kolom pendaftaran.');
        redirect('alur-pendaftaran');
      }

      $data = [
        'patient_name'     => $patient_name,
        'phone'            => $phone,
        'doctor_service'   => $doctor_service,
        'appointment_date' => $appointment_date,
        'status'           => 'pending'
      ];

      $this->Appointment_model->insert($data);

      $wa_message = "Halo Tim Layanan RSIA PUTI BUNGSU,%0A"
                  . "Saya ingin melakukan konfirmasi Pendaftaran Online Kunjungan:%0A%0A"
                  . "• *Nama Pasien:* " . urlencode($patient_name) . "%0A"
                  . "• *Layanan/Poli:* " . urlencode($doctor_service) . "%0A"
                  . "• *Rencana Tanggal:* " . urlencode(date('d F Y', strtotime($appointment_date))) . "%0A"
                  . "• *No. WhatsApp Pasien:* " . urlencode($phone) . "%0A%0A"
                  . "Mohon info ketersediaan nomor antrean dokter. Terima kasih.";

      $wa_url = "https://wa.me/6281234567890?text=" . $wa_message;

      if ($this->input->is_ajax_request()) {
        header('Content-Type: application/json');
        echo json_encode([
          'success' => true,
          'message' => 'Pendaftaran online Anda berhasil dikirim! Silakan lanjutkan konfirmasi ke WhatsApp.',
          'whatsapp_url' => $wa_url
        ]);
        return;
      }

      $this->session->set_flashdata('success', 'Pendaftaran online berhasil! Silakan lanjutkan konfirmasi melalui WhatsApp.');
      redirect($wa_url);
    }

    redirect('alur-pendaftaran');
  }
}
