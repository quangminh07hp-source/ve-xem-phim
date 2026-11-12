<div class="card">
    <div class="card-head">
        <h2>Danh sách tài khoản (<?= (int)$total ?>)</h2>
        <a href="<?= url('users', ['do' => 'create']) ?>" class="btn btn-primary">+ Thêm tài khoản</a>
    </div>

    <form class="toolbar" method="GET">
        <input type="hidden" name="page" value="users">
        <div class="form-group"><input type="search" name="q" value="<?= e($q) ?>" placeholder="Họ tên, email, số điện thoại..."></div>
        <div class="form-group">
            <select name="role_id">
                <option value="">-- Tất cả vai trò --</option>
                <?php foreach ($roles as $r): ?>
                    <option value="<?= $r['id'] ?>" <?= selected($roleId, $r['id']) ?>><?= e($r['name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group">
            <select name="status">
                <option value="">-- Trạng thái --</option>
                <option value="active" <?= selected($status, 'active') ?>>Hoạt động</option>
                <option value="locked" <?= selected($status, 'locked') ?>>Đã khóa</option>
            </select>
        </div>
        <button class="btn btn-light">Tìm kiếm</button>
    </form>

    <div class="table-wrap">
        <table class="table">
            <thead><tr><th>ID</th><th>Họ tên</th><th>Email</th><th>Điện thoại</th><th>Vai trò</th><th>Đơn vé</th><th>Trạng thái</th><th></th></tr></thead>
            <tbody>
            <?php foreach ($users as $u): ?>
                <tr>
                    <td>#<?= (int)$u['id'] ?></td>
                    <td><strong><?= e($u['fullname']) ?></strong></td>
                    <td><?= e($u['email']) ?></td>
                    <td class="nowrap"><?= e($u['phone']) ?></td>
                    <td>
                        <?= badge($u['role_name'], (int)$u['role_id'] === 1 ? 'danger' : ((int)$u['role_id'] === 2 ? 'primary' : ((int)$u['role_id'] === 3 ? 'info' : 'secondary'))) ?>
                        <?php if ($u['cinema_name']): ?><div class="muted small"><?= e($u['cinema_name']) ?></div><?php endif; ?>
                    </td>
                    <td><?= (int)$u['booking_count'] ?></td>
                    <td><?= $u['status'] === 'active' ? badge('Hoạt động', 'success') : badge('Đã khóa', 'danger') ?></td>
                    <td class="actions">
                        <a class="btn btn-light btn-sm" href="<?= url('users', ['do' => 'detail', 'id' => $u['id']]) ?>">Lịch sử</a>
                        <a class="btn btn-light btn-sm" href="<?= url('users', ['do' => 'edit', 'id' => $u['id']]) ?>">Sửa</a>
                        <?php if ((int)$u['id'] !== (int)Auth::user()['id']): ?>
                            <form method="POST" action="<?= url('users', ['do' => 'toggleLock']) ?>" data-confirm="<?= $u['status'] === 'active' ? 'Khóa' : 'Mở khóa' ?> tài khoản &quot;<?= e($u['email']) ?>&quot;?">
                                <?= csrf_field() ?><input type="hidden" name="id" value="<?= $u['id'] ?>">
                                <button class="btn <?= $u['status'] === 'active' ? 'btn-outline-danger' : 'btn-light' ?> btn-sm">
                                    <?= $u['status'] === 'active' ? 'Khóa' : 'Mở khóa' ?>
                                </button>
                            </form>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$users): ?><tr><td colspan="8" class="empty">Không tìm thấy người dùng nào.</td></tr><?php endif; ?>
            </tbody>
        </table>
    </div>
    <?= pager($page, $pages) ?>
</div>

