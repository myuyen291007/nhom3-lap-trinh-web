<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title><?= $user ? 'Sửa' : 'Thêm' ?> tài khoản</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5" style="max-width: 550px;">
    <div class="card shadow-sm">
        <div class="card-body p-4">
            <h3 class="mb-3"><?= $user ? 'Sửa' : 'Thêm' ?> tài khoản</h3>
<<<<<<< HEAD
            <form method="POST" action="/nhom3-lap-trinh-web/public/admin/users/<?= $user ? 'update' : 'store' ?>">
=======
            <form method="POST" action="//nhom3-lap-trinh-web/public//public/admin/users/<?= $user ? 'update' : 'store' ?>">
>>>>>>> 71d363ac2e8d1616d7b2e7824bd27445f2beeb2e
                <input type="hidden" name="csrf_token" value="<?= Auth::csrfToken() ?>">
                <?php if ($user): ?><input type="hidden" name="id" value="<?= $user['id'] ?>"><?php endif; ?>
                <div class="mb-3">
                    <label class="form-label">Họ và tên</label>
                    <input type="text" name="full_name" class="form-control" value="<?= e($user['full_name'] ?? '') ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Username</label>
                    <input type="text" name="username" class="form-control" value="<?= e($user['username'] ?? '') ?>" <?= $user ? 'disabled' : 'required' ?>>
                </div>
                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" value="<?= e($user['email'] ?? '') ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Mật khẩu <?= $user ? '(bỏ trống nếu không đổi)' : '' ?></label>
                    <input type="password" name="password" class="form-control" <?= $user ? '' : 'required' ?>>
                </div>
                <div class="mb-3">
                    <label class="form-label">Phân quyền</label>
                    <select name="role" class="form-select">
                        <?php foreach (['user', 'author', 'editor', 'admin'] as $r): ?>
                            <option value="<?= $r ?>" <?= ($user['role'] ?? 'user') === $r ? 'selected' : '' ?>><?= $r ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-check mb-3">
                    <input type="checkbox" name="is_active" class="form-check-input" id="active" <?= ($user['is_active'] ?? 1) ? 'checked' : '' ?>>
                    <label class="form-check-label" for="active">Tài khoản đang hoạt động</label>
                </div>
                <button type="submit" class="btn btn-primary">Lưu lại</button>
<<<<<<< HEAD
                <a href="/nhom3-lap-trinh-web/public/admin/users" class="btn btn-secondary">Hủy</a>
=======
                <a href="//nhom3-lap-trinh-web/public//public/admin/users" class="btn btn-secondary">Hủy</a>
>>>>>>> 71d363ac2e8d1616d7b2e7824bd27445f2beeb2e
            </form>
        </div>
    </div>
</div>
</body>
</html>