<section class="page-head">
    <div>
        <p class="breadcrumb"><a href="<?= e(app_url('warga/riwayat')) ?>">Riwayat Aduan</a> / <span class="code-text"><?= e($aduan['kode_aduan']) ?></span></p>
        <h1><?= e($aduan['judul']) ?></h1>
    </div>
    <div class="page-actions">
        <?php $statusValue = $aduan['status']; require APP_PATH . '/Views/partials/status_badge.php'; ?>
    </div>
</section>

<div class="detail-grid">
    <div class="detail-main">
        <section class="card detail-card" aria-labelledby="info-aduan-heading">
            <h2 id="info-aduan-heading">Informasi Laporan</h2>
            <dl class="detail-dl">
                <div>
                    <dt>ID Aduan</dt>
                    <dd class="code-text"><?= e($aduan['kode_aduan']) ?></dd>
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
                <div>
                    <dt>Pembaruan Terakhir</dt>
                    <dd><?= e(format_datetime_id($aduan['waktu_pembaruan'])) ?></dd>
                </div>
            </dl>
            <div class="detail-body">
                <h3>Uraian Kejadian</h3>
                <p class="preserve-text"><?= e($aduan['uraian']) ?></p>
            </div>
        </section>

        <section class="card detail-card" aria-labelledby="tindak-lanjut-heading">
            <h2 id="tindak-lanjut-heading">Catatan Tindak Lanjut &amp; Penerusan</h2>

            <?php if (empty($followUps) && empty($forwardings) && empty($responses)): ?>
                <p class="muted-note">Belum ada catatan tindak lanjut atau penerusan yang tercatat oleh pengurus RT.</p>
            <?php else: ?>
                <div class="timeline-list">
                    <?php foreach ($forwardings as $fwd): ?>
                        <article class="timeline-item timeline-forward">
                            <div class="timeline-head">
                                <strong>Penerusan Aduan ke <?= e(FORWARD_TARGETS[$fwd['tujuan_peran']] ?? $fwd['tujuan_peran']) ?></strong>
                                <time><?= e(format_date_id($fwd['tanggal_penerusan'])) ?></time>
                            </div>
                            <?php if (!empty($fwd['tujuan_keterangan'])): ?>
                                <p class="timeline-sub">Keterangan pihak: <?= e($fwd['tujuan_keterangan']) ?></p>
                            <?php endif; ?>
                            <?php if (!empty($fwd['catatan_penerusan'])): ?>
                                <p class="preserve-text"><?= e($fwd['catatan_penerusan']) ?></p>
                            <?php endif; ?>
                            <p class="timeline-actor">Dicatat oleh <?= e($fwd['diteruskan_oleh_nama']) ?> pada <?= e(format_datetime_id($fwd['dibuat_pada'])) ?></p>
                        </article>
                    <?php endforeach; ?>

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

                    <?php foreach ($followUps as $fu): ?>
                        <article class="timeline-item">
                            <div class="timeline-head">
                                <strong>Catatan Tindak Lanjut RT</strong>
                                <time><?= e(format_datetime_id($fu['dibuat_pada'])) ?></time>
                            </div>
                            <p class="preserve-text"><?= e($fu['catatan']) ?></p>
                            <p class="timeline-actor">Dicatat oleh <?= e($fu['pencatat_nama']) ?></p>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </section>
    </div>

    <aside class="detail-side">
        <section class="card detail-card" aria-labelledby="riwayat-status-heading">
            <h2 id="riwayat-status-heading">Riwayat Perubahan Status</h2>
            <?php if (empty($statusHistory)): ?>
                <p class="muted-note">Belum ada riwayat perubahan status.</p>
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
    </aside>
</div>
