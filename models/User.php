<?php
class User {
    private $db;

    public function __construct(PDO $db) {
        $this->db = $db;
    }

    public function findByUsername(string $username) {
        $stmt = $this->db->prepare('SELECT * FROM users WHERE username = ?');
        $stmt->execute([$username]);
        return $stmt->fetch();
    }

    public function findByEmail(string $email) {
        $stmt = $this->db->prepare('SELECT * FROM users WHERE email = ?');
        $stmt->execute([$email]);
        return $stmt->fetch();
    }

    public function create(string $name, string $username, string $email, string $password) {
        $stmt = $this->db->prepare('INSERT INTO users (name, username, email, password) VALUES (?, ?, ?, ?)');
        return $stmt->execute([$name, $username, $email, $password]);
    }

    public function findById(int $id) {
        $stmt = $this->db->prepare('SELECT * FROM users WHERE id = ?');
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function update(int $id, string $name, string $username, string $bio, ?string $profilePic = null) {
        if ($profilePic) {
            $stmt = $this->db->prepare('UPDATE users SET name = ?, username = ?, bio = ?, profile_pic = ? WHERE id = ?');
            return $stmt->execute([$name, $username, $bio, $profilePic, $id]);
        }
        $stmt = $this->db->prepare('UPDATE users SET name = ?, username = ?, bio = ? WHERE id = ?');
        return $stmt->execute([$name, $username, $bio, $id]);
    }

    public function getPostsCount(int $userId) {
        $stmt = $this->db->prepare('SELECT COUNT(*) FROM posts WHERE user_id = ?');
        $stmt->execute([$userId]);
        return (int) $stmt->fetchColumn();
    }

    public function getFollowersCount(int $userId) {
        return 0;
    }

    public function getFollowingCount(int $userId) {
        return 0;
    }

    public function getAllUsers() {
        $stmt = $this->db->query('SELECT id, name, username, bio, profile_pic FROM users ORDER BY created_at DESC');
        return $stmt->fetchAll();
    }
}
