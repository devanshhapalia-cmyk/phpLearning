<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0"><i class="bi bi-shield-lock me-2"></i>Admin Dashboard</h4>
    <span class="badge bg-danger fs-6">Admin Panel</span>
</div>

<!-- Stats Row -->
<div class="row g-4 mb-4">
    <div class="col-md-4">
        <div class="card text-center p-4">
            <i class="bi bi-newspaper fs-1 text-primary mb-2"></i>
            <h2 class="fw-bold"><?= $totalPosts ?></h2>
            <p class="text-muted mb-0">Published Posts</p>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-center p-4">
            <i class="bi bi-tags fs-1 text-success mb-2"></i>
            <h2 class="fw-bold"><?= count($categories) ?></h2>
            <p class="text-muted mb-0">Categories</p>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-center p-4">
            <i class="bi bi-people fs-1 text-warning mb-2"></i>
            <h2 class="fw-bold">—</h2>
            <p class="text-muted mb-0">Total Users</p>
        </div>
    </div>
</div>

<!-- Quick Links -->
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <a href="<?= BASE_URL ?>/admin/categories" class="btn btn-outline-primary w-100 py-3">
            <i class="bi bi-tags d-block fs-4 mb-1"></i>Manage Categories
        </a>
    </div>
    <div class="col-md-3">
        <a href="<?= BASE_URL ?>/admin/posts" class="btn btn-outline-danger w-100 py-3">
            <i class="bi bi-journals d-block fs-4 mb-1"></i>Manage All Posts
        </a>
    </div>
    <div class="col-md-3">
        <a href="<?= BASE_URL ?>/post/create" class="btn btn-outline-success w-100 py-3">
            <i class="bi bi-plus-circle d-block fs-4 mb-1"></i>New Post
        </a>
    </div>
    <div class="col-md-3">
        <a href="<?= BASE_URL ?>/blog" class="btn btn-outline-secondary w-100 py-3">
            <i class="bi bi-eye d-block fs-4 mb-1"></i>View Blog
        </a>
    </div>
</div>

<!-- Recent Posts Table -->
<div class="card">
    <div class="card-body">
        <h5 class="fw-bold mb-3"><i class="bi bi-clock-history me-2"></i>Recent Posts</h5>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>Title</th>
                        <th>Author</th>
                        <th>Category</th>
                        <th>Date</th>
                        <th class="text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($recentPosts as $post): ?>
                    <tr>
                        <td>
                            <a href="<?= BASE_URL ?>/blog/show/<?= htmlspecialchars($post['slug']) ?>" class="text-decoration-none text-dark fw-semibold" target="_blank">
                                <?= htmlspecialchars($post['title']) ?>
                            </a>
                        </td>
                        <td class="text-muted small"><?= htmlspecialchars($post['author']) ?></td>
                        <td>
                            <?php if ($post['category']): ?>
                            <span class="category-badge"><?= htmlspecialchars($post['category']) ?></span>
                            <?php else: ?><span class="text-muted">—</span><?php endif; ?>
                        </td>
                        <td class="text-muted small"><?= date('M d, Y', strtotime($post['created_at'])) ?></td>
                        <td class="text-center">
                            <a href="<?= BASE_URL ?>/post/edit/<?= $post['id'] ?>" class="btn btn-sm btn-outline-primary me-1">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <a href="<?= BASE_URL ?>/admin/deletePost/<?= $post['id'] ?>" class="btn btn-sm btn-outline-danger"
                               onclick="return confirm('Delete this post?')">
                                <i class="bi bi-trash"></i>
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
