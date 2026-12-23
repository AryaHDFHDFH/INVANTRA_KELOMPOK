<?php
/**
 * View Tambah Barang (frontend/views/barang/create.php)
 *
 * Dirender oleh `BarangController::create()`.
 * Disusun menjadi 4 kelompok logis dalam layout 2 kolom:
 * 1. Informasi Dasar Barang (kode & nama).
 * 2. Kategori & Supplier (relasi master data).
 * 3. Harga & Stok (stok aktual dan harga satuan dengan pratinjau langsung).
 * 4. Gambar Barang (panel kanan sticky dengan drag-and-drop dan live preview).
 */

$formErrors = is_array($errors ?? null) ? $errors : [];
$categories = is_array($kategoriList ?? null) ? $kategoriList : [];
$suppliers = is_array($supplierList ?? null) ? $supplierList : [];
$values = is_array($old ?? null) ? $old : [
    'kode_barang' => '',
    'nama_barang' => '',
    'kategori_id' => '',
    'supplier_id' => '',
    'stok' => '0',
    'harga' => '0',
    'harga_jual' => '0',
];
$missingMasterData = ($categories === [] || $suppliers === []);
?>
<section class="page-header">
    <div>
        <h1 class="page-title">Tambah Barang</h1>
        <p class="page-subtitle">Lengkapi identitas barang, relasi kategori dan supplier, stok awal, harga satuan, serta foto produk.</p>
    </div>
    <div class="page-actions">
        <a class="btn btn-secondary" href="<?= e(appUrl('barang')) ?>">Kembali ke Daftar</a>
    </div>
</section>

<?php if ($missingMasterData): ?>
    <section class="panel empty-state" role="alert">
        <h2 class="empty-title">Data master belum lengkap</h2>
        <p class="empty-desc">
            Untuk menambah barang, minimal harus tersedia satu kategori dan satu supplier di basis data.
        </p>
        <div class="empty-actions">
            <?php if ($categories === []): ?>
                <a class="btn btn-primary" href="<?= e(appUrl('kategori_create')) ?>">Tambah Kategori</a>
            <?php endif; ?>
            <?php if ($suppliers === []): ?>
                <a class="btn btn-primary" href="<?= e(appUrl('supplier_create')) ?>">Tambah Supplier</a>
            <?php endif; ?>
        </div>
    </section>
<?php else: ?>
    <?php if (!empty($formErrors['general'])): ?>
        <div class="alert alert-error" role="alert">
            <p><?= e($formErrors['general']) ?></p>
        </div>
    <?php endif; ?>

    <form
        method="post"
        action="<?= e(appUrl('barang_store')) ?>"
        enctype="multipart/form-data"
        class="form-layout-split"
        data-loading-form
        data-barang-form
        novalidate
    >
        <?= csrfField() ?>

        <div class="form-sections-col">
            <section class="panel form-section-card" aria-labelledby="sec-dasar">
                <div class="form-section-head">
                    <span class="section-step">01</span>
                    <div>
                        <h2 class="form-section-title" id="sec-dasar">Informasi Dasar Barang</h2>
                        <p class="form-section-desc">Identitas unik untuk memudahkan pelacakan dan pencarian katalog.</p>
                    </div>
                </div>

                <div class="form-grid-2">
                    <div class="form-field">
                        <label for="kode_barang" class="form-label">Kode Barang <span class="req-mark" aria-hidden="true">*</span></label>
                        <input
                            type="text"
                            id="kode_barang"
                            name="kode_barang"
                            class="form-input mono-num<?= !empty($formErrors['kode_barang']) ? ' is-invalid' : '' ?>"
                            value="<?= e($values['kode_barang'] ?? '') ?>"
                            placeholder="Contoh: BRG-001"
                            maxlength="30"
                            required
                            <?= !empty($formErrors['kode_barang']) ? 'aria-invalid="true" aria-describedby="err-kode-barang"' : '' ?>
                        >
                        <?php if (!empty($formErrors['kode_barang'])): ?>
                            <p class="field-error" id="err-kode-barang" role="alert"><?= e($formErrors['kode_barang']) ?></p>
                        <?php endif; ?>
                    </div>

                    <div class="form-field">
                        <label for="nama_barang" class="form-label">Nama Barang <span class="req-mark" aria-hidden="true">*</span></label>
                        <input
                            type="text"
                            id="nama_barang"
                            name="nama_barang"
                            class="form-input<?= !empty($formErrors['nama_barang']) ? ' is-invalid' : '' ?>"
                            value="<?= e($values['nama_barang'] ?? '') ?>"
                            placeholder="Contoh: Kertas HVS A4 80gsm"
                            maxlength="150"
                            required
                            <?= !empty($formErrors['nama_barang']) ? 'aria-invalid="true" aria-describedby="err-nama-barang"' : '' ?>
                        >
                        <?php if (!empty($formErrors['nama_barang'])): ?>
                            <p class="field-error" id="err-nama-barang" role="alert"><?= e($formErrors['nama_barang']) ?></p>
                        <?php endif; ?>
                    </div>
                </div>
            </section>

            <section class="panel form-section-card" aria-labelledby="sec-relasi">
                <div class="form-section-head">
                    <span class="section-step">02</span>
                    <div>
                        <h2 class="form-section-title" id="sec-relasi">Kategori &amp; Supplier</h2>
                        <p class="form-section-desc">Hubungkan barang dengan klasifikasi kategori dan pemasok resmi.</p>
                    </div>
                </div>

                <div class="form-grid-2">
                    <div class="form-field">
                        <label for="kategori_id" class="form-label">Kategori <span class="req-mark" aria-hidden="true">*</span></label>
                        <select
                            id="kategori_id"
                            name="kategori_id"
                            class="form-input<?= !empty($formErrors['kategori_id']) ? ' is-invalid' : '' ?>"
                            required
                            <?= !empty($formErrors['kategori_id']) ? 'aria-invalid="true" aria-describedby="err-kategori-id"' : '' ?>
                        >
                            <option value="">Pilih kategori</option>
                            <?php foreach ($categories as $kat): ?>
                                <?php $katId = (string) ($kat['id'] ?? ''); ?>
                                <option value="<?= e($katId) ?>" <?= ((string) ($values['kategori_id'] ?? '') === $katId) ? 'selected' : '' ?>>
                                    <?= e($kat['nama_kategori'] ?? '') ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <?php if (!empty($formErrors['kategori_id'])): ?>
                            <p class="field-error" id="err-kategori-id" role="alert"><?= e($formErrors['kategori_id']) ?></p>
                        <?php endif; ?>
                    </div>

                    <div class="form-field">
                        <label for="supplier_id" class="form-label">Supplier <span class="req-mark" aria-hidden="true">*</span></label>
                        <select
                            id="supplier_id"
                            name="supplier_id"
                            class="form-input<?= !empty($formErrors['supplier_id']) ? ' is-invalid' : '' ?>"
                            required
                            <?= !empty($formErrors['supplier_id']) ? 'aria-invalid="true" aria-describedby="err-supplier-id"' : '' ?>
                        >
                            <option value="">Pilih supplier</option>
                            <?php foreach ($suppliers as $sup): ?>
                                <?php $supId = (string) ($sup['id'] ?? ''); ?>
                                <option value="<?= e($supId) ?>" <?= ((string) ($values['supplier_id'] ?? '') === $supId) ? 'selected' : '' ?>>
                                    <?= e($sup['nama_supplier'] ?? '') ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <?php if (!empty($formErrors['supplier_id'])): ?>
                            <p class="field-error" id="err-supplier-id" role="alert"><?= e($formErrors['supplier_id']) ?></p>
                        <?php endif; ?>
                    </div>
                </div>
            </section>

            <section class="panel form-section-card" aria-labelledby="sec-stok-harga">
                <div class="form-section-head">
                    <span class="section-step">03</span>
                    <div>
                        <h2 class="form-section-title" id="sec-stok-harga">Harga &amp; Stok</h2>
                        <p class="form-section-desc">Masukkan jumlah stok aktual, harga satuan, dan harga jual barang.</p>
                    </div>
                </div>

                <div class="form-grid-2">
                    <div class="form-field">
                        <label for="stok" class="form-label">Jumlah Stok <span class="req-mark" aria-hidden="true">*</span></label>
                        <input
                            type="number"
                            id="stok"
                            name="stok"
                            class="form-input mono-num<?= !empty($formErrors['stok']) ? ' is-invalid' : '' ?>"
                            value="<?= e((string) ($values['stok'] ?? '0')) ?>"
                            min="0"
                            step="1"
                            required
                            data-stok-input
                            <?= !empty($formErrors['stok']) ? 'aria-invalid="true" aria-describedby="err-stok"' : '' ?>
                        >
                        <?php if (!empty($formErrors['stok'])): ?>
                            <p class="field-error" id="err-stok" role="alert"><?= e($formErrors['stok']) ?></p>
                        <?php endif; ?>
                    </div>

                    <div class="form-field">
                        <label for="harga" class="form-label">Harga Satuan (Rp) <span class="req-mark" aria-hidden="true">*</span></label>
                        <input
                            type="number"
                            id="harga"
                            name="harga"
                            class="form-input mono-num<?= !empty($formErrors['harga']) ? ' is-invalid' : '' ?>"
                            value="<?= e((string) ($values['harga'] ?? '0')) ?>"
                            min="0"
                            step="0.01"
                            required
                            data-harga-input
                            <?= !empty($formErrors['harga']) ? 'aria-invalid="true" aria-describedby="err-harga"' : '' ?>
                        >
                        <?php if (!empty($formErrors['harga'])): ?>
                            <p class="field-error" id="err-harga" role="alert"><?= e($formErrors['harga']) ?></p>
                        <?php endif; ?>
                    </div>

                    <div class="form-field">
                        <label for="harga_jual" class="form-label">Harga Jual (Rp) <span class="req-mark" aria-hidden="true">*</span></label>
                        <input
                            type="number"
                            id="harga_jual"
                            name="harga_jual"
                            class="form-input mono-num<?= !empty($formErrors['harga_jual']) ? ' is-invalid' : '' ?>"
                            value="<?= e((string) ($values['harga_jual'] ?? '0')) ?>"
                            min="0"
                            step="0.01"
                            required
                            data-harga-jual-input
                            <?= !empty($formErrors['harga_jual']) ? 'aria-invalid="true" aria-describedby="err-harga-jual"' : '' ?>
                        >
                        <?php if (!empty($formErrors['harga_jual'])): ?>
                            <p class="field-error" id="err-harga-jual" role="alert"><?= e($formErrors['harga_jual']) ?></p>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="live-calc-bar" aria-live="polite">
                    <div class="live-calc-item">
                        <span class="live-calc-label">Status Ketersediaan</span>
                        <span class="status-badge badge-danger" data-live-status-badge>Stok Habis</span>
                    </div>
                    <div class="live-calc-item">
                        <span class="live-calc-label">Pratinjau Harga Satuan</span>
                        <span class="live-calc-value mono-num" data-live-price-value>Rp 0</span>
                    </div>
                    <div class="live-calc-item">
                        <span class="live-calc-label">Pratinjau Harga Jual</span>
                        <span class="live-calc-value mono-num" data-live-jual-value>Rp 0</span>
                    </div>
                </div>
            </section>
        </div>

        <aside class="form-media-col">
            <section class="panel form-section-card sticky-card" aria-labelledby="sec-gambar">
                <div class="form-section-head">
                    <span class="section-step">04</span>
                    <div>
                        <h2 class="form-section-title" id="sec-gambar">Gambar Barang</h2>
                        <p class="form-section-desc">Opsional. Membantu identifikasi visual di daftar barang.</p>
                    </div>
                </div>

                <div class="form-field">
                    <div class="upload-box<?= !empty($formErrors['gambar']) ? ' is-invalid' : '' ?>" data-image-uploader>
                        <input
                            type="file"
                            id="gambar"
                            name="gambar"
                            accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                            class="upload-input-sr"
                            data-file-input
                            <?= !empty($formErrors['gambar']) ? 'aria-invalid="true" aria-describedby="err-gambar"' : '' ?>
                        >

                        <div class="upload-preview-card" data-preview-wrap hidden>
                            <div class="upload-preview-frame">
                                <img src="" alt="Preview gambar barang" width="240" height="180" class="upload-preview-img" data-preview-img>
                            </div>
                            <div class="upload-preview-meta">
                                <p class="upload-file-name" data-file-name></p>
                                <p class="upload-file-size" data-file-size></p>
                                <div class="upload-preview-actions">
                                    <button type="button" class="btn btn-secondary btn-sm" data-change-btn>Ganti Gambar</button>
                                    <button type="button" class="btn btn-danger-outline btn-sm" data-clear-btn>Batalkan</button>
                                </div>
                            </div>
                        </div>

                        <div class="upload-dropzone" data-upload-empty>
                            <div class="upload-drop-icon" aria-hidden="true">
                                <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                                    <polyline points="17 8 12 3 7 8"/>
                                    <line x1="12" y1="3" x2="12" y2="15"/>
                                </svg>
                            </div>
                            <p class="upload-title">Tarik gambar ke sini atau pilih file</p>
                            <p class="upload-hint">Mendukung JPG, JPEG, PNG, atau WebP hingga 2 MB.</p>
                            <button type="button" class="btn btn-secondary btn-sm" data-pick-btn>Pilih Gambar</button>
                        </div>
                    </div>

                    <p class="field-error" data-upload-error role="alert" <?= empty($formErrors['gambar']) ? 'hidden' : '' ?> id="err-gambar">
                        <?= e($formErrors['gambar'] ?? '') ?>
                    </p>
                </div>

                <div class="form-actions form-actions-stack">
                    <button type="submit" class="btn btn-primary btn-full" data-loading-text="Menyimpan...">Simpan Barang</button>
                    <a class="btn btn-secondary btn-full" href="<?= e(appUrl('barang')) ?>">Batal</a>
                </div>
            </section>
        </aside>
    </form>
<?php endif; ?>
