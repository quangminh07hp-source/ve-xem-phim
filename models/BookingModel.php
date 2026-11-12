<?php
class BookingModel {
    private $db;

    public function __construct() {
        $this->db = Database::getConnection();
    }

    // Lấy mảng các ghế đã được đặt của 1 suất chiếu
    public function getBookedSeats($showtimeId) {
        $stmt = $this->db->prepare("SELECT seats FROM bookings WHERE showtime_id = ?");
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
}

