<?php
$pending = $_SESSION['pending_combo'];
$transferContent = $pending['transfer_content'] ?? ('VEPHIM ' . ($_SESSION['user']['phone'] ?? '0395415514') . ' ' . ($pending['qr_suffix'] ?? 'A'));
$amount = (int)($pending['total_price'] ?? 0);
$bankAccount = '106888845053';
$accountName = 'DINH QUANG MINH';
$bankName = 'VietinBank (Ngân hàng TMCP Công Thương Việt Nam)';
$vietqrCardUrl = "https://img.vietqr.io/image/ICB-{$bankAccount}-compact2.png?amount={$amount}&addInfo=" . urlencode($transferContent) . "&accountName=" . urlencode($accountName);
?>

<div class="checkout-layout">
    <!-- Cột trái: Thanh toán trực tuyến VietQR -->
    <div class="payment-panel">
        <h2><span class="material-symbols-outlined mi" aria-hidden="true">credit_card</span> Thanh Toán Trực Tuyến (Online Payment)</h2>
        <p class="auth-sub">Vui lòng quét mã VietQR hoặc chuyển khoản đúng nội dung để hoàn tất đặt Combo Bắp Nước</p>

        <div class="payment-methods">
            <label class="payment-option active">
                <input type="radio" name="payment_method" value="VietQR" checked>
                <div class="pm-info">
                    <strong><span class="material-symbols-outlined mi" aria-hidden="true">account_balance</span> Quét mã VietQR - Chuyển khoản 24/7</strong>
                </div>
            </label>
        </div>

        <div class="qr-payment-box">
            <div class="qr-card-container">
                <div class="qr-card-wrapper">
                    <img src="<?= $vietqrCardUrl ?>"
                         alt="Thẻ VietQR - <?= htmlspecialchars($accountName) ?>"
                         class="vietqr-card-img"
                         id="vietqrImg"
                         loading="eager"
                         onerror="if(!this.dataset.fallback){this.dataset.fallback=1; this.src='assets/qr_sample.jpg';}" />
                </div>
                <div class="qr-countdown-box" style="margin-top:10px;padding:8px 12px;border-radius:6px;background:#fff7ed;border:1px solid #fed7aa;color:#0f172a;font-size:0.88rem;text-align:center;">
                    <span class="material-symbols-outlined mi" aria-hidden="true">timer</span> Thời gian giữ mã: <strong id="qrCountdown" style="color:#ea580c;font-size:0.98rem;">02:00</strong>
                </div>
            </div>

            <div class="qr-details">
                <div class="qr-bank-header">
                    <span class="badge-bank">VIETINBANK</span>
                    <h4>Thông tin chuyển khoản</h4>
                </div>

                <div class="transfer-field-group">
                    <div class="field-label">Ngân hàng:</div>
                    <div class="field-val"><strong><?= $bankName ?></strong></div>
                </div>

                <div class="transfer-field-group">
                    <div class="field-label">Số tài khoản:</div>
                    <div class="field-val-row">
                        <strong class="highlight-val"><?= $bankAccount ?></strong>
                        <button type="button" class="btn-copy-chip" onclick="copyValue('<?= $bankAccount ?>', this)"><span class="material-symbols-outlined mi" aria-hidden="true">content_copy</span> Sao chép</button>
                    </div>
                </div>

                <div class="transfer-field-group">
                    <div class="field-label">Chủ tài khoản:</div>
                    <div class="field-val"><strong><?= $accountName ?></strong></div>
                </div>

                <div class="transfer-field-group">
                    <div class="field-label">Số tiền thanh toán:</div>
                    <div class="field-val-row">
                        <strong class="highlight-val text-orange"><?= number_format($amount, 0, ',', '.') ?> VNĐ</strong>
                        <button type="button" class="btn-copy-chip" onclick="copyValue('<?= $amount ?>', this)"><span class="material-symbols-outlined mi" aria-hidden="true">content_copy</span> Sao chép</button>
                    </div>
                </div>

                <div class="transfer-field-group transfer-memo-box">
                    <div class="field-label">Nội dung chuyển khoản (bắt buộc):</div>
                    <div class="memo-value-wrapper">
                        <code class="memo-code"><?= htmlspecialchars($transferContent) ?></code>
                        <button type="button" class="btn-copy-chip btn-copy-memo" data-copy="<?= htmlspecialchars($transferContent, ENT_QUOTES) ?>" onclick="copyValue(this.dataset.copy, this)"><span class="material-symbols-outlined mi" aria-hidden="true">content_copy</span> Sao chép nội dung</button>
                    </div>
                    <small class="memo-note"><span class="material-symbols-outlined mi" aria-hidden="true">warning</span> Quý khách vui lòng nhập chính xác nội dung chuyển khoản để hệ thống xác nhận đơn combo.</small>
                </div>

                <div class="qr-hint-alert">
                    <span class="material-symbols-outlined mi" aria-hidden="true">bolt</span> <strong>Mẹo quét nhanh:</strong> Mở App ngân hàng bất kỳ (MB Bank, Vietcombank, Techcombank, MoMo...), chọn <em>Quét QR</em>, mọi thông tin trên sẽ được điền tự động.
                </div>
            </div>
        </div>

        <div class="checkout-actions">
            <a href="index.php?action=combos" class="btn btn-outline" id="cancelComboBtn">
                ← Quay lại chọn combo
            </a>
        </div>
    </div>

    <!-- Cột phải: Chi tiết hóa đơn combo -->
    <div class="booking-summary-panel">
        <div class="summary-card">
            <h3><span class="material-symbols-outlined mi" aria-hidden="true">receipt_long</span> Chi Tiết Hóa Đơn Combo</h3>
            <hr>
            <p><strong><span class="material-symbols-outlined mi" aria-hidden="true">person</span> Khách hàng:</strong> <?= htmlspecialchars($_SESSION['user']['fullname']) ?></p>
            <?php if (!empty($_SESSION['user']['phone'])): ?>
                <p><strong><span class="material-symbols-outlined mi" aria-hidden="true">call</span> Số điện thoại:</strong> <?= htmlspecialchars($_SESSION['user']['phone']) ?></p>
            <?php endif; ?>
            <p><strong><span class="material-symbols-outlined mi" aria-hidden="true">mail</span> Email:</strong> <?= htmlspecialchars($_SESSION['user']['email']) ?></p>
            <hr>
            <p><strong><span class="material-symbols-outlined mi" aria-hidden="true">apartment</span> Rạp nhận:</strong> <?= htmlspecialchars($pending['cinema_name']) ?></p>
            <p><strong><span class="material-symbols-outlined mi" aria-hidden="true">fastfood</span> Món đã chọn:</strong> <?= htmlspecialchars($pending['combos_text']) ?></p>
            <p style="color:#15803d;font-size:0.86rem;"><strong><span class="material-symbols-outlined mi" aria-hidden="true">redeem</span> Ưu đãi thành viên (-10%):</strong> -<?= number_format((int)$pending['discount_amount'], 0, ',', '.') ?>đ</p>
            <hr>
            <p class="total-line"><strong>Tổng thanh toán:</strong> <span class="price-big"><?= number_format($amount, 0, ',', '.') ?>đ</span></p>
        </div>
    </div>
</div>

<script>
function copyValue(text, btn) {
    if (navigator.clipboard && window.isSecureContext) {
        navigator.clipboard.writeText(text).then(() => showCopied(btn)).catch(() => fallbackCopy(text, btn));
    } else {
        fallbackCopy(text, btn);
    }
}
function fallbackCopy(text, btn) {
    const ta = document.createElement('textarea');
    ta.value = text;
    ta.style.position = 'fixed';
    ta.style.opacity = '0';
    document.body.appendChild(ta);
    ta.focus();
    ta.select();
    try { document.execCommand('copy'); showCopied(btn); } catch (e) {}
    document.body.removeChild(ta);
}
function showCopied(btn) {
    const orig = btn.innerHTML;
    btn.innerHTML = '<span class="material-symbols-outlined mi" aria-hidden="true">check</span> Đã chép!';
    btn.classList.add('copied');
    setTimeout(() => { btn.innerHTML = orig; btn.classList.remove('copied'); }, 1800);
}

(function() {
    const timerEl = document.getElementById('qrCountdown');
    const cancelBtn = document.getElementById('cancelComboBtn');
    if (!timerEl) return;
    let secondsLeft = <?= (int)$secondsLeft ?>;
    let finished = false;

    function fmt(sec) {
        return String(Math.floor(sec / 60)).padStart(2, '0') + ':' + String(sec % 60).padStart(2, '0');
    }
    timerEl.textContent = fmt(secondsLeft);

    function showComboResultModal(type) {
        if (finished) return;
        finished = true;

        const overlay = document.createElement('div');
        overlay.style.cssText = 'position:fixed;inset:0;background:rgba(0,0,0,0.65);display:flex;align-items:center;justify-content:center;z-index:9999;';

        const isSuccess = (type === 'paid');
        const iconHtml = isSuccess
            ? '<div style="width:76px;height:76px;border-radius:50%;border:4px solid #22c55e;background:rgba(34,197,94,0.15);display:flex;align-items:center;justify-content:center;margin:0 auto 16px;"><svg width="42" height="42" viewBox="0 0 24 24" fill="none" stroke="#22c55e" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg></div>'
            : '<div style="width:76px;height:76px;border-radius:50%;border:4px solid #ef4444;background:rgba(239,68,68,0.15);display:flex;align-items:center;justify-content:center;margin:0 auto 16px;"><svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="#ef4444" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg></div>';

        const titleText = isSuccess ? 'Đồ ăn đã thanh toán' : 'Đồ ăn chưa thanh toán';
        const subText = 'Đang chuyển về lịch sử đồ ăn...';

        overlay.innerHTML = '<div style="background:#111827;color:#ffffff;padding:34px 44px;border-radius:14px;text-align:center;min-width:320px;box-shadow:0 20px 50px rgba(0,0,0,0.6);border:1px solid rgba(255,255,255,0.12);">'
            + iconHtml
            + '<div style="font-size:1.35rem;font-weight:700;margin-bottom:8px;color:#ffffff;">' + titleText + '</div>'
            + '<div style="font-size:0.9rem;color:#9ca3af;">' + subText + '</div>'
            + '</div>';

        document.body.appendChild(overlay);
        setTimeout(function() {
            window.location.href = 'index.php?action=combo_history';
        }, 2000);
    }

    function markUnpaidAndRedirect() {
        if (finished) return;
        fetch('index.php?action=combo_payment_cancel', { method: 'POST' })
            .catch(() => {})
            .finally(() => {
                showComboResultModal('unpaid');
            });
    }

    function pollStatus() {
        if (finished) return;
        fetch('index.php?action=combo_payment_status')
            .then(res => res.json())
            .then(data => {
                if (!data || !data.ok || finished) return;
                if (data.status === 'paid') {
                    showComboResultModal('paid');
                } else if (data.status === 'unpaid') {
                    showComboResultModal('unpaid');
                }
            })
            .catch(() => {});
    }

    if (cancelBtn) {
        cancelBtn.addEventListener('click', function(e) {
            e.preventDefault();
            finished = true;
            const backUrl = cancelBtn.getAttribute('href');
            fetch('index.php?action=combo_payment_cancel&mode=back', { method: 'POST' })
                .catch(() => {})
                .finally(() => {
                    window.location.href = backUrl;
                });
        });
    }

    window.addEventListener('pagehide', function() {
        if (!finished && navigator.sendBeacon) {
            navigator.sendBeacon('index.php?action=combo_payment_cancel&mode=back');
        }
    });

    setInterval(function() {
        if (finished) return;
        if (secondsLeft > 0) {
            secondsLeft--;
            timerEl.textContent = fmt(secondsLeft);
        }
        if (secondsLeft <= 0) {
            markUnpaidAndRedirect();
        }
    }, 1000);

    setInterval(pollStatus, 3000);
})();
</script>
