<?php
/** Fungsi bantu global: konfigurasi, escape, URL, flash, CSRF, format tanggal. */

function config(string $key, $default = null)
{
    static $cfg = null;
    if ($cfg === null) {
        $cfg = require __DIR__ . '/../../config/config.php';
    }
    $val = $cfg;
    foreach (explode('.', $key) as $part) {
        if (!is_array($val) || !array_key_exists($part, $val)) {
            return $default;
        }
        $val = $val[$part];
    }
    return $val;
}

function e($s): string
{
    return htmlspecialchars((string)($s ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function url(string $r = '', array $params = []): string
{
    $base = $_SERVER['SCRIPT_NAME'] ?? '/index.php';
    $q = $r !== '' ? ['r' => $r] + $params : $params;
    return $base . ($q ? '?' . http_build_query($q) : '');
}

function asset(string $file): string
{
    $dir = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/')), '/');
    return $dir . '/assets/' . $file;
}

function redirect(string $r = '', array $params = []): void
{
    header('Location: ' . url($r, $params));
    exit;
}

function is_post(): bool
{
    return ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST';
}

function input(string $key, string $default = ''): string
{
    $v = $_POST[$key] ?? $_GET[$key] ?? $default;
    return is_string($v) ? trim($v) : $default;
}

/* ---------- flash & old input ---------- */
function flash(string $type, string $msg): void
{
    $_SESSION['flash'][] = ['type' => $type, 'msg' => $msg];
}

function flashes(): array
{
    $f = $_SESSION['flash'] ?? [];
    unset($_SESSION['flash']);
    return $f;
}

function keep_old(array $data): void
{
    $_SESSION['old'] = $data;
}

function old(string $key, $default = '')
{
    return $_SESSION['old'][$key] ?? $default;
}

function clear_old(): void
{
    unset($_SESSION['old']);
}

/* ---------- CSRF ---------- */
function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="_csrf" value="' . e(csrf_token()) . '">';
}

function csrf_verify(): void
{
    $sent = $_POST['_csrf'] ?? '';
    if (!is_string($sent) || !hash_equals($_SESSION['csrf'] ?? '', $sent)) {
        http_response_code(419);
        exit('Sesi formulir kedaluwarsa. Muat ulang halaman lalu coba lagi.');
    }
}

/* ---------- format ---------- */
function bulan_id(int $m): string
{
    return ['', 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'][$m] ?? '';
}

function tgl(?string $d): string
{
    if (!$d) {
        return '-';
    }
    $t = strtotime($d);
    return $t ? date('j', $t) . ' ' . bulan_id((int)date('n', $t)) . ' ' . date('Y', $t) : '-';
}

function tgl_waktu(?string $d): string
{
    if (!$d) {
        return '-';
    }
    $t = strtotime($d);
    return $t ? tgl($d) . ', ' . date('H.i', $t) : '-';
}

function angka($n, int $dec = 2): string
{
    return $n === null || $n === '' ? '-' : number_format((float)$n, $dec, ',', '.');
}

/** Kelas CSS lencana status. */
function badge(string $status): string
{
    $map = [
        'Menunggu' => 'warn', 'Diajukan' => 'warn', 'Dikonfirmasi' => 'info', 'Berlangsung' => 'info',
        'Menunggu Koordinator' => 'warn', 'Disetujui' => 'ok', 'Selesai' => 'ok', 'Lulus' => 'ok',
        'Ditolak' => 'bad', 'Tidak Lulus' => 'bad',
    ];
    $cls = $map[$status] ?? 'info';
    return '<span class="badge badge-' . $cls . '">' . e($status) . '</span>';
}

/** Tombol kecil yang mengirim POST (dengan CSRF) ke rute tertentu. */
function aksi_post(string $r, array $params, string $label, string $kelas = 'btn btn-quiet', ?string $konfirmasi = null): string
{
    $on = $konfirmasi ? ' onsubmit="return confirm(\'' . e(addslashes($konfirmasi)) . '\')"' : '';
    return '<form method="post" action="' . e(url($r, $params)) . '" class="inline"' . $on . '>'
        . csrf_field() . '<button type="submit" class="' . e($kelas) . '">' . e($label) . '</button></form>';
}

function valid_date(string $d): bool
{
    $dt = DateTime::createFromFormat('Y-m-d', $d);
    return $dt && $dt->format('Y-m-d') === $d;
}
