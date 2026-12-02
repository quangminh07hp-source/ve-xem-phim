<div class="card">
    <form class="toolbar" method="GET" style="margin-bottom:0;">
        <input type="hidden" name="page" value="stats">
        <div class="form-group">
            <label>Thống kê theo</label>
            <select name="group">
                <option value="day" <?= selected($groupBy, 'day') ?>>Theo ngày</option>
                <option value="month" <?= selected($groupBy, 'month') ?>>Theo tháng</option>
                <option value="year" <?= selected($groupBy, 'year') ?>>Theo năm</option>
            </select>
        </div>
        <div class="form-group">
            <label>Từ ngày</label>
            <input type="date" name="from" value="<?= e($from) ?>">
        </div>
        <div class="form-group">
            <label>Đến ngày</label>
            <input type="date" name="to" value="<?= e($to) ?>">
        </div>
        <div class="form-group">
            <label>Rạp chiếu</label>
            <select name="cinema_id">
                <option value="">-- Tất cả rạp --</option>
                <?php foreach ($cinemas as $c): ?>
                    <option value="<?= $c['id'] ?>" <?= selected($cinemaId, $c['id']) ?>><?= e($c['name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <button class="btn btn-primary">Lọc thống kê</button>
    </form>
</div>

<div class="grid grid-4">
    <div class="card stat-card">
        <div class="stat-icon"><span class="material-symbols-outlined mi" aria-hidden="true">payments</span></div>
        <div>
            <div class="stat-label">Tổng doanh thu</div>
            <div class="stat-value"><?= money($totalRevenue) ?></div>
        </div>
    </div>
    <div class="card stat-card">
        <div class="stat-icon"><span class="material-symbols-outlined mi" aria-hidden="true">confirmation_number</span></div>
        <div>
            <div class="stat-label">Tổng số vé đã bán</div>
            <div class="stat-value"><?= number_format($totalTickets) ?></div>
        </div>
    </div>
    <div class="card stat-card">
        <div class="stat-icon"><span class="material-symbols-outlined mi" aria-hidden="true">event_seat</span></div>
        <div>
            <div class="stat-label">Tỷ lệ ghế được đặt</div>
            <div class="stat-value"><?= $occupancyRate ?>%</div>
        </div>
    </div>
    <div class="card stat-card">
        <div class="stat-icon"><span class="material-symbols-outlined mi" aria-hidden="true">movie</span></div>
        <div>
            <div class="stat-label">Phim / Người dùng</div>
            <div class="stat-value"><?= (int)$totalMovies ?> / <?= (int)$totalUsers ?></div>
        </div>
    </div>
</div>

<div class="grid grid-2">
    <div class="card">
        <div class="card-head"><h3>Biểu đồ doanh thu</h3></div>
        <div class="chart-box"><canvas id="revenueChart"></canvas></div>
    </div>
    <div class="card">
        <div class="card-head"><h3>Biểu đồ số lượng vé bán ra</h3></div>
        <div class="chart-box"><canvas id="ticketChart"></canvas></div>
    </div>
</div>

<div class="grid grid-2">
    <div class="card">
        <div class="card-head"><h3><span class="material-symbols-outlined mi" aria-hidden="true">emoji_events</span> Phim được đặt vé nhiều nhất</h3></div>
        <div class="table-wrap">
            <table class="table">
                <thead><tr><th>#</th><th>Tên phim</th><th>Số vé bán</th><th>Doanh thu</th></tr></thead>
                <tbody>
                <?php $i = 1; foreach (array_slice($movieStats, 0, 10) as $ms): ?>
                    <tr>
                        <td><?= $i++ ?></td>
                        <td><strong><?= e($ms['title']) ?></strong></td>
                        <td><?= number_format($ms['tickets']) ?> vé</td>
                        <td class="nowrap"><strong><?= money($ms['revenue']) ?></strong></td>
                    </tr>
                <?php endforeach; ?>
                <?php if (!$movieStats): ?><tr><td colspan="4" class="empty">Chưa có dữ liệu trong khoảng thời gian đã chọn.</td></tr><?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="card">
        <div class="card-head"><h3><span class="material-symbols-outlined mi" aria-hidden="true">apartment</span> Rạp có doanh thu cao nhất</h3></div>
        <div class="table-wrap">
            <table class="table">
                <thead><tr><th>#</th><th>Tên rạp</th><th>Số vé bán</th><th>Doanh thu</th></tr></thead>
                <tbody>
                <?php $i = 1; foreach ($cinemaStats as $cs): ?>
                    <tr>
                        <td><?= $i++ ?></td>
                        <td><strong><?= e($cs['name']) ?></strong></td>
                        <td><?= number_format($cs['tickets']) ?> vé</td>
                        <td class="nowrap"><strong><?= money($cs['revenue']) ?></strong></td>
                    </tr>
                <?php endforeach; ?>
                <?php if (!$cinemaStats): ?><tr><td colspan="4" class="empty">Chưa có dữ liệu doanh thu theo rạp.</td></tr><?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
(function () {
    const raw = <?= json_encode($series) ?>;
    const labels = Object.keys(raw);
    const revenues = labels.map(k => raw[k].revenue);
    const tickets = labels.map(k => raw[k].tickets);

    if (typeof Chart === 'undefined') return;

    new Chart(document.getElementById('revenueChart'), {
        type: 'bar',
        data: {
            labels: labels.length ? labels : ['Chưa có dữ liệu'],
            datasets: [{
                label: 'Doanh thu (VNĐ)',
                data: revenues.length ? revenues : [0],
                backgroundColor: '#f58220',
                borderRadius: 6
            }]
        },
        options: { responsive: true, maintainAspectRatio: false }
    });

    new Chart(document.getElementById('ticketChart'), {
        type: 'line',
        data: {
            labels: labels.length ? labels : ['Chưa có dữ liệu'],
            datasets: [{
                label: 'Số vé bán ra',
                data: tickets.length ? tickets : [0],
                borderColor: '#0284c7',
                backgroundColor: 'rgba(2, 132, 199, 0.15)',
                fill: true,
                tension: 0.3
            }]
        },
        options: { responsive: true, maintainAspectRatio: false }
    });
})();
</script>

