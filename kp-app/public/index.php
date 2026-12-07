<?php
/**
 * Front controller. Semua halaman diakses lewat index.php?r=<controller>/<aksi>.
 * Arahkan document root server ke folder public/ ini.
 */
require __DIR__ . '/../src/bootstrap.php';

use App\Core\Auth;

$r = $_GET['r'] ?? '';
if ($r === '') {
    $r = Auth::check() ? 'dashboard/index' : 'auth/login';
}

$bagian = explode('/', $r, 2);
$ctrl = $bagian[0];
$aksi = $bagian[1] ?? 'index';

try {
    if (!preg_match('/^[a-z]+$/', $ctrl) || !preg_match('/^[a-z]+$/', $aksi)) {
        throw new RuntimeException('Rute tidak valid', 404);
    }
    $kelas = 'App\\Controllers\\' . ucfirst($ctrl) . 'Controller';
    $metode = 'action' . ucfirst($aksi);
    if (!class_exists($kelas) || !method_exists($kelas, $metode)) {
        throw new RuntimeException('Halaman tidak ditemukan', 404);
    }
    (new $kelas())->$metode();
} catch (PDOException $e) {
    error_log('[KP] ' . $e->getMessage());
    http_response_code(500);
    $code = 500;
    $msg = 'Terjadi galat pada database. Periksa konfigurasi koneksi di config/config.php.';
    $user = Auth::user();
    $title = 'Galat 500';
    ob_start();
    require __DIR__ . '/../src/Views/layout/error.php';
    $content = ob_get_clean();
    require __DIR__ . '/../src/Views/layout/' . (Auth::check() ? 'main' : 'guest') . '.php';
} catch (RuntimeException $e) {
    $kode = (int)$e->getCode() ?: 500;
    http_response_code($kode);
    $code = $kode;
    $msg = $e->getMessage();
    $user = Auth::user();
    $title = 'Galat ' . $kode;
    ob_start();
    require __DIR__ . '/../src/Views/layout/error.php';
    $content = ob_get_clean();
    require __DIR__ . '/../src/Views/layout/' . (Auth::check() ? 'main' : 'guest') . '.php';
}
