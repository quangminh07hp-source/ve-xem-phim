<?php
class MovieModel {
    private $db;

    public function __construct() {
        $this->db = Database::getConnection();
    }

    // 1. Lấy danh sách tất cả thể loại
    public function getGenres() {
        $stmt = $this->db->query("SELECT * FROM genres ORDER BY id ASC");
        return $stmt->fetchAll();
    }

    // 2. Lấy danh sách tất cả rạp chiếu
    public function getCinemas() {
        $stmt = $this->db->query("SELECT * FROM cinemas ORDER BY id ASC");
        return $stmt->fetchAll();
    }

    // 3. Lọc / Tìm kiếm phim theo Thể loại, Tên phim, Rạp chiếu
    public function getMovies($genreId = null, $cinemaId = null, $keyword = '') {
        $sql = "SELECT DISTINCT m.*, g.name AS genre_name 
                FROM movies m 
                JOIN genres g ON m.genre_id = g.id 
                LEFT JOIN showtimes s ON m.id = s.movie_id 
                LEFT JOIN cinemas c ON s.cinema_id = c.id 
                WHERE 1=1";
        $params = [];

        if (!empty($genreId)) {
            $sql .= " AND m.genre_id = :genre_id";
            $params[':genre_id'] = $genreId;
        }

        if (!empty($cinemaId)) {
            $sql .= " AND s.cinema_id = :cinema_id";
            $params[':cinema_id'] = $cinemaId;
        }

        if (!empty($keyword)) {
            $sql .= " AND m.title LIKE :keyword";
            $params[':keyword'] = '%' . trim($keyword) . '%';
        }

        $sql .= " ORDER BY m.id ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        $movies = $stmt->fetchAll();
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
        $trailerMap = [
            1 => 'T2agdzhXOaY', // Chị Chị Em Em 3
            2 => 'NzOUpcA3fSg', // Trại Buôn Người
            3 => 'N_jtjt1xb-o', // Án Mạng Karaoke
            4 => 'RanFyuYyxdQ', // Bò Sữa Bay
            5 => 'ZctQf1MbyBQ', // Godzilla Trừ Không
            6 => 'R5jcEBVBEbQ', // Hope Vùng Tử Địa
            7 => '_5yyeC_h1tM', // Bóng Ma Nhà Hát
            8 => 'AgTzZDGYghA', // Conan Thiên Thần Sa Ngã Trên Xa Lộ
            9 => 'kGdMu8SX2ss', // Clayface
            10 => 'fdBG1DoOj3c', // Thiên Đường Tăm Tối
            11 => '4bsSeoSNeyY', // MINIONS & Quái Vật
            12 => 'xVVZvSybaEc', // Quỷ Ăn Tạng 4: Hổ Tinh
            13 => 'TwY9c9XPNnQ', // Toy Story 5
            14 => 'GrhetptSIbs', // Shaun the Sheep: Quái Lạ Ghé Nhà
            15 => 'aaGtoBj7ukk', // Verity: Bí Mật Bị Chôn Vùi
            16 => 'V_p3qpDUuz4', // Heo Năm Móng
            17 => '5_sQ_g3Wv7Y', // Hành Trình Của MOANA
            18 => 'M6OiLrxFkF4', // Phim Street Fighter
            19 => 'KDGuBlhrqjg', // Doraemon: Nobita và Lâu Đài Dưới Đáy Biển
            20 => 'n7ssF8XsHQ4', // Hộ Linh Tráng Sĩ
            21 => 'Dr4C2AIUuIs', // Vùng Đất Quỷ Dữ
            22 => 'YjvMBEpe1Pc', // Cú Nhảy Kỳ Diệu
            23 => '3SqbRg7flcE', // Út Lan 2
            24 => 'm_uI6mrC_LQ', // Anh Hùng
            25 => 'vklh0dD-Jiw', // Truy Tìm Long Diên Hương
            26 => 'tKGhxMi50y8', // Backrooms: Thực Thể Quỷ Quyệt
            27 => '72fG1MtGgHc', // The Odyssey
            28 => 'AFkKZXbzHdI', // Phí Phông: Quỷ Máu Rừng Thiêng
            29 => 'D6vLPsyMSUY', // Tiểu Yêu Quái Núi Lãng Lãng
            30 => 'jfljcYRvkmg'  // Hẹn Em Ngày Nhật Thực
        ];
        $ratingMap = [
            1 => '7.2', // Chị Chị Em Em 3
            2 => '8.5', // Trại Buôn Người
            3 => '8.0', // Án Mạng Karaoke
            4 => '8.1', // Bò Sữa Bay
            5 => '9.5', // Godzilla Trừ Không
            6 => '9.8', // Hope Vùng Tử Địa
            7 => '9.0', // Bóng Ma Nhà Hát
            8 => '9.2', // Conan Thiên Thần Sa Ngã Trên Xa Lộ
            9 => '8.4', // Clayface
            10 => '9.4', // Thiên Đường Tăm Tối
            11 => '8.3', // MINIONS & Quái Vật
            12 => '8.6', // Quỷ Ăn Tạng 4: Hổ Tinh
            13 => '9.3', // Toy Story 5
            14 => '8.9', // Shaun the Sheep: Quái Lạ Ghé Nhà
            15 => '8.7', // Verity: Bí Mật Bị Chôn Vùi
            16 => '8.2', // Heo Năm Móng
            17 => '9.1', // Hành Trình Của MOANA
            18 => '8.5', // Phim Street Fighter
            19 => '8.4', // Doraemon: Nobita và Lâu Đài Dưới Đáy Biển
            20 => '8.8', // Hộ Linh Tráng Sĩ
            21 => '8.6', // Vùng Đất Quỷ Dữ
            22 => '9.2', // Cú Nhảy Kỳ Diệu
            23 => '8.7', // Út Lan 2
            24 => '8.9', // Anh Hùng
            25 => '8.5', // Truy Tìm Long Diên Hương
            26 => '8.7', // Backrooms: Thực Thể Quỷ Quyệt
            27 => '9.6', // The Odyssey
            28 => '8.5', // Phí Phông: Quỷ Máu Rừng Thiêng
            29 => '9.3', // Tiểu Yêu Quái Núi Lãng Lãng
            30 => '8.9'  // Hẹn Em Ngày Nhật Thực
        ];
        foreach ($movies as &$m) {
            $m['age_badge'] = !empty($m['age_rating']) ? $m['age_rating'] : ($ageMap[$m['id']] ?? 'T18');
            $m['rating'] = $ratingMap[$m['id']] ?? '8.5';
            $ytId = $trailerMap[$m['id']] ?? 'T2agdzhXOaY';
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
        return $movies;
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
            $trailerMap = [
                1 => 'T2agdzhXOaY',
                2 => 'NzOUpcA3fSg',
                3 => 'N_jtjt1xb-o',
                4 => 'RanFyuYyxdQ',
                5 => 'ZctQf1MbyBQ',
                6 => 'R5jcEBVBEbQ',
                7 => '_5yyeC_h1tM',
                8 => 'AgTzZDGYghA',
                9 => 'kGdMu8SX2ss',
                10 => 'fdBG1DoOj3c',
                11 => '4bsSeoSNeyY',
                12 => 'xVVZvSybaEc',
                13 => 'TwY9c9XPNnQ',
                14 => 'GrhetptSIbs',
                15 => 'aaGtoBj7ukk',
                16 => 'V_p3qpDUuz4',
                17 => '5_sQ_g3Wv7Y',
                18 => 'M6OiLrxFkF4',
                19 => 'KDGuBlhrqjg',
                20 => 'n7ssF8XsHQ4',
                21 => 'Dr4C2AIUuIs',
                22 => 'YjvMBEpe1Pc',
                23 => '3SqbRg7flcE',
                24 => 'm_uI6mrC_LQ',
                25 => 'vklh0dD-Jiw',
                26 => 'tKGhxMi50y8',
                27 => '72fG1MtGgHc',
                28 => 'AFkKZXbzHdI',
                29 => 'D6vLPsyMSUY',
                30 => 'jfljcYRvkmg'
            ];
            $movie['age_badge'] = !empty($movie['age_rating']) ? $movie['age_rating'] : ($ageMap[$movie['id']] ?? 'T18');
            $ytId = $trailerMap[$movie['id']] ?? 'T2agdzhXOaY';
            if (!empty($movie['trailer'])) {
                if (preg_match('/(?:v=|youtu\.be\/|embed\/)([A-Za-z0-9_-]{6,20})/', $movie['trailer'], $matches)) {
                    $ytId = $matches[1];
                } elseif (preg_match('/^[A-Za-z0-9_-]{6,20}$/', $movie['trailer'])) {
                    $ytId = $movie['trailer'];
                }
            }
            $movie['trailer_id'] = $ytId;
            $movie['trailer_embed'] = 'https://www.youtube.com/embed/' . $ytId;
            $movie['trailer_url'] = 'https://www.youtube.com/watch?v=' . $ytId;
        }
        return $movie;
    }

    // 5. Lấy danh sách suất chiếu của phim (nhóm theo rạp hoặc lọc theo rạp)
    public function getShowtimesByMovie($movieId, $cinemaId = null) {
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

    // 6. Lấy thông tin chi tiết 1 suất chiếu kèm phim và rạp
    public function getShowtimeDetail($showtimeId) {
        $stmt = $this->db->prepare("
            SELECT s.*, m.title AS movie_title, m.poster, m.duration, g.name AS genre_name,
                   c.name AS cinema_name, c.address AS cinema_address
            FROM showtimes s
            JOIN movies m ON s.movie_id = m.id
            JOIN genres g ON m.genre_id = g.id
            JOIN cinemas c ON s.cinema_id = c.id
            WHERE s.id = ?
        ");
        $stmt->execute([$showtimeId]);
        $st = $stmt->fetch();
        if ($st) {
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
        $stmt = $this->db->query("SELECT * FROM movies ORDER BY id ASC");
        $all = $stmt->fetchAll();

        // Bổ sung thông tin điểm đánh giá, độ tuổi (T18, T16, T13) cho sống động như mẫu
        $ratings = ['8.2', '7.2', '9.0', '8.7', '9.7', '9.5', '8.9', '7.8'];
        $ages    = ['T18', 'T18', 'T18', 'T18', 'T16', 'T13', 'T18', 'T16'];

        foreach ($all as $idx => &$m) {
            $m['rating'] = $ratings[$idx % count($ratings)];
            $m['age_badge'] = $ages[$idx % count($ages)];
        }
        unset($m);

        // Chia thành 3 nhóm 4 phim cho Mega Menu:
        // - Phim đang chiếu
        // - Phim sắp chiếu
        // - Phim được yêu thích
        $nowShowing = $all;
        $comingSoon = array_reverse($all);
        $favorite   = $all;

        return [
            'now_showing' => $nowShowing,
            'coming_soon' => $comingSoon,
            'favorite'    => $favorite
        ];
    }
}

