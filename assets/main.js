// =========================================================================
// MOFLIX - File JavaScript chính xử lý giao diện trang khách hàng
// =========================================================================

// 1. Điều hướng Mega Menu Rạp theo Khu vực trên Header
document.querySelectorAll('.cinema-region-item').forEach(function (item) {
    item.addEventListener('mouseenter', function () {
        var targetId = this.getAttribute('data-region-target');
        document.querySelectorAll('.cinema-region-item, .cinema-region-panel').forEach(function (el) {
            el.classList.remove('active');
        });
        this.classList.add('active');
        var panel = document.getElementById(targetId);
        if (panel) panel.classList.add('active');
    });
});

// 2. Tìm kiếm Phim & Cụm Rạp trực tiếp (Live Search) trên Header
(function () {
    var searchWrap = document.getElementById('headerSearchWrap');
    var searchInput = document.getElementById('headerSearchInput');
    var clearBtn = document.getElementById('searchClearBtn');
    var dropdown = document.getElementById('searchDropdown');
    var dropdownBody = document.getElementById('searchDropdownBody');
    var resultCount = document.getElementById('searchResultCount');
    var dropdownFooter = document.getElementById('searchDropdownFooter');
    if (!searchInput || !dropdown) return;

    var searchData = { movies: [], cinemas: [] };
    try {
        var raw = document.getElementById('searchAllData');
        if (raw) searchData = JSON.parse(raw.textContent);
    } catch (e) {}

    function removeTones(str) {
        return (str || '').normalize('NFD').replace(/[\u0300-\u036f]/g, '').replace(/đ/g, 'd').replace(/Đ/g, 'D');
    }

    function escapeHtml(str) {
        return String(str || '').replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
    }

    function highlightMatch(text, query) {
        if (!query || !text) return escapeHtml(text);
        var idx = removeTones(text).toLowerCase().indexOf(removeTones(query).toLowerCase());
        if (idx === -1) return escapeHtml(text);
        return escapeHtml(text.substring(0, idx)) +
            '<span class="search-highlight">' + escapeHtml(text.substring(idx, idx + query.length)) + '</span>' +
            escapeHtml(text.substring(idx + query.length));
    }

    function filterHomepageGrid(query) {
        var gridPanes = document.querySelectorAll('.tab-movie-pane');
        if (!gridPanes.length) return;
        var normQuery = removeTones(query).toLowerCase().trim();

        gridPanes.forEach(function (pane) {
            var visible = 0;
            pane.querySelectorAll('.movie-card').forEach(function (card) {
                var title = (card.querySelector('.movie-title a') || {}).textContent || '';
                var show = !normQuery || removeTones(title).toLowerCase().includes(normQuery);
                card.style.display = show ? '' : 'none';
                if (show) visible++;
            });

            var emptyMsg = pane.querySelector('.live-search-empty');
            if (visible === 0 && normQuery) {
                if (!emptyMsg) {
                    emptyMsg = document.createElement('div');
                    emptyMsg.className = 'empty-state live-search-empty';
                    emptyMsg.style.width = '100%';
                    emptyMsg.style.margin = '30px 0';
                    var grid = pane.querySelector('.movie-grid');
                    if (grid) grid.appendChild(emptyMsg);
                }
                emptyMsg.innerHTML = '<p>Không tìm thấy bộ phim nào phù hợp với từ khóa "<strong>' + escapeHtml(query) + '</strong>".</p>';
                emptyMsg.style.display = 'block';
            } else if (emptyMsg) {
                emptyMsg.style.display = 'none';
            }
        });
    }

    function doSearch() {
        var query = searchInput.value.trim();
        var normQuery = removeTones(query).toLowerCase();
        if (clearBtn) clearBtn.style.display = query ? 'inline-block' : 'none';
        filterHomepageGrid(query);

        if (!query) {
            dropdown.style.display = 'none';
            return;
        }

        var matchedMovies = searchData.movies.filter(function (m) {
            return removeTones(m.title).toLowerCase().includes(normQuery);
        });
        var matchedCinemas = searchData.cinemas.filter(function (c) {
            return removeTones(c.name).toLowerCase().includes(normQuery);
        });
        var total = matchedMovies.length + matchedCinemas.length;

        if (total === 0) {
            resultCount.textContent = 'Kết quả gợi ý';
            dropdownBody.innerHTML = '<div class="search-empty-box"><p>Không tìm thấy phim hoặc cụm rạp nào phù hợp với "<strong>' + escapeHtml(query) + '</strong>"</p></div>';
            dropdownFooter.style.display = 'none';
            dropdown.style.display = 'flex';
            return;
        }

        resultCount.textContent = 'Tìm thấy ' + total + ' kết quả phù hợp';
        var html = '';

        if (matchedMovies.length > 0) {
            html += '<div class="search-dropdown-section-title">Phim (' + matchedMovies.length + ')</div>';
            matchedMovies.slice(0, 6).forEach(function (m) {
                html += '<a href="index.php?action=detail&id=' + m.id + '" class="search-item" data-type="movie">' +
                    '<img src="' + escapeHtml(m.poster) + '" alt="' + escapeHtml(m.title) + '" class="search-item-thumb">' +
                    '<div class="search-item-info">' +
                        '<div class="search-item-title">' + highlightMatch(m.title, query) + '</div>' +
                        '<div class="search-item-meta">' +
                            '<span class="search-item-badge">' + escapeHtml(m.age_badge) + '</span>' +
                            '<span>' + escapeHtml(m.genre) + '</span><span>•</span>' +
                            '<span>' + m.duration + ' phút</span><span>•</span>' +
                            '<span class="search-item-rating"><span class="material-symbols-outlined mi mi-fill">star</span> ' + escapeHtml(m.rating) + '</span>' +
                        '</div>' +
                    '</div></a>';
            });
        }

        if (matchedCinemas.length > 0) {
            html += '<div class="search-dropdown-section-title">Cụm rạp (' + matchedCinemas.length + ')</div>';
            matchedCinemas.slice(0, 4).forEach(function (c) {
                html += '<a href="index.php?cinema_id=' + c.id + '" class="search-cinema-item" data-type="cinema">' +
                    '<div class="search-cinema-icon"><span class="material-symbols-outlined mi">location_on</span></div>' +
                    '<div class="search-item-info">' +
                        '<div class="search-cinema-title">' + highlightMatch(c.name, query) + '</div>' +
                        '<div class="search-cinema-addr">' + escapeHtml(c.address) + '</div>' +
                    '</div></a>';
            });
        }

        dropdownBody.innerHTML = html;
        dropdownFooter.href = 'index.php?keyword=' + encodeURIComponent(query);
        dropdownFooter.querySelector('span').textContent = 'Xem tất cả ' + total + ' kết quả cho "' + query + '"';
        dropdownFooter.style.display = 'flex';
        dropdown.style.display = 'flex';
    }

    searchInput.addEventListener('input', doSearch);
    searchInput.addEventListener('focus', function () { if (this.value.trim()) doSearch(); });
    if (clearBtn) {
        clearBtn.addEventListener('click', function () {
            searchInput.value = '';
            searchInput.focus();
            doSearch();
        });
    }
    document.addEventListener('click', function (e) {
        if (searchWrap && !searchWrap.contains(e.target)) dropdown.style.display = 'none';
    });
})();

// 3. Banner Slider tự động trượt vòng lặp 3 giây trên trang chủ
(function () {
    var track = document.getElementById('carouselTrack');
    var prevBtn = document.getElementById('carouselPrev');
    var nextBtn = document.getElementById('carouselNext');
    var dots = document.querySelectorAll('#carouselDots .dot');
    if (!track) return;

    var origSlides = Array.from(track.children);
    var total = origSlides.length;
    origSlides.forEach(function (s) { track.appendChild(s.cloneNode(true)); });
    origSlides.slice().reverse().forEach(function (s) { track.insertBefore(s.cloneNode(true), track.firstChild); });

    var currentIndex = total;
    var isTransitioning = false;
    var autoTimer = null;

    function updateCarousel(animate) {
        var allSlides = track.querySelectorAll('.carousel-slide');
        var slideWidth = allSlides[0].offsetWidth;
        var gap = 24;
        var viewportWidth = track.parentElement.offsetWidth;

        track.style.transition = animate ? 'transform 0.55s cubic-bezier(0.25, 0.8, 0.25, 1)' : 'none';
        var offset = (viewportWidth - slideWidth) / 2 - currentIndex * (slideWidth + gap);
        track.style.transform = 'translate3d(' + offset + 'px, 0, 0)';

        var realIdx = ((currentIndex - total) % total + total) % total;
        dots.forEach(function (d, idx) { d.classList.toggle('active', idx === realIdx); });
    }

    function moveNext() {
        if (isTransitioning) return;
        isTransitioning = true;
        currentIndex++;
        updateCarousel(true);
    }

    function movePrev() {
        if (isTransitioning) return;
        isTransitioning = true;
        currentIndex--;
        updateCarousel(true);
    }

    track.addEventListener('transitionend', function () {
        isTransitioning = false;
        if (currentIndex >= total * 2) { currentIndex -= total; updateCarousel(false); }
        else if (currentIndex < total) { currentIndex += total; updateCarousel(false); }
    });

    function startAuto() {
        if (autoTimer) clearInterval(autoTimer);
        autoTimer = setInterval(moveNext, 3000);
    }

    if (nextBtn) nextBtn.addEventListener('click', function () { moveNext(); startAuto(); });
    if (prevBtn) prevBtn.addEventListener('click', function () { movePrev(); startAuto(); });
    dots.forEach(function (dot) {
        dot.addEventListener('click', function () {
            if (isTransitioning) return;
            currentIndex = total + parseInt(dot.getAttribute('data-slide'), 10);
            updateCarousel(true);
            startAuto();
        });
    });

    window.addEventListener('resize', function () { updateCarousel(false); });
    window.addEventListener('load', function () { updateCarousel(false); startAuto(); });
    updateCarousel(false);
    startAuto();
})();

// 4. Chọn Thành phố / Cụm rạp và Tab danh sách phim trên trang chủ
(function () {
    var citySel = document.getElementById('cinemaPageCitySelect');
    var cinemaSel = document.getElementById('cinemaPageCinemaSelect');
    if (citySel && cinemaSel) {
        citySel.addEventListener('change', function () {
            var chosenCity = citySel.value;
            var firstId = '';
            Array.from(cinemaSel.options).forEach(function (opt) {
                var match = (opt.getAttribute('data-city') === chosenCity);
                opt.style.display = match ? '' : 'none';
                if (match && !firstId) firstId = opt.value;
            });
            if (firstId) window.location.href = 'index.php?cinema_id=' + firstId;
        });
        cinemaSel.addEventListener('change', function () {
            if (cinemaSel.value) window.location.href = 'index.php?cinema_id=' + cinemaSel.value;
        });
    }

    document.querySelectorAll('#cinemaPageDateTabs .schedule-date-btn').forEach(function (btn) {
        btn.addEventListener('click', function () {
            document.querySelectorAll('#cinemaPageDateTabs .schedule-date-btn').forEach(function (b) { b.classList.remove('active'); });
            btn.classList.add('active');
        });
    });

    // Chuyển Tab danh sách phim: Đang chiếu / Sắp chiếu / Yêu thích
    document.querySelectorAll('#movieCategoryTabs .category-tab').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var targetTab = this.getAttribute('data-tab');
            document.querySelectorAll('#movieCategoryTabs .category-tab').forEach(function (b) { b.classList.remove('active'); });
            this.classList.add('active');
            document.querySelectorAll('.tab-movie-pane').forEach(function (pane) {
                pane.style.display = (pane.id === 'tab-pane-' + targetTab) ? 'block' : 'none';
            });
        });
    });

    var tabParam = new URLSearchParams(window.location.search).get('tab');
    if (tabParam) {
        var targetBtn = document.querySelector('#movieCategoryTabs .category-tab[data-tab="' + tabParam + '"]');
        if (targetBtn) targetBtn.click();
    }
})();

// 5. Chatbot AI MOFLIX
(function () {
    var box = document.getElementById('moflixChatbot');
    var openBtn = document.getElementById('openChatbotBtn');
    var closeBtn = document.getElementById('closeChatbotBtn');
    var form = document.getElementById('chatbotForm');
    var input = document.getElementById('chatbotInput');
    var messages = document.getElementById('chatbotMessages');
    if (!box || !openBtn) return;

    var isLoggedIn = box.getAttribute('data-logged-in') === '1';

    openBtn.addEventListener('click', function () {
        if (!isLoggedIn) { window.location.href = 'index.php?action=login'; return; }
        box.style.display = (box.style.display === 'none' || !box.style.display) ? 'flex' : 'none';
        if (box.style.display === 'flex' && input) input.focus();
    });

    if (new URLSearchParams(window.location.search).get('open_chat') === '1') {
        if (!isLoggedIn) { window.location.href = 'index.php?action=login'; return; }
        box.style.display = 'flex';
        if (input) input.focus();
    }

    if (closeBtn) closeBtn.addEventListener('click', function () { box.style.display = 'none'; });

    function appendMsg(html, type) {
        var div = document.createElement('div');
        div.className = 'cb-msg ' + (type === 'user' ? 'cb-user' : 'cb-bot');
        div.innerHTML = html;
        messages.appendChild(div);
        messages.scrollTop = messages.scrollHeight;
        return div;
    }

    form.addEventListener('submit', function (e) {
        e.preventDefault();
        var clean = (input.value || '').trim();
        if (!clean) return;
        input.value = '';

        appendMsg(clean.replace(/</g, '&lt;').replace(/>/g, '&gt;'), 'user');
        var typingEl = appendMsg('<em>MOFLIX AI đang kiểm tra dữ liệu...</em>', 'bot');

        var body = new URLSearchParams();
        body.append('question', clean);

        fetch('index.php?action=chatbot_ask', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8' },
            body: body.toString()
        })
        .then(function (res) { return res.json(); })
        .then(function (data) {
            typingEl.innerHTML = (data && data.reply)
                ? data.reply
                : 'Hiện tại hệ thống đang bận, bạn vui lòng thử lại sau giây lát hoặc liên hệ Hotline 0878567715 nhé!';
            messages.scrollTop = messages.scrollHeight;
        })
        .catch(function () {
            typingEl.innerHTML = 'Kết nối tạm thời gián đoạn. Bạn vui lòng thử lại hoặc liên hệ Hotline: 0878567715 nhé!';
            messages.scrollTop = messages.scrollHeight;
        });
    });
})();

// 6. Hai khung bên trái & phải trượt theo khi cuộn trang và dừng trên Footer
(function () {
    var mainEl = document.querySelector('.main-content');
    var leftEl = document.querySelector('.left-promo-poster');
    var rightEl = document.querySelector('.quick-right-sidebar');
    var navbarEl = document.querySelector('.navbar');
    if (!mainEl || (!leftEl && !rightEl)) return;

    function updateSidePositions() {
        var mainTopDoc = mainEl.getBoundingClientRect().top + window.scrollY;
        var navH = navbarEl ? navbarEl.offsetHeight : 123;
        var minTop = 28;
        var desiredTop = window.scrollY + navH + 16 - mainTopDoc;

        [leftEl, rightEl].forEach(function (el) {
            if (!el || getComputedStyle(el).display === 'none') return;
            var maxTop = Math.max(minTop, mainEl.offsetHeight - el.offsetHeight - 20);
            el.style.top = Math.max(minTop, Math.min(desiredTop, maxTop)) + 'px';
        });
    }

    window.addEventListener('scroll', updateSidePositions, { passive: true });
    window.addEventListener('resize', updateSidePositions);
    updateSidePositions();
})();

// 7. Modal phát Trailer trên Trang chủ và Nút Thích Bài Viết Bình Luận
(function () {
    var modal = document.getElementById('homeTrailerModal');
    var iframe = document.getElementById('homeTrailerIframe');
    var closeBtn = document.getElementById('closeHomeTrailerBtn');
    var backdrop = document.getElementById('homeTrailerBackdrop');

    if (modal && iframe) {
        function closeTrailer() {
            modal.style.display = 'none';
            iframe.src = '';
            document.body.style.overflow = '';
        }
        document.addEventListener('click', function (e) {
            var btn = e.target.closest('.js-open-home-trailer');
            if (!btn) return;
            e.preventDefault();
            var embedUrl = btn.getAttribute('data-trailer');
            if (!embedUrl) return;
            iframe.src = embedUrl + '?autoplay=1&rel=0';
            modal.style.display = 'flex';
            document.body.style.overflow = 'hidden';
        });
        if (closeBtn) closeBtn.addEventListener('click', closeTrailer);
        if (backdrop) backdrop.addEventListener('click', closeTrailer);
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && modal.style.display === 'flex') closeTrailer();
        });
    }

    // Mở Chatbot từ link dưới Footer
    var chatLink = document.getElementById('footerChatbotLink');
    if (chatLink) {
        chatLink.addEventListener('click', function (e) {
            var box = document.getElementById('moflixChatbot');
            if (box && box.getAttribute('data-logged-in') === '1') {
                e.preventDefault();
                box.style.display = 'flex';
                var input = document.getElementById('chatbotInput');
                if (input) input.focus();
            }
        });
    }

    // Nút Thích (Like) bài viết bình luận phim
    document.querySelectorAll('.review-like-btn[data-review-id]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            if (btn.disabled || btn.getAttribute('data-readonly') === '1') return;
            var body = new URLSearchParams();
            body.append('review_id', btn.getAttribute('data-review-id'));

            fetch('index.php?action=review_like', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8' },
                body: body.toString()
            })
            .then(function (res) { return res.json(); })
            .then(function (data) {
                if (!data || !data.ok) {
                    if (data && data.message) alert(data.message);
                    return;
                }
                var span = btn.querySelector('.like-count');
                if (span && data.count > 0) {
                    span.textContent = data.count;
                    span.style.display = 'inline';
                }
                btn.classList.add('is-liked');
            })
            .catch(function () {});
        });
    });
})();
