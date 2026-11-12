/* ===== Trang quản trị MOFLIX - xử lý giao diện & validate phía Frontend ===== */
(function () {
    'use strict';

    // Mở/đóng sidebar trên mobile
    const toggle = document.getElementById('sidebarToggle');
    const sidebar = document.getElementById('sidebar');
    if (toggle && sidebar) {
        toggle.addEventListener('click', () => sidebar.classList.toggle('open'));
    }

    // Tự ẩn thông báo
    document.querySelectorAll('.js-autohide').forEach(el => {
        setTimeout(() => { el.style.transition = 'opacity .4s'; el.style.opacity = '0'; setTimeout(() => el.remove(), 400); }, 5000);
    });

    // Xác nhận trước khi thực hiện thao tác nguy hiểm (xóa, khóa...)
    document.addEventListener('submit', function (e) {
        const form = e.target;
        const msg = form.getAttribute('data-confirm');
        if (msg && !confirm(msg)) {
            e.preventDefault();
            e.stopImmediatePropagation();
        }
    }, true);

    // ===== Validate form =====
    const phoneRe = /^0\d{9,10}$/;
    const emailRe = /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/;

    function labelOf(field) {
        const group = field.closest('.form-group');
        const label = group ? group.querySelector('label') : null;
        return label ? label.textContent.replace('*', '').trim() : 'Trường này';
    }

    function setError(field, message) {
        const group = field.closest('.form-group');
        const box = group ? group.querySelector('.field-error') : null;
        field.classList.toggle('is-invalid', !!message);
        if (box) box.textContent = message || '';
    }

    function validateField(field) {
        if (field.disabled || field.type === 'hidden') return '';
        const value = (field.value || '').trim();
        const label = labelOf(field);

        if (field.type === 'file') {
            if (field.required && field.files.length === 0) return label + ' là bắt buộc.';
            const file = field.files[0];
            if (!file) return '';
            const maxMb = parseFloat(field.dataset.maxMb || '2');
            if (file.size > maxMb * 1024 * 1024) return 'File vượt quá ' + maxMb + 'MB.';
            const accept = (field.getAttribute('accept') || '').split(',').map(s => s.trim().toLowerCase()).filter(Boolean);
            const ext = '.' + file.name.split('.').pop().toLowerCase();
            if (accept.length && !accept.includes(ext)) return 'Chỉ chấp nhận định dạng: ' + accept.join(', ');
            return '';
        }

        if (field.required && value === '') return label + ' không được để trống.';
        if (value === '') return '';

        if (field.type === 'email' && !emailRe.test(value)) return label + ' không đúng định dạng.';
        if (field.dataset.phone !== undefined && !phoneRe.test(value.replace(/[\s.\-]/g, ''))) return label + ' không hợp lệ (10–11 số, bắt đầu bằng 0).';
        if (field.dataset.money !== undefined) {
            const n = Number(value.replace(/[.,\s]/g, ''));
            if (!Number.isFinite(n) || n <= 0) return label + ' phải là số dương.';
        }
        if (field.minLength > 0 && value.length < field.minLength) return label + ' phải có ít nhất ' + field.minLength + ' ký tự.';
        if (field.maxLength > 0 && value.length > field.maxLength) return label + ' không được vượt quá ' + field.maxLength + ' ký tự.';
        if (field.type === 'number') {
            const n = Number(value);
            if (!Number.isFinite(n)) return label + ' phải là số.';
            if (field.min !== '' && n < Number(field.min)) return label + ' phải ≥ ' + field.min + '.';
            if (field.max !== '' && n > Number(field.max)) return label + ' phải ≤ ' + field.max + '.';
        }
        if (field.type === 'url') {
            try { new URL(value); } catch (_) { return label + ' phải là đường dẫn hợp lệ.'; }
        }
        if (field.dataset.match) {
            const other = document.querySelector(field.dataset.match);
            if (other && other.value !== field.value) return label + ' không khớp.';
        }
        if (field.dataset.minDate && field.type === 'date' && value < field.dataset.minDate) {
            return label + ' không được ở trong quá khứ.';
        }
        return '';
    }

    document.querySelectorAll('form.js-validate').forEach(form => {
        const fields = form.querySelectorAll('input, select, textarea');
        fields.forEach(f => {
            f.addEventListener('blur', () => setError(f, validateField(f)));
            f.addEventListener('change', () => setError(f, validateField(f)));
        });
        form.addEventListener('submit', e => {
            let firstInvalid = null;
            fields.forEach(f => {
                const msg = validateField(f);
                setError(f, msg);
                if (msg && !firstInvalid) firstInvalid = f;
            });
            if (firstInvalid) {
                e.preventDefault();
                firstInvalid.focus();
            }
        });
    });

    // Xem trước ảnh trước khi upload
    document.querySelectorAll('input[type=file][data-preview]').forEach(input => {
        input.addEventListener('change', () => {
            const img = document.querySelector(input.dataset.preview);
            const file = input.files[0];
            if (img && file && file.type.startsWith('image/')) {
                img.src = URL.createObjectURL(file);
                img.style.display = 'block';
            }
        });
    });
})();

