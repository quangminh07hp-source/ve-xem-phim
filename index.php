<?php
session_start();

// Nhúng kết nối Database, Dịch vụ gửi mail, Models và Controllers theo chuẩn MVC
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/services/MailService.php';

require_once __DIR__ . '/models/MovieModel.php';
require_once __DIR__ . '/models/UserModel.php';
require_once __DIR__ . '/models/BookingModel.php';
require_once __DIR__ . '/models/ReviewModel.php';

require_once __DIR__ . '/controllers/MovieController.php';
require_once __DIR__ . '/controllers/AuthController.php';
require_once __DIR__ . '/controllers/BookingController.php';
require_once __DIR__ . '/controllers/ReviewController.php';

$action = $_GET['action'] ?? 'home';

$movieController   = new MovieController();
$authController    = new AuthController();
$bookingController = new BookingController();
$reviewController  = new ReviewController();

// Bảng điều hướng (Router) ánh xạ tham số ?action=... tới hàm tương ứng
$routes = [
    // 1. Trang phim, thông tin tĩnh & Chatbot AI
    'home'                    => [$movieController, 'index'],
    'detail'                  => [$movieController, 'detail'],
    'about'                   => [$movieController, 'about'],
    'terms'                   => [$movieController, 'terms'],
    'rules'                   => [$movieController, 'rules'],
    'privacy'                 => [$movieController, 'privacy'],
    'feedback'                => [$movieController, 'feedback'],
    'faq'                     => [$movieController, 'faq'],
    'combos'                  => [$movieController, 'combos'],
    'chatbot_ask'             => [$movieController, 'chatbotAsk'],

    // 2. Tài khoản, Đăng nhập, Đăng ký OTP & Hồ sơ cá nhân
    'login'                   => [$authController, 'login'],
    'google_login'            => [$authController, 'googleLogin'],
    'google_callback'         => [$authController, 'googleCallback'],
    'google_verify_otp'       => [$authController, 'googleVerifyOtp'],
    'register'                => [$authController, 'register'],
    'verify_register_otp'     => [$authController, 'verifyRegisterOtp'],
    'resend_register_otp'     => [$authController, 'resendRegisterOtp'],
    'cancel_register'         => [$authController, 'cancelRegister'],
    'forgot_password'         => [$authController, 'forgotPassword'],
    'resend_forgot_otp'       => [$authController, 'resendForgotOtp'],
    'logout'                  => [$authController, 'logout'],
    'profile'                 => [$authController, 'profile'],
    'send_email_change_otp'   => [$authController, 'sendEmailChangeOtp'],
    'verify_email_change_otp' => [$authController, 'verifyEmailChangeOtp'],
    'change_password_ajax'    => [$authController, 'changePasswordAjax'],

    // 3. Đặt vé xem phim, Chọn ghế, Đồ ăn & Thanh toán VietQR
    'seats'                   => [$bookingController, 'selectSeats'],
    'food'                    => [$bookingController, 'food'],
    'checkout'                => [$bookingController, 'checkout'],
    'combo_checkout'          => [$bookingController, 'comboCheckout'],
    'combo_history'           => [$bookingController, 'comboHistory'],
    'combo_payment_status'    => [$bookingController, 'comboPaymentStatus'],
    'combo_payment_cancel'    => [$bookingController, 'comboPaymentCancel'],
    'process_payment'         => [$bookingController, 'processPayment'],
    'success'                 => [$bookingController, 'success'],
    'history'                 => [$bookingController, 'history'],
    'quick_booking'           => [$bookingController, 'quickBooking'],
    'quick_booking_showtimes' => [$bookingController, 'quickBookingShowtimes'],
    'payment_status'          => [$bookingController, 'paymentStatus'],
    'payment_cancel'          => [$bookingController, 'paymentCancel'],
    'payment_confirm_now'     => [$bookingController, 'paymentConfirmNow'],
    'payment_webhook'         => [$bookingController, 'paymentWebhook'],

    // 4. Bình luận & Đánh giá phim
    'reviews'                 => [$reviewController, 'index'],
    'review_detail'           => [$reviewController, 'detail'],
    'review_like'             => [$reviewController, 'like'],
];

$handler = $routes[$action] ?? [$movieController, 'index'];
$handler();
