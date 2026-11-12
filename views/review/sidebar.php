<!-- Cột phải: Phim đang chiếu -->
<aside class="review-sidebar">
    <h3 class="sidebar-title">PHIM ĐANG CHIẾU</h3>
    <?php foreach ($sidebarMovies as $sm): ?>
        <a href="index.php?action=detail&id=<?= $sm['id'] ?>" class="sidebar-movie">
            <div class="sidebar-poster">
                <img src="<?= htmlspecialchars($sm['poster']) ?>" alt="<?= htmlspecialchars($sm['title']) ?>">
                <span class="mega-rating"><span class="star">★</span> <?= $sm['rating'] ?></span>
                <span class="mega-age-badge"><?= $sm['age_badge'] ?></span>
                <div class="mega-hover-overlay"><span class="mega-buy-btn">🎟️ Mua vé</span></div>
            </div>
            <h4><?= htmlspecialchars($sm['title']) ?></h4>
        </a>
    <?php endforeach; ?>
    <a href="index.php" class="sidebar-more">Xem thêm ›</a>
</aside>

