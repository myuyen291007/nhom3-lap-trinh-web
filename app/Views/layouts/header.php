<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$baseUrl = '/nhom3-lap-trinh-web/public';
$currentUser = $_SESSION['user'] ?? null;
$currentRole = $currentUser['role'] ?? ($_SESSION['role'] ?? '');
$pageTitle = $pageTitle ?? 'Tin Tức Nhóm 3';
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?> - Tin Tức Nhóm 3</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="<?= $baseUrl ?>/css/style.css" rel="stylesheet">
</head>
<body>
<header class="site-header sticky-top shadow-sm">
    <div class="container py-2">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
            <a href="<?= $baseUrl ?>/" class="d-flex align-items-center gap-2 text-decoration-none">
                <span class="bg-primary text-white rounded-3 d-inline-flex align-items-center justify-content-center" style="width:42px;height:42px;">
                    <i class="bi bi-book-half fs-4"></i>
                </span>
                <div>
                    <div class="brand-title">Tin Tức Nhóm 3</div>
                    <div class="brand-slogan">Kết nối tri thức - Lan tỏa thông tin</div>
                </div>
            </a>

            <nav class="d-flex align-items-center gap-1 flex-wrap">
                <a href="<?= $baseUrl ?>/" class="nav-link nav-link-custom">
                    <i class="bi bi-house-door-fill me-1"></i> Trang chủ
                </a>
                <?php if (!empty($currentUser)): ?>
                    <?php if (in_array($currentRole, ['admin', 'editor', 'author'], true)): ?>
                        <a href="<?= $baseUrl ?>/posts" class="nav-link nav-link-custom">
                            <i class="bi bi-file-earmark-text me-1"></i> Bài viết
                        </a>
                    <?php endif; ?>
                    <?php if (in_array($currentRole, ['admin', 'editor'], true)): ?>
                        <a href="<?= $baseUrl ?>/admin/dashboard" class="nav-link nav-link-custom">
                            <i class="bi bi-speedometer2 me-1"></i> Thống kê
                        </a>
                        <a href="<?= $baseUrl ?>/admin/comments" class="nav-link nav-link-custom">
                            <i class="bi bi-chat-dots me-1"></i> Kiểm duyệt
                        </a>
                    <?php endif; ?>
                    <?php if ($currentRole === 'admin'): ?>
                        <a href="<?= $baseUrl ?>/admin/categories" class="nav-link nav-link-custom">
                            <i class="bi bi-folder me-1"></i> Danh mục
                        </a>
                        <a href="<?= $baseUrl ?>/admin/tags" class="nav-link nav-link-custom">
                            <i class="bi bi-tags me-1"></i> Thẻ
                        </a>
                        <a href="<?= $baseUrl ?>/admin/users" class="nav-link nav-link-custom">
                            <i class="bi bi-people me-1"></i> Tài khoản
                        </a>
                    <?php endif; ?>
                <?php endif; ?>
            </nav>

            <div class="d-flex align-items-center gap-2">
                <?php if (!empty($currentUser)): ?>
                    <a href="<?= $baseUrl ?>/notifications" class="btn btn-outline-primary rounded-pill btn-sm px-3 text-nowrap">
                        <i class="bi bi-bell"></i> Thông báo
                    </a>
                    <a href="<?= $baseUrl ?>/profile" class="btn btn-outline-secondary rounded-pill btn-sm px-3 text-nowrap">
                        <i class="bi bi-person-circle"></i> Hồ sơ
                    </a>
                    <a href="<?= $baseUrl ?>/logout" class="btn btn-login-pill btn-sm text-nowrap">
                        <i class="bi bi-box-arrow-right"></i> Đăng xuất
                    </a>
                <?php else: ?>
                    <a href="<?= $baseUrl ?>/login" class="btn btn-login-pill text-nowrap">
                        <i class="bi bi-person me-1"></i> Đăng nhập
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</header>