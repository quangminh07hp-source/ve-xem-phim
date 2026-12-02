<div class="auth-wrapper">
    <div class="auth-card">
        <h2><span class="material-symbols-outlined mi" aria-hidden="true">lock</span> Đăng Nhập Tài Khoản</h2>
        <p class="auth-sub">Đăng nhập để chọn ghế, thanh toán online và lưu lịch sử vé</p>

        <?php if (!empty($_GET['reset']) && $_GET['reset'] === 'success'): ?>
            <div class="alert alert-success" style="background:#dcfce7;color:#166534;border:1px solid #86efac;padding:10px 14px;border-radius:8px;margin-bottom:14px;">Đặt lại mật khẩu thành công! Vui lòng đăng nhập bằng mật khẩu mới.</div>
        <?php endif; ?>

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

            <div style="text-align:right;margin:-6px 0 16px;">
                <a href="index.php?action=forgot_password" style="color:#f58220;font-size:0.9rem;font-weight:600;">Quên mật khẩu?</a>
            </div>

            <button type="submit" class="btn btn-orange btn-block">Đăng Nhập</button>

            <div class="auth-or-divider"><span>hoặc</span></div>

            <a href="index.php?action=google_login" class="btn-google-signin" aria-label="Sign in with Google" style="text-decoration:none;">
                <svg width="18" height="18" viewBox="0 0 48 48" aria-hidden="true">
                    <path fill="#EA4335" d="M24 9.5c3.54 0 6.71 1.22 9.21 3.6l6.85-6.85C35.9 2.38 30.47 0 24 0 14.62 0 6.51 5.38 2.56 13.22l7.98 6.19C12.43 13.72 17.74 9.5 24 9.5z"/>
                    <path fill="#4285F4" d="M46.98 24.55c0-1.57-.15-3.09-.38-4.55H24v9.02h12.94c-.58 2.96-2.26 5.48-4.78 7.18l7.73 6c4.51-4.18 7.09-10.36 7.09-17.65z"/>
                    <path fill="#FBBC05" d="M10.53 28.59c-.48-1.45-.76-2.99-.76-4.59s.27-3.14.76-4.59l-7.98-6.19C.92 16.46 0 20.12 0 24c0 3.88.92 7.54 2.56 10.78l7.97-6.19z"/>
                    <path fill="#34A853" d="M24 48c6.48 0 11.93-2.13 15.89-5.81l-7.73-6c-2.15 1.45-4.92 2.3-8.16 2.3-6.26 0-11.57-4.22-13.47-9.91l-7.98 6.19C6.51 42.62 14.62 48 24 48z"/>
                </svg>
                <span>Sign in with Google</span>
            </a>
        </form>

        <p class="auth-switch">
            Chưa có tài khoản? <a href="index.php?action=register">Đăng ký ngay</a>
        </p>
    </div>
</div>
