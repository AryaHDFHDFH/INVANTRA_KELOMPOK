<?php
/**
 * View Ubah Barang (frontend/views/barang/edit.php)
 *
 * Dirender oleh `BarangController::edit()`.
 * Form pembaruan data barang dengan layout bersih 2 kolom (data utama + foto produk),
 * proteksi CSRF, validasi server-side, dan kontrol gambar tersimpan.
 */

$formErrors = is_array($errors ?? null) ? $errors : [];
$categories = is_array($kategoriList ?? null) ? $kategoriList : [];
$suppliers = is_array($supplierList ?? null) ? $supplierList : [];
$recordId = (int) ($barang['id'] ?? 0);
$savedImageName = isset($barang['gambar']) && is_string($barang['gambar']) ? $barang['gambar'] : null;
$savedImageUrl = barangImageUrl($savedImageName);
$values = is_array($formData ?? null) ? $formData : [
    'kode_barang' => '',
    'nama_barang' => '',
    'kategori_id' => '',
    'supplier_id' => '',
    'stok' => '0',
    'harga' => '0',
];
$currentStok = (int) ($values['stok'] ?? 0);
$currentStatus = stockStatusInfo($currentStok);
?>
<section class="page-header">
    <div>
        <h1 class="page-title">Edit Barang</h1>
        <p class="page-subtitle">
            <span class="mono-num"><?= e((string) ($values['kode_barang'] ?? '')) ?></span>
            <?php if (!empty($values['nama_barang'])): ?>
                &middot; <?= e((string) $values['nama_barang']) ?>
            <?php endif; ?>
        </p>
    </div>
    <div class="page-actions">
        <a class="btn btn-ghost" href="<?= e(appUrl('barang_detail', ['id' => $recordId])) ?>">Detail</a>
        <a class="btn btn-secondary" href="<?= e(appUrl('barang')) ?>">Kembali</a>
    </div>
</section>

<?php if (!empty($formErrors['general'])): ?>
    <div class="alert alert-error" role="alert">
        <p><?= e($formErrors['general']) ?></p>
    </div>
<?php endif; ?>

<form
    method="post"
    action="<?= e(appUrl('barang_update')) ?>"
    enctype="multipart/form-data"
    class="form-layout-split"
    data-loading-form
    data-barang-form
    novalidate
>
    <?= csrfField() ?>
    <input type="hidden" name="id" value="<?= e((string) $recordId) ?>">

    <div class="panel sheet-card">
        <div class="sheet-section">
            <h2 class="sheet-section-title">Informasi Barang</h2>
            <div class="form-grid-2">
                <div class="form-field">
                    <label for="kode_barang" class="form-label">Kode Barang <span class="req-mark" aria-hidden="true">*</span></label>
                    <input
                        type="text"
                        id="kode_barang"
                        name="kode_barang"
                        class="form-input mono-num<?= !empty($formErrors['kode_barang']) ? ' is-invalid' : '' ?>"
                        value="<?= e($values['kode_barang'] ?? '') ?>"
                        placeholder="BRG-001"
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
                        placeholder="Kertas HVS A4 80gsm"
                        maxlength="150"
                        required
                        <?= !empty($formErrors['nama_barang']) ? 'aria-invalid="true" aria-describedby="err-nama-barang"' : '' ?>
                    >
                    <?php if (!empty($formErrors['nama_barang'])): ?>
                        <p class="field-error" id="err-nama-barang" role="alert"><?= e($formErrors['nama_barang']) ?></p>
                    <?php endif; ?>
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
        </div>

        <div class="sheet-section">
            <div class="sheet-section-row">
                <h2 class="sheet-section-title">Stok &amp; Harga</h2>
                <span class="status-badge <?= e($currentStatus['badge_class']) ?>" data-live-status-badge><?= e($currentStatus['label']) ?></span>
            </div>
            <div class="form-grid-2">
                <div class="form-field">
                    <label for="stok" class="form-label">Stok <span class="req-mark" aria-hidden="true">*</span></label>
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
            </div>
        </div>

        <div class="sheet-footer">
            <a class="btn btn-secondary" href="<?= e(appUrl('barang')) ?>">Batal</a>
            <button type="submit" class="btn btn-primary" data-loading-text="Menyimpan...">Simpan Perubahan</button>
        </div>
    </div>

    <aside class="form-media-col">
        <div class="panel sheet-card sticky-card">
            <div class="sheet-section">
                <h2 class="sheet-section-title">Foto Barang</h2>
                <div class="form-field">
                    <div
                        class="upload-box<?= !empty($formErrors['gambar']) ? ' is-invalid' : '' ?>"
                        data-image-uploader
                        data-existing-url="<?= e($savedImageUrl ?? '') ?>"
                        data-existing-name="<?= e($savedImageName ?? '') ?>"
                    >
                        <input
                            type="file"
                            id="gambar"
                            name="gambar"
                            accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                            class="upload-input-sr"
                            data-file-input
                            <?= !empty($formErrors['gambar']) ? 'aria-invalid="true" aria-describedby="err-gambar"' : '' ?>
                        >

                        <div class="upload-preview-card" data-preview-wrap <?= $savedImageUrl === null ? 'hidden' : '' ?>>
                            <div class="upload-preview-frame">
                                <img
                                    src="<?= e($savedImageUrl ?? '') ?>"
                                    alt="Preview gambar barang"
                                    width="240"
                                    height="180"
                                    class="upload-preview-img"
                                    data-preview-img
                                >
                            </div>
                            <div class="upload-preview-meta">
                                <p class="upload-file-name" data-file-name><?= $savedImageUrl !== null ? e($savedImageName ?? 'Foto tersimpan') : '' ?></p>
                                <p class="upload-file-size" data-file-size><?= $savedImageUrl !== null ? 'Foto saat ini' : '' ?></p>
                                <div class="upload-preview-actions">
                                    <button type="button" class="btn btn-secondary btn-sm" data-change-btn>Ganti Foto</button>
                                    <button type="button" class="btn btn-danger-outline btn-sm" data-clear-btn <?= $savedImageUrl !== null ? 'hidden' : '' ?>>Batal</button>
                                </div>
                            </div>
                        </div>

                        <div class="upload-dropzone" data-upload-empty <?= $savedImageUrl !== null ? 'hidden' : '' ?>>
                            <p class="upload-title">Unggah foto barang</p>
                            <p class="upload-hint">JPG, PNG, atau WebP (maks. 2 MB)</p>
                            <button type="button" class="btn btn-secondary btn-sm" data-pick-btn>Pilih File</button>
                        </div>
                    </div>

                    <?php if ($savedImageUrl !== null): ?>
                        <label class="checkbox-field" for="hapus_gambar">
                            <input type="checkbox" id="hapus_gambar" name="hapus_gambar" value="1" data-remove-existing>
                            <span>Hapus foto saat ini</span>
                        </label>
                    <?php endif; ?>

                    <p class="field-error" data-upload-error role="alert" <?= empty($formErrors['gambar']) ? 'hidden' : '' ?> id="err-gambar">
                        <?= e($formErrors['gambar'] ?? '') ?>
                    </p>
                </div>
            </div>
        </div>
    </aside>
</form>
