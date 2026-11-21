<?php
class MovieController extends AdminController {
    protected $permission = 'movies';

    public function index() {
        $q = trim($_GET['q'] ?? '');
        $genreId = (int)($_GET['genre_id'] ?? 0);
        $status = $_GET['status'] ?? '';

        $where = 'WHERE 1=1';
        $params = [];
        if ($q !== '') {
            $where .= ' AND (m.title LIKE ? OR m.director LIKE ? OR m.actors LIKE ?)';
            array_push($params, "%$q%", "%$q%", "%$q%");
        }
        if ($genreId > 0) {
            $where .= ' AND (m.genre_id = ? OR EXISTS (SELECT 1 FROM movie_genres mg WHERE mg.movie_id = m.id AND mg.genre_id = ?))';
            array_push($params, $genreId, $genreId);
        }
        if (isset(MOVIE_STATUSES[$status])) {
            $where .= ' AND m.status = ?';
            $params[] = $status;
        }

        [$page, $pages, $offset, $total] = paginate("SELECT COUNT(*) FROM movies m $where", $params, 12);
        $movies = $this->fetchAll("
            SELECT m.*,
                   COALESCE(
                       (SELECT GROUP_CONCAT(g2.name ORDER BY (g2.id = m.genre_id) DESC, g2.id ASC SEPARATOR ', ')
                        FROM movie_genres mg
                        JOIN genres g2 ON g2.id = mg.genre_id
                        WHERE mg.movie_id = m.id),
                       g.name
                   ) AS genre_name,
                   (SELECT COUNT(*) FROM showtimes s WHERE s.movie_id = m.id) AS showtime_count
            FROM movies m
            JOIN genres g ON g.id = m.genre_id
            $where
            ORDER BY m.id DESC
            LIMIT 12 OFFSET $offset
        ", $params);

        $genres = $this->fetchAll("SELECT * FROM genres ORDER BY name");
        $this->render('movies/index', compact('movies', 'genres', 'q', 'genreId', 'status', 'page', 'pages', 'total'), 'Quản lý phim');
    }

    public function create() {
        $genres = $this->fetchAll("SELECT * FROM genres ORDER BY name");
        $default = [
            'status' => 'now_showing',
            'age_rating' => 'T16',
            'duration' => 110,
            'release_date' => date('Y-m-d'),
            'country' => 'Việt Nam',
        ];
        $this->render('movies/form', ['movie' => null, 'genres' => $genres, 'errors' => [], 'old' => $default], 'Thêm phim mới');
    }

    public function edit() {
        $movie = $this->find((int)($_GET['id'] ?? 0));
        $genres = $this->fetchAll("SELECT * FROM genres ORDER BY name");
        $this->render('movies/form', ['movie' => $movie, 'genres' => $genres, 'errors' => [], 'old' => $movie], 'Sửa phim: ' . $movie['title']);
    }

    public function save() {
        $this->requirePost();
        $id = (int)($_POST['id'] ?? 0);
        $movie = $id ? $this->find($id) : null;

        $v = new Validator($_POST);
        $v->required('title', 'Tên phim')->max('title', 200, 'Tên phim')->unique('title', 'movies', 'title', 'Tên phim', $id)
          ->required('genre_id', 'Thể loại')->exists('genre_id', 'genres', 'Thể loại')
          ->required('director', 'Đạo diễn')->max('director', 150, 'Đạo diễn')
          ->required('actors', 'Diễn viên')->max('actors', 500, 'Diễn viên')
          ->required('country', 'Quốc gia')->max('country', 100, 'Quốc gia')
          ->required('duration', 'Thời lượng')->integer('duration', 'Thời lượng', 15, 400)
          ->required('release_date', 'Ngày khởi chiếu')->date('release_date', 'Ngày khởi chiếu')
          ->required('age_rating', 'Độ tuổi giới hạn')->in('age_rating', array_keys(AGE_RATINGS), 'Độ tuổi giới hạn')
          ->required('status', 'Trạng thái phim')->in('status', array_keys(MOVIE_STATUSES), 'Trạng thái phim')
          ->required('description', 'Nội dung phim')->min('description', 10, 'Nội dung phim');

        [$posterPath, $posterErr] = Uploader::image('poster_file', 'posters');
        if ($posterErr) {
            $v->addError('poster_file', 'Poster: ' . $posterErr);
        } elseif (!$id && !$posterPath && empty(trim($_POST['poster'] ?? ''))) {
            $v->addError('poster_file', 'Vui lòng tải lên ảnh poster của phim.');
        }

        [$trailerPath, $trailerErr] = Uploader::video('trailer_file', 'trailers');
        if ($trailerErr) {
            $v->addError('trailer_file', 'Video trailer: ' . $trailerErr);
        }

        $trailerUrl = trim($_POST['trailer'] ?? '');
        if (!$trailerPath && $trailerUrl !== '' && !preg_match('/^[A-Za-z0-9_-]{6,20}$/', $trailerUrl) && !filter_var($trailerUrl, FILTER_VALIDATE_URL)) {
            $v->addError('trailer', 'Đường dẫn trailer phải là link hợp lệ (YouTube/MP4) hoặc mã video YouTube.');
        }

        if (!$v->passes()) {
            Uploader::delete($posterPath);
            Uploader::delete($trailerPath);
            $genres = $this->fetchAll("SELECT * FROM genres ORDER BY name");
            $this->render('movies/form', ['movie' => $movie, 'genres' => $genres, 'errors' => $v->errors(), 'old' => $_POST], $id ? 'Sửa phim' : 'Thêm phim mới');
            return;
        }

        $finalPoster = $posterPath ?: ($movie['poster'] ?? trim($_POST['poster'] ?? ''));
        $finalTrailer = $trailerPath ?: ($trailerUrl !== '' ? $trailerUrl : ($movie['trailer'] ?? ''));

        $params = [
            (int)$_POST['genre_id'],
            trim($_POST['title']),
            trim($_POST['director']),
            trim($_POST['actors']),
            trim($_POST['country']),
            (int)$_POST['duration'],
            $_POST['release_date'],
            $_POST['age_rating'],
            $finalPoster,
            $finalTrailer,
            trim($_POST['description']),
            $_POST['status'],
        ];

        if ($id) {
            $this->exec(
                "UPDATE movies SET genre_id=?, title=?, director=?, actors=?, country=?, duration=?, release_date=?, age_rating=?, poster=?, trailer=?, description=?, status=? WHERE id=?",
                array_merge($params, [$id])
            );
            $this->exec("INSERT IGNORE INTO movie_genres (movie_id, genre_id) VALUES (?, ?)", [$id, (int)$_POST['genre_id']]);
            if ($posterPath) Uploader::delete($movie['poster']);
            if ($trailerPath) Uploader::delete($movie['trailer']);
            log_activity('movie_update', "Cập nhật phim #$id: {$params[1]}");
            flash('success', 'Đã cập nhật thông tin phim.');
        } else {
            $this->exec(
                "INSERT INTO movies (genre_id, title, director, actors, country, duration, release_date, age_rating, poster, trailer, description, status)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)",
                $params
            );
            $newMovieId = (int)$this->db->lastInsertId();
            if ($newMovieId > 0) {
                $this->exec("INSERT IGNORE INTO movie_genres (movie_id, genre_id) VALUES (?, ?)", [$newMovieId, (int)$_POST['genre_id']]);
            }
            log_activity('movie_create', "Thêm phim mới: {$params[1]}");
            flash('success', 'Đã thêm phim mới.');
        }
        redirect(url('movies'));
    }

    public function delete() {
        $this->requirePost();
        $movie = $this->find((int)($_POST['id'] ?? 0));
        $showtimes = (int)$this->value("SELECT COUNT(*) FROM showtimes WHERE movie_id = ?", [$movie['id']]);
        if ($showtimes > 0) {
            flash('danger', "Không thể xóa phim \"{$movie['title']}\" vì đang có $showtimes suất chiếu. Hãy đổi trạng thái sang \"Ngừng chiếu\".");
            redirect(url('movies'));
        }
        $this->exec("DELETE FROM movies WHERE id = ?", [$movie['id']]);
        Uploader::delete($movie['poster']);
        Uploader::delete($movie['trailer']);
        log_activity('movie_delete', "Xóa phim #{$movie['id']}: {$movie['title']}");
        flash('success', 'Đã xóa phim.');
        redirect(url('movies'));
    }

    private function find($id) {
        $m = $this->fetch("SELECT * FROM movies WHERE id = ?", [$id]);
        if (!$m) {
            $this->notFound('Phim không tồn tại.');
        }
        return $m;
    }
}

