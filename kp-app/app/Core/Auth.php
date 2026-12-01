<?php
declare(strict_types=1);

final class Auth
{
    private static ?Pengguna $user = null;

    public static function attempt(string $username, string $password): bool
    {
        $user = Pengguna::cariUsername($username);
        if ($user === null) {
            password_hash($password, PASSWORD_DEFAULT); // samakan waktu respons
            return false;
        }
        if (!$user->verifikasiPassword($password) || !$user->aktif) {
            return false;
        }
        session_regenerate_id(true);
        Csrf::rotate();
        $_SESSION['id_pengguna'] = $user->idPengguna;
        self::$user = $user;
        return true;
    }

    /** Akun dibaca ulang setiap request sehingga akun nonaktif langsung kehilangan akses. */
    public static function user(): ?Pengguna
    {
        if (self::$user === null && isset($_SESSION['id_pengguna'])) {
            $user = Pengguna::cariId((int) $_SESSION['id_pengguna']);
            if ($user === null || !$user->aktif) {
                unset($_SESSION['id_pengguna']);
                return null;
            }
            self::$user = $user;
        }
        return self::$user;
    }

    public static function logout(): void
    {
        self::$user = null;
        Session::destroy();
    }
}
