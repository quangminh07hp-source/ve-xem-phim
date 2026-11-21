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
        $type = trim($_GET['type'] ?? '');
        $status = trim($_GET['status'] ?? '');
        $sort = trim($_GET['sort'] ?? 'newest');
        if (!in_array($sort, ['newest', 'most_viewed', 'best_rated'], true)) {
            $sort = 'newest';
        }

        $allMovies = array_merge(
            $this->movieModel->getMovies(null, null, '', 'now_showing'),
            $this->movieModel->getMovies(null, null, '', 'coming_soon')
        );

        $result = $this->reviewModel->getReviews($page, $type, $status, $sort, $allMovies);
        $reviews = $result['items'];
        $page = $result['page'];
        $totalPages = $result['total_pages'];

        $genres = $this->movieModel->getGenres();
        $sidebarMovies = $this->movieModel->getRandomSidebarMovies(0, 3);

        $db = Database::getConnection();
        $isAdminViewer = $this->isAdminViewer();
        $userId = (!$isAdminViewer && !empty($_SESSION['user']['id'])) ? (int)$_SESSION['user']['id'] : null;
        $likeStats = $this->reviewModel->getLikeStats($db, $userId);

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
        $sidebarMovies = $this->movieModel->getRandomSidebarMovies(0, 3);
        $otherReviews = $this->reviewModel->getOtherReviews($review['id'], 4);

        $db = Database::getConnection();
        $isAdminViewer = $this->isAdminViewer();
        $userId = (!$isAdminViewer && !empty($_SESSION['user']['id'])) ? (int)$_SESSION['user']['id'] : null;
        $likeStats = $this->reviewModel->getLikeStats($db, $userId);

        require __DIR__ . '/../views/layout/header.php';
        require __DIR__ . '/../views/review/detail.php';
        require __DIR__ . '/../views/layout/footer.php';
    }

    // Khách hàng ấn thích bài bình luận (tối đa 1 lần / phim, không bỏ thích, Super Admin chỉ xem)
    public function like() {
        header('Content-Type: application/json; charset=utf-8');
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(['ok' => false, 'message' => 'Phương thức không hợp lệ.']);
            exit;
        }

        if ($this->isAdminViewer()) {
            http_response_code(403);
            echo json_encode(['ok' => false, 'message' => 'Tài khoản quản trị chỉ được xem, không được ấn thích của khách hàng.']);
            exit;
        }

        if (empty($_SESSION['user']['id'])) {
            http_response_code(401);
            echo json_encode(['ok' => false, 'message' => 'Vui lòng đăng nhập tài khoản khách hàng để thích bài viết.']);
            exit;
        }

        $reviewId = (int)($_POST['review_id'] ?? 0);
        if (!$this->reviewModel->getReviewById($reviewId)) {
            http_response_code(404);
            echo json_encode(['ok' => false, 'message' => 'Bài bình luận không tồn tại.']);
            exit;
        }

        $db = Database::getConnection();
        $count = $this->reviewModel->addCustomerLike($db, $reviewId, (int)$_SESSION['user']['id']);
        echo json_encode(['ok' => true, 'count' => $count, 'liked' => true]);
        exit;
    }

    private function isAdminViewer(): bool {
        if (!empty($_SESSION['admin_id'])) {
            return true;
        }
        if (!empty($_SESSION['user']) && (int)($_SESSION['user']['role_id'] ?? 4) !== 4) {
            return true;
        }
        return false;
    }
}

