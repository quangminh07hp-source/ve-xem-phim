<div class="tabs">
    <a href="<?= url('comments') ?>" class="<?= $tab !== 'reports' ? 'active' : '' ?>">Tất cả bình luận</a>
    <a href="<?= url('comments', ['tab' => 'reports']) ?>" class="<?= $tab === 'reports' ? 'active' : '' ?>">
        Báo cáo vi phạm<?= !empty($pendingReports) ? ' (' . (int)$pendingReports . ')' : '' ?>
    </a>
</div>

<?php if ($tab === 'reports'): ?>
<div class="card">
    <div class="card-head"><h2>Danh sách báo cáo vi phạm (<?= count($reports) ?>)</h2></div>
    <div class="table-wrap">
        <table class="table">
            <thead><tr><th>Phim</th><th>Nội dung bình luận</th><th>Tác giả</th><th>Người báo cáo / Lý do</th><th>Trạng thái</th><th></th></tr></thead>
            <tbody>
            <?php foreach ($reports as $r): ?>
                <tr>
                    <td><?= e($r['movie_title']) ?></td>
                    <td><?= e($r['content']) ?></td>
                    <td><?= e($r['author_name']) ?></td>
                    <td><strong><?= e($r['reason']) ?></strong><div class="muted small">Bởi <?= e($r['reporter_name']) ?> · <?= fdate($r['created_at'], 'd/m/Y H:i') ?></div></td>
                    <td><?= $r['status'] === 'pending' ? badge('Chờ xử lý', 'warning') : badge('Đã xử lý', 'success') ?></td>
                    <td class="actions">
                        <?php if ($r['status'] === 'pending'): ?>
                            <form method="POST" action="<?= url('comments', ['do' => 'resolveReport']) ?>">
                                <?= csrf_field() ?><input type="hidden" name="id" value="<?= $r['id'] ?>"><input type="hidden" name="report_action" value="hide">
                                <button class="btn btn-light btn-sm">Ẩn bình luận</button>
                            </form>
                            <form method="POST" action="<?= url('comments', ['do' => 'resolveReport']) ?>" data-confirm="Xóa bình luận vi phạm này?">
                                <?= csrf_field() ?><input type="hidden" name="id" value="<?= $r['id'] ?>"><input type="hidden" name="report_action" value="delete">
                                <button class="btn btn-outline-danger btn-sm">Xóa</button>
                            </form>
                            <form method="POST" action="<?= url('comments', ['do' => 'resolveReport']) ?>">
                                <?= csrf_field() ?><input type="hidden" name="id" value="<?= $r['id'] ?>"><input type="hidden" name="report_action" value="dismiss">
                                <button class="btn btn-light btn-sm">Bỏ qua</button>
                            </form>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$reports): ?><tr><td colspan="6" class="empty">Chưa có báo cáo vi phạm nào.</td></tr><?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php else: ?>
<div class="card">
    <div class="card-head">
        <h2>Danh sách bình luận (<?= (int)$total ?>)</h2>
        <form method="POST" action="<?= url('comments', ['do' => 'scan']) ?>">
            <?= csrf_field() ?>
            <button class="btn btn-light"><span class="material-symbols-outlined mi" aria-hidden="true">shield</span> Quét kiểm duyệt nội dung không phù hợp</button>
        </form>
    </div>

    <form class="toolbar" method="GET">
        <input type="hidden" name="page" value="comments">
        <div class="form-group"><input type="search" name="q" value="<?= e($q) ?>" placeholder="Tìm nội dung, người dùng..."></div>
        <div class="form-group">
            <select name="movie_id">
                <option value="">-- Lọc theo phim --</option>
                <?php foreach ($movies as $m): ?>
                    <option value="<?= $m['id'] ?>" <?= selected($movieId, $m['id']) ?>><?= e($m['title']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group">
            <select name="status">
                <option value="">-- Trạng thái --</option>
                <option value="visible" <?= selected($status, 'visible') ?>>Hiển thị</option>
                <option value="hidden" <?= selected($status, 'hidden') ?>>Đã ẩn</option>
                <option value="flagged" <?= selected($status, 'flagged') ?>>Cần kiểm duyệt</option>
            </select>
        </div>
        <button class="btn btn-light">Lọc</button>
    </form>

    <div class="table-wrap">
        <table class="table">
            <thead><tr><th>Người dùng</th><th>Phim</th><th>Đánh giá</th><th>Nội dung</th><th>Ngày gửi</th><th>Trạng thái</th><th></th></tr></thead>
            <tbody>
            <?php foreach ($comments as $c): ?>
                <tr>
                    <td><strong><?= e($c['fullname']) ?></strong><div class="muted small"><?= e($c['email']) ?></div></td>
                    <td><?= e($c['movie_title']) ?></td>
                    <td class="nowrap"><span class="material-symbols-outlined mi mi-fill" aria-hidden="true">star</span> <?= (int)$c['rating'] ?>/5</td>
                    <td>
                        <?= e($c['content']) ?>
                        <?php if (contains_banned_words($c['content'])): ?><?= badge('Từ ngữ nhạy cảm', 'danger') ?><?php endif; ?>
                        <?php if ((int)$c['report_count'] > 0): ?><?= badge($c['report_count'] . ' báo cáo', 'warning') ?><?php endif; ?>
                    </td>
                    <td class="nowrap small"><?= fdate($c['created_at'], 'd/m/Y H:i') ?></td>
                    <td>
                        <?php
                        if ($c['status'] === 'visible') echo badge('Hiển thị', 'success');
                        elseif ($c['status'] === 'flagged') echo badge('Cần duyệt', 'warning');
                        else echo badge('Đã ẩn', 'secondary');
                        ?>
                    </td>
                    <td class="actions">
                        <form method="POST" action="<?= url('comments', ['do' => 'toggle']) ?>">
                            <?= csrf_field() ?><input type="hidden" name="id" value="<?= $c['id'] ?>">
                            <input type="hidden" name="to" value="<?= $c['status'] === 'visible' ? 'hidden' : 'visible' ?>">
                            <button class="btn btn-light btn-sm"><?= $c['status'] === 'visible' ? 'Ẩn' : 'Hiện' ?></button>
                        </form>
                        <form method="POST" action="<?= url('comments', ['do' => 'delete']) ?>" data-confirm="Xóa bình luận này?">
                            <?= csrf_field() ?><input type="hidden" name="id" value="<?= $c['id'] ?>">
                            <button class="btn btn-outline-danger btn-sm">Xóa</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$comments): ?><tr><td colspan="7" class="empty">Chưa có bình luận nào.</td></tr><?php endif; ?>
            </tbody>
        </table>
    </div>
    <?= pager($page, $pages) ?>
</div>
<?php endif; ?>

