<section class="page-head">
    <div>
        <h1>Daftar Aduan RT 02 RW 11</h1>
        <p class="page-subtitle">Tinjau aduan masuk, perbarui status penanganan, catat tindak lanjut, dan teruskan kepada pihak terkait.</p>
    </div>
</section>

<section class="filter-strip" aria-label="Ringkasan jumlah aduan berdasarkan status">
    <a href="<?= e(app_url('admin/aduan')) ?>" class="filter-pill <?= $filterStatus === '' ? 'is-active' : '' ?>">
        Semua (<?= (int) $counts['total'] ?>)
    </a>
    <?php foreach (COMPLAINT_STATUSES as $st): ?>
        <a href="<?= e(app_url('admin/aduan') . '&status=' . urlencode($st)) ?>" class="filter-pill <?= $filterStatus === $st ? 'is-active' : '' ?>">
            <?= e($st) ?> (<?= (int) ($counts[$st] ?? 0) ?>)
        </a>
    <?php endforeach; ?>
</section>

<section class="card filter-card" aria-label="Pencarian dan penyaringan aduan">
    <form action="<?= e(BASE_URL . '/index.php') ?>" method="get" class="filter-form">
        <input type="hidden" name="r" value="admin/aduan">

        <div class="form-group">
            <label for="filter-q">Cari ID, Judul, Lokasi, atau Pelapor</label>
            <input type="search" id="filter-q" name="q" value="<?= e($filterKeyword) ?>" placeholder="Contoh: ADU- atau nama warga">
        </div>

        <div class="form-group">
            <label for="filter-status">Status</label>
            <select id="filter-status" name="status">
                <option value="">Semua Status</option>
                <?php foreach (COMPLAINT_STATUSES as $st): ?>
                    <option value="<?= e($st) ?>" <?= $filterStatus === $st ? 'selected' : '' ?>><?= e($st) ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label for="filter-kategori">Kategori</label>
            <select id="filter-kategori" name="kategori">
                <option value="">Semua Kategori</option>
                <?php foreach (COMPLAINT_CATEGORIES as $key => $label): ?>
                    <option value="<?= e($key) ?>" <?= $filterKategori === $key ? 'selected' : '' ?>><?= e($label) ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="filter-actions">
            <button type="submit" class="btn btn-primary">Terapkan Filter</button>
            <?php if ($filterStatus !== '' || $filterKategori !== '' || $filterKeyword !== ''): ?>
                <a href="<?= e(app_url('admin/aduan')) ?>" class="btn btn-outline">Reset</a>
            <?php endif; ?>
        </div>
    </form>
</section>

<?php if (empty($aduanList)): ?>
    <section class="card empty-state" aria-live="polite">
        <h2><?= ($filterStatus !== '' || $filterKategori !== '' || $filterKeyword !== '') ? 'Tidak Ada Aduan yang Cocok' : 'Belum Ada Aduan Tercatat' ?></h2>
        <p>
            <?= ($filterStatus !== '' || $filterKategori !== '' || $filterKeyword !== '')
                ? 'Tidak ditemukan aduan yang sesuai dengan kata kunci atau filter yang dipilih.'
                : 'Saat ini belum ada laporan aduan yang masuk dari warga RT 02 RW 11.' ?>
        </p>
        <?php if ($filterStatus !== '' || $filterKategori !== '' || $filterKeyword !== ''): ?>
            <div class="empty-actions">
                <a href="<?= e(app_url('admin/aduan')) ?>" class="btn btn-outline">Tampilkan Semua Aduan</a>
            </div>
        <?php endif; ?>
    </section>
<?php else: ?>
    <section class="card table-card">
        <table class="data-table">
            <thead>
                <tr>
                    <th>ID Aduan</th>
                    <th>Judul &amp; Lokasi</th>
                    <th>Pelapor</th>
                    <th>Kategori</th>
                    <th>Status</th>
                    <th>Penerusan</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($aduanList as $item): ?>
                    <tr>
                        <td data-label="ID Aduan">
                            <span class="code-text"><?= e($item['kode_aduan']) ?></span>
                            <div class="cell-sub"><?= e(format_datetime_id($item['waktu_pengiriman'])) ?></div>
                        </td>
                        <td data-label="Judul &amp; Lokasi">
                            <div class="cell-title"><?= e($item['judul']) ?></div>
                            <div class="cell-sub"><?= e($item['lokasi_kejadian']) ?></div>
                        </td>
                        <td data-label="Pelapor">
                            <div><?= e($item['pelapor_nama']) ?></div>
                            <div class="cell-sub"><?= e($item['pelapor_telepon']) ?></div>
                        </td>
                        <td data-label="Kategori">
                            <?= e(COMPLAINT_CATEGORIES[$item['kategori']] ?? $item['kategori']) ?>
                        </td>
                        <td data-label="Status">
                            <?php $statusValue = $item['status']; require APP_PATH . '/Views/partials/status_badge.php'; ?>
                        </td>
                        <td data-label="Penerusan">
                            <?= !empty($item['tujuan_penerusan']) ? e(FORWARD_TARGETS[$item['tujuan_penerusan']] ?? $item['tujuan_penerusan']) : '<span class="muted-inline">Belum diteruskan</span>' ?>
                        </td>
                        <td data-label="Aksi">
                            <a href="<?= e(app_url('admin/aduan/' . $item['id'])) ?>" class="btn btn-primary btn-sm">Periksa &amp; Kelola</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </section>
<?php endif; ?>
