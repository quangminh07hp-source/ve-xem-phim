<?php
$tabGroups = [
    'now'      => $movies,
    'coming'   => array_reverse($movies),
    'favorite' => $movies
];
?>

<!-- Thanh 3 Tab dưới phần hình ảnh: Phim đang chiếu | Phim sắp chiếu | Phim được yêu thích -->
<div class="movie-category-tabs" id="movieCategoryTabs">
    <button type="button" class="category-tab active" data-tab="now">
        <span>Phim đang chiếu</span>
    </button>
    <button type="button" class="category-tab" data-tab="coming">
        <span>Phim sắp chiếu</span>
    </button>
    <button type="button" class="category-tab" data-tab="favorite">
        <span>Phim được yêu thích</span>
    </button>
</div>

<!-- Danh sách Phim theo từng Tab (Chuyển đổi tức thì không tải lại trang, không bị giật lên trên) -->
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
                            <div class="movie-poster" role="button" tabindex="0" title="Bấm vào poster để xem suất chiếu">
                                <img src="<?= htmlspecialchars($m['poster']) ?>" alt="<?= htmlspecialchars($m['title']) ?>">
                                
                                <!-- Nhãn độ tuổi -->
                                <span class="genre-badge"><?= htmlspecialchars($m['age_badge'] ?? 'T18') ?></span>

                                <!-- Điểm đánh giá sao vàng như ảnh mẫu -->
                                <?php if (!empty($m['rating'])): ?>
                                    <div class="poster-rating-badge">
                                        <span class="rating-star">★</span>
                                        <span><?= htmlspecialchars($m['rating']) ?></span>
                                    </div>
                                <?php endif; ?>

                                <!-- Lớp phủ Xanh và Tick Tròn Màu Cam khi click chọn phim -->
                                <div class="poster-selected-overlay">
                                    <div class="selected-check-circle">
                                        <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="#ffffff" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round">
                                            <polyline points="20 6 9 17 4 12"></polyline>
                                        </svg>
                                    </div>
                                </div>

                                <!-- Lớp phủ khi di chuột: Mua vé & Chi tiết -->
                                <div class="movie-hover-overlay">
                                    <button type="button" class="poster-buy-btn trigger-showtime-btn" data-movie-id="<?= $m['id'] ?>">
                                        <svg width="18" height="14" viewBox="0 0 24 18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M2 4a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v2.5a2.5 2.5 0 0 0 0 5V14a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2v-2.5a2.5 2.5 0 0 0 0-5V4z"/>
                                            <rect x="7" y="6" width="10" height="6" rx="1"/>
                                        </svg>
                                        <span>Mua vé</span>
                                    </button>
                                    <a href="index.php?action=detail&id=<?= $m['id'] ?><?= $cinemaId ? '&cinema_id='.$cinemaId : '' ?>#trailer" class="poster-detail-btn">
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor">
                                            <path d="M8 5v14l11-7z"/>
                                        </svg>
                                        <span>Chi tiết</span>
                                    </a>
                                </div>
                            </div>
                            <div class="movie-info">
                                <h3 class="movie-title">
                                    <a href="index.php?action=detail&id=<?= $m['id'] ?><?= $cinemaId ? '&cinema_id='.$cinemaId : '' ?>">
                                        <?= htmlspecialchars($m['title']) ?>
                                    </a>
                                </h3>
                                <div class="movie-meta">
                                    <div class="movie-meta-item">
                                        <span class="meta-label">Thể loại:</span>
                                        <span class="meta-val"><?= htmlspecialchars($m['genre_name'] ?? 'Tình Cảm') ?></span>
                                    </div>
                                    <div class="movie-meta-item">
                                        <span class="meta-label">Thời lượng:</span>
                                        <span class="meta-val"><?= (int)$m['duration'] ?> phút</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    <?php endforeach; ?>
</section>

<!-- Dữ liệu suất chiếu để mở trực tiếp dưới hàng phim mà không cần tải lại trang -->
<script>
window.movieShowtimesData = <?= json_encode($allShowtimes ?? [], JSON_UNESCAPED_UNICODE) ?>;
window.currentCinemaFilter = <?= json_encode($cinemaId ?? null) ?>;

// Chuyển Tab danh sách phim
document.querySelectorAll('#movieCategoryTabs .category-tab').forEach(btn => {
    btn.addEventListener('click', function() {
        const targetTab = this.getAttribute('data-tab');

        // Đổi trạng thái active của nút Tab
        document.querySelectorAll('#movieCategoryTabs .category-tab').forEach(b => b.classList.remove('active'));
        this.classList.add('active');

        // Đóng các khung suất chiếu đang mở khi đổi Tab
        document.querySelectorAll('.movie-card.is-selected').forEach(c => c.classList.remove('is-selected'));
        document.querySelectorAll('.movie-showtime-drawer').forEach(d => d.style.display = 'none');

        // Hiển thị danh sách phim tương ứng ngay tại chỗ mà không cuộn/tải lại trang
        document.querySelectorAll('.tab-movie-pane').forEach(pane => {
            pane.style.display = (pane.id === 'tab-pane-' + targetTab) ? 'block' : 'none';
        });
    });
});

// Xử lý tạo và hiển thị Khung Suất Chiếu có mũi tên chỉ thẳng vào phim
(function() {
    let currentSelectedCard = null;

    // Tìm thẻ phim cuối cùng trong hàng của phim được click
    function getLastCardInRow(card) {
        const grid = card.closest('.movie-grid');
        if (!grid) return card;
        const cards = Array.from(grid.querySelectorAll('.movie-card'));
        const cardTop = card.offsetTop;
        const rowCards = cards.filter(c => Math.abs(c.offsetTop - cardTop) < 14);
        return rowCards[rowCards.length - 1] || card;
    }

    // Cập nhật vị trí mũi tên luôn chỉ vào chính giữa phim đang chọn
    function updateArrowPosition(card, drawer) {
        const arrow = drawer.querySelector('.drawer-arrow');
        if (!arrow || !card) return;

        const cardRect = card.getBoundingClientRect();
        const drawerRect = drawer.getBoundingClientRect();

        // Tâm của card so với mép trái của drawer
        const cardCenter = (cardRect.left + cardRect.width / 2) - drawerRect.left;
        const arrowLeft = Math.max(12, Math.min(drawerRect.width - 32, cardCenter - 10));
        arrow.style.left = arrowLeft + 'px';
    }

    // Lấy hoặc tạo mới khung drawer trong grid hiện tại
    function getOrCreateDrawer(grid) {
        let drawer = grid.querySelector('.movie-showtime-drawer');
        if (!drawer) {
            drawer = document.createElement('div');
            drawer.className = 'movie-showtime-drawer';
            drawer.style.display = 'none';
            drawer.innerHTML = `
                <div class="drawer-arrow"></div>
                <div class="drawer-header">
                    <h4 class="drawer-title">Suất chiếu</h4>
                    <button type="button" class="drawer-close-btn" title="Đóng">&times;</button>
                </div>
                <div class="drawer-schedules"></div>
            `;
            drawer.querySelector('.drawer-close-btn').addEventListener('click', function() {
                closeDrawer(grid);
            });
            grid.appendChild(drawer);
        }
        return drawer;
    }

    // Đóng khung suất chiếu
    function closeDrawer(grid) {
        if (!grid) return;
        const drawer = grid.querySelector('.movie-showtime-drawer');
        if (drawer) {
            drawer.style.display = 'none';
        }
        grid.querySelectorAll('.movie-card.is-selected').forEach(c => c.classList.remove('is-selected'));
        currentSelectedCard = null;
    }

    // Điền dữ liệu suất chiếu vào khung (chỉ 1 dòng 2D Phụ Đề và danh sách giờ chiếu, không hiện tên/địa chỉ rạp)
    function populateShowtimes(movieId, card, drawer) {
        const schedulesContainer = drawer.querySelector('.drawer-schedules');
        const times = (window.movieShowtimesData && window.movieShowtimesData[movieId]) ? window.movieShowtimesData[movieId] : [];

        if (!times || times.length === 0) {
            schedulesContainer.innerHTML = '<div class="drawer-empty-msg">Hiện chưa có suất chiếu hôm nay cho bộ phim này. Quý khách vui lòng quay lại sau.</div>';
            return;
        }

        // Sắp xếp các suất chiếu theo thứ tự giờ chiếu tăng dần
        const sortedTimes = [...times].sort((a, b) => {
            const tA = (a.show_time || '').replace(/:/g, '');
            const tB = (b.show_time || '').replace(/:/g, '');
            return tA.localeCompare(tB);
        });

        // Lọc giờ chiếu duy nhất để hiển thị gọn gàng
        const uniqueTimes = [];
        const seenTimes = new Set();
        sortedTimes.forEach(st => {
            const timeText = st.formatted_time || (st.show_time ? st.show_time.substring(0, 5) : '19:00');
            if (!seenTimes.has(timeText)) {
                seenTimes.add(timeText);
                uniqueTimes.push({ id: st.id, time: timeText });
            }
        });

        // Chỉ hiển thị đúng 1 dòng "2D Phụ Đề" và các nút giờ chiếu (như ảnh mẫu)
        let html = `
            <div class="drawer-schedule-row">
                <div class="drawer-format-label">2D Phụ Đề</div>
                <div class="drawer-times-list">
        `;

        uniqueTimes.forEach(item => {
            html += `<a href="index.php?action=seats&showtime_id=${item.id}" class="drawer-time-btn">
                        ${item.time}
                     </a>`;
        });

        html += `
                </div>
            </div>
        `;

        schedulesContainer.innerHTML = html;
    }

    // Kích hoạt hoặc đóng suất chiếu cho 1 phim
    function toggleCard(card) {
        const grid = card.closest('.movie-grid');
        if (!grid) return;
        const movieId = card.getAttribute('data-movie-id');
        const drawer = getOrCreateDrawer(grid);

        // Nếu bấm lại chính phim đang chọn -> đóng lại
        if (card.classList.contains('is-selected')) {
            closeDrawer(grid);
            return;
        }

        // Bỏ chọn các phim khác trong grid này
        grid.querySelectorAll('.movie-card.is-selected').forEach(c => c.classList.remove('is-selected'));
        card.classList.add('is-selected');
        currentSelectedCard = card;

        // Tìm thẻ cuối cùng của hàng chứa phim này và di chuyển drawer ra sau nó
        const lastCard = getLastCardInRow(card);
        if (drawer.previousElementSibling !== lastCard) {
            lastCard.after(drawer);
        }

        // Đổ dữ liệu suất chiếu
        populateShowtimes(movieId, card, drawer);

        // Hiển thị khung drawer (các phim ở các hàng dưới sẽ tự động di chuyển xuống dưới)
        drawer.style.display = 'block';

        // Cập nhật vị trí mũi tên chỉ thẳng vào phim
        requestAnimationFrame(() => {
            updateArrowPosition(card, drawer);
        });
    }

    // Lắng nghe sự kiện click vào poster phim hoặc nút Mua vé
    document.addEventListener('click', function(e) {
        // Nếu click vào nút "Chi tiết" thì để thẻ link dẫn đến trailer bình thường
        if (e.target.closest('.poster-detail-btn')) {
            return;
        }

        const buyBtn = e.target.closest('.trigger-showtime-btn');
        const poster = e.target.closest('.movie-poster');

        if (buyBtn || poster) {
            const card = (buyBtn || poster).closest('.movie-card');
            if (!card) return;

            e.preventDefault();
            e.stopPropagation();
            toggleCard(card);
        }
    });

    // Cập nhật lại vị trí mũi tên khi resize màn hình
    window.addEventListener('resize', function() {
        if (currentSelectedCard) {
            const grid = currentSelectedCard.closest('.movie-grid');
            if (grid) {
                const drawer = grid.querySelector('.movie-showtime-drawer');
                if (drawer && drawer.style.display !== 'none') {
                    const lastCard = getLastCardInRow(currentSelectedCard);
                    if (drawer.previousElementSibling !== lastCard) {
                        lastCard.after(drawer);
                    }
                    updateArrowPosition(currentSelectedCard, drawer);
                }
            }
        }
    });
})();
</script>
