<div class="review-layout">
    <div class="review-main">
        <a href="index.php?action=reviews" class="review-back">‹ Quay lại Bình luận phim</a>
        <h1 class="review-detail-title"><?= htmlspecialchars($review['title']) ?></h1>
        <?php
        $rid = (int)$review['id'];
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
            <span class="review-views"><span class="material-symbols-outlined mi" aria-hidden="true">visibility</span> <?= number_format($review['views'], 0, ',', '.') ?></span>
            <span class="review-genre-tag"><?= htmlspecialchars($review['genre']) ?></span>
        </div>

        <?php if (!empty($review['content_blocks'])): ?>
            <div class="review-content review-custom-article">
                <?php foreach ($review['content_blocks'] as $block): ?>
                    <?php if ($block['type'] === 'text'): ?>
                        <p class="review-text-para"><?= nl2br(htmlspecialchars($block['content'])) ?></p>
                    <?php elseif ($block['type'] === 'image'): ?>
                        <figure class="review-article-img-wrap">
                            <img src="<?= htmlspecialchars($block['src']) ?>" alt="<?= htmlspecialchars($block['caption'] ?? '') ?>" class="review-article-img" loading="lazy">
                            <?php if (!empty($block['caption'])): ?>
                                <figcaption class="review-img-caption"><?= htmlspecialchars($block['caption']) ?></figcaption>
                            <?php endif; ?>
                        </figure>
                    <?php endif; ?>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <img src="<?= str_replace('480/300', '960/520', $review['thumb']) ?>" alt="" class="review-detail-img">

            <div class="review-content">
                <p><strong><?= htmlspecialchars($review['excerpt']) ?></strong></p>
                <p>Về mặt kịch bản, phim xây dựng mạch truyện rõ ràng, nhịp độ hợp lý và biết cách giữ chân khán giả đến những phút cuối cùng. Các nhân vật chính đều có động cơ và hành trình phát triển thuyết phục.</p>
                <p>Phần hình ảnh và âm thanh là điểm cộng lớn, đặc biệt khi thưởng thức tại rạp với màn hình lớn và hệ thống âm thanh vòm. Nhiều phân cảnh được đầu tư công phu, mang lại trải nghiệm đáng giá từng đồng vé.</p>
                <p>Tổng kết, đây là một tác phẩm đáng xem trong mùa phim năm nay. Hãy đặt vé ngay tại MOFLIX để không bỏ lỡ!</p>
            </div>
        <?php endif; ?>

        <!-- BÌNH LUẬN PHIM KHÁC (4 phim hàng ngang) -->
        <?php if (!empty($otherReviews)): ?>
            <section class="other-reviews-section">
                <h3 class="other-reviews-title">BÌNH LUẬN PHIM KHÁC</h3>
                <div class="other-reviews-grid">
                    <?php foreach ($otherReviews as $or): ?>
                        <article class="other-review-card">
                            <a href="index.php?action=review_detail&id=<?= $or['id'] ?>" class="other-review-thumb">
                                <img src="<?= htmlspecialchars($or['thumb']) ?>" alt="<?= htmlspecialchars($or['title']) ?>" loading="lazy">
                                <span class="other-review-genre"><?= htmlspecialchars($or['genre']) ?></span>
                            </a>
                            <div class="other-review-info">
                                <h4 class="other-review-item-title">
                                    <a href="index.php?action=review_detail&id=<?= $or['id'] ?>" title="<?= htmlspecialchars($or['title']) ?>">
                                        <?= htmlspecialchars($or['title']) ?>
                                    </a>
                                </h4>
                                <div class="other-review-meta">
                                    <span><span class="material-symbols-outlined mi" aria-hidden="true">visibility</span> <?= number_format($or['views'], 0, ',', '.') ?></span>
                                    <span><span class="material-symbols-outlined mi" aria-hidden="true">thumb_up</span> <?= $or['likes'] ?></span>
                                </div>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            </section>
        <?php endif; ?>
    </div>

    <?php require __DIR__ . '/sidebar.php'; ?>
</div>
