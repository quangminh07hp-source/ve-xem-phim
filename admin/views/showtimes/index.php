<div class="card">
    <div class="card-head">
        <h2>Danh sách suất chiếu (<?= (int)$total ?>)</h2>
        <a href="<?= url('showtimes', ['do' => 'create']) ?>" class="btn btn-primary">+ Thêm suất chiếu</a>
    </div>

    <form class="toolbar" method="GET">
        <input type="hidden" name="page" value="showtimes">
        <div class="form-group">
            <select name="cinema_id">
                <option value="">-- Tất cả rạp --</option>
                <?php foreach ($cinemas as $c): ?>
                    <option value="<?= $c['id'] ?>" <?= selected($cinemaId, $c['id']) ?>><?= e($c['name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group">
            <select name="movie_id">
                <option value="">-- Tất cả phim --</option>
                <?php foreach ($movies as $m): ?>
                    <option value="<?= $m['id'] ?>" <?= selected($movieId, $m['id']) ?>><?= e($m['title']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group"><input type="date" name="date" value="<?= e($date) ?>"></div>
        <button class="btn btn-light">Lọc</button>
    </form>

    <div class="table-wrap">
        <table class="table">
            <thead><tr><th>Phim</th><th>Rạp chiếu</th><th>Phòng</th><th>Ngày chiếu</th><th>Giờ chiếu</th><th>Giá vé</th><th>Đơn đặt</th><th></th></tr></thead>
            <tbody>
            <?php foreach ($showtimes as $s): ?>
                <tr>
                    <td><strong><?= e($s['movie_title']) ?></strong><div class="muted small"><?= (int)$s['duration'] ?> phút</div></td>
                    <td><?= e($s['cinema_name']) ?></td>
                    <td><?= badge($s['room_name'], 'info') ?></td>
                    <td class="nowrap"><?= fdate($s['show_date']) ?></td>
                    <td class="nowrap"><strong><?= e(substr($s['show_time'], 0, 5)) ?></strong> – <?= e(substr($s['end_time'] ?: '', 0, 5)) ?></td>
                    <td class="nowrap"><?= money($s['price']) ?></td>
                    <td><?= (int)$s['booking_count'] ?></td>
                    <td class="actions">
                        <a class="btn btn-light btn-sm" href="<?= url('showtimes', ['do' => 'edit', 'id' => $s['id']]) ?>">Sửa</a>
                        <form method="POST" action="<?= url('showtimes', ['do' => 'delete']) ?>" data-confirm="Xóa suất chiếu này?">
                            <?= csrf_field() ?><input type="hidden" name="id" value="<?= $s['id'] ?>">
                            <button class="btn btn-outline-danger btn-sm">Xóa</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$showtimes): ?><tr><td colspan="8" class="empty">Không có suất chiếu nào phù hợp.</td></tr><?php endif; ?>
            </tbody>
        </table>
    </div>
    <?= pager($page, $pages) ?>
</div>

