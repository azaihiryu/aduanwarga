<section class="error-panel" aria-labelledby="error-404-title">
    <p class="error-code">404</p>
    <h1 id="error-404-title">Halaman Tidak Ditemukan</h1>
    <p class="error-desc"><?= e($message ?? 'Halaman atau data aduan yang Anda minta tidak tersedia.') ?></p>
    <div class="error-actions">
        <a href="<?= e(app_url('beranda')) ?>" class="btn btn-primary">Kembali ke Beranda</a>
    </div>
</section>
