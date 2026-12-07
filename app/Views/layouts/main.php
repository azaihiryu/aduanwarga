<?php
$activeRoute = trim((string) ($_GET['r'] ?? ''), '/');
$user = $currentUser ?? null;
$role = $user['peran'] ?? null;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle ?? APP_NAME) ?> | <?= e(APP_NAME) ?></title>
    <link rel="stylesheet" href="<?= e(asset_url('css/app.css')) ?>">
    <script src="<?= e(asset_url('js/app.js')) ?>" defer></script>
</head>
<body class="<?= $user ? 'is-authenticated' : 'is-guest' ?>">
    <a href="#main-content" class="skip-link">Lewati ke konten utama</a>

    <header class="site-header">
        <div class="container header-inner">
            <a href="<?= e(app_url('beranda')) ?>" class="brand-link" aria-label="Beranda Pengaduan Warga RT 02 RW 11">
                <svg class="brand-seal" width="36" height="36" viewBox="0 0 36 36" fill="none" aria-hidden="true">
                    <rect x="2" y="2" width="32" height="32" rx="8" fill="#1B4332"/>
                    <path d="M10 17.5L18 10.5L26 17.5V26.5H20.5V20.5H15.5V26.5H10V17.5Z" stroke="#F7F6F2" stroke-width="2" stroke-linejoin="round"/>
                    <circle cx="18" cy="15.5" r="1.75" fill="#D97706"/>
                </svg>
                <span class="brand-text">
                    <span class="brand-title">Aduan Warga</span>
                    <span class="brand-subtitle">RT 02 RW 11 Kebon Kangkung</span>
                </span>
            </a>

            <button
                type="button"
                id="nav-toggle"
                class="nav-toggle"
                aria-expanded="false"
                aria-controls="primary-navigation"
                aria-label="Buka menu navigasi">
                <svg width="20" height="20" viewBox="0 0 20 20" fill="none" aria-hidden="true">
                    <path d="M3 5H17M3 10H17M3 15H17" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                </svg>
                <span>Menu</span>
            </button>

            <nav id="primary-navigation" class="site-nav" aria-label="Navigasi utama">
                <ul class="nav-list">
                    <li>
                        <a href="<?= e(app_url('beranda')) ?>" class="nav-link <?= ($activeRoute === '' || $activeRoute === 'beranda') ? 'is-active' : '' ?>">
                            Beranda
                        </a>
                    </li>

                    <?php if ($role === 'warga'): ?>
                        <li>
                            <a href="<?= e(app_url('warga/buat-aduan')) ?>" class="nav-link <?= $activeRoute === 'warga/buat-aduan' ? 'is-active' : '' ?>">
                                Buat Aduan
                            </a>
                        </li>
                        <li>
                            <a href="<?= e(app_url('warga/riwayat')) ?>" class="nav-link <?= strpos($activeRoute, 'warga/riwayat') === 0 || strpos($activeRoute, 'warga/aduan') === 0 ? 'is-active' : '' ?>">
                                Riwayat Aduan
                            </a>
                        </li>
                    <?php elseif ($role === 'admin_rt'): ?>
                        <li>
                            <a href="<?= e(app_url('admin/aduan')) ?>" class="nav-link <?= strpos($activeRoute, 'admin/aduan') === 0 ? 'is-active' : '' ?>">
                                Daftar Aduan
                            </a>
                        </li>
                        <li>
                            <a href="<?= e(app_url('admin/akun')) ?>" class="nav-link <?= strpos($activeRoute, 'admin/akun') === 0 ? 'is-active' : '' ?>">
                                Kelola Akun
                            </a>
                        </li>
                        <li>
                            <a href="<?= e(app_url('admin/cadangan')) ?>" class="nav-link <?= strpos($activeRoute, 'admin/cadangan') === 0 ? 'is-active' : '' ?>">
                                Cadangan Data
                            </a>
                        </li>
                    <?php elseif (in_array($role, PARTNER_ROLES, true)): ?>
                        <li>
                            <a href="<?= e(app_url('penerima/aduan')) ?>" class="nav-link <?= strpos($activeRoute, 'penerima/aduan') === 0 ? 'is-active' : '' ?>">
                                Aduan Diteruskan
                            </a>
                        </li>
                    <?php endif; ?>
                </ul>

                <div class="nav-account">
                    <?php if ($user): ?>
                        <div class="user-chip">
                            <span class="user-name"><?= e($user['nama_lengkap']) ?></span>
                            <span class="user-role"><?= e(ROLE_LABELS[$user['peran']] ?? $user['peran']) ?></span>
                        </div>
                        <form action="<?= e(app_url('keluar')) ?>" method="post" class="logout-form">
                            <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">
                            <button type="submit" class="btn btn-outline btn-sm">Keluar</button>
                        </form>
                    <?php else: ?>
                        <a href="<?= e(app_url('masuk')) ?>" class="btn btn-outline btn-sm <?= $activeRoute === 'masuk' ? 'is-active-btn' : '' ?>">Masuk</a>
                        <a href="<?= e(app_url('daftar')) ?>" class="btn btn-primary btn-sm <?= $activeRoute === 'daftar' ? 'is-active-btn' : '' ?>">Daftar Warga</a>
                    <?php endif; ?>
                </div>
            </nav>
        </div>
    </header>

    <main id="main-content" class="site-main" tabindex="-1">
        <div class="container">
            <?php require APP_PATH . '/Views/partials/flash.php'; ?>
            <?= $content ?>
        </div>
    </main>

    <footer class="site-footer">
        <div class="container footer-inner">
            <div class="footer-identity">
                <p class="footer-title">Sistem Pengaduan Masyarakat RT 02 RW 11</p>
                <p class="footer-note">Kelurahan Kebon Kangkung. Kanal pencatatan dan pemantauan tindak lanjut aduan lingkungan, bukan layanan tanggap darurat langsung.</p>
            </div>
            <div class="footer-links">
                <a href="<?= e(app_url('beranda')) ?>">Beranda</a>
                <?php if (!$user): ?>
                    <a href="<?= e(app_url('masuk')) ?>">Masuk</a>
                    <a href="<?= e(app_url('daftar')) ?>">Daftar Warga</a>
                <?php elseif ($role === 'warga'): ?>
                    <a href="<?= e(app_url('warga/buat-aduan')) ?>">Buat Aduan</a>
                    <a href="<?= e(app_url('warga/riwayat')) ?>">Riwayat Aduan</a>
                <?php elseif ($role === 'admin_rt'): ?>
                    <a href="<?= e(app_url('admin/aduan')) ?>">Daftar Aduan</a>
                    <a href="<?= e(app_url('admin/akun')) ?>">Kelola Akun</a>
                <?php else: ?>
                    <a href="<?= e(app_url('penerima/aduan')) ?>">Aduan Diteruskan</a>
                <?php endif; ?>
            </div>
        </div>
    </footer>
</body>
</html>
