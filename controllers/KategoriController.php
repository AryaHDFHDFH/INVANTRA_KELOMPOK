<?php

declare(strict_types=1);

class KategoriController
{
    private Kategori $kategoriModel;

    public function __construct(PDO $db)
    {
        $this->kategoriModel = new Kategori($db);
    }

    public function index(): void
    {
        requireLogin();

        $pageTitle = 'Kategori';
        $activeMenu = 'kategori';
        $breadcrumbs = [
            ['label' => 'Dashboard', 'url' => appUrl('dashboard')],
            ['label' => 'Kategori', 'url' => null],
        ];
        $flash = consumeFlash();
        $errorMessage = null;
        $kategoriList = [];

        try {
            $kategoriList = $this->kategoriModel->getAll();
        } catch (PDOException $e) {
            $errorMessage = translatePdoException($e, 'kategori');
        }

        require __DIR__ . '/../views/layouts/header.php';
        require __DIR__ . '/../views/kategori/list.php';
        require __DIR__ . '/../views/layouts/footer.php';
    }

    public function create(array $errors = [], array $old = []): void
    {
        requireLogin();

        $pageTitle = 'Tambah Kategori';
        $activeMenu = 'kategori';
        $breadcrumbs = [
            ['label' => 'Dashboard', 'url' => appUrl('dashboard')],
            ['label' => 'Kategori', 'url' => appUrl('kategori')],
            ['label' => 'Tambah Kategori', 'url' => null],
        ];
        $flash = consumeFlash();

        $old = array_merge([
            'nama_kategori' => '',
            'deskripsi' => '',
        ], $old);

        require __DIR__ . '/../views/layouts/header.php';
        require __DIR__ . '/../views/kategori/create.php';
        require __DIR__ . '/../views/layouts/footer.php';
    }

    public function store(): void
    {
        requireLogin();
        requirePostWithCsrf('kategori');

        $namaKategori = trim((string) ($_POST['nama_kategori'] ?? ''));
        $deskripsi = trim((string) ($_POST['deskripsi'] ?? ''));

        $errors = $this->validate($namaKategori, $deskripsi);
        $old = [
            'nama_kategori' => $namaKategori,
            'deskripsi' => $deskripsi,
        ];

        if ($errors !== []) {
            $this->create($errors, $old);
            return;
        }

        try {
            $this->kategoriModel->insert([
                'nama_kategori' => $namaKategori,
                'deskripsi' => $deskripsi !== '' ? $deskripsi : null,
            ]);

            setFlash('success', 'Kategori "' . $namaKategori . '" berhasil ditambahkan.');
            redirectTo('kategori');
        } catch (InvalidArgumentException $e) {
            $this->create(['general' => $e->getMessage()], $old);
        } catch (PDOException $e) {
            $this->create(['general' => translatePdoException($e, 'kategori')], $old);
        }
    }

    public function edit(?int $overrideId = null, array $errors = [], ?array $old = null): void
    {
        requireLogin();

        $id = $overrideId ?? filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);
        if (!$id || $id <= 0) {
            setFlash('error', 'ID kategori tidak valid.');
            redirectTo('kategori');
        }

        try {
            $kategori = $this->kategoriModel->getById((int) $id);
        } catch (PDOException $e) {
            setFlash('error', translatePdoException($e, 'kategori'));
            redirectTo('kategori');
        }

        if (!is_array($kategori)) {
            setFlash('error', 'Data kategori tidak ditemukan.');
            redirectTo('kategori');
        }

        $pageTitle = 'Ubah Kategori';
        $activeMenu = 'kategori';
        $breadcrumbs = [
            ['label' => 'Dashboard', 'url' => appUrl('dashboard')],
            ['label' => 'Kategori', 'url' => appUrl('kategori')],
            ['label' => 'Ubah Kategori', 'url' => null],
        ];
        $flash = consumeFlash();

        $formData = $old ?? [
            'nama_kategori' => (string) ($kategori['nama_kategori'] ?? ''),
            'deskripsi' => (string) ($kategori['deskripsi'] ?? ''),
        ];

        require __DIR__ . '/../views/layouts/header.php';
        require __DIR__ . '/../views/kategori/edit.php';
        require __DIR__ . '/../views/layouts/footer.php';
    }

    public function update(): void
    {
        requireLogin();
        requirePostWithCsrf('kategori');

        $id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT);
        if (!$id || $id <= 0) {
            setFlash('error', 'ID kategori tidak valid.');
            redirectTo('kategori');
        }

        $namaKategori = trim((string) ($_POST['nama_kategori'] ?? ''));
        $deskripsi = trim((string) ($_POST['deskripsi'] ?? ''));

        $errors = $this->validate($namaKategori, $deskripsi);
        $old = [
            'nama_kategori' => $namaKategori,
            'deskripsi' => $deskripsi,
        ];

        if ($errors !== []) {
            $this->edit((int) $id, $errors, $old);
            return;
        }

        try {
            $this->kategoriModel->update((int) $id, [
                'nama_kategori' => $namaKategori,
                'deskripsi' => $deskripsi !== '' ? $deskripsi : null,
            ]);

            setFlash('success', 'Kategori "' . $namaKategori . '" berhasil diperbarui.');
            redirectTo('kategori');
        } catch (InvalidArgumentException $e) {
            $this->edit((int) $id, ['general' => $e->getMessage()], $old);
        } catch (PDOException $e) {
            $this->edit((int) $id, ['general' => translatePdoException($e, 'kategori')], $old);
        }
    }

    public function delete(): void
    {
        requireLogin();
        requirePostWithCsrf('kategori');

        $id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT);
        if (!$id || $id <= 0) {
            setFlash('error', 'ID kategori tidak valid.');
            redirectTo('kategori');
        }

        try {
            $deleted = $this->kategoriModel->delete((int) $id);
            if ($deleted) {
                setFlash('success', 'Data kategori berhasil dihapus.');
            } else {
                setFlash('error', 'Data kategori tidak ditemukan atau sudah dihapus.');
            }
        } catch (PDOException $e) {
            setFlash('error', translatePdoException($e, 'kategori'));
        }

        redirectTo('kategori');
    }

    private function validate(string $namaKategori, string $deskripsi): array
    {
        $errors = [];

        if ($namaKategori === '') {
            $errors['nama_kategori'] = 'Nama kategori wajib diisi.';
        } elseif (strLenSafe($namaKategori) > 100) {
            $errors['nama_kategori'] = 'Nama kategori maksimal 100 karakter.';
        }

        if (strLenSafe($deskripsi) > 1000) {
            $errors['deskripsi'] = 'Deskripsi maksimal 1000 karakter.';
        }

        return $errors;
    }
}
