<?php
class CinemaController extends AdminController {
    protected $permission = 'cinemas';

    public function index() {
        $q = trim($_GET['q'] ?? '');
        $status = $_GET['status'] ?? '';
        $where = ' WHERE 1=1';
        $params = [];

        $scope = Auth::cinemaScope();
        if ($scope !== null) {
            $where .= ' AND c.id = ?';
            $params[] = $scope;
        }
        if ($q !== '') {
            $where .= ' AND (c.name LIKE ? OR c.address LIKE ? OR c.phone LIKE ?)';
            array_push($params, "%$q%", "%$q%", "%$q%");
        }
        if (in_array($status, ['active', 'inactive'], true)) {
            $where .= ' AND c.status = ?';
            $params[] = $status;
        }

        [$page, $pages, $offset, $total] = paginate("SELECT COUNT(*) FROM cinemas c $where", $params, 20);
        $cinemas = $this->fetchAll("SELECT c.*,
                (SELECT COUNT(*) FROM rooms r WHERE r.cinema_id = c.id) AS room_count,
                (SELECT COUNT(*) FROM showtimes s WHERE s.cinema_id = c.id AND s.show_date >= CURDATE()) AS upcoming_showtimes
            FROM cinemas c $where ORDER BY c.id ASC LIMIT 20 OFFSET $offset", $params);

        $this->render('cinemas/index', compact('cinemas', 'q', 'status', 'page', 'pages', 'total'), 'Quản lý rạp');
    }

    public function create() {
        if (Auth::cinemaScope() !== null) {
            Auth::forbidden('Nhân viên rạp không được thêm rạp mới.');
        }
        $this->render('cinemas/form', ['cinema' => null, 'errors' => [], 'old' => []], 'Thêm rạp mới');
    }

    public function edit() {
        $cinema = $this->find((int)($_GET['id'] ?? 0));
        $this->render('cinemas/form', ['cinema' => $cinema, 'errors' => [], 'old' => $cinema], 'Sửa rạp: ' . $cinema['name']);
    }

    public function save() {
        $this->requirePost();
        $id = (int)($_POST['id'] ?? 0);
        $cinema = $id ? $this->find($id) : null;
        if (!$id && Auth::cinemaScope() !== null) {
            Auth::forbidden('Nhân viên rạp không được thêm rạp mới.');
        }

        $v = new Validator($_POST);
        $v->required('name', 'Tên rạp')->max('name', 150, 'Tên rạp')->unique('name', 'cinemas', 'name', 'Tên rạp', $id)
          ->required('address', 'Địa chỉ')->max('address', 255, 'Địa chỉ')
          ->required('phone', 'Số điện thoại')->max('phone', 20, 'Số điện thoại')
          ->required('status', 'Trạng thái')->in('status', ['active', 'inactive'], 'Trạng thái');

        [$image, $imgError] = Uploader::image('image', 'cinemas');
        if ($imgError) {
            $v->addError('image', 'Ảnh rạp: ' . $imgError);
        }

        if (!$v->passes()) {
            Uploader::delete($image);
            $this->render('cinemas/form', ['cinema' => $cinema, 'errors' => $v->errors(), 'old' => $_POST], $id ? 'Sửa rạp' : 'Thêm rạp mới');
            return;
        }

        $data = [
            trim($_POST['name']),
            trim($_POST['address']),
            preg_replace('/[\s.\-]/', '', $_POST['phone']),
            $_POST['status'],
        ];

        if ($id) {
            $newImage = $image ?: $cinema['image'];
            $this->exec("UPDATE cinemas SET name = ?, address = ?, phone = ?, status = ?, image = ? WHERE id = ?", array_merge($data, [$newImage, $id]));
            if ($image) {
                Uploader::delete($cinema['image']);
            }
            log_activity('cinema_update', "Cập nhật rạp #$id: {$data[0]}");
            flash('success', 'Đã cập nhật thông tin rạp.');
        } else {
            $this->exec("INSERT INTO cinemas (name, address, phone, status, image) VALUES (?, ?, ?, ?, ?)", array_merge($data, [$image]));
            log_activity('cinema_create', "Thêm rạp: {$data[0]}");
            flash('success', 'Đã thêm rạp mới.');
        }
        redirect(url('cinemas'));
    }

    public function delete() {
        $this->requirePost();
        if (Auth::cinemaScope() !== null) {
            Auth::forbidden('Nhân viên rạp không được xóa rạp.');
        }
        $cinema = $this->find((int)($_POST['id'] ?? 0));

        $rooms = (int)$this->value("SELECT COUNT(*) FROM rooms WHERE cinema_id = ?", [$cinema['id']]);
        $showtimes = (int)$this->value("SELECT COUNT(*) FROM showtimes WHERE cinema_id = ?", [$cinema['id']]);
        if ($rooms > 0 || $showtimes > 0) {
            flash('danger', "Không thể xóa rạp \"{$cinema['name']}\" vì đang có $rooms phòng chiếu và $showtimes suất chiếu. Hãy chuyển trạng thái sang \"Ngừng hoạt động\".");
            redirect(url('cinemas'));
        }

        $this->exec("UPDATE users SET cinema_id = NULL WHERE cinema_id = ?", [$cinema['id']]);
        $this->exec("DELETE FROM cinemas WHERE id = ?", [$cinema['id']]);
        Uploader::delete($cinema['image']);
        log_activity('cinema_delete', "Xóa rạp #{$cinema['id']}: {$cinema['name']}");
        flash('success', 'Đã xóa rạp.');
        redirect(url('cinemas'));
    }

    private function find($id) {
        $cinema = $this->fetch("SELECT * FROM cinemas WHERE id = ?", [$id]);
        if (!$cinema) {
            $this->notFound('Rạp không tồn tại.');
        }
        Auth::ensureCinema($cinema['id']);
        return $cinema;
    }
}

