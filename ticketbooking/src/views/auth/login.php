<?php require_once BASE_PATH . '/src/views/layouts/header.php'; ?>
<div class="row justify-content-center">
<div class="col-md-5">
<h3 class="mb-4">Sign In</h3>

<?php if (isset($errors['auth'])): ?>
    <div class="alert alert-danger"><?= e($errors['auth']) ?></div>
<?php endif; ?>

<form method="POST" action="<?= BASE_URL ?>/login">
    <input type="hidden" name="csrf_token" value="<?= generateCsrf() ?>">

    <div class="mb-3">
        <label class="form-label">Email</label>
        <input type="email" name="email" class="form-control <?= isset($errors['email']) ? 'is-invalid' : '' ?>"
               value="<?= e($old['email'] ?? '') ?>">
    </div>

    <div class="mb-3">
        <label class="form-label">Password</label>
        <input type="password" name="password" class="form-control">
    </div>

    <button class="btn btn-primary w-100">Login</button>
</form>
<p class="mt-3 text-center">No account? <a href="<?= BASE_URL ?>/register">Register</a></p>
</div>
</div>
<?php require_once BASE_PATH . '/src/views/layouts/footer.php'; ?>
