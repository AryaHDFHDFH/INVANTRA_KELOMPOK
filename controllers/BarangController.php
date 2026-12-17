<?php

declare(strict_types=1);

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

    public function index(): void
    {
        requireLogin();

        $pageTitle = 'Barang';
        $activeMenu = 'barang';
        $flash = consumeFlash();
        $errorMessage = null;
        $barangList = [];

        try {
            $barangList = $this->barangModel->getAll();
        } catch (PDOException $e) {
            $errorMessage = translatePdoException($e, 'barang');
        }

        require __DIR__ . '/../views/layouts/header.php';
        require __DIR__ . '/../views/barang/list.php';
        require __DIR__ . '/../views/layouts/footer.php';
    }

    public function create(array $errors = [], array $old = []): void
    {
        requireLogin();

        $pageTitle = 'Tambah Barang';
        $activeMenu = 'barang';
        $flash = consumeFlash();
        $kategoriList = [];
        $supplierList = [];

        try {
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
        ], $old);

        require __DIR__ . '/../views/layouts/header.php';
        require __DIR__ . '/../views/barang/create.php';
        require __DIR__ . '/../views/layouts/footer.php';
    }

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
        ];

        $errors = $this->validate($raw);
        if ($errors !== []) {
            $this->create($errors, $raw);
            return;
        }

        try {
            $this->barangModel->insert([
                'kode_barang' => $raw['kode_barang'],
                'nama_barang' => $raw['nama_barang'],
                'kategori_id' => (int) $raw['kategori_id'],
                'supplier_id' => (int) $raw['supplier_id'],
                'stok' => (int) $raw['stok'],
                'harga' => (float) $raw['harga'],
            ]);

            setFlash('success', 'Barang "' . $raw['nama_barang'] . '" berhasil ditambahkan.');
            redirectTo('barang');
        } catch (InvalidArgumentException $e) {
            $this->create(['general' => $e->getMessage()], $raw);
        } catch (PDOException $e) {
            $this->create(['general' => translatePdoException($e, 'barang')], $raw);
        }
    }

    public function edit(?int $overrideId = null, array $errors = [], ?array $old = null): void
    {
        requireLogin();

        $id = $overrideId ?? filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);
        if (!$id || $id <= 0) {
            setFlash('error', 'ID barang tidak valid.');
            redirectTo('barang');
        }

        try {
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
        $flash = consumeFlash();

        $formData = $old ?? [
            'kode_barang' => (string) ($barang['kode_barang'] ?? ''),
            'nama_barang' => (string) ($barang['nama_barang'] ?? ''),
            'kategori_id' => (string) ($barang['kategori_id'] ?? ''),
            'supplier_id' => (string) ($barang['supplier_id'] ?? ''),
            'stok' => (string) ($barang['stok'] ?? '0'),
            'harga' => (string) ($barang['harga'] ?? '0'),
        ];

        require __DIR__ . '/../views/layouts/header.php';
        require __DIR__ . '/../views/barang/edit.php';
        require __DIR__ . '/../views/layouts/footer.php';
    }

    public function update(): void
    {
        requireLogin();
        requirePostWithCsrf('barang');

        $id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT);
        if (!$id || $id <= 0) {
            setFlash('error', 'ID barang tidak valid.');
            redirectTo('barang');
        }

        $raw = [
            'kode_barang' => trim((string) ($_POST['kode_barang'] ?? '')),
            'nama_barang' => trim((string) ($_POST['nama_barang'] ?? '')),
            'kategori_id' => trim((string) ($_POST['kategori_id'] ?? '')),
            'supplier_id' => trim((string) ($_POST['supplier_id'] ?? '')),
            'stok' => trim((string) ($_POST['stok'] ?? '')),
            'harga' => trim((string) ($_POST['harga'] ?? '')),
        ];

        $errors = $this->validate($raw);
        if ($errors !== []) {
            $this->edit((int) $id, $errors, $raw);
            return;
        }

        try {
            $this->barangModel->update((int) $id, [
                'kode_barang' => $raw['kode_barang'],
                'nama_barang' => $raw['nama_barang'],
                'kategori_id' => (int) $raw['kategori_id'],
                'supplier_id' => (int) $raw['supplier_id'],
                'stok' => (int) $raw['stok'],
                'harga' => (float) $raw['harga'],
            ]);

            setFlash('success', 'Barang "' . $raw['nama_barang'] . '" berhasil diperbarui.');
            redirectTo('barang');
        } catch (InvalidArgumentException $e) {
            $this->edit((int) $id, ['general' => $e->getMessage()], $raw);
        } catch (PDOException $e) {
            $this->edit((int) $id, ['general' => translatePdoException($e, 'barang')], $raw);
        }
    }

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
            $deleted = $this->barangModel->delete((int) $id);
            if ($deleted) {
                setFlash('success', 'Data barang berhasil dihapus.');
            } else {
                setFlash('error', 'Data barang tidak ditemukan atau sudah dihapus.');
            }
        } catch (PDOException $e) {
            setFlash('error', translatePdoException($e, 'barang'));
        }

        redirectTo('barang');
    }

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
            $errors['harga'] = 'Harga harus berupa angka 0 atau lebih.';
        }

        return $errors;
    }
}
