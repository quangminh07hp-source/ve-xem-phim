<?php
class UserController extends AdminController {
    protected $permission = 'users';

    public function index() {
        $q = trim($_GET['q'] ?? '');
        $roleId = (int)($_GET['role_id'] ?? 0);
        $status = $_GET['status'] ?? '';

        $where = 'WHERE 1=1';
        $params = [];
        if ($q !== '') {
            $where .= ' AND (u.fullname LIKE ? OR u.email LIKE ? OR u.phone LIKE ?)';
            array_push($params, "%$q%", "%$q%", "%$q%");
        }
        if ($roleId > 0) {
            $where .= ' AND u.role_id = ?';
            $params[] = $roleId;
        }
        if (in_array($status, ['active', 'locked'], true)) {
            $where .= ' AND u.status = ?';
            $params[] = $status;
        }

        $from = "FROM users u JOIN roles r ON r.id = u.role_id LEFT JOIN cinemas c ON c.id = u.cinema_id $where";
        [$page, $pages, $offset, $total] = paginate("SELECT COUNT(*) $from", $params);
        $users = $this->fetchAll("
            SELECT u.*, r.name AS role_name, c.name AS cinema_name,
                   (SELECT COUNT(*) FROM bookings b WHERE b.user_id = u.id) AS booking_count
            $from
            ORDER BY u.id DESC
            LIMIT 15 OFFSET $offset
        ", $params);

        $roles = $this->fetchAll("SELECT * FROM roles ORDER BY id");
        $this->render('users/index', compact('users', 'roles', 'q', 'roleId', 'status', 'page', 'pages', 'total'), 'Quản lý người dùng');
    }

    public function create() {
        $roles = $this->assignableRoles();
        $cinemas = $this->fetchAll("SELECT id, name FROM cinemas ORDER BY name");
        $this->render('users/form', ['user' => null, 'roles' => $roles, 'cinemas' => $cinemas, 'errors' => [], 'old' => ['role_id' => 4, 'status' => 'active']], 'Thêm tài khoản mới');
    }

    public function edit() {
        $user = $this->find((int)($_GET['id'] ?? 0));
        $this->guardTarget($user);
        $roles = $this->assignableRoles();
        $cinemas = $this->fetchAll("SELECT id, name FROM cinemas ORDER BY name");
        $this->render('users/form', ['user' => $user, 'roles' => $roles, 'cinemas' => $cinemas, 'errors' => [], 'old' => $user], 'Sửa tài khoản: ' . $user['fullname']);
    }

    public function detail() {
        $user = $this->find((int)($_GET['id'] ?? 0));
        $bookings = $this->fetchAll("
            SELECT b.*, m.title AS movie_title, c.name AS cinema_name, s.room_name, s.show_date, s.show_time
            FROM bookings b
            JOIN showtimes s ON s.id = b.showtime_id
            JOIN movies m ON m.id = s.movie_id
            JOIN cinemas c ON c.id = s.cinema_id
            WHERE b.user_id = ?
            ORDER BY b.created_at DESC
        ", [$user['id']]);

        $activities = $this->fetchAll("
            SELECT * FROM activity_logs
            WHERE user_id = ?
            ORDER BY created_at DESC, id DESC
            LIMIT 50
        ", [$user['id']]);

        $this->render('users/detail', compact('user', 'bookings', 'activities'), 'Hồ sơ người dùng: ' . $user['fullname']);
    }

    public function save() {
        $this->requirePost();
        $id = (int)($_POST['id'] ?? 0);
        $user = $id ? $this->find($id) : null;
        if ($user) {
            $this->guardTarget($user);
        }

        $allowedRoles = array_map('strval', array_column($this->assignableRoles(), 'id'));
        $phoneClean = preg_replace('/[\s.\-]/', '', trim($_POST['phone'] ?? ''));
        $_POST['phone'] = $phoneClean;

        $v = new Validator($_POST);
        $v->required('fullname', 'Họ và tên')->max('fullname', 100, 'Họ và tên')
          ->required('email', 'Email')->email('email')->max('email', 150, 'Email')->unique('email', 'users', 'email', 'Email', $id)
          ->required('phone', 'Số điện thoại')->max('phone', 20, 'Số điện thoại')->unique('phone', 'users', 'phone', 'Số điện thoại', $id)
          ->required('role_id', 'Vai trò')->in('role_id', $allowedRoles, 'Vai trò')
          ->required('status', 'Trạng thái')->in('status', ['active', 'locked'], 'Trạng thái');

        $roleId = (int)($_POST['role_id'] ?? 4);
        $cinemaId = !empty($_POST['cinema_id']) ? (int)$_POST['cinema_id'] : null;
        if ($roleId === Auth::STAFF) {
            $v->required('cinema_id', 'Rạp phân công')->exists('cinema_id', 'cinemas', 'Rạp phân công');
        } else {
            $cinemaId = null;
        }

        $password = $_POST['password'] ?? '';
        if (!$id || $password !== '') {
            $v->required('password', 'Mật khẩu')->min('password', 6, 'Mật khẩu');
        }
        if ($id && $id === (int)Auth::user()['id'] && ($_POST['status'] ?? '') === 'locked') {
            $v->addError('status', 'Không thể tự khóa tài khoản đang đăng nhập.');
        }

        if (!$v->passes()) {
            $roles = $this->assignableRoles();
            $cinemas = $this->fetchAll("SELECT id, name FROM cinemas ORDER BY name");
            $this->render('users/form', ['user' => $user, 'roles' => $roles, 'cinemas' => $cinemas, 'errors' => $v->errors(), 'old' => $_POST], $id ? 'Sửa tài khoản' : 'Thêm tài khoản');
            return;
        }

        $fullname = trim($_POST['fullname']);
        $email = trim($_POST['email']);
        $status = $_POST['status'];

        if ($id) {
            if ($password !== '') {
                $hash = password_hash($password, PASSWORD_DEFAULT);
                $this->exec(
                    "UPDATE users SET role_id=?, fullname=?, email=?, phone=?, password=?, status=?, cinema_id=? WHERE id=?",
                    [$roleId, $fullname, $email, $phoneClean, $hash, $status, $cinemaId, $id]
                );
            } else {
                $this->exec(
                    "UPDATE users SET role_id=?, fullname=?, email=?, phone=?, status=?, cinema_id=? WHERE id=?",
                    [$roleId, $fullname, $email, $phoneClean, $status, $cinemaId, $id]
                );
            }
            log_activity('user_update', "Cập nhật tài khoản #$id ($email)");
            flash('success', 'Đã cập nhật thông tin tài khoản.');
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $this->exec(
                "INSERT INTO users (role_id, fullname, email, phone, password, status, cinema_id) VALUES (?, ?, ?, ?, ?, ?, ?)",
                [$roleId, $fullname, $email, $phoneClean, $hash, $status, $cinemaId]
            );
            log_activity('user_create', "Thêm tài khoản mới: $email");
            flash('success', 'Đã thêm tài khoản mới.');
        }
        redirect(url('users'));
    }

    public function toggleLock() {
        $this->requirePost();
        $user = $this->find((int)($_POST['id'] ?? 0));
        $this->guardTarget($user);
        if ((int)$user['id'] === (int)Auth::user()['id']) {
            flash('danger', 'Không thể tự khóa tài khoản của chính mình.');
            redirect(url('users'));
        }
        $newStatus = $user['status'] === 'active' ? 'locked' : 'active';
        $this->exec("UPDATE users SET status = ? WHERE id = ?", [$newStatus, $user['id']]);
        log_activity('user_lock', ($newStatus === 'locked' ? 'Khóa' : 'Mở khóa') . " tài khoản #{$user['id']} ({$user['email']})");
        flash('success', $newStatus === 'locked' ? 'Đã khóa tài khoản.' : 'Đã mở khóa tài khoản.');
        redirect($_SERVER['HTTP_REFERER'] ?? url('users'));
    }

    private function assignableRoles() {
        if (Auth::isSuperAdmin()) {
            return $this->fetchAll("SELECT * FROM roles ORDER BY id");
        }
        return $this->fetchAll("SELECT * FROM roles WHERE id IN (3, 4) ORDER BY id");
    }

    private function guardTarget(array $target) {
        if (!Auth::isSuperAdmin() && in_array((int)$target['role_id'], [Auth::SUPER_ADMIN, Auth::ADMIN], true) && (int)$target['id'] !== (int)Auth::user()['id']) {
            Auth::forbidden('Chỉ Quản trị tổng mới được chỉnh sửa tài khoản Quản trị viên.');
        }
    }

    private function find($id) {
        $u = $this->fetch("
            SELECT u.*, r.name AS role_name, c.name AS cinema_name
            FROM users u
            JOIN roles r ON r.id = u.role_id
            LEFT JOIN cinemas c ON c.id = u.cinema_id
            WHERE u.id = ?
        ", [$id]);
        if (!$u) {
            $this->notFound('Người dùng không tồn tại.');
        }
        return $u;
    }
}

