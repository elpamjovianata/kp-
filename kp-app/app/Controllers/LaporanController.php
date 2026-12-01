<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\HttpException;
use App\Core\Session;
use App\Core\View;
use App\Models\Koordinator;
use App\Models\LaporanRekap;

final class LaporanController extends Controller
{
    public function index(): void
    {
        [$daftar, $pager] = LaporanRekap::daftar($this->user()->getIdUser(), $this->page());
        View::render('laporan/index', ['title' => 'Laporan Rekap', 'daftar' => $daftar, 'pager' => $pager]);
    }

    public function generate(): void
    {
        $user = $this->user();
        if (!$user instanceof Koordinator) {
            throw HttpException::forbidden();
        }
        $laporan = $user->lihatLaporanRekap(input('periode'));
        $laporan->simpan();
        Session::flash('success', 'Laporan periode ' . $laporan->getPeriode() . ' dibuat.');
        redirect('laporan.show', ['id' => $laporan->getIdLaporan()]);
    }

    public function show(): void
    {
        $laporan = $this->laporan(query('id'));
        $laporan->generate();
        View::render('laporan/show', ['title' => 'Rekap ' . $laporan->getPeriode(), 'laporan' => $laporan]);
    }

    public function export(): void
    {
        $this->laporan(query('id'))->ekspor();
    }

    public function delete(): void
    {
        $this->laporan(input('id'))->hapus();
        Session::flash('success', 'Arsip laporan dihapus. Data KP tidak terpengaruh.');
        redirect('laporan.index');
    }

    private function laporan(string $id): LaporanRekap
    {
        return LaporanRekap::cari($id, $this->user()->getIdUser()) ?? throw HttpException::notFound();
    }
}
