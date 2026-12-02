<section class="history-section">
    <div class="section-header">
        <h2><span class="material-symbols-outlined mi" aria-hidden="true">confirmation_number</span> Lịch Sử Vé Đã Đặt Của Bạn</h2>
        <span class="badge-count">Tổng cộng <?= count($bookings) ?> đơn đặt vé</span>
    </div>

    <?php if (empty($bookings)): ?>
        <div class="empty-state">
            <p>Bạn chưa đặt vé xem phim nào.</p>
            <a href="index.php" class="btn btn-primary">Đặt vé ngay</a>
        </div>
    <?php else: ?>
        <div class="history-list">
            <?php foreach ($bookings as $b): ?>
                <div class="history-item">
                    <img src="<?= htmlspecialchars($b['poster']) ?>" alt="<?= htmlspecialchars($b['movie_title']) ?>" class="history-poster">
                    <div class="history-info">
                        <?php
                        $pStatus = $b['payment_status'] ?? '';
                        $badgeStyle = '';
                        if ($pStatus === 'Chưa thanh toán' || ($b['status'] ?? '') === 'cancelled') {
                            $badgeStyle = 'background:#fee2e2;color:#dc2626;border:1px solid #fca5a5;';
                        } elseif ($pStatus === 'Chờ thanh toán' || ($b['status'] ?? '') === 'pending') {
                            $badgeStyle = 'background:#fef3c7;color:#d97706;border:1px solid #fcd34d;';
                        } else {
                            $badgeStyle = 'background:#dcfce7;color:#16a34a;border:1px solid #86efac;';
                        }
                        ?>
                        <div class="history-top">
                            <span class="ticket-code">#<?= htmlspecialchars($b['booking_code']) ?></span>
                            <span class="status-badge" style="<?= $badgeStyle ?>"><?= htmlspecialchars($pStatus) ?></span>
                        </div>
                        <h3><?= htmlspecialchars($b['movie_title']) ?></h3>
                        <p><strong><span class="material-symbols-outlined mi" aria-hidden="true">apartment</span> Rạp:</strong> <?= htmlspecialchars($b['cinema_name']) ?> - <strong><?= htmlspecialchars($b['room_name']) ?></strong></p>
                        <p><strong><span class="material-symbols-outlined mi" aria-hidden="true">calendar_month</span> Suất chiếu:</strong> <?= substr($b['show_time'], 0, 5) ?> | Ngày <?= date('d/m/Y', strtotime($b['show_date'])) ?></p>
                        <p><strong><span class="material-symbols-outlined mi" aria-hidden="true">event_seat</span> Ghế ngồi:</strong> <span class="highlight-text"><?= htmlspecialchars($b['seats']) ?></span></p>
                        <p><strong><span class="material-symbols-outlined mi" aria-hidden="true">credit_card</span> Phương thức:</strong> <?= htmlspecialchars($b['payment_method']) ?> | <strong>Ngày đặt:</strong> <?= date('H:i d/m/Y', strtotime($b['created_at'])) ?></p>
                    </div>
                    <div class="history-right">
                        <div class="price-big"><?= number_format($b['total_price'], 0, ',', '.') ?>đ</div>
                        <a href="index.php?action=success&id=<?= $b['id'] ?>" class="btn btn-outline btn-sm">Xem chi tiết vé</a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>

