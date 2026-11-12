<div class="success-wrapper">
    <div class="success-card">
        <div class="success-icon">🎉</div>
        <h1>Đặt Vé Xem Phim Thành Công!</h1>
        <p class="auth-sub">Cảm ơn bạn đã thanh toán online. Dưới đây là mã vé điện tử của bạn:</p>

        <div class="ticket-box">
            <div class="ticket-left">
                <img src="<?= htmlspecialchars($booking['poster']) ?>" alt="<?= htmlspecialchars($booking['movie_title']) ?>">
            </div>
            <div class="ticket-center">
                <span class="ticket-code">MÃ VÉ: <?= htmlspecialchars($booking['booking_code']) ?></span>
                <h2><?= htmlspecialchars($booking['movie_title']) ?></h2>
                <p><strong>🏢 Rạp chiếu:</strong> <?= htmlspecialchars($booking['cinema_name']) ?></p>
                <p><strong>📍 Địa chỉ:</strong> <?= htmlspecialchars($booking['cinema_address']) ?></p>
                <p><strong>🚪 Phòng chiếu:</strong> <?= htmlspecialchars($booking['room_name']) ?></p>
                <p><strong>📅 Suất chiếu:</strong> <?= substr($booking['show_time'], 0, 5) ?> - Ngày <?= date('d/m/Y', strtotime($booking['show_date'])) ?></p>
                <p><strong>💺 Vị trí ghế:</strong> <span class="highlight-text"><?= htmlspecialchars($booking['seats']) ?></span></p>
                <p><strong>💳 Thanh toán:</strong> <?= htmlspecialchars($booking['payment_method']) ?> (<span class="status-paid"><?= htmlspecialchars($booking['payment_status']) ?></span>)</p>
                <p><strong>💰 Tổng tiền:</strong> <span class="price-big"><?= number_format($booking['total_price'], 0, ',', '.') ?>đ</span></p>
            </div>
            <div class="ticket-right">
                <img src="https://api.qrserver.com/v1/create-qr-code/?size=140x140&data=<?= urlencode($booking['booking_code']) ?>" alt="Ticket QR">
                <small>Đưa mã QR này tại quầy soát vé</small>
            </div>
        </div>

        <div class="success-actions">
            <a href="index.php?action=history" class="btn btn-primary">🎟️ Xem lịch sử vé đã đặt</a>
            <a href="index.php" class="btn btn-outline">🏠 Về trang chủ</a>
        </div>
    </div>
</div>

