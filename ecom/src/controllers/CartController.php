<?php
// src/controllers/CartController.php

class CartController {

    private CartModel $cartModel;

    public function __construct() {
        $this->cartModel = new CartModel();
    }

    // Refresh cart count in session — called after every cart mutation
    private function refreshCartCount(): void {
        $_SESSION['cart_count'] = $this->cartModel->countByUser((int)$_SESSION['user_id']);
    }

    // GET /cart
    public function index(): void {
        requireAuth();

        $userId    = (int) $_SESSION['user_id'];
        $items     = $this->cartModel->getByUser($userId);
        $subtotal  = array_sum(array_map(fn($i) => $i['price'] * $i['quantity'], $items));
        $shipping  = $subtotal > 0 ? 49 : 0;
        $total     = $subtotal + $shipping;
        $pageTitle = 'Your Cart';

        require_once BASE_PATH . '/src/views/cart/index.php';
    }

    // POST /cart/add
    public function add(): void {
        requireAuth();

        if (!verifyCsrf($_POST['csrf_token'] ?? '')) {
            setFlash('error', 'Invalid request.');
            redirect('/cart');
        }

        $productId = (int) ($_POST['product_id'] ?? 0);
        $quantity  = max(1, (int) ($_POST['quantity'] ?? 1));

        if ($productId < 1) {
            setFlash('error', 'Invalid product.');
            redirect('/products');
        }

        $this->cartModel->add((int)$_SESSION['user_id'], $productId, $quantity);
        $this->refreshCartCount();

        setFlash('success', 'Item added to cart.');
        // Go back to where they came from, or cart
        $ref = $_SERVER['HTTP_REFERER'] ?? (BASE_URL . '/cart');
        header('Location: ' . $ref);
        exit;
    }

    // POST /cart/update
    public function update(): void {
        requireAuth();

        if (!verifyCsrf($_POST['csrf_token'] ?? '')) {
            redirect('/cart');
        }

        $cartId   = (int) ($_POST['cart_id']  ?? 0);
        $quantity = (int) ($_POST['quantity']  ?? 1);

        if ($quantity < 1) {
            $this->cartModel->remove($cartId, (int)$_SESSION['user_id']);
        } else {
            $this->cartModel->updateQuantity($cartId, (int)$_SESSION['user_id'], $quantity);
        }

        $this->refreshCartCount();
        redirect('/cart');
    }

    // POST /cart/remove
    public function remove(): void {
        requireAuth();

        if (!verifyCsrf($_POST['csrf_token'] ?? '')) {
            redirect('/cart');
        }

        $cartId = (int) ($_POST['cart_id'] ?? 0);
        $this->cartModel->remove($cartId, (int)$_SESSION['user_id']);
        $this->refreshCartCount();

        setFlash('success', 'Item removed from cart.');
        redirect('/cart');
    }
}
