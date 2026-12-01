<?php
declare(strict_types=1);

use App\Controllers\AuthController as Auth;
use App\Controllers\BimbinganController as Bimbingan;
use App\Controllers\DashboardController as Dashboard;
use App\Controllers\KerjaPraktikController as KP;
use App\Controllers\LaporanController as Laporan;
use App\Controllers\NilaiController as Nilai;
use App\Controllers\ProposalController as Proposal;
use App\Controllers\SidangController as Sidang;

/*
 * Matriks hak akses: nama rute => [metode, role yang diizinkan, handler].
 * Role: null = publik, [] = semua pengguna yang sudah login.
 * Kepemilikan data diperiksa lagi di controller/model.
 */
$M = 'mahasiswa';
$PA = 'dosen_pa';
$PB = 'dosen_pembimbing';
$PJ = 'dosen_penguji';
$K = 'koordinator';
$GET = ['GET'];
$POST = ['POST'];
$BOTH = ['GET', 'POST'];

return [
    'login'              => [$BOTH, null, [Auth::class, 'login']],
    'logout'             => [$POST, [], [Auth::class, 'logout']],
    'dashboard'          => [$GET, [], [Dashboard::class, 'index']],

    'kp.index'           => [$GET, [$M, $PA, $PB, $K], [KP::class, 'index']],
    'kp.show'            => [$GET, [], [KP::class, 'show']],
    'kp.create'          => [$BOTH, [$M], [KP::class, 'create']],
    'kp.edit'            => [$BOTH, [$M], [KP::class, 'edit']],
    'kp.delete'          => [$POST, [$M], [KP::class, 'delete']],
    'kp.decide'          => [$POST, [$PA], [KP::class, 'decide']],

    'proposal.index'     => [$BOTH, [$M], [Proposal::class, 'index']],
    'proposal.delete'    => [$POST, [$M], [Proposal::class, 'delete']],
    'proposal.download'  => [$GET, [], [Proposal::class, 'download']],

    'bimbingan.index'    => [$GET, [$M, $PB], [Bimbingan::class, 'index']],
    'bimbingan.create'   => [$POST, [$M], [Bimbingan::class, 'create']],
    'bimbingan.edit'     => [$BOTH, [$M], [Bimbingan::class, 'edit']],
    'bimbingan.delete'   => [$POST, [$M], [Bimbingan::class, 'delete']],
    'bimbingan.review'   => [$BOTH, [$PB], [Bimbingan::class, 'review']],

    'sidang.index'       => [$GET, [$M, $PJ, $K], [Sidang::class, 'index']],
    'sidang.show'        => [$GET, [$M, $PJ, $K], [Sidang::class, 'show']],
    'sidang.apply'       => [$POST, [$M], [Sidang::class, 'apply']],
    'sidang.cancel'      => [$POST, [$M], [Sidang::class, 'cancel']],
    'sidang.schedule'    => [$POST, [$K], [Sidang::class, 'schedule']],
    'sidang.examiners'   => [$POST, [$K], [Sidang::class, 'examiners']],

    'nilai.give'         => [$POST, [$PJ], [Nilai::class, 'give']],
    'nilai.finalize'     => [$POST, [$K], [Nilai::class, 'finalize']],
    'nilai.mine'         => [$GET, [$M], [Nilai::class, 'mine']],

    'laporan.index'      => [$GET, [$K], [Laporan::class, 'index']],
    'laporan.generate'   => [$POST, [$K], [Laporan::class, 'generate']],
    'laporan.show'       => [$GET, [$K], [Laporan::class, 'show']],
    'laporan.export'     => [$GET, [$K], [Laporan::class, 'export']],
    'laporan.delete'     => [$POST, [$K], [Laporan::class, 'delete']],
];
