<?php
// src/controllers/CheckoutController.php

class CheckoutController {

    private CartModel    $cartModel;
    private AddressModel $addressModel;
    private OrderModel   $orderModel;

    public function __construct() {
        $this->cartModel    = new CartModel();
        $this->addressModel = new AddressModel();
        $this->orderModel   = new OrderModel();
    }

    // GET /checkout?address_id=X  — review page
    public function index(): void {
        requireAuth();

        $userId    = (int) $_SESSION['user_id'];
        $items     = $this->cartModel->getByUser($userId);

        if (empty($items)) {
            setFlash('error', 'Your cart is empty.');
            redirect('/cart');
        }

        // Resolve address — from query string, or default
        $addressId = (int) ($_GET['address_id'] ?? 0);
        if ($addressId > 0) {
            $address = $this->addressModel->getById($addressId, $userId);
        }
        if (empty($address)) {
            $address = $this->addressModel->getDefault($userId);
        }

        if (empty($address)) {
            setFlash('error', 'Please add a delivery address first.');
            redirect('/address');
        }

        $addresses = $this->addressModel->getByUser($userId);
        $subtotal  = array_sum(array_map(fn($i) => $i['price'] * $i['quantity'], $items));
        $shipping  = 49;
        $total     = $subtotal + $shipping;
        $pageTitle = 'Checkout';

        require_once BASE_PATH . '/src/views/checkout/index.php';
    }

    // POST /checkout/place — place the order
    public function place(): void {
        requireAuth();

        if (!verifyCsrf($_POST['csrf_token'] ?? '')) {
            setFlash('error', 'Invalid request.');
            redirect('/checkout');
        }

        $userId    = (int) $_SESSION['user_id'];
        $addressId = (int) ($_POST['address_id'] ?? 0);

        // Verify address belongs to user
        $address = $this->addressModel->getById($addressId, $userId);
        if (!$address) {
            setFlash('error', 'Invalid address selected.');
            redirect('/checkout');
        }

        $items = $this->cartModel->getByUser($userId);
        if (empty($items)) {
            setFlash('error', 'Your cart is empty.');
            redirect('/cart');
        }

        $subtotal = array_sum(array_map(fn($i) => $i['price'] * $i['quantity'], $items));
        $total    = $subtotal + 49;

        try {
            $orderId = $this->orderModel->create($userId, $addressId, $items, $total);

            // Clear cart after successful order
            $this->cartModel->clearByUser($userId);
            $_SESSION['cart_count'] = 0;

            setFlash('success', "Order #$orderId placed successfully! 🎉");
            redirect('/checkout/success?order_id=' . $orderId);

        } catch (RuntimeException $e) {
            setFlash('error', $e->getMessage());
            redirect('/cart');
        }
    }

    // GET /checkout/success
    public function success(): void {
        requireAuth();
        $userId  = (int) $_SESSION['user_id'];
        $orderId = (int) ($_GET['order_id'] ?? 0);
        $order   = $orderId ? $this->orderModel->getById($orderId, $userId) : null;

        if (!$order) {
            redirect('/products');
        }

        $pageTitle = 'Order Confirmed';
        require_once BASE_PATH . '/src/views/checkout/success.php';
    }
}
