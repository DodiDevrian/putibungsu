<?php
defined('BASEPATH') OR exit('No direct script access allowed');

const CI_VERSION = '3.1.13';

require_once(BASEPATH . 'core/Common.php');

if (file_exists(APPPATH . 'config/' . ENVIRONMENT . '/constants.php')) {
	require_once(APPPATH . 'config/' . ENVIRONMENT . '/constants.php');
} elseif (file_exists(APPPATH . 'config/constants.php')) {
	require_once(APPPATH . 'config/constants.php');
}

$routing = NULL;

$BM =& load_class('Benchmark', 'core');
$BM->mark('total_execution_time_start');
$BM->mark('loading_time_base_start');

$EXT =& load_class('Hooks', 'core');
$CFG =& load_class('Config', 'core');

$UNI =& load_class('Utf8', 'core');
$URI =& load_class('URI', 'core');
$RTR =& load_class('Router', 'core', $routing);
$OUT =& load_class('Output', 'core');

if ($CFG->item('compress_output') === TRUE) {
	$OUT->set_header('Content-Encoding: gzip');
}

$IN  =& load_class('Input', 'core');
$SEC =& load_class('Security', 'core');
$LANG =& load_class('Lang', 'core');

require_once(BASEPATH . 'core/Controller.php');
require_once(BASEPATH . 'core/Model.php');

function &get_instance() {
	return CI_Controller::get_instance();
}

$class = $RTR->class;
$method = $RTR->method;

$file = APPPATH . 'controllers/' . $class . '.php';

if (!file_exists($file)) {
	show_error('Unable to load controller: ' . $class);
}

require_once($file);

if (!class_exists($class, FALSE) OR $method[0] === '_') {
	show_404($class . '/' . $method);
}

$CI = new $class();

$params = !empty($RTR->params) ? $RTR->params : array();

if (method_exists($CI, $method)) {
	call_user_func_array(array($CI, $method), $params);
} else {
	show_404($class . '/' . $method);
}

$OUT->_display();
