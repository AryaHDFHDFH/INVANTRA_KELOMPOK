<?php
$formErrors = is_array($errors ?? null) ? $errors : [];
$recordId = (int) ($supplier['id'] ?? 0);
$values = is_array($formData ?? null) ? $formData : ['nama_supplier' => '', 'telepon' => '', 'alamat' => ''];
?>
<section class="page-header">
    <div>
        <h1 class="page-title">Ubah Supplier</h1>
        <p class="page-subtitle">Perbarui informasi nama, nomor telepon, atau alamat pemasok.</p>
    </div>
    <div class="page-actions">
        <a class="btn btn-secondary" href="<?= e(appUrl('supplier')) ?>">Kembali ke Daftar</a>
    </div>
</section>

<section class="panel form-panel">
    <?php if (!empty($formErrors['general'])): ?>
        <div class="alert alert-error" role="alert">
            <p><?= e($formErrors['general']) ?></p>
        </div>
    <?php endif; ?>

    <form method="post" action="<?= e(appUrl('supplier_update')) ?>" class="stack-form" data-loading-form novalidate>
        <?= csrfField() ?>
        <input type="hidden" name="id" value="<?= e((string) $recordId) ?>">

        <div class="form-field">
            <label for="nama_supplier" class="form-label">Nama Supplier <span class="req-mark" aria-hidden="true">*</span></label>
            <input
                type="text"
                id="nama_supplier"
                name="nama_supplier"
                class="form-input<?= !empty($formErrors['nama_supplier']) ? ' is-invalid' : '' ?>"
                value="<?= e($values['nama_supplier'] ?? '') ?>"
                placeholder="Masukkan nama perusahaan atau pemasok"
                maxlength="120"
                required
                <?= !empty($formErrors['nama_supplier']) ? 'aria-invalid="true" aria-describedby="err-nama-supplier"' : '' ?>
            >
            <?php if (!empty($formErrors['nama_supplier'])): ?>
                <p class="field-error" id="err-nama-supplier" role="alert"><?= e($formErrors['nama_supplier']) ?></p>
            <?php endif; ?>
        </div>

        <div class="form-field">
            <label for="telepon" class="form-label">Nomor Telepon (Opsional)</label>
            <input
                type="tel"
                id="telepon"
                name="telepon"
                class="form-input<?= !empty($formErrors['telepon']) ? ' is-invalid' : '' ?>"
                value="<?= e($values['telepon'] ?? '') ?>"
                placeholder="Contoh: 021-5550199"
                maxlength="25"
                <?= !empty($formErrors['telepon']) ? 'aria-invalid="true" aria-describedby="err-telepon"' : '' ?>
            >
            <?php if (!empty($formErrors['telepon'])): ?>
                <p class="field-error" id="err-telepon" role="alert"><?= e($formErrors['telepon']) ?></p>
            <?php endif; ?>
        </div>

        <div class="form-field">
            <label for="alamat" class="form-label">Alamat (Opsional)</label>
            <textarea
                id="alamat"
                name="alamat"
                rows="3"
                class="form-input<?= !empty($formErrors['alamat']) ? ' is-invalid' : '' ?>"
                placeholder="Masukkan alamat kantor atau gudang pemasok"
                maxlength="1000"
                <?= !empty($formErrors['alamat']) ? 'aria-invalid="true" aria-describedby="err-alamat"' : '' ?>
            ><?= e($values['alamat'] ?? '') ?></textarea>
            <?php if (!empty($formErrors['alamat'])): ?>
                <p class="field-error" id="err-alamat" role="alert"><?= e($formErrors['alamat']) ?></p>
            <?php endif; ?>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary" data-loading-text="Memperbarui...">Perbarui Supplier</button>
            <a class="btn btn-secondary" href="<?= e(appUrl('supplier')) ?>">Batal</a>
        </div>
    </form>
</section>
