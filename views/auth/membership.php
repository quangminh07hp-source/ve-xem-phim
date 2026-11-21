<section class="membership-section">
    <div class="section-header" style="margin-bottom: 24px;">
        <h2 style="font-size: 1.3rem; color: #0f172a; border-left: 4px solid #f58220; padding-left: 12px; text-transform: uppercase; font-weight: 700;">
            MEMBERSHIP (HỘI VIÊN)
        </h2>
    </div>

    <?php if (!$isLoggedIn): ?>
        <!-- Giao diện khi chưa đăng nhập -->
        <div class="membership-banner-card membership-guest-card">
            <span class="membership-guest-text">Bạn có thể kiểm tra cấp độ thành viên của mình bằng cách đăng nhập.</span>
            <a href="index.php?action=login" class="membership-login-btn">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
                    <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                </svg>
                <span>Đăng nhập</span>
            </a>
        </div>
    <?php else: ?>
        <!-- Giao diện khi đã đăng nhập: phông cam chữ đen dễ nhìn -->
        <div class="membership-banner-card membership-member-card">
            <h1 class="membership-rank-title">
                Xếp hạng <strong><?= htmlspecialchars(mb_strtoupper($fullName, 'UTF-8')) ?></strong> của bạn là
                <span class="membership-tier-highlight"><?= htmlspecialchars($tierName) ?></span>.
            </h1>

            <div class="membership-spent-row">
                <span class="membership-spent-label">
                    <?php if ($tierName === 'Platinum (V-VIP)'): ?>
                        Tổng chi tiêu tích lũy năm <?= date('Y') ?> (Hạng cao nhất Platinum)
                    <?php else: ?>
                        Tổng chi tiêu năm <?= date('Y') ?> (cần <?= number_format(max(0, $nextTierTarget - $totalSpent), 0, ',', '.') ?>đ để lên <?= htmlspecialchars($nextTierName) ?>)
                    <?php endif; ?>
                </span>
                <span class="membership-spent-amount">
                    <strong><?= number_format($totalSpent, 0, ',', '.') ?></strong> VND
                </span>
            </div>

            <div class="membership-spent-row" style="margin-top: 10px; border-top: 1px dashed rgba(15,23,42,0.2); padding-top: 10px;">
                <span class="membership-spent-label">Điểm tích lũy M-Point hiện có (1.000 M-Point = 1.000 VNĐ)</span>
                <span class="membership-spent-amount">
                    <strong><?= number_format((int)($mPoints ?? 0), 0, ',', '.') ?></strong> M-Point
                </span>
            </div>

            <?php if (!empty($vouchers)): ?>
                <div style="margin-top: 12px; padding-top: 10px; border-top: 1px dashed rgba(15,23,42,0.2); font-size: 0.9rem; color: #0f172a;">
                    <strong>🎁 Quyền lợi &amp; Voucher hiện có (Hạng <?= htmlspecialchars($tierName) ?>):</strong>
                    <ul style="margin: 6px 0 0; padding-left: 18px; line-height: 1.6;">
                        <?php foreach ($vouchers as $vc): ?>
                            <li><?= htmlspecialchars($vc) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>
        </div>
    <?php endif; ?>

    <p class="membership-intro">
        Chương trình Khách hàng Thường xuyên của MOFLIX 2026 là chương trình ưu đãi dựa trên chi tiêu của các thành viên, với những quyền lợi và mức ưu đãi khác nhau tương ứng với các cấp độ thành viên khác nhau.
    </p>

    <div class="membership-table-wrap">
        <table class="membership-table">
            <thead>
                <tr>
                    <th>Hạng mục / Quyền lợi</th>
                    <th>Chi tiết</th>
                    <th>Normal</th>
                    <th>VIP</th>
                    <th>Platinum (V-VIP)</th>
                </tr>
            </thead>
            <tbody>
                <tr class="is-cond-row">
                    <td>Điều kiện nâng hạng</td>
                    <td>Tổng chi tiêu tích lũy trong năm 2026</td>
                    <td>Đăng ký mới / Dưới 2,500,000 VND</td>
                    <td>Từ 2,500,000 VND</td>
                    <td>Từ 6,000,000 VND</td>
                </tr>
                <tr>
                    <td rowspan="2" class="is-group-cell">Tỉ lệ tích điểm M-Point</td>
                    <td>Giá trị vé xem phim</td>
                    <td>5%</td>
                    <td>7%</td>
                    <td>10%</td>
                </tr>
                <tr>
                    <td>Bắp nước &amp; Combo</td>
                    <td>6%</td>
                    <td>8%</td>
                    <td>12%</td>
                </tr>
                <tr>
                    <td rowspan="4" class="is-group-cell">Voucher ưu đãi</td>
                    <td>Vé xem phim 2D phòng chiếu đặc biệt (IMAX, Gold Class, Couple...)</td>
                    <td></td>
                    <td>2 vé</td>
                    <td>4 vé</td>
                </tr>
                <tr>
                    <td>Vé xem phim 2D phòng chiếu tiêu chuẩn</td>
                    <td></td>
                    <td>4 vé</td>
                    <td>10 vé</td>
                </tr>
                <tr>
                    <td>Bắp ngọt size lớn</td>
                    <td></td>
                    <td>1 phần</td>
                    <td>2 phần</td>
                </tr>
                <tr>
                    <td>Topping / Nước ngọt thêm</td>
                    <td></td>
                    <td>4 phần</td>
                    <td>8 phần</td>
                </tr>
                <tr>
                    <td class="is-group-cell">Quà tặng độc quyền</td>
                    <td>Bộ quà lưu niệm (Merchandise) phiên bản giới hạn</td>
                    <td></td>
                    <td></td>
                    <td>1 phần</td>
                </tr>
            </tbody>
        </table>
    </div>

    <div class="membership-policy-box">
        <h3>1. ĐIỂM TÍCH LŨY M-POINT</h3>
        <p>Thành viên có thể sử dụng điểm tích lũy M-Point để thanh toán các giao dịch đặt vé trực tuyến hoặc mua bắp nước. Số điểm tối thiểu cho mỗi giao dịch thanh toán là 1,000 điểm M-Point: <strong>1,000 M-Point = 1,000 VND</strong></p>
        <p><strong>Ví dụ:</strong> Thành viên Nguyễn Văn A đã tích lũy được 200,000 M-Point. Với giao dịch mua 2 vé xem phim tổng cộng 200,000 VND:</p>
        <ul>
            <li>Thành viên có thể thanh toán kết hợp 100,000 VND và 100,000 M-Point.</li>
            <li>Hoặc thanh toán hoàn toàn bằng 200,000 M-Point.</li>
        </ul>

        <h4>Quy định đối với M-Point:</h4>
        <ul>
            <li>M-Point được sử dụng để thanh toán vé xem phim hoặc sản phẩm bắp nước / combo trên Website.</li>
            <li>M-Point KHÔNG được sử dụng để thanh toán cho các loại vé quà tặng (Gift Ticket), vé mời (Invitation Ticket), voucher bắp nước hoặc giao dịch nạp điểm.</li>
            <li>Thành viên được tích lũy điểm cho tối đa 10 giao dịch/ngày.</li>
            <li>Đối với giao dịch mua vé nhóm, hệ thống ghi nhận tích điểm tối đa trên giá trị 2,000,000 VND/ngày (VD: Thành viên VIP Nguyễn Văn A mua vé nhóm tổng thanh toán 5,000,000 VND sẽ được tính điểm trên mức tối đa 2,000,000 VND, tương ứng nhận được 140,000 M-Point).</li>
            <li>Sau khi giao dịch hoàn tất, M-Point sẽ được cộng tự động vào tài khoản thành viên vào 06:00 AM ngày kế tiếp.</li>
        </ul>

        <h4>KHÔNG áp dụng tích lũy M-Point đối với:</h4>
        <ul>
            <li>Các loại vé quà tặng, vé mời, mã khuyến mãi (Voucher) hoặc giao dịch nạp điểm.</li>
            <li>Phần giá trị giao dịch được thanh toán bằng điểm M-Point.</li>
            <li>Giao dịch mua vé / bắp nước thông qua các ứng dụng bên thứ ba (ví điện tử, ứng dụng ngân hàng,...).</li>
            <li>Các giao dịch đã hoàn tiền hoặc hủy vé.</li>
        </ul>
        <p>Khách hàng vui lòng đăng nhập tài khoản MOFLIX khi đặt vé trực tuyến hoặc cung cấp thông tin thành viên cho nhân viên trước khi thanh toán để được ghi nhận điểm.</p>
        <p>Khi sử dụng M-Point tại quầy, nếu hệ thống phát sinh nghi vấn bảo mật, nhân viên có thể đề nghị khách hàng:</p>
        <ul>
            <li>Xuất trình mã thành viên trên Website MOFLIX.</li>
            <li>Cung cấp giấy tờ tùy thân hợp lệ có thông tin trùng khớp với tài khoản (chỉ dùng để đối chiếu). Nếu không xác minh được, giao dịch dùng điểm có thể bị tạm ngưng nhưng khách hàng vẫn có thể thanh toán bằng tiền mặt hoặc chuyển khoản.</li>
        </ul>

        <h4>Thời hạn sử dụng điểm M-Point:</h4>
        <ul>
            <li>Điểm tích lũy của năm 2026 (01/01/2026 ~ 31/12/2026) có thời hạn sử dụng đến hết ngày 31/12/2027.</li>
            <li>Điểm tích lũy từ ngày 01/01/2027 trở đi có thời hạn sử dụng trong vòng 1 năm kể từ ngày điểm được ghi nhận vào tài khoản.</li>
        </ul>

        <h3>2. QUYỀN LỢI CÁC HẠNG THÀNH VIÊN MOFLIX</h3>

        <h4>Normal</h4>
        <ul>
            <li>Tích lũy 5% giá trị giao dịch mua vé.</li>
            <li>Tích lũy 6% giá trị giao dịch bắp, nước, combo.</li>
        </ul>

        <h4>Thành viên VIP 2026 (Khách hàng có tổng chi tiêu từ 2,500,000 VND đến 5,999,999 VND trong năm 2026)</h4>
        <ul>
            <li>Tích lũy 7% giá trị giao dịch mua vé và 8% giá trị giao dịch bắp, nước, combo.</li>
            <li>Tặng 02 Vé xem phim 2D phòng chiếu đặc biệt (Áp dụng tại các phòng IMAX, VIP, Couple hoặc Tiêu chuẩn).</li>
            <li>Tặng 04 Vé xem phim 2D phòng chiếu tiêu chuẩn.</li>
            <li>Tặng 01 Bắp ngọt size lớn.</li>
            <li>Tặng 04 Topping thêm cho bắp.</li>
        </ul>

        <h4>Thành viên Platinum 2026 (Khách hàng có tổng chi tiêu từ 6,000,000 VND trở lên trong năm 2026)</h4>
        <ul>
            <li>Tích lũy 10% giá trị giao dịch mua vé và 12% giá trị giao dịch bắp, nước, combo.</li>
            <li>Tặng 04 Vé xem phim 2D phòng chiếu đặc biệt (Áp dụng tại các phòng IMAX, VIP, Couple hoặc Tiêu chuẩn).</li>
            <li>Tặng 10 Vé xem phim 2D phòng chiếu tiêu chuẩn.</li>
            <li>Tặng 02 Bắp ngọt size lớn.</li>
            <li>Tặng 08 Topping thêm cho bắp.</li>
            <li>Tặng 01 Bộ quà tặng độc quyền (MOFLIX Merchandise).</li>
        </ul>

        <p class="membership-policy-note">* Lưu ý: Hàng năm, cấp độ thành viên sẽ được hệ thống MOFLIX tự động xét duyệt và điều chỉnh dựa trên tổng lịch sử chi tiêu tích lũy của năm trước đó.</p>
    </div>
</section>
