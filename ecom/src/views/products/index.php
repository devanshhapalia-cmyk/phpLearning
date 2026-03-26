<?php require_once BASE_PATH . '/src/views/layouts/header.php'; ?>

<div class="page-header">
  <h1 class="page-title">All Products</h1>
  <p class="page-desc">Browse our latest collection.</p>
</div>

<?php if (empty($products)): ?>
  <div class="alert alert-info">No products available yet. Check back soon!</div>
<?php else: ?>
  <div class="product-grid">
    <?php foreach ($products as $p): ?>
      <div class="product-card">
        <img
          src="<?= BASE_URL ?>/assets/images/<?= e($p['image'] ?? 'placeholder.jpg') ?>"
          alt="<?= e($p['name']) ?>"
          loading="lazy"
        >
        <div class="product-card-body">
          <p class="product-card-title"><?= e($p['name']) ?></p>
          <p class="product-card-desc"><?= e(substr($p['description'] ?? '', 0, 80)) ?>…</p>
          <div class="d-flex align-center" style="justify-content:space-between;margin-top:var(--sp-3);">
            <span class="product-card-price">₹<?= number_format($p['price'], 2) ?></span>
            <?php if (!empty($_SESSION['user_id'])): ?>
              <form method="POST" action="<?= BASE_URL ?>/cart/add">
                <input type="hidden" name="csrf_token"  value="<?= generateCsrf() ?>">
                <input type="hidden" name="product_id"  value="<?= (int)$p['id'] ?>">
                <input type="hidden" name="quantity"    value="1">
                <button type="submit" class="btn btn-primary btn-sm">Add to Cart</button>
              </form>
            <?php else: ?>
              <a href="<?= BASE_URL ?>/login" class="btn btn-outline btn-sm">Login to buy</a>
            <?php endif; ?>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
<?php endif; ?>

<?php require_once BASE_PATH . '/src/views/layouts/footer.php'; ?>
