<?php
// src/controllers/BookingController.php
class BookingController {
    private CartModel    $cartModel;
    private BookingModel $bookingModel;
    public function __construct() {
        $this->cartModel    = new CartModel();
        $this->bookingModel = new BookingModel();
    }

    // GET /booking — review before confirming
    public function index(): void {
        requireAuth();
        $userId = (int) $_SESSION['user_id'];
        $items  = $this->cartModel->getByUser($userId);
        if (empty($items)) {
            setFlash('error', 'Your cart is empty.'); redirect('/cart');
        }
        $total     = array_sum(array_map(fn($i) => $i['price'] * $i['quantity'], $items));
        $pageTitle = 'Confirm Booking';
        require_once BASE_PATH . '/src/views/booking/index.php';
    }

    // POST /booking/place
    public function place(): void {
        requireAuth();
        if (!verifyCsrf($_POST['csrf_token'] ?? '')) {
            setFlash('error', 'Invalid request.'); redirect('/booking');
        }
        $userId = (int) $_SESSION['user_id'];
        $items  = $this->cartModel->getByUser($userId);
        if (empty($items)) {
            setFlash('error', 'Your cart is empty.'); redirect('/cart');
        }
        $total = array_sum(array_map(fn($i) => $i['price'] * $i['quantity'], $items));

        try {
            $bookingId = $this->bookingModel->create($userId, $items, $total);
            $this->cartModel->clearByUser($userId);
            $_SESSION['cart_count'] = 0;
            setFlash('success', "Booking #$bookingId confirmed! 🎉");
            redirect('/booking/success?booking_id=' . $bookingId);
        } catch (RuntimeException $e) {
            setFlash('error', $e->getMessage());
            redirect('/cart');
        }
    }

    // GET /booking/success
    public function success(): void {
        requireAuth();
        $userId    = (int) $_SESSION['user_id'];
        $bookingId = (int) ($_GET['booking_id'] ?? 0);
        $booking   = $bookingId ? $this->bookingModel->getById($bookingId, $userId) : null;
        if (!$booking) redirect('/events');
        $pageTitle = 'Booking Confirmed';
        require_once BASE_PATH . '/src/views/booking/success.php';
    }

    // GET /my-bookings
    public function myBookings(): void {
        requireAuth();
        $userId    = (int) $_SESSION['user_id'];
        $bookings  = $this->bookingModel->getByUser($userId);
        $pageTitle = 'My Bookings';
        require_once BASE_PATH . '/src/views/booking/my-bookings.php';
    }
}
