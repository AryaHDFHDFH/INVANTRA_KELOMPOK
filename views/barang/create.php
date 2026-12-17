<?php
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
];
$missingMasterData = ($categories === [] || $suppliers === []);
?>
<section class="page-header">
    <div>
        <h1 class="page-title">Tambah Barang</h1>
        <p class="page-subtitle">Catat barang baru dengan menghubungkannya ke kategori dan supplier yang tersedia.</p>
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
        <div class="form-actions">
            <?php if ($categories === []): ?>
                <a class="btn btn-primary" href="<?= e(appUrl('kategori_create')) ?>">Tambah Kategori</a>
            <?php endif; ?>
            <?php if ($suppliers === []): ?>
                <a class="btn btn-primary" href="<?= e(appUrl('supplier_create')) ?>">Tambah Supplier</a>
            <?php endif; ?>
        </div>
    </section>
<?php else: ?>
    <section class="panel form-panel">
        <?php if (!empty($formErrors['general'])): ?>
            <div class="alert alert-error" role="alert">
                <p><?= e($formErrors['general']) ?></p>
            </div>
        <?php endif; ?>

        <form method="post" action="<?= e(appUrl('barang_store')) ?>" class="stack-form" data-loading-form novalidate>
            <?= csrfField() ?>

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
                        <?= !empty($formErrors['harga']) ? 'aria-invalid="true" aria-describedby="err-harga"' : '' ?>
                    >
                    <?php if (!empty($formErrors['harga'])): ?>
                        <p class="field-error" id="err-harga" role="alert"><?= e($formErrors['harga']) ?></p>
                    <?php endif; ?>
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary" data-loading-text="Menyimpan...">Simpan Barang</button>
                <a class="btn btn-secondary" href="<?= e(appUrl('barang')) ?>">Batal</a>
            </div>
        </form>
    </section>
<?php endif; ?>
