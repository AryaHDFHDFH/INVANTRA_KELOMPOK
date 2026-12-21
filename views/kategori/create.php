<?php
/**
 * View Tambah Kategori (frontend/views/kategori/create.php)
 *
 * Dirender oleh `KategoriController::create()`.
 * Form penambahan kategori baru dengan proteksi CSRF, validasi server-side,
 * dan gaya panel Nordic Paper & Botanical Slate.
 */

$formErrors = is_array($errors ?? null) ? $errors : [];
$values = is_array($old ?? null) ? $old : ['nama_kategori' => '', 'deskripsi' => ''];
?>
<section class="page-header">
    <div>
        <h1 class="page-title">Tambah Kategori</h1>
        <p class="page-subtitle">Buat kategori baru untuk mengelompokkan barang inventaris.</p>
    </div>
    <div class="page-actions">
        <a class="btn btn-secondary" href="<?= e(appUrl('kategori')) ?>">Kembali ke Daftar</a>
    </div>
</section>

<section class="panel form-panel">
    <?php if (!empty($formErrors['general'])): ?>
        <div class="alert alert-error" role="alert">
            <p><?= e($formErrors['general']) ?></p>
        </div>
    <?php endif; ?>

    <form method="post" action="<?= e(appUrl('kategori_store')) ?>" class="stack-form" data-loading-form novalidate>
        <?= csrfField() ?>

        <div class="form-field">
            <label for="nama_kategori" class="form-label">Nama Kategori <span class="req-mark" aria-hidden="true">*</span></label>
            <input
                type="text"
                id="nama_kategori"
                name="nama_kategori"
                class="form-input<?= !empty($formErrors['nama_kategori']) ? ' is-invalid' : '' ?>"
                value="<?= e($values['nama_kategori'] ?? '') ?>"
                placeholder="Contoh: Peralatan Kantor"
                maxlength="100"
                required
                <?= !empty($formErrors['nama_kategori']) ? 'aria-invalid="true" aria-describedby="err-nama-kategori"' : '' ?>
            >
            <?php if (!empty($formErrors['nama_kategori'])): ?>
                <p class="field-error" id="err-nama-kategori" role="alert"><?= e($formErrors['nama_kategori']) ?></p>
            <?php endif; ?>
        </div>

        <div class="form-field">
            <label for="deskripsi" class="form-label">Deskripsi (Opsional)</label>
            <textarea
                id="deskripsi"
                name="deskripsi"
                rows="3"
                class="form-input<?= !empty($formErrors['deskripsi']) ? ' is-invalid' : '' ?>"
                placeholder="Keterangan singkat jenis barang dalam kategori ini"
                maxlength="1000"
                <?= !empty($formErrors['deskripsi']) ? 'aria-invalid="true" aria-describedby="err-deskripsi"' : '' ?>
            ><?= e($values['deskripsi'] ?? '') ?></textarea>
            <?php if (!empty($formErrors['deskripsi'])): ?>
                <p class="field-error" id="err-deskripsi" role="alert"><?= e($formErrors['deskripsi']) ?></p>
            <?php endif; ?>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary" data-loading-text="Menyimpan...">Simpan Kategori</button>
            <a class="btn btn-secondary" href="<?= e(appUrl('kategori')) ?>">Batal</a>
        </div>
    </form>
</section>
