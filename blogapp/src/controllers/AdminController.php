<?php
require_once __DIR__ . '/../models/PostModel.php';
require_once __DIR__ . '/../models/CategoryModel.php';
require_once __DIR__ . '/../models/CommentModel.php';
require_once __DIR__ . '/../models/UserModel.php';

class AdminController {
    private $postModel;
    private $categoryModel;
    private $commentModel;
    private $userModel;

    public function __construct() {
        if (!isAdmin()) {
            flashMessage('error', 'Admin access required.');
            redirect('/blog');
        }
        $this->postModel     = new PostModel();
        $this->categoryModel = new CategoryModel();
        $this->commentModel  = new CommentModel();
        $this->userModel     = new UserModel();
    }

    public function index($param = null) {
        $totalPosts   = $this->postModel->countAll();
        $categories   = $this->categoryModel->getAll();
        $recentPosts  = $this->postModel->getAll(5, 0);
        require_once __DIR__ . '/../views/admin/dashboard.php';
    }

    // Category management
    public function categories($param = null) {
        $error = null;
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = sanitize($_POST['name'] ?? '');
            $slug = strtolower(preg_replace('/[^A-Za-z0-9-]+/', '-', $name));
            if (!empty($name)) {
                $this->categoryModel->create($name, $slug);
                flashMessage('success', 'Category added!');
                redirect('/admin/categories');
            } else {
                $error = "Category name is required.";
            }
        }
        $categories = $this->categoryModel->getAll();
        require_once __DIR__ . '/../views/admin/categories.php';
    }

    public function deleteCategory($id = null) {
        $this->categoryModel->delete($id);
        flashMessage('success', 'Category deleted.');
        redirect('/admin/categories');
    }

    // All posts (admin view)
    public function posts($param = null) {
        $posts = $this->postModel->getAll(100, 0);
        require_once __DIR__ . '/../views/admin/posts.php';
    }

    public function deletePost($id = null) {
        $this->postModel->delete($id);
        flashMessage('success', 'Post deleted.');
        redirect('/admin/posts');
    }
}
