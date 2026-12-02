<?php
$rows = $seatConfig['rows'];
$cols = $seatConfig['cols'];
$colsCount = $seatConfig['cols_count'];
$rowGroups = $seatConfig['row_groups'];
$defaultVipRows = $seatConfig['default_vip_rows'];
$capacity = $seatConfig['capacity'];
$isAmazingDay = !empty($isAmazingDay);
$basePrice = (int)$showtime['price'];
$isWideRoom = $colsCount >= 10;
$userPoints = (int)($loyalty['m_points'] ?? 0);
$userTier = $loyalty['tier'] ?? 'Normal';
$ticketRate = (float)($loyalty['ticket_rate'] ?? 0.05);
?>

<?php if (!empty($isQuickFlow)): ?>
<div class="qb-stepper" style="margin-bottom: 22px;">
    <span class="qb-step">Chọn phim / Rạp / Suất</span>
    <span class="qb-step is-active">Chọn ghế</span>
    <span class="qb-step">Chọn thức ăn</span>
    <span class="qb-step">Thanh toán</span>
    <span class="qb-step">Xác nhận</span>
</div>
<?php endif; ?>

<div class="booking-layout">
    <!-- Cột trái: Sơ đồ phòng chiếu và chọn ghế -->
    <div class="seat-map-panel">
        <div style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;margin-bottom:14px;">
            <h2 style="margin:0;"><span class="material-symbols-outlined mi" aria-hidden="true">event_seat</span> Lựa Chọn Vị Trí Ghế Ngồi</h2>
            <span class="badge-room-cap"><?= htmlspecialchars($showtime['room_name']) ?> • <?= (int)$capacity ?> ghế</span>
        </div>

        <?php if (isset($_GET['error']) && $_GET['error'] === 'empty'): ?>
            <div class="alert alert-danger">Vui lòng chọn ít nhất 1 ghế trước khi tiếp tục!</div>
        <?php elseif (isset($_GET['error']) && $_GET['error'] === 'taken'): ?>
            <div class="alert alert-danger">Một trong các ghế bạn chọn vừa có người đặt. Vui lòng chọn lại!</div>
        <?php endif; ?>

        <div class="screen-wrap">
            <div class="screen">MÀN HÌNH CHIẾU PHIM (SCREEN)</div>
        </div>

        <form action="index.php?action=<?= !empty($isQuickFlow) ? 'food' : 'checkout' ?>" method="POST" id="seatForm">
            <input type="hidden" name="showtime_id" value="<?= $showtime['id'] ?>">
            <input type="hidden" name="use_m_points" id="useMPointsHidden" value="0">

            <div class="seat-grid-wrap">
                <div class="seat-grid <?= $isWideRoom ? 'seat-grid-wide' : '' ?>">
                    <?php foreach ($rowGroups as $rg): ?>
                        <div class="seat-row">
                            <span class="row-label"><?= $rg['row'] ?></span>
                            <div class="seat-row-seats">
                                <?php foreach ($rg['items'] as $item):
                                    $seatCode = $item['code'];
                                    $seatType = $item['type'];
                                    if ($seatType === 'disabled'):
                                ?>
                                        <span class="seat-item disabled-seat" title="Lối đi / Không bán"></span>
                                <?php
                                        continue;
                                    endif;
                                    $isBooked = in_array($seatCode, $bookedSeats);
                                    $isVip = ($seatType === 'vip');
                                    $isCouple = ($seatType === 'couple');
                                    $isTriple = ($seatType === 'triple');
                                    $extra = $isVip ? 15000 : ($isCouple ? 30000 : 0);
                                    $seatPrice = $isTriple ? 150000 : ($basePrice + $extra);
                                    $seatClass = $isBooked ? 'booked' : ($isTriple ? 'triple' : ($isCouple ? 'couple' : ($isVip ? 'vip' : 'standard')));
                                ?>
                                    <label class="seat-item <?= $seatClass ?>">
                                        <input type="checkbox"
                                               name="seats[]"
                                               value="<?= $seatCode ?>"
                                               data-price="<?= $seatPrice ?>"
                                               <?= $isBooked ? 'disabled' : '' ?>>
                                        <span><?= $seatCode ?></span>
                                    </label>
                                <?php endforeach; ?>
                            </div>
                            <span class="row-label"><?= $rg['row'] ?></span>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Chú thích các loại ghế -->
            <div class="seat-legend">
                <div class="legend-item"><span class="box standard"></span> Ghế thường (<?= number_format($basePrice, 0, ',', '.') ?>đ)</div>
                <div class="legend-item"><span class="box vip"></span> Ghế VIP (<?= number_format($basePrice + 15000, 0, ',', '.') ?>đ)</div>
                <div class="legend-item"><span class="box couple"></span> Ghế đôi (<?= number_format($basePrice + 30000, 0, ',', '.') ?>đ)</div>
                <div class="legend-item"><span class="box triple"></span> Ghế ba (150.000đ)</div>
                <div class="legend-item"><span class="box selected"></span> Ghế đang chọn</div>
                <div class="legend-item"><span class="box booked"></span> Ghế đã bán</div>
            </div>
        </form>
    </div>

    <!-- Cột phải: Tóm tắt thông tin vé đang chọn -->
    <div class="booking-summary-panel">
        <div class="summary-card">
            <div class="summary-movie">
                <img src="<?= htmlspecialchars($showtime['poster']) ?>" alt="">
                <div>
                    <h3><?= htmlspecialchars($showtime['movie_title']) ?></h3>
                    <span class="genre-badge"><?= htmlspecialchars($showtime['age_badge'] ?? (($showtime['movie_id'] == 3) ? 'T16' : 'T18')) ?></span>
                </div>
            </div>

            <div class="summary-details">
                <p><strong><span class="material-symbols-outlined mi" aria-hidden="true">apartment</span> Rạp:</strong> <?= htmlspecialchars($showtime['cinema_name']) ?></p>
                <p><strong><span class="material-symbols-outlined mi" aria-hidden="true">meeting_room</span> Phòng chiếu:</strong> <?= htmlspecialchars($showtime['room_name']) ?> (<?= (int)$capacity ?> ghế)</p>
                <p><strong><span class="material-symbols-outlined mi" aria-hidden="true">calendar_month</span> Suất chiếu:</strong> <?= substr($showtime['show_time'], 0, 5) ?> - <?= date('d/m/Y', strtotime($showtime['show_date'])) ?></p>
                <hr>
                <p><strong><span class="material-symbols-outlined mi" aria-hidden="true">event_seat</span> Ghế đã chọn:</strong> <span id="selectedSeatsText" class="highlight-text">Chưa chọn</span></p>
                <p class="total-line"><strong><span class='material-symbols-outlined mi' aria-hidden='true'>payments</span> Tổng cộng:</strong> <span id="totalPriceText" class="price-big">0đ</span></p>
            </div>

            <button type="submit" form="seatForm" class="btn btn-primary btn-block" id="btnContinue" disabled>
                <?= !empty($isQuickFlow) ? 'Tiếp tục chọn thức ăn →' : 'Tiếp tục Thanh toán Online →' ?>
            </button>
            <a href="index.php?action=detail&id=<?= $showtime['movie_id'] ?>" class="btn btn-outline btn-block" style="margin-top:10px;text-align:center;">
                ← Đổi suất chiếu khác
            </a>
        </div>
    </div>
</div>

<script>
const checkboxes = document.querySelectorAll('.seat-item input[type="checkbox"]');
const selectedSeatsText = document.getElementById('selectedSeatsText');
const totalPriceText = document.getElementById('totalPriceText');
const btnContinue = document.getElementById('btnContinue');
const groupDiscountLine = document.getElementById('groupDiscountLine');
const groupDiscountText = document.getElementById('groupDiscountText');
const usePointsCheckbox = document.getElementById('usePointsCheckbox');
const useMPointsHidden = document.getElementById('useMPointsHidden');
const pointsUsedPreview = document.getElementById('pointsUsedPreview');
const earnedPointsLine = document.getElementById('earnedPointsLine');
const earnedPointsText = document.getElementById('earnedPointsText');
const availablePoints = <?= (int)$userPoints ?>;
const ticketPointRate = <?= json_encode($ticketRate * (((int)date('w') === 4) ? 2 : 1)) ?>;

function updateSelection() {
    let seats = [];
    let totalSeatCount = 0;
    let rawTotal = 0;
    checkboxes.forEach(cb => {
        const label = cb.closest('.seat-item');
        if (cb.checked) {
            label.classList.add('selected');
            seats.push(cb.value);
            totalSeatCount += cb.value.split('-').filter(Boolean).length;
            rawTotal += parseInt(cb.dataset.price);
        } else {
            label.classList.remove('selected');
        }
    });

    if (totalSeatCount > 0) {
        selectedSeatsText.textContent = seats.join(', ');
        totalPriceText.textContent = rawTotal.toLocaleString('vi-VN') + 'đ';
        btnContinue.disabled = false;
    } else {
        selectedSeatsText.textContent = 'Chưa chọn';
        totalPriceText.textContent = '0đ';
        btnContinue.disabled = true;
    }
}

checkboxes.forEach(cb => cb.addEventListener('change', updateSelection));
if (usePointsCheckbox) usePointsCheckbox.addEventListener('change', updateSelection);

// Khi quay lại từ trang thanh toán: đánh dấu đang ở bước chọn ghế (tải lại sơ đồ ghế bị khóa), bấm Back tiếp -> tự ra Lịch sử vé
(function() {
    function syncBackStage(isPersisted) {
        let stage = '';
        try { stage = sessionStorage.getItem('moflix_back_stage') || ''; } catch (e) {}
        if (stage === 'checkout') {
            try { sessionStorage.setItem('moflix_back_stage', 'seats'); } catch (e) {}
            if (isPersisted) {
                window.location.reload();
            }
        } else if (isPersisted) {
            window.location.reload();
        }
    }

    syncBackStage(false);
    window.addEventListener('pageshow', function(e) {
        if (e.persisted) {
            syncBackStage(true);
        }
    });

    const seatForm = document.getElementById('seatForm');
    if (seatForm) {
        seatForm.addEventListener('submit', function() {
            try { sessionStorage.removeItem('moflix_back_stage'); } catch (e) {}
        });
    }
})();
</script>
