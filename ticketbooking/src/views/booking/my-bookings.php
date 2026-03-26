<?php require_once BASE_PATH . '/src/views/layouts/header.php'; ?>

<h3 class="mb-4">📋 My Bookings</h3>

<?php if (empty($bookings)): ?>
    <div class="alert alert-info">You have no bookings yet. <a href="<?= BASE_URL ?>/events">Browse events</a>.</div>
<?php else: ?>
    <?php foreach ($bookings as $booking): ?>
    <div class="card mb-4 shadow-sm">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span class="fw-semibold">Booking #<?= $booking['id'] ?></span>
            <span class="text-muted small"><?= date('d M Y, g:i A', strtotime($booking['created_at'])) ?></span>
            <span class="badge bg-<?= $booking['status'] === 'confirmed' ? 'success' : 'secondary' ?>">
                <?= ucfirst($booking['status']) ?>
            </span>
        </div>
        <div class="card-body p-0">
            <table class="table mb-0">
                <thead class="table-light">
                    <tr><th>Event</th><th>Qty</th><th>Price Paid</th></tr>
                </thead>
                <tbody>
                <?php foreach ($booking['items'] as $item): ?>
                <tr>
                    <td><?= e($item['title']) ?></td>
                    <td><?= $item['quantity'] ?></td>
                    <td>₹<?= number_format($item['price'] * $item['quantity'], 2) ?></td>
                </tr>
                <?php endforeach; ?>
                </tbody>
                <tfoot>
                    <tr class="table-light fw-bold">
                        <td colspan="2" class="text-end">Total</td>
                        <td>₹<?= number_format($booking['total'], 2) ?></td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
    <?php endforeach; ?>
<?php endif; ?>

<?php require_once BASE_PATH . '/src/views/layouts/footer.php'; ?>
