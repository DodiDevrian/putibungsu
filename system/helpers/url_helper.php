<?php
defined('BASEPATH') OR exit('No direct script access allowed');

if (!function_exists('site_url')) {
	function site_url($uri = '', $protocol = NULL) {
		return get_instance()->config->site_url($uri, $protocol);
	}
}

if (!function_exists('base_url')) {
	function base_url($uri = '', $protocol = NULL) {
		return get_instance()->config->base_url($uri, $protocol);
	}
}

if (!function_exists('current_url')) {
	function current_url() {
		$CI =& get_instance();
		return $CI->config->site_url($CI->uri->uri_string());
	}
}

if (!function_exists('redirect')) {
	function redirect($uri = '', $method = 'auto', $code = NULL) {
		if (!preg_match('#^(\w+:)?//#i', $uri)) {
			$uri = site_url($uri);
		}
		header('Location: ' . $uri, TRUE, $code ? $code : 302);
		exit;
	}
}

if (!function_exists('url_title')) {
	function url_title($str, $separator = '-', $lowercase = FALSE) {
		$q_separator = preg_quote($separator, '#');
		$trans = array(
			'&.+?;'                => '',
			'[^\w\d _-]'           => '',
			'\s+'                  => $separator,
			'('.$q_separator.')+'  => $separator
		);
		$str = strip_tags((string)$str);
		foreach ($trans as $key => $val) {
			$str = preg_replace('#'.$key.'#i', $val, $str);
		}
		if ($lowercase === TRUE) {
			$str = strtolower($str);
		}
		return trim(trim($str, $separator));
	}
}
