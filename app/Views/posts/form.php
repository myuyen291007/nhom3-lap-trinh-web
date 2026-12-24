<?php
$baseUrl = '/nhom3-lap-trinh-web/public';
$isEdit = !empty($post['id']);
$actionUrl = $isEdit ? "$baseUrl/posts/update" : "$baseUrl/posts/store";
$currentImage = '';
foreach (['image', 'thumbnail', 'featured_image', 'cover_image', 'image_url'] as $col) {
    if (!empty($post[$col])) {
        $currentImage = basename((string)$post[$col]);
        break;
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $isEdit ? 'Sửa bài viết' : 'Viết bài mới' ?> - Tin Tức Nhóm 3</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body { background-color: #f4f6fb; font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif; color: #1e293b; }
        .topbar { background: #fff; border-bottom: 1px solid #e5e9f2; padding: 12px 0; }
        .brand-icon { width: 40px; height: 40px; background: #0d6efd; color: #fff; border-radius: 10px; display: inline-flex; align-items: center; justify-content: center; font-size: 1.25rem; }
        .nav-pill-custom { border-radius: 999px; padding: 6px 16px; font-size: 0.9rem; font-weight: 500; color: #334155; text-decoration: none; }
        .nav-pill-custom:hover { background: #e8f0fe; color: #0d6efd; }
        .card-modern { background: #fff; border: 1px solid #e5e9f2; border-radius: 16px; box-shadow: 0 2px 10px rgba(15, 23, 42, 0.03); }
        .section-title { border-left: 4px solid #0d6efd; padding-left: 12px; font-weight: 700; color: #0f172a; }
        .form-control, .form-select { border-radius: 10px; border-color: #dbe2ea; padding: 10px 14px; }
        .form-control:focus, .form-select:focus { border-color: #0d6efd; box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, 0.15); }
        .btn-pill { border-radius: 999px; padding: 8px 22px; font-weight: 500; }
    </style>
</head>
<body>
    <header class="topbar mb-4">
        <div class="container d-flex flex-wrap align-items-center justify-content-between gap-3">
            <a href="<?= $baseUrl ?>/" class="d-flex align-items-center gap-2 text-decoration-none">
                <span class="brand-icon"><i class="bi bi-journal-text"></i></span>
                <div>
                    <div class="fw-bold text-primary lh-1 fs-5">Tin Tức Nhóm 3</div>
                    <small class="text-muted" style="font-size: 0.72rem;">Kết nối tri thức - Lan tỏa thông tin</small>
                </div>
            </a>
            <nav class="d-flex align-items-center gap-2">
                <a href="<?= $baseUrl ?>/" class="nav-pill-custom"><i class="bi bi-house-door me-1"></i>Trang chủ</a>
                <a href="<?= $baseUrl ?>/posts" class="nav-pill-custom"><i class="bi bi-arrow-left me-1"></i>Danh sách bài viết</a>
            </nav>
        </div>
    </header>

    <main class="container pb-5" style="max-width: 860px;">
        <div class="d-flex align-items-center justify-content-between mb-4">
            <h4 class="section-title mb-0"><?= $isEdit ? 'Cập nhật bài viết' : 'Viết bài mới' ?></h4>
            <a href="<?= $baseUrl ?>/posts" class="btn btn-outline-secondary btn-pill btn-sm">
                <i class="bi bi-arrow-left me-1"></i>Quay lại
            </a>
        </div>

        <div class="card-modern p-4">
            <?php if (!empty($errors)): ?>
                <div class="alert alert-danger rounded-3">
                    <strong>Vui lòng kiểm tra lại thông tin:</strong>
                    <ul class="mb-0 mt-1">
                        <?php foreach ($errors as $msg): ?>
                            <li><?= htmlspecialchars($msg) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form action="<?= $actionUrl ?>" method="POST" enctype="multipart/form-data" novalidate>
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">
                <?php if ($isEdit): ?>
                    <input type="hidden" name="id" value="<?= (int)$post['id'] ?>">
                <?php endif; ?>

                <div class="mb-3">
                    <label for="title" class="form-label fw-semibold">Tiêu đề bài viết <span class="text-danger">*</span></label>
                    <input type="text" id="title" name="title"
                           class="form-control <?= !empty($errors['title']) ? 'is-invalid' : '' ?>"
                           placeholder="Nhập tiêu đề bài viết..."
                           value="<?= htmlspecialchars($old['title'] ?? $post['title'] ?? '') ?>">
                    <?php if (!empty($errors['title'])): ?>
                        <div class="invalid-feedback"><?= htmlspecialchars($errors['title']) ?></div>
                    <?php endif; ?>
                </div>

                <?php if (!empty($categories)): ?>
                    <div class="mb-3">
                        <label for="category_id" class="form-label fw-semibold">Danh mục</label>
                        <?php $selectedCategory = $old['category_id'] ?? $post['category_id'] ?? ''; ?>
                        <select id="category_id" name="category_id" class="form-select <?= !empty($errors['category_id']) ? 'is-invalid' : '' ?>">
                            <option value="">-- Chọn danh mục --</option>
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?= (int)$cat['id'] ?>" <?= (string)$selectedCategory === (string)$cat['id'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($cat['name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                <?php endif; ?>

                <div class="mb-3">
                    <label for="summary" class="form-label fw-semibold">Tóm tắt ngắn <span class="text-danger">*</span></label>
                    <textarea id="summary" name="summary" rows="2"
                              class="form-control <?= !empty($errors['summary']) ? 'is-invalid' : '' ?>"
                              placeholder="Mô tả ngắn gọn nội dung bài viết..."><?= htmlspecialchars($old['summary'] ?? $post['summary'] ?? '') ?></textarea>
                    <?php if (!empty($errors['summary'])): ?>
                        <div class="invalid-feedback"><?= htmlspecialchars($errors['summary']) ?></div>
                    <?php endif; ?>
                </div>

                <div class="mb-3">
                    <label for="content" class="form-label fw-semibold">Nội dung chi tiết <span class="text-danger">*</span></label>
                    <textarea id="content" name="content" rows="7"
                              class="form-control <?= !empty($errors['content']) ? 'is-invalid' : '' ?>"
                              placeholder="Nhập nội dung đầy đủ của bài viết..."><?= htmlspecialchars($old['content'] ?? $post['content'] ?? '') ?></textarea>
                    <?php if (!empty($errors['content'])): ?>
                        <div class="invalid-feedback"><?= htmlspecialchars($errors['content']) ?></div>
                    <?php endif; ?>
                </div>

                <div class="mb-3">
                    <label for="tags" class="form-label fw-semibold">Thẻ (Tags)</label>
                    <input type="text" id="tags" name="tags"
                           class="form-control <?= !empty($errors['tags']) ? 'is-invalid' : '' ?>"
                           placeholder="Ví dụ: HNMU, Học thuật, PHP, MVC (cách nhau bởi dấu phẩy)"
                           value="<?= htmlspecialchars($old['tags'] ?? $post['tags'] ?? '') ?>">
                    <div class="form-text">Nhập các từ khóa liên quan, phân cách bằng dấu phẩy.</div>
                    <?php if (!empty($errors['tags'])): ?>
                        <div class="invalid-feedback"><?= htmlspecialchars($errors['tags']) ?></div>
                    <?php endif; ?>
                </div>

                <div class="mb-3">
                    <label for="image" class="form-label fw-semibold">Ảnh đại diện (JPG, PNG, WEBP - tối đa 2MB)</label>
                    <input type="file" id="image" name="image" accept=".jpg,.jpeg,.png,.webp"
                           class="form-control <?= !empty($errors['image']) ? 'is-invalid' : '' ?>">
                    <?php if (!empty($errors['image'])): ?>
                        <div class="invalid-feedback"><?= htmlspecialchars($errors['image']) ?></div>
                    <?php endif; ?>

                    <?php if ($currentImage !== ''): ?>
                        <div class="mt-3">
                            <small class="text-muted d-block mb-1">Ảnh hiện tại:</small>
                            <img src="<?= $baseUrl ?>/uploads/<?= htmlspecialchars($currentImage) ?>"
                                 alt="Ảnh hiện tại" class="rounded-3 border" style="max-height: 150px; object-fit: cover;">
                        </div>
                    <?php endif; ?>
                </div>

<<<<<<< HEAD
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 pt-2 border-top">
=======
                <div class="mb-4">
                    <label for="status" class="form-label fw-semibold">Trạng thái</label>
                    <?php $currentStatus = $old['status'] ?? $post['status'] ?? 'draft'; ?>
                    <select id="status" name="status" class="form-select">
                        <option value="draft" <?= $currentStatus === 'draft' ? 'selected' : '' ?>>Bản nháp (draft)</option>
                        <option value="pending" <?= $currentStatus === 'pending' ? 'selected' : '' ?>>Gửi duyệt (pending)</option>
                    </select>
                </div>

                <div class="d-flex justify-content-end gap-2 pt-2 border-top">
>>>>>>> 09871099da3fe89288dc8a0a07e07e2e957679fb
                    <a href="<?= $baseUrl ?>/posts" class="btn btn-light btn-pill border">Hủy</a>
                    <div class="d-flex flex-wrap gap-2">
                        <button type="submit" name="status_action" value="draft" class="btn btn-outline-secondary btn-pill">
                            <i class="bi bi-file-earmark me-1"></i>Lưu nháp
                        </button>
                        <button type="submit" name="status_action" value="pending" class="btn btn-primary btn-pill">
                            <i class="bi bi-send me-1"></i><?= $isEdit ? 'Cập nhật & Gửi duyệt' : 'Gửi duyệt' ?>
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>