<?php
declare(strict_types=1);

final class AuthController extends Controller
{
    private const MAKS_GAGAL = 5;
    private const JEDA = 60;

    public function form(): void
    {
        if ($this->user !== null) {
            redirect('dashboard');
        }
        View::render('auth/login', ['error' => null, 'username' => ''], 'guest');
    }

    public function login(): void
    {
        $username = is_string($_POST['username'] ?? null) ? trim($_POST['username']) : '';
        $password = is_string($_POST['password'] ?? null) ? $_POST['password'] : '';
        $kunciSampai = $_SESSION['login_kunci'] ?? 0;

        if (time() < $kunciSampai) {
            $error = 'Terlalu banyak percobaan. Coba lagi dalam ' . ($kunciSampai - time()) . ' detik.';
        } elseif ($username === '' || $password === '') {
            $error = 'Isi username dan password.';
        } elseif (Auth::attempt($username, $password)) {
            unset($_SESSION['login_gagal'], $_SESSION['login_kunci']);
            Session::flash('success', 'Anda berhasil masuk.');
            redirect('dashboard');
        } else {
            $_SESSION['login_gagal'] = ($_SESSION['login_gagal'] ?? 0) + 1;
            if ($_SESSION['login_gagal'] >= self::MAKS_GAGAL) {
                $_SESSION['login_kunci'] = time() + self::JEDA;
                $_SESSION['login_gagal'] = 0;
            }
            $error = 'Username atau password salah.';
        }
        http_response_code(422);
        View::render('auth/login', ['error' => $error, 'username' => $username], 'guest');
    }

    public function logout(): void
    {
        Auth::logout();
        redirect('login', ['keluar' => '1']);
    }
}
