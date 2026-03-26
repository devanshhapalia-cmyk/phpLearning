<?php
require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/db.php';

// Autoload controllers and models
spl_autoload_register(function ($class) {
    $paths = [
        __DIR__ . '/../src/controllers/' . $class . '.php',
        __DIR__ . '/../src/models/'      . $class . '.php',
    ];
    foreach ($paths as $path) {
        if (file_exists($path)) {
            require_once $path;
            return;
        }
    }
});

// Parse URL
$url = isset($_GET['url']) ? trim($_GET['url'], '/') : '';
$parts = explode('/', $url);

$controllerName = !empty($parts[0]) ? ucfirst($parts[0]) . 'Controller' : 'BlogController';
$action         = $parts[1] ?? 'index';
$param          = $parts[2] ?? null;

$controllerFile = __DIR__ . '/../src/controllers/' . $controllerName . '.php';

if (!file_exists($controllerFile)) {
    require_once __DIR__ . '/../src/views/layouts/404.php';
    exit();
}

require_once $controllerFile;
$controller = new $controllerName();

if (!method_exists($controller, $action)) {
    require_once __DIR__ . '/../src/views/layouts/404.php';
    exit();
}

$controller->$action($param);
