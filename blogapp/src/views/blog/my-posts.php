<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0"><i class="bi bi-journals me-2"></i>My Posts</h4>
    <a href="<?= BASE_URL ?>/post/create" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i>New Post
    </a>
</div>

<?php if (empty($posts)): ?>
    <div class="text-center py-5 text-muted">
        <i class="bi bi-journal-x fs-1"></i>
        <p class="mt-2">You haven't written any posts yet.</p>
        <a href="<?= BASE_URL ?>/post/create" class="btn btn-primary">Write Your First Post</a>
    </div>
<?php else: ?>
<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-dark">
                <tr>
                    <th>#</th>
                    <th>Title</th>
                    <th>Category</th>
                    <th>Status</th>
                    <th>Date</th>
                    <th class="text-center">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($posts as $i => $post): ?>
                <tr>
                    <td class="text-muted small"><?= $i + 1 ?></td>
                    <td>
                        <a href="<?= BASE_URL ?>/blog/show/<?= htmlspecialchars($post['slug']) ?>" class="fw-semibold text-decoration-none text-dark" target="_blank">
                            <?= htmlspecialchars($post['title']) ?>
                            <i class="bi bi-box-arrow-up-right small ms-1 text-muted"></i>
                        </a>
                    </td>
                    <td>
                        <?php if ($post['category']): ?>
                        <span class="category-badge"><?= htmlspecialchars($post['category']) ?></span>
                        <?php else: ?>
                        <span class="text-muted small">—</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <?php if ($post['status'] === 'published'): ?>
                        <span class="badge bg-success">Published</span>
                        <?php else: ?>
                        <span class="badge bg-secondary">Draft</span>
                        <?php endif; ?>
                    </td>
                    <td class="small text-muted"><?= date('M d, Y', strtotime($post['created_at'])) ?></td>
                    <td class="text-center">
                        <a href="<?= BASE_URL ?>/post/edit/<?= $post['id'] ?>" class="btn btn-sm btn-outline-primary me-1">
                            <i class="bi bi-pencil"></i> Edit
                        </a>
                        <a href="<?= BASE_URL ?>/post/delete/<?= $post['id'] ?>" class="btn btn-sm btn-outline-danger"
                           onclick="return confirm('Delete this post? This cannot be undone.')">
                            <i class="bi bi-trash"></i> Delete
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php endif; ?>
<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
