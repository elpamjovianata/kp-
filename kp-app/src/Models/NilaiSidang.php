<?php
namespace App\Models;

use App\Core\Database as DB;

/**
 * NilaiKP / NilaiSidang: inputNilai(), tentukanKelulusan().
 * Satu sidang menampung maksimal tiga nilai: PA, Pembimbing, Penguji.
 */
final class NilaiSidang
{
    public const PERAN = ['PA', 'Pembimbing', 'Penguji'];

    public static function untukSidang(int $idSidang): array
    {
        $rows = DB::all(
            'SELECT n.*, d.nama AS nama_dosen FROM nilai_sidang n JOIN dosen d ON d.nip = n.nip WHERE n.id_sidang = ?',
            [$idSidang]
        );
        $out = [];
        foreach ($rows as $r) {
            $out[$r['peran_dosen']] = $r;
        }
        return $out;
    }

    public static function lengkap(int $idSidang): bool
    {
        return (int)DB::val('SELECT COUNT(*) FROM nilai_sidang WHERE id_sidang = ?', [$idSidang]) >= count(self::PERAN);
    }

    public static function rataRata(int $idSidang): ?float
    {
        $v = DB::val('SELECT AVG(nilai) FROM nilai_sidang WHERE id_sidang = ?', [$idSidang]);
        return $v === null ? null : (float)$v;
    }

    /**
     * Simpan atau perbarui nilai satu peran. Setelah ketiga nilai masuk, status sidang menjadi
     * "Menunggu Koordinator" dan koordinator diberi tahu.
     */
    public static function inputNilai(int $idSidang, string $nip, string $peran, float $nilai): void
    {
        $ada = DB::val('SELECT id_nilai FROM nilai_sidang WHERE id_sidang = ? AND peran_dosen = ?', [$idSidang, $peran]);
        $nilai = round($nilai, 2);
        if ($ada) {
            DB::exec(
                'UPDATE nilai_sidang SET nip = ?, nilai = ?, tanggal_input = ? WHERE id_nilai = ?',
                [$nip, $nilai, date('Y-m-d H:i:s'), $ada]
            );
        } else {
            DB::exec(
                'INSERT INTO nilai_sidang (id_sidang, nip, peran_dosen, nilai, tanggal_input) VALUES (?, ?, ?, ?, ?)',
                [$idSidang, $nip, $peran, $nilai, date('Y-m-d H:i:s')]
            );
        }

        $s = Sidang::cari($idSidang);
        if ($s['status'] === 'Berlangsung' && self::lengkap($idSidang)) {
            Sidang::ubahStatus($idSidang, 'Menunggu Koordinator');
            Notifikasi::kirimKeKoordinator("Ketiga nilai sidang {$s['nama_mahasiswa']} sudah masuk. Siap direkap.");
            Notifikasi::kirimKeMahasiswa(
                $s['nim'],
                'Koordinator sedang memproses dengan pihak yang terlibat dalam penilaian sidang Kerja Praktik Anda.'
            );
        }
    }

    /** Lulus jika nilai akhir lebih dari batas pada konfigurasi (default 56). */
    public static function tentukanKelulusan(float $nilaiAkhir): string
    {
        return $nilaiAkhir > (float)config('nilai_lulus_di_atas') ? 'Lulus' : 'Tidak Lulus';
    }
}
