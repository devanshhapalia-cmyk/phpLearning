<?php require_once BASE_PATH . '/src/views/layouts/header.php'; ?>

<div class="row justify-content-center">
<div class="col-md-7">
    <h2><?= e($event['title']) ?></h2>
    <p class="text-muted">📍 <?= e($event['venue']) ?> &nbsp;|&nbsp; 📅 <?= date('d M Y, g:i A', strtotime($event['event_date'])) ?></p>
    <p><?= nl2br(e($event['description'])) ?></p>
    <hr>

    <div class="d-flex align-items-center gap-4 mb-4">
        <span class="fs-4 fw-bold text-success">₹<?= number_format($event['price'], 2) ?></span>
        <span class="badge bg-<?= $event['seats_left'] > 0 ? 'info' : 'danger' ?> text-dark fs-6">
            <?= $event['seats_left'] > 0 ? $event['seats_left'] . ' seats available' : 'Sold Out' ?>
        </span>
    </div>

    <?php if ($event['seats_left'] > 0): ?>
    <form method="POST" action="<?= BASE_URL ?>/cart/add">
        <input type="hidden" name="csrf_token"  value="<?= generateCsrf() ?>">
        <input type="hidden" name="event_id"    value="<?= $event['id'] ?>">
        <div class="d-flex align-items-center gap-3">
            <label class="form-label mb-0 fw-semibold">Tickets:</label>
            <select name="quantity" class="form-select w-auto">
                <?php for ($i = 1; $i <= min(10, $event['seats_left']); $i++): ?>
                    <option value="<?= $i ?>"><?= $i ?></option>
                <?php endfor; ?>
            </select>
            <button class="btn btn-primary">🛒 Add to Cart</button>
        </div>
    </form>
    <?php else: ?>
        <div class="alert alert-danger">This event is sold out.</div>
    <?php endif; ?>

    <a href="<?= BASE_URL ?>/events" class="btn btn-link mt-3 ps-0">← Back to Events</a>
</div>
</div>

<?php require_once BASE_PATH . '/src/views/layouts/footer.php'; ?>
