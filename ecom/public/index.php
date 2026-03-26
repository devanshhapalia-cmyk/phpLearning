<?php
// public/index.php — SINGLE ENTRY POINT (front controller)
// Every request goes through here thanks to .htaccess

require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/db.php';

// ── Autoload all controllers & models ────────────────────────────────────────
foreach (['controllers', 'models', 'helpers'] as $dir) {
    foreach (glob(__DIR__ . "/../src/$dir/*.php") as $file) {
        require_once $file;
    }
}

// ── Router ────────────────────────────────────────────────────────────────────
// Parse URI relative to BASE_URL
$requestUri  = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$basePath    = rtrim(BASE_URL, '/');
$path        = '/' . ltrim(substr($requestUri, strlen($basePath)), '/');
$method      = $_SERVER['REQUEST_METHOD'];

// Route table: [METHOD, path, controller, action]
$routes = [
    // Auth
    ['GET',  '/register',  'AuthController', 'showRegister'],
    ['POST', '/register',  'AuthController', 'register'],
    ['GET',  '/login',     'AuthController', 'showLogin'],
    ['POST', '/login',     'AuthController', 'login'],
    ['GET',  '/logout',    'AuthController', 'logout'],

    // Products
    ['GET',  '/',          'ProductController', 'index'],
    ['GET',  '/products',  'ProductController', 'index'],
    ['GET',  '/product',   'ProductController', 'show'],   // ?id=X

    // Cart
    ['GET',  '/cart',      'CartController', 'index'],
    ['POST', '/cart/add',  'CartController', 'add'],
    ['POST', '/cart/remove','CartController','remove'],
    ['POST', '/cart/update','CartController','update'],

    // Address
    ['GET',  '/address',   'AddressController', 'index'],
    ['POST', '/address/save', 'AddressController', 'save'],

    // Checkout
    ['GET',  '/checkout',         'CheckoutController', 'index'],
    ['POST', '/checkout/place',   'CheckoutController', 'place'],
    ['GET',  '/checkout/success', 'CheckoutController', 'success'],
];

// Match route
$matched = false;
foreach ($routes as [$routeMethod, $routePath, $controller, $action]) {
    if ($method === $routeMethod && $path === $routePath) {
        $matched = true;
        (new $controller())->$action();
        break;
    }
}

if (!$matched) {
    http_response_code(404);
    require_once __DIR__ . '/../src/views/layouts/404.php';
}
