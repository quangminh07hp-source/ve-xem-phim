<?php
/** Danh sách quyền chức năng (role_permissions.permission) */
const ADMIN_PERMISSIONS = [
    'dashboard' => 'Trang tổng quan',
    'cinemas'   => 'Quản lý rạp',
    'genres'    => 'Quản lý thể loại',
    'rooms'     => 'Quản lý phòng chiếu',
    'movies'    => 'Quản lý phim',
    'showtimes' => 'Quản lý suất chiếu',
    'bookings'  => 'Quản lý đơn đặt vé',
    'comments'  => 'Quản lý bình luận',
    'users'     => 'Quản lý người dùng',
    'stats'     => 'Thống kê',
];

/** Trạng thái đơn đặt vé */
const BOOKING_STATUSES = [
    'pending'   => ['Chờ thanh toán', 'warning'],
    'paid'      => ['Đã thanh toán', 'info'],
    'confirmed' => ['Đã xác nhận', 'primary'],
    'used'      => ['Đã sử dụng', 'success'],
    'cancelled' => ['Đã hủy', 'danger'],
    'refunded'  => ['Hoàn tiền', 'secondary'],
];

/** Trạng thái được tính doanh thu */
const REVENUE_STATUSES = ['paid', 'confirmed', 'used'];

const MOVIE_STATUSES = [
    'now_showing' => ['Đang chiếu', 'success'],
    'coming_soon' => ['Sắp chiếu', 'info'],
    'stopped'     => ['Ngừng chiếu', 'secondary'],
];

const AGE_RATINGS = ['P' => 'P - Mọi lứa tuổi', 'K' => 'K - Dưới 13 tuổi có người lớn', 'T13' => 'T13 - Từ 13 tuổi', 'T16' => 'T16 - Từ 16 tuổi', 'T18' => 'T18 - Từ 18 tuổi'];
const ROOM_TYPES = ['2D', '3D', 'IMAX', 'GoldClass', 'CineComfort', 'Onyx', '4DX'];
const SEAT_TYPES = ['normal' => 'Thường', 'vip' => 'VIP', 'couple' => 'Đôi', 'triple' => 'Ba', 'disabled' => 'Lối đi / Hỏng'];

function db() {
    return Database::getConnection();
}

function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function url($page = 'dashboard', array $params = []) {
    $query = array_merge(['page' => $page], $params);
    return 'index.php?' . http_build_query($query);
}

function redirect($location) {
    header('Location: ' . $location);
    exit;
}

function flash($type, $message) {
    $_SESSION['admin_flash'][] = ['type' => $type, 'message' => $message];
}

function get_flashes() {
    $f = $_SESSION['admin_flash'] ?? [];
    unset($_SESSION['admin_flash']);
    return $f;
}

function csrf_token() {
    if (empty($_SESSION['admin_csrf'])) {
        $_SESSION['admin_csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['admin_csrf'];
}

function csrf_field() {
    return '<input type="hidden" name="_csrf" value="' . csrf_token() . '">';
}

function csrf_check() {
    $token = $_POST['_csrf'] ?? '';
    if (!hash_equals(csrf_token(), $token)) {
        http_response_code(419);
        die('Phiên làm việc đã hết hạn hoặc yêu cầu không hợp lệ. Vui lòng tải lại trang và thử lại.');
    }
}

function is_post() {
    return $_SERVER['REQUEST_METHOD'] === 'POST';
}

/** Lưu dữ liệu form cũ để hiển thị lại khi có lỗi */
function old($key, $default = '') {
    return $GLOBALS['__old'][$key] ?? $default;
}

/** Đường dẫn ảnh/file trong thư mục gốc site khi đang ở /admin */
function asset_url($path) {
    if (!$path) {
        return '';
    }
    if (preg_match('#^(https?:)?//#', $path)) {
        return $path;
    }
    return '../' . ltrim($path, '/');
}

function money($amount) {
    return number_format((float)$amount, 0, ',', '.') . 'đ';
}

function fdate($date, $format = 'd/m/Y') {
    return $date ? date($format, strtotime($date)) : '';
}

function badge($text, $color) {
    return '<span class="badge badge-' . e($color) . '">' . e($text) . '</span>';
}

/** Hiển thị lỗi validate của 1 trường */
function ferr(array $errors, $field) {
    return '<div class="field-error">' . e($errors[$field] ?? '') . '</div>';
}

/** Lớp CSS báo lỗi cho input */
function finv(array $errors, $field) {
    return isset($errors[$field]) ? 'is-invalid' : '';
}

/** Khung tổng hợp lỗi đầu form */
function error_summary(array $errors) {
    if (!$errors) {
        return '';
    }
    $html = '<div class="alert alert-danger"><strong>Vui lòng kiểm tra lại dữ liệu:</strong><ul>';
    foreach ($errors as $msg) {
        $html .= '<li>' . e($msg) . '</li>';
    }
    return $html . '</ul></div>';
}

function selected($a, $b) {
    return (string)$a === (string)$b ? 'selected' : '';
}

function booking_badge($status) {
    [$label, $color] = BOOKING_STATUSES[$status] ?? [$status, 'secondary'];
    return badge($label, $color);
}

function client_ip() {
    return $_SERVER['REMOTE_ADDR'] ?? '';
}

/** Ghi nhật ký hoạt động */
function log_activity($action, $description = '', $userId = null) {
    if ($userId === null) {
        $u = Auth::user();
        $userId = $u['id'] ?? null;
    }
    $stmt = db()->prepare("INSERT INTO activity_logs (user_id, action, description, ip) VALUES (?, ?, ?, ?)");
    $stmt->execute([$userId, $action, mb_substr($description, 0, 1000), client_ip()]);
}

/** Phân trang: trả về [page, totalPages, offset, total] */
function paginate($countSql, array $params, $perPage = 15) {
    $stmt = db()->prepare($countSql);
    $stmt->execute($params);
    $total = (int)$stmt->fetchColumn();
    $pages = max(1, (int)ceil($total / $perPage));
    $page = min($pages, max(1, (int)($_GET['p'] ?? 1)));
    return [$page, $pages, ($page - 1) * $perPage, $total];
}

function pager($page, $pages) {
    if ($pages <= 1) {
        return '';
    }
    $params = $_GET;
    $html = '<nav class="pager">';
    for ($i = 1; $i <= $pages; $i++) {
        if ($pages > 9 && $i > 2 && $i < $pages - 1 && abs($i - $page) > 2) {
            if ($i === 3 || $i === $pages - 2) {
                $html .= '<span class="pager-gap">…</span>';
            }
            continue;
        }
        $params['p'] = $i;
        $cls = $i === $page ? 'active' : '';
        $html .= '<a class="' . $cls . '" href="index.php?' . e(http_build_query($params)) . '">' . $i . '</a>';
    }
    return $html . '</nav>';
}

/** Kiểm tra từ ngữ không phù hợp trong nội dung bình luận */
function contains_banned_words($text) {
    $banned = ['dm', 'đm', 'vcl', 'vl', 'đéo', 'địt', 'lồn', 'cặc', 'ngu', 'chó', 'súc vật', 'fuck', 'shit', 'lừa đảo'];
    $lower = mb_strtolower($text, 'UTF-8');
    foreach ($banned as $w) {
        if (preg_match('/(^|[^\p{L}])' . preg_quote($w, '/') . '($|[^\p{L}])/u', $lower)) {
            return true;
        }
    }
    return false;
}
