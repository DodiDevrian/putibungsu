<?php
defined('BASEPATH') OR exit('No direct script access allowed');

#[\AllowDynamicProperties]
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
			$this->uri_string = trim((string)$_SERVER['argv'][1], '/');
			return;
		}

		$uri = isset($_SERVER['REQUEST_URI']) ? (string)$_SERVER['REQUEST_URI'] : '';
		$script = isset($_SERVER['SCRIPT_NAME']) ? str_replace('\\', '/', (string)$_SERVER['SCRIPT_NAME']) : '';
		$parsed_path = parse_url($uri, PHP_URL_PATH);
		$path = is_string($parsed_path) ? rawurldecode($parsed_path) : '';

		// Strip full script path first (e.g. /index.php/fasilitas or /putibungsu/index.php/fasilitas)
		if ($script !== '' && strpos($path, $script) === 0) {
			$path = (string)substr($path, strlen($script));
		} else {
			$base = rtrim(str_replace('\\', '/', dirname($script)), '/');
			if ($base !== '' && strpos($path, $base) === 0) {
				$path = (string)substr($path, strlen($base));
			}
		}

		$trimmed = trim($path, '/');
		if ($trimmed === 'index.php') {
			$trimmed = '';
		} elseif (strpos($trimmed, 'index.php/') === 0) {
			$trimmed = trim((string)substr($trimmed, strlen('index.php/')), '/');
		}

		$this->uri_string = $trimmed;
	}

	protected function _explode_segments() {
		if ($this->uri_string === '') {
			return;
		}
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
