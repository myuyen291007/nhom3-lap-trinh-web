<?php
class CommentModel {
    private PDO $db;

    public function __construct(PDO $db) {
        $this->db = $db;
    }

    // --- BÀI VIẾT (TV4: duyệt, từ chối, xuất bản, ẩn) ---
    public function getPendingArticles(): array {
        $stmt = $this->db->query(
            "SELECT id, title, status, created_at FROM articles WHERE status IN ('pending', 'draft', 'hidden') ORDER BY id DESC"
        );
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function updateArticleStatus(int $articleId, string $status): bool {
        $allowed = ['pending', 'approved', 'rejected', 'published', 'hidden'];
        if (!in_array($status, $allowed, true)) {
            return false;
        }
        $stmt = $this->db->prepare("UPDATE articles SET status = :status WHERE id = :id");
        return $stmt->execute([':status' => $status, ':id' => $articleId]);
    }

    // --- BÌNH LUẬN (TV4: gửi bình luận & quản lý bình luận) ---
    public function createComment(int $articleId, ?int $userId, string $content): bool {
        $stmt = $this->db->prepare(
            "INSERT INTO comments (article_id, user_id, content, status, created_at)
             VALUES (:article_id, :user_id, :content, 'pending', NOW())"
        );
        return $stmt->execute([
            ':article_id' => $articleId,
            ':user_id'    => $userId,
            ':content'    => $content,
        ]);
    }

    public function getAllComments(): array {
        $stmt = $this->db->query(
            "SELECT id, article_id, user_id, content, status, created_at FROM comments ORDER BY id DESC"
        );
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function updateCommentStatus(int $commentId, string $status): bool {
        $allowed = ['pending', 'approved', 'hidden'];
        if (!in_array($status, $allowed, true)) {
            return false;
        }
        $stmt = $this->db->prepare("UPDATE comments SET status = :status WHERE id = :id");
        return $stmt->execute([':status' => $status, ':id' => $commentId]);
    }

    public function deleteComment(int $commentId): bool {
        $stmt = $this->db->prepare("DELETE FROM comments WHERE id = :id");
        return $stmt->execute([':id' => $commentId]);
    }
}