<?php
class MovieModel {
    private $db;

    public function __construct() {
        $this->db = Database::getConnection();
    }

    // 1. Lấy danh sách 12 thể loại theo đúng thứ tự 3 cột x 4 dòng
    public function getGenres() {
        $stmt = $this->db->query("SELECT * FROM genres ORDER BY FIELD(id, 1, 6, 3, 7, 2, 5, 8, 4, 9, 10, 11, 12), id ASC");
        return $stmt->fetchAll();
    }

    // 2. Lấy danh sách tất cả rạp chiếu
    public function getCinemas() {
        $stmt = $this->db->query("SELECT * FROM cinemas ORDER BY id ASC");
        return $stmt->fetchAll();
    }

    // 3. Lọc / Tìm kiếm phim theo Thể loại, Tên phim, Rạp chiếu, Trạng thái, Quốc gia
    public function getMovies($genreId = null, $cinemaId = null, $keyword = '', $status = 'now_showing', $country = '') {
        $sql = "SELECT DISTINCT m.*, g.name AS genre_name 
                FROM movies m 
                JOIN genres g ON m.genre_id = g.id 
                LEFT JOIN showtimes s ON m.id = s.movie_id 
                LEFT JOIN cinemas c ON s.cinema_id = c.id 
                WHERE 1=1";
        $params = [];

        if ($status === 'coming_soon') {
            $sql .= " AND m.status = 'coming_soon'";
        } elseif ($status === 'now_showing') {
            $sql .= " AND (m.status = 'now_showing' OR m.status IS NULL OR m.status = '')";
        }

        if (!empty($genreId)) {
            $sql .= " AND (m.genre_id = :genre_id OR EXISTS (SELECT 1 FROM movie_genres mg WHERE mg.movie_id = m.id AND mg.genre_id = :genre_id2))";
            $params[':genre_id'] = $genreId;
            $params[':genre_id2'] = $genreId;
        }

        if (!empty($cinemaId)) {
            $sql .= " AND s.cinema_id = :cinema_id";
            $params[':cinema_id'] = $cinemaId;
        }

        if (!empty($keyword)) {
            $sql .= " AND m.title LIKE :keyword";
            $params[':keyword'] = '%' . trim($keyword) . '%';
        }

        if (!empty($country)) {
            $sql .= " AND m.country LIKE :country";
            $params[':country'] = '%' . trim($country) . '%';
        }

        $sql .= " ORDER BY m.id ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        $movies = $stmt->fetchAll();
        foreach ($movies as &$m) {
            $this->enrichMovie($m);
        }
        unset($m);
        return $movies;
    }

    // Bổ sung thông tin tuổi, điểm đánh giá, trailer chuẩn hóa cho 1 phim
    private function enrichMovie(array &$m) {
        static $ageMap = [
            1 => 'T18', 2 => 'T18', 3 => 'T16', 4 => 'T18', 5 => 'T16',
            6 => 'T16', 7 => 'T16', 8 => 'T13', 9 => 'T18', 10 => 'T18',
            11 => 'P',  12 => 'T18', 13 => 'P',  14 => 'P',  15 => 'T18',
            16 => 'T18', 17 => 'K',  18 => 'T16', 19 => 'P', 20 => 'T13',
            21 => 'T18', 22 => 'P',  23 => 'T18', 24 => 'T16', 25 => 'T16',
            26 => 'T16', 27 => 'T16', 28 => 'T16', 29 => 'P', 30 => 'T16',
            31 => 'T18', 32 => 'T16', 33 => 'P',  34 => 'T16', 35 => 'T18',
            36 => 'T13', 37 => 'P',  38 => 'T16', 39 => 'T18', 40 => 'P'
        ];
        static $ratingMap = [
            1 => '7.2', 2 => '8.5', 3 => '8.0', 4 => '8.1', 5 => '9.5',
            6 => '9.8', 7 => '9.0', 8 => '9.2', 9 => '8.4', 10 => '9.4',
            11 => '8.3', 12 => '8.6', 13 => '9.3', 14 => '8.9', 15 => '8.7',
            16 => '8.2', 17 => '9.1', 18 => '8.5', 19 => '8.4', 20 => '8.8',
            21 => '8.6', 22 => '9.2', 23 => '8.7', 24 => '8.9', 25 => '8.5',
            26 => '8.7', 27 => '9.6', 28 => '8.5', 29 => '9.3', 30 => '8.9',
            31 => '8.6', 32 => '8.5', 33 => '8.7', 34 => '8.4', 35 => '8.5',
            36 => '8.6', 37 => '8.9', 38 => '8.5', 39 => '8.8', 40 => '8.9'
        ];
        static $trailerMap = [
            1 => 'T2agdzhXOaY', 2 => 'NzOUpcA3fSg', 3 => 'N_jtjt1xb-o', 4 => 'RanFyuYyxdQ', 5 => 'ZctQf1MbyBQ',
            6 => 'R5jcEBVBEbQ', 7 => '_5yyeC_h1tM', 8 => 'AgTzZDGYghA', 9 => 'kGdMu8SX2ss', 10 => 'fdBG1DoOj3c',
            11 => '4bsSeoSNeyY', 12 => 'B3itnSt3GQI', 13 => 'TwY9c9XPNnQ', 14 => 'GrhetptSIbs', 15 => 'aaGtoBj7ukk',
            16 => 'V_p3qpDUuz4', 17 => '0169_rL0EPo', 18 => 'M6OiLrxFkF4', 19 => 'KDGuBlhrqjg', 20 => 'n7ssF8XsHQ4',
            21 => '4zMvCgwhoww', 22 => 'YjvMBEpe1Pc', 23 => '3SqbRg7flcE', 24 => 'm_uI6mrC_LQ', 25 => '-q1FYNMQBeU',
            26 => 'tKGhxMi50y8', 27 => '72fG1MtGgHc', 28 => 'AFkKZXbzHdI', 29 => 'D6vLPsyMSUY', 30 => 'jfljcYRvkmg'
        ];

        $id = (int)($m['id'] ?? 0);
        $m['age_badge'] = !empty($m['age_rating']) ? $m['age_rating'] : ($ageMap[$id] ?? 'T18');
        $m['rating'] = ($id === 1) ? '7.0' : ($ratingMap[$id] ?? '8.5');
        $m['votes'] = ($id === 1) ? 516 : (120 + (($id * 37) % 450));

        $ytId = $trailerMap[$id] ?? 'T2agdzhXOaY';
        if (!empty($m['trailer'])) {
            if (preg_match('/(?:v=|youtu\.be\/|embed\/)([A-Za-z0-9_-]{6,20})/', $m['trailer'], $matches)) {
                $ytId = $matches[1];
            } elseif (preg_match('/^[A-Za-z0-9_-]{6,20}$/', $m['trailer'])) {
                $ytId = $m['trailer'];
            }
        }
        $m['trailer_id'] = $ytId;
        $m['trailer_embed'] = 'https://www.youtube.com/embed/' . $ytId;
        $m['trailer_url'] = 'https://www.youtube.com/watch?v=' . $ytId;
    }

    // 4. Lấy chi tiết 1 bộ phim
    public function getMovieById($id) {
        $stmt = $this->db->prepare("
            SELECT m.*, g.name AS genre_name 
            FROM movies m 
            JOIN genres g ON m.genre_id = g.id 
            WHERE m.id = ?
        ");
        $stmt->execute([$id]);
        $movie = $stmt->fetch();
        if ($movie) {
            $gStmt = $this->db->prepare("
                SELECT g.id, g.name
                FROM movie_genres mg
                JOIN genres g ON g.id = mg.genre_id
                WHERE mg.movie_id = ?
                ORDER BY (g.id = ?) DESC, FIELD(g.id, 1, 6, 3, 7, 2, 5, 8, 4, 9, 10, 11, 12), g.id ASC
            ");
            $gStmt->execute([$id, (int)$movie['genre_id']]);
            $genreRows = $gStmt->fetchAll();
            if (!empty($genreRows)) {
                $movie['genres_list'] = $genreRows;
                $movie['genre_name'] = implode(', ', array_column($genreRows, 'name'));
            } else {
                $movie['genres_list'] = [['id' => (int)$movie['genre_id'], 'name' => $movie['genre_name'] ?? 'Tình Cảm']];
            }
            $this->enrichMovie($movie);
        }
        return $movie;
    }

    // 5. Lấy danh sách suất chiếu của phim (nhóm theo rạp hoặc lọc theo rạp)
    public function getShowtimesByMovie($movieId, $cinemaId = null) {
        require_once __DIR__ . '/../services/ShowtimeSyncService.php';
        ShowtimeSyncService::ensureRollingWindow($this->db);

        $sql = "SELECT s.*, c.name AS cinema_name, c.address AS cinema_address 
                FROM showtimes s 
                JOIN cinemas c ON s.cinema_id = c.id 
                WHERE s.movie_id = ?";
        $params = [$movieId];

        if (!empty($cinemaId)) {
            $sql .= " AND s.cinema_id = ?";
            $params[] = $cinemaId;
        }

        $sql .= " ORDER BY c.id ASC, s.show_date ASC, s.show_time ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    // 5b. Lấy tất cả suất chiếu nhóm theo movie_id để hiển thị ngay khi click vào poster phim
    public function getAllShowtimesGrouped($cinemaId = null) {
        require_once __DIR__ . '/../services/ShowtimeSyncService.php';
        ShowtimeSyncService::ensureRollingWindow($this->db);

        $sql = "SELECT s.*, c.name AS cinema_name, c.address AS cinema_address 
                FROM showtimes s 
                JOIN cinemas c ON s.cinema_id = c.id 
                WHERE 1=1";
        $params = [];
        if (!empty($cinemaId)) {
            $sql .= " AND s.cinema_id = ?";
            $params[] = $cinemaId;
        }
        $sql .= " ORDER BY s.movie_id ASC, c.id ASC, s.show_date ASC, s.show_time ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        $all = $stmt->fetchAll();
        $grouped = [];
        foreach ($all as $st) {
            $st['formatted_time'] = substr($st['show_time'], 0, 5);
            $st['formatted_price'] = number_format($st['price'], 0, ',', '.') . 'đ';
            $grouped[$st['movie_id']][] = $st;
        }
        return $grouped;
    }

    // 6. Lấy thông tin chi tiết 1 suất chiếu kèm phim, rạp và cấu hình phòng chiếu
    public function getShowtimeDetail($showtimeId) {
        $stmt = $this->db->prepare("
            SELECT s.*, m.title AS movie_title, m.poster, m.duration, g.name AS genre_name,
                   c.name AS cinema_name, c.address AS cinema_address,
                   r.rows_count, r.cols_count, r.capacity, r.seat_layout, r.room_type
            FROM showtimes s
            JOIN movies m ON s.movie_id = m.id
            JOIN genres g ON m.genre_id = g.id
            JOIN cinemas c ON s.cinema_id = c.id
            LEFT JOIN rooms r ON r.id = s.room_id
            WHERE s.id = ?
        ");
        $stmt->execute([$showtimeId]);
        $st = $stmt->fetch();
        if ($st) {
            if (empty($st['rows_count']) || empty($st['cols_count'])) {
                $roomStmt = $this->db->prepare("SELECT name, rows_count, cols_count, capacity, seat_layout, room_type FROM rooms WHERE cinema_id = ? AND status = 'active' ORDER BY id ASC");
                $roomStmt->execute([(int)$st['cinema_id']]);
                $cinemaRooms = $roomStmt->fetchAll();
                if (!$cinemaRooms) {
                    $roomStmt = $this->db->prepare("SELECT name, rows_count, cols_count, capacity, seat_layout, room_type FROM rooms WHERE cinema_id = ? ORDER BY id ASC");
                    $roomStmt->execute([(int)$st['cinema_id']]);
                    $cinemaRooms = $roomStmt->fetchAll();
                }
                if ($cinemaRooms) {
                    $matched = null;
                    foreach ($cinemaRooms as $cr) {
                        if (strcasecmp($cr['name'], (string)$st['room_name']) === 0) {
                            $matched = $cr;
                            break;
                        }
                    }
                    if (!$matched) {
                        $idx = preg_match('/(\d+)/', (string)($st['room_name'] ?? ''), $m)
                            ? max(0, ((int)$m[1] - 1)) % count($cinemaRooms)
                            : ((int)$st['id']) % count($cinemaRooms);
                        $matched = $cinemaRooms[$idx];
                    }
                    $st['room_name'] = $matched['name'];
                    $st['rows_count'] = $matched['rows_count'];
                    $st['cols_count'] = $matched['cols_count'];
                    $st['capacity'] = $matched['capacity'];
                    $st['seat_layout'] = $matched['seat_layout'];
                    $st['room_type'] = $matched['room_type'];
                }
            }
            $ageMap = [
                1 => 'T18',
                2 => 'T18',
                3 => 'T16',
                4 => 'T18',
                5 => 'T16',
                6 => 'T16',
                7 => 'T16',
                8 => 'T13',
                9 => 'T18',
                10 => 'T18',
                11 => 'P',
                12 => 'T18',
                13 => 'P',
                14 => 'P',
                15 => 'T18',
                16 => 'T18',
                17 => 'K',
                18 => 'T16',
                19 => 'P',
                20 => 'T13',
                21 => 'T18',
                22 => 'P',
                23 => 'T18',
                24 => 'T16',
                25 => 'T16',
                26 => 'T16',
                27 => 'T16',
                28 => 'T16',
                29 => 'P',
                30 => 'T16'
            ];
            $st['age_badge'] = $ageMap[$st['movie_id']] ?? 'T18';
        }
        return $st;
    }

    // 7. Lấy dữ liệu Mega Menu cho mục "Phim ▾" trên thanh điều hướng
    public function getMegaMenuMovies() {
        $targetIds = [1, 2, 3, 7, 38, 40, 35, 34, 5, 6, 8, 10];
        $placeholders = implode(',', array_fill(0, count($targetIds), '?'));
        $stmt = $this->db->prepare("SELECT * FROM movies WHERE id IN ($placeholders)");
        $stmt->execute($targetIds);
        $byId = [];
        foreach ($stmt->fetchAll() as $m) {
            $this->enrichMovie($m);
            $byId[(int)$m['id']] = $m;
        }

        $pick = function (array $ids) use ($byId) {
            $list = [];
            foreach ($ids as $id) {
                if (isset($byId[$id])) {
                    $list[] = $byId[$id];
                }
            }
            return $list;
        };

        return [
            'now_showing' => $pick([1, 2, 3, 7]),    // Chị Chị Em Em 3, Trại Buôn Người, Án Mạng Karaoke, Bóng Ma Nhà Hát
            'coming_soon' => $pick([38, 40, 35, 34]), // Loạn Thế, Gatto, Nhất Quỷ Nhì Ma, Trên Con Đường Mới
            'favorite'    => $pick([5, 6, 8, 10])     // Godzilla Trừ Không, Hope Vùng Tử Địa, Conan Thiên Thần Sa Ngã Trên Xa Lộ, Thiên Đường Tăm Tối
        ];
    }

    // 8. Lấy 3 phim đang chiếu ngẫu nhiên cho cột bên phải trang chi tiết (không trùng phim hiện tại & không lặp lượt trước)
    public function getRandomSidebarMovies($excludeId, $limit = 3) {
        $all = $this->getMovies(null, null, '', 'now_showing');
        $lastIds = $_SESSION['last_sidebar_movie_ids'] ?? [];

        $fresh = [];
        $fallback = [];
        foreach ($all as $m) {
            $mId = (int)$m['id'];
            if ($mId === (int)$excludeId) {
                continue;
            }
            if (!in_array($mId, $lastIds, true)) {
                $fresh[] = $m;
            } else {
                $fallback[] = $m;
            }
        }

        shuffle($fresh);
        shuffle($fallback);
        $picked = array_slice(array_merge($fresh, $fallback), 0, $limit);
        $_SESSION['last_sidebar_movie_ids'] = array_map(function($m) { return (int)$m['id']; }, $picked);

        return $picked;
    }
}

