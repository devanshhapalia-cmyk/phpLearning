<?php
require_once __DIR__ . '/../models/UserModel.php';

class AuthController {
    private $userModel;

    public function __construct() {
        $this->userModel = new UserModel();
    }

    public function login($param = null) {
        if (isLoggedIn()) redirect('/blog');

        $error = null;
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email    = sanitize($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';

            $user = $this->userModel->findByEmail($email);
            if ($user && $this->userModel->verifyPassword($password, $user['password'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['name']    = $user['name'];
                $_SESSION['role']    = $user['role'];
                flashMessage('success', 'Welcome back, ' . $user['name'] . '!');
                redirect('/blog');
            } else {
                $error = "Invalid email or password.";
            }
        }
        require_once __DIR__ . '/../views/auth/login.php';
    }

    public function register($param = null) {
        if (isLoggedIn()) redirect('/blog');

        $error = null;
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name     = sanitize($_POST['name'] ?? '');
            $email    = sanitize($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';
            $confirm  = $_POST['confirm_password'] ?? '';

            if ($password !== $confirm) {
                $error = "Passwords do not match.";
            } elseif ($this->userModel->findByEmail($email)) {
                $error = "Email already registered.";
            } else {
                $this->userModel->create($name, $email, $password);
                flashMessage('success', 'Account created! Please log in.');
                redirect('/auth/login');
            }
        }
        require_once __DIR__ . '/../views/auth/register.php';
    }

    public function logout($param = null) {
        session_destroy();
        redirect('/blog');
    }
}
