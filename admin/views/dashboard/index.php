<div class="grid grid-4">
    <div class="card stat-card">
        <div class="stat-icon"><span class="material-symbols-outlined mi" aria-hidden="true">payments</span></div>
        <div>
            <div class="stat-label">Tổng doanh thu</div>
            <div class="stat-value"><?= money($totalRevenue) ?></div>
        </div>
    </div>
    <div class="card stat-card">
        <div class="stat-icon"><span class="material-symbols-outlined mi" aria-hidden="true">confirmation_number</span></div>
        <div>
            <div class="stat-label">Tổng vé đã bán</div>
            <div class="stat-value"><?= number_format($totalTickets) ?></div>
        </div>
    </div>
    <div class="card stat-card">
        <div class="stat-icon"><span class="material-symbols-outlined mi" aria-hidden="true">movie</span></div>
        <div>
            <div class="stat-label">Tổng số phim</div>
            <div class="stat-value"><?= number_format($totalMovies) ?></div>
        </div>
    </div>
    <div class="card stat-card">
        <div class="stat-icon"><span class="material-symbols-outlined mi" aria-hidden="true">group</span></div>
        <div>
            <div class="stat-label">Khách hàng</div>
            <div class="stat-value"><?= number_format($totalUsers) ?></div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-head">
        <h2>Truy cập nhanh các chức năng quản trị</h2>
    </div>
    <div class="toolbar" style="margin-bottom:0;">
        <?php if (Auth::can('cinemas')): ?><a class="btn btn-light" href="<?= url('cinemas') ?>"><span class="material-symbols-outlined mi" aria-hidden="true">apartment</span> Quản lý rạp (<?= (int)$totalCinemas ?>)</a><?php endif; ?>
        <?php if (Auth::can('genres')): ?><a class="btn btn-light" href="<?= url('genres') ?>"><span class="material-symbols-outlined mi" aria-hidden="true">sell</span> Quản lý thể loại</a><?php endif; ?>
        <?php if (Auth::can('rooms')): ?><a class="btn btn-light" href="<?= url('rooms') ?>"><span class="material-symbols-outlined mi" aria-hidden="true">meeting_room</span> Quản lý phòng chiếu (<?= (int)$totalRooms ?>)</a><?php endif; ?>
        <?php if (Auth::can('movies')): ?><a class="btn btn-light" href="<?= url('movies') ?>"><span class="material-symbols-outlined mi" aria-hidden="true">movie</span> Quản lý phim (<?= (int)$totalMovies ?>)</a><?php endif; ?>
        <?php if (Auth::can('showtimes')): ?><a class="btn btn-light" href="<?= url('showtimes') ?>"><span class="material-symbols-outlined mi" aria-hidden="true">schedule</span> Quản lý suất chiếu</a><?php endif; ?>
        <?php if (Auth::can('bookings')): ?><a class="btn btn-light" href="<?= url('bookings') ?>"><span class="material-symbols-outlined mi" aria-hidden="true">confirmation_number</span> Quản lý đơn đặt vé</a><?php endif; ?>
        <?php if (Auth::can('comments')): ?><a class="btn btn-light" href="<?= url('comments') ?>"><span class="material-symbols-outlined mi" aria-hidden="true">chat</span> Quản lý bình luận</a><?php endif; ?>
        <?php if (Auth::can('users')): ?><a class="btn btn-light" href="<?= url('users') ?>"><span class="material-symbols-outlined mi" aria-hidden="true">group</span> Quản lý người dùng</a><?php endif; ?>
        <?php if (Auth::can('roles')): ?><a class="btn btn-light" href="<?= url('roles') ?>"><span class="material-symbols-outlined mi" aria-hidden="true">lock</span> Phân quyền</a><?php endif; ?>
        <?php if (Auth::can('stats')): ?><a class="btn btn-primary" href="<?= url('stats') ?>"><span class="material-symbols-outlined mi" aria-hidden="true">trending_up</span> Báo cáo & Thống kê</a><?php endif; ?>
    </div>
</div>

<div class="grid grid-2">
    <div class="card">
        <div class="card-head">
            <h3>Đơn đặt vé mới nhất</h3>
            <?php if (Auth::can('bookings')): ?><a class="small" href="<?= url('bookings') ?>">Xem tất cả →</a><?php endif; ?>
        </div>
        <div class="table-wrap">
            <table class="table">
                <thead><tr><th>Mã đơn</th><th>Khách hàng</th><th>Phim</th><th>Tổng tiền</th><th>Trạng thái</th></tr></thead>
                <tbody>
                <?php foreach ($recentBookings as $b): ?>
                    <tr>
                        <td><a href="<?= url('bookings', ['do' => 'detail', 'id' => $b['id']]) ?>"><strong><?= e($b['booking_code']) ?></strong></a></td>
                        <td><?= e($b['fullname']) ?></td>
                        <td class="small"><?= e($b['movie_title']) ?></td>
                        <td class="nowrap"><?= money($b['total_price']) ?></td>
                        <td><?= booking_badge($b['status']) ?></td>
                    </tr>
                <?php endforeach; ?>
                <?php if (!$recentBookings): ?><tr><td colspan="5" class="empty">Chưa có đơn đặt vé nào.</td></tr><?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="card">
        <div class="card-head">
            <h3>Suất chiếu sắp tới</h3>
            <?php if (Auth::can('showtimes')): ?><a class="small" href="<?= url('showtimes') ?>">Quản lý suất chiếu →</a><?php endif; ?>
        </div>
        <div class="table-wrap">
            <table class="table">
                <thead><tr><th>Phim</th><th>Rạp / Phòng</th><th>Ngày</th><th>Giờ</th><th>Giá vé</th></tr></thead>
                <tbody>
                <?php foreach ($upcomingShowtimes as $s): ?>
                    <tr>
                        <td><strong><?= e($s['movie_title']) ?></strong></td>
                        <td class="small"><?= e($s['cinema_name']) ?><br><span class="muted"><?= e($s['room_name']) ?></span></td>
                        <td class="nowrap"><?= fdate($s['show_date']) ?></td>
                        <td class="nowrap"><?= e(substr($s['show_time'], 0, 5)) ?><?= $s['end_time'] ? ' - ' . e(substr($s['end_time'], 0, 5)) : '' ?></td>
                        <td class="nowrap"><?= money($s['price']) ?></td>
                    </tr>
                <?php endforeach; ?>
                <?php if (!$upcomingShowtimes): ?><tr><td colspan="5" class="empty">Không có suất chiếu sắp tới.</td></tr><?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

