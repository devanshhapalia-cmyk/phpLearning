<?php
class PostModel {
    private $db;

    public function __construct() {
        $this->db = getDB();
    }

    public function getAll($limit = 10, $offset = 0) {
        $stmt = $this->db->prepare(
            "SELECT p.*, u.name AS author, c.name AS category
             FROM posts p
             JOIN users u ON p.user_id = u.id
             LEFT JOIN categories c ON p.category_id = c.id
             WHERE p.status = 'published'
             ORDER BY p.created_at DESC
             LIMIT ? OFFSET ?"
        );
        $stmt->bind_param("ii", $limit, $offset);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function countAll() {
        $result = $this->db->query(
            "SELECT COUNT(*) AS total FROM posts WHERE status = 'published'"
        );
        return $result->fetch_assoc()['total'];
    }

    public function getByCategory($categoryId, $limit = 10, $offset = 0) {
        $stmt = $this->db->prepare(
            "SELECT p.*, u.name AS author, c.name AS category
             FROM posts p
             JOIN users u ON p.user_id = u.id
             LEFT JOIN categories c ON p.category_id = c.id
             WHERE p.category_id = ? AND p.status = 'published'
             ORDER BY p.created_at DESC
             LIMIT ? OFFSET ?"
        );
        $stmt->bind_param("iii", $categoryId, $limit, $offset);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function search($keyword) {
        $kw = "%$keyword%";
        $stmt = $this->db->prepare(
            "SELECT p.*, u.name AS author, c.name AS category
             FROM posts p
             JOIN users u ON p.user_id = u.id
             LEFT JOIN categories c ON p.category_id = c.id
             WHERE (p.title LIKE ? OR p.content LIKE ?) AND p.status = 'published'
             ORDER BY p.created_at DESC"
        );
        $stmt->bind_param("ss", $kw, $kw);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function findBySlug($slug) {
        $stmt = $this->db->prepare(
            "SELECT p.*, u.name AS author, c.name AS category
             FROM posts p
             JOIN users u ON p.user_id = u.id
             LEFT JOIN categories c ON p.category_id = c.id
             WHERE p.slug = ?"
        );
        $stmt->bind_param("s", $slug);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function findById($id) {
        $stmt = $this->db->prepare("SELECT * FROM posts WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function getByUser($userId) {
        $stmt = $this->db->prepare(
            "SELECT p.*, c.name AS category
             FROM posts p
             LEFT JOIN categories c ON p.category_id = c.id
             WHERE p.user_id = ?
             ORDER BY p.created_at DESC"
        );
        $stmt->bind_param("i", $userId);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function create($title, $slug, $content, $excerpt, $categoryId, $userId, $thumbnail, $status) {
        $stmt = $this->db->prepare(
            "INSERT INTO posts (title, slug, content, excerpt, category_id, user_id, thumbnail, status)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?)"
        );
        $stmt->bind_param("ssssiiiss", $title, $slug, $content, $excerpt, $categoryId, $userId, $thumbnail, $status);
        // fix bind types
        $stmt = $this->db->prepare(
            "INSERT INTO posts (title, slug, content, excerpt, category_id, user_id, thumbnail, status)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?)"
        );
        $stmt->bind_param("ssssiiss", $title, $slug, $content, $excerpt, $categoryId, $userId, $thumbnail, $status);
        return $stmt->execute();
    }

    public function update($id, $title, $slug, $content, $excerpt, $categoryId, $thumbnail, $status) {
        if ($thumbnail) {
            $stmt = $this->db->prepare(
                "UPDATE posts SET title=?, slug=?, content=?, excerpt=?, category_id=?, thumbnail=?, status=?
                 WHERE id=?"
            );
            $stmt->bind_param("ssssissi", $title, $slug, $content, $excerpt, $categoryId, $thumbnail, $status, $id);
        } else {
            $stmt = $this->db->prepare(
                "UPDATE posts SET title=?, slug=?, content=?, excerpt=?, category_id=?, status=?
                 WHERE id=?"
            );
            $stmt->bind_param("ssssisi", $title, $slug, $content, $excerpt, $categoryId, $status, $id);
        }
        return $stmt->execute();
    }

    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM posts WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    public function generateSlug($title) {
        $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $title)));
        $original = $slug;
        $i = 1;
        while ($this->slugExists($slug)) {
            $slug = $original . '-' . $i++;
        }
        return $slug;
    }

    private function slugExists($slug) {
        $stmt = $this->db->prepare("SELECT id FROM posts WHERE slug = ?");
        $stmt->bind_param("s", $slug);
        $stmt->execute();
        return $stmt->get_result()->num_rows > 0;
    }
}
