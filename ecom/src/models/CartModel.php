<?php
// src/models/CartModel.php

class CartModel {

    private PDO $db;

    public function __construct() {
        $this->db = getDB();
    }

    // Get all cart items for a user with product details joined
    public function getByUser(int $userId): array {
        $stmt = $this->db->prepare(
            'SELECT c.id, c.quantity, p.id AS product_id, p.name, p.price, p.image, p.stock
             FROM cart c
             JOIN products p ON p.id = c.product_id
             WHERE c.user_id = ?
             ORDER BY c.id DESC'
        );
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }

    // Add or increment quantity if item already in cart
    public function add(int $userId, int $productId, int $quantity = 1): void {
        // Check if already in cart
        $stmt = $this->db->prepare(
            'SELECT id, quantity FROM cart WHERE user_id = ? AND product_id = ? LIMIT 1'
        );
        $stmt->execute([$userId, $productId]);
        $existing = $stmt->fetch();

        if ($existing) {
            $this->db->prepare('UPDATE cart SET quantity = quantity + ? WHERE id = ?')
                     ->execute([$quantity, $existing['id']]);
        } else {
            $this->db->prepare('INSERT INTO cart (user_id, product_id, quantity) VALUES (?, ?, ?)')
                     ->execute([$userId, $productId, $quantity]);
        }
    }

    // Update quantity for a specific cart row
    public function updateQuantity(int $cartId, int $userId, int $quantity): void {
        $this->db->prepare(
            'UPDATE cart SET quantity = ? WHERE id = ? AND user_id = ?'
        )->execute([$quantity, $cartId, $userId]);
    }

    // Remove a single item
    public function remove(int $cartId, int $userId): void {
        $this->db->prepare('DELETE FROM cart WHERE id = ? AND user_id = ?')
                 ->execute([$cartId, $userId]);
    }

    // Clear entire cart — called after checkout
    public function clearByUser(int $userId): void {
        $this->db->prepare('DELETE FROM cart WHERE user_id = ?')->execute([$userId]);
    }

    // Count total items in cart (sum of quantities) — used in navbar badge
    public function countByUser(int $userId): int {
        $stmt = $this->db->prepare('SELECT COALESCE(SUM(quantity), 0) FROM cart WHERE user_id = ?');
        $stmt->execute([$userId]);
        return (int) $stmt->fetchColumn();
    }
}
