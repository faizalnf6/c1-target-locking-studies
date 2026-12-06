<?php
defined('BASEPATH') OR define('BASEPATH', true);

/*
|--------------------------------------------------------------------------
| Routes - Target Locking Studies
|--------------------------------------------------------------------------
|
| Classic CI3 style routes configuration
|
*/

$route['default_controller'] = 'home';
$route['404_override'] = '';
$route['translate_uri_dashes'] = FALSE;

// Custom routes
$route['studies'] = 'studies/index';
$route['studies/category/(:any)'] = 'studies/category/$1';
$route['studies/view/(:num)'] = 'studies/view/$1';
$route['about'] = 'home/about';
