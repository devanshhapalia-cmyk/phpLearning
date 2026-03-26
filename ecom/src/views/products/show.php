<?php require_once BASE_PATH . '/src/views/layouts/header.php'; ?>

<div style="margin-bottom:var(--sp-4);">
  <a href="<?= BASE_URL ?>/products" class="text-muted text-sm">← Back to Products</a>
</div>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:var(--sp-10);align-items:start;">

  <!-- Product Image -->
  <div>
    <img
      src="<?= BASE_URL ?>/assets/images/<?= e($product['image'] ?? 'placeholder.jpg') ?>"
      alt="<?= e($product['name']) ?>"
      style="width:100%;border-radius:var(--r-lg);background:var(--bg-muted);"
    >
  </div>

  <!-- Product Info -->
  <div>
    <h1 style="font-size:var(--text-3xl);font-weight:800;margin-bottom:var(--sp-3);">
      <?= e($product['name']) ?>
    </h1>
    <p class="text-muted" style="margin-bottom:var(--sp-6);line-height:1.8;">
      <?= e($product['description'] ?? '') ?>
    </p>

    <div style="font-size:var(--text-3xl);font-weight:800;color:var(--accent);margin-bottom:var(--sp-2);">
      ₹<?= number_format($product['price'], 2) ?>
    </div>

    <?php if ($product['stock'] > 0): ?>
      <span class="badge badge-success" style="margin-bottom:var(--sp-6);">In Stock (<?= (int)$product['stock'] ?> left)</span>
    <?php else: ?>
      <span class="badge badge-danger" style="margin-bottom:var(--sp-6);">Out of Stock</span>
    <?php endif; ?>

    <?php if (!empty($_SESSION['user_id']) && $product['stock'] > 0): ?>
      <form method="POST" action="<?= BASE_URL ?>/cart/add" style="margin-top:var(--sp-4);">
        <input type="hidden" name="csrf_token" value="<?= generateCsrf() ?>">
        <input type="hidden" name="product_id" value="<?= (int)$product['id'] ?>">
        <div class="d-flex gap-4 align-center">
          <div class="qty-control">
            <button type="button" class="qty-minus">−</button>
            <input type="number" name="quantity" value="1" min="1" max="<?= (int)$product['stock'] ?>">
            <button type="button" class="qty-plus">+</button>
          </div>
          <button type="submit" class="btn btn-primary btn-lg">Add to Cart</button>
        </div>
      </form>
    <?php elseif (empty($_SESSION['user_id'])): ?>
      <a href="<?= BASE_URL ?>/login" class="btn btn-primary btn-lg" style="margin-top:var(--sp-4);">Login to Purchase</a>
    <?php endif; ?>
  </div>

</div>

<?php require_once BASE_PATH . '/src/views/layouts/footer.php'; ?>
