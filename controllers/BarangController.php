<?php

declare(strict_types=1);

/**
 * Controller Barang (frontend/controllers/BarangController.php)
 *
 * Mengatur seluruh alur CRUD, pencarian, filter, sorting, pagination, detail,
 * dan upload gambar untuk modul Barang.
 */
class BarangController
{
    private Barang $barangModel;
    private Kategori $kategoriModel;
    private Supplier $supplierModel;

    public function __construct(PDO $db)
    {
        $this->barangModel = new Barang($db);
        $this->kategoriModel = new Kategori($db);
        $this->supplierModel = new Supplier($db);
    }

    /**
     * Menampilkan daftar barang dengan dukungan pencarian, filter kategori/supplier/status stok,
     * pengurutan, dan pagination server-side.
     */
    public function index(): void
    {
        requireLogin();

        $pageTitle = 'Barang';
        $activeMenu = 'barang';
        $breadcrumbs = [
            ['label' => 'Dashboard', 'url' => appUrl('dashboard')],
            ['label' => 'Barang', 'url' => null],
        ];
        $flash = consumeFlash();
        $errorMessage = null;

        $allowedStatus = ['', 'aman', 'menipis', 'habis'];
        $rawStatus = trim((string) ($_GET['status_stok'] ?? ''));
        $statusStok = in_array($rawStatus, $allowedStatus, true) ? $rawStatus : '';

        $allowedSorts = ['terbaru', 'terlama', 'nama_asc', 'nama_desc', 'stok_asc', 'stok_desc', 'harga_asc', 'harga_desc'];
        $rawSort = trim((string) ($_GET['sort'] ?? 'terbaru'));
        $sort = in_array($rawSort, $allowedSorts, true) ? $rawSort : 'terbaru';

        $kategoriId = filter_var($_GET['kategori_id'] ?? null, FILTER_VALIDATE_INT);
        $supplierId = filter_var($_GET['supplier_id'] ?? null, FILTER_VALIDATE_INT);
        $page = filter_var($_GET['page'] ?? 1, FILTER_VALIDATE_INT);

        $filters = [
            'q' => trim((string) ($_GET['q'] ?? '')),
            'kategori_id' => ($kategoriId !== false && $kategoriId > 0) ? (string) $kategoriId : '',
            'supplier_id' => ($supplierId !== false && $supplierId > 0) ? (string) $supplierId : '',
            'status_stok' => $statusStok,
            'sort' => $sort,
        ];

        $currentPage = ($page !== false && $page > 0) ? (int) $page : 1;
        $perPage = 10;

        $barangList = [];
        $kategoriList = [];
        $supplierList = [];
        $hasGambarColumn = true;
        $pagination = [
            'total' => 0,
            'page' => 1,
            'per_page' => $perPage,
            'total_pages' => 1,
        ];
        $stockSummary = [
            'total_all' => 0,
            'aman' => 0,
            'menipis' => 0,
            'habis' => 0,
        ];

        try {
            $hasGambarColumn = $this->barangModel->hasGambarColumn();
            $kategoriList = $this->kategoriModel->getAll();
            $supplierList = $this->supplierModel->getAll();
            $result = $this->barangModel->searchPaginated($filters, $currentPage, $perPage);

            $barangList = $result['items'];
            $stockSummary = $result['summary'];
            $pagination = [
                'total' => $result['total'],
                'page' => $result['page'],
                'per_page' => $result['per_page'],
                'total_pages' => $result['total_pages'],
            ];
        } catch (PDOException $e) {
            $errorMessage = translatePdoException($e, 'barang');
        }

        require __DIR__ . '/../views/layouts/header.php';
        require __DIR__ . '/../views/barang/list.php';
        require __DIR__ . '/../views/layouts/footer.php';
    }

    /**
     * Menampilkan halaman detail lengkap satu item barang.
     */
    public function detail(): void
    {
        requireLogin();

        $id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);
        if (!$id || $id <= 0) {
            setFlash('error', 'ID barang tidak valid.');
            redirectTo('barang');
        }

        try {
            $barang = $this->barangModel->getById((int) $id);
        } catch (PDOException $e) {
            setFlash('error', translatePdoException($e, 'barang'));
            redirectTo('barang');
        }

        if (!is_array($barang)) {
            setFlash('error', 'Data barang tidak ditemukan.');
            redirectTo('barang');
        }

        $pageTitle = 'Detail Barang';
        $activeMenu = 'barang';
        $breadcrumbs = [
            ['label' => 'Dashboard', 'url' => appUrl('dashboard')],
            ['label' => 'Barang', 'url' => appUrl('barang')],
            ['label' => (string) ($barang['nama_barang'] ?? 'Detail Barang'), 'url' => null],
        ];
        $flash = consumeFlash();

        require __DIR__ . '/../views/layouts/header.php';
        require __DIR__ . '/../views/barang/detail.php';
        require __DIR__ . '/../views/layouts/footer.php';
    }

    /**
     * Menampilkan form tambah barang baru beserta dropdown kategori & supplier.
     */
    public function create(array $errors = [], array $old = []): void
    {
        requireLogin();

        $pageTitle = 'Tambah Barang';
        $activeMenu = 'barang';
        $breadcrumbs = [
            ['label' => 'Dashboard', 'url' => appUrl('dashboard')],
            ['label' => 'Barang', 'url' => appUrl('barang')],
            ['label' => 'Tambah Barang', 'url' => null],
        ];
        $flash = consumeFlash();
        $kategoriList = [];
        $supplierList = [];
        $hasGambarColumn = true;

        try {
            $hasGambarColumn = $this->barangModel->hasGambarColumn();
            $kategoriList = $this->kategoriModel->getAll();
            $supplierList = $this->supplierModel->getAll();
        } catch (PDOException $e) {
            $errors['general'] = translatePdoException($e, 'barang');
        }

        $old = array_merge([
            'kode_barang' => '',
            'nama_barang' => '',
            'kategori_id' => '',
            'supplier_id' => '',
            'stok' => '0',
            'harga' => '0',
            'harga_jual' => '0',
        ], $old);

        require __DIR__ . '/../views/layouts/header.php';
        require __DIR__ . '/../views/barang/create.php';
        require __DIR__ . '/../views/layouts/footer.php';
    }

    /**
     * Memvalidasi input form, memproses upload gambar (jika ada), dan menyimpan barang baru.
     */
    public function store(): void
    {
        requireLogin();
        requirePostWithCsrf('barang');

        $raw = [
            'kode_barang' => trim((string) ($_POST['kode_barang'] ?? '')),
            'nama_barang' => trim((string) ($_POST['nama_barang'] ?? '')),
            'kategori_id' => trim((string) ($_POST['kategori_id'] ?? '')),
            'supplier_id' => trim((string) ($_POST['supplier_id'] ?? '')),
            'stok' => trim((string) ($_POST['stok'] ?? '')),
            'harga' => trim((string) ($_POST['harga'] ?? '')),
            'harga_jual' => trim((string) ($_POST['harga_jual'] ?? '')),
        ];

        $errors = $this->validate($raw);
        if ($errors !== []) {
            $this->create($errors, $raw);
            return;
        }

        $upload = handleBarangImageUpload($_FILES['gambar'] ?? null);
        if ($upload['error'] !== null) {
            $this->create(['gambar' => $upload['error']], $raw);
            return;
        }

        $uploadedFilename = $upload['filename'];

        try {
            $payload = [
                'kode_barang' => $raw['kode_barang'],
                'nama_barang' => $raw['nama_barang'],
                'kategori_id' => (int) $raw['kategori_id'],
                'supplier_id' => (int) $raw['supplier_id'],
                'stok' => (int) $raw['stok'],
                'harga' => (float) $raw['harga'],
                'harga_jual' => (float) $raw['harga_jual'],
                'gambar' => $uploadedFilename,
            ];

            $this->barangModel->insert($payload);

            setFlash('success', 'Barang "' . $raw['nama_barang'] . '" berhasil ditambahkan.');
            redirectTo('barang');
        } catch (InvalidArgumentException $e) {
            deleteBarangImageFile($uploadedFilename);
            $this->create(['general' => $e->getMessage()], $raw);
        } catch (PDOException $e) {
            deleteBarangImageFile($uploadedFilename);
            $this->create(['general' => translatePdoException($e, 'barang')], $raw);
        }
    }

    /**
     * Menampilkan form edit barang beserta gambar lama yang tersimpan.
     */
    public function edit(?int $overrideId = null, array $errors = [], ?array $old = null): void
    {
        requireLogin();

        $id = $overrideId ?? filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);
        if (!$id || $id <= 0) {
            setFlash('error', 'ID barang tidak valid.');
            redirectTo('barang');
        }

        $hasGambarColumn = true;

        try {
            $hasGambarColumn = $this->barangModel->hasGambarColumn();
            $barang = $this->barangModel->getById((int) $id);
            $kategoriList = $this->kategoriModel->getAll();
            $supplierList = $this->supplierModel->getAll();
        } catch (PDOException $e) {
            setFlash('error', translatePdoException($e, 'barang'));
            redirectTo('barang');
        }

        if (!is_array($barang)) {
            setFlash('error', 'Data barang tidak ditemukan.');
            redirectTo('barang');
        }

        $pageTitle = 'Ubah Barang';
        $activeMenu = 'barang';
        $breadcrumbs = [
            ['label' => 'Dashboard', 'url' => appUrl('dashboard')],
            ['label' => 'Barang', 'url' => appUrl('barang')],
            ['label' => 'Ubah Barang', 'url' => null],
        ];
        $flash = consumeFlash();

        $formData = $old ?? [
            'kode_barang' => (string) ($barang['kode_barang'] ?? ''),
            'nama_barang' => (string) ($barang['nama_barang'] ?? ''),
            'kategori_id' => (string) ($barang['kategori_id'] ?? ''),
            'supplier_id' => (string) ($barang['supplier_id'] ?? ''),
            'stok' => (string) ($barang['stok'] ?? '0'),
            'harga' => (string) ($barang['harga'] ?? '0'),
            'harga_jual' => (string) ($barang['harga_jual'] ?? '0'),
        ];

        require __DIR__ . '/../views/layouts/header.php';
        require __DIR__ . '/../views/barang/edit.php';
        require __DIR__ . '/../views/layouts/footer.php';
    }

    /**
     * Memperbarui data barang. Gambar lama tetap dipertahankan apabila pengguna
     * tidak mengunggah gambar baru dan tidak mencentang opsi hapus gambar.
     */
    public function update(): void
    {
        requireLogin();
        requirePostWithCsrf('barang');

        $id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT);
        if (!$id || $id <= 0) {
            setFlash('error', 'ID barang tidak valid.');
            redirectTo('barang');
        }

        try {
            $existing = $this->barangModel->getById((int) $id);
        } catch (PDOException $e) {
            setFlash('error', translatePdoException($e, 'barang'));
            redirectTo('barang');
        }

        if (!is_array($existing)) {
            setFlash('error', 'Data barang tidak ditemukan.');
            redirectTo('barang');
        }

        $raw = [
            'kode_barang' => trim((string) ($_POST['kode_barang'] ?? '')),
            'nama_barang' => trim((string) ($_POST['nama_barang'] ?? '')),
            'kategori_id' => trim((string) ($_POST['kategori_id'] ?? '')),
            'supplier_id' => trim((string) ($_POST['supplier_id'] ?? '')),
            'stok' => trim((string) ($_POST['stok'] ?? '')),
            'harga' => trim((string) ($_POST['harga'] ?? '')),
            'harga_jual' => trim((string) ($_POST['harga_jual'] ?? '')),
        ];

        $errors = $this->validate($raw);
        if ($errors !== []) {
            $this->edit((int) $id, $errors, $raw);
            return;
        }

        $oldImage = isset($existing['gambar']) && is_string($existing['gambar']) ? $existing['gambar'] : null;
        $removeImage = (($_POST['hapus_gambar'] ?? '') === '1');

        $upload = handleBarangImageUpload($_FILES['gambar'] ?? null);
        if ($upload['error'] !== null) {
            $this->edit((int) $id, ['gambar' => $upload['error']], $raw);
            return;
        }

        $newImage = $upload['filename'];
        $finalImage = $oldImage;
        if ($newImage !== null) {
            $finalImage = $newImage;
        } elseif ($removeImage) {
            $finalImage = null;
        }

        try {
            $payload = [
                'kode_barang' => $raw['kode_barang'],
                'nama_barang' => $raw['nama_barang'],
                'kategori_id' => (int) $raw['kategori_id'],
                'supplier_id' => (int) $raw['supplier_id'],
                'stok' => (int) $raw['stok'],
                'harga' => (float) $raw['harga'],
                'harga_jual' => (float) $raw['harga_jual'],
                'gambar' => $finalImage,
            ];

            $this->barangModel->update((int) $id, $payload);

            if ($oldImage !== null && $oldImage !== $finalImage) {
                deleteBarangImageFile($oldImage);
            }

            setFlash('success', 'Barang "' . $raw['nama_barang'] . '" berhasil diperbarui.');
            redirectTo('barang');
        } catch (InvalidArgumentException $e) {
            deleteBarangImageFile($newImage);
            $this->edit((int) $id, ['general' => $e->getMessage()], $raw);
        } catch (PDOException $e) {
            deleteBarangImageFile($newImage);
            $this->edit((int) $id, ['general' => translatePdoException($e, 'barang')], $raw);
        }
    }

    /**
     * Menghapus data barang via POST + CSRF beserta file gambarnya dari server.
     */
    public function delete(): void
    {
        requireLogin();
        requirePostWithCsrf('barang');

        $id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT);
        if (!$id || $id <= 0) {
            setFlash('error', 'ID barang tidak valid.');
            redirectTo('barang');
        }

        try {
            $existing = $this->barangModel->getById((int) $id);
            $oldImage = is_array($existing) && isset($existing['gambar']) && is_string($existing['gambar'])
                ? $existing['gambar']
                : null;

            $deleted = $this->barangModel->delete((int) $id);
            if ($deleted) {
                deleteBarangImageFile($oldImage);
                setFlash('success', 'Data barang berhasil dihapus.');
            } else {
                setFlash('error', 'Data barang tidak ditemukan atau sudah dihapus.');
            }
        } catch (PDOException $e) {
            setFlash('error', translatePdoException($e, 'barang'));
        }

        redirectTo('barang');
    }

    /**
     * Validasi server-side untuk seluruh field teks dan numerik modul Barang.
     */
    private function validate(array $raw): array
    {
        $errors = [];

        if ($raw['kode_barang'] === '') {
            $errors['kode_barang'] = 'Kode barang wajib diisi.';
        } elseif (strLenSafe($raw['kode_barang']) > 30) {
            $errors['kode_barang'] = 'Kode barang maksimal 30 karakter.';
        }

        if ($raw['nama_barang'] === '') {
            $errors['nama_barang'] = 'Nama barang wajib diisi.';
        } elseif (strLenSafe($raw['nama_barang']) > 150) {
            $errors['nama_barang'] = 'Nama barang maksimal 150 karakter.';
        }

        if (filter_var($raw['kategori_id'], FILTER_VALIDATE_INT) === false || (int) $raw['kategori_id'] <= 0) {
            $errors['kategori_id'] = 'Pilih kategori yang valid.';
        }

        if (filter_var($raw['supplier_id'], FILTER_VALIDATE_INT) === false || (int) $raw['supplier_id'] <= 0) {
            $errors['supplier_id'] = 'Pilih supplier yang valid.';
        }

        if (filter_var($raw['stok'], FILTER_VALIDATE_INT) === false || (int) $raw['stok'] < 0) {
            $errors['stok'] = 'Stok harus berupa bilangan bulat 0 atau lebih.';
        }

        if (!is_numeric($raw['harga']) || (float) $raw['harga'] < 0) {
            $errors['harga'] = 'Harga satuan/jual harus berupa angka 0 atau lebih.';
        }
        if (!is_numeric($raw['harga_jual']) || (float) $raw['harga_jual'] < 0) {
            $errors['harga_jual'] = 'Harga jual harus berupa angka 0 atau lebih.';
        }

        return $errors;
    }
}
