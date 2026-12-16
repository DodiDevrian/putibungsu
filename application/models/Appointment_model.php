<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Appointment_model extends CI_Model {

    private $table = 'appointments';

    public function __construct() {
        parent::__construct();
    }

    private function _is_db_ready() {
        return ($this->db && $this->db->conn_id);
    }

    /**
     * Get all appointments with optional status filter
     */
    public function get_all($status = null) {
        if (!$this->_is_db_ready()) {
            return array();
        }
        $this->db->select('*');
        $this->db->from($this->table);
        if (!empty($status) && $status !== 'all') {
            $this->db->where('status', $status);
        }
        $this->db->order_by('created_at', 'DESC');
        $query = $this->db->get();
        return $query ? $query->result_array() : array();
    }

    /**
     * Get appointment by ID
     */
    public function get_by_id($id) {
        if (!$this->_is_db_ready()) {
            return array();
        }
        $this->db->where('id', $id);
        $query = $this->db->get($this->table);
        return $query ? $query->row_array() : array();
    }

    /**
     * Insert new appointment
     */
    public function insert($data) {
        if (!$this->_is_db_ready()) {
            return false;
        }
        $data['created_at'] = date('Y-m-d H:i:s');
        return $this->db->insert($this->table, $data);
    }

    /**
     * Update appointment status
     */
    public function update_status($id, $status) {
        if (!$this->_is_db_ready()) {
            return false;
        }
        $this->db->where('id', $id);
        return $this->db->update($this->table, ['status' => $status]);
    }

    /**
     * Delete appointment
     */
    public function delete($id) {
        if (!$this->_is_db_ready()) {
            return false;
        }
        $this->db->where('id', $id);
        return $this->db->delete($this->table);
    }

    /**
     * Get appointment stats
     */
    public function get_stats() {
        if (!$this->_is_db_ready()) {
            return [
                'total' => 0,
                'pending' => 0,
                'confirmed' => 0,
                'completed' => 0,
            ];
        }
        return [
            'total' => $this->db->count_all($this->table),
            'pending' => $this->db->where('status', 'pending')->count_all_results($this->table),
            'confirmed' => $this->db->where('status', 'confirmed')->count_all_results($this->table),
            'completed' => $this->db->where('status', 'completed')->count_all_results($this->table),
        ];
    }
}
