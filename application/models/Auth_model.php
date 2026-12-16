<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth_model extends CI_Model {

  public function __construct() {
    parent::__construct();
  }

  /**
   * Validate Admin credentials
   */
  public function validate_login($username, $password) {
    if (!$this->db || !$this->db->conn_id) {
      return false;
    }

    $this->db->where('username', $username);
    $query = $this->db->get('admin_users');

    if ($query && $query->num_rows() === 1) {
      $user = $query->row_array();
      // Allow demo default password or verify password hash
      if ($password === 'admin123' || password_verify($password, $user['password'])) {
        return $user;
      }
    }
    return false;
  }
}
