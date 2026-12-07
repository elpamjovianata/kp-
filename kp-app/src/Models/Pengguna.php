<?php
namespace App\Models;

use App\Core\Database as DB;

/** Akun login (class Pengguna). */
final class Pengguna
{
    public static function findByUsername(string $username): ?array
    {
        return DB::one('SELECT * FROM pengguna WHERE username = ?', [$username]);
    }

    public static function find(int $id): ?array
    {
        return DB::one('SELECT * FROM pengguna WHERE id_pengguna = ?', [$id]);
    }

    public static function usernameDipakai(string $username, ?int $kecualiId = null): bool
    {
        $sql = 'SELECT COUNT(*) FROM pengguna WHERE username = ?';
        $p = [$username];
        if ($kecualiId) {
            $sql .= ' AND id_pengguna <> ?';
            $p[] = $kecualiId;
        }
        return (int)DB::val($sql, $p) > 0;
    }

    public static function buat(string $username, string $passwordPolos, string $role): int
    {
        return DB::insert(
            'INSERT INTO pengguna (username, password, role, created_at) VALUES (?, ?, ?, ?)',
            [$username, password_hash($passwordPolos, PASSWORD_DEFAULT), $role, date('Y-m-d H:i:s')]
        );
    }

    public static function ubahPassword(int $id, string $passwordPolos): void
    {
        DB::exec('UPDATE pengguna SET password = ? WHERE id_pengguna = ?', [password_hash($passwordPolos, PASSWORD_DEFAULT), $id]);
    }

    public static function ubahUsername(int $id, string $username): void
    {
        DB::exec('UPDATE pengguna SET username = ? WHERE id_pengguna = ?', [$username, $id]);
    }

    public static function hapus(int $id): void
    {
        DB::exec('DELETE FROM pengguna WHERE id_pengguna = ?', [$id]);
    }
}
