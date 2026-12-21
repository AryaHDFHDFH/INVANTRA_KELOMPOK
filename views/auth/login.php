<?php
/**
 * View Halaman Login (frontend/views/auth/login.php)
 *
 * Dirender oleh `AuthController::showLoginForm()`.
 * Tema: NORDIC PAPER & BOTANICAL SLATE.
 * Tata letak kartu login terpusat yang ringkas, modern, dan familiar
 * tanpa ilustrasi dekoratif berlebih, dilengkapi toggle password & CSRF.
 */

$currentTitle = isset($pageTitle) && is_string($pageTitle) ? $pageTitle : 'Masuk';
$currentFlash = $flash ?? null;
$loginError = $error ?? null;
$usernameValue = isset($oldUsername) && is_string($oldUsername) ? $oldUsername : '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($currentTitle) ?> | INVENTRA</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=IBM+Plex+Mono:wght@400;500;600&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap">
    <link rel="stylesheet" href="<?= e(assetUrl('css/style.css')) ?>">
</head>
<body class="auth-body">
    <main class="auth-shell">
        <div class="auth-brand-top">
            <img
                src="<?= e(assetUrl('img/logo-inventra.svg')) ?>"
                alt=""
                width="40"
                height="40"
                class="brand-logo"
            >
            <span class="auth-brand-wordmark">INVENTRA</span>
        </div>

        <section class="auth-card" aria-labelledby="login-heading">
            <header class="auth-header">
                <h1 class="auth-title" id="login-heading">Masuk ke akun Anda</h1>
                <p class="auth-subtitle">Masukkan username dan password untuk mengakses dashboard inventaris.</p>
            </header>

            <?php if (is_array($currentFlash) && !empty($currentFlash['message'])): ?>
                <div
                    class="alert <?= ($currentFlash['type'] ?? '') === 'error' ? 'alert-error' : 'alert-success' ?>"
                    role="<?= ($currentFlash['type'] ?? '') === 'error' ? 'alert' : 'status' ?>"
                >
                    <p><?= e($currentFlash['message']) ?></p>
                </div>
            <?php endif; ?>

            <?php if (is_string($loginError) && $loginError !== ''): ?>
                <div class="alert alert-error" role="alert">
                    <p><?= e($loginError) ?></p>
                </div>
            <?php endif; ?>

            <form method="post" action="<?= e(appUrl('login')) ?>" class="stack-form" data-loading-form novalidate>
                <?= csrfField() ?>

                <div class="form-field">
                    <label for="username" class="form-label">Username</label>
                    <input
                        type="text"
                        id="username"
                        name="username"
                        class="form-input"
                        value="<?= e($usernameValue) ?>"
                        placeholder="Masukkan username"
                        autocomplete="username"
                        required
                        autofocus
                    >
                </div>

                <div class="form-field">
                    <label for="password" class="form-label">Password</label>
                    <div class="password-wrap">
                        <input
                            type="password"
                            id="password"
                            name="password"
                            class="form-input"
                            placeholder="Masukkan password"
                            autocomplete="current-password"
                            required
                        >
                        <button
                            type="button"
                            class="password-toggle"
                            data-toggle-password="password"
                            aria-label="Tampilkan password"
                            aria-pressed="false"
                            title="Tampilkan password"
                        >
                            <svg data-eye-open width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                                <circle cx="12" cy="12" r="3"/>
                            </svg>
                            <svg data-eye-closed width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" hidden>
                                <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94"/>
                                <path d="M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19"/>
                                <path d="M14.12 14.12a3 3 0 1 1-4.24-4.24"/>
                                <line x1="1" y1="1" x2="23" y2="23"/>
                            </svg>
                        </button>
                    </div>
                </div>

                <div class="form-actions auth-submit-row">
                    <button type="submit" class="btn btn-primary btn-full auth-submit-btn" data-loading-text="Memeriksa akun...">
                        Masuk
                    </button>
                </div>
            </form>
        </section>

        <p class="auth-footer-note">INVENTRA &middot; Sistem Manajemen Inventaris</p>
    </main>

    <script src="<?= e(assetUrl('js/script.js')) ?>" defer></script>
</body>
</html>
