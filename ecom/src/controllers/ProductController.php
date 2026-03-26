<?php
// src/controllers/ProductController.php

class ProductController {

    private ProductModel $model;

    public function __construct() {
        $this->model = new ProductModel();
    }

    public function index(): void {
        $products  = $this->model->getAll();
        $pageTitle = 'Products';
        require_once BASE_PATH . '/src/views/products/index.php';
    }

    public function show(): void {
        $id      = (int) ($_GET['id'] ?? 0);
        $product = $this->model->getById($id);

        if (!$product) {
            http_response_code(404);
            require_once BASE_PATH . '/src/views/layouts/404.php';
            return;
        }

        $pageTitle = $product['name'];
        require_once BASE_PATH . '/src/views/products/show.php';
    }
}
