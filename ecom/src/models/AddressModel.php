<?php
// src/models/AddressModel.php

class AddressModel {

    private PDO $db;

    public function __construct() {
        $this->db = getDB();
    }

    public function getByUser(int $userId): array {
        $stmt = $this->db->prepare('SELECT * FROM addresses WHERE user_id = ? ORDER BY is_default DESC, id DESC');
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }

    public function getById(int $id, int $userId): ?array {
        $stmt = $this->db->prepare('SELECT * FROM addresses WHERE id = ? AND user_id = ? LIMIT 1');
        $stmt->execute([$id, $userId]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function save(array $data): int {
        // If this is marked default, clear others first
        if (!empty($data['is_default'])) {
            $this->db->prepare('UPDATE addresses SET is_default = 0 WHERE user_id = ?')
                     ->execute([$data['user_id']]);
        }

        if (!empty($data['id'])) {
            // Update existing
            $stmt = $this->db->prepare(
                'UPDATE addresses
                 SET full_name=?, phone=?, line1=?, line2=?, city=?, state=?, pincode=?, is_default=?
                 WHERE id=? AND user_id=?'
            );
            $stmt->execute([
                $data['full_name'], $data['phone'], $data['line1'], $data['line2'],
                $data['city'], $data['state'], $data['pincode'],
                $data['is_default'] ? 1 : 0,
                $data['id'], $data['user_id']
            ]);
            return (int) $data['id'];
        } else {
            // Insert new
            $stmt = $this->db->prepare(
                'INSERT INTO addresses (user_id, full_name, phone, line1, line2, city, state, pincode, is_default)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)'
            );
            $stmt->execute([
                $data['user_id'], $data['full_name'], $data['phone'],
                $data['line1'], $data['line2'], $data['city'],
                $data['state'], $data['pincode'], $data['is_default'] ? 1 : 0
            ]);
            return (int) $this->db->lastInsertId();
        }
    }

    public function getDefault(int $userId): ?array {
        $stmt = $this->db->prepare(
            'SELECT * FROM addresses WHERE user_id = ? ORDER BY is_default DESC, id DESC LIMIT 1'
        );
        $stmt->execute([$userId]);
        $row = $stmt->fetch();
        return $row ?: null;
    }
}
