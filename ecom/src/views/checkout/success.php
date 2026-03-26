<?php require_once BASE_PATH . '/src/views/layouts/header.php'; ?>

<div class="text-center" style="padding:var(--sp-16) 0 var(--sp-10);">
  <div style="font-size:4rem;margin-bottom:var(--sp-4);">🎉</div>
  <h1 style="font-size:var(--text-3xl);font-weight:800;margin-bottom:var(--sp-3);">Order Confirmed!</h1>
  <p class="text-muted" style="margin-bottom:var(--sp-2);">
    Thank you, <strong><?= e($_SESSION['user_name']) ?></strong>!
  </p>
  <p class="text-muted" style="margin-bottom:var(--sp-8);">
    Order <strong>#<?= (int)$order['id'] ?></strong> has been placed on <?= date('d M Y', strtotime($order['created_at'])) ?>.
  </p>
</div>

<div style="max-width:600px;margin:0 auto;">
  <!-- Delivery address summary -->
  <div class="card card-body mb-4">
    <p style="font-weight:600;margin-bottom:var(--sp-2);">📍 Delivering to</p>
    <p class="text-muted text-sm">
      <?= e($order['full_name']) ?> —
      <?= e($order['line1']) ?>, <?= e($order['city']) ?>, <?= e($order['state']) ?> <?= e($order['pincode']) ?>
    </p>
  </div>

  <!-- Ordered items -->
  <div class="card mb-4">
    <div class="card-header">Items Ordered</div>
    <div class="table-wrap">
      <table>
        <thead>
          <tr><th>Product</th><th>Qty</th><th class="text-right">Price</th></tr>
        </thead>
        <tbody>
          <?php foreach ($order['items'] as $item): ?>
            <tr>
              <td><?= e($item['name']) ?></td>
              <td><?= (int)$item['quantity'] ?></td>
              <td class="text-right">₹<?= number_format($item['price'] * $item['quantity'], 2) ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
        <tfoot>
          <tr>
            <td colspan="2" style="font-weight:700;">Total</td>
            <td class="text-right" style="font-weight:700;">₹<?= number_format($order['total'], 2) ?></td>
          </tr>
        </tfoot>
      </table>
    </div>
  </div>

  <div class="d-flex gap-4" style="justify-content:center;">
    <a href="<?= BASE_URL ?>/products" class="btn btn-primary">Continue Shopping</a>
  </div>
</div>

<?php require_once BASE_PATH . '/src/views/layouts/footer.php'; ?>
