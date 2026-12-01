<?php
declare(strict_types=1);

/** Kesalahan isian form: pesan per field. */
final class ValidationException extends RuntimeException
{
    public function __construct(public readonly array $errors)
    {
        parent::__construct('Periksa kembali isian yang ditandai.');
    }
}
