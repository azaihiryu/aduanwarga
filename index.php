<?php

declare(strict_types=1);

require_once __DIR__ . '/config/app.php';

spl_autoload_register(function (string $class): void {
    $directories = [
        APP_PATH . '/Core/',
        APP_PATH . '/Models/',
        APP_PATH . '/Controllers/',
    ];

    foreach ($directories as $dir) {
        $file = $dir . $class . '.php';
        if (file_exists($file)) {
            require_once $file;
            return;
        }
    }
});

Session::start();
$timedOut = Session::enforceTimeout();
if ($timedOut && (($_GET['r'] ?? '') !== 'masuk')) {
    header('Location: ' . app_url('masuk'));
    exit;
}

$router = new Router();

// Halaman umum & autentikasi
$router->add('GET',  '',                    'HomeController', 'index');
$router->add('GET',  'beranda',             'HomeController', 'index');
$router->add('GET',  'masuk',               'AuthController', 'showLogin');
$router->add('POST', 'masuk',               'AuthController', 'login');
$router->add('GET',  'daftar',              'AuthController', 'showRegister');
$router->add('POST', 'daftar',              'AuthController', 'register');
$router->add('GET',  'lupa-kata-sandi',     'AuthController', 'showForgotPassword');
$router->add('POST', 'lupa-kata-sandi',     'AuthController', 'requestPasswordReset');
$router->add('GET',  'reset-kata-sandi',    'AuthController', 'showResetPassword');
$router->add('POST', 'reset-kata-sandi',    'AuthController', 'resetPassword');
$router->add('POST', 'keluar',              'AuthController', 'logout');

// Warga / Pelapor (FR-01 s.d. FR-04)
$router->add('GET',  'warga/buat-aduan',    'CitizenController', 'create');
$router->add('POST', 'warga/buat-aduan',    'CitizenController', 'store');
$router->add('GET',  'warga/konfirmasi',    'CitizenController', 'confirm');
$router->add('GET',  'warga/riwayat',       'CitizenController', 'history');
$router->add('GET',  'warga/aduan/{id}',    'CitizenController', 'detail');

// Admin RT (FR-05 s.d. FR-08, FR-12, NFR-08)
$router->add('GET',  'admin/aduan',              'AdminController', 'complaints');
$router->add('GET',  'admin/aduan/{id}',         'AdminController', 'detail');
$router->add('POST', 'admin/aduan/{id}/status',  'AdminController', 'updateStatus');
$router->add('POST', 'admin/aduan/{id}/tindak',  'AdminController', 'addFollowUp');
$router->add('POST', 'admin/aduan/{id}/teruskan','AdminController', 'forward');
$router->add('GET',  'admin/akun',                  'AdminController', 'accounts');
$router->add('POST', 'admin/akun/tambah',           'AdminController', 'storeAccount');
$router->add('POST', 'admin/akun/{id}/status',      'AdminController', 'toggleAccountStatus');
$router->add('POST', 'admin/akun/{id}/sandi',       'AdminController', 'resetUserPassword');
$router->add('POST', 'admin/akun/reset-kode/{id}',  'AdminController', 'issueResetCode');
$router->add('POST', 'admin/akun/reset-tolak/{id}', 'AdminController', 'rejectResetRequest');
$router->add('GET',  'admin/cadangan',           'AdminController', 'backupPage');
$router->add('POST', 'admin/cadangan/unduh',     'AdminController', 'downloadBackup');

// Pihak Penerima: Ketua RW, Linmas, Kepolisian Setempat (FR-10)
$router->add('GET',  'penerima/aduan',            'PartnerController', 'complaints');
$router->add('GET',  'penerima/aduan/{id}',       'PartnerController', 'detail');
$router->add('POST', 'penerima/aduan/{id}/respons','PartnerController', 'addResponse');

try {
    $router->dispatch();
} catch (PDOException $e) {
    http_response_code(500);
    $pageTitle = 'Gangguan Koneksi Basis Data';
    $dbErrorMessage = 'Sistem belum dapat terhubung ke basis data MySQL. Pastikan layanan MySQL berjalan dan file database.sql sudah diimpor.';
    require APP_PATH . '/Views/errors/db.php';
} catch (Throwable $e) {
    http_response_code(500);
    $pageTitle = 'Kesalahan Sistem';
    $message = 'Terjadi kendala pada server saat memproses permintaan Anda.';
    require APP_PATH . '/Views/errors/500.php';
}
