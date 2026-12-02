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
                            <path d="M52 66 L73 14 C75 9 80 8 85 8 L96 8 C101 8 104 11 106 16 L118 46 L130 16 C132 11 135 8 140 8 L151 8 C156 8 161 9 163 14 L184 66 L165 66 L149 25 L129 66 L107 66 L87 25 L71 66 Z" fill="url(#mfRed)"/>
                            <rect x="155" y="16" width="5" height="5" rx="1" fill="#333333"/>
                            <rect x="159" y="25" width="5" height="5" rx="1" fill="#333333"/>
                            <rect x="163" y="34" width="5" height="5" rx="1" fill="#333333"/>
                            <rect x="167" y="43" width="5" height="5" rx="1" fill="#333333"/>
                            <rect x="171" y="52" width="5" height="5" rx="1" fill="#333333"/>
                            <path d="M18 108 L18 78 L25 78 L36 91 L47 78 L54 78 L54 108 L47 108 L47 88 L36 100 L25 88 L25 108 Z" fill="#ffffff"/>
                            <rect x="62" y="78" width="32" height="30" rx="7" fill="none" stroke="#ffffff" stroke-width="6.5"/>
                            <polygon points="75,86 75,100 86,93" fill="#ff1e1e"/>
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
    <script src="assets/main.js?v=126"></script>
</body>
</html>
