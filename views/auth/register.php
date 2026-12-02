<div class="auth-wrapper">
    <div class="auth-card">
        <h2><span class="material-symbols-outlined mi" aria-hidden="true">edit_note</span> Đăng Ký Tài Khoản</h2>
        <p class="auth-sub">Tạo tài khoản mới để đặt vé xem phim nhanh chóng</p>

        <?php if (!empty($error)): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form action="index.php?action=register" method="POST" class="auth-form">
            <div class="form-group">
                <label>Họ và tên</label>
                <input type="text" name="fullname" required placeholder="Nhập họ và tên..." value="<?= htmlspecialchars($_POST['fullname'] ?? '') ?>">
            </div>

            <div class="form-group">
                <label>Địa chỉ Email</label>
                <input type="email" name="email" required placeholder="Nhập địa chỉ email..." value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
            </div>

            <div class="form-group">
                <label>Số điện thoại</label>
                <input type="text" name="phone" required placeholder="Nhập số điện thoại..." value="<?= htmlspecialchars($_POST['phone'] ?? '') ?>">
            </div>

            <div class="form-group">
                <label>Mật khẩu (tối thiểu 6 ký tự)</label>
                <input type="password" name="password" required placeholder="Nhập mật khẩu...">
            </div>

            <div class="form-group">
                <label>Xác nhận mật khẩu</label>
                <input type="password" name="confirm_password" required placeholder="Nhập lại mật khẩu...">
            </div>

            <button type="submit" class="btn btn-orange btn-block">Đăng Ký Ngay</button>
        </form>

        <p class="auth-switch">
            Đã có tài khoản? <a href="index.php?action=login">Đăng nhập</a>
        </p>
    </div>
</div>

