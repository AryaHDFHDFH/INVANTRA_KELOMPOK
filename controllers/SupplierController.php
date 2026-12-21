<?php

declare(strict_types=1);

class SupplierController
{
    private Supplier $supplierModel;

    public function __construct(PDO $db)
    {
        $this->supplierModel = new Supplier($db);
    }

    public function index(): void
    {
        requireLogin();

        $pageTitle = 'Supplier';
        $activeMenu = 'supplier';
        $breadcrumbs = [
            ['label' => 'Dashboard', 'url' => appUrl('dashboard')],
            ['label' => 'Supplier', 'url' => null],
        ];
        $flash = consumeFlash();
        $errorMessage = null;
        $supplierList = [];

        try {
            $supplierList = $this->supplierModel->getAll();
        } catch (PDOException $e) {
            $errorMessage = translatePdoException($e, 'supplier');
        }

        require __DIR__ . '/../views/layouts/header.php';
        require __DIR__ . '/../views/supplier/list.php';
        require __DIR__ . '/../views/layouts/footer.php';
    }

    public function create(array $errors = [], array $old = []): void
    {
        requireLogin();

        $pageTitle = 'Tambah Supplier';
        $activeMenu = 'supplier';
        $breadcrumbs = [
            ['label' => 'Dashboard', 'url' => appUrl('dashboard')],
            ['label' => 'Supplier', 'url' => appUrl('supplier')],
            ['label' => 'Tambah Supplier', 'url' => null],
        ];
        $flash = consumeFlash();

        $old = array_merge([
            'nama_supplier' => '',
            'telepon' => '',
            'alamat' => '',
        ], $old);

        require __DIR__ . '/../views/layouts/header.php';
        require __DIR__ . '/../views/supplier/create.php';
        require __DIR__ . '/../views/layouts/footer.php';
    }

    public function store(): void
    {
        requireLogin();
        requirePostWithCsrf('supplier');

        $namaSupplier = trim((string) ($_POST['nama_supplier'] ?? ''));
        $telepon = trim((string) ($_POST['telepon'] ?? ''));
        $alamat = trim((string) ($_POST['alamat'] ?? ''));

        $errors = $this->validate($namaSupplier, $telepon, $alamat);
        $old = [
            'nama_supplier' => $namaSupplier,
            'telepon' => $telepon,
            'alamat' => $alamat,
        ];

        if ($errors !== []) {
            $this->create($errors, $old);
            return;
        }

        try {
            $this->supplierModel->insert([
                'nama_supplier' => $namaSupplier,
                'telepon' => $telepon !== '' ? $telepon : null,
                'alamat' => $alamat !== '' ? $alamat : null,
            ]);

            setFlash('success', 'Supplier "' . $namaSupplier . '" berhasil ditambahkan.');
            redirectTo('supplier');
        } catch (InvalidArgumentException $e) {
            $this->create(['general' => $e->getMessage()], $old);
        } catch (PDOException $e) {
            $this->create(['general' => translatePdoException($e, 'supplier')], $old);
        }
    }

    public function edit(?int $overrideId = null, array $errors = [], ?array $old = null): void
    {
        requireLogin();

        $id = $overrideId ?? filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);
        if (!$id || $id <= 0) {
            setFlash('error', 'ID supplier tidak valid.');
            redirectTo('supplier');
        }

        try {
            $supplier = $this->supplierModel->getById((int) $id);
        } catch (PDOException $e) {
            setFlash('error', translatePdoException($e, 'supplier'));
            redirectTo('supplier');
        }

        if (!is_array($supplier)) {
            setFlash('error', 'Data supplier tidak ditemukan.');
            redirectTo('supplier');
        }

        $pageTitle = 'Ubah Supplier';
        $activeMenu = 'supplier';
        $breadcrumbs = [
            ['label' => 'Dashboard', 'url' => appUrl('dashboard')],
            ['label' => 'Supplier', 'url' => appUrl('supplier')],
            ['label' => 'Ubah Supplier', 'url' => null],
        ];
        $flash = consumeFlash();

        $formData = $old ?? [
            'nama_supplier' => (string) ($supplier['nama_supplier'] ?? ''),
            'telepon' => (string) ($supplier['telepon'] ?? ''),
            'alamat' => (string) ($supplier['alamat'] ?? ''),
        ];

        require __DIR__ . '/../views/layouts/header.php';
        require __DIR__ . '/../views/supplier/edit.php';
        require __DIR__ . '/../views/layouts/footer.php';
    }

    public function update(): void
    {
        requireLogin();
        requirePostWithCsrf('supplier');

        $id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT);
        if (!$id || $id <= 0) {
            setFlash('error', 'ID supplier tidak valid.');
            redirectTo('supplier');
        }

        $namaSupplier = trim((string) ($_POST['nama_supplier'] ?? ''));
        $telepon = trim((string) ($_POST['telepon'] ?? ''));
        $alamat = trim((string) ($_POST['alamat'] ?? ''));

        $errors = $this->validate($namaSupplier, $telepon, $alamat);
        $old = [
            'nama_supplier' => $namaSupplier,
            'telepon' => $telepon,
            'alamat' => $alamat,
        ];

        if ($errors !== []) {
            $this->edit((int) $id, $errors, $old);
            return;
        }

        try {
            $this->supplierModel->update((int) $id, [
                'nama_supplier' => $namaSupplier,
                'telepon' => $telepon !== '' ? $telepon : null,
                'alamat' => $alamat !== '' ? $alamat : null,
            ]);

            setFlash('success', 'Supplier "' . $namaSupplier . '" berhasil diperbarui.');
            redirectTo('supplier');
        } catch (InvalidArgumentException $e) {
            $this->edit((int) $id, ['general' => $e->getMessage()], $old);
        } catch (PDOException $e) {
            $this->edit((int) $id, ['general' => translatePdoException($e, 'supplier')], $old);
        }
    }

    public function delete(): void
    {
        requireLogin();
        requirePostWithCsrf('supplier');

        $id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT);
        if (!$id || $id <= 0) {
            setFlash('error', 'ID supplier tidak valid.');
            redirectTo('supplier');
        }

        try {
            $deleted = $this->supplierModel->delete((int) $id);
            if ($deleted) {
                setFlash('success', 'Data supplier berhasil dihapus.');
            } else {
                setFlash('error', 'Data supplier tidak ditemukan atau sudah dihapus.');
            }
        } catch (PDOException $e) {
            setFlash('error', translatePdoException($e, 'supplier'));
        }

        redirectTo('supplier');
    }

    private function validate(string $namaSupplier, string $telepon, string $alamat): array
    {
        $errors = [];

        if ($namaSupplier === '') {
            $errors['nama_supplier'] = 'Nama supplier wajib diisi.';
        } elseif (strLenSafe($namaSupplier) > 120) {
            $errors['nama_supplier'] = 'Nama supplier maksimal 120 karakter.';
        }

        if ($telepon !== '' && strLenSafe($telepon) > 25) {
            $errors['telepon'] = 'Nomor telepon maksimal 25 karakter.';
        }

        if (strLenSafe($alamat) > 1000) {
            $errors['alamat'] = 'Alamat maksimal 1000 karakter.';
        }

        return $errors;
    }
}
