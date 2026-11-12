<?php
class CommentController extends AdminController {
    protected $permission = 'comments';

    public function index() {
        $tab = $_GET['tab'] ?? 'all';
        $movieId = (int)($_GET['movie_id'] ?? 0);
        $status = $_GET['status'] ?? '';
        $q = trim($_GET['q'] ?? '');

        $movies = $this->fetchAll("SELECT id, title FROM movies ORDER BY title");

        if ($tab === 'reports') {
            $reports = $this->fetchAll("
                SELECT r.*, c.content, c.status AS comment_status, c.movie_id,
                       m.title AS movie_title,
                       u.fullname AS reporter_name,
                       cu.fullname AS author_name
                FROM comment_reports r
                JOIN comments c ON c.id = r.comment_id
                JOIN movies m ON m.id = c.movie_id
                JOIN users u ON u.id = r.user_id
                JOIN users cu ON cu.id = c.user_id
                ORDER BY r.status = 'pending' DESC, r.created_at DESC
            ");
            $this->render('comments/index', compact('tab', 'reports', 'movies', 'movieId', 'status', 'q'), 'Quản lý báo cáo vi phạm');
            return;
        }

        $where = 'WHERE 1=1';
        $params = [];
        if ($movieId > 0) {
            $where .= ' AND c.movie_id = ?';
            $params[] = $movieId;
        }
        if (in_array($status, ['visible', 'hidden', 'flagged'], true)) {
            $where .= ' AND c.status = ?';
            $params[] = $status;
        }
        if ($q !== '') {
            $where .= ' AND (c.content LIKE ? OR u.fullname LIKE ? OR m.title LIKE ?)';
            array_push($params, "%$q%", "%$q%", "%$q%");
        }

        $from = "FROM comments c JOIN users u ON u.id = c.user_id JOIN movies m ON m.id = c.movie_id $where";
        [$page, $pages, $offset, $total] = paginate("SELECT COUNT(*) $from", $params);
        $comments = $this->fetchAll("
            SELECT c.*, u.fullname, u.email, m.title AS movie_title,
                   (SELECT COUNT(*) FROM comment_reports r WHERE r.comment_id = c.id AND r.status = 'pending') AS report_count
            $from
            ORDER BY c.created_at DESC
            LIMIT 15 OFFSET $offset
        ", $params);

        $pendingReports = (int)$this->value("SELECT COUNT(*) FROM comment_reports WHERE status = 'pending'");
        $this->render('comments/index', compact('tab', 'comments', 'movies', 'movieId', 'status', 'q', 'page', 'pages', 'total', 'pendingReports'), 'Quản lý bình luận');
    }

    /** Tự động quét & đánh dấu bình luận chứa từ ngữ không phù hợp */
    public function scan() {
        $this->requirePost();
        $rows = $this->fetchAll("SELECT id, content FROM comments WHERE status = 'visible'");
        $flagged = 0;
        foreach ($rows as $r) {
            if (contains_banned_words($r['content'])) {
                $this->exec("UPDATE comments SET status = 'flagged' WHERE id = ?", [$r['id']]);
                $flagged++;
            }
        }
        log_activity('comment_scan', "Quét kiểm duyệt bình luận: phát hiện $flagged bình luận vi phạm");
        flash('info', "Đã quét kiểm duyệt: phát hiện $flagged bình luận chứa từ ngữ không phù hợp.");
        redirect(url('comments'));
    }

    public function toggle() {
        $this->requirePost();
        $id = (int)($_POST['id'] ?? 0);
        $to = $_POST['to'] ?? 'hidden';
        if (!in_array($to, ['visible', 'hidden', 'flagged'], true)) {
            $to = 'hidden';
        }
        $this->exec("UPDATE comments SET status = ? WHERE id = ?", [$to, $id]);
        if ($to === 'hidden') {
            $this->exec("UPDATE comment_reports SET status = 'resolved' WHERE comment_id = ?", [$id]);
        }
        log_activity('comment_status', "Cập nhật trạng thái bình luận #$id -> $to");
        flash('success', 'Đã cập nhật trạng thái bình luận.');
        redirect($_SERVER['HTTP_REFERER'] ?? url('comments'));
    }

    public function delete() {
        $this->requirePost();
        $id = (int)($_POST['id'] ?? 0);
        $this->exec("DELETE FROM comments WHERE id = ?", [$id]);
        log_activity('comment_delete', "Xóa bình luận #$id");
        flash('success', 'Đã xóa bình luận.');
        redirect($_SERVER['HTTP_REFERER'] ?? url('comments'));
    }

    public function resolveReport() {
        $this->requirePost();
        $id = (int)($_POST['id'] ?? 0);
        $action = $_POST['report_action'] ?? 'dismiss';
        $report = $this->fetch("SELECT * FROM comment_reports WHERE id = ?", [$id]);
        if ($report) {
            if ($action === 'hide') {
                $this->exec("UPDATE comments SET status = 'hidden' WHERE id = ?", [$report['comment_id']]);
            } elseif ($action === 'delete') {
                $this->exec("DELETE FROM comments WHERE id = ?", [$report['comment_id']]);
            }
            $this->exec("UPDATE comment_reports SET status = 'resolved' WHERE id = ?", [$id]);
            log_activity('report_resolve', "Xử lý báo cáo bình luận #$id ($action)");
        }
        flash('success', 'Đã xử lý báo cáo vi phạm.');
        redirect(url('comments', ['tab' => 'reports']));
    }
}

