<?php
// src/models/EventModel.php
class EventModel {
    private PDO $db;
    public function __construct() { $this->db = getDB(); }

    public function getAll(): array {
        return $this->db->query('SELECT * FROM events ORDER BY event_date ASC')->fetchAll();
    }
    public function getById(int $id): ?array {
        $stmt = $this->db->prepare('SELECT * FROM events WHERE id = ? LIMIT 1');
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }
    // Decrement seats after booking confirmed
    public function decrementSeats(int $eventId, int $qty): bool {
        $stmt = $this->db->prepare(
            'UPDATE events SET seats_left = seats_left - ? WHERE id = ? AND seats_left >= ?'
        );
        $stmt->execute([$qty, $eventId, $qty]);
        return $stmt->rowCount() > 0;
    }
}
