<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once "_dbconnect.php";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $username = trim($_POST['username']);
    $pwd = trim($_POST['password']);
    $cPwd = trim($_POST['cPassword']);

    if ($pwd !== $cPwd) {
        header("Location: ../signup.php?error=Passwords do not match");
        exit();
    }

    try {
        // ✅ Check if username already exists
        $check = $pdo->prepare("SELECT sno FROM users WHERE username = :username");
        $check->execute(['username' => $username]);

        if ($check->rowCount() > 0) {
            header("Location: ../signup.php?error=User already exists! Please login.");
            exit();
        }

        // ✅ Hash password (PUT THIS BACK)
        $hashedPwd = password_hash($pwd, PASSWORD_BCRYPT);

        // ✅ Insert user
        $query = "INSERT INTO users (username, password) VALUES (:username, :pwd)";
        $stmt = $pdo->prepare($query);

        $stmt->bindParam(':username', $username);
        $stmt->bindParam(':pwd', $hashedPwd);

        $stmt->execute();

        header("Location: ../signup.php?success=1");
        exit();

    } catch (PDOException $e) {
        header("Location: ../signup.php?error=" . urlencode($e->getMessage()));
        exit();
    }
}