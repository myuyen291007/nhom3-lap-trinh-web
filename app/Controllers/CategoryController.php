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

    // Danh sách danh mục
    public function index(): void {
        Auth::requireRole(['admin']);
        $categories = $this->categoryModel->getAll();
        require __DIR__ . '/../Views/admin/categories/index.php';
    }

    // Hiển thị form thêm mới
    public function createForm(): void {
        Auth::requireRole(['admin']);
        $category = null;
        $error = '';
        require __DIR__ . '/../Views/admin/categories/form.php';
    }

    // Xử lý thêm danh mục
    public function store(): void {
        Auth::requireRole(['admin']);
        Auth::verifyCsrf($_POST['csrf_token'] ?? '');

        $name = trim($_POST['name'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $slug = createSlug($name);

        if ($name === '') {
            $error = 'Tên danh mục không được để trống.';
            $category = ['name' => $name, 'description' => $description];
            require __DIR__ . '/../Views/admin/categories/form.php';
            return;
        }

        if ($this->categoryModel->slugExists($slug)) {
            $error = 'Danh mục này đã tồn tại (trùng slug).';
            $category = ['name' => $name, 'description' => $description];
            require __DIR__ . '/../Views/admin/categories/form.php';
            return;
        }

        $this->categoryModel->create($name, $slug, $description);
<<<<<<< HEAD
        header('Location: /nhom3-lap-trinh-web/public/admin/categories');
=======
        header('Location: ///nhom3-lap-trinh-web/public//public//public/admin/categories');
>>>>>>> 71d363ac2e8d1616d7b2e7824bd27445f2beeb2e
        exit;
    }

    // Hiển thị form sửa
    public function editForm(): void {
        Auth::requireRole(['admin']);
        $id = (int) ($_GET['id'] ?? 0);
        $category = $this->categoryModel->findById($id);
        if (!$category) {
            die('Không tìm thấy danh mục.');
        }
        $error = '';
        require __DIR__ . '/../Views/admin/categories/form.php';
    }

    // Xử lý cập nhật danh mục
    public function update(): void {
        Auth::requireRole(['admin']);
        Auth::verifyCsrf($_POST['csrf_token'] ?? '');

        $id = (int) ($_POST['id'] ?? 0);
        $name = trim($_POST['name'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $slug = createSlug($name);

        if ($name === '') {
            $error = 'Tên danh mục không được để trống.';
            $category = ['id' => $id, 'name' => $name, 'description' => $description];
            require __DIR__ . '/../Views/admin/categories/form.php';
            return;
        }

        if ($this->categoryModel->slugExists($slug, $id)) {
            $error = 'Tên danh mục này đã trùng với danh mục khác.';
            $category = ['id' => $id, 'name' => $name, 'description' => $description];
            require __DIR__ . '/../Views/admin/categories/form.php';
            return;
        }

        $this->categoryModel->update($id, $name, $slug, $description);
<<<<<<< HEAD
        header('Location: /nhom3-lap-trinh-web/public/admin/categories');
=======
        header('Location: ///nhom3-lap-trinh-web/public//public//public/admin/categories');
>>>>>>> 71d363ac2e8d1616d7b2e7824bd27445f2beeb2e
        exit;
    }

    // Xử lý xóa danh mục
    public function delete(): void {
        Auth::requireRole(['admin']);
        Auth::verifyCsrf($_POST['csrf_token'] ?? '');

        $id = (int) ($_POST['id'] ?? 0);
        if ($id > 0) {
            $this->categoryModel->delete($id);
        }
<<<<<<< HEAD
        header('Location: /nhom3-lap-trinh-web/public/admin/categories');
=======
        header('Location: ///nhom3-lap-trinh-web/public//public//public/admin/categories');
>>>>>>> 71d363ac2e8d1616d7b2e7824bd27445f2beeb2e
        exit;
    }
}