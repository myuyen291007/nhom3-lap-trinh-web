<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý Danh mục - Tin Tức Nhóm 3</title>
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
                    <i class="bi bi-house-door-fill me-1"></i> Trang chủ
                </a>
                <a href="//nhom3-lap-trinh-web/public//public/admin/categories" class="nav-link nav-pill-active">
                    <i class="bi bi-folder-fill me-1"></i> Danh mục
                </a>
                <a href="//nhom3-lap-trinh-web/public//public/admin/tags" class="nav-link nav-link-custom">
=======
                <a href="///nhom3-lap-trinh-web/public//public//public/" class="nav-link nav-link-custom">
>>>>>>> 71d363ac2e8d1616d7b2e7824bd27445f2beeb2e
                    <i class="bi bi-house-door-fill me-1"></i> Trang chủ
                </a>
                <a href="///nhom3-lap-trinh-web/public//public//public/admin/categories" class="nav-link nav-pill-active">
                    <i class="bi bi-folder-fill me-1"></i> Danh mục
                </a>
<<<<<<< HEAD
                <a href="/nhom3-lap-trinh-web/public/admin/tags" class="nav-link nav-link-custom">
=======
                <a href="///nhom3-lap-trinh-web/public//public//public/admin/tags" class="nav-link nav-link-custom">
>>>>>>> c43f56111f4c484b73ce378b24bcf94a7747332f
>>>>>>> 71d363ac2e8d1616d7b2e7824bd27445f2beeb2e
                    <i class="bi bi-tags-fill me-1"></i> Thẻ (Tags)
                </a>
            </nav>

            <div class="d-flex align-items-center gap-2">
<<<<<<< HEAD
                <a href="/nhom3-lap-trinh-web/public/admin/categories/create" class="btn btn-login-pill text-nowrap">
=======
<<<<<<< HEAD
                <a href="//nhom3-lap-trinh-web/public//public/admin/categories/create" class="btn btn-login-pill text-nowrap">
=======
                <a href="///nhom3-lap-trinh-web/public//public//public/admin/categories/create" class="btn btn-login-pill text-nowrap">
>>>>>>> c43f56111f4c484b73ce378b24bcf94a7747332f
>>>>>>> 71d363ac2e8d1616d7b2e7824bd27445f2beeb2e
                    <i class="bi bi-plus-lg me-1"></i> Thêm danh mục
                </a>
            </div>
        </div>
    </div>
</header>

<!-- NỘI DUNG CHÍNH -->
<main class="container my-4">
    <div class="row g-4">
        <!-- BẢNG QUẢN LÝ (9 phần) -->
        <div class="col-lg-9">
            <div class="bg-white p-4 rounded-4 shadow-sm">
                <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
                    <h4 class="section-title mb-0">
                        Quản lý Danh mục
                    </h4>
                    <span class="badge bg-primary-subtle text-primary rounded-pill px-3 py-2">
                        Tổng: <?= count($categories) ?> danh mục
                    </span>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="rounded-start-3" style="width: 60px;">ID</th>
                                <th>Tên danh mục</th>
                                <th>Slug</th>
                                <th>Mô tả</th>
                                <th class="text-end rounded-end-3" style="width: 150px;">Hành động</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($categories)): ?>
                                <tr>
                                    <td colspan="5" class="text-center text-muted py-4">
                                        Chưa có danh mục nào. Hãy bấm <strong>+ Thêm danh mục</strong> để tạo mới.
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($categories as $cat): ?>
                                    <tr>
                                        <td class="fw-semibold text-secondary"><?= $cat['id'] ?></td>
                                        <td class="fw-bold text-dark"><?= e($cat['name']) ?></td>
                                        <td>
                                            <span class="badge bg-light text-primary border rounded-pill px-2 py-1">
                                                <?= e($cat['slug']) ?>
                                            </span>
                                        </td>
                                        <td class="text-muted small"><?= e($cat['description'] ?? '') ?></td>
                                        <td class="text-end text-nowrap">
<<<<<<< HEAD
                                            <a href="/nhom3-lap-trinh-web/public/admin/categories/edit?id=<?= $cat['id'] ?>"
                                               class="btn btn-sm btn-warning rounded-pill px-3 me-1">
                                                <i class="bi bi-pencil-square me-1"></i>Sửa
                                            </a>
                                            <a href="/nhom3-lap-trinh-web/public/admin/categories/delete?id=<?= $cat['id'] ?>"
=======
<<<<<<< HEAD
                                            <a href="//nhom3-lap-trinh-web/public//public/admin/categories/edit?id=<?= $cat['id'] ?>"
                                               class="btn btn-sm btn-warning rounded-pill px-3 me-1">
                                                <i class="bi bi-pencil-square me-1"></i>Sửa
                                            </a>
                                            <a href="//nhom3-lap-trinh-web/public//public/admin/categories/delete?id=<?= $cat['id'] ?>"
=======
                                            <a href="///nhom3-lap-trinh-web/public//public//public/admin/categories/edit?id=<?= $cat['id'] ?>"
                                               class="btn btn-sm btn-warning rounded-pill px-3 me-1">
                                                <i class="bi bi-pencil-square me-1"></i>Sửa
                                            </a>
                                            <a href="///nhom3-lap-trinh-web/public//public//public/admin/categories/delete?id=<?= $cat['id'] ?>"
>>>>>>> c43f56111f4c484b73ce378b24bcf94a7747332f
>>>>>>> 71d363ac2e8d1616d7b2e7824bd27445f2beeb2e
                                               onclick="return confirm('Bạn có chắc muốn xóa danh mục này?')"
                                               class="btn btn-sm btn-danger rounded-pill px-3">
                                                <i class="bi bi-trash me-1"></i>Xóa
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

        <!-- SIDEBAR QUẢN TRỊ (3 phần) -->
        <aside class="col-lg-3">
            <div class="sidebar-card">
                <h5 class="sidebar-title"><i class="bi bi-grid-fill text-primary me-2"></i>Menu Quản trị</h5>
<<<<<<< HEAD
                <a href="/nhom3-lap-trinh-web/public/admin/categories" class="cat-item">
=======
<<<<<<< HEAD
                <a href="//nhom3-lap-trinh-web/public//public/admin/categories" class="cat-item">
                    <span><i class="bi bi-folder-fill text-primary me-2"></i>Quản lý Danh mục</span>
                    <i class="bi bi-chevron-right text-muted small"></i>
                </a>
                <a href="//nhom3-lap-trinh-web/public//public/admin/tags" class="cat-item">
                    <span><i class="bi bi-tags-fill text-primary me-2"></i>Quản lý Thẻ</span>
                    <i class="bi bi-chevron-right text-muted small"></i>
                </a>
                <a href="//nhom3-lap-trinh-web/public//public/" class="cat-item">
=======
                <a href="///nhom3-lap-trinh-web/public//public//public/admin/categories" class="cat-item">
>>>>>>> 71d363ac2e8d1616d7b2e7824bd27445f2beeb2e
                    <span><i class="bi bi-folder-fill text-primary me-2"></i>Quản lý Danh mục</span>
                    <i class="bi bi-chevron-right text-muted small"></i>
                </a>
                <a href="///nhom3-lap-trinh-web/public//public//public/admin/tags" class="cat-item">
                    <span><i class="bi bi-tags-fill text-primary me-2"></i>Quản lý Thẻ</span>
                    <i class="bi bi-chevron-right text-muted small"></i>
                </a>
<<<<<<< HEAD
                <a href="/nhom3-lap-trinh-web/public/" class="cat-item">
=======
                <a href="///nhom3-lap-trinh-web/public//public//public/" class="cat-item">
>>>>>>> c43f56111f4c484b73ce378b24bcf94a7747332f
>>>>>>> 71d363ac2e8d1616d7b2e7824bd27445f2beeb2e
                    <span><i class="bi bi-house-door-fill text-primary me-2"></i>Xem Trang chủ</span>
                    <i class="bi bi-chevron-right text-muted small"></i>
                </a>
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