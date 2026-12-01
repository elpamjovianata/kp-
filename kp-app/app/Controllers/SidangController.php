<?php
declare(strict_types=1);

final class SidangController extends Controller
{
    public function index(): void
    {
        $aktor = $this->user->aktor();
        if ($aktor instanceof DosenPenguji) {
            $status = $this->query('status', ['semua', 'Terdaftar', 'Dilaksanakan', 'Dinilai'], 'semua');
            $this->view('sidang/dosen', [
                'title'  => 'Sidang dan nilai KP',
                'daftar' => $aktor->daftarSidangUji($status === 'semua' ? null : $status),
                'status' => $status,
            ]);
            return;
        }
        $this->halamanMahasiswa($aktor);
    }

    private function halamanMahasiswa(Mahasiswa $m, array $errors = [], array $old = [], ?SidangKP $edit = null): void
    {
        $halangan = null;
        if ($edit === null) {
            try {
                $m->pastikanBolehDaftarSidang();
            } catch (BusinessException $e) {
                $halangan = $e->getMessage();
            }
        }
        if ($old === [] && $edit !== null) {
            $old = ['tanggalSidang' => $edit->tanggalSidang->format('Y-m-d'), 'idDosenPenguji' => (string) $edit->idDosenPenguji];
        }
        $this->view('sidang/mahasiswa', [
            'title' => 'Sidang KP', 'riwayat' => $m->lihatNilai(), 'jumlah' => $m->jumlahBimbingan(),
            'halangan' => $halangan, 'edit' => $edit, 'dosen' => DosenPenguji::pilihan(),
            'errors' => $errors, 'old' => $old,
        ], $errors ? 422 : 200);
    }

    public function ubah(): void
    {
        $m = $this->user->aktor();
        try {
            $s = $m->sidangTerdaftar($this->idParam($_GET));
        } catch (BusinessException $e) {
            Session::flash('error', $e->getMessage());
            redirect('sidang');
        }
        $this->halamanMahasiswa($m, edit: $s);
    }

    public function simpan(): void
    {
        $m = $this->user->aktor();
        $id = ($_POST['id'] ?? '') === '' ? null : $this->idParam($_POST);
        try {
            if ($id === null) {
                $m->daftarSidang($_POST);
                Session::flash('success', 'Pendaftaran sidang KP disimpan.');
            } else {
                $m->ubahSidang($id, $_POST);
                Session::flash('success', 'Jadwal sidang diperbarui.');
            }
        } catch (ValidationException $e) {
            $this->halamanMahasiswa($m, $e->errors, $_POST, $id !== null ? $m->sidangTerdaftar($id) : null);
            return;
        } catch (BusinessException $e) {
            Session::flash('error', $e->getMessage());
        }
        redirect('sidang');
    }

    public function hapus(): void
    {
        $m = $this->user->aktor();
        $id = $this->idParam($_POST);
        $this->action(fn () => $m->batalkanSidang($id), 'Pendaftaran sidang dibatalkan.', 'sidang');
    }

    public function detail(): void
    {
        $this->halamanDetail($this->user->aktor(), $this->idParam($_GET));
    }

    private function halamanDetail(DosenPenguji $d, int $id, array $errors = [], array $old = []): void
    {
        $this->view('sidang/detail', [
            'title' => 'Penilaian sidang', 's' => $d->sidangSaya($id), 'errors' => $errors, 'old' => $old,
        ], $errors ? 422 : 200);
    }

    public function laksanakan(): void
    {
        $d = $this->user->aktor();
        $id = $this->idParam($_POST);
        $this->action(fn () => $d->lakukanPenilaian($id), 'Sidang ditandai dilaksanakan. Silakan input nilai.', 'sidang.detail', ['id' => $id]);
    }

    public function nilai(): void
    {
        $d = $this->user->aktor();
        $id = $this->idParam($_POST);
        try {
            $n = $d->inputNilai($id, $_POST);
            Session::flash('success', 'Nilai ' . angka($n->nilai) . " disimpan. Status kelulusan: {$n->statusKelulusan}.");
        } catch (ValidationException $e) {
            $this->halamanDetail($d, $id, $e->errors, $_POST);
            return;
        } catch (BusinessException $e) {
            Session::flash('error', $e->getMessage());
        }
        redirect('sidang.detail', ['id' => $id]);
    }

    public function hapusNilai(): void
    {
        $d = $this->user->aktor();
        $id = $this->idParam($_POST);
        $this->action(fn () => $d->hapusNilai($id), 'Nilai dihapus. Sidang kembali menunggu input nilai.', 'sidang.detail', ['id' => $id]);
    }
}
