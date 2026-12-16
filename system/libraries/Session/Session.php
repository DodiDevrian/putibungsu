<?php
defined('BASEPATH') OR exit('No direct script access allowed');

#[\AllowDynamicProperties]
class CI_Session {

	public function __construct() {
		if (!isset($_SESSION)) {
			$_SESSION = array();
		}
		if (session_status() === PHP_SESSION_NONE && !is_cli() && !headers_sent()) {
			$save_path = session_save_path();
			if ($save_path !== '' && strpos($save_path, ';') === FALSE && (!is_dir($save_path) || !is_writable($save_path))) {
				$fallback_tmp = sys_get_temp_dir();
				if (is_dir($fallback_tmp) && is_writable($fallback_tmp)) {
					@session_save_path($fallback_tmp);
				}
			}
			@session_start();
		}
		$this->_age_flashdata();
	}

	public function userdata($key = NULL) {
		if ($key === NULL) {
			return $_SESSION;
		}
		return isset($_SESSION[$key]) ? $_SESSION[$key] : NULL;
	}

	public function set_userdata($data, $value = NULL) {
		if (is_array($data)) {
			foreach ($data as $key => $val) {
				$_SESSION[$key] = $val;
			}
		} else {
			$_SESSION[$data] = $value;
		}
	}

	public function unset_userdata($key) {
		if (is_array($key)) {
			foreach ($key as $k) {
				unset($_SESSION[$k]);
			}
		} else {
			unset($_SESSION[$key]);
		}
	}

	public function set_flashdata($data, $value = NULL) {
		if (is_array($data)) {
			foreach ($data as $key => $val) {
				$this->set_flashdata($key, $val);
			}
			return;
		}
		$_SESSION['__ci_flashdata'][$data] = 'new';
		$_SESSION[$data] = $value;
	}

	public function flashdata($key = NULL) {
		if ($key === NULL) {
			$flash = array();
			if (isset($_SESSION['__ci_flashdata'])) {
				foreach (array_keys($_SESSION['__ci_flashdata']) as $k) {
					$flash[$k] = isset($_SESSION[$k]) ? $_SESSION[$k] : NULL;
				}
			}
			return $flash;
		}
		return isset($_SESSION[$key]) ? $_SESSION[$key] : NULL;
	}

	protected function _age_flashdata() {
		if (isset($_SESSION['__ci_flashdata'])) {
			foreach ($_SESSION['__ci_flashdata'] as $key => &$state) {
				if ($state === 'old') {
					unset($_SESSION[$key], $_SESSION['__ci_flashdata'][$key]);
				} else {
					$state = 'old';
				}
			}
			if (empty($_SESSION['__ci_flashdata'])) {
				unset($_SESSION['__ci_flashdata']);
			}
		}
	}

	public function sess_destroy() {
		@session_destroy();
	}
}
