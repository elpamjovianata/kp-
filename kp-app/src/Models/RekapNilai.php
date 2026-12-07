<?php
namespace App\Models;

use App\Core\Database as DB;

/** RekapNilai: buatRekap(), simpanRekap(). */
final class RekapNilai
{
    public static function bySidang(int $idSidang): ?array
    {
        return DB::one('SELECT * FROM rekap_nilai WHERE id_sidang = ?', [$idSidang]);
    }

    /** Seluruh sidang beserta kelengkapan nilai dan rekapnya, untuk tabel koordinator. */
    public static function daftar(): array
    {
        $rows = DB::all(
            "SELECT s.id_sidang, s.nim, s.status, s.tanggal_sidang, m.nama AS nama_mahasiswa,
                    r.nilai_praktik_lapangan, r.nilai_akhir, r.status_kelulusan, r.tanggal_rekap,
                    (SELECT COUNT(*) FROM nilai_sidang n WHERE n.id_sidang = s.id_sidang) AS jumlah_nilai,
                    (SELECT AVG(n.nilai) FROM nilai_sidang n WHERE n.id_sidang = s.id_sidang) AS rata_dosen
             FROM sidang s
             JOIN mahasiswa m ON m.nim = s.nim
             LEFT JOIN rekap_nilai r ON r.id_sidang = s.id_sidang
             ORDER BY m.nim"
        );
        return $rows;
    }

    /**
     * Hitung rekap tanpa menyimpan. Mengembalikan null bila nilai tiga dosen belum lengkap.
     * nilai_akhir = rata-rata nilai dosen x bobot sidang + nilai praktik x bobot praktik.
     */
    public static function buatRekap(int $idSidang, float $nilaiPraktik): ?array
    {
        if (!NilaiSidang::lengkap($idSidang)) {
            return null;
        }
        $rata = NilaiSidang::rataRata($idSidang);
        $b = config('bobot');
        $akhir = round($rata * $b['sidang'] + $nilaiPraktik * $b['praktik'], 2);
        return [
            'rata_dosen'  => round($rata, 2),
            'praktik'     => round($nilaiPraktik, 2),
            'nilai_akhir' => $akhir,
            'status'      => NilaiSidang::tentukanKelulusan($akhir),
        ];
    }

    /** Simpan rekap (baru atau perbarui), perbarui status sidang, dan beri tahu mahasiswa. */
    public static function simpanRekap(int $idSidang, int $idKoordinator, float $nilaiPraktik): ?array
    {
        $h = self::buatRekap($idSidang, $nilaiPraktik);
        if ($h === null) {
            return null;
        }
        DB::transaction(function () use ($idSidang, $idKoordinator, $h) {
            $ada = DB::val('SELECT id_rekap FROM rekap_nilai WHERE id_sidang = ?', [$idSidang]);
            $now = date('Y-m-d H:i:s');
            if ($ada) {
                DB::exec(
                    'UPDATE rekap_nilai SET id_koordinator = ?, nilai_praktik_lapangan = ?, nilai_akhir = ?, status_kelulusan = ?, tanggal_rekap = ? WHERE id_rekap = ?',
                    [$idKoordinator, $h['praktik'], $h['nilai_akhir'], $h['status'], $now, $ada]
                );
            } else {
                DB::exec(
                    'INSERT INTO rekap_nilai (id_sidang, id_koordinator, nilai_praktik_lapangan, nilai_akhir, status_kelulusan, tanggal_rekap) VALUES (?, ?, ?, ?, ?, ?)',
                    [$idSidang, $idKoordinator, $h['praktik'], $h['nilai_akhir'], $h['status'], $now]
                );
            }
            Sidang::ubahStatus($idSidang, $h['status']);
        });
        $s = Sidang::cari($idSidang);
        Notifikasi::kirimKeMahasiswa(
            $s['nim'],
            "Hasil KP Anda: {$h['status']} dengan nilai akhir " . angka($h['nilai_akhir']) . '.'
        );
        return $h;
    }

    public static function hitungLulus(): array
    {
        return [
            'Lulus'       => (int)DB::val("SELECT COUNT(*) FROM rekap_nilai WHERE status_kelulusan = 'Lulus'"),
            'Tidak Lulus' => (int)DB::val("SELECT COUNT(*) FROM rekap_nilai WHERE status_kelulusan = 'Tidak Lulus'"),
        ];
    }
}
