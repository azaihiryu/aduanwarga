<section class="page-head">
    <div>
        <p class="breadcrumb"><a href="<?= e(app_url('penerima/aduan')) ?>">Aduan Diteruskan</a> / <span class="code-text"><?= e($aduan['kode_aduan']) ?></span></p>
        <h1><?= e($aduan['judul']) ?></h1>
    </div>
    <div class="page-actions">
        <?php $statusValue = $aduan['status']; require APP_PATH . '/Views/partials/status_badge.php'; ?>
    </div>
</section>

<div class="detail-grid">
    <div class="detail-main">
        <section class="card detail-card" aria-labelledby="partner-info-heading">
            <h2 id="partner-info-heading">Detail Aduan Diteruskan</h2>
            <dl class="detail-dl">
                <div>
                    <dt>ID Aduan</dt>
                    <dd class="code-text"><?= e($aduan['kode_aduan']) ?></dd>
                </div>
                <div>
                    <dt>Pelapor</dt>
                    <dd><?= e($aduan['pelapor_nama']) ?></dd>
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

        <section class="card detail-card" aria-labelledby="partner-notes-heading">
            <h2 id="partner-notes-heading">Catatan Penerusan &amp; Respons Tindak Lanjut</h2>
            <?php if (empty($forwardings) && empty($responses) && empty($followUps)): ?>
                <p class="muted-note">Belum ada catatan atau respons yang tersimpan.</p>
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
                                <strong>Catatan Penerusan RT</strong>
                                <time><?= e(format_date_id($fwd['tanggal_penerusan'])) ?></time>
                            </div>
                            <?php if (!empty($fwd['tujuan_keterangan'])): ?>
                                <p class="timeline-sub">Keterangan: <?= e($fwd['tujuan_keterangan']) ?></p>
                            <?php endif; ?>
                            <?php if (!empty($fwd['catatan_penerusan'])): ?>
                                <p class="preserve-text"><?= e($fwd['catatan_penerusan']) ?></p>
                            <?php endif; ?>
                            <p class="timeline-actor">Diteruskan oleh <?= e($fwd['diteruskan_oleh_nama']) ?></p>
                        </article>
                    <?php endforeach; ?>

                    <?php foreach ($followUps as $fu): ?>
                        <article class="timeline-item">
                            <div class="timeline-head">
                                <strong>Catatan Tindak Lanjut RT</strong>
                                <time><?= e(format_datetime_id($fu['dibuat_pada'])) ?></time>
                            </div>
                            <p class="preserve-text"><?= e($fu['catatan']) ?></p>
                            <p class="timeline-actor">Oleh <?= e($fu['pencatat_nama']) ?></p>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </section>
    </div>

    <aside class="detail-side">
        <section class="card detail-card" aria-labelledby="partner-form-heading">
            <h2 id="partner-form-heading">Tambahkan Respons Tindak Lanjut</h2>
            <p class="section-desc">Respons Anda akan tercatat bersama waktu serta nama pengguna dan dapat dilihat oleh Admin RT.</p>
            <form action="<?= e(app_url('penerima/aduan/' . $aduan['id'] . '/respons')) ?>" method="post" class="stack-form" data-submit-label="Menyimpan respons..." novalidate>
                <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">

                <div class="form-group <?= isset($errors['isi_respons']) ? 'has-error' : '' ?>">
                    <label for="isi_respons">Isi Respons Tindak Lanjut</label>
                    <textarea id="isi_respons" name="isi_respons" rows="5" maxlength="2000" placeholder="Tuliskan hasil peninjauan atau langkah tindak lanjut dari pihak Anda..." required aria-invalid="<?= isset($errors['isi_respons']) ? 'true' : 'false' ?>"></textarea>
                    <?php if (isset($errors['isi_respons'])): ?>
                        <p class="field-error"><?= e($errors['isi_respons']) ?></p>
                    <?php endif; ?>
                </div>

                <button type="submit" class="btn btn-primary btn-block">Simpan Respons</button>
            </form>
        </section>
    </aside>
</div>
