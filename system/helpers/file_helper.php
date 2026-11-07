<?php
defined('BASEPATH') OR exit('No direct script access allowed');

if (!function_exists('read_file')) {
	function read_file($file) {
		return @file_get_contents($file);
	}
}
