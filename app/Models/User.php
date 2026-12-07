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
}
