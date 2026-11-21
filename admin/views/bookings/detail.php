<div class="grid grid-2">
    <div class="card">
        <div class="card-head">
            <h2>Thông tin đơn hàng <?= e($booking['booking_code']) ?></h2>
            <div style="display:flex;gap:8px;align-items:center;">
                <a href="<?= url('bookings') ?>" class="btn btn-light btn-sm">← Danh sách</a>
                <form method="POST" action="<?= url('bookings', ['do' => 'delete']) ?>" data-confirm="Xóa đơn đặt vé <?= e($booking['booking_code']) ?>?">
                    <?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$booking['id'] ?>">
                    <button class="btn btn-outline-danger btn-sm">Xóa đơn</button>
                </form>
            </div>
        </div>
        <dl class="detail-list">
            <dt>Mã đơn hàng</dt><dd><strong><?= e($booking['booking_code']) ?></strong></dd>
            <dt>Trạng thái hiện tại</dt><dd><?= booking_badge($booking['status']) ?></dd>
            <dt>Người đặt</dt><dd><a href="<?= url('users', ['do' => 'detail', 'id' => $booking['user_id']]) ?>"><?= e($booking['fullname']) ?></a></dd>
            <dt>Email / SĐT</dt><dd><?= e($booking['email']) ?> · <?= e($booking['phone']) ?></dd>
            <dt>Phim</dt><dd><strong><?= e($booking['movie_title']) ?></strong> (<?= (int)$booking['duration'] ?> phút)</dd>
            <dt>Rạp chiếu</dt><dd><?= e($booking['cinema_name']) ?><div class="muted small"><?= e($booking['cinema_address']) ?></div></dd>
            <dt>Phòng chiếu</dt><dd><?= e($booking['room_name']) ?></dd>
            <dt>Suất chiếu</dt><dd><?= e(substr($booking['show_time'], 0, 5)) ?> ngày <?= fdate($booking['show_date']) ?></dd>
            <dt>Ghế đã đặt</dt><dd><strong><?= e($booking['seats']) ?></strong></dd>
            <dt>Tổng tiền</dt><dd><strong style="font-size:1.15rem;color:var(--primary-dark)"><?= money($booking['total_price']) ?></strong></dd>
            <dt>Phương thức thanh toán</dt><dd><?= e($booking['payment_method']) ?></dd>
            <dt>Ngày đặt vé</dt><dd><?= fdate($booking['created_at'], 'd/m/Y H:i:s') ?></dd>
        </dl>
    </div>

    <div>
        <div class="card">
            <div class="card-head">
                <h3>Xác nhận & cập nhật trạng thái đơn hàng</h3>
            </div>
            <form method="POST" action="<?= url('bookings', ['do' => 'updateStatus']) ?>" class="js-validate">
                <?= csrf_field() ?>
                <input type="hidden" name="id" value="<?= (int)$booking['id'] ?>">
                <div class="form-group">
                    <label>Trạng thái mới <span class="req">*</span></label>
                    <select name="status" required>
                        <?php foreach (BOOKING_STATUSES as $k => $v): ?>
                            <option value="<?= $k ?>" <?= selected($booking['status'], $k) ?>><?= e($v[0]) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Ghi chú / lý do thay đổi</label>
                    <textarea name="note" maxlength="500" placeholder="VD: Đã đối soát thanh toán VietQR, khách đã soát vé tại quầy..."></textarea>
                </div>
                <button type="submit" class="btn btn-primary">Lưu trạng thái & ghi lịch sử</button>
            </form>
        </div>

        <div class="card">
            <div class="card-head">
                <h3>Lịch sử thay đổi trạng thái</h3>
            </div>
            <?php if ($logs): ?>
                <ul class="timeline">
                    <?php foreach ($logs as $l): ?>
                        <li>
                            <div>
                                <?= $l['old_status'] ? booking_badge($l['old_status']) . ' → ' : '' ?><?= booking_badge($l['new_status']) ?>
                            </div>
                            <div class="small muted">
                                <?= fdate($l['created_at'], 'd/m/Y H:i:s') ?> · Thực hiện bởi: <strong><?= e($l['actor_name'] ?: 'Hệ thống') ?></strong>
                            </div>
                            <?php if ($l['note']): ?><div class="small" style="margin-top:4px;"><?= e($l['note']) ?></div><?php endif; ?>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php else: ?>
                <p class="muted small">Đơn hàng chưa có thay đổi trạng thái nào kể từ khi tạo.</p>
            <?php endif; ?>
        </div>
    </div>
</div>

