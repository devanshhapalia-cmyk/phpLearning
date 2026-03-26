<?php
require_once __DIR__ . '/../models/PostModel.php';
require_once __DIR__ . '/../models/CategoryModel.php';
require_once __DIR__ . '/../models/CommentModel.php';

class BlogController {
    private $postModel;
    private $categoryModel;
    private $commentModel;

    public function __construct() {
        $this->postModel     = new PostModel();
        $this->categoryModel = new CategoryModel();
        $this->commentModel  = new CommentModel();
    }

    // Home – paginated post listing
    public function index($param = null) {
        $perPage = 6;
        $page    = max(1, (int)($_GET['page'] ?? 1));
        $offset  = ($page - 1) * $perPage;
        $total   = $this->postModel->countAll();
        $pages   = ceil($total / $perPage);

        $posts      = $this->postModel->getAll($perPage, $offset);
        $categories = $this->categoryModel->getAll();
        require_once __DIR__ . '/../views/blog/index.php';
    }

    // Single post by slug
    public function show($slug = null) {
        $post = $this->postModel->findBySlug($slug);
        if (!$post) {
            require_once __DIR__ . '/../views/layouts/404.php';
            return;
        }
        $comments   = $this->commentModel->getByPost($post['id']);
        $categories = $this->categoryModel->getAll();
        require_once __DIR__ . '/../views/blog/show.php';
    }

    // Posts by category
    public function category($categoryId = null) {
        $category   = $this->categoryModel->findById($categoryId);
        $posts      = $this->postModel->getByCategory($categoryId);
        $categories = $this->categoryModel->getAll();
        require_once __DIR__ . '/../views/blog/category.php';
    }

    // Search
    public function search($param = null) {
        $keyword    = sanitize($_GET['q'] ?? '');
        $posts      = $keyword ? $this->postModel->search($keyword) : [];
        $categories = $this->categoryModel->getAll();
        require_once __DIR__ . '/../views/blog/search.php';
    }

    // Add a comment (POST)
    public function comment($postId = null) {
        if (!isLoggedIn()) {
            flashMessage('error', 'You must be logged in to comment.');
            redirect('/blog');
        }
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $body = sanitize($_POST['body'] ?? '');
            if (!empty($body)) {
                $this->commentModel->create($postId, $_SESSION['user_id'], $body);
                flashMessage('success', 'Comment added!');
            }
            // Get slug to redirect back
            $post = $this->postModel->findById($postId);
            redirect('/blog/show/' . ($post['slug'] ?? ''));
        }
        redirect('/blog');
    }

    // Delete comment (admin or own)
    public function deleteComment($commentId = null) {
        if (!isLoggedIn()) redirect('/blog');
        $comment = $this->commentModel->findById($commentId);
        if ($comment && (isAdmin() || $comment['user_id'] == $_SESSION['user_id'])) {
            $this->commentModel->delete($commentId);
            flashMessage('success', 'Comment deleted.');
        }
        redirect('/blog');
    }
}
