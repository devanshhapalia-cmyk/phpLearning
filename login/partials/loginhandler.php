<?php
session_start();

error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once "_dbconnect.php";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $username = trim($_POST['username']);
    $pwd = trim($_POST['password']);

    try {
        // ✅ Find user
        $stmt = $pdo->prepare("SELECT * FROM users WHERE username = :username");
        $stmt->execute(['username' => $username]);

        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        // ✅ Check user + password
        if ($user && password_verify($pwd, $user['password'])) {

            // ✅ Create session
            $_SESSION['loggedin'] = true;
            $_SESSION['username'] = $username;
            $_SESSION['user_id'] = $user['sno'];

            header("Location: ../welcome.php");
            exit();

        } else {
            header("Location: ../index.php?error=Invalid username or password");
            exit();
        }

    } catch (PDOException $e) {
        header("Location: ../index.php?error=" . urlencode($e->getMessage()));
        exit();
    }
}