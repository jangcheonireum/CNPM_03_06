// JavaScript dùng chung (đơn giản)
(function () {
    'use strict';

    // Nút Hiện/Ẩn mật khẩu
    document.querySelectorAll('[data-toggle-password]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var input = document.querySelector(btn.getAttribute('data-toggle-password'));
            if (!input) { return; }
            var show = input.type === 'password';
            input.type = show ? 'text' : 'password';
            btn.textContent = show ? 'Ẩn' : 'Hiện';
        });
    });

    // Bấm vào "tài khoản thử" để điền sẵn vào form đăng nhập
    document.querySelectorAll('[data-fill-user]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            document.getElementById('username').value = btn.getAttribute('data-fill-user');
            document.getElementById('password').value = btn.getAttribute('data-fill-pass');
            document.getElementById('password').focus();
        });
    });

    // Thông báo thành công tự biến mất sau 5 giây
    document.querySelectorAll('.alert-success').forEach(function (el) {
        setTimeout(function () {
            if (window.bootstrap) { bootstrap.Alert.getOrCreateInstance(el).close(); }
        }, 5000);
    });

    // Điều hướng trên màn hình nhỏ
    var sidebar = document.getElementById('appSidebar');
    var sidebarToggle = document.querySelector('[data-sidebar-toggle]');
    var sidebarBackdrop = document.querySelector('[data-sidebar-close]');
    if (sidebar && sidebarToggle && sidebarBackdrop) {
        function setSidebarOpen(open) {
            sidebar.classList.toggle('is-open', open);
            sidebarBackdrop.hidden = !open;
            sidebarToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
            sidebarToggle.setAttribute('aria-label', open ? 'Đóng menu điều hướng' : 'Mở menu điều hướng');
        }

        sidebarToggle.addEventListener('click', function () {
            setSidebarOpen(!sidebar.classList.contains('is-open'));
        });
        sidebarBackdrop.addEventListener('click', function () {
            setSidebarOpen(false);
        });
        sidebar.querySelectorAll('a').forEach(function (link) {
            link.addEventListener('click', function () {
                setSidebarOpen(false);
            });
        });
        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') { setSidebarOpen(false); }
        });
    }

    // Hộp thoại xác nhận thao tác (data-confirm) đồng bộ giao diện
    var activeConfirmTarget = null;
    var overlay = null;

    function closeConfirm() {
        if (overlay && overlay.parentNode) {
            overlay.parentNode.removeChild(overlay);
        }
        activeConfirmTarget = null;
    }

    document.addEventListener('click', function (e) {
        var target = e.target.closest('[data-confirm]');
        if (!target) { return; }
        if (target.dataset.confirmed === 'true') {
            target.dataset.confirmed = 'false';
            return;
        }

        e.preventDefault();
        e.stopPropagation();

        var message = target.getAttribute('data-confirm');
        if (!overlay) {
            overlay = document.createElement('div');
            overlay.id = 'confirmOverlay';
            overlay.innerHTML =
                '<div id="confirmBox">' +
                    '<div class="confirm-icon">⚠️</div>' +
                    '<h2>Xác nhận thao tác</h2>' +
                    '<p id="confirmMsg"></p>' +
                    '<div class="confirm-actions">' +
                        '<button type="button" class="btn btn-outline-secondary" id="confirmCancel">Hủy</button>' +
                        '<button type="button" class="btn btn-brand" id="confirmOk">Xác nhận</button>' +
                    '</div>' +
                '</div>';

            overlay.addEventListener('click', function (ev) {
                if (ev.target === overlay) { closeConfirm(); }
            });
        }

        activeConfirmTarget = target;
        document.body.appendChild(overlay);
        var msgEl = document.getElementById('confirmMsg');
        if (msgEl) { msgEl.textContent = message; }

        var cancelBtn = document.getElementById('confirmCancel');
        var okBtn = document.getElementById('confirmOk');

        cancelBtn.onclick = function () {
            closeConfirm();
        };

        okBtn.onclick = function () {
            var el = activeConfirmTarget;
            closeConfirm();
            if (!el) { return; }

            el.dataset.confirmed = 'true';
            if (el.tagName === 'BUTTON' && el.type === 'submit' && el.form) {
                if (el.name && !el.form.querySelector('input[type="hidden"][name="' + el.name + '"]')) {
                    var hidden = document.createElement('input');
                    hidden.type = 'hidden';
                    hidden.name = el.name;
                    hidden.value = el.value;
                    el.form.appendChild(hidden);
                }
                if (el.getAttribute('formaction')) {
                    el.form.action = el.getAttribute('formaction');
                }
                if (el.getAttribute('formnovalidate') !== null) {
                    el.form.noValidate = true;
                }
                if (typeof el.form.requestSubmit === 'function') {
                    el.form.requestSubmit(el);
                } else {
                    el.form.submit();
                }
            } else if (el.tagName === 'A' && el.href) {
                window.location.href = el.href;
            } else {
                el.click();
            }
        };
    }, true);

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && overlay && overlay.parentNode) {
            closeConfirm();
        }
    });
})();
