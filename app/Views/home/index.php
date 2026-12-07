<?php
$user = $currentUser ?? null;
$role = $user['peran'] ?? null;
?>
<section class="hero-split" aria-labelledby="home-heading">
    <div class="hero-copy">
        <p class="region-label">RT 02 RW 11 Kelurahan Kebon Kangkung</p>
        <h1 id="home-heading">Layanan Pencatatan Aduan Warga Berbasis Web</h1>
        <p class="lead-text">
            Sampaikan laporan gangguan ketertiban, keributan, atau kondisi lingkungan tidak kondusif secara tertulis tanpa harus selalu datang langsung ke rumah Ketua RT. Setiap aduan memperoleh nomor identitas unik dan catatan perkembangan penanganan.
        </p>

        <div class="hero-actions">
            <?php if ($role === 'warga'): ?>
                <a href="<?= e(app_url('warga/buat-aduan')) ?>" class="btn btn-primary">Buat Aduan Baru</a>
                <a href="<?= e(app_url('warga/riwayat')) ?>" class="btn btn-outline">Buka Riwayat Aduan</a>
            <?php elseif ($role === 'admin_rt'): ?>
                <a href="<?= e(app_url('admin/aduan')) ?>" class="btn btn-primary">Kelola Daftar Aduan</a>
                <a href="<?= e(app_url('admin/akun')) ?>" class="btn btn-outline">Kelola Akun Pengguna</a>
            <?php elseif ($role !== null): ?>
                <a href="<?= e(app_url('penerima/aduan')) ?>" class="btn btn-primary">Lihat Aduan Diteruskan</a>
            <?php else: ?>
                <a href="<?= e(app_url('masuk')) ?>" class="btn btn-primary">Masuk untuk Melapor</a>
                <a href="<?= e(app_url('daftar')) ?>" class="btn btn-outline">Daftar Akun Warga</a>
            <?php endif; ?>
        </div>
    </div>

    <aside class="civic-brief card" aria-labelledby="brief-heading">
        <h2 id="brief-heading" class="brief-heading">Tahap Penanganan Aduan</h2>
        <ol class="status-guide">
            <li>
                <span class="status-badge status-received"><span class="status-dot" aria-hidden="true"></span><span>Diterima</span></span>
                <span>Aduan tersimpan dengan ID unik dan menunggu pemeriksaan Admin RT.</span>
            </li>
            <li>
                <span class="status-badge status-processing"><span class="status-dot" aria-hidden="true"></span><span>Diproses</span></span>
                <span>Pengurus RT meninjau laporan dan mencatat langkah tindak lanjut.</span>
            </li>
            <li>
                <span class="status-badge status-forwarded"><span class="status-dot" aria-hidden="true"></span><span>Diteruskan</span></span>
                <span>Aduan diteruskan kepada Ketua RW, Satpam/Linmas, atau Kepolisian setempat.</span>
            </li>
            <li>
                <span class="status-badge status-done"><span class="status-dot" aria-hidden="true"></span><span>Selesai</span></span>
                <span>Penanganan dan catatan tindak lanjut telah selesai didokumentasikan.</span>
            </li>
        </ol>
        <p class="boundary-note">
            <strong>Catatan Batasan Layanan:</strong> Sistem ini berfungsi sebagai kanal pencatatan dan pemantauan status. Kondisi darurat yang membutuhkan penanganan segera tetap disampaikan langsung kepada pengurus RT atau pihak berwenang setempat.
        </p>
    </aside>
</section>

<section class="scope-section" aria-labelledby="scope-heading">
    <div class="scope-grid">
        <div class="scope-block">
            <h2 id="scope-heading">Jenis Aduan yang Dicatat</h2>
            <p class="section-desc">Formulir aduan menampung laporan permasalahan lingkungan sekitar RT 02 RW 11 secara terstruktur dalam tiga langkah: isi formulir, kirim aduan, dan simpan ID aduan pada halaman konfirmasi.</p>
            <ul class="plain-list">
                <li>Keributan atau gangguan ketertiban umum di sekitar permukiman.</li>
                <li>Keamanan lingkungan yang memerlukan perhatian pengurus atau Linmas.</li>
                <li>Kondisi kebersihan dan lingkungan yang tidak kondusif.</li>
                <li>Kerusakan fasilitas umum dan penerangan jalan lingkungan.</li>
            </ul>
        </div>

        <div class="scope-block scope-privacy">
            <h2>Privasi dan Pembatasan Akses</h2>
            <dl class="role-directory">
                <div>
                    <dt>Warga / Pelapor</dt>
                    <dd>Mengirim aduan dan memantau status serta catatan tindak lanjut untuk aduan miliknya sendiri. Aduan warga lain tidak dapat diakses.</dd>
                </div>
                <div>
                    <dt>Admin RT (Ketua / Pengurus RT)</dt>
                    <dd>Memeriksa seluruh aduan lingkungan RT 02 RW 11, memperbarui status, mencatat tindak lanjut, meneruskan aduan, dan mengelola akun.</dd>
                </div>
                <div>
                    <dt>Pihak Penerima (Ketua RW, Linmas, Kepolisian)</dt>
                    <dd>Hanya melihat aduan yang secara khusus diteruskan kepadanya oleh Admin RT dan menambahkan respons tindak lanjut.</dd>
                </div>
            </dl>
        </div>
    </div>
</section>
