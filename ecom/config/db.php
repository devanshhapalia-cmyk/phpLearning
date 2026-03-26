<?php
// config/db.php  — PDO database connection (singleton)

define('DB_HOST', 'localhost');
define('DB_NAME', 'ecom');
define('DB_USER', 'root');       // change for production
define('DB_PASS', 'root');           // change for production
define('DB_CHARSET', 'utf8mb4');

function getDB(): PDO {
    static $pdo = null;

    if ($pdo === null) {
        $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ];
        try {
            $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        } catch (PDOException $e) {
            // Never expose raw DB errors to the browser
            error_log($e->getMessage());
            die(json_encode(['error' => 'Database connection failed.']));
        }
    }

    return $pdo;
}
