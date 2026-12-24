<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tìm kiếm: <?= e($keyword) ?> - Tin Tức Nhóm 3</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="/nhom3-lap-trinh-web/public/css/style.css" rel="stylesheet">
</head>
<body>

<!-- HEADER (Đồng bộ Trang chủ) -->
<header class="site-header sticky-top shadow-sm">
    <div class="container py-2">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
            <a href="/nhom3-lap-trinh-web/public/" class="d-flex align-items-center gap-2 text-decoration-none">
                <span class="bg-primary text-white rounded-3 d-inline-flex align-items-center justify-content-center" style="width:42px;height:42px;">
                    <i class="bi bi-book-half fs-4"></i>
                </span>
                <div>
                    <div class="brand-title">Tin Tức Nhóm 3</div>
                    <div class="brand-slogan">Kết nối tri thức - Lan tỏa thông tin</div>
                </div>
            </a>

            <nav class="d-flex align-items-center gap-1 flex-wrap">
                <a href="/nhom3-lap-trinh-web/public/" class="nav-link nav-link-custom">
                    <i class="bi bi-house-door-fill me-1"></i> Trang chủ
                </a>
                <?php foreach ($categories as$cat): ?>
                    <a href="/nhom3-lap-trinh-web/public/category?slug=<?= urlencode($cat['slug']) ?>" class="nav-link nav-link-custom">
                        <i class="bi bi-newspaper me-1"></i> <?= e($cat['name']) ?>
                    </a>
                <?php endforeach; ?>
            </nav>

            <div class="d-flex align-items-center gap-2">
                <form class="position-relative" method="GET" action="/nhom3-lap-trinh-web/public/search">
                    <input class="form-control form-control-sm search-rounded" type="search" name="q" value="<?= e($keyword) ?>" placeholder="Tìm bài viết...">
                    <button class="search-btn-icon" type="submit"><i class="bi bi-search"></i></button>
                </form>
                <a href="/nhom3-lap-trinh-web/public/login" class="btn btn-login-pill text-nowrap">
                    <i class="bi bi-person me-1"></i> Đăng nhập
                </a>
            </div>
        </div>
    </div>
</header>

<!-- NỘI DUNG CHÍNH -->
<main class="container my-4">
    <div class="row g-4">
        <!-- CỘT TRÁI (9 phần) -->
        <div class="col-lg-9">
            <div class="bg-white p-4 rounded-4 shadow-sm mb-4">
                <h4 class="section-title mb-3">Tìm kiếm bài viết</h4>
                <form class="d-flex gap-2" method="GET" action="/nhom3-lap-trinh-web/public/search">
                    <input class="form-control rounded-pill px-3" type="search" name="q" value="<?= e($keyword) ?>" placeholder="Nhập từ khóa cần tìm...">
                    <button class="btn btn-login-pill text-nowrap px-4" type="submit">
                        <i class="bi bi-search me-1"></i> Tìm kiếm
                    </button>
                </form>
                <?php if ($keyword !== ''): ?>
                    <div class="small text-muted mt-2">
                        Kết quả tìm kiếm cho từ khóa: <strong class="text-primary">"<?= e($keyword) ?>"</strong> (<?= count($posts) ?> bài viết)
                    </div>