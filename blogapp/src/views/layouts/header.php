<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= APP_NAME ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root { --primary: #2c3e50; --accent: #e74c3c; }
        body { font-family: 'Segoe UI', sans-serif; background: #f8f9fa; }
        .navbar { background: var(--primary) !important; }
        .navbar-brand { font-weight: 700; font-size: 1.5rem; color: #fff !important; }
        .nav-link { color: rgba(255,255,255,.85) !important; }
        .nav-link:hover { color: #fff !important; }
        .badge-accent { background: var(--accent); }
        .card { border: none; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,.07); transition: transform .2s; }
        .card:hover { transform: translateY(-3px); }
        .card-img-top { height: 200px; object-fit: cover; border-radius: 12px 12px 0 0; }
        .category-badge { background: var(--primary); color: #fff; font-size: .75rem; padding: 3px 10px; border-radius: 20px; }
        .btn-primary { background: var(--primary); border-color: var(--primary); }
        .btn-danger  { background: var(--accent);  border-color: var(--accent); }
        .sidebar-widget { background: #fff; border-radius: 12px; padding: 1.2rem; margin-bottom: 1.5rem; box-shadow: 0 2px 8px rgba(0,0,0,.06); }
        .flash-msg { position: fixed; top: 70px; right: 20px; z-index: 9999; min-width: 260px; }
        footer { background: var(--primary); color: #fff; padding: 1.5rem 0; margin-top: 3rem; }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg">
    <div class="container">
        <a class="navbar-brand" href="<?= BASE_URL ?>/blog"><i class="bi bi-pen-fill me-2"></i><?= APP_NAME ?></a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navMenu">
            <ul class="navbar-nav me-auto">
                <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/blog">Home</a></li>
            </ul>
            <form class="d-flex me-3" action="<?= BASE_URL ?>/blog/search" method="GET">
                <input class="form-control form-control-sm me-2" type="search" name="q" placeholder="Search posts..." value="<?= htmlspecialchars($_GET['q'] ?? '') ?>">
                <button class="btn btn-sm btn-outline-light" type="submit"><i class="bi bi-search"></i></button>
            </form>
            <ul class="navbar-nav">
                <?php if (isLoggedIn()): ?>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
                            <i class="bi bi-person-circle me-1"></i><?= htmlspecialchars($_SESSION['name']) ?>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="<?= BASE_URL ?>/post/myPosts"><i class="bi bi-journals me-2"></i>My Posts</a></li>
                            <li><a class="dropdown-item" href="<?= BASE_URL ?>/post/create"><i class="bi bi-plus-circle me-2"></i>New Post</a></li>
                            <?php if (isAdmin()): ?>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item text-danger" href="<?= BASE_URL ?>/admin"><i class="bi bi-shield-lock me-2"></i>Admin Panel</a></li>
                            <?php endif; ?>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="<?= BASE_URL ?>/auth/logout"><i class="bi bi-box-arrow-right me-2"></i>Logout</a></li>
                        </ul>
                    </li>
                <?php else: ?>
                    <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/auth/login">Login</a></li>
                    <li class="nav-item"><a class="nav-link btn btn-sm btn-outline-light ms-2 px-3" href="<?= BASE_URL ?>/auth/register">Register</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>

<?php $flash = getFlash(); if ($flash): ?>
<div class="flash-msg alert alert-<?= $flash['type'] === 'success' ? 'success' : 'danger' ?> alert-dismissible fade show shadow" role="alert">
    <?= htmlspecialchars($flash['message']) ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php endif; ?>

<div class="container py-4">
