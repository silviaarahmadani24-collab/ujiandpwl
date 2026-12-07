<?php
require_once __DIR__ . '/config/autoload.php';
require_once __DIR__ . '/config/route.php';
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/helper/url_helper.php';

$url = $_GET['url'] ?? $route['default_controller'] . '/' . $route['default_method'];
//if ($url == '') {
//$url = $route['default_controller'] . '/index';
//}
//
$url = trim($url, '/');
$segment = explode('/', $url);
//$controller = $segment[0] ?? $route['default_controller'];
//$method = $segment[1] ?? 'index';
$controller = $segment[0];
$method = $segment[1] ?? 'index';
$parameter = $segment[2] ?? null;

//$controllername = ucfirst($controller);
$controllername = ucfirst($segment[0]);
$controllerfile = 'controller/' . $controllername . '.php';
//if (file_exists($controllerfile)) {
//    require_once $controllerfile;
//}
$objcontroller = new $controllername();
if (method_exists($objcontroller, $method)) {
    if ($parameter !== null) {
        $objcontroller->$method($parameter);
    } else {
        $objcontroller->$method();
    }
} else {
    echo "Method tidak ditemukan.";
}
//} else {
//    echo "Controller tidak ditemukan.";
//}