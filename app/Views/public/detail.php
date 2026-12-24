<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($post['title']) ?> - Tin Tức Nhóm 3</title>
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
=======
<<<<<<< HEAD
                <a href="//nhom3-lap-trinh-web/public//public/" class="nav-link nav-link-custom">
=======
                <a href="///nhom3-lap-trinh-web/public//public//public/" class="nav-link nav-link-custom">
>>>>>>> c43f56111f4c484b73ce378b24bcf94a7747332f
>>>>>>> 71d363ac2e8d1616d7b2e7824bd27445f2beeb2e
                    <i class="bi bi-house-door-fill me-1"></i> Trang chủ
                </a>
                <?php foreach ($categories as $cat): ?>
                    <?php $isActive = ($cat['id'] == ($post['category_id'] ?? 0)); ?>
<<<<<<< HEAD
                    <a href="/nhom3-lap-trinh-web/public/category?slug=<?= urlencode($cat['slug']) ?>"
=======
<<<<<<< HEAD
                    <a href="//nhom3-lap-trinh-web/public//public/category?slug=<?= urlencode($cat['slug']) ?>"
=======
                    <a href="///nhom3-lap-trinh-web/public//public//public/category?slug=<?= urlencode($cat['slug']) ?>"
>>>>>>> c43f56111f4c484b73ce378b24bcf94a7747332f
>>>>>>> 71d363ac2e8d1616d7b2e7824bd27445f2beeb2e
                       class="nav-link <?= $isActive ? 'nav-pill-active' : 'nav-link-custom' ?>">
                        <i class="bi bi-newspaper me-1"></i> <?= e($cat['name']) ?>
                    </a>
                <?php endforeach; ?>
            </nav>

            <div class="d-flex align-items-center gap-2">
<<<<<<< HEAD
                <form class="position-relative" method="GET" action="/nhom3-lap-trinh-web/public/search">
                    <input class="form-control form-control-sm search-rounded" type="search" name="q" placeholder="Tìm bài viết...">
                    <button class="search-btn-icon" type="submit"><i class="bi bi-search"></i></button>
                </form>
                <a href="/nhom3-lap-trinh-web/public/login" class="btn btn-login-pill text-nowrap">
=======
<<<<<<< HEAD
                <form class="position-relative" method="GET" action="//nhom3-lap-trinh-web/public//public/search">
                    <input class="form-control form-control-sm search-rounded" type="search" name="q" placeholder="Tìm bài viết...">
                    <button class="search-btn-icon" type="submit"><i class="bi bi-search"></i></button>
                </form>
                <a href="//nhom3-lap-trinh-web/public//public/login" class="btn btn-login-pill text-nowrap">
=======
                <form class="position-relative" method="GET" action="///nhom3-lap-trinh-web/public//public//public/search">
                    <input class="form-control form-control-sm search-rounded" type="search" name="q" placeholder="Tìm bài viết...">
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
            <article class="bg-white p-4 p-md-5 rounded-4 shadow-sm">
                <div class="mb-3 d-flex align-items-center justify-content-between flex-wrap gap-2">
<<<<<<< HEAD
                    <a href="/nhom3-lap-trinh-web/public/category?slug=<?= urlencode($post['category_slug'] ?? '') ?>"
                       class="badge bg-primary text-decoration-none px-3 py-2 rounded-pill">
                        <?= e($post['category_name'] ?? 'Chung') ?>
                    </a>
                    <a href="/nhom3-lap-trinh-web/public/" class="text-primary fw-semibold text-decoration-none small">
=======
<<<<<<< HEAD
                    <a href="//nhom3-lap-trinh-web/public//public/category?slug=<?= urlencode($post['category_slug'] ?? '') ?>"
                       class="badge bg-primary text-decoration-none px-3 py-2 rounded-pill">
                        <?= e($post['category_name'] ?? 'Chung') ?>
                    </a>
                    <a href="//nhom3-lap-trinh-web/public//public/" class="text-primary fw-semibold text-decoration-none small">
=======
                    <a href="///nhom3-lap-trinh-web/public//public//public/category?slug=<?= urlencode($post['category_slug'] ?? '') ?>"
                       class="badge bg-primary text-decoration-none px-3 py-2 rounded-pill">
                        <?= e($post['category_name'] ?? 'Chung') ?>
                    </a>
                    <a href="///nhom3-lap-trinh-web/public//public//public/" class="text-primary fw-semibold text-decoration-none small">
>>>>>>> c43f56111f4c484b73ce378b24bcf94a7747332f
>>>>>>> 71d363ac2e8d1616d7b2e7824bd27445f2beeb2e
                        <i class="bi bi-arrow-left"></i> Về trang chủ
                    </a>
                </div>

                <h1 class="fw-bold mb-3" style="color: #0b2c6d;"><?= e($post['title']) ?></h1>

                <div class="news-meta mb-4 pb-3 border-bottom d-flex flex-wrap gap-3">
                    <span><i class="bi bi-person-circle me-1 text-primary"></i> Tác giả: <strong><?= e($post['author_name'] ?? 'Admin') ?></strong></span>
                    <span><i class="bi bi-calendar3 me-1 text-primary"></i> Đăng ngày: <?= date('d/m/Y H:i', strtotime($post['created_at'])) ?></span>
                </div>

                <?php if (!empty($post['thumbnail'])): ?>
                    <img src="<?= e($post['thumbnail']) ?>" alt="<?= e($post['title']) ?>"
                         class="img-fluid rounded-4 mb-4 w-100" style="max-height: 420px; object-fit: cover;">
                <?php endif; ?>

                <?php if (!empty($post['summary'])): ?>
                    <p class="lead fw-semibold text-secondary mb-4" style="font-size: 1.08rem;">
                        <?= e($post['summary']) ?>
                    </p>
                <?php endif; ?>

                <div class="mb-4" style="line-height: 1.85; font-size: 1.02rem; color: #334155;">
                    <?= nl2br(e($post['content'])) ?>
                </div>

                <?php if (!empty($tags)): ?>
                    <div class="border-top pt-3 d-flex align-items-center flex-wrap gap-2">
                        <strong class="text-dark"><i class="bi bi-tags-fill text-primary me-1"></i> Thẻ:</strong>
                        <?php foreach ($tags as $tag): ?>
                            <span class="badge bg-light text-primary border px-3 py-2 rounded-pill">#<?= e($tag['name']) ?></span>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </article>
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