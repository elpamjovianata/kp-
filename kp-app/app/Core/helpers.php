<?php
declare(strict_types=1);

function e(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function url(string $page = 'dashboard', array $query = []): string
{
    return 'index.php?' . http_build_query(['page' => $page] + $query);
}

function redirect(string $page, array $query = []): never
{
    header('Location: ' . url($page, $query), true, 303);
    exit;
}

function tgl(?DateTimeInterface $date): string
{
    if ($date === null) {
        return '—';
    }
    $bulan = [1 => 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
    return $date->format('j') . ' ' . $bulan[(int) $date->format('n')] . ' ' . $date->format('Y');
}

function angka(float $value): string
{
    return number_format($value, 2, ',', '.');
}

function badge(string $status): string
{
    $tone = match ($status) {
        'Disetujui', 'Selesai', 'Lulus', 'Dinilai' => 'ok',
        'Ditolak', 'Tidak Lulus'                   => 'bad',
        'Menunggu', 'Diajukan', 'Belum dinilai'    => 'wait',
        default                                    => 'info',
    };
    return '<span class="badge badge-' . $tone . '">' . e($status) . '</span>';
}

function csrf_field(): string
{
    return '<input type="hidden" name="_token" value="' . e(Csrf::token()) . '">';
}

function field_error(array $errors, string $field): string
{
    return isset($errors[$field])
        ? '<p class="field-error" id="err-' . e($field) . '">' . e($errors[$field]) . '</p>'
        : '';
}

function invalid(array $errors, string $field): string
{
    return isset($errors[$field]) ? ' aria-invalid="true" aria-describedby="err-' . e($field) . '"' : '';
}

/** Nilai isian sebelumnya; selain string diabaikan. */
function old(array $old, string $field): string
{
    return is_string($old[$field] ?? null) ? $old[$field] : '';
}
