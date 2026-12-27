<?php
require_once __DIR__ . '/../Models/Post.php';

class PostController
{
    private Post $postModel;
    private PDO $pdo;
    private string $baseUrl = '/nhom3-lap-trinh-web/public';

    public function __construct(?PDO $pdo = null)
    {
        if ($pdo === null) {
            global $pdo;
            if (!($pdo instanceof PDO) && class_exists('Database') && method_exists('Database', 'getConnection')) {
                $pdo = Database::getConnection();
            }
        }

        if (!($pdo instanceof PDO)) {
            throw new RuntimeException('Không khởi tạo được kết nối PDO cho PostController.');
        }

        $this->pdo = $pdo;
        $this->postModel = new Post($pdo);
        $this->ensureSessionAndCsrf();
    }

    public function index(): void
    {
        $user = $this->requireAuth();
        $userId = $this->currentUserId($user);
        $posts = $this->postModel->getByUser($userId, (string)($user['role'] ?? 'author'));

        $this->render('posts/index', [
            'posts' => $posts,
            'user'  => array_merge($user, ['id' => $userId]),
        ]);
    }

    public function create(): void
    {
        $this->requireAuth();
        $this->render('posts/form', [
            'post'       => [],
            'old'        => [],
            'errors'     => [],
            'categories' => $this->postModel->getCategories(),
        ]);
    }

    public function store(): void
    {
        $user = $this->requireAuth();
        $this->verifyCsrf();

        $data = $this->collectInput();
        $statusAction = $this->resolveStatusAction();
        $errors = $this->validateInput($data);

        $upload = $this->handleUpload($_FILES['image'] ?? null);
        if ($upload['error'] !== null) {
            $errors['image'] = $upload['error'];
        }

        if (!empty($errors)) {
            if (!empty($upload['filename'])) {
                $this->deleteUploadFile($upload['filename']);
            }
            $data['status'] = $statusAction;
            $this->render('posts/form', [
                'post'       => [],
                'old'        => $data,
                'errors'     => $errors,
                'categories' => $this->postModel->getCategories(),
            ]);
            return;
        }

        $userId = $this->currentUserId($user);
        $data['author_id'] = $userId;
        $data['user_id']   = $userId;
        $data['image']     = $upload['filename'];
        $data['status']    = $statusAction;

        $this->postModel->create($data);
        $_SESSION['success'] = $statusAction === 'pending'
            ? 'Đã gửi bài viết chờ duyệt!'
            : 'Đã lưu bài viết dưới dạng nháp!';
        $this->redirect('/posts');
    }

    public function edit(): void
    {
        $user = $this->requireAuth();
        $id = (int)($_GET['id'] ?? 0);
        $post = $this->postModel->findById($id);

        if (!$post || !$this->canManagePost($post, $user)) {
            http_response_code(403);
            exit('Bạn không có quyền chỉnh sửa bài viết này.');
        }

        $this->render('posts/form', [
            'post'       => $post,
            'old'        => [],
            'errors'     => [],
            'categories' => $this->postModel->getCategories(),
        ]);
    }

    public function update(): void
    {
        $user = $this->requireAuth();
        $this->verifyCsrf();

        $id = (int)($_POST['id'] ?? 0);
        $post = $this->postModel->findById($id);

        if (!$post || !$this->canManagePost($post, $user)) {
            http_response_code(403);
            exit('Bạn không có quyền cập nhật bài viết này.');
        }

        $data = $this->collectInput();
        $statusAction = $this->resolveStatusAction();
        $errors = $this->validateInput($data);

        $upload = $this->handleUpload($_FILES['image'] ?? null);
        if ($upload['error'] !== null) {
            $errors['image'] = $upload['error'];
        }

        if (!empty($errors)) {
            if (!empty($upload['filename'])) {
                $this->deleteUploadFile($upload['filename']);
            }
            $data['status'] = $statusAction;
            $this->render('posts/form', [
                'post'       => $post,
                'old'        => $data,
                'errors'     => $errors,
                'categories' => $this->postModel->getCategories(),
            ]);
            return;
        }

        $oldImage = $this->extractImageFilename($post);
        $data['image'] = !empty($upload['filename']) ? $upload['filename'] : $oldImage;
        $data['status'] = $statusAction;

        $this->postModel->update($id, $data);

        if (!empty($upload['filename']) && !empty($oldImage) && $oldImage !== $upload['filename']) {
            $this->deleteUploadFile($oldImage);
        }

        $_SESSION['success'] = $statusAction === 'pending'
            ? 'Đã cập nhật và gửi bài viết chờ duyệt!'
            : 'Đã cập nhật bản nháp thành công!';
        $this->redirect('/posts');
    }

    public function submit(): void
    {
        $user = $this->requireAuth();
        $this->verifyCsrf();

        $id = (int)($_POST['id'] ?? 0);
        $post = $this->postModel->findById($id);

        if (!$post || !$this->canManagePost($post, $user)) {
            http_response_code(403);
            exit('Bạn không có quyền gửi duyệt bài viết này.');
        }

        $this->postModel->submitForReview($id);
        $_SESSION['success'] = 'Đã gửi bài viết chờ duyệt!';
        $this->redirect('/posts');
    }

    public function delete(): void
    {
        $user = $this->requireAuth();
        $this->verifyCsrf();

        $id = (int)($_POST['id'] ?? 0);
        $post = $this->postModel->findById($id);

        if (!$post || !$this->canManagePost($post, $user)) {
            http_response_code(403);
            exit('Bạn không có quyền xóa bài viết này.');
        }

        $oldImage = $this->extractImageFilename($post);
        $this->postModel->delete($id);
        if ($oldImage !== null) {
            $this->deleteUploadFile($oldImage);
        }

        $_SESSION['success'] = 'Đã xóa bài viết.';
        $this->redirect('/posts');
    }

    public function approve(): void
    {
        $this->changeStatus('approved', 'Đã duyệt bài viết!');
    }

    public function reject(): void
    {
        $this->changeStatus('rejected', 'Đã từ chối bài viết!');
    }

    public function publish(): void
    {
        $this->changeStatus('published', 'Đã xuất bản bài viết!');
    }

    public function hide(): void
    {
        $this->changeStatus('hidden', 'Đã ẩn bài viết!');
    }

    private function changeStatus(string $status, string $message): void
    {
        $user = $this->requireAuth();
        $role = strtolower(trim((string)($user['role'] ?? $_SESSION['role'] ?? '')));

        if ($role !== 'admin') {
            http_response_code(403);
            exit('Bạn không có quyền thực hiện thao tác này.');
        }

        $this->verifyCsrf();

        $id = (int)($_POST['id'] ?? 0);
        if ($id > 0) {
            $stmt = $this->pdo->prepare("UPDATE articles SET status = :status WHERE id = :id");
            $stmt->execute([
                ':status' => $status,
                ':id'     => $id,
            ]);
            $_SESSION['success'] = $message;
        }

        $this->redirect('/posts');
    }

    private function extractImageFilename(array $post): ?string
    {
        foreach (['image', 'thumbnail', 'featured_image', 'cover_image', 'image_url'] as $col) {
            if (!empty($post[$col])) {
                return basename((string)$post[$col]);
            }
        }
        return null;
    }

    private function resolveStatusAction(): string
    {
        $raw = strtolower(trim((string)($_POST['status_action'] ?? $_POST['status'] ?? 'draft')));
        return in_array($raw, ['pending', 'submit'], true) ? 'pending' : 'draft';
    }

    private function collectInput(): array
    {
        $categoryRaw = $_POST['category_id'] ?? '';
        return [
            'title'       => trim((string)($_POST['title'] ?? '')),
            'category_id' => $categoryRaw !== '' ? (int)$categoryRaw : null,
            'summary'     => trim((string)($_POST['summary'] ?? '')),
            'content'     => trim((string)($_POST['content'] ?? '')),
            'tags'        => $this->normalizeTags((string)($_POST['tags'] ?? '')),
        ];
    }

    private function normalizeTags(string $rawTags): string
    {
        $parts = array_filter(array_map(
            static fn(string $t): string => trim(ltrim($t, '#')),
            explode(',', $rawTags)
        ));
        $unique = [];
        foreach ($parts as $tag) {
            $key = mb_strtolower($tag, 'UTF-8');
            if (!isset($unique[$key])) {
                $unique[$key] = $tag;
            }
        }
        return implode(', ', $unique);
    }

    private function validateInput(array $data): array
    {
        $errors = [];
        if ($data['title'] === '' || mb_strlen($data['title'], 'UTF-8') < 5) {
            $errors['title'] = 'Tiêu đề phải có ít nhất 5 ký tự.';
        }
        if ($data['summary'] === '' || mb_strlen($data['summary'], 'UTF-8') < 10) {
            $errors['summary'] = 'Tóm tắt phải có ít nhất 10 ký tự.';
        }
        if ($data['content'] === '' || mb_strlen($data['content'], 'UTF-8') < 20) {
            $errors['content'] = 'Nội dung phải có ít nhất 20 ký tự.';
        }
        if (mb_strlen($data['tags'], 'UTF-8') > 255) {
            $errors['tags'] = 'Danh sách tags không được vượt quá 255 ký tự.';
        }
        return $errors;
    }

    private function handleUpload(?array $file): array
    {
        if (empty($file) || ($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
            return ['filename' => null, 'error' => null];
        }

        if (($file['error'] ?? UPLOAD_ERR_OK) !== UPLOAD_ERR_OK) {
            return ['filename' => null, 'error' => 'Tải ảnh thất bại, vui lòng thử lại.'];
        }

        $maxBytes = 2 * 1024 * 1024;
        if (($file['size'] ?? 0) > $maxBytes) {
            return ['filename' => null, 'error' => 'Ảnh vượt quá dung lượng cho phép (tối đa 2MB).'];
        }

        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mime = $finfo->file($file['tmp_name']);
        $allowed = [
            'image/jpeg' => 'jpg',
            'image/png'  => 'png',
            'image/webp' => 'webp',
        ];

        if (!isset($allowed[$mime])) {
            return ['filename' => null, 'error' => 'Chỉ chấp nhận ảnh JPG, PNG hoặc WEBP.'];
        }

        $uploadDir = dirname(__DIR__, 2) . '/public/uploads';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0775, true);
        }

        $filename = 'post_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $allowed[$mime];
        $dest = $uploadDir . '/' . $filename;

        if (!move_uploaded_file($file['tmp_name'], $dest)) {
            return ['filename' => null, 'error' => 'Không thể lưu file ảnh lên máy chủ.'];
        }

        return ['filename' => $filename, 'error' => null];
    }

    private function deleteUploadFile(string $filename): void
    {
        $safeName = basename($filename);
        $path = dirname(__DIR__, 2) . '/public/uploads/' . $safeName;
        if (is_file($path)) {
            @unlink($path);
        }
    }

    private function ensureSessionAndCsrf(): void
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
    }

    private function verifyCsrf(): void
    {
        $token = (string)($_POST['csrf_token'] ?? '');
        $sessionToken = (string)($_SESSION['csrf_token'] ?? '');
        if ($token === '' || $sessionToken === '' || !hash_equals($sessionToken, $token)) {
            http_response_code(419);
            exit('CSRF token không hợp lệ.');
        }
    }

    private function currentUserId(array $user): int
    {
        return (int)($user['id'] ?? $_SESSION['user']['id'] ?? $_SESSION['user_id'] ?? 0);
    }

    private function requireAuth(): array
    {
        if (!empty($_SESSION['user']) && is_array($_SESSION['user'])) {
            return $_SESSION['user'];
        }
        if (!empty($_SESSION['user_id'])) {
            return [
                'id'   => (int)$_SESSION['user_id'],
                'role' => (string)($_SESSION['role'] ?? 'author'),
            ];
        }
        $this->redirect('/login');
    }

    private function canManagePost(array $post, array $user): bool
    {
        $ownerId = (int)($post['author_id'] ?? $post['user_id'] ?? 0);
        $currentUserId = $this->currentUserId($user);
        return $ownerId > 0 && $ownerId === $currentUserId;
    }

    private function render(string $view, array $params = []): void
    {
        extract($params, EXTR_SKIP);
        $viewPath = __DIR__ . '/../Views/' . $view . '.php';
        if (!is_file($viewPath)) {
            http_response_code(404);
            exit('Không tìm thấy view.');
        }
        require $viewPath;
    }

    private function redirect(string $path): void
    {
        $cleanPath = ltrim($path, '/');
        header('Location: ' . $this->baseUrl . ($cleanPath === '' ? '/' : '/' . $cleanPath));
        exit;
    }
}