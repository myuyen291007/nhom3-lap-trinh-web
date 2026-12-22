<?php
class UserModel {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function findByUsernameOrEmail($identity) {
        $stmt = $this->pdo->prepare("SELECT * FROM users WHERE username = ? OR email = ?");
        $stmt->execute([$identity, $identity]);
        return $stmt->fetch();
    }

    public function findById($id) {
        $stmt = $this->pdo->prepare("SELECT id, username, email, full_name, role, is_active, created_at FROM users WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function exists($username, $email, $excludeId = null) {
        if ($excludeId) {
            $stmt = $this->pdo->prepare("SELECT id FROM users WHERE (username = ? OR email = ?) AND id != ?");
            $stmt->execute([$username, $email, $excludeId]);
        } else {
            $stmt = $this->pdo->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
            $stmt->execute([$username, $email]);
        }
        return (bool)$stmt->fetch();
    }

    public function create($data) {
        $stmt = $this->pdo->prepare("INSERT INTO users (username, email, password, full_name, role, is_active) VALUES (?, ?, ?, ?, ?, ?)");
        return $stmt->execute([
            $data['username'], $data['email'], $data['password'],
            $data['full_name'], $data['role'] ?? 'user', $data['is_active'] ?? 1
        ]);
    }

    public function updateProfile($id, $fullName, $email, $newPassword = null) {
        if ($newPassword) {
            $stmt = $this->pdo->prepare("UPDATE users SET full_name = ?, email = ?, password = ? WHERE id = ?");
            return $stmt->execute([$fullName, $email, $newPassword, $id]);
        }
        $stmt = $this->pdo->prepare("UPDATE users SET full_name = ?, email = ? WHERE id = ?");
        return $stmt->execute([$fullName, $email, $id]);
    }

    public function getAll() {
        return $this->pdo->query("SELECT id, username, email, full_name, role, is_active, created_at FROM users ORDER BY id DESC")->fetchAll();
    }

    public function updateByAdmin($id, $data) {
        if (!empty($data['password'])) {
            $stmt = $this->pdo->prepare("UPDATE users SET full_name = ?, email = ?, role = ?, is_active = ?, password = ? WHERE id = ?");
            return $stmt->execute([$data['full_name'], $data['email'], $data['role'], $data['is_active'], $data['password'], $id]);
        }
        $stmt = $this->pdo->prepare("UPDATE users SET full_name = ?, email = ?, role = ?, is_active = ? WHERE id = ?");
        return $stmt->execute([$data['full_name'], $data['email'], $data['role'], $data['is_active'], $id]);
    }
}