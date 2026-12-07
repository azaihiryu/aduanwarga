<?php

declare(strict_types=1);

class Session
{
    private static bool $started = false;

    public static function start(): void
    {
        if (self::$started || session_status() === PHP_SESSION_ACTIVE) {
            self::$started = true;
            return;
        }

        $isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
            || (($_SERVER['SERVER_PORT'] ?? null) === '443');

        session_name('aduanwarga_sid');
        session_set_cookie_params([
            'lifetime' => 0,
            'path'     => '/',
            'secure'   => $isHttps,
            'httponly' => true,
            'samesite' => 'Lax',
        ]);

        session_start();
        self::$started = true;
    }

    /**
     * Akhiri sesi secara otomatis setelah 15 menit tidak aktif (NFR-07).
     */
    public static function enforceTimeout(): bool
    {
        self::start();
        if (!isset($_SESSION['user']['id'])) {
            return false;
        }

        $lastActivity = (int) ($_SESSION['last_activity'] ?? time());
        if ((time() - $lastActivity) > SESSION_TIMEOUT_SECONDS) {
            unset($_SESSION['user'], $_SESSION['last_activity']);
            session_regenerate_id(true);
            self::flash('warning', 'Sesi Anda berakhir otomatis setelah 15 menit tidak aktif. Silakan masuk kembali.');
            return true;
        }

        $_SESSION['last_activity'] = time();
        return false;
    }

    public static function login(array $user): void
    {
        self::start();
        session_regenerate_id(true);
        $_SESSION['user'] = [
            'id'            => (int) $user['id'],
            'nama_lengkap'  => $user['nama_lengkap'],
            'alamat'        => $user['alamat'],
            'nomor_telepon' => $user['nomor_telepon'],
            'peran'         => $user['peran'],
        ];
        $_SESSION['last_activity'] = time();
    }

    public static function logout(): void
    {
        self::start();
        unset($_SESSION['user'], $_SESSION['last_activity']);
        session_regenerate_id(true);
    }

    public static function user(): ?array
    {
        self::start();
        return $_SESSION['user'] ?? null;
    }

    public static function isLoggedIn(): bool
    {
        return self::user() !== null;
    }

    public static function csrfToken(): string
    {
        self::start();
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }

    public static function verifyCsrf(?string $token): bool
    {
        self::start();
        if ($token === null || empty($_SESSION['csrf_token'])) {
            return false;
        }
        return hash_equals($_SESSION['csrf_token'], $token);
    }

    public static function flash(string $type, string $message): void
    {
        self::start();
        $_SESSION['flash_messages'][] = [
            'type'    => $type,
            'message' => $message,
        ];
    }

    public static function getFlashes(): array
    {
        self::start();
        $messages = $_SESSION['flash_messages'] ?? [];
        unset($_SESSION['flash_messages']);
        return $messages;
    }

    public static function setOld(array $data): void
    {
        self::start();
        $_SESSION['old_input'] = $data;
    }

    public static function old(string $key, string $default = ''): string
    {
        self::start();
        $val = $_SESSION['old_input'][$key] ?? $default;
        return is_string($val) ? $val : $default;
    }

    public static function clearOld(): void
    {
        self::start();
        unset($_SESSION['old_input']);
    }

    public static function setErrors(array $errors): void
    {
        self::start();
        $_SESSION['form_errors'] = $errors;
    }

    public static function getErrors(): array
    {
        self::start();
        $errors = $_SESSION['form_errors'] ?? [];
        unset($_SESSION['form_errors']);
        return $errors;
    }
}
