<?php
namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Models\Dosen;
use App\Models\NilaiSidang;
use App\Models\RekapNilai;
use App\Models\Sidang;

/**
 * Use case Sidang KP.
 * Mahasiswa mendaftar (syarat bimbingan minimal 4), koordinator menjadwalkan dan memulai,
 * lalu Dosen PA, Pembimbing, dan Penguji masing-masing menginput nilai saat sidang berlangsung.
 */
final class SidangController extends Controller
{
    public function actionIndex(): void
    {
        $this->need();
        $role = Auth::role();
        $data = ['title' => 'Sidang KP'];
        if ($role === 'mahasiswa') {
            $nim = Auth::ref();
            $sidang = Sidang::byMahasiswa($nim);
            $data += [
                'syarat' => Sidang::periksaSyarat($nim),
                'sidang' => $sidang,
                'nilai'  => $sidang ? NilaiSidang::untukSidang((int)$sidang['id_sidang']) : [],
                'rekap'  => $sidang ? RekapNilai::bySidang((int)$sidang['id_sidang']) : null,
            ];
            $this->render('sidang/mahasiswa', $data);
            return;
        }
        $daftar = $role === 'dosen' ? Sidang::untukDosen(Auth::ref()) : Sidang::semua();
        $peran = [];
        $nilaiSaya = [];
        if ($role === 'dosen') {
            foreach ($daftar as $s) {
                $peran[$s['id_sidang']] = Sidang::perananDosen($s, Auth::ref());
                $nilaiSaya[$s['id_sidang']] = NilaiSidang::untukSidang((int)$s['id_sidang']);
            }
        }
        $this->render('sidang/index', $data + compact('daftar', 'peran', 'nilaiSaya'));
    }

    public function actionDaftar(): void
    {
        $this->need('mahasiswa');
        $this->postOnly();
        $nim = Auth::ref();
        if (Sidang::byMahasiswa($nim)) {
            flash('error', 'Anda sudah terdaftar sidang.');
            redirect('sidang/index');
        }
        $syarat = Sidang::periksaSyarat($nim);
        if (!$syarat['ok']) {
            flash('error', "Belum memenuhi syarat sidang: bimbingan selesai {$syarat['jumlah']} dari {$syarat['minimal']}.");
            redirect('sidang/index');
        }
        Sidang::daftarSidang($nim);
        flash('ok', 'Pendaftaran sidang terkirim. Koordinator akan menjadwalkan sidang Anda.');
        redirect('sidang/index');
    }

    public function actionJadwal(): void
    {
        $this->need('koordinator');
        $s = $this->muat();
        if ($s['status'] !== 'Diajukan') {
            flash('error', 'Jadwal hanya dapat diatur sebelum sidang dimulai.');
            redirect('sidang/index');
        }
        if (is_post()) {
            csrf_verify();
            $nip = input('nip_penguji');
            $tgl = input('tanggal_sidang');
            $ruang = input('ruang');
            $err = [];
            if (!Dosen::cari($nip)) {
                $err[] = 'Pilih dosen penguji.';
            }
            if (!valid_date($tgl)) {
                $err[] = 'Tanggal sidang wajib diisi dengan benar.';
            }
            if ($ruang === '' || mb_strlen($ruang) > 50) {
                $err[] = 'Ruang wajib diisi, maksimal 50 karakter.';
            }
            if ($err) {
                keep_old($_POST);
                flash('error', implode(' ', $err));
                redirect('sidang/jadwal', ['id' => $s['id_sidang']]);
            }
            Sidang::jadwalkan((int)$s['id_sidang'], $nip, $tgl, $ruang);
            flash('ok', 'Jadwal sidang disimpan dan semua pihak diberi tahu.');
            redirect('sidang/index');
        }
        $this->render('sidang/jadwal', ['s' => $s, 'dosen' => Dosen::daftarPilihan(), 'title' => 'Jadwalkan sidang']);
        clear_old();
    }

    /** Koordinator atau dosen penguji menandai sidang berlangsung. */
    public function actionMulai(): void
    {
        $this->need('koordinator', 'dosen');
        $this->postOnly();
        $s = $this->muat();
        if (Auth::role() === 'dosen' && $s['nip_penguji'] !== Auth::ref()) {
            $this->abort(403, 'Hanya koordinator atau dosen penguji yang dapat memulai sidang.');
        }
        if ($s['status'] !== 'Diajukan') {
            flash('error', 'Sidang ini sudah dimulai.');
            redirect('sidang/index');
        }
        if (!$s['nip_penguji'] || !$s['tanggal_sidang']) {
            flash('error', 'Jadwalkan sidang (penguji, tanggal, ruang) sebelum memulai.');
            redirect('sidang/index');
        }
        Sidang::laksanakanSidang((int)$s['id_sidang']);
        flash('ok', 'Sidang dimulai. Dosen kini dapat menginput nilai.');
        redirect('sidang/index');
    }

    /** Dosen PA, Pembimbing, atau Penguji menginput nilai sesuai perannya. */
    public function actionNilai(): void
    {
        $this->need('dosen');
        $s = $this->muat();
        $peran = Sidang::perananDosen($s, Auth::ref());
        if (!$peran) {
            $this->abort(403, 'Anda tidak terlibat dalam sidang ini.');
        }
        if (!in_array($s['status'], ['Berlangsung', 'Menunggu Koordinator'], true)) {
            flash('error', $s['status'] === 'Diajukan'
                ? 'Nilai dapat diinput setelah sidang berlangsung.'
                : 'Nilai sudah direkap dan tidak dapat diubah.');
            redirect('sidang/index');
        }
        if (is_post()) {
            csrf_verify();
            $p = input('peran');
            $teks = str_replace(',', '.', input('nilai'));
            if (!in_array($p, $peran, true)) {
                $this->abort(403, 'Peran tidak valid.');
            }
            if (!is_numeric($teks) || (float)$teks < 0 || (float)$teks > 100) {
                flash('error', 'Nilai harus berupa angka 0 sampai 100.');
                redirect('sidang/nilai', ['id' => $s['id_sidang']]);
            }
            NilaiSidang::inputNilai((int)$s['id_sidang'], Auth::ref(), $p, (float)$teks);
            flash('ok', "Nilai sebagai {$p} disimpan.");
            redirect('sidang/nilai', ['id' => $s['id_sidang']]);
        }
        $this->render('sidang/nilai', [
            's' => $s, 'peran' => $peran, 'nilai' => NilaiSidang::untukSidang((int)$s['id_sidang']), 'title' => 'Input nilai sidang',
        ]);
    }

    public function actionHapus(): void
    {
        $this->need('koordinator');
        $this->postOnly();
        $s = $this->muat();
        if ($s['status'] !== 'Diajukan') {
            flash('error', 'Sidang yang sudah dimulai tidak dapat dihapus.');
            redirect('sidang/index');
        }
        Sidang::hapus((int)$s['id_sidang']);
        flash('ok', 'Pendaftaran sidang dihapus.');
        redirect('sidang/index');
    }

    private function muat(): array
    {
        $s = Sidang::cari($this->idParam());
        if (!$s) {
            $this->abort(404, 'Data sidang tidak ditemukan.');
        }
        return $s;
    }
}
