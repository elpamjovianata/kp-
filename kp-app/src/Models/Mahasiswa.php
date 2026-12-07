<?php
namespace App\Models;

use App\Core\Database as DB;

/** Mahasiswa (class Mahasiswa). Dosen pembimbing dan Dosen PA terhubung otomatis lewat NIM. */
final class Mahasiswa
{
    private const SELECT = 'SELECT m.*, p.username,
            pb.nama AS nama_pembimbing, pa.nama AS nama_pa
        FROM mahasiswa m
        JOIN pengguna p ON p.id_pengguna = m.id_pengguna
        JOIN dosen pb ON pb.nip = m.nip_pembimbing
        JOIN dosen pa ON pa.nip = m.nip_pa';

    public static function semua(string $cari = ''): array
    {
        $sql = self::SELECT;
        $par = [];
        if ($cari !== '') {
            $sql .= ' WHERE m.nim LIKE ? OR m.nama LIKE ?';
            $par = ["%$cari%", "%$cari%"];
        }
        return DB::all($sql . ' ORDER BY m.nim', $par);
    }

    public static function cari(string $nim): ?array
    {
        return DB::one(self::SELECT . ' WHERE m.nim = ?', [$nim]);
    }

    public static function byPengguna(int $idPengguna): ?array
    {
        return DB::one('SELECT * FROM mahasiswa WHERE id_pengguna = ?', [$idPengguna]);
    }

    public static function emailDipakai(string $email, ?string $kecualiNim = null): bool
    {
        $sql = 'SELECT COUNT(*) FROM mahasiswa WHERE email = ?';
        $p = [$email];
        if ($kecualiNim) {
            $sql .= ' AND nim <> ?';
            $p[] = $kecualiNim;
        }
        return (int)DB::val($sql, $p) > 0;
    }

    /**
     * Daftarkan NIM: akun login dibuat (username = NIM, password awal = NIM) dan NIM
     * langsung terhubung ke dosen pembimbing dan Dosen PA yang ditetapkan koordinator.
     */
    public static function buat(array $d): void
    {
        DB::transaction(function () use ($d) {
            $idp = Pengguna::buat($d['nim'], $d['nim'], 'mahasiswa');
            DB::exec(
                'INSERT INTO mahasiswa (nim, id_pengguna, nama, program_studi, angkatan, email, no_hp, nip_pembimbing, nip_pa)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)',
                [$d['nim'], $idp, $d['nama'], $d['program_studi'], $d['angkatan'], $d['email'], $d['no_hp'] ?: null, $d['nip_pembimbing'], $d['nip_pa']]
            );
        });
    }

    public static function ubah(string $nim, array $d): void
    {
        DB::exec(
            'UPDATE mahasiswa SET nama = ?, program_studi = ?, angkatan = ?, email = ?, no_hp = ?, nip_pembimbing = ?, nip_pa = ?
             WHERE nim = ?',
            [$d['nama'], $d['program_studi'], $d['angkatan'], $d['email'], $d['no_hp'] ?: null, $d['nip_pembimbing'], $d['nip_pa'], $nim]
        );
    }

    /** Hapus mahasiswa, akunnya, dan seluruh data KP-nya (pengajuan, bimbingan, sidang cascade). */
    public static function hapus(string $nim): void
    {
        DB::transaction(function () use ($nim) {
            $m = self::cari($nim);
            DB::exec('DELETE FROM mahasiswa WHERE nim = ?', [$nim]);
            if ($m) {
                Pengguna::hapus((int)$m['id_pengguna']);
            }
        });
    }

    public static function jumlah(): int
    {
        return (int)DB::val('SELECT COUNT(*) FROM mahasiswa');
    }
}
