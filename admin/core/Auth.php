<?php
/**
 * Xác thực & phân quyền cho trang quản trị.
 * Mọi kiểm tra đều thực hiện ở backend (đọc lại quyền từ CSDL mỗi request).
 */
class Auth {
    const SUPER_ADMIN = 1;
    const ADMIN = 2;
    const STAFF = 3;
    const USER = 4;

    private static $user = false;
    private static $perms = null;

    public static function attempt($email, $password) {
        $stmt = db()->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([trim($email)]);
        $u = $stmt->fetch();

        if (!$u || !password_verify($password, $u['password'])) {
            return 'Email hoặc mật khẩu không chính xác!';
        }
        if ((int)$u['role_id'] === self::USER) {
            return 'Tài khoản của bạn không có quyền truy cập trang quản trị.';
        }
        if ($u['status'] !== 'active') {
            return 'Tài khoản đã bị khóa. Vui lòng liên hệ Super Admin.';
        }

        session_regenerate_id(true);
        $_SESSION['admin_id'] = (int)$u['id'];
        db()->prepare("UPDATE users SET last_login = NOW() WHERE id = ?")->execute([$u['id']]);
        self::$user = false;
        log_activity('admin_login', 'Đăng nhập trang quản trị', (int)$u['id']);
        return true;
    }

    public static function logout() {
        if (self::user()) {
            log_activity('admin_logout', 'Đăng xuất trang quản trị');
        }
        unset($_SESSION['admin_id'], $_SESSION['admin_csrf']);
        self::$user = null;
    }

    /** Người dùng quản trị hiện tại (đọc lại từ CSDL để cập nhật khóa/đổi quyền ngay lập tức) */
    public static function user() {
        if (self::$user !== false) {
            return self::$user;
        }
        self::$user = null;
        if (empty($_SESSION['admin_id']) && !empty($_SESSION['user']['id'])) {
            $_SESSION['admin_id'] = (int)$_SESSION['user']['id'];
        }
        if (!empty($_SESSION['admin_id'])) {
            $stmt = db()->prepare("SELECT u.*, r.name AS role_name, r.code AS role_code, c.name AS cinema_name
                                   FROM users u
                                   JOIN roles r ON r.id = u.role_id
                                   LEFT JOIN cinemas c ON c.id = u.cinema_id
                                   WHERE u.id = ?");
            $stmt->execute([$_SESSION['admin_id']]);
            $u = $stmt->fetch();
            if ($u && $u['status'] === 'active' && (int)$u['role_id'] !== self::USER) {
                self::$user = $u;
            } else {
                unset($_SESSION['admin_id']);
            }
        }
        return self::$user;
    }

    public static function requireLogin() {
        if (!self::user()) {
            redirect('login.php');
        }
    }

    public static function roleId() {
        $u = self::user();
        return $u ? (int)$u['role_id'] : 0;
    }

    public static function isSuperAdmin() {
        return self::roleId() === self::SUPER_ADMIN;
    }

    public static function isStaff() {
        return self::roleId() === self::STAFF;
    }

    public static function can($permission) {
        if (!self::user()) {
            return false;
        }
        if (self::isSuperAdmin()) {
            return true;
        }
        if ($permission === 'roles') {
            return false;
        }
        if (self::$perms === null) {
            $stmt = db()->prepare("SELECT permission FROM role_permissions WHERE role_id = ?");
            $stmt->execute([self::roleId()]);
            self::$perms = $stmt->fetchAll(PDO::FETCH_COLUMN);
        }
        return in_array($permission, self::$perms, true);
    }

    public static function authorize($permission) {
        if (!self::can($permission)) {
            self::forbidden();
        }
    }

    public static function forbidden($message = 'Bạn không có quyền truy cập chức năng này.') {
        http_response_code(403);
        log_activity('forbidden', $message . ' (' . ($_SERVER['REQUEST_URI'] ?? '') . ')');
        $content = '<div class="card empty-big"><div class="empty-icon">⛔</div><h2>403 - Không có quyền</h2><p>' . e($message) . '</p><a class="btn btn-primary" href="index.php">Về trang tổng quan</a></div>';
        $title = 'Không có quyền truy cập';
        require ADMIN_ROOT . '/views/layout.php';
        exit;
    }

    /**
     * Phạm vi rạp của nhân viên. null = không giới hạn (Admin/Super Admin).
     * Nhân viên chưa được phân rạp sẽ có phạm vi 0 (không thấy dữ liệu nào).
     */
    public static function cinemaScope() {
        if (!self::isStaff()) {
            return null;
        }
        return (int)(self::user()['cinema_id'] ?? 0);
    }

    public static function canAccessCinema($cinemaId) {
        $scope = self::cinemaScope();
        return $scope === null || (int)$cinemaId === $scope;
    }

    public static function ensureCinema($cinemaId) {
        if (!self::canAccessCinema($cinemaId)) {
            self::forbidden('Bạn chỉ được quản lý dữ liệu thuộc rạp được phân công.');
        }
    }
}

