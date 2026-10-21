<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$route['default_controller'] = 'Home';
$route['404_override'] = 'Error404';
$route['translate_uri_dashes'] = FALSE;

$route['sitemap\.xml'] = 'sitemap';

$route["modules/(:any)"] = "modules/single/$1";
$route["^(en|az|ru)/modules/(:any)"] = "modules/single/$2";
$route["^(en|az|ru)/modules$"] = "modules";

$route['^en/(.+)$'] = "$1";
$route['^en$'] = $route['default_controller'];

$route['^az/(.+)$'] = "$1";
$route['^az$'] = $route['default_controller'];

$route['^ru/(.+)$'] = "$1";
$route['^ru$'] = $route['default_controller'];
