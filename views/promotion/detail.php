<div class="review-layout">
    <div class="review-main">
        <a href="index.php?action=promotions" class="review-back">‹ Quay lại danh sách Khuyến Mãi</a>
        <h1 class="review-detail-title"><?= htmlspecialchars($promotion['title']) ?></h1>

        <div class="promo-detail-meta">
            <span class="promo-badge-detail"><?= htmlspecialchars($promotion['badge']) ?></span>
            <span class="promo-time-detail">⏰ <strong>Thời gian áp dụng:</strong> <?= htmlspecialchars($promotion['time']) ?></span>
        </div>

        <div class="promo-detail-img-wrap">
            <img src="<?= htmlspecialchars($promotion['image']) ?>" alt="<?= htmlspecialchars($promotion['title']) ?>" class="promo-detail-img">
        </div>

        <div class="review-content promo-detail-content">
            <div class="promo-summary-box">
                <p><strong><?= htmlspecialchars($promotion['summary']) ?></strong></p>
            </div>
            <div class="promo-body-text">
                <?= nl2br(htmlspecialchars($promotion['content'])) ?>
            </div>

            <div class="promo-cta-box">
                <h3>Sẵn sàng trải nghiệm cùng MOFLIX?</h3>
                <p>Đăng ký thành viên hoặc đặt vé ngay để tận hưởng những đặc quyền xem phim ưu đãi nhất!</p>
                <div class="promo-cta-btns">
                    <a href="index.php" class="btn btn-orange">🎟️ Đặt vé xem phim ngay</a>
                    <?php if (!isset($_SESSION['user'])): ?>
                        <a href="index.php?action=register" class="btn btn-login-orange">Đăng ký thành viên</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Các khuyến mãi khác -->
        <?php if (!empty($otherPromotions)): ?>
            <div class="other-promos-section">
                <h3 class="sidebar-title" style="margin-bottom: 16px;">CÁC KHUYẾN MÃI KHÁC</h3>
                <div class="other-promos-grid">
                    <?php foreach ($otherPromotions as $op): ?>
                        <a href="index.php?action=promotion_detail&id=<?= $op['id'] ?>" class="other-promo-card">
                            <div class="other-promo-thumb">
                                <img src="<?= htmlspecialchars($op['image']) ?>" alt="<?= htmlspecialchars($op['title']) ?>">
                            </div>
                            <div class="other-promo-info">
                                <h4><?= htmlspecialchars($op['title']) ?></h4>
                                <span class="other-promo-time">⏰ <?= htmlspecialchars($op['time']) ?></span>
                            </div>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <!-- Cột phải: Phim đang chiếu -->
    <?php require __DIR__ . '/../review/sidebar.php'; ?>
</div>

