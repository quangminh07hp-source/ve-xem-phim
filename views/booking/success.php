<?php
$pStatus   = $booking['payment_status'] ?? '';
$status    = $booking['status'] ?? '';
$isPending = ($status === 'pending' || $pStatus === 'Chờ thanh toán');
$isPaid    = !$isPending && in_array($status, ['paid', 'confirmed', 'used'], true) && $pStatus !== 'Chưa thanh toán';
?>
<div class="success-wrapper">
    <div class="success-card">
        <?php if ($isPaid): ?>
            <h1>Đặt Vé Xem Phim Thành Công!</h1>
            <p class="auth-sub">Cảm ơn bạn đã thanh toán online. Dưới đây là thông tin vé điện tử của bạn:</p>
        <?php elseif ($isPending): ?>
            <h1 style="color:#d97706;">Đang Chờ Thanh Toán!</h1>
            <p class="auth-sub">Đơn vé của bạn đang được tạm giữ ghế và chờ hoàn tất thanh toán. Vui lòng tiếp tục thanh toán trước khi hết thời gian.</p>
        <?php else: ?>
            <h1 style="color:#dc2626;">Đặt Vé Xem Phim Thất Bại!</h1>
            <p class="auth-sub">Đơn vé này chưa được thanh toán hoặc đã hết thời gian giữ ghế. Vui lòng đặt lại vé mới nếu bạn muốn tiếp tục xem phim.</p>
        <?php endif; ?>

        <div class="ticket-box">
            <div class="ticket-left">
                <img src="<?= htmlspecialchars($booking['poster']) ?>" alt="<?= htmlspecialchars($booking['movie_title']) ?>">
            </div>
            <div class="ticket-center">
                <span class="ticket-code">MÃ VÉ: <?= htmlspecialchars($booking['booking_code']) ?></span>
                <h2><?= htmlspecialchars($booking['movie_title']) ?></h2>
                <p><strong><span class="material-symbols-outlined mi" aria-hidden="true">apartment</span> Rạp chiếu:</strong> <?= htmlspecialchars($booking['cinema_name']) ?></p>
                <p><strong><span class="material-symbols-outlined mi" aria-hidden="true">location_on</span> Địa chỉ:</strong> <?= htmlspecialchars($booking['cinema_address']) ?></p>
                <p><strong><span class="material-symbols-outlined mi" aria-hidden="true">meeting_room</span> Phòng chiếu:</strong> <?= htmlspecialchars($booking['room_name']) ?></p>
                <p><strong><span class="material-symbols-outlined mi" aria-hidden="true">calendar_month</span> Suất chiếu:</strong> <?= substr($booking['show_time'], 0, 5) ?> - Ngày <?= date('d/m/Y', strtotime($booking['show_date'])) ?></p>
                <p><strong><span class="material-symbols-outlined mi" aria-hidden="true">event_seat</span> Vị trí ghế:</strong> <span class="highlight-text"><?= htmlspecialchars($booking['seats']) ?></span></p>
                <?php
                $statusColorStyle = $isPaid ? '' : ($isPending ? 'color:#d97706;font-weight:700;' : 'color:#dc2626;font-weight:700;');
                ?>
                <p><strong><span class="material-symbols-outlined mi" aria-hidden="true">credit_card</span> Thanh toán:</strong> <?= htmlspecialchars($booking['payment_method']) ?> (<span class="<?= $isPaid ? 'status-paid' : '' ?>" style="<?= $statusColorStyle ?>"><?= htmlspecialchars($pStatus) ?></span>)</p>
                <p><strong><span class="material-symbols-outlined mi" aria-hidden="true">payments</span> Tổng tiền:</strong> <span class="price-big"><?= number_format($booking['total_price'], 0, ',', '.') ?>đ</span></p>
            </div>
        </div>

        <div class="success-actions">
            <?php if ($isPending): ?>
                <a href="index.php?action=checkout&resume_id=<?= (int)$booking['id'] ?>" class="btn btn-primary"><span class="material-symbols-outlined mi" aria-hidden="true">credit_card</span> Thanh toán tiếp</a>
                <a href="index.php" class="btn btn-outline"><span class="material-symbols-outlined mi" aria-hidden="true">home</span> Về trang chủ</a>
            <?php else: ?>
                <a href="index.php?action=history" class="btn btn-primary"><span class="material-symbols-outlined mi" aria-hidden="true">confirmation_number</span> Xem lịch sử vé đã đặt</a>
                <a href="index.php" class="btn btn-outline"><span class="material-symbols-outlined mi" aria-hidden="true">home</span> Về trang chủ</a>
            <?php endif; ?>
        </div>
    </div>
</div>

