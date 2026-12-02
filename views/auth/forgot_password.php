<div class="auth-wrapper">
    <div class="auth-card">
        <h2><span class="material-symbols-outlined mi" aria-hidden="true">key</span> Quên Mật Khẩu</h2>
        <p class="auth-sub">
            <?= ($step === 1) ? 'Nhập email tài khoản của bạn để nhận mã xác nhận' : 'Nhập mã xác nhận đã gửi tới email và đặt mật khẩu mới' ?>
        </p>

        <?php if (!empty($error)): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <?php if (!empty($success)): ?>
            <div class="alert alert-success" style="background:#dcfce7;color:#166534;border:1px solid #86efac;padding:10px 14px;border-radius:8px;margin-bottom:14px;"><?= htmlspecialchars($success) ?></div>
        <?php endif; ?>

        <?php if ($step === 1): ?>
            <form action="index.php?action=forgot_password" method="POST" class="auth-form" autocomplete="off">
                <input type="hidden" name="mode" value="send_otp">
                <div class="form-group">
                    <label>Email tài khoản</label>
                    <input type="email" name="email" required placeholder="Nhập địa chỉ email đã đăng ký..." value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
                </div>

                <button type="submit" class="btn btn-orange btn-block">Gửi Mã Xác Nhận</button>
            </form>
        <?php else: ?>
            <form action="index.php?action=forgot_password" method="POST" class="auth-form" autocomplete="off">
                <input type="hidden" name="mode" value="reset_password">
                <div class="form-group">
                    <label>Email nhận mã</label>
                    <input type="email" value="<?= htmlspecialchars($_SESSION['password_reset']['email'] ?? '') ?>" disabled style="background:#f1f5f9;color:#475569;">
                </div>

                <div class="form-group">
                    <label>Mã xác nhận (6 chữ số)</label>
                    <input type="text" name="otp" required maxlength="6" pattern="[0-9]{6}" placeholder="Nhập mã 6 số từ email..." value="<?= htmlspecialchars($_POST['otp'] ?? '') ?>">
                </div>

                <div class="form-group">
                    <label>Mật khẩu mới</label>
                    <input type="password" name="new_password" required minlength="6" placeholder="Nhập mật khẩu mới (tối thiểu 6 ký tự)...">
                </div>

                <div class="form-group">
                    <label>Xác nhận mật khẩu mới</label>
                    <input type="password" name="confirm_password" required minlength="6" placeholder="Nhập lại mật khẩu mới...">
                </div>

                <button type="submit" class="btn btn-orange btn-block">Đặt Lại Mật Khẩu</button>
            </form>

            <div style="display:flex;justify-content:space-between;align-items:center;gap:12px;margin-top:16px;padding-top:14px;border-top:1px solid #e2e8f0;font-size:0.9rem;">
                <a href="index.php?action=resend_forgot_otp"
                   id="forgotResendBtn"
                   style="font-weight:600;color:#ef4444;<?= ($remainingTime > 0) ? 'opacity:0.45;pointer-events:none;cursor:not-allowed;' : '' ?>">
                    Gửi lại mã <span id="forgotResendTimer"><?= ($remainingTime > 0) ? '(' . sprintf('%02d:%02d', intdiv($remainingTime, 60), $remainingTime % 60) . ')' : '' ?></span>
                </a>
                <a href="index.php?action=forgot_password&restart=1" style="font-weight:600;color:#2563eb;">
                    Dùng email khác
                </a>
            </div>

            <script>
            (function() {
                var btn = document.getElementById('forgotResendBtn');
                var timerEl = document.getElementById('forgotResendTimer');
                if (!btn || !timerEl) return;

                var remaining = <?= (int)($remainingTime ?? 0) ?>;
                function fmt(s) {
                    var m = String(Math.floor(s / 60)).padStart(2, '0');
                    var sec = String(s % 60).padStart(2, '0');
                    return m + ':' + sec;
                }

                btn.addEventListener('click', function(e) {
                    if (remaining > 0) {
                        e.preventDefault();
                    }
                });

                if (remaining > 0) {
                    var iv = setInterval(function() {
                        remaining--;
                        if (remaining <= 0) {
                            clearInterval(iv);
                            timerEl.textContent = '';
                            btn.style.opacity = '1';
                            btn.style.pointerEvents = 'auto';
                            btn.style.cursor = 'pointer';
                        } else {
                            timerEl.textContent = '(' + fmt(remaining) + ')';
                        }
                    }, 1000);
                }
            })();
            </script>
        <?php endif; ?>

        <p class="auth-switch">
            Nhớ lại mật khẩu? <a href="index.php?action=login">Quay lại đăng nhập</a>
        </p>
    </div>
</div>
