<?php
$oldPeran = Session::old('peran');
$managedRoles = [
    'admin_rt'   => 'Admin RT',
    'ketua_rw'   => 'Ketua RW',
    'linmas'     => 'Satpam / Linmas',
    'kepolisian' => 'Kepolisian Setempat',
];
?>
<section class="page-head">
    <div>
        <h1>Kelola Akun Pengguna</h1>
        <p class="page-subtitle">Tambahkan akun Admin RT maupun Pihak Penerima, serta aktifkan atau nonaktifkan akun pengguna.</p>
    </div>
</section>

<div class="detail-grid accounts-layout">
    <aside class="detail-side">
        <section class="card detail-card" aria-labelledby="add-account-heading">
            <h2 id="add-account-heading">Tambah Akun Pengurus / Penerima</h2>
            <form action="<?= e(app_url('admin/akun/tambah')) ?>" method="post" class="stack-form" data-submit-label="Menyimpan akun..." novalidate>
                <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">

                <div class="form-group <?= isset($errors['nama_lengkap']) ? 'has-error' : '' ?>">
                    <label for="nama_lengkap">Nama Lengkap / Jabatan</label>
                    <input type="text" id="nama_lengkap" name="nama_lengkap" value="<?= e(Session::old('nama_lengkap')) ?>" maxlength="120" placeholder="Contoh: Sekretaris RT 02" required aria-invalid="<?= isset($errors['nama_lengkap']) ? 'true' : 'false' ?>">
                    <?php if (isset($errors['nama_lengkap'])): ?>
                        <p class="field-error"><?= e($errors['nama_lengkap']) ?></p>
                    <?php endif; ?>
                </div>

                <div class="form-group <?= isset($errors['peran']) ? 'has-error' : '' ?>">
                    <label for="peran">Peran Akun</label>
                    <select id="peran" name="peran" required aria-invalid="<?= isset($errors['peran']) ? 'true' : 'false' ?>">
                        <option value="">Pilih peran...</option>
                        <?php foreach ($managedRoles as $key => $label): ?>
                            <option value="<?= e($key) ?>" <?= $oldPeran === $key ? 'selected' : '' ?>><?= e($label) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <?php if (isset($errors['peran'])): ?>
                        <p class="field-error"><?= e($errors['peran']) ?></p>
                    <?php endif; ?>
                </div>

                <div class="form-group <?= isset($errors['nomor_telepon']) ? 'has-error' : '' ?>">
                    <label for="nomor_telepon">Nomor Telepon</label>
                    <input type="tel" id="nomor_telepon" name="nomor_telepon" value="<?= e(Session::old('nomor_telepon')) ?>" maxlength="20" placeholder="Contoh: 081234567891" inputmode="tel" required aria-invalid="<?= isset($errors['nomor_telepon']) ? 'true' : 'false' ?>">
                    <?php if (isset($errors['nomor_telepon'])): ?>
                        <p class="field-error"><?= e($errors['nomor_telepon']) ?></p>
                    <?php endif; ?>
                </div>

                <div class="form-group <?= isset($errors['alamat']) ? 'has-error' : '' ?>">
                    <label for="alamat">Alamat / Pos Tugas (Opsional)</label>
                    <input type="text" id="alamat" name="alamat" value="<?= e(Session::old('alamat')) ?>" maxlength="255" placeholder="Contoh: Pos Keamanan RW 11">
                </div>

                <div class="form-group <?= isset($errors['kata_sandi']) ? 'has-error' : '' ?>">
                    <label for="kata_sandi">Kata Sandi Awal</label>
                    <input type="password" id="kata_sandi" name="kata_sandi" minlength="6" maxlength="72" required aria-invalid="<?= isset($errors['kata_sandi']) ? 'true' : 'false' ?>">
                    <p class="field-hint">Minimal 6 karakter.</p>
                    <?php if (isset($errors['kata_sandi'])): ?>
                        <p class="field-error"><?= e($errors['kata_sandi']) ?></p>
                    <?php endif; ?>
                </div>

                <button type="submit" class="btn btn-primary btn-block">Tambah Akun</button>
            </form>
        </section>
    </aside>

    <div class="detail-main">
        <section class="card table-card" aria-labelledby="accounts-list-heading">
            <div class="card-header-bar">
                <h2 id="accounts-list-heading">Daftar Akun Terdaftar (<?= count($accounts) ?>)</h2>
            </div>

            <?php if (empty($accounts)): ?>
                <div class="empty-state">
                    <h3>Belum Ada Akun</h3>
                    <p>Tambahkan akun pengurus atau pihak penerima melalui formulir di samping.</p>
                </div>
            <?php else: ?>
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Nama &amp; Alamat</th>
                            <th>Nomor Telepon</th>
                            <th>Peran</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($accounts as $acc): ?>
                            <?php $isSelf = ((int) $acc['id'] === (int) ($currentUser['id'] ?? 0)); ?>
                            <?php $isActive = ((int) $acc['status_aktif'] === 1); ?>
                            <tr>
                                <td data-label="Nama &amp; Alamat">
                                    <div class="cell-title"><?= e($acc['nama_lengkap']) ?> <?= $isSelf ? '<span class="muted-inline">(Anda)</span>' : '' ?></div>
                                    <div class="cell-sub"><?= e($acc['alamat']) ?></div>
                                </td>
                                <td data-label="Nomor Telepon">
                                    <span class="code-text"><?= e($acc['nomor_telepon']) ?></span>
                                </td>
                                <td data-label="Peran">
                                    <?= e(ROLE_LABELS[$acc['peran']] ?? $acc['peran']) ?>
                                </td>
                                <td data-label="Status">
                                    <span class="account-badge <?= $isActive ? 'is-active' : 'is-inactive' ?>">
                                        <?= $isActive ? 'Aktif' : 'Nonaktif' ?>
                                    </span>
                                </td>
                                <td data-label="Aksi">
                                    <?php if ($isSelf): ?>
                                        <span class="muted-inline">Sedang dipakai</span>
                                    <?php else: ?>
                                        <form action="<?= e(app_url('admin/akun/' . $acc['id'] . '/status')) ?>" method="post">
                                            <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">
                                            <button type="submit" class="btn <?= $isActive ? 'btn-danger-outline' : 'btn-outline' ?> btn-sm">
                                                <?= $isActive ? 'Nonaktifkan' : 'Aktifkan' ?>
                                            </button>
                                        </form>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </section>
    </div>
</div>
