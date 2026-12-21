<?php

declare(strict_types=1);

/**
 * Controller Dashboard (frontend/controllers/DashboardController.php)
 *
 * Mengambil seluruh metrik aktual inventaris langsung dari query agregasi database
 * (tanpa angka fiktif dan tanpa memakai harga jual untuk valuasi persediaan):
 * - Total jenis barang, total unit gudang (stok fisik), total kategori, total supplier.
 * - Distribusi kesehatan stok (Stok Aman > 10, Stok Menipis 1..10, Stok Kosong = 0).
 * - Distribusi item & unit per kategori (maks. 5 kategori terbanyak) dan 5 barang terbaru.
 */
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
        $breadcrumbs = [
            ['label' => 'INVENTRA', 'url' => appUrl('dashboard')],
            ['label' => 'Dashboard', 'url' => null],
        ];
        $flash = consumeFlash();
        $errorMessage = null;

        $totalKategori = 0;
        $totalSupplier = 0;
        $totalBarang = 0;
        $totalStok = 0;
        $totalNilaiInventaris = null;
        $dashboardMetrics = [
            'total_jenis_barang' => 0,
            'total_unit_gudang' => 0,
            'stok_aman' => 0,
            'stok_menipis' => 0,
            'stok_habis' => 0,
            'items_with_stock' => 0,
            'total_nilai_inventaris' => null,
            'nilai_status' => 'empty',
            'metode_penilaian' => 'tidak_tersedia',
        ];
        $stockStats = [
            'aman' => 0,
            'menipis' => 0,
            'habis' => 0,
        ];
        $categoryBreakdown = [];
        $recentBarang = [];

        try {
            $totalKategori = $this->kategoriModel->countAll();
            $totalSupplier = $this->supplierModel->countAll();
            $dashboardMetrics = $this->barangModel->getDashboardMetrics(10);

            $totalBarang = (int) $dashboardMetrics['total_jenis_barang'];
            $totalStok = (int) $dashboardMetrics['total_unit_gudang'];
            $totalNilaiInventaris = $dashboardMetrics['total_nilai_inventaris'];
            $stockStats = [
                'aman' => (int) $dashboardMetrics['stok_aman'],
                'menipis' => (int) $dashboardMetrics['stok_menipis'],
                'habis' => (int) $dashboardMetrics['stok_habis'],
            ];

            $categoryBreakdown = $this->barangModel->getCategoryBreakdown(5);
            $recentBarang = $this->barangModel->getRecent(5);
        } catch (PDOException $e) {
            $errorMessage = translatePdoException($e);
        }

        require __DIR__ . '/../views/layouts/header.php';
        require __DIR__ . '/../views/dashboard/index.php';
        require __DIR__ . '/../views/layouts/footer.php';
    }
}
