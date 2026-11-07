<?php
defined('BASEPATH') OR exit('No direct script access allowed');

if (!function_exists('heading')) {
	function heading($data = '', $h = '1', $attributes = '') {
		return '<h' . $h . ' ' . $attributes . '>' . $data . '</h' . $h . '>';
	}
}
