<?php
$ytId = '';
if (!empty($movie['trailer_embed']) && preg_match('/embed\/([a-zA-Z0-9_-]+)/', $movie['trailer_embed'], $mYt)) {
    $ytId = $mYt[1];
}
$heroBackdrop = $ytId
    ? "https://img.youtube.com/vi/{$ytId}/maxresdefault.jpg"
    : htmlspecialchars($movie['poster']);
$heroFallback = $ytId
    ? "https://img.youtube.com/vi/{$ytId}/hqdefault.jpg"
    : htmlspecialchars($movie['poster']);
?>

<!-- Banner Hero đầu trang với 2 khoảng đen 2 bên & nút Play tròn trắng (giống GalaxyCine) -->
<section class="detail-hero-banner">
    <div class="detail-hero-media">
        <img src="<?= $heroBackdrop ?>"
             alt="<?= htmlspecialchars($movie['title']) ?>"
             class="detail-hero-img"
             onerror="if(!this.dataset.step){this.dataset.step=1;this.src='<?= $heroFallback ?>';}else if(this.dataset.step==1){this.dataset.step=2;this.src='<?= htmlspecialchars($movie['poster']) ?>';}">
        <div class="detail-hero-vignette"></div>
        <?php if (!empty($movie['trailer_embed'])): ?>
            <button type="button" class="detail-hero-play-btn" id="openHeroTrailerBtn" title="Xem Official Trailer">
                <svg width="26" height="26" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M8 5v14l11-7z"/>
                </svg>
            </button>
        <?php endif; ?>
    </div>
</section>

<!-- Modal phát Video Trailer YouTube khi bấm nút tròn trắng -->
<?php if (!empty($movie['trailer_embed'])): ?>
<div class="trailer-modal" id="trailerModal" style="display:none;" aria-hidden="true">
    <div class="trailer-modal-backdrop" id="trailerModalBackdrop"></div>
    <div class="trailer-modal-dialog">
        <button type="button" class="trailer-modal-close" id="closeTrailerModalBtn" title="Đóng">&times;</button>
        <div class="trailer-modal-video">
            <iframe id="trailerModalIframe"
                    src=""
                    data-src="<?= htmlspecialchars($movie['trailer_embed']) ?>?autoplay=1&rel=0"
                    title="Official Trailer <?= htmlspecialchars($movie['title']) ?>"
                    frameborder="0"
                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                    allowfullscreen></iframe>
        </div>
    </div>
</div>
<?php endif; ?>

<!-- Bố cục 2 cột: Trái (Thông tin phim + Suất chiếu), Phải (Phim đang chiếu 3 phim ngẫu nhiên) -->
<div class="detail-two-col">
    <div class="detail-left-col">
        <!-- Thông tin chi tiết bộ phim (bỏ viền bao quanh) -->
        <div class="movie-detail-card detail-card-clean">
    <div class="detail-poster">
        <img src="<?= htmlspecialchars($movie['poster']) ?>" alt="<?= htmlspecialchars($movie['title']) ?>">
    </div>
    <div class="detail-info">
        <div class="detail-title-row">
            <h1><?= htmlspecialchars($movie['title']) ?></h1>
            <span class="detail-age-badge"><?= htmlspecialchars($movie['age_badge'] ?? 'T18') ?></span>
        </div>

        <div class="detail-time-row">
            <span class="detail-time-item">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#f58220" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/>
                </svg>
                <span><?= (int)$movie['duration'] ?> Phút</span>
            </span>
            <span class="detail-time-item">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#f58220" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/>
                </svg>
                <span><?= date('d/m/Y', strtotime($movie['release_date'])) ?></span>
            </span>
        </div>

        <div class="detail-rating-row">
            <span class="detail-rating-star"><span class="material-symbols-outlined mi mi-fill" aria-hidden="true">star</span></span>
            <span class="detail-rating-score"><?= htmlspecialchars($movie['rating'] ?? '8.5') ?></span>
            <span class="detail-rating-votes">(<?= (int)($movie['votes'] ?? 150) ?> votes)</span>
        </div>

        <ul class="detail-meta">
            <?php if (!empty($movie['country'])): ?>
                <li class="detail-meta-plain">
                    <strong>Quốc gia:</strong>
                    <span class="detail-plain-val"><?= htmlspecialchars($movie['country']) ?></span>
                </li>
            <?php endif; ?>
            <?php if (!empty($movie['producer'])): ?>
                <li class="detail-meta-plain">
                    <strong>Nhà sản xuất:</strong>
                    <span class="detail-plain-val"><?= htmlspecialchars($movie['producer']) ?></span>
                </li>
            <?php endif; ?>
            <li>
                <strong>Thể loại:</strong>
                <span class="detail-meta-pills">
                    <?php
                    $gList = $movie['genres_list'] ?? [['id' => (int)($movie['genre_id'] ?? 0), 'name' => $movie['genre_name'] ?? 'Tình Cảm']];
                    foreach ($gList as $gItem):
                    ?>
                        <a href="index.php?genre_id=<?= (int)$gItem['id'] ?>" class="detail-meta-pill"><?= htmlspecialchars($gItem['name']) ?></a>
                    <?php endforeach; ?>
                </span>
            </li>
            <li>
                <strong>Đạo diễn:</strong>
                <span class="detail-meta-pills">
                    <?php
                    $directors = array_filter(array_map('trim', preg_split('/\s*(?:,|&)\s*/', (string)($movie['director'] ?? ''))));
                    foreach ($directors as $dir):
                    ?>
                        <span class="detail-meta-pill"><?= htmlspecialchars($dir) ?></span>
                    <?php endforeach; ?>
                </span>
            </li>
            <?php if (!empty($movie['actors'])): ?>
                <li>
                    <strong>Diễn viên:</strong>
                    <span class="detail-meta-pills">
                        <?php
                        $actorsList = array_filter(array_map('trim', explode(',', (string)$movie['actors'])));
                        foreach ($actorsList as $actor):
                        ?>
                            <span class="detail-meta-pill"><?= htmlspecialchars($actor) ?></span>
                        <?php endforeach; ?>
                    </span>
                </li>
            <?php endif; ?>
        </ul>
    </div>
</div>

<?php
$detectRegion = function ($addr) {
    $addr = (string)$addr;
    if (stripos($addr, 'Hồ Chí Minh') !== false || stripos($addr, 'TP.HCM') !== false || stripos($addr, 'TP. HCM') !== false) return 'TP. Hồ Chí Minh';
    if (stripos($addr, 'Hà Nội') !== false) return 'Hà Nội';
    if (stripos($addr, 'Đà Nẵng') !== false) return 'Đà Nẵng';
    if (stripos($addr, 'Hải Phòng') !== false) return 'Hải Phòng';
    if (stripos($addr, 'Cần Thơ') !== false) return 'Cần Thơ';
    if (stripos($addr, 'Quảng Ninh') !== false) return 'Quảng Ninh';
    $parts = array_filter(array_map('trim', explode(',', $addr)));
    return $parts ? end($parts) : 'Khác';
};

$dayNames = [
    0 => 'Chủ Nhật', 1 => 'Thứ Hai', 2 => 'Thứ Ba', 3 => 'Thứ Tư',
    4 => 'Thứ Năm', 5 => 'Thứ Sáu', 6 => 'Thứ Bảy'
];
$todayStr = date('Y-m-d');
$dateList = [];
for ($i = 0; $i < 6; $i++) {
    $ts = strtotime("+$i days", strtotime($todayStr));
    $dateList[] = date('Y-m-d', $ts);
}
$activeDate = $todayStr;

$regionsList = [];
foreach ($cinemas as $c) {
    $reg = $detectRegion($c['address'] ?? '');
    $regionsList[$reg] = true;
}
$regionsList = array_keys($regionsList);
?>

<!-- Khu vực Lịch Chiếu -->
<section class="showtimes-section" id="showtimes">
    <h2 class="schedule-heading">Lịch Chiếu</h2>

    <div class="schedule-filter-bar">
        <div class="schedule-date-tabs" id="scheduleDateTabs">
            <?php foreach ($dateList as $d):
                $ts = strtotime($d);
                $label = ($d === $todayStr) ? 'Hôm Nay' : $dayNames[(int)date('w', $ts)];
                $sub = date('d/m', $ts);
                $isAct = ($d === $activeDate);
            ?>
                <button type="button" class="schedule-date-btn <?= $isAct ? 'active' : '' ?>" data-date="<?= htmlspecialchars($d) ?>">
                    <span class="sd-day"><?= $label ?></span>
                    <span class="sd-num"><?= $sub ?></span>
                </button>
            <?php endforeach; ?>
        </div>

        <div class="schedule-selects">
            <select id="scheduleRegionSelect" class="schedule-select">
                <option value="">Toàn quốc</option>
                <?php foreach ($regionsList as $reg): ?>
                    <option value="<?= htmlspecialchars($reg) ?>"><?= htmlspecialchars($reg) ?></option>
                <?php endforeach; ?>
            </select>
            <select id="scheduleCinemaSelect" class="schedule-select">
                <option value="">Tất cả rạp</option>
                <?php foreach ($cinemas as $c):
                    $cReg = $detectRegion($c['address'] ?? '');
                ?>
                    <option value="<?= (int)$c['id'] ?>" data-region="<?= htmlspecialchars($cReg) ?>" <?= ($cinemaFilter == $c['id']) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($c['name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
    </div>

    <div class="schedule-cinema-list" id="scheduleCinemaList">
        <?php foreach ($groupedShowtimes as $cId => $cinemaGroup):
            $cReg = $detectRegion($cinemaGroup['cinema_address'] ?? '');
        ?>
            <div class="cinema-box schedule-cinema-row" data-cinema-id="<?= (int)$cId ?>" data-region="<?= htmlspecialchars($cReg) ?>">
                <h3 class="schedule-cinema-name"><?= htmlspecialchars($cinemaGroup['cinema_name']) ?></h3>
                <div class="schedule-format-row">
                    <span class="schedule-format-label">2D Phụ Đề</span>
                    <div class="showtime-list">
                        <?php foreach ($cinemaGroup['items'] as $st): ?>
                            <?php $isHiddenDate = ($st['show_date'] !== $activeDate); ?>
                            <a href="index.php?action=seats&showtime_id=<?= $st['id'] ?>"
                               class="showtime-btn schedule-time-pill <?= $isHiddenDate ? 'is-hidden' : '' ?>"
                               <?= $isHiddenDate ? 'style="display: none;"' : '' ?>
                               data-date="<?= htmlspecialchars($st['show_date']) ?>"
                               title="<?= htmlspecialchars($st['room_name']) ?> • <?= number_format($st['price'], 0, ',', '.') ?>đ">
                                <?= substr($st['show_time'], 0, 5) ?>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <div class="empty-state" id="scheduleEmptyMsg" style="<?= empty($groupedShowtimes) ? '' : 'display:none;' ?>">
        <p>Hiện chưa có suất chiếu nào cho ngày và rạp đã chọn.</p>
    </div>
</section>

<?php if (!empty($movie['description'])): ?>
<section class="detail-synopsis-section">
    <h2 class="schedule-heading">Nội Dung Phim</h2>
    <div class="detail-synopsis-text">
        <?= nl2br(htmlspecialchars($movie['description'])) ?>
    </div>
</section>
<?php endif; ?>

<?php if (!empty($relatedReviews)): ?>
<section class="detail-related-reviews">
    <h2 class="schedule-heading">Bài Viết Liên Quan</h2>
    <div class="related-reviews-grid">
        <?php foreach ($relatedReviews as $rr): ?>
            <a href="index.php?action=review_detail&amp;id=<?= (int)$rr['id'] ?>" class="related-review-card">
                <div class="related-review-thumb">
                    <img src="<?= htmlspecialchars($rr['thumb']) ?>" alt="<?= htmlspecialchars($rr['title']) ?>" loading="lazy">
                </div>
                <div class="related-review-info">
                    <h4 class="related-review-title"><?= htmlspecialchars($rr['title']) ?></h4>
                </div>
            </a>
        <?php endforeach; ?>
    </div>
</section>
<?php endif; ?>
    </div>

    <!-- Cột phải: PHIM ĐANG CHIẾU (3 phim ngẫu nhiên không lặp) -->
    <aside class="detail-right-sidebar">
        <h3 class="detail-sidebar-heading">PHIM ĐANG CHIẾU</h3>
        <div class="detail-sidebar-list">
            <?php foreach ($sidebarMovies ?? [] as $sm): ?>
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
</div>

<script>
(function() {
    var modal = document.getElementById('trailerModal');
    var iframe = document.getElementById('trailerModalIframe');
    var heroBtn = document.getElementById('openHeroTrailerBtn');
    var closeBtn = document.getElementById('closeTrailerModalBtn');
    var backdrop = document.getElementById('trailerModalBackdrop');
    if (!modal || !iframe) return;

    function openTrailer() {
        iframe.src = iframe.getAttribute('data-src');
        modal.style.display = 'flex';
        modal.setAttribute('aria-hidden', 'false');
        document.body.style.overflow = 'hidden';
    }

    function closeTrailer() {
        modal.style.display = 'none';
        modal.setAttribute('aria-hidden', 'true');
        iframe.src = '';
        document.body.style.overflow = '';
    }

    if (heroBtn) heroBtn.addEventListener('click', openTrailer);
    if (closeBtn) closeBtn.addEventListener('click', closeTrailer);
    if (backdrop) backdrop.addEventListener('click', closeTrailer);
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && modal.style.display === 'flex') {
            closeTrailer();
        }
    });
})();
</script>

<script>
// Lọc Lịch Chiếu tức thì theo Ngày, Khu vực & Rạp
(function() {
    var dateBtns = document.querySelectorAll('#scheduleDateTabs .schedule-date-btn');
    var regionSelect = document.getElementById('scheduleRegionSelect');
    var cinemaSelect = document.getElementById('scheduleCinemaSelect');
    var cinemaBoxes = document.querySelectorAll('#scheduleCinemaList .cinema-box');
    var emptyMsg = document.getElementById('scheduleEmptyMsg');
    if (!dateBtns.length) return;

    var activeDate = document.querySelector('#scheduleDateTabs .schedule-date-btn.active')?.getAttribute('data-date') || '';

    function syncCinemaOptions() {
        if (!regionSelect || !cinemaSelect) return;
        var reg = regionSelect.value;
        Array.from(cinemaSelect.options).forEach(function(opt) {
            if (!opt.value) return;
            var optReg = opt.getAttribute('data-region') || '';
            opt.hidden = (reg !== '' && optReg !== reg);
        });
        var selOpt = cinemaSelect.options[cinemaSelect.selectedIndex];
        if (selOpt && selOpt.hidden) {
            cinemaSelect.value = '';
        }
    }

    function applyFilter() {
        var reg = regionSelect ? regionSelect.value : '';
        var cId = cinemaSelect ? cinemaSelect.value : '';
        var visibleCount = 0;

        cinemaBoxes.forEach(function(box) {
            var boxReg = box.getAttribute('data-region') || '';
            var boxCid = box.getAttribute('data-cinema-id') || '';
            var matchReg = (!reg || boxReg === reg);
            var matchCid = (!cId || boxCid === cId);

            var btns = box.querySelectorAll('.showtime-btn');
            var stVisible = 0;
            btns.forEach(function(btn) {
                var btnDate = btn.getAttribute('data-date') || '';
                var show = (!activeDate || btnDate === activeDate);
                btn.classList.toggle('is-hidden', !show);
                btn.style.display = show ? 'inline-flex' : 'none';
                if (show) stVisible++;
            });

            var showBox = matchReg && matchCid && stVisible > 0;
            box.classList.toggle('is-hidden', !showBox);
            box.style.display = showBox ? 'block' : 'none';
            if (showBox) visibleCount++;
        });

        if (emptyMsg) {
            emptyMsg.style.display = visibleCount === 0 ? '' : 'none';
        }
    }

    dateBtns.forEach(function(btn) {
        btn.addEventListener('click', function() {
            dateBtns.forEach(function(b) { b.classList.remove('active'); });
            this.classList.add('active');
            activeDate = this.getAttribute('data-date') || '';
            applyFilter();
        });
    });

    if (regionSelect) {
        regionSelect.addEventListener('change', function() {
            syncCinemaOptions();
            applyFilter();
        });
    }
    if (cinemaSelect) {
        cinemaSelect.addEventListener('change', applyFilter);
    }

    syncCinemaOptions();
    applyFilter();
})();
</script>
