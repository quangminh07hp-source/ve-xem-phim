<?php
class AuthController {
    private $userModel;
    private $movieModel;

    public function __construct() {
        $this->userModel = new UserModel();
        $this->movieModel = new MovieModel();
    }

    // Đăng nhập tài khoản trực tiếp bằng Email & Mật khẩu
    public function login() {
        if (isset($_SESSION['user'])) {
            if (!empty($_SESSION['user']['role_id']) && (int)$_SESSION['user']['role_id'] !== 4) {
                $_SESSION['admin_id'] = (int)$_SESSION['user']['id'];
                header("Location: admin/index.php");
                exit;
            }
            header("Location: index.php");
            exit;
        }

        $error = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';

            $user = $this->userModel->login($email, $password);
            if ($user) {
                if (isset($user['status']) && $user['status'] !== 'active') {
                    $error = 'Tài khoản của bạn đã bị khóa. Vui lòng liên hệ quản trị viên!';
                } else {
                    unset($user['password']);
                    $_SESSION['user'] = $user;

                    // Nếu là tài khoản Admin (admin@gmail.com hoặc role_id != 4) -> chuyển THẲNG sang trang Admin
                    if ((!empty($user['role_id']) && (int)$user['role_id'] !== 4) || $user['email'] === 'admin@gmail.com') {
                        $_SESSION['admin_id'] = (int)$user['id'];
                        Database::getConnection()->prepare("UPDATE users SET last_login = NOW() WHERE id = ?")->execute([$user['id']]);
                        header("Location: admin/index.php");
                        exit;
                    }

                    // Nếu trước đó người dùng đang chọn suất chiếu dở thì chuyển hướng lại trang chọn ghế
                    if (!empty($_SESSION['redirect_after_login'])) {
                        $redirect = $_SESSION['redirect_after_login'];
                        unset($_SESSION['redirect_after_login']);
                        header("Location: " . $redirect);
                        exit;
                    }

                    header("Location: index.php");
                    exit;
                }
            } else {
                $error = 'Email hoặc mật khẩu không chính xác!';
            }
        }

        $genres = $this->movieModel->getGenres();
        require __DIR__ . '/../views/layout/header.php';
        require __DIR__ . '/../views/auth/login.php';
        require __DIR__ . '/../views/layout/footer.php';
    }

    // Bước 1: Người dùng nhập thông tin và nhấn Đăng Ký -> Kiểm tra trùng Email/SĐT & Gửi mã OTP 6 chữ số về Email
    public function register() {
        if (isset($_SESSION['user'])) {
            header("Location: index.php");
            exit;
        }

        $error = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $fullname = trim($_POST['fullname'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $phone = trim($_POST['phone'] ?? '');
            $password = $_POST['password'] ?? '';
            $confirm = $_POST['confirm_password'] ?? '';

            if ($fullname === '' || $email === '' || $phone === '' || $password === '') {
                $error = 'Vui lòng điền đầy đủ thông tin!';
            } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $error = 'Địa chỉ email không hợp lệ!';
            } elseif ($this->userModel->findByEmail($email)) {
                $error = 'Email này đã được đăng ký!';
            } elseif ($this->userModel->findByPhone($phone)) {
                $error = 'Số điện thoại này đã được người dùng khác đăng ký!';
            } elseif ($password !== $confirm) {
                $error = 'Mật khẩu xác nhận không khớp!';
            } elseif (strlen($password) < 6) {
                $error = 'Mật khẩu phải có ít nhất 6 ký tự!';
            } else {
                // Tạo mã xác thực OTP ngẫu nhiên gồm 6 chữ số
                $otp = sprintf("%06d", random_int(100000, 999999));

                // Lưu thông tin đăng ký chờ xác thực vào Session (hiệu lực 60 giây)
                $_SESSION['pending_register'] = [
                    'fullname'   => $fullname,
                    'email'      => $email,
                    'phone'      => $phone,
                    'password'   => $password,
                    'otp'        => $otp,
                    'expires_at' => time() + 60, // 60 giây
                    'created_at' => time()
                ];

                // Chuyển hướng sang trang OTP ngay lập tức (không bắt trình duyệt chờ gửi mail)
                $this->redirectAndSendEmailAsync('index.php?action=verify_register_otp', $email, $fullname, $otp);
            }
        }

        $genres = $this->movieModel->getGenres();
        require __DIR__ . '/../views/layout/header.php';
        require __DIR__ . '/../views/auth/register.php';
        require __DIR__ . '/../views/layout/footer.php';
    }

    // Bước 2: Trang nhập mã OTP 6 chữ số và kiểm tra xác thực
    public function verifyRegisterOtp() {
        if (isset($_SESSION['user'])) {
            header("Location: index.php");
            exit;
        }

        if (empty($_SESSION['pending_register'])) {
            header("Location: index.php?action=register");
            exit;
        }

        $error = '';
        if (!empty($_SESSION['otp_resend_error'])) {
            $error = $_SESSION['otp_resend_error'];
            unset($_SESSION['otp_resend_error']);
        }

        $pending = $_SESSION['pending_register'];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $inputOtp = preg_replace('/\D/', '', trim($_POST['otp'] ?? ''));

            if ($inputOtp === '' || strlen($inputOtp) !== 6) {
                $error = 'Vui lòng nhập đầy đủ mã OTP gồm 6 chữ số!';
            } elseif (time() > $pending['expires_at']) {
                $error = 'Mã OTP đã hết hạn sau 60 giây. Vui lòng bấm "Gửi lại mã" để nhận mã mới!';
            } elseif ($inputOtp !== $pending['otp']) {
                $error = 'Mã OTP không chính xác! Vui lòng kiểm tra lại hộp thư email.';
            } elseif ($this->userModel->findByEmail($pending['email'])) {
                $error = 'Email này đã được đăng ký!';
            } elseif ($this->userModel->findByPhone($pending['phone'])) {
                $error = 'Số điện thoại này đã được người dùng khác đăng ký!';
            } else {
                // Đúng mã OTP và còn hạn -> Lưu tài khoản vào CSDL và đăng nhập
                $userId = $this->userModel->register(
                    $pending['fullname'],
                    $pending['email'],
                    $pending['phone'],
                    $pending['password']
                );

                $_SESSION['user'] = [
                    'id'       => $userId,
                    'fullname' => $pending['fullname'],
                    'email'    => $pending['email'],
                    'phone'    => $pending['phone']
                ];

                unset($_SESSION['pending_register']);

                if (!empty($_SESSION['redirect_after_login'])) {
                    $redirect = $_SESSION['redirect_after_login'];
                    unset($_SESSION['redirect_after_login']);
                    header("Location: " . $redirect);
                    exit;
                }

                header("Location: index.php");
                exit;
            }
        }

        $remainingTime = max(0, $pending['expires_at'] - time());

        $genres = $this->movieModel->getGenres();
        require __DIR__ . '/../views/layout/header.php';
        require __DIR__ . '/../views/auth/verify_register_otp.php';
        require __DIR__ . '/../views/layout/footer.php';
    }

    // Yêu cầu gửi lại mã OTP mới qua Email (chỉ khả dụng khi mã cũ đã hết hạn sau 60s)
    public function resendRegisterOtp() {
        if (isset($_SESSION['user'])) {
            header("Location: index.php");
            exit;
        }

        if (empty($_SESSION['pending_register'])) {
            header("Location: index.php?action=register");
            exit;
        }

        // Chỉ cho phép gửi lại khi mã cũ đã hết hạn 60s
        if (time() < $_SESSION['pending_register']['expires_at']) {
            header("Location: index.php?action=verify_register_otp");
            exit;
        }

        $newOtp = sprintf("%06d", random_int(100000, 999999));
        $_SESSION['pending_register']['otp'] = $newOtp;
        $_SESSION['pending_register']['expires_at'] = time() + 60;
        $_SESSION['pending_register']['created_at'] = time();

        $email = $_SESSION['pending_register']['email'];
        $fullname = $_SESSION['pending_register']['fullname'];

        $this->redirectAndSendEmailAsync('index.php?action=verify_register_otp', $email, $fullname, $newOtp);
    }

    // Chuyển hướng trình duyệt tức thì (< 50ms) rồi gửi Email ngầm phía sau
    private function redirectAndSendEmailAsync($url, $email, $fullname, $otp) {
        session_write_close();
        ignore_user_abort(true);

        if (!headers_sent()) {
            header("Location: " . $url);
            header("Connection: close");
            header("Content-Encoding: none");
            header("Content-Length: 0");
        }

        while (ob_get_level() > 0) {
            @ob_end_flush();
        }
        flush();

        if (function_exists('fastcgi_finish_request')) {
            fastcgi_finish_request();
        }

        $mailer = new MailService();
        $mailer->sendOtpEmail($email, $fullname, $otp);
        exit;
    }

    // Hủy đăng ký và quay lại form
    public function cancelRegister() {
        unset($_SESSION['pending_register']);
        unset($_SESSION['otp_resend_error']);
        header("Location: index.php?action=register");
        exit;
    }

    // Đăng xuất
    public function logout() {
        unset($_SESSION['user']);
        session_destroy();
        header("Location: index.php");
        exit;
    }
}
