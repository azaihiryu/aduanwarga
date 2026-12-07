<?php
$oldTujuan = Session::old('tujuan_peran');
$oldTanggal = Session::old('tanggal_penerusan', date('Y-m-d'));
?>
<section class="page-head">
    <div>
        <p class="breadcrumb"><a href="<?= e(app_url('admin/aduan')) ?>">Daftar Aduan</a> / <span class="code-text"><?= e($aduan['kode_aduan']) ?></span></p>
        <h1><?= e($aduan['judul']) ?></h1>
    </div>
    <div class="page-actions">
        <?php $statusValue = $aduan['status']; require APP_PATH . '/Views/partials/status_badge.php'; ?>
    </div>
</section>

<div class="detail-grid">
    <div class="detail-main">
        <section class="card detail-card" aria-labelledby="admin-info-heading">
            <h2 id="admin-info-heading">Detail Aduan &amp; Identitas Pelapor</h2>
            <dl class="detail-dl">
                <div>
                    <dt>ID Aduan</dt>
                    <dd class="code-text"><?= e($aduan['kode_aduan']) ?></dd>
                </div>
                <div>
                    <dt>Nama Pelapor</dt>
                    <dd><?= e($aduan['pelapor_nama']) ?></dd>
                </div>
                <div>
                    <dt>Nomor Telepon</dt>
                    <dd><?= e($aduan['pelapor_telepon']) ?></dd>
                </div>
                <div>
                    <dt>Alamat Pelapor</dt>
                    <dd><?= e($aduan['pelapor_alamat']) ?></dd>
                </div>
                <div>
                    <dt>Kategori</dt>
                    <dd><?= e(COMPLAINT_CATEGORIES[$aduan['kategori']] ?? $aduan['kategori']) ?></dd>
                </div>
                <div>
                    <dt>Lokasi Kejadian</dt>
                    <dd><?= e($aduan['lokasi_kejadian']) ?></dd>
                </div>
                <div>
                    <dt>Waktu Kejadian</dt>
                    <dd><?= e(format_datetime_id($aduan['waktu_kejadian'])) ?></dd>
                </div>
                <div>
                    <dt>Dikirim Pada</dt>
                    <dd><?= e(format_datetime_id($aduan['waktu_pengiriman'])) ?></dd>
                </div>
            </dl>
            <div class="detail-body">
                <h3>Uraian Kejadian</h3>
                <p class="preserve-text"><?= e($aduan['uraian']) ?></p>
            </div>
        </section>

        <section class="card detail-card" aria-labelledby="admin-log-heading">
            <h2 id="admin-log-heading">Catatan Tindak Lanjut, Penerusan &amp; Respons</h2>

            <?php if (empty($followUps) && empty($forwardings) && empty($responses)): ?>
                <p class="muted-note">Belum ada tindak lanjut, penerusan, atau respons pihak penerima untuk aduan ini.</p>
            <?php else: ?>
                <div class="timeline-list">
                    <?php foreach ($responses as $resp): ?>
                        <article class="timeline-item timeline-response">
                            <div class="timeline-head">
                                <strong>Respons <?= e(ROLE_LABELS[$resp['penerima_peran']] ?? $resp['penerima_peran']) ?></strong>
                                <time><?= e(format_datetime_id($resp['dibuat_pada'])) ?></time>
                            </div>
                            <p class="preserve-text"><?= e($resp['isi_respons']) ?></p>
                            <p class="timeline-actor">Oleh <?= e($resp['penerima_nama']) ?></p>
                        </article>
                    <?php endforeach; ?>

                    <?php foreach ($forwardings as $fwd): ?>
                        <article class="timeline-item timeline-forward">
                            <div class="timeline-head">
                                <strong>Diteruskan ke <?= e(FORWARD_TARGETS[$fwd['tujuan_peran']] ?? $fwd['tujuan_peran']) ?></strong>
                                <time><?= e(format_date_id($fwd['tanggal_penerusan'])) ?></time>
                            </div>
                            <?php if (!empty($fwd['tujuan_keterangan'])): ?>
                                <p class="timeline-sub">Keterangan: <?= e($fwd['tujuan_keterangan']) ?></p>
                            <?php endif; ?>
                            <?php if (!empty($fwd['catatan_penerusan'])): ?>
                                <p class="preserve-text"><?= e($fwd['catatan_penerusan']) ?></p>
                            <?php endif; ?>
                            <p class="timeline-actor">Dicatat oleh <?= e($fwd['diteruskan_oleh_nama']) ?> pada <?= e(format_datetime_id($fwd['dibuat_pada'])) ?></p>
                        </article>
                    <?php endforeach; ?>

                    <?php foreach ($followUps as $fu): ?>
                        <article class="timeline-item">
                            <div class="timeline-head">
                                <strong>Catatan Tindak Lanjut <?= ((int) $fu['tampil_ke_pelapor'] === 1) ? '(Tampil ke Pelapor)' : '(Internal RT)' ?></strong>
                                <time><?= e(format_datetime_id($fu['dibuat_pada'])) ?></time>
                            </div>
                            <p class="preserve-text"><?= e($fu['catatan']) ?></p>
                            <p class="timeline-actor">Oleh <?= e($fu['pencatat_nama']) ?></p>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </section>

        <section class="card detail-card" aria-labelledby="admin-history-heading">
            <h2 id="admin-history-heading">Riwayat Perubahan Status</h2>
            <?php if (empty($statusHistory)): ?>
                <p class="muted-note">Belum ada perubahan status tercatat.</p>
            <?php else: ?>
                <ol class="status-timeline">
                    <?php foreach ($statusHistory as $log): ?>
                        <li>
                            <div class="status-timeline-top">
                                <?php $statusValue = $log['status_baru']; require APP_PATH . '/Views/partials/status_badge.php'; ?>
                                <time><?= e(format_datetime_id($log['dibuat_pada'])) ?></time>
                            </div>
                            <?php if (!empty($log['catatan'])): ?>
                                <p class="status-timeline-note"><?= e($log['catatan']) ?></p>
                            <?php endif; ?>
                            <p class="timeline-actor">Oleh <?= e($log['diubah_oleh_nama']) ?></p>
                        </li>
                    <?php endforeach; ?>
                </ol>
            <?php endif; ?>
        </section>
    </div>

    <aside class="detail-side action-stack">
        <section class="card detail-card" aria-labelledby="form-status-heading">
            <h2 id="form-status-heading">Perbarui Status Aduan</h2>
            <form action="<?= e(app_url('admin/aduan/' . $aduan['id'] . '/status')) ?>" method="post" class="stack-form" data-submit-label="Menyimpan status..." novalidate>
                <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">

                <div class="form-group <?= isset($errors['status']) ? 'has-error' : '' ?>">
                    <label for="status">Pilih Status Baru</label>
                    <select id="status" name="status" required aria-invalid="<?= isset($errors['status']) ? 'true' : 'false' ?>">
                        <option value="">Pilih status...</option>
                        <?php foreach (COMPLAINT_STATUSES as $st): ?>
                            <option value="<?= e($st) ?>"><?= e($st) ?> <?= $aduan['status'] === $st ? '(Saat ini)' : '' ?></option>
                        <?php endforeach; ?>
                    </select>
                    <?php if (isset($errors['status'])): ?>
                        <p class="field-error"><?= e($errors['status']) ?></p>
                    <?php endif; ?>
                </div>

                <div class="form-group <?= isset($errors['catatan_status']) ? 'has-error' : '' ?>">
                    <label for="catatan_status">Keterangan Singkat (Opsional)</label>
                    <input type="text" id="catatan_status" name="catatan_status" maxlength="255" placeholder="Contoh: Pengurus RT sedang meninjau lokasi">
                    <?php if (isset($errors['catatan_status'])): ?>
                        <p class="field-error"><?= e($errors['catatan_status']) ?></p>
                    <?php endif; ?>
                </div>

                <button type="submit" class="btn btn-primary btn-block">Simpan Status</button>
            </form>
        </section>

        <section class="card detail-card" aria-labelledby="form-followup-heading">
            <h2 id="form-followup-heading">Catat Tindak Lanjut</h2>
            <form action="<?= e(app_url('admin/aduan/' . $aduan['id'] . '/tindak')) ?>" method="post" class="stack-form" data-submit-label="Menyimpan catatan..." novalidate>
                <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">

                <div class="form-group <?= isset($errors['catatan']) ? 'has-error' : '' ?>">
                    <label for="catatan">Catatan Tindakan</label>
                    <textarea id="catatan" name="catatan" rows="4" maxlength="2000" placeholder="Catat tindakan yang sudah dilakukan pengurus RT..." required aria-invalid="<?= isset($errors['catatan']) ? 'true' : 'false' ?>"></textarea>
                    <?php if (isset($errors['catatan'])): ?>
                        <p class="field-error"><?= e($errors['catatan']) ?></p>
                    <?php endif; ?>
                </div>

                <label class="checkbox-row" for="tampil_ke_pelapor">
                    <input type="checkbox" id="tampil_ke_pelapor" name="tampil_ke_pelapor" value="1" checked>
                    <span>Tampilkan catatan ini kepada pelapor pada Riwayat Aduan</span>
                </label>

                <button type="submit" class="btn btn-outline btn-block">Simpan Tindak Lanjut</button>
            </form>
        </section>

        <section class="card detail-card" aria-labelledby="form-forward-heading">
            <h2 id="form-forward-heading">Teruskan Aduan</h2>
            <p class="field-hint">Mencatat penerusan otomatis mengubah status aduan menjadi <strong>Diteruskan</strong>.</p>
            <form action="<?= e(app_url('admin/aduan/' . $aduan['id'] . '/teruskan')) ?>" method="post" class="stack-form" data-submit-label="Mencatat penerusan..." novalidate>
                <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">

                <div class="form-group <?= isset($errors['tujuan_peran']) ? 'has-error' : '' ?>">
                    <label for="tujuan_peran">Tujuan Penerusan</label>
                    <select id="tujuan_peran" name="tujuan_peran" required aria-invalid="<?= isset($errors['tujuan_peran']) ? 'true' : 'false' ?>">
                        <option value="">Pilih pihak penerima...</option>
                        <?php foreach (FORWARD_TARGETS as $key => $label): ?>
                            <option value="<?= e($key) ?>" <?= $oldTujuan === $key ? 'selected' : '' ?>><?= e($label) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <?php if (isset($errors['tujuan_peran'])): ?>
                        <p class="field-error"><?= e($errors['tujuan_peran']) ?></p>
                    <?php endif; ?>
                </div>

                <div class="form-group <?= isset($errors['tanggal_penerusan']) ? 'has-error' : '' ?>">
                    <label for="tanggal_penerusan">Tanggal Penerusan</label>
                    <input type="date" id="tanggal_penerusan" name="tanggal_penerusan" value="<?= e($oldTanggal) ?>" required aria-invalid="<?= isset($errors['tanggal_penerusan']) ? 'true' : 'false' ?>">
                    <?php if (isset($errors['tanggal_penerusan'])): ?>
                        <p class="field-error"><?= e($errors['tanggal_penerusan']) ?></p>
                    <?php endif; ?>
                </div>

                <div class="form-group <?= isset($errors['tujuan_keterangan']) ? 'has-error' : '' ?>">
                    <label for="tujuan_keterangan">Nama / Unit Tujuan (Opsional)</label>
                    <input type="text" id="tujuan_keterangan" name="tujuan_keterangan" value="<?= e(Session::old('tujuan_keterangan')) ?>" maxlength="150" placeholder="Isi jika nama petugas/pihak diketahui">
                    <?php if (isset($errors['tujuan_keterangan'])): ?>
                        <p class="field-error"><?= e($errors['tujuan_keterangan']) ?></p>
                    <?php endif; ?>
                </div>

                <div class="form-group <?= isset($errors['catatan_penerusan']) ? 'has-error' : '' ?>">
                    <label for="catatan_penerusan">Catatan Penerusan (Opsional)</label>
                    <textarea id="catatan_penerusan" name="catatan_penerusan" rows="3" maxlength="2000" placeholder="Keterangan tambahan untuk pihak penerima..."><?= e(Session::old('catatan_penerusan')) ?></textarea>
                </div>

                <button type="submit" class="btn btn-accent btn-block">Simpan Penerusan Aduan</button>
            </form>
        </section>
    </aside>
</div>
