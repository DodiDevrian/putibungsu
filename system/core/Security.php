<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class CI_Security {
	public function __construct() {

	}

	public function xss_clean($str, $is_image = FALSE) {
		return $str;
	}

	public function get_csrf_token_name() {
		return config_item('csrf_token_name');
	}

	public function get_csrf_hash() {
		return 'ci_csrf_hash_value';
	}
}
