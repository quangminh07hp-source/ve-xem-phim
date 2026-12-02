<?php
class ReviewController {
    private $reviewModel;
    private $movieModel;

    public function __construct() {
        $this->reviewModel = new ReviewModel();
        $this->movieModel  = new MovieModel();
    }

    // 1. Trang danh sách bình luận / đánh giá phim
    public function index() {
        $page   = (int)($_GET['page'] ?? 1);
        $type   = trim($_GET['type'] ?? '');
        $status = trim($_GET['status'] ?? '');
        $sort   = trim($_GET['sort'] ?? 'newest');
        if (!in_array($sort, ['newest', 'most_viewed', 'best_rated'], true)) {
            $sort = 'newest';
        }

        $allMovies = array_merge(
            $this->movieModel->getMovies(null, null, '', 'now_showing'),
            $this->movieModel->getMovies(null, null, '', 'coming_soon')
        );

        $result        = $this->reviewModel->getReviews($page, $type, $status, $sort, $allMovies);
        $reviews       = $result['items'];
        $page          = $result['page'];
        $totalPages    = $result['total_pages'];
        $genres        = $this->movieModel->getGenres();
        $sidebarMovies = $this->movieModel->getRandomSidebarMovies(0, 3);

        $db            = Database::getConnection();
        $isAdminViewer = $this->isAdminViewer();
        $userId        = (!$isAdminViewer && !empty($_SESSION['user']['id'])) ? (int)$_SESSION['user']['id'] : null;
        $likeStats     = $this->reviewModel->getLikeStats($db, $userId);

        require __DIR__ . '/../views/layout/header.php';
        require __DIR__ . '/../views/review/index.php';
        require __DIR__ . '/../views/layout/footer.php';
    }

    // 2. Trang chi tiết 1 bài đánh giá phim
    public function detail() {
        $review = $this->reviewModel->getReviewById($_GET['id'] ?? 0);
        if (!$review) {
            header("Location: index.php?action=reviews");
            exit;
        }

        $genres        = $this->movieModel->getGenres();
        $sidebarMovies = $this->movieModel->getRandomSidebarMovies(0, 3);
        $otherReviews  = $this->reviewModel->getOtherReviews($review['id'], 4);
        $db            = Database::getConnection();
        $isAdminViewer = $this->isAdminViewer();
        $userId        = (!$isAdminViewer && !empty($_SESSION['user']['id'])) ? (int)$_SESSION['user']['id'] : null;
        $likeStats     = $this->reviewModel->getLikeStats($db, $userId);

        require __DIR__ . '/../views/layout/header.php';
        require __DIR__ . '/../views/review/detail.php';
        require __DIR__ . '/../views/layout/footer.php';
    }

    // 3. Thả tim (Thích) bài đánh giá phim
    public function like() {
        header('Content-Type: application/json; charset=utf-8');
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(['ok' => false, 'message' => 'Phương thức không hợp lệ.']);
            exit;
        }
        if ($this->isAdminViewer()) {
            http_response_code(403);
            echo json_encode(['ok' => false, 'message' => 'Tài khoản quản trị chỉ được xem.']);
            exit;
        }
        if (empty($_SESSION['user']['id'])) {
            http_response_code(401);
            echo json_encode(['ok' => false, 'message' => 'Vui lòng đăng nhập để thích bài viết.']);
            exit;
        }

        $reviewId = (int)($_POST['review_id'] ?? 0);
        if (!$this->reviewModel->getReviewById($reviewId)) {
            http_response_code(404);
            echo json_encode(['ok' => false, 'message' => 'Bài bình luận không tồn tại.']);
            exit;
        }

        $count = $this->reviewModel->addCustomerLike(Database::getConnection(), $reviewId, (int)$_SESSION['user']['id']);
        echo json_encode(['ok' => true, 'count' => $count, 'liked' => true]);
        exit;
    }

    private function isAdminViewer(): bool {
        return !empty($_SESSION['admin_id']) || (!empty($_SESSION['user']) && (int)($_SESSION['user']['role_id'] ?? 4) !== 4);
    }
}
