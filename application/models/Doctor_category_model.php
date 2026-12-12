<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Doctor_category_model extends CI_Model {

  public function __construct() {
    parent::__construct();
    $this->_ensure_table_exists();
  }

  /**
   * Auto-create database table if not exists and seed initial default records
   */
  private function _ensure_table_exists() {
    if ($this->db && $this->db->conn_id) {
      $sql = "CREATE TABLE IF NOT EXISTS `doctor_categories` (
        `id` INT(11) NOT NULL AUTO_INCREMENT,
        `slug` VARCHAR(100) NOT NULL,
        `name` VARCHAR(255) NOT NULL,
        `description` TEXT DEFAULT NULL,
        `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        PRIMARY KEY (`id`)
      ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";
      @$this->db->query($sql);

      $check = @$this->db->get('doctor_categories');
      if ($check && $check->num_rows() === 0) {
        $defaults = array(
          array('slug' => 'sp-og', 'name' => 'Spesialis Kebidanan & Kandungan (Sp.OG)', 'description' => 'Pemeriksaan kehamilan, persalinan, dan organ reproduksi wanita.'),
          array('slug' => 'sp-a', 'name' => 'Spesialis Anak (Sp.A)', 'description' => 'Pelayanan kesehatan bayi, anak, imunisasi, dan tumbuh kembang.')
        );
        foreach ($defaults as $item) {
          @$this->db->insert('doctor_categories', $item);
        }
      }
    }
  }

  /**
   * Fetch all doctor categories from DB
   */
  public function get_categories() {
    if ($this->db && $this->db->conn_id) {
      @$this->db->order_by('id', 'ASC');
      $query = @$this->db->get('doctor_categories');
      if ($query && $query->num_rows() > 0) {
        return $query->result_array();
      }
    }

    // Default fallback categories
    return array(
      array('id' => 1, 'slug' => 'sp-og', 'name' => 'Spesialis Kebidanan & Kandungan (Sp.OG)', 'description' => 'Pemeriksaan kehamilan, persalinan, dan organ reproduksi wanita.'),
      array('id' => 2, 'slug' => 'sp-a', 'name' => 'Spesialis Anak (Sp.A)', 'description' => 'Pelayanan kesehatan bayi, anak, imunisasi, dan tumbuh kembang.')
    );
  }

  /**
   * Generate a clean, unique slug (a-z, 0-9, hyphens) for specialist category filtering
   */
  public function sanitize_slug($raw_slug, $fallback_name = '', $exclude_id = null) {
    $source = trim((string)$raw_slug) !== '' ? trim((string)$raw_slug) : trim((string)$fallback_name);
    $base_slug = strtolower($source);
    $base_slug = preg_replace('/[^a-z0-9]+/', '-', $base_slug);
    $base_slug = trim((string)$base_slug, '-');
    if ($base_slug === '') {
      $base_slug = 'spesialis';
    }

    $slug = $base_slug;
    if ($this->db && $this->db->conn_id) {
      $suffix = 2;
      while (true) {
        @$this->db->where('slug', $slug);
        if (!empty($exclude_id)) {
          @$this->db->where('id !=', (int)$exclude_id);
        }
        $exists = @$this->db->get('doctor_categories');
        if (!$exists || $exists->num_rows() === 0) {
          break;
        }
        $slug = $base_slug . '-' . $suffix;
        $suffix++;
      }
    }

    return $slug;
  }

  /**
   * Add new doctor category
   */
  public function insert_category($data) {
    if ($this->db && $this->db->conn_id) {
      return @$this->db->insert('doctor_categories', $data);
    }
    return true;
  }

  /**
   * Fetch single category by ID
   */
  public function get_category_by_id($id) {
    if ($this->db && $this->db->conn_id) {
      @$this->db->where('id', $id);
      $query = @$this->db->get('doctor_categories');
      return ($query && $query->num_rows() > 0) ? $query->row_array() : null;
    }
    return null;
  }

  /**
   * Update category by ID
   */
  public function update_category($id, $data) {
    if ($this->db && $this->db->conn_id) {
      @$this->db->where('id', $id);
      return @$this->db->update('doctor_categories', $data);
    }
    return true;
  }

  /**
   * Delete category by ID
   */
  public function delete_category($id) {
    if ($this->db && $this->db->conn_id) {
      @$this->db->where('id', $id);
      return @$this->db->delete('doctor_categories');
    }
    return true;
  }
}
