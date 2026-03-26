<?php
require_once __DIR__ . '/../models/PostModel.php';
require_once __DIR__ . '/../models/CategoryModel.php';

class PostController {
    private $postModel;
    private $categoryModel;

    public function __construct() {
        $this->postModel     = new PostModel();
        $this->categoryModel = new CategoryModel();
    }

    // My posts dashboard
    public function myPosts($param = null) {
        if (!isLoggedIn()) redirect('/auth/login');
        $posts = $this->postModel->getByUser($_SESSION['user_id']);
        require_once __DIR__ . '/../views/blog/my-posts.php';
    }

    // Create form
    public function create($param = null) {
        if (!isLoggedIn()) redirect('/auth/login');
        $categories = $this->categoryModel->getAll();
        $error = null;
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $title      = sanitize($_POST['title'] ?? '');
            $content    = $_POST['content'] ?? '';
            $excerpt    = sanitize($_POST['excerpt'] ?? '');
            $categoryId = (int)($_POST['category_id'] ?? 0);
            $status     = $_POST['status'] ?? 'draft';
            $thumbnail  = '';

            // Handle thumbnail upload
            if (!empty($_FILES['thumbnail']['name'])) {
                $ext       = pathinfo($_FILES['thumbnail']['name'], PATHINFO_EXTENSION);
                $filename  = uniqid() . '.' . $ext;
                $dest      = UPLOAD_DIR . $filename;
                if (move_uploaded_file($_FILES['thumbnail']['tmp_name'], $dest)) {
                    $thumbnail = $filename;
                }
            }

            if (empty($title) || empty($content)) {
                $error = "Title and content are required.";
            } else {
                $slug = $this->postModel->generateSlug($title);
                $this->postModel->create($title, $slug, $content, $excerpt, $categoryId, $_SESSION['user_id'], $thumbnail, $status);
                flashMessage('success', 'Post created successfully!');
                redirect('/post/myPosts');
            }
        }
        require_once __DIR__ . '/../views/blog/create.php';
    }

    // Edit form
    public function edit($id = null) {
        if (!isLoggedIn()) redirect('/auth/login');
        $post = $this->postModel->findById($id);
        if (!$post || ($post['user_id'] != $_SESSION['user_id'] && !isAdmin())) {
            redirect('/post/myPosts');
        }
        $categories = $this->categoryModel->getAll();
        $error = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $title      = sanitize($_POST['title'] ?? '');
            $content    = $_POST['content'] ?? '';
            $excerpt    = sanitize($_POST['excerpt'] ?? '');
            $categoryId = (int)($_POST['category_id'] ?? 0);
            $status     = $_POST['status'] ?? 'draft';
            $thumbnail  = null;

            if (!empty($_FILES['thumbnail']['name'])) {
                $ext      = pathinfo($_FILES['thumbnail']['name'], PATHINFO_EXTENSION);
                $filename = uniqid() . '.' . $ext;
                $dest     = UPLOAD_DIR . $filename;
                if (move_uploaded_file($_FILES['thumbnail']['tmp_name'], $dest)) {
                    $thumbnail = $filename;
                }
            }

            if (empty($title) || empty($content)) {
                $error = "Title and content are required.";
            } else {
                $slug = $this->postModel->generateSlug($title);
                $this->postModel->update($id, $title, $slug, $content, $excerpt, $categoryId, $thumbnail, $status);
                flashMessage('success', 'Post updated!');
                redirect('/post/myPosts');
            }
        }
        require_once __DIR__ . '/../views/blog/edit.php';
    }

    // Delete post
    public function delete($id = null) {
        if (!isLoggedIn()) redirect('/auth/login');
        $post = $this->postModel->findById($id);
        if ($post && ($post['user_id'] == $_SESSION['user_id'] || isAdmin())) {
            $this->postModel->delete($id);
            flashMessage('success', 'Post deleted.');
        }
        redirect('/post/myPosts');
    }
}
