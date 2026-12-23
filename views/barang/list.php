<?php
/**
 * View Daftar Barang (frontend/views/barang/list.php)
 *
 * Dirender oleh `BarangController::index()`.
 * Fitur utama:
 * - Ringkasan status stok aktual (Semua, Aman, Menipis, Habis) sebagai filter cepat.
 * - Pencarian kata kunci, filter kategori/supplier/status stok, dan pengurutan.
 * - Tabel desktop yang lega + tampilan kartu khusus smartphone (<= 768px).
 * - Pagination server-side yang mempertahankan seluruh parameter filter aktif.
 */

$items = is_array($barangList ?? null) ? $barangList : [];
$categories = is_array($kategoriList ?? null) ? $kategoriList : [];
$suppliers = is_array($supplierList ?? null) ? $supplierList : [];
$activeFilters = is_array($filters ?? null) ? $filters : [
    'q' => '',
    'kategori_id' => '',
    'supplier_id' => '',
    'status_stok' => '',
    'sort' => 'terbaru',
];
$pager = is_array($pagination ?? null) ? $pagination : [
    'total' => count($items),
    'page' => 1,
    'per_page' => 10,
    'total_pages' => 1,
];
$summary = is_array($stockSummary ?? null) ? $stockSummary : [
    'total_all' => count($items),
    'aman' => 0,
    'menipis' => 0,
    'habis' => 0,
];

$hasActiveFilter = (
    $activeFilters['q'] !== ''
    || $activeFilters['kategori_id'] !== ''
    || $activeFilters['supplier_id'] !== ''
    || $activeFilters['status_stok'] !== ''
    || $activeFilters['sort'] !== 'terbaru'
);

$buildListUrl = static function (array $overrides = []) use ($activeFilters): string {
    $merged = array_merge($activeFilters, $overrides);
    if (($merged['sort'] ?? '') === 'terbaru') {
        unset($merged['sort']);
    }
    if ((int) ($merged['page'] ?? 1) <= 1) {
        unset($merged['page']);
    }
    return appUrl('barang', $merged);
};
?>
<section class="page-header">
    <div>
        <h1 class="page-title">Daftar Barang</h1>
        <p class="page-subtitle">Pantau katalog inventaris, ketersediaan stok aktual, relasi kategori dan supplier, serta foto produk.</p>
    </div>
    <div class="page-actions">
        <a class="btn btn-primary" href="<?= e(appUrl('barang_create')) ?>">
            <svg class="btn-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                <path d="M12 5v14M5 12h14"/>
            </svg>
            <span>Tambah Barang</span>
        </a>
    </div>
</section>

<?php if (!empty($errorMessage)): ?>
    <div class="alert alert-error" role="alert">
        <p><?= e($errorMessage) ?></p>
    </div>
<?php else: ?>
    <section class="stock-strip" aria-label="Ringkasan status stok barang">
        <a
            href="<?= e($buildListUrl(['status_stok' => '', 'page' => 1])) ?>"
            class="stock-chip<?= $activeFilters['status_stok'] === '' ? ' is-active' : '' ?>"
        >
            <span class="stock-chip-label">Semua Barang</span>
            <span class="stock-chip-count mono-num"><?= e((string) $summary['total_all']) ?></span>
        </a>
        <a
            href="<?= e($buildListUrl(['status_stok' => 'aman', 'page' => 1])) ?>"
            class="stock-chip stock-chip-success<?= $activeFilters['status_stok'] === 'aman' ? ' is-active' : '' ?>"
        >
            <span class="stock-chip-dot dot-success" aria-hidden="true"></span>
            <span class="stock-chip-label">Stok Aman</span>
            <span class="stock-chip-count mono-num"><?= e((string) $summary['aman']) ?></span>
        </a>
        <a
            href="<?= e($buildListUrl(['status_stok' => 'menipis', 'page' => 1])) ?>"
            class="stock-chip stock-chip-warning<?= $activeFilters['status_stok'] === 'menipis' ? ' is-active' : '' ?>"
        >
            <span class="stock-chip-dot dot-warning" aria-hidden="true"></span>
            <span class="stock-chip-label">Stok Menipis</span>
            <span class="stock-chip-count mono-num"><?= e((string) $summary['menipis']) ?></span>
        </a>
        <a
            href="<?= e($buildListUrl(['status_stok' => 'habis', 'page' => 1])) ?>"
            class="stock-chip stock-chip-danger<?= $activeFilters['status_stok'] === 'habis' ? ' is-active' : '' ?>"
        >
            <span class="stock-chip-dot dot-danger" aria-hidden="true"></span>
            <span class="stock-chip-label">Stok Habis</span>
            <span class="stock-chip-count mono-num"><?= e((string) $summary['habis']) ?></span>
        </a>
    </section>

    <section class="panel filter-panel" aria-label="Pencarian dan filter barang">
        <form method="get" action="<?= e(appUrl()) ?>" class="filter-bar">
            <input type="hidden" name="action" value="barang">

            <div class="filter-field filter-search">
                <label for="filter-q" class="sr-only">Cari kode atau nama barang</label>
                <div class="input-with-icon">
                    <svg class="input-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="11" cy="11" r="7"/>
                        <path d="M21 21l-4.35-4.35"/>
                    </svg>
                    <input
                        type="search"
                        id="filter-q"
                        name="q"
                        class="form-input"
                        value="<?= e($activeFilters['q']) ?>"
                        placeholder="Cari kode, nama barang, kategori, atau supplier..."
                    >
                </div>
            </div>

            <div class="filter-field">
                <label for="filter-kategori" class="sr-only">Filter kategori</label>
                <select id="filter-kategori" name="kategori_id" class="form-input">
                    <option value="">Semua Kategori</option>
                    <?php foreach ($categories as $kat): ?>
                        <?php $katId = (string) ($kat['id'] ?? ''); ?>
                        <option value="<?= e($katId) ?>" <?= $activeFilters['kategori_id'] === $katId ? 'selected' : '' ?>>
                            <?= e($kat['nama_kategori'] ?? '') ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="filter-field">
                <label for="filter-supplier" class="sr-only">Filter supplier</label>
                <select id="filter-supplier" name="supplier_id" class="form-input">
                    <option value="">Semua Supplier</option>
                    <?php foreach ($suppliers as $sup): ?>
                        <?php $supId = (string) ($sup['id'] ?? ''); ?>
                        <option value="<?= e($supId) ?>" <?= $activeFilters['supplier_id'] === $supId ? 'selected' : '' ?>>
                            <?= e($sup['nama_supplier'] ?? '') ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="filter-field">
                <label for="filter-status" class="sr-only">Filter status stok</label>
                <select id="filter-status" name="status_stok" class="form-input">
                    <option value="">Semua Status Stok</option>
                    <option value="aman" <?= $activeFilters['status_stok'] === 'aman' ? 'selected' : '' ?>>Stok Aman (&gt; 10)</option>
                    <option value="menipis" <?= $activeFilters['status_stok'] === 'menipis' ? 'selected' : '' ?>>Stok Menipis (1-10)</option>
                    <option value="habis" <?= $activeFilters['status_stok'] === 'habis' ? 'selected' : '' ?>>Stok Habis (0)</option>
                </select>
            </div>

            <div class="filter-field">
                <label for="filter-sort" class="sr-only">Urutkan barang</label>
                <select id="filter-sort" name="sort" class="form-input">
                    <option value="terbaru" <?= $activeFilters['sort'] === 'terbaru' ? 'selected' : '' ?>>Terbaru</option>
                    <option value="terlama" <?= $activeFilters['sort'] === 'terlama' ? 'selected' : '' ?>>Terlama</option>
                    <option value="nama_asc" <?= $activeFilters['sort'] === 'nama_asc' ? 'selected' : '' ?>>Nama (A-Z)</option>
                    <option value="nama_desc" <?= $activeFilters['sort'] === 'nama_desc' ? 'selected' : '' ?>>Nama (Z-A)</option>
                    <option value="stok_asc" <?= $activeFilters['sort'] === 'stok_asc' ? 'selected' : '' ?>>Stok Terendah</option>
                    <option value="stok_desc" <?= $activeFilters['sort'] === 'stok_desc' ? 'selected' : '' ?>>Stok Tertinggi</option>
                    <option value="harga_asc" <?= $activeFilters['sort'] === 'harga_asc' ? 'selected' : '' ?>>Harga Terendah</option>
                    <option value="harga_desc" <?= $activeFilters['sort'] === 'harga_desc' ? 'selected' : '' ?>>Harga Tertinggi</option>
                </select>
            </div>

            <div class="filter-actions">
                <button type="submit" class="btn btn-primary btn-sm">Terapkan</button>
                <?php if ($hasActiveFilter): ?>
                    <a class="btn btn-secondary btn-sm" href="<?= e(appUrl('barang')) ?>">Reset</a>
                <?php endif; ?>
            </div>
        </form>
    </section>

    <?php if ($items === []): ?>
        <section class="panel empty-state" aria-label="Status data barang kosong">
            <div class="empty-icon" aria-hidden="true">
                <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M21 8l-9-5-9 5 9 5 9-5z"/>
                    <path d="M3 8v8l9 5 9-5V8"/>
                    <path d="M12 13v8"/>
                </svg>
            </div>
            <?php if ($hasActiveFilter): ?>
                <h2 class="empty-title">Tidak ada barang yang cocok</h2>
                <p class="empty-desc">Coba ubah kata kunci pencarian atau reset filter untuk melihat seluruh data barang.</p>
                <div class="empty-actions">
                    <a class="btn btn-secondary" href="<?= e(appUrl('barang')) ?>">Reset Semua Filter</a>
                </div>
            <?php else: ?>
                <h2 class="empty-title">Belum ada data barang</h2>
                <p class="empty-desc">Pastikan kategori dan supplier sudah tersedia, lalu tambahkan barang pertama ke inventaris.</p>
                <div class="empty-actions">
                    <a class="btn btn-primary" href="<?= e(appUrl('barang_create')) ?>">Tambah Barang Pertama</a>
                </div>
            <?php endif; ?>
        </section>
    <?php else: ?>
        <section class="panel table-panel" aria-label="Daftar barang inventaris">
            <div class="table-meta-bar">
                <p class="table-meta-text">
                    Menampilkan <strong><?= e((string) count($items)) ?></strong> dari <strong><?= e((string) $pager['total']) ?></strong> barang
                    <?php if ($pager['total_pages'] > 1): ?>
                        (Halaman <?= e((string) $pager['page']) ?> dari <?= e((string) $pager['total_pages']) ?>)
                    <?php endif; ?>
                </p>
            </div>

            <!-- Tampilan Tabel Desktop & Tablet -->
            <div class="table-wrap desktop-table-only">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th scope="col">Barang</th>
                            <th scope="col">Kategori</th>
                            <th scope="col">Supplier</th>
                            <th scope="col" class="col-num">Harga</th>
                            <th scope="col" class="col-num">Harga Jual</th>
                            <th scope="col" class="col-num">Stok</th>
                            <th scope="col">Status</th>
                            <th scope="col" class="col-actions">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($items as $row): ?>
                            <?php
                            $rowId = (int) ($row['id'] ?? 0);
                            $kode = (string) ($row['kode_barang'] ?? '');
                            $nama = (string) ($row['nama_barang'] ?? '');
                            $namaKategori = (string) ($row['nama_kategori'] ?? '');
                            $namaSupplier = (string) ($row['nama_supplier'] ?? '');
                            $stok = (int) ($row['stok'] ?? 0);
                            $harga = $row['harga'] ?? 0;
                            $hargaJual = $row['harga_jual'] ?? 0;
                            $thumbUrl = barangImageUrl(isset($row['gambar']) ? (string) $row['gambar'] : null);
                            $status = stockStatusInfo($stok);
                            ?>
                            <tr>
                                <td>
                                    <div class="item-cell">
                                        <?php if ($thumbUrl !== null): ?>
                                            <img
                                                src="<?= e($thumbUrl) ?>"
                                                alt="Foto <?= e($nama) ?>"
                                                width="48"
                                                height="48"
                                                class="item-thumb"
                                                loading="lazy"
                                            >
                                        <?php else: ?>
                                            <span class="item-thumb-placeholder" aria-hidden="true">
                                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                                                    <rect x="3" y="4" width="18" height="16" rx="2"/>
                                                    <circle cx="8.5" cy="9.5" r="1.5"/>
                                                    <path d="M21 15l-5-5L5 20"/>
                                                </svg>
                                            </span>
                                        <?php endif; ?>
                                        <div class="item-cell-info">
                                            <a class="item-cell-name" href="<?= e(appUrl('barang_detail', ['id' => $rowId])) ?>">
                                                <?= e($nama) ?>
                                            </a>
                                            <span class="item-cell-code mono-num"><?= e($kode) ?></span>
                                        </div>
                                    </div>
                                </td>
                                <td><span class="category-pill"><?= e($namaKategori) ?></span></td>
                                <td class="cell-muted"><?= e($namaSupplier) ?></td>
                                <td class="col-num mono-num"><?= e(formatRupiah($harga)) ?></td>
                                <td class="col-num mono-num"><?= e(formatRupiah($hargaJual)) ?></td>
                                <td class="col-num mono-num cell-strong"><?= e(number_format($stok, 0, ',', '.')) ?></td>
                                <td>
                                    <span class="status-badge <?= e($status['badge_class']) ?>">
                                        <?= e($status['label']) ?>
                                    </span>
                                </td>
                                <td class="col-actions">
                                    <div class="row-actions">
                                        <a class="btn btn-ghost btn-sm" href="<?= e(appUrl('barang_detail', ['id' => $rowId])) ?>">Detail</a>
                                        <a class="btn btn-secondary btn-sm" href="<?= e(appUrl('barang_edit', ['id' => $rowId])) ?>">Ubah</a>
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
                                            <button type="submit" class="btn btn-danger-outline btn-sm">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <!-- Tampilan Kartu Smartphone (<= 768px) -->
            <div class="mobile-card-list" aria-label="Daftar barang tampilan ringkas">
                <?php foreach ($items as $row): ?>
                    <?php
                    $rowId = (int) ($row['id'] ?? 0);
                    $kode = (string) ($row['kode_barang'] ?? '');
                    $nama = (string) ($row['nama_barang'] ?? '');
                    $namaKategori = (string) ($row['nama_kategori'] ?? '');
                    $namaSupplier = (string) ($row['nama_supplier'] ?? '');
                    $stok = (int) ($row['stok'] ?? 0);
                    $harga = $row['harga'] ?? 0;
                    $hargaJual = $row['harga_jual'] ?? 0;
                    $thumbUrl = barangImageUrl(isset($row['gambar']) ? (string) $row['gambar'] : null);
                    $status = stockStatusInfo($stok);
                    ?>
                    <article class="item-mobile-card">
                        <div class="item-mobile-head">
                            <?php if ($thumbUrl !== null): ?>
                                <img
                                    src="<?= e($thumbUrl) ?>"
                                    alt="Foto <?= e($nama) ?>"
                                    width="56"
                                    height="56"
                                    class="item-thumb item-thumb-lg"
                                    loading="lazy"
                                >
                            <?php else: ?>
                                <span class="item-thumb-placeholder item-thumb-lg" aria-hidden="true">
                                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                                        <rect x="3" y="4" width="18" height="16" rx="2"/>
                                        <circle cx="8.5" cy="9.5" r="1.5"/>
                                        <path d="M21 15l-5-5L5 20"/>
                                    </svg>
                                </span>
                            <?php endif; ?>
                            <div class="item-mobile-title-wrap">
                                <div class="item-mobile-top-row">
                                    <span class="item-cell-code mono-num"><?= e($kode) ?></span>
                                    <span class="status-badge <?= e($status['badge_class']) ?>"><?= e($status['label']) ?></span>
                                </div>
                                <a class="item-mobile-name" href="<?= e(appUrl('barang_detail', ['id' => $rowId])) ?>">
                                    <?= e($nama) ?>
                                </a>
                            </div>
                        </div>

                        <dl class="item-mobile-meta">
                            <div>
                                <dt>Kategori</dt>
                                <dd><?= e($namaKategori) ?></dd>
                            </div>
                            <div>
                                <dt>Supplier</dt>
                                <dd><?= e($namaSupplier) ?></dd>
                            </div>
                            <div>
                                <dt>Harga</dt>
                                <dd class="mono-num"><?= e(formatRupiah($harga)) ?></dd>
                            </div>
                            <div>
                                <dt>Harga Jual</dt>
                                <dd class="mono-num"><?= e(formatRupiah($hargaJual)) ?></dd>
                            </div>
                            <div>
                                <dt>Stok</dt>
                                <dd class="mono-num"><?= e(number_format($stok, 0, ',', '.')) ?> unit</dd>
                            </div>
                        </dl>

                        <div class="item-mobile-actions">
                            <a class="btn btn-ghost btn-sm" href="<?= e(appUrl('barang_detail', ['id' => $rowId])) ?>">Detail</a>
                            <a class="btn btn-secondary btn-sm" href="<?= e(appUrl('barang_edit', ['id' => $rowId])) ?>">Ubah</a>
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
                                <button type="submit" class="btn btn-danger-outline btn-sm">Hapus</button>
                            </form>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>

            <?php if ($pager['total_pages'] > 1): ?>
                <nav class="pagination-bar" aria-label="Navigasi halaman barang">
                    <?php if ($pager['page'] > 1): ?>
                        <a class="page-btn" href="<?= e($buildListUrl(['page' => $pager['page'] - 1])) ?>">Sebelumnya</a>
                    <?php else: ?>
                        <span class="page-btn is-disabled" aria-disabled="true">Sebelumnya</span>
                    <?php endif; ?>

                    <div class="page-numbers">
                        <?php
                        $startPage = max(1, $pager['page'] - 2);
                        $endPage = min($pager['total_pages'], $pager['page'] + 2);
                        for ($p = $startPage; $p <= $endPage; $p++):
                        ?>
                            <?php if ($p === $pager['page']): ?>
                                <span class="page-num is-current" aria-current="page"><?= e((string) $p) ?></span>
                            <?php else: ?>
                                <a class="page-num" href="<?= e($buildListUrl(['page' => $p])) ?>"><?= e((string) $p) ?></a>
                            <?php endif; ?>
                        <?php endfor; ?>
                    </div>

                    <?php if ($pager['page'] < $pager['total_pages']): ?>
                        <a class="page-btn" href="<?= e($buildListUrl(['page' => $pager['page'] + 1])) ?>">Berikutnya</a>
                    <?php else: ?>
                        <span class="page-btn is-disabled" aria-disabled="true">Berikutnya</span>
                    <?php endif; ?>
                </nav>
            <?php endif; ?>
        </section>
    <?php endif; ?>
<?php endif; ?>
