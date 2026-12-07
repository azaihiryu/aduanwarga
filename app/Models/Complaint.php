<?php

declare(strict_types=1);

class Complaint extends Model
{
    public function create(int $pelaporId, string $pelaporNama, array $data): array
    {
        $this->db->beginTransaction();
        try {
            $tempCode = 'TMP-' . bin2hex(random_bytes(8));
            $stmt = $this->db->prepare(
                'INSERT INTO aduan (kode_aduan, pelapor_id, judul, kategori, uraian, lokasi_kejadian, waktu_kejadian, status)
                 VALUES (:kode, :pelapor_id, :judul, :kategori, :uraian, :lokasi, :waktu_kejadian, :status)'
            );
            $stmt->execute([
                ':kode'           => $tempCode,
                ':pelapor_id'     => $pelaporId,
                ':judul'          => trim($data['judul']),
                ':kategori'       => $data['kategori'],
                ':uraian'         => trim($data['uraian']),
                ':lokasi'         => trim($data['lokasi_kejadian']),
                ':waktu_kejadian' => $data['waktu_kejadian'],
                ':status'         => 'Diterima',
            ]);

            $id = (int) $this->db->lastInsertId();
            $kodeAduan = sprintf('ADU-%s-%04d', date('Ymd'), $id);

            $update = $this->db->prepare('UPDATE aduan SET kode_aduan = :kode WHERE id = :id');
            $update->execute([':kode' => $kodeAduan, ':id' => $id]);

            $log = $this->db->prepare(
                'INSERT INTO riwayat_status_aduan (aduan_id, status_lama, status_baru, diubah_oleh_id, diubah_oleh_nama, catatan)
                 VALUES (:aduan_id, NULL, :status_baru, :user_id, :user_nama, :catatan)'
            );
            $log->execute([
                ':aduan_id'    => $id,
                ':status_baru' => 'Diterima',
                ':user_id'     => $pelaporId,
                ':user_nama'   => $pelaporNama,
                ':catatan'     => 'Aduan dikirim oleh warga dan dicatat ke sistem.',
            ]);

            $this->db->commit();
            return ['id' => $id, 'kode_aduan' => $kodeAduan];
        } catch (Throwable $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $e;
        }
    }

    public function findById(int $id): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT a.*, p.nama_lengkap AS pelapor_nama, p.alamat AS pelapor_alamat, p.nomor_telepon AS pelapor_telepon
             FROM aduan a
             INNER JOIN pengguna p ON p.id = a.pelapor_id
             WHERE a.id = :id
             LIMIT 1'
        );
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function findByCodeAndCitizen(string $kodeAduan, int $pelaporId): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT * FROM aduan WHERE kode_aduan = :kode AND pelapor_id = :pelapor_id LIMIT 1'
        );
        $stmt->execute([
            ':kode'       => $kodeAduan,
            ':pelapor_id' => $pelaporId,
        ]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function findByCitizen(int $pelaporId, ?string $statusFilter = null): array
    {
        $sql = 'SELECT id, kode_aduan, judul, kategori, lokasi_kejadian, waktu_kejadian, status, tujuan_penerusan, waktu_pengiriman, waktu_pembaruan
                FROM aduan
                WHERE pelapor_id = :pelapor_id';
        $params = [':pelapor_id' => $pelaporId];

        if ($statusFilter !== null && in_array($statusFilter, COMPLAINT_STATUSES, true)) {
            $sql .= ' AND status = :status';
            $params[':status'] = $statusFilter;
        }

        $sql .= ' ORDER BY waktu_pengiriman DESC, id DESC';
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function countByStatusForCitizen(int $pelaporId): array
    {
        $counts = array_fill_keys(COMPLAINT_STATUSES, 0);
        $counts['total'] = 0;

        $stmt = $this->db->prepare(
            'SELECT status, COUNT(*) AS jumlah FROM aduan WHERE pelapor_id = :pelapor_id GROUP BY status'
        );
        $stmt->execute([':pelapor_id' => $pelaporId]);
        foreach ($stmt->fetchAll() as $row) {
            $counts[$row['status']] = (int) $row['jumlah'];
            $counts['total'] += (int) $row['jumlah'];
        }
        return $counts;
    }

    public function findAllForAdmin(?string $status = null, ?string $kategori = null, ?string $keyword = null): array
    {
        $sql = 'SELECT a.id, a.kode_aduan, a.judul, a.kategori, a.lokasi_kejadian, a.waktu_kejadian,
                       a.status, a.tujuan_penerusan, a.waktu_pengiriman, a.waktu_pembaruan,
                       p.nama_lengkap AS pelapor_nama, p.nomor_telepon AS pelapor_telepon
                FROM aduan a
                INNER JOIN pengguna p ON p.id = a.pelapor_id
                WHERE 1=1';
        $params = [];

        if ($status !== null && in_array($status, COMPLAINT_STATUSES, true)) {
            $sql .= ' AND a.status = :status';
            $params[':status'] = $status;
        }

        if ($kategori !== null && array_key_exists($kategori, COMPLAINT_CATEGORIES)) {
            $sql .= ' AND a.kategori = :kategori';
            $params[':kategori'] = $kategori;
        }

        if ($keyword !== null && trim($keyword) !== '') {
            $sql .= ' AND (a.kode_aduan LIKE :kw1 OR a.judul LIKE :kw2 OR a.lokasi_kejadian LIKE :kw3 OR p.nama_lengkap LIKE :kw4)';
            $like = '%' . trim($keyword) . '%';
            $params[':kw1'] = $like;
            $params[':kw2'] = $like;
            $params[':kw3'] = $like;
            $params[':kw4'] = $like;
        }

        $sql .= ' ORDER BY a.waktu_pengiriman DESC, a.id DESC';
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function countByStatusForAdmin(): array
    {
        $counts = array_fill_keys(COMPLAINT_STATUSES, 0);
        $counts['total'] = 0;

        $stmt = $this->db->query('SELECT status, COUNT(*) AS jumlah FROM aduan GROUP BY status');
        foreach ($stmt->fetchAll() as $row) {
            $counts[$row['status']] = (int) $row['jumlah'];
            $counts['total'] += (int) $row['jumlah'];
        }
        return $counts;
    }

    public function findForwardedToPartner(string $partnerRole, ?string $status = null): array
    {
        $sql = 'SELECT a.id, a.kode_aduan, a.judul, a.kategori, a.lokasi_kejadian, a.waktu_kejadian,
                       a.status, a.tujuan_penerusan, a.waktu_pengiriman, a.waktu_pembaruan,
                       p.nama_lengkap AS pelapor_nama
                FROM aduan a
                INNER JOIN pengguna p ON p.id = a.pelapor_id
                WHERE a.tujuan_penerusan = :partner_role';
        $params = [':partner_role' => $partnerRole];

        if ($status !== null && in_array($status, COMPLAINT_STATUSES, true)) {
            $sql .= ' AND a.status = :status';
            $params[':status'] = $status;
        }

        $sql .= ' ORDER BY a.waktu_pembaruan DESC, a.id DESC';
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function countForPartner(string $partnerRole): array
    {
        $stmt = $this->db->prepare(
            'SELECT
                COUNT(*) AS total,
                SUM(CASE WHEN EXISTS (SELECT 1 FROM respons_penerima rp WHERE rp.aduan_id = a.id AND rp.penerima_peran = :role_match) THEN 1 ELSE 0 END) AS sudah_direspons
             FROM aduan a
             WHERE a.tujuan_penerusan = :partner_role'
        );
        $stmt->execute([
            ':role_match'   => $partnerRole,
            ':partner_role' => $partnerRole,
        ]);
        $row = $stmt->fetch();
        $total = (int) ($row['total'] ?? 0);
        $responded = (int) ($row['sudah_direspons'] ?? 0);
        return [
            'total'           => $total,
            'sudah_direspons' => $responded,
            'menunggu'        => max(0, $total - $responded),
        ];
    }

    public function updateStatus(int $aduanId, string $oldStatus, string $newStatus, array $actor, ?string $catatan = null): void
    {
        $this->db->beginTransaction();
        try {
            $stmt = $this->db->prepare(
                'UPDATE aduan SET status = :status, waktu_pembaruan = NOW() WHERE id = :id'
            );
            $stmt->execute([
                ':status' => $newStatus,
                ':id'     => $aduanId,
            ]);

            $log = $this->db->prepare(
                'INSERT INTO riwayat_status_aduan (aduan_id, status_lama, status_baru, diubah_oleh_id, diubah_oleh_nama, catatan)
                 VALUES (:aduan_id, :status_lama, :status_baru, :user_id, :user_nama, :catatan)'
            );
            $log->execute([
                ':aduan_id'    => $aduanId,
                ':status_lama' => $oldStatus,
                ':status_baru' => $newStatus,
                ':user_id'     => (int) $actor['id'],
                ':user_nama'   => $actor['nama_lengkap'],
                ':catatan'     => $catatan !== null && trim($catatan) !== '' ? trim($catatan) : null,
            ]);

            $this->db->commit();
        } catch (Throwable $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $e;
        }
    }

    public function forwardComplaint(
        int $aduanId,
        string $oldStatus,
        string $tujuanPeran,
        ?string $tujuanKeterangan,
        string $tanggalPenerusan,
        ?string $catatanPenerusan,
        array $actor
    ): void {
        $this->db->beginTransaction();
        try {
            $stmt = $this->db->prepare(
                'UPDATE aduan
                 SET status = :status, tujuan_penerusan = :tujuan, waktu_pembaruan = NOW()
                 WHERE id = :id'
            );
            $stmt->execute([
                ':status' => 'Diteruskan',
                ':tujuan' => $tujuanPeran,
                ':id'     => $aduanId,
            ]);

            $insertFwd = $this->db->prepare(
                'INSERT INTO penerusan_aduan
                 (aduan_id, tujuan_peran, tujuan_keterangan, tanggal_penerusan, catatan_penerusan, diteruskan_oleh_id, diteruskan_oleh_nama)
                 VALUES (:aduan_id, :tujuan_peran, :tujuan_ket, :tanggal, :catatan, :user_id, :user_nama)'
            );
            $insertFwd->execute([
                ':aduan_id'     => $aduanId,
                ':tujuan_peran' => $tujuanPeran,
                ':tujuan_ket'   => $tujuanKeterangan !== null && trim($tujuanKeterangan) !== '' ? trim($tujuanKeterangan) : null,
                ':tanggal'      => $tanggalPenerusan,
                ':catatan'      => $catatanPenerusan !== null && trim($catatanPenerusan) !== '' ? trim($catatanPenerusan) : null,
                ':user_id'      => (int) $actor['id'],
                ':user_nama'    => $actor['nama_lengkap'],
            ]);

            $labelTujuan = FORWARD_TARGETS[$tujuanPeran] ?? $tujuanPeran;
            $log = $this->db->prepare(
                'INSERT INTO riwayat_status_aduan (aduan_id, status_lama, status_baru, diubah_oleh_id, diubah_oleh_nama, catatan)
                 VALUES (:aduan_id, :status_lama, :status_baru, :user_id, :user_nama, :catatan)'
            );
            $log->execute([
                ':aduan_id'    => $aduanId,
                ':status_lama' => $oldStatus,
                ':status_baru' => 'Diteruskan',
                ':user_id'     => (int) $actor['id'],
                ':user_nama'   => $actor['nama_lengkap'],
                ':catatan'     => 'Diteruskan ke: ' . $labelTujuan . ' (Tanggal: ' . $tanggalPenerusan . ')',
            ]);

            $this->db->commit();
        } catch (Throwable $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $e;
        }
    }
}
