<?php
declare(strict_types=1);

final class DashboardController extends Controller
{
    public function index(): void
    {
        $aktor = $this->user->aktor();
        $data = ['title' => 'Beranda', 'aktor' => $aktor, 'notifikasi' => Notifikasi::terbaru($this->user->idPengguna)];

        if ($aktor instanceof Mahasiswa) {
            $data['pengajuan'] = $aktor->lihatStatusPengajuan()[0] ?? null;
            $data['jumlah'] = $aktor->jumlahBimbingan();
            $data['sidang'] = $aktor->lihatNilai()[0] ?? null;
        } else {
            $data['ringkasan'] = match (true) {
                $aktor instanceof DosenPA => [
                    ['Pengajuan menunggu pemeriksaan', count($aktor->daftarPengajuan('Menunggu')), url('pengajuan', ['status' => 'Menunggu'])],
                ],
                $aktor instanceof DosenPembimbing => [
                    ['Permintaan menunggu konfirmasi', count($aktor->daftarBimbingan('Diajukan')), url('bimbingan', ['status' => 'Diajukan'])],
                    ['Jadwal menunggu pencatatan hasil', count($aktor->daftarBimbingan('Terjadwal')), url('bimbingan', ['status' => 'Terjadwal'])],
                ],
                $aktor instanceof DosenPenguji => [
                    ['Sidang terdaftar', count($aktor->daftarSidangUji('Terdaftar')), url('sidang', ['status' => 'Terdaftar'])],
                    ['Sidang menunggu input nilai', count($aktor->daftarSidangUji('Dilaksanakan')), url('sidang', ['status' => 'Dilaksanakan'])],
                ],
                $aktor instanceof Koordinator => [
                    ['Nilai belum masuk', count($aktor->nilaiBelumLengkap()), url('nilai', ['filter' => 'belum'])],
                    ['Nilai belum direkap', $this->belumDirekap(), url('rekap')],
                ],
                default => [],
            };
        }
        $this->view('dashboard/index', $data);
    }

    private function belumDirekap(): int
    {
        $rekap = RekapNilai::baru(0);
        $rekap->buatRekap();
        return count($rekap->anggota());
    }

    public function bacaNotifikasi(): void
    {
        Notifikasi::tandaiDibaca($this->user->idPengguna);
        redirect('dashboard');
    }
}
