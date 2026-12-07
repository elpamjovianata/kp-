<?php
namespace App\Models;

use App\Core\Database as DB;

/** PengajuanKP: simpanPengajuan(), ubahStatus(), setujuiPengajuan(), tolakPengajuan(). */
final class PengajuanKP
{
    private const SELECT = 'SELECT k.*, m.nama AS nama_mahasiswa, m.program_studi, d.nama AS nama_pa
        FROM pengajuan_kp k
        JOIN mahasiswa m ON m.nim = k.nim
        JOIN dosen d ON d.nip = k.nip_pa';

    public static function cari(int $id): ?array
    {
        return DB::one(self::SELECT . ' WHERE k.id_pengajuan = ?', [$id]);
    }

    public static function milikMahasiswa(string $nim): array
    {
        return DB::all(self::SELECT . ' WHERE k.nim = ? ORDER BY k.tanggal_pengajuan DESC, k.id_pengajuan DESC', [$nim]);
    }

    public static function untukDosenPA(string $nip, string $status = ''): array
    {
        $sql = self::SELECT . ' WHERE k.nip_pa = ?';
        $p = [$nip];
        if ($status !== '') {
            $sql .= ' AND k.status = ?';
            $p[] = $status;
        }
        return DB::all($sql . ' ORDER BY k.tanggal_pengajuan DESC, k.id_pengajuan DESC', $p);
    }

    public static function semua(string $status = ''): array
    {
        $sql = self::SELECT;
        $p = [];
        if ($status !== '') {
            $sql .= ' WHERE k.status = ?';
            $p[] = $status;
        }
        return DB::all($sql . ' ORDER BY k.tanggal_pengajuan DESC, k.id_pengajuan DESC', $p);
    }

    /** Pengajuan yang masih berjalan (Menunggu atau Disetujui). */
    public static function aktif(string $nim): ?array
    {
        return DB::one(
            self::SELECT . " WHERE k.nim = ? AND k.status IN ('Menunggu','Disetujui') ORDER BY k.id_pengajuan DESC",
            [$nim]
        );
    }

    public static function disetujui(string $nim): ?array
    {
        return DB::one(self::SELECT . " WHERE k.nim = ? AND k.status = 'Disetujui' ORDER BY k.id_pengajuan DESC", [$nim]);
    }

    /** Simpan pengajuan baru. Dosen PA diambil otomatis dari data mahasiswa. */
    public static function simpanPengajuan(string $nim, array $d): int
    {
        $m = Mahasiswa::cari($nim);
        $id = DB::insert(
            'INSERT INTO pengajuan_kp (nim, nip_pa, judul_kp, nama_instansi, alamat_instansi, tanggal_mulai, tanggal_selesai, tanggal_pengajuan, status)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)',
            [$nim, $m['nip_pa'], $d['judul_kp'], $d['nama_instansi'], $d['alamat_instansi'], $d['tanggal_mulai'], $d['tanggal_selesai'], date('Y-m-d H:i:s'), 'Menunggu']
        );
        Notifikasi::kirimKeDosen($m['nip_pa'], "Pengajuan KP baru dari {$m['nama']} ({$nim}) menunggu pemeriksaan.");
        return $id;
    }

    public static function ubah(int $id, array $d): void
    {
        DB::exec(
            'UPDATE pengajuan_kp SET judul_kp = ?, nama_instansi = ?, alamat_instansi = ?, tanggal_mulai = ?, tanggal_selesai = ? WHERE id_pengajuan = ?',
            [$d['judul_kp'], $d['nama_instansi'], $d['alamat_instansi'], $d['tanggal_mulai'], $d['tanggal_selesai'], $id]
        );
    }

    public static function ubahStatus(int $id, string $status, ?string $catatan = null): void
    {
        DB::exec(
            'UPDATE pengajuan_kp SET status = ?, catatan = ?, tanggal_keputusan = ? WHERE id_pengajuan = ?',
            [$status, $catatan, date('Y-m-d H:i:s'), $id]
        );
    }

    public static function setujuiPengajuan(int $id, ?string $catatan = null): void
    {
        $p = self::cari($id);
        self::ubahStatus($id, 'Disetujui', $catatan);
        Notifikasi::kirimKeMahasiswa($p['nim'], "Pengajuan KP \"{$p['judul_kp']}\" disetujui. Anda dapat mulai bimbingan.");
    }

    public static function tolakPengajuan(int $id, string $catatan): void
    {
        $p = self::cari($id);
        self::ubahStatus($id, 'Ditolak', $catatan);
        Notifikasi::kirimKeMahasiswa($p['nim'], "Pengajuan KP \"{$p['judul_kp']}\" ditolak. Perbaiki lalu ajukan ulang.");
    }

    public static function hapus(int $id): void
    {
        DB::exec('DELETE FROM pengajuan_kp WHERE id_pengajuan = ?', [$id]);
    }

    public static function jumlahMenunggu(string $nip): int
    {
        return (int)DB::val("SELECT COUNT(*) FROM pengajuan_kp WHERE nip_pa = ? AND status = 'Menunggu'", [$nip]);
    }
}
