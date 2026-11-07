<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class CI_Hooks {
	public $enabled = FALSE;
	public $hooks = array();
	protected $_in_progress = FALSE;

	public function __construct() {

	}

	public function call_hook($which = '') {
		return TRUE;
	}
}
