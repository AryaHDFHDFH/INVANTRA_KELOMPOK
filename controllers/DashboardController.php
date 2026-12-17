<?php

declare(strict_types=1);

class DashboardController
{
    private Kategori $kategoriModel;
    private Supplier $supplierModel;
    private Barang $barangModel;

    public function __construct(PDO $db)
    {
        $this->kategoriModel = new Kategori($db);
        $this->supplierModel = new Supplier($db);
        $this->barangModel = new Barang($db);
    }

    public function index(): void
    {
        requireLogin();

        $pageTitle = 'Dashboard';
        $activeMenu = 'dashboard';
        $flash = consumeFlash();
        $errorMessage = null;

        $totalKategori = 0;
        $totalSupplier = 0;
        $totalBarang = 0;

        try {
            $totalKategori = count($this->kategoriModel->getAll());
            $totalSupplier = count($this->supplierModel->getAll());
            $totalBarang = count($this->barangModel->getAll());
        } catch (PDOException $e) {
            $errorMessage = translatePdoException($e);
        }

        require __DIR__ . '/../views/layouts/header.php';
        require __DIR__ . '/../views/dashboard/index.php';
        require __DIR__ . '/../views/layouts/footer.php';
    }
}
