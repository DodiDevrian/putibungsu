<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class About_model extends CI_Model {

  private $default_data = array(
    'title' => 'Dedikasi Kesehatan Ibu & Anak Sejak Pertama Berdiri',
    'p1' => 'RSIA PUTI BUNGSU merupakan rumah sakit khusus ibu dan anak yang berkomitmen memberikan pelayanan kesehatan berkualitas tinggi, mengedepankan keamanan pasien (patient safety), serta mengusung pendekatan hangat kekeluargaan.',
    'p2' => 'Dengan dukungan tim dokter spesialis kebidanan (Sp.OG), dokter spesialis anak (Sp.A), dokter umum, bidan terampil, serta fasilitas ruang kebidanan modern, kami selalu siap mendampingi perjalanan tumbuh kembang sang buah hati sejak masa awal kehamilan.',
    'vision' => 'Menjadi Rumah Sakit Ibu & Anak pilihan utama dengan standar pelayanan medis modern terpercaya.',
    'mission' => 'Memberikan pelayanan profesional, meningkatkan mutu fasilitas kesehatan, serta mengedepankan empati dan keramahan.',
    'address' => 'Bandar Jaya, Lampung Tengah',
    'phone' => '(0751) 123456 / (0751) 654321',
    'email' => 'info@rsiaputibungsu.co.id',
    'maps_url' => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3989.2887640283896!2d100.35824931475397!3d-0.9529249993047249!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2fd4b94f1b8a9cfd%3A0x6b8f9e6b4e7e6f8b!2sPadang%2C%20Sumatera%20Barat!5e0!3m2!1sid!2sid!4v1620000000000!5m2!1sid!2sid',
    'image' => 'assets/images/hero_mother_baby.png'
  );

  public function __construct() {
    parent::__construct();
    $this->_ensure_table_exists();
  }

  /**
   * Auto-create database table if not exists and seed initial default record
   */
  private function _ensure_table_exists() {
    if ($this->db && $this->db->conn_id) {
      $sql = "CREATE TABLE IF NOT EXISTS `about_settings` (
        `id` INT(11) NOT NULL AUTO_INCREMENT,
        `title` VARCHAR(255) DEFAULT NULL,
        `p1` TEXT DEFAULT NULL,
        `p2` TEXT DEFAULT NULL,
        `vision` TEXT DEFAULT NULL,
        `mission` TEXT DEFAULT NULL,
        `address` VARCHAR(255) DEFAULT NULL,
        `phone` VARCHAR(100) DEFAULT NULL,
        `email` VARCHAR(100) DEFAULT NULL,
        `maps_url` TEXT DEFAULT NULL,
        `image` VARCHAR(255) DEFAULT NULL,
        `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        PRIMARY KEY (`id`)
      ) ENGINE=InnoDB DEFAULT CHARSET=utf8;";
      @$this->db->query($sql);

      $check = @$this->db->get('about_settings');
      if ($check && $check->num_rows() === 0) {
        @$this->db->insert('about_settings', $this->default_data);
      }
    }
  }

  /**
   * Fetch current About settings from DB table
   */
  public function get_about_info() {
    if ($this->db && $this->db->conn_id) {
      $query = @$this->db->get('about_settings');
      if ($query && $query->num_rows() > 0) {
        $row = $query->row_array();
        return array_merge($this->default_data, array_filter($row, function($val) {
          return !is_null($val) && $val !== '';
        }));
      }
    }
    return $this->default_data;
  }

  /**
   * Insert or update About settings row in DB table
   */
  public function update_about_info($data) {
    if ($this->db && $this->db->conn_id) {
      @$this->db->query("DELETE FROM about_settings");
      return @$this->db->insert('about_settings', $data);
    }
    return true;
  }
}
