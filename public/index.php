<?php
/**
 * Front Controller - Target Locking Studies
 * Classic CodeIgniter style bootstrap (simplified for demonstration)
 * Compatible with CI3-era structure
 */

define('ENVIRONMENT', isset($_SERVER['CI_ENV']) ? $_SERVER['CI_ENV'] : 'development');

switch (ENVIRONMENT) {
    case 'development':
        error_reporting(-1);
        ini_set('display_errors', 1);
        break;
    default:
        error_reporting(E_ALL & ~E_NOTICE & ~E_DEPRECATED & ~E_STRICT);
        ini_set('display_errors', 0);
}

$system_path = '../system';          // would point to real CI system
$application_folder = '../application';
$view_folder = '';

define('BASEPATH', realpath($system_path) . '/');
define('APPPATH', realpath($application_folder) . '/');
define('FCPATH', dirname(__FILE__) . '/');
define('SELF', pathinfo(__FILE__, PATHINFO_BASENAME));

// Minimal router for this demo project (no full CI core required for preview)
require_once APPPATH . 'config/routes.php';
require_once APPPATH . 'helpers/url_helper.php';
require_once APPPATH . 'helpers/html_helper.php';

// Simple front-controller logic
$uri = isset($_SERVER['PATH_INFO']) ? trim($_SERVER['PATH_INFO'], '/') : '';
$uri = $uri ?: (isset($_GET['url']) ? trim($_GET['url'], '/') : '');

$segments = $uri ? explode('/', $uri) : array();
$controller = !empty($segments[0]) ? ucfirst($segments[0]) : 'Home';
$method     = !empty($segments[1]) ? $segments[1] : 'index';
$params     = array_slice($segments, 2);

$controller_file = APPPATH . 'controllers/' . $controller . '.php';

if (!file_exists($controller_file)) {
    $controller = 'Home';
    $method = 'index';
    $controller_file = APPPATH . 'controllers/Home.php';
}

require_once $controller_file;

if (!class_exists($controller)) {
    die('Controller class not found');
}

$CI = new $controller();

if (!method_exists($CI, $method) || strpos($method, '_') === 0) {
    $method = 'index';
}

call_user_func_array(array($CI, $method), $params);
