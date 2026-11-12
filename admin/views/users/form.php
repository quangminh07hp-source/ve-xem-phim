<div class="card">
    <div class="card-head">
        <h2><?= $user ? 'Sửa tài khoản #' . (int)$user['id'] : 'Thêm tài khoản mới' ?></h2>
        <a href="<?= url('users') ?>" class="btn btn-light">← Danh sách</a>
    </div>
    <?= error_summary($errors) ?>
    <form method="POST" action="<?= url('users', ['do' => 'save']) ?>" class="js-validate" novalidate>
        <?= csrf_field() ?>
        <input type="hidden" name="id" value="<?= (int)($user['id'] ?? 0) ?>">

        <div class="form-grid">
            <div class="form-group">
                <label>Họ và tên <span class="req">*</span></label>
                <input type="text" name="fullname" value="<?= e($old['fullname'] ?? '') ?>" required maxlength="100" class="<?= finv($errors, 'fullname') ?>">
                <?= ferr($errors, 'fullname') ?>
            </div>
            <div class="form-group">
                <label>Email <span class="req">*</span></label>
                <input type="email" name="email" value="<?= e($old['email'] ?? '') ?>" required maxlength="150" class="<?= finv($errors, 'email') ?>">
                <?= ferr($errors, 'email') ?>
            </div>
            <div class="form-group">
                <label>Số điện thoại <span class="req">*</span></label>
                <input type="tel" name="phone" value="<?= e($old['phone'] ?? '') ?>" required data-phone class="<?= finv($errors, 'phone') ?>">
                <?= ferr($errors, 'phone') ?>
            </div>
            <div class="form-group">
                <label>Mật khẩu <?= $user ? '(để trống nếu không đổi)' : '<span class="req">*</span>' ?></label>
                <input type="password" name="password" <?= $user ? '' : 'required' ?> minlength="6" class="<?= finv($errors, 'password') ?>">
                <?= ferr($errors, 'password') ?>
            </div>
            <div class="form-group">
                <label>Vai trò <span class="req">*</span></label>
                <select name="role_id" id="roleSelect" required class="<?= finv($errors, 'role_id') ?>">
                    <?php foreach ($roles as $r): ?>
                        <option value="<?= $r['id'] ?>" <?= selected($old['role_id'] ?? 4, $r['id']) ?>><?= e($r['name']) ?></option>
                    <?php endforeach; ?>
                </select>
                <?= ferr($errors, 'role_id') ?>
            </div>
            <div class="form-group" id="cinemaGroup">
                <label>Rạp được phân công (dành cho Nhân viên rạp) <span class="req">*</span></label>
                <select name="cinema_id" id="cinemaSelect" class="<?= finv($errors, 'cinema_id') ?>">
                    <option value="">-- Chọn rạp phân công --</option>
                    <?php foreach ($cinemas as $c): ?>
                        <option value="<?= $c['id'] ?>" <?= selected($old['cinema_id'] ?? '', $c['id']) ?>><?= e($c['name']) ?></option>
                    <?php endforeach; ?>
                </select>
                <?= ferr($errors, 'cinema_id') ?>
            </div>
            <div class="form-group">
                <label>Trạng thái tài khoản <span class="req">*</span></label>
                <select name="status" required>
                    <option value="active" <?= selected($old['status'] ?? 'active', 'active') ?>>Hoạt động</option>
                    <option value="locked" <?= selected($old['status'] ?? '', 'locked') ?>>Khóa tài khoản</option>
                </select>
                <?= ferr($errors, 'status') ?>
            </div>
        </div>

        <div class="form-actions">
            <a href="<?= url('users') ?>" class="btn btn-light">Hủy</a>
            <button type="submit" class="btn btn-primary">Lưu tài khoản</button>
        </div>
    </form>
</div>
<script>
(function () {
    const roleSel = document.getElementById('roleSelect');
    const group = document.getElementById('cinemaGroup');
    const cinemaSel = document.getElementById('cinemaSelect');
    function sync() {
        const isStaff = roleSel.value === '3';
        group.style.display = isStaff ? '' : 'none';
        cinemaSel.required = isStaff;
    }
    roleSel.addEventListener('change', sync);
    sync();
})();
</script>

