<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\Dosen;
use App\Models\Pengguna;

/** Data dosen dikelola koordinator. Dosen dapat berperan sebagai PA, pembimbing, dan penguji. */
final class DosenController extends Controller
{
    public function actionIndex(): void
    {
        $this->need('koordinator');
        $cari = input('q');
        $daftar = Dosen::semua($cari);
        $peran = [];
        foreach ($daftar as $d) {
            $peran[$d['nip']] = Dosen::ringkasPeran($d['nip']);
        }
        $this->render('dosen/index', compact('daftar', 'cari', 'peran') + ['title' => 'Data dosen']);
    }

    public function actionCreate(): void
    {
        $this->need('koordinator');
        $this->render('dosen/form', ['d' => [], 'mode' => 'baru', 'title' => 'Tambah dosen']);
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
            redirect('dosen/create');
        }
        Dosen::buat($d);
        flash('ok', "Dosen {$d['nip']} terdaftar. Login: NIP sebagai username dan password awal.");
        redirect('dosen/index');
    }

    public function actionEdit(): void
    {
        $this->need('koordinator');
        $d = $this->muat();
        $this->render('dosen/form', ['d' => $d, 'mode' => 'ubah', 'title' => 'Ubah dosen']);
        clear_old();
    }

    public function actionUpdate(): void
    {
        $this->need('koordinator');
        $this->postOnly();
        $lama = $this->muat();
        [$d, $err] = $this->validasi($lama['nip']);
        if ($err) {
            keep_old($_POST);
            flash('error', implode(' ', $err));
            redirect('dosen/edit', ['nip' => $lama['nip']]);
        }
        Dosen::ubah($lama['nip'], $d);
        flash('ok', 'Data dosen diperbarui.');
        redirect('dosen/index');
    }

    public function actionHapus(): void
    {
        $this->need('koordinator');
        $this->postOnly();
        $d = $this->muat();
        try {
            Dosen::hapus($d['nip']);
            flash('ok', "Dosen {$d['nip']} dihapus.");
        } catch (\PDOException $e) {
            flash('error', 'Dosen tidak dapat dihapus karena masih menjadi PA, pembimbing, penguji, atau penilai.');
        }
        redirect('dosen/index');
    }

    public function actionResetpassword(): void
    {
        $this->need('koordinator');
        $this->postOnly();
        $d = $this->muat();
        Pengguna::ubahPassword((int)$d['id_pengguna'], $d['nip']);
        flash('ok', "Password {$d['nip']} dikembalikan ke NIP.");
        redirect('dosen/index');
    }

    private function muat(): array
    {
        $d = Dosen::cari(input('nip'));
        if (!$d) {
            $this->abort(404, 'Dosen tidak ditemukan.');
        }
        return $d;
    }

    private function validasi(?string $nipLama): array
    {
        $d = [
            'nip'   => $nipLama ?? input('nip'),
            'nama'  => input('nama'),
            'email' => input('email'),
            'no_hp' => input('no_hp'),
        ];
        $err = [];
        if ($nipLama === null) {
            if (!preg_match('/^[0-9A-Za-z]{5,20}$/', $d['nip'])) {
                $err[] = 'NIP harus 5 sampai 20 huruf atau angka.';
            } elseif (Pengguna::usernameDipakai($d['nip'])) {
                $err[] = 'NIP sudah terdaftar.';
            }
        }
        if ($d['nama'] === '' || mb_strlen($d['nama']) > 100) {
            $err[] = 'Nama wajib diisi, maksimal 100 karakter.';
        }
        if (!filter_var($d['email'], FILTER_VALIDATE_EMAIL) || mb_strlen($d['email']) > 100) {
            $err[] = 'Email tidak valid.';
        } elseif (Dosen::emailDipakai($d['email'], $nipLama)) {
            $err[] = 'Email sudah dipakai dosen lain.';
        }
        if (!preg_match('/^[0-9+]{0,15}$/', $d['no_hp'])) {
            $err[] = 'No. HP hanya angka (maksimal 15 digit).';
        }
        return [$d, $err];
    }
}
