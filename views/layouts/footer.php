            </main>

            <footer class="app-footer">
                <p>INVENTRA. Sistem pencatatan inventaris internal.</p>
            </footer>
        </div>
    </div>

    <div class="modal-backdrop" id="confirm-modal" hidden>
        <div
            class="modal-panel"
            role="dialog"
            aria-modal="true"
            aria-labelledby="confirm-modal-title"
            aria-describedby="confirm-modal-desc"
        >
            <h2 class="modal-title" id="confirm-modal-title">Konfirmasi Penghapusan</h2>
            <p class="modal-desc" id="confirm-modal-desc">Apakah Anda yakin ingin menghapus data ini?</p>
            <div class="modal-actions">
                <button type="button" class="btn btn-secondary" id="confirm-modal-cancel">Batal</button>
                <button type="button" class="btn btn-danger" id="confirm-modal-accept">Hapus Data</button>
            </div>
        </div>
    </div>

    <script src="<?= e(assetUrl('js/script.js')) ?>" defer></script>
</body>
</html>
