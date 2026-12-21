<?php

declare(strict_types=1);

/**
 * Front Controller INVENTRA (frontend/index.php)
 *
 * Titik masuk tunggal (single entry point) untuk seluruh halaman frontend INVENTRA.
 * Alur kerja:
 * 1. Mengonfigurasi cookie sesi aman (HttpOnly, SameSite=Lax, strict mode).
 * 2. Menentukan `BASE_URL` secara dinamis agar kompatibel dengan Laragon / subfolder.
 * 3. Memuat helper, koneksi PDO, 4 Model backend, dan 5 Controller frontend.
 * 4. Memetakan parameter query `?action=...` ke method Controller terkait.
 *
 * Jika ingin menambah halaman/aksi baru, daftarkan `case` baru di blok `switch ($action)`.
 */

$isHttps = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';

ini_set('session.use_strict_mode', '1');
ini_set('session.use_only_cookies', '1');

session_set_cookie_params([
    'lifetime' => 0,
    'path' => '/',
    'domain' => '',
    'secure' => $isHttps,
    'httponly' => true,
    'samesite' => 'Lax',
]);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$scriptDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/index.php'));
define('BASE_URL', rtrim($scriptDir, '/') === '/' ? '' : rtrim($scriptDir, '/'));

require_once __DIR__ . '/helpers/auth.php';

require_once __DIR__ . '/../backend/config/database.php';
require_once __DIR__ . '/../backend/models/User.php';
require_once __DIR__ . '/../backend/models/Kategori.php';
require_once __DIR__ . '/../backend/models/Supplier.php';
require_once __DIR__ . '/../backend/models/Barang.php';

require_once __DIR__ . '/controllers/AuthController.php';
require_once __DIR__ . '/controllers/DashboardController.php';
require_once __DIR__ . '/controllers/KategoriController.php';
require_once __DIR__ . '/controllers/SupplierController.php';
require_once __DIR__ . '/controllers/BarangController.php';

function renderSystemErrorPage(int $statusCode, string $title, string $message): void
{
    if (!headers_sent()) {
        http_response_code($statusCode);
    }
    $backUrl = isLoggedIn() ? appUrl('dashboard') : appUrl('login');
    $backLabel = isLoggedIn() ? 'Kembali ke Dashboard' : 'Kembali ke Halaman Masuk';
    ?>
    <!DOCTYPE html>
    <html lang="id">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title><?= e($title) ?> | INVENTRA</title>
        <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=IBM+Plex+Mono:wght@400;500;600&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap">
        <link rel="stylesheet" href="<?= e(assetUrl('css/style.css')) ?>">
    </head>
    <body class="auth-body">
        <main class="error-shell">
            <section class="auth-card" role="alert">
                <div class="auth-brand">
                    <img src="<?= e(assetUrl('img/logo-inventra.svg')) ?>" alt="" width="36" height="36" class="brand-logo">
                    <div>
                        <p class="auth-brand-name">INVENTRA</p>
                        <p class="auth-brand-sub">Inventory Control</p>
                    </div>
                </div>
                <h1 class="auth-title"><?= e($title) ?></h1>
                <p class="auth-subtitle"><?= e($message) ?></p>
                <div class="form-actions">
                    <a class="btn btn-primary" href="<?= e($backUrl) ?>"><?= e($backLabel) ?></a>
                </div>
            </section>
        </main>
    </body>
    </html>
    <?php
    exit;
}

try {
    $db = Database::getConnection();
} catch (Throwable $e) {
    renderSystemErrorPage(
        503,
        'Koneksi Database Belum Siap',
        'Aplikasi belum dapat terhubung ke database db_INVENTRA. Pastikan konfigurasi koneksi PDO di folder backend sudah benar dan layanan MySQL aktif.'
    );
}

$rawAction = $_GET['action'] ?? '';
$action = is_string($rawAction) ? trim($rawAction) : '';

if ($action === '') {
    redirectTo(isLoggedIn() ? 'dashboard' : 'login');
}

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

try {
    switch ($action) {
        case 'login':
            $controller = new AuthController($db);
            if ($method === 'POST') {
                $controller->login();
            } else {
                $controller->showLoginForm();
            }
            break;

        case 'logout':
            $controller = new AuthController($db);
            $controller->logout();
            break;

        case 'dashboard':
            $controller = new DashboardController($db);
            $controller->index();
            break;

        case 'kategori':
            $controller = new KategoriController($db);
            $controller->index();
            break;

        case 'kategori_create':
            $controller = new KategoriController($db);
            $controller->create();
            break;

        case 'kategori_store':
            $controller = new KategoriController($db);
            $controller->store();
            break;

        case 'kategori_edit':
            $controller = new KategoriController($db);
            $controller->edit();
            break;

        case 'kategori_update':
            $controller = new KategoriController($db);
            $controller->update();
            break;

        case 'kategori_delete':
            $controller = new KategoriController($db);
            $controller->delete();
            break;

        case 'supplier':
            $controller = new SupplierController($db);
            $controller->index();
            break;

        case 'supplier_create':
            $controller = new SupplierController($db);
            $controller->create();
            break;

        case 'supplier_store':
            $controller = new SupplierController($db);
            $controller->store();
            break;

        case 'supplier_edit':
            $controller = new SupplierController($db);
            $controller->edit();
            break;

        case 'supplier_update':
            $controller = new SupplierController($db);
            $controller->update();
            break;

        case 'supplier_delete':
            $controller = new SupplierController($db);
            $controller->delete();
            break;

        case 'barang':
            $controller = new BarangController($db);
            $controller->index();
            break;

        case 'barang_detail':
            $controller = new BarangController($db);
            $controller->detail();
            break;

        case 'barang_create':
            $controller = new BarangController($db);
            $controller->create();
            break;

        case 'barang_store':
            $controller = new BarangController($db);
            $controller->store();
            break;

        case 'barang_edit':
            $controller = new BarangController($db);
            $controller->edit();
            break;

        case 'barang_update':
            $controller = new BarangController($db);
            $controller->update();
            break;

        case 'barang_delete':
            $controller = new BarangController($db);
            $controller->delete();
            break;

        default:
            renderSystemErrorPage(
                404,
                'Halaman Tidak Ditemukan',
                'Tautan yang Anda tuju tidak tersedia di INVENTRA. Periksa kembali alamat atau kembali ke halaman utama.'
            );
    }
} catch (Error $e) {
    renderSystemErrorPage(
        500,
        'Integrasi Backend Belum Lengkap',
        'Method Model yang dibutuhkan untuk halaman ini belum tersedia di folder backend. Pastikan seluruh kontrak Model telah diimplementasikan.'
    );
}
