<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<div class="row">
    <div class="col-lg-8">
        <h4 class="fw-bold mb-1">
            <i class="bi bi-search me-2"></i>Search Results
        </h4>
        <p class="text-muted mb-4">
            <?php if ($keyword): ?>
                Showing results for: <strong>"<?= htmlspecialchars($keyword) ?>"</strong>
                — <?= count($posts) ?> post(s) found
            <?php else: ?>
                Enter a keyword to search posts.
            <?php endif; ?>
        </p>

        <?php if (empty($posts) && $keyword): ?>
            <div class="text-center py-5 text-muted">
                <i class="bi bi-emoji-frown fs-1"></i>
                <p class="mt-2">No posts matched your search.</p>
                <a href="<?= BASE_URL ?>/blog" class="btn btn-outline-primary">Browse All Posts</a>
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
                        <p class="card-text text-muted small">
                            <?= htmlspecialchars(substr(strip_tags($post['content']), 0, 100)) ?>...
                        </p>
                    </div>
                    <div class="card-footer bg-transparent d-flex justify-content-between">
                        <small class="text-muted"><i class="bi bi-person me-1"></i><?= htmlspecialchars($post['author']) ?></small>
                        <small class="text-muted"><i class="bi bi-clock me-1"></i><?= date('M d, Y', strtotime($post['created_at'])) ?></small>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>

    <!-- Sidebar -->
    <div class="col-lg-4">
        <div class="sidebar-widget">
            <h6 class="fw-bold mb-3"><i class="bi bi-search me-2"></i>Search Again</h6>
            <form action="<?= BASE_URL ?>/blog/search" method="GET">
                <div class="input-group">
                    <input type="text" name="q" class="form-control" placeholder="Search..." value="<?= htmlspecialchars($keyword) ?>">
                    <button class="btn btn-primary" type="submit"><i class="bi bi-search"></i></button>
                </div>
            </form>
        </div>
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
            </ul>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
