<?php
class AuthController {
    private $userModel;
    private $movieModel;

    public function __construct() {
        $this->userModel = new UserModel();
        $this->movieModel = new MovieModel();
    }

    private function render($viewFile, array $data = []) {
        extract($data);
        $genres = $this->movieModel->getGenres();
        require __DIR__ . '/../views/layout/header.php';
        require __DIR__ . '/../views/auth/' . $viewFile;
        require __DIR__ . '/../views/layout/footer.php';
    }

    private function jsonReply(array $payload) {
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($payload);
        exit;
    }

    // 1. Đăng nhập bằng Email & Mật khẩu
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

            if (!$user) {
                $error = 'Email hoặc mật khẩu không chính xác!';
            } elseif (isset($user['status']) && $user['status'] !== 'active') {
                $error = 'Tài khoản của bạn đã bị khóa. Vui lòng liên hệ quản trị viên!';
            } else {
                unset($user['password']);
                $_SESSION['user'] = $user;

                if ((!empty($user['role_id']) && (int)$user['role_id'] !== 4) || $user['email'] === 'admin@gmail.com') {
                    $_SESSION['admin_id'] = (int)$user['id'];
                    Database::getConnection()->prepare("UPDATE users SET last_login = NOW() WHERE id = ?")->execute([$user['id']]);
                    header("Location: admin/index.php");
                    exit;
                }

                $redirect = $_SESSION['redirect_after_login'] ?? 'index.php';
                unset($_SESSION['redirect_after_login']);
                header("Location: " . $redirect);
                exit;
            }
        }
        $this->render('login.php', compact('error'));
    }

    // 2. Đăng ký tài khoản mới -> Gửi mã OTP 6 số về Email
    public function register() {
        if (isset($_SESSION['user'])) { header("Location: index.php"); exit; }

        $error = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $fullname = trim($_POST['fullname'] ?? '');
            $email    = trim($_POST['email'] ?? '');
            $phone    = trim($_POST['phone'] ?? '');
            $password = $_POST['password'] ?? '';
            $confirm  = $_POST['confirm_password'] ?? '';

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
                $otp = sprintf("%06d", random_int(100000, 999999));
                $_SESSION['pending_register'] = [
                    'fullname'   => $fullname,
                    'email'      => $email,
                    'phone'      => $phone,
                    'password'   => $password,
                    'otp'        => $otp,
                    'attempts'   => 0,
                    'expires_at' => time() + 300,
                    'created_at' => time(),
                ];
                $this->redirectAndSendEmailAsync('index.php?action=verify_register_otp', $email, $fullname, $otp);
            }
        }
        $this->render('register.php', compact('error'));
    }

    // 3. Xác thực mã OTP 6 chữ số để hoàn tất đăng ký
    public function verifyRegisterOtp() {
        if (isset($_SESSION['user'])) { header("Location: index.php"); exit; }
        if (empty($_SESSION['pending_register'])) { header("Location: index.php?action=register"); exit; }

        $error = $_SESSION['otp_resend_error'] ?? '';
        unset($_SESSION['otp_resend_error']);
        $pending = $_SESSION['pending_register'];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $inputOtp = preg_replace('/\D/', '', trim($_POST['otp'] ?? ''));

            if (strlen($inputOtp) !== 6) {
                $error = 'Vui lòng nhập đầy đủ mã OTP gồm 6 chữ số!';
            } elseif (time() > $pending['expires_at']) {
                $error = 'Mã OTP đã hết hạn sau 5 phút. Vui lòng bấm "Gửi lại mã"!';
            } elseif ((int)($pending['attempts'] ?? 0) >= 5) {
                $_SESSION['pending_register']['expires_at'] = 0;
                $error = 'Bạn đã nhập sai mã OTP quá 5 lần. Vui lòng bấm "Gửi lại mã"!';
            } elseif (!hash_equals((string)$pending['otp'], $inputOtp)) {
                $_SESSION['pending_register']['attempts'] = (int)($pending['attempts'] ?? 0) + 1;
                $left = max(0, 5 - (int)$_SESSION['pending_register']['attempts']);
                if ($left === 0) $_SESSION['pending_register']['expires_at'] = 0;
                $error = $left > 0 ? "Mã OTP không chính xác! Bạn còn {$left} lần thử." : 'Bạn đã nhập sai mã OTP quá 5 lần. Vui lòng bấm "Gửi lại mã"!';
            } elseif ($this->userModel->findByEmail($pending['email']) || $this->userModel->findByPhone($pending['phone'])) {
                $error = 'Email hoặc số điện thoại này đã được đăng ký!';
            } else {
                $userId = $this->userModel->register($pending['fullname'], $pending['email'], $pending['phone'], $pending['password']);
                $_SESSION['user'] = [
                    'id'       => $userId,
                    'fullname' => $pending['fullname'],
                    'email'    => $pending['email'],
                    'phone'    => $pending['phone'],
                ];
                unset($_SESSION['pending_register']);
                $redirect = $_SESSION['redirect_after_login'] ?? 'index.php';
                unset($_SESSION['redirect_after_login']);
                header("Location: " . $redirect);
                exit;
            }
        }

        $remainingTime = max(0, $pending['expires_at'] - time());
        $this->render('verify_register_otp.php', compact('error', 'pending', 'remainingTime'));
    }

    public function resendRegisterOtp() {
        if (isset($_SESSION['user']) || empty($_SESSION['pending_register'])) {
            header("Location: index.php?action=register");
            exit;
        }
        if (time() < $_SESSION['pending_register']['expires_at']) {
            header("Location: index.php?action=verify_register_otp");
            exit;
        }
        $newOtp = sprintf("%06d", random_int(100000, 999999));
        $_SESSION['pending_register']['otp']        = $newOtp;
        $_SESSION['pending_register']['attempts']   = 0;
        $_SESSION['pending_register']['expires_at'] = time() + 300;
        $_SESSION['pending_register']['created_at'] = time();

        $this->redirectAndSendEmailAsync('index.php?action=verify_register_otp', $_SESSION['pending_register']['email'], $_SESSION['pending_register']['fullname'], $newOtp);
    }

    private function redirectAndSendEmailAsync($url, $email, $fullname, $otp) {
        session_write_close();
        ignore_user_abort(true);
        if (!headers_sent()) {
            header("Location: " . $url);
            header("Connection: close");
            header("Content-Length: 0");
        }
        while (ob_get_level() > 0) { @ob_end_flush(); }
        flush();
        if (function_exists('fastcgi_finish_request')) fastcgi_finish_request();
        (new MailService())->sendOtpEmail($email, $fullname, $otp);
        exit;
    }

    public function cancelRegister() {
        unset($_SESSION['pending_register'], $_SESSION['otp_resend_error']);
        header("Location: index.php?action=register");
        exit;
    }

    // 4. Quên mật khẩu qua OTP Email
    public function forgotPassword() {
        if (isset($_GET['restart'])) {
            unset($_SESSION['password_reset']);
            header("Location: index.php?action=forgot_password");
            exit;
        }

        $error = '';
        $success = (!empty($_GET['sent']) && !empty($_SESSION['password_reset']['email']))
            ? 'Đã gửi mã xác nhận gồm 6 chữ số tới email ' . $_SESSION['password_reset']['email'] . '. Mã có hiệu lực trong 5 phút.'
            : '';
        $step = !empty($_SESSION['password_reset']) ? 2 : 1;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $mode = $_POST['mode'] ?? 'send_otp';
            if ($mode === 'send_otp') {
                $email = trim($_POST['email'] ?? '');
                $user  = filter_var($email, FILTER_VALIDATE_EMAIL) ? $this->userModel->findByEmail($email) : null;
                if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    $error = 'Vui lòng nhập địa chỉ email hợp lệ!';
                } elseif (!$user) {
                    $error = 'Email này chưa được đăng ký tài khoản!';
                } else {
                    $otp = sprintf("%06d", random_int(100000, 999999));
                    $fullname = $user['fullname'] ?? 'Khách hàng';
                    $_SESSION['password_reset'] = ['email' => $email, 'fullname' => $fullname, 'otp' => $otp, 'attempts' => 0, 'expires_at' => time() + 300];
                    $this->redirectAndSendEmailAsync('index.php?action=forgot_password&sent=1', $email, $fullname, $otp);
                }
            } elseif ($mode === 'reset_password') {
                $pending = $_SESSION['password_reset'] ?? null;
                if (!$pending) {
                    $step = 1;
                    $error = 'Phiên đặt lại mật khẩu đã hết hạn. Vui lòng nhập lại email!';
                } else {
                    $step = 2;
                    $otp     = trim($_POST['otp'] ?? '');
                    $newPass = $_POST['new_password'] ?? '';
                    $confirm = $_POST['confirm_password'] ?? '';

                    if (time() > (int)$pending['expires_at']) {
                        $error = 'Mã xác nhận đã hết hạn (quá 5 phút). Vui lòng bấm "Gửi lại mã"!';
                    } elseif ((int)($pending['attempts'] ?? 0) >= 5) {
                        $_SESSION['password_reset']['expires_at'] = 0;
                        $error = 'Bạn đã nhập sai mã xác nhận quá 5 lần. Vui lòng bấm "Gửi lại mã"!';
                    } elseif (!hash_equals((string)$pending['otp'], $otp)) {
                        $_SESSION['password_reset']['attempts'] = (int)($pending['attempts'] ?? 0) + 1;
                        $left = max(0, 5 - (int)$_SESSION['password_reset']['attempts']);
                        if ($left === 0) $_SESSION['password_reset']['expires_at'] = 0;
                        $error = $left > 0 ? "Mã xác nhận không chính xác! Bạn còn {$left} lần thử." : 'Bạn đã nhập sai mã xác nhận quá 5 lần. Vui lòng bấm "Gửi lại mã"!';
                    } elseif (strlen($newPass) < 6) {
                        $error = 'Mật khẩu mới phải có ít nhất 6 ký tự!';
                    } elseif ($newPass !== $confirm) {
                        $error = 'Mật khẩu xác nhận không khớp!';
                    } else {
                        $this->userModel->updatePasswordByEmail($pending['email'], $newPass);
                        unset($_SESSION['password_reset']);
                        header("Location: index.php?action=login&reset=success");
                        exit;
                    }
                }
            }
        }

        $remainingTime = !empty($_SESSION['password_reset']['expires_at']) ? max(0, (int)$_SESSION['password_reset']['expires_at'] - time()) : 0;
        $this->render('forgot_password.php', compact('error', 'success', 'step', 'remainingTime'));
    }

    public function resendForgotOtp() {
        $pending = $_SESSION['password_reset'] ?? null;
        if (!$pending || time() < (int)$pending['expires_at']) {
            header("Location: index.php?action=forgot_password");
            exit;
        }
        $newOtp = sprintf("%06d", random_int(100000, 999999));
        $_SESSION['password_reset']['otp']        = $newOtp;
        $_SESSION['password_reset']['attempts']   = 0;
        $_SESSION['password_reset']['expires_at'] = time() + 300;
        $this->redirectAndSendEmailAsync('index.php?action=forgot_password&sent=1', $pending['email'], $pending['fullname'] ?? 'Khách hàng', $newOtp);
    }

    // 5. Quản lý Hồ sơ tài khoản cá nhân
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

        $userId  = (int)$_SESSION['user']['id'];
        $error   = '';
        $success = (($_GET['updated'] ?? '') === '1') ? 'Cập nhật thông tin tài khoản thành công!' : '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $fullname = trim($_POST['fullname'] ?? '');
            $birthday = trim($_POST['birthday'] ?? '');
            $phone    = trim($_POST['phone'] ?? '');

            if ($fullname === '') {
                $error = 'Họ và tên không được để trống.';
            } else {
                $birthdayVal = ($birthday !== '' && preg_match('/^\d{4}-\d{2}-\d{2}$/', $birthday)) ? $birthday : null;
                $db->prepare("UPDATE users SET fullname = ?, birthday = ?, phone = ? WHERE id = ?")->execute([$fullname, $birthdayVal, $phone, $userId]);
                $_SESSION['user']['fullname'] = $fullname;
                $_SESSION['user']['phone']    = $phone;
                header("Location: index.php?action=profile&updated=1");
                exit;
            }
        }

        $stmt = $db->prepare("SELECT id, fullname, email, phone, birthday FROM users WHERE id = ?");
        $stmt->execute([$userId]);
        $profile = $stmt->fetch() ?: $_SESSION['user'];
        $this->render('profile.php', compact('profile', 'error', 'success'));
    }

    public function sendEmailChangeOtp() {
        if (empty($_SESSION['user']['id']) || $_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->jsonReply(['ok' => false, 'message' => 'Phiên đăng nhập không hợp lệ.']);
        }
        $newEmail = trim($_POST['new_email'] ?? '');
        if (!filter_var($newEmail, FILTER_VALIDATE_EMAIL)) {
            $this->jsonReply(['ok' => false, 'message' => 'Địa chỉ email mới không hợp lệ.']);
        }
        $userId = (int)$_SESSION['user']['id'];
        if (strcasecmp($newEmail, trim((string)($_SESSION['user']['email'] ?? ''))) === 0) {
            $this->jsonReply(['ok' => false, 'message' => 'Email bị trùng với email hiện tại của tài khoản.']);
        }
        $dup = Database::getConnection()->prepare("SELECT id FROM users WHERE email = ? AND id <> ? LIMIT 1");
        $dup->execute([$newEmail, $userId]);
        if ($dup->fetch()) {
            $this->jsonReply(['ok' => false, 'message' => 'Email đã có tài khoản khác sử dụng.']);
        }

        $otp = sprintf('%06d', random_int(100000, 999999));
        $_SESSION['email_change'] = ['user_id' => $userId, 'new_email' => $newEmail, 'otp' => $otp, 'attempts' => 0, 'expires_at' => time() + 300];
        $mailRes = (new MailService())->sendOtpEmail($newEmail, $_SESSION['user']['fullname'] ?? 'Khách hàng', $otp);

        if (empty($mailRes['success'])) {
            $this->jsonReply(['ok' => false, 'message' => $mailRes['message'] ?? 'Không gửi được email xác thực.']);
        }
        $this->jsonReply(['ok' => true, 'email' => $newEmail]);
    }

    public function verifyEmailChangeOtp() {
        if (empty($_SESSION['user']['id']) || $_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->jsonReply(['ok' => false, 'message' => 'Phiên đăng nhập không hợp lệ.']);
        }
        $pending = $_SESSION['email_change'] ?? null;
        $otp     = trim($_POST['otp'] ?? '');
        if (!$pending || (int)$pending['user_id'] !== (int)$_SESSION['user']['id']) {
            $this->jsonReply(['ok' => false, 'message' => 'Không tìm thấy yêu cầu đổi email.']);
        }
        if (time() > (int)$pending['expires_at']) {
            unset($_SESSION['email_change']);
            $this->jsonReply(['ok' => false, 'message' => 'Mã xác nhận đã hết hạn. Vui lòng thử lại.']);
        }
        if (!hash_equals((string)$pending['otp'], $otp)) {
            $_SESSION['email_change']['attempts'] = (int)($pending['attempts'] ?? 0) + 1;
            if ((int)$_SESSION['email_change']['attempts'] >= 5) {
                unset($_SESSION['email_change']);
                $this->jsonReply(['ok' => false, 'message' => 'Bạn đã nhập sai mã OTP quá 5 lần. Vui lòng gửi lại mã mới.']);
            }
            $left = 5 - (int)$_SESSION['email_change']['attempts'];
            $this->jsonReply(['ok' => false, 'message' => "Mã xác nhận 6 số không đúng. Bạn còn {$left} lần thử."]);
        }

        Database::getConnection()->prepare("UPDATE users SET email = ? WHERE id = ?")->execute([$pending['new_email'], (int)$pending['user_id']]);
        $_SESSION['user']['email'] = $pending['new_email'];
        unset($_SESSION['email_change']);
        $this->jsonReply(['ok' => true, 'email' => $_SESSION['user']['email']]);
    }

    public function changePasswordAjax() {
        if (empty($_SESSION['user']['id']) || $_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->jsonReply(['ok' => false, 'message' => 'Phiên đăng nhập không hợp lệ.']);
        }
        $current = (string)($_POST['current_password'] ?? '');
        $newPass = (string)($_POST['new_password'] ?? '');
        $confirm = (string)($_POST['confirm_password'] ?? '');

        if ($current === '' || $newPass === '' || $confirm === '') {
            $this->jsonReply(['ok' => false, 'message' => 'Vui lòng nhập đầy đủ các ô mật khẩu.']);
        }
        if (strlen($newPass) < 6) {
            $this->jsonReply(['ok' => false, 'message' => 'Mật khẩu mới phải có ít nhất 6 ký tự.']);
        }
        if ($newPass !== $confirm) {
            $this->jsonReply(['ok' => false, 'message' => 'Xác nhận mật khẩu mới không khớp.']);
        }

        $userId = (int)$_SESSION['user']['id'];
        $db     = Database::getConnection();
        $stmt   = $db->prepare("SELECT password FROM users WHERE id = ? LIMIT 1");
        $stmt->execute([$userId]);
        $row = $stmt->fetch();
        $storedHash = (string)($row['password'] ?? '');

        if (!$row || !(password_verify($current, $storedHash) || hash_equals($storedHash, $current))) {
            $this->jsonReply(['ok' => false, 'message' => 'Mật khẩu hiện tại không đúng.']);
        }

        $db->prepare("UPDATE users SET password = ? WHERE id = ?")->execute([password_hash($newPass, PASSWORD_DEFAULT), $userId]);
        $this->jsonReply(['ok' => true]);
    }

    // 6. Đăng nhập qua Google OAuth 2.0 kèm xác thực OTP 6 số
    private function getGoogleRedirectUri(): string {
        $isHttps   = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');
        $scheme    = $isHttps ? 'https' : 'http';
        $host      = $_SERVER['HTTP_HOST'] ?? 'localhost';
        $scriptDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/index.php'));
        $base      = str_replace(' ', '%20', rtrim($scriptDir, '/'));
        return $scheme . '://' . $host . $base . '/index.php?action=google_callback';
    }

    public function googleLogin() {
        $cfg = require __DIR__ . '/../config/google.php';
        $clientId = trim($cfg['client_id'] ?? '');
        if ($clientId === '') {
            $this->render('login.php', ['error' => 'Chưa cấu hình Google Client ID trong file config/google.php.']);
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

    public function googleCallback() {
        $cfg   = require __DIR__ . '/../config/google.php';
        $code  = $_GET['code'] ?? '';
        $state = $_GET['state'] ?? '';
        if ($code === '' || empty($_SESSION['google_oauth_state']) || !hash_equals($_SESSION['google_oauth_state'], $state)) {
            header('Location: index.php?action=login');
            exit;
        }
        unset($_SESSION['google_oauth_state']);

        $tokenCtx = stream_context_create([
            'http' => [
                'method'  => 'POST',
                'header'  => "Content-Type: application/x-www-form-urlencoded\r\n",
                'content' => http_build_query([
                    'code'          => $code,
                    'client_id'     => trim($cfg['client_id'] ?? ''),
                    'client_secret' => trim($cfg['client_secret'] ?? ''),
                    'redirect_uri'  => $this->getGoogleRedirectUri(),
                    'grant_type'    => 'authorization_code',
                ]),
                'timeout' => 10,
            ],
            'ssl' => ['verify_peer' => false, 'verify_peer_name' => false],
        ]);
        $tokenResp   = @file_get_contents('https://oauth2.googleapis.com/token', false, $tokenCtx);
        $accessToken = ($tokenResp ? json_decode($tokenResp, true) : [])['access_token'] ?? '';
        if ($accessToken === '') { header('Location: index.php?action=login'); exit; }

        $uCtx = stream_context_create([
            'http' => ['method' => 'GET', 'header' => "Authorization: Bearer {$accessToken}\r\n", 'timeout' => 10],
            'ssl'  => ['verify_peer' => false, 'verify_peer_name' => false],
        ]);
        $uData    = json_decode((string)@file_get_contents('https://www.googleapis.com/oauth2/v2/userinfo', false, $uCtx), true) ?: [];
        $email    = trim($uData['email'] ?? '');
        $fullname = trim($uData['name'] ?? 'Khách hàng MOFLIX');
        if ($email === '') { header('Location: index.php?action=login'); exit; }

        $otp = sprintf('%06d', random_int(100000, 999999));
        $_SESSION['google_otp'] = ['email' => $email, 'fullname' => $fullname, 'otp' => $otp, 'attempts' => 0, 'expires_at' => time() + 300];
        (new MailService())->sendOtpEmail($email, $fullname, $otp);
        header('Location: index.php?action=google_verify_otp');
        exit;
    }

    public function googleVerifyOtp() {
        $pending = $_SESSION['google_otp'] ?? null;
        if (empty($pending['email'])) { header('Location: index.php?action=login'); exit; }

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
                $db   = Database::getConnection();
                $user = $this->userModel->findByEmail($pending['email']);
                if (!$user) {
                    $randPass = password_hash(bin2hex(random_bytes(16)), PASSWORD_DEFAULT);
                    $db->prepare("INSERT INTO users (role_id, fullname, email, phone, password, status) VALUES (4, ?, ?, '', ?, 'active')")
                       ->execute([$pending['fullname'], $pending['email'], $randPass]);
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
        $this->render('google_otp.php', compact('error', 'pendingEmail'));
    }

    public function logout() {
        unset($_SESSION['user']);
        session_destroy();
        header("Location: index.php");
        exit;
    }
}
