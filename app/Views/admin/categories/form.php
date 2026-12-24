<?php
$isEdit = !empty($category['id']);
$pageTitle =$isEdit ? 'Chỉnh sửa danh mục' : 'Thêm danh mục mới';
$actionUrl =$isEdit
<<<<<<< HEAD
<<<<<<< HEAD
    ? '/nhom3-lap-trinh-web/public/admin/categories/update?id=' . $category['id']
    : '/nhom3-lap-trinh-web/public/admin/categories/store';
=======
    ? '//nhom3-lap-trinh-web/public//public/admin/categories/update?id=' . $category['id']
    : '//nhom3-lap-trinh-web/public//public/admin/categories/store';
>>>>>>> 71d363ac2e8d1616d7b2e7824bd27445f2beeb2e
=======
    ? '///nhom3-lap-trinh-web/public//public//public/admin/categories/update?id=' . $category['id']
    : '///nhom3-lap-trinh-web/public//public//public/admin/categories/store';
>>>>>>> c43f56111f4c484b73ce378b24bcf94a7747332f
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pageTitle ?> - Tin Tức Nhóm 3</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<<<<<<< HEAD
<<<<<<< HEAD
    <link href="/nhom3-lap-trinh-web/public/css/style.css" rel="stylesheet">
=======
    <link href="//nhom3-lap-trinh-web/public//public/css/style.css" rel="stylesheet">
>>>>>>> 71d363ac2e8d1616d7b2e7824bd27445f2beeb2e
=======
    <link href="///nhom3-lap-trinh-web/public//public//public/css/style.css" rel="stylesheet">
>>>>>>> c43f56111f4c484b73ce378b24bcf94a7747332f
</head>
<body>

<!-- HEADER (Đồng bộ Trang chủ) -->
<header class="site-header sticky-top shadow-sm">
    <div class="container py-2">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
<<<<<<< HEAD
<<<<<<< HEAD
            <a href="/nhom3-lap-trinh-web/public/" class="d-flex align-items-center gap-2 text-decoration-none">
=======
            <a href="//nhom3-lap-trinh-web/public//public/" class="d-flex align-items-center gap-2 text-decoration-none">
>>>>>>> 71d363ac2e8d1616d7b2e7824bd27445f2beeb2e
=======
            <a href="///nhom3-lap-trinh-web/public//public//public/" class="d-flex align-items-center gap-2 text-decoration-none">
>>>>>>> c43f56111f4c484b73ce378b24bcf94a7747332f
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
<<<<<<< HEAD
                <a href="/nhom3-lap-trinh-web/public/" class="nav-link nav-link-custom">
                    <i class="bi bi-house-door-fill me-1"></i> Trang chủ
                </a>
                <a href="/nhom3-lap-trinh-web/public/admin/categories" class="nav-link nav-pill-active">
                    <i class="bi bi-folder-fill me-1"></i> Danh mục
                </a>
                <a href="/nhom3-lap-trinh-web/public/admin/tags" class="nav-link nav-link-custom">
=======
                <a href="//nhom3-lap-trinh-web/public//public/" class="nav-link nav-link-custom">
                    <i class="bi bi-house-door-fill me-1"></i> Trang chủ
                </a>
                <a href="//nhom3-lap-trinh-web/public//public/admin/categories" class="nav-link nav-pill-active">
                    <i class="bi bi-folder-fill me-1"></i> Danh mục
                </a>
                <a href="//nhom3-lap-trinh-web/public//public/admin/tags" class="nav-link nav-link-custom">
>>>>>>> 71d363ac2e8d1616d7b2e7824bd27445f2beeb2e
=======
                <a href="///nhom3-lap-trinh-web/public//public//public/" class="nav-link nav-link-custom">
                    <i class="bi bi-house-door-fill me-1"></i> Trang chủ
                </a>
                <a href="///nhom3-lap-trinh-web/public//public//public/admin/categories" class="nav-link nav-pill-active">
                    <i class="bi bi-folder-fill me-1"></i> Danh mục
                </a>
                <a href="///nhom3-lap-trinh-web/public//public//public/admin/tags" class="nav-link nav-link-custom">
>>>>>>> c43f56111f4c484b73ce378b24bcf94a7747332f
                    <i class="bi bi-tags-fill me-1"></i> Thẻ (Tags)
                </a>
            </nav>

            <div class="d-flex align-items-center gap-2">
<<<<<<< HEAD
<<<<<<< HEAD
                <a href="/nhom3-lap-trinh-web/public/admin/categories" class="btn btn-outline-primary rounded-pill px-3 text-nowrap">
=======
                <a href="//nhom3-lap-trinh-web/public//public/admin/categories" class="btn btn-outline-primary rounded-pill px-3 text-nowrap">
>>>>>>> 71d363ac2e8d1616d7b2e7824bd27445f2beeb2e
=======
                <a href="///nhom3-lap-trinh-web/public//public//public/admin/categories" class="btn btn-outline-primary rounded-pill px-3 text-nowrap">
>>>>>>> c43f56111f4c484b73ce378b24bcf94a7747332f
                    <i class="bi bi-arrow-left me-1"></i> Quay lại danh sách
                </a>
            </div>
        </div>
    </div>
</header>

<!-- NỘI DUNG CHÍNH -->
<main class="container my-4">
    <div class="row g-4">
        <!-- FORM (9 phần) -->
        <div class="col-lg-9">
            <div class="bg-white p-4 p-md-5 rounded-4 shadow-sm">
                <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 pb-2 border-bottom">
                    <h4 class="section-title mb-0">
                        <i class="bi bi-folder-plus text-primary me-2"></i><?= $pageTitle ?>
                    </h4>
                    <span class="badge bg-primary-subtle text-primary rounded-pill px-3 py-2">
                        Quản lý Danh mục
                    </span>
                </div>

                <form method="POST" action="<?= $actionUrl ?>">
                    <div class="mb-3">
                        <label for="name" class="form-label fw-semibold text-dark">
                            Tên danh mục <span class="text-danger">*</span>
                        </label>
                        <input type="text" id="name" name="name" class="form-control rounded-3 px-3 py-2"
                               value="<?= e($category['name'] ?? '') ?>"
                               placeholder="Ví dụ: Học thuật, Hoạt động CLB..." required>
                        <div class="form-text">Đường dẫn (Slug) sẽ được tự động tạo từ tên danh mục.</div>
                    </div>

                    <div class="mb-4">
                        <label for="description" class="form-label fw-semibold text-dark">Mô tả</label>
                        <textarea id="description" name="description" class="form-control rounded-3 px-3 py-2" rows="4"
                                  placeholder="Nhập mô tả ngắn gọn cho danh mục..."><?= e($category['description'] ?? '') ?></textarea>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-login-pill px-4">
                            <i class="bi bi-save me-1"></i> <?= $isEdit ? 'Cập nhật danh mục' : 'Lưu danh mục' ?>
                        </button>
<<<<<<< HEAD
<<<<<<< HEAD
                        <a href="/nhom3-lap-trinh-web/public/admin/categories" class="btn btn-secondary rounded-pill px-4">
=======
                        <a href="//nhom3-lap-trinh-web/public//public/admin/categories" class="btn btn-secondary rounded-pill px-4">
>>>>>>> 71d363ac2e8d1616d7b2e7824bd27445f2beeb2e
=======
                        <a href="///nhom3-lap-trinh-web/public//public//public/admin/categories" class="btn btn-secondary rounded-pill px-4">
>>>>>>> c43f56111f4c484b73ce378b24bcf94a7747332f
                            Hủy
                        </a>
                    </div>
                </form>
            </div>
        </div>

        <!-- SIDEBAR QUẢN TRỊ (3 phần) -->
        <aside class="col-lg-3">
            <div class="sidebar-card">
                <h5 class="sidebar-title"><i class="bi bi-grid-fill text-primary me-2"></i>Menu Quản trị</h5>
<<<<<<< HEAD
<<<<<<< HEAD
                <a href="/nhom3-lap-trinh-web/public/admin/categories" class="cat-item">
                    <span><i class="bi bi-folder-fill text-primary me-2"></i>Quản lý Danh mục</span>
                    <i class="bi bi-chevron-right text-muted small"></i>
                </a>
                <a href="/nhom3-lap-trinh-web/public/admin/tags" class="cat-item">
                    <span><i class="bi bi-tags-fill text-primary me-2"></i>Quản lý Thẻ</span>
                    <i class="bi bi-chevron-right text-muted small"></i>
                </a>
                <a href="/nhom3-lap-trinh-web/public/" class="cat-item">
=======
                <a href="//nhom3-lap-trinh-web/public//public/admin/categories" class="cat-item">
                    <span><i class="bi bi-folder-fill text-primary me-2"></i>Quản lý Danh mục</span>
                    <i class="bi bi-chevron-right text-muted small"></i>
                </a>
                <a href="//nhom3-lap-trinh-web/public//public/admin/tags" class="cat-item">
                    <span><i class="bi bi-tags-fill text-primary me-2"></i>Quản lý Thẻ</span>
                    <i class="bi bi-chevron-right text-muted small"></i>
                </a>
                <a href="//nhom3-lap-trinh-web/public//public/" class="cat-item">
>>>>>>> 71d363ac2e8d1616d7b2e7824bd27445f2beeb2e
=======
                <a href="///nhom3-lap-trinh-web/public//public//public/admin/categories" class="cat-item">
                    <span><i class="bi bi-folder-fill text-primary me-2"></i>Quản lý Danh mục</span>
                    <i class="bi bi-chevron-right text-muted small"></i>
                </a>
                <a href="///nhom3-lap-trinh-web/public//public//public/admin/tags" class="cat-item">
                    <span><i class="bi bi-tags-fill text-primary me-2"></i>Quản lý Thẻ</span>
                    <i class="bi bi-chevron-right text-muted small"></i>
                </a>
                <a href="///nhom3-lap-trinh-web/public//public//public/" class="cat-item">
>>>>>>> c43f56111f4c484b73ce378b24bcf94a7747332f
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