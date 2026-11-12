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

        $showtimeId = isset($_GET['showtime_id']) ? (int)$_GET['showtime_id'] : 0;
        $showtime = $this->movieModel->getShowtimeDetail($showtimeId);
        if (!$showtime) {
            header("Location: index.php");
            exit;
        }

        $bookedSeats = $this->bookingModel->getBookedSeats($showtimeId);
        $genres = $this->movieModel->getGenres();

        require __DIR__ . '/../views/layout/header.php';
        require __DIR__ . '/../views/booking/seats.php';
        require __DIR__ . '/../views/layout/footer.php';
    }

    // 2. Trang Thanh toán online (Chuyển từ bước chọn ghế sang hoặc vào lại/tải lại)
    public function checkout() {
        $this->requireLogin();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $showtimeId = (int)($_POST['showtime_id'] ?? 0);
            $selectedSeats = $_POST['seats'] ?? [];

            if (empty($selectedSeats) || !is_array($selectedSeats)) {
                header("Location: index.php?action=seats&showtime_id=" . $showtimeId . "&error=empty");
                exit;
            }

            $showtime = $this->movieModel->getShowtimeDetail($showtimeId);
            if (!$showtime) {
                header("Location: index.php");
                exit;
            }

            // Kiểm tra lại xem ghế có vừa bị người khác đặt không
            $bookedSeats = $this->bookingModel->getBookedSeats($showtimeId);
            foreach ($selectedSeats as $seat) {
                if (in_array($seat, $bookedSeats)) {
                    header("Location: index.php?action=seats&showtime_id=" . $showtimeId . "&error=taken");
                    exit;
                }
            }

            // Tính tổng tiền (Ghế hàng D, E là ghế VIP cộng thêm 15.000đ/ghế)
            $totalPrice = 0;
            foreach ($selectedSeats as $seat) {
                $rowLetter = substr($seat, 0, 1);
                $seatPrice = $showtime['price'] + (in_array($rowLetter, ['D', 'E']) ? 15000 : 0);
                $totalPrice += $seatPrice;
            }

            $seatsString = implode(', ', $selectedSeats);

            // Lưu tạm vào session để xác nhận thanh toán online
            $_SESSION['pending_booking'] = [
                'showtime_id' => $showtimeId,
                'seats' => $seatsString,
                'seat_count' => count($selectedSeats),
                'total_price' => $totalPrice
            ];
        } else {
            // Trường hợp người dùng tải lại trang hoặc thoát ra vào lại checkout
            if (empty($_SESSION['pending_booking'])) {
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
        }

        // Tạo ký tự chữ cái bất kỳ (A-Z) và ĐẢM BẢO KHÁC với ký tự lần trước mỗi khi vào lại hoặc load lại
        $letters = range('A', 'Z');
        $lastLetter = $_SESSION['last_qr_suffix'] ?? '';
        $availableLetters = array_values(array_filter($letters, function($ch) use ($lastLetter) {
            return $ch !== $lastLetter;
        }));
        $randomLetter = $availableLetters[array_rand($availableLetters)];
        $_SESSION['last_qr_suffix'] = $randomLetter;

        // Lấy số điện thoại của người dùng đăng nhập
        $userPhone = preg_replace('/[^0-9]/', '', $_SESSION['user']['phone'] ?? '');
        if (empty($userPhone)) {
            $userPhone = '0395415514';
        }

        // Nội dung CK: VEPHIM SĐT và một chữ bất kỳ (thay đổi mỗi lần vào lại trang)
        $transferContent = 'VEPHIM ' . $userPhone . ' ' . $randomLetter;
        $_SESSION['pending_booking']['transfer_content'] = $transferContent;
        $_SESSION['pending_booking']['qr_suffix'] = $randomLetter;

        $genres = $this->movieModel->getGenres();
        require __DIR__ . '/../views/layout/header.php';
        require __DIR__ . '/../views/booking/checkout.php';
        require __DIR__ . '/../views/layout/footer.php';
    }

    // 3. Xử lý xác nhận Thanh toán online & Tạo vé
    public function processPayment() {
        $this->requireLogin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || empty($_SESSION['pending_booking'])) {
            header("Location: index.php");
            exit;
        }

        $pending = $_SESSION['pending_booking'];
        $paymentMethod = $_POST['payment_method'] ?? 'VietQR (Chuyển khoản ngân hàng)';

        $bookingId = $this->bookingModel->createBooking(
            $_SESSION['user']['id'],
            $pending['showtime_id'],
            $pending['seats'],
            $pending['total_price'],
            $paymentMethod
        );

        unset($_SESSION['pending_booking']);
        unset($_SESSION['last_qr_suffix']);
        header("Location: index.php?action=success&id=" . $bookingId);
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
}

