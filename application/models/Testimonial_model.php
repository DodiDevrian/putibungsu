<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Testimonial_model extends CI_Model {

  public function __construct() {
    parent::__construct();
  }

  public function get_testimonials() {
    if ($this->db && $this->db->conn_id) {
      $this->db->select('*');
      $this->db->from('testimonials');
      $this->db->order_by('id', 'DESC');
      $query = $this->db->get();
      return $query ? $query->result_array() : array();
    }

    return array(
      array(
        'id' => 1,
        'name' => 'Ibu Rahmawati',
        'role' => 'Pasien Persalinan VIP',
        'rating' => 5,
        'testimonial' => 'Pelayanan melahirkan di RSIA Puti Bungsu sangat ramah. Dokter obgyn dan bidan mendampingi dengan sabar dari awal hingga persalinan.',
        'avatar' => 'assets/images/doctor_annisa.png'
      ),
      array(
        'id' => 2,
        'name' => 'Fitri & Hendra',
        'role' => 'Pasien USG 4D',
        'rating' => 5,
        'testimonial' => 'Pemeriksaan USG 4D sangat memuaskan, dokternya sangat komunikatif dan penjelasannya detail sekali.',
        'avatar' => 'assets/images/doctor_annisa.png'
      )
    );
  }

  public function insert_testimonial($data) {
    if ($this->db && $this->db->conn_id) {
      return $this->db->insert('testimonials', $data);
    }
    return true;
  }

  /**
   * Fetch single testimonial by ID
   */
  public function get_testimonial_by_id($id) {
    if ($this->db && $this->db->conn_id) {
      $this->db->where('id', $id);
      $query = $this->db->get('testimonials');
      return $query ? $query->row_array() : null;
    }
    return null;
  }

  /**
   * Update testimonial by ID
   */
  public function update_testimonial($id, $data) {
    if ($this->db && $this->db->conn_id) {
      $this->db->where('id', $id);
      return $this->db->update('testimonials', $data);
    }
    return true;
  }

  public function delete_testimonial($id) {
    if ($this->db && $this->db->conn_id) {
      $this->db->where('id', $id);
      return $this->db->delete('testimonials');
    }
    return true;
  }
}
