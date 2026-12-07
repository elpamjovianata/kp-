<?php
namespace App\Models;

use App\Core\Database as DB;

/** SidangKP: daftarSidang(), laksanakanSidang(). */
final class Sidang
{
    private const SELECT = 'SELECT s.*, m.nama AS nama_mahasiswa, m.nip_pa, m.nip_pembimbing,
            pa.nama AS nama_pa, pb.nama AS nama_pembimbing, pg.nama AS nama_penguji,
            (SELECT COUNT(*) FROM nilai_sidang n WHERE n.id_sidang = s.id_sidang) AS jumlah_nilai
        FROM sidang s
        JOIN mahasiswa m ON m.nim = s.nim
        JOIN dosen pa ON pa.nip = m.nip_pa
        JOIN dosen pb ON pb.nip = m.nip_pembimbing
        LEFT JOIN dosen pg ON pg.nip = s.nip_penguji';

    public static function cari(int $id): ?array
    {
        return DB::one(self::SELECT . ' WHERE s.id_sidang = ?', [$id]);
    }

    public static function byMahasiswa(string $nim): ?array
    {
        return DB::one(self::SELECT . ' WHERE s.nim = ?', [$nim]);
    }

    public static function semua(): array
    {
        return DB::all(self::SELECT . ' ORDER BY s.tanggal_pengajuan DESC, s.id_sidang DESC');
    }

    /** Sidang yang melibatkan dosen sebagai PA, pembimbing, atau penguji. */
    public static function untukDosen(string $nip): array
    {
        return DB::all(
            self::SELECT . ' WHERE m.nip_pa = ? OR m.nip_pembimbing = ? OR s.nip_penguji = ?
             ORDER BY s.tanggal_pengajuan DESC, s.id_sidang DESC',
            [$nip, $nip, $nip]
        );
    }

    /** Peran yang dipegang dosen pada sebuah sidang (bisa lebih dari satu). */
    public static function perananDosen(array $sidang, string $nip): array
    {
        $peran = [];
        if ($sidang['nip_pa'] === $nip) {
            $peran[] = 'PA';
        }
        if ($sidang['nip_pembimbing'] === $nip) {
            $peran[] = 'Pembimbing';
        }
        if ($sidang['nip_penguji'] === $nip) {
            $peran[] = 'Penguji';
        }
        return $peran;
    }

    /** Syarat sidang: [terpenuhi?, jumlah bimbingan selesai, minimal]. */
    public static function periksaSyarat(string $nim): array
    {
        $n = Bimbingan::hitungJumlahBimbingan($nim);
        $min = (int)config('min_bimbingan');
        return ['ok' => $n >= $min, 'jumlah' => $n, 'minimal' => $min];
    }

    public static function daftarSidang(string $nim): int
    {
        $m = Mahasiswa::cari($nim);
        $id = DB::insert(
            "INSERT INTO sidang (nim, tanggal_pengajuan, status) VALUES (?, ?, 'Diajukan')",
            [$nim, date('Y-m-d H:i:s')]
        );
        Notifikasi::kirimKeKoordinator("{$m['nama']} ({$nim}) mendaftar sidang KP dan menunggu penjadwalan.");
        Notifikasi::kirimKeDosen($m['nip_pembimbing'], "{$m['nama']} ({$nim}) mendaftar sidang KP.");
        return $id;
    }

    public static function jadwalkan(int $id, string $nipPenguji, string $tanggal, string $ruang): void
    {
        $s = self::cari($id);
        DB::exec('UPDATE sidang SET nip_penguji = ?, tanggal_sidang = ?, ruang = ? WHERE id_sidang = ?', [$nipPenguji, $tanggal, $ruang, $id]);
        Notifikasi::kirimKeMahasiswa($s['nim'], 'Sidang KP dijadwalkan ' . tgl($tanggal) . ", ruang {$ruang}.");
        Notifikasi::kirimKeDosen($nipPenguji, "Anda ditunjuk sebagai penguji sidang {$s['nama_mahasiswa']} pada " . tgl($tanggal) . '.');
        foreach (array_unique([$s['nip_pa'], $s['nip_pembimbing']]) as $nip) {
            Notifikasi::kirimKeDosen($nip, "Sidang {$s['nama_mahasiswa']} dijadwalkan " . tgl($tanggal) . '.');
        }
    }

    public static function ubahStatus(int $id, string $status): void
    {
        DB::exec('UPDATE sidang SET status = ? WHERE id_sidang = ?', [$status, $id]);
    }

    /** Sidang dimulai: dosen baru dapat menginput nilai. */
    public static function laksanakanSidang(int $id): void
    {
        $s = self::cari($id);
        self::ubahStatus($id, 'Berlangsung');
        Notifikasi::kirimKeMahasiswa($s['nim'], 'Sidang KP Anda dimulai.');
        foreach (array_unique(array_filter([$s['nip_pa'], $s['nip_pembimbing'], $s['nip_penguji']])) as $nip) {
            Notifikasi::kirimKeDosen($nip, "Sidang {$s['nama_mahasiswa']} berlangsung. Silakan input nilai.");
        }
    }

    public static function hapus(int $id): void
    {
        DB::exec('DELETE FROM sidang WHERE id_sidang = ?', [$id]);
    }

    public static function hitungStatus(): array
    {
        $rows = DB::all('SELECT status, COUNT(*) AS n FROM sidang GROUP BY status');
        $out = ['Diajukan' => 0, 'Berlangsung' => 0, 'Menunggu Koordinator' => 0, 'Lulus' => 0, 'Tidak Lulus' => 0];
        foreach ($rows as $r) {
            $out[$r['status']] = (int)$r['n'];
        }
        return $out;
    }
}
