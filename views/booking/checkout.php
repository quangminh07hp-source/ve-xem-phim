<?php
$pending = $_SESSION['pending_booking'];
$transferContent = $pending['transfer_content'] ?? ('VEPHIM ' . ($_SESSION['user']['phone'] ?? '0395415514') . ' ' . ($pending['qr_suffix'] ?? 'A'));
$amount = (int)($pending['total_price'] ?? 0);
$bankAccount = '0395415514';
$accountName = 'DINH QUANG MINH';
$bankName = 'MB Bank (Ngân hàng TMCP Quân Đội)';
$qrSuffix = $pending['qr_suffix'] ?? '';

// URL VietQR tạo hình ảnh thẻ thanh toán chuẩn MB Bank theo đúng mẫu hình ảnh yêu cầu (template compact2)
$vietqrCardUrl = "https://img.vietqr.io/image/MB-{$bankAccount}-compact2.png?amount={$amount}&addInfo=" . urlencode($transferContent) . "&accountName=" . urlencode($accountName);
?>

<div class="checkout-layout">
    <!-- Cột trái: Phương thức Thanh toán Online -->
    <div class="payment-panel">
        <h2>💳 Thanh Toán Trực Tuyến (Online Payment)</h2>
        <p class="auth-sub">Vui lòng chọn cổng thanh toán trực tuyến và quét mã VietQR để hoàn tất</p>

        <form action="index.php?action=process_payment" method="POST" id="paymentForm">
            <div class="payment-methods">
                <label class="payment-option active">
                    <input type="radio" name="payment_method" value="VietQR (Chuyển khoản ngân hàng 24/7)" checked>
                    <div class="pm-info">
                        <strong>🏦 Quét mã VietQR - Chuyển khoản MB Bank 24/7</strong>
                        <span>Tự động nhận diện STK 0395415514, số tiền & nội dung</span>
                    </div>
                </label>

                <label class="payment-option">
                    <input type="radio" name="payment_method" value="Ví điện tử MoMo">
                    <div class="pm-info">
                        <strong>📱 Ví điện tử MoMo / App Ngân hàng bất kỳ</strong>
                        <span>Quét mã VietQR chuyển khoản liên ngân hàng 24/7 siêu tốc</span>
                    </div>
                </label>

                <label class="payment-option">
                    <input type="radio" name="payment_method" value="Cổng thanh toán VNPay-QR">
                    <div class="pm-info">
                        <strong>💠 Cổng thanh toán VNPay / Thẻ ATM nội địa</strong>
                        <span>Hỗ trợ quét qua ứng dụng ngân hàng hoặc thẻ ATM nội địa</span>
                    </div>
                </label>
            </div>

            <!-- Khung mã QR Thanh toán Online MB Bank -->
            <div class="qr-payment-box">
                <div class="qr-card-container">
                    <div class="qr-card-wrapper">
                        <img src="<?= $vietqrCardUrl ?>"
                             alt="Thẻ VietQR MB Bank - <?= htmlspecialchars($accountName) ?>"
                             class="vietqr-card-img"
                             id="vietqrImg"
                             loading="eager"
                             onerror="if(!this.dataset.fallback){this.dataset.fallback=1; this.src='assets/qr_sample.jpg';}" />
                    </div>
                </div>

                <div class="qr-details">
                    <div class="qr-bank-header">
                        <span class="badge-bank">MB BANK</span>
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
                            <button type="button" class="btn-copy-chip" onclick="copyValue('<?= $bankAccount ?>', this)">📋 Sao chép</button>
                        </div>
                    </div>

                    <div class="transfer-field-group">
                        <div class="field-label">Chủ tài khoản:</div>
                        <div class="field-val"><strong class="account-name-val"><?= $accountName ?></strong></div>
                    </div>

                    <div class="transfer-field-group">
                        <div class="field-label">Số tiền:</div>
                        <div class="field-val-row">
                            <strong class="price-big"><?= number_format($amount, 0, ',', '.') ?> VNĐ</strong>
                            <button type="button" class="btn-copy-chip" onclick="copyValue('<?= $amount ?>', this)">📋 Sao chép</button>
                        </div>
                    </div>

                    <div class="transfer-field-group transfer-memo-box">
                        <div class="field-label">Nội dung chuyển khoản (bắt buộc):</div>
                        <div class="memo-value-wrapper">
                            <code class="memo-code"><?= htmlspecialchars($transferContent) ?></code>
                            <button type="button" class="btn-copy-chip btn-copy-memo" onclick="copyValue('<?= htmlspecialchars($transferContent, ENT_QUOTES) ?>', this)">📋 Sao chép nội dung</button>
                        </div>
                        <small class="memo-note">⚠️ Quý khách vui lòng nhập chính xác nội dung chuyển khoản để hệ thống tự động xác nhận vé.</small>
                    </div>

                    <div class="qr-hint-alert">
                        ⚡ <strong>Mẹo quét nhanh:</strong> Mở App ngân hàng bất kỳ (MB Bank, Vietcombank, Techcombank, MoMo...), chọn <em>Quét QR</em>, mọi thông tin trên sẽ được điền tự động.
                    </div>
                </div>
            </div>

            <div class="checkout-actions">
                <button type="submit" class="btn btn-primary btn-lg">
                    ✅ Xác Nhận Đã Thanh Toán & Nhận Vé Ngay
                </button>
                <a href="index.php?action=seats&showtime_id=<?= $showtime['id'] ?>" class="btn btn-outline">
                    ← Quay lại chọn ghế
                </a>
            </div>
        </form>
    </div>

    <!-- Cột phải: Thông tin đơn hàng -->
    <div class="booking-summary-panel">
        <div class="summary-card">
            <h3>🧾 Chi Tiết Hóa Đơn</h3>
            <hr>
            <p><strong>👤 Khách hàng:</strong> <?= htmlspecialchars($_SESSION['user']['fullname']) ?></p>
            <p><strong>📞 Số điện thoại:</strong> <?= htmlspecialchars($_SESSION['user']['phone']) ?></p>
            <p><strong>📧 Email:</strong> <?= htmlspecialchars($_SESSION['user']['email']) ?></p>
            <hr>
            <p><strong>🎬 Phim:</strong> <?= htmlspecialchars($showtime['movie_title']) ?></p>
            <p><strong>🏢 Rạp:</strong> <?= htmlspecialchars($showtime['cinema_name']) ?></p>
            <p><strong>🚪 Phòng:</strong> <?= htmlspecialchars($showtime['room_name']) ?></p>
            <p><strong>📅 Suất chiếu:</strong> <?= substr($showtime['show_time'], 0, 5) ?> - <?= date('d/m/Y', strtotime($showtime['show_date'])) ?></p>
            <p><strong>💺 Ghế ngồi (<?= $pending['seat_count'] ?> ghế):</strong> <span class="highlight-text"><?= htmlspecialchars($pending['seats']) ?></span></p>
            <hr>
            <p class="total-line"><strong>Tổng thanh toán:</strong> <span class="price-big"><?= number_format($pending['total_price'], 0, ',', '.') ?>đ</span></p>
        </div>
    </div>
</div>

<script>
document.querySelectorAll('.payment-option input').forEach(radio => {
    radio.addEventListener('change', function() {
        document.querySelectorAll('.payment-option').forEach(el => el.classList.remove('active'));
        this.closest('.payment-option').classList.add('active');
    });
});

function copyValue(text, btn) {
    if (navigator.clipboard && window.isSecureContext) {
        navigator.clipboard.writeText(text).then(() => showCopied(btn)).catch(() => fallbackCopy(text, btn));
    } else {
        fallbackCopy(text, btn);
    }
}

function fallbackCopy(text, btn) {
    const textArea = document.createElement("textarea");
    textArea.value = text;
    textArea.style.position = "fixed";
    textArea.style.left = "-999999px";
    document.body.appendChild(textArea);
    textArea.focus();
    textArea.select();
    try {
        document.execCommand('copy');
        showCopied(btn);
    } catch (err) {
        console.error('Lỗi sao chép:', err);
    }
    textArea.remove();
}

function showCopied(btn) {
    const orig = btn.innerHTML;
    btn.innerHTML = '✓ Đã sao chép!';
    btn.classList.add('copied');
    setTimeout(() => {
        btn.innerHTML = orig;
        btn.classList.remove('copied');
    }, 1800);
}
</script>
