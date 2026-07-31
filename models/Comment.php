<?php
class Comment {
    private $db;

    public function __construct(PDO $db) {
        $this->db = $db;
    }

    public function add(int $userId, string $postId, string $text) {
        $stmt = $this->db->prepare('INSERT INTO comments (user_id, post_id, text) VALUES (?, ?, ?)');
        return $stmt->execute([$userId, $postId, $text]);
    }

    public function allByPostIds(array $postIds) {
        if (empty($postIds)) {
            return [];
        }

        $placeholders = implode(',', array_fill(0, count($postIds), '?'));
        $stmt = $this->db->prepare(
            "SELECT c.post_id, u.username, c.text, c.created_at
             FROM comments c
             JOIN users u ON c.user_id = u.id
             WHERE c.post_id IN ($placeholders)
             ORDER BY c.created_at ASC"
        );
        $stmt->execute($postIds);
        return $stmt->fetchAll();
    }
}
