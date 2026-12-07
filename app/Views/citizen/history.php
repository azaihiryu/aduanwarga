<section class="page-head">
    <div>
        <h1>Riwayat Aduan Saya</h1>
        <p class="page-subtitle">Daftar seluruh aduan yang pernah Anda kirimkan beserta status terbarunya.</p>
    </div>
    <div class="page-actions">
        <a href="<?= e(app_url('warga/buat-aduan')) ?>" class="btn btn-primary">Buat Aduan Baru</a>
    </div>
</section>

<section class="filter-strip" aria-label="Ringkasan dan saring status aduan">
    <a href="<?= e(app_url('warga/riwayat')) ?>" class="filter-pill <?= $statusFilter === '' ? 'is-active' : '' ?>">
        Semua (<?= (int) $counts['total'] ?>)
    </a>
    <?php foreach (COMPLAINT_STATUSES as $st): ?>
        <a href="<?= e(app_url('warga/riwayat') . '&status=' . urlencode($st)) ?>" class="filter-pill <?= $statusFilter === $st ? 'is-active' : '' ?>">
            <?= e($st) ?> (<?= (int) ($counts[$st] ?? 0) ?>)
        </a>
    <?php endforeach; ?>
</section>

<?php if (empty($aduanList)): ?>
    <section class="card empty-state" aria-live="polite">
        <h2><?= $statusFilter !== '' ? 'Tidak ada aduan berstatus "' . e($statusFilter) . '"' : 'Riwayat Aduan Masih Kosong' ?></h2>
        <p>
            <?= $statusFilter !== ''
                ? 'Belum ada aduan milik Anda dengan status yang dipilih. Pilih "Semua" untuk melihat seluruh aduan Anda.'
                : 'Anda belum pernah mengirimkan aduan melalui sistem. Mulai kirim aduan pertama Anda jika ada permasalahan lingkungan di RT 02 RW 11.' ?>
        </p>
        <div class="empty-actions">
            <?php if ($statusFilter !== ''): ?>
                <a href="<?= e(app_url('warga/riwayat')) ?>" class="btn btn-outline">Tampilkan Semua Aduan</a>
            <?php endif; ?>
            <a href="<?= e(app_url('warga/buat-aduan')) ?>" class="btn btn-primary">Buat Aduan Baru</a>
        </div>
    </section>
<?php else: ?>
    <section class="card table-card">
        <table class="data-table">
            <thead>
                <tr>
                    <th>ID Aduan</th>
                    <th>Judul &amp; Lokasi</th>
                    <th>Kategori</th>
                    <th>Waktu Kirim</th>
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
                        <td data-label="Waktu Kirim">
                            <?= e(format_datetime_id($item['waktu_pengiriman'])) ?>
                        </td>
                        <td data-label="Status">
                            <?php $statusValue = $item['status']; require APP_PATH . '/Views/partials/status_badge.php'; ?>
                        </td>
                        <td data-label="Aksi">
                            <a href="<?= e(app_url('warga/aduan/' . $item['id'])) ?>" class="btn btn-outline btn-sm">Lihat Detail</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </section>
<?php endif; ?>
