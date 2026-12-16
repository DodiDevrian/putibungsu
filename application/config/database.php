<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$active_group = 'default';
$query_builder = TRUE;

$is_windows = (stripos(PHP_OS, 'WIN') === 0);

$db['default'] = array(
	'dsn'	=> '',
	'hostname' => getenv('DB_HOST') ? getenv('DB_HOST') : ($is_windows ? 'localhost' : 'mysql'),
	'username' => getenv('DB_USER') ? getenv('DB_USER') : 'root',
	'password' => getenv('DB_PASS') !== false ? getenv('DB_PASS') : ($is_windows ? '' : 'root123'),
	'database' => getenv('DB_NAME') ? getenv('DB_NAME') : 'db_putibungsu',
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
