<?php

declare(strict_types=1);

/**
 * Helper Utama Frontend INVENTRA (frontend/helpers/auth.php)
 *
 * Menyediakan fungsi utilitas terpusat yang dimuat oleh `frontend/index.php`
 * dan digunakan di seluruh Controller dan View:
 * 1. Keamanan output XSS (`e()`) dan CSRF (`csrfToken()`, `csrfField()`, `requirePostWithCsrf()`).
 * 2. Manajemen sesi login (`isLoggedIn()`, `currentUser()`, `requireLogin()`).
 * 3. Routing URL & aset (`appUrl()`, `assetUrl()`, `redirectTo()`).
 * 4. Format tampilan (`formatRupiah()`, `formatTanggalIndo()`, `stockStatusInfo()`).
 * 5. Upload & pembersihan gambar barang yang aman (`handleBarangImageUpload()`, `deleteBarangImageFile()`).
 * 6. Penerjemah error PDO (`translatePdoException()`).
 */

function e($value): string
{
    return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function strLenSafe(string $value): int
{
    return function_exists('mb_strlen') ? mb_strlen($value, 'UTF-8') : strlen($value);
}

function userInitials(string $name): string
{
    $clean = trim($name);
    if ($clean === '') {
        return 'IN';
    }

    $parts = preg_split('/\s+/', $clean);
    if (!is_array($parts) || $parts === []) {
        return 'IN';
    }

    $first = strtoupper(substr($parts[0], 0, 1));
    $second = isset($parts[1]) ? strtoupper(substr($parts[1], 0, 1)) : strtoupper(substr($parts[0], 1, 1));

    return $first . ($second !== '' ? $second : '');
}

function appUrl(string $action = '', array $params = []): string
{
    $base = defined('BASE_URL') ? BASE_URL : '';
    $query = [];

    if ($action !== '') {
        $query['action'] = $action;
    }

    foreach ($params as $key => $value) {
        if ($value === null || $value === '') {
            continue;
        }
        $query[$key] = $value;
    }

    $path = $base . '/index.php';
    if ($query === []) {
        return $path;
    }

    return $path . '?' . http_build_query($query);
}

function assetUrl(string $relativePath): string
{
    $base = defined('BASE_URL') ? BASE_URL : '';
    $clean = ltrim($relativePath, '/');
    $url = $base . '/assets/' . $clean;
    $localFile = __DIR__ . '/../assets/' . $clean;
    if (is_file($localFile)) {
        $mtime = @filemtime($localFile);
        if ($mtime !== false) {
            $url .= '?v=' . $mtime;
        }
    }
    return $url;
}

function redirectTo(string $action, array $params = []): void
{
    header('Location: ' . appUrl($action, $params));
    exit;
}

function isLoggedIn(): bool
{
    return isset($_SESSION['user']) && is_array($_SESSION['user']) && isset($_SESSION['user']['id']);
}

function currentUser(): ?array
{
    return isLoggedIn() ? $_SESSION['user'] : null;
}

function requireLogin(): void
{
    if (!isLoggedIn()) {
        setFlash('error', 'Silakan masuk terlebih dahulu untuk mengakses halaman tersebut.');
        redirectTo('login');
    }
}

function csrfToken(): string
{
    if (empty($_SESSION['csrf_token']) || !is_string($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

function csrfField(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(csrfToken()) . '">';
}

function verifyCsrfToken(?string $token): bool
{
    if (!is_string($token) || $token === '' || empty($_SESSION['csrf_token']) || !is_string($_SESSION['csrf_token'])) {
        return false;
    }

    return hash_equals($_SESSION['csrf_token'], $token);
}

function requirePostWithCsrf(string $fallbackAction): void
{
    if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
        setFlash('error', 'Metode permintaan tidak diizinkan untuk aksi tersebut.');
        redirectTo($fallbackAction);
    }

    $token = $_POST['csrf_token'] ?? null;
    if (!verifyCsrfToken(is_string($token) ? $token : null)) {
        setFlash('error', 'Sesi formulir tidak valid atau kedaluwarsa. Silakan ulangi aksi Anda.');
        redirectTo($fallbackAction);
    }
}

function setFlash(string $type, string $message): void
{
    $_SESSION['flash'] = [
        'type' => $type,
        'message' => $message,
    ];
}

function consumeFlash(): ?array
{
    if (!isset($_SESSION['flash']) || !is_array($_SESSION['flash'])) {
        return null;
    }

    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);

    return $flash;
}

function formatRupiah($amount): string
{
    $numeric = is_numeric($amount) ? (float) $amount : 0.0;
    return 'Rp ' . number_format($numeric, 0, ',', '.');
}

/**
 * Memformat timestamp database (`YYYY-MM-DD HH:MM:SS`) menjadi format lokal yang mudah dibaca.
 */
function formatTanggalIndo(?string $datetime): string
{
    if (!is_string($datetime) || trim($datetime) === '') {
        return '-';
    }

    $ts = strtotime($datetime);
    if ($ts === false) {
        return $datetime;
    }

    $months = [
        1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr',
        5 => 'Mei', 6 => 'Jun', 7 => 'Jul', 8 => 'Agu',
        9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des',
    ];
    $monthNum = (int) date('n', $ts);
    $monthName = $months[$monthNum] ?? date('M', $ts);

    return date('d', $ts) . ' ' . $monthName . ' ' . date('Y, H:i', $ts);
}

/**
 * Menentukan status ketersediaan stok berdasarkan jumlah stok aktual:
 * - 0         : Stok Habis
 * - 1 s.d. 10 : Stok Menipis
 * - > 10      : Stok Aman
 *
 * @return array{key: string, label: string, badge_class: string, hint: string}
 */
function stockStatusInfo(int $stok): array
{
    if ($stok <= 0) {
        return [
            'key' => 'habis',
            'label' => 'Stok Habis',
            'badge_class' => 'badge-danger',
            'hint' => 'Perlu pengadaan ulang segera.',
        ];
    }

    if ($stok <= 10) {
        return [
            'key' => 'menipis',
            'label' => 'Stok Menipis',
            'badge_class' => 'badge-warning',
            'hint' => 'Stok tersisa 10 unit atau kurang.',
        ];
    }

    return [
        'key' => 'aman',
        'label' => 'Stok Aman',
        'badge_class' => 'badge-success',
        'hint' => 'Ketersediaan stok mencukupi.',
    ];
}

/**
 * Direktori penyimpanan gambar barang pada filesystem server.
 */
function barangUploadDir(): string
{
    return __DIR__ . '/../uploads/barang';
}

function isValidBarangImageName(?string $filename): bool
{
    if (!is_string($filename) || $filename === '') {
        return false;
    }

    return (bool) preg_match('/^[a-zA-Z0-9_-]+\.(jpg|jpeg|png|webp)$/', $filename);
}

/**
 * Menghasilkan URL publik gambar barang hanya jika nama file valid dan file benar-benar ada.
 */
function barangImageUrl(?string $filename): ?string
{
    if (!isValidBarangImageName($filename)) {
        return null;
    }

    $filePath = barangUploadDir() . DIRECTORY_SEPARATOR . $filename;
    if (!is_file($filePath)) {
        return null;
    }

    $base = defined('BASE_URL') ? BASE_URL : '';
    return $base . '/uploads/barang/' . rawurlencode((string) $filename);
}

/**
 * Memproses unggahan gambar barang dengan validasi ganda (finfo + getimagesize),
 * allowlist format (JPG, JPEG, PNG, WebP), batas 2 MB, dan penamaan acak aman.
 *
 * @return array{filename: ?string, error: ?string}
 */
function handleBarangImageUpload(?array $file): array
{
    if (!is_array($file) || !isset($file['error']) || (int) $file['error'] === UPLOAD_ERR_NO_FILE) {
        return ['filename' => null, 'error' => null];
    }

    $errorCode = (int) $file['error'];
    if ($errorCode !== UPLOAD_ERR_OK) {
        if ($errorCode === UPLOAD_ERR_INI_SIZE || $errorCode === UPLOAD_ERR_FORM_SIZE) {
            return ['filename' => null, 'error' => 'Ukuran file gambar melebihi batas maksimal 2 MB.'];
        }
        if ($errorCode === UPLOAD_ERR_PARTIAL) {
            return ['filename' => null, 'error' => 'Unggahan gambar terputus sebelum selesai. Silakan coba lagi.'];
        }
        return ['filename' => null, 'error' => 'Proses unggah gambar gagal pada server. Silakan coba lagi.'];
    }

    $tmpPath = (string) ($file['tmp_name'] ?? '');
    if ($tmpPath === '' || !is_uploaded_file($tmpPath)) {
        return ['filename' => null, 'error' => 'File unggahan tidak valid.'];
    }

    $maxBytes = 2 * 1024 * 1024;
    $size = (int) ($file['size'] ?? 0);
    if ($size <= 0 || $size > $maxBytes) {
        return ['filename' => null, 'error' => 'Ukuran gambar maksimal 2 MB dan tidak boleh kosong.'];
    }

    $mimeType = '';
    if (function_exists('finfo_open')) {
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        if ($finfo !== false) {
            $detected = finfo_file($finfo, $tmpPath);
            finfo_close($finfo);
            if (is_string($detected)) {
                $mimeType = $detected;
            }
        }
    }

    $imageInfo = @getimagesize($tmpPath);
    if (!is_array($imageInfo) || empty($imageInfo['mime'])) {
        return ['filename' => null, 'error' => 'File yang diunggah bukan gambar valid.'];
    }

    $imageMime = (string) $imageInfo['mime'];
    if ($mimeType === '') {
        $mimeType = $imageMime;
    }

    $allowedMimes = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
    ];

    if (!isset($allowedMimes[$mimeType]) || !isset($allowedMimes[$imageMime]) || $allowedMimes[$mimeType] !== $allowedMimes[$imageMime]) {
        return ['filename' => null, 'error' => 'Format gambar tidak didukung. Gunakan JPG, JPEG, PNG, atau WebP.'];
    }

    $uploadDir = barangUploadDir();
    if (!is_dir($uploadDir) && !@mkdir($uploadDir, 0755, true)) {
        return ['filename' => null, 'error' => 'Direktori penyimpanan gambar tidak dapat dibuat.'];
    }

    $extension = $allowedMimes[$mimeType];
    $newFilename = 'brg_' . date('YmdHis') . '_' . bin2hex(random_bytes(8)) . '.' . $extension;
    $destination = $uploadDir . DIRECTORY_SEPARATOR . $newFilename;

    if (!move_uploaded_file($tmpPath, $destination)) {
        return ['filename' => null, 'error' => 'Gagal menyimpan file gambar ke server. Periksa izin folder uploads/barang.'];
    }

    return ['filename' => $newFilename, 'error' => null];
}

/**
 * Menghapus file gambar barang lama secara aman dengan validasi realpath containment.
 */
function deleteBarangImageFile(?string $filename): void
{
    if (!isValidBarangImageName($filename)) {
        return;
    }

    $baseDir = realpath(barangUploadDir());
    if ($baseDir === false) {
        return;
    }

    $targetPath = realpath($baseDir . DIRECTORY_SEPARATOR . $filename);
    if ($targetPath === false) {
        return;
    }

    if (strpos($targetPath, $baseDir . DIRECTORY_SEPARATOR) !== 0) {
        return;
    }

    if (is_file($targetPath)) {
        @unlink($targetPath);
    }
}

/**
 * Menerjemahkan PDOException menjadi pesan ramah pengguna tanpa membocorkan kredensial database.
 */
function translatePdoException(PDOException $e, string $context = 'general'): string
{
    $sqlState = (string) ($e->errorInfo[0] ?? $e->getCode());
    $driverCode = (int) ($e->errorInfo[1] ?? 0);

    if ($sqlState === '23000') {
        if ($driverCode === 1062) {
            if ($context === 'kategori') {
                return 'Nama kategori sudah terdaftar. Gunakan nama kategori lain.';
            }
            if ($context === 'barang') {
                return 'Kode barang sudah digunakan. Gunakan kode barang yang berbeda.';
            }
            return 'Data unik yang Anda masukkan sudah terdaftar.';
        }

        if ($driverCode === 1451) {
            if ($context === 'kategori') {
                return 'Kategori tidak dapat dihapus karena masih digunakan oleh data barang. Ubah atau hapus barang terkait terlebih dahulu.';
            }
            if ($context === 'supplier') {
                return 'Supplier tidak dapat dihapus karena masih digunakan oleh data barang. Ubah atau hapus barang terkait terlebih dahulu.';
            }
            return 'Data tidak dapat dihapus karena masih memiliki relasi dengan data lain.';
        }

        if ($driverCode === 1452) {
            return 'Kategori atau supplier yang dipilih tidak ditemukan. Muat ulang halaman dan coba lagi.';
        }
    }

    if ($sqlState === '42S22' || $driverCode === 1054) {
        return 'Struktur kolom tabel basis data belum sinkron. Jalankan pembaruan skema SQL terbaru (backend/database/db_INVENTRA.sql).';
    }

    if ($sqlState === '42S02' || $driverCode === 1146) {
        return 'Tabel basis data belum ditemukan. Pastikan file backend/database/db_INVENTRA.sql sudah diimpor ke db_INVENTRA.';
    }

    return 'Terjadi gangguan pada basis data. Silakan coba beberapa saat lagi.';
}
