(function () {
    'use strict';

    // 1. Mobile sidebar drawer dengan dukungan keyboard & Escape
    var sidebar = document.getElementById('app-sidebar');
    var openBtn = document.getElementById('sidebar-open-btn');
    var closeBtn = document.getElementById('sidebar-close-btn');
    var backdrop = document.getElementById('sidebar-backdrop');

    function openSidebar() {
        if (!sidebar || !openBtn || !backdrop) return;
        sidebar.classList.add('is-open');
        backdrop.hidden = false;
        openBtn.setAttribute('aria-expanded', 'true');
        if (closeBtn) {
            closeBtn.focus();
        }
    }

    function closeSidebar(restoreFocus) {
        if (!sidebar || !openBtn || !backdrop) return;
        sidebar.classList.remove('is-open');
        backdrop.hidden = true;
        openBtn.setAttribute('aria-expanded', 'false');
        if (restoreFocus) {
            openBtn.focus();
        }
    }

    if (openBtn) {
        openBtn.addEventListener('click', openSidebar);
    }
    if (closeBtn) {
        closeBtn.addEventListener('click', function () {
            closeSidebar(true);
        });
    }
    if (backdrop) {
        backdrop.addEventListener('click', function () {
            closeSidebar(true);
        });
    }

    // 2. Modal konfirmasi penghapusan aksesibel (POST form)
    var modal = document.getElementById('confirm-modal');
    var modalTitle = document.getElementById('confirm-modal-title');
    var modalDesc = document.getElementById('confirm-modal-desc');
    var modalCancel = document.getElementById('confirm-modal-cancel');
    var modalAccept = document.getElementById('confirm-modal-accept');

    var pendingForm = null;
    var lastTrigger = null;

    function openConfirmModal(form, trigger) {
        if (!modal || !modalTitle || !modalDesc || !modalCancel || !modalAccept) {
            form.submit();
            return;
        }

        pendingForm = form;
        lastTrigger = trigger || null;

        modalTitle.textContent = form.getAttribute('data-confirm-title') || 'Konfirmasi Penghapusan';
        modalDesc.textContent = form.getAttribute('data-confirm-message') || 'Apakah Anda yakin ingin menghapus data ini?';
        modal.hidden = false;
        modalCancel.focus();
    }

    function closeConfirmModal(restoreFocus) {
        if (!modal) return;
        modal.hidden = true;
        pendingForm = null;
        if (restoreFocus && lastTrigger && typeof lastTrigger.focus === 'function') {
            lastTrigger.focus();
        }
        lastTrigger = null;
    }

    var confirmForms = document.querySelectorAll('form[data-confirm-form]');
    confirmForms.forEach(function (form) {
        form.addEventListener('submit', function (event) {
            if (form.getAttribute('data-confirmed') === 'true') {
                return;
            }
            event.preventDefault();
            var submitBtn = form.querySelector('button[type="submit"]');
            openConfirmModal(form, submitBtn);
        });
    });

    if (modalCancel) {
        modalCancel.addEventListener('click', function () {
            closeConfirmModal(true);
        });
    }

    if (modalAccept) {
        modalAccept.addEventListener('click', function () {
            if (!pendingForm) return;
            var formToSubmit = pendingForm;
            modalAccept.disabled = true;
            modalAccept.textContent = 'Menghapus...';
            formToSubmit.setAttribute('data-confirmed', 'true');
            formToSubmit.submit();
        });
    }

    if (modal) {
        modal.addEventListener('click', function (event) {
            if (event.target === modal) {
                closeConfirmModal(true);
            }
        });
    }

    document.addEventListener('keydown', function (event) {
        if (event.key !== 'Escape') return;

        if (modal && !modal.hidden) {
            closeConfirmModal(true);
            return;
        }

        if (sidebar && sidebar.classList.contains('is-open')) {
            closeSidebar(true);
        }
    });

    // 3. Loading state saat submit form untuk mencegah pengiriman ganda
    var loadingForms = document.querySelectorAll('form[data-loading-form]');
    loadingForms.forEach(function (form) {
        form.addEventListener('submit', function () {
            var submitBtn = form.querySelector('button[type="submit"]');
            if (!submitBtn || submitBtn.disabled) return;
            var loadingText = submitBtn.getAttribute('data-loading-text') || 'Memproses...';
            if (!submitBtn.getAttribute('data-original-text')) {
                submitBtn.setAttribute('data-original-text', submitBtn.textContent.trim());
            }
            submitBtn.disabled = true;
            submitBtn.textContent = loadingText;
        });
    });

    // Reset tombol submit saat pengguna kembali lewat browser cache (bfcache)
    window.addEventListener('pageshow', function (event) {
        if (!event.persisted) return;
        document.querySelectorAll('form[data-loading-form] button[type="submit"]').forEach(function (btn) {
            var orig = btn.getAttribute('data-original-text');
            if (orig) {
                btn.textContent = orig;
            }
            btn.disabled = false;
        });
        if (modalAccept) {
            modalAccept.disabled = false;
            modalAccept.textContent = 'Hapus Data';
        }
    });
})();
