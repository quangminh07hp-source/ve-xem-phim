<?php
$me = Auth::user();
$currentPage = $_GET['page'] ?? 'dashboard';
$menu = [
    ['dashboard', '📊', 'Tổng quan'],
    ['stats', '📈', 'Thống kê'],
    ['__group', 'Vận hành'],
    ['bookings', '🎟️', 'Đơn đặt vé'],
    ['combo_orders', '🍿', 'Lịch sử đồ ăn'],
    ['showtimes', '🕒', 'Suất chiếu'],
    ['__group', 'Nội dung'],
    ['movies', '🎬', 'Phim'],
    ['genres', '🏷️', 'Thể loại'],
    ['comments', '💬', 'Bình luận'],
    ['__group', 'Cơ sở vật chất'],
    ['cinemas', '🏢', 'Rạp chiếu'],
    ['rooms', '🚪', 'Phòng chiếu'],
    ['__group', 'Hệ thống'],
    ['users', '👥', 'Người dùng'],
    ['roles', '🔐', 'Phân quyền'],
];
// Lọc menu theo quyền (backend vẫn kiểm tra lại ở từng controller)
$visible = [];
$pendingGroup = null;
foreach ($menu as $item) {
    if ($item[0] === '__group') {
        $pendingGroup = $item;
        continue;
    }
    if (Auth::can($item[0] === 'combo_orders' ? 'bookings' : $item[0])) {
        if ($pendingGroup) {
            $visible[] = $pendingGroup;
            $pendingGroup = null;
        }
        $visible[] = $item;
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($title ?: 'Quản trị') ?> - MOFLIX Admin</title>
    <link rel="stylesheet" href="assets/admin.css?v=3">
</head>
<body>
<div class="admin-shell">
    <aside class="sidebar" id="sidebar">
        <a href="index.php" class="sidebar-brand">
            <span class="brand-mark">M</span>
            <span>MOFLIX <small>Admin</small></span>
        </a>
        <nav class="sidebar-nav">
            <?php foreach ($visible as $item): ?>
                <?php if ($item[0] === '__group'): ?>
                    <div class="nav-group"><?= e($item[1]) ?></div>
                <?php else: ?>
                    <a href="<?= url($item[0]) ?>" class="nav-item <?= $currentPage === $item[0] ? 'active' : '' ?>">
                        <span class="nav-icon"><?= $item[1] ?></span><?= e($item[2]) ?>
                    </a>
                <?php endif; ?>
            <?php endforeach; ?>
        </nav>
        <div class="sidebar-foot">
            <a href="../index.php" target="_blank">🌐 Xem trang khách hàng</a>
        </div>
    </aside>

    <div class="main">
        <header class="topbar">
            <button class="icon-btn" id="sidebarToggle" type="button" aria-label="Menu">☰</button>
            <h1 class="page-title"><?= e($title) ?></h1>
            <div class="topbar-user">
                <div class="avatar"><?= e(mb_strtoupper(mb_substr($me['fullname'] ?? 'A', 0, 1))) ?></div>
                <div class="user-meta">
                    <strong><?= e($me['fullname'] ?? '') ?></strong>
                    <small><?= e($me['role_name'] ?? '') ?><?= !empty($me['cinema_name']) && Auth::isStaff() ? ' · ' . e($me['cinema_name']) : '' ?></small>
                </div>
                <form method="POST" action="index.php?page=logout">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn btn-light btn-sm">Đăng xuất</button>
                </form>
            </div>
        </header>

        <main class="content">
            <?php foreach (get_flashes() as $f): ?>
                <div class="alert alert-<?= e($f['type']) ?> js-autohide"><?= e($f['message']) ?></div>
            <?php endforeach; ?>
            <?= $content ?>
        </main>
    </div>
</div>
<script src="assets/admin.js?v=2"></script>
</body>
</html>

