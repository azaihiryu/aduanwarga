<?php

declare(strict_types=1);

class AuthController extends Controller
{
    public function showLogin(): void
    {
        $current = Session::user();
        if ($current !== null) {
            $this->redirectByRole($current['peran']);
        }

        $this->render('auth/login', [
            'pageTitle' => 'Masuk ke Sistem',
        ]);
    }

    public function login(): void
    {
        $this->requirePostAndCsrf('masuk');

        $phone = trim((string) ($_POST['nomor_telepon'] ?? ''));
        $password = (string) ($_POST['kata_sandi'] ?? '');

        $errors = [];
        if ($phone === '') {
            $errors['nomor_telepon'] = 'Nomor telepon wajib diisi.';
        }
        if ($password === '') {
            $errors['kata_sandi'] = 'Kata sandi wajib diisi.';
        }

        if (!empty($errors)) {
            Session::setOld(['nomor_telepon' => $phone]);
            Session::setErrors($errors);
            $this->redirect('masuk');
        }

        $userModel = new User();
        $user = $userModel->findByPhone($phone);

        if ($user === null || !password_verify($password, $user['kata_sandi_hash'])) {
            Session::setOld(['nomor_telepon' => $phone]);
            Session::flash('error', 'Nomor telepon atau kata sandi salah.');
            $this->redirect('masuk');
        }

        if ((int) $user['status_aktif'] !== 1) {
            Session::setOld(['nomor_telepon' => $phone]);
            Session::flash('error', 'Akun Anda sedang dinonaktifkan oleh Admin RT dan tidak dapat masuk.');
            $this->redirect('masuk');
        }

        Session::login($user);
        Session::flash('success', 'Selamat datang, ' . $user['nama_lengkap'] . '.');
        $this->redirectByRole($user['peran']);
    }

    public function showRegister(): void
    {
        $current = Session::user();
        if ($current !== null) {
            $this->redirectByRole($current['peran']);
        }

        $this->render('auth/register', [
            'pageTitle' => 'Daftar Akun Warga',
        ]);
    }

    public function register(): void
    {
        $this->requirePostAndCsrf('daftar');

        $nama = trim((string) ($_POST['nama_lengkap'] ?? ''));
        $alamat = trim((string) ($_POST['alamat'] ?? ''));
        $teleponRaw = trim((string) ($_POST['nomor_telepon'] ?? ''));
        $teleponNorm = User::normalizePhone($teleponRaw);
        $sandi = (string) ($_POST['kata_sandi'] ?? '');
        $konfirmasi = (string) ($_POST['konfirmasi_sandi'] ?? '');

        $errors = [];

        if ($nama === '' || mb_strlen($nama) < 3 || mb_strlen($nama) > 120) {
            $errors['nama_lengkap'] = 'Nama lengkap wajib diisi (3 hingga 120 karakter).';
        }
        if ($alamat === '' || mb_strlen($alamat) < 5 || mb_strlen($alamat) > 255) {
            $errors['alamat'] = 'Alamat tempat tinggal di RT 02 RW 11 wajib diisi (minimal 5 karakter).';
        }
        if ($teleponNorm === '' || !preg_match('/^0[0-9]{8,14}$/', $teleponNorm)) {
            $errors['nomor_telepon'] = 'Masukkan nomor telepon aktif yang valid (contoh: 081234567890, 9 sampai 15 digit).';
        }
        if (strlen($sandi) < 6 || strlen($sandi) > 72) {
            $errors['kata_sandi'] = 'Kata sandi minimal 6 karakter dan maksimal 72 karakter.';
        }
        if ($konfirmasi === '' || $sandi !== $konfirmasi) {
            $errors['konfirmasi_sandi'] = 'Konfirmasi kata sandi harus sama dengan kata sandi.';
        }

        $userModel = new User();
        if (!isset($errors['nomor_telepon']) && $userModel->phoneExists($teleponNorm)) {
            $errors['nomor_telepon'] = 'Nomor telepon sudah terdaftar. Gunakan nomor telepon lain atau silakan masuk.';
        }

        if (!empty($errors)) {
            Session::setOld([
                'nama_lengkap'  => $nama,
                'alamat'        => $alamat,
                'nomor_telepon' => $teleponRaw,
            ]);
            Session::setErrors($errors);
            Session::flash('error', 'Periksa kembali data pendaftaran yang belum lengkap atau tidak sesuai.');
            $this->redirect('daftar');
        }

        $userModel->createCitizen([
            'nama_lengkap'  => $nama,
            'alamat'        => $alamat,
            'nomor_telepon' => $teleponNorm,
            'kata_sandi'    => $sandi,
        ]);

        Session::flash('success', 'Registrasi akun warga berhasil. Silakan masuk menggunakan nomor telepon dan kata sandi Anda.');
        $this->redirect('masuk');
    }

    public function logout(): void
    {
        $this->requirePostAndCsrf('beranda');
        Session::logout();
        Session::flash('info', 'Anda telah keluar dari sistem.');
        $this->redirect('masuk');
    }
}
