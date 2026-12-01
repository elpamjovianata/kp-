<?php
declare(strict_types=1);

final class HttpException extends RuntimeException
{
    public function __construct(public readonly int $status, string $message)
    {
        parent::__construct($message);
    }

    public static function notFound(): self
    {
        // Dipakai juga untuk data milik pengguna lain agar keberadaannya tidak bocor.
        return new self(404, 'Data atau halaman tidak ditemukan.');
    }
}
