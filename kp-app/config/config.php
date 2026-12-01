<?php
declare(strict_types=1);

// Nilai bawaan cocok untuk XAMPP/Laragon. Bisa ditimpa lewat environment variable.
return [
    'db' => [
        'dsn'      => getenv('KP_DB_DSN') ?: 'mysql:host=127.0.0.1;port=3306;dbname=kp_app;charset=utf8mb4',
        'user'     => getenv('KP_DB_USER') ?: 'root',
        'password' => getenv('KP_DB_PASS') ?: '',
    ],
    'timezone'     => 'Asia/Jakarta',
    'idle_timeout' => 1800, // detik tanpa aktivitas sebelum sesi berakhir
];
