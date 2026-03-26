<?php
// src/models/BookingModel.php
class BookingModel {
    private PDO $db;
    public function __construct() { $this->db = getDB(); }

    // Create booking atomically — reduces seats, stores items
    public function create(int $userId, array $cartItems, float $total): int {
        $this->db->beginTransaction();
        try {
            $this->db->prepare('INSERT INTO bookings (user_id, total) VALUES (?, ?)')
                     ->execute([$userId, $total]);
            $bookingId = (int) $this->db->lastInsertId();

            $itemStmt = $this->db->prepare(
                'INSERT INTO booking_items (booking_id, event_id, quantity, price) VALUES (?, ?, ?, ?)'
            );
            $seatStmt = $this->db->prepare(
                'UPDATE events SET seats_left = seats_left - ? WHERE id = ? AND seats_left >= ?'
            );

            foreach ($cartItems as $item) {
                $itemStmt->execute([$bookingId, $item['event_id'], $item['quantity'], $item['price']]);
                $seatStmt->execute([$item['quantity'], $item['event_id'], $item['quantity']]);
                if ($seatStmt->rowCount() === 0) {
                    throw new RuntimeException("Not enough seats for: {$item['title']}");
                }
            }

            $this->db->commit();
            return $bookingId;
        } catch (Throwable $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    public function getById(int $bookingId, int $userId): ?array {
        $stmt = $this->db->prepare(
            'SELECT * FROM bookings WHERE id = ? AND user_id = ? LIMIT 1'
        );
        $stmt->execute([$bookingId, $userId]);
        $booking = $stmt->fetch();
        if (!$booking) return null;

        $stmt = $this->db->prepare(
            'SELECT bi.*, e.title, e.venue, e.event_date
             FROM booking_items bi
             JOIN events e ON e.id = bi.event_id
             WHERE bi.booking_id = ?'
        );
        $stmt->execute([$bookingId]);
        $booking['items'] = $stmt->fetchAll();
        return $booking;
    }

    public function getByUser(int $userId): array {
        $stmt = $this->db->prepare(
            'SELECT * FROM bookings WHERE user_id = ? ORDER BY created_at DESC'
        );
        $stmt->execute([$userId]);
        $bookings = $stmt->fetchAll();

        foreach ($bookings as &$b) {
            $stmt = $this->db->prepare(
                'SELECT bi.*, e.title FROM booking_items bi JOIN events e ON e.id = bi.event_id WHERE bi.booking_id = ?'
            );
            $stmt->execute([$b['id']]);
            $b['items'] = $stmt->fetchAll();
        }
        return $bookings;
    }
}
