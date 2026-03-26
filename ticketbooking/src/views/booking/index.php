<?php require_once BASE_PATH . '/src/views/layouts/header.php'; ?>

<h3 class="mb-4">✅ Confirm Your Booking</h3>

<div class="row">
<div class="col-md-8">
    <div class="card mb-4">
        <div class="card-header fw-semibold">Tickets Summary</div>
        <div class="card-body p-0">
            <table class="table mb-0">
                <thead class="table-light">
                    <tr><th>Event</th><th>Qty</th><th>Price</th><th>Subtotal</th></tr>
                </thead>
                <tbody>
                <?php foreach ($items as $item): ?>
                <tr>
                    <td>
                        <?= e($item['title']) ?><br>
                        <small class="text-muted">📍 <?= e($item['venue']) ?> &nbsp; 📅 <?= date('d M Y', strtotime($item['event_date'])) ?></small>
                    </td>
                    <td><?= $item['quantity'] ?></td>
                    <td>₹<?= number_format($item['price'], 2) ?></td>
                    <td>₹<?= number_format($item['price'] * $item['quantity'], 2) ?></td>
                </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="col-md-4">
    <div class="card">
        <div class="card-header fw-semibold">Order Total</div>
        <div class="card-body">
            <div class="d-flex justify-content-between fs-5 fw-bold border-top pt-2">
                <span>Total</span>
                <span>₹<?= number_format($total, 2) ?></span>
            </div>

            <form method="POST" action="<?= BASE_URL ?>/booking/place" class="mt-3">
                <input type="hidden" name="csrf_token" value="<?= generateCsrf() ?>">
                <button class="btn btn-success w-100 fw-bold">🎟 Confirm & Book</button>
            </form>
            <a href="<?= BASE_URL ?>/cart" class="btn btn-link w-100 mt-1 text-center">← Edit Cart</a>
        </div>
    </div>
</div>
</div>

<?php require_once BASE_PATH . '/src/views/layouts/footer.php'; ?>
