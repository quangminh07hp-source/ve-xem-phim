<div class="card">
    <div class="card-head">
        <h2>Thông tin tài khoản: <?= e($user['fullname']) ?></h2>
        <div style="display:flex;gap:8px;">
            <a href="<?= url('users', ['do' => 'edit', 'id' => $user['id']]) ?>" class="btn btn-primary btn-sm">Sửa thông tin</a>
            <a href="<?= url('users') ?>" class="btn btn-light btn-sm">← Danh sách</a>
        </div>
    </div>
    <dl class="detail-list">
        <dt>Họ và tên</dt><dd><strong><?= e($user['fullname']) ?></strong></dd>
        <dt>Email</dt><dd><?= e($user['email']) ?></dd>
        <dt>Số điện thoại</dt><dd><?= e($user['phone']) ?></dd>
        <dt>Vai trò</dt><dd><?= badge($user['role_name'], 'info') ?><?= $user['cinema_name'] ? ' · ' . e($user['cinema_name']) : '' ?></dd>
        <dt>Trạng thái</dt><dd><?= $user['status'] === 'active' ? badge('Hoạt động', 'success') : badge('Đã khóa', 'danger') ?></dd>
        <dt>Ngày tạo</dt><dd><?= fdate($user['created_at'], 'd/m/Y H:i') ?></dd>
        <dt>Đăng nhập quản trị gần nhất</dt><dd><?= $user['last_login'] ? fdate($user['last_login'], 'd/m/Y H:i:s') : '—' ?></dd>
    </dl>
</div>

<div class="grid grid-2">
    <div class="card">
        <div class="card-head"><h3>Lịch sử đặt vé (<?= count($bookings) ?>)</h3></div>
        <div class="table-wrap">
            <table class="table">
                <thead><tr><th>Mã đơn</th><th>Phim / Rạp</th><th>Ghế</th><th>Tổng tiền</th><th>Trạng thái</th></tr></thead>
                <tbody>
                <?php foreach ($bookings as $b): ?>
                    <tr>
                        <td><a href="<?= url('bookings', ['do' => 'detail', 'id' => $b['id']]) ?>"><strong><?= e($b['booking_code']) ?></strong></a><div class="muted small"><?= fdate($b['created_at'], 'd/m/Y H:i') ?></div></td>
                        <td class="small"><strong><?= e($b['movie_title']) ?></strong><div class="muted"><?= e($b['cinema_name']) ?> · <?= e($b['room_name']) ?></div></td>
                        <td><?= e($b['seats']) ?></td>
                        <td class="nowrap"><?= money($b['total_price']) ?></td>
                        <td><?= booking_badge($b['status']) ?></td>
                    </tr>
                <?php endforeach; ?>
                <?php if (!$bookings): ?><tr><td colspan="5" class="empty">Chưa có giao dịch đặt vé nào.</td></tr><?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="card">
        <div class="card-head"><h3>Lịch sử hoạt động (<?= count($activities) ?>)</h3></div>
        <div class="table-wrap">
            <table class="table">
                <thead><tr><th>Thời gian</th><th>Hành động</th><th>Chi tiết</th><th>IP</th></tr></thead>
                <tbody>
                <?php foreach ($activities as $a): ?>
                    <tr>
                        <td class="nowrap small"><?= fdate($a['created_at'], 'd/m/Y H:i:s') ?></td>
                        <td><?= badge($a['action'], 'secondary') ?></td>
                        <td class="small"><?= e($a['description']) ?></td>
                        <td class="small muted"><?= e($a['ip']) ?></td>
                    </tr>
                <?php endforeach; ?>
                <?php if (!$activities): ?><tr><td colspan="4" class="empty">Chưa có lịch sử hoạt động.</td></tr><?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

