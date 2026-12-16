<section class="auth-section" aria-labelledby="reset-heading">
    <div class="auth-card card">
        <div class="auth-header">
            <h1 id="reset-heading">Atur Ulang Kata Sandi</h1>
            <p class="auth-subtitle">Masukkan nomor telepon terdaftar, kode reset 8 karakter yang diterbitkan oleh Admin RT, dan kata sandi baru Anda.</p>
        </div>

        <form action="<?= e(app_url('reset-kata-sandi')) ?>" method="post" class="stack-form" data-submit-label="Menyimpan kata sandi baru..." novalidate>
            <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">

            <div class="form-group <?= isset($errors['nomor_telepon']) ? 'has-error' : '' ?>">
                <label for="nomor_telepon">Nomor Telepon</label>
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

            <div class="form-group <?= isset($errors['kode_reset']) ? 'has-error' : '' ?>">
                <label for="kode_reset">Kode Reset dari Admin RT</label>
                <input
                    type="text"
                    id="kode_reset"
                    name="kode_reset"
                    value="<?= e(Session::old('kode_reset')) ?>"
                    placeholder="Contoh: RT4K9M2P"
                    maxlength="16"
                    autocomplete="one-time-code"
                    required
                    aria-invalid="<?= isset($errors['kode_reset']) ? 'true' : 'false' ?>"
                    <?= isset($errors['kode_reset']) ? 'aria-describedby="err-kode_reset"' : '' ?>>
                <p class="field-hint">Kode berlaku selama 30 menit setelah diterbitkan.</p>
                <?php if (isset($errors['kode_reset'])): ?>
                    <p id="err-kode_reset" class="field-error"><?= e($errors['kode_reset']) ?></p>
                <?php endif; ?>
            </div>

            <div class="form-group <?= isset($errors['kata_sandi_baru']) ? 'has-error' : '' ?>">
                <label for="kata_sandi_baru">Kata Sandi Baru</label>
                <input
                    type="password"
                    id="kata_sandi_baru"
                    name="kata_sandi_baru"
                    minlength="6"
                    maxlength="72"
                    autocomplete="new-password"
                    required
                    aria-invalid="<?= isset($errors['kata_sandi_baru']) ? 'true' : 'false' ?>"
                    <?= isset($errors['kata_sandi_baru']) ? 'aria-describedby="err-kata_sandi_baru"' : '' ?>>
                <p class="field-hint">Minimal 6 karakter.</p>
                <?php if (isset($errors['kata_sandi_baru'])): ?>
                    <p id="err-kata_sandi_baru" class="field-error"><?= e($errors['kata_sandi_baru']) ?></p>
                <?php endif; ?>
            </div>

            <div class="form-group <?= isset($errors['konfirmasi_sandi']) ? 'has-error' : '' ?>">
                <label for="konfirmasi_sandi">Ulangi Kata Sandi Baru</label>
                <input
                    type="password"
                    id="konfirmasi_sandi"
                    name="konfirmasi_sandi"
                    minlength="6"
                    maxlength="72"
                    autocomplete="new-password"
                    required
                    aria-invalid="<?= isset($errors['konfirmasi_sandi']) ? 'true' : 'false' ?>"
                    <?= isset($errors['konfirmasi_sandi']) ? 'aria-describedby="err-konfirmasi_sandi"' : '' ?>>
                <?php if (isset($errors['konfirmasi_sandi'])): ?>
                    <p id="err-konfirmasi_sandi" class="field-error"><?= e($errors['konfirmasi_sandi']) ?></p>
                <?php endif; ?>
            </div>

            <button type="submit" class="btn btn-primary btn-block">Simpan Kata Sandi Baru</button>
        </form>

        <div class="auth-footer">
            <p>Belum mengajukan permintaan reset? <a href="<?= e(app_url('lupa-kata-sandi')) ?>">Ajukan di Lupa Kata Sandi</a></p>
            <p class="auth-sublink"><a href="<?= e(app_url('masuk')) ?>">Kembali ke Masuk</a></p>
        </div>
    </div>
</section>
