<?php
defined('BASEPATH') OR exit('No direct script access allowed');

#[\AllowDynamicProperties]
abstract class CI_DB_driver {
	public $dsn;
	public $hostname;
	public $port = 3306;
	public $username;
	public $password;
	public $database;
	public $dbdriver = 'mysqli';
	public $dbprefix = '';
	public $pconnect = FALSE;
	public $db_debug = FALSE;
	public $cache_on = FALSE;
	public $cachedir = '';
	public $char_set = 'utf8mb4';
	public $dbcollat = 'utf8mb4_unicode_ci';
	public $swap_pre = '';
	public $encrypt = FALSE;
	public $compress = FALSE;
	public $stricton = FALSE;
	public $failover = array();
	public $save_queries = TRUE;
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
