<?php

require_once __DIR__ . '/../helpers.php';
require basePath('database.php');
require basePath('Router.php');

// Load database configuration
$configPath = basePath('config/db.php');
if (!file_exists($configPath)) {
    die('Database configuration file not found at: ' . $configPath);
}

$config = require $configPath;

// Validate configuration
if (!is_array($config)) {
    die('Database configuration must return an array. Current type: ' . gettype($config));
}

// Check required keys
$requiredKeys = ['host', 'port', 'dbname', 'username', 'password'];
foreach ($requiredKeys as $key) {
    if (!isset($config[$key])) {
        die("Missing required database configuration key: '{$key}'");
    }
}

// Create database connection
try {
    $db = new Database($config);
} catch (Exception $e) {
    die('Database connection failed: ' . $e->getMessage());
}

// Initialize router
$router = new Router();
require basePath('routes.php');

// Get current URI and method
$uri = $_SERVER['REQUEST_URI'];
$method = $_SERVER['REQUEST_METHOD'];

// Remove base path from URI
$basePath = '/WS03/Public';
if (str_starts_with($uri, $basePath)) {
    $uri = substr($uri, strlen($basePath));
}

// Ensure URI starts with /
if (empty($uri) || $uri === false) {
    $uri = '/';
}

// Route the request
$router->route($uri, $method);