<?php
namespace App\Models;

use App\Core\Database as DB;

/**
 * Dosen. Satu tabel melayani tiga peran pada class diagram:
 * DosenPA, DosenPembimbing, dan DosenPenguji. Peran ditentukan oleh relasi:
 *   PA         -> mahasiswa.nip_pa
 *   Pembimbing -> mahasiswa.nip_pembimbing
 *   Penguji    -> sidang.nip_penguji
 */
final class Dosen
{
    public static function semua(string $cari = ''): array
    {
        $sql = 'SELECT d.*, p.username FROM dosen d JOIN pengguna p ON p.id_pengguna = d.id_pengguna';
        $par = [];
        if ($cari !== '') {
            $sql .= ' WHERE d.nama LIKE ? OR d.nip LIKE ?';
            $par = ["%$cari%", "%$cari%"];
        }
        return DB::all($sql . ' ORDER BY d.nama', $par);
    }

    public static function daftarPilihan(): array
    {
        return DB::all('SELECT nip, nama FROM dosen ORDER BY nama');
    }

    public static function cari(string $nip): ?array
    {
        return DB::one('SELECT d.*, p.username FROM dosen d JOIN pengguna p ON p.id_pengguna = d.id_pengguna WHERE d.nip = ?', [$nip]);
    }

    public static function byPengguna(int $idPengguna): ?array
    {
        return DB::one('SELECT * FROM dosen WHERE id_pengguna = ?', [$idPengguna]);
    }

    public static function emailDipakai(string $email, ?string $kecualiNip = null): bool
    {
        $sql = 'SELECT COUNT(*) FROM dosen WHERE email = ?';
        $p = [$email];
        if ($kecualiNip) {
            $sql .= ' AND nip <> ?';
            $p[] = $kecualiNip;
        }
        return (int)DB::val($sql, $p) > 0;
    }

    /** Buat dosen beserta akun login (username = NIP, password awal = NIP). */
    public static function buat(array $d): void
    {
        DB::transaction(function () use ($d) {
            $idp = Pengguna::buat($d['nip'], $d['nip'], 'dosen');
            DB::exec(
                'INSERT INTO dosen (nip, id_pengguna, nama, email, no_hp) VALUES (?, ?, ?, ?, ?)',
                [$d['nip'], $idp, $d['nama'], $d['email'], $d['no_hp'] ?: null]
            );
        });
    }

    public static function ubah(string $nip, array $d): void
    {
        DB::exec('UPDATE dosen SET nama = ?, email = ?, no_hp = ? WHERE nip = ?', [$d['nama'], $d['email'], $d['no_hp'] ?: null, $nip]);
    }

    /** Hapus dosen dan akunnya. Gagal (PDOException) bila masih dipakai data lain. */
    public static function hapus(string $nip): void
    {
        DB::transaction(function () use ($nip) {
            $d = self::cari($nip);
            DB::exec('DELETE FROM dosen WHERE nip = ?', [$nip]);
            if ($d) {
                Pengguna::hapus((int)$d['id_pengguna']);
            }
        });
    }

    /** Ringkasan peran dosen: jumlah mahasiswa sebagai PA, pembimbing, dan sidang sebagai penguji. */
    public static function ringkasPeran(string $nip): array
    {
        return [
            'PA'         => (int)DB::val('SELECT COUNT(*) FROM mahasiswa WHERE nip_pa = ?', [$nip]),
            'Pembimbing' => (int)DB::val('SELECT COUNT(*) FROM mahasiswa WHERE nip_pembimbing = ?', [$nip]),
            'Penguji'    => (int)DB::val('SELECT COUNT(*) FROM sidang WHERE nip_penguji = ?', [$nip]),
        ];
    }
}
