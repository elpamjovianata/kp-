<?php
namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Models\Bimbingan;
use App\Models\Dosen;
use App\Models\Mahasiswa;
use App\Models\NilaiSidang;
use App\Models\PengajuanKP;
use App\Models\RekapNilai;
use App\Models\Sidang;

final class DashboardController extends Controller
{
    public function actionIndex(): void
    {
        $this->need();
        switch (Auth::role()) {
            case 'mahasiswa':
                $this->mahasiswa();
                break;
            case 'dosen':
                $this->dosen();
                break;
            default:
                $this->koordinator();
        }
    }

    private function mahasiswa(): void
    {
        $nim = Auth::ref();
        $mhs = Mahasiswa::cari($nim);
        $daftar = PengajuanKP::milikMahasiswa($nim);
        $terakhir = $daftar[0] ?? null;
        $disetujui = PengajuanKP::disetujui($nim);
        $syarat = Sidang::periksaSyarat($nim);
        $sidang = Sidang::byMahasiswa($nim);
        $rekap = $sidang ? RekapNilai::bySidang((int)$sidang['id_sidang']) : null;
        $this->render('dashboard/mahasiswa', compact('mhs', 'terakhir', 'disetujui', 'syarat', 'sidang', 'rekap') + ['title' => 'Beranda']);
    }

    private function dosen(): void
    {
        $nip = Auth::ref();
        $peran = Dosen::ringkasPeran($nip);
        $menunggu = PengajuanKP::untukDosenPA($nip, 'Menunggu');
        $bimb = Bimbingan::ringkasUntukDosen($nip);
        $bimbinganPerlu = array_values(array_filter(
            Bimbingan::untukPembimbing($nip),
            fn($b) => $b['status'] !== 'Selesai'
        ));
        $perluNilai = [];
        foreach (Sidang::untukDosen($nip) as $s) {
            if (!in_array($s['status'], ['Berlangsung', 'Menunggu Koordinator'], true)) {
                continue;
            }
            $nilai = NilaiSidang::untukSidang((int)$s['id_sidang']);
            foreach (Sidang::perananDosen($s, $nip) as $p) {
                if (!isset($nilai[$p]) && $s['status'] === 'Berlangsung') {
                    $perluNilai[] = $s + ['peran' => $p];
                }
            }
        }
        $this->render('dashboard/dosen', compact('peran', 'menunggu', 'bimb', 'bimbinganPerlu', 'perluNilai') + ['title' => 'Beranda']);
    }

    private function koordinator(): void
    {
        $status = Sidang::hitungStatus();
        $lulus = RekapNilai::hitungLulus();
        $jumlahMhs = Mahasiswa::jumlah();
        $perlu = array_values(array_filter(
            Sidang::semua(),
            fn($s) => in_array($s['status'], ['Diajukan', 'Berlangsung', 'Menunggu Koordinator'], true)
        ));
        $this->render('dashboard/koordinator', compact('status', 'lulus', 'jumlahMhs', 'perlu') + ['title' => 'Beranda']);
    }
}
