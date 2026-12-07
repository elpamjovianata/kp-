<?php
namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Models\Notifikasi;

final class NotifikasiController extends Controller
{
    public function actionIndex(): void
    {
        $this->need();
        $this->render('notifikasi/index', ['daftar' => Notifikasi::daftar(Auth::idPengguna()), 'title' => 'Notifikasi']);
    }

    public function actionBaca(): void
    {
        $this->need();
        $this->postOnly();
        Notifikasi::tandaiDibaca($this->idParam(), Auth::idPengguna());
        redirect('notifikasi/index');
    }

    public function actionSemua(): void
    {
        $this->need();
        $this->postOnly();
        Notifikasi::tandaiSemua(Auth::idPengguna());
        redirect('notifikasi/index');
    }

    public function actionHapus(): void
    {
        $this->need();
        $this->postOnly();
        Notifikasi::hapus($this->idParam(), Auth::idPengguna());
        redirect('notifikasi/index');
    }
}
