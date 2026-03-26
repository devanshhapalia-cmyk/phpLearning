<?php
// src/controllers/AuthController.php
class AuthController {
    private UserModel $userModel;
    public function __construct() { $this->userModel = new UserModel(); }

    public function showRegister(): void {
        if (!empty($_SESSION['user_id'])) redirect('/events');
        $pageTitle = 'Create Account';
        require_once BASE_PATH . '/src/views/auth/register.php';
    }

    public function register(): void {
        if (!verifyCsrf($_POST['csrf_token'] ?? '')) {
            setFlash('error', 'Invalid form submission.');
            redirect('/register');
        }
        $name     = trim($_POST['name']     ?? '');
        $email    = strtolower(trim($_POST['email'] ?? ''));
        $password = $_POST['password']      ?? '';
        $confirm  = $_POST['confirm']       ?? '';
        $errors   = [];

        if (strlen($name) < 2)                        $errors['name']     = 'Name must be at least 2 characters.';
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors['email']   = 'Enter a valid email.';
        elseif ($this->userModel->emailExists($email))  $errors['email']   = 'Email already registered.';
        if (strlen($password) < 8)                    $errors['password'] = 'Password must be at least 8 characters.';
        if ($password !== $confirm)                   $errors['confirm']  = 'Passwords do not match.';

        if (!empty($errors)) {
            $pageTitle = 'Create Account';
            $old = compact('name', 'email');
            require_once BASE_PATH . '/src/views/auth/register.php';
            return;
        }

        $userId = $this->userModel->create($name, $email, $password);
        $_SESSION['user_id']   = $userId;
        $_SESSION['user_name'] = $name;
        $_SESSION['user_role'] = 'user';
        setFlash('success', "Welcome, {$name}!");
        redirect('/events');
    }

    public function showLogin(): void {
        if (!empty($_SESSION['user_id'])) redirect('/events');
        $pageTitle = 'Sign In';
        require_once BASE_PATH . '/src/views/auth/login.php';
    }

    public function login(): void {
        if (!verifyCsrf($_POST['csrf_token'] ?? '')) {
            setFlash('error', 'Invalid form submission.');
            redirect('/login');
        }
        $email    = strtolower(trim($_POST['email'] ?? ''));
        $password = $_POST['password'] ?? '';
        $errors   = [];
        $user     = $this->userModel->findByEmail($email);

        if (!$user || !$this->userModel->verifyPassword($password, $user['password'])) {
            $errors['auth'] = 'Invalid email or password.';
        }

        if (!empty($errors)) {
            $pageTitle = 'Sign In';
            $old = ['email' => $email];
            require_once BASE_PATH . '/src/views/auth/login.php';
            return;
        }

        session_regenerate_id(true);
        $_SESSION['user_id']   = $user['id'];
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['user_role'] = $user['role'];
        setFlash('success', "Welcome back, {$user['name']}!");
        redirect('/events');
    }

    public function logout(): void {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $p = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000,
                $p['path'], $p['domain'], $p['secure'], $p['httponly']);
        }
        session_destroy();
        redirect('/login');
    }
}
