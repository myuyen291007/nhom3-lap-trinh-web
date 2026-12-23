<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../app/core/Auth.php';
require_once __DIR__ . '/../app/core/Helpers.php';
require_once __DIR__ . '/../app/core/Router.php';
require_once __DIR__ . '/../app/Controllers/PostController.php';
$router = new Router();

$router->get('/', function() {
    echo "<h2>Chào mừng đến với Website Tin tức Nhóm 3!</h2>";
    if (Auth::check()) {
        $u = Auth::user();
        echo "<p>Xin chào, <b>" . e($u['full_name']) . "</b> (Quyền: " . e($u['role']) . ")</p>";
<<<<<<< HEAD
        echo "<a href='/nhom-3-lap-trinh-web/public/profile'>Thông tin cá nhân</a> | ";
        echo "<a href='/nhom-3-lap-trinh-web/public/posts'>Quản lý bài viết</a> | ";
        if ($u['role'] === 'admin') {
            echo "<a href='/nhom-3-lap-trinh-web/public/admin/users'>Quản lý tài khoản</a> | ";
        }
        echo "<a href='/nhom-3-lap-trinh-web/public/logout'>Đăng xuất</a>";
    } else {
        echo "<a href='/nhom-3-lap-trinh-web/public/login'>Đăng nhập</a> | <a href='/nhom-3-lap-trinh-web/public/register'>Đăng ký</a>";
=======
        echo "<a href='/nhom3-lap-trinh-web/public/profile'>Thông tin cá nhân</a> | ";
        echo "<a href='/nhom3-lap-trinh-web/public/posts'>Quản lý bài viết</a> | ";
        if ($u['role'] === 'admin') {
            echo "<a href='/nhom3-lap-trinh-web/public/admin/users'>Quản lý tài khoản</a> | ";
        }
        echo "<a href='/nhom3-lap-trinh-web/public/logout'>Đăng xuất</a>";
    } else {
        echo "<a href='/nhom3-lap-trinh-web/public/login'>Đăng nhập</a> | <a href='/nhom3-lap-trinh-web/public/register'>Đăng ký</a>";
>>>>>>> c43f56111f4c484b73ce378b24bcf94a7747332f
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

$router->get('/posts', ['PostController', 'index']);
$router->get('/posts/create', ['PostController', 'create']);
$router->post('/posts/create', ['PostController', 'create']);
$router->get('/posts/edit', ['PostController', 'edit']);
$router->post('/posts/edit', ['PostController', 'edit']);
$router->post('/posts/delete', ['PostController', 'delete']);

require_once __DIR__ . '/../app/Models/CommentModel.php';
require_once __DIR__ . '/../app/Controllers/ModerationController.php';
$db = isset($pdo) ? $pdo : (class_exists('Database') ? Database::getConnection() : null);
$commentModel = new CommentModel($db);
$moderationController = new ModerationController($commentModel);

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

$router->get('/admin/comments',          fn() => $moderationController->index());
$router->post('/comments/store',         fn() => $moderationController->store());
$router->post('/admin/comments/status',  fn() => $moderationController->updateStatus());
$router->post('/admin/comments/delete',  fn() => $moderationController->delete());
$router->dispatch();