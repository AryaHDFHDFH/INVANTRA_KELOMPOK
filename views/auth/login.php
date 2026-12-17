<?php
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
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=IBM+Plex+Mono:wght@400;500;600&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap">
    <link rel="stylesheet" href="<?= e(assetUrl('css/style.css')) ?>">
</head>
<body class="auth-body">
    <main class="auth-shell">
        <section class="auth-card" aria-labelledby="login-heading">
            <div class="auth-header">
                <p class="brand-wordmark">INVENTRA</p>
                <h1 class="auth-title" id="login-heading">Masuk ke Inventaris</h1>
                <p class="auth-subtitle">Gunakan akun staf yang terdaftar untuk mengelola kategori, supplier, dan stok barang.</p>
            </div>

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
                    <input
                        type="password"
                        id="password"
                        name="password"
                        class="form-input"
                        placeholder="Masukkan password"
                        autocomplete="current-password"
                        required
                    >
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary btn-full" data-loading-text="Memeriksa akun...">
                        Masuk ke Inventaris
                    </button>
                </div>
            </form>
        </section>
    </main>

    <script src="<?= e(assetUrl('js/script.js')) ?>" defer></script>
</body>
</html>
