<?php
// src/controllers/CartController.php
class CartController {
    private CartModel $cartModel;
    public function __construct() { $this->cartModel = new CartModel(); }

    private function refreshCount(): void {
        $_SESSION['cart_count'] = $this->cartModel->countByUser((int)$_SESSION['user_id']);
    }

    public function index(): void {
        requireAuth();
        $userId   = (int) $_SESSION['user_id'];
        $items    = $this->cartModel->getByUser($userId);
        $subtotal = array_sum(array_map(fn($i) => $i['price'] * $i['quantity'], $items));
        $total    = $subtotal;
        $pageTitle = 'Your Ticket Cart';
        require_once BASE_PATH . '/src/views/booking/cart.php';
    }

    public function add(): void {
        requireAuth();
        if (!verifyCsrf($_POST['csrf_token'] ?? '')) {
            setFlash('error', 'Invalid request.'); redirect('/cart');
        }
        $eventId  = (int) ($_POST['event_id'] ?? 0);
        $quantity = max(1, (int) ($_POST['quantity'] ?? 1));

        if ($eventId < 1) {
            setFlash('error', 'Invalid event.'); redirect('/events');
        }
        $this->cartModel->add((int)$_SESSION['user_id'], $eventId, $quantity);
        $this->refreshCount();
        setFlash('success', 'Ticket added to cart.');
        $ref = $_SERVER['HTTP_REFERER'] ?? (BASE_URL . '/cart');
        header('Location: ' . $ref); exit;
    }

    public function update(): void {
        requireAuth();
        if (!verifyCsrf($_POST['csrf_token'] ?? '')) redirect('/cart');
        $cartId   = (int) ($_POST['cart_id']  ?? 0);
        $quantity = (int) ($_POST['quantity']  ?? 1);

        if ($quantity < 1) {
            $this->cartModel->remove($cartId, (int)$_SESSION['user_id']);
        } else {
            $this->cartModel->updateQuantity($cartId, (int)$_SESSION['user_id'], $quantity);
        }
        $this->refreshCount();
        redirect('/cart');
    }

    public function remove(): void {
        requireAuth();
        if (!verifyCsrf($_POST['csrf_token'] ?? '')) redirect('/cart');
        $cartId = (int) ($_POST['cart_id'] ?? 0);
        $this->cartModel->remove($cartId, (int)$_SESSION['user_id']);
        $this->refreshCount();
        setFlash('success', 'Ticket removed.');
        redirect('/cart');
    }
}
