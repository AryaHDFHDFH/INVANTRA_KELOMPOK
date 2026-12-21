<?php
/**
 * View Ubah Supplier (frontend/views/supplier/edit.php)
 *
 * Dirender oleh `SupplierController::edit()`.
 * Form pembaruan data supplier dengan tata letak ringkas, proteksi CSRF, dan validasi server-side.
 */

$formErrors = is_array($errors ?? null) ? $errors : [];
$recordId = (int) ($supplier['id'] ?? 0);
$values = is_array($formData ?? null) ? $formData : ['nama_supplier' => '', 'telepon' => '', 'alamat' => ''];
?>
<section class="page-header">
    <div>
        <h1 class="page-title">Edit Supplier</h1>
        <p class="page-subtitle"><?= e((string) ($values['nama_supplier'] ?? 'Data supplier')) ?></p>
    </div>
    <div class="page-actions">
        <a class="btn btn-secondary" href="<?= e(appUrl('supplier')) ?>">Kembali</a>
    </div>
</section>

<?php if (!empty($formErrors['general'])): ?>
    <div class="alert alert-error" role="alert">
        <p><?= e($formErrors['general']) ?></p>
    </div>
<?php endif; ?>

<form method="post" action="<?= e(appUrl('supplier_update')) ?>" class="panel sheet-card sheet-narrow" data-loading-form novalidate>
    <?= csrfField() ?>
    <input type="hidden" name="id" value="<?= e((string) $recordId) ?>">

    <div class="sheet-section">
        <h2 class="sheet-section-title">Detail Supplier</h2>
        <div class="form-grid-2">
            <div class="form-field">
                <label for="nama_supplier" class="form-label">Nama Supplier <span class="req-mark" aria-hidden="true">*</span></label>
                <input
                    type="text"
                    id="nama_supplier"
                    name="nama_supplier"
                    class="form-input<?= !empty($formErrors['nama_supplier']) ? ' is-invalid' : '' ?>"
                    value="<?= e($values['nama_supplier'] ?? '') ?>"
                    placeholder="PT Sumber Makmur"
                    maxlength="120"
                    required
                    <?= !empty($formErrors['nama_supplier']) ? 'aria-invalid="true" aria-describedby="err-nama-supplier"' : '' ?>
                >
                <?php if (!empty($formErrors['nama_supplier'])): ?>
                    <p class="field-error" id="err-nama-supplier" role="alert"><?= e($formErrors['nama_supplier']) ?></p>
                <?php endif; ?>
            </div>

            <div class="form-field">
                <label for="telepon" class="form-label">Telepon</label>
                <input
                    type="tel"
                    id="telepon"
                    name="telepon"
                    class="form-input mono-num<?= !empty($formErrors['telepon']) ? ' is-invalid' : '' ?>"
                    value="<?= e($values['telepon'] ?? '') ?>"
                    placeholder="021-5550199"
                    maxlength="25"
                    <?= !empty($formErrors['telepon']) ? 'aria-invalid="true" aria-describedby="err-telepon"' : '' ?>
                >
                <?php if (!empty($formErrors['telepon'])): ?>
                    <p class="field-error" id="err-telepon" role="alert"><?= e($formErrors['telepon']) ?></p>
                <?php endif; ?>
            </div>
        </div>

        <div class="form-field">
            <label for="alamat" class="form-label">Alamat</label>
            <textarea
                id="alamat"
                name="alamat"
                rows="3"
                class="form-input<?= !empty($formErrors['alamat']) ? ' is-invalid' : '' ?>"
                placeholder="Jl. Raya Industri No. 12, Tangerang"
                maxlength="1000"
                <?= !empty($formErrors['alamat']) ? 'aria-invalid="true" aria-describedby="err-alamat"' : '' ?>
            ><?= e($values['alamat'] ?? '') ?></textarea>
            <?php if (!empty($formErrors['alamat'])): ?>
                <p class="field-error" id="err-alamat" role="alert"><?= e($formErrors['alamat']) ?></p>
            <?php endif; ?>
        </div>
    </div>

    <div class="sheet-footer">
        <a class="btn btn-secondary" href="<?= e(appUrl('supplier')) ?>">Batal</a>
        <button type="submit" class="btn btn-primary" data-loading-text="Menyimpan...">Simpan Perubahan</button>
    </div>
</form>
