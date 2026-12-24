<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Đăng ký</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5" style="max-width: 450px;">
    <div class="card shadow-sm">
        <div class="card-body p-4">
            <h3 class="text-center mb-4">Đăng ký tài khoản</h3>
            <?php if (!empty($error)): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
<<<<<<< HEAD
            <form method="POST" action="/nhom3-lap-trinh-web/public/register">
=======
            <form method="POST" action="//nhom3-lap-trinh-web/public//public/register">
>>>>>>> 71d363ac2e8d1616d7b2e7824bd27445f2beeb2e
                <input type="hidden" name="csrf_token" value="<?= Auth::csrfToken() ?>">
                <div class="mb-3">
                    <label class="form-label">Họ và tên</label>
                    <input type="text" name="full_name" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Tên đăng nhập</label>
                    <input type="text" name="username" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Mật khẩu (tối thiểu 6 ký tự)</label>
                    <input type="password" name="password" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Nhập lại mật khẩu</label>
                    <input type="password" name="confirm_password" class="form-control" required>
                </div>
                <button type="submit" class="btn btn-success w-100">Đăng ký</button>
            </form>
<<<<<<< HEAD
            <p class="text-center mt-3 mb-0">Đã có tài khoản? <a href="/nhom3-lap-trinh-web/public/login">Đăng nhập</a></p>
=======
            <p class="text-center mt-3 mb-0">Đã có tài khoản? <a href="//nhom3-lap-trinh-web/public//public/login">Đăng nhập</a></p>
>>>>>>> 71d363ac2e8d1616d7b2e7824bd27445f2beeb2e
        </div>
    </div>
</div>
</body>
</html>