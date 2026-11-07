<?php
defined('BASEPATH') OR exit('No direct script access allowed');

function &DB($params = '', $query_builder_override = NULL) {
	require_once(BASEPATH . 'database/DB_driver.php');
	require_once(BASEPATH . 'database/DB_query_builder.php');
	require_once(BASEPATH . 'database/drivers/mysqli/mysqli_driver.php');

	if (is_string($params) && $params === '') {
		require(APPPATH . 'config/database.php');
		$params = $db['default'];
	}

	$driver = 'CI_DB_mysqli_driver';
	$DB = new $driver($params);
	return $DB;
}
