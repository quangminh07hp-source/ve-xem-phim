<div class="auth-wrapper">
    <div class="auth-card">
        <h2>🔐 Đăng Nhập Tài Khoản</h2>
        <p class="auth-sub">Đăng nhập để chọn ghế, thanh toán online và lưu lịch sử vé</p>

        <?php if (!empty($error)): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form action="index.php?action=login" method="POST" class="auth-form" autocomplete="off">
            <div class="form-group">
                <label>Email đăng nhập</label>
                <input type="email" name="email" required placeholder="Nhập địa chỉ email..." value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
            </div>

            <div class="form-group">
                <label>Mật khẩu</label>
                <input type="password" name="password" required placeholder="Nhập mật khẩu...">
            </div>

            <button type="submit" class="btn btn-orange btn-block">Đăng Nhập</button>
        </form>

        <p class="auth-switch">
            Chưa có tài khoản? <a href="index.php?action=register">Đăng ký ngay</a>
        </p>
    </div>
</div>
