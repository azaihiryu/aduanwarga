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

    public function showForgotPassword(): void
    {
        $current = Session::user();
        if ($current !== null) {
            $this->redirectByRole($current['peran']);
        }

        $this->render('auth/forgot_password', [
            'pageTitle' => 'Lupa Kata Sandi',
        ]);
    }

    public function requestPasswordReset(): void
    {
        $this->requirePostAndCsrf('lupa-kata-sandi');

        $teleponRaw = trim((string) ($_POST['nomor_telepon'] ?? ''));
        $teleponNorm = User::normalizePhone($teleponRaw);
        $catatan = trim((string) ($_POST['catatan_pemohon'] ?? ''));

        $errors = [];
        if ($teleponNorm === '' || !preg_match('/^0[0-9]{8,14}$/', $teleponNorm)) {
            $errors['nomor_telepon'] = 'Masukkan nomor telepon terdaftar yang valid (contoh: 081234567890).';
        }
        if (mb_strlen($catatan) > 255) {
            $errors['catatan_pemohon'] = 'Catatan maksimal 255 karakter.';
        }

        if (!empty($errors)) {
            Session::setOld([
                'nomor_telepon'   => $teleponRaw,
                'catatan_pemohon' => $catatan,
            ]);
            Session::setErrors($errors);
            $this->redirect('lupa-kata-sandi');
        }

        $userModel = new User();
        $user = $userModel->findByPhone($teleponNorm);
        if ($user !== null && (int) $user['status_aktif'] === 1) {
            $userModel->createPasswordResetRequest((int) $user['id'], $teleponNorm, $catatan);
        }

        // Pesan dibuat seragam agar tidak membocorkan nomor mana yang terdaftar di sistem.
        Session::flash(
            'info',
            'Jika nomor telepon tersebut terdaftar dan aktif, permintaan reset kata sandi telah dicatat. Hubungi Admin RT 02 RW 11 untuk verifikasi dan memperoleh kode reset, lalu masukkan pada halaman Atur Ulang Kata Sandi.'
        );
        Session::setOld(['nomor_telepon' => $teleponRaw]);
        $this->redirect('reset-kata-sandi');
    }

    public function showResetPassword(): void
    {
        $current = Session::user();
        if ($current !== null) {
            $this->redirectByRole($current['peran']);
        }

        $this->render('auth/reset_password', [
            'pageTitle' => 'Atur Ulang Kata Sandi',
        ]);
    }

    public function resetPassword(): void
    {
        $this->requirePostAndCsrf('reset-kata-sandi');

        $teleponRaw = trim((string) ($_POST['nomor_telepon'] ?? ''));
        $teleponNorm = User::normalizePhone($teleponRaw);
        $kodeReset = trim((string) ($_POST['kode_reset'] ?? ''));
        $sandiBaru = (string) ($_POST['kata_sandi_baru'] ?? '');
        $konfirmasi = (string) ($_POST['konfirmasi_sandi'] ?? '');

        $errors = [];
        if ($teleponNorm === '' || !preg_match('/^0[0-9]{8,14}$/', $teleponNorm)) {
            $errors['nomor_telepon'] = 'Masukkan nomor telepon terdaftar yang valid.';
        }
        if ($kodeReset === '' || strlen(preg_replace('/\s+/', '', $kodeReset) ?? '') < 6) {
            $errors['kode_reset'] = 'Masukkan kode reset yang diberikan oleh Admin RT.';
        }
        if (strlen($sandiBaru) < 6 || strlen($sandiBaru) > 72) {
            $errors['kata_sandi_baru'] = 'Kata sandi baru minimal 6 karakter dan maksimal 72 karakter.';
        }
        if ($konfirmasi === '' || $sandiBaru !== $konfirmasi) {
            $errors['konfirmasi_sandi'] = 'Konfirmasi kata sandi harus sama dengan kata sandi baru.';
        }

        if (!empty($errors)) {
            Session::setOld([
                'nomor_telepon' => $teleponRaw,
                'kode_reset'    => $kodeReset,
            ]);
            Session::setErrors($errors);
            Session::flash('error', 'Periksa kembali isian pengaturan ulang kata sandi.');
            $this->redirect('reset-kata-sandi');
        }

        $userModel = new User();
        $result = $userModel->completeResetByCode($teleponNorm, $kodeReset, $sandiBaru);

        if (!$result['ok']) {
            Session::setOld([
                'nomor_telepon' => $teleponRaw,
                'kode_reset'    => $kodeReset,
            ]);
            if ($result['reason'] === 'expired') {
                Session::flash('error', 'Kode reset sudah kedaluwarsa (lebih dari 30 menit). Ajukan permintaan baru atau minta kode baru ke Admin RT.');
            } else {
                Session::flash('error', 'Nomor telepon atau kode reset tidak sesuai.');
            }
            $this->redirect('reset-kata-sandi');
        }

        Session::flash('success', 'Kata sandi Anda berhasil diperbarui. Silakan masuk menggunakan kata sandi baru.');
        Session::setOld(['nomor_telepon' => $teleponRaw]);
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
