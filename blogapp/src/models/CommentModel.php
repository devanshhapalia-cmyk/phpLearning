<?php
class CommentModel {
    private $db;

    public function __construct() {
        $this->db = getDB();
    }

    public function getByPost($postId) {
        $stmt = $this->db->prepare(
            "SELECT c.*, u.name AS author
             FROM comments c
             JOIN users u ON c.user_id = u.id
             WHERE c.post_id = ?
             ORDER BY c.created_at ASC"
        );
        $stmt->bind_param("i", $postId);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function create($postId, $userId, $body) {
        $stmt = $this->db->prepare(
            "INSERT INTO comments (post_id, user_id, body) VALUES (?, ?, ?)"
        );
        $stmt->bind_param("iis", $postId, $userId, $body);
        return $stmt->execute();
    }

    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM comments WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    public function findById($id) {
        $stmt = $this->db->prepare("SELECT * FROM comments WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }
}
