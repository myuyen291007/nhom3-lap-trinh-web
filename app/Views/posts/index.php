<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản lý bài viết</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Bài viết của tôi</h3>
        <div>
            <a href="/nhom-3-lap-trinh-web/public/posts/create" class="btn btn-success">+ Viết bài mới</a>
            <a href="/nhom-3-lap-trinh-web/public/" class="btn btn-secondary">Trang chủ</a>
        </div>
    </div>

    <div class="card shadow-sm">
        <table class="table table-bordered table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>ID</th>
                    <th>Ảnh</th>
                    <th>Tiêu đề</th>
                    <th>Danh mục</th>
                    <th>Trạng thái</th>
                    <th>Hành động</th>
                </tr>
            </thead>
            <tbody>
            <?php if (empty($posts)): ?>
                <tr><td colspan="6" class="text-center text-muted">Chưa có bài viết nào.</td></tr>
            <?php else: foreach ($posts as $p): ?>
                <tr>
                    <td><?= (int)$p['id'] ?></td>
                    <td>
                        <?php if (!empty($p['thumbnail'])): ?>
                            <img src="/nhom-3-lap-trinh-web/public/<?= e($p['thumbnail']) ?>" width="60" class="rounded">
                        <?php else: ?>
                            <span class="text-muted">Không có</span>
                        <?php endif; ?>
                    </td>
                    <td><?= e($p['title']) ?></td>
                    <td><?= e($p['category_name'] ?? 'Chưa phân loại') ?></td>
                    <td><span class="badge bg-info text-dark"><?= e($p['status']) ?></span></td>
                    <td class="d-flex gap-1">
                        <a href="/nhom-3-lap-trinh-web/public/posts/edit?id=<?= (int)$p['id'] ?>" class="btn btn-warning btn-sm">Sửa</a>
                        <form method="POST" action="/nhom-3-lap-trinh-web/public/posts/delete" onsubmit="return confirm('Xóa bài viết này?')">
                            <input type="hidden" name="csrf_token" value="<?= Auth::csrfToken() ?>">
                            <input type="hidden" name="id" value="<?= (int)$p['id'] ?>">
                            <button type="submit" class="btn btn-danger btn-sm">Xóa</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; endif; ?>
            </tbody>
        </table>
    </div>
</div>
</body>
</html>