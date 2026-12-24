<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($currentCategory['name']) ?> - Tin Tá»©c NhÃ³m 3</title>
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
            <!-- Logo -->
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

            <!-- Menu giá»¯a (Tá»± Ä‘á»™ng tÃ´ xanh Ä‘áº­m danh má»¥c Ä‘ang xem) -->
            <nav class="d-flex align-items-center gap-1 flex-wrap">
                <a href="/nhom-3-lap-trinh-web/public/" class="nav-link nav-link-custom">
                <a href="/nhom3-lap-trinh-web/public/" class="nav-link nav-link-custom">
                    <i class="bi bi-house-door-fill me-1"></i> Trang chá»§
                </a>
                <?php foreach ($categories as $cat): ?>
                    <?php $isActive = ($cat['id'] == $currentCategory['id']); ?>
                    <a href="/nhom-3-lap-trinh-web/public/category?slug=<?= urlencode($cat['slug']) ?>"
                    <a href="/nhom3-lap-trinh-web/public/category?slug=<?= urlencode($cat['slug']) ?>"
                       class="nav-link <?= $isActive ? 'nav-pill-active' : 'nav-link-custom' ?>">
                        <i class="bi bi-newspaper me-1"></i> <?= e($cat['name']) ?>
                    </a>
                <?php endforeach; ?>
            </nav>

            <!-- TÃ¬m kiáº¿m & ÄÄƒng nháº­p -->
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
            <!-- Banner nhá» cho Danh má»¥c -->
            <div class="hero-banner mb-4" style="min-height: 160px; padding: 28px 32px;">
                <span class="badge-hot mb-2">
                    <i class="bi bi-layers-fill"></i> Danh má»¥c
                </span>
                <h2 class="fw-bold mb-1"><?= e($currentCategory['name']) ?></h2>
                <p class="mb-0" style="color: #e2e8f0;">
                    <?= e($currentCategory['description'] ?? 'Tá»•ng há»£p cÃ¡c bÃ i viáº¿t má»›i nháº¥t thuá»™c chuyÃªn má»¥c nÃ y.') ?>
                </p>
            </div>

            <!-- TiÃªu Ä‘á» khu vá»±c -->
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h4 class="section-title">BÃ i viáº¿t trong chuyÃªn má»¥c</h4>
                <a href="/nhom-3-lap-trinh-web/public/" class="text-primary fw-semibold text-decoration-none">
                <a href="/nhom3-lap-trinh-web/public/" class="text-primary fw-semibold text-decoration-none">
                    <i class="bi bi-arrow-left"></i> Vá» trang chá»§
                </a>
            </div>

            <!-- Danh sÃ¡ch bÃ i viáº¿t -->
            <?php if (empty($posts)): ?>
                <div class="alert alert-info rounded-4 shadow-sm border-0 p-4 text-center bg-white">
                    <i class="bi bi-inbox fs-1 text-primary d-block mb-2"></i>
                    <div class="fw-semibold text-dark mb-1">ChÆ°a cÃ³ bÃ i viáº¿t nÃ o trong danh má»¥c nÃ y.</div>
                    <div class="small text-muted">CÃ¡c bÃ i viáº¿t má»›i sáº½ tá»± Ä‘á»™ng hiá»ƒn thá»‹ táº¡i Ä‘Ã¢y khi Ä‘Æ°á»£c xuáº¥t báº£n.</div>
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
                                    <span class="news-card-badge"><?= e($currentCategory['name']) ?></span>
                                </div>
                                <div class="card-body d-flex flex-column">
                                    <a href="/nhom-3-lap-trinh-web/public/post?slug=<?= urlencode($post['slug']) ?>" class="news-card-title mb-2">
                                    <a href="/nhom3-lap-trinh-web/public/post?slug=<?= urlencode($post['slug']) ?>" class="news-card-title mb-2">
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

        <!-- Cá»˜T PHáº¢I (Sidebar - 3 pháº§n) -->
        <aside class="col-lg-3">
            <div class="sidebar-card">
                <h5 class="sidebar-title"><i class="bi bi-layers-fill text-primary me-2"></i>Danh má»¥c</h5>
                <?php foreach ($categories as $cat): ?>
                    <?php $isActive = ($cat['id'] == $currentCategory['id']); ?>
                    <a href="/nhom-3-lap-trinh-web/public/category?slug=<?= urlencode($cat['slug']) ?>"
                    <a href="/nhom3-lap-trinh-web/public/category?slug=<?= urlencode($cat['slug']) ?>"
                       class="cat-item <?= $isActive ? 'bg-light text-primary' : '' ?>">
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
