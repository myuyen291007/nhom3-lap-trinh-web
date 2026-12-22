<?php
require_once __DIR__ . '/../Models/UserModel.php';

class UserController {
    private $userModel;

    public function __construct() {
        Auth::requireRole(['admin']); // Bắt buộc phải là Admin
        global $pdo;
        $this->userModel = new UserModel($pdo);
    }

    public function index() {
        $users = $this->userModel->getAll();
        require __DIR__ . '/../Views/admin/users/index.php';
    }

    public function create() {
        $user = null;
        require __DIR__ . '/../Views/admin/users/form.php';
    }

    public function store() {
        Auth::verifyCsrf();
        $data = [
            'full_name' => trim($_POST['full_name'] ?? ''),
            'username' => trim($_POST['username'] ?? ''),
            'email' => trim($_POST['email'] ?? ''),
            'password' => password_hash($_POST['password'] ?? '123456', PASSWORD_DEFAULT),
            'role' => $_POST['role'] ?? 'user',
            'is_active' => isset($_POST['is_active']) ? 1 : 0
        ];
        if (!$this->userModel->exists($data['username'], $data['email'])) {
            $this->userModel->create($data);
        }
        redirect('admin/users');
    }

    public function edit() {
        $id = (int)($_GET['id'] ?? 0);
        $user = $this->userModel->findById($id);
        if (!$user) die("Không tìm thấy tài khoản.");
        require __DIR__ . '/../Views/admin/users/form.php';
    }

    public function update() {
        Auth::verifyCsrf();
        $id = (int)($_POST['id'] ?? 0);
        $data = [
            'full_name' => trim($_POST['full_name'] ?? ''),
            'email' => trim($_POST['email'] ?? ''),
            'role' => $_POST['role'] ?? 'user',
            'is_active' => isset($_POST['is_active']) ? 1 : 0,
            'password' => !empty($_POST['password']) ? password_hash($_POST['password'], PASSWORD_DEFAULT) : ''
        ];
        $this->userModel->updateByAdmin($id, $data);
        redirect('admin/users');
    }
}