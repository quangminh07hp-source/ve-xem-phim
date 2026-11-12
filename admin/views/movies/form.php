<div class="card">
    <div class="card-head">
        <h2><?= $movie ? 'Sửa thông tin phim' : 'Thêm phim mới' ?></h2>
        <a href="<?= url('movies') ?>" class="btn btn-light">← Danh sách</a>
    </div>
    <?= error_summary($errors) ?>
    <form method="POST" action="<?= url('movies', ['do' => 'save']) ?>" enctype="multipart/form-data" class="js-validate" novalidate>
        <?= csrf_field() ?>
        <input type="hidden" name="id" value="<?= (int)($movie['id'] ?? 0) ?>">

        <div class="form-grid">
            <div class="form-group">
                <label>Tên phim <span class="req">*</span></label>
                <input type="text" name="title" value="<?= e($old['title'] ?? '') ?>" required maxlength="200" class="<?= finv($errors, 'title') ?>">
                <?= ferr($errors, 'title') ?>
            </div>
            <div class="form-group">
                <label>Thể loại phim <span class="req">*</span></label>
                <select name="genre_id" required class="<?= finv($errors, 'genre_id') ?>">
                    <option value="">-- Chọn thể loại --</option>
                    <?php foreach ($genres as $g): ?>
                        <option value="<?= $g['id'] ?>" <?= selected($old['genre_id'] ?? '', $g['id']) ?>><?= e($g['name']) ?></option>
                    <?php endforeach; ?>
                </select>
                <?= ferr($errors, 'genre_id') ?>
            </div>
            <div class="form-group">
                <label>Đạo diễn <span class="req">*</span></label>
                <input type="text" name="director" value="<?= e($old['director'] ?? '') ?>" required maxlength="150" class="<?= finv($errors, 'director') ?>">
                <?= ferr($errors, 'director') ?>
            </div>
            <div class="form-group">
                <label>Diễn viên <span class="req">*</span></label>
                <input type="text" name="actors" value="<?= e($old['actors'] ?? 'Đang cập nhật') ?>" required maxlength="500" placeholder="VD: Thái Hòa, Kaity Nguyễn..." class="<?= finv($errors, 'actors') ?>">
                <?= ferr($errors, 'actors') ?>
            </div>
            <div class="form-group">
                <label>Quốc gia <span class="req">*</span></label>
                <input type="text" name="country" value="<?= e($old['country'] ?? 'Việt Nam') ?>" required maxlength="100" class="<?= finv($errors, 'country') ?>">
                <?= ferr($errors, 'country') ?>
            </div>
            <div class="form-group">
                <label>Thời lượng (phút) <span class="req">*</span></label>
                <input type="number" name="duration" value="<?= (int)($old['duration'] ?? 110) ?>" required min="15" max="400" class="<?= finv($errors, 'duration') ?>">
                <?= ferr($errors, 'duration') ?>
            </div>
            <div class="form-group">
                <label>Ngày khởi chiếu <span class="req">*</span></label>
                <input type="date" name="release_date" value="<?= e($old['release_date'] ?? '') ?>" required class="<?= finv($errors, 'release_date') ?>">
                <?= ferr($errors, 'release_date') ?>
            </div>
            <div class="form-group">
                <label>Độ tuổi giới hạn <span class="req">*</span></label>
                <select name="age_rating" required>
                    <?php foreach (AGE_RATINGS as $code => $lbl): ?>
                        <option value="<?= e($code) ?>" <?= selected($old['age_rating'] ?? 'T16', $code) ?>><?= e($lbl) ?></option>
                    <?php endforeach; ?>
                </select>
                <?= ferr($errors, 'age_rating') ?>
            </div>
            <div class="form-group">
                <label>Trạng thái phim <span class="req">*</span></label>
                <select name="status" required>
                    <?php foreach (MOVIE_STATUSES as $code => $v): ?>
                        <option value="<?= e($code) ?>" <?= selected($old['status'] ?? 'now_showing', $code) ?>><?= e($v[0]) ?></option>
                    <?php endforeach; ?>
                </select>
                <?= ferr($errors, 'status') ?>
            </div>
            <div class="form-group">
                <label>Upload Poster <?= $movie ? '' : '<span class="req">*</span>' ?></label>
                <input type="file" name="poster_file" accept=".jpg,.jpeg,.png,.webp,.gif" data-max-mb="2" data-preview="#posterPreview" <?= $movie ? '' : 'required' ?> class="<?= finv($errors, 'poster_file') ?>">
                <div class="hint">JPG, PNG, WEBP · tối đa 2MB</div>
                <?= ferr($errors, 'poster_file') ?>
                <img id="posterPreview" class="preview-img" src="<?= e(asset_url($movie['poster'] ?? '')) ?>" alt="" style="<?= empty($movie['poster']) ? 'display:none' : '' ?>">
            </div>
            <div class="form-group">
                <label>Đường dẫn Trailer (YouTube URL / ID)</label>
                <input type="text" name="trailer" value="<?= e($old['trailer'] ?? '') ?>" placeholder="VD: https://www.youtube.com/watch?v=... hoặc mã ID" class="<?= finv($errors, 'trailer') ?>">
                <?= ferr($errors, 'trailer') ?>
            </div>
            <div class="form-group">
                <label>Hoặc Upload file Video Trailer</label>
                <input type="file" name="trailer_file" accept=".mp4,.webm,.ogg" data-max-mb="40" class="<?= finv($errors, 'trailer_file') ?>">
                <div class="hint">MP4, WEBM · tối đa 40MB</div>
                <?= ferr($errors, 'trailer_file') ?>
            </div>
            <div class="form-group full">
                <label>Nội dung tóm tắt phim <span class="req">*</span></label>
                <textarea name="description" required minlength="10" class="<?= finv($errors, 'description') ?>"><?= e($old['description'] ?? '') ?></textarea>
                <?= ferr($errors, 'description') ?>
            </div>
        </div>

        <div class="form-actions">
            <a href="<?= url('movies') ?>" class="btn btn-light">Hủy</a>
            <button type="submit" class="btn btn-primary">Lưu phim</button>
        </div>
    </form>
</div>

