<?php
$rows = $seatConfig['rows'];
$cols = $seatConfig['cols'];
$colsCount = $seatConfig['cols_count'];
$rowGroups = $seatConfig['row_groups'];
$defaultVipRows = $seatConfig['default_vip_rows'];
$capacity = $seatConfig['capacity'];
$isAmazingDay = !empty($isAmazingDay);
$basePrice = $isAmazingDay ? 65000 : (int)$showtime['price'];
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
            <h2 style="margin:0;">💺 Lựa Chọn Vị Trí Ghế Ngồi</h2>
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
                                    $extra = $isVip ? 15000 : ($isCouple ? 30000 : ($isTriple ? 50000 : 0));
                                    $seatPrice = $basePrice + $extra;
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
                <div class="legend-item"><span class="box triple"></span> Ghế ba (<?= number_format($basePrice + 50000, 0, ',', '.') ?>đ)</div>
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
                <p><strong>🏢 Rạp:</strong> <?= htmlspecialchars($showtime['cinema_name']) ?></p>
                <p><strong>🚪 Phòng chiếu:</strong> <?= htmlspecialchars($showtime['room_name']) ?> (<?= (int)$capacity ?> ghế)</p>
                <p><strong>📅 Suất chiếu:</strong> <?= substr($showtime['show_time'], 0, 5) ?> - <?= date('d/m/Y', strtotime($showtime['show_date'])) ?></p>
                <?php if ($isAmazingDay): ?>
                    <p style="background:#fff7ed;color:#c2410c;border:1px solid #fed7aa;padding:6px 10px;border-radius:6px;font-size:0.84rem;margin:8px 0;">
                        🎉 <strong>Amazing Day Thứ 3:</strong> Đồng giá 65.000đ/vé 2D
                    </p>
                <?php endif; ?>
                <p style="font-size:0.82rem;color:#0369a1;margin:6px 0;">
                    👥 Chọn từ <strong>3 ghế</strong> trở lên giá vé chỉ <strong>49.000 VNĐ/vé</strong>
                </p>
                <hr>
                <p><strong>💺 Ghế đã chọn:</strong> <span id="selectedSeatsText" class="highlight-text">Chưa chọn</span></p>
                <p id="groupDiscountLine" style="display:none;color:#15803d;font-size:0.88rem;">
                    <strong>🏷️ Ưu đãi nhóm (49.000đ/vé):</strong> <span id="groupDiscountText">-0đ</span>
                </p>

                <div style="background:#f8fafc;border:1px solid #e2e8f0;border-radius:8px;padding:10px 12px;margin:10px 0;font-size:0.86rem;">
                    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:4px;">
                        <span><strong>⭐ Hạng <?= htmlspecialchars($userTier) ?></strong></span>
                        <span style="color:#ea580c;font-weight:700;"><?= number_format($userPoints, 0, ',', '.') ?> M-Point</span>
                    </div>
                    <?php if ($userPoints >= 1000): ?>
                        <label style="display:flex;align-items:center;gap:8px;cursor:pointer;margin-top:6px;color:#0f172a;">
                            <input type="checkbox" id="usePointsCheckbox">
                            <span>Dùng M-Point giảm tiền vé (<span id="pointsUsedPreview">0đ</span>)</span>
                        </label>
                    <?php else: ?>
                        <div style="color:#64748b;font-size:0.8rem;">Cần tối thiểu 1.000 M-Point để đổi giảm giá (tích <?= (int)round($ticketRate * 100) ?>% sau khi thanh toán).</div>
                    <?php endif; ?>
                </div>

                <p class="total-line"><strong>💰 Tổng cộng:</strong> <span id="totalPriceText" class="price-big">0đ</span></p>
                <p id="earnedPointsLine" style="display:none;font-size:0.8rem;color:#64748b;margin-top:-6px;">
                    + Tích lũy dự kiến: <strong id="earnedPointsText" style="color:#ea580c;">0 M-Point</strong>
                </p>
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
        let groupTotal = (totalSeatCount >= 3) ? (totalSeatCount * 49000) : rawTotal;
        let groupDiscount = (totalSeatCount >= 3) ? Math.max(0, rawTotal - groupTotal) : 0;
        if (groupDiscountLine) {
            groupDiscountLine.style.display = groupDiscount > 0 ? 'block' : 'none';
            if (groupDiscountText) groupDiscountText.textContent = '-' + groupDiscount.toLocaleString('vi-VN') + 'đ';
        }

        let afterPromo = (totalSeatCount >= 3) ? groupTotal : Math.max(0, rawTotal - groupDiscount);
        let pointsUsed = 0;
        if (usePointsCheckbox && usePointsCheckbox.checked && availablePoints >= 1000 && afterPromo >= 1000) {
            pointsUsed = Math.floor(Math.min(availablePoints, afterPromo) / 1000) * 1000;
        }
        if (useMPointsHidden) useMPointsHidden.value = (usePointsCheckbox && usePointsCheckbox.checked) ? '1' : '0';
        if (pointsUsedPreview) pointsUsedPreview.textContent = '-' + pointsUsed.toLocaleString('vi-VN') + 'đ';

        let finalTotal = Math.max(0, afterPromo - pointsUsed);
        selectedSeatsText.textContent = seats.join(', ');
        totalPriceText.textContent = finalTotal.toLocaleString('vi-VN') + 'đ';
        btnContinue.disabled = false;

        if (earnedPointsLine && earnedPointsText) {
            let earned = Math.round(Math.min(finalTotal, 2000000) * ticketPointRate);
            earnedPointsLine.style.display = earned > 0 ? 'block' : 'none';
            earnedPointsText.textContent = earned.toLocaleString('vi-VN') + ' M-Point';
        }
    } else {
        selectedSeatsText.textContent = 'Chưa chọn';
        totalPriceText.textContent = '0đ';
        btnContinue.disabled = true;
        if (groupDiscountLine) groupDiscountLine.style.display = 'none';
        if (pointsUsedPreview) pointsUsedPreview.textContent = '0đ';
        if (earnedPointsLine) earnedPointsLine.style.display = 'none';
    }
}

checkboxes.forEach(cb => cb.addEventListener('change', updateSelection));
if (usePointsCheckbox) usePointsCheckbox.addEventListener('change', updateSelection);
</script>
