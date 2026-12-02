<section class="history-section">
    <div class="section-header">
        <h2><span class="material-symbols-outlined mi" aria-hidden="true">fastfood</span> Lịch Sử Đồ Ăn &amp; Combo Đã Đặt</h2>
        <span class="badge-count">Tổng cộng <?= count($comboOrders) ?> đơn đồ ăn</span>
    </div>

    <?php if (empty($comboOrders)): ?>
        <div class="empty-state">
            <p>Bạn chưa đặt combo bắp nước hoặc thức ăn nào.</p>
            <a href="index.php?action=combos" class="btn btn-primary">Đặt combo ngay</a>
        </div>
    <?php else: ?>
        <div class="history-list">
            <?php foreach ($comboOrders as $co): ?>
                <div class="history-item">
                    <img src="assets/combos/solo.jpg" alt="Combo Bắp Nước" class="history-poster" style="object-fit:cover;">
                    <div class="history-info">
                        <?php
                        $pStatus = $co['payment_status'] ?? '';
                        if ($pStatus === 'Chưa thanh toán' || ($co['status'] ?? '') === 'cancelled') {
                            $badgeStyle = 'background:#fee2e2;color:#dc2626;border:1px solid #fca5a5;';
                        } elseif ($pStatus === 'Chờ thanh toán' || ($co['status'] ?? '') === 'pending') {
                            $badgeStyle = 'background:#fef3c7;color:#d97706;border:1px solid #fcd34d;';
                        } else {
                            $badgeStyle = 'background:#dcfce7;color:#16a34a;border:1px solid #86efac;';
                        }
                        ?>
                        <div class="history-top">
                            <span class="ticket-code">#<?= htmlspecialchars($co['order_code']) ?></span>
                            <span class="status-badge" style="<?= $badgeStyle ?>"><?= htmlspecialchars($pStatus) ?></span>
                        </div>
                        <h3><?= htmlspecialchars($co['combos_text']) ?></h3>
                        <p><strong><span class="material-symbols-outlined mi" aria-hidden="true">apartment</span> Rạp nhận:</strong> <?= htmlspecialchars($co['cinema_name']) ?></p>
                        <?php if ((int)$co['discount_amount'] > 0): ?>
                            <p><strong><span class="material-symbols-outlined mi" aria-hidden="true">redeem</span> Ưu đãi thành viên (-10%):</strong> -<?= number_format((int)$co['discount_amount'], 0, ',', '.') ?>đ</p>
                        <?php endif; ?>
                        <p><strong><span class="material-symbols-outlined mi" aria-hidden="true">credit_card</span> Phương thức:</strong> VietQR (Chuyển khoản 24/7) | <strong>Ngày đặt:</strong> <?= date('H:i d/m/Y', strtotime($co['created_at'])) ?></p>
                    </div>
                    <div class="history-right">
                        <div class="price-big"><?= number_format((int)$co['total_price'], 0, ',', '.') ?>đ</div>
                        <a href="index.php?action=combos" class="btn btn-outline btn-sm">Đặt thêm combo</a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>
