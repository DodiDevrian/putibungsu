<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class About_model extends CI_Model {

  public function __construct() {
    parent::__construct();
    $this->_ensure_table_exists();
  }

  /**
   * Auto-create database table if not exists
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
        return array_filter($row, function($val) {
          return !is_null($val) && $val !== '';
        });
      }
    }
    return array();
  }

  /**
   * Insert or update About settings row in DB table
   */
  public function update_about_info($data) {
    if ($this->db && $this->db->conn_id) {
      @$this->db->query("DELETE FROM about_settings");
      return @$this->db->insert('about_settings', $data);
    }
    return false;
  }
}
