<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gangguan Koneksi Basis Data | <?= e(APP_NAME) ?></title>
    <link rel="stylesheet" href="<?= e(asset_url('css/app.css')) ?>">
</head>
<body>
    <main class="site-main">
        <div class="container">
            <section class="error-panel" aria-labelledby="db-error-title">
                <p class="error-code">500</p>
                <h1 id="db-error-title">Koneksi Basis Data Belum Siap</h1>
                <p class="error-desc"><?= e($dbErrorMessage ?? 'Basis data MySQL belum terhubung.') ?></p>
                <div class="card setup-hint">
                    <h2>Langkah Pemeriksaan</h2>
                    <ol>
                        <li>Pastikan layanan MySQL/MariaDB di XAMPP sudah dijalankan.</li>
                        <li>Impor berkas <code>database.sql</code> ke phpMyAdmin sehingga basis data <code>aduan_warga</code> tersedia.</li>
                        <li>Periksa kesesuaian host, port, username, dan kata sandi pada <code>config/database.php</code>.</li>
                    </ol>
                </div>
            </section>
        </div>
    </main>
</body>
</html>
