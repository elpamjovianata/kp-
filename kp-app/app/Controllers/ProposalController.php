<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\BusinessException;
use App\Core\HttpException;
use App\Core\Session;
use App\Core\View;
use App\Models\KerjaPraktik;
use App\Models\Mahasiswa;
use App\Models\Proposal;
use App\Models\SidangKP;

final class ProposalController extends Controller
{
    public function index(): void
    {
        $user = $this->user();
        if (!$user instanceof Mahasiswa) {
            throw HttpException::forbidden();
        }
        $kp = KerjaPraktik::aktifMilik($user->getIdUser());
        if ($this->isPost()) {
            if ($kp === null) {
                throw new BusinessException('Belum ada KP aktif.');
            }
            $proposal = $user->buatProposal($kp, $_FILES['file_proposal'] ?? []);
            Session::flash('success', 'Proposal berhasil diunggah (versi ' . $proposal->getVersi() . ').');
            redirect('proposal.index');
        }
        View::render('proposal/index', [
            'title' => 'Proposal', 'kp' => $kp,
            'proposal' => $kp ? Proposal::cariByKP($kp->getIdKP()) : null,
            'terkunci' => $kp !== null && SidangKP::cariByKP($kp->getIdKP()) !== null,
        ]);
    }

    public function delete(): void
    {
        $kp = $this->kp(input('id'));
        $proposal = Proposal::cariByKP($kp->getIdKP()) ?? throw HttpException::notFound();
        $proposal->hapus();
        Session::flash('success', 'Proposal dihapus.');
        redirect('proposal.index');
    }

    public function download(): void
    {
        $kp = $this->kp(query('id'));
        $proposal = Proposal::cariByKP($kp->getIdKP()) ?? throw HttpException::notFound();
        $path = Proposal::path($proposal->getFileProposal());
        if (!is_file($path)) {
            throw new HttpException(404, 'Berkas proposal tidak ditemukan di server.');
        }
        $nama = 'proposal-' . preg_replace('/[^A-Za-z0-9_-]/', '', $kp->getNim()) . '-v' . $proposal->getVersi() . '.pdf';
        header('Content-Type: application/pdf');
        header('Content-Disposition: attachment; filename="' . $nama . '"');
        header('Content-Length: ' . filesize($path));
        readfile($path);
    }
}
