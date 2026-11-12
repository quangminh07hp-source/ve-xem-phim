<div class="card">
    <div class="card-head">
        <h2>Danh sách rạp (<?= (int)$total ?>)</h2>
        <?php if (Auth::cinemaScope() === null): ?>
            <a href="<?= url('cinemas', ['do' => 'create']) ?>" class="btn btn-primary">+ Thêm rạp</a>
        <?php endif; ?>
    </div>

    <form class="toolbar" method="GET">
        <input type="hidden" name="page" value="cinemas">
        <div class="form-group"><input type="search" name="q" value="<?= e($q) ?>" placeholder="Tìm tên, địa chỉ, SĐT..."></div>
        <div class="form-group">
            <select name="status">
                <option value="">-- Tất cả trạng thái --</option>
                <option value="active" <?= selected($status, 'active') ?>>Đang hoạt động</option>
                <option value="inactive" <?= selected($status, 'inactive') ?>>Ngừng hoạt động</option>
            </select>
        </div>
        <button class="btn btn-light">Lọc</button>
    </form>

    <div class="table-wrap">
        <table class="table">
            <thead><tr><th>Ảnh</th><th>Tên rạp</th><th>Địa chỉ</th><th>Điện thoại</th><th>Phòng</th><th>Suất sắp tới</th><th>Trạng thái</th><th></th></tr></thead>
            <tbody>
            <?php foreach ($cinemas as $c): ?>
                <tr>
                    <td><?php if ($c['image']): ?><img class="thumb-wide" src="<?= e(asset_url($c['image'])) ?>" alt=""><?php else: ?><span class="muted small">Chưa có</span><?php endif; ?></td>
                    <td><strong><?= e($c['name']) ?></strong></td>
                    <td class="small"><?= e($c['address']) ?></td>
                    <td class="nowrap"><?= e($c['phone'] ?: '—') ?></td>
                    <td><?= (int)$c['room_count'] ?></td>
                    <td><?= (int)$c['upcoming_showtimes'] ?></td>
                    <td><?= $c['status'] === 'active' ? badge('Đang hoạt động', 'success') : badge('Ngừng hoạt động', 'secondary') ?></td>
                    <td class="actions">
                        <a class="btn btn-light btn-sm" href="<?= url('rooms', ['cinema_id' => $c['id']]) ?>">Phòng</a>
                        <a class="btn btn-light btn-sm" href="<?= url('cinemas', ['do' => 'edit', 'id' => $c['id']]) ?>">Sửa</a>
                        <?php if (Auth::cinemaScope() === null): ?>
                            <form method="POST" action="<?= url('cinemas', ['do' => 'delete']) ?>" data-confirm="Xóa rạp &quot;<?= e($c['name']) ?>&quot;?">
                                <?= csrf_field() ?><input type="hidden" name="id" value="<?= $c['id'] ?>">
                                <button class="btn btn-outline-danger btn-sm">Xóa</button>
                            </form>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$cinemas): ?><tr><td colspan="8" class="empty">Không có rạp nào phù hợp.</td></tr><?php endif; ?>
            </tbody>
        </table>
    </div>
    <?= pager($page, $pages) ?>
</div>

