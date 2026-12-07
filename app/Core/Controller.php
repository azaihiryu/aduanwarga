<?php

declare(strict_types=1);

abstract class Controller
{
    protected function render(string $view, array $data = [], string $layout = 'main'): void
    {
        $viewFile = APP_PATH . '/Views/' . $view . '.php';
        if (!file_exists($viewFile)) {
            throw new RuntimeException('View tidak ditemukan: ' . $view);
        }

        $data['currentUser'] = Session::user();
        $data['flashes'] = Session::getFlashes();
        $data['errors'] = $data['errors'] ?? Session::getErrors();
        $data['csrfToken'] = Session::csrfToken();

        extract($data, EXTR_SKIP);

        ob_start();
        require $viewFile;
        $content = ob_get_clean();

        Session::clearOld();

        $layoutFile = APP_PATH . '/Views/layouts/' . $layout . '.php';
        if (!file_exists($layoutFile)) {
            echo $content;
            return;
        }
        require $layoutFile;
    }

    protected function redirect(string $route): void
    {
        header('Location: ' . app_url($route));
        exit;
    }

    protected function requirePostAndCsrf(string $fallbackRoute): void
    {
        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
            $this->redirect($fallbackRoute);
        }

        $token = $_POST['csrf_token'] ?? null;
        if (!Session::verifyCsrf(is_string($token) ? $token : null)) {
            Session::flash('error', 'Permintaan tidak valid atau token keamanan kedaluwarsa. Silakan ulangi.');
            $this->redirect($fallbackRoute);
        }
    }

    protected function requireAuth(): array
    {
        $user = Session::user();
        if ($user === null) {
            Session::flash('warning', 'Silakan masuk ke akun Anda terlebih dahulu untuk mengakses halaman ini.');
            $this->redirect('masuk');
        }

        // Pastikan status akun masih aktif di basis data (FR-12).
        $userModel = new User();
        $fresh = $userModel->findActiveById((int) $user['id']);
        if ($fresh === null) {
            Session::logout();
            Session::flash('error', 'Akun Anda sedang dinonaktifkan dan tidak dapat mengakses sistem.');
            $this->redirect('masuk');
        }

        return $fresh;
    }

    protected function requireRole(array $allowedRoles): array
    {
        $user = $this->requireAuth();
        if (!in_array($user['peran'], $allowedRoles, true)) {
            $this->denyAccess('Anda tidak memiliki hak akses untuk membuka halaman atau tindakan ini.');
        }
        return $user;
    }

    protected function denyAccess(string $message = 'Akses ditolak.'): void
    {
        http_response_code(403);
        $this->render('errors/403', [
            'pageTitle' => 'Akses Ditolak',
            'message'   => $message,
        ]);
        exit;
    }

    protected function notFound(string $message = 'Halaman atau data yang Anda cari tidak ditemukan.'): void
    {
        http_response_code(404);
        $this->render('errors/404', [
            'pageTitle' => 'Tidak Ditemukan',
            'message'   => $message,
        ]);
        exit;
    }

    protected function redirectByRole(string $role): void
    {
        switch ($role) {
            case 'admin_rt':
                $this->redirect('admin/aduan');
                break;
            case 'ketua_rw':
            case 'linmas':
            case 'kepolisian':
                $this->redirect('penerima/aduan');
                break;
            case 'warga':
            default:
                $this->redirect('warga/riwayat');
                break;
        }
    }
}
