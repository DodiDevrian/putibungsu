<?php
defined('BASEPATH') OR exit('No direct script access allowed');

require_once(BASEPATH . 'database/drivers/mysqli/mysqli_result.php');

class CI_DB_mysqli_driver extends CI_DB_query_builder {
	public $dbdriver = 'mysqli';

	public function __construct($params) {
		parent::__construct($params);
		$this->db_connect();
	}

	public function db_connect($persistent = FALSE) {
		if ($this->conn_id) {
			return $this->conn_id;
		}

		@mysqli_report(MYSQLI_REPORT_OFF);

		try {
			$this->conn_id = @mysqli_connect($this->hostname, $this->username, $this->password, $this->database);
			if ($this->conn_id) {
				@mysqli_set_charset($this->conn_id, 'utf8mb4');
			}
		} catch (Throwable $e) {
			$this->conn_id = FALSE;
		}
		
		return $this->conn_id;
	}

	public function query($sql) {
		if (!$this->conn_id) {
			$this->db_connect();
		}
		if (!$this->conn_id) {
			return FALSE;
		}

		try {
			$result = @mysqli_query($this->conn_id, $sql);
			if (is_bool($result)) {
				return $result;
			}
			return new CI_DB_mysqli_result($result);
		} catch (Throwable $e) {
			return FALSE;
		}
	}
}
