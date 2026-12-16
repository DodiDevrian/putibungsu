<?php
/**
 * CodeIgniter 3 Front Controller
 * RSIA PUTI BUNGSU Application Entry Point
 */

date_default_timezone_set('Asia/Jakarta');

// Load .env file from project root if present (supports Ubuntu Server / VPS / Docker configuration)
$env_file = __DIR__ . '/.env';
if (is_file($env_file) && is_readable($env_file)) {
	$env_lines = file($env_file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
	if (is_array($env_lines)) {
		foreach ($env_lines as $env_line) {
			$env_line = trim($env_line);
			if ($env_line === '' || $env_line[0] === '#' || strpos($env_line, '=') === FALSE) {
				continue;
			}
			list($env_key, $env_val) = explode('=', $env_line, 2);
			$env_key = trim($env_key);
			$env_val = trim($env_val);
			if ($env_val !== '' && (($env_val[0] === '"' && substr($env_val, -1) === '"') || ($env_val[0] === "'" && substr($env_val, -1) === "'"))) {
				$env_val = substr($env_val, 1, -1);
			}
			if ($env_key !== '' && getenv($env_key) === FALSE && !isset($_ENV[$env_key])) {
				putenv($env_key . '=' . $env_val);
				$_ENV[$env_key] = $env_val;
				$_SERVER[$env_key] = $env_val;
			}
		}
	}
}

$detected_env = getenv('CI_ENV') !== FALSE ? getenv('CI_ENV') : (isset($_SERVER['CI_ENV']) ? $_SERVER['CI_ENV'] : (isset($_ENV['CI_ENV']) ? $_ENV['CI_ENV'] : 'development'));
define('ENVIRONMENT', $detected_env);

switch (ENVIRONMENT) {
	case 'development':
		error_reporting(E_ALL & ~E_DEPRECATED & ~E_USER_DEPRECATED);
		ini_set('display_errors', 1);
		break;
	case 'testing':
	case 'production':
		ini_set('display_errors', 0);
		if (version_compare(PHP_VERSION, '5.3', '>=')) {
			error_reporting(E_ALL & ~E_NOTICE & ~E_DEPRECATED & ~E_STRICT & ~E_USER_NOTICE & ~E_USER_DEPRECATED);
		} else {
			error_reporting(E_ALL & ~E_NOTICE & ~E_STRICT & ~E_USER_NOTICE);
		}
		break;
	default:
		header('HTTP/1.1 503 Service Unavailable.', TRUE, 503);
		echo 'The application environment is not set correctly.';
		exit(1);
}

$system_path = 'system';
$application_folder = 'application';
$view_folder = '';

if (defined('STDIN')) {
	chdir(dirname(__FILE__));
}

if (($_temp = realpath($system_path)) !== FALSE) {
	$system_path = $_temp . DIRECTORY_SEPARATOR;
} else {
	$system_path = str_replace('\\', '/', $system_path) . '/';
}

if (!is_dir($system_path)) {
	header('HTTP/1.1 503 Service Unavailable.', TRUE, 503);
	echo 'Your system folder path does not appear to be set correctly. Please open index.php and correct this.';
	exit(3);
}

define('SELF', pathinfo(__FILE__, PATHINFO_BASENAME));
define('BASEPATH', str_replace('\\', '/', $system_path));
define('FCPATH', str_replace('\\', '/', dirname(__FILE__)) . '/');
define('SYSDIR', basename(BASEPATH));

if (is_dir($application_folder)) {
	if (($_temp = realpath($application_folder)) !== FALSE) {
		$application_folder = $_temp;
	}
	define('APPPATH', str_replace('\\', '/', $application_folder) . '/');
} else {
	if (!is_dir(BASEPATH . $application_folder . DIRECTORY_SEPARATOR)) {
		header('HTTP/1.1 503 Service Unavailable.', TRUE, 503);
		echo 'Your application folder path does not appear to be set correctly.';
		exit(3);
	}
	define('APPPATH', str_replace('\\', '/', BASEPATH . $application_folder) . '/');
}

if (!empty($view_folder) && is_dir($view_folder)) {
	if (($_temp = realpath($view_folder)) !== FALSE) {
		$view_folder = $_temp;
	}
	define('VIEWPATH', str_replace('\\', '/', $view_folder) . '/');
} else {
	if (!is_dir(APPPATH . 'views')) {
		header('HTTP/1.1 503 Service Unavailable.', TRUE, 503);
		echo 'Your view folder path does not appear to be set correctly.';
		exit(3);
	}
	define('VIEWPATH', APPPATH . 'views/');
}

require_once BASEPATH . 'core/CodeIgniter.php';
