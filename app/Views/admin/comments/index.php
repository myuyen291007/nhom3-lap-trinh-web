<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Kiá»ƒm duyá»‡t bÃ¬nh luáº­n</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Kiá»ƒm duyá»‡t bÃ¬nh luáº­n (TV4)</h3>
        <a href="/nhom-3-lap-trinh-web/public/" class="btn btn-secondary btn-sm">Trang chá»§</a>
        <a href="/nhom3-lap-trinh-web/public/" class="btn btn-secondary btn-sm">Trang chá»§</a>
    </div>

    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <h5 class="card-title mb-3">Gá»­i bÃ¬nh luáº­n</h5>
            <form method="POST" action="/nhom-3-lap-trinh-web/public/comments/store" class="row g-2">
            <form method="POST" action="/nhom3-lap-trinh-web/public/comments/store" class="row g-2">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                <div class="col-md-2">
                    <input type="number" name="article_id" class="form-control" placeholder="ID bÃ i viáº¿t" required>
                </div>
                <div class="col-md-8">
                    <input type="text" name="content" class="form-control" placeholder="Nháº­p ná»™i dung bÃ¬nh luáº­n..." required>
                </div>
                <div class="col-md-2 d-grid">
                    <button type="submit" class="btn btn-primary">Gá»­i</button>
                </div>
            </form>
        </div>
    </div>

    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <h5 class="card-title mb-3">Kiá»ƒm duyá»‡t bÃ i viáº¿t</h5>
            <table class="table table-bordered table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>TiÃªu Ä‘á»</th>
                        <th>Tráº¡ng thÃ¡i</th>
                        <th style="width: 260px;">HÃ nh Ä‘á»™ng</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($articles as $article): ?>
                    <tr>
                        <td><?= (int)$article['id'] ?></td>
                        <td><?= htmlspecialchars($article['title'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($article['status'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td>
                            <form method="POST" action="/nhom-3-lap-trinh-web/public/admin/articles/moderate" class="d-flex gap-1 flex-wrap">
                            <form method="POST" action="/nhom3-lap-trinh-web/public/admin/articles/moderate" class="d-flex gap-1 flex-wrap">
                                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                                <input type="hidden" name="article_id" value="<?= (int)$article['id'] ?>">
                                <button name="action" value="approve" class="btn btn-success btn-sm">Duyá»‡t</button>
                                <button name="action" value="reject" class="btn btn-danger btn-sm">Tá»« chá»‘i</button>
                                <button name="action" value="publish" class="btn btn-primary btn-sm">Xuáº¥t báº£n</button>
                                <button name="action" value="hide" class="btn btn-secondary btn-sm">áº¨n</button>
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
                        <th>BÃ i viáº¿t</th>
                        <th>NgÆ°á»i gá»­i</th>
                        <th>Ná»™i dung</th>
                        <th>Tráº¡ng thÃ¡i</th>
                        <th style="width: 210px;">HÃ nh Ä‘á»™ng</th>
                    </tr>
                </thead>
                <tbody>
                <?php if (empty($comments)): ?>
                    <tr><td colspan="6" class="text-center text-muted">ChÆ°a cÃ³ bÃ¬nh luáº­n nÃ o.</td></tr>
                <?php else: ?>
                    <?php foreach ($comments as $c): ?>
                    <tr>
                        <td><?= (int)$c['id'] ?></td>
                        <td><?= e($c['article_title']) ?></td>
                        <td><?= e($c['full_name']) ?></td>
                        <td><?= e($c['content']) ?></td>
                        <td>
                            <?php if ($c['status'] === 'approved'): ?>
                                <span class="badge bg-success">ÄÃ£ duyá»‡t</span>
                            <?php elseif ($c['status'] === 'hidden'): ?>
                                <span class="badge bg-secondary">ÄÃ£ áº©n</span>
                            <?php else: ?>
                                <span class="badge bg-warning text-dark">Chá» duyá»‡t</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <form method="POST" action="/nhom-3-lap-trinh-web/public/admin/comments/status" class="d-inline">
                            <form method="POST" action="/nhom3-lap-trinh-web/public/admin/comments/status" class="d-inline">
                                <input type="hidden" name="csrf_token" value="<?= Auth::csrfToken() ?>">
                                <input type="hidden" name="id" value="<?= (int)$c['id'] ?>">
                                <input type="hidden" name="status" value="approved">
                                <button class="btn btn-success btn-sm">Duyá»‡t</button>
                            </form>
                            <form method="POST" action="/nhom-3-lap-trinh-web/public/admin/comments/status" class="d-inline">
                            <form method="POST" action="/nhom3-lap-trinh-web/public/admin/comments/status" class="d-inline">
                                <input type="hidden" name="csrf_token" value="<?= Auth::csrfToken() ?>">
                                <input type="hidden" name="id" value="<?= (int)$c['id'] ?>">
                                <input type="hidden" name="status" value="hidden">
                                <button class="btn btn-warning btn-sm">áº¨n</button>
                            </form>
                            <form method="POST" action="/nhom-3-lap-trinh-web/public/admin/comments/delete" class="d-inline"
                            <form method="POST" action="/nhom3-lap-trinh-web/public/admin/comments/delete" class="d-inline"
                                  onsubmit="return confirm('XÃ³a bÃ¬nh luáº­n nÃ y?');">
                                <input type="hidden" name="csrf_token" value="<?= Auth::csrfToken() ?>">
                                <input type="hidden" name="id" value="<?= (int)$c['id'] ?>">
                                <button class="btn btn-danger btn-sm">XÃ³a</button>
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
