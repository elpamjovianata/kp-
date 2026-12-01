<?php
declare(strict_types=1);

/** Notifikasi dalam aplikasi, sesuai pesan "mengirim notifikasi" pada sequence diagram. */
final class Notifikasi
{
    public static function kirim(int $idPengguna, string $pesan, string $halaman): void
    {
        Database::run(
            'INSERT INTO notifikasi (id_pengguna, pesan, halaman, dibuat) VALUES (?, ?, ?, ?)',
            [$idPengguna, mb_substr($pesan, 0, 255), $halaman, date('Y-m-d H:i:s')]
        );
    }

    public static function terbaru(int $idPengguna): array
    {
        return Database::all(
            'SELECT * FROM notifikasi WHERE id_pengguna = ? ORDER BY id_notifikasi DESC LIMIT 8',
            [$idPengguna]
        );
    }

    public static function jumlahBaru(int $idPengguna): int
    {
        return (int) Database::value('SELECT COUNT(*) FROM notifikasi WHERE id_pengguna = ? AND dibaca = 0', [$idPengguna]);
    }

    public static function tandaiDibaca(int $idPengguna): void
    {
        Database::run('UPDATE notifikasi SET dibaca = 1 WHERE id_pengguna = ?', [$idPengguna]);
    }
}
