<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Kiểm duyệt bình luận</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Kiểm duyệt bình luận (TV4)</h3>
<<<<<<< HEAD
<<<<<<< HEAD
        <a href="/nhom3-lap-trinh-web/public/" class="btn btn-secondary btn-sm">Trang chủ</a>
=======
        <a href="//nhom3-lap-trinh-web/public//public/" class="btn btn-secondary btn-sm">Trang chủ</a>
>>>>>>> 71d363ac2e8d1616d7b2e7824bd27445f2beeb2e
=======
        <a href="///nhom3-lap-trinh-web/public//public//public/" class="btn btn-secondary btn-sm">Trang chủ</a>
>>>>>>> c43f56111f4c484b73ce378b24bcf94a7747332f
    </div>

    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <h5 class="card-title mb-3">Gửi bình luận</h5>
<<<<<<< HEAD
<<<<<<< HEAD
            <form method="POST" action="/nhom3-lap-trinh-web/public/comments/store" class="row g-2">
=======
            <form method="POST" action="//nhom3-lap-trinh-web/public//public/comments/store" class="row g-2">
>>>>>>> 71d363ac2e8d1616d7b2e7824bd27445f2beeb2e
=======
            <form method="POST" action="///nhom3-lap-trinh-web/public//public//public/comments/store" class="row g-2">
>>>>>>> c43f56111f4c484b73ce378b24bcf94a7747332f
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                <div class="col-md-2">
                    <input type="number" name="article_id" class="form-control" placeholder="ID bài viết" required>
                </div>
                <div class="col-md-8">
                    <input type="text" name="content" class="form-control" placeholder="Nhập nội dung bình luận..." required>
                </div>
                <div class="col-md-2 d-grid">
                    <button type="submit" class="btn btn-primary">Gửi</button>
                </div>
            </form>
        </div>
    </div>

    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <h5 class="card-title mb-3">Kiểm duyệt bài viết</h5>
            <table class="table table-bordered table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Tiêu đề</th>
                        <th>Trạng thái</th>
                        <th style="width: 260px;">Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($articles as $article): ?>
                    <tr>
                        <td><?= (int)$article['id'] ?></td>
                        <td><?= htmlspecialchars($article['title'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($article['status'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td>
<<<<<<< HEAD
<<<<<<< HEAD
                            <form method="POST" action="/nhom3-lap-trinh-web/public/admin/articles/moderate" class="d-flex gap-1 flex-wrap">
=======
                            <form method="POST" action="//nhom3-lap-trinh-web/public//public/admin/articles/moderate" class="d-flex gap-1 flex-wrap">
>>>>>>> 71d363ac2e8d1616d7b2e7824bd27445f2beeb2e
=======
                            <form method="POST" action="///nhom3-lap-trinh-web/public//public//public/admin/articles/moderate" class="d-flex gap-1 flex-wrap">
>>>>>>> c43f56111f4c484b73ce378b24bcf94a7747332f
                                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                                <input type="hidden" name="article_id" value="<?= (int)$article['id'] ?>">
                                <button name="action" value="approve" class="btn btn-success btn-sm">Duyệt</button>
                                <button name="action" value="reject" class="btn btn-danger btn-sm">Từ chối</button>
                                <button name="action" value="publish" class="btn btn-primary btn-sm">Xuất bản</button>
                                <button name="action" value="hide" class="btn btn-secondary btn-sm">Ẩn</button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <table class="table table-bordered table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Bài viết</th>
                        <th>Người gửi</th>
                        <th>Nội dung</th>
                        <th>Trạng thái</th>
                        <th style="width: 210px;">Hành động</th>
                    </tr>
                </thead>
                <tbody>
                <?php if (empty($comments)): ?>
                    <tr><td colspan="6" class="text-center text-muted">Chưa có bình luận nào.</td></tr>
                <?php else: ?>
                    <?php foreach ($comments as $c): ?>
                    <tr>
                        <td><?= (int)$c['id'] ?></td>
                        <td><?= e($c['article_title']) ?></td>
                        <td><?= e($c['full_name']) ?></td>
                        <td><?= e($c['content']) ?></td>
                        <td>
                            <?php if ($c['status'] === 'approved'): ?>
                                <span class="badge bg-success">Đã duyệt</span>
                            <?php elseif ($c['status'] === 'hidden'): ?>
                                <span class="badge bg-secondary">Đã ẩn</span>
                            <?php else: ?>
                                <span class="badge bg-warning text-dark">Chờ duyệt</span>
                            <?php endif; ?>
                        </td>
                        <td>
<<<<<<< HEAD
<<<<<<< HEAD
                            <form method="POST" action="/nhom3-lap-trinh-web/public/admin/comments/status" class="d-inline">
=======
                            <form method="POST" action="//nhom3-lap-trinh-web/public//public/admin/comments/status" class="d-inline">
>>>>>>> 71d363ac2e8d1616d7b2e7824bd27445f2beeb2e
=======
                            <form method="POST" action="///nhom3-lap-trinh-web/public//public//public/admin/comments/status" class="d-inline">
>>>>>>> c43f56111f4c484b73ce378b24bcf94a7747332f
                                <input type="hidden" name="csrf_token" value="<?= Auth::csrfToken() ?>">
                                <input type="hidden" name="id" value="<?= (int)$c['id'] ?>">
                                <input type="hidden" name="status" value="approved">
                                <button class="btn btn-success btn-sm">Duyệt</button>
                            </form>
<<<<<<< HEAD
<<<<<<< HEAD
                            <form method="POST" action="/nhom3-lap-trinh-web/public/admin/comments/status" class="d-inline">
=======
                            <form method="POST" action="//nhom3-lap-trinh-web/public//public/admin/comments/status" class="d-inline">
>>>>>>> 71d363ac2e8d1616d7b2e7824bd27445f2beeb2e
=======
                            <form method="POST" action="///nhom3-lap-trinh-web/public//public//public/admin/comments/status" class="d-inline">
>>>>>>> c43f56111f4c484b73ce378b24bcf94a7747332f
                                <input type="hidden" name="csrf_token" value="<?= Auth::csrfToken() ?>">
                                <input type="hidden" name="id" value="<?= (int)$c['id'] ?>">
                                <input type="hidden" name="status" value="hidden">
                                <button class="btn btn-warning btn-sm">Ẩn</button>
                            </form>
<<<<<<< HEAD
<<<<<<< HEAD
                            <form method="POST" action="/nhom3-lap-trinh-web/public/admin/comments/delete" class="d-inline"
=======
                            <form method="POST" action="//nhom3-lap-trinh-web/public//public/admin/comments/delete" class="d-inline"
>>>>>>> 71d363ac2e8d1616d7b2e7824bd27445f2beeb2e
=======
                            <form method="POST" action="///nhom3-lap-trinh-web/public//public//public/admin/comments/delete" class="d-inline"
>>>>>>> c43f56111f4c484b73ce378b24bcf94a7747332f
                                  onsubmit="return confirm('Xóa bình luận này?');">
                                <input type="hidden" name="csrf_token" value="<?= Auth::csrfToken() ?>">
                                <input type="hidden" name="id" value="<?= (int)$c['id'] ?>">
                                <button class="btn btn-danger btn-sm">Xóa</button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
</body>
</html>