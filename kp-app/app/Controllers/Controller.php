<?php
declare(strict_types=1);

abstract class Controller
{
    public function __construct(protected readonly ?Pengguna $user)
    {
    }

    protected function view(string $view, array $data = [], int $status = 200): void
    {
        http_response_code($status);
        View::render($view, $data + [
            'user'   => $this->user,
            'errors' => [],
            'old'    => [],
        ]);
    }

    protected function idParam(array $source, string $key = 'id'): int
    {
        $value = $source[$key] ?? '';
        if (!is_string($value) || !ctype_digit($value) || strlen($value) > 9) {
            throw HttpException::notFound();
        }
        return (int) $value;
    }

    protected function query(string $key, array $allowed, string $default): string
    {
        $value = $_GET[$key] ?? $default;
        return is_string($value) && in_array($value, $allowed, true) ? $value : $default;
    }

    /** Menjalankan aksi; sukses/aturan bisnis dilaporkan lewat flash lalu redirect (PRG). */
    protected function action(callable $work, string $success, string $page, array $query = []): never
    {
        try {
            $work();
            Session::flash('success', $success);
        } catch (BusinessException $e) {
            Session::flash('error', $e->getMessage());
        }
        redirect($page, $query);
    }
}
