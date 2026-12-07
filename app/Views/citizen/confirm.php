<section class="confirm-section" aria-labelledby="confirm-heading">
    <div class="card confirm-card">
        <div class="confirm-badge">Aduan Berhasil Dikirim</div>
        <h1 id="confirm-heading">Laporan Anda Telah Dicatat</h1>
        <p class="confirm-lead">Simpan nomor identitas aduan di bawah ini sebagai bukti pencatatan dan untuk memantau perkembangan penanganan.</p>

        <div class="ticket-box">
            <span class="ticket-label">ID Aduan Unik</span>
            <strong class="ticket-code"><?= e($aduan['kode_aduan']) ?></strong>
            <div class="ticket-meta">
                <span>Status awal: <strong><?= e($aduan['status']) ?></strong></span>
                <span>Waktu kirim: <strong><?= e(format_datetime_id($aduan['waktu_pengiriman'])) ?></strong></span>
            </div>
        </div>

        <dl class="summary-dl">
            <div>
                <dt>Judul</dt>
                <dd><?= e($aduan['judul']) ?></dd>
            </div>
            <div>
                <dt>Kategori</dt>
                <dd><?= e(COMPLAINT_CATEGORIES[$aduan['kategori']] ?? $aduan['kategori']) ?></dd>
            </div>
            <div>
                <dt>Lokasi</dt>
                <dd><?= e($aduan['lokasi_kejadian']) ?></dd>
            </div>
        </dl>

        <div class="confirm-actions">
            <a href="<?= e(app_url('warga/aduan/' . $aduan['id'])) ?>" class="btn btn-primary">Lihat Detail Aduan</a>
            <a href="<?= e(app_url('warga/riwayat')) ?>" class="btn btn-outline">Buka Riwayat Aduan</a>
            <a href="<?= e(app_url('warga/buat-aduan')) ?>" class="btn btn-ghost">Kirim Aduan Lain</a>
        </div>
    </div>
</section>
