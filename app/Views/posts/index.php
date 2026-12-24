<?php
$baseUrl = '/nhom3-lap-trinh-web/public';
$currentUserId = (int)($user['id'] ?? $_SESSION['user']['id'] ?? $_SESSION['user_id'] ?? 0);
$currentRole = strtolower(trim((string)($user['role'] ?? $_SESSION['user']['role'] ?? $_SESSION['role'] ?? '')));
$isAdmin = ($currentRole === 'admin');
$csrfToken = htmlspecialchars($_SESSION['csrf_token'] ?? '');

$allPosts = is_array($posts ?? null) ? $posts : [];
$statusFilter = strtolower(trim((string)($_GET['status'] ?? '')));
$allowedStatuses = ['draft', 'pending', 'approved', 'published', 'rejected', 'hidden'];
if (!in_array($statusFilter, $allowedStatuses, true)) {
    $statusFilter = '';
}

$statusCounts = [
    'all'       => count($allPosts),
    'pending'   => 0,
    'approved'  => 0,
    'published' => 0,
    'rejected'  => 0,
    'hidden'    => 0,
    'draft'     => 0,
];
foreach ($allPosts as $p) {
    $st = strtolower((string)($p['status'] ?? 'draft'));
    if (!isset($statusCounts[$st])) {
        $st = 'pending';
    }
    $statusCounts[$st]++;
}

$filteredPosts = $statusFilter === ''
    ? $allPosts
    : array_values(array_filter($allPosts, static function ($p) use ($statusFilter) {
        return strtolower((string)($p['status'] ?? 'draft')) === $statusFilter;
    }));

// Ưu tiên bài "Chờ duyệt" (pending) lên đầu cho admin
if ($isAdmin) {
    usort($filteredPosts, static function ($a, $b) {
        $aPending = (strtolower((string)($a['status'] ?? '')) === 'pending') ? 0 : 1;
        $bPending = (strtolower((string)($b['status'] ?? '')) === 'pending') ? 0 : 1;
        if ($aPending !== $bPending) {
            return $aPending <=> $bPending;
        }
        return ((int)($b['id'] ?? 0)) <=> ((int)($a['id'] ?? 0));
    });
}

$commentsList = is_array($comments ?? null) ? $comments : [];
$pendingCommentsCount = (int)($pendingCommentsCount ?? 0);
if ($pendingCommentsCount === 0 && !empty($commentsList)) {
    foreach ($commentsList as $cm) {
        if (strtolower((string)($cm['status'] ?? '')) === 'pending') {
            $pendingCommentsCount++;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý bài viết - Tin Tức Nhóm 3</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body { background-color: #f4f6fb; font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif; color: #1e293b; }
        .topbar { background: #fff; border-bottom: 1px solid #e5e9f2; padding: 12px 0; }
        .brand-icon { width: 40px; height: 40px; background: #0d6efd; color: #fff; border-radius: 10px; display: inline-flex; align-items: center; justify-content: center; font-size: 1.25rem; }
        .nav-pill-custom { border-radius: 999px; padding: 6px 16px; font-size: 0.9rem; font-weight: 500; color: #334155; text-decoration: none; transition: all 0.2s; }
        .nav-pill-custom:hover { background: #e8f0fe; color: #0d6efd; }
        .nav-pill-custom.active { background: #0d6efd; color: #fff; }
        .card-modern { background: #fff; border: 1px solid #e5e9f2; border-radius: 16px; box-shadow: 0 2px 10px rgba(15, 23, 42, 0.03); }
        .section-title { border-left: 4px solid #0d6efd; padding-left: 12px; font-weight: 700; color: #0f172a; }
        .thumb-img { width: 72px; height: 48px; object-fit: cover; border-radius: 8px; border: 1px solid #e2e8f0; }
        .btn-pill { border-radius: 999px; padding: 6px 18px; font-weight: 500; }
        .row-pending { background-color: #fffbeb; }
        .stat-card { border-radius: 14px; border: 1px solid #e5e9f2; background: #fff; padding: 14px 18px; }
    </style>
</head>
<body>
    <header class="topbar mb-4">
        <div class="container d-flex flex-wrap align-items-center justify-content-between gap-3">
            <a href="<?= $baseUrl ?>/" class="d-flex align-items-center gap-2 text-decoration-none">
                <span class="brand-icon"><i class="bi bi-journal-text"></i></span>
                <div>
                    <div class="fw-bold text-primary lh-1 fs-5">Tin Tức Nhóm 3</div>
                    <small class="text-muted" style="font-size: 0.72rem;">Kết nối tri thức - Lan tỏa thông tin</small>
                </div>
            </a>
            <nav class="d-flex flex-wrap align-items-center gap-2">
                <a href="<?= $baseUrl ?>/" class="nav-pill-custom"><i class="bi bi-house-door me-1"></i>Trang chủ</a>
                <a href="<?= $baseUrl ?>/posts" class="nav-pill-custom active"><i class="bi bi-file-earmark-text me-1"></i>Quản lý bài viết</a>
                <?php if ($isAdmin): ?>
                    <a href="<?= $baseUrl ?>/admin/comments" class="nav-pill-custom">
                        <i class="bi bi-chat-left-text me-1"></i>Quản lý bình luận
                        <?php if ($pendingCommentsCount > 0): ?>
                            <span class="badge rounded-pill bg-warning text-dark ms-1"><?= $pendingCommentsCount ?></span>
                        <?php endif; ?>
                    </a>
                <?php endif; ?>
                <a href="<?= $baseUrl ?>/logout" class="btn btn-primary btn-pill btn-sm ms-1">
                    <i class="bi bi-box-arrow-right me-1"></i>Đăng xuất
                </a>
            </nav>
        </div>
    </header>

    <main class="container pb-5">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
            <div>
                <h4 class="section-title mb-1"><?= $isAdmin ? 'Hàng đợi kiểm duyệt bài viết' : 'Bài viết của tôi' ?></h4>
                <?php if ($isAdmin): ?>
                    <small class="text-muted">Ưu tiên hiển thị các bài viết đang chờ duyệt ở đầu danh sách.</small>
                <?php endif; ?>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <?php if ($isAdmin): ?>
                    <a href="<?= $baseUrl ?>/admin/comments" class="btn btn-outline-primary btn-pill">
                        <i class="bi bi-chat-dots me-1"></i>Kiểm duyệt bình luận
                    </a>
                <?php endif; ?>
                <a href="<?= $baseUrl ?>/posts/create" class="btn btn-primary btn-pill">
                    <i class="bi bi-plus-lg me-1"></i>Viết bài mới
                </a>
            </div>
        </div>

        <?php if (!empty($_SESSION['success'])): ?>
            <div class="alert alert-success alert-dismissible fade show rounded-3 border-0 shadow-sm" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i><?= htmlspecialchars($_SESSION['success']) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php unset($_SESSION['success']); ?>
        <?php endif; ?>

        <?php if (!empty($_SESSION['error'])): ?>
            <div class="alert alert-danger alert-dismissible fade show rounded-3 border-0 shadow-sm" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-2"></i><?= htmlspecialchars($_SESSION['error']) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php unset($_SESSION['error']); ?>
        <?php endif; ?>

        <?php if ($isAdmin): ?>
            <div class="row g-3 mb-4">
                <div class="col-6 col-md-3">
                    <a href="<?= $baseUrl ?>/posts?status=pending" class="text-decoration-none">
                        <div class="stat-card border-warning-subtle">
                            <div class="small text-warning-emphasis fw-semibold">Cần chờ duyệt</div>
                            <div class="fs-4 fw-bold text-dark"><?= $statusCounts['pending'] ?></div>
                        </div>
                    </a>
                </div>
                <div class="col-6 col-md-3">
                    <a href="<?= $baseUrl ?>/posts?status=approved" class="text-decoration-none">
                        <div class="stat-card border-info-subtle">
                            <div class="small text-info-emphasis fw-semibold">Đã duyệt</div>
                            <div class="fs-4 fw-bold text-dark"><?= $statusCounts['approved'] ?></div>
                        </div>
                    </a>
                </div>
                <div class="col-6 col-md-3">
                    <a href="<?= $baseUrl ?>/posts?status=published" class="text-decoration-none">
                        <div class="stat-card border-success-subtle">
                            <div class="small text-success fw-semibold">Đã xuất bản</div>
                            <div class="fs-4 fw-bold text-dark"><?= $statusCounts['published'] ?></div>
                        </div>
                    </a>
                </div>
                <div class="col-6 col-md-3">
                    <a href="<?= $baseUrl ?>/admin/comments" class="text-decoration-none">
                        <div class="stat-card border-primary-subtle">
                            <div class="small text-primary fw-semibold">Bình luận chờ duyệt</div>
                            <div class="fs-4 fw-bold text-dark"><?= $pendingCommentsCount ?></div>
                        </div>
                    </a>
                </div>
            </div>

            <div class="d-flex flex-wrap gap-1 mb-3">
                <?php
                $tabs = [
                    ''          => 'Tất cả (' . $statusCounts['all'] . ')',
                    'pending'   => 'Chờ duyệt (' . $statusCounts['pending'] . ')',
                    'approved'  => 'Đã duyệt (' . $statusCounts['approved'] . ')',
                    'published' => 'Đã xuất bản (' . $statusCounts['published'] . ')',
                    'rejected'  => 'Từ chối (' . $statusCounts['rejected'] . ')',
                    'hidden'    => 'Đã ẩn (' . $statusCounts['hidden'] . ')',
                    'draft'     => 'Bản nháp (' . $statusCounts['draft'] . ')',
                ];
                foreach ($tabs as $key => $label):
                ?>
                    <a href="<?= $baseUrl ?>/posts<?= $key !== '' ? '?status=' . $key : '' ?>"
                       class="btn btn-sm rounded-pill <?= $statusFilter === $key ? 'btn-primary' : 'btn-outline-secondary' ?>">
                        <?= htmlspecialchars($label) ?>
                    </a>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <div class="card-modern overflow-hidden mb-5">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light text-secondary small text-uppercase">
                        <tr>
                            <th class="ps-4" style="width: 60px;">ID</th>
                            <th style="width: 96px;">Ảnh</th>
                            <th>Tiêu đề, Tóm tắt &amp; Tags</th>
                            <th style="width: 145px;">Trạng thái</th>
                            <th class="text-end pe-4" style="width: <?= $isAdmin ? '360px' : '245px' ?>;">Hành động</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($filteredPosts)): ?>
                            <tr>
                                <td colspan="5" class="text-center py-5 text-muted">
                                    <i class="bi bi-inbox fs-1 d-block mb-2 text-primary opacity-50"></i>
                                    <?= $statusFilter === 'pending'
                                        ? 'Hiện không có bài viết nào đang chờ duyệt.'
                                        : 'Chưa có bài viết nào. Bấm <strong>Viết bài mới</strong> để bắt đầu đăng bài!' ?>
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($filteredPosts as $post): ?>
                                <?php
                                    $status = strtolower((string)($post['status'] ?? 'draft'));
                                    $ownerId = (int)($post['author_id'] ?? $post['user_id'] ?? 0);
                                    $isOwner = ($ownerId > 0 && $ownerId === $currentUserId);
                                    $postId = (int)$post['id'];
                                    $authorName = trim((string)($post['author_name'] ?? $post['author'] ?? ''));
                                    $thumb = '';
                                    foreach (['image', 'thumbnail', 'featured_image', 'cover_image', 'image_url'] as $col) {
                                        if (!empty($post[$col])) {
                                            $thumb = basename((string)$post[$col]);
                                            break;
                                        }
                                    }
                                ?>
                                <tr class="<?= ($isAdmin && $status === 'pending') ? 'row-pending' : '' ?>">
                                    <td class="ps-4 fw-semibold text-muted">#<?= $postId ?></td>
                                    <td>
                                        <?php if ($thumb !== ''): ?>
                                            <img src="<?= $baseUrl ?>/uploads/<?= htmlspecialchars($thumb) ?>" alt="Ảnh bài viết" class="thumb-img">
                                        <?php else: ?>
                                            <div class="thumb-img bg-light d-flex align-items-center justify-content-center text-muted">
                                                <i class="bi bi-image"></i>
                                            </div>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if ($isAdmin && $authorName !== ''): ?>
                                            <div class="small text-primary mb-1">
                                                <i class="bi bi-person-fill me-1"></i>Tác giả: <?= htmlspecialchars($authorName) ?>
                                            </div>
                                        <?php endif; ?>
                                        <div class="fw-semibold text-dark"><?= htmlspecialchars($post['title']) ?></div>
                                        <?php if (!empty($post['summary'])): ?>
                                            <div class="small text-muted text-truncate" style="max-width: 440px;">
                                                <?= htmlspecialchars($post['summary']) ?>
                                            </div>
                                        <?php endif; ?>
                                        <?php if (!empty($post['tags'])): ?>
                                            <div class="mt-1 d-flex flex-wrap gap-1">
                                                <?php foreach (array_filter(array_map('trim', explode(',', (string)$post['tags']))) as $tag): ?>
                                                    <span class="badge rounded-pill bg-primary-subtle text-primary border border-primary-subtle fw-normal">
                                                        #<?= htmlspecialchars($tag) ?>
                                                    </span>
                                                <?php endforeach; ?>
                                            </div>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if ($status === 'published'): ?>
                                            <span class="badge rounded-pill bg-success-subtle text-success border border-success-subtle px-3 py-2">Đã xuất bản</span>
                                        <?php elseif ($status === 'approved'): ?>
                                            <span class="badge rounded-pill bg-info-subtle text-info-emphasis border border-info-subtle px-3 py-2">Đã duyệt</span>
                                        <?php elseif ($status === 'hidden'): ?>
                                            <span class="badge rounded-pill bg-dark-subtle text-dark border border-dark-subtle px-3 py-2">Đã ẩn</span>
                                        <?php elseif ($status === 'rejected'): ?>
                                            <span class="badge rounded-pill bg-danger-subtle text-danger border border-danger-subtle px-3 py-2">Từ chối</span>
                                        <?php elseif ($status === 'draft'): ?>
                                            <span class="badge rounded-pill bg-secondary-subtle text-secondary border border-secondary-subtle px-3 py-2">Bản nháp</span>
                                        <?php else: ?>
                                            <span class="badge rounded-pill bg-warning-subtle text-warning-emphasis border border-warning-subtle px-3 py-2">Chờ duyệt</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-end pe-4">
                                        <div class="d-flex flex-wrap gap-1 justify-content-end">
                                            <?php if ($isAdmin): ?>
                                                <form action="<?= $baseUrl ?>/admin/posts/approve" method="POST" class="d-inline">
                                                    <input type="hidden" name="csrf_token" value="<?= $csrfToken ?>">
                                                    <input type="hidden" name="id" value="<?= $postId ?>">
                                                    <button type="submit" class="btn btn-sm btn-success rounded-pill px-2" <?= $status === 'approved' ? 'disabled' : '' ?> title="Duyệt bài">
                                                        <i class="bi bi-check-circle"></i> Duyệt
                                                    </button>
                                                </form>

                                                <form action="<?= $baseUrl ?>/admin/posts/reject" method="POST" class="d-inline">
                                                    <input type="hidden" name="csrf_token" value="<?= $csrfToken ?>">
                                                    <input type="hidden" name="id" value="<?= $postId ?>">
                                                    <button type="submit" class="btn btn-sm btn-danger rounded-pill px-2" <?= $status === 'rejected' ? 'disabled' : '' ?> title="Từ chối">
                                                        <i class="bi bi-x-circle"></i> Từ chối
                                                    </button>
                                                </form>

                                                <form action="<?= $baseUrl ?>/admin/posts/publish" method="POST" class="d-inline">
                                                    <input type="hidden" name="csrf_token" value="<?= $csrfToken ?>">
                                                    <input type="hidden" name="id" value="<?= $postId ?>">
                                                    <button type="submit" class="btn btn-sm btn-primary rounded-pill px-2" <?= $status === 'published' ? 'disabled' : '' ?> title="Xuất bản">
                                                        <i class="bi bi-upload"></i> Xuất bản
                                                    </button>
                                                </form>

                                                <form action="<?= $baseUrl ?>/admin/posts/hide" method="POST" class="d-inline">
                                                    <input type="hidden" name="csrf_token" value="<?= $csrfToken ?>">
                                                    <input type="hidden" name="id" value="<?= $postId ?>">
                                                    <button type="submit" class="btn btn-sm btn-secondary rounded-pill px-2" <?= $status === 'hidden' ? 'disabled' : '' ?> title="Ẩn bài">
                                                        <i class="bi bi-eye-slash"></i> Ẩn
                                                    </button>
                                                </form>
                                            <?php endif; ?>

                                            <?php if ($isOwner): ?>
                                                <?php if ($status === 'draft' || $status === 'rejected'): ?>
                                                    <form action="<?= $baseUrl ?>/posts/submit" method="POST" class="d-inline">
                                                        <input type="hidden" name="csrf_token" value="<?= $csrfToken ?>">
                                                        <input type="hidden" name="id" value="<?= $postId ?>">
                                                        <button type="submit" class="btn btn-sm btn-outline-success rounded-pill px-2">
                                                            <i class="bi bi-send"></i> Gửi
                                                        </button>
                                                    </form>
                                                <?php endif; ?>
                                                <a href="<?= $baseUrl ?>/posts/edit?id=<?= $postId ?>" class="btn btn-sm btn-outline-primary rounded-pill px-2">
                                                    <i class="bi bi-pencil-square"></i> Sửa
                                                </a>
                                                <form action="<?= $baseUrl ?>/posts/delete" method="POST" class="d-inline" onsubmit="return confirm('Bạn có chắc muốn xóa bài viết này?');">
                                                    <input type="hidden" name="csrf_token" value="<?= $csrfToken ?>">
                                                    <input type="hidden" name="id" value="<?= $postId ?>">
                                                    <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-2">
                                                        <i class="bi bi-trash"></i> Xóa
                                                    </button>
                                                </form>
                                            <?php elseif (!$isAdmin): ?>
                                                <span class="text-muted small fst-italic">Chỉ tác giả</span>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <?php if ($isAdmin): ?>
            <section class="card-modern p-4">
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
                    <h5 class="section-title mb-0">Kiểm duyệt bình luận</h5>
                    <a href="<?= $baseUrl ?>/admin/comments" class="btn btn-sm btn-outline-primary rounded-pill px-3">
                        Mở trang quản lý bình luận đầy đủ <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>

                <?php if (empty($commentsList)): ?>
                    <p class="text-muted mb-0">
                        Chưa truyền danh sách bình luận vào view này. Bấm <strong>Mở trang quản lý bình luận đầy đủ</strong> để duyệt, ẩn hoặc xóa bình luận.
                    </p>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light text-secondary small text-uppercase">
                                <tr>
                                    <th style="width: 70px;">ID</th>
                                    <th>Người bình luận &amp; Nội dung</th>
                                    <th style="width: 130px;">Trạng thái</th>
                                    <th class="text-end" style="width: 240px;">Thao tác</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($commentsList as $comment): ?>
                                    <?php
                                        $commentId = (int)($comment['id'] ?? 0);
                                        $commentStatus = strtolower((string)($comment['status'] ?? 'pending'));
                                    ?>
                                    <tr>
                                        <td class="fw-semibold text-muted">#<?= $commentId ?></td>
                                        <td>
                                            <div class="fw-semibold"><?= htmlspecialchars((string)($comment['author_name'] ?? 'Người dùng')) ?></div>
                                            <div class="small text-muted"><?= htmlspecialchars((string)($comment['content'] ?? '')) ?></div>
                                        </td>
                                        <td>
                                            <?php if ($commentStatus === 'hidden'): ?>
                                                <span class="badge rounded-pill bg-secondary-subtle text-secondary border">Đã ẩn</span>
                                            <?php elseif ($commentStatus === 'approved' || $commentStatus === 'published'): ?>
                                                <span class="badge rounded-pill bg-success-subtle text-success border">Hiển thị</span>
                                            <?php else: ?>
                                                <span class="badge rounded-pill bg-warning-subtle text-warning-emphasis border">Chờ duyệt</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-end">
                                            <form action="<?= $baseUrl ?>/admin/comments/toggle" method="POST" class="d-inline">
                                                <input type="hidden" name="csrf_token" value="<?= $csrfToken ?>">
                                                <input type="hidden" name="id" value="<?= $commentId ?>">
                                                <button type="submit" class="btn btn-sm btn-outline-secondary rounded-pill px-2">
                                                    <?= $commentStatus === 'hidden' ? 'Hiện' : 'Ẩn' ?>
                                                </button>
                                            </form>
                                            <form action="<?= $baseUrl ?>/admin/comments/delete" method="POST" class="d-inline" onsubmit="return confirm('Xóa bình luận này?');">
                                                <input type="hidden" name="csrf_token" value="<?= $csrfToken ?>">
                                                <input type="hidden" name="id" value="<?= $commentId ?>">
                                                <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-2">Xóa</button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </section>
        <?php endif; ?>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>