<?php
class PromotionController {
    private $promotionModel;
    private $movieModel;

    public function __construct() {
        $this->promotionModel = new PromotionModel();
        $this->movieModel = new MovieModel();
    }

    public function index() {
        $promotions = $this->promotionModel->getAllPromotions();
        $genres = $this->movieModel->getGenres();
        $sidebarMovies = $this->movieModel->getMegaMenuMovies()['now_showing'];

        require __DIR__ . '/../views/layout/header.php';
        require __DIR__ . '/../views/promotion/index.php';
        require __DIR__ . '/../views/layout/footer.php';
    }

    public function detail() {
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        $promotion = $this->promotionModel->getPromotionById($id);

        if (!$promotion) {
            header("Location: index.php?action=promotions");
            exit;
        }

        $otherPromotions = array_filter($this->promotionModel->getAllPromotions(), function($p) use ($id) {
            return $p['id'] !== $id;
        });

        $genres = $this->movieModel->getGenres();
        $sidebarMovies = $this->movieModel->getMegaMenuMovies()['now_showing'];

        require __DIR__ . '/../views/layout/header.php';
        require __DIR__ . '/../views/promotion/detail.php';
        require __DIR__ . '/../views/layout/footer.php';
    }
}

