<div class="card">
    <div class="card-head">
        <h2>Danh sách phim (<?= (int)$total ?>)</h2>
        <a href="<?= url('movies', ['do' => 'create']) ?>" class="btn btn-primary">+ Thêm phim mới</a>
    </div>

    <form class="toolbar" method="GET">
        <input type="hidden" name="page" value="movies">
        <div class="form-group"><input type="search" name="q" value="<?= e($q) ?>" placeholder="Tên phim, đạo diễn, diễn viên..."></div>
        <div class="form-group">
            <select name="genre_id">
                <option value="">-- Tất cả thể loại --</option>
                <?php foreach ($genres as $g): ?>
                    <option value="<?= $g['id'] ?>" <?= selected($genreId, $g['id']) ?>><?= e($g['name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group">
            <select name="status">
                <option value="">-- Trạng thái --</option>
                <?php foreach (MOVIE_STATUSES as $k => $v): ?>
                    <option value="<?= $k ?>" <?= selected($status, $k) ?>><?= e($v[0]) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <button class="btn btn-light">Lọc</button>
    </form>

    <div class="table-wrap">
        <table class="table">
            <thead><tr><th>Poster</th><th>Tên phim</th><th>Thể loại</th><th>Thời lượng</th><th>Khởi chiếu</th><th>Độ tuổi</th><th>Suất chiếu</th><th>Trạng thái</th><th></th></tr></thead>
            <tbody>
            <?php foreach ($movies as $m):
                [$stText, $stColor] = MOVIE_STATUSES[$m['status'] ?? 'now_showing'] ?? ['Đang chiếu', 'success'];
            ?>
                <tr>
                    <td><img class="thumb" src="<?= e(asset_url($m['poster'])) ?>" alt=""></td>
                    <td>
                        <strong><?= e($m['title']) ?></strong>
                        <div class="muted small">ĐD: <?= e($m['director']) ?><?= $m['country'] ? ' · ' . e($m['country']) : '' ?></div>
                    </td>
                    <td><?= e($m['genre_name']) ?></td>
                    <td class="nowrap"><?= (int)$m['duration'] ?> phút</td>
                    <td class="nowrap"><?= fdate($m['release_date']) ?></td>
                    <td><?= badge($m['age_rating'] ?: 'T16', 'warning') ?></td>
                    <td><?= (int)$m['showtime_count'] ?></td>
                    <td><?= badge($stText, $stColor) ?></td>
                    <td class="actions">
                        <a class="btn btn-light btn-sm" href="<?= url('showtimes', ['movie_id' => $m['id']]) ?>">Suất chiếu</a>
                        <a class="btn btn-light btn-sm" href="<?= url('movies', ['do' => 'edit', 'id' => $m['id']]) ?>">Sửa</a>
                        <form method="POST" action="<?= url('movies', ['do' => 'delete']) ?>" data-confirm="Xóa phim &quot;<?= e($m['title']) ?>&quot;?">
                            <?= csrf_field() ?><input type="hidden" name="id" value="<?= $m['id'] ?>">
                            <button class="btn btn-outline-danger btn-sm">Xóa</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$movies): ?><tr><td colspan="9" class="empty">Không có phim nào phù hợp.</td></tr><?php endif; ?>
            </tbody>
        </table>
    </div>
    <?= pager($page, $pages) ?>
</div>

