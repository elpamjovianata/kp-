<?php
declare(strict_types=1);

final class Validator
{
    private array $errors = [];

    public function __construct(private readonly array $input)
    {
    }

    private function raw(string $field): string
    {
        $value = $this->input[$field] ?? '';
        return is_string($value) ? trim($value) : '';
    }

    public function text(string $field, string $label, int $min, int $max): string
    {
        $value = $this->raw($field);
        $length = mb_strlen($value);
        if ($length === 0) {
            $this->errors[$field] = "$label wajib diisi.";
        } elseif ($length < $min || $length > $max) {
            $this->errors[$field] = "$label harus $min–$max karakter (saat ini $length).";
        }
        return $value;
    }

    /** Tanggal format Y-m-d, tidak boleh lampau, paling jauh satu tahun ke depan. */
    public function futureDate(string $field, string $label): ?DateTimeImmutable
    {
        $value = $this->raw($field);
        $date = DateTimeImmutable::createFromFormat('!Y-m-d', $value);
        if ($value === '') {
            $this->errors[$field] = "$label wajib diisi.";
        } elseif (!$date || $date->format('Y-m-d') !== $value) {
            $this->errors[$field] = "$label bukan tanggal yang valid.";
        } elseif ($date < new DateTimeImmutable('today')) {
            $this->errors[$field] = "$label tidak boleh sebelum hari ini.";
        } elseif ($date > new DateTimeImmutable('today +1 year')) {
            $this->errors[$field] = "$label paling jauh satu tahun dari hari ini.";
        } else {
            return $date;
        }
        return null;
    }

    public function choice(string $field, string $label, array $allowedIds): int
    {
        $value = $this->raw($field);
        if (!ctype_digit($value) || !in_array((int) $value, $allowedIds, true)) {
            $this->errors[$field] = "Pilih $label dari daftar.";
            return 0;
        }
        return (int) $value;
    }

    public function score(string $field): float
    {
        $value = str_replace(',', '.', $this->raw($field));
        if ($value === '') {
            $this->errors[$field] = 'Nilai wajib diisi.';
        } elseif (!preg_match('/^\d{1,3}(\.\d{1,2})?$/', $value) || (float) $value > 100) {
            $this->errors[$field] = 'Nilai harus angka 0–100 dengan paling banyak dua desimal.';
        }
        return (float) $value;
    }

    public function check(): void
    {
        if ($this->errors) {
            throw new ValidationException($this->errors);
        }
    }
}
