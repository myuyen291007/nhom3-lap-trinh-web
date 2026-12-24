<?php $isEdit = !empty($tag['id']); ?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title><?= $isEdit ? 'Sá»­a' : 'ThÃªm' ?> tháº»</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5" style="max-width: 500px;">
    <div class="card shadow-sm">
        <div class="card-body p-4">
            <h4 class="mb-3"><?= $isEdit ? 'Sá»­a tháº»' : 'ThÃªm tháº» má»›i' ?></h4>

            <?php if (!empty($error)): ?>
                <div class="alert alert-danger"><?= e($error) ?></div>
            <?php endif; ?>

            <form method="POST" action="/nhom-3-lap-trinh-web/public/admin/tags/<?= $isEdit ? 'update' : 'store' ?>">
            <form method="POST" action="/nhom3-lap-trinh-web/public/admin/tags/<?= $isEdit ? 'update' : 'store' ?>">
                <input type="hidden" name="csrf_token" value="<?= Auth::csrfToken() ?>">
                <?php if ($isEdit): ?>
                    <input type="hidden" name="id" value="<?= (int) $tag['id'] ?>">
                <?php endif; ?>

                <div class="mb-3">
                    <label class="form-label">TÃªn tháº»</label>
                    <input type="text" name="name" class="form-control" value="<?= e($tag['name'] ?? '') ?>" required>
                </div>

                <button type="submit" class="btn btn-primary">LÆ°u tháº»</button>
                <a href="/nhom-3-lap-trinh-web/public/admin/tags" class="btn btn-secondary">Há»§y</a>
                <a href="/nhom3-lap-trinh-web/public/admin/tags" class="btn btn-secondary">Há»§y</a>
            </form>
        </div>
    </div>
</div>
</body>
</html>
