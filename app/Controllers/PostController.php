<?php
require_once __DIR__ . '/../Models/Post.php';

class PostController
{
    private Post $postModel;
    private string $baseUrl = '///nhom3-lap-trinh-web/public//public//public';

<<<<<<< HEAD
    public function __construct() {
        global $pdo;
        $this->postModel = new Post($pdo);
    }

    public function index(): void {
        Auth::requireLogin();
        $user = Auth::user();
        $posts = $this->postModel->getByAuthor((int)$user['id']);
        require __DIR__ . '/../Views/posts/index.php';
    }

  
    public function create(): void {
        Auth::requireRole(['author', 'editor', 'admin']);
        $categories = $this->postModel->getCategories();
        $errors = [];
        $old = ['title' => '', 'summary' => '', 'content' => '', 'category_id' => '', 'status' => 'draft'];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            Auth::verifyCsrf($_POST['csrf_token'] ?? '');

            $old['title']       = trim($_POST['title'] ?? '');
            $old['summary']     = trim($_POST['summary'] ?? '');
            $old['content']     = trim($_POST['content'] ?? '');
            $old['category_id'] = (int)($_POST['category_id'] ?? 0);
            $old['status']      = in_array($_POST['status'] ?? 'draft', ['draft', 'pending'], true) ? $_POST['status'] : 'draft';

            // Validation
            if ($old['title'] === '' || mb_strlen($old['title']) < 5) {
                $errors['title'] = 'Tiêu đề bắt buộc nhập và tối thiểu 5 ký tự.';
            }
            if ($old['summary'] === '') {
                $errors['summary'] = 'Tóm tắt không được để trống.';
            }
            if ($old['content'] === '' || mb_strlen($old['content']) < 20) {
                $errors['content'] = 'Nội dung bài viết tối thiểu 20 ký tự.';
            }
            if ($old['category_id'] <= 0) {
                $errors['category_id'] = 'Vui lòng chọn danh mục.';
            }

            // Xử lý upload ảnh đại diện (nếu có)
            $thumbnail = null;
            if (!empty($_FILES['thumbnail']['name'])) {
                $uploadResult = $this->handleUpload($_FILES['thumbnail']);
                if (isset($uploadResult['error'])) {
                    $errors['thumbnail'] = $uploadResult['error'];
                } else {
                    $thumbnail = $uploadResult['path'];
                }
            }

            if (empty($errors)) {
                $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $old['title']), '-')) . '-' . time();
                $this->postModel->create([
                    'title'       => $old['title'],
                    'slug'        => $slug,
                    'summary'     => $old['summary'],
                    'content'     => $old['content'],
                    'thumbnail'   => $thumbnail,
                    'category_id' => $old['category_id'],
                    'author_id'   => (int)Auth::user()['id'],
                    'status'      => $old['status'],
                ]);
                header('Location: /nhom3-lap-trinh-web/public/posts');
                exit;
=======
    public function __construct(?PDO $pdo = null)
    {
        if ($pdo === null) {
            global $pdo;
            if (!($pdo instanceof PDO) && class_exists('Database') && method_exists('Database', 'getConnection')) {
                $pdo = Database::getConnection();
>>>>>>> 71d363ac2e8d1616d7b2e7824bd27445f2beeb2e
            }
        }

        if (!($pdo instanceof PDO)) {
            throw new RuntimeException('Không khởi tạo được kết nối PDO cho PostController.');
        }

        $this->postModel = new Post($pdo);
        $this->ensureSessionAndCsrf();
    }

    public function index(): void
    {
        $user = $this->requireAuth();
        $posts = $this->postModel->getByUser((int)$user['id'], $user['role'] ?? 'author');

        $this->render('posts/index', [
            'posts' => $posts,
            'user'  => $user,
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
        $errors = $this->validateInput($data);

        $upload = $this->handleUpload($_FILES['image'] ?? null);
        if ($upload['error'] !== null) {
            $errors['image'] = $upload['error'];
        }

        if (!empty($errors)) {
            if (!empty($upload['filename'])) {
                $this->deleteUploadFile($upload['filename']);
            }
            $this->render('posts/form', [
                'post'       => [],
                'old'        => $data,
                'errors'     => $errors,
                'categories' => $this->postModel->getCategories(),
            ]);
            return;
        }

        $data['user_id'] = (int)$user['id'];
        $data['image'] = $upload['filename'];

        $this->postModel->create($data);
        $_SESSION['success'] = 'Đã tạo bài viết thành công và gửi chờ duyệt.';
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

<<<<<<< HEAD
        $categories = $this->postModel->getCategories();
        $errors = [];
        $old = $post;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            Auth::verifyCsrf($_POST['csrf_token'] ?? '');

            $old['title']       = trim($_POST['title'] ?? '');
            $old['summary']     = trim($_POST['summary'] ?? '');
            $old['content']     = trim($_POST['content'] ?? '');
            $old['category_id'] = (int)($_POST['category_id'] ?? 0);
            $old['status']      = in_array($_POST['status'] ?? 'draft', ['draft', 'pending'], true) ? $_POST['status'] : 'draft';

            if ($old['title'] === '' || mb_strlen($old['title']) < 5) {
                $errors['title'] = 'Tiêu đề tối thiểu 5 ký tự.';
            }
            if ($old['summary'] === '') {
                $errors['summary'] = 'Tóm tắt không được để trống.';
            }
            if ($old['content'] === '' || mb_strlen($old['content']) < 20) {
                $errors['content'] = 'Nội dung tối thiểu 20 ký tự.';
            }

            $thumbnail = $post['thumbnail'];
            if (!empty($_FILES['thumbnail']['name'])) {
                $uploadResult = $this->handleUpload($_FILES['thumbnail']);
                if (isset($uploadResult['error'])) {
                    $errors['thumbnail'] = $uploadResult['error'];
                } else {
                    $thumbnail = $uploadResult['path'];
                }
            }

            if (empty($errors)) {
                $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $old['title']), '-')) . '-' . time();
                $this->postModel->update($id, [
                    'title'       => $old['title'],
                    'slug'        => $slug,
                    'summary'     => $old['summary'],
                    'content'     => $old['content'],
                    'thumbnail'   => $thumbnail,
                    'category_id' => $old['category_id'],
                    'status'      => $old['status'],
                ]);
                header('Location: /nhom3-lap-trinh-web/public/posts');
                exit;
            }
        }

        require __DIR__ . '/../Views/posts/form.php';
=======
        $this->render('posts/form', [
            'post'       => $post,
            'old'        => [],
            'errors'     => [],
            'categories' => $this->postModel->getCategories(),
        ]);
>>>>>>> 71d363ac2e8d1616d7b2e7824bd27445f2beeb2e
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
        $errors = $this->validateInput($data);

        $upload = $this->handleUpload($_FILES['image'] ?? null);
        if ($upload['error'] !== null) {
            $errors['image'] = $upload['error'];
        }

        if (!empty($errors)) {
            if (!empty($upload['filename'])) {
                $this->deleteUploadFile($upload['filename']);
            }
            $this->render('posts/form', [
                'post'       => $post,
                'old'        => $data,
                'errors'     => $errors,
                'categories' => $this->postModel->getCategories(),
            ]);
            return;
        }

        $oldImage = $post['image'] ?? null;
        if (!empty($upload['filename'])) {
            $data['image'] = $upload['filename'];
        } else {
            $data['image'] = $oldImage;
        }

        $this->postModel->update($id, $data);

        if (!empty($upload['filename']) && !empty($oldImage) && $oldImage !== $upload['filename']) {
            $this->deleteUploadFile($oldImage);
        }

        $_SESSION['success'] = 'Đã cập nhật bài viết thành công.';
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

        $this->postModel->delete($id);
        if (!empty($post['image'])) {
            $this->deleteUploadFile((string)$post['image']);
        }

        $_SESSION['success'] = 'Đã xóa bài viết.';
        $this->redirect('/posts');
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
<<<<<<< HEAD
        header('Location: /nhom3-lap-trinh-web/public/posts');
=======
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

    private function requireAuth(): array
    {
        if (!empty($_SESSION['user']) && is_array($_SESSION['user'])) {
            return $_SESSION['user'];
        }
        $this->redirect('/login');
    }

    private function canManagePost(array $post, array $user): bool
    {
        $role = $user['role'] ?? 'author';
        if (in_array($role, ['admin', 'moderator', 'editor'], true)) {
            return true;
        }
        return (int)($post['user_id'] ?? 0) === (int)($user['id'] ?? 0);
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
        header('Location: ' . $this->baseUrl . $path);
>>>>>>> 71d363ac2e8d1616d7b2e7824bd27445f2beeb2e
        exit;
    }
}