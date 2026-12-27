<?php
$pageTitle = 'Tìm kiếm' . ($keyword !== '' ? ': ' . $keyword : '');
require __DIR__ . '/../layouts/header.php';
?>
<main class="container my-4">
    <div class="row g-4">
        <div class="col-lg-9">
            <div class="bg-white p-4 rounded-4 shadow-sm mb-4">
                <h4 class="section-title mb-3">Tìm kiếm bài viết</h4>
                <form class="d-flex gap-2" method="GET" action="<?= $baseUrl ?>/search">
                    <input class="form-control rounded-pill px-3" type="search" name="q" value="<?= e($keyword) ?>" placeholder="Nhập từ khóa cần tìm...">
                    <button class="btn btn-login-pill text-nowrap px-4" type="submit">
                        <i class="bi bi-search me-1"></i> Tìm kiếm
                    </button>
                </form>
                <?php if ($keyword !== ''): ?>
                    <div class="small text-muted mt-2">
                        Kết quả tìm kiếm cho từ khóa: <strong class="text-primary">"<?= e($keyword) ?>"</strong> (<?= count($posts) ?> bài viết)
                    </div>
                <?php endif; ?>
            </div>

            <?php if (empty($posts)): ?>
                <div class="bg-white rounded-4 shadow-sm p-5 text-center">
                    <i class="bi bi-search fs-1 text-primary opacity-50 d-block mb-2"></i>
                    <div class="fw-semibold text-dark mb-1">Không tìm thấy bài viết nào phù hợp.</div>
                    <div class="small text-muted">Hãy thử lại với từ khóa ngắn gọn hoặc khác hơn.</div>
                </div>
            <?php else: ?>
                <div class="row g-3">
                    <?php
                    $defaultImgs = [
                        'https://images.unsplash.com/photo-1524995997946-a1c2e315a42f?auto=format&fit=crop&w=600&q=80',
                        'https://images.unsplash.com/photo-1523580494863-6f3031224c94?auto=format&fit=crop&w=600&q=80',
                        'https://images.unsplash.com/photo-1541339907198-e08756dedf3f?auto=format&fit=crop&w=600&q=80'
                    ];
                    foreach ($posts as $idx => $post):
                        $thumb = !empty($post['image'])
                            ? ($baseUrl . '/uploads/' . rawurlencode(basename($post['image'])))
                            : (!empty($post['thumbnail']) ? $post['thumbnail'] : $defaultImgs[$idx % count($defaultImgs)]);
                    ?>
                        <div class="col-md-4">
                            <div class="card news-card h-100">
                                <div class="news-card-img-wrap">
                                    <img src="<?= e($thumb) ?>" alt="<?= e($post['title']) ?>">
                                    <span class="news-card-badge"><?= e($post['category_name'] ?? 'Chung') ?></span>
                                </div>
                                <div class="card-body d-flex flex-column">
                                    <a href="<?= $baseUrl ?>/post?slug=<?= urlencode($post['slug']) ?>" class="news-card-title mb-2">
                                        <?= e($post['title']) ?>
                                    </a>
                                    <div class="news-meta mb-2 d-flex align-items-center gap-3">
                                        <span><i class="bi bi-calendar3 me-1"></i><?= date('d/m/Y', strtotime($post['created_at'])) ?></span>
                                        <span><i class="bi bi-person me-1"></i><?= e($post['author_name'] ?? 'Admin') ?></span>
                                    </div>
                                    <p class="card-text text-muted small mb-0">
                                        <?= e(mb_strimwidth($post['summary'] ?? '', 0, 95, '...')) ?>
                                    </p>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

        <aside class="col-lg-3">
            <div class="sidebar-card">
                <h5 class="sidebar-title"><i class="bi bi-layers-fill text-primary me-2"></i>Danh mục</h5>
                <?php if (!empty($categories)): ?>
                    <?php foreach ($categories as $cat): ?>
                        <a href="<?= $baseUrl ?>/category?slug=<?= urlencode($cat['slug']) ?>" class="cat-item">
                            <span><i class="bi bi-bookmark-fill text-primary me-2"></i><?= e($cat['name']) ?></span>
                            <i class="bi bi-chevron-right text-muted small"></i>
                        </a>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p class="small text-muted mb-0">Chưa có danh mục nào.</p>
                <?php endif; ?>
            </div>
        </aside>
    </div>
</main>
<?php require __DIR__ . '/../layouts/footer.php'; ?>