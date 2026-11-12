<?php
class PromotionModel {
    private $promotions = [
        [
            'id' => 1,
            'title' => 'Quà Sinh Nhật Tháng 11 - Tặng Bắp Nước Miễn Phí Cho Thành Viên',
            'image' => 'assets/promo1.jpg',
            'time' => '01/11/2026 ~ 30/11/2026',
            'badge' => 'Sinh Nhật',
            'summary' => 'Tháng sinh nhật ngập tràn niềm vui cùng MOFLIX! Tặng ngay 01 combo bắp ngọt + nước ngọt mát lạnh cho tất cả thành viên có ngày sinh trong tháng 11.',
            'content' => 'Nhân dịp tháng sinh nhật, MOFLIX xin gửi lời chúc tốt đẹp nhất và món quà tri ân đặc biệt đến toàn thể thành viên thân thiết:\n\n• Tặng 01 combo Bắp + Nước ngọt miễn phí.\n• Nhận mã giảm 20% khi mua vé xem phim trong tuần lễ sinh nhật.\n• Áp dụng cho thành viên xuất trình CCCD/VNeID trùng tháng sinh tại quầy hoặc ứng dụng MOFLIX.'
        ],
        [
            'id' => 2,
            'title' => 'Ưu Đãi Độc Quyền FanC - Dành Riêng Cho Thành Viên Dưới 23 Tuổi',
            'image' => 'assets/promo2.jpg',
            'time' => '01/01/2026 ~ 31/12/2026',
            'badge' => 'Độc Quyền FanC',
            'summary' => 'Gia nhập đại gia đình FanC nhận ngay giá vé ưu đãi siêu hấp dẫn cùng hàng loạt quyền lợi xem phim độc quyền chỉ dành riêng cho bạn trẻ U23.',
            'content' => 'Gói quyền lợi FanC độc quyền dành cho thế hệ trẻ đam mê điện ảnh:\n\n• Giá vé đặc quyền ưu đãi cực shock cho tất cả các ngày trong tuần.\n• Tích lũy điểm thưởng x2 vào các ngày thứ Tư hàng tuần.\n• Cơ hội tham gia các buổi công chiếu Premiere phim bom tấn miễn phí.'
        ],
        [
            'id' => 3,
            'title' => 'Đặc Quyền Thành Viên MOFLIX - Giảm 10% Toàn Bộ Hot Food Menu',
            'image' => 'assets/promo3.jpg',
            'time' => '01/06/2026 ~ 31/12/2026',
            'badge' => 'Membership Only',
            'summary' => 'Thưởng thức menu đồ ăn nóng hổi ngon lành tại cụm rạp MOFLIX: xúc xích, khoai tây chiên, gà lắc... với mức giảm 10% không giới hạn.',
            'content' => 'Xem phim thêm trọn vị với menu Hot Food hấp dẫn tại MOFLIX Cinema:\n\n• Giảm ngay 10% khi gọi các món: Xúc xích nướng, Khoai tây lốc xoáy, Gà rán không xương, Phô mai que.\n• Áp dụng không giới hạn số lượng món cho mọi cấp độ thẻ thành viên MOFLIX.\n• Áp dụng khi mua trực tiếp tại quầy bắp nước hoặc đặt kèm vé trực tuyến.'
        ],
        [
            'id' => 4,
            'title' => 'Khách Hàng Dưới 23 Tuổi - Vé Tiêu Chuẩn Chỉ Từ 60.000Đ Cả Tuần',
            'image' => 'assets/promo4.jpg',
            'time' => '01/01/2026 ~ 31/12/2026',
            'badge' => 'Dưới 23 Tuổi',
            'summary' => 'Xem phim thả ga không lo về giá! Vé phim tiêu chuẩn 2D chỉ từ 60.000đ và rạp đặc biệt chỉ từ 70.000đ áp dụng cho tất cả các ngày trong tuần.',
            'content' => 'Chương trình ưu đãi vé giá sốc cho học sinh, sinh viên và khán giả trẻ dưới 23 tuổi:\n\n• Giá vé 2D tiêu chuẩn: Chỉ từ 60.000 VNĐ.\n• Giá vé rạp đặc biệt (Gold Class/Onyx): Chỉ từ 70.000 VNĐ.\n• Áp dụng cho tất cả các khung giờ từ Thứ Hai đến Chủ Nhật.\n• Vui lòng xuất trình CCCD hoặc thẻ Học sinh - Sinh viên còn hiệu lực khi soát vé.'
        ],
        [
            'id' => 5,
            'title' => 'Xem Phim Nhóm 03 Người - Siêu Ưu Đãi Giá Chỉ 99.000Đ / Vé',
            'image' => 'assets/promo5.jpg',
            'time' => '15/10/2026 ~ 31/12/2026',
            'badge' => 'Đi Càng Đông - Càng Rẻ',
            'summary' => 'Đi càng đông, giá càng rẻ! Ưu đãi vé xem phim nhóm 3 người giá siêu hời chỉ 99.000đ/người kèm tặng voucher bắp nước cho hội bạn thân.',
            'content' => 'Rủ ngay hội bạn thân thưởng thức những siêu phẩm điện ảnh đỉnh cao:\n\n• Mua từ 3 vé xem phim cùng suất chiếu: Giá chỉ 99.000 VNĐ/vé.\n• Tặng thêm 01 voucher giảm 30% combo Bắp Nước cỡ lớn.\n• Áp dụng tại tất cả các rạp trong hệ thống rạp MOFLIX trên toàn quốc.'
        ],
        [
            'id' => 6,
            'title' => 'Amazing Day - Ngày Hội Điện Ảnh Đồng Giá 65.000Đ Thứ 3 Hàng Tuần',
            'image' => 'assets/promo6.jpg',
            'time' => '01/01/2026 ~ 31/12/2026',
            'badge' => 'Thứ 3 Hàng Tuần',
            'summary' => 'Thứ 3 bùng nổ cùng ngày hội điện ảnh Amazing Day tại MOFLIX! Vé xem phim 2D chỉ 65.000đ cho mọi khung giờ và tất cả suất chiếu trong ngày.',
            'content' => 'Ngày thứ 3 không còn nhàm chán với ngày hội điện ảnh Amazing Day siêu hấp dẫn:\n\n• Đồng giá vé xem phim 2D tiêu chuẩn chỉ 65.000 VNĐ/vé.\n• Áp dụng cho mọi suất chiếu trong ngày Thứ 3 hàng tuần.\n• Mua vé không giới hạn số lượng trên website, app hoặc trực tiếp tại quầy rạp MOFLIX.\n• Combo bắp nước đi kèm ưu đãi giảm thêm 15.000đ khi mua cùng vé Amazing Day.'
        ],
        [
            'id' => 7,
            'title' => 'Chính Sách Đặc Quyền & Quyền Lợi Thành Viên MOFLIX Năm 2026',
            'image' => 'assets/promo7.jpg',
            'time' => '01/01/2026 ~ 31/12/2026',
            'badge' => 'Thành Viên 2026',
            'summary' => 'Trở thành thành viên MOFLIX ngay hôm nay để nhận ngay quyền lợi độc quyền năm 2026: tích lũy điểm đổi vé miễn phí, nâng hạng thẻ và quà sinh nhật đặc biệt.',
            'content' => 'Tổng hợp các quyền lợi hấp dẫn dành cho hội viên MOFLIX Cinema năm 2026:\n\n• Tích lũy 5% - 10% điểm thưởng trên tổng chi tiêu vé và bắp nước.\n• Đổi điểm nhận vé xem phim 2D, 3D, phòng chiếu đặc biệt miễn phí.\n• Quà tặng sinh nhật bất ngờ gồm vé xem phim và combo bắp nước.\n• Ưu tiên mua vé sớm cho các bom tấn hot và các suất chiếu sớm (Sneak Show).'
        ],
        [
            'id' => 8,
            'title' => 'Quy Định Phân Loại Phim Theo Độ Tuổi Mới Nhất Tại MOFLIX',
            'image' => 'assets/promo8.jpg',
            'time' => '01/01/2026 ~ 31/12/2027',
            'badge' => 'Quy Định Độ Tuổi',
            'summary' => 'Bảng hướng dẫn phân loại độ tuổi xem phim (P, K, T13, T16, T18) theo tiêu chuẩn điện ảnh quốc gia, giúp bạn lựa chọn tựa phim phù hợp nhất cho người thân và gia đình.',
            'content' => 'Hệ thống cụm rạp MOFLIX áp dụng quy định phân loại phim theo độ tuổi bảo vệ người xem:\n\n• P: Phim phổ biến đến người xem ở mọi độ tuổi.\n• K: Phim phổ biến đến người xem dưới 13 tuổi với điều kiện xem cùng cha, mẹ hoặc người giám hộ.\n• T13: Cấm khán giả dưới 13 tuổi.\n• T16: Cấm khán giả dưới 16 tuổi.\n• T18: Cấm khán giả dưới 18 tuổi.\n• Quý khách vui lòng xuất trình giấy tờ tùy thân có ảnh (CCCD, Thẻ HSSV) khi mua vé và vào phòng chiếu đối với phim có dán nhãn T13, T16, T18.'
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

