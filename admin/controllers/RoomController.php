<?php
class RoomController extends AdminController {
    protected $permission = 'rooms';

    public function index() {
        $cinemaId = (int)($_GET['cinema_id'] ?? 0);
        $q = trim($_GET['q'] ?? '');
        $status = $_GET['status'] ?? '';

        $where = 'WHERE 1=1';
        $params = [];
        $scope = Auth::cinemaScope();
        if ($scope !== null) {
            $where .= ' AND r.cinema_id = ?';
            $params[] = $scope;
        } elseif ($cinemaId > 0) {
            $where .= ' AND r.cinema_id = ?';
            $params[] = $cinemaId;
        }
        if ($q !== '') {
            $where .= ' AND (r.name LIKE ? OR r.room_type LIKE ? OR c.name LIKE ?)';
            array_push($params, "%$q%", "%$q%", "%$q%");
        }
        if (in_array($status, ['active', 'maintenance', 'inactive'], true)) {
            $where .= ' AND r.status = ?';
            $params[] = $status;
        }

        [$page, $pages, $offset, $total] = paginate("SELECT COUNT(*) FROM rooms r JOIN cinemas c ON c.id = r.cinema_id $where", $params, 20);
        $rooms = $this->fetchAll("
            SELECT r.*, c.name AS cinema_name,
                   (SELECT COUNT(*) FROM showtimes s WHERE s.room_id = r.id) AS showtime_count
            FROM rooms r
            JOIN cinemas c ON c.id = r.cinema_id
            $where
            ORDER BY c.id ASC, r.id ASC
            LIMIT 20 OFFSET $offset
        ", $params);

        $cinemas = $this->allowedCinemas();
        $this->render('rooms/index', compact('rooms', 'cinemas', 'cinemaId', 'q', 'status', 'page', 'pages', 'total'), 'Quản lý phòng chiếu');
    }

    public function create() {
        $cinemas = $this->allowedCinemas();
        $default = [
            'cinema_id' => $_GET['cinema_id'] ?? ($cinemas[0]['id'] ?? ''),
            'room_type' => '2D',
            'rows_count' => 5,
            'cols_count' => 8,
            'capacity' => 40,
            'status' => 'active',
            'seat_layout' => '',
        ];
        $this->render('rooms/form', ['room' => null, 'cinemas' => $cinemas, 'errors' => [], 'old' => $default], 'Thêm phòng chiếu');
    }

    public function edit() {
        $room = $this->find((int)($_GET['id'] ?? 0));
        $cinemas = $this->allowedCinemas();
        $this->render('rooms/form', ['room' => $room, 'cinemas' => $cinemas, 'errors' => [], 'old' => $room], 'Sửa phòng: ' . $room['name']);
    }

    public function save() {
        $this->requirePost();
        $id = (int)($_POST['id'] ?? 0);
        $room = $id ? $this->find($id) : null;
        $cinemaId = (int)($_POST['cinema_id'] ?? 0);
        Auth::ensureCinema($cinemaId);

        $v = new Validator($_POST);
        $v->required('cinema_id', 'Rạp chiếu')->exists('cinema_id', 'cinemas', 'Rạp chiếu')
          ->required('name', 'Tên phòng')->max('name', 100, 'Tên phòng')
          ->unique('name', 'rooms', 'name', 'Tên phòng trong rạp này', $id, ['cinema_id' => $cinemaId])
          ->required('room_type', 'Loại phòng')->in('room_type', ROOM_TYPES, 'Loại phòng')
          ->required('rows_count', 'Số hàng ghế')->integer('rows_count', 'Số hàng ghế', 1, 20)
          ->required('cols_count', 'Số cột ghế')->integer('cols_count', 'Số cột ghế', 1, 24)
          ->required('status', 'Trạng thái')->in('status', ['active', 'maintenance', 'inactive'], 'Trạng thái');

        $rows = max(1, min(20, (int)($_POST['rows_count'] ?? 5)));
        $cols = max(1, min(24, (int)($_POST['cols_count'] ?? 8)));
        $layoutRaw = trim($_POST['seat_layout'] ?? '');
        $layout = $layoutRaw ? json_decode($layoutRaw, true) : null;
        if ($layoutRaw && !is_array($layout)) {
            $v->addError('seat_layout', 'Dữ liệu sơ đồ ghế không hợp lệ.');
        }

        // Tính sức chứa thực tế từ sơ đồ ghế (trừ các vị trí lối đi/hỏng)
        $disabledCount = 0;
        $cleanLayout = [];
        if (is_array($layout)) {
            foreach ($layout as $seatCode => $type) {
                if (isset(SEAT_TYPES[$type])) {
                    $cleanLayout[$seatCode] = $type;
                    if ($type === 'disabled') {
                        $disabledCount++;
                    }
                }
            }
        }
        $capacity = max(1, $rows * $cols - $disabledCount);

        if (!$v->passes()) {
            $cinemas = $this->allowedCinemas();
            $this->render('rooms/form', ['room' => $room, 'cinemas' => $cinemas, 'errors' => $v->errors(), 'old' => $_POST], $id ? 'Sửa phòng chiếu' : 'Thêm phòng chiếu');
            return;
        }

        $name = trim($_POST['name']);
        $layoutJson = json_encode($cleanLayout, JSON_UNESCAPED_UNICODE);

        if ($id) {
            $this->exec(
                "UPDATE rooms SET cinema_id = ?, name = ?, room_type = ?, rows_count = ?, cols_count = ?, capacity = ?, seat_layout = ?, status = ? WHERE id = ?",
                [$cinemaId, $name, $_POST['room_type'], $rows, $cols, $capacity, $layoutJson, $_POST['status'], $id]
            );
            // Đồng bộ tên phòng sang bảng showtimes để giao diện khách hiển thị đúng
            $this->exec("UPDATE showtimes SET cinema_id = ?, room_name = ? WHERE room_id = ?", [$cinemaId, $name, $id]);
            log_activity('room_update', "Cập nhật phòng #$id: $name (Rạp #$cinemaId)");
            flash('success', 'Đã cập nhật thông tin và sơ đồ ghế phòng chiếu.');
        } else {
            $this->exec(
                "INSERT INTO rooms (cinema_id, name, room_type, rows_count, cols_count, capacity, seat_layout, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?)",
                [$cinemaId, $name, $_POST['room_type'], $rows, $cols, $capacity, $layoutJson, $_POST['status']]
            );
            log_activity('room_create', "Thêm phòng chiếu: $name (Rạp #$cinemaId)");
            flash('success', 'Đã thêm phòng chiếu mới.');
        }
        redirect(url('rooms', ['cinema_id' => $cinemaId]));
    }

    public function delete() {
        $this->requirePost();
        $room = $this->find((int)($_POST['id'] ?? 0));
        $showtimes = (int)$this->value("SELECT COUNT(*) FROM showtimes WHERE room_id = ?", [$room['id']]);
        if ($showtimes > 0) {
            flash('danger', "Không thể xóa phòng \"{$room['name']}\" vì đang có $showtimes suất chiếu. Hãy chuyển trạng thái sang Bảo trì hoặc Ngừng hoạt động.");
            redirect(url('rooms'));
        }
        $this->exec("DELETE FROM rooms WHERE id = ?", [$room['id']]);
        log_activity('room_delete', "Xóa phòng #{$room['id']}: {$room['name']}");
        flash('success', 'Đã xóa phòng chiếu.');
        redirect(url('rooms'));
    }

    private function find($id) {
        $room = $this->fetch("SELECT * FROM rooms WHERE id = ?", [$id]);
        if (!$room) {
            $this->notFound('Phòng chiếu không tồn tại.');
        }
        Auth::ensureCinema($room['cinema_id']);
        return $room;
    }
}

