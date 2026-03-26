<?php
// src/models/CartModel.php
class CartModel {
    private PDO $db;
    public function __construct() { $this->db = getDB(); }

    public function getByUser(int $userId): array {
        $stmt = $this->db->prepare(
            'SELECT c.id, c.quantity,
                    e.id AS event_id, e.title, e.price, e.event_date, e.venue, e.seats_left
             FROM booking_cart c
             JOIN events e ON e.id = c.event_id
             WHERE c.user_id = ?
             ORDER BY c.id DESC'
        );
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }

    public function add(int $userId, int $eventId, int $qty = 1): void {
        $stmt = $this->db->prepare(
            'SELECT id, quantity FROM booking_cart WHERE user_id = ? AND event_id = ? LIMIT 1'
        );
        $stmt->execute([$userId, $eventId]);
        $existing = $stmt->fetch();

        if ($existing) {
            $this->db->prepare('UPDATE booking_cart SET quantity = quantity + ? WHERE id = ?')
                     ->execute([$qty, $existing['id']]);
        } else {
            $this->db->prepare('INSERT INTO booking_cart (user_id, event_id, quantity) VALUES (?, ?, ?)')
                     ->execute([$userId, $eventId, $qty]);
        }
    }

    public function updateQuantity(int $cartId, int $userId, int $qty): void {
        $this->db->prepare(
            'UPDATE booking_cart SET quantity = ? WHERE id = ? AND user_id = ?'
        )->execute([$qty, $cartId, $userId]);
    }

    public function remove(int $cartId, int $userId): void {
        $this->db->prepare('DELETE FROM booking_cart WHERE id = ? AND user_id = ?')
                 ->execute([$cartId, $userId]);
    }

    public function clearByUser(int $userId): void {
        $this->db->prepare('DELETE FROM booking_cart WHERE user_id = ?')->execute([$userId]);
    }

    public function countByUser(int $userId): int {
        $stmt = $this->db->prepare('SELECT COALESCE(SUM(quantity),0) FROM booking_cart WHERE user_id = ?');
        $stmt->execute([$userId]);
        return (int) $stmt->fetchColumn();
    }
}
