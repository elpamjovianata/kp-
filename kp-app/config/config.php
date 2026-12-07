<?php
/**
 * Konfigurasi aplikasi Sistem KP.
 * Nilai database dapat diubah langsung di sini, atau lewat variabel lingkungan KP_DB_*.
 */
return [
    'app_name' => 'Sistem Kerja Praktik',

    'db' => [
        'driver'      => getenv('KP_DB_DRIVER') ?: 'mysql',   // mysql | sqlite (sqlite hanya untuk uji)
        'host'        => getenv('KP_DB_HOST') ?: '127.0.0.1',
        'port'        => getenv('KP_DB_PORT') ?: '3306',
        'name'        => getenv('KP_DB_NAME') ?: 'db_kp',
        'user'        => getenv('KP_DB_USER') ?: 'root',
        'pass'        => getenv('KP_DB_PASS') ?: '',
        'sqlite_path' => getenv('KP_DB_SQLITE') ?: __DIR__ . '/../database/kp.sqlite',
    ],

    // Aturan bisnis dari spesifikasi
    'min_bimbingan'       => 4,    // minimal bimbingan sebelum boleh sidang
    'nilai_lulus_di_atas' => 56,   // lulus jika nilai akhir lebih dari angka ini

    // Bobot nilai akhir: rata-rata nilai tiga dosen (sidang) dan nilai praktik lapangan.
    // Jumlah bobot harus 1. Ubah di sini bila rumus resmi berbeda.
    'bobot' => [
        'sidang'  => 0.5,
        'praktik' => 0.5,
    ],

    'timezone' => 'Asia/Jakarta',
];
