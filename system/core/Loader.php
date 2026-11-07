<?php
defined('BASEPATH') OR exit('No direct script access allowed');

#[\AllowDynamicProperties]
class CI_Loader {
	protected $_ci_classes = array();
	protected $_ci_models = array();
	protected $_ci_helpers = array();

	public function __construct() {
		// Autoload default config items
		$this->autoloader();
	}

	public function __get($key) {
		$CI =& get_instance();
		return isset($CI->$key) ? $CI->$key : NULL;
	}

	public function autoloader() {
		if (file_exists(APPPATH . 'config/autoload.php')) {
			require(APPPATH . 'config/autoload.php');
			if (isset($autoload['helper'])) {
				$this->helper($autoload['helper']);
			}
			if (isset($autoload['libraries'])) {
				$this->library($autoload['libraries']);
			}
			if (isset($autoload['model'])) {
				$this->model($autoload['model']);
			}
		}
	}

	public function view($view, $vars = array(), $return = FALSE) {
		$file = APPPATH . 'views/' . $view . '.php';
		if (!file_exists($file)) {
			show_error('Unable to load the requested file: views/' . $view . '.php');
		}

		if (is_array($vars)) {
			extract($vars);
		}

		ob_start();
		include($file);
		$buffer = ob_get_contents();
		ob_end_clean();

		if ($return === TRUE) {
			return $buffer;
		}

		echo $buffer;
		return $buffer;
	}

	public function model($model, $name = '', $db_conn = FALSE) {
		if (empty($model)) {
			return $this;
		}

		if (is_array($model)) {
			foreach ($model as $b) {
				$this->model($b);
			}
			return $this;
		}

		$path = APPPATH . 'models/' . $model . '.php';
		if (file_exists($path)) {
			require_once($path);
			$CI =& get_instance();
			$model_class = str_replace('.php', '', basename($model));
			if (!isset($CI->$model_class)) {
				$CI->$model_class = new $model_class();
			}
		}
		return $this;
	}

	public function helper($helpers = array()) {
		if (!is_array($helpers)) {
			$helpers = array($helpers);
		}

		foreach ($helpers as $helper) {
			$helper_file = str_replace('_helper', '', $helper) . '_helper.php';
			foreach (array(APPPATH, BASEPATH) as $path) {
				if (file_exists($path . 'helpers/' . $helper_file)) {
					require_once($path . 'helpers/' . $helper_file);
					break;
				}
			}
		}
		return $this;
	}

	public function library($library = '', $params = NULL, $object_name = NULL) {
		if (empty($library)) {
			return $this;
		}

		if (is_array($library)) {
			foreach ($library as $class) {
				$this->library($class, $params);
			}
			return $this;
		}

		$class = str_replace('.php', '', strtolower(basename($library)));

		if ($class === 'database') {
			require_once(BASEPATH . 'database/DB.php');
			$CI =& get_instance();
			$CI->db = @DB();
			return $this;
		}

		if ($class === 'session') {
			require_once(BASEPATH . 'libraries/Session/Session.php');
			$CI =& get_instance();
			$CI->session = new CI_Session();
			return $this;
		}

		if ($class === 'form_validation') {
			require_once(BASEPATH . 'libraries/Form_validation.php');
			$CI =& get_instance();
			$CI->form_validation = new CI_Form_validation();
			return $this;
		}

		$class_name = ucfirst($class);
		foreach (array(APPPATH, BASEPATH) as $path) {
			if (file_exists($path . 'libraries/' . $class_name . '.php')) {
				require_once($path . 'libraries/' . $class_name . '.php');
				$CI =& get_instance();
				$CI->$class = new $class_name($params);
				break;
			}
		}
		return $this;
	}
}
