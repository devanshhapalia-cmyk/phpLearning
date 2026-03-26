<?php
// src/views/auth/register.php
// Variables available: $errors (array), $old (array), $pageTitle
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

    <!-- Logo -->
    <div class="auth-logo"><?= APP_NAME ?></div>

    <h1 class="auth-title">Create account</h1>
    <p class="auth-sub">Join us and start shopping today.</p>

    <?php if (!empty($errors['auth'])): ?>
      <div class="alert alert-error"><?= e($errors['auth']) ?></div>
    <?php endif; ?>

    <form method="POST" action="<?= BASE_URL ?>/register" novalidate>
      <input type="hidden" name="csrf_token" value="<?= generateCsrf() ?>">

      <!-- Name -->
      <div class="form-group">
        <label for="name">Full Name</label>
        <input
          type="text"
          id="name"
          name="name"
          class="form-control <?= isset($errors['name']) ? 'error' : '' ?>"
          value="<?= e($old['name'] ?? '') ?>"
          placeholder="Jane Doe"
          autocomplete="name"
          required
        >
        <?php if (isset($errors['name'])): ?>
          <p class="form-error"><?= e($errors['name']) ?></p>
        <?php endif; ?>
      </div>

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
        >
        <?php if (isset($errors['email'])): ?>
          <p class="form-error"><?= e($errors['email']) ?></p>
        <?php endif; ?>
      </div>

      <!-- Password -->
      <div class="form-group">
        <label for="password">Password</label>
        <input
          type="password"
          id="password"
          name="password"
          class="form-control <?= isset($errors['password']) ? 'error' : '' ?>"
          placeholder="Min. 8 characters"
          autocomplete="new-password"
          required
        >
        <?php if (isset($errors['password'])): ?>
          <p class="form-error"><?= e($errors['password']) ?></p>
        <?php else: ?>
          <p class="form-hint">At least 8 characters.</p>
        <?php endif; ?>
      </div>

      <!-- Confirm password -->
      <div class="form-group">
        <label for="confirm">Confirm Password</label>
        <input
          type="password"
          id="confirm"
          name="confirm"
          class="form-control <?= isset($errors['confirm']) ? 'error' : '' ?>"
          placeholder="Repeat password"
          autocomplete="new-password"
          required
        >
        <?php if (isset($errors['confirm'])): ?>
          <p class="form-error"><?= e($errors['confirm']) ?></p>
        <?php endif; ?>
      </div>

      <button type="submit" class="btn btn-primary btn-full btn-lg" style="margin-top:var(--sp-2);">
        Create Account
      </button>
    </form>

    <p class="auth-footer">
      Already have an account? <a href="<?= BASE_URL ?>/login">Sign in</a>
    </p>

  </div>
</div>

<script src="<?= BASE_URL ?>/assets/js/main.js"></script>
</body>
</html>
