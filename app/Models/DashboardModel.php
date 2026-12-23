<?php
class DashboardModel {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    // Đếm tổng số lượng từng bảng để hiển thị thống kê
    public function getStats() {
        return [
            'users'      => (int) $this->pdo->query("SELECT COUNT(*) FROM users")->fetchColumn(),
            'categories' => (int) $this->pdo->query("SELECT COUNT(*) FROM categories")->fetchColumn(),
            'articles'   => (int) $this->pdo->query("SELECT COUNT(*) FROM articles")->fetchColumn(),
            'comments'   => (int) $this->pdo->query("SELECT COUNT(*) FROM comments")->fetchColumn(),
        ];
    }

    // Tìm kiếm bài viết an toàn bằng Prepared Statement
    public function searchArticles($keyword) {
        $sql = "SELECT id, title, status, created_at 
                FROM articles 
                WHERE title LIKE ? 
                ORDER BY created_at DESC 
                LIMIT 20";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['%' . $keyword . '%']);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}