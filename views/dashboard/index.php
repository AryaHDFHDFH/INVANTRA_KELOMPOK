<?php
$countBarang = isset($totalBarang) ? (int) $totalBarang : 0;
$countKategori = isset($totalKategori) ? (int) $totalKategori : 0;
$countSupplier = isset($totalSupplier) ? (int) $totalSupplier : 0;
$allEmpty = ($countBarang === 0 && $countKategori === 0 && $countSupplier === 0);
?>
<section class="page-header">
    <div>
        <h1 class="page-title">Dashboard Inventaris</h1>
        <p class="page-subtitle">Ringkasan jumlah data master yang tersimpan pada basis data saat ini.</p>
    </div>
</section>

<?php if (!empty($errorMessage)): ?>
    <div class="alert alert-error" role="alert">
        <p><?= e($errorMessage) ?></p>
    </div>
<?php endif; ?>

<section class="summary-grid" aria-label="Ringkasan data master">
    <article class="summary-card summary-card-primary">
        <p class="summary-label">Total Barang</p>
        <p class="summary-value mono-num"><?= e((string) $countBarang) ?></p>
        <p class="summary-meta">Item inventaris terdaftar beserta stok dan harga.</p>
        <a class="summary-link" href="<?= e(appUrl('barang')) ?>">Kelola Barang</a>
    </article>

    <article class="summary-card">
        <p class="summary-label">Total Kategori</p>
        <p class="summary-value mono-num"><?= e((string) $countKategori) ?></p>
        <p class="summary-meta">Kelompok klasifikasi barang inventaris.</p>
        <a class="summary-link" href="<?= e(appUrl('kategori')) ?>">Kelola Kategori</a>
    </article>

    <article class="summary-card">
        <p class="summary-label">Total Supplier</p>
        <p class="summary-value mono-num"><?= e((string) $countSupplier) ?></p>
        <p class="summary-meta">Pemasok barang yang terhubung ke inventaris.</p>
        <a class="summary-link" href="<?= e(appUrl('supplier')) ?>">Kelola Supplier</a>
    </article>
</section>

<?php if ($allEmpty && empty($errorMessage)): ?>
    <section class="panel onboarding-panel" aria-labelledby="setup-guide-heading">
        <h2 class="section-title" id="setup-guide-heading">Langkah Awal Pengisian Data</h2>
        <p class="section-desc">
            Basis data inventaris masih kosong. Karena setiap barang wajib terhubung ke kategori dan supplier,
            lengkapi data master sesuai urutan berikut:
        </p>
        <ol class="step-list">
            <li>Tambahkan minimal satu <a class="inline-link" href="<?= e(appUrl('kategori_create')) ?>">Kategori</a>.</li>
            <li>Tambahkan minimal satu <a class="inline-link" href="<?= e(appUrl('supplier_create')) ?>">Supplier</a>.</li>
            <li>Catat data pertama pada menu <a class="inline-link" href="<?= e(appUrl('barang_create')) ?>">Tambah Barang</a>.</li>
        </ol>
    </section>
<?php endif; ?>
