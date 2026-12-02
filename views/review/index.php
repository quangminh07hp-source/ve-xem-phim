<div class="review-layout">
    <!-- Cột trái: Danh sách bình luận phim -->
    <div class="review-main">
        <div class="review-head">
            <h1 class="review-page-title">BÌNH LUẬN PHIM</h1>

            <form action="index.php" method="GET" class="review-filter">
                <input type="hidden" name="action" value="reviews">
                <select name="type" onchange="this.form.submit()">
                    <option value="" <?= $type === '' ? 'selected' : '' ?>>Tất Cả</option>
                    <option value="review" <?= $type === 'review' ? 'selected' : '' ?>>Review</option>
                    <option value="preview" <?= $type === 'preview' ? 'selected' : '' ?>>Preview</option>
                </select>
                <select name="status" onchange="this.form.submit()">
                    <option value="" <?= $status === '' ? 'selected' : '' ?>>Đang Chiếu / Sắp Chiếu</option>
                    <option value="now_showing" <?= $status === 'now_showing' ? 'selected' : '' ?>>Đang Chiếu</option>
                    <option value="coming_soon" <?= $status === 'coming_soon' ? 'selected' : '' ?>>Sắp Chiếu</option>
                </select>
                <select name="sort" onchange="this.form.submit()">
                    <option value="newest" <?= $sort === 'newest' ? 'selected' : '' ?>>Mới Nhất</option>
                    <option value="most_viewed" <?= $sort === 'most_viewed' ? 'selected' : '' ?>>Xem Nhiều Nhất</option>
                    <option value="best_rated" <?= $sort === 'best_rated' ? 'selected' : '' ?>>Đánh Giá Tốt Nhất</option>
                </select>
            </form>
        </div>

        <?php if (empty($reviews)): ?>
            <div class="empty-state"><p>Chưa có bài bình luận nào phù hợp.</p></div>
        <?php else: ?>
            <div class="review-list">
                <?php foreach ($reviews as $r): ?>
                    <article class="review-item">
                        <a href="index.php?action=review_detail&id=<?= $r['id'] ?>" class="review-thumb">
                            <img src="<?= $r['thumb'] ?>" alt="<?= htmlspecialchars($r['title']) ?>">
                        </a>
                        <div class="review-body">
                            <a href="index.php?action=review_detail&id=<?= $r['id'] ?>" class="review-title">
                                <?= htmlspecialchars($r['title']) ?>
                            </a>
                            <?php
                            $rid = (int)$r['id'];
                            $likeCount = (int)($likeStats['counts'][$rid] ?? 0);
                            $isLiked = !empty($likeStats['liked_ids'][$rid]);
                            ?>
                            <div class="review-meta">
                                <button type="button"
                                        class="review-like-btn <?= $isLiked ? 'is-liked' : '' ?>"
                                        data-review-id="<?= $rid ?>"
                                        <?= !empty($isAdminViewer) ? 'disabled data-readonly="1" title="Chỉ xem (tài khoản quản trị không được ấn thích)"' : '' ?>>
                                    <span class="material-symbols-outlined mi" aria-hidden="true">thumb_up</span> Thích <span class="like-count" <?= $likeCount > 0 ? '' : 'style="display:none;"' ?>><?= $likeCount > 0 ? $likeCount : '' ?></span>
                                </button>
                                <span class="review-views"><span class="material-symbols-outlined mi" aria-hidden="true">visibility</span> <?= number_format($r['views'], 0, ',', '.') ?></span>
                                <span class="review-views" style="color: #f59e0b; font-weight: 600;"><span class="material-symbols-outlined mi mi-fill" aria-hidden="true">star</span> <?= htmlspecialchars($r['rating']) ?></span>
                            </div>
                            <p class="review-excerpt"><?= htmlspecialchars($r['excerpt']) ?></p>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <!-- Phân trang -->
        <?php if ($totalPages > 1): ?>
            <?php
            $fq = '';
            if ($type !== '') $fq .= '&type=' . urlencode($type);
            if ($status !== '') $fq .= '&status=' . urlencode($status);
            if ($sort !== 'newest') $fq .= '&sort=' . urlencode($sort);
            ?>
            <nav class="review-pagination">
                <?php if ($page > 1): ?>
                    <a href="index.php?action=reviews&page=<?= $page - 1 ?><?= $fq ?>" class="page-btn">‹</a>
                <?php endif; ?>
                <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                    <a href="index.php?action=reviews&page=<?= $i ?><?= $fq ?>" class="page-btn <?= $i === $page ? 'active' : '' ?>"><?= $i ?></a>
                <?php endfor; ?>
                <?php if ($page < $totalPages): ?>
                    <a href="index.php?action=reviews&page=<?= $page + 1 ?><?= $fq ?>" class="page-btn">›</a>
                <?php endif; ?>
            </nav>
        <?php endif; ?>
    </div>

    <?php require __DIR__ . '/sidebar.php'; ?>
</div>

