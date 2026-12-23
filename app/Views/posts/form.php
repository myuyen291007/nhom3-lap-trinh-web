<?php $isEdit = isset($post); ?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title><?= $isEdit ? 'Sửa bài viết' : 'Thêm bài viết' ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-4" style="max-width: 750px;">
    <div class="card shadow-sm">
        <div class="card-body p-4">
            <h3 class="mb-3"><?= $isEdit ? 'Sửa bài viết' : 'Viết bài mới' ?></h3>
            <form method="POST" enctype="multipart/form-data">
                <input type="hidden" name="csrf_token" value="<?= Auth::csrfToken() ?>">

                <div class="mb-3">
                    <label class="form-label">Tiêu đề</label>
                    <input type="text" name="title" class="form-control" value="<?= e($old['title'] ?? '') ?>">
                    <?php if (!empty($errors['title'])): ?><div class="text-danger small"><?= e($errors['title']) ?></div><?php endif; ?>
                </div>

                <div class="mb-3">
                    <label class="form-label">Danh mục</label>
                    <select name="category_id" class="form-select">
                        <option value="0">-- Chọn danh mục --</option>
                        <?php foreach ($categories as $c): ?>
                            <option value="<?= (int)$c['id'] ?>" <?= ((int)($old['category_id'] ?? 0) === (int)$c['id']) ? 'selected' : '' ?>>
                                <?= e($c['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <?php if (!empty($errors['category_id'])): ?><div class="text-danger small"><?= e($errors['category_id']) ?></div><?php endif; ?>
                </div>

                <div class="mb-3">
                    <label class="form-label">Tóm tắt</label>
                    <textarea name="summary" class="form-control" rows="2"><?= e($old['summary'] ?? '') ?></textarea>
                    <?php if (!empty($errors['summary'])): ?><div class="text-danger small"><?= e($errors['summary']) ?></div><?php endif; ?>
                </div>

                <div class="mb-3">
                    <label class="form-label">Nội dung</label>
                    <textarea name="content" class="form-control" rows="6"><?= e($old['content'] ?? '') ?></textarea>
                    <?php if (!empty($errors['content'])): ?><div class="text-danger small"><?= e($errors['content']) ?></div><?php endif; ?>
                </div>

                <div class="mb-3">
                    <label class="form-label">Ảnh đại diện (JPG/PNG/WEBP, tối đa 2MB)</label>
                    <input type="file" name="thumbnail" class="form-control">
                    <?php if (!empty($errors['thumbnail'])): ?><div class="text-danger small"><?= e($errors['thumbnail']) ?></div><?php endif; ?>
                </div>

                <div class="mb-3">
                    <label class="form-label">Trạng thái</label>
                    <select name="status" class="form-select">
                        <option value="draft" <?= (($old['status'] ?? '') === 'draft') ? 'selected' : '' ?>>Bản nháp (draft)</option>
                        <option value="pending" <?= (($old['status'] ?? '') === 'pending') ? 'selected' : '' ?>>Gửi duyệt (pending)</option>
                    </select>
                </div>

                <button type="submit" class="btn btn-primary"><?= $isEdit ? 'Cập nhật' : 'Lưu bài viết' ?></button>
                <a href="/nhom-3-lap-trinh-web/public/posts" class="btn btn-secondary">Quay lại</a>
            </form>
        </div>
    </div>
</div>
</body>
</html>