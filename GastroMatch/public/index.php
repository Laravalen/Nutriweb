<?php
require_once __DIR__ . '/../app/Core/Helpers.php';
spl_autoload_register(function ($class) {
    $prefix = 'App\\'; $baseDir = __DIR__ . '/../app/';
    if (strncmp($prefix, $class, strlen($prefix)) === 0) {
        $file = $baseDir . str_replace('\\', '/', substr($class, strlen($prefix))) . '.php';
        if (is_file($file)) require $file;
    }
});
$basePath = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/index.php')), '/');
$uri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
if ($basePath && str_starts_with($uri, $basePath)) $uri = substr($uri, strlen($basePath)) ?: '/';
$router = require __DIR__ . '/../routes/web.php';
$router->dispatch($_SERVER['REQUEST_METHOD'] ?? 'GET', $uri);
