<?php
// src/models/UserModel.php
// WHY a model? Keeps SQL out of controllers. One place to change DB logic.

class UserModel {

    private PDO $db;

    public function __construct() {
        $this->db = getDB();
    }

    // Find user by email — used during login
    public function findByEmail(string $email): ?array {
        $stmt = $this->db->prepare('SELECT * FROM users WHERE email = ? LIMIT 1');
        $stmt->execute([$email]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    // Find user by ID — used to refresh session
    public function findById(int $id): ?array {
        $stmt = $this->db->prepare('SELECT id, name, email, role FROM users WHERE id = ? LIMIT 1');
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    // Create a new user — returns the new user's ID
    public function create(string $name, string $email, string $password): int {
        $hash = password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);
        $stmt = $this->db->prepare(
            'INSERT INTO users (name, email, password) VALUES (?, ?, ?)'
        );
        $stmt->execute([$name, $email, $hash]);
        return (int) $this->db->lastInsertId();
    }

    // Verify plain password against stored hash
    public function verifyPassword(string $plain, string $hash): bool {
        return password_verify($plain, $hash);
    }

    // Check if email is already taken
    public function emailExists(string $email): bool {
        $stmt = $this->db->prepare('SELECT id FROM users WHERE email = ? LIMIT 1');
        $stmt->execute([$email]);
        return (bool) $stmt->fetch();
    }
}
