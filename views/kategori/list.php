<?php
/**
 * View Daftar Kategori (frontend/views/kategori/list.php)
 *
 * Dirender oleh `KategoriController::index()`.
 * Menggunakan komponen tabel, meta bar, dan empty state yang konsisten dengan modul Barang.
 */

$items = is_array($kategoriList ?? null) ? $kategoriList : [];
?>
<section class="page-header">
    <div>
        <h1 class="page-title">Daftar Kategori</h1>
        <p class="page-subtitle">Kelompok klasifikasi yang digunakan untuk mengatur dan memfilter katalog barang.</p>
    </div>
    <div class="page-actions">
        <a class="btn btn-primary" href="<?= e(appUrl('kategori_create')) ?>">
            <svg class="btn-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                <path d="M12 5v14M5 12h14"/>
            </svg>
            <span>Tambah Kategori</span>
        </a>
    </div>
</section>

<?php if (!empty($errorMessage)): ?>
    <div class="alert alert-error" role="alert">
        <p><?= e($errorMessage) ?></p>
    </div>
<?php elseif ($items === []): ?>
    <section class="panel empty-state" aria-label="Status data kategori kosong">
        <div class="empty-icon" aria-hidden="true">
            <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                <path d="M4 6h16M4 12h16M4 18h10"/>
            </svg>
        </div>
        <h2 class="empty-title">Belum ada data kategori</h2>
        <p class="empty-desc">Tambahkan kategori pertama agar Anda dapat mengelompokkan barang saat pencatatan stok.</p>
        <div class="empty-actions">
            <a class="btn btn-primary" href="<?= e(appUrl('kategori_create')) ?>">Tambah Kategori Pertama</a>
        </div>
    </section>
<?php else: ?>
    <section class="panel table-panel" aria-label="Tabel daftar kategori">
        <div class="table-meta-bar">
            <p class="table-meta-text">Total <strong><?= e((string) count($items)) ?></strong> kategori terdaftar</p>
        </div>
        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th scope="col">Nama Kategori</th>
                        <th scope="col">Deskripsi</th>
                        <th scope="col" class="col-actions">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($items as $row): ?>
                        <?php
                        $rowId = (int) ($row['id'] ?? 0);
                        $rowName = (string) ($row['nama_kategori'] ?? '');
                        $rowDesc = trim((string) ($row['deskripsi'] ?? ''));
                        ?>
                        <tr>
                            <td class="cell-primary"><span class="category-pill"><?= e($rowName) ?></span></td>
                            <td class="cell-muted"><?= $rowDesc !== '' ? e($rowDesc) : 'Tidak ada deskripsi' ?></td>
                            <td class="col-actions">
                                <div class="row-actions">
                                    <a class="btn btn-secondary btn-sm" href="<?= e(appUrl('kategori_edit', ['id' => $rowId])) ?>">
                                        Ubah
                                    </a>
                                    <form
                                        method="post"
                                        action="<?= e(appUrl('kategori_delete')) ?>"
                                        class="inline-form"
                                        data-confirm-form
                                        data-confirm-title="Hapus Kategori"
                                        data-confirm-message="Hapus kategori &quot;<?= e($rowName) ?>&quot;? Penghapusan akan ditolak jika kategori masih dipakai oleh barang."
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
    </section>
<?php endif; ?>
