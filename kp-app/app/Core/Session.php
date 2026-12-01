<?php
declare(strict_types=1);

final class Session
{
    public static function start(int $idleTimeout): void
    {
        ini_set('session.use_strict_mode', '1');
        ini_set('session.use_only_cookies', '1');
        session_name('kp_session');
        session_set_cookie_params([
            'path'     => '/',
            'httponly' => true,
            'samesite' => 'Lax',
            'secure'   => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        ]);
        session_start();

        if (isset($_SESSION['id_pengguna'], $_SESSION['last_seen'])
            && time() - $_SESSION['last_seen'] > $idleTimeout) {
            $_SESSION = [];
            session_regenerate_id(true);
            self::flash('error', 'Sesi berakhir karena tidak ada aktivitas. Silakan masuk kembali.');
        }
        $_SESSION['last_seen'] = time();
    }

    public static function flash(string $type, string $message): void
    {
        $_SESSION['flash'][] = [$type, $message];
    }

    public static function takeFlash(): array
    {
        $messages = $_SESSION['flash'] ?? [];
        unset($_SESSION['flash']);
        return $messages;
    }

    public static function destroy(): void
    {
        $_SESSION = [];
        $p = session_get_cookie_params();
        setcookie(session_name(), '', [
            'expires' => time() - 3600, 'path' => $p['path'], 'domain' => $p['domain'],
            'secure' => $p['secure'], 'httponly' => $p['httponly'], 'samesite' => $p['samesite'],
        ]);
        session_destroy();
    }
}
