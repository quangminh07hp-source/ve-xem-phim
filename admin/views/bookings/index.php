<div class="card">
    <div class="card-head">
        <h2>Danh sách đơn đặt vé (<?= (int)$total ?>)</h2>
    </div>

    <form class="toolbar" method="GET">
        <input type="hidden" name="page" value="bookings">
        <div class="form-group"><input type="search" name="q" value="<?= e($q) ?>" placeholder="Mã đơn, người đặt, SĐT, phim..."></div>
        <div class="form-group">
            <select name="cinema_id">
                <option value="">-- Tất cả rạp --</option>
                <?php foreach ($cinemas as $c): ?>
                    <option value="<?= $c['id'] ?>" <?= selected($cinemaId, $c['id']) ?>><?= e($c['name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group">
            <select name="status">
                <option value="">-- Tất cả trạng thái --</option>
                <?php foreach (BOOKING_STATUSES as $k => $v): ?>
                    <option value="<?= $k ?>" <?= selected($status, $k) ?>><?= e($v[0]) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group"><input type="date" name="date" value="<?= e($date) ?>"></div>
        <button class="btn btn-light">Tra cứu</button>
    </form>

    <div class="table-wrap">
        <table class="table">
            <thead>
                <tr>
                    <th>Mã đơn</th><th>Người đặt</th><th>Phim</th><th>Rạp / Phòng</th>
                    <th>Suất chiếu</th><th>Ghế</th><th>Tổng tiền</th><th>Thanh toán</th><th>Ngày đặt</th><th>Trạng thái</th><th></th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($bookings as $b): ?>
                <tr>
                    <td><a href="<?= url('bookings', ['do' => 'detail', 'id' => $b['id']]) ?>"><strong><?= e($b['booking_code']) ?></strong></a></td>
                    <td><strong><?= e($b['fullname']) ?></strong><div class="muted small"><?= e($b['phone']) ?></div></td>
                    <td><?= e($b['movie_title']) ?></td>
                    <td class="small"><?= e($b['cinema_name']) ?><div class="muted"><?= e($b['room_name']) ?></div></td>
                    <td class="nowrap small"><?= e(substr($b['show_time'], 0, 5)) ?> · <?= fdate($b['show_date']) ?></td>
                    <td><strong><?= e($b['seats']) ?></strong></td>
                    <td class="nowrap"><strong><?= money($b['total_price']) ?></strong></td>
                    <td class="small"><?= e($b['payment_method']) ?></td>
                    <td class="nowrap small"><?= fdate($b['created_at'], 'd/m/Y H:i') ?></td>
                    <td><?= booking_badge($b['status']) ?></td>
                    <td class="actions">
                        <a class="btn btn-light btn-sm" href="<?= url('bookings', ['do' => 'detail', 'id' => $b['id']]) ?>">Chi tiết / Cập nhật</a>
                        <form method="POST" action="<?= url('bookings', ['do' => 'delete']) ?>" data-confirm="Xóa đơn đặt vé <?= e($b['booking_code']) ?>?">
                            <?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$b['id'] ?>">
                            <button class="btn btn-outline-danger btn-sm">Xóa</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$bookings): ?><tr><td colspan="11" class="empty">Không tìm thấy đơn đặt vé nào.</td></tr><?php endif; ?>
            </tbody>
        </table>
    </div>
    <?= pager($page, $pages) ?>
</div>

