<?php
declare(strict_types=1);

$config = require __DIR__ . '/../app/bootstrap.php';

header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: DENY');
header('Referrer-Policy: same-origin');
header("Content-Security-Policy: default-src 'self'; style-src 'self' https://fonts.googleapis.com; font-src https://fonts.gstatic.com; form-action 'self'; frame-ancestors 'none'");
header('Cache-Control: no-store');

const MHS = 'mahasiswa';
const PA = 'dosen_pa';
const PB = 'dosen_pembimbing';
const PJ = 'dosen_penguji';
const KO = 'koordinator';
const SEMUA = [MHS, PA, PB, PJ, KO];

// halaman => [controller, method, HTTP method, role yang diizinkan (null = tamu)]
$routes = [
    'login'               => [AuthController::class, 'form', 'GET', null],
    'login.proses'        => [AuthController::class, 'login', 'POST', null],
    'logout'              => [AuthController::class, 'logout', 'POST', SEMUA],
    'dashboard'           => [DashboardController::class, 'index', 'GET', SEMUA],
    'notifikasi.baca'     => [DashboardController::class, 'bacaNotifikasi', 'POST', SEMUA],

    'pengajuan'           => [PengajuanController::class, 'index', 'GET', [MHS, PA]],
    'pengajuan.ubah'      => [PengajuanController::class, 'ubah', 'GET', [MHS]],
    'pengajuan.simpan'    => [PengajuanController::class, 'simpan', 'POST', [MHS]],
    'pengajuan.hapus'     => [PengajuanController::class, 'hapus', 'POST', [MHS]],
    'pengajuan.detail'    => [PengajuanController::class, 'detail', 'GET', [PA]],
    'pengajuan.putuskan'  => [PengajuanController::class, 'putuskan', 'POST', [PA]],

    'bimbingan'           => [BimbinganController::class, 'index', 'GET', [MHS, PB]],
    'bimbingan.ubah'      => [BimbinganController::class, 'ubah', 'GET', [MHS]],
    'bimbingan.simpan'    => [BimbinganController::class, 'simpan', 'POST', [MHS]],
    'bimbingan.hapus'     => [BimbinganController::class, 'hapus', 'POST', [MHS]],
    'bimbingan.detail'    => [BimbinganController::class, 'detail', 'GET', [PB]],
    'bimbingan.konfirmasi'=> [BimbinganController::class, 'konfirmasi', 'POST', [PB]],
    'bimbingan.catat'     => [BimbinganController::class, 'catat', 'POST', [PB]],

    'sidang'              => [SidangController::class, 'index', 'GET', [MHS, PJ]],
    'sidang.ubah'         => [SidangController::class, 'ubah', 'GET', [MHS]],
    'sidang.simpan'       => [SidangController::class, 'simpan', 'POST', [MHS]],
    'sidang.hapus'        => [SidangController::class, 'hapus', 'POST', [MHS]],
    'sidang.detail'       => [SidangController::class, 'detail', 'GET', [PJ]],
    'sidang.laksanakan'   => [SidangController::class, 'laksanakan', 'POST', [PJ]],
    'sidang.nilai'        => [SidangController::class, 'nilai', 'POST', [PJ]],
    'sidang.nilai.hapus'  => [SidangController::class, 'hapusNilai', 'POST', [PJ]],

    'nilai'               => [NilaiController::class, 'index', 'GET', [MHS, KO]],
    'rekap'               => [NilaiController::class, 'rekap', 'GET', [KO]],
    'rekap.simpan'        => [NilaiController::class, 'simpanRekap', 'POST', [KO]],
    'rekap.detail'        => [NilaiController::class, 'detailRekap', 'GET', [KO]],
    'rekap.hapus'         => [NilaiController::class, 'hapusRekap', 'POST', [KO]],
];

$user = null;
try {
    Session::start($config['idle_timeout']);
    $user = Auth::user();

    $page = $_GET['page'] ?? 'dashboard';
    $route = is_string($page) ? ($routes[$page] ?? null) : null;
    if ($route === null) {
        throw HttpException::notFound();
    }
    [$class, $method, $verb, $roles] = $route;

    $requestMethod = $_SERVER['REQUEST_METHOD'] === 'HEAD' ? 'GET' : $_SERVER['REQUEST_METHOD'];
    if ($requestMethod !== $verb) {
        header("Allow: $verb");
        throw new HttpException(405, 'Metode permintaan tidak diizinkan.');
    }
    if ($roles !== null) {
        if ($user === null) {
            Session::flash('error', 'Silakan masuk terlebih dahulu.');
            redirect('login');
        }
        if (!in_array($user->role, $roles, true)) {
            throw new HttpException(403, 'Peran Anda tidak memiliki akses ke halaman ini.');
        }
    }
    if ($verb === 'POST' && !Csrf::verify($_POST['_token'] ?? null)) {
        throw new HttpException(419, 'Token formulir tidak valid atau kedaluwarsa. Muat ulang halaman lalu coba lagi.');
    }

    (new $class($user))->$method();
} catch (HttpException $e) {
    http_response_code($e->status);
    View::render('error/index', ['title' => 'Kesalahan', 'code' => $e->status, 'message' => $e->getMessage(), 'user' => $user], 'guest');
} catch (Throwable $e) {
    // Detail teknis hanya dicatat di log server, tidak ditampilkan.
    error_log((string) $e);
    http_response_code(500);
    $pesan = $e instanceof PDOException
        ? 'Database tidak dapat memproses permintaan. Pastikan MariaDB/MySQL berjalan dan schema.sql sudah diimpor.'
        : 'Terjadi kesalahan pada server.';
    View::render('error/index', ['title' => 'Kesalahan', 'code' => 500, 'message' => $pesan, 'user' => null], 'guest');
}
