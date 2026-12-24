<?php
// Thành viên 2: Controller quản lý Thẻ (Tags)
require_once __DIR__ . '/../Models/TagModel.php';
require_once __DIR__ . '/../core/Auth.php';
require_once __DIR__ . '/../core/Helpers.php';

class TagController {
    private TagModel $tagModel;

    public function __construct() {
        global $pdo;
        $this->tagModel = new TagModel($pdo);
    }

    public function index(): void {
        Auth::requireRole(['admin']);
        $tags = $this->tagModel->getAll();
        require __DIR__ . '/../Views/admin/tags/index.php';
    }

    public function createForm(): void {
        Auth::requireRole(['admin']);
        $tag = null;
        $error = '';
        require __DIR__ . '/../Views/admin/tags/form.php';
    }

    public function store(): void {
        Auth::requireRole(['admin']);
        Auth::verifyCsrf($_POST['csrf_token'] ?? '');

        $name = trim($_POST['name'] ?? '');
        $slug = createSlug($name);

        if ($name === '') {
            $error = 'Tên thẻ không được để trống.';
            $tag = ['name' => $name];
            require __DIR__ . '/../Views/admin/tags/form.php';
            return;
        }

        if ($this->tagModel->slugExists($slug)) {
            $error = 'Thẻ này đã tồn tại (trùng slug).';
            $tag = ['name' => $name];
            require __DIR__ . '/../Views/admin/tags/form.php';
            return;
        }

        $this->tagModel->create($name, $slug);
<<<<<<< HEAD
        header('Location: /nhom3-lap-trinh-web/public/admin/tags');
=======
        header('Location: ///nhom3-lap-trinh-web/public//public//public/admin/tags');
>>>>>>> 71d363ac2e8d1616d7b2e7824bd27445f2beeb2e
        exit;
    }

    public function editForm(): void {
        Auth::requireRole(['admin']);
        $id = (int) ($_GET['id'] ?? 0);
        $tag = $this->tagModel->findById($id);
        if (!$tag) {
            die('Không tìm thấy thẻ.');
        }
        $error = '';
        require __DIR__ . '/../Views/admin/tags/form.php';
    }

    public function update(): void {
        Auth::requireRole(['admin']);
        Auth::verifyCsrf($_POST['csrf_token'] ?? '');

        $id = (int) ($_POST['id'] ?? 0);
        $name = trim($_POST['name'] ?? '');
        $slug = createSlug($name);

        if ($name === '') {
            $error = 'Tên thẻ không được để trống.';
            $tag = ['id' => $id, 'name' => $name];
            require __DIR__ . '/../Views/admin/tags/form.php';
            return;
        }

        if ($this->tagModel->slugExists($slug, $id)) {
            $error = 'Tên thẻ này đã trùng với thẻ khác.';
            $tag = ['id' => $id, 'name' => $name];
            require __DIR__ . '/../Views/admin/tags/form.php';
            return;
        }

        $this->tagModel->update($id, $name, $slug);
<<<<<<< HEAD
        header('Location: /nhom3-lap-trinh-web/public/admin/tags');
=======
        header('Location: ///nhom3-lap-trinh-web/public//public//public/admin/tags');
>>>>>>> 71d363ac2e8d1616d7b2e7824bd27445f2beeb2e
        exit;
    }

    public function delete(): void {
        Auth::requireRole(['admin']);
        Auth::verifyCsrf($_POST['csrf_token'] ?? '');

        $id = (int) ($_POST['id'] ?? 0);
        if ($id > 0) {
            $this->tagModel->delete($id);
        }
<<<<<<< HEAD
        header('Location: /nhom3-lap-trinh-web/public/admin/tags');
=======
        header('Location: ///nhom3-lap-trinh-web/public//public//public/admin/tags');
>>>>>>> 71d363ac2e8d1616d7b2e7824bd27445f2beeb2e
        exit;
    }
}