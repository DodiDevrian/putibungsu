<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class CI_Lang {
	public $language = array();
	public $is_loaded = array();

	public function __construct() {

	}

	public function load($langfile, $idiom = '', $return = FALSE, $add_suffix = TRUE, $alt_path = '') {
		return array();
	}

	public function line($line, $log_errors = TRUE) {
		return isset($this->language[$line]) ? $this->language[$line] : FALSE;
	}
}
