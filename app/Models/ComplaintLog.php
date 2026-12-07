<?php

declare(strict_types=1);

class ComplaintLog extends Model
{
    public function addFollowUp(int $aduanId, array $actor, string $catatan, bool $visibleToCitizen = true): void
    {
        $this->db->beginTransaction();
        try {
            $stmt = $this->db->prepare(
                'INSERT INTO tindak_lanjut_aduan (aduan_id, pencatat_id, pencatat_nama, catatan, tampil_ke_pelapor)
                 VALUES (:aduan_id, :pencatat_id, :pencatat_nama, :catatan, :tampil)'
            );
            $stmt->execute([
                ':aduan_id'      => $aduanId,
                ':pencatat_id'   => (int) $actor['id'],
                ':pencatat_nama' => $actor['nama_lengkap'],
                ':catatan'       => trim($catatan),
                ':tampil'        => $visibleToCitizen ? 1 : 0,
            ]);

            $touch = $this->db->prepare('UPDATE aduan SET waktu_pembaruan = NOW() WHERE id = :id');
            $touch->execute([':id' => $aduanId]);

            $this->db->commit();
        } catch (Throwable $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $e;
        }
    }

    public function addPartnerResponse(int $aduanId, array $actor, string $isiRespons): void
    {
        $this->db->beginTransaction();
        try {
            $stmt = $this->db->prepare(
                'INSERT INTO respons_penerima (aduan_id, penerima_id, penerima_nama, penerima_peran, isi_respons)
                 VALUES (:aduan_id, :penerima_id, :penerima_nama, :penerima_peran, :isi_respons)'
            );
            $stmt->execute([
                ':aduan_id'       => $aduanId,
                ':penerima_id'    => (int) $actor['id'],
                ':penerima_nama'  => $actor['nama_lengkap'],
                ':penerima_peran' => $actor['peran'],
                ':isi_respons'    => trim($isiRespons),
            ]);

            $touch = $this->db->prepare('UPDATE aduan SET waktu_pembaruan = NOW() WHERE id = :id');
            $touch->execute([':id' => $aduanId]);

            $this->db->commit();
        } catch (Throwable $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $e;
        }
    }

    public function getStatusHistory(int $aduanId): array
    {
        $stmt = $this->db->prepare(
            'SELECT * FROM riwayat_status_aduan WHERE aduan_id = :aduan_id ORDER BY dibuat_pada DESC, id DESC'
        );
        $stmt->execute([':aduan_id' => $aduanId]);
        return $stmt->fetchAll();
    }

    public function getFollowUps(int $aduanId, bool $onlyVisibleToCitizen = false): array
    {
        $sql = 'SELECT * FROM tindak_lanjut_aduan WHERE aduan_id = :aduan_id';
        if ($onlyVisibleToCitizen) {
            $sql .= ' AND tampil_ke_pelapor = 1';
        }
        $sql .= ' ORDER BY dibuat_pada DESC, id DESC';

        $stmt = $this->db->prepare($sql);
        $stmt->execute([':aduan_id' => $aduanId]);
        return $stmt->fetchAll();
    }

    public function getForwardings(int $aduanId): array
    {
        $stmt = $this->db->prepare(
            'SELECT * FROM penerusan_aduan WHERE aduan_id = :aduan_id ORDER BY dibuat_pada DESC, id DESC'
        );
        $stmt->execute([':aduan_id' => $aduanId]);
        return $stmt->fetchAll();
    }

    public function getPartnerResponses(int $aduanId): array
    {
        $stmt = $this->db->prepare(
            'SELECT * FROM respons_penerima WHERE aduan_id = :aduan_id ORDER BY dibuat_pada DESC, id DESC'
        );
        $stmt->execute([':aduan_id' => $aduanId]);
        return $stmt->fetchAll();
    }
}
