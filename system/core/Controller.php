<?php
defined('BASEPATH') OR exit('No direct script access allowed');

#[\AllowDynamicProperties]
class CI_Controller {
	private static $instance;

	public function __construct() {
		self::$instance =& $this;

		foreach (is_loaded() as $var => $class) {
			$this->$var =& load_class($class, 'core');
		}

		$this->load =& load_class('Loader', 'core');
		$this->load->helper('url');
	}

	public static function &get_instance() {
		return self::$instance;
	}
}
