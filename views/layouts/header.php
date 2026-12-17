<?php
$user = currentUser();
$currentTitle = isset($pageTitle) && is_string($pageTitle) ? $pageTitle : 'INVENTRA';
$currentMenu = isset($activeMenu) && is_string($activeMenu) ? $activeMenu : '';
$currentFlash = $flash ?? null;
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
<body class="app-body">
    <a class="skip-link" href="#main-content">Langsung ke konten utama</a>

    <header class="mobile-topbar">
        <button
            type="button"
            class="menu-toggle"
            id="sidebar-open-btn"
            aria-controls="app-sidebar"
            aria-expanded="false"
            aria-label="Buka menu navigasi"
        >
            <span class="menu-toggle-bars" aria-hidden="true"></span>
            <span>Menu</span>
        </button>
        <a class="mobile-brand" href="<?= e(appUrl('dashboard')) ?>">INVENTRA</a>
    </header>

    <div class="sidebar-backdrop" id="sidebar-backdrop" hidden></div>

    <div class="app-layout">
        <aside class="sidebar" id="app-sidebar" aria-label="Navigasi utama">
            <div class="sidebar-header">
                <a class="sidebar-brand" href="<?= e(appUrl('dashboard')) ?>">INVENTRA</a>
                <button
                    type="button"
                    class="sidebar-close"
                    id="sidebar-close-btn"
                    aria-label="Tutup menu navigasi"
                >
                    Tutup
                </button>
            </div>

            <nav class="sidebar-nav" aria-label="Menu aplikasi">
                <div class="nav-group">
                    <p class="nav-group-label">Utama</p>
                    <ul class="nav-list">
                        <li>
                            <a
                                class="nav-link<?= $currentMenu === 'dashboard' ? ' is-active' : '' ?>"
                                href="<?= e(appUrl('dashboard')) ?>"
                                <?= $currentMenu === 'dashboard' ? 'aria-current="page"' : '' ?>
                            >
                                Dashboard
                            </a>
                        </li>
                    </ul>
                </div>

                <div class="nav-group">
                    <p class="nav-group-label">Master Data</p>
                    <ul class="nav-list">
                        <li>
                            <a
                                class="nav-link<?= $currentMenu === 'barang' ? ' is-active' : '' ?>"
                                href="<?= e(appUrl('barang')) ?>"
                                <?= $currentMenu === 'barang' ? 'aria-current="page"' : '' ?>
                            >
                                Barang
                            </a>
                        </li>
                        <li>
                            <a
                                class="nav-link<?= $currentMenu === 'kategori' ? ' is-active' : '' ?>"
                                href="<?= e(appUrl('kategori')) ?>"
                                <?= $currentMenu === 'kategori' ? 'aria-current="page"' : '' ?>
                            >
                                Kategori
                            </a>
                        </li>
                        <li>
                            <a
                                class="nav-link<?= $currentMenu === 'supplier' ? ' is-active' : '' ?>"
                                href="<?= e(appUrl('supplier')) ?>"
                                <?= $currentMenu === 'supplier' ? 'aria-current="page"' : '' ?>
                            >
                                Supplier
                            </a>
                        </li>
                    </ul>
                </div>
            </nav>

            <div class="sidebar-footer">
                <?php if ($user !== null): ?>
                    <div class="user-summary">
                        <p class="user-name"><?= e($user['nama_lengkap'] ?? '') ?></p>
                        <p class="user-handle">@<?= e($user['username'] ?? '') ?></p>
                    </div>
                <?php endif; ?>
                <form method="post" action="<?= e(appUrl('logout')) ?>" class="logout-form" data-loading-form>
                    <?= csrfField() ?>
                    <button type="submit" class="btn btn-sidebar-logout" data-loading-text="Keluar...">
                        Keluar
                    </button>
                </form>
            </div>
        </aside>

        <div class="main-column">
            <main class="main-content" id="main-content" tabindex="-1">
                <?php if (is_array($currentFlash) && !empty($currentFlash['message'])): ?>
                    <div
                        class="alert <?= ($currentFlash['type'] ?? '') === 'error' ? 'alert-error' : 'alert-success' ?>"
                        role="<?= ($currentFlash['type'] ?? '') === 'error' ? 'alert' : 'status' ?>"
                    >
                        <p><?= e($currentFlash['message']) ?></p>
                    </div>
                <?php endif; ?>
