<?php
if (!isset($megaMenuMovies)) {
    $headerMovieModel = new MovieModel();
    $megaMenuMovies = $headerMovieModel->getMegaMenuMovies();
}
if (!isset($allSearchMovies)) {
    if (!isset($headerMovieModel)) $headerMovieModel = new MovieModel();
    $allSearchMovies = $headerMovieModel->getMovies();
    $allSearchCinemas = $headerMovieModel->getCinemas();
}

// Gom danh sách rạp theo Tỉnh / Thành phố
$cinemasByRegion = [];
foreach ($allSearchCinemas as $c) {
    if (isset($c['status']) && $c['status'] !== 'active') continue;
    $addr = $c['address'] ?? '';
    if (stripos($addr, 'Hồ Chí Minh') !== false || stripos($addr, 'TP.HCM') !== false || stripos($addr, 'TP. HCM') !== false) {
        $region = 'TP. Hồ Chí Minh';
    } elseif (stripos($addr, 'Hà Nội') !== false) {
        $region = 'Hà Nội';
    } elseif (stripos($addr, 'Hải Phòng') !== false) {
        $region = 'Hải Phòng';
    } elseif (stripos($addr, 'Quảng Ninh') !== false) {
        $region = 'Quảng Ninh';
    } elseif (stripos($addr, 'Đà Nẵng') !== false) {
        $region = 'Đà Nẵng';
    } elseif (stripos($addr, 'Cần Thơ') !== false) {
        $region = 'Cần Thơ';
    } else {
        $parts = array_filter(array_map('trim', explode(',', $addr)));
        $region = $parts ? end($parts) : 'Khu vực khác';
    }
    $cinemasByRegion[$region][] = $c;
}
uasort($cinemasByRegion, fn($a, $b) => count($b) <=> count($a));
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MOFLIX - Hệ Thống Đặt Vé Xem Phim Trực Tuyến</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200">
    <link rel="stylesheet" href="assets/style.css?v=130">
    <link rel="stylesheet" href="assets/booking.css?v=130">
    <link rel="stylesheet" href="assets/pages.css?v=130">
    <script>
    (function() {
        var curAction = <?= json_encode($_GET['action'] ?? 'home') ?>;
        function checkBackToHistory() {
            try {
                var stage = sessionStorage.getItem('moflix_back_stage');
                if (curAction === 'history' || curAction === 'success') {
                    sessionStorage.removeItem('moflix_back_stage');
                    return;
                }
                if (stage === 'seats' && curAction !== 'seats' && curAction !== 'food' && curAction !== 'checkout') {
                    sessionStorage.removeItem('moflix_back_stage');
                    window.location.replace('index.php?action=history');
                }
            } catch (e) {}
        }
        checkBackToHistory();
        window.addEventListener('pageshow', checkBackToHistory);
    })();
    </script>
</head>
<body>
    <header class="navbar">
        <div class="header-inner">
            <!-- Bên trái: Logo MOFLIX + Nút Mua Vé + Menu Phim + Thể loại + Bình luận + Rạp -->
            <div class="header-left">
                <a href="index.php" class="brand-logo" title="Trang chủ MOFLIX">
                    <img src="assets/logo-white.png" alt="MOFLIX Logo">
                </a>

                <nav class="nav-links">
                    <a href="index.php?action=quick_booking" class="buy-ticket-img-link" title="Mua Vé">
                        <img src="assets/btn-muave.png" alt="Mua Vé">
                    </a>

                    <!-- Mega Menu Phim -->
                    <div class="nav-dropdown">
                        <a href="index.php" class="nav-dropdown-toggle">Phim <span class="arrow-down">▾</span></a>
                        <div class="mega-movie-menu">
                            <?php
                            $megaSections = [
                                'PHIM ĐANG CHIẾU'     => ['items' => $megaMenuMovies['now_showing'], 'ribbon' => false],
                                'PHIM SẮP CHIẾU'      => ['items' => $megaMenuMovies['coming_soon'], 'ribbon' => false],
                                'PHIM ĐƯỢC YÊU THÍCH' => ['items' => $megaMenuMovies['favorite'],    'ribbon' => true],
                            ];
                            $ageClassMap = ['P' => 'age-p', 'K' => 'age-k', 'T13' => 'age-t13', 'T16' => 'age-t16', 'T18' => 'age-t18'];
                            foreach ($megaSections as $secTitle => $secData):
                            ?>
                                <div class="mega-section">
                                    <div class="mega-section-title"><?= $secTitle ?></div>
                                    <div class="mega-movie-grid">
                                        <?php foreach ($secData['items'] as $item):
                                            $ageClass = $ageClassMap[$item['age_badge'] ?? ''] ?? 'age-t18';
                                        ?>
                                            <a href="index.php?action=detail&id=<?= $item['id'] ?>" class="mega-movie-card">
                                                <div class="mega-poster-wrap">
                                                    <img src="<?= htmlspecialchars($item['poster']) ?>" alt="<?= htmlspecialchars($item['title']) ?>">
                                                    <?php if ($secData['ribbon']): ?>
                                                        <span class="mega-ribbon-tag"><span class="ribbon-hole"></span>ĐANG<br>CHIẾU</span>
                                                    <?php endif; ?>
                                                    <div class="mega-rating">
                                                        <span class="star"><span class="material-symbols-outlined mi mi-fill" aria-hidden="true">star</span></span> <?= $item['rating'] ?>
                                                    </div>
                                                    <span class="mega-age-badge <?= $ageClass ?>"><?= htmlspecialchars($item['age_badge']) ?></span>
                                                    <div class="mega-hover-overlay">
                                                        <span class="mega-buy-btn">
                                                            <svg width="18" height="14" viewBox="0 0 24 18" fill="none" stroke="currentColor" stroke-width="2"><path d="M2 4a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v2.5a2.5 2.5 0 0 0 0 5V14a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2v-2.5a2.5 2.5 0 0 0 0-5V4z"/><rect x="7" y="6" width="10" height="6" rx="1"/></svg>
                                                            Mua vé
                                                        </span>
                                                    </div>
                                                </div>
                                                <h4 class="mega-movie-name"><?= htmlspecialchars($item['title']) ?></h4>
                                            </a>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <!-- Dropdown Thể loại -->
                    <div class="nav-dropdown">
                        <a href="index.php" class="nav-dropdown-toggle">Thể loại <span class="arrow-down">▾</span></a>
                        <div class="genre-dropdown-menu">
                            <?php foreach ($genres ?? [] as $g): ?>
                                <a href="index.php?genre_id=<?= $g['id'] ?>" class="genre-dropdown-item"><?= htmlspecialchars($g['name']) ?></a>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <a href="index.php?action=reviews" class="nav-dropdown-toggle">Bình luận phim</a>

                    <!-- Mega Menu Rạp / Giá vé -->
                    <div class="nav-dropdown cinema-nav-dropdown">
                        <a href="index.php" class="nav-dropdown-toggle">Rạp / Giá vé <span class="arrow-down">▾</span></a>
                        <div class="cinema-mega-menu" id="cinemaMegaMenu">
                            <div class="cinema-region-col">
                                <?php $rIdx = 0; foreach ($cinemasByRegion as $regionName => $regionCinemas): ?>
                                    <div class="cinema-region-item <?= $rIdx === 0 ? 'active' : '' ?>" data-region-target="cinema-region-<?= $rIdx ?>">
                                        <span class="region-name"><?= htmlspecialchars($regionName) ?></span>
                                        <span class="region-count"><?= count($regionCinemas) ?> rạp</span>
                                    </div>
                                <?php $rIdx++; endforeach; ?>
                            </div>
                            <div class="cinema-list-col">
                                <?php $rIdx = 0; foreach ($cinemasByRegion as $regionName => $regionCinemas): ?>
                                    <div class="cinema-region-panel <?= $rIdx === 0 ? 'active' : '' ?>" id="cinema-region-<?= $rIdx ?>">
                                        <div class="cinema-panel-title"><?= mb_strtoupper(htmlspecialchars($regionName), 'UTF-8') ?> - <?= count($regionCinemas) ?> RẠP</div>
                                        <div class="cinema-panel-links">
                                            <?php foreach ($regionCinemas as $c): ?>
                                                <a href="index.php?cinema_id=<?= (int)$c['id'] ?>" class="cinema-list-item"><?= htmlspecialchars($c['name']) ?></a>
                                            <?php endforeach; ?>
                                        </div>
                                    </div>
                                <?php $rIdx++; endforeach; ?>
                            </div>
                        </div>
                    </div>
                </nav>
            </div>

            <!-- Bên phải: Tìm kiếm realtime + Tài khoản User -->
            <div class="header-right">
                <div class="header-search-wrap" id="headerSearchWrap">
                    <form action="index.php" method="GET" class="header-search-form" id="headerSearchForm">
                        <span class="search-icon">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
                        </span>
                        <input type="text" name="keyword" id="headerSearchInput" placeholder="Nhập tên phim, rạp cần tìm..." value="<?= htmlspecialchars($_GET['keyword'] ?? '') ?>" autocomplete="off">
                        <button type="button" class="search-clear-btn" id="searchClearBtn" style="display:none;" title="Xóa tìm kiếm">&times;</button>
                    </form>

                    <div class="search-autocomplete-dropdown" id="searchDropdown" style="display:none;">
                        <div class="search-dropdown-header"><span id="searchResultCount">Kết quả gợi ý</span></div>
                        <div class="search-dropdown-body" id="searchDropdownBody"></div>
                        <a href="javascript:void(0)" class="search-dropdown-footer" id="searchDropdownFooter">
                            <span>Xem tất cả kết quả</span>
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                        </a>
                    </div>
                </div>

                <?php if (isset($_SESSION['user'])):
                    $rawFullname = trim((string)($_SESSION['user']['fullname'] ?? ''));
                    $nameWords = preg_split('/\s+/u', $rawFullname, -1, PREG_SPLIT_NO_EMPTY);
                    $displayFullname = (count($nameWords) > 5) ? implode(' ', array_slice($nameWords, -3)) : $rawFullname;
                ?>
                    <div class="user-profile-box">
                        <span class="user-greeting" title="<?= htmlspecialchars($rawFullname) ?>">
                            <span class="user-avatar-icon" aria-hidden="true">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="8" r="4"/><path d="M5 20a7 7 0 0 1 14 0"/></svg>
                            </span>
                            <strong><?= htmlspecialchars($displayFullname) ?></strong>
                        </span>
                        <div class="user-dropdown-menu">
                            <a href="index.php?action=profile" class="user-dropdown-item">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2a2 2 0 0 0-2 2H6a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V6a2 2 0 0 0-2-2h-4a2 2 0 0 0-2-2zm0 1.5a.8.8 0 1 1 0 1.6.8.8 0 0 1 0-1.6zM12 8.5a2.5 2.5 0 1 1 0 5 2.5 2.5 0 0 1 0-5zm0 6.5c2.67 0 5 1.26 5 3v1H7v-1c0-1.74 2.33-3 5-3z"/></svg>
                                <span>Tài Khoản</span>
                            </a>
                        </div>
                        <a href="index.php?action=logout" class="logout-btn">Đăng xuất</a>
                    </div>
                <?php else: ?>
                    <a href="index.php?action=login" class="btn btn-login-orange">Đăng nhập</a>
                    <a href="index.php?action=register" class="btn btn-orange">Đăng ký</a>
                <?php endif; ?>
            </div>
        </div>
    </header>

    <!-- Dữ liệu JSON cho tìm kiếm realtime -->
    <script id="searchAllData" type="application/json">
    <?= json_encode([
        'movies' => array_map(fn($m) => [
            'id'        => (int)$m['id'],
            'title'     => $m['title'],
            'poster'    => $m['poster'],
            'genre'     => $m['genre_name'] ?? 'Tình Cảm',
            'duration'  => (int)$m['duration'],
            'age_badge' => $m['age_badge'] ?? 'T18',
            'rating'    => $m['rating'] ?? '8.5',
        ], $allSearchMovies ?? []),
        'cinemas' => array_map(fn($c) => [
            'id'      => (int)$c['id'],
            'name'    => $c['name'],
            'address' => $c['address'],
        ], $allSearchCinemas ?? [])
    ], JSON_UNESCAPED_UNICODE) ?>
    </script>

    <?php
    $currentAction = $_GET['action'] ?? 'home';
    $isGenreFilterPage = ($currentAction === 'home' && empty($_GET['cinema_id']) && (
        (isset($_GET['view']) && $_GET['view'] === 'genres') ||
        !empty($_GET['genre_id']) || !empty($_GET['country']) || !empty($_GET['show_status'])
    ));
    ?>
    <?php if ($currentAction === 'home' && !$isGenreFilterPage): ?>
        <div class="sub-header-banner"><span>PHIM HOT TẠI RẠP</span></div>

        <!-- Banner Slider 3 ảnh tự động trượt -->
        <section class="hero-carousel" id="heroCarousel">
            <div class="carousel-Viewport">
                <div class="carousel-track" id="carouselTrack">
                    <div class="carousel-slide" data-index="0">
                        <a href="index.php?action=detail&id=1" title="Chị Chị Em Em 3" style="display:block;width:100%;height:100%;">
                            <img src="assets/banner1.jpg" alt="Chị Chị Em Em 3">
                        </a>
                    </div>
                    <div class="carousel-slide" data-index="1">
                        <a href="index.php?action=detail&id=2" title="Trại Buôn Người" style="display:block;width:100%;height:100%;">
                            <img src="assets/banner2.jpg" alt="Trại Buôn Người">
                        </a>
                    </div>
                    <div class="carousel-slide" data-index="2">
                        <a href="index.php?action=detail&id=3" title="Án Mạng Karaoke" style="display:block;width:100%;height:100%;">
                            <img src="assets/banner3.jpg?v=3" alt="Án Mạng Karaoke" style="object-fit:cover;object-position:center 42%;">
                        </a>
                    </div>
                </div>
            </div>
            <button type="button" class="carousel-arrow prev" id="carouselPrev" aria-label="Ảnh trước">‹</button>
            <button type="button" class="carousel-arrow next" id="carouselNext" aria-label="Ảnh tiếp">›</button>
            <div class="carousel-dots" id="carouselDots">
                <button type="button" class="dot active" data-slide="0" aria-label="Slide 1"></button>
                <button type="button" class="dot" data-slide="1" aria-label="Slide 2"></button>
                <button type="button" class="dot" data-slide="2" aria-label="Slide 3"></button>
            </div>
        </section>
    <?php endif; ?>
    <main class="container main-content">
