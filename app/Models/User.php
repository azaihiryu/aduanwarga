<?php

declare(strict_types=1);

class User extends Model
{
    public static function normalizePhone(string $phone): string
    {
        $cleaned = preg_replace('/[\s\-\.\(\)]+/', '', trim($phone)) ?? '';
        if (strpos($cleaned, '+62') === 0) {
            $cleaned = '0' . substr($cleaned, 3);
        }
        return $cleaned;
    }

    public function findByPhone(string $phone): ?array
    {
        $normalized = self::normalizePhone($phone);
        $stmt = $this->db->prepare(
            'SELECT id, nama_lengkap, alamat, nomor_telepon, kata_sandi_hash, peran, status_aktif, dibuat_pada
             FROM pengguna
             WHERE nomor_telepon = :telepon
             LIMIT 1'
        );
        $stmt->execute([':telepon' => $normalized]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function findById(int $id): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT id, nama_lengkap, alamat, nomor_telepon, peran, status_aktif, dibuat_pada
             FROM pengguna
             WHERE id = :id
             LIMIT 1'
        );
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function findActiveById(int $id): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT id, nama_lengkap, alamat, nomor_telepon, peran, status_aktif, dibuat_pada
             FROM pengguna
             WHERE id = :id AND status_aktif = 1
             LIMIT 1'
        );
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function phoneExists(string $phone): bool
    {
        $normalized = self::normalizePhone($phone);
        $stmt = $this->db->prepare('SELECT 1 FROM pengguna WHERE nomor_telepon = :telepon LIMIT 1');
        $stmt->execute([':telepon' => $normalized]);
        return (bool) $stmt->fetchColumn();
    }

    public function createCitizen(array $data): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO pengguna (nama_lengkap, alamat, nomor_telepon, kata_sandi_hash, peran, status_aktif)
             VALUES (:nama, :alamat, :telepon, :hash, :peran, 1)'
        );
        $stmt->execute([
            ':nama'    => trim($data['nama_lengkap']),
            ':alamat'  => trim($data['alamat']),
            ':telepon' => self::normalizePhone($data['nomor_telepon']),
            ':hash'    => password_hash($data['kata_sandi'], PASSWORD_BCRYPT),
            ':peran'   => 'warga',
        ]);
        return (int) $this->db->lastInsertId();
    }

    public function createManagedAccount(array $data, int $adminId): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO pengguna (nama_lengkap, alamat, nomor_telepon, kata_sandi_hash, peran, status_aktif, dibuat_oleh)
             VALUES (:nama, :alamat, :telepon, :hash, :peran, 1, :dibuat_oleh)'
        );
        $stmt->execute([
            ':nama'        => trim($data['nama_lengkap']),
            ':alamat'      => trim($data['alamat'] ?? ''),
            ':telepon'     => self::normalizePhone($data['nomor_telepon']),
            ':hash'        => password_hash($data['kata_sandi'], PASSWORD_BCRYPT),
            ':peran'       => $data['peran'],
            ':dibuat_oleh' => $adminId,
        ]);
        return (int) $this->db->lastInsertId();
    }

    public function allAccounts(): array
    {
        $stmt = $this->db->query(
            "SELECT p.id, p.nama_lengkap, p.alamat, p.nomor_telepon, p.peran, p.status_aktif, p.dibuat_pada,
                    pembuat.nama_lengkap AS dibuat_oleh_nama
             FROM pengguna p
             LEFT JOIN pengguna pembuat ON pembuat.id = p.dibuat_oleh
             ORDER BY FIELD(p.peran, 'admin_rt', 'ketua_rw', 'linmas', 'kepolisian', 'warga'), p.dibuat_pada DESC"
        );
        return $stmt->fetchAll();
    }

    public function setActiveStatus(int $userId, int $active): bool
    {
        $stmt = $this->db->prepare('UPDATE pengguna SET status_aktif = :aktif WHERE id = :id');
        return $stmt->execute([
            ':aktif' => $active ? 1 : 0,
            ':id'    => $userId,
        ]);
    }

    public function updatePassword(int $userId, string $newPassword): bool
    {
        $stmt = $this->db->prepare('UPDATE pengguna SET kata_sandi_hash = :hash WHERE id = :id');
        return $stmt->execute([
            ':hash' => password_hash($newPassword, PASSWORD_BCRYPT),
            ':id'   => $userId,
        ]);
    }

    public function createPasswordResetRequest(int $userId, string $phone, ?string $note = null): int
    {
        $normalized = self::normalizePhone($phone);
        $this->db->beginTransaction();
        try {
            // Batalkan permintaan lama yang masih menunggu agar hanya ada satu antrean aktif per pengguna.
            $cancelOld = $this->db->prepare(
                "UPDATE permintaan_reset_sandi
                 SET status = 'Ditolak'
                 WHERE pengguna_id = :uid AND status IN ('Menunggu', 'Kode Diterbitkan')"
            );
            $cancelOld->execute([':uid' => $userId]);

            $stmt = $this->db->prepare(
                "INSERT INTO permintaan_reset_sandi (pengguna_id, nomor_telepon, catatan_pemohon, status)
                 VALUES (:uid, :telepon, :catatan, 'Menunggu')"
            );
            $stmt->execute([
                ':uid'     => $userId,
                ':telepon' => $normalized,
                ':catatan' => ($note !== null && trim($note) !== '') ? trim($note) : null,
            ]);

            $id = (int) $this->db->lastInsertId();
            $this->db->commit();
            return $id;
        } catch (Throwable $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $e;
        }
    }

    public function getPasswordResetRequests(): array
    {
        $stmt = $this->db->query(
            "SELECT r.id, r.pengguna_id, r.nomor_telepon, r.catatan_pemohon, r.status,
                    r.diproses_oleh_nama, r.kedaluwarsa_pada, r.dibuat_pada, r.diperbarui_pada,
                    p.nama_lengkap, p.peran, p.status_aktif
             FROM permintaan_reset_sandi r
             INNER JOIN pengguna p ON p.id = r.pengguna_id
             ORDER BY FIELD(r.status, 'Menunggu', 'Kode Diterbitkan', 'Selesai', 'Ditolak'), r.dibuat_pada DESC
             LIMIT 30"
        );
        return $stmt->fetchAll();
    }

    public function findResetRequestById(int $requestId): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT r.*, p.nama_lengkap, p.peran, p.status_aktif
             FROM permintaan_reset_sandi r
             INNER JOIN pengguna p ON p.id = r.pengguna_id
             WHERE r.id = :id
             LIMIT 1'
        );
        $stmt->execute([':id' => $requestId]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function issueResetCode(int $requestId, array $admin): string
    {
        // Hindari karakter ambigu (0/O, 1/I/L) agar mudah dibaca warga dari papan atau pesan.
        $alphabet = '23456789ABCDEFGHJKMNPQRSTUVWXYZ';
        $code = '';
        for ($i = 0; $i < 8; $i++) {
            $code .= $alphabet[random_int(0, strlen($alphabet) - 1)];
        }

        $stmt = $this->db->prepare(
            "UPDATE permintaan_reset_sandi
             SET kode_reset_hash = :hash,
                 status = 'Kode Diterbitkan',
                 diproses_oleh_id = :admin_id,
                 diproses_oleh_nama = :admin_nama,
                 kedaluwarsa_pada = DATE_ADD(NOW(), INTERVAL 30 MINUTE)
             WHERE id = :id"
        );
        $stmt->execute([
            ':hash'       => password_hash($code, PASSWORD_BCRYPT),
            ':admin_id'   => (int) $admin['id'],
            ':admin_nama' => $admin['nama_lengkap'],
            ':id'         => $requestId,
        ]);

        return $code;
    }

    public function rejectResetRequest(int $requestId, array $admin): bool
    {
        $stmt = $this->db->prepare(
            "UPDATE permintaan_reset_sandi
             SET status = 'Ditolak',
                 kode_reset_hash = NULL,
                 diproses_oleh_id = :admin_id,
                 diproses_oleh_nama = :admin_nama
             WHERE id = :id"
        );
        return $stmt->execute([
            ':admin_id'   => (int) $admin['id'],
            ':admin_nama' => $admin['nama_lengkap'],
            ':id'         => $requestId,
        ]);
    }

    public function completeResetByCode(string $phone, string $code, string $newPassword): array
    {
        $normalized = self::normalizePhone($phone);
        $cleanCode = strtoupper(preg_replace('/\s+/', '', trim($code)) ?? '');

        $stmt = $this->db->prepare(
            "SELECT r.*, p.status_aktif
             FROM permintaan_reset_sandi r
             INNER JOIN pengguna p ON p.id = r.pengguna_id
             WHERE r.nomor_telepon = :telepon
               AND r.status = 'Kode Diterbitkan'
             ORDER BY r.id DESC
             LIMIT 1"
        );
        $stmt->execute([':telepon' => $normalized]);
        $row = $stmt->fetch();

        if (!$row || (int) $row['status_aktif'] !== 1) {
            return ['ok' => false, 'reason' => 'not_found'];
        }

        if (empty($row['kedaluwarsa_pada']) || strtotime($row['kedaluwarsa_pada']) < time()) {
            return ['ok' => false, 'reason' => 'expired'];
        }

        if (empty($row['kode_reset_hash']) || !password_verify($cleanCode, $row['kode_reset_hash'])) {
            return ['ok' => false, 'reason' => 'invalid_code'];
        }

        $this->db->beginTransaction();
        try {
            $updUser = $this->db->prepare('UPDATE pengguna SET kata_sandi_hash = :hash WHERE id = :uid');
            $updUser->execute([
                ':hash' => password_hash($newPassword, PASSWORD_BCRYPT),
                ':uid'  => (int) $row['pengguna_id'],
            ]);

            $updReq = $this->db->prepare(
                "UPDATE permintaan_reset_sandi
                 SET status = 'Selesai', kode_reset_hash = NULL
                 WHERE id = :id"
            );
            $updReq->execute([':id' => (int) $row['id']]);

            $this->db->commit();
            return ['ok' => true, 'reason' => ''];
        } catch (Throwable $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $e;
        }
    }

    public function markUserResetRequestsDone(int $userId, array $admin): void
    {
        $stmt = $this->db->prepare(
            "UPDATE permintaan_reset_sandi
             SET status = 'Selesai',
                 kode_reset_hash = NULL,
                 diproses_oleh_id = :admin_id,
                 diproses_oleh_nama = :admin_nama
             WHERE pengguna_id = :uid AND status IN ('Menunggu', 'Kode Diterbitkan')"
        );
        $stmt->execute([
            ':admin_id'   => (int) $admin['id'],
            ':admin_nama' => $admin['nama_lengkap'],
            ':uid'        => $userId,
        ]);
    }
}
