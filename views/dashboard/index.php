<?php
/**
 * View Dashboard Inventaris (frontend/views/dashboard/index.php)
 *
 * Dirender oleh `DashboardController::index()`.
 * Tema: NORDIC PAPER & BOTANICAL SLATE.
 * Menampilkan Hero Editorial, KPI Grid 3 kartu (Total Jenis Barang, Total Kategori,
 * Total Supplier), Ringkasan Status Stok (Aman, Menipis, Kosong), Komposisi Kesehatan Stok,
 * Distribusi Kategori Teratas, serta 5 Barang Terbaru.
 * Seluruh statistik bersumber 100% dari data aktual database.
 */

$activeUser = currentUser();
$displayName = is_array($activeUser) && !empty($activeUser['nama_lengkap'])
    ? (string) $activeUser['nama_lengkap']
    : 'Administrator';

$metrics = is_array($dashboardMetrics ?? null) ? $dashboardMetrics : [];
$countBarang = isset($totalBarang) ? (int) $totalBarang : (int) ($metrics['total_jenis_barang'] ?? 0);
$countKategori = isset($totalKategori) ? (int) $totalKategori : 0;
$countSupplier = isset($totalSupplier) ? (int) $totalSupplier : 0;

$stats = is_array($stockStats ?? null) ? $stockStats : ['aman' => 0, 'menipis' => 0, 'habis' => 0];
$catBreakdown = is_array($categoryBreakdown ?? null) ? $categoryBreakdown : [];
$latestItems = is_array($recentBarang ?? null) ? $recentBarang : [];
$allEmpty = ($countBarang === 0 && $countKategori === 0 && $countSupplier === 0);

$pctAman = $countBarang > 0 ? round(($stats['aman'] / $countBarang) * 100, 1) : 0;
$pctMenipis = $countBarang > 0 ? round(($stats['menipis'] / $countBarang) * 100, 1) : 0;
$pctHabis = $countBarang > 0 ? round(($stats['habis'] / $countBarang) * 100, 1) : 0;
?>

<!-- Editorial Welcome Banner -->
<section class="hero-banner" aria-labelledby="welcome-heading">
    <div class="hero-copy">
        <span class="hero-kicker">Ikhtisar Inventaris Aktual</span>
        <h1 class="hero-title" id="welcome-heading">Selamat datang, <?= e($displayName) ?></h1>
        <p class="hero-desc">
            Pantau jumlah jenis barang, kategori, pemasok, serta kondisi stok aman, menipis, maupun kosong secara terpusat.
        </p>
        <div class="hero-actions">
            <a class="btn btn-accent" href="<?= e(appUrl('barang_create')) ?>">
                <svg class="btn-icon" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" aria-hidden="true">
                    <path d="M12 5v14M5 12h14"/>
                </svg>
                <span>Tambah Barang</span>
            </a>
            <a class="btn btn-secondary" href="<?= e(appUrl('barang')) ?>">Buka Katalog Barang</a>
        </div>
    </div>
</section>

<?php if (!empty($errorMessage)): ?>
    <div class="alert alert-error" role="alert">
        <p><?= e($errorMessage) ?></p>
    </div>
<?php endif; ?>

<!-- Core KPI Grid -->
<section class="kpi-grid" aria-label="Ringkasan metrik utama inventaris">
    <article class="kpi-card kpi-span-5 kpi-accent-pine">
        <div class="kpi-card-head">
            <span class="kpi-label">Total Jenis Barang</span>
            <a class="kpi-link" href="<?= e(appUrl('barang')) ?>">Kelola</a>
        </div>
        <p class="kpi-value"><?= e(number_format($countBarang, 0, ',', '.')) ?></p>
        <p class="kpi-meta">Jumlah SKU / jenis item terdaftar di database</p>
    </article>

    <article class="kpi-card kpi-span-3 kpi-accent-terracotta">
        <div class="kpi-card-head">
            <span class="kpi-label">Total Kategori</span>
            <a class="kpi-link" href="<?= e(appUrl('kategori')) ?>">Lihat</a>
        </div>
        <p class="kpi-value"><?= e(number_format($countKategori, 0, ',', '.')) ?></p>
        <p class="kpi-meta">Klasifikasi aktif</p>
    </article>

    <article class="kpi-card kpi-span-4 kpi-accent-slate">
        <div class="kpi-card-head">
            <span class="kpi-label">Total Supplier</span>
            <a class="kpi-link" href="<?= e(appUrl('supplier')) ?>">Lihat</a>
        </div>
        <p class="kpi-value"><?= e(number_format($countSupplier, 0, ',', '.')) ?></p>
        <p class="kpi-meta">Pemasok terdaftar</p>
    </article>
</section>

<!-- Dedicated Stock Status Strip (Aman, Menipis, Kosong) -->
<section class="stock-alert-grid" aria-label="Status ketersediaan stok">
    <a class="stock-alert-card is-aman" href="<?= e(appUrl('barang', ['status_stok' => 'aman'])) ?>">
        <div>
            <p class="stock-alert-title">Stok Aman</p>
            <p class="stock-alert-sub">Lebih dari 10 unit tersedia</p>
        </div>
        <span class="stock-alert-num"><?= e(number_format((int) $stats['aman'], 0, ',', '.')) ?></span>
    </a>

    <a class="stock-alert-card is-menipis" href="<?= e(appUrl('barang', ['status_stok' => 'menipis'])) ?>">
        <div>
            <p class="stock-alert-title">Barang Stok Menipis</p>
            <p class="stock-alert-sub">Tersisa 1&ndash;10 unit, perlu perhatian</p>
        </div>
        <span class="stock-alert-num"><?= e(number_format((int) $stats['menipis'], 0, ',', '.')) ?></span>
    </a>

    <a class="stock-alert-card is-habis" href="<?= e(appUrl('barang', ['status_stok' => 'habis'])) ?>">
        <div>
            <p class="stock-alert-title">Barang Stok Kosong</p>
            <p class="stock-alert-sub">0 unit, segera lakukan pengadaan</p>
        </div>
        <span class="stock-alert-num"><?= e(number_format((int) $stats['habis'], 0, ',', '.')) ?></span>
    </a>
</section>

<?php if ($allEmpty && empty($errorMessage)): ?>
    <section class="panel onboarding-panel" aria-labelledby="setup-guide-heading">
        <h2 class="section-title" id="setup-guide-heading">Mulai Menyiapkan Data INVENTRA</h2>
        <p class="section-desc">
            Basis data inventaris masih kosong. Lengkapi data master secara berurutan agar relasi barang berjalan optimal:
        </p>
        <ol class="step-list">
            <li>Tambahkan minimal satu <a class="inline-link" href="<?= e(appUrl('kategori_create')) ?>">Kategori</a>.</li>
            <li>Tambahkan minimal satu <a class="inline-link" href="<?= e(appUrl('supplier_create')) ?>">Supplier</a>.</li>
            <li>Catat barang pertama melalui <a class="inline-link" href="<?= e(appUrl('barang_create')) ?>">Tambah Barang</a>.</li>
        </ol>
    </section>
<?php else: ?>
    <section class="insights-grid" aria-label="Visualisasi data inventaris aktual">
        <article class="panel insight-card" aria-labelledby="stock-health-heading">
            <div class="insight-head">
                <div>
                    <h2 class="section-title" id="stock-health-heading">Komposisi Kesehatan Stok</h2>
                    <p class="section-desc">Persentase ketersediaan stok dari seluruh jenis barang terdaftar.</p>
                </div>
                <a class="btn btn-secondary btn-sm" href="<?= e(appUrl('barang', ['status_stok' => 'menipis'])) ?>">Filter Menipis</a>
            </div>

            <?php if ($countBarang === 0): ?>
                <p class="insight-empty">Belum ada data barang untuk dihitung distribusinya.</p>
            <?php else: ?>
                <div class="health-bar" role="img" aria-label="Stok aman <?= e((string) $pctAman) ?> persen, menipis <?= e((string) $pctMenipis) ?> persen, kosong <?= e((string) $pctHabis) ?> persen">
                    <?php if ($pctAman > 0): ?>
                        <span class="health-seg seg-success" style="width: <?= e((string) $pctAman) ?>%"></span>
                    <?php endif; ?>
                    <?php if ($pctMenipis > 0): ?>
                        <span class="health-seg seg-warning" style="width: <?= e((string) $pctMenipis) ?>%"></span>
                    <?php endif; ?>
                    <?php if ($pctHabis > 0): ?>
                        <span class="health-seg seg-danger" style="width: <?= e((string) $pctHabis) ?>%"></span>
                    <?php endif; ?>
                </div>

                <div class="health-legend">
                    <a class="health-legend-item" href="<?= e(appUrl('barang', ['status_stok' => 'aman'])) ?>">
                        <span class="stock-chip-dot dot-success" aria-hidden="true"></span>
                        <span class="health-legend-label">Stok Aman (&gt; 10 unit)</span>
                        <span class="health-legend-val mono-num"><?= e((string) $stats['aman']) ?> item (<?= e((string) $pctAman) ?>%)</span>
                    </a>
                    <a class="health-legend-item" href="<?= e(appUrl('barang', ['status_stok' => 'menipis'])) ?>">
                        <span class="stock-chip-dot dot-warning" aria-hidden="true"></span>
                        <span class="health-legend-label">Stok Menipis (1&ndash;10 unit)</span>
                        <span class="health-legend-val mono-num"><?= e((string) $stats['menipis']) ?> item (<?= e((string) $pctMenipis) ?>%)</span>
                    </a>
                    <a class="health-legend-item" href="<?= e(appUrl('barang', ['status_stok' => 'habis'])) ?>">
                        <span class="stock-chip-dot dot-danger" aria-hidden="true"></span>
                        <span class="health-legend-label">Stok Kosong (0 unit)</span>
                        <span class="health-legend-val mono-num"><?= e((string) $stats['habis']) ?> item (<?= e((string) $pctHabis) ?>%)</span>
                    </a>
                </div>
            <?php endif; ?>
        </article>

        <article class="panel insight-card" aria-labelledby="cat-dist-heading">
            <div class="insight-head">
                <div>
                    <h2 class="section-title" id="cat-dist-heading">Distribusi Kategori Teratas</h2>
                    <p class="section-desc">Jumlah jenis item per kategori aktif.</p>
                </div>
                <a class="btn btn-secondary btn-sm" href="<?= e(appUrl('kategori')) ?>">Semua</a>
            </div>

            <?php if ($catBreakdown === []): ?>
                <p class="insight-empty">Belum ada distribusi kategori yang dapat ditampilkan.</p>
            <?php else: ?>
                <ul class="cat-bar-list">
                    <?php foreach ($catBreakdown as $cat): ?>
                        <?php $catPct = $countBarang > 0 ? round(($cat['jumlah'] / $countBarang) * 100, 1) : 0; ?>
                        <li class="cat-bar-item">
                            <div class="cat-bar-meta">
                                <span class="cat-bar-name"><?= e($cat['nama']) ?></span>
                                <span class="cat-bar-count mono-num"><?= e((string) $cat['jumlah']) ?> item</span>
                            </div>
                            <div class="cat-bar-track" aria-hidden="true">
                                <div class="cat-bar-fill" style="width: <?= e((string) $catPct) ?>%"></div>
                            </div>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </article>
    </section>

    <?php if ($latestItems !== []): ?>
        <section class="panel section-panel" aria-labelledby="recent-barang-heading">
            <div class="section-panel-head">
                <div>
                    <h2 class="section-title" id="recent-barang-heading">Aktivitas Barang Terbaru</h2>
                    <p class="section-desc">Lima entri barang terakhir yang tercatat di database inventaris.</p>
                </div>
                <a class="btn btn-secondary btn-sm" href="<?= e(appUrl('barang')) ?>">Lihat Semua Barang</a>
            </div>

            <div class="table-wrap">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th scope="col">Barang</th>
                            <th scope="col">Kategori</th>
                            <th scope="col">Supplier</th>
                            <th scope="col" class="col-num">Harga Satuan</th>
                            <th scope="col" class="col-num">Harga Jual</th>
                            <th scope="col" class="col-num">Stok</th>
                            <th scope="col">Status</th>
                            <th scope="col" class="col-actions">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($latestItems as $row): ?>
                            <?php
                            $rowId = (int) ($row['id'] ?? 0);
                            $thumbUrl = barangImageUrl(isset($row['gambar']) ? (string) $row['gambar'] : null);
                            $nama = (string) ($row['nama_barang'] ?? '');
                            $kode = (string) ($row['kode_barang'] ?? '');
                            $stok = (int) ($row['stok'] ?? 0);
                            $status = stockStatusInfo($stok);
                            ?>
                            <tr>
                                <td>
                                    <div class="item-cell">
                                        <?php if ($thumbUrl !== null): ?>
                                            <img
                                                src="<?= e($thumbUrl) ?>"
                                                alt="Foto <?= e($nama) ?>"
                                                width="46"
                                                height="46"
                                                class="item-thumb"
                                                loading="lazy"
                                            >
                                        <?php else: ?>
                                            <span class="item-thumb-placeholder" aria-hidden="true">
                                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                                    <rect x="3" y="4" width="18" height="16" rx="2"/>
                                                    <circle cx="8.5" cy="9.5" r="1.5"/>
                                                    <path d="M21 15l-5-5L5 20"/>
                                                </svg>
                                            </span>
                                        <?php endif; ?>
                                        <div class="item-cell-info">
                                            <a class="item-cell-name" href="<?= e(appUrl('barang_detail', ['id' => $rowId])) ?>"><?= e($nama) ?></a>
                                            <span class="item-cell-code mono-num"><?= e($kode) ?></span>
                                        </div>
                                    </div>
                                </td>
                                <td><span class="category-pill"><?= e($row['nama_kategori'] ?? '') ?></span></td>
                                <td class="cell-muted"><?= e($row['nama_supplier'] ?? '') ?></td>
                                <td class="col-num mono-num"><?= e(formatRupiah($row['harga'] ?? 0)) ?></td>
                                <td class="col-num mono-num"><?= e(formatRupiah($row['harga_jual'] ?? 0)) ?></td>
                                <td class="col-num mono-num cell-strong"><?= e(number_format($stok, 0, ',', '.')) ?></td>
                                <td><span class="status-badge <?= e($status['badge_class']) ?>"><?= e($status['label']) ?></span></td>
                                <td class="col-actions">
                                    <div class="row-actions">
                                        <a class="btn btn-ghost btn-sm" href="<?= e(appUrl('barang_detail', ['id' => $rowId])) ?>">Detail</a>
                                        <a class="btn btn-secondary btn-sm" href="<?= e(appUrl('barang_edit', ['id' => $rowId])) ?>">Ubah</a>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </section>
    <?php endif; ?>
<?php endif; ?>
