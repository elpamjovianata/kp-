<?php
namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Models\Bimbingan;
use App\Models\PengajuanKP;

/** Use case Bimbingan: Mahasiswa mengajukan, Dosen Pembimbing mengonfirmasi dan mencatat hasil. */
final class BimbinganController extends Controller
{
    public function actionIndex(): void
    {
        $this->need();
        $role = Auth::role();
        $jumlah = null;
        $disetujui = null;
        if ($role === 'mahasiswa') {
            $daftar = Bimbingan::milikMahasiswa(Auth::ref());
            $jumlah = Bimbingan::hitungJumlahBimbingan(Auth::ref());
            $disetujui = PengajuanKP::disetujui(Auth::ref());
        } elseif ($role === 'dosen') {
            $daftar = Bimbingan::untukPembimbing(Auth::ref());
        } else {
            $daftar = Bimbingan::semua();
        }
        $min = (int)config('min_bimbingan');
        $this->render('bimbingan/index', compact('daftar', 'jumlah', 'disetujui', 'min') + ['title' => 'Bimbingan']);
    }

    public function actionCreate(): void
    {
        $this->need('mahasiswa');
        $this->syaratPengajuan();
        $this->render('bimbingan/form', ['b' => [], 'mode' => 'baru', 'title' => 'Ajukan bimbingan']);
        clear_old();
    }

    public function actionStore(): void
    {
        $this->need('mahasiswa');
        $this->postOnly();
        $this->syaratPengajuan();
        [$d, $err] = $this->validasi();
        if ($err) {
            keep_old($_POST);
            flash('error', implode(' ', $err));
            redirect('bimbingan/create');
        }
        Bimbingan::simpanBimbingan(Auth::ref(), $d);
        flash('ok', 'Permintaan bimbingan terkirim ke dosen pembimbing.');
        redirect('bimbingan/index');
    }

    public function actionEdit(): void
    {
        $this->need('mahasiswa');
        $b = $this->muatMilikMahasiswa();
        $this->render('bimbingan/form', ['b' => $b, 'mode' => 'ubah', 'title' => 'Ubah bimbingan']);
        clear_old();
    }

    public function actionUpdate(): void
    {
        $this->need('mahasiswa');
        $this->postOnly();
        $b = $this->muatMilikMahasiswa();
        [$d, $err] = $this->validasi();
        if ($err) {
            keep_old($_POST);
            flash('error', implode(' ', $err));
            redirect('bimbingan/edit', ['id' => $b['id_bimbingan']]);
        }
        Bimbingan::ubah((int)$b['id_bimbingan'], $d);
        flash('ok', 'Permintaan bimbingan diperbarui.');
        redirect('bimbingan/index');
    }

    public function actionHapus(): void
    {
        $this->need('mahasiswa');
        $this->postOnly();
        $b = $this->muatMilikMahasiswa();
        Bimbingan::hapus((int)$b['id_bimbingan']);
        flash('ok', 'Permintaan bimbingan dihapus.');
        redirect('bimbingan/index');
    }

    public function actionKonfirmasi(): void
    {
        $this->need('dosen');
        $this->postOnly();
        $b = $this->muatMilikPembimbing();
        if ($b['status'] !== 'Diajukan') {
            flash('error', 'Bimbingan ini sudah dikonfirmasi.');
            redirect('bimbingan/index');
        }
        $tgl = input('tanggal_bimbingan', $b['tanggal_bimbingan']);
        if (!valid_date($tgl)) {
            flash('error', 'Tanggal tidak valid.');
            redirect('bimbingan/index');
        }
        Bimbingan::konfirmasi((int)$b['id_bimbingan'], $tgl);
        flash('ok', 'Bimbingan dikonfirmasi.');
        redirect('bimbingan/index');
    }

    /** Dosen pembimbing mencatat hasil dan evaluasi bimbingan. */
    public function actionHasil(): void
    {
        $this->need('dosen');
        $b = $this->muatMilikPembimbing();
        if ($b['status'] === 'Diajukan') {
            flash('error', 'Konfirmasi bimbingan terlebih dahulu sebelum mencatat hasil.');
            redirect('bimbingan/index');
        }
        if (is_post()) {
            csrf_verify();
            $hasil = input('hasil_bimbingan');
            if (mb_strlen($hasil) < 5) {
                keep_old($_POST);
                flash('error', 'Catatan hasil bimbingan minimal 5 karakter.');
                redirect('bimbingan/hasil', ['id' => $b['id_bimbingan']]);
            }
            Bimbingan::catatHasil((int)$b['id_bimbingan'], mb_substr($hasil, 0, 5000));
            flash('ok', 'Hasil bimbingan disimpan.');
            redirect('bimbingan/index');
        }
        $this->render('bimbingan/hasil', ['b' => $b, 'title' => 'Hasil bimbingan']);
        clear_old();
    }

    /** Bimbingan hanya dapat diajukan setelah pengajuan KP disetujui Dosen PA. */
    private function syaratPengajuan(): void
    {
        if (!PengajuanKP::disetujui(Auth::ref())) {
            flash('error', 'Bimbingan baru dapat diajukan setelah pengajuan KP disetujui Dosen PA.');
            redirect('bimbingan/index');
        }
    }

    private function muatMilikMahasiswa(): array
    {
        $b = Bimbingan::cari($this->idParam());
        if (!$b || $b['nim'] !== Auth::ref()) {
            $this->abort(404, 'Data bimbingan tidak ditemukan.');
        }
        if ($b['status'] !== 'Diajukan') {
            flash('error', 'Bimbingan yang sudah dikonfirmasi tidak dapat diubah atau dihapus.');
            redirect('bimbingan/index');
        }
        return $b;
    }

    private function muatMilikPembimbing(): array
    {
        $b = Bimbingan::cari($this->idParam());
        if (!$b || $b['nip_pembimbing'] !== Auth::ref()) {
            $this->abort(404, 'Data bimbingan tidak ditemukan.');
        }
        return $b;
    }

    private function validasi(): array
    {
        $d = ['tanggal_bimbingan' => input('tanggal_bimbingan'), 'topik' => input('topik')];
        $err = [];
        if (!valid_date($d['tanggal_bimbingan'])) {
            $err[] = 'Tanggal bimbingan wajib diisi dengan benar.';
        }
        if (mb_strlen($d['topik']) < 3 || mb_strlen($d['topik']) > 200) {
            $err[] = 'Topik wajib diisi, 3 sampai 200 karakter.';
        }
        return [$d, $err];
    }
}
