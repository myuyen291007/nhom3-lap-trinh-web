<?php
class ModerationController {
    private CommentModel $model;

    public function __construct(CommentModel $model) {
        $this->model = $model;
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
    }

    private function requireModerator(): void {
        $role = $_SESSION['user_role'] ?? $_SESSION['role'] ?? '';
        if (!in_array($role, ['admin', 'editor'], true)) {
            http_response_code(403);
            exit('Ban khong co quyen kiem duyet.');
        }
    }

    private function verifyCsrf(): void {
        $token = $_POST['csrf_token'] ?? '';
        if (!hash_equals($_SESSION['csrf_token'] ?? '', $token)) {
            http_response_code(419);
            exit('CSRF token khong hop le.');
        }
    }

    // Trang quản trị tổng hợp (bài viết chờ duyệt + danh sách bình luận)
    public function index(): void {
        $this->requireModerator();
        $articles    = $this->model->getPendingArticles();
        $comments    = $this->model->getAllComments();
        $csrfToken   = $_SESSION['csrf_token'];
        require __DIR__ . '/../Views/admin/comments/index.php';
    }

    // Gửi bình luận (cho người dùng đã đăng nhập hoặc khách tùy route)
    public function storeComment(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
<<<<<<< HEAD
            header('Location: /nhom3-lap-trinh-web/public/admin/comments');
=======
            header('Location: ///nhom3-lap-trinh-web/public//public//public/admin/comments');
>>>>>>> 71d363ac2e8d1616d7b2e7824bd27445f2beeb2e
            exit;
        }
        $this->verifyCsrf();

        $articleId = (int)($_POST['article_id'] ?? 0);
        $content   = trim($_POST['content'] ?? '');
        $userId    = isset($_SESSION['user_id']) ? (int)$_SESSION['user_id'] : null;

        if ($articleId > 0 && $content !== '') {
            $this->model->createComment($articleId, $userId, $content);
        }

<<<<<<< HEAD
        $redirect = $_POST['redirect_to'] ?? '/nhom3-lap-trinh-web/public/admin/comments';
=======
        $redirect = $_POST['redirect_to'] ?? '///nhom3-lap-trinh-web/public//public//public/admin/comments';
>>>>>>> 71d363ac2e8d1616d7b2e7824bd27445f2beeb2e
        header('Location: ' . $redirect);
        exit;
    }

    // Duyệt / Từ chối / Xuất bản / Ẩn bài viết
    public function moderateArticle(): void {
        $this->requireModerator();
        $this->verifyCsrf();

        $articleId = (int)($_POST['article_id'] ?? 0);
        $action    = $_POST['action'] ?? '';
        $map = [
            'approve' => 'approved',
            'reject'  => 'rejected',
            'publish' => 'published',
            'hide'    => 'hidden',
        ];

        if ($articleId > 0 && isset($map[$action])) {
            $this->model->updateArticleStatus($articleId, $map[$action]);
        }

<<<<<<< HEAD
        header('Location: /nhom3-lap-trinh-web/public/admin/comments');
=======
        header('Location: ///nhom3-lap-trinh-web/public//public//public/admin/comments');
>>>>>>> 71d363ac2e8d1616d7b2e7824bd27445f2beeb2e
        exit;
    }

    // Duyệt / Ẩn / Xóa bình luận
    public function moderateComment(): void {
        $this->requireModerator();
        $this->verifyCsrf();

        $commentId = (int)($_POST['comment_id'] ?? 0);
        $action    = $_POST['action'] ?? '';

        if ($commentId > 0) {
            if ($action === 'approve') {
                $this->model->updateCommentStatus($commentId, 'approved');
            } elseif ($action === 'hide') {
                $this->model->updateCommentStatus($commentId, 'hidden');
            } elseif ($action === 'delete') {
                $this->model->deleteComment($commentId);
            }
        }

<<<<<<< HEAD
        header('Location: /nhom3-lap-trinh-web/public/admin/comments');
=======
        header('Location: ///nhom3-lap-trinh-web/public//public//public/admin/comments');
>>>>>>> 71d363ac2e8d1616d7b2e7824bd27445f2beeb2e
        exit;
    }
}