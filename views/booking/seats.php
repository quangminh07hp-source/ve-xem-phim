<?php
$rows = ['A', 'B', 'C', 'D', 'E'];
$cols = range(1, 8);
$basePrice = (int)$showtime['price'];
?>

<div class="booking-layout">
    <!-- Cột trái: Sơ đồ phòng chiếu và chọn ghế -->
    <div class="seat-map-panel">
        <h2>💺 Lựa Chọn Vị Trí Ghế Ngồi</h2>

        <?php if (isset($_GET['error']) && $_GET['error'] === 'empty'): ?>
            <div class="alert alert-danger">Vui lòng chọn ít nhất 1 ghế trước khi tiếp tục!</div>
        <?php elseif (isset($_GET['error']) && $_GET['error'] === 'taken'): ?>
            <div class="alert alert-danger">Một trong các ghế bạn chọn vừa có người đặt. Vui lòng chọn lại!</div>
        <?php endif; ?>

        <div class="screen-wrap">
            <div class="screen">MÀN HÌNH CHIẾU PHIM (SCREEN)</div>
        </div>

        <form action="index.php?action=checkout" method="POST" id="seatForm">
            <input type="hidden" name="showtime_id" value="<?= $showtime['id'] ?>">

            <div class="seat-grid">
                <?php foreach ($rows as $row): ?>
                    <div class="seat-row">
                        <span class="row-label"><?= $row ?></span>
                        <?php foreach ($cols as $col): 
                            $seatCode = $row . $col;
                            $isBooked = in_array($seatCode, $bookedSeats);
                            $isVip = in_array($row, ['D', 'E']);
                            $seatPrice = $basePrice + ($isVip ? 15000 : 0);
                        ?>
                            <label class="seat-item <?= $isBooked ? 'booked' : ($isVip ? 'vip' : 'standard') ?>">
                                <input type="checkbox" 
                                       name="seats[]" 
                                       value="<?= $seatCode ?>" 
                                       data-price="<?= $seatPrice ?>"
                                       <?= $isBooked ? 'disabled' : '' ?>>
                                <span><?= $seatCode ?></span>
                            </label>
                        <?php endforeach; ?>
                        <span class="row-label"><?= $row ?></span>
                    </div>
                <?php endforeach; ?>
            </div>

            <!-- Chú thích các loại ghế -->
            <div class="seat-legend">
                <div class="legend-item"><span class="box standard"></span> Ghế thường (<?= number_format($basePrice, 0, ',', '.') ?>đ)</div>
                <div class="legend-item"><span class="box vip"></span> Ghế VIP D, E (<?= number_format($basePrice + 15000, 0, ',', '.') ?>đ)</div>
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
                <p><strong>🚪 Phòng chiếu:</strong> <?= htmlspecialchars($showtime['room_name']) ?></p>
                <p><strong>📅 Suất chiếu:</strong> <?= substr($showtime['show_time'], 0, 5) ?> - <?= date('d/m/Y', strtotime($showtime['show_date'])) ?></p>
                <hr>
                <p><strong>💺 Ghế đã chọn:</strong> <span id="selectedSeatsText" class="highlight-text">Chưa chọn</span></p>
                <p class="total-line"><strong>💰 Tổng cộng:</strong> <span id="totalPriceText" class="price-big">0đ</span></p>
            </div>

            <button type="submit" form="seatForm" class="btn btn-primary btn-block" id="btnContinue" disabled>
                Tiếp tục Thanh toán Online →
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

function updateSelection() {
    let seats = [];
    let total = 0;
    checkboxes.forEach(cb => {
        const label = cb.closest('.seat-item');
        if (cb.checked) {
            label.classList.add('selected');
            seats.push(cb.value);
            total += parseInt(cb.dataset.price);
        } else {
            label.classList.remove('selected');
        }
    });

    if (seats.length > 0) {
        selectedSeatsText.textContent = seats.join(', ');
        totalPriceText.textContent = total.toLocaleString('vi-VN') + 'đ';
        btnContinue.disabled = false;
    } else {
        selectedSeatsText.textContent = 'Chưa chọn';
        totalPriceText.textContent = '0đ';
        btnContinue.disabled = true;
    }
}

checkboxes.forEach(cb => cb.addEventListener('change', updateSelection));
</script>

