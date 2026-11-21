<?php
class BookingModel {
    private $db;

    public function __construct() {
        $this->db = Database::getConnection();
    }

    // Danh sách 11 món Combo Bắp Nước & Hot Food dùng chung
    public static function getConcessionItems(): array {
        return [
            ['id' => 'solo', 'name' => 'Combo Solo MOFLIX', 'price' => 89000, 'image' => 'assets/combos/solo.jpg'],
            ['id' => 'couple', 'name' => 'Combo Couple Sweet', 'price' => 119000, 'image' => 'assets/combos/couple.jpg'],
            ['id' => 'triple', 'name' => 'Combo Triple Friends', 'price' => 189000, 'image' => 'assets/combos/triple.jpg'],
            ['id' => 'popcorn_caramel', 'name' => 'Bắp Rang Bơ Caramel (L)', 'price' => 59000, 'image' => 'assets/combos/popcorn_caramel.jpg'],
            ['id' => 'popcorn_cheese', 'name' => 'Bắp Phô Mai Cheddar (L)', 'price' => 65000, 'image' => 'assets/combos/popcorn_cheese.jpg'],
            ['id' => 'soft_drink', 'name' => 'Nước Ngọt Tươi Cỡ Lớn (32oz)', 'price' => 39000, 'image' => 'assets/combos/soft_drink.jpg'],
            ['id' => 'peach_tea', 'name' => 'Trà Đào Cam Sả MOFLIX', 'price' => 49000, 'image' => 'assets/combos/peach_tea.jpg'],
            ['id' => 'grilled_sausage', 'name' => 'Xúc Xích Nướng', 'price' => 35000, 'image' => 'assets/combos/grilled_sausage.jpg'],
            ['id' => 'french_fries', 'name' => 'Khoai Tây Chiên', 'price' => 45000, 'image' => 'assets/combos/french_fries.jpg'],
            ['id' => 'fried_chicken', 'name' => 'Gà Rán', 'price' => 59000, 'image' => 'assets/combos/fried_chicken.jpg'],
            ['id' => 'cheese_sticks', 'name' => 'Phô Mai Que', 'price' => 49000, 'image' => 'assets/combos/cheese_sticks.jpg'],
        ];
    }

    // Lấy mảng các ghế đã được đặt của 1 suất chiếu (bỏ qua đơn đã hủy / chưa thanh toán)
    public function getBookedSeats($showtimeId) {
        $stmt = $this->db->prepare("SELECT seats FROM bookings WHERE showtime_id = ? AND status NOT IN ('cancelled', 'refunded')");
        $stmt->execute([$showtimeId]);
        $rows = $stmt->fetchAll();

        $booked = [];
        foreach ($rows as $row) {
            $seatList = explode(',', $row['seats']);
            foreach ($seatList as $s) {
                $s = trim($s);
                if ($s !== '') {
                    $booked[] = $s;
                }
            }
        }
        return array_unique($booked);
    }

    // Lưu đơn đặt vé mới vào CSDL
    public function createBooking($userId, $showtimeId, $seats, $totalPrice, $paymentMethod) {
        $bookingCode = 'VE' . date('Ymd') . strtoupper(substr(uniqid(), -4));
        $stmt = $this->db->prepare("
            INSERT INTO bookings (booking_code, user_id, showtime_id, seats, total_price, payment_method, payment_status)
            VALUES (?, ?, ?, ?, ?, ?, 'Đã thanh toán')
        ");
        $stmt->execute([$bookingCode, $userId, $showtimeId, $seats, $totalPrice, $paymentMethod]);
        return $this->db->lastInsertId();
    }

    // Lấy thông tin 1 vé vừa đặt theo ID
    public function getBookingById($bookingId, $userId) {
        $stmt = $this->db->prepare("
            SELECT b.*, s.room_name, s.show_date, s.show_time, s.price,
                   m.title AS movie_title, m.poster, m.duration,
                   c.name AS cinema_name, c.address AS cinema_address,
                   u.fullname, u.email, u.phone
            FROM bookings b
            JOIN showtimes s ON b.showtime_id = s.id
            JOIN movies m ON s.movie_id = m.id
            JOIN cinemas c ON s.cinema_id = c.id
            JOIN users u ON b.user_id = u.id
            WHERE b.id = ? AND b.user_id = ?
        ");
        $stmt->execute([$bookingId, $userId]);
        return $stmt->fetch();
    }

    // Xem lịch sử tất cả vé đã đặt của người dùng
    public function getBookingsByUser($userId) {
        $stmt = $this->db->prepare("
            SELECT b.*, s.room_name, s.show_date, s.show_time,
                   m.title AS movie_title, m.poster,
                   c.name AS cinema_name
            FROM bookings b
            JOIN showtimes s ON b.showtime_id = s.id
            JOIN movies m ON s.movie_id = m.id
            JOIN cinemas c ON s.cinema_id = c.id
            WHERE b.user_id = ?
            ORDER BY b.created_at DESC
        ");
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }

    // Đảm bảo bảng bookings và users có đủ cột tích điểm M-Point & khuyến mãi
    public function ensureTransferColumn() {
        static $checked = false;
        if ($checked) {
            return;
        }
        $col = $this->db->query("SHOW COLUMNS FROM bookings LIKE 'transfer_content'")->fetch();
        if (!$col) {
            $this->db->exec("ALTER TABLE bookings ADD COLUMN transfer_content VARCHAR(100) NULL AFTER payment_status");
        }
        if (!$this->db->query("SHOW COLUMNS FROM users LIKE 'm_points'")->fetch()) {
            $this->db->exec("ALTER TABLE users ADD COLUMN m_points INT NOT NULL DEFAULT 0");
        }
        foreach ([
            'points_used' => "ALTER TABLE bookings ADD COLUMN points_used INT NOT NULL DEFAULT 0",
            'points_earned' => "ALTER TABLE bookings ADD COLUMN points_earned INT NOT NULL DEFAULT 0",
            'discount_amount' => "ALTER TABLE bookings ADD COLUMN discount_amount INT NOT NULL DEFAULT 0",
            'promo_note' => "ALTER TABLE bookings ADD COLUMN promo_note VARCHAR(255) NULL",
        ] as $cName => $alterSql) {
            if (!$this->db->query("SHOW COLUMNS FROM bookings LIKE '{$cName}'")->fetch()) {
                $this->db->exec($alterSql);
            }
        }
        $checked = true;
    }

    // Lấy thông tin hạng thành viên (Normal / VIP / Platinum) & điểm M-Point trong năm hiện tại
    public function getUserLoyaltySummary($userId) {
        $this->ensureTransferColumn();
        $userId = (int)$userId;
        $stmt = $this->db->prepare("
            SELECT COALESCE(SUM(total_price), 0)
            FROM bookings
            WHERE user_id = ?
              AND YEAR(created_at) = YEAR(CURDATE())
              AND status IN ('paid', 'confirmed', 'used')
        ");
        $stmt->execute([$userId]);
        $yearlySpent = (int)$stmt->fetchColumn();

        $pStmt = $this->db->prepare("SELECT COALESCE(m_points, 0) FROM users WHERE id = ?");
        $pStmt->execute([$userId]);
        $mPoints = (int)$pStmt->fetchColumn();

        if ($yearlySpent >= 6000000) {
            $tier = 'Platinum (V-VIP)';
            $nextTier = 'Platinum (V-VIP)';
            $nextTarget = 6000000;
            $ticketRate = 0.10;
            $comboRate = 0.12;
            $vouchers = [
                '4 vé 2D phòng chiếu đặc biệt (IMAX, Gold Class, Couple)',
                '10 vé 2D phòng chiếu tiêu chuẩn',
                '2 phần bắp ngọt size lớn + 8 phần topping/nước thêm',
                '1 bộ quà lưu niệm (Merchandise) phiên bản giới hạn',
            ];
        } elseif ($yearlySpent >= 2500000) {
            $tier = 'VIP';
            $nextTier = 'Platinum (V-VIP)';
            $nextTarget = 6000000;
            $ticketRate = 0.07;
            $comboRate = 0.08;
            $vouchers = [
                '2 vé 2D phòng chiếu đặc biệt (IMAX, Gold Class, Couple)',
                '4 vé 2D phòng chiếu tiêu chuẩn',
                '1 phần bắp ngọt size lớn + 4 phần topping/nước thêm',
            ];
        } else {
            $tier = 'Normal';
            $nextTier = 'VIP';
            $nextTarget = 2500000;
            $ticketRate = 0.05;
            $comboRate = 0.06;
            $vouchers = [
                'Giảm 10% toàn bộ Combo Bắp Nước & Hot Food Menu',
                'Tích lũy 5% M-Point tiền vé & 6% M-Point bắp nước',
            ];
        }

        return [
            'yearly_spent' => $yearlySpent,
            'm_points' => $mPoints,
            'tier' => $tier,
            'next_tier' => $nextTier,
            'next_target' => $nextTarget,
            'ticket_rate' => $ticketRate,
            'combo_rate' => $comboRate,
            'vouchers' => $vouchers,
        ];
    }

    // Tạo đơn chờ thanh toán ngay khi khách vào trang quét mã (hiện luôn ở lịch sử vé & admin)
    public function createPendingBooking($userId, $showtimeId, $seats, $totalPrice, $paymentMethod, $transferContent, $pointsUsed = 0, $discountAmount = 0, $promoNote = null) {
        $this->ensureTransferColumn();
        $bookingCode = 'VE' . date('Ymd') . strtoupper(substr(uniqid(), -4));
        $pointsUsed = max(0, (int)$pointsUsed);
        $discountAmount = max(0, (int)$discountAmount);

        $stmt = $this->db->prepare("
            INSERT INTO bookings (booking_code, user_id, showtime_id, seats, total_price, payment_method, payment_status, status, transfer_content, points_used, discount_amount, promo_note)
            VALUES (?, ?, ?, ?, ?, ?, 'Chờ thanh toán', 'pending', ?, ?, ?, ?)
        ");
        $stmt->execute([$bookingCode, $userId, $showtimeId, $seats, $totalPrice, $paymentMethod, $transferContent, $pointsUsed, $discountAmount, $promoNote]);
        $id = (int)$this->db->lastInsertId();

        if ($pointsUsed > 0) {
            $deduct = $this->db->prepare("UPDATE users SET m_points = GREATEST(0, m_points - ?) WHERE id = ?");
            $deduct->execute([$pointsUsed, (int)$userId]);
        }

        $this->logStatus($id, null, 'pending', 'Khách hàng tạo đơn và mở mã VietQR thanh toán.');
        return $id;
    }

    public function getBookingStatus($bookingId) {
        $stmt = $this->db->prepare("SELECT id, status, payment_status, total_price, user_id FROM bookings WHERE id = ?");
        $stmt->execute([$bookingId]);
        return $stmt->fetch();
    }

    // Xác nhận đã thanh toán (chỉ áp dụng cho đơn đang chờ) & tự động cộng điểm M-Point
    public function markPaid($bookingId, $note = 'Hệ thống ghi nhận chuyển khoản thành công.') {
        $this->ensureTransferColumn();
        $stmt = $this->db->prepare("UPDATE bookings SET status = 'paid', payment_status = 'Đã thanh toán' WHERE id = ? AND status = 'pending'");
        $stmt->execute([$bookingId]);
        if ($stmt->rowCount() > 0) {
            $bStmt = $this->db->prepare("SELECT user_id, total_price, points_earned FROM bookings WHERE id = ?");
            $bStmt->execute([$bookingId]);
            $b = $bStmt->fetch();
            if ($b && (int)$b['points_earned'] === 0 && (int)$b['total_price'] > 0) {
                $loyalty = $this->getUserLoyaltySummary((int)$b['user_id']);
                $eligibleAmount = min((int)$b['total_price'], 2000000);
                $multiplier = ((int)date('w') === 4) ? 2 : 1; // Thứ 5 Siêu Cấp: x2 điểm tích lũy
                $earned = (int)round($eligibleAmount * $loyalty['ticket_rate'] * $multiplier);
                if ($earned > 0) {
                    $this->db->prepare("UPDATE bookings SET points_earned = ? WHERE id = ?")->execute([$earned, $bookingId]);
                    $this->db->prepare("UPDATE users SET m_points = m_points + ? WHERE id = ?")->execute([$earned, (int)$b['user_id']]);
                }
            }
            $this->logStatus($bookingId, 'pending', 'paid', $note);
            return true;
        }
        return false;
    }

    // Đánh dấu chưa thanh toán khi hết 2 phút giữ mã (giải phóng ghế & hoàn lại M-Point nếu có dùng)
    public function markUnpaid($bookingId, $note = 'Hết 2 phút giữ mã, khách hàng chưa thanh toán.') {
        $this->ensureTransferColumn();
        $stmt = $this->db->prepare("UPDATE bookings SET status = 'cancelled', payment_status = 'Chưa thanh toán' WHERE id = ? AND status = 'pending'");
        $stmt->execute([$bookingId]);
        if ($stmt->rowCount() > 0) {
            $bStmt = $this->db->prepare("SELECT user_id, points_used FROM bookings WHERE id = ?");
            $bStmt->execute([$bookingId]);
            $b = $bStmt->fetch();
            if ($b && (int)$b['points_used'] > 0) {
                $this->db->prepare("UPDATE users SET m_points = m_points + ? WHERE id = ?")->execute([(int)$b['points_used'], (int)$b['user_id']]);
            }
            $this->logStatus($bookingId, 'pending', 'cancelled', $note);
            return true;
        }
        return false;
    }

    // Xóa hẳn đơn chờ thanh toán khi khách quay lại chọn ghế khác (không lưu vào lịch sử vé)
    public function deletePendingBooking($bookingId) {
        $this->ensureTransferColumn();
        $bStmt = $this->db->prepare("SELECT user_id, points_used FROM bookings WHERE id = ? AND status = 'pending'");
        $bStmt->execute([$bookingId]);
        $b = $bStmt->fetch();
        if (!$b) {
            return false;
        }
        if ((int)$b['points_used'] > 0) {
            $this->db->prepare("UPDATE users SET m_points = m_points + ? WHERE id = ?")->execute([(int)$b['points_used'], (int)$b['user_id']]);
        }
        try {
            $this->db->prepare("DELETE FROM booking_status_logs WHERE booking_id = ?")->execute([$bookingId]);
        } catch (Throwable $e) {
            // Bỏ qua nếu bảng log không tồn tại
        }
        $del = $this->db->prepare("DELETE FROM bookings WHERE id = ? AND status = 'pending'");
        $del->execute([$bookingId]);
        return $del->rowCount() > 0;
    }

    // Đảm bảo bảng combo_orders tồn tại để lưu lịch sử đặt đồ ăn / bắp nước
    public function ensureComboOrdersTable() {
        static $checked = false;
        if ($checked) {
            return;
        }
        $this->db->exec("
            CREATE TABLE IF NOT EXISTS combo_orders (
                id INT AUTO_INCREMENT PRIMARY KEY,
                order_code VARCHAR(32) NOT NULL,
                user_id INT NOT NULL,
                cinema_name VARCHAR(255) NOT NULL,
                combos_text TEXT NOT NULL,
                discount_amount INT NOT NULL DEFAULT 0,
                total_price INT NOT NULL DEFAULT 0,
                transfer_content VARCHAR(100) NULL,
                payment_status VARCHAR(50) NOT NULL DEFAULT 'Chờ thanh toán',
                status VARCHAR(30) NOT NULL DEFAULT 'pending',
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                INDEX idx_combo_user (user_id)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
        ");
        $checked = true;
    }

    public function createPendingComboOrder($userId, $cinemaName, $combosText, $discountAmount, $totalPrice, $transferContent) {
        $this->ensureComboOrdersTable();
        $code = 'CB' . date('Ymd') . strtoupper(substr(uniqid(), -4));
        $stmt = $this->db->prepare("
            INSERT INTO combo_orders (order_code, user_id, cinema_name, combos_text, discount_amount, total_price, transfer_content, payment_status, status)
            VALUES (?, ?, ?, ?, ?, ?, ?, 'Chờ thanh toán', 'pending')
        ");
        $stmt->execute([$code, (int)$userId, $cinemaName, $combosText, (int)$discountAmount, (int)$totalPrice, $transferContent]);
        return (int)$this->db->lastInsertId();
    }

    public function getComboOrderStatus($orderId) {
        $this->ensureComboOrdersTable();
        $stmt = $this->db->prepare("SELECT id, status, payment_status, total_price, user_id FROM combo_orders WHERE id = ?");
        $stmt->execute([(int)$orderId]);
        return $stmt->fetch();
    }

    public function markComboPaid($orderId) {
        $this->ensureComboOrdersTable();
        $stmt = $this->db->prepare("UPDATE combo_orders SET status = 'paid', payment_status = 'Đã thanh toán' WHERE id = ? AND status = 'pending'");
        $stmt->execute([(int)$orderId]);
        if ($stmt->rowCount() > 0) {
            $row = $this->getComboOrderStatus($orderId);
            if ($row && (int)$row['total_price'] > 0) {
                $loyalty = $this->getUserLoyaltySummary((int)$row['user_id']);
                $multiplier = ((int)date('w') === 4) ? 2 : 1; // Thứ 5 Siêu Cấp: x2 điểm tích lũy
                $earned = (int)round(min((int)$row['total_price'], 2000000) * $loyalty['combo_rate'] * $multiplier);
                if ($earned > 0) {
                    $this->db->prepare("UPDATE users SET m_points = m_points + ? WHERE id = ?")->execute([$earned, (int)$row['user_id']]);
                }
            }
            return true;
        }
        return false;
    }

    public function markComboUnpaid($orderId) {
        $this->ensureComboOrdersTable();
        $stmt = $this->db->prepare("UPDATE combo_orders SET status = 'cancelled', payment_status = 'Chưa thanh toán' WHERE id = ? AND status = 'pending'");
        $stmt->execute([(int)$orderId]);
        return $stmt->rowCount() > 0;
    }

    public function deletePendingComboOrder($orderId) {
        $this->ensureComboOrdersTable();
        $stmt = $this->db->prepare("DELETE FROM combo_orders WHERE id = ? AND status = 'pending'");
        $stmt->execute([(int)$orderId]);
        return $stmt->rowCount() > 0;
    }

    public function getComboOrdersByUser($userId) {
        $this->ensureComboOrdersTable();
        $stmt = $this->db->prepare("SELECT * FROM combo_orders WHERE user_id = ? ORDER BY created_at DESC");
        $stmt->execute([(int)$userId]);
        return $stmt->fetchAll();
    }

    // Tìm đơn chờ thanh toán khớp nội dung chuyển khoản & số tiền (dùng cho webhook ngân hàng)
    public function findPendingByTransfer($bankContent, $amount) {
        $this->ensureTransferColumn();
        $normalized = strtoupper(preg_replace('/[^A-Za-z0-9]/', '', (string)$bankContent));
        $rows = $this->db->query("SELECT id, total_price, transfer_content FROM bookings WHERE status = 'pending' AND transfer_content IS NOT NULL ORDER BY id DESC")->fetchAll();
        foreach ($rows as $r) {
            $code = strtoupper(preg_replace('/[^A-Za-z0-9]/', '', $r['transfer_content']));
            if ($code !== '' && strpos($normalized, $code) !== false && (int)$amount >= (int)$r['total_price']) {
                return (int)$r['id'];
            }
        }
        return 0;
    }

    private function logStatus($bookingId, $oldStatus, $newStatus, $note) {
        try {
            $stmt = $this->db->prepare("INSERT INTO booking_status_logs (booking_id, old_status, new_status, note, changed_by) VALUES (?, ?, ?, ?, NULL)");
            $stmt->execute([$bookingId, $oldStatus, $newStatus, $note]);
        } catch (Throwable $e) {
            // Bỏ qua nếu bảng log chưa tồn tại
        }
    }
}

