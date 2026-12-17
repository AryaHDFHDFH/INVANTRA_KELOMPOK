<?php
$items = is_array($barangList ?? null) ? $barangList : [];
?>
<section class="page-header">
    <div>
        <h1 class="page-title">Daftar Barang</h1>
        <p class="page-subtitle">Catatan stok barang lengkap beserta kategori dan supplier terkait.</p>
    </div>
    <div class="page-actions">
        <a class="btn btn-primary" href="<?= e(appUrl('barang_create')) ?>">Tambah Barang</a>
    </div>
</section>

<?php if (!empty($errorMessage)): ?>
    <div class="alert alert-error" role="alert">
        <p><?= e($errorMessage) ?></p>
    </div>
<?php elseif ($items === []): ?>
    <section class="panel empty-state" aria-label="Status data barang kosong">
        <h2 class="empty-title">Belum ada data barang</h2>
        <p class="empty-desc">Pastikan kategori dan supplier sudah tersedia, lalu tambahkan barang pertama ke inventaris.</p>
        <a class="btn btn-primary" href="<?= e(appUrl('barang_create')) ?>">Tambah Barang Pertama</a>
    </section>
<?php else: ?>
    <section class="panel table-panel" aria-label="Tabel daftar barang">
        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th scope="col">Kode</th>
                        <th scope="col">Nama Barang</th>
                        <th scope="col">Kategori</th>
                        <th scope="col">Supplier</th>
                        <th scope="col" class="col-num">Stok</th>
                        <th scope="col" class="col-num">Harga</th>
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
                        ?>
                        <tr>
                            <td class="mono-num cell-code"><?= e($kode) ?></td>
                            <td class="cell-primary"><?= e($nama) ?></td>
                            <td><?= e($namaKategori) ?></td>
                            <td><?= e($namaSupplier) ?></td>
                            <td class="col-num mono-num"><?= e((string) $stok) ?></td>
                            <td class="col-num mono-num"><?= e(formatRupiah($harga)) ?></td>
                            <td class="col-actions">
                                <div class="row-actions">
                                    <a class="btn btn-secondary btn-sm" href="<?= e(appUrl('barang_edit', ['id' => $rowId])) ?>">
                                        Ubah
                                    </a>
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
    </section>
<?php endif; ?>
