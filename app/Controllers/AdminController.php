<?php

declare(strict_types=1);

class AdminController extends Controller
{
    public function complaints(): void
    {
        $this->requireRole(['admin_rt']);

        $status = isset($_GET['status']) && is_string($_GET['status']) ? trim($_GET['status']) : '';
        $kategori = isset($_GET['kategori']) && is_string($_GET['kategori']) ? trim($_GET['kategori']) : '';
        $keyword = isset($_GET['q']) && is_string($_GET['q']) ? trim($_GET['q']) : '';

        $complaintModel = new Complaint();
        $aduanList = $complaintModel->findAllForAdmin(
            $status !== '' ? $status : null,
            $kategori !== '' ? $kategori : null,
            $keyword !== '' ? $keyword : null
        );
        $counts = $complaintModel->countByStatusForAdmin();

        $this->render('admin/complaints', [
            'pageTitle'      => 'Daftar Aduan RT 02 RW 11',
            'aduanList'      => $aduanList,
            'counts'         => $counts,
            'filterStatus'   => $status,
            'filterKategori' => $kategori,
            'filterKeyword'  => $keyword,
        ]);
    }

    public function detail(array $params): void
    {
        $this->requireRole(['admin_rt']);
        $id = (int) ($params['id'] ?? 0);
        if ($id <= 0) {
            $this->notFound();
        }

        $complaintModel = new Complaint();
        $aduan = $complaintModel->findById($id);
        if ($aduan === null) {
            $this->notFound('Data aduan tidak ditemukan.');
        }

        $logModel = new ComplaintLog();
        $this->render('admin/detail', [
            'pageTitle'     => 'Kelola Aduan ' . $aduan['kode_aduan'],
            'aduan'         => $aduan,
            'statusHistory' => $logModel->getStatusHistory($id),
            'followUps'     => $logModel->getFollowUps($id, false),
            'forwardings'   => $logModel->getForwardings($id),
            'responses'     => $logModel->getPartnerResponses($id),
        ]);
    }

    public function updateStatus(array $params): void
    {
        $admin = $this->requireRole(['admin_rt']);
        $id = (int) ($params['id'] ?? 0);
        $this->requirePostAndCsrf('admin/aduan/' . $id);

        $complaintModel = new Complaint();
        $aduan = $complaintModel->findById($id);
        if ($aduan === null) {
            $this->notFound('Aduan tidak ditemukan.');
        }

        $newStatus = trim((string) ($_POST['status'] ?? ''));
        $catatan = trim((string) ($_POST['catatan_status'] ?? ''));

        if ($newStatus === '' || !in_array($newStatus, COMPLAINT_STATUSES, true)) {
            Session::setErrors(['status' => 'Pilih status aduan terlebih dahulu sebelum menyimpan perubahan.']);
            Session::flash('error', 'Status belum dipilih atau tidak valid.');
            $this->redirect('admin/aduan/' . $id);
        }

        if (mb_strlen($catatan) > 255) {
            Session::setErrors(['catatan_status' => 'Ringkasan perubahan status maksimal 255 karakter.']);
            Session::flash('error', 'Ringkasan perubahan status terlalu panjang.');
            $this->redirect('admin/aduan/' . $id);
        }

        try {
            $complaintModel->updateStatus($id, $aduan['status'], $newStatus, $admin, $catatan);
            Session::flash('success', 'Status aduan berhasil diperbarui menjadi "' . $newStatus . '".');
        } catch (Throwable $e) {
            Session::flash('error', 'Pembaruan status gagal disimpan. Status sebelumnya tetap tercatat.');
        }

        $this->redirect('admin/aduan/' . $id);
    }

    public function addFollowUp(array $params): void
    {
        $admin = $this->requireRole(['admin_rt']);
        $id = (int) ($params['id'] ?? 0);
        $this->requirePostAndCsrf('admin/aduan/' . $id);

        $complaintModel = new Complaint();
        $aduan = $complaintModel->findById($id);
        if ($aduan === null) {
            $this->notFound('Aduan tidak ditemukan.');
        }

        $catatan = trim((string) ($_POST['catatan'] ?? ''));
        $tampilPelapor = isset($_POST['tampil_ke_pelapor']) && $_POST['tampil_ke_pelapor'] === '1';

        if ($catatan === '' || mb_strlen($catatan) > 2000) {
            Session::setErrors(['catatan' => 'Catatan tindak lanjut wajib diisi (maksimal 2000 karakter).']);
            Session::flash('error', 'Catatan tindak lanjut tidak boleh kosong.');
            $this->redirect('admin/aduan/' . $id);
        }

        try {
            $logModel = new ComplaintLog();
            $logModel->addFollowUp($id, $admin, $catatan, $tampilPelapor);
            Session::flash('success', 'Catatan tindak lanjut berhasil disimpan.');
        } catch (Throwable $e) {
            Session::flash('error', 'Catatan tindak lanjut gagal disimpan.');
        }

        $this->redirect('admin/aduan/' . $id);
    }

    public function forward(array $params): void
    {
        $admin = $this->requireRole(['admin_rt']);
        $id = (int) ($params['id'] ?? 0);
        $this->requirePostAndCsrf('admin/aduan/' . $id);

        $complaintModel = new Complaint();
        $aduan = $complaintModel->findById($id);
        if ($aduan === null) {
            $this->notFound('Aduan tidak ditemukan.');
        }

        $tujuanPeran = trim((string) ($_POST['tujuan_peran'] ?? ''));
        $tujuanKet = trim((string) ($_POST['tujuan_keterangan'] ?? ''));
        $tanggal = trim((string) ($_POST['tanggal_penerusan'] ?? ''));
        $catatan = trim((string) ($_POST['catatan_penerusan'] ?? ''));

        $errors = [];
        if ($tujuanPeran === '' || !array_key_exists($tujuanPeran, FORWARD_TARGETS)) {
            $errors['tujuan_peran'] = 'Pilih tujuan penerusan terlebih dahulu.';
        }

        $dt = DateTime::createFromFormat('Y-m-d', $tanggal);
        if ($tanggal === '' || $dt === false || $dt->format('Y-m-d') !== $tanggal) {
            $errors['tanggal_penerusan'] = 'Tanggal penerusan wajib diisi dengan format YYYY-MM-DD.';
        }

        if (mb_strlen($tujuanKet) > 150) {
            $errors['tujuan_keterangan'] = 'Keterangan tujuan maksimal 150 karakter.';
        }
        if (mb_strlen($catatan) > 2000) {
            $errors['catatan_penerusan'] = 'Catatan penerusan maksimal 2000 karakter.';
        }

        if (!empty($errors)) {
            Session::setErrors($errors);
            Session::setOld([
                'tujuan_peran'      => $tujuanPeran,
                'tujuan_keterangan' => $tujuanKet,
                'tanggal_penerusan' => $tanggal,
                'catatan_penerusan' => $catatan,
            ]);
            Session::flash('error', 'Penerusan aduan belum tersimpan. Periksa kembali tujuan dan tanggal penerusan.');
            $this->redirect('admin/aduan/' . $id);
        }

        try {
            $complaintModel->forwardComplaint(
                $id,
                $aduan['status'],
                $tujuanPeran,
                $tujuanKet,
                $tanggal,
                $catatan,
                $admin
            );
            Session::flash('success', 'Penerusan aduan berhasil dicatat dan status diubah menjadi "Diteruskan".');
        } catch (Throwable $e) {
            Session::flash('error', 'Penerusan aduan gagal disimpan.');
        }

        $this->redirect('admin/aduan/' . $id);
    }

    public function accounts(): void
    {
        $this->requireRole(['admin_rt']);

        $userModel = new User();
        $accounts = $userModel->allAccounts();
        $resetRequests = $userModel->getPasswordResetRequests();
        $issuedResetInfo = $_SESSION['issued_reset_info'] ?? null;
        unset($_SESSION['issued_reset_info']);

        $this->render('admin/accounts', [
            'pageTitle'       => 'Kelola Akun Pengguna',
            'accounts'        => $accounts,
            'resetRequests'   => $resetRequests,
            'issuedResetInfo' => $issuedResetInfo,
        ]);
    }

    public function storeAccount(): void
    {
        $admin = $this->requireRole(['admin_rt']);
        $this->requirePostAndCsrf('admin/akun');

        $nama = trim((string) ($_POST['nama_lengkap'] ?? ''));
        $peran = trim((string) ($_POST['peran'] ?? ''));
        $alamat = trim((string) ($_POST['alamat'] ?? ''));
        $teleponRaw = trim((string) ($_POST['nomor_telepon'] ?? ''));
        $teleponNorm = User::normalizePhone($teleponRaw);
        $sandi = (string) ($_POST['kata_sandi'] ?? '');

        $allowedRoles = ['admin_rt', 'ketua_rw', 'linmas', 'kepolisian'];
        $errors = [];

        if ($nama === '' || mb_strlen($nama) < 3 || mb_strlen($nama) > 120) {
            $errors['nama_lengkap'] = 'Nama lengkap wajib diisi (3 hingga 120 karakter).';
        }
        if (!in_array($peran, $allowedRoles, true)) {
            $errors['peran'] = 'Pilih peran Admin RT atau pihak penerima yang sah.';
        }
        if ($teleponNorm === '' || !preg_match('/^0[0-9]{8,14}$/', $teleponNorm)) {
            $errors['nomor_telepon'] = 'Masukkan nomor telepon valid (9 hingga 15 digit, diawali 0).';
        }
        if (strlen($sandi) < 6 || strlen($sandi) > 72) {
            $errors['kata_sandi'] = 'Kata sandi awal minimal 6 karakter.';
        }

        $userModel = new User();
        if (!isset($errors['nomor_telepon']) && $userModel->phoneExists($teleponNorm)) {
            $errors['nomor_telepon'] = 'Nomor telepon sudah terdaftar pada akun lain.';
        }

        if (!empty($errors)) {
            Session::setOld([
                'nama_lengkap'  => $nama,
                'peran'         => $peran,
                'alamat'        => $alamat,
                'nomor_telepon' => $teleponRaw,
            ]);
            Session::setErrors($errors);
            Session::flash('error', 'Akun baru belum tersimpan. Periksa kembali isian yang bermasalah.');
            $this->redirect('admin/akun');
        }

        $userModel->createManagedAccount([
            'nama_lengkap'  => $nama,
            'peran'         => $peran,
            'alamat'        => $alamat !== '' ? $alamat : 'RT 02 RW 11 Kelurahan Kebon Kangkung',
            'nomor_telepon' => $teleponNorm,
            'kata_sandi'    => $sandi,
        ], (int) $admin['id']);

        Session::flash('success', 'Akun baru dengan peran ' . (ROLE_LABELS[$peran] ?? $peran) . ' berhasil dibuat.');
        $this->redirect('admin/akun');
    }

    public function toggleAccountStatus(array $params): void
    {
        $admin = $this->requireRole(['admin_rt']);
        $targetId = (int) ($params['id'] ?? 0);
        $this->requirePostAndCsrf('admin/akun');

        if ($targetId <= 0) {
            $this->notFound('Akun tidak ditemukan.');
        }

        if ($targetId === (int) $admin['id']) {
            Session::flash('error', 'Anda tidak dapat menonaktifkan akun Anda sendiri yang sedang digunakan.');
            $this->redirect('admin/akun');
        }

        $userModel = new User();
        $targetUser = $userModel->findById($targetId);
        if ($targetUser === null) {
            $this->notFound('Akun tidak ditemukan.');
        }

        $nextStatus = ((int) $targetUser['status_aktif'] === 1) ? 0 : 1;
        $userModel->setActiveStatus($targetId, $nextStatus);

        $statusLabel = $nextStatus === 1 ? 'diaktifkan kembali' : 'dinonaktifkan';
        Session::flash('success', 'Akun "' . $targetUser['nama_lengkap'] . '" berhasil ' . $statusLabel . '.');
        $this->redirect('admin/akun');
    }

    public function issueResetCode(array $params): void
    {
        $admin = $this->requireRole(['admin_rt']);
        $requestId = (int) ($params['id'] ?? 0);
        $this->requirePostAndCsrf('admin/akun');

        if ($requestId <= 0) {
            $this->notFound('Permintaan reset tidak ditemukan.');
        }

        $userModel = new User();
        $req = $userModel->findResetRequestById($requestId);
        if ($req === null) {
            $this->notFound('Permintaan reset tidak ditemukan.');
        }

        if ((int) $req['status_aktif'] !== 1) {
            Session::flash('error', 'Akun pemohon berstatus nonaktif. Aktifkan akun terlebih dahulu sebelum menerbitkan kode reset.');
            $this->redirect('admin/akun');
        }

        $code = $userModel->issueResetCode($requestId, $admin);
        $_SESSION['issued_reset_info'] = [
            'nama_lengkap'  => $req['nama_lengkap'],
            'nomor_telepon' => $req['nomor_telepon'],
            'kode'          => $code,
        ];

        Session::flash('success', 'Kode reset kata sandi berhasil diterbitkan untuk ' . $req['nama_lengkap'] . '.');
        $this->redirect('admin/akun');
    }

    public function rejectResetRequest(array $params): void
    {
        $admin = $this->requireRole(['admin_rt']);
        $requestId = (int) ($params['id'] ?? 0);
        $this->requirePostAndCsrf('admin/akun');

        if ($requestId <= 0) {
            $this->notFound('Permintaan reset tidak ditemukan.');
        }

        $userModel = new User();
        $req = $userModel->findResetRequestById($requestId);
        if ($req === null) {
            $this->notFound('Permintaan reset tidak ditemukan.');
        }

        $userModel->rejectResetRequest($requestId, $admin);
        Session::flash('info', 'Permintaan reset kata sandi untuk ' . $req['nama_lengkap'] . ' telah ditandai ditolak.');
        $this->redirect('admin/akun');
    }

    public function resetUserPassword(array $params): void
    {
        $admin = $this->requireRole(['admin_rt']);
        $targetId = (int) ($params['id'] ?? 0);
        $this->requirePostAndCsrf('admin/akun');

        if ($targetId <= 0) {
            $this->notFound('Akun tidak ditemukan.');
        }

        $userModel = new User();
        $targetUser = $userModel->findById($targetId);
        if ($targetUser === null) {
            $this->notFound('Akun tidak ditemukan.');
        }

        $newPassword = (string) ($_POST['kata_sandi_sementara'] ?? '');
        if (strlen($newPassword) < 6 || strlen($newPassword) > 72) {
            Session::flash('error', 'Kata sandi baru minimal 6 karakter.');
            $this->redirect('admin/akun');
        }

        $userModel->updatePassword($targetId, $newPassword);
        $userModel->markUserResetRequestsDone($targetId, $admin);

        Session::flash('success', 'Kata sandi untuk akun "' . $targetUser['nama_lengkap'] . '" berhasil diperbarui.');
        $this->redirect('admin/akun');
    }

    public function backupPage(): void
    {
        $this->requireRole(['admin_rt']);
        $backupModel = new Backup();

        $this->render('admin/backup', [
            'pageTitle'   => 'Cadangan Basis Data',
            'tableCounts' => $backupModel->getTableCounts(),
        ]);
    }

    public function downloadBackup(): void
    {
        $this->requireRole(['admin_rt']);
        $this->requirePostAndCsrf('admin/cadangan');

        $backupModel = new Backup();
        $sql = $backupModel->generateSqlDump();
        $filename = 'cadangan-aduanwarga-' . date('Ymd-His') . '.sql';

        header('Content-Type: application/sql; charset=utf-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Content-Length: ' . strlen($sql));
        header('Cache-Control: no-store, no-cache, must-revalidate');
        echo $sql;
        exit;
    }
}
