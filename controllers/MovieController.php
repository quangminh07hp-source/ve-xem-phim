<?php
class MovieController {
    private $movieModel;

    public function __construct() {
        $this->movieModel = new MovieModel();
    }

    // Trang chủ: Hiển thị thể loại, lọc/tìm kiếm phim theo tên phim, thể loại và rạp
    public function index() {
        $genreId = isset($_GET['genre_id']) && $_GET['genre_id'] !== '' ? (int)$_GET['genre_id'] : null;
        $cinemaId = isset($_GET['cinema_id']) && $_GET['cinema_id'] !== '' ? (int)$_GET['cinema_id'] : null;
        $keyword = isset($_GET['keyword']) ? trim($_GET['keyword']) : '';

        $genres = $this->movieModel->getGenres();
        $cinemas = $this->movieModel->getCinemas();
        $movies = $this->movieModel->getMovies($genreId, $cinemaId, $keyword);
        $allShowtimes = $this->movieModel->getAllShowtimesGrouped($cinemaId);

        require __DIR__ . '/../views/layout/header.php';
        require __DIR__ . '/../views/movie/index.php';
        require __DIR__ . '/../views/layout/footer.php';
    }

    // Trang chi tiết phim & Lựa chọn suất chiếu
    public function detail() {
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        $cinemaFilter = isset($_GET['cinema_id']) && $_GET['cinema_id'] !== '' ? (int)$_GET['cinema_id'] : null;

        $movie = $this->movieModel->getMovieById($id);
        if (!$movie) {
            header("Location: index.php");
            exit;
        }

        $genres = $this->movieModel->getGenres();
        $cinemas = $this->movieModel->getCinemas();
        $showtimes = $this->movieModel->getShowtimesByMovie($id, $cinemaFilter);

        // Nhóm các suất chiếu theo từng rạp để hiển thị rõ ràng
        $groupedShowtimes = [];
        foreach ($showtimes as $st) {
            $cId = $st['cinema_id'];
            if (!isset($groupedShowtimes[$cId])) {
                $groupedShowtimes[$cId] = [
                    'cinema_name' => $st['cinema_name'],
                    'cinema_address' => $st['cinema_address'],
                    'items' => []
                ];
            }
            $groupedShowtimes[$cId]['items'][] = $st;
        }

        require __DIR__ . '/../views/layout/header.php';
        require __DIR__ . '/../views/movie/detail.php';
        require __DIR__ . '/../views/layout/footer.php';
    }
}

