<?php

declare(strict_types=1);

/**
 * Helper autentikasi, keamanan (XSS, CSRF), flash message, dan URL.
 * Kompatibel untuk PHP 7.4 hingga PHP 8.4+.
 */

function e($value): string
{
    return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function strLenSafe(string $value): int
{
    return function_exists('mb_strlen') ? mb_strlen($value, 'UTF-8') : strlen($value);
}

function appUrl(string $action = '', array $params = []): string
{
    $base = defined('BASE_URL') ? BASE_URL : '';
    $query = [];

    if ($action !== '') {
        $query['action'] = $action;
    }

    foreach ($params as $key => $value) {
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
    return $base . '/assets/' . ltrim($relativePath, '/');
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

    return 'Terjadi gangguan pada basis data. Silakan coba beberapa saat lagi.';
}
