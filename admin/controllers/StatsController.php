<?php
class StatsController extends AdminController {
    protected $permission = 'stats';

    public function index() {
        $groupBy = $_GET['group'] ?? 'day';
        if (!in_array($groupBy, ['day', 'month', 'year'], true)) {
            $groupBy = 'day';
        }
        $from = $_GET['from'] ?? date('Y-m-d', strtotime('-30 days'));
        $to = $_GET['to'] ?? date('Y-m-d');
        $cinemaId = (int)($_GET['cinema_id'] ?? 0);

        $scope = Auth::cinemaScope();
        if ($scope !== null) {
            $cinemaId = $scope;
        }

        $revStatuses = "'" . implode("','", REVENUE_STATUSES) . "'";
        $where = "WHERE b.status IN ($revStatuses) AND DATE(b.created_at) BETWEEN ? AND ?";
        $params = [$from, $to];
        if ($cinemaId > 0) {
            $where .= " AND s.cinema_id = ?";
            $params[] = $cinemaId;
        }

        $rows = $this->fetchAll("
            SELECT b.total_price, b.seats, DATE(b.created_at) AS d,
                   m.id AS movie_id, m.title AS movie_title,
                   c.id AS cinema_id, c.name AS cinema_name
            FROM bookings b
            JOIN showtimes s ON s.id = b.showtime_id
            JOIN movies m ON m.id = s.movie_id
            JOIN cinemas c ON c.id = s.cinema_id
            $where
            ORDER BY b.created_at ASC
        ", $params);

        $totalRevenue = 0;
        $totalTickets = 0;
        $series = [];
        $movieStats = [];
        $cinemaStats = [];

        foreach ($rows as $r) {
            $seats = array_filter(array_map('trim', explode(',', (string)$r['seats'])));
            $ticketCount = max(1, count($seats));
            $price = (int)$r['total_price'];

            $totalRevenue += $price;
            $totalTickets += $ticketCount;

            $key = $groupBy === 'year' ? substr($r['d'], 0, 4) : ($groupBy === 'month' ? substr($r['d'], 0, 7) : $r['d']);
            if (!isset($series[$key])) {
                $series[$key] = ['revenue' => 0, 'tickets' => 0];
            }
            $series[$key]['revenue'] += $price;
            $series[$key]['tickets'] += $ticketCount;

            $mid = (int)$r['movie_id'];
            if (!isset($movieStats[$mid])) {
                $movieStats[$mid] = ['title' => $r['movie_title'], 'tickets' => 0, 'revenue' => 0];
            }
            $movieStats[$mid]['tickets'] += $ticketCount;
            $movieStats[$mid]['revenue'] += $price;

            $cid = (int)$r['cinema_id'];
            if (!isset($cinemaStats[$cid])) {
                $cinemaStats[$cid] = ['name' => $r['cinema_name'], 'tickets' => 0, 'revenue' => 0];
            }
            $cinemaStats[$cid]['tickets'] += $ticketCount;
            $cinemaStats[$cid]['revenue'] += $price;
        }

        uasort($movieStats, fn($a, $b) => $b['tickets'] <=> $a['tickets']);
        uasort($cinemaStats, fn($a, $b) => $b['revenue'] <=> $a['revenue']);

        // Tính tỷ lệ ghế được đặt = tổng ghế đã đặt / tổng sức chứa các suất chiếu đã có phát sinh hoặc trong kỳ
        $capSql = "SELECT COALESCE(SUM(COALESCE(r.capacity, 40)), 0)
                   FROM showtimes s
                   LEFT JOIN rooms r ON r.id = s.room_id
                   WHERE s.show_date BETWEEN ? AND ?" . ($cinemaId > 0 ? " AND s.cinema_id = ?" : '');
        $totalCapacity = (int)$this->value($capSql, $params);
        if ($totalCapacity === 0) {
            $totalCapacity = (int)$this->value(
                "SELECT COALESCE(SUM(COALESCE(r.capacity, 40)), 0) FROM showtimes s LEFT JOIN rooms r ON r.id = s.room_id"
                . ($cinemaId > 0 ? " WHERE s.cinema_id = $cinemaId" : '')
            );
        }
        $occupancyRate = $totalCapacity > 0 ? round(($totalTickets / $totalCapacity) * 100, 2) : 0;

        $totalMovies = (int)$this->value("SELECT COUNT(*) FROM movies");
        $totalUsers = (int)$this->value("SELECT COUNT(*) FROM users WHERE role_id = 4");
        $cinemas = $this->allowedCinemas();

        $this->render('stats/index', compact(
            'groupBy', 'from', 'to', 'cinemaId', 'cinemas',
            'totalRevenue', 'totalTickets', 'totalMovies', 'totalUsers',
            'occupancyRate', 'totalCapacity', 'series', 'movieStats', 'cinemaStats'
        ), 'Thống kê & Báo cáo');
    }
}

