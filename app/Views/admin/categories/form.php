<?php
$isEdit = !empty($category['id']);
$pageTitle = $isEdit ? 'Chỉnh sửa danh mục' : 'Thêm danh mục mới';
$actionUrl = $isEdit
    ? '/nhom3-lap-trinh-web/public/admin/categories/update?id=' . $category['id']
    : '/nhom3-lap-trinh-web/public/admin/categories/store';
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pageTitle ?> - Tin Tá»©c NhÃ³m 3</title>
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
                    <i class="bi bi-house-door-fill me-1"></i> Trang chá»§
                </a>
                <a href="/nhom-3-lap-trinh-web/public/admin/categories" class="nav-link nav-pill-active">
                    <i class="bi bi-folder-fill me-1"></i> Danh má»¥c
                </a>
                <a href="/nhom-3-lap-trinh-web/public/admin/tags" class="nav-link nav-link-custom">
                <a href="/nhom3-lap-trinh-web/public/" class="nav-link nav-link-custom">
                    <i class="bi bi-house-door-fill me-1"></i> Trang chá»§
                </a>
                <a href="/nhom3-lap-trinh-web/public/admin/categories" class="nav-link nav-pill-active">
                    <i class="bi bi-folder-fill me-1"></i> Danh má»¥c
                </a>
                <a href="/nhom3-lap-trinh-web/public/admin/tags" class="nav-link nav-link-custom">
                    <i class="bi bi-tags-fill me-1"></i> Tháº» (Tags)
                </a>
            </nav>

            <div class="d-flex align-items-center gap-2">
                <a href="/nhom-3-lap-trinh-web/public/admin/categories" class="btn btn-outline-primary rounded-pill px-3 text-nowrap">
                <a href="/nhom3-lap-trinh-web/public/admin/categories" class="btn btn-outline-primary rounded-pill px-3 text-nowrap">
                    <i class="bi bi-arrow-left me-1"></i> Quay láº¡i danh sÃ¡ch
                </a>
            </div>
        </div>
    </div>
</header>

<!-- Ná»˜I DUNG CHÃNH -->
<main class="container my-4">
    <div class="row g-4">
        <!-- FORM (9 pháº§n) -->
        <div class="col-lg-9">
            <div class="bg-white p-4 p-md-5 rounded-4 shadow-sm">
                <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 pb-2 border-bottom">
                    <h4 class="section-title mb-0">
                        <i class="bi bi-folder-plus text-primary me-2"></i><?= $pageTitle ?>
                    </h4>
                    <span class="badge bg-primary-subtle text-primary rounded-pill px-3 py-2">
                        Quáº£n lÃ½ Danh má»¥c
                    </span>
                </div>

                <form method="POST" action="<?= $actionUrl ?>">
                    <div class="mb-3">
                        <label for="name" class="form-label fw-semibold text-dark">
                            TÃªn danh má»¥c <span class="text-danger">*</span>
                        </label>
                        <input type="text" id="name" name="name" class="form-control rounded-3 px-3 py-2"
                               value="<?= e($category['name'] ?? '') ?>"
                               placeholder="VÃ­ dá»¥: Há»c thuáº­t, Hoáº¡t Ä‘á»™ng CLB..." required>
                        <div class="form-text">ÄÆ°á»ng dáº«n (Slug) sáº½ Ä‘Æ°á»£c tá»± Ä‘á»™ng táº¡o tá»« tÃªn danh má»¥c.</div>
                    </div>

                    <div class="mb-4">
                        <label for="description" class="form-label fw-semibold text-dark">MÃ´ táº£</label>
                        <textarea id="description" name="description" class="form-control rounded-3 px-3 py-2" rows="4"
                                  placeholder="Nháº­p mÃ´ táº£ ngáº¯n gá»n cho danh má»¥c..."><?= e($category['description'] ?? '') ?></textarea>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-login-pill px-4">
                            <i class="bi bi-save me-1"></i> <?= $isEdit ? 'Cáº­p nháº­t danh má»¥c' : 'LÆ°u danh má»¥c' ?>
                        </button>
                        <a href="/nhom-3-lap-trinh-web/public/admin/categories" class="btn btn-secondary rounded-pill px-4">
                        <a href="/nhom3-lap-trinh-web/public/admin/categories" class="btn btn-secondary rounded-pill px-4">
                            Há»§y
                        </a>
                    </div>
                </form>
            </div>
        </div>

        <!-- SIDEBAR QUáº¢N TRá»Š (3 pháº§n) -->
        <aside class="col-lg-3">
            <div class="sidebar-card">
                <h5 class="sidebar-title"><i class="bi bi-grid-fill text-primary me-2"></i>Menu Quáº£n trá»‹</h5>
                <a href="/nhom-3-lap-trinh-web/public/admin/categories" class="cat-item">
                    <span><i class="bi bi-folder-fill text-primary me-2"></i>Quáº£n lÃ½ Danh má»¥c</span>
                    <i class="bi bi-chevron-right text-muted small"></i>
                </a>
                <a href="/nhom-3-lap-trinh-web/public/admin/tags" class="cat-item">
                    <span><i class="bi bi-tags-fill text-primary me-2"></i>Quáº£n lÃ½ Tháº»</span>
                    <i class="bi bi-chevron-right text-muted small"></i>
                </a>
                <a href="/nhom-3-lap-trinh-web/public/" class="cat-item">
                <a href="/nhom3-lap-trinh-web/public/admin/categories" class="cat-item">
                    <span><i class="bi bi-folder-fill text-primary me-2"></i>Quáº£n lÃ½ Danh má»¥c</span>
                    <i class="bi bi-chevron-right text-muted small"></i>
                </a>
                <a href="/nhom3-lap-trinh-web/public/admin/tags" class="cat-item">
                    <span><i class="bi bi-tags-fill text-primary me-2"></i>Quáº£n lÃ½ Tháº»</span>
                    <i class="bi bi-chevron-right text-muted small"></i>
                </a>
                <a href="/nhom3-lap-trinh-web/public/" class="cat-item">
                    <span><i class="bi bi-house-door-fill text-primary me-2"></i>Xem Trang chá»§</span>
                    <i class="bi bi-chevron-right text-muted small"></i>
                </a>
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
