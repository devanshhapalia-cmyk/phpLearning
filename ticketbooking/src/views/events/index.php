<?php require_once BASE_PATH . '/src/views/layouts/header.php'; ?>

<h3 class="mb-4">🎟 Upcoming Events</h3>

<div class="row g-4">
<?php foreach ($events as $event): ?>
<div class="col-md-6 col-lg-3">
    <div class="card h-100 shadow-sm">
        <div class="card-body d-flex flex-column">
            <h5 class="card-title"><?= e($event['title']) ?></h5>
            <p class="text-muted small mb-1">📍 <?= e($event['venue']) ?></p>
            <p class="text-muted small mb-2">📅 <?= date('d M Y, g:i A', strtotime($event['event_date'])) ?></p>
            <p class="card-text flex-grow-1"><?= e(mb_strimwidth($event['description'], 0, 80, '...')) ?></p>
            <div class="d-flex justify-content-between align-items-center mt-3">
                <span class="fw-bold text-success">₹<?= number_format($event['price'], 2) ?></span>
                <span class="badge bg-<?= $event['seats_left'] > 0 ? 'info' : 'danger' ?> text-dark">
                    <?= $event['seats_left'] > 0 ? $event['seats_left'] . ' seats left' : 'Sold Out' ?>
                </span>
            </div>
            <a href="<?= BASE_URL ?>/event?id=<?= $event['id'] ?>" class="btn btn-outline-primary btn-sm mt-3">View Details</a>
        </div>
    </div>
</div>
<?php endforeach; ?>
<?php if (empty($events)): ?>
    <p class="text-muted">No upcoming events at the moment.</p>
<?php endif; ?>
</div>

<?php require_once BASE_PATH . '/src/views/layouts/footer.php'; ?>
