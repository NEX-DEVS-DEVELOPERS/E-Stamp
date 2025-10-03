<?php

/**
 * E-Stamp Online - Main Entry Point
 * Digital Stamp Issuing System
 */

// Start session
session_start();

// Load environment variables
$envFile = __DIR__ . '/../config.env';
if (file_exists($envFile)) {
    $lines = file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        if (strpos($line, '=') !== false && substr($line, 0, 1) !== '#') {
            list($key, $value) = explode('=', $line, 2);
            $_ENV[trim($key)] = trim($value);
        }
    }
}

// Set default values if not in env
$_ENV['APP_DEBUG'] = $_ENV['APP_DEBUG'] ?? 'true';
$_ENV['APP_URL'] = $_ENV['APP_URL'] ?? 'http://localhost:8000';

// Error reporting based on environment
if ($_ENV['APP_DEBUG'] === 'true') {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
} else {
    error_reporting(0);
    ini_set('display_errors', 0);
}

// Simple routing
$request = $_SERVER['REQUEST_URI'] ?? '/';
$path = parse_url($request, PHP_URL_PATH) ?? '/';

// Remove leading slash and get segments
$segments = explode('/', trim($path, '/'));

// Default route
if (empty($segments[0]) || $segments[0] === 'index.php') {
    $segments = ['dashboard'];
}

// Route mapping
    $routeMap = [
        'home' => ['controller' => 'home', 'action' => 'index'],
        'main' => ['controller' => 'home', 'action' => 'index'],
        'login' => ['controller' => 'auth', 'action' => 'login'],
        'logout' => ['controller' => 'auth', 'action' => 'logout'],
        'dashboard' => ['controller' => 'home', 'action' => 'dashboard'],
        'profile' => ['controller' => 'home', 'action' => 'profile'],
        'profile/update-vendor' => ['controller' => 'home', 'action' => 'updateVendorInfo'],
        'stamp' => ['controller' => 'stamp', 'action' => 'issuance'],
        'stamp/issuance' => ['controller' => 'stamp', 'action' => 'issuance'],
        'stamp/confirmation' => ['controller' => 'stamp', 'action' => 'confirmation'],
        'stamp/save' => ['controller' => 'stamp', 'action' => 'saveStampIssuance'],
        'stamp/search' => ['controller' => 'stamp', 'action' => 'searchStamp'],
        'stamp/verify' => ['controller' => 'stamp', 'action' => 'verify'],
        'stamp/print' => ['controller' => 'stamp', 'action' => 'printStamp'],
        'Stamp_Receipt' => ['controller' => 'stamp', 'action' => 'publicVerify'],
        'stamp/reports' => ['controller' => 'stamp', 'action' => 'reports'],
        'stamp/reports/api' => ['controller' => 'stamp', 'action' => 'getReports'],
        'stamp/get-reports' => ['controller' => 'stamp', 'action' => 'getReports'],
        'stamp/generate-serials' => ['controller' => 'stamp', 'action' => 'generateSerials'],
        'reports' => ['controller' => 'stamp', 'action' => 'reports'],
        'settings' => ['controller' => 'settings', 'action' => 'index'],
        'settings/create-user' => ['controller' => 'settings', 'action' => 'createUser'],
        'settings/update-user' => ['controller' => 'settings', 'action' => 'updateUser'],
        'settings/delete-user' => ['controller' => 'settings', 'action' => 'deleteUser'],
        'settings/get-users' => ['controller' => 'settings', 'action' => 'getUsers'],
        'settings/get-user' => ['controller' => 'settings', 'action' => 'getUserById'],
        'settings/save-system' => ['controller' => 'settings', 'action' => 'saveSystemSettings'],
        'settings/save-security' => ['controller' => 'settings', 'action' => 'saveSecuritySettings'],
    ];

// Check for multi-segment routes first
$route = implode('/', $segments);
if (isset($routeMap[$route])) {
    $controller = $routeMap[$route]['controller'];
    $action = $routeMap[$route]['action'];
} else {
    // Check single segment routes
    $route = $segments[0];
    if (isset($routeMap[$route])) {
        $controller = $routeMap[$route]['controller'];
        $action = $routeMap[$route]['action'];
    } else {
        $controller = $segments[0] ?: 'home';
        $action = $segments[1] ?? 'index';
    }
}

$id = $segments[2] ?? null;

// Include the main application file
require_once __DIR__ . '/../includes/app.php';
