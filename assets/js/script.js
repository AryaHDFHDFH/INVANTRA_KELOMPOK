/**
 * Script Interaksi Frontend INVENTRA (Tema Nordic Paper & Botanical Slate)
 * File: frontend/assets/js/script.js
 *
 * Tanggung Jawab:
 * Menangani seluruh interaksi sisi klien menggunakan Vanilla JavaScript (tanpa library eksternal):
 * 1. Mobile sidebar drawer (buka, tutup via tombol/backdrop/Escape, auto-tutup saat navigasi).
 * 2. Modal konfirmasi penghapusan yang aksesibel untuk seluruh form POST + CSRF.
 * 3. Penutupan notifikasi flash (dismissible alert).
 * 4. Toggle tampilkan/sembunyikan password dengan ikon mata SVG (eye / eye-off) pada halaman login.
 * 5. Upload & preview gambar barang (pilih file, drag-and-drop, validasi tipe & ukuran <= 2 MB,
 *    ganti gambar, batalkan pilihan, dan pertahankan gambar lama pada form edit).
 * 6. Kalkulasi langsung status stok & pratinjau nilai baris pada form Barang.
 * 7. Loading state tombol submit & pemulihan saat kembali lewat browser cache (bfcache).
 *
 * Keamanan:
 * Tidak pernah menyisipkan data pengguna melalui `innerHTML`; seluruh pembaruan teks
 * menggunakan `textContent` dan manipulasi atribut/class secara aman.
 */
(function () {
    'use strict';

    // 1. Mobile hamburger sidebar drawer
    var sidebar = document.getElementById('app-sidebar');
    var openBtn = document.getElementById('sidebar-open-btn');
    var closeBtn = document.getElementById('sidebar-close-btn');
    var backdrop = document.getElementById('sidebar-backdrop');

    function openSidebar() {
        if (!sidebar || !openBtn || !backdrop) return;
        sidebar.classList.add('is-open');
        backdrop.hidden = false;
        document.body.classList.add('drawer-open');
        openBtn.setAttribute('aria-expanded', 'true');
        if (closeBtn) {
            closeBtn.focus();
        }
    }

    function closeSidebar(restoreFocus) {
        if (!sidebar || !openBtn || !backdrop) return;
        sidebar.classList.remove('is-open');
        backdrop.hidden = true;
        document.body.classList.remove('drawer-open');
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

    document.querySelectorAll('[data-nav-link]').forEach(function (link) {
        link.addEventListener('click', function () {
            if (sidebar && sidebar.classList.contains('is-open')) {
                closeSidebar(false);
            }
        });
    });

    // 2. Modal konfirmasi penghapusan aksesibel (POST form + CSRF)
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

    document.querySelectorAll('form[data-confirm-form]').forEach(function (form) {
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

    // 3. Tutup notifikasi flash secara manual
    document.querySelectorAll('[data-dismissible-alert]').forEach(function (alertBox) {
        var dismissBtn = alertBox.querySelector('[data-alert-close]');
        if (dismissBtn) {
            dismissBtn.addEventListener('click', function () {
                alertBox.remove();
            });
        }
    });

    // 4. Toggle tampilkan / sembunyikan password dengan ikon mata SVG
    document.querySelectorAll('[data-toggle-password]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var targetId = btn.getAttribute('data-toggle-password');
            var input = targetId ? document.getElementById(targetId) : null;
            if (!input) return;

            var isPassword = input.type === 'password';
            input.type = isPassword ? 'text' : 'password';

            var eyeOpen = btn.querySelector('[data-eye-open]');
            var eyeClosed = btn.querySelector('[data-eye-closed]');
            if (eyeOpen && eyeClosed) {
                eyeOpen.hidden = isPassword;
                eyeClosed.hidden = !isPassword;
            }

            btn.setAttribute('aria-pressed', isPassword ? 'true' : 'false');
            btn.setAttribute('aria-label', isPassword ? 'Sembunyikan password' : 'Tampilkan password');
            btn.setAttribute('title', isPassword ? 'Sembunyikan password' : 'Tampilkan password');
        });
    });

    // 5. Upload & Preview Gambar Barang (pilih file, drag-and-drop, ganti, batalkan)
    var allowedTypes = ['image/jpeg', 'image/png', 'image/webp'];
    var maxBytes = 2 * 1024 * 1024;

    function formatBytes(bytes) {
        if (bytes < 1024) return bytes + ' B';
        if (bytes < 1024 * 1024) return (bytes / 1024).toFixed(1) + ' KB';
        return (bytes / (1024 * 1024)).toFixed(2) + ' MB';
    }

    document.querySelectorAll('[data-image-uploader]').forEach(function (box) {
        var fileInput = box.querySelector('[data-file-input]');
        var pickBtn = box.querySelector('[data-pick-btn]');
        var changeBtn = box.querySelector('[data-change-btn]');
        var clearBtn = box.querySelector('[data-clear-btn]');
        var emptyState = box.querySelector('[data-upload-empty]');
        var previewWrap = box.querySelector('[data-preview-wrap]');
        var previewImg = box.querySelector('[data-preview-img]');
        var fileNameEl = box.querySelector('[data-file-name]');
        var fileSizeEl = box.querySelector('[data-file-size]');
        var fieldWrap = box.parentElement;
        var errorEl = fieldWrap ? fieldWrap.querySelector('[data-upload-error]') : null;
        var removeCheckbox = fieldWrap ? fieldWrap.querySelector('[data-remove-existing]') : null;

        var existingUrl = box.getAttribute('data-existing-url') || '';
        var existingName = box.getAttribute('data-existing-name') || 'Gambar tersimpan saat ini';
        var objectUrl = null;

        function setUploadError(message) {
            if (!errorEl) return;
            if (message) {
                errorEl.textContent = message;
                errorEl.hidden = false;
                box.classList.add('is-invalid');
            } else {
                errorEl.textContent = '';
                errorEl.hidden = true;
                box.classList.remove('is-invalid');
            }
        }

        function revokePreview() {
            if (objectUrl) {
                URL.revokeObjectURL(objectUrl);
                objectUrl = null;
            }
        }

        function restoreInitialState() {
            revokePreview();
            if (fileInput) {
                fileInput.value = '';
            }
            if (existingUrl !== '' && (!removeCheckbox || !removeCheckbox.checked)) {
                previewImg.src = existingUrl;
                fileNameEl.textContent = existingName;
                fileSizeEl.textContent = 'Gambar tersimpan saat ini (dipertahankan).';
                previewWrap.hidden = false;
                emptyState.hidden = true;
                if (clearBtn) clearBtn.hidden = true;
            } else {
                previewImg.src = '';
                fileNameEl.textContent = '';
                fileSizeEl.textContent = '';
                previewWrap.hidden = true;
                emptyState.hidden = false;
                if (clearBtn) clearBtn.hidden = false;
            }
        }

        function processSelectedFile(file) {
            setUploadError('');
            if (!file) {
                restoreInitialState();
                return;
            }

            if (allowedTypes.indexOf(file.type) === -1) {
                setUploadError('Format gambar tidak didukung. Pilih file JPG, JPEG, PNG, atau WebP.');
                restoreInitialState();
                return;
            }

            if (file.size > maxBytes) {
                setUploadError('Ukuran file melebihi batas maksimal 2 MB.');
                restoreInitialState();
                return;
            }

            revokePreview();
            objectUrl = URL.createObjectURL(file);
            previewImg.src = objectUrl;
            fileNameEl.textContent = file.name;
            fileSizeEl.textContent = formatBytes(file.size) + ' (siap disimpan)';
            previewWrap.hidden = false;
            emptyState.hidden = true;
            if (clearBtn) clearBtn.hidden = false;
            if (removeCheckbox) removeCheckbox.checked = false;
        }

        if (pickBtn && fileInput) {
            pickBtn.addEventListener('click', function () {
                fileInput.click();
            });
        }

        if (changeBtn && fileInput) {
            changeBtn.addEventListener('click', function () {
                fileInput.click();
            });
        }

        if (clearBtn) {
            clearBtn.addEventListener('click', function () {
                setUploadError('');
                restoreInitialState();
            });
        }

        if (removeCheckbox) {
            removeCheckbox.addEventListener('change', function () {
                if (removeCheckbox.checked && (!fileInput || !fileInput.files || fileInput.files.length === 0)) {
                    previewWrap.hidden = true;
                    emptyState.hidden = false;
                } else if (!removeCheckbox.checked && (!fileInput || !fileInput.files || fileInput.files.length === 0)) {
                    restoreInitialState();
                }
            });
        }

        if (fileInput) {
            fileInput.addEventListener('change', function () {
                var file = fileInput.files && fileInput.files[0];
                processSelectedFile(file);
            });
        }

        ['dragenter', 'dragover'].forEach(function (evtName) {
            box.addEventListener(evtName, function (event) {
                event.preventDefault();
                event.stopPropagation();
                box.classList.add('is-dragover');
            });
        });

        ['dragleave', 'drop'].forEach(function (evtName) {
            box.addEventListener(evtName, function (event) {
                event.preventDefault();
                event.stopPropagation();
                box.classList.remove('is-dragover');
            });
        });

        box.addEventListener('drop', function (event) {
            var files = event.dataTransfer && event.dataTransfer.files;
            if (!files || files.length === 0 || !fileInput) return;

            var droppedFile = files[0];
            try {
                var dt = new DataTransfer();
                dt.items.add(droppedFile);
                fileInput.files = dt.files;
            } catch (err) {
                setUploadError('Browser tidak mendukung drag-and-drop file. Gunakan tombol Pilih Gambar.');
                return;
            }
            processSelectedFile(droppedFile);
        });
    });

    // 6. Kalkulasi langsung Status Ketersediaan & Pratinjau Harga Satuan dan Harga Jual pada Form Barang
    document.querySelectorAll('[data-barang-form]').forEach(function (form) {
        var stokInput = form.querySelector('[data-stok-input]');
        var hargaInput = form.querySelector('[data-harga-input]');
        var statusBadge = form.querySelector('[data-live-status-badge]');
        var priceValueEl = form.querySelector('[data-live-price-value]');
        var hargaJualInput = form.querySelector('[data-harga-jual-input]');
        var jualValueEl = form.querySelector('[data-live-jual-value]');

        if (!stokInput || !statusBadge) return;

        function formatRupiahJs(num) {
            var rounded = Math.max(0, Math.round(num));
            return 'Rp ' + rounded.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
        }

        function updateLiveCalc() {
            var stok = parseInt(stokInput.value, 10);
            if (isNaN(stok) || stok < 0) stok = 0;

            statusBadge.classList.remove('badge-success', 'badge-warning', 'badge-danger');
            if (stok <= 0) {
                statusBadge.classList.add('badge-danger');
                statusBadge.textContent = 'Stok Habis';
            } else if (stok <= 10) {
                statusBadge.classList.add('badge-warning');
                statusBadge.textContent = 'Stok Menipis';
            } else {
                statusBadge.classList.add('badge-success');
                statusBadge.textContent = 'Stok Aman';
            }

            if (priceValueEl && hargaInput) {
                var harga = parseFloat(hargaInput.value);
                if (isNaN(harga) || harga < 0) harga = 0;
                priceValueEl.textContent = formatRupiahJs(harga);
            }

            if (jualValueEl && hargaJualInput) {
                var hargaJual = parseFloat(hargaJualInput.value);
                if (isNaN(hargaJual) || hargaJual < 0) hargaJual = 0;
                jualValueEl.textContent = formatRupiahJs(hargaJual);
            }
        }

        stokInput.addEventListener('input', updateLiveCalc);
        if (hargaInput) {
            hargaInput.addEventListener('input', updateLiveCalc);
        }
        if (hargaJualInput) {
            hargaJualInput.addEventListener('input', updateLiveCalc);
        }
        updateLiveCalc();
    });

    // 7. Loading state saat submit form untuk mencegah pengiriman ganda
    document.querySelectorAll('form[data-loading-form]').forEach(function (form) {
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

    // 8. Reset tombol submit saat pengguna kembali lewat browser cache (bfcache)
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
