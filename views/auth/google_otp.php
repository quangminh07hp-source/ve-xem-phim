<div class="auth-wrapper">
    <div class="auth-card" style="text-align:center;">
        <h2><span class="material-symbols-outlined mi" aria-hidden="true">lock</span> Xác Thực Gmail</h2>
        <p class="auth-sub">
            Mã xác nhận 6 chữ số đã được gửi tới Gmail<br>
            <strong><?= htmlspecialchars($pendingEmail ?? '') ?></strong>
        </p>

        <?php if (!empty($error)): ?>
            <div class="alert alert-danger" style="text-align:left;"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form action="index.php?action=google_verify_otp" method="POST" id="googleOtpForm">
            <input type="hidden" name="otp" id="googleOtpHidden" value="">

            <div class="email-otp-boxes" id="googleOtpBoxes">
                <input type="text" inputmode="numeric" maxlength="1" class="email-otp-box" aria-label="Số 1" required>
                <input type="text" inputmode="numeric" maxlength="1" class="email-otp-box" aria-label="Số 2" required>
                <input type="text" inputmode="numeric" maxlength="1" class="email-otp-box" aria-label="Số 3" required>
                <input type="text" inputmode="numeric" maxlength="1" class="email-otp-box" aria-label="Số 4" required>
                <input type="text" inputmode="numeric" maxlength="1" class="email-otp-box" aria-label="Số 5" required>
                <input type="text" inputmode="numeric" maxlength="1" class="email-otp-box" aria-label="Số 6" required>
            </div>

            <button type="submit" class="btn btn-orange btn-block">Xác Nhận Đăng Nhập</button>
        </form>

        <p class="auth-switch" style="margin-top:16px;">
            <a href="index.php?action=login">← Quay lại trang đăng nhập</a>
        </p>
    </div>
</div>

<script>
(function() {
    var boxes = Array.from(document.querySelectorAll('#googleOtpBoxes .email-otp-box'));
    var hidden = document.getElementById('googleOtpHidden');
    var form = document.getElementById('googleOtpForm');
    if (!boxes.length) return;
    boxes[0].focus();

    function syncCode() {
        hidden.value = boxes.map(function(b) { return b.value; }).join('');
    }

    boxes.forEach(function(inp, idx) {
        inp.addEventListener('input', function() {
            this.value = this.value.replace(/[^0-9]/g, '').slice(0, 1);
            syncCode();
            if (this.value && idx < boxes.length - 1) boxes[idx + 1].focus();
        });
        inp.addEventListener('keydown', function(e) {
            if (e.key === 'Backspace' && !this.value && idx > 0) boxes[idx - 1].focus();
        });
        inp.addEventListener('paste', function(e) {
            var paste = (e.clipboardData || window.clipboardData).getData('text').replace(/[^0-9]/g, '').slice(0, 6);
            if (paste.length) {
                e.preventDefault();
                paste.split('').forEach(function(ch, i) { if (boxes[i]) boxes[i].value = ch; });
                syncCode();
                boxes[Math.min(paste.length, boxes.length - 1)].focus();
            }
        });
    });

    if (form) {
        form.addEventListener('submit', function() { syncCode(); });
    }
})();
</script>
