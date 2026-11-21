<div class="card">
    <div class="card-head">
        <h2>Danh sách đơn đặt đồ ăn &amp; Combo (<?= (int)$total ?>)</h2>
    </div>

    <form class="toolbar" method="GET">
        <input type="hidden" name="page" value="combo_orders">
        <div class="form-group"><input type="search" name="q" value="<?= e($q) ?>" placeholder="Mã đơn, người đặt, SĐT, món..."></div>
        <div class="form-group">
            <select name="cinema_name">
                <option value="">-- Tất cả rạp --</option>
                <?php foreach ($cinemas as $c): ?>
                    <option value="<?= e($c['name']) ?>" <?= selected($cinemaName, $c['name']) ?>><?= e($c['name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group">
            <select name="status">
                <option value="">-- Tất cả trạng thái --</option>
                <option value="paid" <?= selected($status, 'paid') ?>>Đã thanh toán</option>
                <option value="pending" <?= selected($status, 'pending') ?>>Chờ thanh toán</option>
                <option value="cancelled" <?= selected($status, 'cancelled') ?>>Chưa thanh toán</option>
            </select>
        </div>
        <div class="form-group"><input type="date" name="date" value="<?= e($date) ?>"></div>
        <button class="btn btn-light">Tra cứu</button>
    </form>

    <div class="table-wrap">
        <table class="table">
            <thead>
                <tr>
                    <th>Mã đơn</th><th>Người đặt</th><th>Món đã chọn</th><th>Rạp nhận</th>
                    <th>Giảm giá</th><th>Tổng tiền</th><th>Ngày đặt</th><th>Trạng thái</th><th></th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($orders as $o): ?>
                <tr>
                    <td><strong>#<?= e($o['order_code']) ?></strong></td>
                    <td><strong><?= e($o['fullname']) ?></strong><div class="muted small"><?= e($o['phone']) ?></div></td>
                    <td><?= e($o['combos_text']) ?></td>
                    <td class="small"><?= e($o['cinema_name']) ?></td>
                    <td class="nowrap small"><?= $o['discount_amount'] > 0 ? '-' . money($o['discount_amount']) : '0đ' ?></td>
                    <td class="nowrap"><strong><?= money($o['total_price']) ?></strong></td>
                    <td class="nowrap small"><?= fdate($o['created_at'], 'd/m/Y H:i') ?></td>
                    <td><?= booking_badge($o['status']) ?></td>
                    <td class="actions">
                        <form method="POST" action="<?= url('combo_orders', ['do' => 'updateStatus']) ?>" style="display:inline-flex;gap:4px;">
                            <?= csrf_field() ?>
                            <input type="hidden" name="id" value="<?= (int)$o['id'] ?>">
                            <select name="status" class="form-control" style="padding:3px 6px;font-size:.82rem;">
                                <option value="pending" <?= selected($o['status'], 'pending') ?>>Chờ thanh toán</option>
                                <option value="paid" <?= selected($o['status'], 'paid') ?>>Đã thanh toán</option>
                                <option value="cancelled" <?= selected($o['status'], 'cancelled') ?>>Chưa thanh toán</option>
                            </select>
                            <button class="btn btn-light btn-sm">Lưu</button>
                        </form>
                        <form method="POST" action="<?= url('combo_orders', ['do' => 'delete']) ?>" data-confirm="Xóa đơn đồ ăn #<?= e($o['order_code']) ?>?">
                            <?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$o['id'] ?>">
                            <button class="btn btn-outline-danger btn-sm">Xóa</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$orders): ?><tr><td colspan="9" class="empty">Chưa có đơn đặt đồ ăn nào.</td></tr><?php endif; ?>
            </tbody>
        </table>
    </div>
    <?= pager($page, $pages) ?>
</div>
