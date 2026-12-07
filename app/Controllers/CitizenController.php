<?php

declare(strict_types=1);

class CitizenController extends Controller
{
    public function create(): void
    {
        $this->requireRole(['warga']);

        $this->render('citizen/create', [
            'pageTitle' => 'Buat Aduan Warga',
        ]);
    }

    public function store(): void
    {
        $user = $this->requireRole(['warga']);
        $this->requirePostAndCsrf('warga/buat-aduan');

        $judul = trim((string) ($_POST['judul'] ?? ''));
        $kategori = trim((string) ($_POST['kategori'] ?? ''));
        $uraian = trim((string) ($_POST['uraian'] ?? ''));
        $lokasi = trim((string) ($_POST['lokasi_kejadian'] ?? ''));
        $waktuInput = trim((string) ($_POST['waktu_kejadian'] ?? ''));

        $errors = [];

        if ($judul === '' || mb_strlen($judul) < 5 || mb_strlen($judul) > 150) {
            $errors['judul'] = 'Judul aduan wajib diisi (5 hingga 150 karakter).';
        }
        if (!array_key_exists($kategori, COMPLAINT_CATEGORIES)) {
            $errors['kategori'] = 'Pilih kategori aduan yang tersedia.';
        }
        if ($uraian === '' || mb_strlen($uraian) < 15 || mb_strlen($uraian) > 3000) {
            $errors['uraian'] = 'Uraian kejadian wajib diisi dengan jelas (15 hingga 3000 karakter).';
        }
        if ($lokasi === '' || mb_strlen($lokasi) < 5 || mb_strlen($lokasi) > 200) {
            $errors['lokasi_kejadian'] = 'Lokasi kejadian wajib diisi (5 hingga 200 karakter).';
        }

        $waktuFormatted = null;
        if ($waktuInput === '') {
            $errors['waktu_kejadian'] = 'Waktu kejadian wajib diisi.';
        } else {
            $dt = DateTime::createFromFormat('Y-m-d\TH:i', $waktuInput)
                ?: DateTime::createFromFormat('Y-m-d H:i', $waktuInput);
            if ($dt === false) {
                $errors['waktu_kejadian'] = 'Format tanggal dan waktu kejadian tidak valid.';
            } elseif ($dt->getTimestamp() > (time() + 300)) {
                $errors['waktu_kejadian'] = 'Waktu kejadian tidak boleh melampaui waktu saat ini.';
            } else {
                $waktuFormatted = $dt->format('Y-m-d H:i:s');
            }
        }

        if (!empty($errors)) {
            Session::setOld([
                'judul'           => $judul,
                'kategori'        => $kategori,
                'uraian'          => $uraian,
                'lokasi_kejadian' => $lokasi,
                'waktu_kejadian'  => $waktuInput,
            ]);
            Session::setErrors($errors);
            Session::flash('error', 'Aduan belum dikirim. Lengkapi atau perbaiki kolom yang ditandai.');
            $this->redirect('warga/buat-aduan');
        }

        try {
            $complaintModel = new Complaint();
            $created = $complaintModel->create((int) $user['id'], $user['nama_lengkap'], [
                'judul'           => $judul,
                'kategori'        => $kategori,
                'uraian'          => $uraian,
                'lokasi_kejadian' => $lokasi,
                'waktu_kejadian'  => $waktuFormatted,
            ]);
        } catch (Throwable $e) {
            Session::setOld([
                'judul'           => $judul,
                'kategori'        => $kategori,
                'uraian'          => $uraian,
                'lokasi_kejadian' => $lokasi,
                'waktu_kejadian'  => $waktuInput,
            ]);
            Session::flash('error', 'Aduan belum berhasil dikirim karena kendala penyimpanan basis data. Silakan coba kembali.');
            $this->redirect('warga/buat-aduan');
        }

        $_SESSION['last_submitted_code'] = $created['kode_aduan'];
        $this->redirect('warga/konfirmasi');
    }

    public function confirm(): void
    {
        $user = $this->requireRole(['warga']);
        $kode = $_SESSION['last_submitted_code'] ?? ($_GET['kode'] ?? null);

        if (!is_string($kode) || $kode === '') {
            $this->redirect('warga/riwayat');
        }

        $complaintModel = new Complaint();
        $aduan = $complaintModel->findByCodeAndCitizen($kode, (int) $user['id']);
        if ($aduan === null) {
            $this->redirect('warga/riwayat');
        }

        unset($_SESSION['last_submitted_code']);

        $this->render('citizen/confirm', [
            'pageTitle' => 'Konfirmasi Aduan Terkirim',
            'aduan'     => $aduan,
        ]);
    }

    public function history(): void
    {
        $user = $this->requireRole(['warga']);
        $statusFilter = isset($_GET['status']) && is_string($_GET['status']) ? $_GET['status'] : '';
        if ($statusFilter !== '' && !in_array($statusFilter, COMPLAINT_STATUSES, true)) {
            $statusFilter = '';
        }

        $complaintModel = new Complaint();
        $aduanList = $complaintModel->findByCitizen((int) $user['id'], $statusFilter !== '' ? $statusFilter : null);
        $counts = $complaintModel->countByStatusForCitizen((int) $user['id']);

        $this->render('citizen/history', [
            'pageTitle'    => 'Riwayat Aduan Saya',
            'aduanList'    => $aduanList,
            'counts'       => $counts,
            'statusFilter' => $statusFilter,
        ]);
    }

    public function detail(array $params): void
    {
        $user = $this->requireRole(['warga']);
        $id = (int) ($params['id'] ?? 0);
        if ($id <= 0) {
            $this->notFound();
        }

        $complaintModel = new Complaint();
        $aduan = $complaintModel->findById($id);
        if ($aduan === null) {
            $this->notFound('Aduan tidak ditemukan.');
        }

        // Terapkan pembatasan privasi BR-03 dan NFR-03: warga hanya melihat aduannya sendiri.
        if ((int) $aduan['pelapor_id'] !== (int) $user['id']) {
            $this->denyAccess('Anda tidak berhak melihat detail atau identitas aduan milik warga lain.');
        }

        $logModel = new ComplaintLog();
        $this->render('citizen/detail', [
            'pageTitle'     => 'Detail Aduan ' . $aduan['kode_aduan'],
            'aduan'         => $aduan,
            'statusHistory' => $logModel->getStatusHistory($id),
            'followUps'     => $logModel->getFollowUps($id, true),
            'forwardings'   => $logModel->getForwardings($id),
            'responses'     => $logModel->getPartnerResponses($id),
        ]);
    }
}
