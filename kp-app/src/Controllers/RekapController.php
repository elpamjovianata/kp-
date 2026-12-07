<?php
namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Models\NilaiSidang;
use App\Models\RekapNilai;
use App\Models\Sidang;
use App\Core\Database as DB;

/**
 * Use case Nilai KP (sisi Koordinator): melihat nilai tiga dosen, menginput nilai praktik
 * lapangan (eksternal), merekap, lalu menetapkan Lulus atau Tidak Lulus.
 */
final class RekapController extends Controller
{
    public function actionIndex(): void
    {
        $this->need('koordinator');
        $daftar = RekapNilai::daftar();
        $this->render('rekap/index', ['daftar' => $daftar, 'min' => count(NilaiSidang::PERAN), 'title' => 'Nilai KP']);
    }

    public function actionProses(): void
    {
        $this->need('koordinator');
        $s = Sidang::cari($this->idParam());
        if (!$s) {
            $this->abort(404, 'Data sidang tidak ditemukan.');
        }
        $nilai = NilaiSidang::untukSidang((int)$s['id_sidang']);
        $kurang = array_values(array_diff(NilaiSidang::PERAN, array_keys($nilai)));
        if ($kurang) {
            flash('error', 'Nilai belum lengkap. Belum masuk dari: ' . implode(', ', $kurang) . '.');
            redirect('rekap/index');
        }
        $rekap = RekapNilai::bySidang((int)$s['id_sidang']);
        $hasil = null;
        $praktik = $rekap['nilai_praktik_lapangan'] ?? '';

        if (is_post()) {
            csrf_verify();
            $teks = str_replace(',', '.', input('nilai_praktik'));
            $praktik = $teks;
            if (!is_numeric($teks) || (float)$teks < 0 || (float)$teks > 100) {
                flash('error', 'Nilai praktik lapangan harus berupa angka 0 sampai 100.');
            } elseif (input('aksi') === 'simpan') {
                RekapNilai::simpanRekap((int)$s['id_sidang'], (int)Auth::ref(), (float)$teks);
                flash('ok', 'Rekap tersimpan dan status kelulusan mahasiswa diperbarui.');
                redirect('rekap/index');
            } else {
                $hasil = RekapNilai::buatRekap((int)$s['id_sidang'], (float)$teks);
            }
        }
        $this->render('rekap/proses', compact('s', 'nilai', 'rekap', 'hasil', 'praktik') + ['title' => 'Rekap nilai']);
    }

    /** Batalkan rekap: status sidang kembali ke Menunggu Koordinator. */
    public function actionReset(): void
    {
        $this->need('koordinator');
        $this->postOnly();
        $s = Sidang::cari($this->idParam());
        if (!$s || !RekapNilai::bySidang((int)$s['id_sidang'])) {
            $this->abort(404, 'Rekap tidak ditemukan.');
        }
        DB::transaction(function () use ($s) {
            DB::exec('DELETE FROM rekap_nilai WHERE id_sidang = ?', [$s['id_sidang']]);
            Sidang::ubahStatus((int)$s['id_sidang'], 'Menunggu Koordinator');
        });
        flash('ok', 'Rekap dibatalkan. Sidang kembali menunggu koordinator.');
        redirect('rekap/index');
    }

    public function actionEkspor(): void
    {
        $this->need('koordinator');
        $rows = RekapNilai::daftar();
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="rekap-nilai-kp-' . date('Ymd') . '.csv"');
        $out = fopen('php://output', 'w');
        fwrite($out, "\xEF\xBB\xBF");
        fputcsv($out, ['NIM', 'Nama', 'Nilai Dosen (rata-rata)', 'Nilai Praktik Lapangan', 'Nilai Akhir', 'Status'], ',', '"', '\\');
        foreach ($rows as $r) {
            fputcsv($out, [
                $r['nim'], $r['nama_mahasiswa'],
                $r['rata_dosen'] !== null ? round((float)$r['rata_dosen'], 2) : '',
                $r['nilai_praktik_lapangan'] ?? '', $r['nilai_akhir'] ?? '',
                $r['status_kelulusan'] ?? $r['status'],
            ], ',', '"', '\\');
        }
        fclose($out);
        exit;
    }
}
