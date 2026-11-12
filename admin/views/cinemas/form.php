<div class="card">
    <div class="card-head">
        <h2><?= $cinema ? 'Sửa thông tin rạp' : 'Thêm rạp mới' ?></h2>
        <a href="<?= url('cinemas') ?>" class="btn btn-light">← Danh sách</a>
    </div>
    <?= error_summary($errors) ?>
    <form method="POST" action="<?= url('cinemas', ['do' => 'save']) ?>" enctype="multipart/form-data" class="js-validate" novalidate>
        <?= csrf_field() ?>
        <input type="hidden" name="id" value="<?= (int)($cinema['id'] ?? 0) ?>">
        <div class="form-grid">
            <div class="form-group">
                <label>Tên rạp <span class="req">*</span></label>
                <input type="text" name="name" value="<?= e($old['name'] ?? '') ?>" required maxlength="150" class="<?= finv($errors, 'name') ?>">
                <?= ferr($errors, 'name') ?>
            </div>
            <div class="form-group">
                <label>Số điện thoại <span class="req">*</span></label>
                <input type="tel" name="phone" value="<?= e($old['phone'] ?? '') ?>" required data-phone placeholder="VD: 02412345678" class="<?= finv($errors, 'phone') ?>">
                <?= ferr($errors, 'phone') ?>
            </div>
            <div class="form-group full">
                <label>Địa chỉ <span class="req">*</span></label>
                <input type="text" name="address" value="<?= e($old['address'] ?? '') ?>" required maxlength="255" class="<?= finv($errors, 'address') ?>">
                <?= ferr($errors, 'address') ?>
            </div>
            <div class="form-group">
                <label>Trạng thái hoạt động <span class="req">*</span></label>
                <select name="status" required>
                    <option value="active" <?= selected($old['status'] ?? 'active', 'active') ?>>Đang hoạt động</option>
                    <option value="inactive" <?= selected($old['status'] ?? '', 'inactive') ?>>Ngừng hoạt động</option>
                </select>
                <?= ferr($errors, 'status') ?>
            </div>
            <div class="form-group">
                <label>Hình ảnh rạp</label>
                <input type="file" name="image" accept=".jpg,.jpeg,.png,.webp,.gif" data-max-mb="2" data-preview="#cinemaPreview" class="<?= finv($errors, 'image') ?>">
                <div class="hint">JPG, PNG, WEBP, GIF · tối đa 2MB<?= $cinema ? ' · để trống nếu giữ ảnh cũ' : '' ?></div>
                <?= ferr($errors, 'image') ?>
                <img id="cinemaPreview" class="preview-img" src="<?= e(asset_url($cinema['image'] ?? '')) ?>" alt="" style="<?= empty($cinema['image']) ? 'display:none' : '' ?>">
            </div>
        </div>
        <div class="form-actions">
            <a href="<?= url('cinemas') ?>" class="btn btn-light">Hủy</a>
            <button type="submit" class="btn btn-primary">Lưu</button>
        </div>
    </form>
</div>

