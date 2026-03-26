<?php require_once BASE_PATH . '/src/views/layouts/header.php'; ?>

<h3 class="mb-4">🛒 Your Ticket Cart</h3>

<?php if (empty($items)): ?>
    <div class="alert alert-info">Your cart is empty. <a href="<?= BASE_URL ?>/events">Browse events</a>.</div>
<?php else: ?>

<div class="table-responsive mb-4">
<table class="table align-middle">
    <thead class="table-light">
        <tr>
            <th>Event</th>
            <th>Date</th>
            <th>Price / Ticket</th>
            <th>Quantity</th>
            <th>Subtotal</th>
            <th></th>
        </tr>
    </thead>
    <tbody>
    <?php foreach ($items as $item): ?>
    <tr>
        <td>
            <strong><?= e($item['title']) ?></strong><br>
            <small class="text-muted"><?= e($item['venue']) ?></small>
        </td>
        <td><?= date('d M Y', strtotime($item['event_date'])) ?></td>
        <td>₹<?= number_format($item['price'], 2) ?></td>
        <td>
            <form method="POST" action="<?= BASE_URL ?>/cart/update" class="d-flex align-items-center gap-2">
                <input type="hidden" name="csrf_token" value="<?= generateCsrf() ?>">
                <input type="hidden" name="cart_id"    value="<?= $item['id'] ?>">
                <input type="number" name="quantity" value="<?= $item['quantity'] ?>"
                       min="1" max="<?= $item['seats_left'] + $item['quantity'] ?>"
                       class="form-control form-control-sm" style="width:70px">
                <button class="btn btn-sm btn-outline-secondary">Update</button>
            </form>
        </td>
        <td>₹<?= number_format($item['price'] * $item['quantity'], 2) ?></td>
        <td>
            <form method="POST" action="<?= BASE_URL ?>/cart/remove">
                <input type="hidden" name="csrf_token" value="<?= generateCsrf() ?>">
                <input type="hidden" name="cart_id"    value="<?= $item['id'] ?>">
                <button class="btn btn-sm btn-outline-danger">Remove</button>
            </form>
        </td>
    </tr>
    <?php endforeach; ?>
    </tbody>
</table>
</div>

<div class="row justify-content-end">
    <div class="col-md-4">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between fs-5 fw-bold">
                    <span>Total</span>
                    <span>₹<?= number_format($total, 2) ?></span>
                </div>
                <a href="<?= BASE_URL ?>/booking" class="btn btn-success w-100 mt-3">Proceed to Booking →</a>
            </div>
        </div>
    </div>
</div>

<?php endif; ?>

<?php require_once BASE_PATH . '/src/views/layouts/footer.php'; ?>
