<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tìm kiếm: <?= e($keyword) ?> - Tin Tức Nhóm 3</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<<<<<<< HEAD
    <link href="/nhom3-lap-trinh-web/public/css/style.css" rel="stylesheet">
=======
<<<<<<< HEAD
    <link href="//nhom3-lap-trinh-web/public//public/css/style.css" rel="stylesheet">
=======
    <link href="///nhom3-lap-trinh-web/public//public//public/css/style.css" rel="stylesheet">
>>>>>>> c43f56111f4c484b73ce378b24bcf94a7747332f
>>>>>>> 71d363ac2e8d1616d7b2e7824bd27445f2beeb2e
</head>
<body>

<!-- HEADER (Đồng bộ Trang chủ) -->
<header class="site-header sticky-top shadow-sm">
    <div class="container py-2">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
<<<<<<< HEAD
            <a href="/nhom3-lap-trinh-web/public/" class="d-flex align-items-center gap-2 text-decoration-none">
=======
<<<<<<< HEAD
            <a href="//nhom3-lap-trinh-web/public//public/" class="d-flex align-items-center gap-2 text-decoration-none">
=======
            <a href="///nhom3-lap-trinh-web/public//public//public/" class="d-flex align-items-center gap-2 text-decoration-none">
>>>>>>> c43f56111f4c484b73ce378b24bcf94a7747332f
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
                <a href="/nhom3-lap-trinh-web/public/" class="nav-link nav-link-custom">
                    <i class="bi bi-house-door-fill me-1"></i> Trang chủ
                </a>
                <?php foreach ($categories as $cat): ?>
                    <a href="/nhom3-lap-trinh-web/public/category?slug=<?= urlencode($cat['slug']) ?>" class="nav-link nav-link-custom">
=======
<<<<<<< HEAD
                <a href="//nhom3-lap-trinh-web/public//public/" class="nav-link nav-link-custom">
                    <i class="bi bi-house-door-fill me-1"></i> Trang chủ
                </a>
                <?php foreach ($categories as $cat): ?>
                    <a href="//nhom3-lap-trinh-web/public//public/category?slug=<?= urlencode($cat['slug']) ?>" class="nav-link nav-link-custom">
=======
                <a href="///nhom3-lap-trinh-web/public//public//public/" class="nav-link nav-link-custom">
                    <i class="bi bi-house-door-fill me-1"></i> Trang chủ
                </a>
                <?php foreach ($categories as $cat): ?>
                    <a href="///nhom3-lap-trinh-web/public//public//public/category?slug=<?= urlencode($cat['slug']) ?>" class="nav-link nav-link-custom">
>>>>>>> c43f56111f4c484b73ce378b24bcf94a7747332f
>>>>>>> 71d363ac2e8d1616d7b2e7824bd27445f2beeb2e
                        <i class="bi bi-newspaper me-1"></i> <?= e($cat['name']) ?>
                    </a>
                <?php endforeach; ?>
            </nav>

            <div class="d-flex align-items-center gap-2">
<<<<<<< HEAD
                <form class="position-relative" method="GET" action="/nhom3-lap-trinh-web/public/search">
                    <input class="form-control form-control-sm search-rounded" type="search" name="q" value="<?= e($keyword) ?>" placeholder="Tìm bài viết...">
                    <button class="search-btn-icon" type="submit"><i class="bi bi-search"></i></button>
                </form>
                <a href="/nhom3-lap-trinh-web/public/login" class="btn btn-login-pill text-nowrap">
=======
<<<<<<< HEAD
                <form class="position-relative" method="GET" action="//nhom3-lap-trinh-web/public//public/search">
                    <input class="form-control form-control-sm search-rounded" type="search" name="q" value="<?= e($keyword) ?>" placeholder="Tìm bài viết...">
                    <button class="search-btn-icon" type="submit"><i class="bi bi-search"></i></button>
                </form>
                <a href="//nhom3-lap-trinh-web/public//public/login" class="btn btn-login-pill text-nowrap">
=======
                <form class="position-relative" method="GET" action="///nhom3-lap-trinh-web/public//public//public/search">
                    <input class="form-control form-control-sm search-rounded" type="search" name="q" value="<?= e($keyword) ?>" placeholder="Tìm bài viết...">
                    <button class="search-btn-icon" type="submit"><i class="bi bi-search"></i></button>
                </form>
                <a href="///nhom3-lap-trinh-web/public//public//public/login" class="btn btn-login-pill text-nowrap">
>>>>>>> c43f56111f4c484b73ce378b24bcf94a7747332f
>>>>>>> 71d363ac2e8d1616d7b2e7824bd27445f2beeb2e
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
<<<<<<< HEAD
                <form class="d-flex gap-2" method="GET" action="/nhom3-lap-trinh-web/public/search">
=======
<<<<<<< HEAD
                <form class="d-flex gap-2" method="GET" action="//nhom3-lap-trinh-web/public//public/search">
=======
                <form class="d-flex gap-2" method="GET" action="///nhom3-lap-trinh-web/public//public//public/search">
>>>>>>> c43f56111f4c484b73ce378b24bcf94a7747332f
>>>>>>> 71d363ac2e8d1616d7b2e7824bd27445f2beeb2e
                    <input class="form-control rounded-pill px-3" type="search" name="q" value="<?= e($keyword) ?>" placeholder="Nhập từ khóa cần tìm...">
                    <button class="btn btn-login-pill text-nowrap px-4" type="submit">
                        <i class="bi bi-search me-1"></i> Tìm kiếm
                    </button>
                </form>
                <?php if ($keyword !== ''): ?>
                    <div class="small text-muted mt-2">
                        Kết quả tìm kiếm cho từ khóa: <strong class="text-primary">"<?= e($keyword) ?>"</strong> (<?= count($posts) ?> bài viết)
                    </div>
                <?php endif; ?>
            </div>

            <?php if (empty($posts)): ?>
                <div class="alert alert-info rounded-4 shadow-sm border-0 p-4 text-center bg-white">
                    <i class="bi bi-search fs-1 text-primary d-block mb-2"></i>
                    <div class="fw-semibold text-dark mb-1">Không tìm thấy bài viết nào phù hợp.</div>
                    <div class="small text-muted">Bạn hãy thử lại với từ khóa khác nhé.</div>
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
                        $thumb = !empty($post['thumbnail']) ? $post['thumbnail'] : $defaultImgs[$idx % count($defaultImgs)];
                    ?>
                        <div class="col-md-4">
                            <div class="card news-card">
                                <div class="news-card-img-wrap">
                                    <img src="<?= e($thumb) ?>" alt="<?= e($post['title']) ?>">
                                    <span class="news-card-badge"><?= e($post['category_name'] ?? 'Chung') ?></span>
                                </div>
                                <div class="card-body d-flex flex-column">
<<<<<<< HEAD
                                    <a href="/nhom3-lap-trinh-web/public/post?slug=<?= urlencode($post['slug']) ?>" class="news-card-title mb-2">
=======
<<<<<<< HEAD
                                    <a href="//nhom3-lap-trinh-web/public//public/post?slug=<?= urlencode($post['slug']) ?>" class="news-card-title mb-2">
=======
                                    <a href="///nhom3-lap-trinh-web/public//public//public/post?slug=<?= urlencode($post['slug']) ?>" class="news-card-title mb-2">
>>>>>>> c43f56111f4c484b73ce378b24bcf94a7747332f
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

        <!-- CỘT PHẢI (Sidebar - 3 phần) -->
        <aside class="col-lg-3">
            <div class="sidebar-card">
                <h5 class="sidebar-title"><i class="bi bi-layers-fill text-primary me-2"></i>Danh mục</h5>
                <?php foreach ($categories as $cat): ?>
<<<<<<< HEAD
                    <a href="/nhom3-lap-trinh-web/public/category?slug=<?= urlencode($cat['slug']) ?>" class="cat-item">
=======
<<<<<<< HEAD
                    <a href="//nhom3-lap-trinh-web/public//public/category?slug=<?= urlencode($cat['slug']) ?>" class="cat-item">
=======
                    <a href="///nhom3-lap-trinh-web/public//public//public/category?slug=<?= urlencode($cat['slug']) ?>" class="cat-item">
>>>>>>> c43f56111f4c484b73ce378b24bcf94a7747332f
>>>>>>> 71d363ac2e8d1616d7b2e7824bd27445f2beeb2e
                        <span><i class="bi bi-bookmark-fill text-primary me-2"></i><?= e($cat['name']) ?></span>
                        <i class="bi bi-chevron-right text-muted small"></i>
                    </a>
                <?php endforeach; ?>
            </div>
        </aside>
    </div>
</main>

<!-- FOOTER (Đồng bộ Trang chủ) -->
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

</body>
</html>