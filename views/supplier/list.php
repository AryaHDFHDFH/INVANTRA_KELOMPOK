<?php
/**
 * View Daftar Supplier (frontend/views/supplier/list.php)
 *
 * Dirender oleh `SupplierController::index()`.
 * Tabel daftar supplier yang ringkas dan mudah dipindai tanpa elemen dekoratif berlebih.
 */

$items = is_array($supplierList ?? null) ? $supplierList : [];
?>
<section class="page-header">
    <div>
        <div class="page-title-row">
            <h1 class="page-title">Supplier</h1>
            <span class="count-pill mono-num"><?= e((string) count($items)) ?></span>
        </div>
        <p class="page-subtitle">Daftar pemasok barang untuk katalog inventaris.</p>
    </div>
    <div class="page-actions">
        <a class="btn btn-primary" href="<?= e(appUrl('supplier_create')) ?>">
            <svg class="btn-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                <path d="M12 5v14M5 12h14"/>
            </svg>
            <span>Tambah Supplier</span>
        </a>
    </div>
</section>

<?php if (!empty($errorMessage)): ?>
    <div class="alert alert-error" role="alert">
        <p><?= e($errorMessage) ?></p>
    </div>
<?php elseif ($items === []): ?>
    <section class="panel empty-state" aria-label="Status data supplier kosong">
        <h2 class="empty-title">Belum ada data supplier</h2>
        <p class="empty-desc">Tambahkan supplier pertama untuk mulai mencatat barang inventaris.</p>
        <div class="empty-actions">
            <a class="btn btn-primary" href="<?= e(appUrl('supplier_create')) ?>">Tambah Supplier</a>
        </div>
    </section>
<?php else: ?>
    <section class="panel table-panel" aria-label="Tabel daftar supplier">
        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th scope="col">Nama Supplier</th>
                        <th scope="col">Telepon</th>
                        <th scope="col">Alamat</th>
                        <th scope="col" class="col-actions">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($items as $row): ?>
                        <?php
                        $rowId = (int) ($row['id'] ?? 0);
                        $rowName = (string) ($row['nama_supplier'] ?? '');
                        $rowPhone = trim((string) ($row['telepon'] ?? ''));
                        $rowAddress = trim((string) ($row['alamat'] ?? ''));
                        ?>
                        <tr>
                            <td class="cell-primary"><?= e($rowName) ?></td>
                            <td class="mono-num"><?= $rowPhone !== '' ? e($rowPhone) : '<span class="cell-muted">-</span>' ?></td>
                            <td class="cell-muted"><?= $rowAddress !== '' ? e($rowAddress) : '-' ?></td>
                            <td class="col-actions">
                                <div class="row-actions">
                                    <a class="btn btn-secondary btn-sm" href="<?= e(appUrl('supplier_edit', ['id' => $rowId])) ?>">
                                        Edit
                                    </a>
                                    <form
                                        method="post"
                                        action="<?= e(appUrl('supplier_delete')) ?>"
                                        class="inline-form"
                                        data-confirm-form
                                        data-confirm-title="Hapus Supplier"
                                        data-confirm-message="Hapus supplier &quot;<?= e($rowName) ?>&quot;? Penghapusan ditolak jika supplier masih dipakai oleh barang."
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
