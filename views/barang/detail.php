<?php
/**
 * View Detail Barang (frontend/views/barang/detail.php)
 *
 * Dirender oleh `BarangController::detail()`.
 * Menampilkan informasi lengkap satu item barang: foto berukuran besar,
 * status ketersediaan stok, harga satuan,
 * relasi kategori & supplier, serta aksi ubah dan hapus yang aman.
 */

$item = is_array($barang ?? null) ? $barang : [];
$rowId = (int) ($item['id'] ?? 0);
$kode = (string) ($item['kode_barang'] ?? '');
$nama = (string) ($item['nama_barang'] ?? '');
$namaKategori = (string) ($item['nama_kategori'] ?? '-');
$namaSupplier = (string) ($item['nama_supplier'] ?? '-');
$stok = (int) ($item['stok'] ?? 0);
$harga = is_numeric($item['harga'] ?? null) ? (float) $item['harga'] : 0.0;
$hargaJual = is_numeric($item['harga_jual'] ?? null) ? (float) $item['harga_jual'] : 0.0;
$imageName = isset($item['gambar']) && is_string($item['gambar']) ? $item['gambar'] : null;
$imageUrl = barangImageUrl($imageName);
$status = stockStatusInfo($stok);
?>
<section class="page-header">
    <div>
        <div class="detail-title-row">
            <h1 class="page-title"><?= e($nama) ?></h1>
            <span class="status-badge <?= e($status['badge_class']) ?>"><?= e($status['label']) ?></span>
        </div>
        <p class="page-subtitle">Kode Barang: <span class="mono-num"><?= e($kode) ?></span></p>
    </div>
    <div class="page-actions">
        <a class="btn btn-secondary" href="<?= e(appUrl('barang')) ?>">Kembali ke Daftar</a>
        <a class="btn btn-primary" href="<?= e(appUrl('barang_edit', ['id' => $rowId])) ?>">Ubah Barang</a>
    </div>
</section>

<section class="detail-grid" aria-label="Informasi lengkap barang">
    <div class="panel detail-media-card">
        <?php if ($imageUrl !== null): ?>
            <img
                src="<?= e($imageUrl) ?>"
                alt="Foto <?= e($nama) ?>"
                width="480"
                height="360"
                class="detail-photo"
            >
            <p class="detail-photo-caption">File tersimpan: <span class="mono-num"><?= e($imageName ?? '') ?></span></p>
        <?php else: ?>
            <div class="detail-photo-empty" aria-label="Belum ada foto barang">
                <svg width="42" height="42" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <rect x="3" y="4" width="18" height="16" rx="2"/>
                    <circle cx="8.5" cy="9.5" r="1.5"/>
                    <path d="M21 15l-5-5L5 20"/>
                </svg>
                <p>Belum ada foto untuk barang ini.</p>
                <a class="btn btn-secondary btn-sm" href="<?= e(appUrl('barang_edit', ['id' => $rowId])) ?>">Unggah Foto</a>
            </div>
        <?php endif; ?>
    </div>

    <div class="detail-info-col">
        <div class="detail-kpi-grid">
            <article class="panel detail-kpi-card">
                <p class="detail-kpi-label">Stok Tersedia</p>
                <p class="detail-kpi-value mono-num"><?= e(number_format($stok, 0, ',', '.')) ?> <span class="detail-kpi-unit">unit</span></p>
                <p class="detail-kpi-hint"><?= e($status['hint']) ?></p>
            </article>
            <article class="panel detail-kpi-card">
                <p class="detail-kpi-label">Harga Jual</p>
                <p class="detail-kpi-value mono-num"><?= e(formatRupiah($hargaJual)) ?></p>
                <p class="detail-kpi-hint">Harga tercatat pada katalog barang.</p>
            </article>
        </div>

        <section class="panel detail-spec-card" aria-labelledby="spec-heading">
            <h2 class="section-title" id="spec-heading">Spesifikasi &amp; Relasi</h2>
            <dl class="detail-dl">
                <div class="detail-dl-row">
                    <dt>Kode Barang</dt>
                    <dd class="mono-num"><?= e($kode) ?></dd>
                </div>
                <div class="detail-dl-row">
                    <dt>Nama Barang</dt>
                    <dd><?= e($nama) ?></dd>
                </div>
                <div class="detail-dl-row">
                    <dt>Kategori</dt>
                    <dd><span class="category-pill"><?= e($namaKategori) ?></span></dd>
                </div>
                <div class="detail-dl-row">
                    <dt>Supplier</dt>
                    <dd><?= e($namaSupplier) ?></dd>
                </div>
                <div class="detail-dl-row">
                    <dt>Harga Satuan</dt>
                    <dd class="mono-num"><?= e(formatRupiah($harga)) ?></dd>
                </div>
                <div class="detail-dl-row">
                    <dt>Harga Jual</dt>
                    <dd class="mono-num"><?= e(formatRupiah($hargaJual)) ?></dd>
                </div>
                <div class="detail-dl-row">
                    <dt>Dicatat Pada</dt>
                    <dd><?= e(formatTanggalIndo(isset($item['created_at']) ? (string) $item['created_at'] : null)) ?></dd>
                </div>
                <div class="detail-dl-row">
                    <dt>Terakhir Diperbarui</dt>
                    <dd><?= e(formatTanggalIndo(isset($item['updated_at']) ? (string) $item['updated_at'] : null)) ?></dd>
                </div>
            </dl>

            <div class="detail-danger-zone">
                <div>
                    <p class="danger-zone-title">Hapus Data Barang</p>
                    <p class="danger-zone-desc">Menghapus barang juga akan menghapus foto tersimpan dari server secara permanen.</p>
                </div>
                <form
                    method="post"
                    action="<?= e(appUrl('barang_delete')) ?>"
                    class="inline-form"
                    data-confirm-form
                    data-confirm-title="Hapus Barang"
                    data-confirm-message="Hapus barang &quot;<?= e($nama) ?>&quot; (<?= e($kode) ?>)? Tindakan ini tidak dapat dibatalkan."
                >
                    <?= csrfField() ?>
                    <input type="hidden" name="id" value="<?= e((string) $rowId) ?>">
                    <button type="submit" class="btn btn-danger-outline btn-sm">Hapus Barang</button>
                </form>
            </div>
        </section>
    </div>
</section>
