<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class CI_DB_mysqli_result {
	public $result_id;

	public function __construct($result_id) {
		$this->result_id = $result_id;
	}

	public function num_rows() {
		return $this->result_id ? mysqli_num_rows($this->result_id) : 0;
	}

	public function result_array() {
		$array = array();
		if ($this->result_id) {
			mysqli_data_seek($this->result_id, 0);
			while ($row = mysqli_fetch_assoc($this->result_id)) {
				$array[] = $row;
			}
		}
		return $array;
	}

	public function row_array() {
		$result = $this->result_array();
		return isset($result[0]) ? $result[0] : array();
	}
}
