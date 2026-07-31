<?php
class Like {
    private $db;

    public function __construct(PDO $db) {
        $this->db = $db;
    }

    public function findByUserAndPost(int $userId, string $postId) {
        $stmt = $this->db->prepare('SELECT id FROM likes WHERE user_id = ? AND post_id = ?');
        $stmt->execute([$userId, $postId]);
        return $stmt->fetch();
    }

    public function add(int $userId, string $postId) {
        $stmt = $this->db->prepare('INSERT IGNORE INTO likes (user_id, post_id) VALUES (?, ?)');
        return $stmt->execute([$userId, $postId]);
    }

    public function remove(int $userId, string $postId) {
        $stmt = $this->db->prepare('DELETE FROM likes WHERE user_id = ? AND post_id = ?');
        return $stmt->execute([$userId, $postId]);
    }

    public function listByUser(int $userId) {
        $stmt = $this->db->prepare('SELECT post_id FROM likes WHERE user_id = ?');
        $stmt->execute([$userId]);
        return array_column($stmt->fetchAll(), 'post_id');
    }
}
