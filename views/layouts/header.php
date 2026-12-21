<?php
/**
 * Layout Header, Sidebar & Topbar INVENTRA (frontend/views/layouts/header.php)
 *
 * Tema: NORDIC PAPER & BOTANICAL SLATE (#F4F5F2, #16302B, #1F5C4E, #C2592A, #FFFFFF).
 * Tanggung Jawab:
 * - Memuat tipografi (Plus Jakarta Sans, IBM Plex Mono) dan stylesheet utama.
 * - Menyediakan sidebar persisten (desktop) dan slide-over drawer aksesibel (mobile).
 * - Menyediakan topbar dengan tombol hamburger, breadcrumb dinamis, tombol aksi cepat, dan profil pengguna.
 * - Menampilkan notifikasi flash dismissible di atas konten utama.
 */

$user = currentUser();
$currentTitle = isset($pageTitle) && is_string($pageTitle) ? $pageTitle : 'INVENTRA';
$currentMenu = isset($activeMenu) && is_string($activeMenu) ? $activeMenu : '';
$currentBreadcrumbs = isset($breadcrumbs) && is_array($breadcrumbs) ? $breadcrumbs : [
    ['label' => 'INVENTRA', 'url' => appUrl('dashboard')],
    ['label' => $currentTitle, 'url' => null],
];
$currentFlash = $flash ?? null;
$userFullName = is_array($user) ? (string) ($user['nama_lengkap'] ?? '') : '';
$userHandle = is_array($user) ? (string) ($user['username'] ?? '') : '';
$initials = userInitials($userFullName !== '' ? $userFullName : $userHandle);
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
<body class="app-body">
    <a class="skip-link" href="#main-content">Langsung ke konten utama</a>

    <div class="sidebar-backdrop" id="sidebar-backdrop" hidden></div>

    <div class="app-layout">
        <aside class="sidebar" id="app-sidebar" aria-label="Navigasi utama">
            <div class="sidebar-header">
                <a class="brand-lockup" href="<?= e(appUrl('dashboard')) ?>">
                    <img
                        src="<?= e(assetUrl('img/logo-inventra.svg')) ?>"
                        alt=""
                        width="38"
                        height="38"
                        class="brand-logo"
                    >
                    <span class="brand-text">
                        <span class="brand-name">INVENTRA</span>
                        <span class="brand-tag">Inventory Workspace</span>
                    </span>
                </a>
                <button
                    type="button"
                    class="sidebar-close"
                    id="sidebar-close-btn"
                    aria-label="Tutup menu navigasi"
                >
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                        <path d="M18 6L6 18M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <nav class="sidebar-nav" aria-label="Menu aplikasi">
                <div class="nav-group">
                    <p class="nav-group-label">Ikhtisar</p>
                    <ul class="nav-list">
                        <li>
                            <a
                                class="nav-link<?= $currentMenu === 'dashboard' ? ' is-active' : '' ?>"
                                href="<?= e(appUrl('dashboard')) ?>"
                                <?= $currentMenu === 'dashboard' ? 'aria-current="page"' : '' ?>
                                data-nav-link
                            >
                                <svg class="nav-icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <rect x="3" y="3" width="7" height="7" rx="1.5"/>
                                    <rect x="14" y="3" width="7" height="5" rx="1.5"/>
                                    <rect x="14" y="12" width="7" height="9" rx="1.5"/>
                                    <rect x="3" y="14" width="7" height="7" rx="1.5"/>
                                </svg>
                                <span>Dashboard</span>
                            </a>
                        </li>
                    </ul>
                </div>

                <div class="nav-group">
                    <p class="nav-group-label">Modul Inventaris</p>
                    <ul class="nav-list">
                        <li>
                            <a
                                class="nav-link<?= $currentMenu === 'barang' ? ' is-active' : '' ?>"
                                href="<?= e(appUrl('barang')) ?>"
                                <?= $currentMenu === 'barang' ? 'aria-current="page"' : '' ?>
                                data-nav-link
                            >
                                <svg class="nav-icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M21 8l-9-5-9 5 9 5 9-5z"/>
                                    <path d="M3 8v8l9 5 9-5V8"/>
                                    <path d="M12 13v8"/>
                                </svg>
                                <span>Barang</span>
                            </a>
                        </li>
                        <li>
                            <a
                                class="nav-link<?= $currentMenu === 'kategori' ? ' is-active' : '' ?>"
                                href="<?= e(appUrl('kategori')) ?>"
                                <?= $currentMenu === 'kategori' ? 'aria-current="page"' : '' ?>
                                data-nav-link
                            >
                                <svg class="nav-icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M4 6h16M4 12h16M4 18h10"/>
                                </svg>
                                <span>Kategori</span>
                            </a>
                        </li>
                        <li>
                            <a
                                class="nav-link<?= $currentMenu === 'supplier' ? ' is-active' : '' ?>"
                                href="<?= e(appUrl('supplier')) ?>"
                                <?= $currentMenu === 'supplier' ? 'aria-current="page"' : '' ?>
                                data-nav-link
                            >
                                <svg class="nav-icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M3 20h18"/>
                                    <path d="M5 20V7l7-3 7 3v13"/>
                                    <path d="M9 12h6M9 16h6"/>
                                </svg>
                                <span>Supplier</span>
                            </a>
                        </li>
                    </ul>
                </div>
            </nav>

            <div class="sidebar-footer">
                <?php if ($user !== null): ?>
                    <div class="sidebar-user">
                        <span class="user-avatar" aria-hidden="true"><?= e($initials) ?></span>
                        <div class="user-summary">
                            <p class="user-name"><?= e($userFullName) ?></p>
                            <p class="user-handle">@<?= e($userHandle) ?></p>
                        </div>
                    </div>
                <?php endif; ?>
                <form method="post" action="<?= e(appUrl('logout')) ?>" class="logout-form" data-loading-form>
                    <?= csrfField() ?>
                    <button type="submit" class="btn btn-sidebar-logout" data-loading-text="Keluar...">
                        <svg class="btn-icon" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
                            <path d="M16 17l5-5-5-5"/>
                            <path d="M21 12H9"/>
                        </svg>
                        <span>Keluar</span>
                    </button>
                </form>
            </div>
        </aside>

        <div class="main-column">
            <header class="app-topbar">
                <div class="topbar-left">
                    <button
                        type="button"
                        class="menu-toggle"
                        id="sidebar-open-btn"
                        aria-controls="app-sidebar"
                        aria-expanded="false"
                        aria-label="Buka menu navigasi"
                    >
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                            <path d="M4 7h16M4 12h16M4 17h16"/>
                        </svg>
                    </button>

                    <a class="topbar-mobile-brand" href="<?= e(appUrl('dashboard')) ?>">
                        <img
                            src="<?= e(assetUrl('img/logo-inventra.svg')) ?>"
                            alt=""
                            width="28"
                            height="28"
                            class="brand-logo"
                        >
                        <span>INVENTRA</span>
                    </a>

                    <div class="topbar-context">
                        <span class="topbar-page-label"><?= e($currentTitle) ?></span>
                        <span class="topbar-divider" aria-hidden="true"></span>
                        <nav class="breadcrumb" aria-label="Breadcrumb">
                            <ol class="breadcrumb-list">
                                <?php foreach ($currentBreadcrumbs as $crumb): ?>
                                    <li class="breadcrumb-item">
                                        <?php if (!empty($crumb['url'])): ?>
                                            <a href="<?= e($crumb['url']) ?>" class="breadcrumb-link"><?= e($crumb['label'] ?? '') ?></a>
                                        <?php else: ?>
                                            <span class="breadcrumb-current" aria-current="page"><?= e($crumb['label'] ?? '') ?></span>
                                        <?php endif; ?>
                                    </li>
                                <?php endforeach; ?>
                            </ol>
                        </nav>
                    </div>
                </div>

                <div class="topbar-right">
                    <a class="btn btn-accent btn-sm topbar-quick-add" href="<?= e(appUrl('barang_create')) ?>">
                        <svg class="btn-icon" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" aria-hidden="true">
                            <path d="M12 5v14M5 12h14"/>
                        </svg>
                        <span>Barang Baru</span>
                    </a>

                    <?php if ($user !== null): ?>
                        <div class="topbar-user" aria-label="Pengguna aktif">
                            <span class="topbar-avatar" aria-hidden="true"><?= e($initials) ?></span>
                            <div class="topbar-user-meta">
                                <span class="topbar-user-name"><?= e($userFullName) ?></span>
                                <span class="topbar-user-role">@<?= e($userHandle) ?></span>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </header>

            <main class="main-content" id="main-content" tabindex="-1">
                <?php if (is_array($currentFlash) && !empty($currentFlash['message'])): ?>
                    <div
                        class="alert alert-dismissible <?= ($currentFlash['type'] ?? '') === 'error' ? 'alert-error' : 'alert-success' ?>"
                        role="<?= ($currentFlash['type'] ?? '') === 'error' ? 'alert' : 'status' ?>"
                        data-dismissible-alert
                    >
                        <p><?= e($currentFlash['message']) ?></p>
                        <button type="button" class="alert-close" data-alert-close aria-label="Tutup notifikasi">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                                <path d="M18 6L6 18M6 6l12 12"/>
                            </svg>
                        </button>
                    </div>
                <?php endif; ?>
