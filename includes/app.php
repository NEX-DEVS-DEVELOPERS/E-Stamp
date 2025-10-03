<?php

/**
 * E-Stamp Online - Main Application File
 */

// Composer autoloader for vendor packages
require_once __DIR__ . '/../vendor/autoload.php';

// Custom autoloader for Estamp namespace
spl_autoload_register(function ($class) {
    $prefix = 'Estamp\\';
    $base_dir = __DIR__ . '/../src/';
    
    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) !== 0) {
        return;
    }
    
    $relative_class = substr($class, $len);
    $file = $base_dir . str_replace('\\', '/', $relative_class) . '.php';
    
    if (file_exists($file)) {
        require $file;
    }
});

// Load configuration
require_once __DIR__ . '/../config/database.php';

// Helper functions
function sanitize($input) {
    return htmlspecialchars(strip_tags(trim($input)), ENT_QUOTES, 'UTF-8');
}

function redirect($url) {
    header("Location: $url");
    exit();
}

function isLoggedIn() {
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

function getCurrentUser() {
    if (!isLoggedIn()) {
        return null;
    }
    
    try {
        $auth = new \Estamp\Auth\DatabaseAuth();
        return $auth->getUserById($_SESSION['user_id']);
    } catch (Exception $e) {
        // Fallback to session data if auth fails
        return [
            'id' => $_SESSION['user_id'],
            'username' => $_SESSION['username'] ?? 'user',
            'fullname' => $_SESSION['fullname'] ?? 'User',
            'email' => $_SESSION['email'] ?? 'user@example.com'
        ];
    }
}

function hasRole($role) {
    // Since we simplified the system, only 'admin' role exists (username 'admin')
    // All other users have the same permissions
    if ($role === 'admin') {
        $user = getCurrentUser();
        return $user && $user['username'] === 'admin';
    }
    // For any other role, return true if user is logged in
    return isLoggedIn();
}

// Handle routing
global $controller, $action, $id;

// Debug: Add some debugging (commented out for production)
// if ($_ENV['APP_DEBUG'] === 'true') {
//     error_log("Controller: $controller, Action: $action, ID: $id");
// }

$controllerFile = __DIR__ . "/../src/Controllers/" . ucfirst($controller) . "Controller.php";

if (file_exists($controllerFile)) {
    require_once $controllerFile;
    $controllerClass = "Estamp\\Controllers\\" . ucfirst($controller) . "Controller";
    
    if (class_exists($controllerClass)) {
        $controllerInstance = new $controllerClass();
        
        if (method_exists($controllerInstance, $action)) {
            $controllerInstance->$action($id);
        } else {
            // Method not found
            // if ($_ENV['APP_DEBUG'] === 'true') {
            //     error_log("Method not found: $action in $controllerClass");
            // }
            http_response_code(404);
            include __DIR__ . '/../templates/404.php';
        }
    } else {
        // Controller class not found
        // if ($_ENV['APP_DEBUG'] === 'true') {
        //     error_log("Controller class not found: $controllerClass");
        // }
        http_response_code(404);
        include __DIR__ . '/../templates/404.php';
    }
} else {
    // Controller file not found
    // if ($_ENV['APP_DEBUG'] === 'true') {
    //     error_log("Controller file not found: $controllerFile");
    // }
    http_response_code(404);
    include __DIR__ . '/../templates/404.php';
}
