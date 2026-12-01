<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Auth;
use App\Core\Database;

/** «abstract» User */
abstract class User
{
    private string $idUser;
    private string $nama;
    private string $email;
    private string $password;
    private string $role;

    public const ROLES = [
        'mahasiswa' => Mahasiswa::class,
        'dosen_pa' => DosenPA::class,
        'dosen_pembimbing' => DosenPembimbing::class,
        'dosen_penguji' => DosenPenguji::class,
        'koordinator' => Koordinator::class,
    ];

    protected function __construct(array $row)
    {
        $this->idUser = $row['id_user'];
        $this->nama = $row['nama'];
        $this->email = $row['email'];
        $this->password = $row['password'];
        $this->role = $row['role'];
    }

    private const SELECT = 'SELECT u.*, m.nim, m.prodi, m.angkatan, m.id_dosen_pa,
            d.nidn, d.bidang_keahlian, k.nip
        FROM users u
        LEFT JOIN mahasiswa m ON m.id_user = u.id_user
        LEFT JOIN dosen d ON d.id_user = u.id_user
        LEFT JOIN koordinator k ON k.id_user = u.id_user';

    public static function cari(string $idUser): ?self
    {
        return self::fromRow(Database::one(self::SELECT . ' WHERE u.id_user = ?', [$idUser]));
    }

    public static function cariBerdasarkanEmail(string $email): ?self
    {
        return self::fromRow(Database::one(self::SELECT . ' WHERE u.email = ?', [$email]));
    }

    /** @return array<int,self> seluruh pengguna dengan role tertentu */
    public static function daftarByRole(string $role): array
    {
        $rows = Database::all(self::SELECT . ' WHERE u.role = ? ORDER BY u.nama', [$role]);
        return array_map(static fn (array $row): self => self::fromRow($row), $rows);
    }

    private static function fromRow(?array $row): ?self
    {
        if ($row === null) {
            return null;
        }
        $class = self::ROLES[$row['role']] ?? throw new \RuntimeException('Role pengguna tidak dikenal.');
        return new $class($row);
    }

    /** Memverifikasi kata sandi; bila benar, membuka sesi dengan ID sesi baru. */
    public function login(string $password): bool
    {
        if (!password_verify($password, $this->password)) {
            return false;
        }
        if (password_needs_rehash($this->password, PASSWORD_DEFAULT)) {
            $this->password = password_hash($password, PASSWORD_DEFAULT);
            Database::run('UPDATE users SET password = ? WHERE id_user = ?', [$this->password, $this->idUser]);
        }
        Auth::signIn($this);
        return true;
    }

    public function logout(): void
    {
        Auth::signOut();
    }

    public function getIdUser(): string { return $this->idUser; }
    public function getNama(): string { return $this->nama; }
    public function getEmail(): string { return $this->email; }
    public function getRole(): string { return $this->role; }

    public function getLabelRole(): string
    {
        return [
            'mahasiswa' => 'Mahasiswa',
            'dosen_pa' => 'Dosen PA',
            'dosen_pembimbing' => 'Dosen Pembimbing',
            'dosen_penguji' => 'Dosen Penguji',
            'koordinator' => 'Koordinator KP',
        ][$this->role];
    }
}
