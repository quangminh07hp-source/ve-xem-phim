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

                // Lưu thông tin đăng ký chờ xác thực vào Session (hiệu lực 5 phút)
                $_SESSION['pending_register'] = [
                    'fullname'   => $fullname,
                    'email'      => $email,
                    'phone'      => $phone,
                    'password'   => $password,
                    'otp'        => $otp,
                    'expires_at' => time() + 300, // 5 phút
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
                $error = 'Mã OTP đã hết hạn sau 5 phút. Vui lòng bấm "Gửi lại mã" để nhận mã mới!';
            } elseif ((int)($pending['attempts'] ?? 0) >= 5) {
                $_SESSION['pending_register']['expires_at'] = 0;
                $error = 'Bạn đã nhập sai mã OTP quá 5 lần. Mã hiện tại đã bị khóa, vui lòng bấm "Gửi lại mã"!';
            } elseif (!hash_equals((string)$pending['otp'], $inputOtp)) {
                $_SESSION['pending_register']['attempts'] = (int)($pending['attempts'] ?? 0) + 1;
                $left = max(0, 5 - (int)$_SESSION['pending_register']['attempts']);
                $error = $left > 0
                    ? "Mã OTP không chính xác! Bạn còn {$left} lần thử."
                    : 'Bạn đã nhập sai mã OTP quá 5 lần. Vui lòng bấm "Gửi lại mã"!';
                if ($left === 0) {
                    $_SESSION['pending_register']['expires_at'] = 0;
                }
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

        // Chỉ cho phép gửi lại khi mã cũ đã hết hạn 5 phút
        if (time() < $_SESSION['pending_register']['expires_at']) {
            header("Location: index.php?action=verify_register_otp");
            exit;
        }

        $newOtp = sprintf("%06d", random_int(100000, 999999));
        $_SESSION['pending_register']['otp'] = $newOtp;
        $_SESSION['pending_register']['attempts'] = 0;
        $_SESSION['pending_register']['expires_at'] = time() + 300;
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

    // Trang Membership (Hội viên)
    public function membership() {
        $genres = $this->movieModel->getGenres();
        $isLoggedIn = !empty($_SESSION['user']['id']);
        $totalSpent = 0;
        $mPoints = 0;
        $tierName = 'Normal';
        $nextTierName = 'VIP';
        $nextTierTarget = 2500000;
        $ticketRate = 0.05;
        $comboRate = 0.06;
        $vouchers = [];
        $fullName = '';

        if (!$isLoggedIn) {
            $_SESSION['redirect_after_login'] = 'index.php?action=membership';
        } else {
            $user = $_SESSION['user'];
            $fullName = trim($user['full_name'] ?? $user['fullname'] ?? $user['name'] ?? $user['email'] ?? 'KHÁCH HÀNG');
            require_once __DIR__ . '/../models/BookingModel.php';
            $bookingModel = new BookingModel();
            $loyalty = $bookingModel->getUserLoyaltySummary((int)$user['id']);
            $totalSpent = $loyalty['yearly_spent'];
            $mPoints = $loyalty['m_points'];
            $tierName = $loyalty['tier'];
            $nextTierName = $loyalty['next_tier'];
            $nextTierTarget = $loyalty['next_target'];
            $ticketRate = $loyalty['ticket_rate'];
            $comboRate = $loyalty['combo_rate'];
            $vouchers = $loyalty['vouchers'];
        }

        require __DIR__ . '/../views/layout/header.php';
        require __DIR__ . '/../views/auth/membership.php';
        require __DIR__ . '/../views/layout/footer.php';
    }

    // Quên mật khẩu: Bước 1 nhập email gửi mã OTP -> Bước 2 nhập mã + mật khẩu mới + xác nhận
    public function forgotPassword() {
        if (isset($_GET['restart'])) {
            unset($_SESSION['password_reset']);
            header("Location: index.php?action=forgot_password");
            exit;
        }

        $error = '';
        $success = '';
        if (!empty($_GET['sent']) && !empty($_SESSION['password_reset']['email'])) {
            $success = 'Đã gửi mã xác nhận gồm 6 chữ số tới email ' . $_SESSION['password_reset']['email'] . '. Mã có hiệu lực trong 5 phút.';
        }
        $step = !empty($_SESSION['password_reset']) ? 2 : 1;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $mode = $_POST['mode'] ?? 'send_otp';

            if ($mode === 'send_otp') {
                $email = trim($_POST['email'] ?? '');
                if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    $error = 'Vui lòng nhập địa chỉ email hợp lệ!';
                } else {
                    $user = $this->userModel->findByEmail($email);
                    if (!$user) {
                        $error = 'Email này chưa được đăng ký tài khoản!';
                    } else {
                        $otp = sprintf("%06d", random_int(100000, 999999));
                        $fullname = $user['fullname'] ?? 'Khách hàng';
                        $_SESSION['password_reset'] = [
                            'email' => $email,
                            'fullname' => $fullname,
                            'otp' => $otp,
                            'expires_at' => time() + 300, // 5 phút
                        ];
                        $this->redirectAndSendEmailAsync('index.php?action=forgot_password&sent=1', $email, $fullname, $otp);
                    }
                }
            } elseif ($mode === 'reset_password') {
                $pending = $_SESSION['password_reset'] ?? null;
                if (!$pending) {
                    $step = 1;
                    $error = 'Phiên đặt lại mật khẩu đã hết hạn. Vui lòng nhập lại email!';
                } else {
                    $step = 2;
                    $otp = trim($_POST['otp'] ?? '');
                    $newPassword = $_POST['new_password'] ?? '';
                    $confirmPassword = $_POST['confirm_password'] ?? '';

                    if (time() > (int)$pending['expires_at']) {
                        $error = 'Mã xác nhận đã hết hạn (quá 5 phút). Vui lòng bấm "Gửi lại mã"!';
                    } elseif ((int)($pending['attempts'] ?? 0) >= 5) {
                        $_SESSION['password_reset']['expires_at'] = 0;
                        $error = 'Bạn đã nhập sai mã xác nhận quá 5 lần. Vui lòng bấm "Gửi lại mã"!';
                    } elseif (!hash_equals((string)$pending['otp'], $otp)) {
                        $_SESSION['password_reset']['attempts'] = (int)($pending['attempts'] ?? 0) + 1;
                        $left = max(0, 5 - (int)$_SESSION['password_reset']['attempts']);
                        $error = $left > 0
                            ? "Mã xác nhận không chính xác! Bạn còn {$left} lần thử."
                            : 'Bạn đã nhập sai mã xác nhận quá 5 lần. Vui lòng bấm "Gửi lại mã"!';
                        if ($left === 0) {
                            $_SESSION['password_reset']['expires_at'] = 0;
                        }
                    } elseif (strlen($newPassword) < 6) {
                        $error = 'Mật khẩu mới phải có ít nhất 6 ký tự!';
                    } elseif ($newPassword !== $confirmPassword) {
                        $error = 'Mật khẩu xác nhận không khớp!';
                    } else {
                        $this->userModel->updatePasswordByEmail($pending['email'], $newPassword);
                        unset($_SESSION['password_reset']);
                        header("Location: index.php?action=login&reset=success");
                        exit;
                    }
                }
            }
        }

        $remainingTime = !empty($_SESSION['password_reset']['expires_at'])
            ? max(0, (int)$_SESSION['password_reset']['expires_at'] - time())
            : 0;

        $genres = $this->movieModel->getGenres();
        require __DIR__ . '/../views/layout/header.php';
        require __DIR__ . '/../views/auth/forgot_password.php';
        require __DIR__ . '/../views/layout/footer.php';
    }

    // Gửi lại mã OTP quên mật khẩu (chỉ cho phép sau khi hết 5 phút)
    public function resendForgotOtp() {
        $pending = $_SESSION['password_reset'] ?? null;
        if (!$pending) {
            header("Location: index.php?action=forgot_password");
            exit;
        }
        if (time() < (int)$pending['expires_at']) {
            header("Location: index.php?action=forgot_password");
            exit;
        }

        $newOtp = sprintf("%06d", random_int(100000, 999999));
        $_SESSION['password_reset']['otp'] = $newOtp;
        $_SESSION['password_reset']['attempts'] = 0;
        $_SESSION['password_reset']['expires_at'] = time() + 300; // 5 phút cho lần gửi lại tiếp theo

        $this->redirectAndSendEmailAsync(
            'index.php?action=forgot_password&sent=1',
            $pending['email'],
            $pending['fullname'] ?? 'Khách hàng',
            $newOtp
        );
    }

    // Trang Thông Tin Tài Khoản Cá Nhân
    public function profile() {
        if (empty($_SESSION['user']['id'])) {
            $_SESSION['redirect_after_login'] = 'index.php?action=profile';
            header("Location: index.php?action=login");
            exit;
        }

        $db = Database::getConnection();
        if (!$db->query("SHOW COLUMNS FROM users LIKE 'birthday'")->fetch()) {
            $db->exec("ALTER TABLE users ADD COLUMN birthday DATE NULL AFTER phone");
        }

        $userId = (int)$_SESSION['user']['id'];
        $error = '';
        $success = (isset($_GET['updated']) && $_GET['updated'] === '1') ? 'Cập nhật thông tin tài khoản thành công!' : '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $fullname = trim($_POST['fullname'] ?? '');
            $birthday = trim($_POST['birthday'] ?? '');
            $phone = trim($_POST['phone'] ?? '');

            if ($fullname === '') {
                $error = 'Họ và tên không được để trống.';
            } else {
                $birthdayVal = ($birthday !== '' && preg_match('/^\d{4}-\d{2}-\d{2}$/', $birthday)) ? $birthday : null;
                $upd = $db->prepare("UPDATE users SET fullname = ?, birthday = ?, phone = ? WHERE id = ?");
                $upd->execute([$fullname, $birthdayVal, $phone, $userId]);
                $_SESSION['user']['fullname'] = $fullname;
                $_SESSION['user']['phone'] = $phone;
                header("Location: index.php?action=profile&updated=1");
                exit;
            }
        }

        $stmt = $db->prepare("SELECT id, fullname, email, phone, birthday FROM users WHERE id = ?");
        $stmt->execute([$userId]);
        $profile = $stmt->fetch() ?: $_SESSION['user'];
        $genres = $this->movieModel->getGenres();

        require __DIR__ . '/../views/layout/header.php';
        require __DIR__ . '/../views/auth/profile.php';
        require __DIR__ . '/../views/layout/footer.php';
    }

    // API JSON: gửi OTP xác thực khi đổi Email ở trang Tài Khoản
    public function sendEmailChangeOtp() {
        header('Content-Type: application/json; charset=utf-8');
        if (empty($_SESSION['user']['id']) || $_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['ok' => false, 'message' => 'Phiên đăng nhập không hợp lệ.']);
            exit;
        }
        $newEmail = trim($_POST['new_email'] ?? '');
        if (!filter_var($newEmail, FILTER_VALIDATE_EMAIL)) {
            echo json_encode(['ok' => false, 'message' => 'Địa chỉ email mới không hợp lệ.']);
            exit;
        }
        $userId = (int)$_SESSION['user']['id'];
        $currentEmail = trim((string)($_SESSION['user']['email'] ?? ''));
        if ($currentEmail !== '' && strcasecmp($newEmail, $currentEmail) === 0) {
            echo json_encode(['ok' => false, 'message' => 'Email bị trùng với email hiện tại của tài khoản.']);
            exit;
        }
        $db = Database::getConnection();
        $dup = $db->prepare("SELECT id FROM users WHERE email = ? AND id <> ? LIMIT 1");
        $dup->execute([$newEmail, $userId]);
        if ($dup->fetch()) {
            echo json_encode(['ok' => false, 'message' => 'Email bị trùng (đã có tài khoản khác sử dụng).']);
            exit;
        }

        $otp = sprintf('%06d', random_int(100000, 999999));
        $_SESSION['email_change'] = [
            'user_id' => $userId,
            'new_email' => $newEmail,
            'otp' => $otp,
            'expires_at' => time() + 300,
        ];

        $fullname = $_SESSION['user']['fullname'] ?? 'Khách hàng';
        require_once __DIR__ . '/../services/MailService.php';
        $mailService = new MailService();
        $mailRes = $mailService->sendOtpEmail($newEmail, $fullname, $otp);
        if (empty($mailRes['success'])) {
            echo json_encode(['ok' => false, 'message' => $mailRes['message'] ?? 'Không gửi được email xác thực.']);
            exit;
        }

        echo json_encode(['ok' => true, 'email' => $newEmail]);
        exit;
    }

    // API JSON: xác nhận mã OTP 6 số để cập nhật Email mới
    public function verifyEmailChangeOtp() {
        header('Content-Type: application/json; charset=utf-8');
        if (empty($_SESSION['user']['id']) || $_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['ok' => false, 'message' => 'Phiên đăng nhập không hợp lệ.']);
            exit;
        }
        $pending = $_SESSION['email_change'] ?? null;
        $otp = trim($_POST['otp'] ?? '');
        if (!$pending || (int)$pending['user_id'] !== (int)$_SESSION['user']['id']) {
            echo json_encode(['ok' => false, 'message' => 'Không tìm thấy yêu cầu đổi email.']);
            exit;
        }
        if (time() > (int)$pending['expires_at']) {
            unset($_SESSION['email_change']);
            echo json_encode(['ok' => false, 'message' => 'Mã xác nhận đã hết hạn. Vui lòng thử lại.']);
            exit;
        }
        if (!hash_equals((string)$pending['otp'], $otp)) {
            $_SESSION['email_change']['attempts'] = (int)($pending['attempts'] ?? 0) + 1;
            if ((int)$_SESSION['email_change']['attempts'] >= 5) {
                unset($_SESSION['email_change']);
                echo json_encode(['ok' => false, 'message' => 'Bạn đã nhập sai mã OTP quá 5 lần. Vui lòng gửi lại mã mới.']);
                exit;
            }
            $left = 5 - (int)$_SESSION['email_change']['attempts'];
            echo json_encode(['ok' => false, 'message' => "Mã xác nhận 6 số không đúng. Bạn còn {$left} lần thử."]);
            exit;
        }

        $db = Database::getConnection();
        $upd = $db->prepare("UPDATE users SET email = ? WHERE id = ?");
        $upd->execute([$pending['new_email'], (int)$pending['user_id']]);
        $_SESSION['user']['email'] = $pending['new_email'];
        $newEmail = $pending['new_email'];
        unset($_SESSION['email_change']);

        echo json_encode(['ok' => true, 'email' => $newEmail]);
        exit;
    }

    // API JSON: đổi mật khẩu có kiểm tra mật khẩu hiện tại
    public function changePasswordAjax() {
        header('Content-Type: application/json; charset=utf-8');
        if (empty($_SESSION['user']['id']) || $_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['ok' => false, 'message' => 'Phiên đăng nhập không hợp lệ.']);
            exit;
        }
        $currentPassword = (string)($_POST['current_password'] ?? '');
        $newPassword = (string)($_POST['new_password'] ?? '');
        $confirmPassword = (string)($_POST['confirm_password'] ?? '');

        if ($currentPassword === '' || $newPassword === '' || $confirmPassword === '') {
            echo json_encode(['ok' => false, 'message' => 'Vui lòng nhập đầy đủ các ô mật khẩu.']);
            exit;
        }
        if (strlen($newPassword) < 6) {
            echo json_encode(['ok' => false, 'message' => 'Mật khẩu mới phải có ít nhất 6 ký tự.']);
            exit;
        }
        if ($newPassword !== $confirmPassword) {
            echo json_encode(['ok' => false, 'message' => 'Xác nhận mật khẩu mới không khớp.']);
            exit;
        }

        $userId = (int)$_SESSION['user']['id'];
        $db = Database::getConnection();
        $stmt = $db->prepare("SELECT password FROM users WHERE id = ? LIMIT 1");
        $stmt->execute([$userId]);
        $row = $stmt->fetch();

        $storedHash = (string)($row['password'] ?? '');
        $isValidCurrent = password_verify($currentPassword, $storedHash) || hash_equals($storedHash, $currentPassword);
        if (!$row || !$isValidCurrent) {
            echo json_encode(['ok' => false, 'message' => 'Mật khẩu hiện tại không đúng.']);
            exit;
        }

        $newHash = password_hash($newPassword, PASSWORD_DEFAULT);
        $db->prepare("UPDATE users SET password = ? WHERE id = ?")->execute([$newHash, $userId]);

        echo json_encode(['ok' => true]);
        exit;
    }

    // Khởi tạo Redirect URI động theo tên miền / host hiện tại để mọi máy đều dùng được
    private function getGoogleRedirectUri(): string {
        $isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');
        $scheme = $isHttps ? 'https' : 'http';
        $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
        $scriptDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/index.php'));
        $base = str_replace(' ', '%20', rtrim($scriptDir, '/'));
        return $scheme . '://' . $host . $base . '/index.php?action=google_callback';
    }

    // Bước 1: Chuyển hướng sang màn hình chọn tài khoản Google
    public function googleLogin() {
        $cfg = require __DIR__ . '/../config/google.php';
        $clientId = trim($cfg['client_id'] ?? '');
        if ($clientId === '') {
            $error = 'Chưa cấu hình Google Client ID trong file config/google.php.';
            $genres = $this->movieModel->getGenres();
            require __DIR__ . '/../views/layout/header.php';
            require __DIR__ . '/../views/auth/login.php';
            require __DIR__ . '/../views/layout/footer.php';
            return;
        }

        $state = bin2hex(random_bytes(16));
        $_SESSION['google_oauth_state'] = $state;
        $params = http_build_query([
            'client_id'     => $clientId,
            'redirect_uri'  => $this->getGoogleRedirectUri(),
            'response_type' => 'code',
            'scope'         => 'openid email profile',
            'state'         => $state,
            'prompt'        => 'select_account',
        ], '', '&', PHP_QUERY_RFC3986);
        header('Location: https://accounts.google.com/o/oauth2/v2/auth?' . $params);
        exit;
    }

    // Bước 2: Nhận thông tin Gmail từ Google -> gửi OTP 6 số về Gmail đó -> chuyển sang màn hình 6 ô
    public function googleCallback() {
        $cfg = require __DIR__ . '/../config/google.php';
        $clientId = trim($cfg['client_id'] ?? '');
        $clientSecret = trim($cfg['client_secret'] ?? '');
        $code = $_GET['code'] ?? '';
        $state = $_GET['state'] ?? '';

        if ($code === '' || empty($_SESSION['google_oauth_state']) || !hash_equals($_SESSION['google_oauth_state'], $state)) {
            header('Location: index.php?action=login');
            exit;
        }
        unset($_SESSION['google_oauth_state']);

        $tokenPost = http_build_query([
            'code'          => $code,
            'client_id'     => $clientId,
            'client_secret' => $clientSecret,
            'redirect_uri'  => $this->getGoogleRedirectUri(),
            'grant_type'    => 'authorization_code',
        ]);
        $ctx = stream_context_create([
            'http' => [
                'method'  => 'POST',
                'header'  => "Content-Type: application/x-www-form-urlencoded\r\n",
                'content' => $tokenPost,
                'timeout' => 10,
            ],
            'ssl' => ['verify_peer' => false, 'verify_peer_name' => false],
        ]);
        $tokenResp = @file_get_contents('https://oauth2.googleapis.com/token', false, $ctx);
        $tokenData = $tokenResp ? json_decode($tokenResp, true) : null;
        $accessToken = $tokenData['access_token'] ?? '';
        if ($accessToken === '') {
            header('Location: index.php?action=login');
            exit;
        }

        $uCtx = stream_context_create([
            'http' => [
                'method'  => 'GET',
                'header'  => "Authorization: Bearer {$accessToken}\r\n",
                'timeout' => 10,
            ],
            'ssl' => ['verify_peer' => false, 'verify_peer_name' => false],
        ]);
        $uResp = @file_get_contents('https://www.googleapis.com/oauth2/v2/userinfo', false, $uCtx);
        $uData = $uResp ? json_decode($uResp, true) : null;
        $email = trim($uData['email'] ?? '');
        $fullname = trim($uData['name'] ?? 'Khách hàng MOFLIX');
        if ($email === '') {
            header('Location: index.php?action=login');
            exit;
        }

        $otp = sprintf('%06d', random_int(100000, 999999));
        $_SESSION['google_otp'] = [
            'email'      => $email,
            'fullname'   => $fullname,
            'otp'        => $otp,
            'expires_at' => time() + 300,
        ];

        require_once __DIR__ . '/../services/MailService.php';
        $mailService = new MailService();
        $mailService->sendOtpEmail($email, $fullname, $otp);

        header('Location: index.php?action=google_verify_otp');
        exit;
    }

    // Bước 3: Nhập mã 6 số gửi về Gmail để hoàn tất đăng nhập Google
    public function googleVerifyOtp() {
        $pending = $_SESSION['google_otp'] ?? null;
        if (empty($pending['email'])) {
            header('Location: index.php?action=login');
            exit;
        }

        $error = '';
        $pendingEmail = $pending['email'];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $code = trim($_POST['otp'] ?? '');
            if (time() > (int)$pending['expires_at']) {
                unset($_SESSION['google_otp']);
                $error = 'Mã xác nhận đã hết hạn. Vui lòng đăng nhập lại.';
            } elseif (!hash_equals((string)$pending['otp'], $code)) {
                $_SESSION['google_otp']['attempts'] = (int)($pending['attempts'] ?? 0) + 1;
                if ((int)$_SESSION['google_otp']['attempts'] >= 5) {
                    unset($_SESSION['google_otp']);
                    header('Location: index.php?action=login');
                    exit;
                }
                $left = 5 - (int)$_SESSION['google_otp']['attempts'];
                $error = "Mã xác nhận 6 số không đúng. Bạn còn {$left} lần thử.";
            } else {
                $db = Database::getConnection();
                $user = $this->userModel->findByEmail($pending['email']);
                if (!$user) {
                    $randPass = password_hash(bin2hex(random_bytes(16)), PASSWORD_DEFAULT);
                    $ins = $db->prepare("INSERT INTO users (role_id, fullname, email, phone, password, status) VALUES (4, ?, ?, '', ?, 'active')");
                    $ins->execute([$pending['fullname'], $pending['email'], $randPass]);
                    $user = $this->userModel->findByEmail($pending['email']);
                }
                unset($_SESSION['google_otp']);
                if ($user) {
                    $_SESSION['user'] = [
                        'id'       => $user['id'],
                        'role_id'  => $user['role_id'] ?? 4,
                        'fullname' => $user['fullname'],
                        'email'    => $user['email'],
                        'phone'    => $user['phone'] ?? '',
                    ];
                    $redirect = $_SESSION['redirect_after_login'] ?? 'index.php';
                    unset($_SESSION['redirect_after_login']);
                    header("Location: " . $redirect);
                    exit;
                }
            }
        }

        $genres = $this->movieModel->getGenres();
        require __DIR__ . '/../views/layout/header.php';
        require __DIR__ . '/../views/auth/google_otp.php';
        require __DIR__ . '/../views/layout/footer.php';
    }

    // Đăng xuất
    public function logout() {
        unset($_SESSION['user']);
        session_destroy();
        header("Location: index.php");
        exit;
    }
}
