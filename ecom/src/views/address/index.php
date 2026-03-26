<?php
require_once BASE_PATH . '/src/views/layouts/header.php';
$errors = $errors ?? [];
$old    = $old    ?? [];
?>

<div class="page-header d-flex align-center" style="justify-content:space-between;">
  <div>
    <h1 class="page-title">My Addresses</h1>
    <p class="page-desc">Manage your saved delivery addresses.</p>
  </div>
</div>

<div style="display:grid;grid-template-columns:1fr 400px;gap:var(--sp-8);align-items:start;">

  <!-- Saved addresses list -->
  <div>
    <?php if (empty($addresses)): ?>
      <div class="card text-center" style="padding:var(--sp-10);">
        <p class="text-muted">No addresses saved yet. Add one using the form.</p>
      </div>
    <?php else: ?>
      <div style="display:flex;flex-direction:column;gap:var(--sp-4);">
        <?php foreach ($addresses as $addr): ?>
          <div class="card card-body" style="position:relative;">
            <?php if ($addr['is_default']): ?>
              <span class="badge badge-accent" style="position:absolute;top:var(--sp-4);right:var(--sp-4);">Default</span>
            <?php endif; ?>
            <p style="font-weight:600;margin-bottom:var(--sp-1);"><?= e($addr['full_name']) ?></p>
            <p class="text-muted text-sm">
              <?= e($addr['line1']) ?><?= $addr['line2'] ? ', ' . e($addr['line2']) : '' ?><br>
              <?= e($addr['city']) ?>, <?= e($addr['state']) ?> — <?= e($addr['pincode']) ?><br>
              <?php if ($addr['phone']): ?>📞 <?= e($addr['phone']) ?><?php endif; ?>
            </p>
            <div class="d-flex gap-2" style="margin-top:var(--sp-3);">
              <a href="<?= BASE_URL ?>/checkout?address_id=<?= (int)$addr['id'] ?>" class="btn btn-primary btn-sm">
                Deliver here
              </a>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>

  <!-- Add / Edit address form -->
  <div class="card">
    <div class="card-header">Add New Address</div>
    <div class="card-body">
      <form method="POST" action="<?= BASE_URL ?>/address/save" novalidate>
        <input type="hidden" name="csrf_token"  value="<?= generateCsrf() ?>">
        <input type="hidden" name="address_id"  value="0">

        <div class="form-group">
          <label>Full Name *</label>
          <input type="text" name="full_name" class="form-control <?= isset($errors['full_name']) ? 'error' : '' ?>"
            value="<?= e($old['full_name'] ?? '') ?>" placeholder="Recipient name" required>
          <?php if (isset($errors['full_name'])): ?><p class="form-error"><?= e($errors['full_name']) ?></p><?php endif; ?>
        </div>

        <div class="form-group">
          <label>Phone</label>
          <input type="tel" name="phone" class="form-control"
            value="<?= e($old['phone'] ?? '') ?>" placeholder="+91 98765 43210">
        </div>

        <div class="form-group">
          <label>Address Line 1 *</label>
          <input type="text" name="line1" class="form-control <?= isset($errors['line1']) ? 'error' : '' ?>"
            value="<?= e($old['line1'] ?? '') ?>" placeholder="House / Flat no., Street" required>
          <?php if (isset($errors['line1'])): ?><p class="form-error"><?= e($errors['line1']) ?></p><?php endif; ?>
        </div>

        <div class="form-group">
          <label>Address Line 2</label>
          <input type="text" name="line2" class="form-control"
            value="<?= e($old['line2'] ?? '') ?>" placeholder="Area, Landmark (optional)">
        </div>

        <div style="display:grid;grid-template-columns:1fr 1fr;gap:var(--sp-4);">
          <div class="form-group">
            <label>City *</label>
            <input type="text" name="city" class="form-control <?= isset($errors['city']) ? 'error' : '' ?>"
              value="<?= e($old['city'] ?? '') ?>" placeholder="Mumbai" required>
            <?php if (isset($errors['city'])): ?><p class="form-error"><?= e($errors['city']) ?></p><?php endif; ?>
          </div>
          <div class="form-group">
            <label>State *</label>
            <input type="text" name="state" class="form-control <?= isset($errors['state']) ? 'error' : '' ?>"
              value="<?= e($old['state'] ?? '') ?>" placeholder="Maharashtra" required>
            <?php if (isset($errors['state'])): ?><p class="form-error"><?= e($errors['state']) ?></p><?php endif; ?>
          </div>
        </div>

        <div class="form-group">
          <label>Pincode *</label>
          <input type="text" name="pincode" class="form-control <?= isset($errors['pincode']) ? 'error' : '' ?>"
            value="<?= e($old['pincode'] ?? '') ?>" placeholder="400001" maxlength="10" required>
          <?php if (isset($errors['pincode'])): ?><p class="form-error"><?= e($errors['pincode']) ?></p><?php endif; ?>
        </div>

        <div class="form-group d-flex align-center gap-2">
          <input type="checkbox" name="is_default" id="is_default" value="1"
            <?= !empty($old['is_default']) ? 'checked' : '' ?>>
          <label for="is_default" style="margin:0;cursor:pointer;">Set as default address</label>
        </div>

        <button type="submit" class="btn btn-primary btn-full">Save Address</button>
      </form>
    </div>
  </div>

</div>

<?php require_once BASE_PATH . '/src/views/layouts/footer.php'; ?>
