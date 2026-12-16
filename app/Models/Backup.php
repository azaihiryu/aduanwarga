<?php

declare(strict_types=1);

class Backup extends Model
{
    /**
     * Hasilkan berkas cadangan SQL seluruh tabel inti untuk Admin RT (NFR-08).
     */
    public function generateSqlDump(): string
    {
        $tables = [
            'pengguna',
            'aduan',
            'riwayat_status_aduan',
            'tindak_lanjut_aduan',
            'penerusan_aduan',
            'respons_penerima',
            'permintaan_reset_sandi',
        ];

        $out = [];
        $out[] = '-- Cadangan Basis Data Sistem Pengaduan Warga RT 02 RW 11';
        $out[] = '-- Dibuat pada: ' . date('Y-m-d H:i:s') . ' WIB';
        $out[] = 'SET NAMES utf8mb4;';
        $out[] = 'SET FOREIGN_KEY_CHECKS = 0;';
        $out[] = '';

        foreach ($tables as $table) {
            $createStmt = $this->db->query('SHOW CREATE TABLE `' . $table . '`');
            $createRow = $createStmt->fetch(PDO::FETCH_NUM);
            if ($createRow && isset($createRow[1])) {
                $out[] = 'DROP TABLE IF EXISTS `' . $table . '`;';
                $out[] = $createRow[1] . ';';
                $out[] = '';
            }

            $rowsStmt = $this->db->query('SELECT * FROM `' . $table . '`');
            $rows = $rowsStmt->fetchAll(PDO::FETCH_ASSOC);
            if (!empty($rows)) {
                $columns = array_map(fn(string $col): string => '`' . $col . '`', array_keys($rows[0]));
                $colList = implode(', ', $columns);

                foreach ($rows as $row) {
                    $vals = [];
                    foreach ($row as $val) {
                        if ($val === null) {
                            $vals[] = 'NULL';
                        } else {
                            $vals[] = $this->db->quote((string) $val);
                        }
                    }
                    $out[] = sprintf('INSERT INTO `%s` (%s) VALUES (%s);', $table, $colList, implode(', ', $vals));
                }
                $out[] = '';
            }
        }

        $out[] = 'SET FOREIGN_KEY_CHECKS = 1;';
        return implode("\n", $out) . "\n";
    }

    public function getTableCounts(): array
    {
        $tables = [
            'pengguna'             => 'Akun Pengguna',
            'aduan'                => 'Data Aduan',
            'riwayat_status_aduan' => 'Riwayat Status',
            'tindak_lanjut_aduan'  => 'Catatan Tindak Lanjut',
            'penerusan_aduan'        => 'Catatan Penerusan',
            'respons_penerima'       => 'Respons Pihak Penerima',
            'permintaan_reset_sandi' => 'Permintaan Reset Sandi',
        ];

        $summary = [];
        foreach ($tables as $table => $label) {
            $count = (int) $this->db->query('SELECT COUNT(*) FROM `' . $table . '`')->fetchColumn();
            $summary[] = [
                'table' => $table,
                'label' => $label,
                'count' => $count,
            ];
        }
        return $summary;
    }
}
