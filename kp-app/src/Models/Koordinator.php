<?php
namespace App\Models;

use App\Core\Database as DB;

/** Koordinator KP (class Koordinator). */
final class Koordinator
{
    public static function byPengguna(int $idPengguna): ?array
    {
        return DB::one('SELECT * FROM koordinator WHERE id_pengguna = ?', [$idPengguna]);
    }

    public static function cari(int $id): ?array
    {
        return DB::one('SELECT * FROM koordinator WHERE id_koordinator = ?', [$id]);
    }

    /** Semua id akun koordinator, untuk pengiriman notifikasi. */
    public static function semuaIdPengguna(): array
    {
        return array_map('intval', array_column(DB::all('SELECT id_pengguna FROM koordinator'), 'id_pengguna'));
    }
}
