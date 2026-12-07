<?php
namespace App\Models;

use App\Core\Database as DB;

/**
 * Bimbingan: simpanBimbingan(), hitungJumlahBimbingan().
 * Alur status: Diajukan (mahasiswa) -> Dikonfirmasi (dosen) -> Selesai (hasil dicatat dosen).
 * Hanya bimbingan berstatus Selesai yang dihitung untuk syarat sidang.
 */
final class Bimbingan
{
    private const SELECT = 'SELECT b.*, m.nama AS nama_mahasiswa, d.nama AS nama_pembimbing
        FROM bimbingan b
        JOIN mahasiswa m ON m.nim = b.nim
        JOIN dosen d ON d.nip = b.nip_pembimbing';

    public static function cari(int $id): ?array
    {
        return DB::one(self::SELECT . ' WHERE b.id_bimbingan = ?', [$id]);
    }

    public static function milikMahasiswa(string $nim): array
    {
        return DB::all(self::SELECT . ' WHERE b.nim = ? ORDER BY b.tanggal_bimbingan DESC, b.id_bimbingan DESC', [$nim]);
    }

    public static function untukPembimbing(string $nip): array
    {
        return DB::all(
            self::SELECT . " WHERE b.nip_pembimbing = ?
             ORDER BY CASE b.status WHEN 'Diajukan' THEN 0 WHEN 'Dikonfirmasi' THEN 1 ELSE 2 END, b.tanggal_bimbingan DESC, b.id_bimbingan DESC",
            [$nip]
        );
    }

    public static function semua(): array
    {
        return DB::all(self::SELECT . ' ORDER BY b.tanggal_bimbingan DESC, b.id_bimbingan DESC');
    }

    /** Dosen pembimbing diambil otomatis dari data mahasiswa (NIM). */
    public static function simpanBimbingan(string $nim, array $d): int
    {
        $m = Mahasiswa::cari($nim);
        $id = DB::insert(
            'INSERT INTO bimbingan (nim, nip_pembimbing, tanggal_bimbingan, topik, status) VALUES (?, ?, ?, ?, ?)',
            [$nim, $m['nip_pembimbing'], $d['tanggal_bimbingan'], $d['topik'], 'Diajukan']
        );
        Notifikasi::kirimKeDosen($m['nip_pembimbing'], "{$m['nama']} ({$nim}) meminta bimbingan pada " . tgl($d['tanggal_bimbingan']) . '.');
        return $id;
    }

    public static function ubah(int $id, array $d): void
    {
        DB::exec('UPDATE bimbingan SET tanggal_bimbingan = ?, topik = ? WHERE id_bimbingan = ?', [$d['tanggal_bimbingan'], $d['topik'], $id]);
    }

    public static function konfirmasi(int $id, string $tanggal): void
    {
        $b = self::cari($id);
        DB::exec("UPDATE bimbingan SET status = 'Dikonfirmasi', tanggal_bimbingan = ? WHERE id_bimbingan = ?", [$tanggal, $id]);
        Notifikasi::kirimKeMahasiswa($b['nim'], 'Bimbingan Anda dikonfirmasi untuk ' . tgl($tanggal) . '.');
    }

    public static function catatHasil(int $id, string $hasil): void
    {
        $b = self::cari($id);
        DB::exec("UPDATE bimbingan SET hasil_bimbingan = ?, status = 'Selesai' WHERE id_bimbingan = ?", [$hasil, $id]);
        $n = self::hitungJumlahBimbingan($b['nim']);
        $min = (int)config('min_bimbingan');
        $info = $n >= $min ? 'Syarat sidang terpenuhi.' : "Bimbingan selesai: {$n} dari {$min}.";
        Notifikasi::kirimKeMahasiswa($b['nim'], "Hasil bimbingan dicatat. {$info}");
    }

    public static function hapus(int $id): void
    {
        DB::exec('DELETE FROM bimbingan WHERE id_bimbingan = ?', [$id]);
    }

    public static function hitungJumlahBimbingan(string $nim): int
    {
        return (int)DB::val("SELECT COUNT(*) FROM bimbingan WHERE nim = ? AND status = 'Selesai'", [$nim]);
    }

    /** Jumlah permintaan menunggu konfirmasi dan bimbingan terkonfirmasi yang belum dicatat. */
    public static function ringkasUntukDosen(string $nip): array
    {
        return [
            'diajukan'     => (int)DB::val("SELECT COUNT(*) FROM bimbingan WHERE nip_pembimbing = ? AND status = 'Diajukan'", [$nip]),
            'dikonfirmasi' => (int)DB::val("SELECT COUNT(*) FROM bimbingan WHERE nip_pembimbing = ? AND status = 'Dikonfirmasi'", [$nip]),
        ];
    }
}
