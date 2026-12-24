<?php $isEdit = !empty($tag['id']); ?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title><?= $isEdit ? 'Sửa' : 'Thêm' ?> thẻ</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5" style="max-width: 500px;">
    <div class="card shadow-sm">
        <div class="card-body p-4">
            <h4 class="mb-3"><?= $isEdit ? 'Sửa thẻ' : 'Thêm thẻ mới' ?></h4>

            <?php if (!empty($error)): ?>
                <div class="alert alert-danger"><?= e($error) ?></div>
            <?php endif; ?>

<<<<<<< HEAD
            <form method="POST" action="/nhom3-lap-trinh-web/public/admin/tags/<?= $isEdit ? 'update' : 'store' ?>">
=======
<<<<<<< HEAD
            <form method="POST" action="//nhom3-lap-trinh-web/public//public/admin/tags/<?= $isEdit ? 'update' : 'store' ?>">
=======
            <form method="POST" action="///nhom3-lap-trinh-web/public//public//public/admin/tags/<?= $isEdit ? 'update' : 'store' ?>">
>>>>>>> c43f56111f4c484b73ce378b24bcf94a7747332f
>>>>>>> 71d363ac2e8d1616d7b2e7824bd27445f2beeb2e
                <input type="hidden" name="csrf_token" value="<?= Auth::csrfToken() ?>">
                <?php if ($isEdit): ?>
                    <input type="hidden" name="id" value="<?= (int) $tag['id'] ?>">
                <?php endif; ?>

                <div class="mb-3">
                    <label class="form-label">Tên thẻ</label>
                    <input type="text" name="name" class="form-control" value="<?= e($tag['name'] ?? '') ?>" required>
                </div>

                <button type="submit" class="btn btn-primary">Lưu thẻ</button>
<<<<<<< HEAD
                <a href="/nhom3-lap-trinh-web/public/admin/tags" class="btn btn-secondary">Hủy</a>
=======
<<<<<<< HEAD
                <a href="//nhom3-lap-trinh-web/public//public/admin/tags" class="btn btn-secondary">Hủy</a>
=======
                <a href="///nhom3-lap-trinh-web/public//public//public/admin/tags" class="btn btn-secondary">Hủy</a>
>>>>>>> c43f56111f4c484b73ce378b24bcf94a7747332f
>>>>>>> 71d363ac2e8d1616d7b2e7824bd27445f2beeb2e
            </form>
        </div>
    </div>
</div>
</body>
</html>