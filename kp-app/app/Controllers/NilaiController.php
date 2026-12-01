<?php
declare(strict_types=1);

final class NilaiController extends Controller
{
    public function index(): void
    {
        $aktor = $this->user->aktor();
        if ($aktor instanceof Mahasiswa) {
            $this->view('nilai/mahasiswa', ['title' => 'Nilai KP', 'daftar' => $aktor->lihatNilai()]);
            return;
        }
        $cari = is_string($_GET['q'] ?? null) ? mb_substr(trim($_GET['q']), 0, 100) : '';
        $filter = $this->query('filter', ['semua', 'belum', 'lulus', 'tidak_lulus'], 'semua');
        $halaman = is_string($_GET['hal'] ?? null) && ctype_digit($_GET['hal']) ? (int) substr($_GET['hal'], 0, 6) : 1;
        $this->view('nilai/koordinator', [
            'title' => 'Nilai KP', 'cari' => $cari, 'filter' => $filter,
            'hasil' => $aktor->lihatNilai($cari, $filter, $halaman),
            'belum' => count($aktor->nilaiBelumLengkap()),
        ]);
    }

    public function rekap(): void
    {
        $k = $this->user->aktor();
        $pratinjau = RekapNilai::baru($k->idKoordinator);
        $pratinjau->buatRekap();
        $this->view('rekap/index', [
            'title' => 'Rekap nilai', 'pratinjau' => $pratinjau,
            'belum' => $k->nilaiBelumLengkap(), 'tersimpan' => RekapNilai::semua(),
        ]);
    }

    public function simpanRekap(): void
    {
        $k = $this->user->aktor();
        $sidik = is_string($_POST['sidik'] ?? null) ? $_POST['sidik'] : '';
        try {
            $rekap = $k->rekapNilai($sidik, isset($_POST['setuju']));
            Session::flash('success', "Rekap nilai berhasil disimpan untuk {$rekap->jumlahMahasiswa} mahasiswa.");
            redirect('rekap.detail', ['id' => $rekap->idRekap]);
        } catch (BusinessException $e) {
            Session::flash('error', $e->getMessage());
            redirect('rekap');
        }
    }

    public function detailRekap(): void
    {
        $rekap = RekapNilai::cari($this->idParam($_GET)) ?? throw HttpException::notFound();
        $this->view('rekap/detail', ['title' => 'Detail rekap', 'rekap' => $rekap]);
    }

    public function hapusRekap(): void
    {
        $k = $this->user->aktor();
        $id = $this->idParam($_POST);
        $this->action(fn () => $k->hapusRekap($id), 'Rekap dihapus. Nilai di dalamnya dapat diperbaiki dan direkap ulang.', 'rekap');
    }
}
