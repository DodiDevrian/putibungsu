<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Facility_model extends CI_Model {

  public function __construct() {
    parent::__construct();
    $this->_ensure_category_column_varchar();
  }

  /**
   * Auto-migrate legacy ENUM column on facilities.category to VARCHAR(100)
   * so new facility categories such as 'radiologi' can be stored cleanly.
   */
  private function _ensure_category_column_varchar() {
    if ($this->db && $this->db->conn_id) {
      $col_query = @$this->db->query("SHOW COLUMNS FROM `facilities` LIKE 'category'");
      if ($col_query && $col_query->num_rows() > 0) {
        $col = $col_query->row_array();
        if (isset($col['Type']) && stripos($col['Type'], 'enum') !== false) {
          @$this->db->query("ALTER TABLE `facilities` MODIFY `category` VARCHAR(100) NOT NULL DEFAULT 'unggulan'");
        }
      }
    }
  }

  /**
   * Fetch all facilities or filter by category
   */
  public function get_facilities($category = null) {
    if ($this->db && $this->db->conn_id) {
      $this->db->select('*');
      $this->db->from('facilities');
      if (!empty($category)) {
        $this->db->where('category', $category);
      }
      $this->db->order_by('id', 'ASC');
      $query = $this->db->get();
      return $query ? $query->result_array() : array();
    }

    $fallback = array(
      array(
        'id' => 1,
        'title' => 'USG 4D Real-Time',
        'tag' => 'Teknologi HD',
        'category' => 'unggulan',
        'description' => 'Pemeriksaan ultrasonografi 4D berteknologi tinggi untuk melihat ekspresi wajah dan gerakan janin secara nyata dan jernih.',
        'photo' => 'assets/images/service_usg4d.png'
      ),
      array(
        'id' => 2,
        'title' => 'Baby Spa & Hydrotherapy',
        'tag' => 'Relaksasi Bayi',
        'category' => 'unggulan',
        'description' => 'Perawatan berenang bayi dalam air hangat steril dan pijat bayi profesional untuk merangsang motorik dan membuat tidur nyenyak.',
        'photo' => 'assets/images/service_babyspa.png'
      ),
      array(
        'id' => 3,
        'title' => 'Prenatal Yoga & Senam Hamil',
        'tag' => 'Wellness Ibu',
        'category' => 'unggulan',
        'description' => 'Olahraga prenatal terbimbing untuk mempersiapkan panggul, pernapasan, dan mental menuju persalinan lancar.',
        'photo' => 'assets/images/service_prenatal_yoga.png'
      ),
      array(
        'id' => 4,
        'title' => 'Kamar VIP Puti Bungsu',
        'tag' => 'VIP Room',
        'category' => 'rawat-inap',
        'description' => 'Ruang perawatan privat dan tenang dengan fasilitas bed elektrik, sofa bed, AC, Smart TV 43 Inch & WiFi kencang.',
        'photo' => 'assets/images/room_vip.png'
      )
    );

    if (!empty($category)) {
      return array_values(array_filter($fallback, function($item) use ($category) {
        return $item['category'] === $category;
      }));
    }

    return $fallback;
  }

  public function get_featured_services() {
    return $this->get_facilities('unggulan');
  }

  public function insert_facility($data) {
    if ($this->db && $this->db->conn_id) {
      return $this->db->insert('facilities', $data);
    }
    return true;
  }

  /**
   * Fetch single facility by ID
   */
  public function get_facility_by_id($id) {
    if ($this->db && $this->db->conn_id) {
      $this->db->where('id', $id);
      $query = $this->db->get('facilities');
      return $query ? $query->row_array() : null;
    }
    return null;
  }

  /**
   * Update facility by ID
   */
  public function update_facility($id, $data) {
    if ($this->db && $this->db->conn_id) {
      $this->db->where('id', $id);
      return $this->db->update('facilities', $data);
    }
    return true;
  }

  public function delete_facility($id) {
    if ($this->db && $this->db->conn_id) {
      $this->db->where('id', $id);
      return $this->db->delete('facilities');
    }
    return true;
  }
}
