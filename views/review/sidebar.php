<!-- Cột phải: PHIM ĐANG CHIẾU -->
<aside class="detail-right-sidebar">
    <h3 class="detail-sidebar-heading">PHIM ĐANG CHIẾU</h3>
    <div class="detail-sidebar-list">
        <?php foreach (array_slice($sidebarMovies ?? [], 0, 3) as $sm): ?>
            <a href="index.php?action=detail&id=<?= (int)$sm['id'] ?>" class="detail-sidebar-card">
                <div class="detail-sidebar-thumb">
                    <img src="<?= htmlspecialchars($sm['poster']) ?>"
                         alt="<?= htmlspecialchars($sm['title']) ?>"
                         loading="lazy">
                    <div class="detail-sidebar-badges">
                        <span class="ds-rating"><span class="material-symbols-outlined mi mi-fill" aria-hidden="true">star</span> <?= htmlspecialchars($sm['rating'] ?? '8.5') ?></span>
                        <span class="ds-age"><?= htmlspecialchars($sm['age_badge'] ?? 'T16') ?></span>
                    </div>
                    <div class="detail-sidebar-hover">
                        <span class="poster-buy-btn">
                            <svg width="18" height="14" viewBox="0 0 24 18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M2 4a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v2.5a2.5 2.5 0 0 0 0 5V14a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2v-2.5a2.5 2.5 0 0 0 0-5V4z"/>
                                <rect x="7" y="6" width="10" height="6" rx="1"/>
                            </svg>
                            <span>Mua vé</span>
                        </span>
                    </div>
                </div>
                <h4 class="detail-sidebar-name"><?= htmlspecialchars($sm['title']) ?></h4>
            </a>
        <?php endforeach; ?>
    </div>
    <div class="detail-sidebar-more-wrap">
        <a href="index.php#movieCategoryTabs" class="detail-sidebar-more-btn">Xem thêm &rsaquo;</a>
    </div>
</aside>
