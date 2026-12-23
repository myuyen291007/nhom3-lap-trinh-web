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

require_once __DIR__ . '/../app/Controllers/CategoryController.php';

$router->get('/admin/categories', ['CategoryController', 'index']);
$router->get('/admin/categories/create', ['CategoryController', 'createForm']);
$router->post('/admin/categories/store', ['CategoryController', 'store']);
$router->get('/admin/categories/edit', ['CategoryController', 'editForm']);
$router->post('/admin/categories/update', ['CategoryController', 'update']);
$router->post('/admin/categories/delete', ['CategoryController', 'delete']);

require_once __DIR__ . '/../app/Controllers/TagController.php';

$router->get('/admin/tags', ['TagController', 'index']);
$router->get('/admin/tags/create', ['TagController', 'createForm']);
$router->post('/admin/tags/store', ['TagController', 'store']);
$router->get('/admin/tags/edit', ['TagController', 'editForm']);
$router->post('/admin/tags/update', ['TagController', 'update']);
$router->post('/admin/tags/delete', ['TagController', 'delete']);

require_once __DIR__ . '/../app/Controllers/HomeController.php';

$router->get('/', ['HomeController', 'index']);
$router->get('/category', ['HomeController', 'category']);
$router->get('/post', ['HomeController', 'detail']);
$router->get('/search', ['HomeController', 'search']);
$router->dispatch();