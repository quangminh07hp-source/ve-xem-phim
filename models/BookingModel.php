<?php
class BookingModel {
    private $db;

    public function __construct() {
        $this->db = Database::getConnection();
        $this->ensureSchema();
    }

    // Danh sách 11 món Combo Bắp Nước & Hot Food dùng chung
    public static function getConcessionItems(): array {
        return [
            ['id' => 'solo',            'name' => 'Combo Solo MOFLIX',           'price' => 89000,  'image' => 'assets/combos/solo.jpg'],
            ['id' => 'couple',          'name' => 'Combo Couple Sweet',          'price' => 119000, 'image' => 'assets/combos/couple.jpg'],
            ['id' => 'triple',          'name' => 'Combo Triple Friends',        'price' => 189000, 'image' => 'assets/combos/triple.jpg'],
            ['id' => 'popcorn_caramel', 'name' => 'Bắp Rang Bơ Caramel (L)',     'price' => 59000,  'image' => 'assets/combos/popcorn_caramel.jpg'],
            ['id' => 'popcorn_cheese',  'name' => 'Bắp Phô Mai Cheddar (L)',     'price' => 65000,  'image' => 'assets/combos/popcorn_cheese.jpg'],
            ['id' => 'soft_drink',      'name' => 'Nước Ngọt Tươi Cỡ Lớn (32oz)','price' => 39000,  'image' => 'assets/combos/soft_drink.jpg'],
            ['id' => 'peach_tea',       'name' => 'Trà Đào Cam Sả MOFLIX',       'price' => 49000,  'image' => 'assets/combos/peach_tea.jpg'],
            ['id' => 'grilled_sausage', 'name' => 'Xúc Xích Nướng',              'price' => 35000,  'image' => 'assets/combos/grilled_sausage.jpg'],
            ['id' => 'french_fries',    'name' => 'Khoai Tây Chiên',             'price' => 45000,  'image' => 'assets/combos/french_fries.jpg'],
            ['id' => 'fried_chicken',   'name' => 'Gà Rán',                      'price' => 59000,  'image' => 'assets/combos/fried_chicken.jpg'],
            ['id' => 'cheese_sticks',   'name' => 'Phô Mai Que',                 'price' => 49000,  'image' => 'assets/combos/cheese_sticks.jpg'],
        ];
    }

    // Tự động kiểm tra và tạo cột / bảng cần thiết nếu chưa có
    private function ensureSchema() {
        static $checked = false;
        if ($checked) return;
        $checked = true;

        $cols = [
            'transfer_content' => "ALTER TABLE bookings ADD COLUMN transfer_content VARCHAR(100) NULL AFTER payment_status",
            'points_used'      => "ALTER TABLE bookings ADD COLUMN points_used INT NOT NULL DEFAULT 0",
            'points_earned'    => "ALTER TABLE bookings ADD COLUMN points_earned INT NOT NULL DEFAULT 0",
            'discount_amount'  => "ALTER TABLE bookings ADD COLUMN discount_amount INT NOT NULL DEFAULT 0",
            'promo_note'       => "ALTER TABLE bookings ADD COLUMN promo_note VARCHAR(255) NULL",
        ];
        foreach ($cols as $col => $sql) {
            if (!$this->db->query("SHOW COLUMNS FROM bookings LIKE '{$col}'")->fetch()) {
                $this->db->exec($sql);
            }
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
    }

    // Hủy các đơn chờ quá hạn 2 phút giữ ghế
    public function expireOverduePendingBookings() {
        static $expiredChecked = false;
        if ($expiredChecked) return;
        $expiredChecked = true;

        $stmt = $this->db->query("SELECT id FROM bookings WHERE status = 'pending' AND created_at < DATE_SUB(NOW(), INTERVAL 120 SECOND)");
        foreach ($stmt ? $stmt->fetchAll() : [] as $row) {
            $this->markUnpaid((int)$row['id'], 'Hết 2 phút giữ mã, khách hàng chưa thanh toán.');
        }
    }

    // Lấy danh sách ghế đã được đặt hoặc đang giữ của 1 suất chiếu
    public function getBookedSeats($showtimeId) {
        $this->expireOverduePendingBookings();
        $stmt = $this->db->prepare("SELECT seats FROM bookings WHERE showtime_id = ? AND status NOT IN ('cancelled', 'refunded')");
        $stmt->execute([$showtimeId]);

        $booked = [];
        foreach ($stmt->fetchAll() as $row) {
            foreach (explode(',', $row['seats']) as $s) {
                if (($s = trim($s)) !== '') $booked[] = $s;
            }
        }
        return array_unique($booked);
    }

    // Lấy chi tiết 1 vé theo ID
    public function getBookingById($bookingId, $userId) {
        $this->expireOverduePendingBookings();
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

    // Lịch sử đặt vé của người dùng
    public function getBookingsByUser($userId) {
        $this->expireOverduePendingBookings();
        $stmt = $this->db->prepare("
            SELECT b.*, s.room_name, s.show_date, s.show_time,
                   m.title AS movie_title, m.poster, c.name AS cinema_name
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

    // Thông tin tổng chi tiêu cơ bản
    public function getUserLoyaltySummary($userId) {
        return [
            'yearly_spent' => 0,
            'm_points'     => 0,
            'tier'         => 'Normal',
            'ticket_rate'  => 0,
            'combo_rate'   => 0,
            'vouchers'     => [],
        ];
    }

    // Tạo đơn đặt vé trạng thái chờ thanh toán (pending)
    public function createPendingBooking($userId, $showtimeId, $seats, $totalPrice, $paymentMethod, $transferContent, $pointsUsed = 0, $discountAmount = 0, $promoNote = null) {
        $code = 'VE' . date('Ymd') . strtoupper(substr(uniqid(), -4));
        $stmt = $this->db->prepare("
            INSERT INTO bookings (booking_code, user_id, showtime_id, seats, total_price, payment_method, payment_status, status, transfer_content, points_used, discount_amount, promo_note)
            VALUES (?, ?, ?, ?, ?, ?, 'Chờ thanh toán', 'pending', ?, ?, ?, ?)
        ");
        $stmt->execute([$code, $userId, $showtimeId, $seats, $totalPrice, $paymentMethod, $transferContent, (int)$pointsUsed, (int)$discountAmount, $promoNote]);
        $id = (int)$this->db->lastInsertId();
        $this->logStatus($id, null, 'pending', 'Khách hàng tạo đơn và mở mã VietQR thanh toán.');
        return $id;
    }

    public function getBookingStatus($bookingId) {
        $this->expireOverduePendingBookings();
        $stmt = $this->db->prepare("SELECT id, status, payment_status, total_price, user_id, created_at FROM bookings WHERE id = ?");
        $stmt->execute([$bookingId]);
        return $stmt->fetch();
    }

    public function markPaid($bookingId, $note = 'Hệ thống ghi nhận chuyển khoản thành công.') {
        $stmt = $this->db->prepare("UPDATE bookings SET status = 'paid', payment_status = 'Đã thanh toán' WHERE id = ? AND status = 'pending'");
        $stmt->execute([$bookingId]);
        if ($stmt->rowCount() > 0) {
            $this->logStatus($bookingId, 'pending', 'paid', $note);
            return true;
        }
        return false;
    }

    public function markUnpaid($bookingId, $note = 'Hết 2 phút giữ mã, khách hàng chưa thanh toán.') {
        $stmt = $this->db->prepare("UPDATE bookings SET status = 'cancelled', payment_status = 'Chưa thanh toán' WHERE id = ? AND status = 'pending'");
        $stmt->execute([$bookingId]);
        if ($stmt->rowCount() > 0) {
            $this->logStatus($bookingId, 'pending', 'cancelled', $note);
            return true;
        }
        return false;
    }

    public function deletePendingBooking($bookingId) {
        try {
            $this->db->prepare("DELETE FROM booking_status_logs WHERE booking_id = ?")->execute([$bookingId]);
        } catch (Throwable $e) {}
        $del = $this->db->prepare("DELETE FROM bookings WHERE id = ? AND status = 'pending'");
        $del->execute([$bookingId]);
        return $del->rowCount() > 0;
    }

    // Các hàm xử lý đơn đặt Combo Bắp Nước riêng
    public function createPendingComboOrder($userId, $cinemaName, $combosText, $discountAmount, $totalPrice, $transferContent) {
        $code = 'CB' . date('Ymd') . strtoupper(substr(uniqid(), -4));
        $stmt = $this->db->prepare("
            INSERT INTO combo_orders (order_code, user_id, cinema_name, combos_text, discount_amount, total_price, transfer_content, payment_status, status)
            VALUES (?, ?, ?, ?, ?, ?, ?, 'Chờ thanh toán', 'pending')
        ");
        $stmt->execute([$code, (int)$userId, $cinemaName, $combosText, (int)$discountAmount, (int)$totalPrice, $transferContent]);
        return (int)$this->db->lastInsertId();
    }

    public function getComboOrderStatus($orderId) {
        $stmt = $this->db->prepare("SELECT id, status, payment_status, total_price, user_id FROM combo_orders WHERE id = ?");
        $stmt->execute([(int)$orderId]);
        return $stmt->fetch();
    }

    public function markComboPaid($orderId) {
        $stmt = $this->db->prepare("UPDATE combo_orders SET status = 'paid', payment_status = 'Đã thanh toán' WHERE id = ? AND status = 'pending'");
        $stmt->execute([(int)$orderId]);
        return $stmt->rowCount() > 0;
    }

    public function markComboUnpaid($orderId) {
        $stmt = $this->db->prepare("UPDATE combo_orders SET status = 'cancelled', payment_status = 'Chưa thanh toán' WHERE id = ? AND status = 'pending'");
        $stmt->execute([(int)$orderId]);
        return $stmt->rowCount() > 0;
    }

    public function deletePendingComboOrder($orderId) {
        $stmt = $this->db->prepare("DELETE FROM combo_orders WHERE id = ? AND status = 'pending'");
        $stmt->execute([(int)$orderId]);
        return $stmt->rowCount() > 0;
    }

    public function getComboOrdersByUser($userId) {
        $stmt = $this->db->prepare("SELECT * FROM combo_orders WHERE user_id = ? ORDER BY created_at DESC");
        $stmt->execute([(int)$userId]);
        return $stmt->fetchAll();
    }

    // Tìm đơn chờ thanh toán khớp nội dung chuyển khoản & số tiền (cho Webhook ngân hàng)
    public function findPendingByTransfer($bankContent, $amount) {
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
        } catch (Throwable $e) {}
    }
}
