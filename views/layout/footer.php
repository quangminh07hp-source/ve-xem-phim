    </main>
    <footer class="footer site-footer">
        <div class="container">
            <div class="footer-grid">
                <div class="footer-col">
                    <h4 class="footer-title">GIỚI THIỆU</h4>
                    <ul class="footer-links">
                        <li><a href="index.php?action=about">Về Chúng Tôi</a></li>
                        <li><a href="index.php?action=terms">Thoả Thuận Sử Dụng</a></li>
                        <li><a href="index.php?action=rules">Quy Chế Hoạt Động</a></li>
                        <li><a href="index.php?action=privacy">Chính Sách Bảo Mật</a></li>
                    </ul>
                </div>

                <div class="footer-col">
                    <h4 class="footer-title">GÓC ĐIỆN ẢNH</h4>
                    <ul class="footer-links">
                        <li><a href="index.php?genre_id=1">Thể Loại Phim</a></li>
                        <li><a href="index.php?action=reviews">Bình Luận Phim</a></li>
                        <li><a href="index.php?action=promotions">Chương Trình Khuyến Mãi</a></li>
                        <li><a href="index.php?tab=now#movieCategoryTabs">Phim Đang Chiếu</a></li>
                        <li><a href="index.php?tab=coming#movieCategoryTabs">Phim Sắp Chiếu</a></li>
                        <li><a href="index.php?tab=favorite#movieCategoryTabs">Phim Được Yêu Thích</a></li>
                    </ul>
                </div>

                <div class="footer-col">
                    <h4 class="footer-title">HỖ TRỢ</h4>
                    <ul class="footer-links">
                        <li><a href="index.php?action=feedback">Góp Ý</a></li>
                        <li><a href="<?= !empty($_SESSION['user']) ? 'index.php?open_chat=1' : 'index.php?action=login' ?>" id="footerChatbotLink">Chatbot AI</a></li>
                        <li><a href="index.php?action=faq">FAQ</a></li>
                    </ul>
                </div>

                <div class="footer-col footer-brand-col">
                    <a href="index.php" class="footer-logo-box" title="Trang chủ MOFLIX" aria-label="MOFLIX">
                        <svg viewBox="0 0 220 120" width="160" height="88" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="MOFLIX">
                            <defs>
                                <linearGradient id="mfRed" x1="0" y1="0" x2="1" y2="1">
                                    <stop offset="0%" stop-color="#ff1e1e"/>
                                    <stop offset="100%" stop-color="#b80000"/>
                                </linearGradient>
                            </defs>
                            <!-- Biểu tượng M dải phim đỏ -->
                            <path d="M52 66 L73 14 C75 9 80 8 85 8 L96 8 C101 8 104 11 106 16 L118 46 L130 16 C132 11 135 8 140 8 L151 8 C156 8 161 9 163 14 L184 66 L165 66 L149 25 L129 66 L107 66 L87 25 L71 66 Z" fill="url(#mfRed)"/>
                            <!-- Lỗ phim trên nét phải chữ M -->
                            <rect x="155" y="16" width="5" height="5" rx="1" fill="#333333"/>
                            <rect x="159" y="25" width="5" height="5" rx="1" fill="#333333"/>
                            <rect x="163" y="34" width="5" height="5" rx="1" fill="#333333"/>
                            <rect x="167" y="43" width="5" height="5" rx="1" fill="#333333"/>
                            <rect x="171" y="52" width="5" height="5" rx="1" fill="#333333"/>
                            <!-- Chữ MO (trắng sáng để nổi trên nền tối) -->
                            <path d="M18 108 L18 78 L25 78 L36 91 L47 78 L54 78 L54 108 L47 108 L47 88 L36 100 L25 88 L25 108 Z" fill="#ffffff"/>
                            <rect x="62" y="78" width="32" height="30" rx="7" fill="none" stroke="#ffffff" stroke-width="6.5"/>
                            <polygon points="75,86 75,100 86,93" fill="#ff1e1e"/>
                            <!-- Chữ FLIX (đỏ) -->
                            <path d="M104 108 L104 78 L128 78 L128 84 L111 84 L111 90 L125 90 L125 96 L111 96 L111 108 Z" fill="url(#mfRed)"/>
                            <path d="M135 108 L135 78 L142 78 L142 102 L158 102 L158 108 Z" fill="url(#mfRed)"/>
                            <rect x="164" y="78" width="7" height="30" fill="url(#mfRed)"/>
                            <path d="M178 108 L190 93 L178 78 L187 78 L195 88 L203 78 L212 78 L200 93 L212 108 L203 108 L195 98 L187 108 Z" fill="url(#mfRed)"/>
                        </svg>
                    </a>
                </div>
            </div>
        </div>
    </footer>

    <div class="footer-info-modal" id="footerInfoModal" style="display:none;" aria-hidden="true">
        <div class="footer-info-backdrop" id="footerInfoBackdrop"></div>
        <div class="footer-info-dialog" role="dialog" aria-modal="true" aria-labelledby="footerInfoTitle">
            <div class="footer-info-head">
                <h3 id="footerInfoTitle">Thông tin MOFLIX</h3>
                <button type="button" class="footer-info-close" id="footerInfoClose" aria-label="Đóng">&times;</button>
            </div>
            <div class="footer-info-body" id="footerInfoBody"></div>
        </div>
    </div>

    <script>
    (function() {
        var chatLink = document.getElementById('footerChatbotLink');
        if (chatLink) {
            chatLink.addEventListener('click', function(e) {
                var box = document.getElementById('moflixChatbot');
                var openBtn = document.getElementById('openChatbotBtn');
                if (box && openBtn) {
                    e.preventDefault();
                    box.style.display = 'flex';
                    var input = document.getElementById('chatbotInput');
                    if (input) input.focus();
                }
            });
        }

        var modal = document.getElementById('footerInfoModal');
        var titleEl = document.getElementById('footerInfoTitle');
        var bodyEl = document.getElementById('footerInfoBody');
        var closeBtn = document.getElementById('footerInfoClose');
        var backdrop = document.getElementById('footerInfoBackdrop');
        if (!modal || !titleEl || !bodyEl) return;

        var contents = {
            about: {
                title: 'Về Chúng Tôi - MOFLIX',
                html: '<p><strong>MOFLIX</strong> là hệ thống đặt vé xem phim trực tuyến hiện đại, kết nối hàng loạt cụm rạp trên toàn quốc với trải nghiệm chọn ghế trực quan và thanh toán VietQR nhanh chóng.</p><p>Hotline hỗ trợ: <strong>1900 2224</strong> • Email: <strong>support@moflix.vn</strong></p>'
            },
            terms: {
                title: 'Thoả Thuận Sử Dụng',
                html: '<p>Khi sử dụng dịch vụ đặt vé trực tuyến tại MOFLIX, khách hàng vui lòng cung cấp thông tin chính xác để nhận mã vé điện tử và hỗ trợ đổi/hủy theo quy định của từng cụm rạp.</p><p>Vé đã thanh toán thành công có hiệu lực cho đúng suất chiếu, phòng chiếu và vị trí ghế đã chọn.</p>'
            },
            rules: {
                title: 'Quy Chế Hoạt Động',
                html: '<p>Khách hàng vui lòng có mặt tại rạp trước giờ chiếu 15 phút để làm thủ tục soát vé. Không mang đồ ăn thức uống bên ngoài vào phòng chiếu và giữ trật tự chung trong suốt thời gian xem phim.</p>'
            },
            privacy: {
                title: 'Chính Sách Bảo Mật',
                html: '<p>MOFLIX cam kết bảo mật tuyệt đối thông tin cá nhân, email và lịch sử đặt vé của khách hàng. Dữ liệu chỉ được sử dụng cho mục đích xác nhận vé và chăm sóc khách hàng.</p>'
            },
            feedback: {
                title: 'Góp Ý Dịch Vụ',
                html: '<p>Mọi ý kiến đóng góp về chất lượng phòng chiếu, dịch vụ đặt vé hoặc trải nghiệm website xin gửi về:</p><p>Email: <strong>gopy@moflix.vn</strong><br>Hotline: <strong>1900 2224</strong> (08:00 - 22:00 hàng ngày)</p>'
            },
            faq: {
                title: 'Câu Hỏi Thường Gặp (FAQ)',
                html: '<p><strong>1. Đặt vé xong nhận vé ở đâu?</strong><br>Mã vé được lưu ngay trong mục <em>Lịch sử vé</em> sau khi thanh toán thành công.</p><p><strong>2. Có những loại ghế nào?</strong><br>Hệ thống hỗ trợ Ghế thường, Ghế VIP, Ghế đôi và Ghế ba tùy theo từng phòng chiếu.</p><p><strong>3. Thanh toán bằng cách nào?</strong><br>Hỗ trợ quét mã VietQR chuyển khoản ngân hàng 24/7 tự động xác nhận.</p>'
            }
        };

        document.querySelectorAll('.js-footer-modal').forEach(function(link) {
            link.addEventListener('click', function(e) {
                e.preventDefault();
                var key = this.getAttribute('data-modal-key');
                var item = contents[key];
                if (!item) return;
                titleEl.textContent = item.title;
                bodyEl.innerHTML = item.html;
                modal.style.display = 'flex';
            });
        });

        function closeModal() { modal.style.display = 'none'; }
        if (closeBtn) closeBtn.addEventListener('click', closeModal);
        if (backdrop) backdrop.addEventListener('click', closeModal);
    })();
    </script>
    <script>
    (function() {
        var btns = document.querySelectorAll('.review-like-btn[data-review-id]');
        if (!btns.length) return;
        btns.forEach(function(btn) {
            btn.addEventListener('click', function() {
                if (btn.disabled || btn.getAttribute('data-readonly') === '1') {
                    return;
                }
                var id = btn.getAttribute('data-review-id');
                var body = new URLSearchParams();
                body.append('review_id', id);

                fetch('index.php?action=review_like', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8' },
                    body: body.toString()
                })
                .then(function(res) { return res.json(); })
                .then(function(data) {
                    if (!data || !data.ok) {
                        if (data && data.message) {
                            alert(data.message);
                        }
                        return;
                    }
                    var span = btn.querySelector('.like-count');
                    if (span && data.count > 0) {
                        span.textContent = data.count;
                        span.style.display = 'inline';
                    }
                    btn.classList.add('is-liked');
                })
                .catch(function() {});
            });
        });
    })();
    </script>
</body>
</html>
