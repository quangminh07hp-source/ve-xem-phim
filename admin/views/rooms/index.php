<div class="card">
    <div class="card-head">
        <h2>Danh sách phòng chiếu (<?= (int)$total ?>)</h2>
        <a href="<?= url('rooms', ['do' => 'create', 'cinema_id' => $cinemaId ?: null]) ?>" class="btn btn-primary">+ Thêm phòng chiếu</a>
    </div>

    <form class="toolbar" method="GET">
        <input type="hidden" name="page" value="rooms">
        <div class="form-group">
            <select name="cinema_id">
                <option value="">-- Tất cả rạp --</option>
                <?php foreach ($cinemas as $c): ?>
                    <option value="<?= $c['id'] ?>" <?= selected($cinemaId, $c['id']) ?>><?= e($c['name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group"><input type="search" name="q" value="<?= e($q) ?>" placeholder="Tên phòng, loại phòng, tên rạp..."></div>
        <div class="form-group">
            <select name="status">
                <option value="">-- Trạng thái --</option>
                <option value="active" <?= selected($status, 'active') ?>>Hoạt động</option>
                <option value="maintenance" <?= selected($status, 'maintenance') ?>>Bảo trì</option>
                <option value="inactive" <?= selected($status, 'inactive') ?>>Ngừng hoạt động</option>
            </select>
        </div>
        <button class="btn btn-light">Lọc</button>
    </form>

    <div class="table-wrap">
        <table class="table">
            <thead><tr><th>Tên phòng</th><th>Thuộc rạp</th><th>Loại phòng</th><th>Kích thước</th><th>Sức chứa</th><th>Suất chiếu</th><th>Trạng thái</th><th></th></tr></thead>
            <tbody>
            <?php foreach ($rooms as $r): ?>
                <tr>
                    <td><strong><?= e($r['name']) ?></strong></td>
                    <td><?= e($r['cinema_name']) ?></td>
                    <td><?= badge($r['room_type'], 'info') ?></td>
                    <td><?= (int)$r['rows_count'] ?> hàng × <?= (int)$r['cols_count'] ?> cột</td>
                    <td><strong><?= (int)$r['capacity'] ?></strong> ghế</td>
                    <td><?= (int)$r['showtime_count'] ?></td>
                    <td>
                        <?php
                        if ($r['status'] === 'active') echo badge('Hoạt động', 'success');
                        elseif ($r['status'] === 'maintenance') echo badge('Bảo trì', 'warning');
                        else echo badge('Ngừng hoạt động', 'secondary');
                        ?>
                    </td>
                    <td class="actions">
                        <a class="btn btn-light btn-sm" href="<?= url('rooms', ['do' => 'edit', 'id' => $r['id']]) ?>">Sửa & Sơ đồ ghế</a>
                        <form method="POST" action="<?= url('rooms', ['do' => 'delete']) ?>" data-confirm="Xóa phòng &quot;<?= e($r['name']) ?>&quot;?">
                            <?= csrf_field() ?><input type="hidden" name="id" value="<?= $r['id'] ?>">
                            <button class="btn btn-outline-danger btn-sm">Xóa</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$rooms): ?><tr><td colspan="8" class="empty">Chưa có phòng chiếu nào.</td></tr><?php endif; ?>
            </tbody>
        </table>
    </div>
    <?= pager($page, $pages) ?>
</div>

