<?php
class Post {
    private $db;

    public function __construct(PDO $db) {
        $this->db = $db;
    }

    public function all() {
        $stmt = $this->db->query(
            'SELECT p.id, p.text, p.image, p.created_at,
                    u.id AS user_id, u.username AS author, u.name AS author_name, u.profile_pic AS author_pic,
                    (SELECT COUNT(*) FROM likes WHERE post_id = p.id) AS likes_count,
                    (SELECT COUNT(*) FROM comments WHERE post_id = p.id) AS comments_count
             FROM posts p
             JOIN users u ON p.user_id = u.id
             ORDER BY p.created_at DESC'
        );
        return $stmt->fetchAll();
    }

    public function create(string $id, int $userId, string $text, string $image) {
        $stmt = $this->db->prepare('INSERT INTO posts (id, user_id, text, image) VALUES (?, ?, ?, ?)');
        return $stmt->execute([$id, $userId, $text, $image]);
    }

    public function findById(string $postId) {
        $stmt = $this->db->prepare(
            'SELECT p.*, u.id AS user_id, u.username AS author, u.name AS author_name, u.profile_pic AS author_pic,
                    (SELECT COUNT(*) FROM likes WHERE post_id = p.id) AS likes_count,
                    (SELECT COUNT(*) FROM comments WHERE post_id = p.id) AS comments_count
             FROM posts p
             JOIN users u ON p.user_id = u.id
             WHERE p.id = ?'
        );
        $stmt->execute([$postId]);
        return $stmt->fetch();
    }

    public function findByUserId(int $userId) {
        $stmt = $this->db->prepare(
            'SELECT p.*, u.username AS author, u.name AS author_name, u.profile_pic AS author_pic,
                    (SELECT COUNT(*) FROM likes WHERE post_id = p.id) AS likes_count,
                    (SELECT COUNT(*) FROM comments WHERE post_id = p.id) AS comments_count
             FROM posts p
             JOIN users u ON p.user_id = u.id
             WHERE p.user_id = ?
             ORDER BY p.created_at DESC'
        );
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }

    public function delete(string $postId, int $userId) {
        $stmt = $this->db->prepare('DELETE FROM posts WHERE id = ? AND user_id = ?');
        return $stmt->execute([$postId, $userId]);
    }
}
