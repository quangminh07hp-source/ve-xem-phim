<?php
$dayNames = [
    0 => 'Chủ Nhật', 1 => 'Thứ Hai', 2 => 'Thứ Ba', 3 => 'Thứ Tư',
    4 => 'Thứ Năm', 5 => 'Thứ Sáu', 6 => 'Thứ Bảy'
];
$todayStr = date('Y-m-d');
$dateList = [];
for ($i = 0; $i < 6; $i++) {
    $ts = strtotime("+$i days", strtotime($todayStr));
    $dateList[] = [
        'date' => date('Y-m-d', $ts),
        'label' => ($i === 0) ? 'Hôm Nay' : $dayNames[(int)date('w', $ts)],
        'sub' => date('d/m', $ts)
    ];
}
?>

<section class="qb-section">
    <!-- Thanh bước đặt vé -->
    <div class="qb-stepper">
        <span class="qb-step is-active">Chọn phim / Rạp / Suất</span>
        <span class="qb-step">Chọn ghế</span>
        <span class="qb-step">Chọn thức ăn</span>
        <span class="qb-step">Thanh toán</span>
        <span class="qb-step">Xác nhận</span>
    </div>

    <div class="qb-layout">
        <!-- Cột trái: 3 khung chọn Vị trí, Phim, Suất -->
        <div class="qb-left">
            <!-- 1. Chọn vị trí (6 thành phố) -->
            <div class="qb-accordion-card is-open" id="qbCardCity">
                <button type="button" class="qb-accordion-header" data-target="qbCardCity">
                    <span class="qb-acc-title">Chọn vị trí <small id="qbSelectedCityLabel"></small></span>
                    <span class="qb-arrow-btn" aria-hidden="true">▲</span>
                </button>
                <div class="qb-accordion-body">
                    <div class="qb-city-list" id="qbCityList">
                        <?php foreach ($cities as $cityName): ?>
                            <button type="button" class="qb-city-btn" data-city="<?= htmlspecialchars($cityName) ?>">
                                <?= htmlspecialchars($cityName) ?>
                            </button>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <!-- 2. Chọn phim -->
            <div class="qb-accordion-card" id="qbCardMovie">
                <button type="button" class="qb-accordion-header" data-target="qbCardMovie">
                    <span class="qb-acc-title">Chọn phim <small id="qbSelectedMovieLabel"></small></span>
                    <span class="qb-arrow-btn" aria-hidden="true">▼</span>
                </button>
                <div class="qb-accordion-body">
                    <div class="qb-movie-grid" id="qbMovieGrid">
                        <?php foreach ($movies as $m): ?>
                            <button type="button"
                                    class="qb-movie-item"
                                    data-movie-id="<?= (int)$m['id'] ?>"
                                    data-title="<?= htmlspecialchars($m['title']) ?>"
                                    data-poster="<?= htmlspecialchars($m['poster']) ?>"
                                    data-age="<?= htmlspecialchars($m['age_badge'] ?? 'T16') ?>">
                                <img src="<?= htmlspecialchars($m['poster']) ?>" alt="<?= htmlspecialchars($m['title']) ?>">
                                <div class="qb-movie-info">
                                    <span class="qb-movie-name"><?= htmlspecialchars($m['title']) ?></span>
                                    <span class="qb-movie-meta"><span class="material-symbols-outlined mi mi-fill" aria-hidden="true">star</span> <?= htmlspecialchars($m['rating'] ?? '8.5') ?> • <?= htmlspecialchars($m['age_badge'] ?? 'T16') ?></span>
                                </div>
                            </button>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <!-- 3. Chọn suất -->
            <div class="qb-accordion-card" id="qbCardShowtime">
                <button type="button" class="qb-accordion-header" data-target="qbCardShowtime">
                    <span class="qb-acc-title">Chọn suất <small id="qbSelectedShowtimeLabel"></small></span>
                    <span class="qb-arrow-btn" aria-hidden="true">▼</span>
                </button>
                <div class="qb-accordion-body">
                    <div class="qb-date-tabs" id="qbDateTabs">
                        <?php foreach ($dateList as $idx => $d): ?>
                            <button type="button"
                                    class="qb-date-btn <?= $idx === 0 ? 'is-active' : '' ?>"
                                    data-date="<?= htmlspecialchars($d['date']) ?>">
                                <span><?= $d['label'] ?></span>
                                <small><?= $d['sub'] ?></small>
                            </button>
                        <?php endforeach; ?>
                    </div>
                    <div id="qbShowtimeContainer" class="qb-showtime-container">
                        <p class="qb-hint">Vui lòng chọn vị trí và phim trước để xem suất chiếu.</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Cột phải: Tóm tắt đặt vé -->
        <aside class="qb-right">
            <div class="qb-summary-card">
                <div class="qb-summary-top-bar"></div>
                <div class="qb-summary-movie">
                    <div class="qb-summary-poster" id="qbSummaryPoster">
                        <svg width="42" height="42" viewBox="0 0 24 24" fill="none" stroke="#94a3b8" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M4 11v8a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-8H4z"/>
                            <path d="m4 11-.88-2.87a2 2 0 0 1 1.33-2.5l11.48-3.5a2 2 0 0 1 2.5 1.32l.87 2.87L4 11z"/>
                            <path d="m6.6 4.99 3.38 4.2"/>
                            <path d="m11.86 3.38 3.38 4.2"/>
                        </svg>
                    </div>
                    <div class="qb-summary-title-wrap">
                        <div class="qb-summary-title" id="qbSummaryTitle">-</div>
                        <div class="qb-summary-sub" id="qbSummarySub"></div>
                    </div>
                </div>
                <div class="qb-summary-divider"></div>
                <div class="qb-summary-total">
                    <span>Tổng cộng</span>
                    <strong id="qbSummaryTotal">0 đ</strong>
                </div>
            </div>

            <div class="qb-summary-actions">
                <a href="index.php" class="qb-back-link">Quay lại</a>
                <a href="javascript:void(0)" class="qb-next-btn is-disabled" id="qbContinueBtn">Tiếp tục</a>
            </div>
        </aside>
    </div>
</section>

<script>
(function() {
    var state = {
        city: '',
        movieId: 0,
        movieTitle: '',
        moviePoster: '',
        movieAge: '',
        activeDate: <?= json_encode($todayStr) ?>,
        cinemas: [],
        showtimeId: 0,
        cinemaName: '',
        showTime: '',
        price: 0
    };

    function setCardOpen(cardId, open) {
        var card = document.getElementById(cardId);
        if (!card) return;
        card.classList.toggle('is-open', open);
        var arrow = card.querySelector('.qb-arrow-btn');
        if (arrow) arrow.textContent = open ? '▲' : '▼';
    }

    document.querySelectorAll('.qb-accordion-header').forEach(function(btn) {
        btn.addEventListener('click', function() {
            var targetId = btn.getAttribute('data-target');
            var card = document.getElementById(targetId);
            if (!card) return;
            setCardOpen(targetId, !card.classList.contains('is-open'));
        });
    });

    function updateSummary() {
        var posterEl = document.getElementById('qbSummaryPoster');
        var titleEl = document.getElementById('qbSummaryTitle');
        var subEl = document.getElementById('qbSummarySub');
        var totalEl = document.getElementById('qbSummaryTotal');
        var nextBtn = document.getElementById('qbContinueBtn');

        if (state.moviePoster) {
            posterEl.innerHTML = '<img src="' + state.moviePoster + '" alt="">';
        }
        titleEl.textContent = state.movieTitle || '-';

        var parts = [];
        if (state.city) parts.push(state.city);
        if (state.cinemaName) parts.push(state.cinemaName);
        if (state.showTime) parts.push('Suất: ' + state.showTime + ' (' + state.activeDate.split('-').reverse().join('/') + ')');
        subEl.textContent = parts.join(' • ');

        totalEl.textContent = '0 đ';

        if (state.showtimeId > 0) {
            nextBtn.classList.remove('is-disabled');
            nextBtn.href = 'index.php?action=seats&showtime_id=' + state.showtimeId + '&flow=quick';
        } else {
            nextBtn.classList.add('is-disabled');
            nextBtn.href = 'javascript:void(0)';
        }
    }

    function renderShowtimes() {
        var container = document.getElementById('qbShowtimeContainer');
        if (!state.city || !state.movieId) {
            container.innerHTML = '<p class="qb-hint">Vui lòng chọn vị trí và phim trước để xem suất chiếu.</p>';
            return;
        }

        var html = '';
        var hasAny = false;
        state.cinemas.forEach(function(c) {
            var dayItems = c.items.filter(function(it) { return it.show_date === state.activeDate; });
            if (!dayItems.length) return;
            hasAny = true;
            html += '<div class="qb-cinema-row"><div class="qb-cinema-name">' + c.cinema_name + '</div><div class="qb-time-list">';
            dayItems.forEach(function(it) {
                var act = (state.showtimeId === it.id) ? ' is-selected' : '';
                html += '<button type="button" class="qb-time-btn' + act + '" data-st-id="' + it.id + '" data-cinema="' + c.cinema_name.replace(/"/g, '&quot;') + '" data-time="' + it.show_time + '" data-price="' + it.price + '">' + it.show_time + '</button>';
            });
            html += '</div></div>';
        });

        container.innerHTML = hasAny ? html : '<p class="qb-hint">Không có suất chiếu phù hợp cho ngày đã chọn.</p>';

        container.querySelectorAll('.qb-time-btn').forEach(function(tbtn) {
            tbtn.addEventListener('click', function() {
                container.querySelectorAll('.qb-time-btn').forEach(function(x) { x.classList.remove('is-selected'); });
                tbtn.classList.add('is-selected');
                state.showtimeId = parseInt(tbtn.getAttribute('data-st-id'), 10);
                state.cinemaName = tbtn.getAttribute('data-cinema');
                state.showTime = tbtn.getAttribute('data-time');
                state.price = parseInt(tbtn.getAttribute('data-price'), 10) || 0;
                document.getElementById('qbSelectedShowtimeLabel').textContent = '— ' + state.cinemaName + ' (' + state.showTime + ')';
                updateSummary();
            });
        });
    }

    function fetchShowtimes() {
        if (!state.city || !state.movieId) return;
        var container = document.getElementById('qbShowtimeContainer');
        container.innerHTML = '<p class="qb-hint">Đang tải suất chiếu...</p>';

        fetch('index.php?action=quick_booking_showtimes&movie_id=' + state.movieId + '&city=' + encodeURIComponent(state.city))
            .then(function(r) { return r.json(); })
            .then(function(data) {
                state.cinemas = (data && data.cinemas) ? data.cinemas : [];
                renderShowtimes();
            })
            .catch(function() {
                container.innerHTML = '<p class="qb-hint">Không tải được suất chiếu, vui lòng thử lại.</p>';
            });
    }

    document.querySelectorAll('#qbCityList .qb-city-btn').forEach(function(btn) {
        btn.addEventListener('click', function() {
            document.querySelectorAll('#qbCityList .qb-city-btn').forEach(function(b) { b.classList.remove('is-selected'); });
            btn.classList.add('is-selected');
            state.city = btn.getAttribute('data-city');
            state.showtimeId = 0;
            state.cinemaName = '';
            state.showTime = '';
            state.price = 0;
            document.getElementById('qbSelectedCityLabel').textContent = '— ' + state.city;
            document.getElementById('qbSelectedShowtimeLabel').textContent = '';
            setCardOpen('qbCardMovie', true);
            updateSummary();
            fetchShowtimes();
        });
    });

    document.querySelectorAll('#qbMovieGrid .qb-movie-item').forEach(function(btn) {
        btn.addEventListener('click', function() {
            document.querySelectorAll('#qbMovieGrid .qb-movie-item').forEach(function(b) { b.classList.remove('is-selected'); });
            btn.classList.add('is-selected');
            state.movieId = parseInt(btn.getAttribute('data-movie-id'), 10);
            state.movieTitle = btn.getAttribute('data-title');
            state.moviePoster = btn.getAttribute('data-poster');
            state.movieAge = btn.getAttribute('data-age');
            state.showtimeId = 0;
            state.cinemaName = '';
            state.showTime = '';
            state.price = 0;
            document.getElementById('qbSelectedMovieLabel').textContent = '— ' + state.movieTitle;
            document.getElementById('qbSelectedShowtimeLabel').textContent = '';
            setCardOpen('qbCardShowtime', true);
            updateSummary();
            fetchShowtimes();
        });
    });

    document.querySelectorAll('#qbDateTabs .qb-date-btn').forEach(function(btn) {
        btn.addEventListener('click', function() {
            document.querySelectorAll('#qbDateTabs .qb-date-btn').forEach(function(b) { b.classList.remove('is-active'); });
            btn.classList.add('is-active');
            state.activeDate = btn.getAttribute('data-date');
            state.showtimeId = 0;
            state.cinemaName = '';
            state.showTime = '';
            state.price = 0;
            document.getElementById('qbSelectedShowtimeLabel').textContent = '';
            updateSummary();
            renderShowtimes();
        });
    });
})();
</script>
