<?php
declare(strict_types=1);

final class PengajuanController extends Controller
{
    public function index(): void
    {
        $aktor = $this->user->aktor();
        if ($aktor instanceof DosenPA) {
            $status = $this->query('status', ['semua', 'Menunggu', 'Disetujui', 'Ditolak'], 'semua');
            $this->view('pengajuan/dosen', [
                'title'  => 'Pemeriksaan pengajuan KP',
                'daftar' => $aktor->daftarPengajuan($status === 'semua' ? null : $status),
                'status' => $status,
            ]);
            return;
        }
        $this->halamanMahasiswa($aktor);
    }

    private function halamanMahasiswa(Mahasiswa $m, array $errors = [], array $old = [], ?PengajuanKP $edit = null): void
    {
        $riwayat = $m->lihatStatusPengajuan();
        $terakhir = $riwayat[0] ?? null;
        $mode = match (true) {
            $edit !== null                                 => 'ubah',
            $terakhir === null                             => 'baru',
            $terakhir->status === PengajuanKP::DITOLAK     => 'ulang',
            default                                        => null,
        };
        // Form ajukan ulang diisi data lama agar tinggal diperbaiki (alur 6b).
        $sumber = $edit ?? ($mode === 'ulang' ? $terakhir : null);
        if ($old === [] && $sumber !== null) {
            $old = ['judulKP' => $sumber->judulKP, 'namaPerusahaan' => $sumber->namaPerusahaan, 'idDosenPA' => (string) $sumber->idDosenPA];
        }
        $this->view('pengajuan/mahasiswa', [
            'title' => 'Pengajuan KP', 'riwayat' => $riwayat, 'mode' => $mode, 'edit' => $edit,
            'dosen' => DosenPA::pilihan(), 'errors' => $errors, 'old' => $old,
        ], $errors ? 422 : 200);
    }

    public function ubah(): void
    {
        $m = $this->user->aktor();
        try {
            $p = $m->pengajuanMenunggu($this->idParam($_GET));
        } catch (BusinessException $e) {
            Session::flash('error', $e->getMessage());
            redirect('pengajuan');
        }
        $this->halamanMahasiswa($m, edit: $p);
    }

    public function simpan(): void
    {
        $m = $this->user->aktor();
        $id = ($_POST['id'] ?? '') === '' ? null : $this->idParam($_POST);
        $mode = $_POST['mode'] ?? '';
        try {
            if ($id !== null) {
                $m->ubahPengajuan($id, $_POST);
                Session::flash('success', 'Perubahan pengajuan disimpan.');
            } elseif ($mode === 'ulang') {
                $m->ajukanUlangKP($_POST);
                Session::flash('success', 'Pengajuan ulang terkirim ke Dosen PA untuk diperiksa kembali.');
            } else {
                $m->ajukanKP($_POST);
                Session::flash('success', 'Data pengajuan berhasil disimpan dan dikirim ke Dosen PA.');
            }
        } catch (ValidationException $e) {
            $this->halamanMahasiswa($m, $e->errors, $_POST, $id !== null ? $m->pengajuanMenunggu($id) : null);
            return;
        } catch (BusinessException $e) {
            Session::flash('error', $e->getMessage());
        }
        redirect('pengajuan');
    }

    public function hapus(): void
    {
        $m = $this->user->aktor();
        $id = $this->idParam($_POST);
        $this->action(fn () => $m->batalkanPengajuan($id), 'Pengajuan dibatalkan.', 'pengajuan');
    }

    public function detail(): void
    {
        $dosen = $this->user->aktor();
        $this->view('pengajuan/detail', [
            'title' => 'Periksa pengajuan', 'p' => $dosen->periksaPengajuan($this->idParam($_GET)),
        ]);
    }

    public function putuskan(): void
    {
        $dosen = $this->user->aktor();
        $id = $this->idParam($_POST);
        $keputusan = $_POST['keputusan'] ?? '';
        try {
            if ($keputusan === 'setuju') {
                $dosen->setujuiPengajuan($id);
                Session::flash('success', 'Pengajuan disetujui (ACC).');
            } elseif ($keputusan === 'tolak') {
                $dosen->tolakPengajuan($id, $_POST);
                Session::flash('success', 'Pengajuan ditolak dan catatan dikirim ke mahasiswa.');
            } else {
                throw new BusinessException('Pilih setujui atau tolak.');
            }
        } catch (ValidationException $e) {
            $this->view('pengajuan/detail', [
                'title' => 'Periksa pengajuan', 'p' => $dosen->periksaPengajuan($id), 'errors' => $e->errors, 'old' => $_POST,
            ], 422);
            return;
        } catch (BusinessException $e) {
            Session::flash('error', $e->getMessage());
        }
        redirect('pengajuan.detail', ['id' => $id]);
    }
}
