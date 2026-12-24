<?php $baseUrl = '/nhom3-lap-trinh-web/public'; ?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Đăng nhập</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5" style="max-width: 450px;">
    <div class="card shadow-sm">
        <div class="card-body p-4">
            <h3 class="text-center mb-4">Đăng nhập</h3>
            <?php if (!empty($error)): ?>
                <div class="alert alert-danger"><?= e($error) ?></div>
            <?php endif; ?>
            <?php if (!empty($success)): ?>
                <div class="alert alert-success"><?= e($success) ?></div>
            <?php endif; ?>
<<<<<<< HEAD
            <form method="POST" action="/nhom3-lap-trinh-web/public/login">
=======
            <form method="POST" action="<?= $baseUrl ?>/login">
>>>>>>> 71d363ac2e8d1616d7b2e7824bd27445f2beeb2e
                <input type="hidden" name="csrf_token" value="<?= Auth::csrfToken() ?>">
                <div class="mb-3">
                    <label class="form-label">Tên đăng nhập hoặc Email</label>
                    <input type="text" name="username" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Mật khẩu</label>
                    <input type="password" name="password" class="form-control" required>
                </div>
                <button type="submit" class="btn btn-primary w-100">Đăng nhập</button>
            </form>
<<<<<<< HEAD
            <p class="text-center mt-3 mb-0">Chưa có tài khoản? <a href="/nhom3-lap-trinh-web/public/register">Đăng ký</a></p>
=======
            <p class="text-center mt-3 mb-0">Chưa có tài khoản? <a href="<?= $baseUrl ?>/register">Đăng ký</a></p>
>>>>>>> 71d363ac2e8d1616d7b2e7824bd27445f2beeb2e
        </div>
    </div>
</div>
</body>
</html>