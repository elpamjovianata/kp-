<?php
declare(strict_types=1);

/** Akun login (tambahan di luar class diagram untuk kebutuhan autentikasi). */
final class Pengguna
{
    public const ROLES = [
        'mahasiswa'        => ['Mahasiswa', Mahasiswa::class],
        'dosen_pa'         => ['Dosen PA', DosenPA::class],
        'dosen_pembimbing' => ['Dosen Pembimbing', DosenPembimbing::class],
        'dosen_penguji'    => ['Dosen Penguji', DosenPenguji::class],
        'koordinator'      => ['Koordinator', Koordinator::class],
    ];

    private function __construct(
        public readonly int $idPengguna,
        public readonly string $username,
        private readonly string $passwordHash,
        public readonly string $role,
        public readonly bool $aktif,
    ) {
    }

    private static function dari(?array $r): ?self
    {
        return $r ? new self((int) $r['id_pengguna'], $r['username'], $r['password_hash'], $r['role'], (bool) $r['aktif']) : null;
    }

    public static function cariUsername(string $username): ?self
    {
        return self::dari(Database::one('SELECT * FROM pengguna WHERE username = ?', [$username]));
    }

    public static function cariId(int $id): ?self
    {
        return self::dari(Database::one('SELECT * FROM pengguna WHERE id_pengguna = ?', [$id]));
    }

    public function verifikasiPassword(string $password): bool
    {
        return password_verify($password, $this->passwordHash);
    }

    public function labelRole(): string
    {
        return self::ROLES[$this->role][0];
    }

    /** Objek domain (Mahasiswa, DosenPA, dst.) milik akun ini. */
    public function aktor(): Mahasiswa|DosenPA|DosenPembimbing|DosenPenguji|Koordinator
    {
        $class = self::ROLES[$this->role][1];
        return $class::cariPengguna($this->idPengguna)
            ?? throw new HttpException(403, 'Akun ini belum terhubung dengan data pengguna. Hubungi pengelola.');
    }
}
