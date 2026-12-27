<?php
class InteractionController
{
    private PDO $pdo;
    private string $baseUrl = '/nhom3-lap-trinh-web/public';

    public function __construct(?PDO $pdo = null)
    {
        if ($pdo === null) {
            global $pdo;
        }
        $this->pdo = $pdo;
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }
    }

    // 1. Thích / Bỏ thích bài viết
    public function toggleLike(): void
    {
        $userId = $this->requireLogin();
        $articleId = (int)($_POST['article_id'] ?? 0);

        if ($articleId > 0) {
            $check = $this->pdo->prepare('SELECT id FROM article_likes WHERE article_id = ? AND user_id = ?');
            $check->execute([$articleId, $userId]);

            if ($check->fetch()) {
                // Đã thích -> Bỏ thích
                $this->pdo->prepare('DELETE FROM article_likes WHERE article_id = ? AND user_id = ?')
                          ->execute([$articleId, $userId]);
            } else {
                // Chưa thích -> Thêm thích
                $this->pdo->prepare('INSERT INTO article_likes (article_id, user_id) VALUES (?, ?)')
                          ->execute([$articleId, $userId]);
            }
        }

        $this->redirectBack($articleId);
    }

    // 2. Gửi bình luận hoặc trả lời bình luận
    public function storeComment(): void
    {
        $userId = $this->requireLogin();
        $articleId = (int)($_POST['article_id'] ?? 0);
        $parentId = !empty($_POST['parent_id']) ? (int)$_POST['parent_id'] : null;
        $content = trim((string)($_POST['content'] ?? ''));

        if ($articleId > 0 && $content !== '') {
            $stmt = $this->pdo->prepare(
                'INSERT INTO comments (article_id, user_id, parent_id, content, status) VALUES (?, ?, ?, ?, ?)'
            );
            $stmt->execute([$articleId, $userId, $parentId, $content, 'approved']);
            $_SESSION['success'] = $parentId ? 'Đã gửi trả lời bình luận!' : 'Đã đăng bình luận!';
        }

        $this->redirectBack($articleId);
    }

    private function requireLogin(): int
    {
        $userId = (int)($_SESSION['user']['id'] ?? $_SESSION['user_id'] ?? 0);
        if ($userId <= 0) {
            header('Location: ' . $this->baseUrl . '/login');
            exit;
        }
        return $userId;
    }

    private function redirectBack(int $articleId): void
    {
        $back = $_SERVER['HTTP_REFERER'] ?? ($this->baseUrl . '/');
        header('Location: ' . $back . '#comments');
        exit;
    }
}