<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<div class="row">
    <!-- Posts Grid -->
    <div class="col-lg-8">
        <h4 class="fw-bold mb-4"><i class="bi bi-newspaper me-2"></i>Latest Posts</h4>
        <?php if (empty($posts)): ?>
            <div class="text-center py-5 text-muted">
                <i class="bi bi-journal-x fs-1"></i>
                <p class="mt-2">No posts yet. Be the first to write!</p>
                <?php if (isLoggedIn()): ?>
                <a href="<?= BASE_URL ?>/post/create" class="btn btn-primary">Write a Post</a>
                <?php endif; ?>
            </div>
        <?php else: ?>
        <div class="row row-cols-1 row-cols-md-2 g-4 mb-4">
            <?php foreach ($posts as $post): ?>
            <div class="col">
                <div class="card h-100">
                    <?php if ($post['thumbnail']): ?>
                    <img src="<?= UPLOAD_URL . htmlspecialchars($post['thumbnail']) ?>" class="card-img-top" alt="">
                    <?php else: ?>
                    <div class="card-img-top d-flex align-items-center justify-content-center bg-light">
                        <i class="bi bi-image fs-1 text-muted"></i>
                    </div>
                    <?php endif; ?>
                    <div class="card-body">
                        <?php if ($post['category']): ?>
                        <span class="category-badge mb-2 d-inline-block"><?= htmlspecialchars($post['category']) ?></span>
                        <?php endif; ?>
                        <h5 class="card-title">
                            <a href="<?= BASE_URL ?>/blog/show/<?= htmlspecialchars($post['slug']) ?>" class="text-decoration-none text-dark">
                                <?= htmlspecialchars($post['title']) ?>
                            </a>
                        </h5>
                        <p class="card-text text-muted small"><?= htmlspecialchars($post['excerpt'] ?: substr(strip_tags($post['content']), 0, 100)) ?>...</p>
                    </div>
                    <div class="card-footer bg-transparent d-flex justify-content-between align-items-center">
                        <small class="text-muted"><i class="bi bi-person me-1"></i><?= htmlspecialchars($post['author']) ?></small>
                        <small class="text-muted"><i class="bi bi-clock me-1"></i><?= date('M d, Y', strtotime($post['created_at'])) ?></small>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <!-- Pagination -->
        <?php if ($pages > 1): ?>
        <nav>
            <ul class="pagination justify-content-center">
                <?php for ($i = 1; $i <= $pages; $i++): ?>
                <li class="page-item <?= $i === $page ? 'active' : '' ?>">
                    <a class="page-link" href="?page=<?= $i ?>"><?= $i ?></a>
                </li>
                <?php endfor; ?>
            </ul>
        </nav>
        <?php endif; ?>
        <?php endif; ?>
    </div>

    <!-- Sidebar -->
    <div class="col-lg-4">
        <?php if (isLoggedIn()): ?>
        <div class="sidebar-widget text-center">
            <h6 class="fw-bold mb-3">Got something to say?</h6>
            <a href="<?= BASE_URL ?>/post/create" class="btn btn-primary w-100">
                <i class="bi bi-plus-lg me-2"></i>Write a Post
            </a>
        </div>
        <?php endif; ?>

        <div class="sidebar-widget">
            <h6 class="fw-bold mb-3"><i class="bi bi-tag me-2"></i>Categories</h6>
            <ul class="list-unstyled mb-0">
                <?php foreach ($categories as $cat): ?>
                <li class="mb-1">
                    <a href="<?= BASE_URL ?>/blog/category/<?= $cat['id'] ?>" class="text-decoration-none text-dark">
                        <i class="bi bi-chevron-right me-1 small"></i><?= htmlspecialchars($cat['name']) ?>
                    </a>
                </li>
                <?php endforeach; ?>
                <?php if (empty($categories)): ?><li class="text-muted small">No categories yet.</li><?php endif; ?>
            </ul>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
