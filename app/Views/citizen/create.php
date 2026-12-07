<?php
$oldWaktu = Session::old('waktu_kejadian', date('Y-m-d\TH:i'));
$oldKategori = Session::old('kategori');
?>
<section class="page-head">
    <div>
        <h1>Buat Aduan Warga</h1>
        <p class="page-subtitle">Isi seluruh kolom wajib berikut secara jelas agar pengurus RT 02 RW 11 dapat meninjau dan menindaklanjuti laporan Anda.</p>
    </div>
    <div class="page-actions">
        <a href="<?= e(app_url('warga/riwayat')) ?>" class="btn btn-outline">Lihat Riwayat Aduan</a>
    </div>
</section>

<section class="form-layout">
    <div class="card form-card">
        <form action="<?= e(app_url('warga/buat-aduan')) ?>" method="post" class="stack-form" data-submit-label="Mengirim aduan..." novalidate>
            <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">

            <div class="form-group <?= isset($errors['judul']) ? 'has-error' : '' ?>">
                <label for="judul">Judul Aduan <span class="required-mark" aria-hidden="true">*</span></label>
                <input
                    type="text"
                    id="judul"
                    name="judul"
                    value="<?= e(Session::old('judul')) ?>"
                    placeholder="Contoh: Suara musik keras lewat tengah malam di Gang Kenanga"
                    maxlength="150"
                    required
                    aria-invalid="<?= isset($errors['judul']) ? 'true' : 'false' ?>"
                    <?= isset($errors['judul']) ? 'aria-describedby="err-judul"' : '' ?>>
                <p class="field-hint">Ringkasan singkat masalah (5 sampai 150 karakter).</p>
                <?php if (isset($errors['judul'])): ?>
                    <p id="err-judul" class="field-error"><?= e($errors['judul']) ?></p>
                <?php endif; ?>
            </div>

            <div class="form-row-2">
                <div class="form-group <?= isset($errors['kategori']) ? 'has-error' : '' ?>">
                    <label for="kategori">Kategori Aduan <span class="required-mark" aria-hidden="true">*</span></label>
                    <select
                        id="kategori"
                        name="kategori"
                        required
                        aria-invalid="<?= isset($errors['kategori']) ? 'true' : 'false' ?>"
                        <?= isset($errors['kategori']) ? 'aria-describedby="err-kategori"' : '' ?>>
                        <option value="">Pilih kategori aduan...</option>
                        <?php foreach (COMPLAINT_CATEGORIES as $key => $label): ?>
                            <option value="<?= e($key) ?>" <?= $oldKategori === $key ? 'selected' : '' ?>><?= e($label) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <?php if (isset($errors['kategori'])): ?>
                        <p id="err-kategori" class="field-error"><?= e($errors['kategori']) ?></p>
                    <?php endif; ?>
                </div>

                <div class="form-group <?= isset($errors['waktu_kejadian']) ? 'has-error' : '' ?>">
                    <label for="waktu_kejadian">Waktu Kejadian <span class="required-mark" aria-hidden="true">*</span></label>
                    <input
                        type="datetime-local"
                        id="waktu_kejadian"
                        name="waktu_kejadian"
                        value="<?= e($oldWaktu) ?>"
                        max="<?= e(date('Y-m-d\TH:i')) ?>"
                        required
                        aria-invalid="<?= isset($errors['waktu_kejadian']) ? 'true' : 'false' ?>"
                        <?= isset($errors['waktu_kejadian']) ? 'aria-describedby="err-waktu_kejadian"' : '' ?>>
                    <?php if (isset($errors['waktu_kejadian'])): ?>
                        <p id="err-waktu_kejadian" class="field-error"><?= e($errors['waktu_kejadian']) ?></p>
                    <?php endif; ?>
                </div>
            </div>

            <div class="form-group <?= isset($errors['lokasi_kejadian']) ? 'has-error' : '' ?>">
                <label for="lokasi_kejadian">Lokasi Kejadian <span class="required-mark" aria-hidden="true">*</span></label>
                <input
                    type="text"
                    id="lokasi_kejadian"
                    name="lokasi_kejadian"
                    value="<?= e(Session::old('lokasi_kejadian')) ?>"
                    placeholder="Contoh: Depan rumah No. 8, Gang Melati RT 02 RW 11"
                    maxlength="200"
                    required
                    aria-invalid="<?= isset($errors['lokasi_kejadian']) ? 'true' : 'false' ?>"
                    <?= isset($errors['lokasi_kejadian']) ? 'aria-describedby="err-lokasi_kejadian"' : '' ?>>
                <?php if (isset($errors['lokasi_kejadian'])): ?>
                    <p id="err-lokasi_kejadian" class="field-error"><?= e($errors['lokasi_kejadian']) ?></p>
                <?php endif; ?>
            </div>

            <div class="form-group <?= isset($errors['uraian']) ? 'has-error' : '' ?>">
                <label for="uraian">Uraian Kejadian <span class="required-mark" aria-hidden="true">*</span></label>
                <textarea
                    id="uraian"
                    name="uraian"
                    rows="5"
                    maxlength="3000"
                    data-char-count="uraian-counter"
                    placeholder="Jelaskan kronologi, kondisi yang terjadi, dan hal yang perlu ditindaklanjuti pengurus RT..."
                    required
                    aria-invalid="<?= isset($errors['uraian']) ? 'true' : 'false' ?>"
                    aria-describedby="uraian-counter <?= isset($errors['uraian']) ? 'err-uraian' : '' ?>"><?= e(Session::old('uraian')) ?></textarea>
                <div class="field-meta">
                    <span class="field-hint">Minimal 15 karakter.</span>
                    <span id="uraian-counter" class="char-counter">0 / 3000</span>
                </div>
                <?php if (isset($errors['uraian'])): ?>
                    <p id="err-uraian" class="field-error"><?= e($errors['uraian']) ?></p>
                <?php endif; ?>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Kirim Aduan</button>
                <a href="<?= e(app_url('warga/riwayat')) ?>" class="btn btn-outline">Batal</a>
            </div>
        </form>
    </div>

    <aside class="card guide-card" aria-labelledby="form-guide-title">
        <h2 id="form-guide-title">Informasi Pengiriman</h2>
        <ul class="plain-list">
            <li>Setelah menekan tombol Kirim Aduan, sistem menyimpan laporan dan menampilkan nomor ID aduan unik.</li>
            <li>Status awal setiap aduan yang masuk adalah <strong>Diterima</strong>.</li>
            <li>Identitas dan isi aduan Anda hanya dapat dilihat oleh Anda sendiri, Admin RT, dan pihak penerima apabila aduan diteruskan.</li>
        </ul>
    </aside>
</section>
