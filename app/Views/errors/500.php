<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kesalahan Sistem | <?= e(APP_NAME) ?></title>
    <link rel="stylesheet" href="<?= e(asset_url('css/app.css')) ?>">
</head>
<body>
    <main class="site-main">
        <div class="container">
            <section class="error-panel" aria-labelledby="sys-error-title">
                <p class="error-code">500</p>
                <h1 id="sys-error-title">Terjadi Kesalahan Sistem</h1>
                <p class="error-desc"><?= e($message ?? 'Permintaan tidak dapat diproses saat ini.') ?></p>
                <div class="error-actions">
                    <a href="<?= e(app_url('beranda')) ?>" class="btn btn-primary">Kembali ke Beranda</a>
                </div>
            </section>
        </div>
    </main>
</body>
</html>
