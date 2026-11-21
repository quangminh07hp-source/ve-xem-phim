<?php
session_start();

// Nhúng kết nối Database, Models và Controllers theo chuẩn MVC
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/services/MailService.php';

require_once __DIR__ . '/models/MovieModel.php';
require_once __DIR__ . '/models/UserModel.php';
require_once __DIR__ . '/models/BookingModel.php';
require_once __DIR__ . '/models/ReviewModel.php';
require_once __DIR__ . '/models/PromotionModel.php';

require_once __DIR__ . '/controllers/MovieController.php';
require_once __DIR__ . '/controllers/AuthController.php';
require_once __DIR__ . '/controllers/BookingController.php';
require_once __DIR__ . '/controllers/ReviewController.php';
require_once __DIR__ . '/controllers/PromotionController.php';

// Điều hướng (Router) dựa trên tham số ?action=...
$action = $_GET['action'] ?? 'home';

$movieController = new MovieController();
$authController = new AuthController();
$bookingController = new BookingController();
$reviewController = new ReviewController();
$promotionController = new PromotionController();

switch ($action) {
    case 'home':
        $movieController->index();
        break;

    case 'detail':
        $movieController->detail();
        break;

    case 'about':
        $movieController->about();
        break;

    case 'terms':
        $movieController->terms();
        break;

    case 'rules':
        $movieController->rules();
        break;

    case 'privacy':
        $movieController->privacy();
        break;

    case 'feedback':
        $movieController->feedback();
        break;

    case 'faq':
        $movieController->faq();
        break;

    case 'combos':
        $movieController->combos();
        break;

    case 'chatbot_ask':
        $movieController->chatbotAsk();
        break;

    case 'login':
        $authController->login();
        break;

    case 'google_login':
        $authController->googleLogin();
        break;

    case 'google_callback':
        $authController->googleCallback();
        break;

    case 'google_verify_otp':
        $authController->googleVerifyOtp();
        break;

    case 'register':
        $authController->register();
        break;

    case 'forgot_password':
        $authController->forgotPassword();
        break;

    case 'resend_forgot_otp':
        $authController->resendForgotOtp();
        break;

    case 'verify_register_otp':
        $authController->verifyRegisterOtp();
        break;

    case 'resend_register_otp':
        $authController->resendRegisterOtp();
        break;

    case 'cancel_register':
        $authController->cancelRegister();
        break;

    case 'register':
        $authController->register();
        break;

    case 'forgot_password':
        $authController->forgotPassword();
        break;

    case 'resend_forgot_otp':
        $authController->resendForgotOtp();
        break;

    case 'logout':
        $authController->logout();
        break;

    case 'seats':
        $bookingController->selectSeats();
        break;

    case 'food':
        $bookingController->food();
        break;

    case 'checkout':
        $bookingController->checkout();
        break;

    case 'combo_checkout':
        $bookingController->comboCheckout();
        break;

    case 'combo_history':
        $bookingController->comboHistory();
        break;

    case 'combo_payment_status':
        $bookingController->comboPaymentStatus();
        break;

    case 'combo_payment_cancel':
        $bookingController->comboPaymentCancel();
        break;

    case 'process_payment':
        $bookingController->processPayment();
        break;

    case 'success':
        $bookingController->success();
        break;

    case 'history':
        $bookingController->history();
        break;

    case 'reviews':
        $reviewController->index();
        break;

    case 'review_detail':
        $reviewController->detail();
        break;

    case 'review_like':
        $reviewController->like();
        break;

    case 'promotions':
        $promotionController->index();
        break;

    case 'promotion_detail':
        $promotionController->detail();
        break;

    case 'membership':
        $authController->membership();
        break;

    case 'profile':
        $authController->profile();
        break;

    case 'send_email_change_otp':
        $authController->sendEmailChangeOtp();
        break;

    case 'verify_email_change_otp':
        $authController->verifyEmailChangeOtp();
        break;

    case 'change_password_ajax':
        $authController->changePasswordAjax();
        break;

    case 'quick_booking':
        $bookingController->quickBooking();
        break;

    case 'quick_booking_showtimes':
        $bookingController->quickBookingShowtimes();
        break;

    case 'payment_status':
        $bookingController->paymentStatus();
        break;

    case 'payment_cancel':
        $bookingController->paymentCancel();
        break;

    case 'payment_confirm_now':
        $bookingController->paymentConfirmNow();
        break;

    case 'payment_webhook':
        $bookingController->paymentWebhook();
        break;

    default:
        $movieController->index();
        break;
}

