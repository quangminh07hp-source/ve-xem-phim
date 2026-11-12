<?php
/**
 * Lớp cơ sở cho các controller quản trị.
 */
abstract class AdminController {
    protected $db;
    /** Quyền chức năng bắt buộc của controller */
    protected $permission = 'dashboard';

    public function __construct() {
        $this->db = db();
        Auth::authorize($this->permission);
    }

    protected function render($view, array $data = [], $title = '') {
        extract($data);
        ob_start();
        require ADMIN_ROOT . '/views/' . $view . '.php';
        $content = ob_get_clean();
        require ADMIN_ROOT . '/views/layout.php';
    }

    protected function fetchAll($sql, array $params = []) {
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    protected function fetch($sql, array $params = []) {
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetch();
    }

    protected function value($sql, array $params = []) {
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchColumn();
    }

    protected function exec($sql, array $params = []) {
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->rowCount();
    }

    /** Yêu cầu POST + CSRF hợp lệ cho mọi thao tác thêm/sửa/xóa */
    protected function requirePost() {
        if (!is_post()) {
            redirect(url($_GET['page'] ?? 'dashboard'));
        }
        csrf_check();
    }

    protected function notFound($message = 'Không tìm thấy dữ liệu.') {
        flash('danger', $message);
        redirect(url($_GET['page'] ?? 'dashboard'));
    }

    /** Danh sách rạp mà người dùng hiện tại được phép thao tác */
    protected function allowedCinemas() {
        $scope = Auth::cinemaScope();
        if ($scope === null) {
            return $this->fetchAll("SELECT id, name FROM cinemas ORDER BY name");
        }
        return $this->fetchAll("SELECT id, name FROM cinemas WHERE id = ?", [$scope]);
    }
}

