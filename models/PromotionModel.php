<?php
class PromotionModel {
    private $promotions = [
        [
            'id' => 1,
            'title' => 'Thứ 4 Vui Vẻ - Miễn Phí Bắp Nước Khi Đặt Từ 3 Vé Kèm Đồ Ăn',
            'image' => 'assets/promo1.jpg?v=2',
            'time' => '01/11/2026 ~ 31/12/2026',
            'badge' => 'Thứ 4 Hàng Tuần',
            'summary' => 'Thứ 4 ngập tràn niềm vui cùng MOFLIX! Áp dụng cố định vào thứ 4 hàng tuần khi khách đặt từ 3 vé kèm đồ ăn bất kỳ.',
            'content' => "Ưu đãi đặc biệt dành cho hội bạn thân và gia đình khi xem phim vào giữa tuần tại MOFLIX:\nTặng ngay 01 combo Bắp + Nước ngọt miễn phí.\nÁp dụng cố định vào thứ 4 hàng tuần khi khách đặt từ 3 vé kèm đồ ăn bất kỳ.\nÁp dụng cho tất cả các suất chiếu trong ngày Thứ 4 trên toàn hệ thống rạp MOFLIX."
        ],
        [
            'id' => 2,
            'title' => 'Ưu Đãi Độc Quyền FanC - Dành Riêng Cho Thành Viên Dưới 23 Tuổi',
            'image' => 'assets/promo2.jpg',
            'time' => '01/01/2026 ~ 31/12/2026',
            'badge' => 'Độc Quyền FanC',
            'summary' => 'Gia nhập đại gia đình FanC nhận ngay giá vé ưu đãi siêu hấp dẫn cùng hàng loạt quyền lợi xem phim độc quyền chỉ dành riêng cho bạn trẻ U23.',
            'content' => "Gói quyền lợi FanC độc quyền dành cho thế hệ trẻ đam mê điện ảnh:\nGiá vé đặc quyền ưu đãi cực shock cho tất cả các ngày trong tuần.\nTích lũy điểm thưởng x2 vào các ngày thứ Tư hàng tuần.\nCơ hội tham gia các buổi công chiếu Premiere phim bom tấn miễn phí."
        ],
        [
            'id' => 3,
            'title' => 'Đặc Quyền Thành Viên MOFLIX - Giảm 10% Toàn Bộ Hot Food Menu',
            'image' => 'assets/promo3.jpg',
            'time' => '01/06/2026 ~ 31/12/2026',
            'badge' => 'Membership Only',
            'summary' => 'Thưởng thức menu đồ ăn nóng hổi ngon lành tại cụm rạp MOFLIX: xúc xích nướng, khoai tây chiên, gà rán, phô mai que... với mức giảm 10% không giới hạn.',
            'content' => "Xem phim thêm trọn vị với menu Hot Food hấp dẫn tại MOFLIX Cinema:\nGiảm ngay 10% khi gọi các món: Xúc xích nướng, Khoai tây chiên, Gà rán, Phô mai que.\nÁp dụng không giới hạn số lượng món cho mọi cấp độ thẻ thành viên MOFLIX.\nÁp dụng khi mua trực tiếp tại quầy bắp nước hoặc đặt kèm vé trực tuyến."
        ],
        [
            'id' => 4,
            'title' => 'Thứ 5 Siêu Cấp - Nhân Đôi Điểm Thưởng M-Point',
            'image' => 'assets/promo4.jpg?v=2',
            'time' => '01/01/2026 ~ 31/12/2026',
            'badge' => 'Thứ 5 Siêu Cấp',
            'summary' => 'Bùng nổ ưu đãi Thứ 5 hàng tuần tại MOFLIX! Mọi giao dịch đặt vé và đồ ăn vào thứ 5 đều được x2 điểm tích lũy để khách nhanh lên hạng thành viên.',
            'content' => "Thứ 5 Siêu Cấp — Cơ hội vàng để bứt tốc lên hạng VIP và Platinum tại MOFLIX:\nMọi giao dịch đặt vé và đồ ăn vào thứ 5 đều được x2 điểm tích lũy để khách nhanh lên hạng thành viên.\nÁp dụng tự động cho toàn bộ tài khoản thành viên (Normal, VIP, Platinum) khi thanh toán trực tuyến.\nĐiểm M-Point tích lũy dùng để giảm giá trực tiếp cho các giao dịch đặt vé tiếp theo (1.000 M-Point = 1.000 VNĐ)."
        ],
        [
            'id' => 5,
            'title' => 'Xem Phim Nhóm 03 Người - Siêu Ưu Đãi Giá Chỉ 49.000Đ / Vé',
            'image' => 'assets/promo5.jpg?v=2',
            'time' => '15/10/2026 ~ 31/12/2026',
            'badge' => 'Đi Càng Đông - Càng Rẻ',
            'summary' => 'Đi càng đông, giá càng rẻ! Ưu đãi vé xem phim nhóm 3 người giá siêu hời chỉ 49.000đ/người kèm tặng voucher bắp nước cho hội bạn thân.',
            'content' => "Rủ ngay hội bạn thân thưởng thức những siêu phẩm điện ảnh đỉnh cao:\nMua từ 3 vé xem phim cùng suất chiếu: Giá chỉ 49.000 VNĐ/vé.\nTặng thêm 01 voucher giảm 30% combo Bắp Nước cỡ lớn.\nÁp dụng tại tất cả các rạp trong hệ thống rạp MOFLIX trên toàn quốc."
        ],
        [
            'id' => 6,
            'title' => 'Amazing Day - Ngày Hội Điện Ảnh Đồng Giá 65.000Đ Thứ 3 Hàng Tuần',
            'image' => 'assets/promo6.jpg',
            'time' => '01/01/2026 ~ 31/12/2026',
            'badge' => 'Thứ 3 Hàng Tuần',
            'summary' => 'Thứ 3 bùng nổ cùng ngày hội điện ảnh Amazing Day tại MOFLIX! Vé xem phim 2D chỉ 65.000đ cho mọi khung giờ và tất cả suất chiếu trong ngày.',
            'content' => "Ngày thứ 3 không còn nhàm chán với ngày hội điện ảnh Amazing Day siêu hấp dẫn:\nĐồng giá vé xem phim 2D tiêu chuẩn chỉ 65.000 VNĐ/vé.\nÁp dụng cho mọi suất chiếu trong ngày Thứ 3 hàng tuần.\nMua vé không giới hạn số lượng trên website, app hoặc trực tiếp tại quầy rạp MOFLIX.\nCombo bắp nước đi kèm ưu đãi giảm thêm 15.000đ khi mua cùng vé Amazing Day."
        ],
        [
            'id' => 7,
            'title' => 'Chính Sách Đặc Quyền & Quyền Lợi Thành Viên MOFLIX Năm 2026',
            'image' => 'assets/promo7.jpg',
            'time' => '01/01/2026 ~ 31/12/2026',
            'badge' => 'Thành Viên 2026',
            'summary' => 'Trở thành thành viên MOFLIX ngay hôm nay để nhận ngay quyền lợi độc quyền năm 2026: tích lũy điểm đổi vé miễn phí, nâng hạng thẻ và quà sinh nhật đặc biệt.',
            'content' => "Tổng hợp các quyền lợi hấp dẫn dành cho hội viên MOFLIX Cinema năm 2026:\nTích lũy 5% - 10% điểm thưởng trên tổng chi tiêu vé và bắp nước.\nĐổi điểm nhận vé xem phim 2D, 3D, phòng chiếu đặc biệt miễn phí.\nQuà tặng sinh nhật bất ngờ gồm vé xem phim và combo bắp nước.\nƯu tiên mua vé sớm cho các bom tấn hot và các suất chiếu sớm (Sneak Show)."
        ],
        [
            'id' => 8,
            'title' => 'Quy Định Phân Loại Phim Theo Độ Tuổi Mới Nhất Tại MOFLIX',
            'image' => 'assets/promo8.jpg',
            'time' => '01/01/2026 ~ 31/12/2027',
            'badge' => 'Quy Định Độ Tuổi',
            'summary' => 'Bảng hướng dẫn phân loại độ tuổi xem phim (P, K, T13, T16, T18) theo tiêu chuẩn điện ảnh quốc gia, giúp bạn lựa chọn tựa phim phù hợp nhất cho người thân và gia đình.',
            'content' => "Hệ thống cụm rạp MOFLIX áp dụng quy định phân loại phim theo độ tuổi bảo vệ người xem:\nP: Phim phổ biến đến người xem ở mọi độ tuổi.\nK: Phim phổ biến đến người xem dưới 13 tuổi với điều kiện xem cùng cha, mẹ hoặc người giám hộ.\nT13: Cấm khán giả dưới 13 tuổi.\nT16: Cấm khán giả dưới 16 tuổi.\nT18: Cấm khán giả dưới 18 tuổi.\nQuý khách vui lòng xuất trình giấy tờ tùy thân có ảnh (CCCD, Thẻ HSSV) khi mua vé và vào phòng chiếu đối với phim có dán nhãn T13, T16, T18."
        ]
    ];

    public function getAllPromotions() {
        return $this->promotions;
    }

    public function getPromotionById($id) {
        $id = (int)$id;
        foreach ($this->promotions as $promo) {
            if ($promo['id'] === $id) {
                return $promo;
            }
        }
        return null;
    }
}

