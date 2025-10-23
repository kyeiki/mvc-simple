<?php
// Entry Point Application

// Define path constants
define('ROOT_PATH', __DIR__);
define('APP_PATH', ROOT_PATH . '/app');
define('CONTROLLERS_PATH', ROOT_PATH . '/controllers');
define('MODELS_PATH', ROOT_PATH . '/models');
define('VIEWS_PATH', ROOT_PATH . '/views');
define('CONFIG_PATH', ROOT_PATH . '/config');

// Load configuration
require_once CONFIG_PATH . '/database.php';

// Simple routing
$request = $_GET['url'] ?? 'home';
$request = rtrim($request, '/');
$request = explode('/', $request);

// Determine controller and method
$controllerName = ucfirst($request[0]) . 'Controller';
$methodName = $request[1] ?? 'index';

// Check if controller exists
$controllerFile = CONTROLLERS_PATH . '/' . $controllerName . '.php';
if (file_exists($controllerFile)) {
    require_once $controllerFile;
    
    // Instantiate controller
    $controller = new $controllerName();
    
    // Check if method exists
    if (method_exists($controller, $methodName)) {
        // Call method with parameters
        $params = array_slice($request, 2);
        call_user_func_array([$controller, $methodName], $params);
    } else {
        // Method not found
        echo "Method $methodName not found in $controllerName";
    }
} else {
    // Controller not found
    echo "Controller $controllerName not found";
}