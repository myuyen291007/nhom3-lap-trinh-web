<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../app/core/Auth.php';
require_once __DIR__ . '/../app/core/Helpers.php';
require_once __DIR__ . '/../app/core/Router.php';

$router = new Router();

// --- TRANG CÔNG KHAI ---
$router->get('/', ['HomeController', 'index']);
$router->get('/category', ['HomeController', 'category']);
$router->get('/post', ['HomeController', 'detail']);
$router->get('/search', ['HomeController', 'search']);

// --- XÁC THỰC & TÀI KHOẢN CÁ NHÂN ---
$router->get('/register', ['AuthController', 'showRegister']);
$router->post('/register', ['AuthController', 'register']);
$router->get('/login', ['AuthController', 'showLogin']);
$router->post('/login', ['AuthController', 'login']);
$router->get('/logout', ['AuthController', 'logout']);
$router->get('/profile', ['AuthController', 'showProfile']);
$router->post('/profile', ['AuthController', 'updateProfile']);

// --- QUẢN LÝ NGƯỜI DÙNG & THỐNG KÊ ---
$router->get('/admin/users', ['UserController', 'index']);
$router->get('/admin/users/create', ['UserController', 'create']);
$router->post('/admin/users/store', ['UserController', 'store']);
$router->get('/admin/users/edit', ['UserController', 'edit']);
$router->post('/admin/users/update', ['UserController', 'update']);
$router->get('/admin/dashboard', function () use ($pdo) {
    require_once __DIR__ . '/../app/Controllers/DashboardController.php';
    (new DashboardController($pdo))->index();
});

// --- QUẢN LÝ BÀI VIẾT (TÁC GIẢ & ADMIN) ---
$router->get('/posts', ['PostController', 'index']);
$router->get('/posts/create', ['PostController', 'create']);
$router->post('/posts/store', ['PostController', 'store']);
$router->get('/posts/edit', ['PostController', 'edit']);
$router->post('/posts/update', ['PostController', 'update']);
$router->post('/posts/submit', ['PostController', 'submit']);
$router->post('/posts/delete', ['PostController', 'delete']);

// --- DANH MỤC (ADMIN) ---
$router->get('/admin/categories', ['CategoryController', 'index']);
$router->get('/admin/categories/create', ['CategoryController', 'createForm']);
$router->post('/admin/categories/store', ['CategoryController', 'store']);
$router->get('/admin/categories/edit', ['CategoryController', 'editForm']);
$router->post('/admin/categories/update', ['CategoryController', 'update']);
$router->post('/admin/categories/delete', ['CategoryController', 'delete']);

// --- THẺ / TAGS (ADMIN) ---
$router->get('/admin/tags', ['TagController', 'index']);
$router->get('/admin/tags/create', ['TagController', 'createForm']);
$router->post('/admin/tags/store', ['TagController', 'store']);
$router->get('/admin/tags/edit', ['TagController', 'editForm']);
$router->post('/admin/tags/update', ['TagController', 'update']);
$router->post('/admin/tags/delete', ['TagController', 'delete']);

// --- KIỂM DUYỆT BÀI VIẾT & BÌNH LUẬN ---
require_once __DIR__ . '/../app/Models/CommentModel.php';
require_once __DIR__ . '/../app/Controllers/ModerationController.php';
require_once __DIR__ . '/../app/Controllers/InteractionController.php';
$commentModel = new CommentModel($pdo);
$moderationController = new ModerationController($commentModel);

$router->get('/admin/comments',           fn() => $moderationController->index());
$router->post('/comments/store',          fn() => $moderationController->store());
$router->post('/admin/comments/status',   fn() => $moderationController->updateStatus());
$router->post('/admin/comments/delete',   fn() => $moderationController->delete());
$router->post('/admin/articles/moderate', fn() => $moderationController->moderateArticle());

$router->post('/admin/posts/approve', [PostController::class, 'approve']);
$router->post('/admin/posts/reject', [PostController::class, 'reject']);
$router->post('/admin/posts/publish', [PostController::class, 'publish']);
$router->post('/admin/posts/hide', [PostController::class, 'hide']);

$router->post('/articles/like', [InteractionController::class, 'toggleLike']);
$router->post('/articles/comment', [InteractionController::class, 'storeComment']);

$router->get('/notifications', ['NotificationController', 'index']);
$router->post('/notifications/read', ['NotificationController', 'markRead']);
$router->post('/notifications/read-all', ['NotificationController', 'markAllRead']);


$router->dispatch();