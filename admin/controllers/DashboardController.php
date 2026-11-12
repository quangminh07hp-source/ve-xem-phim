<?php
class DashboardController extends AdminController {
    protected $permission = 'dashboard';

    public function index() {
        $scope = Auth::cinemaScope();
        $cinemaWhere = $scope !== null ? " AND s.cinema_id = $scope" : '';
        $revStatuses = "'" . implode("','", REVENUE_STATUSES) . "'";

        $totalRevenue = (int)$this->value("
            SELECT COALESCE(SUM(b.total_price), 0)
            FROM bookings b
            JOIN showtimes s ON s.id = b.showtime_id
            WHERE b.status IN ($revStatuses) $cinemaWhere
        ");

        $bookingRows = $this->fetchAll("
            SELECT b.seats
            FROM bookings b
            JOIN showtimes s ON s.id = b.showtime_id
            WHERE b.status IN ($revStatuses) $cinemaWhere
        ");
        $totalTickets = 0;
        foreach ($bookingRows as $r) {
            $seats = array_filter(array_map('trim', explode(',', (string)$r['seats'])));
            $totalTickets += count($seats);
        }

        $totalMovies = (int)$this->value("SELECT COUNT(*) FROM movies");
        $totalUsers = (int)$this->value("SELECT COUNT(*) FROM users WHERE role_id = 4");
        $totalCinemas = (int)$this->value("SELECT COUNT(*) FROM cinemas" . ($scope !== null ? " WHERE id = $scope" : ''));
        $totalRooms = (int)$this->value("SELECT COUNT(*) FROM rooms" . ($scope !== null ? " WHERE cinema_id = $scope" : ''));

        $recentBookings = $this->fetchAll("
            SELECT b.*, u.fullname, m.title AS movie_title, c.name AS cinema_name, s.room_name, s.show_date, s.show_time
            FROM bookings b
            JOIN users u ON u.id = b.user_id
            JOIN showtimes s ON s.id = b.showtime_id
            JOIN movies m ON m.id = s.movie_id
            JOIN cinemas c ON c.id = s.cinema_id
            WHERE 1=1 $cinemaWhere
            ORDER BY b.created_at DESC
            LIMIT 8
        ");

        $upcomingShowtimes = $this->fetchAll("
            SELECT s.*, m.title AS movie_title, c.name AS cinema_name
            FROM showtimes s
            JOIN movies m ON m.id = s.movie_id
            JOIN cinemas c ON c.id = s.cinema_id
            WHERE s.show_date >= CURDATE() $cinemaWhere
            ORDER BY s.show_date ASC, s.show_time ASC
            LIMIT 8
        ");

        $this->render('dashboard/index', compact(
            'totalRevenue', 'totalTickets', 'totalMovies', 'totalUsers',
            'totalCinemas', 'totalRooms', 'recentBookings', 'upcomingShowtimes'
        ), 'Tổng quan hệ thống');
    }
}

