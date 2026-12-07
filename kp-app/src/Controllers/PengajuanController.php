<?php
namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Models\PengajuanKP;

/** Use case Pengajuan KP: Mahasiswa mengajukan, Dosen PA memeriksa (ACC atau tolak). */
final class PengajuanController extends Controller
{
    public function actionIndex(): void
    {
        $this->need();
        $role = Auth::role();
        $filter = input('status');
        if (!in_array($filter, ['Menunggu', 'Disetujui', 'Ditolak'], true)) {
            $filter = '';
        }
        if ($role === 'mahasiswa') {
            $daftar = PengajuanKP::milikMahasiswa(Auth::ref());
            $aktif = PengajuanKP::aktif(Auth::ref());
        } elseif ($role === 'dosen') {
            $daftar = PengajuanKP::untukDosenPA(Auth::ref(), $filter);
            $aktif = null;
        } else {
            $daftar = PengajuanKP::semua($filter);
            $aktif = null;
        }
        $this->render('pengajuan/index', compact('daftar', 'aktif', 'filter') + ['title' => 'Pengajuan KP']);
    }

    public function actionShow(): void
    {
        $this->need();
        $p = $this->muat();
        $this->render('pengajuan/show', ['p' => $p, 'title' => 'Pengajuan KP']);
    }

    public function actionCreate(): void
    {
        $this->need('mahasiswa');
        if (PengajuanKP::aktif(Auth::ref())) {
            flash('error', 'Anda masih memiliki pengajuan yang berjalan (menunggu atau disetujui).');
            redirect('pengajuan/index');
        }
        $dari = $this->idParam('dari');
        $isi = [];
        if ($dari) {
            $lama = PengajuanKP::cari($dari);
            if ($lama && $lama['nim'] === Auth::ref() && $lama['status'] === 'Ditolak') {
                $isi = $lama;
            }
        }
        $this->render('pengajuan/form', ['p' => $isi, 'mode' => 'baru', 'dari' => $isi ? $dari : 0, 'title' => $isi ? 'Ajukan ulang KP' : 'Ajukan KP']);
        clear_old();
    }

    public function actionStore(): void
    {
        $this->need('mahasiswa');
        $this->postOnly();
        if (PengajuanKP::aktif(Auth::ref())) {
            flash('error', 'Anda masih memiliki pengajuan yang berjalan.');
            redirect('pengajuan/index');
        }
        [$d, $err] = $this->validasi();
        if ($err) {
            keep_old($_POST);
            flash('error', implode(' ', $err));
            redirect('pengajuan/create', $this->idParam('dari') ? ['dari' => $this->idParam('dari')] : []);
        }
        PengajuanKP::simpanPengajuan(Auth::ref(), $d);
        flash('ok', 'Pengajuan KP terkirim. Dosen PA akan memeriksanya.');
        redirect('pengajuan/index');
    }

    public function actionEdit(): void
    {
        $this->need('mahasiswa');
        $p = $this->muat();
        if ($p['status'] !== 'Menunggu') {
            flash('error', 'Hanya pengajuan berstatus Menunggu yang dapat diubah.');
            redirect('pengajuan/index');
        }
        $this->render('pengajuan/form', ['p' => $p, 'mode' => 'ubah', 'dari' => 0, 'title' => 'Ubah pengajuan']);
        clear_old();
    }

    public function actionUpdate(): void
    {
        $this->need('mahasiswa');
        $this->postOnly();
        $p = $this->muat();
        if ($p['status'] !== 'Menunggu') {
            flash('error', 'Hanya pengajuan berstatus Menunggu yang dapat diubah.');
            redirect('pengajuan/index');
        }
        [$d, $err] = $this->validasi();
        if ($err) {
            keep_old($_POST);
            flash('error', implode(' ', $err));
            redirect('pengajuan/edit', ['id' => $p['id_pengajuan']]);
        }
        PengajuanKP::ubah((int)$p['id_pengajuan'], $d);
        flash('ok', 'Pengajuan diperbarui.');
        redirect('pengajuan/index');
    }

    public function actionHapus(): void
    {
        $this->need('mahasiswa');
        $this->postOnly();
        $p = $this->muat();
        if ($p['status'] === 'Disetujui') {
            flash('error', 'Pengajuan yang sudah disetujui tidak dapat dihapus.');
            redirect('pengajuan/index');
        }
        PengajuanKP::hapus((int)$p['id_pengajuan']);
        flash('ok', 'Pengajuan dihapus.');
        redirect('pengajuan/index');
    }

    /** Dosen PA menyetujui (ACC) atau menolak dengan catatan. */
    public function actionKeputusan(): void
    {
        $this->need('dosen');
        $this->postOnly();
        $p = $this->muat();
        if ($p['nip_pa'] !== Auth::ref()) {
            $this->abort(403, 'Pengajuan ini bukan untuk Anda periksa.');
        }
        if ($p['status'] !== 'Menunggu') {
            flash('error', 'Pengajuan ini sudah diputuskan.');
            redirect('pengajuan/show', ['id' => $p['id_pengajuan']]);
        }
        $catatan = input('catatan');
        if (input('keputusan') === 'setujui') {
            PengajuanKP::setujuiPengajuan((int)$p['id_pengajuan'], $catatan !== '' ? $catatan : null);
            flash('ok', 'Pengajuan disetujui.');
        } elseif (input('keputusan') === 'tolak') {
            if (mb_strlen($catatan) < 5) {
                flash('error', 'Isi catatan penolakan agar mahasiswa tahu apa yang diperbaiki (minimal 5 karakter).');
                redirect('pengajuan/show', ['id' => $p['id_pengajuan']]);
            }
            PengajuanKP::tolakPengajuan((int)$p['id_pengajuan'], mb_substr($catatan, 0, 2000));
            flash('ok', 'Pengajuan ditolak dan catatan dikirim ke mahasiswa.');
        } else {
            $this->abort(400, 'Keputusan tidak dikenal.');
        }
        redirect('pengajuan/index');
    }

    /** Muat pengajuan dan pastikan pengguna berhak mengaksesnya. */
    private function muat(): array
    {
        $p = PengajuanKP::cari($this->idParam());
        if (!$p) {
            $this->abort(404, 'Pengajuan tidak ditemukan.');
        }
        $role = Auth::role();
        $boleh = $role === 'koordinator'
            || ($role === 'mahasiswa' && $p['nim'] === Auth::ref())
            || ($role === 'dosen' && $p['nip_pa'] === Auth::ref());
        if (!$boleh) {
            $this->abort(403, 'Anda tidak berhak melihat pengajuan ini.');
        }
        return $p;
    }

    private function validasi(): array
    {
        $d = [
            'judul_kp'        => input('judul_kp'),
            'nama_instansi'   => input('nama_instansi'),
            'alamat_instansi' => input('alamat_instansi'),
            'tanggal_mulai'   => input('tanggal_mulai'),
            'tanggal_selesai' => input('tanggal_selesai'),
        ];
        $err = [];
        if ($d['judul_kp'] === '' || mb_strlen($d['judul_kp']) > 200) {
            $err[] = 'Judul KP wajib diisi, maksimal 200 karakter.';
        }
        if ($d['nama_instansi'] === '' || mb_strlen($d['nama_instansi']) > 150) {
            $err[] = 'Nama instansi wajib diisi, maksimal 150 karakter.';
        }
        if ($d['alamat_instansi'] === '' || mb_strlen($d['alamat_instansi']) > 255) {
            $err[] = 'Alamat instansi wajib diisi, maksimal 255 karakter.';
        }
        if (!valid_date($d['tanggal_mulai']) || !valid_date($d['tanggal_selesai'])) {
            $err[] = 'Tanggal mulai dan selesai wajib diisi dengan benar.';
        } elseif ($d['tanggal_selesai'] <= $d['tanggal_mulai']) {
            $err[] = 'Tanggal selesai harus setelah tanggal mulai.';
        }
        return [$d, $err];
    }
}
