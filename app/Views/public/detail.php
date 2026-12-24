<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($post['title']) ?> - Tin Tá»©c NhÃ³m 3</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="/nhom-3-lap-trinh-web/public/css/style.css" rel="stylesheet">
    <link href="/nhom3-lap-trinh-web/public/css/style.css" rel="stylesheet">
</head>
<body>

<!-- HEADER (Äá»“ng bá»™ Trang chá»§) -->
<header class="site-header sticky-top shadow-sm">
    <div class="container py-2">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
            <a href="/nhom-3-lap-trinh-web/public/" class="d-flex align-items-center gap-2 text-decoration-none">
            <a href="/nhom3-lap-trinh-web/public/" class="d-flex align-items-center gap-2 text-decoration-none">
                <span class="bg-primary text-white rounded-3 d-inline-flex align-items-center justify-content-center" style="width:42px;height:42px;">
                    <i class="bi bi-book-half fs-4"></i>
                </span>
                <div>
                    <div class="brand-title">Tin Tá»©c NhÃ³m 3</div>
                    <div class="brand-slogan">Káº¿t ná»‘i tri thá»©c - Lan tá»a thÃ´ng tin</div>
                </div>
            </a>

            <nav class="d-flex align-items-center gap-1 flex-wrap">
                <a href="/nhom-3-lap-trinh-web/public/" class="nav-link nav-link-custom">
                <a href="/nhom3-lap-trinh-web/public/" class="nav-link nav-link-custom">
                    <i class="bi bi-house-door-fill me-1"></i> Trang chá»§
                </a>
                <?php foreach ($categories as $cat): ?>
                    <?php $isActive = ($cat['id'] == ($post['category_id'] ?? 0)); ?>
                    <a href="/nhom-3-lap-trinh-web/public/category?slug=<?= urlencode($cat['slug']) ?>"
                    <a href="/nhom3-lap-trinh-web/public/category?slug=<?= urlencode($cat['slug']) ?>"
                       class="nav-link <?= $isActive ? 'nav-pill-active' : 'nav-link-custom' ?>">
                        <i class="bi bi-newspaper me-1"></i> <?= e($cat['name']) ?>
                    </a>
                <?php endforeach; ?>
            </nav>

            <div class="d-flex align-items-center gap-2">
                <form class="position-relative" method="GET" action="/nhom-3-lap-trinh-web/public/search">
                    <input class="form-control form-control-sm search-rounded" type="search" name="q" placeholder="TÃ¬m bÃ i viáº¿t...">
                    <button class="search-btn-icon" type="submit"><i class="bi bi-search"></i></button>
                </form>
                <a href="/nhom-3-lap-trinh-web/public/login" class="btn btn-login-pill text-nowrap">
                <form class="position-relative" method="GET" action="/nhom3-lap-trinh-web/public/search">
                    <input class="form-control form-control-sm search-rounded" type="search" name="q" placeholder="TÃ¬m bÃ i viáº¿t...">
                    <button class="search-btn-icon" type="submit"><i class="bi bi-search"></i></button>
                </form>
                <a href="/nhom3-lap-trinh-web/public/login" class="btn btn-login-pill text-nowrap">
                    <i class="bi bi-person me-1"></i> ÄÄƒng nháº­p
                </a>
            </div>
        </div>
    </div>
</header>

<!-- Ná»˜I DUNG CHÃNH -->
<main class="container my-4">
    <div class="row g-4">
        <!-- Cá»˜T TRÃI (9 pháº§n) -->
        <div class="col-lg-9">
            <article class="bg-white p-4 p-md-5 rounded-4 shadow-sm">
                <div class="mb-3 d-flex align-items-center justify-content-between flex-wrap gap-2">
                    <a href="/nhom-3-lap-trinh-web/public/category?slug=<?= urlencode($post['category_slug'] ?? '') ?>"
                       class="badge bg-primary text-decoration-none px-3 py-2 rounded-pill">
                        <?= e($post['category_name'] ?? 'Chung') ?>
                    </a>
                    <a href="/nhom-3-lap-trinh-web/public/" class="text-primary fw-semibold text-decoration-none small">
                    <a href="/nhom3-lap-trinh-web/public/category?slug=<?= urlencode($post['category_slug'] ?? '') ?>"
                       class="badge bg-primary text-decoration-none px-3 py-2 rounded-pill">
                        <?= e($post['category_name'] ?? 'Chung') ?>
                    </a>
                    <a href="/nhom3-lap-trinh-web/public/" class="text-primary fw-semibold text-decoration-none small">
                        <i class="bi bi-arrow-left"></i> Vá» trang chá»§
                    </a>
                </div>

                <h1 class="fw-bold mb-3" style="color: #0b2c6d;"><?= e($post['title']) ?></h1>

                <div class="news-meta mb-4 pb-3 border-bottom d-flex flex-wrap gap-3">
                    <span><i class="bi bi-person-circle me-1 text-primary"></i> TÃ¡c giáº£: <strong><?= e($post['author_name'] ?? 'Admin') ?></strong></span>
                    <span><i class="bi bi-calendar3 me-1 text-primary"></i> ÄÄƒng ngÃ y: <?= date('d/m/Y H:i', strtotime($post['created_at'])) ?></span>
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
                        <strong class="text-dark"><i class="bi bi-tags-fill text-primary me-1"></i> Tháº»:</strong>
                        <?php foreach ($tags as $tag): ?>
                            <span class="badge bg-light text-primary border px-3 py-2 rounded-pill">#<?= e($tag['name']) ?></span>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </article>
        </div>

        <!-- Cá»˜T PHáº¢I (Sidebar - 3 pháº§n) -->
        <aside class="col-lg-3">
            <div class="sidebar-card">
                <h5 class="sidebar-title"><i class="bi bi-layers-fill text-primary me-2"></i>Danh má»¥c</h5>
                <?php foreach ($categories as $cat): ?>
                    <a href="/nhom-3-lap-trinh-web/public/category?slug=<?= urlencode($cat['slug']) ?>" class="cat-item">
                    <a href="/nhom3-lap-trinh-web/public/category?slug=<?= urlencode($cat['slug']) ?>" class="cat-item">
                        <span><i class="bi bi-bookmark-fill text-primary me-2"></i><?= e($cat['name']) ?></span>
                        <i class="bi bi-chevron-right text-muted small"></i>
                    </a>
                <?php endforeach; ?>
            </div>
        </aside>
    </div>
</main>

<!-- FOOTER (Äá»“ng bá»™ Trang chá»§) -->
<footer class="site-footer">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div class="d-flex align-items-center gap-2">
                <i class="bi bi-book-half fs-2 text-white"></i>
                <div>
                    <div class="fw-bold fs-5 text-white">Tin Tá»©c NhÃ³m 3</div>
                    <div class="small text-white-50">Lan tá»a giÃ¡ trá»‹ - Káº¿t ná»‘i cá»™ng Ä‘á»“ng</div>
                </div>
            </div>
            <div class="small"><i class="bi bi-envelope me-1"></i> contact@hnmu.edu.vn</div>
            <div class="small"><i class="bi bi-geo-alt me-1"></i> TrÆ°á»ng Äáº¡i há»c Thá»§ Ä‘Ã´ HÃ  Ná»™i (HNMU)</div>
            <div class="small text-white-50">Â© 2026 Tin Tá»©c NhÃ³m 3. All rights reserved.</div>
        </div>
    </div>
</footer>

</body>
</html>
