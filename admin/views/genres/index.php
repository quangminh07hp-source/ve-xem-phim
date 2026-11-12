<div class="grid grid-2">
    <div class="card">
        <div class="card-head">
            <h2><?= $editGenre ? 'Sửa thể loại #' . (int)$editGenre['id'] : 'Thêm thể loại mới' ?></h2>
            <?php if ($editGenre): ?>
                <a class="btn btn-light btn-sm" href="<?= url('genres') ?>">+ Tạo mới</a>
            <?php endif; ?>
        </div>
        <?= error_summary($errors) ?>
        <form method="POST" action="<?= url('genres', ['do' => 'save']) ?>" class="js-validate" novalidate>
            <?= csrf_field() ?>
            <input type="hidden" name="id" value="<?= (int)($editGenre['id'] ?? 0) ?>">
            <div class="form-group">
                <label>Tên thể loại <span class="req">*</span></label>
                <input type="text" name="name" value="<?= e($old['name'] ?? '') ?>" required maxlength="100" placeholder="VD: Hành Động, Kinh Dị..." class="<?= finv($errors, 'name') ?>">
                <?= ferr($errors, 'name') ?>
            </div>
            <div class="form-actions">
                <?php if ($editGenre): ?><a class="btn btn-light" href="<?= url('genres') ?>">Hủy</a><?php endif; ?>
                <button type="submit" class="btn btn-primary"><?= $editGenre ? 'Cập nhật' : 'Thêm thể loại' ?></button>
            </div>
        </form>
    </div>

    <div class="card">
        <div class="card-head">
            <h2>Danh sách thể loại (<?= count($genres) ?>)</h2>
        </div>
        <form class="toolbar" method="GET">
            <input type="hidden" name="page" value="genres">
            <div class="form-group"><input type="search" name="q" value="<?= e($q) ?>" placeholder="Tìm tên thể loại..."></div>
            <button class="btn btn-light">Tìm kiếm</button>
        </form>
        <div class="table-wrap">
            <table class="table">
                <thead><tr><th>ID</th><th>Tên thể loại</th><th>Số phim sử dụng</th><th></th></tr></thead>
                <tbody>
                <?php foreach ($genres as $g): ?>
                    <tr>
                        <td>#<?= (int)$g['id'] ?></td>
                        <td><strong><?= e($g['name']) ?></strong></td>
                        <td>
                            <?php if ((int)$g['movie_count'] > 0): ?>
                                <a href="<?= url('movies', ['genre_id' => $g['id']]) ?>"><?= badge($g['movie_count'] . ' phim đang dùng', 'info') ?></a>
                            <?php else: ?>
                                <?= badge('Chưa sử dụng', 'secondary') ?>
                            <?php endif; ?>
                        </td>
                        <td class="actions">
                            <a class="btn btn-light btn-sm" href="<?= url('genres', ['edit' => $g['id']]) ?>">Sửa</a>
                            <form method="POST" action="<?= url('genres', ['do' => 'delete']) ?>" data-confirm="Xóa thể loại &quot;<?= e($g['name']) ?>&quot;?">
                                <?= csrf_field() ?><input type="hidden" name="id" value="<?= $g['id'] ?>">
                                <button class="btn btn-outline-danger btn-sm">Xóa</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <?php if (!$genres): ?><tr><td colspan="4" class="empty">Không tìm thấy thể loại nào.</td></tr><?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

