<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Thá»‘ng kÃª & TÃ¬m kiáº¿m (TV5)</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Thá»‘ng kÃª há»‡ thá»‘ng (TV5)</h2>
        <a href="/nhom-3-lap-trinh-web/public/admin/users" class="btn btn-secondary">Vá» Quáº£n lÃ½ tÃ i khoáº£n</a>
        <a href="/nhom3-lap-trinh-web/public/admin/users" class="btn btn-secondary">Vá» Quáº£n lÃ½ tÃ i khoáº£n</a>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card text-bg-primary shadow-sm">
                <div class="card-body">
                    <h6 class="card-title">NgÆ°á»i dÃ¹ng</h6>
                    <h3><?= (int)$stats['users'] ?></h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-bg-success shadow-sm">
                <div class="card-body">
                    <h6 class="card-title">Danh má»¥c</h6>
                    <h3><?= (int)$stats['categories'] ?></h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-bg-warning shadow-sm">
                <div class="card-body">
                    <h6 class="card-title">BÃ i viáº¿t</h6>
                    <h3><?= (int)$stats['articles'] ?></h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-bg-info shadow-sm">
                <div class="card-body">
                    <h6 class="card-title">BÃ¬nh luáº­n</h6>
                    <h3><?= (int)$stats['comments'] ?></h3>
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <h5 class="mb-3">TÃ¬m kiáº¿m bÃ i viáº¿t</h5>
            <form method="GET" action="/nhom-3-lap-trinh-web/public/admin/dashboard" class="d-flex gap-2 mb-3">
            <form method="GET" action="/nhom3-lap-trinh-web/public/admin/dashboard" class="d-flex gap-2 mb-3">
                <input type="text" name="q" class="form-control" placeholder="Nháº­p tiÃªu Ä‘á» bÃ i viáº¿t..." value="<?= e($keyword) ?>">
                <button type="submit" class="btn btn-primary">TÃ¬m</button>
            </form>

            <?php if ($keyword !== ''): ?>
                <?php if (empty($results)): ?>
                    <p class="text-muted mb-0">KhÃ´ng tÃ¬m tháº¥y bÃ i viáº¿t nÃ o cho tá»« khÃ³a "<strong><?= e($keyword) ?></strong>".</p>
                <?php else: ?>
                    <table class="table table-bordered table-hover mb-0">
                        <thead>
                            <tr><th>ID</th><th>TiÃªu Ä‘á»</th><th>Tráº¡ng thÃ¡i</th><th>NgÃ y táº¡o</th></tr>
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
