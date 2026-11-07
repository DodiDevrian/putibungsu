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

    $fallback = array(
      array('id' => 1, 'title' => 'Kelas Prenatal Yoga Mingguan', 'category' => 'senam', 'photo' => 'assets/images/service_prenatal_yoga.png'),
      array('id' => 2, 'title' => 'Pijat & Berenang Bayi Hydrotherapy', 'category' => 'spa', 'photo' => 'assets/images/service_babyspa.png'),
      array('id' => 3, 'title' => 'Seminar Edukasi ASI Eksklusif & MPASI', 'category' => 'seminar', 'photo' => 'assets/images/hero_mother_baby.png'),
      array('id' => 4, 'title' => 'Workshop Skrining Obgyn 4D', 'category' => 'seminar', 'photo' => 'assets/images/service_usg4d.png')
    );

    if (!empty($category) && $category !== 'all') {
      return array_values(array_filter($fallback, function($item) use ($category) {
        return $item['category'] === $category;
      }));
    }

    return $fallback;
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
