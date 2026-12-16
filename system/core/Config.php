<?php
defined('BASEPATH') OR exit('No direct script access allowed');

#[\AllowDynamicProperties]
class CI_Config {
	public $config = array();
	public $is_loaded = array();
	public $_config_paths = array(APPPATH);

	public function __construct() {
		$this->config =& get_config();
	}

	public function item($item, $index = '') {
		if ($index == '') {
			return isset($this->config[$item]) ? $this->config[$item] : NULL;
		}
		return isset($this->config[$index][$item]) ? $this->config[$index][$item] : NULL;
	}

	public function set_item($item, $value) {
		$this->config[$item] = $value;
	}

	public function slash_item($item) {
		if (!isset($this->config[$item])) {
			return NULL;
		}
		return rtrim($this->config[$item], '/') . '/';
	}

	public function base_url($uri = '', $protocol = NULL) {
		$base_url = $this->slash_item('base_url');
		if (isset($protocol)) {
			$base_url = $protocol . substr($base_url, strpos($base_url, '://'));
		}
		return $base_url . ltrim($this->_uri_string($uri), '/');
	}

	public function site_url($uri = '', $protocol = NULL) {
		$index_page = $this->item('index_page');
		$base_url = $this->slash_item('base_url');
		if ($index_page !== '') {
			$base_url .= $index_page . '/';
		}
		return $base_url . ltrim($this->_uri_string($uri), '/');
	}

	protected function _uri_string($uri) {
		if (is_array($uri)) {
			return implode('/', $uri);
		}
		return trim((string)$uri, '/');
	}
}
