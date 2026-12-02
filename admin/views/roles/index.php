<div class="grid grid-4">
    <?php foreach ($roles as $r): ?>
        <div class="card stat-card">
            <div class="stat-icon"><span class="material-symbols-outlined mi" aria-hidden="true">lock</span></div>
            <div>
                <div class="stat-label"><?= e($r['name']) ?> (<?= e($r['code']) ?>)</div>
                <div class="stat-value"><?= (int)$r['user_count'] ?> <small class="muted" style="font-size:.85rem">tài khoản</small></div>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<div class="card">
    <div class="card-head">
        <h2>Ma trận phân quyền chức năng</h2>
    </div>
    <p class="muted small">
        • <strong>Quản trị tổng</strong>: Toàn quyền quản lý hệ thống.<br>
        • <strong>Quản lí chung</strong>: Quản lý các chức năng được cấp quyền bên dưới.<br>
        • <strong>Nhân viên rạp</strong>: Chỉ quản lý dữ liệu thuộc rạp được phân công trong phạm vi quyền được bật.<br>
        • <strong>Khách hàng (User)</strong>: Chỉ sử dụng các chức năng đặt vé phía khách hàng, bị chặn hoàn toàn khỏi trang quản trị.
    </p>

    <form method="POST" action="<?= url('roles', ['do' => 'save']) ?>">
        <?= csrf_field() ?>
        <div class="table-wrap">
            <table class="table perm-table">
                <thead>
                    <tr>
                        <th>Chức năng / Module</th>
                        <th>Quản trị tổng</th>
                        <th>Quản lí chung</th>
                        <th>Nhân viên rạp (theo rạp phân công)</th>
                        <th>Khách hàng (User)</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach (ADMIN_PERMISSIONS as $perm => $label): ?>
                    <tr>
                        <td><strong><?= e($label) ?></strong> <span class="muted small">(<?= e($perm) ?>)</span></td>
                        <td><?= badge('Toàn quyền', 'success') ?></td>
                        <td>
                            <input type="checkbox" name="perms[2][]" value="<?= e($perm) ?>" <?= !empty($matrix[2][$perm]) ? 'checked' : '' ?>>
                        </td>
                        <td>
                            <input type="checkbox" name="perms[3][]" value="<?= e($perm) ?>" <?= !empty($matrix[3][$perm]) ? 'checked' : '' ?>>
                        </td>
                        <td><?= badge('Không có quyền', 'secondary') ?></td>
                    </tr>
                <?php endforeach; ?>
                <tr>
                    <td><strong>Quản lý phân quyền</strong> <span class="muted small">(roles)</span></td>
                    <td><?= badge('Toàn quyền', 'success') ?></td>
                    <td><?= badge('Chỉ Quản trị tổng', 'secondary') ?></td>
                    <td><?= badge('Chỉ Quản trị tổng', 'secondary') ?></td>
                    <td><?= badge('Không có quyền', 'secondary') ?></td>
                </tr>
                </tbody>
            </table>
        </div>
        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Lưu cấu hình phân quyền</button>
        </div>
    </form>
</div>

