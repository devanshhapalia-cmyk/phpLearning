<?php
$pageTitle = '404 Not Found';
require_once BASE_PATH . '/src/views/layouts/header.php';
?>
<div class="text-center" style="padding:var(--sp-16) 0;">
  <h1 style="font-size:6rem;font-weight:800;color:var(--accent);">404</h1>
  <p class="text-muted" style="font-size:var(--text-lg);margin-bottom:var(--sp-6);">Page not found.</p>
  <a href="<?= BASE_URL ?>/" class="btn btn-primary">Go Home</a>
</div>
<?php require_once BASE_PATH . '/src/views/layouts/footer.php'; ?>
