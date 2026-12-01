<?php
declare(strict_types=1);

final class Bimbingan
{
    public const MINIMAL = 4;
    public const DIAJUKAN = 'Diajukan';
    public const TERJADWAL = 'Terjadwal';
    public const SELESAI = 'Selesai';

    private const SELECT = 'SELECT b.*, m.nama AS nama_mahasiswa, m.nim, m.id_pengguna AS id_pengguna_mahasiswa, d.nama AS nama_dosen
        FROM bimbingan b
        JOIN mahasiswa m ON m.id_mahasiswa = b.id_mahasiswa
        JOIN dosen_pembimbing d ON d.id_dosen_pembimbing = b.id_dosen_pembimbing';

    public ?int $idBimbingan = null;
    public DateTimeImmutable $tanggalBimbingan;
    public string $materi;
    public ?string $hasilBimbingan = null;
    public string $status = self::DIAJUKAN;
    public int $idMahasiswa;
    public int $idDosenPembimbing;
    public array $info = [];

    /** Objek ringan untuk menghitung bimbingan seorang mahasiswa. */
    public static function untuk(int $idMahasiswa): self
    {
        $b = new self();
        $b->idMahasiswa = $idMahasiswa;
        return $b;
    }

    public static function dariInput(array $input, int $idMahasiswa): self
    {
        $v = new Validator($input);
        $tanggal = $v->futureDate('tanggalBimbingan', 'Tanggal bimbingan');
        $materi = $v->text('materi', 'Materi', 5, 200);
        $dosen = $v->choice('idDosenPembimbing', 'Dosen Pembimbing', array_keys(DosenPembimbing::pilihan()));
        $v->check();

        $b = self::untuk($idMahasiswa);
        $b->tanggalBimbingan = $tanggal;
        $b->materi = $materi;
        $b->idDosenPembimbing = $dosen;
        return $b;
    }

    private static function dari(array $r): self
    {
        $b = self::untuk((int) $r['id_mahasiswa']);
        $b->idBimbingan = (int) $r['id_bimbingan'];
        $b->idDosenPembimbing = (int) $r['id_dosen_pembimbing'];
        $b->tanggalBimbingan = new DateTimeImmutable($r['tanggal_bimbingan']);
        $b->materi = $r['materi'];
        $b->hasilBimbingan = $r['hasil_bimbingan'];
        $b->status = $r['status'];
        $b->info = $r;
        return $b;
    }

    public static function cari(int $id, bool $kunci = false): ?self
    {
        $r = Database::one(self::SELECT . ' WHERE b.id_bimbingan = ?' . ($kunci ? ' FOR UPDATE' : ''), [$id]);
        return $r ? self::dari($r) : null;
    }

    public static function milikMahasiswa(int $idMahasiswa): array
    {
        return array_map(self::dari(...), Database::all(
            self::SELECT . ' WHERE b.id_mahasiswa = ? ORDER BY b.tanggal_bimbingan DESC, b.id_bimbingan DESC', [$idMahasiswa]
        ));
    }

    public static function untukDosen(int $idDosen, ?string $status): array
    {
        $sql = self::SELECT . ' WHERE b.id_dosen_pembimbing = ?';
        $params = [$idDosen];
        if ($status !== null) {
            $sql .= ' AND b.status = ?';
            $params[] = $status;
        }
        return array_map(self::dari(...), Database::all($sql . ' ORDER BY b.tanggal_bimbingan DESC, b.id_bimbingan DESC', $params));
    }

    public function simpanBimbingan(): void
    {
        $data = [$this->idDosenPembimbing, $this->tanggalBimbingan->format('Y-m-d'), $this->materi, $this->hasilBimbingan, $this->status];
        if ($this->idBimbingan === null) {
            Database::run(
                'INSERT INTO bimbingan (id_dosen_pembimbing, tanggal_bimbingan, materi, hasil_bimbingan, status, id_mahasiswa) VALUES (?, ?, ?, ?, ?, ?)',
                [...$data, $this->idMahasiswa]
            );
            $this->idBimbingan = Database::lastId();
            return;
        }
        Database::run(
            'UPDATE bimbingan SET id_dosen_pembimbing = ?, tanggal_bimbingan = ?, materi = ?, hasil_bimbingan = ?, status = ? WHERE id_bimbingan = ?',
            [...$data, $this->idBimbingan]
        );
    }

    /** Hanya bimbingan berstatus Selesai yang dihitung. */
    public function hitungJumlahBimbingan(): int
    {
        return (int) Database::value(
            'SELECT COUNT(*) FROM bimbingan WHERE id_mahasiswa = ? AND status = ?', [$this->idMahasiswa, self::SELESAI]
        );
    }

    public function hapus(): void
    {
        Database::run('DELETE FROM bimbingan WHERE id_bimbingan = ?', [$this->idBimbingan]);
    }

    public function idPenggunaMahasiswa(): int
    {
        return (int) $this->info['id_pengguna_mahasiswa'];
    }
}
