<?php
// src/models/OrderModel.php

class OrderModel {

    private PDO $db;

    public function __construct() {
        $this->db = getDB();
    }

    // Create order + order_items in a transaction — atomic, all or nothing
    public function create(int $userId, int $addressId, array $cartItems, float $total): int {
        $this->db->beginTransaction();
        try {
            // Insert order
            $stmt = $this->db->prepare(
                'INSERT INTO orders (user_id, address_id, total) VALUES (?, ?, ?)'
            );
            $stmt->execute([$userId, $addressId, $total]);
            $orderId = (int) $this->db->lastInsertId();

            // Insert each item and decrement stock
            $itemStmt  = $this->db->prepare(
                'INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)'
            );
            $stockStmt = $this->db->prepare(
                'UPDATE products SET stock = stock - ? WHERE id = ? AND stock >= ?'
            );

            foreach ($cartItems as $item) {
                $itemStmt->execute([$orderId, $item['product_id'], $item['quantity'], $item['price']]);
                $rows = $stockStmt->execute([$item['quantity'], $item['product_id'], $item['quantity']]);
                // If stock update affected 0 rows the item was out of stock
                if ($stockStmt->rowCount() === 0) {
                    throw new RuntimeException("Insufficient stock for: {$item['name']}");
                }
            }

            $this->db->commit();
            return $orderId;

        } catch (Throwable $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    public function getById(int $orderId, int $userId): ?array {
        $stmt = $this->db->prepare(
            'SELECT o.*, a.full_name, a.line1, a.line2, a.city, a.state, a.pincode
             FROM orders o
             JOIN addresses a ON a.id = o.address_id
             WHERE o.id = ? AND o.user_id = ? LIMIT 1'
        );
        $stmt->execute([$orderId, $userId]);
        $order = $stmt->fetch();
        if (!$order) return null;

        // Attach items
        $stmt = $this->db->prepare(
            'SELECT oi.*, p.name FROM order_items oi JOIN products p ON p.id = oi.product_id WHERE oi.order_id = ?'
        );
        $stmt->execute([$orderId]);
        $order['items'] = $stmt->fetchAll();

        return $order;
    }
}
