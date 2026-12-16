<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Gallery_model extends CI_Model {

  public function __construct() {
    parent::__construct();
  }

  public function get_gallery_items($category = null) {
    if ($this->db && $this->db->conn_id) {
      $this->db->select('*');
      $this->db->from('gallery');
      if (!empty($category) && $category !== 'all') {
        $this->db->where('category', $category);
      }
      $this->db->order_by('id', 'DESC');
      $query = $this->db->get();
      return $query ? $query->result_array() : array();
    }

    return array();
  }

  public function insert_gallery($data) {
    if ($this->db && $this->db->conn_id) {
      return $this->db->insert('gallery', $data);
    }
    return true;
  }

  public function delete_gallery($id) {
    if ($this->db && $this->db->conn_id) {
      $this->db->where('id', $id);
      return $this->db->delete('gallery');
    }
    return true;
  }
}
