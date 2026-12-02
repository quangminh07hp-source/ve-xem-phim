<section class="feedback-page-wrap">
    <div class="feedback-page-card">
        <h1 class="feedback-title">Góp ý</h1>

        <div class="feedback-contact-info">
            <p>
                <strong>HOTLINE hỗ trợ:</strong>
                <a href="tel:0878567715" class="feedback-contact-link">0878567715 (9:00 - 22:00)</a>
            </p>
            <p>
                <strong>Email:</strong>
                <a href="mailto:quangminh07hp@gmail.com" class="feedback-contact-link">quangminh07hp@gmail.com</a>
            </p>
        </div>

        <?php if (!empty($error)): ?>
            <div class="alert alert-danger" style="margin-bottom:16px;"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form action="index.php?action=feedback" method="POST" class="feedback-form">
            <div class="feedback-row-3">
                <div class="feedback-field">
                    <label for="fbFullname">Họ và tên</label>
                    <input type="text" id="fbFullname" name="fullname" placeholder="Họ và tên" value="<?= htmlspecialchars($old['fullname'] ?? '') ?>" required>
                </div>
                <div class="feedback-field">
                    <label for="fbEmail">Email</label>
                    <input type="email" id="fbEmail" name="email" placeholder="Email" value="<?= htmlspecialchars($old['email'] ?? '') ?>" required>
                </div>
                <div class="feedback-field">
                    <label for="fbPhone">Số điện thoại</label>
                    <input type="text" id="fbPhone" name="phone" placeholder="Số điện thoại" value="<?= htmlspecialchars($old['phone'] ?? '') ?>">
                </div>
            </div>

            <div class="feedback-field feedback-field-full">
                <textarea id="fbContent" name="content" rows="7" placeholder="Nội dung" required><?= htmlspecialchars($old['content'] ?? '') ?></textarea>
            </div>

            <div class="feedback-actions">
                <button type="submit" class="btn-feedback-submit">Gửi góp ý</button>
            </div>
        </form>
    </div>
</section>

<?php if (!empty($sentSuccess)): ?>
<div class="feedback-toast" id="feedbackToast" role="status" aria-live="polite">
    <span class="feedback-toast-icon"><span class="material-symbols-outlined mi" aria-hidden="true">check</span></span>
    <div class="feedback-toast-body">
        <strong>Xác nhận góp ý</strong>
        <span>Cảm ơn bạn đã gửi góp ý cho MOFLIX.</span>
    </div>
    <button type="button" class="feedback-toast-close" id="feedbackToastClose" aria-label="Đóng">&times;</button>
</div>
<script>
(function() {
    var toast = document.getElementById('feedbackToast');
    var closeBtn = document.getElementById('feedbackToastClose');
    if (!toast) return;
    function hideToast() {
        toast.classList.add('is-hiding');
        setTimeout(function() { toast.remove(); }, 250);
    }
    if (closeBtn) closeBtn.addEventListener('click', hideToast);
    setTimeout(hideToast, 5000);
})();
</script>
<?php endif; ?>
