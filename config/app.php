<?php

declare(strict_types=1);

date_default_timezone_set('Asia/Jakarta');

define('APP_NAME', 'Pengaduan Warga RT 02 RW 11');
define('APP_REGION', 'RT 02 RW 11 Kelurahan Kebon Kangkung');
define('ROOT_PATH', dirname(__DIR__));
define('APP_PATH', ROOT_PATH . '/app');
define('CONFIG_PATH', ROOT_PATH . '/config');

// Timeout sesi otomatis setelah 15 menit tidak aktif sesuai NFR-07.
define('SESSION_TIMEOUT_SECONDS', 900);

$scriptDir = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/index.php')), '/');
if ($scriptDir === '.') {
    $scriptDir = '';
}
define('BASE_URL', $scriptDir);

const ROLE_LABELS = [
    'warga'      => 'Warga / Pelapor',
    'admin_rt'   => 'Admin RT',
    'ketua_rw'   => 'Ketua RW',
    'linmas'     => 'Satpam / Linmas',
    'kepolisian' => 'Kepolisian Setempat',
];

const PARTNER_ROLES = ['ketua_rw', 'linmas', 'kepolisian'];

const COMPLAINT_CATEGORIES = [
    'keributan'             => 'Keributan / Gangguan Ketertiban',
    'ketertiban_keamanan'   => 'Keamanan Lingkungan',
    'lingkungan_kebersihan' => 'Kebersihan & Kondisi Lingkungan',
    'fasilitas_umum'        => 'Fasilitas Umum & Penerangan',
    'lainnya'               => 'Permasalahan Lainnya',
];

const COMPLAINT_STATUSES = [
    'Diterima',
    'Diproses',
    'Diteruskan',
    'Selesai',
];

const FORWARD_TARGETS = [
    'ketua_rw'         => 'Ketua RW 11',
    'linmas'           => 'Satpam / Linmas',
    'kepolisian'       => 'Kepolisian Setempat',
    'belum_ditentukan' => 'Belum ditentukan (catat tanpa nama pihak)',
];

function app_url(string $route = ''): string
{
    $clean = ltrim($route, '/');
    if ($clean === '') {
        return (BASE_URL !== '' ? BASE_URL : '') . '/index.php';
    }
    return (BASE_URL !== '' ? BASE_URL : '') . '/index.php?r=' . urlencode($clean);
}

function asset_url(string $path): string
{
    $clean = ltrim($path, '/');
    return (BASE_URL !== '' ? BASE_URL : '') . '/public/' . $clean;
}

function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function format_datetime_id(?string $datetime): string
{
    if ($datetime === null || $datetime === '') {
        return '-';
    }
    $ts = strtotime($datetime);
    if ($ts === false) {
        return $datetime;
    }
    $bulan = [
        1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr',
        5 => 'Mei', 6 => 'Jun', 7 => 'Jul', 8 => 'Agu',
        9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des',
    ];
    return date('d', $ts) . ' ' . $bulan[(int) date('n', $ts)] . ' ' . date('Y, H:i', $ts) . ' WIB';
}

function format_date_id(?string $date): string
{
    if ($date === null || $date === '') {
        return '-';
    }
    $ts = strtotime($date);
    if ($ts === false) {
        return $date;
    }
    $bulan = [
        1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
        5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
        9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
    ];
    return date('d', $ts) . ' ' . $bulan[(int) date('n', $ts)] . ' ' . date('Y', $ts);
}
