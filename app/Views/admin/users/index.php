<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản lý tài khoản</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Quản lý tài khoản (Admin)</h3>
        <div>
            <a href="//nhom3-lap-trinh-web/public//public/admin/users/create" class="btn btn-success">+ Thêm tài khoản</a>
            <a href="//nhom3-lap-trinh-web/public//public/" class="btn btn-secondary">Trang chủ</a>
        </div>
    </div>
    <table class="table table-bordered table-striped bg-white">
        <thead>
            <tr>
                <th>ID</th><th>Username</th><th>Họ tên</th><th>Email</th><th>Quyền</th><th>Trạng thái</th><th>Hành động</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($users as $u): ?>
            <tr>
                <td><?= $u['id'] ?></td>
                <td><?= e($u['username']) ?></td>
                <td><?= e($u['full_name']) ?></td>
                <td><?= e($u['email']) ?></td>
                <td><span class="badge bg-info text-dark"><?= e($u['role']) ?></span></td>
                <td><?= $u['is_active'] ? '<span class="badge bg-success">Hoạt động</span>' : '<span class="badge bg-danger">Bị khóa</span>' ?></td>
                <td><a href="//nhom3-lap-trinh-web/public//public/admin/users/edit?id=<?= $u['id'] ?>" class="btn btn-sm btn-warning">Sửa</a></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
</body>
</html>