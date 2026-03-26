<?php
// src/views/layouts/header.php
// Usage: require_once BASE_PATH . '/src/views/layouts/header.php';
// Set $pageTitle before including.

$pageTitle   = $pageTitle   ?? APP_NAME;
$cartCount   = $_SESSION['cart_count'] ?? 0;
$loggedIn    = !empty($_SESSION['user_id']);
$userName    = $_SESSION['user_name'] ?? '';

$flash = getFlash();
?>
<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($pageTitle) ?> — <?= APP_NAME ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
</head>
<body>

<nav class="navbar">
  <div class="container">
    <div class="navbar-inner">

      <!-- Brand -->
      <a href="<?= BASE_URL ?>/" class="navbar-brand"><?= APP_NAME ?></a>

      <!-- Nav links -->
      <ul class="navbar-nav">
        <li><a href="<?= BASE_URL ?>/products"<?= (str_contains($_SERVER['REQUEST_URI'], '/products') || $_SERVER['REQUEST_URI'] === BASE_URL.'/') ? ' class="active"' : '' ?>>Products</a></li>

        <?php if ($loggedIn): ?>
          <li>
            <a href="<?= BASE_URL ?>/cart" class="cart-badge">
              🛒 Cart
              <?php if ($cartCount > 0): ?>
                <span><?= $cartCount ?></span>
              <?php endif; ?>
            </a>
          </li>
          <li><a href="<?= BASE_URL ?>/address">Addresses</a></li>
          <li><a href="<?= BASE_URL ?>/logout">Logout (<?= e($userName) ?>)</a></li>
        <?php else: ?>
          <li><a href="<?= BASE_URL ?>/login">Login</a></li>
          <li><a href="<?= BASE_URL ?>/register" class="btn btn-primary btn-sm">Register</a></li>
        <?php endif; ?>

        <!-- Theme toggle -->
        <li>
          <button class="btn-theme" id="themeToggle" title="Toggle theme">🌙</button>
        </li>
      </ul>

    </div>
  </div>
</nav>

<!-- Flash message -->
<?php if ($flash): ?>
<div class="container">
  <div class="alert alert-<?= e($flash['type']) ?> mt-4" data-auto-dismiss>
    <?= e($flash['message']) ?>
  </div>
</div>
<?php endif; ?>

<div class="page-body">
<div class="container">
