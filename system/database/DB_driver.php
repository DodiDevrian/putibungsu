<?php
defined('BASEPATH') OR exit('No direct script access allowed');

abstract class CI_DB_driver {
	public $dsn;
	public $hostname;
	public $username;
	public $password;
	public $database;
	public $dbdriver = 'mysqli';
	public $conn_id = FALSE;
	public $result_id = FALSE;

	public function __construct($params) {
		if (is_array($params)) {
			foreach ($params as $key => $val) {
				$this->$key = $val;
			}
		}
	}

	abstract public function db_connect($persistent = FALSE);
}
