<!-- Thông tin chi tiết bộ phim -->
<div class="movie-detail-card">
    <div class="detail-poster">
        <img src="<?= htmlspecialchars($movie['poster']) ?>" alt="<?= htmlspecialchars($movie['title']) ?>">
    </div>
    <div class="detail-info">
        <span class="genre-badge"><?= htmlspecialchars($movie['age_badge'] ?? (($movie['id'] == 3) ? 'T16' : 'T18')) ?></span>
        <h1><?= htmlspecialchars($movie['title']) ?></h1>
        <ul class="detail-meta">
            <li><strong>Thể loại:</strong> <?= htmlspecialchars($movie['genre_name'] ?? 'Tình Cảm') ?></li>
            <li><strong>Đạo diễn:</strong> <?= htmlspecialchars($movie['director']) ?></li>
            <li><strong>Thời lượng:</strong> <?= (int)$movie['duration'] ?> phút</li>
            <li><strong>Khởi chiếu:</strong> <?= date('d/m/Y', strtotime($movie['release_date'])) ?></li>
        </ul>
        <p class="detail-desc"><?= nl2br(htmlspecialchars($movie['description'])) ?></p>
        <div class="detail-actions">
            <a href="#showtimes" class="detail-btn-buy">
                <svg width="18" height="14" viewBox="0 0 24 18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M2 4a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v2.5a2.5 2.5 0 0 0 0 5V14a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2v-2.5a2.5 2.5 0 0 0 0-5V4z"/>
                    <rect x="7" y="6" width="10" height="6" rx="1"/>
                </svg>
                <span>Mua vé ngay</span>
            </a>
            <a href="#trailer" class="detail-btn-trailer">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M8 5v14l11-7z"/>
                </svg>
                <span>Xem Trailer</span>
            </a>
        </div>
    </div>
</div>

<!-- Khu vực Video Trailer chính thức của bộ phim -->
<?php if (!empty($movie['trailer_embed'])): ?>
<section class="trailer-section" id="trailer">
    <div class="section-header">
        <h2>🎬 Trailer Chính Thức - <?= htmlspecialchars($movie['title']) ?></h2>
        <?php if (!empty($movie['trailer_url'])): ?>
            <a href="<?= htmlspecialchars($movie['trailer_url']) ?>" target="_blank" rel="noopener noreferrer" class="trailer-yt-link">
                Mở trên YouTube ↗
            </a>
        <?php endif; ?>
    </div>
    <div class="trailer-video-wrapper">
        <iframe 
            src="<?= htmlspecialchars($movie['trailer_embed']) ?>?rel=0" 
            title="Trailer <?= htmlspecialchars($movie['title']) ?>"
            frameborder="0" 
            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" 
            allowfullscreen>
        </iframe>
    </div>
</section>
<?php endif; ?>

<!-- Khu vực lựa chọn Rạp & Suất chiếu -->
<section class="showtimes-section" id="showtimes">
    <div class="section-header">
        <h2>📅 Lựa Chọn Suất Chiếu</h2>
        <form action="index.php" method="GET" class="inline-filter">
            <input type="hidden" name="action" value="detail">
            <input type="hidden" name="id" value="<?= $movie['id'] ?>">
            <label>Lọc theo rạp:</label>
            <select name="cinema_id" onchange="this.form.submit()">
                <option value="">-- Tất cả rạp chiếu --</option>
                <?php foreach ($cinemas as $c): ?>
                    <option value="<?= $c['id'] ?>" <?= ($cinemaFilter == $c['id']) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($c['name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </form>
    </div>

    <?php if (empty($groupedShowtimes)): ?>
        <div class="empty-state">
            <p>Hiện chưa có suất chiếu nào cho rạp đã chọn.</p>
        </div>
    <?php else: ?>
        <?php foreach ($groupedShowtimes as $cinemaGroup): ?>
            <div class="cinema-box">
                <div class="cinema-header">
                    <h3>🏢 <?= htmlspecialchars($cinemaGroup['cinema_name']) ?></h3>
                    <p>📍 <?= htmlspecialchars($cinemaGroup['cinema_address']) ?></p>
                </div>
                <div class="showtime-list">
                    <?php foreach ($cinemaGroup['items'] as $st): ?>
                        <a href="index.php?action=seats&showtime_id=<?= $st['id'] ?>" class="showtime-btn">
                            <span class="st-time"><?= substr($st['show_time'], 0, 5) ?></span>
                            <span class="st-date"><?= date('d/m/Y', strtotime($st['show_date'])) ?></span>
                            <span class="st-room"><?= htmlspecialchars($st['room_name']) ?></span>
                            <span class="st-price"><?= number_format($st['price'], 0, ',', '.') ?>đ</span>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</section>

