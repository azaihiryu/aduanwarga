<section class="auth-section" aria-labelledby="login-heading">
    <div class="auth-card card">
        <div class="auth-header">
            <h1 id="login-heading">Masuk ke Sistem</h1>
            <p class="auth-subtitle">Gunakan nomor telepon dan kata sandi yang terdaftar pada sistem pengaduan RT 02 RW 11.</p>
        </div>

        <form action="<?= e(app_url('masuk')) ?>" method="post" class="stack-form" data-submit-label="Memeriksa akun..." novalidate>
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

            <div class="form-group <?= isset($errors['kata_sandi']) ? 'has-error' : '' ?>">
                <div class="label-row">
                    <label for="kata_sandi">Kata Sandi</label>
                    <a href="<?= e(app_url('lupa-kata-sandi')) ?>" class="forgot-link">Lupa kata sandi?</a>
                </div>
                <input
                    type="password"
                    id="kata_sandi"
                    name="kata_sandi"
                    autocomplete="current-password"
                    required
                    aria-invalid="<?= isset($errors['kata_sandi']) ? 'true' : 'false' ?>"
                    <?= isset($errors['kata_sandi']) ? 'aria-describedby="err-kata_sandi"' : '' ?>>
                <?php if (isset($errors['kata_sandi'])): ?>
                    <p id="err-kata_sandi" class="field-error"><?= e($errors['kata_sandi']) ?></p>
                <?php endif; ?>
            </div>

            <button type="submit" class="btn btn-primary btn-block">Masuk</button>
        </form>

        <div class="auth-footer">
            <p>Belum memiliki akun warga? <a href="<?= e(app_url('daftar')) ?>">Daftar Akun Warga</a></p>
            <p class="auth-sublink">Sudah menerima kode reset dari Admin RT? <a href="<?= e(app_url('reset-kata-sandi')) ?>">Atur Ulang Kata Sandi</a></p>
        </div>
    </div>
</section>
