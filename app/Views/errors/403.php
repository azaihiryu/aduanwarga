<section class="error-panel" aria-labelledby="error-403-title">
    <p class="error-code">403</p>
    <h1 id="error-403-title">Akses Tidak Diizinkan</h1>
    <p class="error-desc"><?= e($message ?? 'Anda tidak berwenang membuka halaman atau data ini.') ?></p>
    <div class="error-actions">
        <a href="<?= e(app_url('beranda')) ?>" class="btn btn-primary">Kembali ke Beranda</a>
    </div>
</section>
