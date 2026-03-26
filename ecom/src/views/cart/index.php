<?php require_once BASE_PATH . '/src/views/layouts/header.php'; ?>

<div class="page-header">
  <h1 class="page-title">Your Cart</h1>
</div>

<?php if (empty($items)): ?>

  <div class="card text-center" style="padding:var(--sp-16) 0;">
    <div style="font-size:3rem;margin-bottom:var(--sp-4);">🛒</div>
    <p class="text-muted" style="margin-bottom:var(--sp-6);">Your cart is empty.</p>
    <a href="<?= BASE_URL ?>/products" class="btn btn-primary">Browse Products</a>
  </div>

<?php else: ?>

  <div class="cart-layout">

    <!-- Cart items -->
    <div class="card">
      <div class="card-header">
        <?= count($items) ?> item<?= count($items) !== 1 ? 's' : '' ?>
      </div>
      <div class="card-body" style="padding:0 var(--sp-6);">

        <?php foreach ($items as $item): ?>
          <div class="cart-item">
            <!-- Image -->
            <img
              src="<?= BASE_URL ?>/assets/images/<?= e($item['image'] ?? 'placeholder.jpg') ?>"
              alt="<?= e($item['name']) ?>"
            >

            <!-- Info -->
            <div style="flex:1;">
              <p style="font-weight:600;"><?= e($item['name']) ?></p>
              <p class="text-muted text-sm">₹<?= number_format($item['price'], 2) ?> each</p>
            </div>

            <!-- Qty update form -->
            <form method="POST" action="<?= BASE_URL ?>/cart/update">
              <input type="hidden" name="csrf_token" value="<?= generateCsrf() ?>">
              <input type="hidden" name="cart_id"    value="<?= (int)$item['id'] ?>">
              <div class="qty-control">
                <button type="button" class="qty-minus">−</button>
                <input
                  type="number"
                  name="quantity"
                  value="<?= (int)$item['quantity'] ?>"
                  min="1"
                  max="<?= (int)$item['stock'] ?>"
                  onchange="this.form.submit()"
                >
                <button type="button" class="qty-plus">+</button>
              </div>
            </form>

            <!-- Line total -->
            <div style="min-width:90px;text-align:right;font-weight:700;">
              ₹<?= number_format($item['price'] * $item['quantity'], 2) ?>
            </div>

            <!-- Remove -->
            <form method="POST" action="<?= BASE_URL ?>/cart/remove">
              <input type="hidden" name="csrf_token" value="<?= generateCsrf() ?>">
              <input type="hidden" name="cart_id"    value="<?= (int)$item['id'] ?>">
              <button type="submit" class="btn btn-ghost btn-sm" title="Remove">✕</button>
            </form>
          </div>
        <?php endforeach; ?>

      </div>
    </div>

    <!-- Order summary -->
    <div class="order-summary">
      <div class="card">
        <div class="card-header">Order Summary</div>
        <div class="card-body">

          <div class="summary-row">
            <span class="text-muted">Subtotal</span>
            <span>₹<?= number_format($subtotal, 2) ?></span>
          </div>
          <div class="summary-row">
            <span class="text-muted">Shipping</span>
            <span><?= $shipping > 0 ? '₹' . number_format($shipping, 2) : 'Free' ?></span>
          </div>
          <div class="summary-row total">
            <span>Total</span>
            <span>₹<?= number_format($total, 2) ?></span>
          </div>

          <a href="<?= BASE_URL ?>/address" class="btn btn-primary btn-full btn-lg" style="margin-top:var(--sp-6);">
            Proceed to Checkout →
          </a>
          <a href="<?= BASE_URL ?>/products" class="btn btn-ghost btn-full" style="margin-top:var(--sp-3);">
            Continue Shopping
          </a>
        </div>
      </div>
    </div>

  </div>

<?php endif; ?>

<?php require_once BASE_PATH . '/src/views/layouts/footer.php'; ?>
