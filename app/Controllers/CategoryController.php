<?php
require_once __DIR__ . '/../Models/CategoryModel.php';
require_once __DIR__ . '/../core/Auth.php';
require_once __DIR__ . '/../core/Helpers.php';

class CategoryController {
    private CategoryModel $categoryModel;

    public function __construct() {
        global $pdo;
        $this->categoryModel = new CategoryModel($pdo);
    }

    // Danh sÃ¡ch danh má»¥c
    public function index(): void {
        Auth::requireRole(['admin']);
        $categories = $this->categoryModel->getAll();
        require __DIR__ . '/../Views/admin/categories/index.php';
    }

    // Hiá»ƒn thá»‹ form thÃªm má»›i
    public function createForm(): void {
        Auth::requireRole(['admin']);
        $category = null;
        $error = '';
        require __DIR__ . '/../Views/admin/categories/form.php';
    }

    // Xá»­ lÃ½ thÃªm danh má»¥c
    public function store(): void {
        Auth::requireRole(['admin']);
        Auth::verifyCsrf($_POST['csrf_token'] ?? '');

        $name = trim($_POST['name'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $slug = createSlug($name);

        if ($name === '') {
            $error = 'TÃªn danh má»¥c khÃ´ng Ä‘Æ°á»£c Ä‘á»ƒ trá»‘ng.';
            $category = ['name' => $name, 'description' => $description];
            require __DIR__ . '/../Views/admin/categories/form.php';
            return;
        }

        if ($this->categoryModel->slugExists($slug)) {
            $error = 'Danh má»¥c nÃ y Ä‘Ã£ tá»“n táº¡i (trÃ¹ng slug).';
            $category = ['name' => $name, 'description' => $description];
            require __DIR__ . '/../Views/admin/categories/form.php';
            return;
        }

        $this->categoryModel->create($name, $slug, $description);
        header('Location: /nhom-3-lap-trinh-web/public/admin/categories');
        header('Location: /nhom3-lap-trinh-web/public/admin/categories');
        exit;
    }

    // Hiá»ƒn thá»‹ form sá»­a
    public function editForm(): void {
        Auth::requireRole(['admin']);
        $id = (int) ($_GET['id'] ?? 0);
        $category = $this->categoryModel->findById($id);
        if (!$category) {
            die('KhÃ´ng tÃ¬m tháº¥y danh má»¥c.');
        }
        $error = '';
        require __DIR__ . '/../Views/admin/categories/form.php';
    }

    // Xá»­ lÃ½ cáº­p nháº­t danh má»¥c
    public function update(): void {
        Auth::requireRole(['admin']);
        Auth::verifyCsrf($_POST['csrf_token'] ?? '');

        $id = (int) ($_POST['id'] ?? 0);
        $name = trim($_POST['name'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $slug = createSlug($name);

        if ($name === '') {
            $error = 'TÃªn danh má»¥c khÃ´ng Ä‘Æ°á»£c Ä‘á»ƒ trá»‘ng.';
            $category = ['id' => $id, 'name' => $name, 'description' => $description];
            require __DIR__ . '/../Views/admin/categories/form.php';
            return;
        }

        if ($this->categoryModel->slugExists($slug, $id)) {
            $error = 'TÃªn danh má»¥c nÃ y Ä‘Ã£ trÃ¹ng vá»›i danh má»¥c khÃ¡c.';
            $category = ['id' => $id, 'name' => $name, 'description' => $description];
            require __DIR__ . '/../Views/admin/categories/form.php';
            return;
        }

        $this->categoryModel->update($id, $name, $slug, $description);
        header('Location: /nhom-3-lap-trinh-web/public/admin/categories');
        header('Location: /nhom3-lap-trinh-web/public/admin/categories');
        exit;
    }

    // Xá»­ lÃ½ xÃ³a danh má»¥c
    public function delete(): void {
        Auth::requireRole(['admin']);
        Auth::verifyCsrf($_POST['csrf_token'] ?? '');

        $id = (int) ($_POST['id'] ?? 0);
        if ($id > 0) {
            $this->categoryModel->delete($id);
        }
        header('Location: /nhom-3-lap-trinh-web/public/admin/categories');
        header('Location: /nhom3-lap-trinh-web/public/admin/categories');
        exit;
    }
}
