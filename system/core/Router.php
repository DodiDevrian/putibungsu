<?php
defined('BASEPATH') OR exit('No direct script access allowed');

#[\AllowDynamicProperties]
class CI_Router {
	public $class = '';
	public $method = 'index';
	public $directory = '';
	public $routes = array();
	public $params = array();

	public function __construct($routing = NULL) {
		$this->_set_routing();
	}

	protected function _set_routing() {
		require(APPPATH . 'config/routes.php');
		$this->routes = $route;

		$uri = load_class('URI', 'core');
		$uri_string = $uri->uri_string();

		if (empty($uri_string)) {
			$this->class = isset($this->routes['default_controller']) ? $this->routes['default_controller'] : 'Home';
			$this->method = 'index';
			$this->params = array();
			return;
		}

		// 1. Check exact match in routes array first
		if (isset($this->routes[$uri_string])) {
			$route_target = $this->routes[$uri_string];
			$parts = explode('/', $route_target);
			$this->class = $parts[0];
			$this->method = isset($parts[1]) ? $parts[1] : 'index';
			$this->params = array_slice($parts, 2);
			return;
		}

		// 2. Check wildcard / regex routes
		foreach ($this->routes as $key => $val) {
			$key = str_replace(array(':any', ':num'), array('[^/]+', '[0-9]+'), $key);
			if (preg_match('#^' . $key . '$#', $uri_string, $matches)) {
				if (strpos($val, '$') !== FALSE && strpos($key, '(') !== FALSE) {
					$val = preg_replace('#^' . $key . '$#', $val, $uri_string);
				}
				$parts = explode('/', $val);
				$this->class = $parts[0];
				$this->method = isset($parts[1]) ? $parts[1] : 'index';
				$this->params = array_slice($parts, 2);
				return;
			}
		}

		// 3. Fallback segment matching
		$segment1 = $uri->segment(1);
		$segment2 = $uri->segment(2);

		if (file_exists(APPPATH . 'controllers/' . ucfirst($segment1) . '.php')) {
			$this->class = ucfirst($segment1);
			$this->method = $segment2 ? $segment2 : 'index';
			$this->params = array_slice(array_values($uri->segments), 2);
		} else {
			$this->class = isset($this->routes['default_controller']) ? $this->routes['default_controller'] : 'Home';
			$this->method = 'index';
			$this->params = array();
		}
	}
}
