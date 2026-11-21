<?php
class BookingController {
    private $movieModel;
    private $bookingModel;

    public function __construct() {
        $this->movieModel = new MovieModel();
        $this->bookingModel = new BookingModel();
    }

    // Kiểm tra đăng nhập trước khi đặt vé
    private function requireLogin() {
        if (!isset($_SESSION['user'])) {
            $_SESSION['redirect_after_login'] = $_SERVER['REQUEST_URI'];
            header("Location: index.php?action=login");
            exit;
        }
    }

    // 1. Lựa chọn vị trí ghế
    public function selectSeats() {
        $this->requireLogin();

        if (!empty($_SESSION['pending_booking']['booking_id'])) {
            $this->bookingModel->deletePendingBooking((int)$_SESSION['pending_booking']['booking_id']);
            unset($_SESSION['pending_booking'], $_SESSION['last_qr_suffix']);
        }

        $showtimeId = isset($_GET['showtime_id']) ? (int)$_GET['showtime_id'] : 0;
        $showtime = $this->movieModel->getShowtimeDetail($showtimeId);
        if (!$showtime) {
            header("Location: index.php");
            exit;
        }

        $bookedSeats = $this->bookingModel->getBookedSeats($showtimeId);
        $genres = $this->movieModel->getGenres();
        $seatConfig = $this->buildSeatConfig($showtime);
        $loyalty = $this->bookingModel->getUserLoyaltySummary((int)$_SESSION['user']['id']);
        $isAmazingDay = ((int)date('w', strtotime($showtime['show_date'])) === 2);
        $isQuickFlow = (($_GET['flow'] ?? '') === 'quick');

        require __DIR__ . '/../views/layout/header.php';
        require __DIR__ . '/../views/booking/seats.php';
        require __DIR__ . '/../views/layout/footer.php';
    }

    /** Tính cấu hình hàng, cột và loại ghế theo phòng chiếu */
    private function buildSeatConfig(array $showtime) {
        $rowsCount = max(1, min(20, (int)($showtime['rows_count'] ?? 5)));
        $colsCount = max(1, min(24, (int)($showtime['cols_count'] ?? 8)));
        $rows = [];
        for ($i = 0; $i < $rowsCount; $i++) {
            $rows[] = chr(ord('A') + $i);
        }
        $cols = range(1, $colsCount);

        $layout = [];
        if (!empty($showtime['seat_layout'])) {
            $decoded = json_decode($showtime['seat_layout'], true);
            if (is_array($decoded)) {
                $layout = $decoded;
            }
        }

        // Phân bổ từ gần màn hình ra xa: Ghế ba (hàng đầu) -> Ghế đôi -> Ghế VIP -> Ghế thường (hàng xa nhất)
        $rowGroups = [];
        $seatTypeMap = [];

        $tripleRowIdx = 0;
        $coupleRowIdx = ($rowsCount >= 4) ? 1 : -1;
        $vipIdx = ($rowsCount >= 5) ? 2 : (($rowsCount >= 3) ? 1 : -1);
        $defaultVipRows = ($vipIdx >= 0 && $vipIdx > $coupleRowIdx) ? [$rows[$vipIdx]] : [];

        foreach ($rows as $rIdx => $rowLetter) {
            $items = [];
            if ($rIdx === $tripleRowIdx && $colsCount >= 3) {
                $rowType = 'triple';
                for ($c = 1; $c + 2 <= $colsCount; $c += 3) {
                    $code = $rowLetter . $c . '-' . $rowLetter . ($c + 1) . '-' . $rowLetter . ($c + 2);
                    $items[] = ['code' => $code, 'type' => 'triple'];
                    $seatTypeMap[$code] = 'triple';
                }
            } elseif ($rIdx === $coupleRowIdx && $colsCount >= 2) {
                $rowType = 'couple';
                for ($c = 1; $c + 1 <= $colsCount; $c += 2) {
                    $code = $rowLetter . $c . '-' . $rowLetter . ($c + 1);
                    $items[] = ['code' => $code, 'type' => 'couple'];
                    $seatTypeMap[$code] = 'couple';
                }
            } else {
                $isVipRow = in_array($rowLetter, $defaultVipRows, true);
                $rowType = $isVipRow ? 'vip' : 'normal';
                foreach ($cols as $col) {
                    $code = $rowLetter . $col;
                    $t = $layout[$code] ?? $rowType;
                    $items[] = ['code' => $code, 'type' => $t];
                    $seatTypeMap[$code] = $t;
                }
            }
            $rowGroups[] = [
                'row' => $rowLetter,
                'row_type' => $rowType,
                'items' => $items,
            ];
        }

        return [
            'rows' => $rows,
            'cols' => $cols,
            'rows_count' => $rowsCount,
            'cols_count' => $colsCount,
            'layout' => $layout,
            'row_groups' => $rowGroups,
            'seat_type_map' => $seatTypeMap,
            'default_vip_rows' => $defaultVipRows,
            'capacity' => (int)($showtime['capacity'] ?? ($rowsCount * $colsCount)),
        ];
    }

    // 1.5. Bước chọn thức ăn & bắp nước (sau chọn ghế, trước thanh toán)
    public function food() {
        $this->requireLogin();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $showtimeId = (int)($_POST['showtime_id'] ?? 0);
            $selectedSeats = $_POST['seats'] ?? [];
            if (empty($selectedSeats) || !is_array($selectedSeats)) {
                header("Location: index.php?action=seats&showtime_id=" . $showtimeId . "&error=empty");
                exit;
            }
            $selectedSeats = array_values(array_unique(array_map(function ($s) {
                return trim((string)$s);
            }, $selectedSeats)));

            $showtime = $this->movieModel->getShowtimeDetail($showtimeId);
            if (!$showtime) {
                header("Location: index.php");
                exit;
            }

            $seatConfig = $this->buildSeatConfig($showtime);
            $seatTypeMap = $seatConfig['seat_type_map'];

            // Chặn gửi mã ghế giả / không tồn tại trong sơ đồ phòng chiếu
            foreach ($selectedSeats as $seat) {
                if ($seat === '' || !isset($seatTypeMap[$seat])) {
                    header("Location: index.php?action=seats&showtime_id=" . $showtimeId . "&error=empty");
                    exit;
                }
            }

            $bookedSeats = $this->bookingModel->getBookedSeats($showtimeId);
            foreach ($selectedSeats as $seat) {
                if (in_array($seat, $bookedSeats)) {
                    header("Location: index.php?action=seats&showtime_id=" . $showtimeId . "&error=taken");
                    exit;
                }
            }

            $isAmazingDay = ((int)date('w', strtotime($showtime['show_date'])) === 2);
            $effectiveBasePrice = $isAmazingDay ? 65000 : (int)$showtime['price'];

            $rawTotal = 0;
            $totalSeatCount = 0;
            foreach ($selectedSeats as $seat) {
                $totalSeatCount += count(array_filter(explode('-', (string)$seat)));
                $type = $seatTypeMap[$seat];
                $extra = ($type === 'vip') ? 15000 : (($type === 'couple') ? 30000 : (($type === 'triple') ? 50000 : 0));
                $rawTotal += $effectiveBasePrice + $extra;
            }

            $seatGroupDiscount = 0;
            if ($totalSeatCount >= 3) {
                $seatAfterPromo = $totalSeatCount * 49000;
                $seatGroupDiscount = max(0, $rawTotal - $seatAfterPromo);
            } else {
                $seatAfterPromo = $rawTotal;
            }

            $_SESSION['booking_draft'] = [
                'showtime_id' => $showtimeId,
                'seats' => array_values($selectedSeats),
                'total_seat_count' => $totalSeatCount,
                'use_m_points' => !empty($_POST['use_m_points']),
                'seat_after_promo' => $seatAfterPromo,
                'seat_group_discount' => $seatGroupDiscount,
            ];
            header("Location: index.php?action=food");
            exit;
        }

        $draft = $_SESSION['booking_draft'] ?? null;
        if (empty($draft['showtime_id']) || empty($draft['seats'])) {
            header("Location: index.php");
            exit;
        }
        $showtime = $this->movieModel->getShowtimeDetail((int)$draft['showtime_id']);
        if (!$showtime) {
            unset($_SESSION['booking_draft']);
            header("Location: index.php");
            exit;
        }

        $genres = $this->movieModel->getGenres();
        $loyalty = $this->bookingModel->getUserLoyaltySummary((int)$_SESSION['user']['id']);
        $concessionItems = BookingModel::getConcessionItems();
        $totalSeatCount = (int)($draft['total_seat_count'] ?? 0);
        if ($totalSeatCount === 0) {
            foreach (($draft['seats'] ?? []) as $s) {
                $totalSeatCount += count(array_filter(explode('-', (string)$s)));
            }
        }
        $isWednesdayFreeFood = ((int)date('w', strtotime($showtime['show_date'])) === 3 && $totalSeatCount >= 3);

        require __DIR__ . '/../views/layout/header.php';
        require __DIR__ . '/../views/booking/food.php';
        require __DIR__ . '/../views/layout/footer.php';
    }

    // 2. Trang Thanh toán online (Chuyển từ bước chọn thức ăn sang hoặc vào lại/tải lại)
    public function checkout() {
        $this->requireLogin();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $showtimeId = (int)($_POST['showtime_id'] ?? 0);
            $selectedSeats = $_POST['seats'] ?? [];

            if (empty($selectedSeats) || !is_array($selectedSeats)) {
                header("Location: index.php?action=seats&showtime_id=" . $showtimeId . "&error=empty");
                exit;
            }
            $selectedSeats = array_values(array_unique(array_map(function ($s) {
                return trim((string)$s);
            }, $selectedSeats)));

            $showtime = $this->movieModel->getShowtimeDetail($showtimeId);
            if (!$showtime) {
                header("Location: index.php");
                exit;
            }

            // Tính tổng tiền theo cấu hình phòng, loại ghế & khuyến mãi tự động (Amazing Day Thứ 3, Nhóm >= 3 vé, M-Point)
            $seatConfig = $this->buildSeatConfig($showtime);
            $seatTypeMap = $seatConfig['seat_type_map'];

            // Chặn gửi mã ghế giả / không tồn tại trong sơ đồ phòng chiếu
            foreach ($selectedSeats as $seat) {
                if ($seat === '' || !isset($seatTypeMap[$seat])) {
                    header("Location: index.php?action=seats&showtime_id=" . $showtimeId . "&error=empty");
                    exit;
                }
            }

            // Kiểm tra lại xem ghế có vừa bị người khác đặt không
            $bookedSeats = $this->bookingModel->getBookedSeats($showtimeId);
            foreach ($selectedSeats as $seat) {
                if (in_array($seat, $bookedSeats)) {
                    header("Location: index.php?action=seats&showtime_id=" . $showtimeId . "&error=taken");
                    exit;
                }
            }

            $isAmazingDay = ((int)date('w', strtotime($showtime['show_date'])) === 2);
            $effectiveBasePrice = $isAmazingDay ? 65000 : (int)$showtime['price'];

            $rawTotal = 0;
            $totalSeatCount = 0;
            foreach ($selectedSeats as $seat) {
                $totalSeatCount += count(array_filter(explode('-', (string)$seat)));
                $type = $seatTypeMap[$seat];
                $extra = 0;
                if ($type === 'vip') {
                    $extra = 15000;
                } elseif ($type === 'couple') {
                    $extra = 30000;
                } elseif ($type === 'triple') {
                    $extra = 50000;
                }
                $rawTotal += $effectiveBasePrice + $extra;
            }

            $promoNotes = [];
            $discountAmount = 0;
            if ($isAmazingDay) {
                $promoNotes[] = 'Amazing Day Thứ 3 (Đồng giá 65.000đ/vé 2D)';
            }
            if ($totalSeatCount >= 3) {
                $groupTotal = $totalSeatCount * 49000;
                $groupDiscount = max(0, $rawTotal - $groupTotal);
                $discountAmount += $groupDiscount;
                $promoNotes[] = 'Ưu đãi nhóm ≥ 3 ghế (49.000đ/vé: -' . number_format($groupDiscount, 0, ',', '.') . 'đ)';
                $seatAfterPromo = $groupTotal;
            } else {
                $seatAfterPromo = max(0, $rawTotal - $discountAmount);
            }

            // Tính tiền Combo Bắp Nước & Thức Ăn (Thứ 4 + >= 3 ghế: miễn phí 01 phần đầu tiên; phần còn lại giảm 10% thành viên)
            $postedCombos = $_POST['combos'] ?? [];
            $comboCatalog = [];
            foreach (BookingModel::getConcessionItems() as $ci) {
                $comboCatalog[$ci['id']] = $ci;
            }
            $comboRawTotal = 0;
            $selectedComboLabels = [];
            $firstFreePrice = 0;
            $isWednesdayFreeFood = ((int)date('w', strtotime($showtime['show_date'])) === 3 && $totalSeatCount >= 3);
            if (is_array($postedCombos)) {
                foreach ($postedCombos as $cId => $qtyRaw) {
                    $qty = max(0, min(20, (int)$qtyRaw));
                    if ($qty > 0 && isset($comboCatalog[$cId])) {
                        if ($isWednesdayFreeFood && $firstFreePrice === 0) {
                            $firstFreePrice = (int)$comboCatalog[$cId]['price'];
                        }
                        $comboRawTotal += $comboCatalog[$cId]['price'] * $qty;
                        $selectedComboLabels[] = $comboCatalog[$cId]['name'] . ' ×' . $qty;
                    }
                }
            }
            $remainingFoodRaw = max(0, $comboRawTotal - $firstFreePrice);
            $comboMemberDiscount = $remainingFoodRaw > 0 ? (int)round($remainingFoodRaw * 0.10) : 0;
            $comboDiscount = $firstFreePrice + $comboMemberDiscount;
            $comboFinalTotal = max(0, $comboRawTotal - $comboDiscount);
            $discountAmount += $comboDiscount;
            $combosText = implode(', ', $selectedComboLabels);
            if ($combosText !== '') {
                if ($firstFreePrice > 0) {
                    $promoNotes[] = 'Thức ăn: ' . $combosText . ' (Thứ 4 miễn phí 1 phần: -' . number_format($comboDiscount, 0, ',', '.') . 'đ)';
                } else {
                    $promoNotes[] = 'Thức ăn: ' . $combosText . ' (Giảm 10% thành viên: -' . number_format($comboDiscount, 0, ',', '.') . 'đ)';
                }
            }

            $afterPromoTotal = $seatAfterPromo + $comboFinalTotal;

            // Kiểm tra sử dụng điểm M-Point (tối thiểu 1.000 M-Point = 1.000 VNĐ)
            $loyalty = $this->bookingModel->getUserLoyaltySummary((int)$_SESSION['user']['id']);
            $usePointsFlag = !empty($_POST['use_m_points']);
            $pointsUsed = 0;
            if ($usePointsFlag && $loyalty['m_points'] >= 1000 && $afterPromoTotal >= 1000) {
                $maxUsable = min($loyalty['m_points'], $afterPromoTotal);
                $pointsUsed = (int)(floor($maxUsable / 1000) * 1000);
                if ($pointsUsed >= 1000) {
                    $promoNotes[] = 'Dùng ' . number_format($pointsUsed, 0, ',', '.') . ' M-Point';
                } else {
                    $pointsUsed = 0;
                }
            }

            $totalPrice = max(0, $afterPromoTotal - $pointsUsed);
            $promoNoteStr = !empty($promoNotes) ? implode(' | ', $promoNotes) : null;

            $seatsString = implode(', ', $selectedSeats);
            $generated = $this->generateTransferContent();

            // Tạo ngay đơn "Chờ thanh toán" để hiện ở lịch sử vé & trang admin
            $bookingId = $this->bookingModel->createPendingBooking(
                $_SESSION['user']['id'],
                $showtimeId,
                $seatsString,
                $totalPrice,
                $totalPrice === 0 ? 'Điểm tích lũy M-Point' : 'VietQR (Chuyển khoản ngân hàng 24/7)',
                $generated['transfer_content'],
                $pointsUsed,
                $discountAmount,
                $promoNoteStr
            );

            // Nếu thanh toán 100% bằng M-Point -> xác nhận thành công ngay
            if ($totalPrice === 0) {
                $this->bookingModel->markPaid($bookingId, 'Thanh toán hoàn toàn bằng điểm tích lũy M-Point.');
                header("Location: index.php?action=success&id=" . $bookingId);
                exit;
            }

            $_SESSION['pending_booking'] = [
                'booking_id' => $bookingId,
                'showtime_id' => $showtimeId,
                'seats' => $seatsString,
                'seat_count' => count($selectedSeats),
                'from_quick' => !empty($_POST['from_quick']),
                'combos_text' => $combosText,
                'combo_total' => $comboFinalTotal,
                'total_price' => $totalPrice,
                'points_used' => $pointsUsed,
                'discount_amount' => $discountAmount,
                'promo_note' => $promoNoteStr,
                'transfer_content' => $generated['transfer_content'],
                'qr_suffix' => $generated['qr_suffix'],
                'expires_at' => time() + 120
            ];
            unset($_SESSION['booking_draft']);

            // Chuyển sang GET để tải lại trang không tạo trùng đơn
            header("Location: index.php?action=checkout");
            exit;
        }

        // Trường hợp người dùng tải lại trang hoặc thoát ra vào lại checkout
        if (empty($_SESSION['pending_booking']['booking_id'])) {
            header("Location: index.php");
            exit;
        }
        $showtimeId = (int)$_SESSION['pending_booking']['showtime_id'];
        $showtime = $this->movieModel->getShowtimeDetail($showtimeId);
        if (!$showtime) {
            unset($_SESSION['pending_booking']);
            header("Location: index.php");
            exit;
        }

        // Đơn đã thanh toán / đã hết hạn thì đưa về lịch sử vé
        $bookingRow = $this->bookingModel->getBookingStatus((int)$_SESSION['pending_booking']['booking_id']);
        if (!$bookingRow || $bookingRow['status'] !== 'pending') {
            unset($_SESSION['pending_booking']);
            header("Location: index.php?action=history");
            exit;
        }
        $secondsLeft = max(0, (int)$_SESSION['pending_booking']['expires_at'] - time());

        $genres = $this->movieModel->getGenres();
        require __DIR__ . '/../views/layout/header.php';
        require __DIR__ . '/../views/booking/checkout.php';
        require __DIR__ . '/../views/layout/footer.php';
    }

    // 2b. Thanh toán trực tuyến riêng cho trang Combo Bắp Nước
    public function comboCheckout() {
        $this->requireLogin();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $cinemaName = trim($_POST['cinema_name'] ?? 'MOFLIX Cinema');
            $postedCombos = $_POST['combos'] ?? [];
            $catalog = [];
            foreach (BookingModel::getConcessionItems() as $ci) {
                $catalog[$ci['id']] = $ci;
            }

            $rawTotal = 0;
            $labels = [];
            if (is_array($postedCombos)) {
                foreach ($postedCombos as $cId => $qtyRaw) {
                    $qty = max(0, min(20, (int)$qtyRaw));
                    if ($qty > 0 && isset($catalog[$cId])) {
                        $rawTotal += $catalog[$cId]['price'] * $qty;
                        $labels[] = $catalog[$cId]['name'] . ' ×' . $qty;
                    }
                }
            }

            if ($rawTotal <= 0 || empty($labels)) {
                header("Location: index.php?action=combos");
                exit;
            }

            $discountAmount = (int)round($rawTotal * 0.10);
            $totalPrice = max(0, $rawTotal - $discountAmount);
            $combosText = implode(', ', $labels);
            $generated = $this->generateTransferContent();

            $orderId = $this->bookingModel->createPendingComboOrder(
                $_SESSION['user']['id'],
                $cinemaName,
                $combosText,
                $discountAmount,
                $totalPrice,
                $generated['transfer_content']
            );

            $_SESSION['pending_combo'] = [
                'order_id' => $orderId,
                'cinema_name' => $cinemaName,
                'combos_text' => $combosText,
                'raw_total' => $rawTotal,
                'discount_amount' => $discountAmount,
                'total_price' => $totalPrice,
                'transfer_content' => $generated['transfer_content'],
                'qr_suffix' => $generated['qr_suffix'],
                'expires_at' => time() + 120,
            ];

            header("Location: index.php?action=combo_checkout");
            exit;
        }

        $pending = $_SESSION['pending_combo'] ?? null;
        if (empty($pending['order_id'])) {
            header("Location: index.php?action=combos");
            exit;
        }

        $orderRow = $this->bookingModel->getComboOrderStatus((int)$pending['order_id']);
        if (!$orderRow || $orderRow['status'] !== 'pending') {
            unset($_SESSION['pending_combo']);
            header("Location: index.php?action=combo_history");
            exit;
        }

        $secondsLeft = max(0, (int)$pending['expires_at'] - time());
        $genres = $this->movieModel->getGenres();
        require __DIR__ . '/../views/layout/header.php';
        require __DIR__ . '/../views/booking/combo_checkout.php';
        require __DIR__ . '/../views/layout/footer.php';
    }

    // Lịch sử đặt đồ ăn / combo bắp nước
    public function comboHistory() {
        $this->requireLogin();
        $comboOrders = $this->bookingModel->getComboOrdersByUser($_SESSION['user']['id']);
        $genres = $this->movieModel->getGenres();

        require __DIR__ . '/../views/layout/header.php';
        require __DIR__ . '/../views/booking/combo_history.php';
        require __DIR__ . '/../views/layout/footer.php';
    }

    // API JSON: kiểm tra trạng thái thanh toán đơn đồ ăn
    public function comboPaymentStatus() {
        header('Content-Type: application/json; charset=utf-8');
        $pending = $_SESSION['pending_combo'] ?? null;
        if (empty($_SESSION['user']) || empty($pending['order_id'])) {
            echo json_encode(['ok' => false, 'status' => 'none']);
            exit;
        }

        $orderId = (int)$pending['order_id'];
        $row = $this->bookingModel->getComboOrderStatus($orderId);
        if (!$row || (int)$row['user_id'] !== (int)$_SESSION['user']['id']) {
            echo json_encode(['ok' => false, 'status' => 'none']);
            exit;
        }

        if ($row['status'] === 'pending') {
            if ($this->checkExternalBankComboPayment($orderId, (string)($pending['transfer_content'] ?? ''), (int)($pending['total_price'] ?? 0))) {
                $row['status'] = 'paid';
            } elseif (time() >= (int)$pending['expires_at']) {
                $this->bookingModel->markComboUnpaid($orderId);
                $row['status'] = 'cancelled';
            }
        }

        $result = 'pending';
        if ($row['status'] === 'paid') {
            $result = 'paid';
        } elseif ($row['status'] === 'cancelled') {
            $result = 'unpaid';
        }

        if ($result !== 'pending') {
            unset($_SESSION['pending_combo'], $_SESSION['last_qr_suffix']);
        }

        echo json_encode([
            'ok' => true,
            'status' => $result,
            'seconds_left' => max(0, (int)$pending['expires_at'] - time()),
        ]);
        exit;
    }

    public function comboPaymentCancel() {
        header('Content-Type: application/json; charset=utf-8');
        $pending = $_SESSION['pending_combo'] ?? null;
        if (!empty($_SESSION['user']) && !empty($pending['order_id'])) {
            $mode = $_GET['mode'] ?? $_POST['mode'] ?? '';
            if ($mode === 'back') {
                $this->bookingModel->deletePendingComboOrder((int)$pending['order_id']);
            } else {
                $this->bookingModel->markComboUnpaid((int)$pending['order_id']);
            }
            unset($_SESSION['pending_combo'], $_SESSION['last_qr_suffix']);
        }
        echo json_encode(['ok' => true, 'status' => 'unpaid']);
        exit;
    }

    private function checkExternalBankComboPayment(int $orderId, string $transferContent, int $amount): bool {
        $cfgFile = __DIR__ . '/../config/payment.php';
        if (!file_exists($cfgFile) || $transferContent === '') {
            return false;
        }
        $cfg = require $cfgFile;
        $needle = strtoupper(preg_replace('/[^A-Za-z0-9]/', '', $transferContent));
        $shortNeedle = preg_replace('/^SEVQR/', '', $needle);

        if (!empty($cfg['sepay_token'])) {
            $ctx = stream_context_create([
                'http' => [
                    'method' => 'GET',
                    'header' => "Authorization: Bearer " . trim($cfg['sepay_token']) . "\r\nAccept: application/json\r\nUser-Agent: MOFLIX-Cinema/1.0\r\n",
                    'timeout' => 4,
                ],
                'ssl' => [
                    'verify_peer' => false,
                    'verify_peer_name' => false,
                ],
            ]);
            $resp = @file_get_contents('https://my.sepay.vn/userapi/transactions/list?limit=15', false, $ctx);
            if ($resp) {
                $json = json_decode($resp, true);
                foreach (($json['transactions'] ?? []) as $tx) {
                    $txContent = strtoupper(preg_replace('/[^A-Za-z0-9]/', '', (string)($tx['transaction_content'] ?? $tx['content'] ?? '')));
                    $txIn = (int)round((float)($tx['amount_in'] ?? 0));
                    if ($txIn >= $amount && (strpos($txContent, $needle) !== false || ($shortNeedle !== '' && strpos($txContent, $shortNeedle) !== false))) {
                        $this->bookingModel->markComboPaid($orderId);
                        return true;
                    }
                }
            }
        }
        return false;
    }

    // API JSON: kiểm tra trạng thái thanh toán của đơn đang quét mã (tự hết hạn sau 2 phút)
    public function paymentStatus() {
        header('Content-Type: application/json; charset=utf-8');
        $pending = $_SESSION['pending_booking'] ?? null;
        if (empty($_SESSION['user']) || empty($pending['booking_id'])) {
            echo json_encode(['ok' => false, 'status' => 'none']);
            exit;
        }

        $bookingId = (int)$pending['booking_id'];
        $row = $this->bookingModel->getBookingStatus($bookingId);
        if (!$row || (int)$row['user_id'] !== (int)$_SESSION['user']['id']) {
            echo json_encode(['ok' => false, 'status' => 'none']);
            exit;
        }

        // Nếu đơn đang chờ thanh toán -> kiểm tra giao dịch thực tế qua API ngân hàng (SePay / Casso nếu có cấu hình)
        if ($row['status'] === 'pending') {
            if ($this->checkExternalBankPayment($bookingId, (string)($pending['transfer_content'] ?? ''), (int)($pending['total_price'] ?? 0))) {
                $row['status'] = 'paid';
            } elseif (time() >= (int)$pending['expires_at']) {
                $this->bookingModel->markUnpaid($bookingId);
                $row['status'] = 'cancelled';
            }
        }

        $result = 'pending';
        if (in_array($row['status'], ['paid', 'confirmed', 'used'], true)) {
            $result = 'paid';
        } elseif (in_array($row['status'], ['cancelled', 'refunded'], true)) {
            $result = 'unpaid';
        }

        if ($result !== 'pending') {
            unset($_SESSION['pending_booking'], $_SESSION['last_qr_suffix']);
        }

        echo json_encode([
            'ok' => true,
            'status' => $result,
            'seconds_left' => max(0, (int)$pending['expires_at'] - time())
        ]);
        exit;
    }

    // Khách hàng thoát / không thanh toán -> đánh dấu Chưa thanh toán (hoặc xóa hẳn nếu quay lại chọn ghế)
    public function paymentCancel() {
        header('Content-Type: application/json; charset=utf-8');
        $pending = $_SESSION['pending_booking'] ?? null;
        if (!empty($_SESSION['user']) && !empty($pending['booking_id'])) {
            $mode = $_GET['mode'] ?? $_POST['mode'] ?? '';
            if ($mode === 'back') {
                $this->bookingModel->deletePendingBooking((int)$pending['booking_id']);
            } else {
                $this->bookingModel->markUnpaid((int)$pending['booking_id'], 'Khách hàng không thanh toán / hết thời gian giữ mã.');
            }
            unset($_SESSION['pending_booking'], $_SESSION['last_qr_suffix']);
        }
        echo json_encode(['ok' => true, 'status' => 'unpaid']);
        exit;
    }

    // Xác nhận thanh toán: Bắt buộc kiểm tra giao dịch thực tế qua API ngân hàng, không tự động cho qua miễn phí
    public function paymentConfirmNow() {
        header('Content-Type: application/json; charset=utf-8');
        $pending = $_SESSION['pending_booking'] ?? null;
        if (!empty($_SESSION['user']) && !empty($pending['booking_id'])) {
            $bookingId = (int)$pending['booking_id'];
            $transferContent = (string)($pending['transfer_content'] ?? '');
            $amount = (int)($pending['total_price'] ?? 0);

            if ($this->checkExternalBankPayment($bookingId, $transferContent, $amount)) {
                unset($_SESSION['pending_booking'], $_SESSION['last_qr_suffix']);
                echo json_encode(['ok' => true, 'status' => 'paid']);
                exit;
            }
            echo json_encode(['ok' => false, 'status' => 'pending', 'message' => 'Hệ thống đang chờ ngân hàng xác nhận giao dịch chuyển khoản.']);
            exit;
        }
        echo json_encode(['ok' => false]);
        exit;
    }

    // Kiểm tra biến động số dư tự động qua SePay / Casso API (nếu được cấu hình trong config/payment.php)
    private function checkExternalBankPayment(int $bookingId, string $transferContent, int $amount): bool {
        $cfgFile = __DIR__ . '/../config/payment.php';
        if (!file_exists($cfgFile) || $transferContent === '') {
            return false;
        }
        $cfg = require $cfgFile;
        $needle = strtoupper(preg_replace('/[^A-Za-z0-9]/', '', $transferContent));
        // Mã rút gọn không kèm SEVQR để phòng trường hợp ngân hàng tách chữ SEVQR riêng
        $shortNeedle = preg_replace('/^SEVQR/', '', $needle);

        if (!empty($cfg['sepay_token'])) {
            $ctx = stream_context_create([
                'http' => [
                    'method' => 'GET',
                    'header' => "Authorization: Bearer " . trim($cfg['sepay_token']) . "\r\nAccept: application/json\r\nUser-Agent: MOFLIX-Cinema/1.0\r\n",
                    'timeout' => 4
                ],
                'ssl' => [
                    'verify_peer' => false,
                    'verify_peer_name' => false
                ]
            ]);
            $resp = @file_get_contents('https://my.sepay.vn/userapi/transactions/list?limit=15', false, $ctx);
            if ($resp) {
                $json = json_decode($resp, true);
                foreach (($json['transactions'] ?? []) as $tx) {
                    $txContent = strtoupper(preg_replace('/[^A-Za-z0-9]/', '', (string)($tx['transaction_content'] ?? $tx['content'] ?? '')));
                    $txIn = (int)round((float)($tx['amount_in'] ?? 0));
                    if ($txIn >= $amount && (strpos($txContent, $needle) !== false || ($shortNeedle !== '' && strpos($txContent, $shortNeedle) !== false))) {
                        $this->bookingModel->markPaid($bookingId, 'Tự động xác nhận qua SePay (' . number_format($txIn, 0, ',', '.') . 'đ).');
                        return true;
                    }
                }
            }
        }

        if (!empty($cfg['casso_api_key'])) {
            $ctx = stream_context_create([
                'http' => [
                    'method' => 'GET',
                    'header' => "Authorization: Apikey " . trim($cfg['casso_api_key']) . "\r\nAccept: application/json\r\n",
                    'timeout' => 3
                ]
            ]);
            $resp = @file_get_contents('https://oauth.casso.vn/v2/transactions?pageSize=15&sort=DESC', false, $ctx);
            if ($resp) {
                $json = json_decode($resp, true);
                foreach (($json['data']['records'] ?? []) as $tx) {
                    $txContent = strtoupper(preg_replace('/[^A-Za-z0-9]/', '', (string)($tx['description'] ?? '')));
                    $txIn = (int)round((float)($tx['amount'] ?? 0));
                    if ($txIn >= $amount && strpos($txContent, $needle) !== false) {
                        $this->bookingModel->markPaid($bookingId, 'Tự động xác nhận qua Casso (' . number_format($txIn, 0, ',', '.') . 'đ).');
                        return true;
                    }
                }
            }
        }

        return false;
    }

    // Webhook ngân hàng (SePay / Casso...) gọi tới khi có tiền chuyển vào tài khoản (có kiểm tra Secret Key)
    public function paymentWebhook() {
        header('Content-Type: application/json; charset=utf-8');

        $cfgFile = __DIR__ . '/../config/payment.php';
        $cfg = file_exists($cfgFile) ? (require $cfgFile) : [];
        $expectedSecret = trim((string)($cfg['webhook_secret'] ?? ''));
        $sepayToken     = trim((string)($cfg['sepay_token'] ?? ''));

        $authHeader = $_SERVER['HTTP_AUTHORIZATION'] ?? $_SERVER['REDIRECT_HTTP_AUTHORIZATION'] ?? '';
        $providedKey = '';
        if (preg_match('/^(?:Apikey|Bearer)\s+(.+)$/i', trim($authHeader), $m)) {
            $providedKey = trim($m[1]);
        } elseif (!empty($_GET['secret'])) {
            $providedKey = trim((string)$_GET['secret']);
        }

        $isAuthorized = false;
        if ($providedKey !== '') {
            if ($expectedSecret !== '' && hash_equals($expectedSecret, $providedKey)) {
                $isAuthorized = true;
            } elseif ($sepayToken !== '' && hash_equals($sepayToken, $providedKey)) {
                $isAuthorized = true;
            }
        }

        if (!$isAuthorized) {
            http_response_code(403);
            echo json_encode(['success' => false, 'message' => 'Unauthorized webhook request']);
            exit;
        }

        $raw = file_get_contents('php://input');
        $data = json_decode($raw, true) ?: $_POST;

        $content = (string)($data['content'] ?? $data['description'] ?? '');
        $amount = (int)($data['transferAmount'] ?? $data['amount'] ?? 0);
        $type = (string)($data['transferType'] ?? 'in');

        if ($type !== 'in' || $content === '' || $amount <= 0) {
            echo json_encode(['success' => false, 'message' => 'Giao dịch không hợp lệ']);
            exit;
        }

        $bookingId = $this->bookingModel->findPendingByTransfer($content, $amount);
        if ($bookingId > 0) {
            $this->bookingModel->markPaid($bookingId, 'Webhook ngân hàng xác nhận chuyển khoản ' . number_format($amount, 0, ',', '.') . 'đ.');
            echo json_encode(['success' => true, 'booking_id' => $bookingId]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Không tìm thấy đơn phù hợp']);
        }
        exit;
    }

    private function generateTransferContent(): array {
        $letters = range('A', 'Z');
        $lastLetter = $_SESSION['last_qr_suffix'] ?? '';
        $availableLetters = array_values(array_filter($letters, function ($ch) use ($lastLetter) {
            return $ch !== $lastLetter;
        }));
        $randomLetter = $availableLetters[array_rand($availableLetters)];
        $_SESSION['last_qr_suffix'] = $randomLetter;

        $userPhone = preg_replace('/[^0-9]/', '', $_SESSION['user']['phone'] ?? '');
        $transferContent = !empty($userPhone)
            ? ('SEVQR VEPHIM ' . $userPhone . ' ' . $randomLetter)
            : ('SEVQR VEPHIM ' . $randomLetter);

        // Bắt buộc có tiền tố SEVQR để VietinBank API Banking đẩy biến động số dư sang SePay tức thì
        return [
            'transfer_content' => $transferContent,
            'qr_suffix' => $randomLetter
        ];
    }

    // 3. Chặn tạo vé trực tiếp không qua kiểm tra thanh toán ngân hàng
    public function processPayment() {
        $this->requireLogin();
        if (!empty($_SESSION['pending_booking']['booking_id'])) {
            header("Location: index.php?action=checkout");
            exit;
        }
        header("Location: index.php");
        exit;
    }

    // 4. Đặt vé xem phim thành công
    public function success() {
        $this->requireLogin();

        $bookingId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        $booking = $this->bookingModel->getBookingById($bookingId, $_SESSION['user']['id']);
        if (!$booking) {
            header("Location: index.php");
            exit;
        }

        $genres = $this->movieModel->getGenres();
        require __DIR__ . '/../views/layout/header.php';
        require __DIR__ . '/../views/booking/success.php';
        require __DIR__ . '/../views/layout/footer.php';
    }

    // 5. Xem lịch sử vé đã đặt
    public function history() {
        $this->requireLogin();

        $bookings = $this->bookingModel->getBookingsByUser($_SESSION['user']['id']);
        $genres = $this->movieModel->getGenres();

        require __DIR__ . '/../views/layout/header.php';
        require __DIR__ . '/../views/booking/history.php';
        require __DIR__ . '/../views/layout/footer.php';
    }

    // Đặt vé nhanh / Mua vé từ header & thanh tiện ích
    public function quickBooking() {
        $genres = $this->movieModel->getGenres();
        $movies = $this->movieModel->getMovies(null, null, '', 'now_showing');
        $cities = ['TP. Hồ Chí Minh', 'Hà Nội', 'Đà Nẵng', 'Hải Phòng', 'Cần Thơ', 'Quảng Ninh'];

        require __DIR__ . '/../views/layout/header.php';
        require __DIR__ . '/../views/booking/quick.php';
        require __DIR__ . '/../views/layout/footer.php';
    }

    // API JSON lấy danh sách rạp & suất chiếu theo phim + thành phố
    public function quickBookingShowtimes() {
        header('Content-Type: application/json; charset=utf-8');
        $movieId = (int)($_GET['movie_id'] ?? 0);
        $city = trim($_GET['city'] ?? '');
        if ($movieId <= 0) {
            echo json_encode(['ok' => false, 'cinemas' => []]);
            exit;
        }

        $showtimes = $this->movieModel->getShowtimesByMovie($movieId);
        $detectCity = function ($addr) {
            $addr = (string)$addr;
            if (stripos($addr, 'Hồ Chí Minh') !== false || stripos($addr, 'TP.HCM') !== false || stripos($addr, 'TP. HCM') !== false) return 'TP. Hồ Chí Minh';
            if (stripos($addr, 'Hà Nội') !== false) return 'Hà Nội';
            if (stripos($addr, 'Đà Nẵng') !== false) return 'Đà Nẵng';
            if (stripos($addr, 'Hải Phòng') !== false) return 'Hải Phòng';
            if (stripos($addr, 'Cần Thơ') !== false) return 'Cần Thơ';
            if (stripos($addr, 'Quảng Ninh') !== false) return 'Quảng Ninh';
            return 'Khác';
        };

        $grouped = [];
        foreach ($showtimes as $st) {
            $cCity = $detectCity($st['cinema_address'] ?? '');
            if ($city !== '' && $cCity !== $city) {
                continue;
            }
            $cId = (int)$st['cinema_id'];
            if (!isset($grouped[$cId])) {
                $grouped[$cId] = [
                    'cinema_id' => $cId,
                    'cinema_name' => $st['cinema_name'],
                    'items' => []
                ];
            }
            $grouped[$cId]['items'][] = [
                'id' => (int)$st['id'],
                'show_date' => $st['show_date'],
                'show_time' => substr($st['show_time'], 0, 5),
                'room_name' => $st['room_name'],
                'price' => (int)$st['price']
            ];
        }

        echo json_encode(['ok' => true, 'cinemas' => array_values($grouped)]);
        exit;
    }
}

