<?php
require_once __DIR__ . '/../Models/Post.php';

class PostController {
    private Post $postModel;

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
                header('Location: /nhom-3-lap-trinh-web/public/posts');
                exit;
            }
        }

        require __DIR__ . '/../Views/posts/form.php';
    }

    
    public function edit(): void {
        Auth::requireRole(['author', 'editor', 'admin']);
        $id = (int)($_GET['id'] ?? 0);
        $post = $this->postModel->findById($id);
        $user = Auth::user();

        if (!$post || ($post['author_id'] != $user['id'] && $user['role'] !== 'admin')) {
            die('Không tìm thấy bài viết hoặc bạn không có quyền sửa.');
        }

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
                header('Location: /nhom-3-lap-trinh-web/public/posts');
                exit;
            }
        }

        require __DIR__ . '/../Views/posts/form.php';
    }

    
    public function delete(): void {
        Auth::requireRole(['author', 'editor', 'admin']);
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            Auth::verifyCsrf($_POST['csrf_token'] ?? '');
            $id = (int)($_POST['id'] ?? 0);
            $post = $this->postModel->findById($id);
            $user = Auth::user();
            if ($post && ($post['author_id'] == $user['id'] || $user['role'] === 'admin')) {
                $this->postModel->delete($id);
            }
        }
        header('Location: /nhom-3-lap-trinh-web/public/posts');
        exit;
    }


    private function handleUpload(array $file): array {
        $allowedExt = ['jpg', 'jpeg', 'png', 'webp'];
        $maxSize = 2 * 1024 * 1024; // 2MB

        if ($file['error'] !== UPLOAD_ERR_OK) {
            return ['error' => 'Lỗi khi tải ảnh lên.'];
        }
        if ($file['size'] > $maxSize) {
            return ['error' => 'Ảnh không được vượt quá 2MB.'];
        }
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        if (!in_array($ext, $allowedExt, true)) {
            return ['error' => 'Chỉ chấp nhận file ảnh JPG, JPEG, PNG, WEBP.'];
        }

        $uploadDir = __DIR__ . '/../../public/uploads/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }
        $fileName = 'post_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
        move_uploaded_file($file['tmp_name'], $uploadDir . $fileName);
        return ['path' => 'uploads/' . $fileName];
    }
}