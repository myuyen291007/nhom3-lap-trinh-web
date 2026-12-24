<?php
$baseUrl = '///nhom3-lap-trinh-web/public//public//public'; 
$isEdit = !empty($post['id']);
$actionUrl = $isEdit ? "$baseUrl/posts/update" : "$baseUrl/posts/store";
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
        body {
            background-color: #f4f6fb;
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
            color: #1e293b;
        }
        .topbar {
            background: #ffffff;
            border-bottom: 1px solid #e5e9f2;
            padding: 12px 0;
        }
        .brand-icon {
            width: 40px;
            height: 40px;
            background: #0d6efd;
            color: #fff;
            border-radius: 10px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
        }
        .nav-pill-custom {
            border-radius: 999px;
            padding: 6px 16px;
            font-size: 0.9rem;
            font-weight: 500;
            color: #334155;
            text-decoration: none;
        }
        .nav-pill-custom:hover {
            background: #e8f0fe;
            color: #0d6efd;
        }
        .card-modern {
            background: #ffffff;
            border: 1px solid #e5e9f2;
            border-radius: 16px;
            box-shadow: 0 2px 10px rgba(15, 23, 42, 0.03);
        }
        .section-title {
            border-left: 4px solid #0d6efd;
            padding-left: 12px;
            font-weight: 700;
            color: #0f172a;
        }
        .form-control, .form-select {
            border-radius: 10px;
            border-color: #dbe2ea;
            padding: 10px 14px;
        }
        .form-control:focus, .form-select:focus {
            border-color: #0d6efd;
            box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, 0.15);
        }
        .btn-pill {
            border-radius: 999px;
            padding: 8px 22px;
            font-weight: 500;
        }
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
            <form action="<?= $actionUrl ?>" method="POST" enctype="multipart/form-data" novalidate>
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">
                <?php if ($isEdit): ?>
                    <input type="hidden" name="id" value="<?= (int)$post['id'] ?>">
                <?php endif; ?>

                <div class="mb-3">
                    <label for="title" class="form-label fw-semibold">Tiêu đề bài viết <span class="text-danger">*</span></label>
                    <input type="text"
                           id="title"
                           name="title"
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
                        <?php if (!empty($errors['category_id'])): ?>
                            <div class="invalid-feedback"><?= htmlspecialchars($errors['category_id']) ?></div>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>

                <div class="mb-3">
                    <label for="summary" class="form-label fw-semibold">Tóm tắt ngắn <span class="text-danger">*</span></label>
                    <textarea id="summary"
                              name="summary"
                              rows="2"
                              class="form-control <?= !empty($errors['summary']) ? 'is-invalid' : '' ?>"
                              placeholder="Mô tả ngắn gọn nội dung bài viết..."><?= htmlspecialchars($old['summary'] ?? $post['summary'] ?? '') ?></textarea>
                    <?php if (!empty($errors['summary'])): ?>
                        <div class="invalid-feedback"><?= htmlspecialchars($errors['summary']) ?></div>
                    <?php endif; ?>
                </div>

                <div class="mb-3">
                    <label for="content" class="form-label fw-semibold">Nội dung chi tiết <span class="text-danger">*</span></label>
                    <textarea id="content"
                              name="content"
                              rows="7"
                              class="form-control <?= !empty($errors['content']) ? 'is-invalid' : '' ?>"
                              placeholder="Nhập nội dung đầy đủ của bài viết..."><?= htmlspecialchars($old['content'] ?? $post['content'] ?? '') ?></textarea>
                    <?php if (!empty($errors['content'])): ?>
                        <div class="invalid-feedback"><?= htmlspecialchars($errors['content']) ?></div>
                    <?php endif; ?>
                </div>

                <div class="mb-3">
                    <label for="tags" class="form-label fw-semibold">Thẻ (Tags)</label>
                    <input type="text"
                           id="tags"
                           name="tags"
                           class="form-control <?= !empty($errors['tags']) ? 'is-invalid' : '' ?>"
                           placeholder="Ví dụ: HNMU, Học thuật, PHP, MVC (cách nhau bởi dấu phẩy)"
                           value="<?= htmlspecialchars($old['tags'] ?? $post['tags'] ?? '') ?>">
                    <div class="form-text">Nhập các từ khóa liên quan, phân cách bằng dấu phẩy.</div>
                    <?php if (!empty($errors['tags'])): ?>
                        <div class="invalid-feedback"><?= htmlspecialchars($errors['tags']) ?></div>
                    <?php endif; ?>
                </div>

                <div class="mb-4">
                    <label for="image" class="form-label fw-semibold">Ảnh đại diện (JPG, PNG, WEBP - tối đa 2MB)</label>
                    <input type="file"
                           id="image"
                           name="image"
                           accept=".jpg,.jpeg,.png,.webp"
                           class="form-control <?= !empty($errors['image']) ? 'is-invalid' : '' ?>">
                    <?php if (!empty($errors['image'])): ?>
                        <div class="invalid-feedback"><?= htmlspecialchars($errors['image']) ?></div>
                    <?php endif; ?>

                    <?php if (!empty($post['image'])): ?>
                        <div class="mt-3">
                            <small class="text-muted d-block mb-1">Ảnh hiện tại:</small>
                            <img src="<?= $baseUrl ?>/uploads/<?= htmlspecialchars($post['image']) ?>"
                                 alt="Ảnh hiện tại"
                                 class="rounded-3 border"
                                 style="max-height: 150px; object-fit: cover;">
                        </div>
                    <?php endif; ?>
                </div>

                <div class="d-flex justify-content-end gap-2 pt-2 border-top">
                    <a href="<?= $baseUrl ?>/posts" class="btn btn-light btn-pill border">Hủy</a>
                    <button type="submit" class="btn btn-primary btn-pill">
                        <i class="bi bi-send me-1"></i><?= $isEdit ? 'Lưu cập nhật' : 'Đăng bài viết' ?>
                    </button>
                </div>
<<<<<<< HEAD

                <div class="mb-3">
                    <label class="form-label">Trạng thái</label>
                    <select name="status" class="form-select">
                        <option value="draft" <?= (($old['status'] ?? '') === 'draft') ? 'selected' : '' ?>>Bản nháp (draft)</option>
                        <option value="pending" <?= (($old['status'] ?? '') === 'pending') ? 'selected' : '' ?>>Gửi duyệt (pending)</option>
                    </select>
                </div>

                <button type="submit" class="btn btn-primary"><?= $isEdit ? 'Cập nhật' : 'Lưu bài viết' ?></button>
                <a href="/nhom3-lap-trinh-web/public/posts" class="btn btn-secondary">Quay lại</a>
=======
>>>>>>> 71d363ac2e8d1616d7b2e7824bd27445f2beeb2e
            </form>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>