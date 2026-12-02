<?php
$favoriteMovies = array_values(array_filter($movies, fn($m) => (float)($m['rating'] ?? 0) >= 9.0));
$tabGroups = [
    'now'      => $movies,
    'coming'   => $comingSoonMovies ?? [],
    'favorite' => $favoriteMovies
];

$selectedCinema = null;
if (!empty($cinemaId)) {
    foreach ($cinemas as $c) {
        if ((int)$c['id'] === (int)$cinemaId) {
            $selectedCinema = $c;
            break;
        }
    }
}
?>

<?php if ($selectedCinema): ?>
<?php
$detectRegion = function ($addr) {
    $addr = (string)$addr;
    if (stripos($addr, 'Hồ Chí Minh') !== false || stripos($addr, 'TP.HCM') !== false || stripos($addr, 'TP. HCM') !== false) return 'TP. Hồ Chí Minh';
    if (stripos($addr, 'Hà Nội') !== false) return 'Hà Nội';
    if (stripos($addr, 'Đà Nẵng') !== false) return 'Đà Nẵng';
    if (stripos($addr, 'Hải Phòng') !== false) return 'Hải Phòng';
    if (stripos($addr, 'Cần Thơ') !== false) return 'Cần Thơ';
    if (stripos($addr, 'Quảng Ninh') !== false) return 'Quảng Ninh';
    return 'Khác';
};

$selectedCity = $detectRegion($selectedCinema['address'] ?? '');
$cityList = ['TP. Hồ Chí Minh', 'Hà Nội', 'Đà Nẵng', 'Hải Phòng', 'Cần Thơ', 'Quảng Ninh'];
$dayNames = [0 => 'Chủ Nhật', 1 => 'Thứ Hai', 2 => 'Thứ Ba', 3 => 'Thứ Tư', 4 => 'Thứ Năm', 5 => 'Thứ Sáu', 6 => 'Thứ Bảy'];
$todayStr = date('Y-m-d');
$cinemaDates = [];
for ($i = 0; $i < 6; $i++) {
    $ts = strtotime("+$i days", strtotime($todayStr));
    $cinemaDates[] = [
        'date'  => date('Y-m-d', $ts),
        'label' => ($i === 0) ? 'Hôm Nay' : $dayNames[(int)date('w', $ts)],
        'sub'   => date('d/m', $ts),
    ];
}
$allCinemaMovies = array_slice($movies, 0, 30);
$mapQuery = urlencode($selectedCinema['name'] . ', ' . ($selectedCinema['address'] ?? ''));
?>

<!-- 1. Thông tin rạp & bộ chọn Thành phố / Rạp -->
<section class="cinema-page-header">
    <div class="cinema-page-info">
        <h1 class="cinema-page-title"><?= htmlspecialchars($selectedCinema['name']) ?></h1>
        <p class="cinema-page-meta"><span>Địa chỉ:</span> <strong><?= htmlspecialchars($selectedCinema['address']) ?></strong></p>
        <p class="cinema-page-meta"><span>Hotline:</span> <a href="tel:19002224" class="cinema-hotline-link">19002224</a></p>
    </div>

    <div class="cinema-page-selects">
        <select id="cinemaPageCitySelect" class="schedule-select">
            <?php foreach ($cityList as $cName): ?>
                <option value="<?= htmlspecialchars($cName) ?>" <?= $cName === $selectedCity ? 'selected' : '' ?>><?= htmlspecialchars($cName) ?></option>
            <?php endforeach; ?>
        </select>

        <select id="cinemaPageCinemaSelect" class="schedule-select">
            <?php foreach ($cinemas as $c):
                $cCity = $detectRegion($c['address'] ?? '');
            ?>
                <option value="<?= (int)$c['id'] ?>"
                        data-city="<?= htmlspecialchars($cCity) ?>"
                        <?= $cCity !== $selectedCity ? 'style="display:none;"' : '' ?>
                        <?= (int)$c['id'] === (int)$selectedCinema['id'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($c['name']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>
</section>

<!-- 2. Danh sách phim tại rạp -->
<section class="cinema-movies-section">
    <h2 class="cinema-section-heading">PHIM</h2>
    <div class="schedule-date-tabs cinema-date-tabs" id="cinemaPageDateTabs">
        <?php foreach ($cinemaDates as $idx => $d): ?>
            <button type="button" class="schedule-date-btn <?= $idx === 0 ? 'active' : '' ?>" data-date="<?= htmlspecialchars($d['date']) ?>">
                <span class="sd-day"><?= $d['label'] ?></span>
                <span class="sd-num"><?= $d['sub'] ?></span>
            </button>
        <?php endforeach; ?>
    </div>

    <div class="movie-grid">
        <?php foreach ($allCinemaMovies as $m): $mId = (int)$m['id']; ?>
            <div class="movie-card" data-movie-id="<?= $mId ?>">
                <div class="movie-poster">
                    <img src="<?= htmlspecialchars($m['poster']) ?>" alt="<?= htmlspecialchars($m['title']) ?>">
                    <span class="genre-badge"><?= htmlspecialchars($m['age_badge'] ?? 'T18') ?></span>
                    <?php if (!empty($m['rating'])): ?>
                        <div class="poster-rating-badge">
                            <span class="rating-star"><span class="material-symbols-outlined mi mi-fill" aria-hidden="true">star</span></span>
                            <span><?= htmlspecialchars($m['rating']) ?></span>
                        </div>
                    <?php endif; ?>
                    <div class="movie-hover-overlay">
                        <a href="index.php?action=detail&id=<?= $mId ?>&cinema_id=<?= (int)$selectedCinema['id'] ?>" class="poster-buy-btn">
                            <svg width="18" height="14" viewBox="0 0 24 18" fill="none" stroke="currentColor" stroke-width="2"><path d="M2 4a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v2.5a2.5 2.5 0 0 0 0 5V14a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2v-2.5a2.5 2.5 0 0 0 0-5V4z"/><rect x="7" y="6" width="10" height="6" rx="1"/></svg>
                            <span>Mua vé</span>
                        </a>
                        <button type="button" class="poster-detail-btn js-open-home-trailer" data-trailer="<?= htmlspecialchars($m['trailer_embed'] ?? '') ?>" data-title="<?= htmlspecialchars($m['title']) ?>">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M8 5v14l11-7z"/></svg>
                            <span>Trailer</span>
                        </button>
                    </div>
                </div>
                <div class="movie-info">
                    <h3 class="movie-title">
                        <a href="index.php?action=detail&id=<?= $mId ?>&cinema_id=<?= (int)$selectedCinema['id'] ?>"><?= htmlspecialchars($m['title']) ?></a>
                    </h3>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<!-- 3. Bảng giá vé & Thông tin bản đồ rạp -->
<section class="cinema-bottom-grid">
    <div class="cinema-price-col">
        <h2 class="cinema-section-heading">GIÁ VÉ</h2>
        <div style="display:flex;flex-direction:column;gap:20px;">
            <img src="assets/bang_gia_ve_1.jpg?v=2" alt="Bảng giá vé xem phim MOFLIX" style="width:100%;height:auto;border-radius:10px;display:block;box-shadow:0 6px 20px rgba(15,23,42,0.12);">
            <img src="assets/bang_gia_ve_2.jpg?v=2" alt="Phòng chiếu & Ưu đãi MOFLIX" style="width:100%;height:auto;border-radius:10px;display:block;box-shadow:0 6px 20px rgba(15,23,42,0.12);">
        </div>
    </div>

    <div class="cinema-detail-col">
        <h2 class="cinema-section-heading">THÔNG TIN CHI TIẾT</h2>
        <div class="cinema-detail-card">
            <p><strong>Địa chỉ:</strong> <?= htmlspecialchars($selectedCinema['address']) ?></p>
            <p><strong>Số điện thoại:</strong> <a href="tel:19002224" class="cinema-hotline-link">1900 2224</a></p>

            <div class="cinema-map-wrap">
                <iframe src="https://maps.google.com/maps?q=<?= $mapQuery ?>&amp;t=&amp;z=15&amp;ie=UTF8&amp;iwloc=&amp;output=embed"
                        width="100%" height="300" style="border:0;border-radius:8px;" allowfullscreen="" loading="lazy"></iframe>
            </div>

            <div class="cinema-detail-desc">
                <p>Tọa lạc tại <?= htmlspecialchars($selectedCinema['address']) ?>, <strong><?= htmlspecialchars($selectedCinema['name']) ?></strong> là cụm rạp hiện đại thuộc hệ thống đối tác MOFLIX tại khu vực <?= htmlspecialchars($selectedCity) ?>.</p>
                <p>Rạp sở hữu hệ thống phòng chiếu tiêu chuẩn quốc tế với màn hình độ phân giải cao, âm thanh vòm Dolby sống động cùng các hạng ghế thường, ghế VIP, ghế đôi và ghế ba êm ái được bố trí độ dốc hợp lý cho tầm nhìn thoáng từ mọi vị trí.</p>
                <p>Với không gian sảnh chờ rộng rãi, quầy combo bắp nước đa dạng và vị trí giao thông thuận tiện, <?= htmlspecialchars($selectedCinema['name']) ?> luôn là điểm hẹn giải trí điện ảnh lý tưởng cho bạn bè và gia đình vào mỗi dịp cuối tuần.</p>
            </div>
        </div>
    </div>
</section>

<?php elseif (!empty($isGenrePage)): ?>
<!-- Trang lọc Thể loại phim -->
<div class="genre-page-layout">
    <div class="genre-page-main">
        <div class="genre-page-head">
            <h1 class="genre-page-heading">THỂ LOẠI PHIM</h1>
            <form action="index.php" method="GET" class="genre-filter-bar">
                <input type="hidden" name="view" value="genres">
                <select name="genre_id" class="genre-filter-select" onchange="this.form.submit()" aria-label="Thể Loại">
                    <option value="">Thể Loại</option>
                    <?php foreach ($genres as $g): ?>
                        <option value="<?= (int)$g['id'] ?>" <?= ((int)($genreId ?? 0) === (int)$g['id']) ? 'selected' : '' ?>><?= htmlspecialchars($g['name']) ?></option>
                    <?php endforeach; ?>
                </select>

                <select name="country" class="genre-filter-select" onchange="this.form.submit()" aria-label="Quốc Gia">
                    <option value="">Quốc Gia</option>
                    <?php foreach ($countries ?? [] as $ct): ?>
                        <option value="<?= htmlspecialchars($ct) ?>" <?= (($countryFilter ?? '') === $ct) ? 'selected' : '' ?>><?= htmlspecialchars($ct) ?></option>
                    <?php endforeach; ?>
                </select>

                <select name="show_status" class="genre-filter-select" onchange="this.form.submit()" aria-label="Đang Chiếu / Sắp">
                    <option value="">Đang Chiếu/ Sắp</option>
                    <option value="now_showing" <?= (($statusFilter ?? '') === 'now_showing') ? 'selected' : '' ?>>Đang Chiếu</option>
                    <option value="coming_soon" <?= (($statusFilter ?? '') === 'coming_soon') ? 'selected' : '' ?>>Sắp Chiếu</option>
                </select>
            </form>
        </div>

        <?php if (empty($genreMovies)): ?>
            <div class="empty-state">
                <p>Không tìm thấy bộ phim nào phù hợp với bộ lọc đã chọn.</p>
                <a href="index.php" class="btn btn-primary">Quay lại trang chủ</a>
            </div>
        <?php else: ?>
            <div class="genre-movie-list">
                <?php foreach ($genreMovies as $gm): ?>
                    <article class="genre-movie-item">
                        <a href="index.php?action=detail&id=<?= (int)$gm['id'] ?>" class="genre-movie-thumb">
                            <img src="<?= htmlspecialchars($gm['poster']) ?>" alt="<?= htmlspecialchars($gm['title']) ?>" loading="lazy">
                        </a>
                        <div class="genre-movie-info">
                            <h2 class="genre-movie-title">
                                <a href="index.php?action=detail&id=<?= (int)$gm['id'] ?>"><?= htmlspecialchars($gm['title']) ?></a>
                            </h2>
                            <p class="genre-movie-desc"><?= htmlspecialchars(mb_strimwidth((string)($gm['description'] ?? ''), 0, 260, '...')) ?></p>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

    <aside class="detail-right-sidebar">
        <h3 class="detail-sidebar-heading">PHIM ĐANG CHIẾU</h3>
        <div class="detail-sidebar-list">
            <?php foreach ($sidebarMovies ?? [] as $sm): ?>
                <a href="index.php?action=detail&id=<?= (int)$sm['id'] ?>" class="detail-sidebar-card">
                    <div class="detail-sidebar-thumb">
                        <img src="<?= htmlspecialchars($sm['poster']) ?>" alt="<?= htmlspecialchars($sm['title']) ?>" loading="lazy">
                        <div class="detail-sidebar-badges">
                            <span class="ds-rating"><span class="material-symbols-outlined mi mi-fill" aria-hidden="true">star</span> <?= htmlspecialchars($sm['rating'] ?? '8.5') ?></span>
                            <span class="ds-age"><?= htmlspecialchars($sm['age_badge'] ?? 'T16') ?></span>
                        </div>
                        <div class="detail-sidebar-hover">
                            <span class="poster-buy-btn">
                                <svg width="18" height="14" viewBox="0 0 24 18" fill="none" stroke="currentColor" stroke-width="2"><path d="M2 4a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v2.5a2.5 2.5 0 0 0 0 5V14a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2v-2.5a2.5 2.5 0 0 0 0-5V4z"/><rect x="7" y="6" width="10" height="6" rx="1"/></svg>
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

<?php else: ?>
<!-- Trang chủ: 3 Tab Phim đang chiếu | Phim sắp chiếu | Phim được yêu thích -->
<div class="movie-category-tabs" id="movieCategoryTabs">
    <button type="button" class="category-tab active" data-tab="now"><span>Phim đang chiếu</span></button>
    <button type="button" class="category-tab" data-tab="coming"><span>Phim sắp chiếu</span></button>
    <button type="button" class="category-tab" data-tab="favorite"><span>Phim được yêu thích</span></button>
</div>

<section class="movie-section">
    <?php foreach ($tabGroups as $tabKey => $list): ?>
        <div class="tab-movie-pane <?= $tabKey === 'now' ? 'active' : '' ?>" id="tab-pane-<?= $tabKey ?>" style="<?= $tabKey === 'now' ? '' : 'display:none;' ?>">
            <?php if (empty($list)): ?>
                <div class="empty-state">
                    <p>Không tìm thấy bộ phim nào phù hợp với bộ lọc của bạn.</p>
                    <a href="index.php" class="btn btn-primary">Xem tất cả phim</a>
                </div>
            <?php else: ?>
                <div class="movie-grid">
                    <?php foreach ($list as $m): ?>
                        <div class="movie-card" data-movie-id="<?= $m['id'] ?>">
                            <div class="movie-poster">
                                <img src="<?= htmlspecialchars($m['poster']) ?>" alt="<?= htmlspecialchars($m['title']) ?>">
                                <span class="genre-badge"><?= htmlspecialchars($m['age_badge'] ?? 'T18') ?></span>
                                <?php if (!empty($m['rating'])): ?>
                                    <div class="poster-rating-badge">
                                        <span class="rating-star"><span class="material-symbols-outlined mi mi-fill" aria-hidden="true">star</span></span>
                                        <span><?= htmlspecialchars($m['rating']) ?></span>
                                    </div>
                                <?php endif; ?>
                                <div class="movie-hover-overlay">
                                    <a href="index.php?action=detail&id=<?= $m['id'] ?><?= $cinemaId ? '&cinema_id='.$cinemaId : '' ?>" class="poster-buy-btn">
                                        <svg width="18" height="14" viewBox="0 0 24 18" fill="none" stroke="currentColor" stroke-width="2"><path d="M2 4a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v2.5a2.5 2.5 0 0 0 0 5V14a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2v-2.5a2.5 2.5 0 0 0 0-5V4z"/><rect x="7" y="6" width="10" height="6" rx="1"/></svg>
                                        <span>Mua vé</span>
                                    </a>
                                    <button type="button" class="poster-detail-btn js-open-home-trailer" data-trailer="<?= htmlspecialchars($m['trailer_embed'] ?? '') ?>" data-title="<?= htmlspecialchars($m['title']) ?>">
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M8 5v14l11-7z"/></svg>
                                        <span>Trailer</span>
                                    </button>
                                </div>
                            </div>
                            <div class="movie-info">
                                <h3 class="movie-title">
                                    <a href="index.php?action=detail&id=<?= $m['id'] ?><?= $cinemaId ? '&cinema_id='.$cinemaId : '' ?>"><?= htmlspecialchars($m['title']) ?></a>
                                </h3>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    <?php endforeach; ?>
</section>
<?php endif; ?>

<?php if (empty($isGenrePage)): ?>
<!-- Poster quảng cáo bên trái & Thanh tiện ích nhanh bên phải -->
<aside class="left-promo-poster" aria-label="Phim Trại Buôn Người">
    <a href="index.php?action=detail&id=2" title="Trại Buôn Người - Xem chi tiết &amp; đặt vé">
        <img src="assets/movie_tbn.jpg" alt="Trại Buôn Người">
    </a>
</aside>

<aside class="quick-right-sidebar" aria-label="Tiện ích nhanh">
    <a href="index.php?action=quick_booking" class="qrs-item" id="qrsQuickBook">
        <svg class="qrs-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M3 7a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2v2.2a2.8 2.8 0 0 0 0 5.6V17a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-2.2a2.8 2.8 0 0 0 0-5.6V7z"/><line x1="13" y1="5" x2="13" y2="19" stroke-dasharray="2 2"/></svg>
        <span>Đặt vé nhanh</span>
    </a>

    <a href="index.php?action=history" class="qrs-item">
        <?php if (isset($userTicketCount) && $userTicketCount !== null): ?>
            <span class="qrs-badge <?= $userTicketCount > 0 ? 'has-items' : '' ?>" title="Tổng số đơn đặt vé"><?= (int)$userTicketCount ?></span>
        <?php endif; ?>
        <svg class="qrs-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="5" y="4" width="14" height="17" rx="2"/><path d="M9 4V2.5A1.5 1.5 0 0 1 10.5 1h3A1.5 1.5 0 0 1 15 2.5V4"/><line x1="8" y1="10" x2="16" y2="10"/><line x1="8" y1="14" x2="16" y2="14"/><line x1="8" y1="18" x2="13" y2="18"/></svg>
        <span>Lịch sử vé</span>
    </a>

    <a href="index.php?action=combos" class="qrs-item">
        <svg class="qrs-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M6 10h12l-1.2 10H7.2L6 10z"/><path d="M7.5 10a2.5 2.5 0 0 1 2.2-3.5 2.6 2.6 0 0 1 4.6 0A2.5 2.5 0 0 1 16.5 10"/><line x1="10" y1="10" x2="10.5" y2="20"/><line x1="14" y1="10" x2="13.5" y2="20"/></svg>
        <span>Combo bắp nước</span>
    </a>

    <button type="button" class="qrs-item" id="openChatbotBtn">
        <svg class="qrs-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="4" y="7" width="16" height="12" rx="3"/><line x1="12" y1="3" x2="12" y2="7"/><circle cx="12" cy="2.5" r="1" fill="currentColor"/><circle cx="9" cy="12.5" r="1.2" fill="currentColor"/><circle cx="15" cy="12.5" r="1.2" fill="currentColor"/><path d="M9 16h6"/></svg>
        <span>Chatbot AI</span>
    </button>

    <button type="button" class="qrs-top-btn" onclick="window.scrollTo({ top: 0, behavior: 'smooth' });">TOP ▲</button>
</aside>
<?php endif; ?>

<!-- Hộp thoại Chatbot AI MOFLIX -->
<div class="chatbot-box" id="moflixChatbot" data-logged-in="<?= !empty($_SESSION['user']) ? '1' : '0' ?>" style="display:none;" aria-live="polite">
    <div class="chatbot-head">
        <div class="chatbot-head-title">
            <span class="chatbot-avatar"><span class="material-symbols-outlined mi" aria-hidden="true">smart_toy</span></span>
            <div>
                <strong>MOFLIX AI</strong>
                <small>Trợ lý hỗ trợ khách hàng 24/7</small>
            </div>
        </div>
        <button type="button" class="chatbot-close" id="closeChatbotBtn" title="Đóng">&times;</button>
    </div>
    <div class="chatbot-messages" id="chatbotMessages">
        <div class="cb-msg cb-bot">
            Xin chào! Mình là <strong>MOFLIX AI</strong> – trợ lý hỗ trợ khách hàng của hệ thống MOFLIX <span class="material-symbols-outlined mi" aria-hidden="true">movie</span>. Mình có thể giúp bạn tìm phim, tra cứu lịch chiếu, hướng dẫn đặt vé, thanh toán và combo bắp nước. Bạn cần mình hỗ trợ vấn đề nào ạ?
        </div>
    </div>
    <form class="chatbot-input-row" id="chatbotForm">
        <input type="text" id="chatbotInput" placeholder="Nhập câu hỏi của bạn..." autocomplete="off">
        <button type="submit" class="chatbot-send-btn">Gửi</button>
    </form>
</div>

<!-- Modal phát Trailer trực tiếp trên trang chủ -->
<div class="trailer-modal" id="homeTrailerModal" style="display:none;" aria-hidden="true">
    <div class="trailer-modal-backdrop" id="homeTrailerBackdrop"></div>
    <div class="trailer-modal-dialog">
        <button type="button" class="trailer-modal-close" id="closeHomeTrailerBtn" title="Đóng">&times;</button>
        <div class="trailer-modal-video">
            <iframe id="homeTrailerIframe" src="" title="Official Trailer" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen></iframe>
        </div>
    </div>
</div>
