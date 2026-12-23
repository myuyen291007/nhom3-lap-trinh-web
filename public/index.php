<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../app/core/Auth.php';
require_once __DIR__ . '/../app/core/Helpers.php';
require_once __DIR__ . '/../app/core/Router.php';

$router = new Router();

$router->get('/', function() {
    echo "<h2>Chào mừng đến với Website Tin tức Nhóm 3!</h2>";
    if (Auth::check()) {
        $u = Auth::user();
        echo "<p>Xin chào, <b>" . e($u['full_name']) . "</b> (Quyền: " . e($u['role']) . ")</p>";
        echo "<a href='/DuAnNhom3/public/profile'>Thông tin cá nhân</a> | ";
        if ($u['role'] === 'admin') {
            echo "<a href='/DuAnNhom3/public/admin/users'>Quản lý tài khoản</a> | ";
        }
        echo "<a href='/DuAnNhom3/public/logout'>Đăng xuất</a>";
    } else {
        echo "<a href='/DuAnNhom3/public/login'>Đăng nhập</a> | <a href='/DuAnNhom3/public/register'>Đăng ký</a>";
    }
});

$router->get('/register', ['AuthController', 'showRegister']);
$router->post('/register', ['AuthController', 'register']);
$router->get('/login', ['AuthController', 'showLogin']);
$router->post('/login', ['AuthController', 'login']);
$router->get('/logout', ['AuthController', 'logout']);
$router->get('/profile', ['AuthController', 'showProfile']);
$router->post('/profile', ['AuthController', 'updateProfile']);

$router->get('/admin/users', ['UserController', 'index']);
$router->get('/admin/users/create', ['UserController', 'create']);
$router->post('/admin/users/store', ['UserController', 'store']);
$router->get('/admin/users/edit', ['UserController', 'edit']);
$router->post('/admin/users/update', ['UserController', 'update']);
$router->get('/admin/dashboard', function() use ($pdo) {
    require_once __DIR__ . '/../app/Controllers/DashboardController.php';
    (new DashboardController($pdo))->index();
});

$router->dispatch();