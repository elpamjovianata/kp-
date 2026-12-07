<?php
namespace App\Core;

use App\Models\Pengguna;
use App\Models\Mahasiswa;
use App\Models\Dosen;
use App\Models\Koordinator;

/** Sesi login dan profil pengguna. */
final class Auth
{
    private const MAX_GAGAL = 5;
    private const KUNCI_DETIK = 60;

    public static function user(): ?array
    {
        return $_SESSION['user'] ?? null;
    }

    public static function check(): bool
    {
        return isset($_SESSION['user']);
    }

    public static function role(): ?string
    {
        return $_SESSION['user']['role'] ?? null;
    }

    /** NIM (mahasiswa), NIP (dosen), atau id koordinator. */
    public static function ref()
    {
        return $_SESSION['user']['ref'] ?? null;
    }

    public static function idPengguna(): ?int
    {
        return isset($_SESSION['user']) ? (int)$_SESSION['user']['id_pengguna'] : null;
    }

    /** Kembalikan pesan galat, atau null jika berhasil. */
    public static function attempt(string $username, string $password): ?string
    {
        $lock = $_SESSION['login_lock'] ?? ['n' => 0, 'until' => 0];
        if ($lock['until'] > time()) {
            return 'Terlalu banyak percobaan. Coba lagi dalam ' . ($lock['until'] - time()) . ' detik.';
        }

        $u = Pengguna::findByUsername($username);
        // Verifikasi selalu dijalankan agar waktu respons tidak membocorkan username.
        $hash = $u['password'] ?? '$2y$10$usesomesillystringforsaleuQWqXqX5kQe5m7xk5Zk8mX1c3wq2G';
        $ok = password_verify($password, $hash) && $u !== null;

        if (!$ok) {
            $lock['n']++;
            if ($lock['n'] >= self::MAX_GAGAL) {
                $lock = ['n' => 0, 'until' => time() + self::KUNCI_DETIK];
            }
            $_SESSION['login_lock'] = $lock;
            return 'Username atau password salah.';
        }

        $profil = self::muatProfil($u);
        if ($profil === null) {
            return 'Akun belum terhubung ke data ' . $u['role'] . '. Hubungi koordinator.';
        }

        session_regenerate_id(true);
        unset($_SESSION['login_lock']);
        $_SESSION['user'] = [
            'id_pengguna' => (int)$u['id_pengguna'],
            'username'    => $u['username'],
            'role'        => $u['role'],
            'ref'         => $profil['ref'],
            'nama'        => $profil['nama'],
        ];
        return null;
    }

    private static function muatProfil(array $u): ?array
    {
        switch ($u['role']) {
            case 'mahasiswa':
                $m = Mahasiswa::byPengguna((int)$u['id_pengguna']);
                return $m ? ['ref' => $m['nim'], 'nama' => $m['nama']] : null;
            case 'dosen':
                $d = Dosen::byPengguna((int)$u['id_pengguna']);
                return $d ? ['ref' => $d['nip'], 'nama' => $d['nama']] : null;
            case 'koordinator':
                $k = Koordinator::byPengguna((int)$u['id_pengguna']);
                return $k ? ['ref' => (int)$k['id_koordinator'], 'nama' => $k['nama']] : null;
        }
        return null;
    }

    public static function logout(): void
    {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $p = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
        }
        session_destroy();
    }
}
