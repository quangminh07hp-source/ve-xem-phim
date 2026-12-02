<div class="card">
    <div class="card-head">
        <h2><?= $room ? 'Sửa phòng chiếu & sơ đồ ghế' : 'Thêm phòng chiếu mới' ?></h2>
        <a href="<?= url('rooms') ?>" class="btn btn-light">← Danh sách</a>
    </div>
    <?= error_summary($errors) ?>
    <form method="POST" action="<?= url('rooms', ['do' => 'save']) ?>" class="js-validate" novalidate>
        <?= csrf_field() ?>
        <input type="hidden" name="id" value="<?= (int)($room['id'] ?? 0) ?>">
        <input type="hidden" name="seat_layout" id="seatLayoutInput" value="<?= e($old['seat_layout'] ?? '') ?>">

        <div class="form-grid">
            <div class="form-group">
                <label>Thuộc rạp <span class="req">*</span></label>
                <select name="cinema_id" required class="<?= finv($errors, 'cinema_id') ?>">
                    <option value="">-- Chọn rạp --</option>
                    <?php foreach ($cinemas as $c): ?>
                        <option value="<?= $c['id'] ?>" <?= selected($old['cinema_id'] ?? '', $c['id']) ?>><?= e($c['name']) ?></option>
                    <?php endforeach; ?>
                </select>
                <?= ferr($errors, 'cinema_id') ?>
            </div>
            <div class="form-group">
                <label>Tên phòng <span class="req">*</span></label>
                <input type="text" name="name" value="<?= e($old['name'] ?? '') ?>" required maxlength="100" placeholder="VD: Phòng IMAX 01" class="<?= finv($errors, 'name') ?>">
                <?= ferr($errors, 'name') ?>
            </div>
            <div class="form-group">
                <label>Loại phòng <span class="req">*</span></label>
                <select name="room_type" required>
                    <?php foreach (ROOM_TYPES as $t): ?>
                        <option value="<?= e($t) ?>" <?= selected($old['room_type'] ?? '2D', $t) ?>><?= e($t) ?></option>
                    <?php endforeach; ?>
                </select>
                <?= ferr($errors, 'room_type') ?>
            </div>
            <div class="form-group">
                <label>Trạng thái phòng <span class="req">*</span></label>
                <select name="status" required>
                    <option value="active" <?= selected($old['status'] ?? 'active', 'active') ?>>Hoạt động</option>
                    <option value="maintenance" <?= selected($old['status'] ?? '', 'maintenance') ?>>Đang bảo trì</option>
                    <option value="inactive" <?= selected($old['status'] ?? '', 'inactive') ?>>Ngừng hoạt động</option>
                </select>
                <?= ferr($errors, 'status') ?>
            </div>
            <div class="form-group">
                <label>Số hàng ghế (A–T) <span class="req">*</span></label>
                <input type="number" name="rows_count" id="rowsCount" value="<?= (int)($old['rows_count'] ?? 5) ?>" required min="1" max="20">
                <?= ferr($errors, 'rows_count') ?>
            </div>
            <div class="form-group">
                <label>Số ghế mỗi hàng (1–24) <span class="req">*</span></label>
                <input type="number" name="cols_count" id="colsCount" value="<?= (int)($old['cols_count'] ?? 8) ?>" required min="1" max="24">
                <?= ferr($errors, 'cols_count') ?>
            </div>
        </div>

        <div class="card" style="background:#f9fafb;margin-top:8px;">
            <div class="card-head">
                <h3>Thiết kế sơ đồ ghế ngồi (Sức chứa khả dụng: <span id="capNum">0</span> ghế)</h3>
                <div class="seat-tools" id="seatTools">
                    <span class="small muted" style="align-self:center;">Chọn loại rồi nhấp vào ghế:</span>
                    <button type="button" class="btn btn-light btn-sm active" data-brush="normal">Ghế thường</button>
                    <button type="button" class="btn btn-light btn-sm" data-brush="vip">Ghế VIP</button>
                    <button type="button" class="btn btn-light btn-sm" data-brush="couple">Ghế đôi</button>
                    <button type="button" class="btn btn-light btn-sm" data-brush="triple">Ghế ba</button>
                    <button type="button" class="btn btn-light btn-sm" data-brush="disabled">Lối đi / Hỏng</button>
                </div>
            </div>
            <div class="seat-editor">
                <div class="seat-screen">MÀN HÌNH CHIẾU</div>
                <div class="seat-rows" id="seatGrid"></div>
                <div class="seat-legend-ed">
                    <span><i style="background:#e2e8f0"></i> Thường</span>
                    <span><i style="background:#fde68a;border-color:#f59e0b"></i> VIP</span>
                    <span><i style="background:#fbcfe8;border-color:#ec4899"></i> Ghế đôi</span>
                    <span><i style="background:#ede9fe;border-color:#8b5cf6"></i> Ghế ba</span>
                    <span><i style="border-style:dashed;background:transparent"></i> Lối đi / Hỏng</span>
                </div>
            </div>
        </div>

        <div class="form-actions">
            <a href="<?= url('rooms') ?>" class="btn btn-light">Hủy</a>
            <button type="submit" class="btn btn-primary">Lưu phòng chiếu</button>
        </div>
    </form>
</div>

<script>
(function () {
    const rowsIn = document.getElementById('rowsCount');
    const colsIn = document.getElementById('colsCount');
    const layoutIn = document.getElementById('seatLayoutInput');
    const grid = document.getElementById('seatGrid');
    const capNum = document.getElementById('capNum');
    let brush = 'normal';
    let layout = {};
    try { layout = JSON.parse(layoutIn.value || '{}') || {}; } catch (_) { layout = {}; }

    document.querySelectorAll('#seatTools [data-brush]').forEach(btn => {
        btn.addEventListener('click', () => {
            document.querySelectorAll('#seatTools [data-brush]').forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
            brush = btn.dataset.brush;
        });
    });

    function defaultType(rIdx, rows, cols) {
        if (rIdx === rows - 1) return 'triple';
        if (rows >= 4 && rIdx === rows - 2) return 'couple';
        const normalRows = (rows * cols >= 96 || rows >= 8) ? 3 : 2;
        if ((rows >= 5 && rIdx >= normalRows && rIdx < rows - 2) || (rows >= 3 && rows <= 4 && rIdx === 1)) return 'vip';
        return 'normal';
    }

    function render() {
        const rows = Math.max(1, Math.min(20, parseInt(rowsIn.value || '5', 10)));
        const cols = Math.max(1, Math.min(24, parseInt(colsIn.value || '8', 10)));
        grid.innerHTML = '';
        let activeSeats = 0;
        const clean = {};

        for (let r = 0; r < rows; r++) {
            const rowLetter = String.fromCharCode(65 + r);
            const rowEl = document.createElement('div');
            rowEl.className = 'seat-row-ed';
            rowEl.style.justifyContent = 'center';
            rowEl.innerHTML = '<span class="row-lbl">' + rowLetter + '</span>';

            const defRowType = defaultType(r, rows, cols);
            if (defRowType === 'triple' && cols >= 3) {
                for (let c = 1; c + 2 <= cols; c += 3) {
                    const code = rowLetter + c + '-' + rowLetter + (c + 1) + '-' + rowLetter + (c + 2);
                    const type = layout[code] || 'triple';
                    clean[code] = type;
                    if (type !== 'disabled') activeSeats++;
                    const cell = document.createElement('div');
                    cell.className = 'seat-cell ' + type;
                    cell.textContent = code;
                    cell.title = 'Nhấp để đổi loại ghế ' + code;
                    cell.addEventListener('click', () => { layout[code] = brush; render(); });
                    rowEl.appendChild(cell);
                }
            } else if (defRowType === 'couple' && cols >= 2) {
                for (let c = 1; c + 1 <= cols; c += 2) {
                    const code = rowLetter + c + '-' + rowLetter + (c + 1);
                    const type = layout[code] || 'couple';
                    clean[code] = type;
                    if (type !== 'disabled') activeSeats++;
                    const cell = document.createElement('div');
                    cell.className = 'seat-cell ' + type;
                    cell.textContent = code;
                    cell.title = 'Nhấp để đổi loại ghế ' + code;
                    cell.addEventListener('click', () => { layout[code] = brush; render(); });
                    rowEl.appendChild(cell);
                }
            } else {
                for (let c = 1; c <= cols; c++) {
                    const code = rowLetter + c;
                    const type = layout[code] || defRowType;
                    clean[code] = type;
                    if (type !== 'disabled') activeSeats++;

                    const cell = document.createElement('div');
                    cell.className = 'seat-cell ' + type;
                    cell.textContent = code;
                    cell.title = 'Nhấp để đổi loại ghế ' + code;
                    cell.addEventListener('click', () => {
                        layout[code] = brush;
                        render();
                    });
                    rowEl.appendChild(cell);
                }
            }
            const rightLbl = document.createElement('span');
            rightLbl.className = 'row-lbl';
            rightLbl.textContent = rowLetter;
            rowEl.appendChild(rightLbl);
            grid.appendChild(rowEl);
        }

        capNum.textContent = activeSeats;
        layoutIn.value = JSON.stringify(clean);
    }

    rowsIn.addEventListener('change', render);
    colsIn.addEventListener('change', render);
    render();
})();
</script>

