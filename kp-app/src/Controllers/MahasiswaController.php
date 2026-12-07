<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\Dosen;
use App\Models\Mahasiswa;
use App\Models\Pengguna;

/** Data mahasiswa dikelola koordinator. Mendaftarkan NIM langsung menghubungkannya ke pembimbing dan Dosen PA. */
final class MahasiswaController extends Controller
{
    public function actionIndex(): void
    {
        $this->need('koordinator');
        $cari = input('q');
        $this->render('mahasiswa/index', ['daftar' => Mahasiswa::semua($cari), 'cari' => $cari, 'title' => 'Data mahasiswa']);
    }

    public function actionCreate(): void
    {
        $this->need('koordinator');
        $this->render('mahasiswa/form', ['m' => [], 'mode' => 'baru', 'dosen' => Dosen::daftarPilihan(), 'title' => 'Tambah mahasiswa']);
        clear_old();
    }

    public function actionStore(): void
    {
        $this->need('koordinator');
        $this->postOnly();
        [$d, $err] = $this->validasi(null);
        if ($err) {
            keep_old($_POST);
            flash('error', implode(' ', $err));
            redirect('mahasiswa/create');
        }
        Mahasiswa::buat($d);
        flash('ok', "Mahasiswa {$d['nim']} terdaftar. Login: NIM sebagai username dan password awal.");
        redirect('mahasiswa/index');
    }

    public function actionEdit(): void
    {
        $this->need('koordinator');
        $m = $this->muat();
        $this->render('mahasiswa/form', ['m' => $m, 'mode' => 'ubah', 'dosen' => Dosen::daftarPilihan(), 'title' => 'Ubah mahasiswa']);
        clear_old();
    }

    public function actionUpdate(): void
    {
        $this->need('koordinator');
        $this->postOnly();
        $m = $this->muat();
        [$d, $err] = $this->validasi($m['nim']);
        if ($err) {
            keep_old($_POST);
            flash('error', implode(' ', $err));
            redirect('mahasiswa/edit', ['nim' => $m['nim']]);
        }
        Mahasiswa::ubah($m['nim'], $d);
        flash('ok', 'Data mahasiswa diperbarui.');
        redirect('mahasiswa/index');
    }

    public function actionHapus(): void
    {
        $this->need('koordinator');
        $this->postOnly();
        $m = $this->muat();
        try {
            Mahasiswa::hapus($m['nim']);
            flash('ok', "Mahasiswa {$m['nim']} dan seluruh data KP-nya dihapus.");
        } catch (\PDOException $e) {
            flash('error', 'Mahasiswa tidak dapat dihapus karena masih dipakai data lain.');
        }
        redirect('mahasiswa/index');
    }

    public function actionResetpassword(): void
    {
        $this->need('koordinator');
        $this->postOnly();
        $m = $this->muat();
        Pengguna::ubahPassword((int)$m['id_pengguna'], $m['nim']);
        flash('ok', "Password {$m['nim']} dikembalikan ke NIM.");
        redirect('mahasiswa/index');
    }

    private function muat(): array
    {
        $m = Mahasiswa::cari(input('nim'));
        if (!$m) {
            $this->abort(404, 'Mahasiswa tidak ditemukan.');
        }
        return $m;
    }

    private function validasi(?string $nimLama): array
    {
        $d = [
            'nim'            => $nimLama ?? input('nim'),
            'nama'           => input('nama'),
            'program_studi'  => input('program_studi'),
            'angkatan'       => input('angkatan'),
            'email'          => input('email'),
            'no_hp'          => input('no_hp'),
            'nip_pembimbing' => input('nip_pembimbing'),
            'nip_pa'         => input('nip_pa'),
        ];
        $err = [];
        if ($nimLama === null) {
            if (!preg_match('/^[0-9A-Za-z]{5,15}$/', $d['nim'])) {
                $err[] = 'NIM harus 5 sampai 15 huruf atau angka.';
            } elseif (Pengguna::usernameDipakai($d['nim'])) {
                $err[] = 'NIM sudah terdaftar.';
            }
        }
        if ($d['nama'] === '' || mb_strlen($d['nama']) > 100) {
            $err[] = 'Nama wajib diisi, maksimal 100 karakter.';
        }
        if ($d['program_studi'] === '' || mb_strlen($d['program_studi']) > 50) {
            $err[] = 'Program studi wajib diisi, maksimal 50 karakter.';
        }
        if (!preg_match('/^\d{4}$/', $d['angkatan'])) {
            $err[] = 'Angkatan harus 4 digit tahun.';
        }
        if (!filter_var($d['email'], FILTER_VALIDATE_EMAIL) || mb_strlen($d['email']) > 100) {
            $err[] = 'Email tidak valid.';
        } elseif (Mahasiswa::emailDipakai($d['email'], $nimLama)) {
            $err[] = 'Email sudah dipakai mahasiswa lain.';
        }
        if (!preg_match('/^[0-9+]{0,15}$/', $d['no_hp'])) {
            $err[] = 'No. HP hanya angka (maksimal 15 digit).';
        }
        if (!Dosen::cari($d['nip_pembimbing'])) {
            $err[] = 'Pilih dosen pembimbing.';
        }
        if (!Dosen::cari($d['nip_pa'])) {
            $err[] = 'Pilih Dosen PA.';
        }
        return [$d, $err];
    }
}
