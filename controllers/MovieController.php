<?php
class MovieController {
    private $movieModel;

    public function __construct() {
        $this->movieModel = new MovieModel();
    }

    private function getUserTicketCount(): ?int {
        if (empty($_SESSION['user']['id'])) return null;
        return count((new BookingModel())->getBookingsByUser((int)$_SESSION['user']['id']));
    }

    private function render($viewFile, array $data = []) {
        extract($data);
        $genres = $this->movieModel->getGenres();
        $userTicketCount = $this->getUserTicketCount();
        require __DIR__ . '/../views/layout/header.php';
        require __DIR__ . '/../views/movie/' . $viewFile;
        require __DIR__ . '/../views/layout/footer.php';
    }

    // 1. Trang chủ & Lọc phim theo Thể loại / Rạp / Từ khóa
    public function index() {
        $genreId       = isset($_GET['genre_id']) && $_GET['genre_id'] !== '' ? (int)$_GET['genre_id'] : null;
        $cinemaId      = isset($_GET['cinema_id']) && $_GET['cinema_id'] !== '' ? (int)$_GET['cinema_id'] : null;
        $keyword       = trim($_GET['keyword'] ?? '');
        $countryFilter = trim($_GET['country'] ?? '');
        $statusFilter  = trim($_GET['show_status'] ?? '');

        $isGenrePage = ($cinemaId === null && (
            (($_GET['view'] ?? '') === 'genres') || $genreId !== null || $countryFilter !== '' || $statusFilter !== ''
        ));

        $genreMovies   = [];
        $sidebarMovies = [];
        if ($isGenrePage) {
            $queryStatus   = in_array($statusFilter, ['now_showing', 'coming_soon'], true) ? $statusFilter : 'all';
            $genreMovies   = $this->movieModel->getMovies($genreId, null, $keyword, $queryStatus, $countryFilter);
            $sidebarMovies = $this->movieModel->getRandomSidebarMovies(0, 3);
        }

        $this->render('index.php', [
            'genreId'          => $genreId,
            'cinemaId'         => $cinemaId,
            'keyword'          => $keyword,
            'countryFilter'    => $countryFilter,
            'statusFilter'     => $statusFilter,
            'cinemas'          => $this->movieModel->getCinemas(),
            'movies'           => $this->movieModel->getMovies($genreId, $cinemaId, $keyword, 'now_showing'),
            'comingSoonMovies' => $this->movieModel->getMovies($genreId, $cinemaId, $keyword, 'coming_soon'),
            'allShowtimes'     => $this->movieModel->getAllShowtimesGrouped($cinemaId),
            'isGenrePage'      => $isGenrePage,
            'genreMovies'      => $genreMovies,
            'sidebarMovies'    => $sidebarMovies,
            'countries'        => ['Việt Nam', 'Mỹ', 'Hàn Quốc', 'Nhật Bản', 'Trung Quốc', 'Thái Lan', 'Anh'],
        ]);
    }

    // 2. Trang chi tiết phim & Danh sách suất chiếu
    public function detail() {
        $id           = (int)($_GET['id'] ?? 0);
        $cinemaFilter = isset($_GET['cinema_id']) && $_GET['cinema_id'] !== '' ? (int)$_GET['cinema_id'] : null;
        $movie        = $this->movieModel->getMovieById($id);
        if (!$movie) { header("Location: index.php"); exit; }

        $groupedShowtimes = [];
        foreach ($this->movieModel->getShowtimesByMovie($id, $cinemaFilter) as $st) {
            $cId = $st['cinema_id'];
            if (!isset($groupedShowtimes[$cId])) {
                $groupedShowtimes[$cId] = [
                    'cinema_name'    => $st['cinema_name'],
                    'cinema_address' => $st['cinema_address'],
                    'items'          => [],
                ];
            }
            $groupedShowtimes[$cId]['items'][] = $st;
        }

        $this->render('detail.php', [
            'movie'            => $movie,
            'cinemaFilter'     => $cinemaFilter,
            'cinemas'          => $this->movieModel->getCinemas(),
            'groupedShowtimes' => $groupedShowtimes,
            'sidebarMovies'    => $this->movieModel->getRandomSidebarMovies($id, 3),
            'relatedReviews'   => (new ReviewModel())->getRelatedReviewsForMovie($id, 4),
        ]);
    }

    // 3. Các trang thông tin tĩnh & Góp ý
    public function about()   { $this->render('about.php'); }
    public function terms()   { $this->render('terms.php'); }
    public function rules()   { $this->render('rules.php'); }
    public function privacy() { $this->render('privacy.php'); }
    public function faq()     { $this->render('faq.php'); }

    public function feedback() {
        $error       = '';
        $sentSuccess = (($_GET['sent'] ?? '') === '1');
        $old         = ['fullname' => '', 'email' => '', 'phone' => '', 'content' => ''];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $fullname = trim($_POST['fullname'] ?? '');
            $email    = trim($_POST['email'] ?? '');
            $phone    = trim($_POST['phone'] ?? '');
            $content  = trim($_POST['content'] ?? '');
            $old      = compact('fullname', 'email', 'phone', 'content');

            if ($fullname === '' || $email === '' || $content === '') {
                $error = 'Vui lòng nhập đầy đủ Họ và tên, Email và Nội dung góp ý.';
            } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $error = 'Địa chỉ email không hợp lệ.';
            } else {
                (new MailService())->sendFeedbackEmail($fullname, $email, $phone, $content);
                header('Location: index.php?action=feedback&sent=1');
                exit;
            }
        }
        $this->render('feedback.php', compact('error', 'sentSuccess', 'old'));
    }

    public function combos() {
        $isLoggedIn = !empty($_SESSION['user']['id']);
        $this->render('combos.php', [
            'cinemas'    => $this->movieModel->getCinemas(),
            'isLoggedIn' => $isLoggedIn,
            'isTuesday'  => ((int)date('w') === 2),
            'loyalty'    => $isLoggedIn ? (new BookingModel())->getUserLoyaltySummary((int)$_SESSION['user']['id']) : ['tier' => 'Normal', 'combo_rate' => 0, 'm_points' => 0],
        ]);
    }

    // 4. Trợ lý ảo MOFLIX AI kết nối Google Gemini API + Dữ liệu thực tế từ MySQL
    public function chatbotAsk() {
        header('Content-Type: application/json; charset=utf-8');
        if (empty($_SESSION['user']['id'])) {
            echo json_encode([
                'ok'    => false,
                'reply' => 'Bạn vui lòng <a href="index.php?action=login" style="color:#ff8a00;font-weight:700;">đăng nhập tài khoản</a> để trò chuyện cùng <strong>MOFLIX AI</strong> nhé!',
            ], JSON_UNESCAPED_UNICODE);
            exit;
        }

        $question = trim($_POST['question'] ?? '');
        if ($question === '') {
            echo json_encode(['ok' => true, 'reply' => 'Bạn hãy nhập nội dung câu hỏi để <strong>MOFLIX AI</strong> hỗ trợ nhé!'], JSON_UNESCAPED_UNICODE);
            exit;
        }

        $nowMovies  = $this->movieModel->getMovies(null, null, '', 'now_showing');
        $soonMovies = $this->movieModel->getMovies(null, null, '', 'coming_soon');
        $cinemas    = $this->movieModel->getCinemas();
        $combos     = BookingModel::getConcessionItems();

        $systemPrompt = $this->buildAiSystemPrompt($nowMovies, $soonMovies, $cinemas, $combos);
        $reply        = $this->callGeminiAi($question, $systemPrompt);

        if ($reply === null) {
            $reply = $this->fallbackReply($question, $nowMovies, $soonMovies, $cinemas, $combos);
        }

        echo json_encode(['ok' => true, 'reply' => $reply], JSON_UNESCAPED_UNICODE);
        exit;
    }

    private function buildAiSystemPrompt(array $nowMovies, array $soonMovies, array $cinemas, array $combos): string {
        $nowList = array_map(fn($m) => sprintf(
            "- %s (ID:%d, Thể loại: %s, Thời lượng: %d phút, Độ tuổi: %s, Đạo diễn: %s, Diễn viên: %s, Điểm: %s)",
            $m['title'], (int)$m['id'], $m['genre_name'] ?? '', (int)($m['duration'] ?? 0),
            $m['age_badge'] ?? 'P', $m['director'] ?? '', $m['actors'] ?? '', $m['rating'] ?? ''
        ), array_slice($nowMovies, 0, 15));

        $soonList = array_map(fn($m) => sprintf(
            "- %s (ID:%d, Thể loại: %s, Khởi chiếu: %s)",
            $m['title'], (int)$m['id'], $m['genre_name'] ?? '', $m['release_date'] ?? ''
        ), array_slice($soonMovies, 0, 10));

        $comboList  = array_map(fn($c) => sprintf("- %s: %sđ", $c['name'], number_format((int)$c['price'], 0, ',', '.')), $combos);
        $cinemaList = array_map(fn($c) => sprintf("- %s: %s", $c['name'], $c['address']), $cinemas);

        return "Bạn là MOFLIX AI – trợ lý hỗ trợ khách hàng của hệ thống rạp chiếu phim MOFLIX.\n"
            . "1. Chỉ trả lời ngắn gọn, đúng trọng tâm câu hỏi (1–4 câu) dựa trên dữ liệu MOFLIX bên dưới.\n"
            . "2. Nếu khách hỏi ngoài phạm vi điện ảnh/đặt vé MOFLIX, hãy lịch sự từ chối và hướng dẫn khách hỏi về phim, lịch chiếu, giá vé, combo bắp nước.\n\n"
            . "=== DỮ LIỆU HỆ THỐNG MOFLIX ===\n"
            . "• Giá vé: Ghế thường 75.000đ–85.000đ; Ghế VIP +15.000đ; Ghế Đôi +30.000đ; Ghế Ba 150.000đ.\n"
            . "• Thanh toán: Quét mã VietQR chuyển khoản ngân hàng 24/7 (giữ ghế 2 phút).\n"
            . "• Liên hệ CSKH: Hotline 0878567715 (09:00–22:00).\n"
            . "• Phim đang chiếu:\n" . implode("\n", $nowList) . "\n"
            . "• Phim sắp chiếu:\n" . implode("\n", $soonList) . "\n"
            . "• Combo bắp nước:\n" . implode("\n", $comboList) . "\n"
            . "• Cụm rạp MOFLIX:\n" . implode("\n", $cinemaList);
    }

    private function callGeminiAi(string $question, string $systemPrompt): ?string {
        $cfgFile = __DIR__ . '/../config/gemini.php';
        if (!file_exists($cfgFile) || !function_exists('curl_init')) return null;

        $cfg    = require $cfgFile;
        $apiKey = trim((string)($cfg['api_key'] ?? ''));
        if ($apiKey === '' || $apiKey === 'YOUR_GEMINI_API_KEY') return null;

        $contents = [];
        foreach (array_slice($_SESSION['chatbot_history'] ?? [], -6) as $msg) {
            $contents[] = [
                'role'  => ($msg['role'] === 'assistant') ? 'model' : 'user',
                'parts' => [['text' => (string)$msg['content']]],
            ];
        }
        $contents[] = ['role' => 'user', 'parts' => [['text' => $question]]];

        $model   = rawurlencode((string)($cfg['model'] ?? 'gemini-2.5-flash'));
        $url     = "https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent?key=" . rawurlencode($apiKey);
        $payload = [
            'systemInstruction' => ['parts' => [['text' => $systemPrompt]]],
            'contents'          => $contents,
            'generationConfig'  => [
                'temperature'     => (float)($cfg['temperature'] ?? 0.2),
                'maxOutputTokens' => (int)($cfg['max_tokens'] ?? 1024),
                'thinkingConfig'  => ['thinkingBudget' => 0],
            ],
        ];

        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST           => true,
            CURLOPT_HTTPHEADER     => ['Content-Type: application/json'],
            CURLOPT_POSTFIELDS     => json_encode($payload, JSON_UNESCAPED_UNICODE),
            CURLOPT_TIMEOUT        => 15,
            CURLOPT_SSL_VERIFYPEER => false,
        ]);
        $response = curl_exec($ch);
        $httpCode = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($httpCode !== 200 || !$response) return null;
        $data   = json_decode($response, true);
        $answer = trim((string)($data['candidates'][0]['content']['parts'][0]['text'] ?? ''));
        if ($answer === '') return null;

        $_SESSION['chatbot_history'][] = ['role' => 'user', 'content' => $question];
        $_SESSION['chatbot_history'][] = ['role' => 'assistant', 'content' => $answer];
        if (count($_SESSION['chatbot_history']) > 8) {
            $_SESSION['chatbot_history'] = array_slice($_SESSION['chatbot_history'], -8);
        }

        $safeHtml = htmlspecialchars($answer, ENT_QUOTES, 'UTF-8');
        $safeHtml = preg_replace('/\*\*(.+?)\*\*/u', '<strong>$1</strong>', $safeHtml);
        return nl2br($safeHtml);
    }

    // Trả lời dự phòng ngắn gọn khi máy chủ không có kết nối mạng tới Gemini
    private function fallbackReply(string $q, array $nowMovies, array $soonMovies, array $cinemas, array $combos): string {
        $qLow = mb_strtolower($q, 'UTF-8');
        if (mb_strpos($qLow, 'combo') !== false || mb_strpos($qLow, 'bắp') !== false || mb_strpos($qLow, 'nước') !== false) {
            $items = array_map(fn($c) => '• <strong>' . htmlspecialchars($c['name']) . ':</strong> ' . number_format((int)$c['price'], 0, ',', '.') . 'đ', array_slice($combos, 0, 6));
            return "<strong>Danh sách Combo Bắp Nước nổi bật tại MOFLIX:</strong><br>" . implode('<br>', $items);
        }
        if (mb_strpos($qLow, 'giá vé') !== false || mb_strpos($qLow, 'ghế') !== false) {
            return "<strong>Bảng giá vé tại MOFLIX:</strong><br>• Ghế thường: 75.000đ – 85.000đ<br>• Ghế VIP: +15.000đ<br>• Ghế đôi: +30.000đ<br>• Ghế ba: 150.000đ";
        }
        if (mb_strpos($qLow, 'rạp') !== false || mb_strpos($qLow, 'địa chỉ') !== false) {
            $items = array_map(fn($c) => '• <strong>' . htmlspecialchars($c['name']) . ':</strong> ' . htmlspecialchars($c['address']), array_slice($cinemas, 0, 5));
            return "<strong>Hệ thống cụm rạp MOFLIX:</strong><br>" . implode('<br>', $items);
        }
        $items = array_map(fn($m) => '• <a href="index.php?action=detail&id=' . (int)$m['id'] . '" style="color:#ff8a00;font-weight:700;">' . htmlspecialchars($m['title']) . '</a>', array_slice($nowMovies, 0, 6));
        return "<strong>Các phim đang chiếu nổi bật trên MOFLIX:</strong><br>" . implode('<br>', $items) . "<br><br>Bạn cần tra cứu lịch chiếu, giá vé hay combo bắp nước nào ạ?";
    }
}
