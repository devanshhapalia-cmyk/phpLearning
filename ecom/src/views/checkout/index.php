<?php require_once BASE_PATH . '/src/views/layouts/header.php'; ?>

<!-- Checkout steps indicator -->
<div style="display:flex;align-items:center;gap:var(--sp-2);margin-bottom:var(--sp-8);font-size:var(--text-sm);">
  <span style="color:var(--text-3);">Cart</span>
  <span style="color:var(--text-3);">→</span>
  <span style="color:var(--text-3);">Address</span>
  <span style="color:var(--text-3);">→</span>
  <span style="font-weight:700;color:var(--accent);">Review &amp; Pay</span>
</div>

<h1 class="page-title mb-6">Review Your Order</h1>

<div class="cart-layout">

  <!-- Left: items + address -->
  <div style="display:flex;flex-direction:column;gap:var(--sp-6);">

    <!-- Delivery address -->
    <div class="card card-body">
      <p style="font-weight:600;margin-bottom:var(--sp-3);">📍 Delivering to</p>
      <p style="font-weight:600;"><?= e($address['full_name']) ?></p>
      <p class="text-muted text-sm">
        <?= e($address['line1']) ?><?= $address['line2'] ? ', ' . e($address['line2']) : '' ?><br>
        <?= e($address['city']) ?>, <?= e($address['state']) ?> — <?= e($address['pincode']) ?>
      </p>

      <!-- Switch address -->
      <?php if (count($addresses) > 1): ?>
        <div style="margin-top:var(--sp-3);">
          <p class="text-sm text-muted" style="margin-bottom:var(--sp-2);">Switch address:</p>
          <div style="display:flex;flex-wrap:wrap;gap:var(--sp-2);">
            <?php foreach ($addresses as $a): ?>
              <?php if ($a['id'] !== $address['id']): ?>
                <a href="<?= BASE_URL ?>/checkout?address_id=<?= (int)$a['id'] ?>" class="btn btn-ghost btn-sm">
                  <?= e($a['city']) ?>, <?= e($a['pincode']) ?>
                </a>
              <?php endif; ?>
            <?php endforeach; ?>
          </div>
        </div>
      <?php endif; ?>
    </div>

    <!-- Items list -->
    <div class="card">
      <div class="card-header">Items (<?= count($items) ?>)</div>
      <div class="card-body" style="padding:0 var(--sp-6);">
        <?php foreach ($items as $item): ?>
          <div class="cart-item">
            <img src="<?= BASE_URL ?>/assets/images/<?= e($item['image'] ?? 'placeholder.jpg') ?>" alt="<?= e($item['name']) ?>">
            <div style="flex:1;">
              <p style="font-weight:600;"><?= e($item['name']) ?></p>
              <p class="text-muted text-sm">Qty: <?= (int)$item['quantity'] ?></p>
            </div>
            <span style="font-weight:700;">₹<?= number_format($item['price'] * $item['quantity'], 2) ?></span>
          </div>
        <?php endforeach; ?>
      </div>
    </div>

  </div>

  <!-- Right: summary + place order -->
  <div class="order-summary">
    <div class="card">
      <div class="card-header">Payment Summary</div>
      <div class="card-body">

        <div class="summary-row"><span class="text-muted">Subtotal</span><span>₹<?= number_format($subtotal, 2) ?></span></div>
        <div class="summary-row"><span class="text-muted">Shipping</span><span>₹<?= number_format($shipping, 2) ?></span></div>
        <div class="summary-row total"><span>Total</span><span>₹<?= number_format($total, 2) ?></span></div>

        <!-- Place order form -->
        <form method="POST" action="<?= BASE_URL ?>/checkout/place" style="margin-top:var(--sp-6);">
          <input type="hidden" name="csrf_token"  value="<?= generateCsrf() ?>">
          <input type="hidden" name="address_id"  value="<?= (int)$address['id'] ?>">

          <div class="card-body" style="background:var(--bg-muted);border-radius:var(--r-md);margin-bottom:var(--sp-4);padding:var(--sp-4);">
            <p style="font-weight:600;font-size:var(--text-sm);margin-bottom:var(--sp-2);">Payment Method</p>
            <label class="d-flex align-center gap-2" style="font-size:var(--text-sm);">
              <input type="radio" name="payment" value="cod" checked>
              Cash on Delivery (COD)
            </label>
          </div>

          <button type="submit" class="btn btn-primary btn-full btn-lg">
            Place Order — ₹<?= number_format($total, 2) ?>
          </button>
        </form>

      </div>
    </div>
  </div>

</div>

<?php require_once BASE_PATH . '/src/views/layouts/footer.php'; ?>
