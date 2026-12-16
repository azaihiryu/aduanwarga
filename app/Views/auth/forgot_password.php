<section class="auth-section" aria-labelledby="forgot-heading">
    <div class="auth-card card">
        <div class="auth-header">
            <h1 id="forgot-heading">Lupa Kata Sandi</h1>
            <p class="auth-subtitle">Ajukan permintaan pengaturan ulang kata sandi menggunakan nomor telepon terdaftar. Admin RT 02 RW 11 akan memverifikasi identitas Anda dan menerbitkan kode reset.</p>
        </div>

        <form action="<?= e(app_url('lupa-kata-sandi')) ?>" method="post" class="stack-form" data-submit-label="Mengirim permintaan..." novalidate>
            <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">

            <div class="form-group <?= isset($errors['nomor_telepon']) ? 'has-error' : '' ?>">
                <label for="nomor_telepon">Nomor Telepon Terdaftar</label>
                <input
                    type="tel"
                    id="nomor_telepon"
                    name="nomor_telepon"
                    value="<?= e(Session::old('nomor_telepon')) ?>"
                    placeholder="Contoh: 081234567890"
                    autocomplete="tel"
                    inputmode="tel"
                    required
                    aria-invalid="<?= isset($errors['nomor_telepon']) ? 'true' : 'false' ?>"
                    <?= isset($errors['nomor_telepon']) ? 'aria-describedby="err-nomor_telepon"' : '' ?>>
                <?php if (isset($errors['nomor_telepon'])): ?>
                    <p id="err-nomor_telepon" class="field-error"><?= e($errors['nomor_telepon']) ?></p>
                <?php endif; ?>
            </div>

            <div class="form-group <?= isset($errors['catatan_pemohon']) ? 'has-error' : '' ?>">
                <label for="catatan_pemohon">Keterangan Tambahan (Opsional)</label>
                <input
                    type="text"
                    id="catatan_pemohon"
                    name="catatan_pemohon"
                    value="<?= e(Session::old('catatan_pemohon')) ?>"
                    maxlength="255"
                    placeholder="Contoh: Warga Gang Melati, lupa kata sandi masuk"
                    aria-invalid="<?= isset($errors['catatan_pemohon']) ? 'true' : 'false' ?>"
                    <?= isset($errors['catatan_pemohon']) ? 'aria-describedby="err-catatan_pemohon"' : '' ?>>
                <?php if (isset($errors['catatan_pemohon'])): ?>
                    <p id="err-catatan_pemohon" class="field-error"><?= e($errors['catatan_pemohon']) ?></p>
                <?php endif; ?>
            </div>

            <button type="submit" class="btn btn-primary btn-block">Kirim Permintaan Reset</button>
        </form>

        <div class="auth-footer">
            <p>Sudah memperoleh kode reset dari Admin RT? <a href="<?= e(app_url('reset-kata-sandi')) ?>">Atur Ulang Kata Sandi</a></p>
            <p class="auth-sublink">Ingat kata sandi Anda? <a href="<?= e(app_url('masuk')) ?>">Kembali ke Masuk</a></p>
        </div>
    </div>
</section>
