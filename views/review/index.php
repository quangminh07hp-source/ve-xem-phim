<div class="review-layout">
    <!-- Cột trái: Danh sách bình luận phim -->
    <div class="review-main">
        <div class="review-head">
            <h1 class="review-page-title">BÌNH LUẬN PHIM</h1>

            <form action="index.php" method="GET" class="review-filter">
                <input type="hidden" name="action" value="reviews">
                <select name="genre" onchange="this.form.submit()">
                    <option value="">Thể loại</option>
                    <?php foreach ($genres as $g): ?>
                        <option value="<?= htmlspecialchars($g['name']) ?>" <?= $genre === $g['name'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($g['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </form>
        </div>

        <?php if (empty($reviews)): ?>
            <div class="empty-state"><p>Chưa có bài bình luận nào cho thể loại này.</p></div>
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
                            <div class="review-meta">
                                <button type="button" class="review-like-btn">👍 Thích <span><?= $r['likes'] ?></span></button>
                                <span class="review-views">👁 <?= number_format($r['views'], 0, ',', '.') ?></span>
                                <span class="review-genre-tag"><?= htmlspecialchars($r['genre']) ?></span>
                            </div>
                            <p class="review-excerpt"><?= htmlspecialchars($r['excerpt']) ?></p>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <!-- Phân trang -->
        <?php if ($totalPages > 1): ?>
            <?php $gq = $genre !== '' ? '&genre=' . urlencode($genre) : ''; ?>
            <nav class="review-pagination">
                <?php if ($page > 1): ?>
                    <a href="index.php?action=reviews&page=<?= $page - 1 ?><?= $gq ?>" class="page-btn">‹</a>
                <?php endif; ?>
                <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                    <a href="index.php?action=reviews&page=<?= $i ?><?= $gq ?>" class="page-btn <?= $i === $page ? 'active' : '' ?>"><?= $i ?></a>
                <?php endfor; ?>
                <?php if ($page < $totalPages): ?>
                    <a href="index.php?action=reviews&page=<?= $page + 1 ?><?= $gq ?>" class="page-btn">›</a>
                <?php endif; ?>
            </nav>
        <?php endif; ?>
    </div>

    <?php require __DIR__ . '/sidebar.php'; ?>
</div>

