<?php
// ThÃ nh viÃªn 2: Controller quáº£n lÃ½ Tháº» (Tags)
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
            $error = 'TÃªn tháº» khÃ´ng Ä‘Æ°á»£c Ä‘á»ƒ trá»‘ng.';
            $tag = ['name' => $name];
            require __DIR__ . '/../Views/admin/tags/form.php';
            return;
        }

        if ($this->tagModel->slugExists($slug)) {
            $error = 'Tháº» nÃ y Ä‘Ã£ tá»“n táº¡i (trÃ¹ng slug).';
            $tag = ['name' => $name];
            require __DIR__ . '/../Views/admin/tags/form.php';
            return;
        }

        $this->tagModel->create($name, $slug);
        header('Location: /nhom-3-lap-trinh-web/public/admin/tags');
        header('Location: /nhom3-lap-trinh-web/public/admin/tags');
        exit;
    }

    public function editForm(): void {
        Auth::requireRole(['admin']);
        $id = (int) ($_GET['id'] ?? 0);
        $tag = $this->tagModel->findById($id);
        if (!$tag) {
            die('KhÃ´ng tÃ¬m tháº¥y tháº».');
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
            $error = 'TÃªn tháº» khÃ´ng Ä‘Æ°á»£c Ä‘á»ƒ trá»‘ng.';
            $tag = ['id' => $id, 'name' => $name];
            require __DIR__ . '/../Views/admin/tags/form.php';
            return;
        }

        if ($this->tagModel->slugExists($slug, $id)) {
            $error = 'TÃªn tháº» nÃ y Ä‘Ã£ trÃ¹ng vá»›i tháº» khÃ¡c.';
            $tag = ['id' => $id, 'name' => $name];
            require __DIR__ . '/../Views/admin/tags/form.php';
            return;
        }

        $this->tagModel->update($id, $name, $slug);
        header('Location: /nhom-3-lap-trinh-web/public/admin/tags');
        header('Location: /nhom3-lap-trinh-web/public/admin/tags');
        exit;
    }

    public function delete(): void {
        Auth::requireRole(['admin']);
        Auth::verifyCsrf($_POST['csrf_token'] ?? '');

        $id = (int) ($_POST['id'] ?? 0);
        if ($id > 0) {
            $this->tagModel->delete($id);
        }
        header('Location: /nhom-3-lap-trinh-web/public/admin/tags');
        header('Location: /nhom3-lap-trinh-web/public/admin/tags');
        exit;
    }
}
