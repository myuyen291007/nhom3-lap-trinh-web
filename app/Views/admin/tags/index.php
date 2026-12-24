<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quáº£n lÃ½ Tháº» (Tags) - Tin Tá»©c NhÃ³m 3</title>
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
                <a href="/nhom-3-lap-trinh-web/public/admin/categories" class="nav-link nav-link-custom">
                    <i class="bi bi-folder-fill me-1"></i> Danh má»¥c
                </a>
                <a href="/nhom-3-lap-trinh-web/public/admin/tags" class="nav-link nav-pill-active">
                <a href="/nhom3-lap-trinh-web/public/" class="nav-link nav-link-custom">
                    <i class="bi bi-house-door-fill me-1"></i> Trang chá»§
                </a>
                <a href="/nhom3-lap-trinh-web/public/admin/categories" class="nav-link nav-link-custom">
                    <i class="bi bi-folder-fill me-1"></i> Danh má»¥c
                </a>
                <a href="/nhom3-lap-trinh-web/public/admin/tags" class="nav-link nav-pill-active">
                    <i class="bi bi-tags-fill me-1"></i> Tháº» (Tags)
                </a>
            </nav>

            <div class="d-flex align-items-center gap-2">
                <a href="/nhom-3-lap-trinh-web/public/admin/tags/create" class="btn btn-login-pill text-nowrap">
                <a href="/nhom3-lap-trinh-web/public/admin/tags/create" class="btn btn-login-pill text-nowrap">
                    <i class="bi bi-plus-lg me-1"></i> ThÃªm tháº» má»›i
                </a>
            </div>
        </div>
    </div>
</header>

<!-- Ná»˜I DUNG CHÃNH -->
<main class="container my-4">
    <div class="row g-4">
        <!-- Báº¢NG QUáº¢N LÃ (9 pháº§n) -->
        <div class="col-lg-9">
            <div class="bg-white p-4 rounded-4 shadow-sm">
                <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
                    <h4 class="section-title mb-0">
                        Quáº£n lÃ½ Tháº» (Tags)
                    </h4>
                    <span class="badge bg-primary-subtle text-primary rounded-pill px-3 py-2">
                        Tá»•ng: <?= count($tags) ?> tháº»
                    </span>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="rounded-start-3" style="width: 60px;">ID</th>
                                <th>TÃªn tháº»</th>
                                <th>Slug</th>
                                <th class="text-end rounded-end-3" style="width: 150px;">HÃ nh Ä‘á»™ng</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($tags)): ?>
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-4">
                                        ChÆ°a cÃ³ tháº» nÃ o. HÃ£y báº¥m <strong>+ ThÃªm tháº» má»›i</strong> Ä‘á»ƒ táº¡o má»›i.
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($tags as $tag): ?>
                                    <tr>
                                        <td class="fw-semibold text-secondary"><?= $tag['id'] ?></td>
                                        <td class="fw-bold text-dark">#<?= e($tag['name']) ?></td>
                                        <td>
                                            <span class="badge bg-light text-primary border rounded-pill px-2 py-1">
                                                <?= e($tag['slug']) ?>
                                            </span>
                                        </td>
                                        <td class="text-end text-nowrap">
                                            <a href="/nhom-3-lap-trinh-web/public/admin/tags/edit?id=<?= $tag['id'] ?>"
                                               class="btn btn-sm btn-warning rounded-pill px-3 me-1">
                                                <i class="bi bi-pencil-square me-1"></i>Sá»­a
                                            </a>
                                            <a href="/nhom-3-lap-trinh-web/public/admin/tags/delete?id=<?= $tag['id'] ?>"
                                            <a href="/nhom3-lap-trinh-web/public/admin/tags/edit?id=<?= $tag['id'] ?>"
                                               class="btn btn-sm btn-warning rounded-pill px-3 me-1">
                                                <i class="bi bi-pencil-square me-1"></i>Sá»­a
                                            </a>
                                            <a href="/nhom3-lap-trinh-web/public/admin/tags/delete?id=<?= $tag['id'] ?>"
                                               onclick="return confirm('Báº¡n cÃ³ cháº¯c muá»‘n xÃ³a tháº» nÃ y?')"
                                               class="btn btn-sm btn-danger rounded-pill px-3">
                                                <i class="bi bi-trash me-1"></i>XÃ³a
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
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
