<?php
$pageTitle = 'Thông báo của bạn';
require __DIR__ . '/../layouts/header.php';
?>
<main class="container my-4" style="max-width: 820px;">
    <div class="bg-white p-4 rounded-4 shadow-sm">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4 pb-2 border-bottom">
            <h4 class="section-title mb-0">
                <i class="bi bi-bell-fill text-primary me-2"></i>Thông báo của bạn
            </h4>
            <?php if (!empty($notifications)): ?>
                <form method="POST" action="<?= $baseUrl ?>/notifications/read-all">
                    <input type="hidden" name="csrf_token" value="<?= e(Auth::csrfToken()) ?>">
                    <button type="submit" class="btn btn-outline-primary btn-sm rounded-pill px-3">
                        <i class="bi bi-check2-all me-1"></i> Đánh dấu tất cả đã đọc
                    </button>
                </form>
            <?php endif; ?>
        </div>

        <?php if (empty($notifications)): ?>
            <div class="text-center py-5 text-muted">
                <i class="bi bi-bell-slash fs-1 text-primary opacity-50 d-block mb-2"></i>
                Bạn chưa có thông báo nào.
            </div>
        <?php else: ?>
            <div class="d-flex flex-column gap-3">
                <?php foreach ($notifications as $noti): ?>
                    <div class="p-3 rounded-3 border d-flex justify-content-between align-items-start gap-3 <?= $noti['is_read'] ? 'bg-white' : 'bg-primary-subtle border-primary-subtle' ?>">
                        <div>
                            <div class="<?= $noti['is_read'] ? 'fw-medium text-dark' : 'fw-bold text-primary' ?> mb-1">
                                <?= e($noti['title']) ?>
                            </div>
                            <?php if (!empty($noti['content'])): ?>
                                <div class="text-secondary small mb-1"><?= e($noti['content']) ?></div>
                            <?php endif; ?>
                            <div class="text-muted" style="font-size: 0.78rem;">
                                <i class="bi bi-clock me-1"></i><?= e($noti['created_at']) ?>
                                <?php if (!empty($noti['link'])): ?>
                                    • <a href="<?= e($noti['link']) ?>" class="text-decoration-none fw-semibold">Xem chi tiết</a>
                                <?php endif; ?>
                            </div>
                        </div>
                        <?php if (!$noti['is_read']): ?>
                            <form method="POST" action="<?= $baseUrl ?>/notifications/read">
                                <input type="hidden" name="csrf_token" value="<?= e(Auth::csrfToken()) ?>">
                                <input type="hidden" name="id" value="<?= (int)$noti['id'] ?>">
                                <button type="submit" class="btn btn-primary btn-sm rounded-pill px-3 text-nowrap">
                                    Đã đọc
                                </button>
                            </form>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</main>
<?php require __DIR__ . '/../layouts/footer.php'; ?>