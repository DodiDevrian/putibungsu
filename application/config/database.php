<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$active_group = 'default';
$query_builder = TRUE;

if (!function_exists('_pb_env')) {
	function _pb_env($key, $default = NULL) {
		$val = getenv($key);
		if ($val !== FALSE) {
			return $val;
		}
		if (isset($_ENV[$key])) {
			return $_ENV[$key];
		}
		if (isset($_SERVER[$key])) {
			return $_SERVER[$key];
		}
		return $default;
	}
}

$is_docker = is_file('/.dockerenv');

$db['default'] = array(
	'dsn'	=> '',
	'hostname' => _pb_env('DB_HOST', $is_docker ? 'mysql' : 'localhost'),
	'port'     => (int)_pb_env('DB_PORT', 3306),
	'username' => _pb_env('DB_USER', 'root'),
	'password' => _pb_env('DB_PASS', $is_docker ? 'root123' : ''),
	'database' => _pb_env('DB_NAME', 'db_putibungsu'),
	'dbdriver' => 'mysqli',
	'dbprefix' => '',
	'pconnect' => FALSE,
	'db_debug' => (ENVIRONMENT !== 'production'),
	'cache_on' => FALSE,
	'cachedir' => '',
	'char_set' => 'utf8mb4',
	'dbcollat' => 'utf8mb4_unicode_ci',
	'swap_pre' => '',
	'encrypt' => FALSE,
	'compress' => FALSE,
	'stricton' => FALSE,
	'failover' => array(),
	'save_queries' => TRUE
);
