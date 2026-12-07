<?php
namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Models\Pengguna;

final class AuthController extends Controller
{
    public function actionLogin(): void
    {
        if (Auth::check()) {
            redirect('dashboard/index');
        }
        if (is_post()) {
            csrf_verify();
            $username = input('username');
            $err = Auth::attempt($username, $_POST['password'] ?? '');
            if ($err === null) {
                redirect('dashboard/index');
            }
            keep_old(['username' => $username]);
            flash('error', $err);
            redirect('auth/login');
        }
        $this->render('auth/login', ['title' => 'Masuk'], 'layout/guest');
        clear_old();
    }

    public function actionLogout(): void
    {
        $this->postOnly();
        Auth::logout();
        session_start();
        flash('info', 'Anda telah keluar.');
        redirect('auth/login');
    }

    public function actionPassword(): void
    {
        $this->need();
        if (is_post()) {
            csrf_verify();
            $lama = $_POST['lama'] ?? '';
            $baru = $_POST['baru'] ?? '';
            $ulang = $_POST['ulang'] ?? '';
            $u = Pengguna::find(Auth::idPengguna());
            if (!password_verify($lama, $u['password'])) {
                flash('error', 'Password saat ini salah.');
            } elseif (mb_strlen($baru) < 8) {
                flash('error', 'Password baru minimal 8 karakter.');
            } elseif ($baru !== $ulang) {
                flash('error', 'Konfirmasi password tidak sama.');
            } else {
                Pengguna::ubahPassword(Auth::idPengguna(), $baru);
                flash('ok', 'Password berhasil diubah.');
            }
            redirect('auth/password');
        }
        $this->render('auth/password', ['title' => 'Ubah password']);
    }
}
