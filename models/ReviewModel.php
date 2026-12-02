<?php
class ReviewModel {
    private $reviews = [];
    private $perPage = 10;

    // Ánh xạ ID bài viết -> movie_id tương ứng trong bảng movies
    private static $reviewMovieMap = [
        1 => 3,   2 => 2,   3 => 25,  4 => 21,  5 => 8,
        6 => 1,   7 => 5,   8 => 4,   9 => 9,   10 => 10,
        11 => 12, 12 => 14, 13 => 18, 14 => 15, 15 => 23,
        16 => 6,  17 => 20, 18 => 7,  19 => 11, 20 => 13,
        21 => 16, 22 => 19, 23 => 27, 24 => 17, 25 => 22,
        26 => 24, 27 => 26, 28 => 28, 29 => 30, 30 => 29,
        31 => 31, 32 => 32, 33 => 33, 34 => 34, 35 => 35,
        36 => 36, 37 => 37, 38 => 38, 39 => 39, 40 => 40,
    ];

    public function __construct() {
        $dataFile = __DIR__ . '/../config/reviews_data.php';
        $this->reviews = file_exists($dataFile) ? (require $dataFile) : [];
    }

    // Chuẩn hóa thông tin hiển thị cho 1 bài bình luận
    private function decorate($idx, $r, array $movieMetaMap = []) {
        $id   = $idx + 1;
        $type = $r['type'] ?? 'review';
        $prefix = ($type === 'preview') ? '[Preview] ' : '[Review] ';
        if (strpos($r['title'], '[Review]') !== 0 && strpos($r['title'], '[Preview]') !== 0) {
            $r['title'] = $prefix . $r['title'];
        }

        $r['id']    = $id;
        $r['type']  = $type;
        $r['thumb'] = !empty($r['thumb']) ? $r['thumb'] : ('https://picsum.photos/seed/review' . $id . '/480/300');
        $r['likes'] = 120 + (($idx * 37) % 500);
        $r['views'] = ($type === 'preview') ? (100 + ((($idx - 30) * 19) % 116)) : (220 + (($idx * 137) % 281));

        $movieId           = self::$reviewMovieMap[$id] ?? 0;
        $meta              = $movieMetaMap[$movieId] ?? null;
        $r['movie_id']     = $movieId;
        $r['movie_status'] = $meta['status'] ?? 'now_showing';
        $r['release_date'] = $meta['release_date'] ?? '2026-01-01';
        $r['rating']       = $meta['rating'] ?? '8.5';
        return $r;
    }

    // 1. Lấy 4 bài bình luận khác (trừ bài đang xem)
    public function getOtherReviews($currentId, $limit = 4) {
        $others = [];
        foreach ($this->reviews as $idx => $r) {
            if (($idx + 1) == (int)$currentId) continue;
            $others[] = $this->decorate($idx, $r);
            if (count($others) >= $limit) break;
        }
        return $others;
    }

    public function getTotalPages() {
        return (int)ceil(count($this->reviews) / $this->perPage);
    }

    // 2. Lấy danh sách bài bình luận (có lọc & phân trang)
    public function getReviews($page = 1, $type = '', $status = '', $sort = 'newest', array $movies = []) {
        $movieMetaMap = [];
        foreach ($movies as $m) {
            $movieMetaMap[(int)$m['id']] = $m;
        }

        $list = [];
        foreach ($this->reviews as $idx => $r) {
            $item = $this->decorate($idx, $r, $movieMetaMap);
            if ($type !== '' && $item['type'] !== $type) continue;
            if ($status !== '' && $item['movie_status'] !== $status) continue;
            $list[] = $item;
        }

        $today = date('Y-m-d');
        usort($list, function ($a, $b) use ($sort, $today) {
            if ($sort === 'most_viewed') {
                return ($b['views'] <=> $a['views']) ?: ($a['id'] <=> $b['id']);
            }
            if ($sort === 'best_rated') {
                return (((float)$b['rating']) <=> ((float)$a['rating'])) ?: ($b['likes'] <=> $a['likes']);
            }
            $da = (string)$a['release_date'];
            $db = (string)$b['release_date'];
            $aIn = ($da >= '2025-01-01' && $da <= $today) ? 1 : 0;
            $bIn = ($db >= '2025-01-01' && $db <= $today) ? 1 : 0;
            if ($aIn !== $bIn) return $bIn <=> $aIn;
            return strcmp($db, $da) ?: ($a['id'] <=> $b['id']);
        });

        $totalPages = max(1, (int)ceil(count($list) / $this->perPage));
        $page       = max(1, min($page, $totalPages));
        return [
            'items'       => array_slice($list, ($page - 1) * $this->perPage, $this->perPage),
            'page'        => $page,
            'total_pages' => $totalPages,
        ];
    }

    // 3. Lấy chi tiết 1 bài bình luận theo ID
    public function getReviewById($id) {
        $idx = (int)$id - 1;
        return isset($this->reviews[$idx]) ? $this->decorate($idx, $this->reviews[$idx]) : null;
    }

    // 4. Lấy 4 bài Review liên quan cho trang chi tiết phim
    public function getRelatedReviewsForMovie(int $movieId, int $limit = 4): array {
        $matched = [];
        $others  = [];
        foreach ($this->reviews as $idx => $r) {
            $item = $this->decorate($idx, $r);
            if (($item['type'] ?? 'review') !== 'review') continue;
            if ((int)$item['movie_id'] === $movieId) {
                $matched[] = $item;
            } else {
                $others[] = $item;
            }
        }
        return array_slice(array_merge($matched, $others), 0, $limit);
    }

    // 5. Quản lý lượt thích (Thả tim) bài bình luận trong MySQL
    public static function ensureLikesTable(PDO $db): void {
        static $ready = false;
        if ($ready) return;
        $db->exec("
            CREATE TABLE IF NOT EXISTS review_likes (
                id INT AUTO_INCREMENT PRIMARY KEY,
                review_id INT NOT NULL,
                user_id INT NOT NULL,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                UNIQUE KEY uniq_review_user (review_id, user_id)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
        ");
        $ready = true;
    }

    public function getLikeStats(PDO $db, ?int $userId = null): array {
        self::ensureLikesTable($db);
        $counts = [];
        foreach ($db->query("SELECT review_id, COUNT(*) AS cnt FROM review_likes GROUP BY review_id")->fetchAll(PDO::FETCH_ASSOC) as $r) {
            $counts[(int)$r['review_id']] = (int)$r['cnt'];
        }

        $likedIds = [];
        if ($userId !== null && $userId > 0) {
            $stmt = $db->prepare("SELECT review_id FROM review_likes WHERE user_id = ?");
            $stmt->execute([$userId]);
            foreach ($stmt->fetchAll(PDO::FETCH_COLUMN) as $rid) {
                $likedIds[(int)$rid] = true;
            }
        }
        return ['counts' => $counts, 'liked_ids' => $likedIds];
    }

    public function addCustomerLike(PDO $db, int $reviewId, int $userId): int {
        self::ensureLikesTable($db);
        $db->prepare("INSERT IGNORE INTO review_likes (review_id, user_id) VALUES (?, ?)")->execute([$reviewId, $userId]);
        $cntStmt = $db->prepare("SELECT COUNT(*) FROM review_likes WHERE review_id = ?");
        $cntStmt->execute([$reviewId]);
        return (int)$cntStmt->fetchColumn();
    }
}
