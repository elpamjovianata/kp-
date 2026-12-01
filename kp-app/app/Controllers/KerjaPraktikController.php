<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\BusinessException;
use App\Core\HttpException;
use App\Core\Session;
use App\Core\View;
use App\Models\DosenPA;
use App\Models\KerjaPraktik;
use App\Models\Mahasiswa;
use App\Models\Proposal;
use App\Models\SidangKP;
use App\Models\User;

final class KerjaPraktikController extends Controller
{
    public function index(): void
    {
        [$daftar, $pager] = KerjaPraktik::daftar($this->user(), query('q'), query('status'), $this->page());
        View::render('kp/index', [
            'title' => 'Pengajuan KP', 'daftar' => $daftar, 'pager' => $pager,
            'q' => query('q'), 'status' => query('status'),
        ]);
    }

    public function show(): void
    {
        $kp = $this->kp(query('id'));
        View::render('kp/show', [
            'title' => 'Detail KP', 'kp' => $kp,
            'proposal' => Proposal::cariByKP($kp->getIdKP()),
            'sidang' => SidangKP::cariByKP($kp->getIdKP()),
        ]);
    }

    public function create(): void
    {
        $user = $this->mahasiswa();
        if (!$user->bolehMengajukanJudul()) {
            Session::flash('error', 'Anda masih memiliki pengajuan KP yang menunggu atau sedang berjalan.');
            redirect('kp.index');
        }
        if ($this->isPost()) {
            $kp = $user->ajukanJudul($this->formData());
            Session::flash('success', 'Pengajuan judul berhasil dikirim ke Dosen PA.');
            redirect('kp.show', ['id' => $kp->getIdKP()]);
        }
        $this->form(null);
    }

    public function edit(): void
    {
        $kp = $this->kp(query('id'));
        if ($this->isPost()) {
            $kp->ubah($this->formData());
            Session::flash('success', 'Pengajuan judul diperbarui.');
            redirect('kp.show', ['id' => $kp->getIdKP()]);
        }
        if ($kp->getStatusJudul() !== 'MENUNGGU') {
            Session::flash('error', 'Pengajuan hanya dapat diubah selama berstatus MENUNGGU.');
            redirect('kp.show', ['id' => $kp->getIdKP()]);
        }
        $this->form($kp);
    }

    public function delete(): void
    {
        $this->kp(input('id'))->batalkan();
        Session::flash('success', 'Pengajuan judul dibatalkan.');
        redirect('kp.index');
    }

    public function decide(): void
    {
        $user = $this->user();
        $kp = $this->kp(input('id'));
        if (!$user instanceof DosenPA) {
            throw HttpException::forbidden();
        }
        match (input('keputusan')) {
            'acc' => $user->accJudul($kp),
            'tolak' => $user->tolakJudul($kp, input('catatan')),
            default => throw new BusinessException('Keputusan tidak dikenal.'),
        };
        Session::flash('success', input('keputusan') === 'acc' ? 'Judul KP disetujui.' : 'Judul KP ditolak dan catatan tersimpan.');
        redirect('kp.show', ['id' => $kp->getIdKP()]);
    }

    private function mahasiswa(): Mahasiswa
    {
        $user = $this->user();
        return $user instanceof Mahasiswa ? $user : throw HttpException::forbidden();
    }

    private function formData(): array
    {
        return [
            'judul' => input('judul'),
            'instansi' => input('instansi'),
            'id_dosen_pembimbing' => input('id_dosen_pembimbing'),
        ];
    }

    private function form(?KerjaPraktik $kp): void
    {
        View::render('kp/form', [
            'title' => $kp ? 'Ubah Pengajuan' : 'Ajukan Judul KP', 'kp' => $kp,
            'pembimbing' => User::daftarByRole('dosen_pembimbing'),
        ]);
    }
}
