<?php
defined('BASEPATH') OR exit('No direct script access allowed');

#[\AllowDynamicProperties]
class CI_Input {
	protected $_post_args = array();

	public function __construct() {
		$this->_post_args = $_POST;
	}

	public function post($index = NULL, $xss_clean = NULL) {
		if ($index === NULL) {
			return $this->_post_args;
		}
		return isset($this->_post_args[$index]) ? $this->_post_args[$index] : NULL;
	}

	public function get($index = NULL, $xss_clean = NULL) {
		if ($index === NULL) {
			return $_GET;
		}
		return isset($_GET[$index]) ? $_GET[$index] : NULL;
	}

	public function server($index = NULL) {
		if ($index === NULL) {
			return $_SERVER;
		}
		return isset($_SERVER[$index]) ? $_SERVER[$index] : NULL;
	}

	public function is_ajax_request() {
		return (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest');
	}
}
