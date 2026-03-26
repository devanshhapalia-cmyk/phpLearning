<?php
// config/app.php
define('APP_NAME',  'TicketBooking');
define('BASE_URL',  '/ticketbooking/public');
define('BASE_PATH', dirname(__DIR__));

ini_set('session.gc_maxlifetime', 1800);
session_set_cookie_params(1800);
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function setFlash(string $type, string $msg): void {
    $_SESSION['flash'] = ['type' => $type, 'message' => $msg];
}
function getFlash(): ?array {
    $f = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $f;
}
function requireAuth(): void {
    if (empty($_SESSION['user_id'])) {
        setFlash('error', 'Please login to continue.');
        redirect('/login');
    }
}
function redirect(string $path): void {
    header('Location: ' . BASE_URL . $path);
    exit;
}
function e(string $s): string {
    return htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
}
function generateCsrf(): string {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}
function verifyCsrf(string $token): bool {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}
