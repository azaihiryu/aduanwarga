<?php

declare(strict_types=1);

class PartnerController extends Controller
{
    public function complaints(): void
    {
        $user = $this->requireRole(PARTNER_ROLES);

        $status = isset($_GET['status']) && is_string($_GET['status']) ? trim($_GET['status']) : '';
        if ($status !== '' && !in_array($status, COMPLAINT_STATUSES, true)) {
            $status = '';
        }

        $complaintModel = new Complaint();
        $aduanList = $complaintModel->findForwardedToPartner($user['peran'], $status !== '' ? $status : null);
        $counts = $complaintModel->countForPartner($user['peran']);

        $this->render('partner/complaints', [
            'pageTitle'    => 'Aduan Diteruskan untuk ' . (ROLE_LABELS[$user['peran']] ?? $user['peran']),
            'aduanList'    => $aduanList,
            'counts'       => $counts,
            'filterStatus' => $status,
        ]);
    }

    public function detail(array $params): void
    {
        $user = $this->requireRole(PARTNER_ROLES);
        $id = (int) ($params['id'] ?? 0);
        if ($id <= 0) {
            $this->notFound();
        }

        $complaintModel = new Complaint();
        $aduan = $complaintModel->findById($id);
        if ($aduan === null) {
            $this->notFound('Aduan tidak ditemukan.');
        }

        // Terapkan pembatasan akses FR-09 & FR-10: hanya lihat aduan yang diteruskan ke perannya.
        if ($aduan['tujuan_penerusan'] !== $user['peran']) {
            $this->denyAccess('Aduan ini tidak diteruskan kepada pihak Anda sehingga tidak dapat diakses.');
        }

        $logModel = new ComplaintLog();
        $this->render('partner/detail', [
            'pageTitle'     => 'Detail Aduan Diteruskan ' . $aduan['kode_aduan'],
            'aduan'         => $aduan,
            'statusHistory' => $logModel->getStatusHistory($id),
            'followUps'     => $logModel->getFollowUps($id, true),
            'forwardings'   => $logModel->getForwardings($id),
            'responses'     => $logModel->getPartnerResponses($id),
        ]);
    }

    public function addResponse(array $params): void
    {
        $user = $this->requireRole(PARTNER_ROLES);
        $id = (int) ($params['id'] ?? 0);
        $this->requirePostAndCsrf('penerima/aduan/' . $id);

        $complaintModel = new Complaint();
        $aduan = $complaintModel->findById($id);
        if ($aduan === null) {
            $this->notFound('Aduan tidak ditemukan.');
        }

        if ($aduan['tujuan_penerusan'] !== $user['peran']) {
            $this->denyAccess('Anda tidak berhak memberikan respons pada aduan yang tidak diteruskan kepada pihak Anda.');
        }

        $isiRespons = trim((string) ($_POST['isi_respons'] ?? ''));
        if ($isiRespons === '' || mb_strlen($isiRespons) > 2000) {
            Session::setErrors(['isi_respons' => 'Respons tindak lanjut wajib diisi (maksimal 2000 karakter).']);
            Session::flash('error', 'Respons tidak boleh kosong.');
            $this->redirect('penerima/aduan/' . $id);
        }

        try {
            $logModel = new ComplaintLog();
            $logModel->addPartnerResponse($id, $user, $isiRespons);
            Session::flash('success', 'Respons tindak lanjut berhasil disimpan.');
        } catch (Throwable $e) {
            Session::flash('error', 'Respons gagal disimpan karena gangguan server.');
        }

        $this->redirect('penerima/aduan/' . $id);
    }
}
