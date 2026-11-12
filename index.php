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

    case 'login':
        $authController->login();
        break;

    case 'register':
        $authController->register();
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

    case 'logout':
        $authController->logout();
        break;

    case 'seats':
        $bookingController->selectSeats();
        break;

    case 'checkout':
        $bookingController->checkout();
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

    case 'promotions':
        $promotionController->index();
        break;

    case 'promotion_detail':
        $promotionController->detail();
        break;

    default:
        $movieController->index();
        break;
}

