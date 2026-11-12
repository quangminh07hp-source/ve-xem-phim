<?php
class ReviewController {
    private $reviewModel;
    private $movieModel;

    public function __construct() {
        $this->reviewModel = new ReviewModel();
        $this->movieModel = new MovieModel();
    }

    // Danh sách bình luận phim (phân trang 1 - 3)
    public function index() {
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $genre = trim($_GET['genre'] ?? '');

        $result = $this->reviewModel->getReviews($page, $genre);
        $reviews = $result['items'];
        $page = $result['page'];
        $totalPages = $result['total_pages'];

        $genres = $this->movieModel->getGenres();
        $sidebarMovies = $this->movieModel->getMegaMenuMovies()['now_showing'];

        require __DIR__ . '/../views/layout/header.php';
        require __DIR__ . '/../views/review/index.php';
        require __DIR__ . '/../views/layout/footer.php';
    }

    // Chi tiết 1 bài bình luận
    public function detail() {
        $review = $this->reviewModel->getReviewById($_GET['id'] ?? 0);
        if (!$review) {
            header("Location: index.php?action=reviews");
            exit;
        }

        $genres = $this->movieModel->getGenres();
        $sidebarMovies = $this->movieModel->getMegaMenuMovies()['now_showing'];
        $otherReviews = $this->reviewModel->getOtherReviews($review['id'], 4);

        require __DIR__ . '/../views/layout/header.php';
        require __DIR__ . '/../views/review/detail.php';
        require __DIR__ . '/../views/layout/footer.php';
    }
}

