<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
require 'conf/config.php';
$controllers = array('auth'=>'Authentication', 'device'=>'Dispenser');
$args = explode('/', rtrim($_REQUEST['request'], '/'));
if (array_key_exists(0, $args) && !is_numeric($args[0])) {
    $requestName = $args[0];
}
if (array_key_exists($requestName, $controllers)) {
    $requestName = $controllers[$requestName];
}
$controllerFileName = CONTROLLER_DIR.ucfirst($requestName)."Controller.php";
$API = null;

if (file_exists(trim($controllerFileName))) {
    require_once (trim($controllerFileName));

    // Requests from the same server don't have a HTTP_ORIGIN header
    if (!array_key_exists('HTTP_ORIGIN', $_SERVER)) {
        $_SERVER['HTTP_ORIGIN'] = $_SERVER['SERVER_NAME'];
    }
    try {
        $className = ucwords($requestName).'Controller';
        $API = new $className(trim($_REQUEST['request']), trim($_SERVER['HTTP_ORIGIN']));
        echo $API->processAPI();
    } catch (Exception $e) {
        //echo 'call process API error';
        $API->logApiCall(0, $e->getMessage());
        header("HTTP/1.1 400  process API error");
        echo json_encode(Array('error' => $e->getMessage()));
    }
} else {
    header("HTTP/1.1 404  Url not found");
    echo json_encode(Array('Code'=>404, 'Message'=>'Invalid URI'));
}
?>
