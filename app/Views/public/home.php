<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$currentUser = $_SESSION['user'] ?? null;
$currentRole = $currentUser['role'] ?? ($_SESSION['role'] ?? '');
$baseUrl = '/nhom3-lap-trinh-web/public';
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tin Tức Nhóm 3 - Trang chủ</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<<<<<<< HEAD
    <link href="/nhom3-lap-trinh-web/public/css/style.css" rel="stylesheet">
=======
    <link href="<?= $baseUrl ?>/css/style.css" rel="stylesheet">
>>>>>>> 71d363ac2e8d1616d7b2e7824bd27445f2beeb2e
</head>
<body>

<header class="site-header sticky-top shadow-sm">
    <div class="container py-2">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
<<<<<<< HEAD
            <!-- Logo -->
            <a href="/nhom3-lap-trinh-web/public/" class="d-flex align-items-center gap-2 text-decoration-none">
=======
            <a href="<?= $baseUrl ?>/" class="d-flex align-items-center gap-2 text-decoration-none">
>>>>>>> 71d363ac2e8d1616d7b2e7824bd27445f2beeb2e
                <span class="bg-primary text-white rounded-3 d-inline-flex align-items-center justify-content-center" style="width:42px;height:42px;">
                    <i class="bi bi-book-half fs-4"></i>
                </span>
                <div>
                    <div class="brand-title">Tin Tức Nhóm 3</div>
                    <div class="brand-slogan">Kết nối tri thức - Lan tỏa thông tin</div>
                </div>
            </a>

            <nav class="d-flex align-items-center gap-1 flex-wrap">
<<<<<<< HEAD
                <a href="/nhom3-lap-trinh-web/public/" class="nav-link nav-pill-active">
=======
                <a href="<?= $baseUrl ?>/" class="nav-link nav-pill-active">
>>>>>>> 71d363ac2e8d1616d7b2e7824bd27445f2beeb2e
                    <i class="bi bi-house-door-fill me-1"></i> Trang chủ
                </a>
                <?php if (!empty($categories)): ?>
                    <?php foreach ($categories as $cat): ?>
<<<<<<< HEAD
                        <a href="/nhom3-lap-trinh-web/public/category?slug=<?= urlencode($cat['slug']) ?>" class="nav-link nav-link-custom">
=======
                        <a href="<?= $baseUrl ?>/category?slug=<?= urlencode($cat['slug']) ?>" class="nav-link nav-link-custom">
>>>>>>> 71d363ac2e8d1616d7b2e7824bd27445f2beeb2e
                            <i class="bi bi-newspaper me-1"></i> <?= e($cat['name']) ?>
                        </a>
                    <?php endforeach; ?>
                <?php endif; ?>
            </nav>

            <div class="d-flex align-items-center gap-2 flex-wrap">
<<<<<<< HEAD
                <form class="position-relative" method="GET" action="/nhom3-lap-trinh-web/public/search">
=======
                <form class="position-relative" method="GET" action="<?= $baseUrl ?>/search">
>>>>>>> 71d363ac2e8d1616d7b2e7824bd27445f2beeb2e
                    <input class="form-control form-control-sm search-rounded" type="search" name="q" placeholder="Tìm bài viết...">
                    <button class="search-btn-icon" type="submit"><i class="bi bi-search"></i></button>
                </form>

                <?php if (!empty($currentUser) || !empty($currentRole)): ?>
                    <?php if (in_array($currentRole, ['admin', 'editor', 'author'], true)): ?>
                        <a href="<?= $baseUrl ?>/posts" class="btn btn-outline-primary rounded-pill px-3 text-nowrap">
                            <i class="bi bi-file-earmark-text me-1"></i> Bài viết
                        </a>
                    <?php endif; ?>
                    <?php if ($currentRole === 'admin'): ?>
<<<<<<< HEAD
                        <a href="/nhom3-lap-trinh-web/public/admin/categories" class="btn btn-outline-primary rounded-pill px-3 text-nowrap">
                            <i class="bi bi-speedometer2 me-1"></i> Quản trị
                        </a>
                    <?php endif; ?>
                    <a href="/nhom3-lap-trinh-web/public/logout" class="btn btn-login-pill text-nowrap">
                        <i class="bi bi-box-arrow-right me-1"></i> Đăng xuất
                    </a>
                <?php else: ?>
                    <a href="/nhom3-lap-trinh-web/public/login" class="btn btn-login-pill text-nowrap">
=======
                        <a href="<?= $baseUrl ?>/admin/categories" class="btn btn-outline-primary rounded-pill px-3 text-nowrap">
                            <i class="bi bi-speedometer2 me-1"></i> Quản trị
                        </a>
                    <?php endif; ?>
                    <a href="<?= $baseUrl ?>/logout" class="btn btn-login-pill text-nowrap">
                        <i class="bi bi-box-arrow-right me-1"></i> Đăng xuất
                    </a>
                <?php else: ?>
                    <a href="<?= $baseUrl ?>/login" class="btn btn-login-pill text-nowrap">
>>>>>>> 71d363ac2e8d1616d7b2e7824bd27445f2beeb2e
                        <i class="bi bi-person me-1"></i> Đăng nhập
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</header>

<main class="container my-4">
    <div class="row g-4">
        <div class="col-lg-9">
            <section class="hero-banner mb-4">
                <div class="hero-content">
                    <span class="badge bg-warning text-dark rounded-pill px-3 py-2 mb-3 fw-semibold">
                        <i class="bi bi-megaphone-fill me-1"></i> Tin nổi bật
                    </span>
                    <h1 class="hero-title">Tuổi trẻ HNMU -<br>Tiên phong, sáng tạo, hội nhập</h1>
                    <p class="hero-subtitle">Cùng nhìn lại những hoạt động nổi bật của sinh viên HNMU trong năm học vừa qua!</p>
<<<<<<< HEAD
                    <a href="<?= ($currentRole === 'admin') ? '/nhom3-lap-trinh-web/public/admin/categories' : '/nhom3-lap-trinh-web/public/login' ?>"
=======
                    <a href="<?= (!empty($currentUser) || !empty($currentRole)) ? ($baseUrl . '/posts') : ($baseUrl . '/login') ?>"
>>>>>>> 71d363ac2e8d1616d7b2e7824bd27445f2beeb2e
                       class="btn btn-light text-primary fw-semibold rounded-pill px-4 py-2">
                        Đăng bài ngay <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>
            </section>

            <div class="d-flex justify-content-between align-items-center mb-3">
                <h4 class="section-title mb-0">Bài viết mới nhất</h4>
<<<<<<< HEAD
                <a href="/nhom3-lap-trinh-web/public/search" class="text-primary fw-semibold text-decoration-none small">
=======
                <a href="<?= $baseUrl ?>/search" class="text-primary fw-semibold text-decoration-none small">
>>>>>>> 71d363ac2e8d1616d7b2e7824bd27445f2beeb2e
                    Xem tất cả <i class="bi bi-arrow-right"></i>
                </a>
            </div>

            <?php if (empty($posts)): ?>
                <div class="bg-white rounded-4 shadow-sm p-5 text-center">
                    <i class="bi bi-inbox fs-1 text-primary d-block mb-2"></i>
                    <div class="fw-semibold text-dark mb-1">Chưa có bài viết nào được xuất bản.</div>
                    <div class="small text-muted">Các bài viết mới sẽ tự động hiển thị tại đây khi được xuất bản.</div>
                </div>
            <?php else: ?>
                <div class="row g-3">
                    <?php
                    $defaultImgs = [
                        'https://images.unsplash.com/photo-1524995997946-a1c2e315a42f?auto=format&fit=crop&w=600&q=80',
                        'https://images.unsplash.com/photo-1523580494863-6f3031224c94?auto=format&fit=crop&w=600&q=80',
                        'https://images.unsplash.com/photo-1541339907198-e08756dedf3f?auto=format&fit=crop&w=600&q=80'
                    ];
                    foreach ($posts as $idx => $post):
                        $thumb = !empty($post['image'])
                            ? ($baseUrl . '/uploads/' . rawurlencode(basename($post['image'])))
                            : (!empty($post['thumbnail']) ? $post['thumbnail'] : $defaultImgs[$idx % count($defaultImgs)]);
                    ?>
                        <div class="col-md-4">
                            <div class="card news-card h-100">
                                <div class="news-card-img-wrap">
                                    <img src="<?= e($thumb) ?>" alt="<?= e($post['title']) ?>">
                                    <span class="news-card-badge"><?= e($post['category_name'] ?? 'Chung') ?></span>
                                </div>
                                <div class="card-body d-flex flex-column">
<<<<<<< HEAD
                                    <a href="/nhom3-lap-trinh-web/public/post?slug=<?= urlencode($post['slug']) ?>" class="news-card-title mb-2">
=======
                                    <a href="<?= $baseUrl ?>/post?slug=<?= urlencode($post['slug']) ?>" class="news-card-title mb-2">
>>>>>>> 71d363ac2e8d1616d7b2e7824bd27445f2beeb2e
                                        <?= e($post['title']) ?>
                                    </a>
                                    <div class="news-meta mb-2 d-flex align-items-center gap-3">
                                        <span><i class="bi bi-calendar3 me-1"></i><?= date('d/m/Y', strtotime($post['created_at'])) ?></span>
                                        <span><i class="bi bi-person me-1"></i><?= e($post['author_name'] ?? 'Admin') ?></span>
                                    </div>
                                    <p class="card-text text-muted small mb-0">
                                        <?= e(mb_strimwidth($post['summary'] ?? '', 0, 95, '...')) ?>
                                    </p>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

        <aside class="col-lg-3">
            <div class="sidebar-card mb-4">
                <h5 class="sidebar-title"><i class="bi bi-layers-fill text-primary me-2"></i>Danh mục</h5>
                <?php if (!empty($categories)): ?>
                    <?php foreach ($categories as $cat): ?>
<<<<<<< HEAD
                        <a href="/nhom3-lap-trinh-web/public/category?slug=<?= urlencode($cat['slug']) ?>" class="cat-item">
=======
                        <a href="<?= $baseUrl ?>/category?slug=<?= urlencode($cat['slug']) ?>" class="cat-item">
>>>>>>> 71d363ac2e8d1616d7b2e7824bd27445f2beeb2e
                            <span><i class="bi bi-bookmark-fill text-primary me-2"></i><?= e($cat['name']) ?></span>
                            <i class="bi bi-chevron-right text-muted small"></i>
                        </a>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p class="small text-muted mb-0">Chưa có danh mục nào.</p>
                <?php endif; ?>
            </div>

            <div class="sidebar-card">
                <h5 class="sidebar-title"><i class="bi bi-fire text-danger me-2"></i>Tin nổi bật</h5>
                <?php if (empty($featuredPosts)): ?>
                    <p class="small text-muted mb-0">Chưa có tin nổi bật.</p>
                <?php else: ?>
                    <?php foreach ($featuredPosts as $fp): ?>
<<<<<<< HEAD
                        <a href="/nhom3-lap-trinh-web/public/post?slug=<?= urlencode($fp['slug']) ?>" class="featured-item text-decoration-none d-block mb-3">
=======
                        <a href="<?= $baseUrl ?>/post?slug=<?= urlencode($fp['slug']) ?>" class="featured-item text-decoration-none d-block mb-3">
>>>>>>> 71d363ac2e8d1616d7b2e7824bd27445f2beeb2e
                            <div class="fw-semibold text-dark small mb-1"><?= e($fp['title']) ?></div>
                            <div class="text-muted" style="font-size: 0.78rem;">
                                <i class="bi bi-calendar3 me-1"></i><?= date('d/m/Y', strtotime($fp['created_at'])) ?>
                            </div>
                        </a>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </aside>
    </div>
</main>

<footer class="site-footer">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div class="d-flex align-items-center gap-2">
                <i class="bi bi-book-half fs-2 text-white"></i>
                <div>
                    <div class="fw-bold fs-5 text-white">Tin Tức Nhóm 3</div>
                    <div class="small text-white-50">Lan tỏa giá trị - Kết nối cộng đồng</div>
                </div>
            </div>
            <div class="small"><i class="bi bi-envelope me-1"></i> contact@hnmu.edu.vn</div>
            <div class="small"><i class="bi bi-geo-alt me-1"></i> Trường Đại học Thủ đô Hà Nội (HNMU)</div>
            <div class="small text-white-50">© 2026 Tin Tức Nhóm 3. All rights reserved.</div>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>