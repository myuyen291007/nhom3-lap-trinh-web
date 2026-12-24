<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Thống kê & Tìm kiếm (TV5)</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Thống kê hệ thống (TV5)</h2>
<<<<<<< HEAD
<<<<<<< HEAD
        <a href="/nhom3-lap-trinh-web/public/admin/users" class="btn btn-secondary">Về Quản lý tài khoản</a>
=======
        <a href="//nhom3-lap-trinh-web/public//public/admin/users" class="btn btn-secondary">Về Quản lý tài khoản</a>
>>>>>>> 71d363ac2e8d1616d7b2e7824bd27445f2beeb2e
=======
        <a href="///nhom3-lap-trinh-web/public//public//public/admin/users" class="btn btn-secondary">Về Quản lý tài khoản</a>
>>>>>>> c43f56111f4c484b73ce378b24bcf94a7747332f
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card text-bg-primary shadow-sm">
                <div class="card-body">
                    <h6 class="card-title">Người dùng</h6>
                    <h3><?= (int)$stats['users'] ?></h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-bg-success shadow-sm">
                <div class="card-body">
                    <h6 class="card-title">Danh mục</h6>
                    <h3><?= (int)$stats['categories'] ?></h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-bg-warning shadow-sm">
                <div class="card-body">
                    <h6 class="card-title">Bài viết</h6>
                    <h3><?= (int)$stats['articles'] ?></h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-bg-info shadow-sm">
                <div class="card-body">
                    <h6 class="card-title">Bình luận</h6>
                    <h3><?= (int)$stats['comments'] ?></h3>
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <h5 class="mb-3">Tìm kiếm bài viết</h5>
<<<<<<< HEAD
<<<<<<< HEAD
            <form method="GET" action="/nhom3-lap-trinh-web/public/admin/dashboard" class="d-flex gap-2 mb-3">
=======
            <form method="GET" action="//nhom3-lap-trinh-web/public//public/admin/dashboard" class="d-flex gap-2 mb-3">
>>>>>>> 71d363ac2e8d1616d7b2e7824bd27445f2beeb2e
=======
            <form method="GET" action="///nhom3-lap-trinh-web/public//public//public/admin/dashboard" class="d-flex gap-2 mb-3">
>>>>>>> c43f56111f4c484b73ce378b24bcf94a7747332f
                <input type="text" name="q" class="form-control" placeholder="Nhập tiêu đề bài viết..." value="<?= e($keyword) ?>">
                <button type="submit" class="btn btn-primary">Tìm</button>
            </form>

            <?php if ($keyword !== ''): ?>
                <?php if (empty($results)): ?>
                    <p class="text-muted mb-0">Không tìm thấy bài viết nào cho từ khóa "<strong><?= e($keyword) ?></strong>".</p>
                <?php else: ?>
                    <table class="table table-bordered table-hover mb-0">
                        <thead>
                            <tr><th>ID</th><th>Tiêu đề</th><th>Trạng thái</th><th>Ngày tạo</th></tr>
                        </thead>
                        <tbody>
                            <?php foreach ($results as $row): ?>
                                <tr>
                                    <td><?= (int)$row['id'] ?></td>
                                    <td><?= e($row['title']) ?></td>
                                    <td><?= e($row['status']) ?></td>
                                    <td><?= e($row['created_at']) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php endif; ?>
            <?php endif; ?>
        </div>
    </div>
</div>
</body>
</html>
