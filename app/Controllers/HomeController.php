<?php
// Thành viên 2: Controller hiển thị trang công khai cho độc giả
require_once __DIR__ . '/../Models/CategoryModel.php';
require_once __DIR__ . '/../core/Helpers.php';

class HomeController {
    private PDO $pdo;
    private CategoryModel $categoryModel;

    public function __construct() {
        global $pdo;
        $this->pdo = $pdo;
        $this->categoryModel = new CategoryModel($pdo);
    }

    // Trang chủ: Hiển thị banner, danh sách bài mới nhất và tin nổi bật
    public function index(): void {
        $categories = $this->categoryModel->getAll();

        $stmt = $this->pdo->query("
            SELECT a.*, c.name AS category_name, c.slug AS category_slug, u.full_name AS author_name,
                   (SELECT COUNT(*) FROM comments cm WHERE cm.article_id = a.id) AS comment_count
            FROM articles a
            LEFT JOIN categories c ON a.category_id = c.id
            LEFT JOIN users u ON a.author_id = u.id
            WHERE a.status = 'published'
            ORDER BY a.created_at DESC
            LIMIT 12
        ");
        $posts = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // 1 bài làm Banner Hero & 3 bài làm khung Tin nổi bật bên phải
        $featuredPost = $posts[0] ?? null;
        $featuredPosts = array_slice($posts, 0, 3);

        require __DIR__ . '/../Views/public/home.php';
    }

    // Trang danh mục: Lọc bài viết theo category slug
    public function category(): void {
        $slug = trim($_GET['slug'] ?? '');
        $categories = $this->categoryModel->getAll();

        $stmtCat = $this->pdo->prepare("SELECT * FROM categories WHERE slug = ?");
        $stmtCat->execute([$slug]);
        $currentCategory = $stmtCat->fetch(PDO::FETCH_ASSOC);

        if (!$currentCategory) {
            http_response_code(404);
            die('Không tìm thấy danh mục.');
        }

        $stmt = $this->pdo->prepare("
            SELECT a.*, c.name AS category_name, c.slug AS category_slug, u.full_name AS author_name
            FROM articles a
            LEFT JOIN categories c ON a.category_id = c.id
            LEFT JOIN users u ON a.author_id = u.id
            WHERE a.status = 'published' AND a.category_id = ?
            ORDER BY a.created_at DESC
        ");
        $stmt->execute([$currentCategory['id']]);
        $posts = $stmt->fetchAll(PDO::FETCH_ASSOC);

        require __DIR__ . '/../Views/public/category.php';
    }

    // Trang chi tiết bài viết + tags + lượt thích + bình luận
    public function detail(): void {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }

        $slug = trim($_GET['slug'] ?? '');
        $categories = $this->categoryModel->getAll();

        $stmt = $this->pdo->prepare("
            SELECT a.*, c.name AS category_name, c.slug AS category_slug, u.full_name AS author_name
            FROM articles a
            LEFT JOIN categories c ON a.category_id = c.id
            LEFT JOIN users u ON a.author_id = u.id
            WHERE a.slug = ? AND a.status = 'published'
        ");
        $stmt->execute([$slug]);
        $post = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$post) {
            http_response_code(404);
            die('Không tìm thấy bài viết.');
        }

        $articleId = (int)$post['id'];
        $currentUserId = (int)($_SESSION['user']['id'] ?? $_SESSION['user_id'] ?? 0);

        // Lấy các thẻ (tags) của bài viết từ bảng article_tags
        $stmtTags = $this->pdo->prepare("
            SELECT t.* FROM tags t
            INNER JOIN article_tags at ON t.id = at.tag_id
            WHERE at.article_id = ?
        ");
        $stmtTags->execute([$articleId]);
        $tags = $stmtTags->fetchAll(PDO::FETCH_ASSOC);

        // 1. Đếm tổng lượt thích
        $stmtLike = $this->pdo->prepare("SELECT COUNT(*) FROM article_likes WHERE article_id = ?");
        $stmtLike->execute([$articleId]);
        $likeCount = (int)$stmtLike->fetchColumn();

        // 2. Kiểm tra user hiện tại đã thích chưa
        $isLiked = false;
        if ($currentUserId > 0) {
            $stmtCheck = $this->pdo->prepare("SELECT 1 FROM article_likes WHERE article_id = ? AND user_id = ?");
            $stmtCheck->execute([$articleId, $currentUserId]);
            $isLiked = (bool)$stmtCheck->fetchColumn();
        }

        // 3. Lấy danh sách bình luận + tên người bình luận (dùng u.full_name)
        $stmtCmt = $this->pdo->prepare("
            SELECT c.*, u.full_name AS user_name
            FROM comments c
            JOIN users u ON u.id = c.user_id
            WHERE c.article_id = ? AND c.status = 'approved'
            ORDER BY c.created_at ASC
        ");
        $stmtCmt->execute([$articleId]);
        $allComments = $stmtCmt->fetchAll(PDO::FETCH_ASSOC);

        // 4. Gom nhóm bình luận cha & các trả lời con
        $commentsTree = [];
        $repliesMap = [];
        foreach ($allComments as $c) {
            if (empty($c['parent_id'])) {
                $commentsTree[] = $c;
            } else {
                $repliesMap[(int)$c['parent_id']][] = $c;
            }
        }

        require __DIR__ . '/../Views/public/detail.php';
    }

    // Trang tìm kiếm bài viết (GET)
    public function search(): void {
        $keyword = trim($_GET['q'] ?? '');
        $categories = $this->categoryModel->getAll();
        $posts = [];

        if ($keyword !== '') {
            $like = '%' . $keyword . '%';
            $stmt = $this->pdo->prepare("
                SELECT a.*, c.name AS category_name, c.slug AS category_slug, u.full_name AS author_name
                FROM articles a
                LEFT JOIN categories c ON a.category_id = c.id
                LEFT JOIN users u ON a.author_id = u.id
                WHERE a.status = 'published' AND (a.title LIKE ? OR a.summary LIKE ? OR a.content LIKE ?)
                ORDER BY a.created_at DESC
            ");
            $stmt->execute([$like, $like, $like]);
            $posts = $stmt->fetchAll(PDO::FETCH_ASSOC);
        }

        require __DIR__ . '/../Views/public/search.php';
    }
}