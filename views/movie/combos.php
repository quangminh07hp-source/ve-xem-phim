<?php
$comboItems = [
    [
        'id' => 'solo',
        'cat' => 'combo',
        'name' => 'Combo Solo MOFLIX',
        'desc' => '01 Bắp rang bơ cỡ lớn (Ngọt / Phô mai / Caramel) + 01 Nước ngọt cỡ lớn (Coca / Pepsi / Sprite).',
        'price' => 89000,
        'old_price' => 105000,
        'tag' => 'Bán chạy',
        'theme' => 'amber',
        'icon' => '🍿🥤',
    ],
    [
        'id' => 'couple',
        'cat' => 'combo',
        'name' => 'Combo Couple Sweet',
        'desc' => '01 Bắp lớn vị tự chọn + 02 Nước ngọt cỡ lớn 32oz. Lựa chọn hoàn hảo cho cặp đôi.',
        'price' => 119000,
        'old_price' => 145000,
        'tag' => 'Dành cho 2 người',
        'theme' => 'rose',
        'icon' => '🍿🥤🥤',
    ],
    [
        'id' => 'triple',
        'cat' => 'combo',
        'name' => 'Combo Triple Friends',
        'desc' => '02 Bắp lớn (2 vị tự chọn) + 03 Nước ngọt cỡ lớn + 01 Snack khoai tây giòn.',
        'price' => 189000,
        'old_price' => 225000,
        'tag' => 'Nhóm bạn',
        'theme' => 'violet',
        'icon' => '🍿🍿🥤',
    ],
    [
        'id' => 'popcorn_caramel',
        'cat' => 'popcorn',
        'name' => 'Bắp Rang Bơ Caramel (L)',
        'desc' => 'Hạt bắp Mỹ nổ giòn rụm, phủ lớp sốt caramel vàng óng thơm béo nóng hổi.',
        'price' => 59000,
        'old_price' => 0,
        'tag' => 'Vị đặc trưng',
        'theme' => 'gold',
        'icon' => '🍿',
    ],
    [
        'id' => 'popcorn_cheese',
        'cat' => 'popcorn',
        'name' => 'Bắp Phô Mai Cheddar (L)',
        'desc' => 'Bắp rang nóng lắc đều cùng bột phô mai Cheddar nhập khẩu đậm đà.',
        'price' => 65000,
        'old_price' => 0,
        'tag' => '',
        'theme' => 'yellow',
        'icon' => '🧀🍿',
    ],
    [
        'id' => 'soft_drink',
        'cat' => 'drink',
        'name' => 'Nước Ngọt Tươi Cỡ Lớn (32oz)',
        'desc' => 'Tùy chọn Coca-Cola, Pepsi, Sprite hoặc Fanta mát lạnh giải nhiệt suốt suất chiếu.',
        'price' => 39000,
        'old_price' => 0,
        'tag' => '',
        'theme' => 'sky',
        'icon' => '🥤',
    ],
    [
        'id' => 'peach_tea',
        'cat' => 'drink',
        'name' => 'Trà Đào Cam Sả MOFLIX',
        'desc' => 'Trà ủ tươi kết hợp hương sả thanh mát, cam vàng và miếng đào giòn ngọt.',
        'price' => 49000,
        'old_price' => 0,
        'tag' => 'Mới',
        'theme' => 'teal',
        'icon' => '🍑🍹',
    ],
    [
        'id' => 'grilled_sausage',
        'cat' => 'hotfood',
        'name' => 'Xúc Xích Nướng',
        'desc' => 'Xúc xích Đức nướng nóng hổi thơm lừng, ăn kèm tương ớt và sốt mayonnaise.',
        'price' => 35000,
        'old_price' => 0,
        'tag' => 'Hot Food',
        'theme' => 'orange',
        'icon' => '🌭',
    ],
    [
        'id' => 'french_fries',
        'cat' => 'hotfood',
        'name' => 'Khoai Tây Chiên',
        'desc' => 'Khoai tây chiên giòn rụm vàng ươm, lắc nhẹ muối biển hoặc phô mai thơm béo.',
        'price' => 45000,
        'old_price' => 0,
        'tag' => 'Hot Food',
        'theme' => 'gold',
        'icon' => '🍟',
    ],
    [
        'id' => 'fried_chicken',
        'cat' => 'hotfood',
        'name' => 'Gà Rán',
        'desc' => 'Gà rán giòn tan chuẩn vị, thịt mềm ngọt bên trong, phục vụ nóng tại rạp.',
        'price' => 59000,
        'old_price' => 0,
        'tag' => 'Hot Food',
        'theme' => 'amber',
        'icon' => '🍗',
    ],
    [
        'id' => 'cheese_sticks',
        'cat' => 'hotfood',
        'name' => 'Phô Mai Que',
        'desc' => 'Phô mai Mozzarella kéo sợi béo ngậy bọc lớp vỏ chiên xù giòn rụm (phần 4 que).',
        'price' => 49000,
        'old_price' => 0,
        'tag' => 'Hot Food',
        'theme' => 'yellow',
        'icon' => '🧀',
    ],
];
?>

<section class="combo-page-wrap">
    <!-- Hero giới thiệu Combo -->
    <div class="combo-hero">
        <div class="combo-hero-text">
            <span class="combo-hero-eyebrow">MOFLIX CONCESSION</span>
            <h1>Combo Bắp Nước Rạp Chiếu</h1>
            <p>Đặt trước bắp rang nóng giòn &amp; nước uống mát lạnh — tiết kiệm đến 20%, nhận nhanh tại quầy không cần xếp hàng.</p>
        </div>
        <div class="combo-hero-cinema">
            <label for="comboCinemaSelect">Chọn rạp nhận bắp nước</label>
            <select id="comboCinemaSelect" class="combo-cinema-select">
                <?php foreach ($cinemas ?? [] as $c): ?>
                    <option value="<?= htmlspecialchars($c['name']) ?>"><?= htmlspecialchars($c['name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
    </div>

    <!-- Thanh lọc danh mục -->
    <div class="combo-filter-tabs" id="comboFilterTabs">
        <button type="button" class="combo-tab active" data-cat="all">Tất cả (<?= count($comboItems) ?>)</button>
        <button type="button" class="combo-tab" data-cat="combo">Combo Tiết Kiệm</button>
        <button type="button" class="combo-tab" data-cat="popcorn">Bắp Rang Bơ</button>
        <button type="button" class="combo-tab" data-cat="drink">Nước Giải Khát</button>
        <button type="button" class="combo-tab" data-cat="hotfood">Đồ Ăn Nóng (Hot Food)</button>
    </div>

    <div class="combo-main-layout">
        <!-- Lưới sản phẩm -->
        <form action="index.php?action=combo_checkout" method="POST" id="comboCheckoutForm" style="display:contents;">
            <input type="hidden" name="cinema_name" id="comboCinemaInput" value="<?= htmlspecialchars($cinemas[0]['name'] ?? 'MOFLIX Cinema') ?>">
            <div class="combo-grid" id="comboGrid">
                <?php foreach ($comboItems as $item): ?>
                    <article class="combo-card" data-cat="<?= htmlspecialchars($item['cat']) ?>" data-id="<?= htmlspecialchars($item['id']) ?>" data-name="<?= htmlspecialchars($item['name']) ?>" data-price="<?= (int)$item['price'] ?>">
                        <div class="combo-card-visual combo-theme-<?= htmlspecialchars($item['theme']) ?>">
                            <img src="assets/combos/<?= htmlspecialchars($item['id']) ?>.jpg"
                                 alt="<?= htmlspecialchars($item['name']) ?>"
                                 class="combo-visual-img"
                                 loading="lazy">
                        </div>

                        <div class="combo-card-body">
                            <h3 class="combo-card-title"><?= htmlspecialchars($item['name']) ?></h3>

                            <div class="combo-card-footer">
                                <div class="combo-price-box">
                                    <span class="combo-price"><?= number_format($item['price'], 0, ',', '.') ?>đ</span>
                                    <?php if (!empty($item['old_price'])): ?>
                                        <span class="combo-old-price"><?= number_format($item['old_price'], 0, ',', '.') ?>đ</span>
                                    <?php endif; ?>
                                </div>

                                <div class="combo-qty-ctrl">
                                    <button type="button" class="combo-qty-btn js-qty-minus" aria-label="Giảm">−</button>
                                    <span class="combo-qty-val">0</span>
                                    <button type="button" class="combo-qty-btn js-qty-plus" aria-label="Tăng">+</button>
                                    <input type="hidden" name="combos[<?= htmlspecialchars($item['id']) ?>]" value="0" class="js-combo-qty-input">
                                </div>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </form>

        <!-- Khung tóm tắt giỏ combo bên phải -->
        <aside class="combo-cart-panel">
            <div class="combo-cart-card">
                <h2 class="combo-cart-title">🛒 Đồ Ăn Đã Chọn</h2>
                <p class="combo-cart-cinema">Rạp nhận: <strong id="cartCinemaName"><?= htmlspecialchars($cinemas[0]['name'] ?? 'MOFLIX Cinema') ?></strong></p>

                <?php if (!empty($isLoggedIn)): ?>
                    <div style="background:#fff7ed;border:1px solid #fed7aa;color:#9a3412;border-radius:8px;padding:8px 10px;font-size:0.82rem;margin-bottom:12px;">
                        ⭐ <strong>Hạng <?= htmlspecialchars($loyalty['tier'] ?? 'Normal') ?>:</strong> Tự động <strong>giảm 10%</strong> bắp nước &amp; Hot Food Menu, tích <strong><?= (int)round(((float)($loyalty['combo_rate'] ?? 0.06)) * 100) ?>%</strong> M-Point.
                    </div>
                <?php else: ?>
                    <div style="background:#f8fafc;border:1px solid #e2e8f0;color:#475569;border-radius:8px;padding:8px 10px;font-size:0.82rem;margin-bottom:12px;">
                        <a href="index.php?action=login" class="about-link">Đăng nhập</a> để được <strong>giảm ngay 10%</strong> đặc quyền thành viên!
                    </div>
                <?php endif; ?>

                <?php if (!empty($isTuesday)): ?>
                    <div style="background:#ecfdf5;border:1px solid #a7f3d0;color:#065f46;border-radius:8px;padding:7px 10px;font-size:0.82rem;margin-bottom:12px;">
                        🎉 <strong>Thứ 3 Amazing Day:</strong> Giảm thêm <strong>15.000đ</strong> cho đơn combo!
                    </div>
                <?php endif; ?>

                <div class="combo-cart-items" id="comboCartItems">
                    <p class="combo-cart-empty">Chưa có đồ ăn nào được chọn. Nhấn <strong>+</strong> để thêm.</p>
                </div>

                <div id="comboDiscountRow" style="display:none;justify-content:space-between;font-size:0.86rem;color:#15803d;margin-top:10px;">
                    <span>Ưu đãi thành viên</span>
                    <strong id="comboDiscountVal">-0đ</strong>
                </div>

                <div class="combo-cart-total-row">
                    <span>Tổng thanh toán</span>
                    <strong id="comboCartTotal">0đ</strong>
                </div>

                <p id="comboPointPreview" style="display:none;font-size:0.8rem;color:#64748b;margin:-10px 0 12px;">
                    + Tích lũy dự kiến: <strong id="comboPointVal" style="color:#ea580c;">0 M-Point</strong>
                </p>

                <button type="submit" form="comboCheckoutForm" class="btn-combo-confirm" id="btnConfirmCombo" disabled>
                    Xác nhận đặt
                </button>
                <a href="index.php?action=quick_booking" class="btn-combo-ticket">
                    Đặt vé xem phim ngay →
                </a>
                <a href="index.php?action=combo_history" class="btn-combo-ticket">
                    🍿 Lịch sử đồ ăn
                </a>
            </div>
        </aside>
    </div>
</section>

<script>
(function() {
    var cart = {};
    var cinemaSel = document.getElementById('comboCinemaSelect');
    var cartCinemaEl = document.getElementById('cartCinemaName');
    var comboCinemaInput = document.getElementById('comboCinemaInput');
    var cartItemsEl = document.getElementById('comboCartItems');
    var cartTotalEl = document.getElementById('comboCartTotal');
    var discountRowEl = document.getElementById('comboDiscountRow');
    var discountValEl = document.getElementById('comboDiscountVal');
    var pointPreviewEl = document.getElementById('comboPointPreview');
    var pointValEl = document.getElementById('comboPointVal');
    var confirmBtn = document.getElementById('btnConfirmCombo');
    var isMember = <?= !empty($isLoggedIn) ? 'true' : 'false' ?>;
    var isTuesday = <?= !empty($isTuesday) ? 'true' : 'false' ?>;
    var comboPointRate = <?= json_encode((float)($loyalty['combo_rate'] ?? 0.06) * (((int)date('w') === 4) ? 2 : 1)) ?>;

    function fmtMoney(n) {
        return n.toLocaleString('vi-VN') + 'đ';
    }

    if (cinemaSel && cartCinemaEl) {
        cinemaSel.addEventListener('change', function() {
            cartCinemaEl.textContent = this.value;
            if (comboCinemaInput) comboCinemaInput.value = this.value;
        });
    }

    // Lọc danh mục
    document.querySelectorAll('#comboFilterTabs .combo-tab').forEach(function(btn) {
        btn.addEventListener('click', function() {
            var cat = this.getAttribute('data-cat');
            document.querySelectorAll('#comboFilterTabs .combo-tab').forEach(function(b) {
                b.classList.remove('active');
            });
            this.classList.add('active');
            document.querySelectorAll('#comboGrid .combo-card').forEach(function(card) {
                card.style.display = (cat === 'all' || card.getAttribute('data-cat') === cat) ? 'flex' : 'none';
            });
        });
    });

    function renderCart() {
        var keys = Object.keys(cart).filter(function(k) { return cart[k].qty > 0; });
        if (!keys.length) {
            cartItemsEl.innerHTML = '<p class="combo-cart-empty">Chưa có đồ ăn nào được chọn. Nhấn <strong>+</strong> để thêm.</p>';
            cartTotalEl.textContent = '0đ';
            if (discountRowEl) discountRowEl.style.display = 'none';
            if (pointPreviewEl) pointPreviewEl.style.display = 'none';
            confirmBtn.disabled = true;
            return;
        }
        var rawTotal = 0;
        var html = '<ul class="combo-cart-list">';
        keys.forEach(function(k) {
            var it = cart[k];
            var sub = it.qty * it.price;
            rawTotal += sub;
            html += '<li><span>' + it.name + ' <strong>×' + it.qty + '</strong></span><strong>' + fmtMoney(sub) + '</strong></li>';
        });
        html += '</ul>';
        cartItemsEl.innerHTML = html;

        var discount = 0;
        if (isMember) discount += Math.round(rawTotal * 0.10);
        discount = Math.min(rawTotal, discount);
        var finalTotal = Math.max(0, rawTotal - discount);

        if (discountRowEl && discountValEl) {
            discountRowEl.style.display = discount > 0 ? 'flex' : 'none';
            discountValEl.textContent = '-' + fmtMoney(discount);
        }
        cartTotalEl.textContent = fmtMoney(finalTotal);
        if (pointPreviewEl && pointValEl && isMember && finalTotal > 0) {
            var pts = Math.round(finalTotal * comboPointRate);
            pointPreviewEl.style.display = 'block';
            pointValEl.textContent = pts.toLocaleString('vi-VN') + ' M-Point';
        } else if (pointPreviewEl) {
            pointPreviewEl.style.display = 'none';
        }
        confirmBtn.disabled = false;
    }

    document.querySelectorAll('#comboGrid .combo-card').forEach(function(card) {
        var id = card.getAttribute('data-id');
        var name = card.getAttribute('data-name');
        var price = parseInt(card.getAttribute('data-price'), 10);
        var valEl = card.querySelector('.combo-qty-val');
        var qtyInput = card.querySelector('.js-combo-qty-input');
        var minusBtn = card.querySelector('.js-qty-minus');
        var plusBtn = card.querySelector('.js-qty-plus');

        function setQty(q) {
            q = Math.max(0, Math.min(20, q));
            valEl.textContent = q;
            if (qtyInput) qtyInput.value = q;
            card.classList.toggle('has-qty', q > 0);
            cart[id] = { name: name, price: price, qty: q };
            renderCart();
        }

        minusBtn.addEventListener('click', function() {
            setQty((cart[id] ? cart[id].qty : 0) - 1);
        });
        plusBtn.addEventListener('click', function() {
            setQty((cart[id] ? cart[id].qty : 0) + 1);
        });
    });
})();
</script>
