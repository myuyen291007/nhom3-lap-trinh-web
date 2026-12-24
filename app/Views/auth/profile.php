<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Thông tin cá nhân</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5" style="max-width: 550px;">
    <div class="card shadow-sm">
        <div class="card-body p-4">
            <h3 class="mb-3">Cập nhật thông tin cá nhân</h3>
            <?php if (!empty($error)): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
            <?php if (!empty($success)): ?><div class="alert alert-success"><?= e($success) ?></div><?php endif; ?>
<<<<<<< HEAD
            <form method="POST" action="/nhom3-lap-trinh-web/public/profile">
=======
            <form method="POST" action="//nhom3-lap-trinh-web/public//public/profile">
>>>>>>> 71d363ac2e8d1616d7b2e7824bd27445f2beeb2e
                <input type="hidden" name="csrf_token" value="<?= Auth::csrfToken() ?>">
                <div class="mb-3">
                    <label class="form-label">Tên đăng nhập (không đổi)</label>
                    <input type="text" class="form-control" value="<?= e($user['username']) ?>" disabled>
                </div>
                <div class="mb-3">
                    <label class="form-label">Họ và tên</label>
                    <input type="text" name="full_name" class="form-control" value="<?= e($user['full_name']) ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" value="<?= e($user['email']) ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Mật khẩu mới (bỏ trống nếu không đổi)</label>
                    <input type="password" name="new_password" class="form-control">
                </div>
                <button type="submit" class="btn btn-primary">Lưu thay đổi</button>
<<<<<<< HEAD
                <a href="/nhom3-lap-trinh-web/public/" class="btn btn-secondary">Quay lại</a>
=======
                <a href="//nhom3-lap-trinh-web/public//public/" class="btn btn-secondary">Quay lại</a>
>>>>>>> 71d363ac2e8d1616d7b2e7824bd27445f2beeb2e
            </form>
        </div>
    </div>
</div>
</body>
</html>