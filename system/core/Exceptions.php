<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class CI_Exceptions {
	public function __construct() {

	}

	public function show_error($heading, $message, $template = 'error_general', $status_code = 500) {
		set_status_header($status_code);
		echo "<h1>{$heading}</h1><p>{$message}</p>";
		exit(1);
	}

	public function show_404($page = '', $log_error = TRUE) {
		set_status_header(404);
		echo "<h1>404 Page Not Found</h1>";
		exit(4);
	}
}
