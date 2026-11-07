<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Doctor_model extends CI_Model {

  public function __construct() {
    parent::__construct();
  }

  /**
   * Fetch all doctors along with their schedule lists (optionally filter by category & status)
   */
  public function get_all_doctors_with_schedules($category = null, $status = 'active') {
    if ($this->db && $this->db->conn_id) {
      $this->db->select('*');
      $this->db->from('doctors');
      
      if (!empty($status) && $status !== 'all') {
        $this->db->where('status', $status);
      }
      
      if (!empty($category) && $category !== 'all') {
        $this->db->where('category', $category);
      }
      
      $query = $this->db->get();
      $doctors = $query ? $query->result_array() : array();

      foreach ($doctors as &$doctor) {
        $this->db->select('*');
        $this->db->from('doctor_schedules');
        $this->db->where('doctor_id', $doctor['id']);
        $sched_query = $this->db->get();
        $doctor['schedules'] = $sched_query ? $sched_query->result_array() : array();
      }

      return $doctors;
    }

    // Fallback seed data if DB connection is unavailable
    $fallback = array(
      array(
        'id' => 1,
        'name' => 'dr. Annisa Rahma, Sp.OG',
        'specialty' => 'Spesialis Kebidanan & Kandungan',
        'category' => 'sp-og',
        'status' => 'active',
        'photo' => 'assets/images/doctor_annisa.png',
        'schedules' => array(
          array('id' => 1, 'days' => 'Senin - Rabu', 'time_slot' => '08.00 - 12.00 WIB'),
          array('id' => 2, 'days' => 'Kamis - Sabtu', 'time_slot' => '13.00 - 17.00 WIB')
        )
      ),
      array(
        'id' => 2,
        'name' => 'dr. Budi Santoso, Sp.A',
        'specialty' => 'Spesialis Anak & Tumbuh Kembang',
        'category' => 'sp-a',
        'status' => 'active',
        'photo' => 'assets/images/doctor_budi.png',
        'schedules' => array(
          array('id' => 3, 'days' => 'Senin - Jumat', 'time_slot' => '09.00 - 13.00 WIB'),
          array('id' => 4, 'days' => 'Sabtu', 'time_slot' => '08.00 - 12.00 WIB')
        )
      )
    );

    if (!empty($category) && $category !== 'all') {
      return array_values(array_filter($fallback, function($doc) use ($category) {
        return $doc['category'] === $category;
      }));
    }

    return $fallback;
  }

  /**
   * Fetch count of active doctors for hero dashboard stats
   */
  public function get_active_doctor_count() {
    if ($this->db && $this->db->conn_id) {
      $this->db->where('status', 'active');
      return $this->db->count_all_results('doctors');
    }
    return 2;
  }

  /**
   * Fetch single doctor by ID
   */
  public function get_doctor_by_id($id) {
    if ($this->db && $this->db->conn_id) {
      $this->db->where('id', $id);
      $query = $this->db->get('doctors');
      if ($query && $query->num_rows() > 0) {
        $doctor = $query->row_array();
        $this->db->where('doctor_id', $id);
        $sched_query = $this->db->get('doctor_schedules');
        $doctor['schedules'] = $sched_query ? $sched_query->result_array() : array();
        return $doctor;
      }
    }
    return null;
  }

  /**
   * Add new doctor and schedule slot
   */
  public function insert_doctor($data, $days = '', $time_slot = '') {
    if ($this->db && $this->db->conn_id) {
      $this->db->insert('doctors', $data);
      $doctor_id = $this->db->conn_id->insert_id ?? 1;

      if (!empty($days) && !empty($time_slot)) {
        $this->db->insert('doctor_schedules', array(
          'doctor_id' => $doctor_id,
          'days' => $days,
          'time_slot' => $time_slot
        ));
      }
      return $doctor_id;
    }
    return true;
  }

  /**
   * Update doctor record by ID
   */
  public function update_doctor($id, $data) {
    if ($this->db && $this->db->conn_id) {
      $this->db->where('id', $id);
      return $this->db->update('doctors', $data);
    }
    return true;
  }

  /**
   * Add a new schedule entry for an existing doctor
   */
  public function insert_schedule($doctor_id, $days, $time_slot) {
    if ($this->db && $this->db->conn_id) {
      return $this->db->insert('doctor_schedules', array(
        'doctor_id' => $doctor_id,
        'days' => $days,
        'time_slot' => $time_slot
      ));
    }
    return true;
  }

  /**
   * Delete a schedule entry by ID
   */
  public function delete_schedule($schedule_id) {
    if ($this->db && $this->db->conn_id) {
      $this->db->where('id', $schedule_id);
      return $this->db->delete('doctor_schedules');
    }
    return true;
  }

  /**
   * Delete doctor by ID
   */
  public function delete_doctor($id) {
    if ($this->db && $this->db->conn_id) {
      $this->db->where('doctor_id', $id);
      $this->db->delete('doctor_schedules');

      $this->db->where('id', $id);
      return $this->db->delete('doctors');
    }
    return true;
  }
}
