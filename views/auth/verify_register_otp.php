<style>
    .otp-page { max-width: 440px; margin: 40px auto; }
    .otp-box {
        background: var(--bg-card, #1e293b);
        border: 1px solid var(--border-color, #334155);
        border-radius: 12px;
        padding: 28px 26px;
    }
    .otp-box h2 { font-size: 1.5rem; font-weight: 700; margin: 0 0 6px; color: #fff; }
    .otp-box .otp-sub { font-size: 0.92rem; color: #94a3b8; margin: 0 0 20px; }
    .otp-box .otp-alert {
        padding: 10px 14px; border-radius: 8px; margin-bottom: 14px; font-size: 0.9rem;
        background: rgba(239, 68, 68, 0.15); border: 1px solid #ef4444; color: #fca5a5;
    }
    .otp-box .otp-row {
        display: flex; justify-content: space-between; gap: 10px; margin-bottom: 18px;
    }
    .otp-box .otp-row input {
        width: 52px; height: 60px; flex: 0 0 52px;
        text-align: center; font-size: 1.6rem; font-weight: 700;
        color: #fff; background: #0f172a;
        border: 1.5px solid #475569; border-radius: 10px;
        outline: none; padding: 0; box-sizing: border-box;
    }
    .otp-box .otp-row input:focus {
        border-color: #ef4444; box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.25);
    }
    .otp-box .otp-status {
        display: flex; justify-content: space-between; align-items: center;
        font-size: 0.9rem; margin-bottom: 10px;
    }
    .otp-box .otp-resend {
        display: inline-flex; align-items: center; gap: 6px;
        color: #ef4444; font-weight: 600; text-decoration: none;
        background: none; border: none; padding: 0; cursor: pointer; font-size: 0.9rem;
    }
    .otp-box .otp-resend .ic {
        width: 20px; height: 20px; border-radius: 50%; background: #ef4444; color: #fff;
        display: inline-flex; align-items: center; justify-content: center; font-size: 0.8rem;
    }
    .otp-box .otp-resend.disabled { opacity: 0.45; cursor: not-allowed; }
    .otp-box .otp-timer { color: #94a3b8; }
    .otp-box .otp-timer b { color: #ef4444; }
    .otp-box .otp-note {
        display: flex; align-items: center; gap: 8px;
        font-size: 0.85rem; color: #94a3b8;
        border-top: 1px solid #334155; padding-top: 12px;
    }
    .otp-box .otp-note .ic {
        width: 18px; height: 18px; border-radius: 50%; background: #eab308; color: #fff;
        display: inline-flex; align-items: center; justify-content: center;
        font-size: 0.75rem; font-weight: 800; flex-shrink: 0;
    }
    .otp-box .otp-submit {
        width: 100%; margin-top: 20px; padding: 12px; border: none; border-radius: 8px;
        background: #f58220; color: #fff; font-weight: 700; font-size: 1rem; cursor: pointer;
    }
    .otp-box .otp-submit:hover { background: #ea580c; }
    .otp-box .otp-back {
        display: block; text-align: center; margin-top: 16px;
        color: #94a3b8; font-size: 0.88rem; text-decoration: none;
    }
    .otp-box .otp-back:hover { color: #fff; }

    @media (max-width: 480px) {
        .otp-box .otp-row input { width: 42px; flex-basis: 42px; height: 50px; font-size: 1.3rem; }
    }
</style>

<div class="otp-page">
    <div class="otp-box">
        <h2>Xác thực mã OTP</h2>
        <p class="otp-sub">Vui lòng nhập mã OTP vừa gửi đến email đã đăng ký</p>

        <?php if (!empty($error)): ?>
            <div class="otp-alert"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form action="index.php?action=verify_register_otp" method="POST" id="otpForm" autocomplete="off">
            <input type="hidden" name="otp" id="otpHidden">

            <div class="otp-row">
                <?php for ($i = 0; $i < 6; $i++): ?>
                    <input type="text" class="otp-digit" maxlength="1" inputmode="numeric" <?= $i === 0 ? 'autofocus' : '' ?>>
                <?php endfor; ?>
            </div>

            <div class="otp-status">
                <a href="index.php?action=resend_register_otp" class="otp-resend disabled" id="resendBtn">
                    <span class="ic">⟳</span> Gửi lại mã
                </a>
                <span class="otp-timer">Mã sẽ hết hạn trong <b id="countdown">01:00</b></span>
            </div>

            <div class="otp-note">
                <span class="ic">!</span>
                <span>Chỉ có thể gửi lại khi mã OTP cũ hết hiệu lực.</span>
            </div>

            <button type="submit" class="otp-submit">Xác Nhận</button>
        </form>

        <a href="index.php?action=cancel_register" class="otp-back">← Quay lại trang đăng ký</a>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const inputs = document.querySelectorAll('.otp-digit');
    const hidden = document.getElementById('otpHidden');
    const form = document.getElementById('otpForm');
    const countdown = document.getElementById('countdown');
    const resendBtn = document.getElementById('resendBtn');
    let remaining = <?= (int)($remainingTime ?? 300) ?>;

    function sync() {
        hidden.value = Array.from(inputs).map(i => i.value).join('');
    }

    inputs.forEach((input, idx) => {
        input.addEventListener('input', function () {
            this.value = this.value.replace(/\D/g, '').slice(0, 1);
            if (this.value && idx < inputs.length - 1) inputs[idx + 1].focus();
            sync();
        });
        input.addEventListener('keydown', function (e) {
            if (e.key === 'Backspace' && !this.value && idx > 0) {
                inputs[idx - 1].focus();
                inputs[idx - 1].value = '';
                sync();
            }
        });
        input.addEventListener('paste', function (e) {
            e.preventDefault();
            const digits = (e.clipboardData || window.clipboardData).getData('text').replace(/\D/g, '').slice(0, 6);
            digits.split('').forEach((d, i) => inputs[i].value = d);
            sync();
            inputs[Math.min(digits.length, 5)].focus();
        });
    });

    form.addEventListener('submit', function (e) {
        sync();
        if (hidden.value.length !== 6) {
            e.preventDefault();
            alert('Vui lòng nhập đủ 6 chữ số mã OTP!');
        }
    });

    resendBtn.addEventListener('click', function (e) {
        if (this.classList.contains('disabled')) e.preventDefault();
    });

    function fmt(s) {
        const m = Math.floor(s / 60), sec = s % 60;
        return String(m).padStart(2, '0') + ':' + String(sec).padStart(2, '0');
    }

    (function tick() {
        countdown.textContent = fmt(Math.max(remaining, 0));
        if (remaining <= 0) {
            resendBtn.classList.remove('disabled');
            return;
        }
        remaining--;
        setTimeout(tick, 1000);
    })();
});
</script>
