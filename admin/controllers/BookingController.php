<?php
class BookingController extends AdminController {
    protected $permission = 'bookings';

    public function index() {
        $q = trim($_GET['q'] ?? '');
        $status = $_GET['status'] ?? '';
        $cinemaId = (int)($_GET['cinema_id'] ?? 0);
        $date = trim($_GET['date'] ?? '');

        $where = 'WHERE 1=1';
        $params = [];
        $scope = Auth::cinemaScope();
        if ($scope !== null) {
            $where .= ' AND s.cinema_id = ?';
            $params[] = $scope;
        } elseif ($cinemaId > 0) {
            $where .= ' AND s.cinema_id = ?';
            $params[] = $cinemaId;
        }
        if ($q !== '') {
            $where .= ' AND (b.booking_code LIKE ? OR u.fullname LIKE ? OR u.email LIKE ? OR u.phone LIKE ? OR m.title LIKE ?)';
            array_push($params, "%$q%", "%$q%", "%$q%", "%$q%", "%$q%");
        }
        if (isset(BOOKING_STATUSES[$status])) {
            $where .= ' AND b.status = ?';
            $params[] = $status;
        }
        if ($date !== '') {
            $where .= ' AND DATE(b.created_at) = ?';
            $params[] = $date;
        }

        $from = "FROM bookings b
                 JOIN users u ON u.id = b.user_id
                 JOIN showtimes s ON s.id = b.showtime_id
                 JOIN movies m ON m.id = s.movie_id
                 JOIN cinemas c ON c.id = s.cinema_id
                 $where";

        [$page, $pages, $offset, $total] = paginate("SELECT COUNT(*) $from", $params);
        $bookings = $this->fetchAll("
            SELECT b.*, u.fullname, u.email, u.phone,
                   m.title AS movie_title, c.name AS cinema_name,
                   s.room_name, s.show_date, s.show_time
            $from
            ORDER BY b.created_at DESC
            LIMIT 15 OFFSET $offset
        ", $params);

        $cinemas = $this->allowedCinemas();
        $this->render('bookings/index', compact('bookings', 'cinemas', 'q', 'status', 'cinemaId', 'date', 'page', 'pages', 'total'), 'Quản lý đặt vé');
    }

    public function detail() {
        $booking = $this->find((int)($_GET['id'] ?? 0));
        $logs = $this->fetchAll("
            SELECT l.*, u.fullname AS actor_name
            FROM booking_status_logs l
            LEFT JOIN users u ON u.id = l.changed_by
            WHERE l.booking_id = ?
            ORDER BY l.created_at DESC, l.id DESC
        ", [$booking['id']]);

        $this->render('bookings/detail', compact('booking', 'logs'), 'Đơn đặt vé: ' . $booking['booking_code']);
    }

    public function updateStatus() {
        $this->requirePost();
        $booking = $this->find((int)($_POST['id'] ?? 0));
        $newStatus = $_POST['status'] ?? '';
        $note = trim($_POST['note'] ?? '');

        $v = new Validator($_POST);
        $v->required('status', 'Trạng thái')->in('status', array_keys(BOOKING_STATUSES), 'Trạng thái')
          ->max('note', 500, 'Ghi chú');

        if (!$v->passes()) {
            flash('danger', implode(' ', $v->errors()));
            redirect(url('bookings', ['do' => 'detail', 'id' => $booking['id']]));
        }

        $oldStatus = $booking['status'];
        if ($oldStatus === $newStatus && $note === '') {
            flash('info', 'Trạng thái đơn hàng không thay đổi.');
            redirect(url('bookings', ['do' => 'detail', 'id' => $booking['id']]));
        }

        [$newLabel] = BOOKING_STATUSES[$newStatus];
        $this->exec("UPDATE bookings SET status = ?, payment_status = ? WHERE id = ?", [$newStatus, $newLabel, $booking['id']]);
        $this->exec(
            "INSERT INTO booking_status_logs (booking_id, old_status, new_status, note, changed_by) VALUES (?, ?, ?, ?, ?)",
            [$booking['id'], $oldStatus, $newStatus, $note ?: null, Auth::user()['id']]
        );
        log_activity('booking_status', "Đổi trạng thái đơn {$booking['booking_code']}: $oldStatus → $newStatus");
        flash('success', "Đã cập nhật trạng thái đơn {$booking['booking_code']} sang \"$newLabel\".");
        redirect(url('bookings', ['do' => 'detail', 'id' => $booking['id']]));
    }

    public function delete() {
        $this->requirePost();
        $booking = $this->find((int)($_POST['id'] ?? 0));

        $this->db->beginTransaction();
        try {
            $this->exec("DELETE FROM booking_status_logs WHERE booking_id = ?", [$booking['id']]);
            $this->exec("DELETE FROM bookings WHERE id = ?", [$booking['id']]);
            $this->db->commit();
        } catch (Throwable $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            flash('danger', 'Không thể xóa đơn đặt vé: ' . $e->getMessage());
            redirect(url('bookings'));
        }

        log_activity('booking_delete', "Xóa đơn đặt vé {$booking['booking_code']} (#{$booking['id']})");
        flash('success', "Đã xóa đơn đặt vé {$booking['booking_code']}.");
        redirect(url('bookings'));
    }

    private function find($id) {
        $b = $this->fetch("
            SELECT b.*, u.fullname, u.email, u.phone,
                   m.title AS movie_title, m.poster, m.duration,
                   c.name AS cinema_name, c.address AS cinema_address,
                   s.cinema_id, s.room_name, s.show_date, s.show_time, s.end_time, s.price
            FROM bookings b
            JOIN users u ON u.id = b.user_id
            JOIN showtimes s ON s.id = b.showtime_id
            JOIN movies m ON m.id = s.movie_id
            JOIN cinemas c ON c.id = s.cinema_id
            WHERE b.id = ?
        ", [$id]);
        if (!$b) {
            $this->notFound('Đơn đặt vé không tồn tại.');
        }
        Auth::ensureCinema($b['cinema_id']);
        return $b;
    }
}

