<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class CI_Form_validation {
	protected $_field_data = array();
	protected $_error_array = array();

	public function __construct() {

	}

	public function set_rules($field, $label = '', $rules = '') {
		$this->_field_data[$field] = array(
			'field' => $field,
			'label' => $label,
			'rules' => $rules
		);
		return $this;
	}

	public function run($group = '') {
		$CI =& get_instance();
		foreach ($this->_field_data as $field => $data) {
			$val = $CI->input->post($field);
			if (strpos($data['rules'], 'required') !== FALSE && (empty($val) && $val !== '0')) {
				$this->_error_array[$field] = "Field {$data['label']} Wajib diisi.";
			}
		}
		return empty($this->_error_array);
	}

	public function error_string($prefix = '<p>', $suffix = '</p>') {
		if (empty($this->_error_array)) {
			return '';
		}
		$str = '';
		foreach ($this->_error_array as $val) {
			$str .= $prefix . $val . $suffix;
		}
		return $str;
	}
}

function validation_errors($prefix = '<p>', $suffix = '</p>') {
	if (FALSE === ($OBJ =& _get_validation_object())) {
		return '';
	}
	return $OBJ->error_string($prefix, $suffix);
}

function &_get_validation_object() {
	$CI =& get_instance();
	return $CI->form_validation;
}
