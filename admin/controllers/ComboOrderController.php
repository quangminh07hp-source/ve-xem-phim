<?php
class ComboOrderController extends AdminController {
    protected $permission = 'bookings';

    public function index() {
        $this->ensureTable();

        $q = trim($_GET['q'] ?? '');
        $status = $_GET['status'] ?? '';
        $cinemaName = trim($_GET['cinema_name'] ?? '');
        $date = trim($_GET['date'] ?? '');

        $where = 'WHERE 1=1';
        $params = [];
        if ($q !== '') {
            $where .= ' AND (o.order_code LIKE ? OR u.fullname LIKE ? OR u.email LIKE ? OR u.phone LIKE ? OR o.combos_text LIKE ?)';
            array_push($params, "%$q%", "%$q%", "%$q%", "%$q%", "%$q%");
        }
        if (in_array($status, ['pending', 'paid', 'cancelled'], true)) {
            $where .= ' AND o.status = ?';
            $params[] = $status;
        }
        if ($cinemaName !== '') {
            $where .= ' AND o.cinema_name = ?';
            $params[] = $cinemaName;
        }
        if ($date !== '') {
            $where .= ' AND DATE(o.created_at) = ?';
            $params[] = $date;
        }

        $from = "FROM combo_orders o
                 JOIN users u ON u.id = o.user_id
                 $where";

        [$page, $pages, $offset, $total] = paginate("SELECT COUNT(*) $from", $params);
        $orders = $this->fetchAll("
            SELECT o.*, u.fullname, u.email, u.phone
            $from
            ORDER BY o.created_at DESC
            LIMIT 15 OFFSET $offset
        ", $params);

        $cinemas = $this->allowedCinemas();
        $this->render('combo_orders/index', compact('orders', 'cinemas', 'q', 'status', 'cinemaName', 'date', 'page', 'pages', 'total'), 'Lịch sử đồ ăn & Combo');
    }

    public function updateStatus() {
        $this->requirePost();
        $this->ensureTable();
        $id = (int)($_POST['id'] ?? 0);
        $newStatus = $_POST['status'] ?? '';

        $map = [
            'pending'   => 'Chờ thanh toán',
            'paid'      => 'Đã thanh toán',
            'cancelled' => 'Chưa thanh toán',
        ];
        if (!isset($map[$newStatus])) {
            flash('error', 'Trạng thái không hợp lệ.');
            redirect(url('combo_orders'));
        }

        $this->exec(
            "UPDATE combo_orders SET status = ?, payment_status = ? WHERE id = ?",
            [$newStatus, $map[$newStatus], $id]
        );
        flash('success', 'Đã cập nhật trạng thái đơn đồ ăn.');
        redirect(url('combo_orders'));
    }

    public function delete() {
        $this->requirePost();
        $this->ensureTable();
        $id = (int)($_POST['id'] ?? 0);
        $this->exec("DELETE FROM combo_orders WHERE id = ?", [$id]);
        flash('success', 'Đã xóa đơn đồ ăn.');
        redirect(url('combo_orders'));
    }

    private function ensureTable() {
        $this->db->exec("
            CREATE TABLE IF NOT EXISTS combo_orders (
                id INT AUTO_INCREMENT PRIMARY KEY,
                order_code VARCHAR(32) NOT NULL,
                user_id INT NOT NULL,
                cinema_name VARCHAR(255) NOT NULL,
                combos_text TEXT NOT NULL,
                discount_amount INT NOT NULL DEFAULT 0,
                total_price INT NOT NULL DEFAULT 0,
                transfer_content VARCHAR(100) NULL,
                payment_status VARCHAR(50) NOT NULL DEFAULT 'Chờ thanh toán',
                status VARCHAR(30) NOT NULL DEFAULT 'pending',
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                INDEX idx_combo_user (user_id)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
        ");
    }
}
