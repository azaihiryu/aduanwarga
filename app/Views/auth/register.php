<section class="auth-section" aria-labelledby="register-heading">
    <div class="auth-card card auth-card-wide">
        <div class="auth-header">
            <h1 id="register-heading">Daftar Akun Warga</h1>
            <p class="auth-subtitle">Pendaftaran akun diperuntukkan bagi warga RT 02 RW 11 Kelurahan Kebon Kangkung untuk mengirim dan memantau aduan.</p>
        </div>

        <form action="<?= e(app_url('daftar')) ?>" method="post" class="stack-form" data-submit-label="Mendaftarkan akun..." novalidate>
            <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">

            <div class="form-group <?= isset($errors['nama_lengkap']) ? 'has-error' : '' ?>">
                <label for="nama_lengkap">Nama Lengkap</label>
                <input
                    type="text"
                    id="nama_lengkap"
                    name="nama_lengkap"
                    value="<?= e(Session::old('nama_lengkap')) ?>"
                    placeholder="Nama lengkap sesuai KTP/KK"
                    maxlength="120"
                    autocomplete="name"
                    required
                    aria-invalid="<?= isset($errors['nama_lengkap']) ? 'true' : 'false' ?>"
                    <?= isset($errors['nama_lengkap']) ? 'aria-describedby="err-nama_lengkap"' : '' ?>>
                <?php if (isset($errors['nama_lengkap'])): ?>
                    <p id="err-nama_lengkap" class="field-error"><?= e($errors['nama_lengkap']) ?></p>
                <?php endif; ?>
            </div>

            <div class="form-group <?= isset($errors['alamat']) ? 'has-error' : '' ?>">
                <label for="alamat">Alamat Rumah (RT 02 RW 11)</label>
                <input
                    type="text"
                    id="alamat"
                    name="alamat"
                    value="<?= e(Session::old('alamat')) ?>"
                    placeholder="Contoh: Gang Melati No. 14, RT 02 RW 11"
                    maxlength="255"
                    autocomplete="street-address"
                    required
                    aria-invalid="<?= isset($errors['alamat']) ? 'true' : 'false' ?>"
                    <?= isset($errors['alamat']) ? 'aria-describedby="err-alamat"' : '' ?>>
                <?php if (isset($errors['alamat'])): ?>
                    <p id="err-alamat" class="field-error"><?= e($errors['alamat']) ?></p>
                <?php endif; ?>
            </div>

            <div class="form-group <?= isset($errors['nomor_telepon']) ? 'has-error' : '' ?>">
                <label for="nomor_telepon">Nomor Telepon Aktif</label>
                <input
                    type="tel"
                    id="nomor_telepon"
                    name="nomor_telepon"
                    value="<?= e(Session::old('nomor_telepon')) ?>"
                    placeholder="Contoh: 081234567890"
                    maxlength="20"
                    autocomplete="tel"
                    inputmode="tel"
                    required
                    aria-invalid="<?= isset($errors['nomor_telepon']) ? 'true' : 'false' ?>"
                    <?= isset($errors['nomor_telepon']) ? 'aria-describedby="err-nomor_telepon"' : '' ?>>
                <p class="field-hint">Nomor telepon digunakan sebagai identitas masuk dan harus unik.</p>
                <?php if (isset($errors['nomor_telepon'])): ?>
                    <p id="err-nomor_telepon" class="field-error"><?= e($errors['nomor_telepon']) ?></p>
                <?php endif; ?>
            </div>

            <div class="form-row-2">
                <div class="form-group <?= isset($errors['kata_sandi']) ? 'has-error' : '' ?>">
                    <label for="kata_sandi">Kata Sandi</label>
                    <input
                        type="password"
                        id="kata_sandi"
                        name="kata_sandi"
                        minlength="6"
                        maxlength="72"
                        autocomplete="new-password"
                        required
                        aria-invalid="<?= isset($errors['kata_sandi']) ? 'true' : 'false' ?>"
                        <?= isset($errors['kata_sandi']) ? 'aria-describedby="err-kata_sandi"' : '' ?>>
                    <p class="field-hint">Minimal 6 karakter.</p>
                    <?php if (isset($errors['kata_sandi'])): ?>
                        <p id="err-kata_sandi" class="field-error"><?= e($errors['kata_sandi']) ?></p>
                    <?php endif; ?>
                </div>

                <div class="form-group <?= isset($errors['konfirmasi_sandi']) ? 'has-error' : '' ?>">
                    <label for="konfirmasi_sandi">Ulangi Kata Sandi</label>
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
            </div>

            <button type="submit" class="btn btn-primary btn-block">Daftar Akun Warga</button>
        </form>

        <div class="auth-footer">
            <p>Sudah memiliki akun? <a href="<?= e(app_url('masuk')) ?>">Masuk di sini</a></p>
        </div>
    </div>
</section>
