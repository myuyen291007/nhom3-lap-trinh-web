<?php
require_once __DIR__ . '/../Models/UserModel.php';

class AuthController {
    private $userModel;

    public function __construct() {
        global $pdo;
        $this->userModel = new UserModel($pdo);
    }

    public function showRegister() {
        require __DIR__ . '/../Views/auth/register.php';
    }

    public function register() {
        Auth::verifyCsrf();
        $fullName = trim($_POST['full_name'] ?? '');
        $username = trim($_POST['username'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $confirm = $_POST['confirm_password'] ?? '';

        if (!$fullName || !$username || !$email || !$password) {
            $error = "Vui lòng nhập đầy đủ thông tin.";
        } elseif ($password !== $confirm) {
            $error = "Mật khẩu xác nhận không khớp.";
        } elseif (strlen($password) < 6) {
            $error = "Mật khẩu phải ít nhất 6 ký tự.";
        } elseif ($this->userModel->exists($username, $email)) {
            $error = "Username hoặc Email đã tồn tại.";
        } else {
            $this->userModel->create([
                'full_name' => $fullName,
                'username' => $username,
                'email' => $email,
                'password' => password_hash($password, PASSWORD_DEFAULT),
                'role' => 'user',
                'is_active' => 1
            ]);
            $success = "Đăng ký thành công! Vui lòng đăng nhập.";
            require __DIR__ . '/../Views/auth/login.php';
            return;
        }
        require __DIR__ . '/../Views/auth/register.php';
    }

    public function showLogin() {
        require __DIR__ . '/../Views/auth/login.php';
    }

    public function login() {
        Auth::verifyCsrf();
        $identity = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';

        $user = $this->userModel->findByUsernameOrEmail($identity);
        if ($user && $user['is_active'] == 1 && password_verify($password, $user['password'])) {
            session_regenerate_id(true);
            $_SESSION['user'] = [
                'id' => $user['id'],
                'username' => $user['username'],
                'full_name' => $user['full_name'],
                'email' => $user['email'],
                'role' => $user['role']
            ];
            $_SESSION['user_id']   = $user['id'];
            $_SESSION['role']      = $user['role'];
            $_SESSION['user_role'] = $user['role'];

            if ($user['role'] === 'admin') {
                redirect('admin/categories');
            } else {
                redirect('/');
            }
        } else {
            $error = "Sai tài khoản/mật khẩu hoặc tài khoản đang bị khóa.";
            require __DIR__ . '/../Views/auth/login.php';
        }
    }

    public function logout() {
        session_unset();
        session_destroy();
        redirect('login');
    }

    public function showProfile() {
        Auth::requireLogin();
        $user = $this->userModel->findById(Auth::user()['id']);
        require __DIR__ . '/../Views/auth/profile.php';
    }

    public function updateProfile() {
        Auth::requireLogin();
        Auth::verifyCsrf();
        $id = Auth::user()['id'];
        $fullName = trim($_POST['full_name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $newPass = $_POST['new_password'] ?? '';

        if (!$fullName || !$email) {
            $error = "Họ tên và email không được để trống.";
        } else {
            $hashed = !empty($newPass) ? password_hash($newPass, PASSWORD_DEFAULT) : null;
            $this->userModel->updateProfile($id, $fullName, $email, $hashed);
            $_SESSION['user']['full_name'] = $fullName;
            $_SESSION['user']['email'] = $email;
            $success = "Cập nhật thông tin cá nhân thành công!";
        }
        $user = $this->userModel->findById($id);
        require __DIR__ . '/../Views/auth/profile.php';
    }
}