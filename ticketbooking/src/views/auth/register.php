<?php require_once BASE_PATH . '/src/views/layouts/header.php'; ?>
<div class="row justify-content-center">
<div class="col-md-5">
<h3 class="mb-4"><?=$pageTitle?></h3>
<form method="POST" action="<?= BASE_URL ?>/register">
    <input type="hidden" name="csrf_token" value="<?= generateCsrf() ?>">

    <div class="mb-3">
        <label class="form-label">Name</label>
        <input type="text" name="name" class="form-control <?= isset($errors['name']) ? 'is-invalid' : '' ?>"
               value="<?= e($old['name'] ?? '') ?>">
        <?php if (isset($errors['name'])): ?><div class="invalid-feedback"><?= e($errors['name']) ?></div><?php endif; ?>
    </div>

    <div class="mb-3">
        <label class="form-label">Email</label>
        <input type="email" name="email" class="form-control <?= isset($errors['email']) ? 'is-invalid' : '' ?>"
               value="<?= e($old['email'] ?? '') ?>">
        <?php if (isset($errors['email'])): ?><div class="invalid-feedback"><?= e($errors['email']) ?></div><?php endif; ?>
    </div>

    <div class="mb-3">
        <label class="form-label">Password</label>
        <input type="password" name="password" class="form-control <?= isset($errors['password']) ? 'is-invalid' : '' ?>">
        <?php if (isset($errors['password'])): ?><div class="invalid-feedback"><?= e($errors['password']) ?></div><?php endif; ?>
    </div>

    <div class="mb-3">
        <label class="form-label">Confirm Password</label>
        <input type="password" name="confirm" class="form-control <?= isset($errors['confirm']) ? 'is-invalid' : '' ?>">
        <?php if (isset($errors['confirm'])): ?><div class="invalid-feedback"><?= e($errors['confirm']) ?></div><?php endif; ?>
    </div>

    <button class="btn btn-primary w-100">Register</button>
</form>
<p class="mt-3 text-center">Already have an account? <a href="<?= BASE_URL ?>/login">Login</a></p>
</div>
</div>
<?php require_once BASE_PATH . '/src/views/layouts/footer.php'; ?>
