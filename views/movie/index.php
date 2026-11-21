<?php
$favoriteMovies = array_values(array_filter($movies, function($m) {
    return (float)($m['rating'] ?? 0) >= 9.0;
}));

$tabGroups = [
    'now'      => $movies,
    'coming'   => $comingSoonMovies ?? [],
    'favorite' => $favoriteMovies
];

$selectedCinema = null;
if (!empty($cinemaId)) {
    foreach ($cinemas as $c) {
        if ((int)$c['id'] === (int)$cinemaId) {
            $selectedCinema = $c;
            break;
        }
    }
}
?>

<?php if ($selectedCinema): ?>
<?php
$detectRegion = function ($addr) {
    $addr = (string)$addr;
    if (stripos($addr, 'Hồ Chí Minh') !== false || stripos($addr, 'TP.HCM') !== false || stripos($addr, 'TP. HCM') !== false) return 'TP. Hồ Chí Minh';
    if (stripos($addr, 'Hà Nội') !== false) return 'Hà Nội';
    if (stripos($addr, 'Đà Nẵng') !== false) return 'Đà Nẵng';
    if (stripos($addr, 'Hải Phòng') !== false) return 'Hải Phòng';
    if (stripos($addr, 'Cần Thơ') !== false) return 'Cần Thơ';
    if (stripos($addr, 'Quảng Ninh') !== false) return 'Quảng Ninh';
    return 'Khác';
};

$selectedCity = $detectRegion($selectedCinema['address'] ?? '');
$cityList = ['TP. Hồ Chí Minh', 'Hà Nội', 'Đà Nẵng', 'Hải Phòng', 'Cần Thơ', 'Quảng Ninh'];

$dayNames = [
    0 => 'Chủ Nhật', 1 => 'Thứ Hai', 2 => 'Thứ Ba', 3 => 'Thứ Tư',
    4 => 'Thứ Năm', 5 => 'Thứ Sáu', 6 => 'Thứ Bảy'
];
$todayStr = date('Y-m-d');
$cinemaDates = [];
for ($i = 0; $i < 6; $i++) {
    $ts = strtotime("+$i days", strtotime($todayStr));
    $cinemaDates[] = [
        'date' => date('Y-m-d', $ts),
        'label' => ($i === 0) ? 'Hôm Nay' : $dayNames[(int)date('w', $ts)],
        'sub' => date('d/m', $ts),
    ];
}

// Hiển thị 30 phim đang chiếu
$allCinemaMovies = array_slice($movies, 0, 30);

$mapQuery = urlencode($selectedCinema['name'] . ', ' . ($selectedCinema['address'] ?? ''));
?>

<!-- 1. Thông tin rạp & bộ chọn Thành phố / Rạp (như Ảnh 1) -->
<section class="cinema-page-header">
    <div class="cinema-page-info">
        <h1 class="cinema-page-title"><?= htmlspecialchars($selectedCinema['name']) ?></h1>
        <p class="cinema-page-meta">
            <span>Địa chỉ:</span> <strong><?= htmlspecialchars($selectedCinema['address']) ?></strong>
        </p>
        <p class="cinema-page-meta">
            <span>Hotline:</span> <a href="tel:19002224" class="cinema-hotline-link">19002224</a>
        </p>
    </div>

    <div class="cinema-page-selects">
        <select id="cinemaPageCitySelect" class="schedule-select">
            <?php foreach ($cityList as $cName): ?>
                <option value="<?= htmlspecialchars($cName) ?>" <?= $cName === $selectedCity ? 'selected' : '' ?>>
                    <?= htmlspecialchars($cName) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <select id="cinemaPageCinemaSelect" class="schedule-select">
            <?php foreach ($cinemas as $c):
                $cCity = $detectRegion($c['address'] ?? '');
            ?>
                <option value="<?= (int)$c['id'] ?>"
                        data-city="<?= htmlspecialchars($cCity) ?>"
                        <?= $cCity !== $selectedCity ? 'style="display:none;"' : '' ?>
                        <?= (int)$c['id'] === (int)$selectedCinema['id'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($c['name']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>
</section>

<!-- 2. Mục PHIM + Thanh 6 ngày từ Hôm Nay -> Thứ Hai + 40 phim -->
<section class="cinema-movies-section">
    <h2 class="cinema-section-heading">PHIM</h2>

    <div class="schedule-date-tabs cinema-date-tabs" id="cinemaPageDateTabs">
        <?php foreach ($cinemaDates as $idx => $d): ?>
            <button type="button"
                    class="schedule-date-btn <?= $idx === 0 ? 'active' : '' ?>"
                    data-date="<?= htmlspecialchars($d['date']) ?>">
                <span class="sd-day"><?= $d['label'] ?></span>
                <span class="sd-num"><?= $d['sub'] ?></span>
            </button>
        <?php endforeach; ?>
    </div>

    <div class="movie-grid">
        <?php foreach ($allCinemaMovies as $m):
            $mId = (int)$m['id'];
            $mShowtimes = $allShowtimes[$mId] ?? [];
        ?>
            <div class="movie-card" data-movie-id="<?= $mId ?>">
                <div class="movie-poster">
                    <img src="<?= htmlspecialchars($m['poster']) ?>" alt="<?= htmlspecialchars($m['title']) ?>">
                    <span class="genre-badge"><?= htmlspecialchars($m['age_badge'] ?? 'T18') ?></span>

                    <?php if (!empty($m['rating'])): ?>
                        <div class="poster-rating-badge">
                            <span class="rating-star">★</span>
                            <span><?= htmlspecialchars($m['rating']) ?></span>
                        </div>
                    <?php endif; ?>

                    <div class="movie-hover-overlay">
                        <a href="index.php?action=detail&id=<?= $mId ?>&cinema_id=<?= (int)$selectedCinema['id'] ?>" class="poster-buy-btn">
                            <svg width="18" height="14" viewBox="0 0 24 18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M2 4a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v2.5a2.5 2.5 0 0 0 0 5V14a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2v-2.5a2.5 2.5 0 0 0 0-5V4z"/>
                                <rect x="7" y="6" width="10" height="6" rx="1"/>
                            </svg>
                            <span>Mua vé</span>
                        </a>
                        <button type="button"
                                class="poster-detail-btn js-open-home-trailer"
                                data-trailer="<?= htmlspecialchars($m['trailer_embed'] ?? '') ?>"
                                data-title="<?= htmlspecialchars($m['title']) ?>">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M8 5v14l11-7z"/>
                            </svg>
                            <span>Trailer</span>
                        </button>
                    </div>
                </div>
                <div class="movie-info">
                    <h3 class="movie-title">
                        <a href="index.php?action=detail&id=<?= $mId ?>&cinema_id=<?= (int)$selectedCinema['id'] ?>">
                            <?= htmlspecialchars($m['title']) ?>
                        </a>
                    </h3>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<!-- 3. Hai cột bên dưới: GIÁ VÉ (trái) & THÔNG TIN CHI TIẾT (phải) -->
<section class="cinema-bottom-grid">
    <!-- Cột trái: GIÁ VÉ -->
    <div class="cinema-price-col">
        <h2 class="cinema-section-heading">GIÁ VÉ</h2>

        <div style="display:flex;flex-direction:column;gap:20px;">
            <img src="assets/bang_gia_ve_1.jpg?v=2" alt="Bảng giá vé xem phim MOFLIX" style="width:100%;height:auto;border-radius:10px;display:block;box-shadow:0 6px 20px rgba(15,23,42,0.12);">
            <img src="assets/bang_gia_ve_2.jpg?v=2" alt="Phòng chiếu & Ưu đãi MOFLIX" style="width:100%;height:auto;border-radius:10px;display:block;box-shadow:0 6px 20px rgba(15,23,42,0.12);">
        </div>
    </div>

    <!-- Cột phải: THÔNG TIN CHI TIẾT & BẢN ĐỒ -->
    <div class="cinema-detail-col">
        <h2 class="cinema-section-heading">THÔNG TIN CHI TIẾT</h2>

        <div class="cinema-detail-card">
            <p><strong>Địa chỉ:</strong> <?= htmlspecialchars($selectedCinema['address']) ?></p>
            <p><strong>Số điện thoại:</strong> <a href="tel:19002224" class="cinema-hotline-link">1900 2224</a></p>

            <div class="cinema-map-wrap">
                <iframe
                    src="https://maps.google.com/maps?q=<?= $mapQuery ?>&amp;t=&amp;z=15&amp;ie=UTF8&amp;iwloc=&amp;output=embed"
                    width="100%"
                    height="300"
                    style="border:0;border-radius:8px;"
                    allowfullscreen=""
                    loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>

            <div class="cinema-detail-desc">
                <?php
                $cId = (int)$selectedCinema['id'];
                $cinemaDescriptions = [
                    3 => [
                        'Nằm ngay tại số 116 Nguyễn Du, Quận 1, Galaxy Nguyễn Du là một trong những cụm rạp mang đậm dấu ấn điện ảnh lâu đời và nhộn nhịp bậc nhất tại trung tâm TP. Hồ Chí Minh.',
                        'Rạp sở hữu nhiều phòng chiếu hiện đại với màn hình lớn độ phân giải cao, hệ thống âm thanh vòm sống động cùng ghế ngồi bọc nỉ êm ái được bố trí độ dốc hợp lý cho tầm nhìn thoáng từ mọi hàng ghế.',
                        'Với vị trí thuận tiện gần công viên Tao Đàn, các tuyến đường trung tâm và khu vực gửi xe rộng rãi, Galaxy Nguyễn Du luôn là điểm hẹn quen thuộc của khán giả trẻ và gia đình vào mỗi dịp cuối tuần.'
                    ],
                    4 => [
                        'Tọa lạc tại khu vực trung tâm sầm uất của TP. Hồ Chí Minh, BHD Star Cineplex mang đến không gian giải trí trẻ trung, hiện đại và đầy màu sắc điện ảnh.',
                        'Hệ thống phòng chiếu được trang bị máy chiếu kỹ thuật số sắc nét, âm thanh Dolby sống động và khu vực sảnh chờ thiết kế mở thoáng đãng, thuận tiện cho khán giả thư giãn trước giờ chiếu.',
                        'Bên cạnh lịch chiếu phim đa dạng từ bom tấn Hollywood đến phim Việt ăn khách, rạp còn có quầy bắp nước phục vụ nhanh chóng cùng đội ngũ nhân viên thân thiện, chuyên nghiệp.'
                    ],
                    5 => [
                        'Đặt tại tầng B2 Vincom Center Đồng Khởi, Quận 1, CGV Đồng Khởi là điểm đến giải trí đẳng cấp ngay giữa trái tim khu mua sắm và du lịch sầm uất nhất TP. Hồ Chí Minh.',
                        'Các phòng chiếu tại đây được đầu tư chuẩn quốc tế với hình ảnh sắc nét, âm thanh vòm đa chiều mạnh mẽ cùng nhiều lựa chọn ghế ngồi từ tiêu chuẩn đến ghế VIP và ghế đôi dành cho các cặp đôi.',
                        'Khán giả đến xem phim có thể dễ dàng kết hợp mua sắm, ẩm thực và dạo phố đi bộ Nguyễn Huệ ngay kế bên trong cùng một lịch trình tiện lợi.'
                    ],
                    6 => [
                        'Nằm trong khuôn viên TTTM Lotte Mart Quận 7, LOTTE Cinema Nam Sài Gòn là cụm rạp quy mô lớn phục vụ đông đảo cư dân khu Nam và sinh viên các trường đại học lân cận.',
                        'Rạp nổi bật với hệ thống phòng chiếu rộng rãi, màn hình cong sắc nét, âm thanh chuẩn rạp chiếu hiện đại và khoảng cách giữa các hàng ghế thoải mái giúp người xem tận hưởng trọn vẹn những bộ phim dài.',
                        'Khu vực sảnh chờ thoáng mát kết hợp cùng siêu thị, khu ẩm thực và bãi giữ xe quy mô lớn trong trung tâm thương mại giúp trải nghiệm xem phim trở nên trọn vẹn và thuận tiện.'
                    ],
                    7 => [
                        'Tọa lạc tại số 271 Nguyễn Trãi, Quận 1, Cinestar Quốc Thanh từ lâu đã là tụ điểm xem phim quen thuộc với mức giá dễ tiếp cận dành cho học sinh, sinh viên và giới trẻ Sài Gòn.',
                        'Không gian rạp gây ấn tượng bởi phong cách thiết kế ấm cúng, phòng chiếu đạt chuẩn hình ảnh 2D sắc nét cùng hệ thống âm thanh mạnh mẽ truyền tải trọn vẹn từng pha hành động và cảm xúc.',
                        'Nằm trên trục đường nhộn nhịp bậc nhất trung tâm Quận 1, khán giả có thể dễ dàng di chuyển bằng xe máy, xe buýt và thưởng thức nhiều món ăn đường phố xung quanh trước hoặc sau suất chiếu.'
                    ],
                    8 => [
                        'Nằm trên đường Cao Thắng, Quận 3, Mega GS Cinemas - Cao Thắng mang phong cách kiến trúc sang trọng với tông màu ấm áp và khu vực sảnh chờ được bài trí tinh tế.',
                        'Cụm rạp đầu tư đồng bộ hệ thống máy chiếu laser hiện đại, âm thanh sống động cùng nhiều hạng ghế ngồi êm ái mang lại sự thoải mái tối đa cho người xem suốt buổi chiếu.',
                        'Vị trí ngay ngã tư sầm uất Quận 3 giúp khán giả thuận tiện kết nối từ Quận 1, Quận 5, Quận 10 với bãi đỗ xe rộng rãi và dịch vụ chăm sóc khách hàng chu đáo.'
                    ],
                    9 => [
                        'Nằm ngay khu vực trung tâm Quận 1 gần chợ Bến Thành, DCINE Bến Thành sở hữu không gian điện ảnh riêng tư, hiện đại và mang nét cá tính riêng giữa lòng thành phố.',
                        'Các phòng chiếu được thiết kế tối ưu về độ cách âm, màn hình sáng rõ cùng hệ thống âm thanh vòm chân thực giúp tái hiện trọn vẹn từng khung hình điện ảnh.',
                        'Đây là địa điểm lý tưởng cho những buổi hẹn hò hoặc tụ họp bạn bè cuối tuần nhờ vị trí trung tâm dễ tìm và không gian yên tĩnh, lịch sự.'
                    ],
                    10 => [
                        'Tọa lạc tại tầng hầm B1 tòa nhà Golden West, Thanh Xuân, Beta Cinemas Thanh Xuân là điểm hẹn giải trí sôi động quen thuộc của giới trẻ và sinh viên khu vực Tây Nam Hà Nội.',
                        'Rạp nổi bật với không gian check-in trẻ trung, sắc màu năng động cùng hệ thống phòng chiếu trang bị màn hình sắc nét và âm thanh Dolby 7.1 sống động.',
                        'Mức giá vé hợp lý, nhiều chương trình ưu đãi cho học sinh – sinh viên cùng vị trí thuận tiện ngay khu vực Lê Văn Lương kéo dài giúp rạp luôn tấp nập mỗi ngày.'
                    ],
                    11 => [
                        'Nằm trong trung tâm thương mại Mipec Long Biên ngay chân cầu Long Biên, Galaxy Cinema Mipec Long Biên phục vụ nhu cầu giải trí của cư dân khu vực phía Đông Hà Nội.',
                        'Rạp được thiết kế theo tiêu chuẩn hiện đại với các phòng chiếu rộng thoáng, hình ảnh sắc nét, âm thanh rõ ràng và tầm nhìn không bị che khuất từ bất kỳ vị trí ghế nào.',
                        'Sau khi thưởng thức phim, khán giả có thể dễ dàng ngắm cảnh sông Hồng, mua sắm tại siêu thị và dùng bữa tại tầng ẩm thực ngay trong cùng tòa nhà.'
                    ],
                    12 => [
                        'Đặt tại khu đô thị ParkCity Hanoi, quận Hà Đông, Cinestar ParkCity Hà Nội mang đến không gian xem phim hiện đại, văn minh giữa khu đô thị xanh sầm uất.',
                        'Hệ thống phòng chiếu được đầu tư bài bản với màn hình chất lượng cao, âm thanh vòm chân thực và hàng ghế êm ái phù hợp cho cả gia đình có trẻ nhỏ.',
                        'Không gian xung quanh thoáng đãng, bãi đỗ xe ô tô và xe máy rộng rãi cùng nhiều tiện ích mua sắm, cà phê khiến mỗi buổi xem phim tại đây trở nên thư thái và trọn vẹn.'
                    ],
                    13 => [
                        'Nằm tại tầng 3 TTTM AEON Mall Hải Phòng Lê Chân, CGV Aeon Mall Hải Phòng là một trong những cụm rạp lớn và hiện đại bậc nhất tại thành phố Cảng.',
                        'Rạp sở hữu hệ thống phòng chiếu đa dạng với công nghệ hình ảnh tiên tiến, âm thanh vòm Dolby Atmos sống động và các hạng ghế êm ái đáp ứng mọi nhu cầu thưởng thức.',
                        'Nhờ nằm trong đại siêu thị lớn nhất Hải Phòng, khán giả có thể kết hợp vui chơi, mua sắm và ẩm thực đa dạng cho cả gia đình vào mỗi dịp cuối tuần.'
                    ],
                    14 => [
                        'Tọa lạc tại khu vực đảo Vũ Yên, Thủy Nguyên, AEON BETA Vincom Royal Island mang đến làn gió giải trí mới mẻ và đẳng cấp cho khu đô thị sinh thái phía Bắc Hải Phòng.',
                        'Cụm rạp được đầu tư mới hoàn toàn với kiến trúc sảnh chờ sang trọng, phòng chiếu trang bị máy chiếu độ phân giải cao và hệ thống âm thanh vòm sống động.',
                        'Với không gian rộng mở, hiện đại cùng tiện ích bãi đỗ xe thoải mái, nơi đây hứa hẹn trở thành điểm đến giải trí hàng đầu cho cư dân khu vực.'
                    ],
                    15 => [
                        'Nằm tại trung tâm thành phố Chí Linh, Hải Dương, Venus Cinema Chí Linh là điểm đến giải trí điện ảnh hiện đại hàng đầu dành cho khán giả địa phương.',
                        'Rạp chú trọng đầu tư chất lượng trình chiếu với màn ảnh rộng, độ tương phản cao, âm thanh rõ nét và không gian phòng chiếu sạch sẽ, thoáng mát.',
                        'Vị trí thuận tiện ngay khu vực trung tâm cùng phong cách phục vụ tận tình giúp khán giả dễ dàng cập nhật những bộ phim chiếu rạp mới nhất.'
                    ],
                    16 => [
                        'Nằm trong tổ hợp Lotte Mall West Lake Hanoi bên bờ Hồ Tây, LOTTE Cinema West Lake mang đến trải nghiệm xem phim sang trọng bậc nhất thủ đô.',
                        'Hệ thống phòng chiếu được trang bị công nghệ chiếu phim thế hệ mới, âm thanh vòm mạnh mẽ cùng không gian ghế ngồi rộng rãi, đẳng cấp và khu vực chờ tinh tế.',
                        'Kết hợp cùng hàng trăm thương hiệu mua sắm, nhà hàng và không gian dạo mát Hồ Tây, cụm rạp là lựa chọn lý tưởng cho những buổi tối cuối tuần đáng nhớ.'
                    ],
                    17 => [
                        'Tọa lạc tại tầng 4 TTTM Vincom Plaza Ngô Quyền, CGV Vincom Đà Nẵng là cụm rạp quen thuộc của khán giả yêu điện ảnh tại thành phố biển xinh đẹp.',
                        'Rạp sở hữu các phòng chiếu hiện đại đạt chuẩn quốc tế với hình ảnh sắc nét, âm thanh sống động và nhiều lựa chọn ghế ngồi thoải mái gần khu vực cầu sông Hàn.',
                        'Khán giả dễ dàng kết hợp xem phim cùng mua sắm, ăn uống tại trung tâm thương mại và ngắm cảnh thành phố về đêm ngay sau suất chiếu.'
                    ],
                    18 => [
                        'Nằm trong khuôn viên Helio Center, Hải Châu, Metiz Cinema mang dấu ấn riêng của một cụm rạp địa phương năng động, trẻ trung tại Đà Nẵng.',
                        'Rạp gây ấn tượng với sảnh chờ thiết kế sáng tạo, phòng chiếu đạt chuẩn kỹ thuật số sắc nét, âm thanh mạnh mẽ và mức giá vé thân thiện với học sinh, sinh viên.',
                        'Liền kề khu vui chơi và chợ đêm Helio nhộn nhịp, Metiz Cinema là điểm tụ họp quen thuộc của các nhóm bạn trẻ Đà thành mỗi tối.'
                    ],
                    19 => [
                        'Tọa lạc tại tầng 4 tòa nhà Nguyễn Kim, Điện Biên Phủ, Starlight Đà Nẵng là cụm rạp thuận tiện bậc nhất cho cư dân khu vực quận Thanh Khê và trung tâm.',
                        'Rạp trang bị đầy đủ phòng chiếu 2D hiện đại, màn hình sáng rõ, âm thanh vòm cân bằng và ghế ngồi thoải mái cho những suất chiếu liên tiếp.',
                        'Không gian gần gũi, giá vé hợp lý cùng vị trí trên trục đường lớn giúp khán giả dễ dàng ghé rạp bất cứ ngày nào trong tuần.'
                    ],
                    20 => [
                        'Đặt tại trung tâm quận Cái Răng, LOTTE Cinema Cái Răng mang tiêu chuẩn rạp chiếu phim hiện đại đến gần hơn với khán giả khu vực Cần Thơ.',
                        'Các phòng chiếu có không gian rộng rãi, màn hình lớn sắc nét và hệ thống âm thanh sống động giúp người xem hòa mình vào từng thước phim bom tấn.',
                        'Vị trí thuận lợi kết nối qua cầu Cần Thơ và các tuyến đường chính giúp gia đình và bạn trẻ dễ dàng di chuyển đến rạp mỗi dịp cuối tuần.'
                    ],
                    21 => [
                        'Nằm tại tầng 3 TTTM Sense City Đại lộ Hòa Bình, Ninh Kiều, CGV Sense City Cần Thơ là tụ điểm giải trí sầm uất ngay trung tâm thành phố Tây Đô.',
                        'Cụm rạp được đầu tư phòng chiếu tiêu chuẩn quốc tế, âm thanh vòm chân thực cùng các hàng ghế VIP êm ái mang lại trải nghiệm thưởng thức phim trọn vẹn.',
                        'Ngay bên cạnh Bến Ninh Kiều, khán giả có thể kết hợp xem phim, mua sắm trong trung tâm thương mại và dạo chơi bờ sông Hậu thoáng mát.'
                    ],
                    22 => [
                        'Nằm tại trung tâm thành phố Uông Bí, Quảng Ninh, LOTTE Cinema Uông Bí là điểm đến giải trí điện ảnh chất lượng cao phục vụ khán giả vùng mỏ.',
                        'Rạp sở hữu hệ thống phòng chiếu hiện đại với hình ảnh mượt mà, âm thanh rõ nét, điều hòa mát mẻ và hàng ghế bố trí khoa học.',
                        'Không gian sạch đẹp, quầy bắp nước đa dạng cùng vị trí dễ tìm giúp LOTTE Cinema Uông Bí trở thành lựa chọn hàng đầu của người dân địa phương.'
                    ],
                ];

                $descParagraphs = $cinemaDescriptions[$cId] ?? [
                    htmlspecialchars($selectedCinema['name']) . ' sở hữu không gian sảnh chờ rộng rãi, trang bị hệ thống máy chiếu độ phân giải cao cùng âm thanh vòm đa chiều sống động.',
                    'Các phòng chiếu được bố trí độ dốc hợp lý với ghế ngồi bọc nỉ êm ái, mang lại tầm nhìn thoáng và trải nghiệm điện ảnh trọn vẹn cho mọi khán giả.',
                    'Vị trí thuận tiện đi lại cùng nhiều tiện ích ẩm thực, mua sắm xung quanh giúp rạp luôn là điểm hẹn giải trí lý tưởng vào mỗi dịp cuối tuần.'
                ];
                ?>
                <?php foreach ($descParagraphs as $para): ?>
                    <p><?= htmlspecialchars($para) ?></p>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>

<script>
(function() {
    var citySel = document.getElementById('cinemaPageCitySelect');
    var cinemaSel = document.getElementById('cinemaPageCinemaSelect');
    if (citySel && cinemaSel) {
        citySel.addEventListener('change', function() {
            var chosenCity = citySel.value;
            var firstId = '';
            Array.prototype.forEach.call(cinemaSel.options, function(opt) {
                var match = (opt.getAttribute('data-city') === chosenCity);
                opt.style.display = match ? '' : 'none';
                if (match && !firstId) {
                    firstId = opt.value;
                }
            });
            if (firstId) {
                window.location.href = 'index.php?cinema_id=' + firstId;
            }
        });
        cinemaSel.addEventListener('change', function() {
            if (cinemaSel.value) {
                window.location.href = 'index.php?cinema_id=' + cinemaSel.value;
            }
        });
    }

    var dateTabs = document.querySelectorAll('#cinemaPageDateTabs .schedule-date-btn');
    var timePills = document.querySelectorAll('.cinema-card-time-pill');
    dateTabs.forEach(function(btn) {
        btn.addEventListener('click', function() {
            dateTabs.forEach(function(b) { b.classList.remove('active'); });
            btn.classList.add('active');
            var activeDate = btn.getAttribute('data-date');
            timePills.forEach(function(pill) {
                var show = (pill.getAttribute('data-date') === activeDate);
                pill.classList.toggle('is-hidden', !show);
                pill.style.display = show ? 'inline-flex' : 'none';
            });
        });
    });
})();
</script>

<?php elseif (!empty($isGenrePage)): ?>
<div class="genre-page-layout">
    <div class="genre-page-main">
        <div class="genre-page-head">
            <h1 class="genre-page-heading">THỂ LOẠI PHIM</h1>
            <form action="index.php" method="GET" class="genre-filter-bar">
                <input type="hidden" name="view" value="genres">
                <select name="genre_id" class="genre-filter-select" onchange="this.form.submit()" aria-label="Thể Loại">
                    <option value="">Thể Loại</option>
                    <?php foreach ($genres as $g): ?>
                        <option value="<?= (int)$g['id'] ?>" <?= ((int)($genreId ?? 0) === (int)$g['id']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($g['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>

                <select name="country" class="genre-filter-select" onchange="this.form.submit()" aria-label="Quốc Gia">
                    <option value="">Quốc Gia</option>
                    <?php foreach ($countries ?? [] as $ct): ?>
                        <option value="<?= htmlspecialchars($ct) ?>" <?= (($countryFilter ?? '') === $ct) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($ct) ?>
                        </option>
                    <?php endforeach; ?>
                </select>

                <select name="show_status" class="genre-filter-select" onchange="this.form.submit()" aria-label="Đang Chiếu / Sắp">
                    <option value="">Đang Chiếu/ Sắp</option>
                    <option value="now_showing" <?= (($statusFilter ?? '') === 'now_showing') ? 'selected' : '' ?>>Đang Chiếu</option>
                    <option value="coming_soon" <?= (($statusFilter ?? '') === 'coming_soon') ? 'selected' : '' ?>>Sắp Chiếu</option>
                </select>
            </form>
        </div>

        <?php if (empty($genreMovies)): ?>
            <div class="empty-state">
                <p>Không tìm thấy bộ phim nào phù hợp với bộ lọc đã chọn.</p>
                <a href="index.php" class="btn btn-primary">Quay lại trang chủ</a>
            </div>
        <?php else: ?>
            <div class="genre-movie-list">
                <?php foreach ($genreMovies as $gm): ?>
                    <article class="genre-movie-item">
                        <a href="index.php?action=detail&id=<?= (int)$gm['id'] ?>" class="genre-movie-thumb">
                            <img src="<?= htmlspecialchars($gm['poster']) ?>" alt="<?= htmlspecialchars($gm['title']) ?>" loading="lazy">
                        </a>
                        <div class="genre-movie-info">
                            <h2 class="genre-movie-title">
                                <a href="index.php?action=detail&id=<?= (int)$gm['id'] ?>">
                                    <?= htmlspecialchars($gm['title']) ?>
                                </a>
                            </h2>
                            <p class="genre-movie-desc">
                                <?= htmlspecialchars(mb_strimwidth((string)($gm['description'] ?? ''), 0, 260, '...')) ?>
                            </p>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

    <!-- Cột phải: PHIM ĐANG CHIẾU (3 phim như ảnh 3) -->
    <aside class="detail-right-sidebar">
        <h3 class="detail-sidebar-heading">PHIM ĐANG CHIẾU</h3>
        <div class="detail-sidebar-list">
            <?php foreach ($sidebarMovies ?? [] as $sm): ?>
                <a href="index.php?action=detail&id=<?= (int)$sm['id'] ?>" class="detail-sidebar-card">
                    <div class="detail-sidebar-thumb">
                        <img src="<?= htmlspecialchars($sm['poster']) ?>"
                             alt="<?= htmlspecialchars($sm['title']) ?>"
                             loading="lazy">
                        <div class="detail-sidebar-badges">
                            <span class="ds-rating">★ <?= htmlspecialchars($sm['rating'] ?? '8.5') ?></span>
                            <span class="ds-age"><?= htmlspecialchars($sm['age_badge'] ?? 'T16') ?></span>
                        </div>
                        <div class="detail-sidebar-hover">
                            <span class="poster-buy-btn">
                                <svg width="18" height="14" viewBox="0 0 24 18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M2 4a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v2.5a2.5 2.5 0 0 0 0 5V14a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2v-2.5a2.5 2.5 0 0 0 0-5V4z"/>
                                    <rect x="7" y="6" width="10" height="6" rx="1"/>
                                </svg>
                                <span>Mua vé</span>
                            </span>
                        </div>
                    </div>
                    <h4 class="detail-sidebar-name"><?= htmlspecialchars($sm['title']) ?></h4>
                </a>
            <?php endforeach; ?>
        </div>
        <div class="detail-sidebar-more-wrap">
            <a href="index.php#movieCategoryTabs" class="detail-sidebar-more-btn">Xem thêm &rsaquo;</a>
        </div>
    </aside>
</div>

<?php else: ?>
<!-- Thanh 3 Tab dưới phần hình ảnh: Phim đang chiếu | Phim sắp chiếu | Phim được yêu thích -->
<div class="movie-category-tabs" id="movieCategoryTabs">
    <button type="button" class="category-tab active" data-tab="now">
        <span>Phim đang chiếu</span>
    </button>
    <button type="button" class="category-tab" data-tab="coming">
        <span>Phim sắp chiếu</span>
    </button>
    <button type="button" class="category-tab" data-tab="favorite">
        <span>Phim được yêu thích</span>
    </button>
</div>

<!-- Danh sách Phim theo từng Tab (Chuyển đổi tức thì không tải lại trang, không bị giật lên trên) -->
<section class="movie-section">
    <?php foreach ($tabGroups as $tabKey => $list): ?>
        <div class="tab-movie-pane <?= $tabKey === 'now' ? 'active' : '' ?>" id="tab-pane-<?= $tabKey ?>" style="<?= $tabKey === 'now' ? '' : 'display:none;' ?>">
            <?php if (empty($list)): ?>
                <div class="empty-state">
                    <p>Không tìm thấy bộ phim nào phù hợp với bộ lọc của bạn.</p>
                    <a href="index.php" class="btn btn-primary">Xem tất cả phim</a>
                </div>
            <?php else: ?>
                <div class="movie-grid">
                    <?php foreach ($list as $m): ?>
                        <div class="movie-card" data-movie-id="<?= $m['id'] ?>">
                            <div class="movie-poster">
                                <img src="<?= htmlspecialchars($m['poster']) ?>" alt="<?= htmlspecialchars($m['title']) ?>">
                                
                                <!-- Nhãn độ tuổi -->
                                <span class="genre-badge"><?= htmlspecialchars($m['age_badge'] ?? 'T18') ?></span>

                                <!-- Điểm đánh giá sao vàng như ảnh mẫu -->
                                <?php if (!empty($m['rating'])): ?>
                                    <div class="poster-rating-badge">
                                        <span class="rating-star">★</span>
                                        <span><?= htmlspecialchars($m['rating']) ?></span>
                                    </div>
                                <?php endif; ?>

                                <!-- Lớp phủ khi di chuột: Mua vé & Trailer -->
                                <div class="movie-hover-overlay">
                                    <a href="index.php?action=detail&id=<?= $m['id'] ?><?= $cinemaId ? '&cinema_id='.$cinemaId : '' ?>" class="poster-buy-btn">
                                        <svg width="18" height="14" viewBox="0 0 24 18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M2 4a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v2.5a2.5 2.5 0 0 0 0 5V14a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2v-2.5a2.5 2.5 0 0 0 0-5V4z"/>
                                            <rect x="7" y="6" width="10" height="6" rx="1"/>
                                        </svg>
                                        <span>Mua vé</span>
                                    </a>
                                    <button type="button"
                                            class="poster-detail-btn js-open-home-trailer"
                                            data-trailer="<?= htmlspecialchars($m['trailer_embed'] ?? '') ?>"
                                            data-title="<?= htmlspecialchars($m['title']) ?>">
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor">
                                            <path d="M8 5v14l11-7z"/>
                                        </svg>
                                        <span>Trailer</span>
                                    </button>
                                </div>
                            </div>
                            <div class="movie-info">
                                <h3 class="movie-title">
                                    <a href="index.php?action=detail&id=<?= $m['id'] ?><?= $cinemaId ? '&cinema_id='.$cinemaId : '' ?>">
                                        <?= htmlspecialchars($m['title']) ?>
                                    </a>
                                </h3>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    <?php endforeach; ?>
</section>
<?php endif; ?>

<?php if (empty($isGenrePage)): ?>
<!-- Khung ảnh phim Trại Buôn Người bên khoảng trống trái (249x516) -->
<aside class="left-promo-poster" aria-label="Phim Trại Buôn Người">
    <a href="index.php?action=detail&id=2" title="Trại Buôn Người - Xem chi tiết &amp; đặt vé">
        <img src="assets/movie_tbn.jpg" alt="Trại Buôn Người">
    </a>
</aside>

<!-- Thanh tiện ích nhanh bên phải (dưới khoảng trắng bên phải ảnh Phim Hot Tại Rạp) -->
<aside class="quick-right-sidebar" aria-label="Tiện ích nhanh">
    <a href="index.php?action=quick_booking" class="qrs-item" id="qrsQuickBook">
        <svg class="qrs-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
            <path d="M3 7a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2v2.2a2.8 2.8 0 0 0 0 5.6V17a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-2.2a2.8 2.8 0 0 0 0-5.6V7z"/>
            <line x1="13" y1="5" x2="13" y2="19" stroke-dasharray="2 2"/>
        </svg>
        <span>Đặt vé nhanh</span>
    </a>

    <a href="index.php?action=history" class="qrs-item">
        <svg class="qrs-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
            <rect x="5" y="4" width="14" height="17" rx="2"/>
            <path d="M9 4V2.5A1.5 1.5 0 0 1 10.5 1h3A1.5 1.5 0 0 1 15 2.5V4"/>
            <line x1="8" y1="10" x2="16" y2="10"/>
            <line x1="8" y1="14" x2="16" y2="14"/>
            <line x1="8" y1="18" x2="13" y2="18"/>
        </svg>
        <span>Lịch sử vé</span>
    </a>

    <a href="index.php?action=membership" class="qrs-item">
        <svg class="qrs-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
            <path d="M6 4h12v5a6 6 0 0 1-12 0V4z"/>
            <path d="M6 6H3v2a3 3 0 0 0 3 3"/>
            <path d="M18 6h3v2a3 3 0 0 1-3 3"/>
            <line x1="12" y1="15" x2="12" y2="20"/>
            <line x1="8" y1="20" x2="16" y2="20"/>
        </svg>
        <span>Membership (Hội viên)</span>
    </a>

    <a href="index.php?action=combos" class="qrs-item">
        <svg class="qrs-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
            <path d="M6 10h12l-1.2 10H7.2L6 10z"/>
            <path d="M7.5 10a2.5 2.5 0 0 1 2.2-3.5 2.6 2.6 0 0 1 4.6 0A2.5 2.5 0 0 1 16.5 10"/>
            <line x1="10" y1="10" x2="10.5" y2="20"/>
            <line x1="14" y1="10" x2="13.5" y2="20"/>
        </svg>
        <span>Combo bắp nước</span>
    </a>

    <button type="button" class="qrs-item" id="openChatbotBtn">
        <svg class="qrs-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
            <rect x="4" y="7" width="16" height="12" rx="3"/>
            <line x1="12" y1="3" x2="12" y2="7"/>
            <circle cx="12" cy="2.5" r="1" fill="currentColor"/>
            <circle cx="9" cy="12.5" r="1.2" fill="currentColor"/>
            <circle cx="15" cy="12.5" r="1.2" fill="currentColor"/>
            <path d="M9 16h6"/>
        </svg>
        <span>Chatbot AI</span>
    </button>

    <button type="button" class="qrs-top-btn" onclick="window.scrollTo({ top: 0, behavior: 'smooth' });">
        TOP ▲
    </button>
</aside>
<?php endif; ?>

<!-- Hộp thoại Chatbot AI MOFLIX -->
<div class="chatbot-box" id="moflixChatbot" style="display:none;" aria-live="polite">
    <div class="chatbot-head">
        <div class="chatbot-head-title">
            <span class="chatbot-avatar">🤖</span>
            <div>
                <strong>MOFLIX AI</strong>
                <small>Trợ lý hỗ trợ khách hàng 24/7</small>
            </div>
        </div>
        <button type="button" class="chatbot-close" id="closeChatbotBtn" title="Đóng">&times;</button>
    </div>
    <div class="chatbot-messages" id="chatbotMessages">
        <div class="cb-msg cb-bot">
            Xin chào! Mình là <strong>MOFLIX AI</strong> – trợ lý hỗ trợ khách hàng của hệ thống MOFLIX 🎬. Mình có thể giúp bạn tìm phim, tra cứu lịch chiếu, hướng dẫn đặt vé, thanh toán, combo bắp nước, kiểm tra M-Point và các chương trình ưu đãi. Bạn cần mình hỗ trợ vấn đề nào ạ?
        </div>
    </div>
    <form class="chatbot-input-row" id="chatbotForm">
        <input type="text" id="chatbotInput" placeholder="Nhập câu hỏi của bạn..." autocomplete="off">
        <button type="submit" class="chatbot-send-btn">Gửi</button>
    </form>
</div>

<!-- Dữ liệu suất chiếu để mở trực tiếp dưới hàng phim mà không cần tải lại trang -->
<script>
window.movieShowtimesData = <?= json_encode($allShowtimes ?? [], JSON_UNESCAPED_UNICODE) ?>;
window.currentCinemaFilter = <?= json_encode($cinemaId ?? null) ?>;

// Chuyển Tab danh sách phim
document.querySelectorAll('#movieCategoryTabs .category-tab').forEach(btn => {
    btn.addEventListener('click', function() {
        const targetTab = this.getAttribute('data-tab');

        // Đổi trạng thái active của nút Tab
        document.querySelectorAll('#movieCategoryTabs .category-tab').forEach(b => b.classList.remove('active'));
        this.classList.add('active');

        // Hiển thị danh sách phim tương ứng ngay tại chỗ mà không cuộn/tải lại trang
        document.querySelectorAll('.tab-movie-pane').forEach(pane => {
            pane.style.display = (pane.id === 'tab-pane-' + targetTab) ? 'block' : 'none';
        });
    });
});

(function() {
    const params = new URLSearchParams(window.location.search);
    const tabParam = params.get('tab');
    if (tabParam) {
        const targetBtn = document.querySelector('#movieCategoryTabs .category-tab[data-tab="' + tabParam + '"]');
        if (targetBtn) targetBtn.click();
    }
})();
</script>

<script>
// Xử lý Chatbot AI MOFLIX
(function() {
    const box = document.getElementById('moflixChatbot');
    const openBtn = document.getElementById('openChatbotBtn');
    const closeBtn = document.getElementById('closeChatbotBtn');
    const form = document.getElementById('chatbotForm');
    const input = document.getElementById('chatbotInput');
    const messages = document.getElementById('chatbotMessages');
    if (!box || !openBtn) return;

    const nowShowing = <?= json_encode(array_slice(array_map(function($m) { return $m['title']; }, $movies ?? []), 0, 6), JSON_UNESCAPED_UNICODE) ?>;
    const comingSoon = <?= json_encode(array_slice(array_map(function($m) { return $m['title']; }, $comingSoonMovies ?? []), 0, 6), JSON_UNESCAPED_UNICODE) ?>;
    const cinemaNames = <?= json_encode(array_slice(array_map(function($c) { return $c['name']; }, $cinemas ?? []), 0, 8), JSON_UNESCAPED_UNICODE) ?>;

    const isUserLoggedIn = <?= !empty($_SESSION['user']) ? 'true' : 'false' ?>;

    openBtn.addEventListener('click', function() {
        if (!isUserLoggedIn) {
            window.location.href = 'index.php?action=login';
            return;
        }
        box.style.display = (box.style.display === 'none' || !box.style.display) ? 'flex' : 'none';
        if (box.style.display === 'flex' && input) input.focus();
    });

    if (new URLSearchParams(window.location.search).get('open_chat') === '1') {
        if (!isUserLoggedIn) {
            window.location.href = 'index.php?action=login';
            return;
        }
        box.style.display = 'flex';
        if (input) input.focus();
    }

    if (closeBtn) {
        closeBtn.addEventListener('click', function() {
            box.style.display = 'none';
        });
    }

    function appendMsg(html, type) {
        const div = document.createElement('div');
        div.className = 'cb-msg ' + (type === 'user' ? 'cb-user' : 'cb-bot');
        div.innerHTML = html;
        messages.appendChild(div);
        messages.scrollTop = messages.scrollHeight;
        return div;
    }

    function handleAsk(text) {
        const clean = text.trim();
        if (!clean) return;
        appendMsg(clean.replace(/</g, '&lt;').replace(/>/g, '&gt;'), 'user');
        const typingEl = appendMsg('<em>MOFLIX AI đang kiểm tra dữ liệu...</em>', 'bot');

        const body = new URLSearchParams();
        body.append('question', clean);

        fetch('index.php?action=chatbot_ask', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8'
            },
            body: body.toString()
        })
        .then(function(res) { return res.json(); })
        .then(function(data) {
            if (typingEl && typingEl.parentNode) {
                typingEl.innerHTML = (data && data.reply)
                    ? data.reply
                    : 'Hiện tại hệ thống đang bận, bạn vui lòng thử lại sau giây lát hoặc liên hệ Hotline 0878567715 nhé!';
            }
            messages.scrollTop = messages.scrollHeight;
        })
        .catch(function() {
            if (typingEl && typingEl.parentNode) {
                typingEl.innerHTML = 'Kết nối tạm thời gián đoạn. Bạn vui lòng thử lại hoặc liên hệ bộ phận hỗ trợ MOFLIX (Hotline: 0878567715) nhé!';
            }
            messages.scrollTop = messages.scrollHeight;
        });
    }

    form.addEventListener('submit', function(e) {
        e.preventDefault();
        handleAsk(input.value);
        input.value = '';
    });
})();
</script>

<script>
// Hai khung bên trái & phải tự động trượt theo khi cuộn trang, dừng ở dưới ảnh banner và trên viền footer
(function() {
    const mainEl = document.querySelector('.main-content');
    const leftEl = document.querySelector('.left-promo-poster');
    const rightEl = document.querySelector('.quick-right-sidebar');
    const navbarEl = document.querySelector('.navbar');
    if (!mainEl || (!leftEl && !rightEl)) return;

    function updateSidePositions() {
        const mainRect = mainEl.getBoundingClientRect();
        const mainTopDoc = mainRect.top + window.scrollY;
        const navH = navbarEl ? navbarEl.offsetHeight : 123;
        const minTop = 28;
        const desiredTop = window.scrollY + navH + 16 - mainTopDoc;

        [leftEl, rightEl].forEach(function(el) {
            if (!el || getComputedStyle(el).display === 'none') return;
            const maxTop = Math.max(minTop, mainEl.offsetHeight - el.offsetHeight - 20);
            const clampedTop = Math.max(minTop, Math.min(desiredTop, maxTop));
            el.style.top = clampedTop + 'px';
        });
    }

    window.addEventListener('scroll', updateSidePositions, { passive: true });
    window.addEventListener('resize', updateSidePositions);
    updateSidePositions();
})();
</script>

<!-- Modal phát Trailer trực tiếp khi bấm nút Trailer trên trang chủ -->
<div class="trailer-modal" id="homeTrailerModal" style="display:none;" aria-hidden="true">
    <div class="trailer-modal-backdrop" id="homeTrailerBackdrop"></div>
    <div class="trailer-modal-dialog">
        <button type="button" class="trailer-modal-close" id="closeHomeTrailerBtn" title="Đóng">&times;</button>
        <div class="trailer-modal-video">
            <iframe id="homeTrailerIframe"
                    src=""
                    title="Official Trailer"
                    frameborder="0"
                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                    allowfullscreen></iframe>
        </div>
    </div>
</div>

<script>
(function() {
    const modal = document.getElementById('homeTrailerModal');
    const iframe = document.getElementById('homeTrailerIframe');
    const closeBtn = document.getElementById('closeHomeTrailerBtn');
    const backdrop = document.getElementById('homeTrailerBackdrop');
    if (!modal || !iframe) return;

    function closeHomeTrailer() {
        modal.style.display = 'none';
        modal.setAttribute('aria-hidden', 'true');
        iframe.src = '';
        document.body.style.overflow = '';
    }

    document.addEventListener('click', function(e) {
        const btn = e.target.closest('.js-open-home-trailer');
        if (!btn) return;
        e.preventDefault();
        e.stopPropagation();
        const embedUrl = btn.getAttribute('data-trailer');
        const title = btn.getAttribute('data-title') || 'Official Trailer';
        if (!embedUrl) return;
        iframe.title = 'Official Trailer ' + title;
        iframe.src = embedUrl + '?autoplay=1&rel=0';
        modal.style.display = 'flex';
        modal.setAttribute('aria-hidden', 'false');
        document.body.style.overflow = 'hidden';
    });

    if (closeBtn) closeBtn.addEventListener('click', closeHomeTrailer);
    if (backdrop) backdrop.addEventListener('click', closeHomeTrailer);
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && modal.style.display === 'flex') {
            closeHomeTrailer();
        }
    });
})();
</script>
