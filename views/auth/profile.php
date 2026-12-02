<section class="profile-page-wrap">
    <div class="profile-card">
        <div class="profile-head">
            <h1>Thông Tin Tài Khoản</h1>
        </div>

        <?php if (!empty($success)): ?>
            <div class="alert alert-success" style="background:#dcfce7;color:#166534;border:1px solid #86efac;padding:10px 14px;border-radius:8px;margin-bottom:18px;">
                <?= htmlspecialchars($success) ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($error)): ?>
            <div class="alert alert-danger" style="margin-bottom:18px;">
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <form action="index.php?action=profile" method="POST" class="profile-form">
            <div class="profile-grid">
                <!-- Họ và tên -->
                <div class="profile-field">
                    <label for="pfFullname">Họ và tên</label>
                    <div class="profile-input-wrap">
                        <span class="profile-input-icon" aria-hidden="true">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M12 12a5 5 0 1 0-5-5 5 5 0 0 0 5 5zm0 2c-4.42 0-8 2.24-8 5v1h16v-1c0-2.76-3.58-5-8-5z"/></svg>
                        </span>
                        <input type="text" id="pfFullname" name="fullname" value="<?= htmlspecialchars($profile['fullname'] ?? '') ?>" required>
                    </div>
                </div>

                <!-- Ngày sinh -->
                <div class="profile-field">
                    <label for="pfBirthday">Ngày sinh</label>
                    <div class="profile-input-wrap">
                        <span class="profile-input-icon" aria-hidden="true">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M19 4h-1V2h-2v2H8V2H6v2H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6a2 2 0 0 0-2-2zm0 16H5V9h14v11z"/></svg>
                        </span>
                        <input type="date" id="pfBirthday" name="birthday" value="<?= htmlspecialchars($profile['birthday'] ?? '') ?>">
                    </div>
                </div>

                <!-- Email -->
                <div class="profile-field">
                    <label for="pfEmail">Email</label>
                    <div class="profile-input-wrap">
                        <span class="profile-input-icon" aria-hidden="true">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M20 4H4a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V6a2 2 0 0 0-2-2zm0 4-8 5-8-5V6l8 5 8-5v2z"/></svg>
                        </span>
                        <input type="email" id="pfEmail" name="email" value="<?= htmlspecialchars($profile['email'] ?? '') ?>" readonly required>
                        <button type="button" class="profile-change-btn" id="btnToggleEmail">Thay đổi</button>
                    </div>
                </div>

                <!-- Số điện thoại -->
                <div class="profile-field">
                    <label for="pfPhone">Số điện thoại</label>
                    <div class="profile-input-wrap">
                        <span class="profile-input-icon" aria-hidden="true">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M17 2H7a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V4a2 2 0 0 0-2-2zm-5 18a1.25 1.25 0 1 1 0-2.5 1.25 1.25 0 0 1 0 2.5zm5-4H7V5h10v11z"/></svg>
                        </span>
                        <input type="text" id="pfPhone" name="phone" value="<?= htmlspecialchars($profile['phone'] ?? '') ?>" placeholder="Nhập số điện thoại">
                    </div>
                </div>

                <!-- Mật khẩu (bỏ Nam/Nữ bên trái theo yêu cầu) -->
                <div class="profile-field profile-field-password">
                    <label for="pfPassword">Mật khẩu</label>
                    <div class="profile-input-wrap">
                        <span class="profile-input-icon" aria-hidden="true">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M18 8h-1V6a5 5 0 0 0-10 0v2H6a2 2 0 0 0-2 2v10a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V10a2 2 0 0 0-2-2zm-6 9a2 2 0 1 1 2-2 2 2 0 0 1-2 2zm3-9H9V6a3 3 0 0 1 6 0v2z"/></svg>
                        </span>
                        <input type="password" id="pfPassword" value="••••••••••" readonly autocomplete="new-password">
                        <button type="button" class="profile-change-btn" id="btnTogglePassword">Thay đổi</button>
                    </div>
                </div>
            </div>

            <div class="profile-actions">
                <button type="submit" class="btn-profile-save">Cập nhật</button>
            </div>
        </form>
    </div>
</section>

<!-- Modal Thay Đổi Email (Bước 1: Nhập email mới -> Bước 2: 6 ô vuông mã OTP) -->
<div class="email-modal-overlay" id="emailChangeModal" style="display:none;" aria-hidden="true">
    <div class="email-modal-backdrop" id="emailModalBackdrop"></div>
    <div class="email-modal-dialog" role="dialog" aria-modal="true">
        <button type="button" class="email-modal-close" id="emailModalClose" aria-label="Đóng">&times;</button>

        <div id="emailModalStep1">
            <h2 class="email-modal-title">Thay Đổi Email</h2>
            <p class="email-modal-sub">Vui lòng cung cấp email mới, chúng tôi sẽ gửi mã xác thực cho bạn!</p>

            <div class="email-modal-err" id="emailModalErr1" style="display:none;"></div>

            <div class="email-modal-field">
                <label for="newEmailInput">Email mới</label>
                <input type="email" id="newEmailInput" placeholder="Nhập địa chỉ Email mới" autocomplete="off">
            </div>

            <button type="button" class="email-modal-submit" id="btnSendEmailOtp">TIẾP TỤC</button>
        </div>

        <div id="emailModalStep2" style="display:none;">
            <h2 class="email-modal-title">Nhập Mã Xác Nhận</h2>
            <p class="email-modal-sub">Mã xác thực 6 chữ số đã được gửi tới <strong id="otpTargetEmail"></strong></p>

            <div class="email-modal-err" id="emailModalErr2" style="display:none;"></div>

            <div class="email-otp-boxes" id="emailOtpBoxes">
                <input type="text" inputmode="numeric" maxlength="1" class="email-otp-box" aria-label="Số 1">
                <input type="text" inputmode="numeric" maxlength="1" class="email-otp-box" aria-label="Số 2">
                <input type="text" inputmode="numeric" maxlength="1" class="email-otp-box" aria-label="Số 3">
                <input type="text" inputmode="numeric" maxlength="1" class="email-otp-box" aria-label="Số 4">
                <input type="text" inputmode="numeric" maxlength="1" class="email-otp-box" aria-label="Số 5">
                <input type="text" inputmode="numeric" maxlength="1" class="email-otp-box" aria-label="Số 6">
            </div>

            <button type="button" class="email-modal-submit" id="btnVerifyEmailOtp">XÁC NHẬN</button>
        </div>
    </div>
</div>

<!-- Modal Chỉnh Sửa Mật Khẩu -->
<div class="email-modal-overlay" id="passwordChangeModal" style="display:none;" aria-hidden="true">
    <div class="email-modal-backdrop" id="passwordModalBackdrop"></div>
    <div class="email-modal-dialog" role="dialog" aria-modal="true">
        <button type="button" class="email-modal-close" id="passwordModalClose" aria-label="Đóng">&times;</button>
        <h2 class="email-modal-title" style="margin-bottom:18px;">Chỉnh Sửa Mật Khẩu</h2>

        <div class="email-modal-err" id="passwordModalErr" style="display:none;"></div>

        <div class="email-modal-field">
            <label for="curPassIn">Mật khẩu hiện tại</label>
            <div class="pw-modal-input-wrap">
                <input type="password" id="curPassIn" placeholder="Nhập Mật khẩu hiện tại" autocomplete="current-password">
                <button type="button" class="pw-eye-btn" data-target="curPassIn" aria-label="Hiện/Ẩn mật khẩu"><span class="material-symbols-outlined mi" aria-hidden="true">visibility</span></button>
            </div>
        </div>

        <div class="email-modal-field">
            <label for="newPassIn">Mật khẩu mới</label>
            <div class="pw-modal-input-wrap">
                <input type="password" id="newPassIn" placeholder="Nhập Mật khẩu mới" autocomplete="new-password">
                <button type="button" class="pw-eye-btn" data-target="newPassIn" aria-label="Hiện/Ẩn mật khẩu"><span class="material-symbols-outlined mi" aria-hidden="true">visibility</span></button>
            </div>
        </div>

        <div class="email-modal-field">
            <label for="confirmPassIn">Xác nhận mật khẩu mới</label>
            <div class="pw-modal-input-wrap">
                <input type="password" id="confirmPassIn" placeholder="Xác nhận mật khẩu mới" autocomplete="new-password">
                <button type="button" class="pw-eye-btn" data-target="confirmPassIn" aria-label="Hiện/Ẩn mật khẩu"><span class="material-symbols-outlined mi" aria-hidden="true">visibility</span></button>
            </div>
        </div>

        <button type="button" class="email-modal-submit" id="btnSavePasswordModal">CẬP NHẬT MẬT KHẨU MỚI</button>
    </div>
</div>

<script>
(function() {
    var emailBtn = document.getElementById('btnToggleEmail');
    var emailIn = document.getElementById('pfEmail');
    var modal = document.getElementById('emailChangeModal');
    var closeBtn = document.getElementById('emailModalClose');
    var backdrop = document.getElementById('emailModalBackdrop');
    var step1 = document.getElementById('emailModalStep1');
    var step2 = document.getElementById('emailModalStep2');
    var newEmailIn = document.getElementById('newEmailInput');
    var sendOtpBtn = document.getElementById('btnSendEmailOtp');
    var verifyOtpBtn = document.getElementById('btnVerifyEmailOtp');
    var errBox1 = document.getElementById('emailModalErr1');
    var errBox2 = document.getElementById('emailModalErr2');
    var otpTargetText = document.getElementById('otpTargetEmail');
    var otpInputs = Array.from(document.querySelectorAll('#emailOtpBoxes .email-otp-box'));

    function openEmailModal() {
        if (!modal) return;
        step1.style.display = 'block';
        step2.style.display = 'none';
        if (errBox1) errBox1.style.display = 'none';
        if (errBox2) errBox2.style.display = 'none';
        if (newEmailIn) newEmailIn.value = '';
        otpInputs.forEach(function(inp) { inp.value = ''; });
        modal.style.display = 'flex';
        if (newEmailIn) newEmailIn.focus();
    }

    function closeEmailModal() {
        if (modal) modal.style.display = 'none';
    }

    if (emailBtn) emailBtn.addEventListener('click', openEmailModal);
    if (closeBtn) closeBtn.addEventListener('click', closeEmailModal);
    if (backdrop) backdrop.addEventListener('click', closeEmailModal);

    if (sendOtpBtn) {
        sendOtpBtn.addEventListener('click', function() {
            var val = (newEmailIn.value || '').trim();
            if (!val) {
                errBox1.textContent = 'Vui lòng nhập địa chỉ Email mới.';
                errBox1.style.display = 'block';
                return;
            }
            errBox1.style.display = 'none';
            sendOtpBtn.disabled = true;
            sendOtpBtn.textContent = 'ĐANG GỬI MÃ...';

            var body = new URLSearchParams();
            body.append('new_email', val);

            fetch('index.php?action=send_email_change_otp', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8' },
                body: body.toString()
            })
            .then(function(r) { return r.json(); })
            .then(function(data) {
                if (!data || !data.ok) {
                    errBox1.textContent = (data && data.message) ? data.message : 'Không thể gửi mã xác nhận.';
                    errBox1.style.display = 'block';
                    return;
                }
                if (otpTargetText) otpTargetText.textContent = data.email;
                step1.style.display = 'none';
                step2.style.display = 'block';
                if (otpInputs[0]) otpInputs[0].focus();
            })
            .catch(function() {
                errBox1.textContent = 'Lỗi kết nối. Vui lòng thử lại.';
                errBox1.style.display = 'block';
            })
            .finally(function() {
                sendOtpBtn.disabled = false;
                sendOtpBtn.textContent = 'TIẾP TỤC';
            });
        });
    }

    otpInputs.forEach(function(inp, idx) {
        inp.addEventListener('input', function() {
            this.value = this.value.replace(/[^0-9]/g, '').slice(0, 1);
            if (this.value && idx < otpInputs.length - 1) {
                otpInputs[idx + 1].focus();
            }
        });
        inp.addEventListener('keydown', function(e) {
            if (e.key === 'Backspace' && !this.value && idx > 0) {
                otpInputs[idx - 1].focus();
            }
        });
        inp.addEventListener('paste', function(e) {
            var paste = (e.clipboardData || window.clipboardData).getData('text').replace(/[^0-9]/g, '').slice(0, 6);
            if (paste.length) {
                e.preventDefault();
                paste.split('').forEach(function(ch, i) {
                    if (otpInputs[i]) otpInputs[i].value = ch;
                });
                var focusIdx = Math.min(paste.length, otpInputs.length - 1);
                otpInputs[focusIdx].focus();
            }
        });
    });

    if (verifyOtpBtn) {
        verifyOtpBtn.addEventListener('click', function() {
            var code = otpInputs.map(function(i) { return i.value; }).join('');
            if (code.length < 6) {
                errBox2.textContent = 'Vui lòng nhập đủ 6 chữ số xác nhận.';
                errBox2.style.display = 'block';
                return;
            }
            errBox2.style.display = 'none';
            verifyOtpBtn.disabled = true;
            verifyOtpBtn.textContent = 'ĐANG XÁC NHẬN...';

            var body = new URLSearchParams();
            body.append('otp', code);

            fetch('index.php?action=verify_email_change_otp', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8' },
                body: body.toString()
            })
            .then(function(r) { return r.json(); })
            .then(function(data) {
                if (!data || !data.ok) {
                    errBox2.textContent = (data && data.message) ? data.message : 'Mã xác nhận không đúng.';
                    errBox2.style.display = 'block';
                    return;
                }
                if (emailIn) emailIn.value = data.email;
                closeEmailModal();
                window.location.href = 'index.php?action=profile&updated=1';
            })
            .catch(function() {
                errBox2.textContent = 'Lỗi kết nối. Vui lòng thử lại.';
                errBox2.style.display = 'block';
            })
            .finally(function() {
                verifyOtpBtn.disabled = false;
                verifyOtpBtn.textContent = 'XÁC NHẬN';
            });
        });
    }

    var passBtn = document.getElementById('btnTogglePassword');
    var pwModal = document.getElementById('passwordChangeModal');
    var pwClose = document.getElementById('passwordModalClose');
    var pwBackdrop = document.getElementById('passwordModalBackdrop');
    var pwErr = document.getElementById('passwordModalErr');
    var curPassIn = document.getElementById('curPassIn');
    var newPassIn = document.getElementById('newPassIn');
    var confirmPassIn = document.getElementById('confirmPassIn');
    var savePwBtn = document.getElementById('btnSavePasswordModal');

    function openPwModal() {
        if (!pwModal) return;
        if (pwErr) pwErr.style.display = 'none';
        if (curPassIn) curPassIn.value = '';
        if (newPassIn) newPassIn.value = '';
        if (confirmPassIn) confirmPassIn.value = '';
        pwModal.style.display = 'flex';
        if (curPassIn) curPassIn.focus();
    }

    function closePwModal() {
        if (pwModal) pwModal.style.display = 'none';
    }

    if (passBtn) passBtn.addEventListener('click', openPwModal);
    if (pwClose) pwClose.addEventListener('click', closePwModal);
    if (pwBackdrop) pwBackdrop.addEventListener('click', closePwModal);

    document.querySelectorAll('.pw-eye-btn').forEach(function(btn) {
        btn.addEventListener('click', function() {
            var target = document.getElementById(this.getAttribute('data-target'));
            if (!target) return;
            target.type = (target.type === 'password') ? 'text' : 'password';
        });
    });

    if (savePwBtn) {
        savePwBtn.addEventListener('click', function() {
            var c = (curPassIn.value || '');
            var n = (newPassIn.value || '');
            var cf = (confirmPassIn.value || '');
            if (!c || !n || !cf) {
                pwErr.textContent = 'Vui lòng nhập đầy đủ các ô mật khẩu.';
                pwErr.style.display = 'block';
                return;
            }
            pwErr.style.display = 'none';
            savePwBtn.disabled = true;
            savePwBtn.textContent = 'ĐANG CẬP NHẬT...';

            var body = new URLSearchParams();
            body.append('current_password', c);
            body.append('new_password', n);
            body.append('confirm_password', cf);

            fetch('index.php?action=change_password_ajax', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8' },
                body: body.toString()
            })
            .then(function(r) { return r.json(); })
            .then(function(data) {
                if (!data || !data.ok) {
                    pwErr.textContent = (data && data.message) ? data.message : 'Không thể đổi mật khẩu.';
                    pwErr.style.display = 'block';
                    return;
                }
                closePwModal();
                window.location.href = 'index.php?action=profile&updated=1';
            })
            .catch(function() {
                pwErr.textContent = 'Lỗi kết nối. Vui lòng thử lại.';
                pwErr.style.display = 'block';
            })
            .finally(function() {
                savePwBtn.disabled = false;
                savePwBtn.textContent = 'CẬP NHẬT MẬT KHẨU MỚI';
            });
        });
    }
})();
</script>
