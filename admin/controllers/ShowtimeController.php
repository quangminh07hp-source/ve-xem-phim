<?php
class ShowtimeController extends AdminController {
    protected $permission = 'showtimes';

    public function index() {
        require_once SITE_ROOT . '/services/ShowtimeSyncService.php';
        $scope = Auth::cinemaScope();
        ShowtimeSyncService::ensureRollingWindow($this->db, $scope, false);

        $cinemaId = (int)($_GET['cinema_id'] ?? 0);
        $movieId = (int)($_GET['movie_id'] ?? 0);
        $date = trim($_GET['date'] ?? '');

        $where = 'WHERE 1=1';
        $params = [];
        if ($scope !== null) {
            $where .= ' AND s.cinema_id = ?';
            $params[] = $scope;
        } elseif ($cinemaId > 0) {
            $where .= ' AND s.cinema_id = ?';
            $params[] = $cinemaId;
        }
        if ($movieId > 0) {
            $where .= ' AND s.movie_id = ?';
            $params[] = $movieId;
        }
        if ($date !== '') {
            $where .= ' AND s.show_date = ?';
            $params[] = $date;
        }

        [$page, $pages, $offset, $total] = paginate("SELECT COUNT(*) FROM showtimes s $where", $params);
        $showtimes = $this->fetchAll("
            SELECT s.*, m.title AS movie_title, m.duration, c.name AS cinema_name,
                   (SELECT COUNT(*) FROM bookings b WHERE b.showtime_id = s.id AND b.status <> 'cancelled') AS booking_count
            FROM showtimes s
            JOIN movies m ON m.id = s.movie_id
            JOIN cinemas c ON c.id = s.cinema_id
            $where
            ORDER BY (s.show_date < ?) ASC, s.show_date ASC, s.show_time ASC, s.id ASC
            LIMIT 15 OFFSET $offset
        ", array_merge($params, [date('Y-m-d')]));

        $cinemas = $this->allowedCinemas();
        $movies = $this->fetchAll("SELECT id, title FROM movies ORDER BY title");
        $this->render('showtimes/index', compact('showtimes', 'cinemas', 'movies', 'cinemaId', 'movieId', 'date', 'page', 'pages', 'total'), 'Quản lý suất chiếu');
    }

    public function create() {
        $cinemas = $this->allowedCinemas();
        $rooms = $this->allowedRooms();
        $movies = $this->fetchAll("SELECT id, title, duration FROM movies WHERE status <> 'stopped' ORDER BY title");
        $default = [
            'cinema_id' => $cinemas[0]['id'] ?? '',
            'show_date' => date('Y-m-d'),
            'show_time' => '19:00',
            'end_time'  => '21:00',
            'price'     => 90000,
        ];
        $this->render('showtimes/form', ['showtime' => null, 'cinemas' => $cinemas, 'rooms' => $rooms, 'movies' => $movies, 'errors' => [], 'old' => $default], 'Thêm suất chiếu');
    }

    public function edit() {
        $st = $this->find((int)($_GET['id'] ?? 0));
        $st['show_time'] = substr($st['show_time'], 0, 5);
        $st['end_time'] = substr($st['end_time'] ?: '23:00:00', 0, 5);
        $cinemas = $this->allowedCinemas();
        $rooms = $this->allowedRooms();
        $movies = $this->fetchAll("SELECT id, title, duration FROM movies ORDER BY title");
        $this->render('showtimes/form', ['showtime' => $st, 'cinemas' => $cinemas, 'rooms' => $rooms, 'movies' => $movies, 'errors' => [], 'old' => $st], 'Sửa suất chiếu #' . $st['id']);
    }

    public function save() {
        $this->requirePost();
        $id = (int)($_POST['id'] ?? 0);
        $st = $id ? $this->find($id) : null;

        $v = new Validator($_POST);
        $v->required('movie_id', 'Phim')->exists('movie_id', 'movies', 'Phim')
          ->required('cinema_id', 'Rạp chiếu')->exists('cinema_id', 'cinemas', 'Rạp chiếu')
          ->required('room_id', 'Phòng chiếu')->exists('room_id', 'rooms', 'Phòng chiếu')
          ->required('show_date', 'Ngày chiếu')->date('show_date', 'Ngày chiếu')
          ->required('show_time', 'Giờ bắt đầu')->time('show_time', 'Giờ bắt đầu')
          ->required('end_time', 'Giờ kết thúc')->time('end_time', 'Giờ kết thúc')
          ->required('price', 'Giá vé')->positiveMoney('price', 'Giá vé');

        $cinemaId = (int)($_POST['cinema_id'] ?? 0);
        $roomId = (int)($_POST['room_id'] ?? 0);
        $movieId = (int)($_POST['movie_id'] ?? 0);
        Auth::ensureCinema($cinemaId);

        $room = $this->fetch("SELECT * FROM rooms WHERE id = ? AND cinema_id = ?", [$roomId, $cinemaId]);
        if (!$room) {
            $v->addError('room_id', 'Phòng chiếu không thuộc rạp đã chọn.');
        } elseif ($room['status'] !== 'active') {
            $v->addError('room_id', 'Phòng chiếu đang bảo trì hoặc ngừng hoạt động.');
        }

        $movie = $this->fetch("SELECT * FROM movies WHERE id = ?", [$movieId]);
        $showDate = $_POST['show_date'] ?? '';
        $startTime = substr($_POST['show_time'] ?? '', 0, 5) . ':00';
        $endTime = substr($_POST['end_time'] ?? '', 0, 5) . ':00';

        // Kiểm tra thời gian hợp lệ
        if ($v->passes()) {
            $startSec = strtotime("1970-01-01 $startTime UTC");
            $endSec = strtotime("1970-01-01 $endTime UTC");
            $minEndSec = $startSec + ((int)$movie['duration']) * 60;

            if (!$id && $showDate < date('Y-m-d')) {
                $v->addError('show_date', 'Không được tạo suất chiếu cho ngày trong quá khứ.');
            } elseif ($endSec <= $startSec) {
                $v->addError('end_time', 'Giờ kết thúc phải lớn hơn giờ bắt đầu.');
            } elseif ($endSec < $minEndSec) {
                $v->addError('end_time', 'Khoảng thời gian suất chiếu ngắn hơn thời lượng phim (' . (int)$movie['duration'] . ' phút).');
            } else {
                // Kiểm tra trùng lịch phòng chiếu trong cùng ngày
                $conflict = $this->fetch("
                    SELECT s.*, m.title AS movie_title
                    FROM showtimes s
                    JOIN movies m ON m.id = s.movie_id
                    WHERE s.room_id = ?
                      AND s.show_date = ?
                      AND s.id <> ?
                      AND s.show_time < ?
                      AND COALESCE(s.end_time, ADDTIME(s.show_time, SEC_TO_TIME((m.duration + 15) * 60))) > ?
                    LIMIT 1
                ", [$roomId, $showDate, $id, $endTime, $startTime]);

                if ($conflict) {
                    $cStart = substr($conflict['show_time'], 0, 5);
                    $cEnd = substr($conflict['end_time'] ?: '', 0, 5);
                    $v->addError('show_time', "Trùng lịch phòng \"{$room['name']}\" với suất phim \"{$conflict['movie_title']}\" ($cStart - $cEnd).");
                }
            }
        }

        if (!$v->passes()) {
            $cinemas = $this->allowedCinemas();
            $rooms = $this->allowedRooms();
            $movies = $this->fetchAll("SELECT id, title, duration FROM movies ORDER BY title");
            $this->render('showtimes/form', ['showtime' => $st, 'cinemas' => $cinemas, 'rooms' => $rooms, 'movies' => $movies, 'errors' => $v->errors(), 'old' => $_POST], $id ? 'Sửa suất chiếu' : 'Thêm suất chiếu');
            return;
        }

        $price = (int)str_replace(['.', ',', ' '], '', (string)$_POST['price']);
        if ($id) {
            $this->exec(
                "UPDATE showtimes SET movie_id=?, cinema_id=?, room_id=?, room_name=?, show_date=?, show_time=?, end_time=?, price=? WHERE id=?",
                [$movieId, $cinemaId, $roomId, $room['name'], $showDate, $startTime, $endTime, $price, $id]
            );
            log_activity('showtime_update', "Cập nhật suất chiếu #$id ({$room['name']} $showDate $startTime)");
            flash('success', 'Đã cập nhật suất chiếu.');
        } else {
            $this->exec(
                "INSERT INTO showtimes (movie_id, cinema_id, room_id, room_name, show_date, show_time, end_time, price) VALUES (?, ?, ?, ?, ?, ?, ?, ?)",
                [$movieId, $cinemaId, $roomId, $room['name'], $showDate, $startTime, $endTime, $price]
            );
            log_activity('showtime_create', "Thêm suất chiếu ({$room['name']} $showDate $startTime)");
            flash('success', 'Đã thêm suất chiếu mới.');
        }
        redirect(url('showtimes'));
    }

    public function delete() {
        $this->requirePost();
        $st = $this->find((int)($_POST['id'] ?? 0));
        $bookings = (int)$this->value("SELECT COUNT(*) FROM bookings WHERE showtime_id = ? AND status NOT IN ('cancelled', 'refunded')", [$st['id']]);
        if ($bookings > 0) {
            flash('danger', "Không thể xóa suất chiếu này vì đã có $bookings đơn đặt vé hợp lệ.");
            redirect(url('showtimes'));
        }
        $this->exec("DELETE FROM showtimes WHERE id = ?", [$st['id']]);
        log_activity('showtime_delete', "Xóa suất chiếu #{$st['id']}");
        flash('success', 'Đã xóa suất chiếu.');
        redirect(url('showtimes'));
    }

    private function allowedRooms() {
        $scope = Auth::cinemaScope();
        if ($scope !== null) {
            return $this->fetchAll("SELECT id, cinema_id, name, room_type, status FROM rooms WHERE cinema_id = ? ORDER BY name", [$scope]);
        }
        return $this->fetchAll("SELECT id, cinema_id, name, room_type, status FROM rooms ORDER BY cinema_id, name");
    }

    private function find($id) {
        $st = $this->fetch("SELECT * FROM showtimes WHERE id = ?", [$id]);
        if (!$st) {
            $this->notFound('Suất chiếu không tồn tại.');
        }
        Auth::ensureCinema($st['cinema_id']);
        return $st;
    }
}

