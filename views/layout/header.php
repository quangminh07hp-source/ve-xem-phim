<?php
if (!isset($megaMenuMovies)) {
    $headerMovieModel = new MovieModel();
    $megaMenuMovies = $headerMovieModel->getMegaMenuMovies();
}
if (!isset($allSearchMovies)) {
    if (!isset($headerMovieModel)) {
        $headerMovieModel = new MovieModel();
    }
    $allSearchMovies = $headerMovieModel->getMovies();
    $allSearchCinemas = $headerMovieModel->getCinemas();
}

$cinemasByRegion = [];
foreach ($allSearchCinemas as $c) {
    if (isset($c['status']) && $c['status'] !== 'active') {
        continue;
    }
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
uasort($cinemasByRegion, function($a, $b) {
    return count($b) <=> count($a);
});
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MOFLIX - Hệ Thống Đặt Vé Xem Phim Trực Tuyến</title>
    <link rel="stylesheet" href="assets/style.css?v=123">
</head>
<body>
    <header class="navbar">
        <div class="header-inner">
            <!-- Bên trái trong cùng: Logo MOFLIX + Nút Mua Vé + Dropdown Phim + Dropdown Thể loại -->
            <div class="header-left">
                <a href="index.php" class="brand-logo" title="Trang chủ MOFLIX">
                    <img src="assets/logo-white.png" alt="MOFLIX Logo">
                </a>

                <nav class="nav-links">
                    <a href="index.php?action=quick_booking" class="buy-ticket-img-link" title="Mua Vé">
                        <img src="assets/btn-muave.png" alt="Mua Vé">
                    </a>

                    <!-- Mục "Phim ▾" kèm Mega Menu nền đen -->
                    <div class="nav-dropdown">
                        <a href="index.php" class="nav-dropdown-toggle">
                            Phim <span class="arrow-down">▾</span>
                        </a>

                        <div class="mega-movie-menu">
                            <?php
                            $megaSections = [
                                'PHIM ĐANG CHIẾU'     => ['items' => $megaMenuMovies['now_showing'], 'ribbon' => false],
                                'PHIM SẮP CHIẾU'      => ['items' => $megaMenuMovies['coming_soon'], 'ribbon' => false],
                                'PHIM ĐƯỢC YÊU THÍCH' => ['items' => $megaMenuMovies['favorite'],    'ribbon' => true],
                            ];
                            foreach ($megaSections as $secTitle => $secData):
                            ?>
                                <div class="mega-section">
                                    <div class="mega-section-title"><?= $secTitle ?></div>
                                    <div class="mega-movie-grid">
                                        <?php foreach ($secData['items'] as $item): ?>
                                            <a href="index.php?action=detail&id=<?= $item['id'] ?>" class="mega-movie-card">
                                                <div class="mega-poster-wrap">
                                                    <img src="<?= htmlspecialchars($item['poster']) ?>" alt="<?= htmlspecialchars($item['title']) ?>">
                                                    <?php if ($secData['ribbon']): ?>
                                                        <span class="mega-ribbon-tag">
                                                            <span class="ribbon-hole"></span>
                                                            ĐANG<br>CHIẾU
                                                        </span>
                                                    <?php endif; ?>
                                                    <div class="mega-rating">
                                                        <span class="star">★</span> <?= $item['rating'] ?>
                                                    </div>
                                                    <?php
                                                    $ageClassMap = ['P' => 'age-p', 'K' => 'age-k', 'T13' => 'age-t13', 'T16' => 'age-t16', 'T18' => 'age-t18'];
                                                    $ageClass = $ageClassMap[$item['age_badge'] ?? ''] ?? 'age-t18';
                                                    ?>
                                                    <span class="mega-age-badge <?= $ageClass ?>">
                                                        <?= htmlspecialchars($item['age_badge']) ?>
                                                    </span>

                                                    <!-- Lớp phủ hiện nút "Mua vé" màu cam khi di chuột vào phim -->
                                                    <div class="mega-hover-overlay">
                                                        <span class="mega-buy-btn">
                                                            <svg width="18" height="14" viewBox="0 0 24 18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                <path d="M2 4a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v2.5a2.5 2.5 0 0 0 0 5V14a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2v-2.5a2.5 2.5 0 0 0 0-5V4z"/>
                                                                <rect x="7" y="6" width="10" height="6" rx="1"/>
                                                            </svg>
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

                    <!-- Mục "Thể loại ▾" gom gọn danh sách thể loại -->
                    <div class="nav-dropdown">
                        <a href="index.php" class="nav-dropdown-toggle">
                            Thể loại <span class="arrow-down">▾</span>
                        </a>

                        <div class="genre-dropdown-menu">
                            <?php if (!empty($genres)): ?>
                                <?php foreach ($genres as $g): ?>
                                    <a href="index.php?genre_id=<?= $g['id'] ?>" class="genre-dropdown-item">
                                        <?= htmlspecialchars($g['name']) ?>
                                    </a>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Các mục tiếp theo trên thanh điều hướng -->
                    <a href="index.php?action=promotions" class="nav-dropdown-toggle">Chương trình khuyến mãi</a>
                    <a href="index.php?action=reviews" class="nav-dropdown-toggle">Bình luận phim</a>

                    <div class="nav-dropdown cinema-nav-dropdown">
                        <a href="index.php" class="nav-dropdown-toggle">
                            Rạp / Giá vé <span class="arrow-down">▾</span>
                        </a>

                        <div class="cinema-mega-menu" id="cinemaMegaMenu">
                            <div class="cinema-region-col">
                                <?php $rIdx = 0; foreach ($cinemasByRegion as $regionName => $regionCinemas): ?>
                                    <div class="cinema-region-item <?= $rIdx === 0 ? 'active' : '' ?>"
                                         data-region-target="cinema-region-<?= $rIdx ?>">
                                        <span class="region-name"><?= htmlspecialchars($regionName) ?></span>
                                        <span class="region-count"><?= count($regionCinemas) ?> rạp</span>
                                    </div>
                                <?php $rIdx++; endforeach; ?>
                            </div>
                            <div class="cinema-list-col">
                                <?php $rIdx = 0; foreach ($cinemasByRegion as $regionName => $regionCinemas): ?>
                                    <div class="cinema-region-panel <?= $rIdx === 0 ? 'active' : '' ?>"
                                         id="cinema-region-<?= $rIdx ?>">
                                        <div class="cinema-panel-title">
                                            <?= mb_strtoupper(htmlspecialchars($regionName), 'UTF-8') ?> - <?= count($regionCinemas) ?> RẠP
                                        </div>
                                        <div class="cinema-panel-links">
                                            <?php foreach ($regionCinemas as $c): ?>
                                                <a href="index.php?cinema_id=<?= (int)$c['id'] ?>" class="cinema-list-item">
                                                    <?= htmlspecialchars($c['name']) ?>
                                                </a>
                                            <?php endforeach; ?>
                                        </div>
                                    </div>
                                <?php $rIdx++; endforeach; ?>
                            </div>
                        </div>
                    </div>
                </nav>
            </div>

            <!-- Bên phải trên cùng: Thanh tìm kiếm realtime + Xin chào User + Đăng xuất -->
            <div class="header-right">
                <div class="header-search-wrap" id="headerSearchWrap">
                    <form action="index.php" method="GET" class="header-search-form" id="headerSearchForm">
                        <span class="search-icon">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="11" cy="11" r="8"></circle>
                                <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                            </svg>
                        </span>
                        <input type="text" 
                               name="keyword" 
                               id="headerSearchInput"
                               placeholder="Nhập tên phim, rạp cần tìm..." 
                               value="<?= htmlspecialchars($_GET['keyword'] ?? '') ?>"
                               autocomplete="off">
                        <button type="button" class="search-clear-btn" id="searchClearBtn" style="display:none;" title="Xóa tìm kiếm">&times;</button>
                    </form>

                    <!-- Khung Dropdown Gợi Ý Trực Tiếp Khi Nhập Chữ -->
                    <div class="search-autocomplete-dropdown" id="searchDropdown" style="display:none;">
                        <div class="search-dropdown-header">
                            <span id="searchResultCount">Kết quả gợi ý</span>
                        </div>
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
                    $displayFullname = (count($nameWords) > 5)
                        ? implode(' ', array_slice($nameWords, -3))
                        : $rawFullname;
                ?>
                    <div class="user-profile-box">
                        <span class="user-greeting" title="<?= htmlspecialchars($rawFullname) ?>">
                            <span class="user-avatar-icon" aria-hidden="true">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <circle cx="12" cy="8" r="4"/>
                                    <path d="M5 20a7 7 0 0 1 14 0"/>
                                </svg>
                            </span>
                            <strong><?= htmlspecialchars($displayFullname) ?></strong>
                        </span>
                        <div class="user-dropdown-menu">
                            <a href="index.php?action=profile" class="user-dropdown-item">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                    <path d="M12 2a2 2 0 0 0-2 2H6a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V6a2 2 0 0 0-2-2h-4a2 2 0 0 0-2-2zm0 1.5a.8.8 0 1 1 0 1.6.8.8 0 0 1 0-1.6zM12 8.5a2.5 2.5 0 1 1 0 5 2.5 2.5 0 0 1 0-5zm0 6.5c2.67 0 5 1.26 5 3v1H7v-1c0-1.74 2.33-3 5-3z"/>
                                </svg>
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

    <!-- Dữ liệu tìm kiếm realtime cho toàn bộ phim và rạp -->
    <script>
    document.querySelectorAll('.cinema-region-item').forEach(function(item) {
        item.addEventListener('mouseenter', function() {
            var targetId = this.getAttribute('data-region-target');
            document.querySelectorAll('.cinema-region-item').forEach(function(el) { el.classList.remove('active'); });
            document.querySelectorAll('.cinema-region-panel').forEach(function(el) { el.classList.remove('active'); });
            this.classList.add('active');
            var panel = document.getElementById(targetId);
            if (panel) panel.classList.add('active');
        });
    });
    </script>
    <script id="searchAllData" type="application/json">
    <?= json_encode([
        'movies' => array_map(function($m) {
            return [
                'id' => (int)$m['id'],
                'title' => $m['title'],
                'poster' => $m['poster'],
                'genre' => $m['genre_name'] ?? 'Tình Cảm',
                'duration' => (int)$m['duration'],
                'age_badge' => $m['age_badge'] ?? 'T18',
                'rating' => $m['rating'] ?? '8.5'
            ];
        }, $allSearchMovies ?? []),
        'cinemas' => array_map(function($c) {
            return [
                'id' => (int)$c['id'],
                'name' => $c['name'],
                'address' => $c['address']
            ];
        }, $allSearchCinemas ?? [])
    ], JSON_UNESCAPED_UNICODE) ?>
    </script>

    <!-- Script xử lý tìm kiếm realtime khi nhập từng chữ -->
    <script>
    (function() {
        const searchWrap = document.getElementById('headerSearchWrap');
        const searchForm = document.getElementById('headerSearchForm');
        const searchInput = document.getElementById('headerSearchInput');
        const clearBtn = document.getElementById('searchClearBtn');
        const dropdown = document.getElementById('searchDropdown');
        const dropdownBody = document.getElementById('searchDropdownBody');
        const resultCount = document.getElementById('searchResultCount');
        const dropdownFooter = document.getElementById('searchDropdownFooter');

        if (!searchInput || !dropdown) return;

        let searchData = { movies: [], cinemas: [] };
        try {
            const raw = document.getElementById('searchAllData');
            if (raw) {
                searchData = JSON.parse(raw.textContent);
            }
        } catch(e) {}

        function removeVietnameseTones(str) {
            if (!str) return '';
            str = str.replace(/à|á|ạ|ả|ã|â|ầ|ấ|ậ|ẩ|ẫ|ă|ằ|ắ|ặ|ẳ|ẵ/g, "a");
            str = str.replace(/è|é|ẹ|ẻ|ẽ|ê|ề|ế|ệ|ể|ễ/g, "e");
            str = str.replace(/ì|í|ị|ỉ|ĩ/g, "i");
            str = str.replace(/ò|ó|ọ|ỏ|õ|ô|ồ|ố|ộ|ổ|ỗ|ơ|ờ|ớ|ợ|ở|ỡ/g, "o");
            str = str.replace(/ù|ú|ụ|ủ|ũ|ư|ừ|ứ|ự|ử|ữ/g, "u");
            str = str.replace(/ỳ|ý|ỵ|ỷ|ỹ/g, "y");
            str = str.replace(/đ/g, "d");
            str = str.replace(/À|Á|Ả|Ã|Ạ|Â|Ầ|Ấ|Ậ|Ẩ|Ẫ|Ă|Ằ|Ắ|Ặ|Ẳ|Ẵ/g, "A");
            str = str.replace(/È|É|Ẻ|Ẽ|Ẹ|Ê|Ề|Ế|Ệ|Ể|Ễ/g, "E");
            str = str.replace(/Ì|Í|Ỉ|Ĩ|Ị/g, "I");
            str = str.replace(/Ò|Ó|Ỏ|Õ|Ọ|Ô|Ồ|Ố|Ộ|Ổ|Ỗ|Ơ|Ờ|Ớ|Ợ|Ở|Ỡ/g, "O");
            str = str.replace(/Ù|Ú|Ủ|Ũ|Ụ|Ư|Ừ|Ứ|Ự|Ử|Ữ/g, "U");
            str = str.replace(/Ỳ|Ý|Ỷ|Ỹ|Ỵ/g, "Y");
            str = str.replace(/Đ/g, "D");
            return str;
        }

        function escapeHtml(str) {
            if (!str) return '';
            return String(str)
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#039;');
        }

        function highlightMatch(text, query) {
            if (!query || !text) return escapeHtml(text);
            const normText = removeVietnameseTones(text).toLowerCase();
            const normQuery = removeVietnameseTones(query).toLowerCase();
            const idx = normText.indexOf(normQuery);
            if (idx === -1) return escapeHtml(text);
            const before = text.substring(0, idx);
            const match = text.substring(idx, idx + query.length);
            const after = text.substring(idx + query.length);
            return `${escapeHtml(before)}<span class="search-highlight">${escapeHtml(match)}</span>${escapeHtml(after)}`;
        }

        // Lọc realtime danh sách phim ngoài trang chủ nếu đang ở trang chủ (chỉ lọc theo tên phim)
        function filterHomepageGrid(query) {
            const gridPanes = document.querySelectorAll('.tab-movie-pane');
            if (!gridPanes || gridPanes.length === 0) return;

            const normQuery = removeVietnameseTones(query).toLowerCase().trim();

            // Đóng bất kỳ khung suất chiếu nào đang mở
            document.querySelectorAll('.movie-card.is-selected').forEach(c => c.classList.remove('is-selected'));
            document.querySelectorAll('.movie-showtime-drawer').forEach(d => d.style.display = 'none');

            gridPanes.forEach(pane => {
                const cards = pane.querySelectorAll('.movie-card');
                let visibleCount = 0;
                cards.forEach(card => {
                    const title = card.querySelector('.movie-title a')?.textContent || '';
                    const normTitle = removeVietnameseTones(title).toLowerCase();

                    // Chỉ kiểm tra theo tên phim
                    if (!normQuery || normTitle.includes(normQuery)) {
                        card.style.display = '';
                        visibleCount++;
                    } else {
                        card.style.display = 'none';
                    }
                });

                // Hiển thị thông báo nếu không có phim nào phù hợp
                let emptyMsg = pane.querySelector('.live-search-empty');
                if (visibleCount === 0 && normQuery) {
                    if (!emptyMsg) {
                        emptyMsg = document.createElement('div');
                        emptyMsg.className = 'empty-state live-search-empty';
                        emptyMsg.style.width = '100%';
                        emptyMsg.style.margin = '30px 0';
                        pane.querySelector('.movie-grid')?.appendChild(emptyMsg);
                    }
                    emptyMsg.innerHTML = `<p>Không tìm thấy bộ phim nào phù hợp với từ khóa "<strong>${escapeHtml(query)}</strong>".</p>`;
                    emptyMsg.style.display = 'block';
                } else if (emptyMsg) {
                    emptyMsg.style.display = 'none';
                }
            });
        }

        function doSearch() {
            const query = searchInput.value.trim();
            const normQuery = removeVietnameseTones(query).toLowerCase();

            // Ẩn/hiện nút xóa tìm kiếm
            if (clearBtn) {
                clearBtn.style.display = query ? 'inline-block' : 'none';
            }

            // Lọc trực tiếp trên danh sách phim ngoài trang chủ (chỉ theo tên phim)
            filterHomepageGrid(query);

            if (!query) {
                dropdown.style.display = 'none';
                return;
            }

            // Tìm phim khớp: CHỈ tìm theo TÊN PHIM (không tìm theo thể loại để tránh trùng chữ ngoài ý muốn)
            const matchedMovies = searchData.movies.filter(m => {
                const normTitle = removeVietnameseTones(m.title).toLowerCase();
                return normTitle.includes(normQuery);
            });

            // Tìm rạp khớp: CHỈ tìm theo TÊN RẠP (không tìm theo địa chỉ ngõ/phường/quận)
            const matchedCinemas = searchData.cinemas.filter(c => {
                const normName = removeVietnameseTones(c.name).toLowerCase();
                return normName.includes(normQuery);
            });

            const totalMatches = matchedMovies.length + matchedCinemas.length;

            if (totalMatches === 0) {
                resultCount.textContent = 'Kết quả gợi ý';
                dropdownBody.innerHTML = `
                    <div class="search-empty-box">
                        <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <circle cx="11" cy="11" r="8"></circle>
                            <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                        </svg>
                        <p>Không tìm thấy phim hoặc cụm rạp nào phù hợp với "<strong>${escapeHtml(query)}</strong>"</p>
                    </div>
                `;
                dropdownFooter.style.display = 'none';
                dropdown.style.display = 'flex';
                return;
            }

            resultCount.textContent = `Tìm thấy ${totalMatches} kết quả phù hợp`;

            let html = '';

            // Phim có khớp thì MỚI hiện mục Phim, không khớp thì TUYỆT ĐỐI KHÔNG HIỆN
            if (matchedMovies.length > 0) {
                html += `<div class="search-dropdown-section-title">Phim (${matchedMovies.length})</div>`;
                matchedMovies.slice(0, 6).forEach(m => {
                    html += `
                        <a href="index.php?action=detail&id=${m.id}" class="search-item" data-type="movie">
                            <img src="${escapeHtml(m.poster)}" alt="${escapeHtml(m.title)}" class="search-item-thumb">
                            <div class="search-item-info">
                                <div class="search-item-title">${highlightMatch(m.title, query)}</div>
                                <div class="search-item-meta">
                                    <span class="search-item-badge">${escapeHtml(m.age_badge)}</span>
                                    <span>${escapeHtml(m.genre)}</span>
                                    <span>•</span>
                                    <span>${m.duration} phút</span>
                                    <span>•</span>
                                    <span class="search-item-rating">★ ${escapeHtml(m.rating)}</span>
                                </div>
                            </div>
                        </a>
                    `;
                });
            }

            // Cụm rạp có khớp thì MỚI hiện mục Cụm rạp, không khớp thì TUYỆT ĐỐI KHÔNG HIỆN
            if (matchedCinemas.length > 0) {
                html += `<div class="search-dropdown-section-title">Cụm rạp (${matchedCinemas.length})</div>`;
                matchedCinemas.slice(0, 4).forEach(c => {
                    html += `
                        <a href="index.php?cinema_id=${c.id}" class="search-cinema-item" data-type="cinema">
                            <div class="search-cinema-icon">📍</div>
                            <div class="search-item-info">
                                <div class="search-cinema-title">${highlightMatch(c.name, query)}</div>
                                <div class="search-cinema-addr">${escapeHtml(c.address)}</div>
                            </div>
                        </a>
                    `;
                });
            }

            dropdownBody.innerHTML = html;

            // Cập nhật link xem tất cả ở chân dropdown
            dropdownFooter.href = `index.php?keyword=${encodeURIComponent(query)}`;
            dropdownFooter.querySelector('span').textContent = `Xem tất cả ${totalMatches} kết quả cho "${query}"`;
            dropdownFooter.style.display = 'flex';

            dropdown.style.display = 'flex';
        }

        // Sự kiện gõ phím tức thì (cả input và keyup)
        searchInput.addEventListener('input', doSearch);
        searchInput.addEventListener('keyup', function(e) {
            if (e.key !== 'ArrowDown' && e.key !== 'ArrowUp' && e.key !== 'Enter' && e.key !== 'Escape') {
                doSearch();
            }
        });

        // Khi bấm vào ô tìm kiếm nếu có text thì hiện lại kết quả
        searchInput.addEventListener('focus', function() {
            if (this.value.trim()) {
                doSearch();
            }
        });

        // Nút xóa nhanh
        if (clearBtn) {
            clearBtn.addEventListener('click', function() {
                searchInput.value = '';
                searchInput.focus();
                doSearch();
            });
        }

        // Bấm ra ngoài thì đóng dropdown
        document.addEventListener('click', function(e) {
            if (!searchWrap.contains(e.target)) {
                dropdown.style.display = 'none';
            }
        });

        // Hỗ trợ phím Escape và mũi tên lên/xuống
        searchInput.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                dropdown.style.display = 'none';
                return;
            }

            const items = dropdownBody.querySelectorAll('.search-item, .search-cinema-item');
            if (!items || items.length === 0 || dropdown.style.display === 'none') return;

            let activeIdx = -1;
            items.forEach((item, idx) => {
                if (item.classList.contains('is-active')) activeIdx = idx;
            });

            if (e.key === 'ArrowDown') {
                e.preventDefault();
                if (activeIdx >= 0) items[activeIdx].classList.remove('is-active');
                activeIdx = (activeIdx + 1) % items.length;
                items[activeIdx].classList.add('is-active');
                items[activeIdx].scrollIntoView({ block: 'nearest' });
            } else if (e.key === 'ArrowUp') {
                e.preventDefault();
                if (activeIdx >= 0) items[activeIdx].classList.remove('is-active');
                activeIdx = (activeIdx - 1 + items.length) % items.length;
                items[activeIdx].classList.add('is-active');
                items[activeIdx].scrollIntoView({ block: 'nearest' });
            } else if (e.key === 'Enter') {
                if (activeIdx >= 0 && items[activeIdx]) {
                    e.preventDefault();
                    items[activeIdx].click();
                }
            }
        });

        // Khởi động nếu đã có từ khóa từ trước (ví dụ vừa tải trang tìm kiếm)
        if (searchInput.value.trim()) {
            if (clearBtn) clearBtn.style.display = 'inline-block';
        }
    })();
    </script>
    <?php
    $currentAction = $_GET['action'] ?? 'home';
    $isGenreFilterPage = ($currentAction === 'home' && empty($_GET['cinema_id']) && (
        (isset($_GET['view']) && $_GET['view'] === 'genres') ||
        (isset($_GET['genre_id']) && $_GET['genre_id'] !== '') ||
        (isset($_GET['country']) && $_GET['country'] !== '') ||
        (isset($_GET['show_status']) && $_GET['show_status'] !== '')
    ));
    ?>
    <?php if ($currentAction === 'home' && !$isGenreFilterPage): ?>
        <div class="sub-header-banner">
            <span>PHIM HOT TẠI RẠP</span>
        </div>

        <!-- Banner Slider 3 ảnh đồng đều, lộ 2 mép trái/phải và tự động trượt mỗi 3 giây -->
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
                            <img src="assets/banner3.png" alt="Án Mạng Karaoke">
                        </a>
                    </div>
                </div>
            </div>

            <!-- Nút mũi tên điều hướng trái / phải -->
            <button type="button" class="carousel-arrow prev" id="carouselPrev" aria-label="Ảnh trước">‹</button>
            <button type="button" class="carousel-arrow next" id="carouselNext" aria-label="Ảnh tiếp">›</button>

            <!-- 3 chấm tròn dưới giữa -->
            <div class="carousel-dots" id="carouselDots">
                <button type="button" class="dot active" data-slide="0" aria-label="Slide 1"></button>
                <button type="button" class="dot" data-slide="1" aria-label="Slide 2"></button>
                <button type="button" class="dot" data-slide="2" aria-label="Slide 3"></button>
            </div>
        </section>

        <script>
        (function() {
            const track = document.getElementById('carouselTrack');
            const prevBtn = document.getElementById('carouselPrev');
            const nextBtn = document.getElementById('carouselNext');
            const dots = document.querySelectorAll('#carouselDots .dot');
            if (!track) return;

            const origSlides = Array.from(track.children);
            const total = origSlides.length; // 3 ảnh

            // Nhân bản các slide ở đầu và cuối để trượt vòng lặp mượt mà và luôn có ảnh ở 2 bên mép
            origSlides.forEach(s => track.appendChild(s.cloneNode(true)));
            origSlides.slice().reverse().forEach(s => track.insertBefore(s.cloneNode(true), track.firstChild));

            let currentIndex = total; // Bắt đầu ở slide chính đầu tiên (vị trí index 3)
            let isTransitioning = false;
            let autoTimer = null;

            function updateCarousel(animate = true) {
                const allSlides = track.querySelectorAll('.carousel-slide');
                const slideWidth = allSlides[0].offsetWidth;
                const gap = 24; // Khoảng cách giữa các ảnh
                const viewportWidth = track.parentElement.offsetWidth;

                track.style.transition = animate ? 'transform 0.55s cubic-bezier(0.25, 0.8, 0.25, 1)' : 'none';
                const offset = (viewportWidth - slideWidth) / 2 - currentIndex * (slideWidth + gap);
                track.style.transform = `translate3d(${offset}px, 0, 0)`;

                const realIdx = ((currentIndex - total) % total + total) % total;
                dots.forEach((d, idx) => d.classList.toggle('active', idx === realIdx));
            }

            function moveNext() {
                if (isTransitioning) return;
                isTransitioning = true;
                currentIndex++;
                updateCarousel(true);
            }

            function movePrev() {
                if (isTransitioning) return;
                isTransitioning = true;
                currentIndex--;
                updateCarousel(true);
            }

            track.addEventListener('transitionend', () => {
                isTransitioning = false;
                if (currentIndex >= total * 2) {
                    currentIndex -= total;
                    updateCarousel(false);
                } else if (currentIndex < total) {
                    currentIndex += total;
                    updateCarousel(false);
                }
            });

            function startAutoPlay() {
                stopAutoPlay();
                autoTimer = setInterval(moveNext, 3000); // Tự động chuyển ảnh sau 3 giây
            }

            function stopAutoPlay() {
                if (autoTimer) clearInterval(autoTimer);
            }

            nextBtn.addEventListener('click', () => {
                moveNext();
                startAutoPlay();
            });

            prevBtn.addEventListener('click', () => {
                movePrev();
                startAutoPlay();
            });

            dots.forEach(dot => {
                dot.addEventListener('click', () => {
                    if (isTransitioning) return;
                    const target = parseInt(dot.getAttribute('data-slide'), 10);
                    currentIndex = total + target;
                    updateCarousel(true);
                    startAutoPlay();
                });
            });

            window.addEventListener('resize', () => updateCarousel(false));
            window.addEventListener('load', () => {
                updateCarousel(false);
                startAutoPlay();
            });
            updateCarousel(false);
            startAutoPlay();
        })();
        </script>
    <?php endif; ?>
    <main class="container main-content">
