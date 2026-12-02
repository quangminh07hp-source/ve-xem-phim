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
            <h2 style="margin:0;"><span class="material-symbols-outlined mi" aria-hidden="true">fastfood</span> Chọn Combo Bắp Nước &amp; Thức Ăn</h2>
        </div>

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
                <p><strong><span class="material-symbols-outlined mi" aria-hidden="true">apartment</span> Rạp:</strong> <?= htmlspecialchars($showtime['cinema_name']) ?></p>
                <p><strong><span class="material-symbols-outlined mi" aria-hidden="true">meeting_room</span> Phòng chiếu:</strong> <?= htmlspecialchars($showtime['room_name']) ?></p>
                <p><strong><span class="material-symbols-outlined mi" aria-hidden="true">calendar_month</span> Suất chiếu:</strong> <?= substr($showtime['show_time'], 0, 5) ?> - <?= date('d/m/Y', strtotime($showtime['show_date'])) ?></p>
                <p><strong><span class="material-symbols-outlined mi" aria-hidden="true">event_seat</span> Ghế đã chọn:</strong> <span class="highlight-text"><?= htmlspecialchars(implode(', ', $selectedSeatsList)) ?></span></p>
                <p><strong><span class="material-symbols-outlined mi" aria-hidden="true">confirmation_number</span> Tiền vé:</strong> <strong><?= number_format($seatAfterPromo, 0, ',', '.') ?>đ</strong></p>

                <p id="foodSummaryLine" style="display:none;font-size:0.88rem;color:#334155;">
                    <strong><span class="material-symbols-outlined mi" aria-hidden="true">fastfood</span> Thức ăn &amp; Nước:</strong> <span id="foodSummaryText"></span>
                    <span id="foodSummaryPrice" style="display:block;color:#15803d;font-weight:600;margin-top:2px;"></span>
                </p>

                <hr>
                <p class="total-line"><strong><span class='material-symbols-outlined mi' aria-hidden='true'>payments</span> Tổng cộng:</strong> <span id="foodGrandTotal" class="price-big"><?= number_format($seatAfterPromo, 0, ',', '.') ?>đ</span></p>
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
        Object.keys(foodCart).forEach(k => {
            const it = foodCart[k];
            if (it.qty > 0) {
                rawFood += it.price * it.qty;
                labels.push(it.name + ' ×' + it.qty);
            }
        });

        if (foodSummaryLine) {
            foodSummaryLine.style.display = labels.length > 0 ? 'block' : 'none';
            if (foodSummaryText) foodSummaryText.textContent = labels.join(', ');
            if (foodSummaryPrice) {
                foodSummaryPrice.textContent = rawFood.toLocaleString('vi-VN') + 'đ';
            }
        }

        const finalTotal = seatAfterPromo + rawFood;
        if (foodGrandTotal) foodGrandTotal.textContent = finalTotal.toLocaleString('vi-VN') + 'đ';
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
