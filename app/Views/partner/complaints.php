<section class="page-head">
    <div>
        <h1>Aduan Diteruskan</h1>
        <p class="page-subtitle">Daftar aduan dari RT 02 RW 11 yang diteruskan secara khusus kepada <?= e(ROLE_LABELS[$currentUser['peran']] ?? '') ?>.</p>
    </div>
</section>

<section class="filter-strip" aria-label="Ringkasan aduan yang diteruskan">
    <span class="filter-pill is-static">Total Diterima: <?= (int) $counts['total'] ?></span>
    <span class="filter-pill is-static">Menunggu Respons: <?= (int) $counts['menunggu'] ?></span>
    <span class="filter-pill is-static">Sudah Direspons: <?= (int) $counts['sudah_direspons'] ?></span>
</section>

<?php if (empty($aduanList)): ?>
    <section class="card empty-state" aria-live="polite">
        <h2>Belum Ada Aduan Diteruskan</h2>
        <p>Saat ini belum ada aduan dari Admin RT 02 RW 11 yang diteruskan kepada pihak Anda.</p>
    </section>
<?php else: ?>
    <section class="card table-card">
        <table class="data-table">
            <thead>
                <tr>
                    <th>ID Aduan</th>
                    <th>Judul &amp; Lokasi</th>
                    <th>Kategori</th>
                    <th>Waktu Kejadian</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($aduanList as $item): ?>
                    <tr>
                        <td data-label="ID Aduan">
                            <span class="code-text"><?= e($item['kode_aduan']) ?></span>
                        </td>
                        <td data-label="Judul &amp; Lokasi">
                            <div class="cell-title"><?= e($item['judul']) ?></div>
                            <div class="cell-sub"><?= e($item['lokasi_kejadian']) ?></div>
                        </td>
                        <td data-label="Kategori">
                            <?= e(COMPLAINT_CATEGORIES[$item['kategori']] ?? $item['kategori']) ?>
                        </td>
                        <td data-label="Waktu Kejadian">
                            <?= e(format_datetime_id($item['waktu_kejadian'])) ?>
                        </td>
                        <td data-label="Status">
                            <?php $statusValue = $item['status']; require APP_PATH . '/Views/partials/status_badge.php'; ?>
                        </td>
                        <td data-label="Aksi">
                            <a href="<?= e(app_url('penerima/aduan/' . $item['id'])) ?>" class="btn btn-primary btn-sm">Buka &amp; Beri Respons</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </section>
<?php endif; ?>
