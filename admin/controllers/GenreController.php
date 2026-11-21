<?php
class GenreController extends AdminController {
    protected $permission = 'genres';

    public function index($errors = [], $old = [], $editGenre = null) {
        $q = trim($_GET['q'] ?? '');
        $where = '';
        $params = [];
        if ($q !== '') {
            $where = 'WHERE g.name LIKE ?';
            $params[] = "%$q%";
        }

        if (!$editGenre && !empty($_GET['edit'])) {
            $editGenre = $this->fetch("SELECT * FROM genres WHERE id = ?", [(int)$_GET['edit']]);
            if ($editGenre && !$old) {
                $old = $editGenre;
            }
        }

        $genres = $this->fetchAll("
            SELECT g.*,
                   (SELECT COUNT(DISTINCT m.id)
                    FROM movies m
                    LEFT JOIN movie_genres mg ON mg.movie_id = m.id
                    WHERE m.genre_id = g.id OR mg.genre_id = g.id) AS movie_count
            FROM genres g $where
            ORDER BY FIELD(g.id, 1, 6, 3, 7, 2, 5, 8, 4, 9, 10, 11, 12), g.id ASC
        ", $params);

        $this->render('genres/index', compact('genres', 'q', 'errors', 'old', 'editGenre'), 'Quản lý thể loại phim');
    }

    public function save() {
        $this->requirePost();
        $id = (int)($_POST['id'] ?? 0);
        $editGenre = $id ? $this->fetch("SELECT * FROM genres WHERE id = ?", [$id]) : null;
        if ($id && !$editGenre) {
            $this->notFound('Thể loại không tồn tại.');
        }

        $v = new Validator($_POST);
        $v->required('name', 'Tên thể loại')->max('name', 100, 'Tên thể loại')->unique('name', 'genres', 'name', 'Tên thể loại', $id);

        if (!$v->passes()) {
            $this->index($v->errors(), $_POST, $editGenre);
            return;
        }

        $name = trim($_POST['name']);
        if ($id) {
            $this->exec("UPDATE genres SET name = ? WHERE id = ?", [$name, $id]);
            log_activity('genre_update', "Cập nhật thể loại #$id: $name");
            flash('success', 'Đã cập nhật thể loại.');
        } else {
            $this->exec("INSERT INTO genres (name) VALUES (?)", [$name]);
            log_activity('genre_create', "Thêm thể loại: $name");
            flash('success', 'Đã thêm thể loại mới.');
        }
        redirect(url('genres'));
    }

    public function delete() {
        $this->requirePost();
        $id = (int)($_POST['id'] ?? 0);
        $genre = $this->fetch("SELECT * FROM genres WHERE id = ?", [$id]);
        if (!$genre) {
            $this->notFound('Thể loại không tồn tại.');
        }

        // Kiểm tra thể loại đang được sử dụng bởi phim nào không
        $usedCount = (int)$this->value("
            SELECT COUNT(DISTINCT m.id)
            FROM movies m
            LEFT JOIN movie_genres mg ON mg.movie_id = m.id
            WHERE m.genre_id = ? OR mg.genre_id = ?
        ", [$id, $id]);
        if ($usedCount > 0) {
            flash('danger', "Không thể xóa thể loại \"{$genre['name']}\" vì đang có $usedCount bộ phim thuộc thể loại này.");
            redirect(url('genres'));
        }

        $this->exec("DELETE FROM genres WHERE id = ?", [$id]);
        log_activity('genre_delete', "Xóa thể loại #$id: {$genre['name']}");
        flash('success', 'Đã xóa thể loại.');
        redirect(url('genres'));
    }
}

