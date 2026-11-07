<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class CI_Output {
	public $final_output = '';
	public $headers = array();
	public $mime_types = array();
	public $enable_profiler = FALSE;
	public $parse_exec_vars = TRUE;

	public function __construct() {

	}

	public function set_output($output) {
		$this->final_output = $output;
		return $this;
	}

	public function set_content_type($mime_type, $charset = NULL) {
		if (strpos($mime_type, '/') === FALSE) {
			$mime_type = 'application/json';
		}
		$this->set_header('Content-Type: ' . $mime_type . ($charset ? '; charset=' . $charset : ''));
		return $this;
	}

	public function set_header($header, $replace = TRUE) {
		$this->headers[] = array($header, $replace);
		return $this;
	}

	public function _display($output = '') {
		if ($output === '') {
			$output = $this->final_output;
		}

		foreach ($this->headers as $header) {
			header($header[0], $header[1]);
		}

		echo $output;
	}
}
