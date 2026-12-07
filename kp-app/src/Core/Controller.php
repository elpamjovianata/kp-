<?php
namespace App\Core;

/** Kelas dasar controller: render tampilan, penjagaan peran, validasi POST. */
abstract class Controller
{
    protected function render(string $view, array $data = [], string $layout = 'layout/main'): void
    {
        $user = Auth::user();
        extract($data, EXTR_SKIP);
        ob_start();
        require __DIR__ . '/../Views/' . $view . '.php';
        $content = ob_get_clean();
        $title = $title ?? config('app_name');
        require __DIR__ . '/../Views/' . $layout . '.php';
    }

    /** Wajib login dan memiliki salah satu peran. */
    protected function need(string ...$roles): void
    {
        if (!Auth::check()) {
            flash('info', 'Silakan masuk terlebih dahulu.');
            redirect('auth/login');
        }
        if ($roles && !in_array(Auth::role(), $roles, true)) {
            $this->abort(403, 'Anda tidak memiliki akses ke halaman ini.');
        }
    }

    /** Aksi yang mengubah data: hanya POST dengan token CSRF yang sah. */
    protected function postOnly(): void
    {
        if (!is_post()) {
            $this->abort(405, 'Metode tidak diizinkan.');
        }
        csrf_verify();
    }

    protected function abort(int $code, string $msg = ''): void
    {
        http_response_code($code);
        $this->render('layout/error', ['code' => $code, 'msg' => $msg, 'title' => 'Galat ' . $code]);
        exit;
    }

    protected function idParam(string $key = 'id'): int
    {
        $v = $_GET[$key] ?? $_POST[$key] ?? '';
        return ctype_digit((string)$v) ? (int)$v : 0;
    }
}
