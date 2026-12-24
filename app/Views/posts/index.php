<?php
$baseUrl = '/nhom3-lap-trinh-web/public';
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý bài viết - Tin Tức Nhóm 3</title>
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
            transition: all 0.2s;
        }
        .nav-pill-custom:hover {
            background: #e8f0fe;
            color: #0d6efd;
        }
        .nav-pill-custom.active {
            background: #0d6efd;
            color: #ffffff;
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
        .thumb-img {
            width: 72px;
            height: 48px;
            object-fit: cover;
            border-radius: 8px;
            border: 1px solid #e2e8f0;
        }
        .btn-pill {
            border-radius: 999px;
            padding: 6px 18px;
            font-weight: 500;
        }
    </style>
</head>
<<<<<<< HEAD
<body class="bg-light">
<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Bài viết của tôi</h3>
        <div>
            <a href="/nhom3-lap-trinh-web/public/posts/create" class="btn btn-success">+ Viết bài mới</a>
            <a href="/nhom3-lap-trinh-web/public/" class="btn btn-secondary">Trang chủ</a>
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
                            <img src="/nhom3-lap-trinh-web/public/<?= e($p['thumbnail']) ?>" width="60" class="rounded">
=======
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

            <nav class="d-flex flex-wrap align-items-center gap-2">
                <a href="<?= $baseUrl ?>/" class="nav-pill-custom"><i class="bi bi-house-door me-1"></i>Trang chủ</a>
                <a href="<?= $baseUrl ?>/posts" class="nav-pill-custom active"><i class="bi bi-file-earmark-text me-1"></i>Quản lý bài viết</a>
                <a href="<?= $baseUrl ?>/logout" class="btn btn-primary btn-pill btn-sm ms-1">
                    <i class="bi bi-box-arrow-right me-1"></i>Đăng xuất
                </a>
            </nav>
        </div>
    </header>

    <main class="container pb-5">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
            <h4 class="section-title mb-0">Bài viết của tôi</h4>
            <a href="<?= $baseUrl ?>/posts/create" class="btn btn-primary btn-pill">
                <i class="bi bi-plus-lg me-1"></i>Viết bài mới
            </a>
        </div>

        <?php if (!empty($_SESSION['success'])): ?>
            <div class="alert alert-success alert-dismissible fade show rounded-3 border-0 shadow-sm" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i><?= htmlspecialchars($_SESSION['success']) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php unset($_SESSION['success']); ?>
        <?php endif; ?>

        <div class="card-modern overflow-hidden">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light text-secondary small text-uppercase">
                        <tr>
                            <th class="ps-4" style="width: 60px;">ID</th>
                            <th style="width: 96px;">Ảnh</th>
                            <th>Tiêu đề, Tóm tắt &amp; Tags</th>
                            <th style="width: 140px;">Trạng thái</th>
                            <th class="text-end pe-4" style="width: 180px;">Hành động</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($posts)): ?>
                            <tr>
                                <td colspan="5" class="text-center py-5 text-muted">
                                    <i class="bi bi-inbox fs-1 d-block mb-2 text-primary opacity-50"></i>
                                    Chưa có bài viết nào. Bấm <strong>Viết bài mới</strong> để bắt đầu đăng bài!
                                </td>
                            </tr>
>>>>>>> 71d363ac2e8d1616d7b2e7824bd27445f2beeb2e
                        <?php else: ?>
                            <?php foreach ($posts as $post): ?>
                                <tr>
                                    <td class="ps-4 fw-semibold text-muted">#<?= (int)$post['id'] ?></td>
                                    <td>
                                        <?php if (!empty($post['image'])): ?>
                                            <img src="<?= $baseUrl ?>/uploads/<?= htmlspecialchars(basename((string)$post['image'])) ?>" alt="Ảnh bài viết" class="thumb-img">
                                        <?php else: ?>
                                            <div class="thumb-img bg-light d-flex align-items-center justify-content-center text-muted">
                                                <i class="bi bi-image"></i>
                                            </div>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <div class="fw-semibold text-dark"><?= htmlspecialchars($post['title']) ?></div>
                                        <?php if (!empty($post['summary'])): ?>
                                            <div class="small text-muted text-truncate" style="max-width: 440px;">
                                                <?= htmlspecialchars($post['summary']) ?>
                                            </div>
                                        <?php endif; ?>
                                        <?php if (!empty($post['tags'])): ?>
                                            <div class="mt-1 d-flex flex-wrap gap-1">
                                                <?php foreach (array_filter(array_map('trim', explode(',', (string)$post['tags']))) as $tag): ?>
                                                    <span class="badge rounded-pill bg-primary-subtle text-primary border border-primary-subtle fw-normal">
                                                        #<?= htmlspecialchars($tag) ?>
                                                    </span>
                                                <?php endforeach; ?>
                                            </div>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php
                                            $status = $post['status'] ?? 'pending';
                                            if ($status === 'published' || $status === 'approved'):
                                        ?>
                                            <span class="badge rounded-pill bg-success-subtle text-success border border-success-subtle px-3 py-2">
                                                Đã duyệt
                                            </span>
                                        <?php elseif ($status === 'rejected'): ?>
                                            <span class="badge rounded-pill bg-danger-subtle text-danger border border-danger-subtle px-3 py-2">
                                                Từ chối
                                            </span>
                                        <?php else: ?>
                                            <span class="badge rounded-pill bg-warning-subtle text-warning-emphasis border border-warning-subtle px-3 py-2">
                                                Chờ duyệt
                                            </span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-end pe-4">
                                        <a href="<?= $baseUrl ?>/posts/edit?id=<?= (int)$post['id'] ?>" class="btn btn-sm btn-outline-primary rounded-pill px-3 me-1">
                                            <i class="bi bi-pencil-square"></i> Sửa
                                        </a>
                                        <form action="<?= $baseUrl ?>/posts/delete" method="POST" class="d-inline" onsubmit="return confirm('Bạn có chắc muốn xóa bài viết này?');">
                                            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">
                                            <input type="hidden" name="id" value="<?= (int)$post['id'] ?>">
                                            <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-3">
                                                <i class="bi bi-trash"></i> Xóa
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
<<<<<<< HEAD
                    </td>
                    <td><?= e($p['title']) ?></td>
                    <td><?= e($p['category_name'] ?? 'Chưa phân loại') ?></td>
                    <td><span class="badge bg-info text-dark"><?= e($p['status']) ?></span></td>
                    <td class="d-flex gap-1">
                        <a href="/nhom3-lap-trinh-web/public/posts/edit?id=<?= (int)$p['id'] ?>" class="btn btn-warning btn-sm">Sửa</a>
                        <form method="POST" action="/nhom3-lap-trinh-web/public/posts/delete" onsubmit="return confirm('Xóa bài viết này?')">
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
=======
                    </tbody>
                </table>
            </div>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
>>>>>>> 71d363ac2e8d1616d7b2e7824bd27445f2beeb2e
</body>
</html>