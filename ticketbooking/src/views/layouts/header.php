<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle ?? APP_NAME) ?> — <?= APP_NAME ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand fw-bold" href="<?= BASE_URL ?>/events">🎟 <?= APP_NAME ?></a>
        <div class="ms-auto d-flex align-items-center gap-3">
            <?php if (!empty($_SESSION['user_id'])): ?>
                <a href="<?= BASE_URL ?>/cart" class="btn btn-outline-light btn-sm position-relative">
                    🛒 Cart
                    <?php if (!empty($_SESSION['cart_count'])): ?>
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                            <?= (int)$_SESSION['cart_count'] ?>
                        </span>
                    <?php endif; ?>
                </a>
                <a href="<?= BASE_URL ?>/my-bookings" class="btn btn-outline-light btn-sm">My Bookings</a>
                <span class="text-light small">👤 <?= e($_SESSION['user_name']) ?></span>
                <a href="<?= BASE_URL ?>/logout" class="btn btn-outline-danger btn-sm">Logout</a>
            <?php else: ?>
                <a href="<?= BASE_URL ?>/login"    class="btn btn-outline-light btn-sm">Login</a>
                <a href="<?= BASE_URL ?>/register" class="btn btn-primary btn-sm">Register</a>
            <?php endif; ?>
        </div>
    </div>
</nav>

<div class="container my-4">
<?php
$flash = getFlash();
if ($flash): ?>
    <div class="alert alert-<?= $flash['type'] === 'success' ? 'success' : 'danger' ?> alert-dismissible fade show">
        <?= e($flash['message']) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>
