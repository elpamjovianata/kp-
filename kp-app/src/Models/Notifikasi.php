<?php
namespace App\Models;

use App\Core\Database as DB;

/** Notifikasi ke pengguna (pengajuan baru, keputusan, jadwal, hasil). */
final class Notifikasi
{
    public static function kirim(int $idPengguna, string $pesan): void
    {
        DB::exec(
            'INSERT INTO notifikasi (id_pengguna, pesan, sudah_dibaca, tanggal_dibuat) VALUES (?, ?, 0, ?)',
            [$idPengguna, mb_substr($pesan, 0, 255), date('Y-m-d H:i:s')]
        );
    }

    public static function kirimKeMahasiswa(string $nim, string $pesan): void
    {
        $m = Mahasiswa::cari($nim);
        if ($m) {
            self::kirim((int)$m['id_pengguna'], $pesan);
        }
    }

    public static function kirimKeDosen(?string $nip, string $pesan): void
    {
        if (!$nip) {
            return;
        }
        $d = Dosen::cari($nip);
        if ($d) {
            self::kirim((int)$d['id_pengguna'], $pesan);
        }
    }

    public static function kirimKeKoordinator(string $pesan): void
    {
        foreach (Koordinator::semuaIdPengguna() as $id) {
            self::kirim($id, $pesan);
        }
    }

    public static function daftar(int $idPengguna, int $batas = 100): array
    {
        return DB::all(
            'SELECT * FROM notifikasi WHERE id_pengguna = ? ORDER BY tanggal_dibuat DESC, id_notifikasi DESC LIMIT ' . (int)$batas,
            [$idPengguna]
        );
    }

    public static function belumDibaca(int $idPengguna): int
    {
        return (int)DB::val('SELECT COUNT(*) FROM notifikasi WHERE id_pengguna = ? AND sudah_dibaca = 0', [$idPengguna]);
    }

    public static function tandaiDibaca(int $id, int $idPengguna): void
    {
        DB::exec('UPDATE notifikasi SET sudah_dibaca = 1 WHERE id_notifikasi = ? AND id_pengguna = ?', [$id, $idPengguna]);
    }

    public static function tandaiSemua(int $idPengguna): void
    {
        DB::exec('UPDATE notifikasi SET sudah_dibaca = 1 WHERE id_pengguna = ?', [$idPengguna]);
    }

    public static function hapus(int $id, int $idPengguna): void
    {
        DB::exec('DELETE FROM notifikasi WHERE id_notifikasi = ? AND id_pengguna = ?', [$id, $idPengguna]);
    }
}
