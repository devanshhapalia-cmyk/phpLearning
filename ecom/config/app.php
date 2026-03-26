<?php
// config/app.php — global app settings

define('APP_NAME',    'ShopNow');
define('BASE_URL',    '/ecom/public');   // adjust if deployed differently
define('BASE_PATH',   dirname(__DIR__)); // absolute path to ecom/

// Session lifetime (30 minutes)
ini_set('session.gc_maxlifetime', 1800);
session_set_cookie_params(1800);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Flash message helpers
function setFlash(string $type, string $message): void {
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function getFlash(): ?array {
    $flash = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $flash;
}

// Auth guard — redirect if not logged in
function requireAuth(): void {
    if (empty($_SESSION['user_id'])) {
        setFlash('error', 'Please login to continue.');
        redirect('/login');
    }
}

// Simple redirect helper
function redirect(string $path): void {
    header('Location: ' . BASE_URL . $path);
    exit;
}

// Sanitise output
function e(string $str): string {
    return htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
}

// CSRF helpers
function generateCsrf(): string {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verifyCsrf(string $token): bool {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}
