<?php
$seatAfterPromo = (int)($draft['seat_after_promo'] ?? 0);
$seatGroupDiscount = (int)($draft['seat_group_discount'] ?? 0);
$selectedSeatsList = $draft['seats'] ?? [];
$useMPoints = !empty($draft['use_m_points']);
$userPoints = (int)($loyalty['m_points'] ?? 0);
$ticketRate = (float)($loyalty['ticket_rate'] ?? 0.05);
?>

<div class="qb-stepper" style="margin-bottom: 22px;">
    <span class="qb-step">Chọn phim / Rạp / Suất</span>
    <span class="qb-step">Chọn ghế</span>
    <span class="qb-step is-active">Chọn thức ăn</span>
    <span class="qb-step">Thanh toán</span>
    <span class="qb-step">Xác nhận</span>
</div>

<div class="booking-layout">
    <!-- Cột trái: Chọn Combo Bắp Nước & Thức Ăn -->
    <div class="seat-map-panel">
        <div class="seat-concession-head" style="margin-bottom: 18px;">
            <h2 style="margin:0;">🍿 Chọn Combo Bắp Nước &amp; Thức Ăn</h2>
            <span class="seat-concession-badge">Giảm 10% thành viên</span>
        </div>

        <?php if (!empty($isWednesdayFreeFood)): ?>
            <div style="background:#ecfdf5;border:1px solid #86efac;color:#166534;border-radius:8px;padding:10px 14px;font-size:0.9rem;margin-bottom:16px;">
                🎉 <strong>Ưu đãi Thứ 4 (≥ 3 vé):</strong> Miễn phí <strong>0đ</strong> cho <strong>01 phần Bắp Nước / Đồ ăn</strong> đầu tiên bạn chọn!
            </div>
        <?php endif; ?>

        <form action="index.php?action=checkout" method="POST" id="foodForm">
            <input type="hidden" name="showtime_id" value="<?= (int)$showtime['id'] ?>">
            <input type="hidden" name="from_quick" value="1">
            <input type="hidden" name="use_m_points" value="<?= $useMPoints ? '1' : '0' ?>">
            <?php foreach ($selectedSeatsList as $s): ?>
                <input type="hidden" name="seats[]" value="<?= htmlspecialchars($s) ?>">
            <?php endforeach; ?>

            <div class="seat-concession-grid">
                <?php foreach ($concessionItems ?? [] as $ci): ?>
                    <div class="seat-concession-card" data-id="<?= htmlspecialchars($ci['id']) ?>" data-name="<?= htmlspecialchars($ci['name']) ?>" data-price="<?= (int)$ci['price'] ?>">
                        <img src="<?= htmlspecialchars($ci['image']) ?>" alt="<?= htmlspecialchars($ci['name']) ?>" class="seat-concession-img" loading="lazy">
                        <div class="seat-concession-info">
                            <div class="seat-concession-name"><?= htmlspecialchars($ci['name']) ?></div>
                            <div class="seat-concession-price"><?= number_format((int)$ci['price'], 0, ',', '.') ?>đ</div>
                            <div class="seat-concession-ctrl">
                                <button type="button" class="combo-qty-btn js-food-minus" aria-label="Giảm">−</button>
                                <span class="combo-qty-val">0</span>
                                <button type="button" class="combo-qty-btn js-food-plus" aria-label="Tăng">+</button>
                                <input type="hidden" name="combos[<?= htmlspecialchars($ci['id']) ?>]" value="0" class="js-food-input">
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </form>
    </div>

    <!-- Cột phải: Tóm tắt vé + thức ăn -->
    <div class="booking-summary-panel">
        <div class="summary-card">
            <div class="summary-movie">
                <img src="<?= htmlspecialchars($showtime['poster']) ?>" alt="">
                <div>
                    <h3><?= htmlspecialchars($showtime['movie_title']) ?></h3>
                    <span class="genre-badge"><?= htmlspecialchars($showtime['age_badge'] ?? 'T18') ?></span>
                </div>
            </div>

            <div class="summary-details">
                <p><strong>🏢 Rạp:</strong> <?= htmlspecialchars($showtime['cinema_name']) ?></p>
                <p><strong>🚪 Phòng chiếu:</strong> <?= htmlspecialchars($showtime['room_name']) ?></p>
                <p><strong>📅 Suất chiếu:</strong> <?= substr($showtime['show_time'], 0, 5) ?> - <?= date('d/m/Y', strtotime($showtime['show_date'])) ?></p>
                <p><strong>💺 Ghế đã chọn:</strong> <span class="highlight-text"><?= htmlspecialchars(implode(', ', $selectedSeatsList)) ?></span></p>
                <p><strong>🎟️ Tiền vé:</strong> <strong><?= number_format($seatAfterPromo, 0, ',', '.') ?>đ</strong></p>
                <?php if ($seatGroupDiscount > 0): ?>
                    <p style="color:#15803d;font-size:0.86rem;"><strong>🏷️ Ưu đãi nhóm (49.000đ/vé):</strong> -<?= number_format($seatGroupDiscount, 0, ',', '.') ?>đ</p>
                <?php endif; ?>

                <p id="foodSummaryLine" style="display:none;font-size:0.88rem;color:#334155;">
                    <strong>🍿 Thức ăn &amp; Nước:</strong> <span id="foodSummaryText"></span>
                    <span id="foodSummaryPrice" style="display:block;color:#15803d;font-weight:600;margin-top:2px;"></span>
                </p>

                <?php if ($useMPoints && $userPoints >= 1000): ?>
                    <p style="color:#ea580c;font-size:0.86rem;"><strong>⭐ Dùng M-Point:</strong> <span id="foodPointsPreview">-0đ</span></p>
                <?php endif; ?>

                <hr>
                <p class="total-line"><strong>💰 Tổng cộng:</strong> <span id="foodGrandTotal" class="price-big"><?= number_format($seatAfterPromo, 0, ',', '.') ?>đ</span></p>
                <p id="foodEarnedLine" style="font-size:0.8rem;color:#64748b;margin-top:-6px;">
                    + Tích lũy dự kiến: <strong id="foodEarnedText" style="color:#ea580c;">0 M-Point</strong>
                </p>
            </div>

            <button type="submit" form="foodForm" class="btn btn-primary btn-block">
                Tiếp tục Thanh toán Online →
            </button>
            <a href="index.php?action=seats&showtime_id=<?= (int)$showtime['id'] ?>&flow=quick" class="btn btn-outline btn-block" style="margin-top:10px;text-align:center;">
                ← Quay lại chọn ghế
            </a>
        </div>
    </div>
</div>

<script>
(function() {
    const seatAfterPromo = <?= (int)$seatAfterPromo ?>;
    const useMPoints = <?= $useMPoints ? 'true' : 'false' ?>;
    const isWednesdayFreeFood = <?= !empty($isWednesdayFreeFood) ? 'true' : 'false' ?>;
    const availablePoints = <?= (int)$userPoints ?>;
    const ticketPointRate = <?= json_encode($ticketRate * (((int)date('w') === 4) ? 2 : 1)) ?>;
    const foodCart = {};

    const foodSummaryLine = document.getElementById('foodSummaryLine');
    const foodSummaryText = document.getElementById('foodSummaryText');
    const foodSummaryPrice = document.getElementById('foodSummaryPrice');
    const foodPointsPreview = document.getElementById('foodPointsPreview');
    const foodGrandTotal = document.getElementById('foodGrandTotal');
    const foodEarnedText = document.getElementById('foodEarnedText');

    function recalc() {
        let rawFood = 0;
        let labels = [];
        let firstFreePrice = 0;
        Object.keys(foodCart).forEach(k => {
            const it = foodCart[k];
            if (it.qty > 0) {
                if (isWednesdayFreeFood && firstFreePrice === 0) {
                    firstFreePrice = it.price;
                }
                rawFood += it.price * it.qty;
                labels.push(it.name + ' ×' + it.qty);
            }
        });
        const remainingRaw = Math.max(0, rawFood - firstFreePrice);
        const memberDiscount = remainingRaw > 0 ? Math.round(remainingRaw * 0.10) : 0;
        const discount = firstFreePrice + memberDiscount;
        const foodFinal = Math.max(0, rawFood - discount);

        if (foodSummaryLine) {
            foodSummaryLine.style.display = labels.length > 0 ? 'block' : 'none';
            if (foodSummaryText) foodSummaryText.textContent = labels.join(', ');
            if (foodSummaryPrice) {
                if (firstFreePrice > 0 && foodFinal === 0) {
                    foodSummaryPrice.textContent = '0đ (Miễn phí Thứ 4)';
                } else if (firstFreePrice > 0) {
                    foodSummaryPrice.textContent = foodFinal.toLocaleString('vi-VN') + 'đ (Thứ 4 miễn phí 1 phần: -' + discount.toLocaleString('vi-VN') + 'đ)';
                } else {
                    foodSummaryPrice.textContent = foodFinal.toLocaleString('vi-VN') + 'đ (đã giảm 10%: -' + discount.toLocaleString('vi-VN') + 'đ)';
                }
            }
        }

        const afterPromo = seatAfterPromo + foodFinal;
        let ptsUsed = 0;
        if (useMPoints && availablePoints >= 1000 && afterPromo >= 1000) {
            ptsUsed = Math.floor(Math.min(availablePoints, afterPromo) / 1000) * 1000;
        }
        if (foodPointsPreview) {
            foodPointsPreview.textContent = '-' + ptsUsed.toLocaleString('vi-VN') + 'đ';
        }

        const finalTotal = Math.max(0, afterPromo - ptsUsed);
        if (foodGrandTotal) foodGrandTotal.textContent = finalTotal.toLocaleString('vi-VN') + 'đ';
        if (foodEarnedText) {
            const earned = Math.round(Math.min(finalTotal, 2000000) * ticketPointRate);
            foodEarnedText.textContent = earned.toLocaleString('vi-VN') + ' M-Point';
        }
    }

    document.querySelectorAll('.seat-concession-card').forEach(card => {
        const id = card.dataset.id;
        const name = card.dataset.name;
        const price = parseInt(card.dataset.price, 10);
        const valEl = card.querySelector('.combo-qty-val');
        const inputEl = card.querySelector('.js-food-input');
        const minusBtn = card.querySelector('.js-food-minus');
        const plusBtn = card.querySelector('.js-food-plus');

        function setQty(q) {
            q = Math.max(0, Math.min(20, q));
            valEl.textContent = q;
            inputEl.value = q;
            card.classList.toggle('has-qty', q > 0);
            foodCart[id] = { name, price, qty: q };
            recalc();
        }

        minusBtn.addEventListener('click', () => setQty((foodCart[id] ? foodCart[id].qty : 0) - 1));
        plusBtn.addEventListener('click', () => setQty((foodCart[id] ? foodCart[id].qty : 0) + 1));
    });

    recalc();
})();
</script>
