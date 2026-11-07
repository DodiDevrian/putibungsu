<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class CI_URI {
	public $keyval = array();
	public $uri_string = '';
	public $segments = array();
	public $rsegments = array();

	public function __construct() {
		$this->_fetch_uri_string();
		$this->_explode_segments();
	}

	protected function _fetch_uri_string() {
		if (is_cli() && isset($_SERVER['argv'][1])) {
			$this->uri_string = trim($_SERVER['argv'][1], '/');
			return;
		}

		$uri = isset($_SERVER['REQUEST_URI']) ? $_SERVER['REQUEST_URI'] : '';
		$script = isset($_SERVER['SCRIPT_NAME']) ? $_SERVER['SCRIPT_NAME'] : '';
		$path = parse_url($uri, PHP_URL_PATH);

		$base = dirname($script);
		if ($base !== '/' && $base !== '\\' && strpos($path, $base) === 0) {
			$path = substr($path, strlen($base));
		}

		$this->uri_string = trim($path, '/');
	}

	protected function _explode_segments() {
		$segments = explode('/', $this->uri_string);
		$i = 1;
		foreach ($segments as $val) {
			$val = trim($val);
			if ($val !== '') {
				$this->segments[$i] = $val;
				$i++;
			}
		}
	}

	public function segment($n, $no_result = NULL) {
		return isset($this->segments[$n]) ? $this->segments[$n] : $no_result;
	}

	public function rsegment($n, $no_result = NULL) {
		return isset($this->rsegments[$n]) ? $this->rsegments[$n] : $no_result;
	}

	public function uri_to_assoc($n = 3, $default = array()) {
		return array();
	}

	public function uri_string() {
		return $this->uri_string;
	}
}
