<?php
defined('BASEPATH') OR exit('No direct script access allowed');

if (!function_exists('xss_clean')) {
	function xss_clean($str, $is_image = FALSE) {
		return $str;
	}
}
