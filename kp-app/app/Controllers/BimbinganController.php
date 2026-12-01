<?php
declare(strict_types=1);

final class BimbinganController extends Controller
{
    public function index(): void
    {
        $aktor = $this->user->aktor();
        if ($aktor instanceof DosenPembimbing) {
            $status = $this->query('status', ['semua', 'Diajukan', 'Terjadwal', 'Selesai'], 'semua');
            $this->view('bimbingan/dosen', [
                'title'  => 'Bimbingan mahasiswa',
                'daftar' => $aktor->daftarBimbingan($status === 'semua' ? null : $status),
                'status' => $status,
            ]);
            return;
        }
        $this->halamanMahasiswa($aktor);
    }

    private function halamanMahasiswa(Mahasiswa $m, array $errors = [], array $old = [], ?Bimbingan $edit = null): void
    {
        $halangan = null;
        if ($edit === null) {
            try {
                $m->pastikanBolehBimbingan();
            } catch (BusinessException $e) {
                $halangan = $e->getMessage();
            }
        }
        if ($old === [] && $edit !== null) {
            $old = [
                'tanggalBimbingan' => $edit->tanggalBimbingan->format('Y-m-d'),
                'materi' => $edit->materi,
                'idDosenPembimbing' => (string) $edit->idDosenPembimbing,
            ];
        }
        $this->view('bimbingan/mahasiswa', [
            'title' => 'Bimbingan', 'riwayat' => $m->lihatRiwayatBimbingan(), 'jumlah' => $m->jumlahBimbingan(),
            'halangan' => $halangan, 'edit' => $edit, 'dosen' => DosenPembimbing::pilihan(),
            'errors' => $errors, 'old' => $old,
        ], $errors ? 422 : 200);
    }

    public function ubah(): void
    {
        $m = $this->user->aktor();
        try {
            $b = $m->bimbinganDiajukan($this->idParam($_GET));
        } catch (BusinessException $e) {
            Session::flash('error', $e->getMessage());
            redirect('bimbingan');
        }
        $this->halamanMahasiswa($m, edit: $b);
    }

    public function simpan(): void
    {
        $m = $this->user->aktor();
        $id = ($_POST['id'] ?? '') === '' ? null : $this->idParam($_POST);
        try {
            if ($id === null) {
                $m->ajukanBimbingan($_POST);
                Session::flash('success', 'Permintaan bimbingan dikirim ke Dosen Pembimbing.');
            } else {
                $m->ubahBimbingan($id, $_POST);
                Session::flash('success', 'Permintaan bimbingan diperbarui.');
            }
        } catch (ValidationException $e) {
            $this->halamanMahasiswa($m, $e->errors, $_POST, $id !== null ? $m->bimbinganDiajukan($id) : null);
            return;
        } catch (BusinessException $e) {
            Session::flash('error', $e->getMessage());
        }
        redirect('bimbingan');
    }

    public function hapus(): void
    {
        $m = $this->user->aktor();
        $id = $this->idParam($_POST);
        $this->action(fn () => $m->batalkanBimbingan($id), 'Permintaan bimbingan dibatalkan.', 'bimbingan');
    }

    public function detail(): void
    {
        $this->halamanDetail($this->user->aktor(), $this->idParam($_GET));
    }

    private function halamanDetail(DosenPembimbing $d, int $id, array $errors = [], array $old = []): void
    {
        $b = $d->bimbinganSaya($id);
        $this->view('bimbingan/detail', [
            'title' => 'Detail bimbingan', 'b' => $b, 'errors' => $errors, 'old' => $old,
            'jumlah' => $b->hitungJumlahBimbingan(),
        ], $errors ? 422 : 200);
    }

    public function konfirmasi(): void
    {
        $d = $this->user->aktor();
        $id = $this->idParam($_POST);
        try {
            $d->lakukanBimbingan($id, $_POST);
            Session::flash('success', 'Jadwal bimbingan dikonfirmasi.');
        } catch (ValidationException $e) {
            $this->halamanDetail($d, $id, $e->errors, $_POST);
            return;
        } catch (BusinessException $e) {
            Session::flash('error', $e->getMessage());
        }
        redirect('bimbingan.detail', ['id' => $id]);
    }

    public function catat(): void
    {
        $d = $this->user->aktor();
        $id = $this->idParam($_POST);
        try {
            $jumlah = $d->catatBimbingan($id, $_POST);
            Session::flash('success', "Riwayat bimbingan disimpan. Mahasiswa ini telah menyelesaikan $jumlah bimbingan.");
        } catch (ValidationException $e) {
            $this->halamanDetail($d, $id, $e->errors, $_POST);
            return;
        } catch (BusinessException $e) {
            Session::flash('error', $e->getMessage());
        }
        redirect('bimbingan.detail', ['id' => $id]);
    }
}
