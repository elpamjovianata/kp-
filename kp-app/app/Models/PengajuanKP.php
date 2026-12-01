<?php
declare(strict_types=1);

final class PengajuanKP
{
    public const MENUNGGU = 'Menunggu';
    public const DISETUJUI = 'Disetujui';
    public const DITOLAK = 'Ditolak';

    private const SELECT = 'SELECT p.*, m.nama AS nama_mahasiswa, m.nim, m.program_studi, m.id_pengguna AS id_pengguna_mahasiswa, d.nama AS nama_dosen
        FROM pengajuan_kp p
        JOIN mahasiswa m ON m.id_mahasiswa = p.id_mahasiswa
        JOIN dosen_pa d ON d.id_dosen_pa = p.id_dosen_pa';

    public ?int $idPengajuan = null;
    public DateTimeImmutable $tanggalPengajuan;
    public string $judulKP;
    public string $namaPerusahaan;
    public string $status = self::MENUNGGU;
    public ?string $catatan = null;
    public int $idMahasiswa;
    public int $idDosenPA;
    /** Kolom hasil JOIN untuk keperluan tampilan. */
    public array $info = [];

    public static function dariInput(array $input, int $idMahasiswa): self
    {
        $v = new Validator($input);
        $judul = $v->text('judulKP', 'Judul KP', 10, 200);
        $perusahaan = $v->text('namaPerusahaan', 'Nama perusahaan', 3, 150);
        $dosen = $v->choice('idDosenPA', 'Dosen PA', array_keys(DosenPA::pilihan()));
        $v->check();

        $p = new self();
        $p->idMahasiswa = $idMahasiswa;
        $p->idDosenPA = $dosen;
        $p->judulKP = $judul;
        $p->namaPerusahaan = $perusahaan;
        $p->tanggalPengajuan = new DateTimeImmutable('today');
        return $p;
    }

    private static function dari(array $r): self
    {
        $p = new self();
        $p->idPengajuan = (int) $r['id_pengajuan'];
        $p->idMahasiswa = (int) $r['id_mahasiswa'];
        $p->idDosenPA = (int) $r['id_dosen_pa'];
        $p->tanggalPengajuan = new DateTimeImmutable($r['tanggal_pengajuan']);
        $p->judulKP = $r['judul_kp'];
        $p->namaPerusahaan = $r['nama_perusahaan'];
        $p->status = $r['status'];
        $p->catatan = $r['catatan'];
        $p->info = $r;
        return $p;
    }

    public static function cari(int $id, bool $kunci = false): ?self
    {
        $r = Database::one(self::SELECT . ' WHERE p.id_pengajuan = ?' . ($kunci ? ' FOR UPDATE' : ''), [$id]);
        return $r ? self::dari($r) : null;
    }

    public static function milikMahasiswa(int $idMahasiswa): array
    {
        return array_map(self::dari(...), Database::all(self::SELECT . ' WHERE p.id_mahasiswa = ? ORDER BY p.id_pengajuan DESC', [$idMahasiswa]));
    }

    public static function untukDosenPA(int $idDosenPA, ?string $status): array
    {
        $sql = self::SELECT . ' WHERE p.id_dosen_pa = ?';
        $params = [$idDosenPA];
        if ($status !== null) {
            $sql .= ' AND p.status = ?';
            $params[] = $status;
        }
        return array_map(self::dari(...), Database::all($sql . ' ORDER BY p.id_pengajuan DESC', $params));
    }

    public function simpanPengajuan(): void
    {
        $data = [$this->idDosenPA, $this->tanggalPengajuan->format('Y-m-d'), $this->judulKP, $this->namaPerusahaan, $this->status, $this->catatan];
        if ($this->idPengajuan === null) {
            Database::run(
                'INSERT INTO pengajuan_kp (id_dosen_pa, tanggal_pengajuan, judul_kp, nama_perusahaan, status, catatan, id_mahasiswa) VALUES (?, ?, ?, ?, ?, ?, ?)',
                [...$data, $this->idMahasiswa]
            );
            $this->idPengajuan = Database::lastId();
            return;
        }
        Database::run(
            'UPDATE pengajuan_kp SET id_dosen_pa = ?, tanggal_pengajuan = ?, judul_kp = ?, nama_perusahaan = ?, status = ?, catatan = ? WHERE id_pengajuan = ?',
            [...$data, $this->idPengajuan]
        );
    }

    /** Transisi yang sah hanya Menunggu → Disetujui atau Menunggu → Ditolak. */
    public function ubahStatus(string $status, ?string $catatan = null): void
    {
        if ($this->status !== self::MENUNGGU) {
            throw new BusinessException('Pengajuan ini sudah diperiksa sebelumnya.');
        }
        if (!in_array($status, [self::DISETUJUI, self::DITOLAK], true)) {
            throw new BusinessException('Status pengajuan tidak dikenal.');
        }
        $this->status = $status;
        $this->catatan = $catatan;
        $this->simpanPengajuan();
    }

    public function hapus(): void
    {
        Database::run('DELETE FROM pengajuan_kp WHERE id_pengajuan = ?', [$this->idPengajuan]);
    }

    public function idPenggunaMahasiswa(): int
    {
        return (int) $this->info['id_pengguna_mahasiswa'];
    }
}
