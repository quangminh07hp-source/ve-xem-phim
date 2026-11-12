<div class="card">
    <div class="card-head">
        <h2><?= $showtime ? 'Sửa suất chiếu #' . (int)$showtime['id'] : 'Thêm suất chiếu mới' ?></h2>
        <a href="<?= url('showtimes') ?>" class="btn btn-light">← Danh sách</a>
    </div>
    <?= error_summary($errors) ?>
    <form method="POST" action="<?= url('showtimes', ['do' => 'save']) ?>" class="js-validate" novalidate>
        <?= csrf_field() ?>
        <input type="hidden" name="id" value="<?= (int)($showtime['id'] ?? 0) ?>">

        <div class="form-grid">
            <div class="form-group">
                <label>Chọn phim <span class="req">*</span></label>
                <select name="movie_id" id="movieSelect" required class="<?= finv($errors, 'movie_id') ?>">
                    <option value="">-- Chọn phim --</option>
                    <?php foreach ($movies as $m): ?>
                        <option value="<?= $m['id'] ?>" data-duration="<?= (int)$m['duration'] ?>" <?= selected($old['movie_id'] ?? '', $m['id']) ?>>
                            <?= e($m['title']) ?> (<?= (int)$m['duration'] ?> phút)
                        </option>
                    <?php endforeach; ?>
                </select>
                <?= ferr($errors, 'movie_id') ?>
            </div>
            <div class="form-group">
                <label>Chọn rạp <span class="req">*</span></label>
                <select name="cinema_id" id="cinemaSelect" required class="<?= finv($errors, 'cinema_id') ?>">
                    <option value="">-- Chọn rạp --</option>
                    <?php foreach ($cinemas as $c): ?>
                        <option value="<?= $c['id'] ?>" <?= selected($old['cinema_id'] ?? '', $c['id']) ?>><?= e($c['name']) ?></option>
                    <?php endforeach; ?>
                </select>
                <?= ferr($errors, 'cinema_id') ?>
            </div>
            <div class="form-group">
                <label>Chọn phòng chiếu <span class="req">*</span></label>
                <select name="room_id" id="roomSelect" required class="<?= finv($errors, 'room_id') ?>">
                    <option value="">-- Chọn phòng --</option>
                    <?php foreach ($rooms as $r): ?>
                        <option value="<?= $r['id'] ?>" data-cinema="<?= $r['cinema_id'] ?>" <?= selected($old['room_id'] ?? '', $r['id']) ?>>
                            <?= e($r['name']) ?> (<?= e($r['room_type']) ?>)<?= $r['status'] !== 'active' ? ' - ' . $r['status'] : '' ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <?= ferr($errors, 'room_id') ?>
            </div>
            <div class="form-group">
                <label>Ngày chiếu <span class="req">*</span></label>
                <input type="date" name="show_date" value="<?= e($old['show_date'] ?? '') ?>" <?= $showtime ? '' : 'data-min-date="' . date('Y-m-d') . '"' ?> required class="<?= finv($errors, 'show_date') ?>">
                <?= ferr($errors, 'show_date') ?>
            </div>
            <div class="form-group">
                <label>Giờ bắt đầu <span class="req">*</span></label>
                <input type="time" name="show_time" id="startTime" value="<?= e(substr($old['show_time'] ?? '19:00', 0, 5)) ?>" required class="<?= finv($errors, 'show_time') ?>">
                <?= ferr($errors, 'show_time') ?>
            </div>
            <div class="form-group">
                <label>Giờ kết thúc <span class="req">*</span></label>
                <input type="time" name="end_time" id="endTime" value="<?= e(substr($old['end_time'] ?? '21:00', 0, 5)) ?>" required class="<?= finv($errors, 'end_time') ?>">
                <div class="hint">Tự động gợi ý = giờ bắt đầu + thời lượng phim + 15 phút dọn phòng</div>
                <?= ferr($errors, 'end_time') ?>
            </div>
            <div class="form-group">
                <label>Giá vé cơ bản (VNĐ) <span class="req">*</span></label>
                <input type="number" name="price" value="<?= (int)($old['price'] ?? 90000) ?>" required min="1000" step="1000" data-money class="<?= finv($errors, 'price') ?>">
                <?= ferr($errors, 'price') ?>
            </div>
        </div>

        <div class="form-actions">
            <a href="<?= url('showtimes') ?>" class="btn btn-light">Hủy</a>
            <button type="submit" class="btn btn-primary">Lưu suất chiếu</button>
        </div>
    </form>
</div>

<script>
(function () {
    const cinemaSel = document.getElementById('cinemaSelect');
    const roomSel = document.getElementById('roomSelect');
    const movieSel = document.getElementById('movieSelect');
    const startIn = document.getElementById('startTime');
    const endIn = document.getElementById('endTime');
    const allRooms = Array.from(roomSel.querySelectorAll('option[data-cinema]'));

    function filterRooms() {
        const cid = cinemaSel.value;
        const current = roomSel.value;
        roomSel.innerHTML = '<option value="">-- Chọn phòng --</option>';
        allRooms.forEach(opt => {
            if (!cid || opt.dataset.cinema === cid) {
                const clone = opt.cloneNode(true);
                if (clone.value === current) clone.selected = true;
                roomSel.appendChild(clone);
            }
        });
    }

    function autoEndTime() {
        const opt = movieSel.selectedOptions[0];
        if (!opt || !opt.dataset.duration || !startIn.value) return;
        const dur = parseInt(opt.dataset.duration, 10) + 15;
        const [h, m] = startIn.value.split(':').map(Number);
        const total = Math.min(23 * 60 + 59, h * 60 + m + dur);
        const eh = String(Math.floor(total / 60)).padStart(2, '0');
        const em = String(total % 60).padStart(2, '0');
        endIn.value = eh + ':' + em;
    }

    cinemaSel.addEventListener('change', filterRooms);
    movieSel.addEventListener('change', autoEndTime);
    startIn.addEventListener('change', autoEndTime);
    filterRooms();
})();
</script>

