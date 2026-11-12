<section class="promo-page-section">
    <div class="section-header" style="margin-bottom: 24px;">
        <h2 style="font-size: 1.3rem; color: #ffffff; border-left: 4px solid #f58220; padding-left: 12px; text-transform: uppercase; font-weight: 700;">
            CHƯƠNG TRÌNH KHUYẾN MÃI
        </h2>
    </div>

    <!-- Lưới 4 cột x 2 hàng chỉ bao gồm ảnh và thời gian áp dụng như mẫu -->
    <div class="promo-lotte-grid">
        <?php foreach ($promotions as $promo): ?>
            <a href="index.php?action=promotion_detail&id=<?= $promo['id'] ?>" class="promo-lotte-item" title="<?= htmlspecialchars($promo['title']) ?>">
                <div class="promo-lotte-img">
                    <img src="<?= htmlspecialchars($promo['image']) ?>" alt="<?= htmlspecialchars($promo['title']) ?>">
                </div>
                <div class="promo-lotte-time">
                    <?= htmlspecialchars($promo['time']) ?>
                </div>
            </a>
        <?php endforeach; ?>
    </div>
</section>
