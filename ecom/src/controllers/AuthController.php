<?php
// src/controllers/AuthController.php
//
// WHAT IT DOES:
//   showRegister → render registration form (GET /register)
//   register     → validate + create user    (POST /register)
//   showLogin    → render login form         (GET /login)
//   login        → validate credentials      (POST /login)
//   logout       → destroy session           (GET /logout)
//
// WHY validation here?
//   Controllers own the HTTP request/response cycle.
//   We validate, then hand clean data to the Model.

class AuthController {

    private UserModel $userModel;

    public function __construct() {
        $this->userModel = new UserModel();
    }

    // ── Registration form ─────────────────────────────────────────────
    public function showRegister(): void {
        // Already logged in? Send to products
        if (!empty($_SESSION['user_id'])) {
            redirect('/products');
        }
        $pageTitle = 'Create Account';
        require_once BASE_PATH . '/src/views/auth/register.php';
    }

    // ── Process registration ──────────────────────────────────────────
    public function register(): void {
        // 1. CSRF check
        if (!verifyCsrf($_POST['csrf_token'] ?? '')) {
            setFlash('error', 'Invalid form submission. Please try again.');
            redirect('/register');
        }

        // 2. Sanitise inputs
        $name     = trim($_POST['name']     ?? '');
        $email    = strtolower(trim($_POST['email'] ?? ''));
        $password = $_POST['password']      ?? '';
        $confirm  = $_POST['confirm']       ?? '';

        // 3. Validate
        $errors = [];

        if (strlen($name) < 2) {
            $errors['name'] = 'Name must be at least 2 characters.';
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Please enter a valid email address.';
        } elseif ($this->userModel->emailExists($email)) {
            $errors['email'] = 'That email is already registered.';
        }

        if (strlen($password) < 8) {
            $errors['password'] = 'Password must be at least 8 characters.';
        }

        if ($password !== $confirm) {
            $errors['confirm'] = 'Passwords do not match.';
        }

        // 4. If errors, re-render form with messages
        if (!empty($errors)) {
            $pageTitle = 'Create Account';
            $old = compact('name', 'email'); // repopulate form
            require_once BASE_PATH . '/src/views/auth/register.php';
            return;
        }

        // 5. Create user and auto-login
        $userId = $this->userModel->create($name, $email, $password);

        $_SESSION['user_id']   = $userId;
        $_SESSION['user_name'] = $name;
        $_SESSION['user_role'] = 'user';

        setFlash('success', "Welcome, {$name}! Your account has been created.");
        redirect('/products');
    }

    // ── Login form ────────────────────────────────────────────────────
    public function showLogin(): void {
        if (!empty($_SESSION['user_id'])) {
            redirect('/products');
        }
        $pageTitle = 'Sign In';
        require_once BASE_PATH . '/src/views/auth/login.php';
    }

    // ── Process login ─────────────────────────────────────────────────
    public function login(): void {
        // 1. CSRF
        if (!verifyCsrf($_POST['csrf_token'] ?? '')) {
            setFlash('error', 'Invalid form submission.');
            redirect('/login');
        }

        $email    = strtolower(trim($_POST['email']    ?? ''));
        $password = $_POST['password'] ?? '';
        $errors   = [];

        // 2. Find user
        $user = $this->userModel->findByEmail($email);

        // 3. Verify — use same error message for security (don't reveal which is wrong)
        if (!$user || !$this->userModel->verifyPassword($password, $user['password'])) {
            $errors['auth'] = 'Invalid email or password.';
        }

        if (!empty($errors)) {
            $pageTitle = 'Sign In';
            $old = ['email' => $email];
            require_once BASE_PATH . '/src/views/auth/login.php';
            return;
        }

        // 4. Regenerate session ID to prevent session fixation attacks
        session_regenerate_id(true);

        $_SESSION['user_id']   = $user['id'];
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['user_role'] = $user['role'];

        setFlash('success', "Welcome back, {$user['name']}!");
        redirect('/products');
    }

    // ── Logout ────────────────────────────────────────────────────────
    public function logout(): void {
        // Destroy session completely (not just user data)
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $p = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000,
                $p['path'], $p['domain'], $p['secure'], $p['httponly']);
        }
        session_destroy();

        setFlash('success', 'You have been logged out.');
        redirect('/login');
    }
}
