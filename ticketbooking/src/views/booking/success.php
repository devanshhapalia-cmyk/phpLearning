<?php require_once BASE_PATH . '/src/views/layouts/header.php'; ?>

<div class="text-center py-4">
    <div class="display-1">🎉</div>
    <h2 class="mt-2">Booking Confirmed!</h2>
    <p class="text-muted">Booking #<?= $booking['id'] ?> &nbsp;|&nbsp; <?= date('d M Y, g:i A', strtotime($booking['created_at'])) ?></p>
</div>

<div class="row justify-content-center">
<div class="col-md-7">
    <div class="card mb-4">
        <div class="card-header fw-semibold">Your Tickets</div>
        <div class="card-body p-0">
            <table class="table mb-0">
                <thead class="table-light">
                    <tr><th>Event</th><th>Venue</th><th>Date</th><th>Qty</th><th>Paid</th></tr>
                </thead>
                <tbody>
                <?php foreach ($booking['items'] as $item): ?>
                <tr>
                    <td><?= e($item['title']) ?></td>
                    <td><?= e($item['venue']) ?></td>
                    <td><?= date('d M Y', strtotime($item['event_date'])) ?></td>
                    <td><?= $item['quantity'] ?></td>
                    <td>₹<?= number_format($item['price'] * $item['quantity'], 2) ?></td>
                </tr>
                <?php endforeach; ?>
                </tbody>
                <tfoot>
                    <tr class="table-light fw-bold">
                        <td colspan="4" class="text-end">Total Paid</td>
                        <td>₹<?= number_format($booking['total'], 2) ?></td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>

    <div class="d-flex gap-3 justify-content-center">
        <a href="<?= BASE_URL ?>/my-bookings" class="btn btn-outline-primary">View All Bookings</a>
        <a href="<?= BASE_URL ?>/events"       class="btn btn-primary">Browse More Events</a>
    </div>
</div>
</div>

<?php require_once BASE_PATH . '/src/views/layouts/footer.php'; ?>
