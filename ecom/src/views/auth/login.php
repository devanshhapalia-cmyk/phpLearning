<?php
// src/views/auth/login.php
$errors = $errors ?? [];
$old    = $old    ?? [];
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

<div class="auth-page">
  <div class="auth-card">

    <div class="auth-logo"><?= APP_NAME ?></div>

    <h1 class="auth-title">Welcome back</h1>
    <p class="auth-sub">Sign in to your account.</p>

    <?php if (!empty($errors['auth'])): ?>
      <div class="alert alert-error"><?= e($errors['auth']) ?></div>
    <?php endif; ?>

    <form method="POST" action="<?= BASE_URL ?>/login" novalidate>
      <input type="hidden" name="csrf_token" value="<?= generateCsrf() ?>">

      <!-- Email -->
      <div class="form-group">
        <label for="email">Email Address</label>
        <input
          type="email"
          id="email"
          name="email"
          class="form-control <?= isset($errors['email']) ? 'error' : '' ?>"
          value="<?= e($old['email'] ?? '') ?>"
          placeholder="jane@example.com"
          autocomplete="email"
          required
          autofocus
        >
      </div>

      <!-- Password -->
      <div class="form-group">
        <label for="password">Password</label>
        <input
          type="password"
          id="password"
          name="password"
          class="form-control"
          placeholder="Your password"
          autocomplete="current-password"
          required
        >
      </div>

      <button type="submit" class="btn btn-primary btn-full btn-lg" style="margin-top:var(--sp-2);">
        Sign In
      </button>
    </form>

    <p class="auth-footer">
      Don't have an account? <a href="<?= BASE_URL ?>/register">Create one</a>
    </p>

  </div>
</div>

<script src="<?= BASE_URL ?>/assets/js/main.js"></script>
</body>
</html>
