<?php
class BookingController {
    private $movieModel;
    private $bookingModel;

    public function __construct() {
        $this->movieModel = new MovieModel();
        $this->bookingModel = new BookingModel();
    }

    private function requireLogin() {
        if (!isset($_SESSION['user'])) {
            $_SESSION['redirect_after_login'] = $_SERVER['REQUEST_URI'];
            header("Location: index.php?action=login");
            exit;
        }
    }

    private function render($viewFile, array $data = []) {
        extract($data);
        $genres = $this->movieModel->getGenres();
        require __DIR__ . '/../views/layout/header.php';
        require __DIR__ . '/../views/booking/' . $viewFile;
        require __DIR__ . '/../views/layout/footer.php';
    }

    private function jsonReply(array $payload, int $httpCode = 200) {
        if ($httpCode !== 200) http_response_code($httpCode);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($payload);
        exit;
    }

    // 1. Trang chọn ghế ngồi trong phòng chiếu
    public function selectSeats() {
        $this->requireLogin();
        $showtimeId = (int)($_GET['showtime_id'] ?? 0);
        $showtime   = $this->movieModel->getShowtimeDetail($showtimeId);
        if (!$showtime) { header("Location: index.php"); exit; }

        $this->render('seats.php', [
            'showtime'     => $showtime,
            'bookedSeats'  => $this->bookingModel->getBookedSeats($showtimeId),
            'seatConfig'   => $this->buildSeatConfig($showtime),
            'loyalty'      => $this->bookingModel->getUserLoyaltySummary((int)$_SESSION['user']['id']),
            'isAmazingDay' => ((int)date('w', strtotime($showtime['show_date'])) === 2),
            'isQuickFlow'  => (($_GET['flow'] ?? '') === 'quick'),
        ]);
    }

    // Tính cấu hình hàng, cột và phân bổ loại ghế (Ghế thường A,B -> Ghế VIP C -> Ghế đôi D -> Ghế ba E)
    private function buildSeatConfig(array $showtime): array {
        $rowsCount = max(1, min(20, (int)($showtime['rows_count'] ?? 5)));
        $colsCount = max(1, min(24, (int)($showtime['cols_count'] ?? 8)));
        $rows = array_map(fn($i) => chr(ord('A') + $i), range(0, $rowsCount - 1));
        $cols = range(1, $colsCount);

        $layout = !empty($showtime['seat_layout']) ? (json_decode($showtime['seat_layout'], true) ?: []) : [];
        if (isset($layout['A1-A2-A3'])) {
            $layout = []; // Bỏ sơ đồ cũ nếu phòng từng lưu ghế ba ở hàng A
        }

        $tripleRowIdx = $rowsCount - 1;
        $coupleRowIdx = ($rowsCount >= 4) ? ($rowsCount - 2) : -1;
        $capacity     = (int)($showtime['capacity'] ?? ($rowsCount * $colsCount));
        $normalRows   = ($capacity >= 96 || $rowsCount >= 8) ? 3 : 2; // Phòng 96 ghế (8x12): A, B, C là ghế thường
        $defaultVipRows = [];
        foreach ($rows as $rIdx => $rowLetter) {
            if (($rowsCount >= 5 && $rIdx >= $normalRows && $rIdx < $coupleRowIdx) || ($rowsCount >= 3 && $rowsCount <= 4 && $rIdx === 1)) {
                $defaultVipRows[] = $rowLetter;
            }
        }

        $rowGroups   = [];
        $seatTypeMap = [];
        foreach ($rows as $rIdx => $rowLetter) {
            $items = [];
            if ($rIdx === $tripleRowIdx && $colsCount >= 3) {
                $rowType = 'triple';
                for ($c = 1; $c + 2 <= $colsCount; $c += 3) {
                    $code = "{$rowLetter}{$c}-{$rowLetter}" . ($c + 1) . "-{$rowLetter}" . ($c + 2);
                    $items[] = ['code' => $code, 'type' => 'triple'];
                    $seatTypeMap[$code] = 'triple';
                }
            } elseif ($rIdx === $coupleRowIdx && $colsCount >= 2) {
                $rowType = 'couple';
                for ($c = 1; $c + 1 <= $colsCount; $c += 2) {
                    $code = "{$rowLetter}{$c}-{$rowLetter}" . ($c + 1);
                    $items[] = ['code' => $code, 'type' => 'couple'];
                    $seatTypeMap[$code] = 'couple';
                }
            } else {
                $rowType = in_array($rowLetter, $defaultVipRows, true) ? 'vip' : 'normal';
                foreach ($cols as $col) {
                    $code = $rowLetter . $col;
                    $t = $layout[$code] ?? $rowType;
                    $items[] = ['code' => $code, 'type' => $t];
                    $seatTypeMap[$code] = $t;
                }
            }
            $rowGroups[] = ['row' => $rowLetter, 'row_type' => $rowType, 'items' => $items];
        }

        return [
            'rows'             => $rows,
            'cols'             => $cols,
            'rows_count'       => $rowsCount,
            'cols_count'       => $colsCount,
            'layout'           => $layout,
            'row_groups'       => $rowGroups,
            'seat_type_map'    => $seatTypeMap,
            'default_vip_rows' => $defaultVipRows,
            'capacity'         => (int)($showtime['capacity'] ?? ($rowsCount * $colsCount)),
        ];
    }

    // Kiểm tra danh sách ghế khách chọn và tính tổng tiền ghế
    private function validateAndPriceSeats(int $showtimeId, $rawSeats): array {
        if (empty($rawSeats) || !is_array($rawSeats)) {
            header("Location: index.php?action=seats&showtime_id={$showtimeId}&error=empty");
            exit;
        }
        $selectedSeats = array_values(array_unique(array_map(fn($s) => trim((string)$s), $rawSeats)));
        $showtime = $this->movieModel->getShowtimeDetail($showtimeId);
        if (!$showtime) { header("Location: index.php"); exit; }

        $seatConfig  = $this->buildSeatConfig($showtime);
        $seatTypeMap = $seatConfig['seat_type_map'];
        $bookedSeats = $this->bookingModel->getBookedSeats($showtimeId);

        foreach ($selectedSeats as $seat) {
            if ($seat === '' || !isset($seatTypeMap[$seat])) {
                header("Location: index.php?action=seats&showtime_id={$showtimeId}&error=empty");
                exit;
            }
            if (in_array($seat, $bookedSeats, true)) {
                header("Location: index.php?action=seats&showtime_id={$showtimeId}&error=taken");
                exit;
            }
        }

        $basePrice = (int)$showtime['price'];
        $rawTotal = 0;
        $totalSeatCount = 0;
        foreach ($selectedSeats as $seat) {
            $totalSeatCount += count(array_filter(explode('-', $seat)));
            $type = $seatTypeMap[$seat];
            if ($type === 'triple') {
                $rawTotal += 150000;
            } else {
                $extra = ($type === 'vip') ? 15000 : (($type === 'couple') ? 30000 : 0);
                $rawTotal += $basePrice + $extra;
            }
        }

        return [$showtime, $selectedSeats, $totalSeatCount, $rawTotal];
    }

    // 2. Bước chọn thức ăn & combo bắp nước kèm vé
    public function food() {
        $this->requireLogin();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $showtimeId = (int)($_POST['showtime_id'] ?? 0);
            [, $selectedSeats, $totalSeatCount, $rawTotal] = $this->validateAndPriceSeats($showtimeId, $_POST['seats'] ?? []);

            $_SESSION['booking_draft'] = [
                'showtime_id'         => $showtimeId,
                'seats'               => $selectedSeats,
                'total_seat_count'    => $totalSeatCount,
                'use_m_points'        => false,
                'seat_after_promo'    => $rawTotal,
                'seat_group_discount' => 0,
            ];
            header("Location: index.php?action=food");
            exit;
        }

        $draft = $_SESSION['booking_draft'] ?? null;
        if (empty($draft['showtime_id']) || empty($draft['seats'])) { header("Location: index.php"); exit; }
        $showtime = $this->movieModel->getShowtimeDetail((int)$draft['showtime_id']);
        if (!$showtime) { unset($_SESSION['booking_draft']); header("Location: index.php"); exit; }

        $this->render('food.php', [
            'draft'               => $draft,
            'showtime'            => $showtime,
            'loyalty'             => $this->bookingModel->getUserLoyaltySummary((int)$_SESSION['user']['id']),
            'concessionItems'     => BookingModel::getConcessionItems(),
            'totalSeatCount'      => (int)($draft['total_seat_count'] ?? count($draft['seats'])),
            'isWednesdayFreeFood' => false,
        ]);
    }

    // Tính tổng tiền Combo Bắp Nước từ mảng $_POST['combos']
    private function parsePostedCombos($postedCombos): array {
        $catalog = [];
        foreach (BookingModel::getConcessionItems() as $ci) $catalog[$ci['id']] = $ci;

        $total = 0;
        $labels = [];
        if (is_array($postedCombos)) {
            foreach ($postedCombos as $cId => $qtyRaw) {
                $qty = max(0, min(20, (int)$qtyRaw));
                if ($qty > 0 && isset($catalog[$cId])) {
                    $total += $catalog[$cId]['price'] * $qty;
                    $labels[] = $catalog[$cId]['name'] . ' ×' . $qty;
                }
            }
        }
        return [$total, implode(', ', $labels)];
    }

    // 3. Trang Thanh toán VietQR cho vé xem phim
    public function checkout() {
        $this->requireLogin();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $showtimeId = (int)($_POST['showtime_id'] ?? 0);
            [, $selectedSeats, , $seatTotal] = $this->validateAndPriceSeats($showtimeId, $_POST['seats'] ?? []);
            [$comboTotal, $combosText] = $this->parsePostedCombos($_POST['combos'] ?? []);

            $totalPrice   = max(0, $seatTotal + $comboTotal);
            $promoNoteStr = $combosText !== '' ? ('Thức ăn: ' . $combosText) : null;
            $seatsString  = implode(', ', $selectedSeats);
            $generated    = $this->generateTransferContent();

            $bookingId = $this->bookingModel->createPendingBooking(
                $_SESSION['user']['id'],
                $showtimeId,
                $seatsString,
                $totalPrice,
                'VietQR (Chuyển khoản ngân hàng 24/7)',
                $generated['transfer_content'],
                0,
                0,
                $promoNoteStr
            );

            $_SESSION['pending_booking'] = [
                'booking_id'       => $bookingId,
                'showtime_id'      => $showtimeId,
                'seats'            => $seatsString,
                'seat_count'       => count($selectedSeats),
                'from_quick'       => !empty($_POST['from_quick']),
                'combos_text'      => $combosText,
                'combo_total'      => $comboTotal,
                'total_price'      => $totalPrice,
                'points_used'      => 0,
                'discount_amount'  => 0,
                'promo_note'       => $promoNoteStr,
                'transfer_content' => $generated['transfer_content'],
                'qr_suffix'        => $generated['qr_suffix'],
                'expires_at'       => time() + 120,
            ];
            unset($_SESSION['booking_draft']);
            header("Location: index.php?action=checkout");
            exit;
        }

        // Bấm "Thanh toán tiếp" từ trang chi tiết vé đang Chờ thanh toán
        if (!empty($_GET['resume_id'])) {
            $resumeId  = (int)$_GET['resume_id'];
            $resumeRow = $this->bookingModel->getBookingById($resumeId, (int)$_SESSION['user']['id']);
            if (!$resumeRow || $resumeRow['status'] !== 'pending') { header("Location: index.php?action=history"); exit; }

            $expiresAt = strtotime($resumeRow['created_at']) + 120;
            if (time() >= $expiresAt) {
                $this->bookingModel->markUnpaid($resumeId, 'Hết 2 phút giữ mã, khách hàng chưa thanh toán.');
                header("Location: index.php?action=history");
                exit;
            }
            $seatItems = array_filter(array_map('trim', explode(',', (string)$resumeRow['seats'])));
            $_SESSION['pending_booking'] = [
                'booking_id'       => $resumeId,
                'showtime_id'      => (int)$resumeRow['showtime_id'],
                'seats'            => (string)$resumeRow['seats'],
                'seat_count'       => count($seatItems),
                'from_quick'       => false,
                'combos_text'      => '',
                'combo_total'      => 0,
                'total_price'      => (int)$resumeRow['total_price'],
                'points_used'      => 0,
                'discount_amount'  => 0,
                'promo_note'       => $resumeRow['promo_note'] ?? null,
                'transfer_content' => (string)($resumeRow['transfer_content'] ?? ''),
                'qr_suffix'        => '',
                'expires_at'       => $expiresAt,
            ];
            header("Location: index.php?action=checkout");
            exit;
        }

        $pending = $_SESSION['pending_booking'] ?? null;
        if (empty($pending['booking_id'])) { header("Location: index.php"); exit; }

        $showtime   = $this->movieModel->getShowtimeDetail((int)$pending['showtime_id']);
        $bookingRow = $this->bookingModel->getBookingStatus((int)$pending['booking_id']);
        if (!$showtime || !$bookingRow || $bookingRow['status'] !== 'pending') {
            unset($_SESSION['pending_booking']);
            header("Location: index.php?action=history");
            exit;
        }

        $this->render('checkout.php', [
            'showtime'    => $showtime,
            'secondsLeft' => max(0, (int)$pending['expires_at'] - time()),
        ]);
    }

    // 4. Thanh toán VietQR riêng cho trang Combo Bắp Nước
    public function comboCheckout() {
        $this->requireLogin();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $cinemaName = trim($_POST['cinema_name'] ?? 'MOFLIX Cinema');
            [$totalPrice, $combosText] = $this->parsePostedCombos($_POST['combos'] ?? []);
            if ($totalPrice <= 0 || $combosText === '') { header("Location: index.php?action=combos"); exit; }

            $generated = $this->generateTransferContent();
            $orderId   = $this->bookingModel->createPendingComboOrder($_SESSION['user']['id'], $cinemaName, $combosText, 0, $totalPrice, $generated['transfer_content']);

            $_SESSION['pending_combo'] = [
                'order_id'         => $orderId,
                'cinema_name'      => $cinemaName,
                'combos_text'      => $combosText,
                'raw_total'        => $totalPrice,
                'discount_amount'  => 0,
                'total_price'      => $totalPrice,
                'transfer_content' => $generated['transfer_content'],
                'qr_suffix'        => $generated['qr_suffix'],
                'expires_at'       => time() + 120,
            ];
            header("Location: index.php?action=combo_checkout");
            exit;
        }

        $pending = $_SESSION['pending_combo'] ?? null;
        if (empty($pending['order_id'])) { header("Location: index.php?action=combos"); exit; }

        $orderRow = $this->bookingModel->getComboOrderStatus((int)$pending['order_id']);
        if (!$orderRow || $orderRow['status'] !== 'pending') {
            unset($_SESSION['pending_combo']);
            header("Location: index.php?action=combo_history");
            exit;
        }

        $this->render('combo_checkout.php', [
            'pending'     => $pending,
            'secondsLeft' => max(0, (int)$pending['expires_at'] - time()),
        ]);
    }

    public function comboHistory() {
        $this->requireLogin();
        $this->render('combo_history.php', [
            'comboOrders' => $this->bookingModel->getComboOrdersByUser($_SESSION['user']['id']),
        ]);
    }

    // 5. Kiểm tra biến động số dư qua API SePay / Casso (dùng chung cho cả Vé và Combo)
    private function verifyBankTransaction(string $transferContent, int $amount): bool {
        $cfgFile = __DIR__ . '/../config/payment.php';
        if (!file_exists($cfgFile) || $transferContent === '') return false;

        $cfg         = require $cfgFile;
        $needle      = strtoupper(preg_replace('/[^A-Za-z0-9]/', '', $transferContent));
        $shortNeedle = preg_replace('/^SEVQR/', '', $needle);

        if (!empty($cfg['sepay_token'])) {
            $ctx = stream_context_create([
                'http' => [
                    'method'  => 'GET',
                    'header'  => "Authorization: Bearer " . trim($cfg['sepay_token']) . "\r\nAccept: application/json\r\nUser-Agent: MOFLIX-Cinema/1.0\r\n",
                    'timeout' => 4,
                ],
                'ssl' => ['verify_peer' => false, 'verify_peer_name' => false],
            ]);
            $resp = @file_get_contents('https://my.sepay.vn/userapi/transactions/list?limit=15', false, $ctx);
            if ($resp) {
                $json = json_decode($resp, true);
                foreach (($json['transactions'] ?? []) as $tx) {
                    $txContent = strtoupper(preg_replace('/[^A-Za-z0-9]/', '', (string)($tx['transaction_content'] ?? $tx['content'] ?? '')));
                    $txIn      = (int)round((float)($tx['amount_in'] ?? 0));
                    if ($txIn >= $amount && (strpos($txContent, $needle) !== false || ($shortNeedle !== '' && strpos($txContent, $shortNeedle) !== false))) {
                        return true;
                    }
                }
            }
        }

        if (!empty($cfg['casso_api_key'])) {
            $ctx = stream_context_create([
                'http' => [
                    'method'  => 'GET',
                    'header'  => "Authorization: Apikey " . trim($cfg['casso_api_key']) . "\r\nAccept: application/json\r\n",
                    'timeout' => 3,
                ],
            ]);
            $resp = @file_get_contents('https://oauth.casso.vn/v2/transactions?pageSize=15&sort=DESC', false, $ctx);
            if ($resp) {
                $json = json_decode($resp, true);
                foreach (($json['data']['records'] ?? []) as $tx) {
                    $txContent = strtoupper(preg_replace('/[^A-Za-z0-9]/', '', (string)($tx['description'] ?? '')));
                    $txIn      = (int)round((float)($tx['amount'] ?? 0));
                    if ($txIn >= $amount && strpos($txContent, $needle) !== false) {
                        return true;
                    }
                }
            }
        }
        return false;
    }

    public function comboPaymentStatus() {
        $pending = $_SESSION['pending_combo'] ?? null;
        if (empty($_SESSION['user']) || empty($pending['order_id'])) $this->jsonReply(['ok' => false, 'status' => 'none']);

        $orderId = (int)$pending['order_id'];
        $row     = $this->bookingModel->getComboOrderStatus($orderId);
        if (!$row || (int)$row['user_id'] !== (int)$_SESSION['user']['id']) $this->jsonReply(['ok' => false, 'status' => 'none']);

        if ($row['status'] === 'pending') {
            if ($this->verifyBankTransaction((string)($pending['transfer_content'] ?? ''), (int)($pending['total_price'] ?? 0))) {
                $this->bookingModel->markComboPaid($orderId);
                $row['status'] = 'paid';
            } elseif (time() >= (int)$pending['expires_at']) {
                $this->bookingModel->markComboUnpaid($orderId);
                $row['status'] = 'cancelled';
            }
        }

        $result = ($row['status'] === 'paid') ? 'paid' : (($row['status'] === 'cancelled') ? 'unpaid' : 'pending');
        if ($result !== 'pending') unset($_SESSION['pending_combo'], $_SESSION['last_qr_suffix']);

        $this->jsonReply(['ok' => true, 'status' => $result, 'seconds_left' => max(0, (int)$pending['expires_at'] - time())]);
    }

    public function comboPaymentCancel() {
        $pending = $_SESSION['pending_combo'] ?? null;
        if (!empty($_SESSION['user']) && !empty($pending['order_id'])) {
            $mode = $_GET['mode'] ?? $_POST['mode'] ?? '';
            if ($mode === 'back') $this->bookingModel->deletePendingComboOrder((int)$pending['order_id']);
            else $this->bookingModel->markComboUnpaid((int)$pending['order_id']);
            unset($_SESSION['pending_combo'], $_SESSION['last_qr_suffix']);
        }
        $this->jsonReply(['ok' => true, 'status' => 'unpaid']);
    }

    public function paymentStatus() {
        $pending = $_SESSION['pending_booking'] ?? null;
        if (empty($_SESSION['user']) || empty($pending['booking_id'])) $this->jsonReply(['ok' => false, 'status' => 'none']);

        $bookingId = (int)$pending['booking_id'];
        $row       = $this->bookingModel->getBookingStatus($bookingId);
        if (!$row || (int)$row['user_id'] !== (int)$_SESSION['user']['id']) $this->jsonReply(['ok' => false, 'status' => 'none']);

        if ($row['status'] === 'pending') {
            if ($this->verifyBankTransaction((string)($pending['transfer_content'] ?? ''), (int)($pending['total_price'] ?? 0))) {
                $this->bookingModel->markPaid($bookingId, 'Tự động xác nhận chuyển khoản qua API ngân hàng.');
                $row['status'] = 'paid';
            } elseif (time() >= (int)$pending['expires_at']) {
                $this->bookingModel->markUnpaid($bookingId);
                $row['status'] = 'cancelled';
            }
        }

        $result = in_array($row['status'], ['paid', 'confirmed', 'used'], true)
            ? 'paid'
            : (in_array($row['status'], ['cancelled', 'refunded'], true) ? 'unpaid' : 'pending');

        if ($result !== 'pending') unset($_SESSION['pending_booking'], $_SESSION['last_qr_suffix']);

        $this->jsonReply(['ok' => true, 'status' => $result, 'seconds_left' => max(0, (int)$pending['expires_at'] - time())]);
    }

    public function paymentCancel() {
        $pending = $_SESSION['pending_booking'] ?? null;
        if (!empty($_SESSION['user']) && !empty($pending['booking_id'])) {
            $mode = $_GET['mode'] ?? $_POST['mode'] ?? '';
            if ($mode === 'back') $this->bookingModel->deletePendingBooking((int)$pending['booking_id']);
            else $this->bookingModel->markUnpaid((int)$pending['booking_id'], 'Khách hàng không thanh toán / hết thời gian giữ mã.');
            unset($_SESSION['pending_booking'], $_SESSION['last_qr_suffix']);
        }
        $this->jsonReply(['ok' => true, 'status' => 'unpaid']);
    }

    public function paymentConfirmNow() {
        $pending = $_SESSION['pending_booking'] ?? null;
        if (!empty($_SESSION['user']) && !empty($pending['booking_id'])) {
            $bookingId = (int)$pending['booking_id'];
            if ($this->verifyBankTransaction((string)($pending['transfer_content'] ?? ''), (int)($pending['total_price'] ?? 0))) {
                $this->bookingModel->markPaid($bookingId, 'Xác nhận chuyển khoản qua API ngân hàng.');
                unset($_SESSION['pending_booking'], $_SESSION['last_qr_suffix']);
                $this->jsonReply(['ok' => true, 'status' => 'paid']);
            }
            $this->jsonReply(['ok' => false, 'status' => 'pending', 'message' => 'Hệ thống đang chờ ngân hàng xác nhận giao dịch chuyển khoản.']);
        }
        $this->jsonReply(['ok' => false]);
    }

    // Webhook ngân hàng (SePay / Casso) có xác thực Secret Key
    public function paymentWebhook() {
        $cfgFile        = __DIR__ . '/../config/payment.php';
        $cfg            = file_exists($cfgFile) ? (require $cfgFile) : [];
        $expectedSecret = trim((string)($cfg['webhook_secret'] ?? ''));
        $sepayToken     = trim((string)($cfg['sepay_token'] ?? ''));

        $authHeader  = $_SERVER['HTTP_AUTHORIZATION'] ?? $_SERVER['REDIRECT_HTTP_AUTHORIZATION'] ?? '';
        $providedKey = '';
        if (preg_match('/^(?:Apikey|Bearer)\s+(.+)$/i', trim($authHeader), $m)) {
            $providedKey = trim($m[1]);
        } elseif (!empty($_GET['secret'])) {
            $providedKey = trim((string)$_GET['secret']);
        }

        $isAuthorized = $providedKey !== '' && (
            ($expectedSecret !== '' && hash_equals($expectedSecret, $providedKey)) ||
            ($sepayToken !== '' && hash_equals($sepayToken, $providedKey))
        );
        if (!$isAuthorized) {
            $this->jsonReply(['success' => false, 'message' => 'Unauthorized webhook request'], 403);
        }

        $data    = json_decode((string)file_get_contents('php://input'), true) ?: $_POST;
        $content = (string)($data['content'] ?? $data['description'] ?? '');
        $amount  = (int)($data['transferAmount'] ?? $data['amount'] ?? 0);
        $type    = (string)($data['transferType'] ?? 'in');

        if ($type !== 'in' || $content === '' || $amount <= 0) {
            $this->jsonReply(['success' => false, 'message' => 'Giao dịch không hợp lệ']);
        }

        $bookingId = $this->bookingModel->findPendingByTransfer($content, $amount);
        if ($bookingId > 0) {
            $this->bookingModel->markPaid($bookingId, 'Webhook ngân hàng xác nhận chuyển khoản ' . number_format($amount, 0, ',', '.') . 'đ.');
            $this->jsonReply(['success' => true, 'booking_id' => $bookingId]);
        }
        $this->jsonReply(['success' => false, 'message' => 'Không tìm thấy đơn phù hợp']);
    }

    private function generateTransferContent(): array {
        $letters      = range('A', 'Z');
        $lastLetter   = $_SESSION['last_qr_suffix'] ?? '';
        $available    = array_values(array_filter($letters, fn($ch) => $ch !== $lastLetter));
        $randomLetter = $available[array_rand($available)];
        $_SESSION['last_qr_suffix'] = $randomLetter;

        $userPhone = preg_replace('/[^0-9]/', '', $_SESSION['user']['phone'] ?? '');
        $content   = !empty($userPhone) ? "SEVQR VEPHIM {$userPhone} {$randomLetter}" : "SEVQR VEPHIM {$randomLetter}";
        return ['transfer_content' => $content, 'qr_suffix' => $randomLetter];
    }

    public function processPayment() {
        $this->requireLogin();
        header("Location: " . (!empty($_SESSION['pending_booking']['booking_id']) ? "index.php?action=checkout" : "index.php"));
        exit;
    }

    public function success() {
        $this->requireLogin();
        $booking = $this->bookingModel->getBookingById((int)($_GET['id'] ?? 0), $_SESSION['user']['id']);
        if (!$booking) { header("Location: index.php"); exit; }
        $this->render('success.php', compact('booking'));
    }

    public function history() {
        $this->requireLogin();
        $this->render('history.php', [
            'bookings' => $this->bookingModel->getBookingsByUser($_SESSION['user']['id']),
        ]);
    }

    public function quickBooking() {
        $this->render('quick.php', [
            'movies' => $this->movieModel->getMovies(null, null, '', 'now_showing'),
            'cities' => ['TP. Hồ Chí Minh', 'Hà Nội', 'Đà Nẵng', 'Hải Phòng', 'Cần Thơ', 'Quảng Ninh'],
        ]);
    }

    public function quickBookingShowtimes() {
        $movieId = (int)($_GET['movie_id'] ?? 0);
        $city    = trim($_GET['city'] ?? '');
        if ($movieId <= 0) $this->jsonReply(['ok' => false, 'cinemas' => []]);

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
        foreach ($this->movieModel->getShowtimesByMovie($movieId) as $st) {
            if ($city !== '' && $detectCity($st['cinema_address'] ?? '') !== $city) continue;
            $cId = (int)$st['cinema_id'];
            if (!isset($grouped[$cId])) {
                $grouped[$cId] = ['cinema_id' => $cId, 'cinema_name' => $st['cinema_name'], 'items' => []];
            }
            $grouped[$cId]['items'][] = [
                'id'        => (int)$st['id'],
                'show_date' => $st['show_date'],
                'show_time' => substr($st['show_time'], 0, 5),
                'room_name' => $st['room_name'],
                'price'     => (int)$st['price'],
            ];
        }
        $this->jsonReply(['ok' => true, 'cinemas' => array_values($grouped)]);
    }
}
