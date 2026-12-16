<?php
defined('BASEPATH') OR exit('No direct script access allowed');

require_once(BASEPATH . 'database/drivers/mysqli/mysqli_result.php');

#[\AllowDynamicProperties]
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
			$port = !empty($this->port) ? (int)$this->port : 3306;
			$this->conn_id = @mysqli_connect($this->hostname, $this->username, $this->password, $this->database, $port);
			if ($this->conn_id) {
				@mysqli_set_charset($this->conn_id, !empty($this->char_set) ? $this->char_set : 'utf8mb4');
				// Ensure MySQL 8.0 strict defaults on Ubuntu (ONLY_FULL_GROUP_BY / zero dates) don't break CI3 queries
				@mysqli_query($this->conn_id, "SET SESSION sql_mode = REPLACE(REPLACE(REPLACE(@@sql_mode, 'ONLY_FULL_GROUP_BY', ''), 'NO_ZERO_IN_DATE', ''), 'NO_ZERO_DATE', '')");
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
