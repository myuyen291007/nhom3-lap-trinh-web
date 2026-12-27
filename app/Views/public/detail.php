<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($post['title']) ?> - Tin Tức Nhóm 3</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="/nhom3-lap-trinh-web/public/css/style.css" rel="stylesheet">
</head>
<body>

<!-- HEADER (Đồng bộ Trang chủ) -->
<header class="site-header sticky-top shadow-sm">
    <div class="container py-2">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
            <a href="/nhom3-lap-trinh-web/public/" class="d-flex align-items-center gap-2 text-decoration-none">
                <span class="bg-primary text-white rounded-3 d-inline-flex align-items-center justify-content-center" style="width:42px;height:42px;">
                    <i class="bi bi-book-half fs-4"></i>
                </span>
                <div>
                    <div class="brand-title">Tin Tức Nhóm 3</div>
                    <div class="brand-slogan">Kết nối tri thức - Lan tỏa thông tin</div>
                </div>
            </a>

            <nav class="d-flex align-items-center gap-1 flex-wrap">
                <a href="/nhom3-lap-trinh-web/public/" class="nav-link nav-link-custom">
                    <i class="bi bi-house-door-fill me-1"></i> Trang chủ
                </a>
                <?php foreach ($categories as $cat): ?>
                    <?php $isActive = ($cat['id'] == ($post['category_id'] ?? 0)); ?>
                    <a href="/nhom3-lap-trinh-web/public/category?slug=<?= urlencode($cat['slug']) ?>"
                       class="nav-link <?= $isActive ? 'nav-pill-active' : 'nav-link-custom' ?>">
                        <i class="bi bi-newspaper me-1"></i> <?= e($cat['name']) ?>
                    </a>
                <?php endforeach; ?>
            </nav>

            <div class="d-flex align-items-center gap-2">
                <form class="position-relative" method="GET" action="/nhom3-lap-trinh-web/public/search">
                    <input class="form-control form-control-sm search-rounded" type="search" name="q" placeholder="Tìm bài viết...">
                    <button class="search-btn-icon" type="submit"><i class="bi bi-search"></i></button>
                </form>
                <a href="/nhom3-lap-trinh-web/public/login" class="btn btn-login-pill text-nowrap">
                    <i class="bi bi-person me-1"></i> Đăng nhập
                </a>
            </div>
        </div>
    </div>
</header>

<!-- NỘI DUNG CHÍNH -->
<main class="container my-4">
    <div class="row g-4">
        <!-- CỘT TRÁI (9 phần) -->
        <div class="col-lg-9">
            <article class="bg-white p-4 p-md-5 rounded-4 shadow-sm">
                <div class="mb-3 d-flex align-items-center justify-content-between flex-wrap gap-2">
                    <a href="/nhom3-lap-trinh-web/public/category?slug=<?= urlencode($post['category_slug'] ?? '') ?>"
                       class="badge bg-primary text-decoration-none px-3 py-2 rounded-pill">
                        <?= e($post['category_name'] ?? 'Chung') ?>
                    </a>
                    <a href="/nhom3-lap-trinh-web/public/" class="text-primary fw-semibold text-decoration-none small">
                        <i class="bi bi-arrow-left"></i> Về trang chủ
                    </a>
                </div>

                <h1 class="fw-bold mb-3" style="color: #0b2c6d;"><?= e($post['title']) ?></h1>

                <div class="news-meta mb-4 pb-3 border-bottom d-flex flex-wrap gap-3">
                    <span><i class="bi bi-person-circle me-1 text-primary"></i> Tác giả: <strong><?= e($post['author_name'] ?? 'Admin') ?></strong></span>
                    <span><i class="bi bi-calendar3 me-1 text-primary"></i> Đăng ngày: <?= date('d/m/Y H:i', strtotime($post['created_at'])) ?></span>
                </div>

                <?php if (!empty($post['thumbnail'])): ?>
                    <img src="<?= e($post['thumbnail']) ?>" alt="<?= e($post['title']) ?>"
                         class="img-fluid rounded-4 mb-4 w-100" style="max-height: 420px; object-fit: cover;">
                <?php endif; ?>

                <?php if (!empty($post['summary'])): ?>
                    <p class="lead fw-semibold text-secondary mb-4" style="font-size: 1.08rem;">
                        <?= e($post['summary']) ?>
                    </p>
                <?php endif; ?>

                <div class="mb-4" style="line-height: 1.85; font-size: 1.02rem; color: #334155;">
                    <?= nl2br(e($post['content'])) ?>
                </div>

                <?php if (!empty($tags)): ?>
                    <div class="border-top pt-3 d-flex align-items-center flex-wrap gap-2">
                        <strong class="text-dark"><i class="bi bi-tags-fill text-primary me-1"></i> Thẻ:</strong>
                        <?php foreach ($tags as $tag): ?>
                            <span class="badge bg-light text-primary border px-3 py-2 rounded-pill">#<?= e($tag['name']) ?></span>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
                <?php $baseUrl = '/nhom3-lap-trinh-web/public'; ?>

<!-- Nút Thích bài viết -->
<div class="d-flex align-items-center gap-3 my-4 pt-3 border-top">
    <form action="<?= $baseUrl ?>/articles/like" method="POST" class="d-inline">
        <input type="hidden" name="article_id" value="<?= (int)$post['id'] ?>">
        <button type="submit" class="btn <?= !empty($isLiked) ? 'btn-danger' : 'btn-outline-danger' ?> rounded-pill px-3">
            <i class="bi <?= !empty($isLiked) ? 'bi-heart-fill' : 'bi-heart' ?> me-1"></i>
            <?= !empty($isLiked) ? 'Đã thích' : 'Thích' ?> (<?= (int)($likeCount ?? 0) ?>)
        </button>
    </form>
    <a href="#comments" class="btn btn-outline-secondary rounded-pill px-3">
        <i class="bi bi-chat-dots me-1"></i>
        Bình luận (<?= count($allComments ?? []) ?>)
    </a>
</div>

<!-- Khu vực Bình luận -->
<section id="comments" class="bg-white p-4 rounded-4 shadow-sm mt-4">
    <h5 class="fw-bold mb-3"><i class="bi bi-chat-left-text me-2 text-primary"></i>Bình luận</h5>

    <?php if (!empty($_SESSION['user']) || !empty($_SESSION['user_id'])): ?>
        <form action="<?= $baseUrl ?>/articles/comment" method="POST" class="mb-4">
            <input type="hidden" name="article_id" value="<?= (int)$post['id'] ?>">
            <textarea name="content" rows="3" class="form-control rounded-3 mb-2" placeholder="Viết bình luận của bạn..." required></textarea>
            <button type="submit" class="btn btn-primary rounded-pill px-4">
                <i class="bi bi-send me-1"></i>Gửi bình luận
            </button>
        </form>
    <?php else: ?>
        <div class="alert alert-light border rounded-3 mb-4">
            Vui lòng <a href="<?= $baseUrl ?>/login" class="fw-semibold">đăng nhập</a> để thích và bình luận bài viết.
        </div>
    <?php endif; ?>

    <!-- Danh sách bình luận cha & con -->
    <?php if (empty($commentsTree)): ?>
        <p class="text-muted fst-italic mb-0">Chưa có bình luận nào. Hãy là người đầu tiên bình luận!</p>
    <?php else: ?>
        <div class="d-flex flex-column gap-3">
            <?php foreach ($commentsTree as $cmt): ?>
                <?php $cmtId = (int)$cmt['id']; ?>
                <div class="bg-light border rounded-3 p-3">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <strong class="text-dark"><?= e($cmt['user_name']) ?></strong>
                        <small class="text-muted"><?= date('d/m/Y H:i', strtotime($cmt['created_at'])) ?></small>
                    </div>
                    <p class="mb-2"><?= nl2br(e($cmt['content'])) ?></p>

                    <?php if (!empty($_SESSION['user']) || !empty($_SESSION['user_id'])): ?>
                        <button class="btn btn-sm btn-link text-decoration-none p-0" type="button"
                                data-bs-toggle="collapse" data-bs-target="#reply-form-<?= $cmtId ?>">
                            <i class="bi bi-reply me-1"></i>Trả lời
                        </button>
                        <div class="collapse mt-2" id="reply-form-<?= $cmtId ?>">
                            <form action="<?= $baseUrl ?>/articles/comment" method="POST">
                                <input type="hidden" name="article_id" value="<?= (int)$post['id'] ?>">
                                <input type="hidden" name="parent_id" value="<?= $cmtId ?>">
                                <textarea name="content" rows="2" class="form-control form-control-sm rounded-3 mb-2"
                                          placeholder="Trả lời <?= e($cmt['user_name']) ?>..." required></textarea>
                                <button type="submit" class="btn btn-sm btn-primary rounded-pill px-3">Gửi trả lời</button>
                            </form>
                        </div>
                    <?php endif; ?>

                    <!-- Các bình luận trả lời (con) -->
                    <?php if (!empty($repliesMap[$cmtId])): ?>
                        <div class="mt-3 ms-4 ps-3 border-start border-primary-subtle d-flex flex-column gap-2">
                            <?php foreach ($repliesMap[$cmtId] as $reply): ?>
                                <div class="bg-white border rounded-3 p-2 px-3">
                                    <div class="d-flex justify-content-between align-items-center mb-1">
                                        <strong class="small text-dark"><?= e($reply['user_name']) ?></strong>
                                        <small class="text-muted" style="font-size: 0.75rem;"><?= date('d/m/Y H:i', strtotime($reply['created_at'])) ?></small>
                                    </div>
                                    <div class="small"><?= nl2br(e($reply['content'])) ?></div>
                                    </div>
                                     <?php endforeach; ?>
                                </div>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </section>
            </article>
        </div>

        <!-- CỘT PHẢI (Sidebar - 3 phần) -->
        <aside class="col-lg-3">
            <div class="sidebar-card">
                <h5 class="sidebar-title"><i class="bi bi-layers-fill text-primary me-2"></i>Danh mục</h5>
                <?php foreach ($categories as $cat): ?>
                    <a href="/nhom3-lap-trinh-web/public/category?slug=<?= urlencode($cat['slug']) ?>" class="cat-item">
                        <span><i class="bi bi-bookmark-fill text-primary me-2"></i><?= e($cat['name']) ?></span>
                        <i class="bi bi-chevron-right text-muted small"></i>
                    </a>
                <?php endforeach; ?>
            </div>
        </aside>
    </div>
</main>

<!-- FOOTER (Đồng bộ Trang chủ) -->
<footer class="site-footer">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div class="d-flex align-items-center gap-2">
                <i class="bi bi-book-half fs-2 text-white"></i>
                <div>
                    <div class="fw-bold fs-5 text-white">Tin Tức Nhóm 3</div>
                    <div class="small text-white-50">Lan tỏa giá trị - Kết nối cộng đồng</div>
                </div>
            </div>
            <div class="small"><i class="bi bi-envelope me-1"></i> contact@hnmu.edu.vn</div>
            <div class="small"><i class="bi bi-geo-alt me-1"></i> Trường Đại học Thủ đô Hà Nội (HNMU)</div>
            <div class="small text-white-50">© 2026 Tin Tức Nhóm 3. All rights reserved.</div>
        </div>
    </div>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>