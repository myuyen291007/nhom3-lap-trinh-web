<?php
class Notification
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    /**
     * Hàm dùng chung để gửi thông báo cho 1 người dùng
     * Ví dụ: Notification::send($pdo, $authorId, 'Bài viết đã được duyệt', 'Bài viết ABC của bạn đã xuất bản.', '/posts/edit?id=5');
     */
    public static function send(PDO $pdo, int $userId, string $title, ?string $content = null, ?string $link = null): bool
    {
        $stmt = $pdo->prepare(
            "INSERT INTO notifications (user_id, title, content, link) VALUES (:user_id, :title, :content, :link)"
        );
        return $stmt->execute([
            ':user_id' => $userId,
            ':title'   => $title,
            ':content' => $content,
            ':link'    => $link,
        ]);
    }

    public function getByUser(int $userId, int $limit = 30): array
    {
        $stmt = $this->pdo->prepare(
            "SELECT * FROM notifications WHERE user_id = :user_id ORDER BY created_at DESC LIMIT :limit"
        );
        $stmt->bindValue(':user_id', $userId, PDO::PARAM_INT);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function countUnread(int $userId): int
    {
        $stmt = $this->pdo->prepare(
            "SELECT COUNT(*) FROM notifications WHERE user_id = :user_id AND is_read = 0"
        );
        $stmt->execute([':user_id' => $userId]);
        return (int)$stmt->fetchColumn();
    }

    public function markAsRead(int $id, int $userId): bool
    {
        $stmt = $this->pdo->prepare(
            "UPDATE notifications SET is_read = 1 WHERE id = :id AND user_id = :user_id"
        );
        return $stmt->execute([
            ':id'      => $id,
            ':user_id' => $userId,
        ]);
    }

    public function markAllAsRead(int $userId): bool
    {
        $stmt = $this->pdo->prepare(
            "UPDATE notifications SET is_read = 1 WHERE user_id = :user_id AND is_read = 0"
        );
        return $stmt->execute([':user_id' => $userId]);
    }
}