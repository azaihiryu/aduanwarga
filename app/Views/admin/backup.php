<section class="page-head">
    <div>
        <h1>Cadangan Basis Data</h1>
        <p class="page-subtitle">Unduh salinan lengkap basis data dalam format SQL untuk pencadangan berkala mingguan maupun pemindahan ke perangkat lain.</p>
    </div>
</section>

<div class="detail-grid">
    <div class="detail-main">
        <section class="card detail-card" aria-labelledby="backup-summary-heading">
            <h2 id="backup-summary-heading">Ringkasan Data Tersimpan</h2>
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Tabel</th>
                        <th>Keterangan</th>
                        <th>Jumlah Baris</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($tableCounts as $row): ?>
                        <tr>
                            <td data-label="Tabel"><code class="code-text"><?= e($row['table']) ?></code></td>
                            <td data-label="Keterangan"><?= e($row['label']) ?></td>
                            <td data-label="Jumlah Baris"><strong><?= (int) $row['count'] ?></strong></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </section>
    </div>

    <aside class="detail-side">
        <section class="card detail-card" aria-labelledby="backup-action-heading">
            <h2 id="backup-action-heading">Ekspor Cadangan (.sql)</h2>
            <p class="section-desc">Berkas cadangan mencakup struktur tabel beserta seluruh catatan aduan, status, tindak lanjut, penerusan, respons, dan akun pengguna.</p>
            <form action="<?= e(app_url('admin/cadangan/unduh')) ?>" method="post">
                <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">
                <button type="submit" class="btn btn-primary btn-block">Unduh Berkas Cadangan SQL</button>
            </form>
        </section>
    </aside>
</div>
