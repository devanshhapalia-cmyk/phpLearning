<?php
// public/index.php — single entry point
require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/db.php';

foreach (['controllers', 'models'] as $dir) {
    foreach (glob(__DIR__ . "/../src/$dir/*.php") as $file) {
        require_once $file;
    }
}

$requestUri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$basePath   = rtrim(BASE_URL, '/');
$path       = '/' . ltrim(substr($requestUri, strlen($basePath)), '/');
$method     = $_SERVER['REQUEST_METHOD'];

$routes = [
    // Auth
    ['GET',  '/register',       'AuthController',    'showRegister'],
    ['POST', '/register',       'AuthController',    'register'],
    ['GET',  '/login',          'AuthController',    'showLogin'],
    ['POST', '/login',          'AuthController',    'login'],
    ['GET',  '/logout',         'AuthController',    'logout'],

    // Events
    ['GET',  '/',               'EventController',   'index'],
    ['GET',  '/events',         'EventController',   'index'],
    ['GET',  '/event',          'EventController',   'show'],    // ?id=X

    // Cart
    ['GET',  '/cart',           'CartController',    'index'],
    ['POST', '/cart/add',       'CartController',    'add'],
    ['POST', '/cart/remove',    'CartController',    'remove'],
    ['POST', '/cart/update',    'CartController',    'update'],

    // Booking (checkout equivalent)
    ['GET',  '/booking',        'BookingController', 'index'],
    ['POST', '/booking/place',  'BookingController', 'place'],
    ['GET',  '/booking/success','BookingController', 'success'],
    ['GET',  '/my-bookings',    'BookingController', 'myBookings'],
];

$matched = false;
foreach ($routes as [$rm, $rp, $ctrl, $action]) {
    if ($method === $rm && $path === $rp) {
        $matched = true;
        (new $ctrl())->$action();
        break;
    }
}
if (!$matched) {
    http_response_code(404);
    require_once BASE_PATH . '/src/views/layouts/404.php';
}