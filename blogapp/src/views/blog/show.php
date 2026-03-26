<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<div class="row">
    <div class="col-lg-8">
        <!-- Post -->
        <article class="card mb-4">
            <?php if ($post['thumbnail']): ?>
            <img src="<?= UPLOAD_URL . htmlspecialchars($post['thumbnail']) ?>" class="card-img-top" style="height:350px;object-fit:cover;" alt="">
            <?php endif; ?>
            <div class="card-body p-4">
                <?php if ($post['category']): ?>
                <span class="category-badge mb-3 d-inline-block"><?= htmlspecialchars($post['category']) ?></span>
                <?php endif; ?>
                <h1 class="fw-bold mb-2"><?= htmlspecialchars($post['title']) ?></h1>
                <div class="d-flex gap-3 text-muted small mb-4">
                    <span><i class="bi bi-person me-1"></i><?= htmlspecialchars($post['author']) ?></span>
                    <span><i class="bi bi-calendar me-1"></i><?= date('M d, Y', strtotime($post['created_at'])) ?></span>
                </div>
                <div class="post-content"><?= nl2br(htmlspecialchars($post['content'])) ?></div>
            </div>
        </article>

        <!-- Comments -->
        <div class="card mb-4">
            <div class="card-body p-4">
                <h5 class="fw-bold mb-3"><i class="bi bi-chat-dots me-2"></i>Comments (<?= count($comments) ?>)</h5>

                <?php if (empty($comments)): ?>
                    <p class="text-muted">No comments yet. Be the first!</p>
                <?php else: ?>
                    <?php foreach ($comments as $c): ?>
                    <div class="d-flex mb-3">
                        <div class="flex-shrink-0 me-3">
                            <div class="bg-secondary text-white rounded-circle d-flex align-items-center justify-content-center" style="width:40px;height:40px;font-weight:700;">
                                <?= strtoupper(substr($c['author'], 0, 1)) ?>
                            </div>
                        </div>
                        <div class="flex-grow-1">
                            <div class="bg-light rounded p-3">
                                <strong><?= htmlspecialchars($c['author']) ?></strong>
                                <span class="text-muted small ms-2"><?= date('M d, Y', strtotime($c['created_at'])) ?></span>
                                <?php if (isAdmin() || (isLoggedIn() && $c['user_id'] == $_SESSION['user_id'])): ?>
                                <a href="<?= BASE_URL ?>/blog/deleteComment/<?= $c['id'] ?>" class="float-end text-danger small" onclick="return confirm('Delete this comment?')"><i class="bi bi-trash"></i></a>
                                <?php endif; ?>
                                <p class="mb-0 mt-1"><?= nl2br(htmlspecialchars($c['body'])) ?></p>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                <?php endif; ?>

                <!-- Comment Form -->
                <?php if (isLoggedIn()): ?>
                <hr>
                <h6 class="fw-bold mb-2">Leave a Comment</h6>
                <form method="POST" action="<?= BASE_URL ?>/blog/comment/<?= $post['id'] ?>">
                    <div class="mb-2">
                        <textarea name="body" class="form-control" rows="3" placeholder="Write your comment..." required></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary btn-sm"><i class="bi bi-send me-1"></i>Submit</button>
                </form>
                <?php else: ?>
                <hr>
                <p class="text-muted small"><a href="<?= BASE_URL ?>/auth/login">Login</a> to leave a comment.</p>
                <?php endif; ?>
            </div>
        </div>

        <a href="<?= BASE_URL ?>/blog" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Back to Blog</a>
    </div>

    <!-- Sidebar -->
    <div class="col-lg-4">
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
