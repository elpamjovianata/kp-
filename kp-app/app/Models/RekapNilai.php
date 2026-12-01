<?php
declare(strict_types=1);

final class RekapNilai
{
    public ?int $idRekap = null;
    public DateTimeImmutable $tanggalRekap;
    public int $jumlahMahasiswa = 0;
    public int $idKoordinator;
    public string $namaKoordinator = '';
    /** @var SidangKP[] sidang yang nilainya direkap (agregasi NilaiKP) */
    private array $anggota = [];

    public static function baru(int $idKoordinator): self
    {
        $r = new self();
        $r->idKoordinator = $idKoordinator;
        $r->tanggalRekap = new DateTimeImmutable('today');
        return $r;
    }

    private static function dari(array $row): self
    {
        $r = self::baru((int) $row['id_koordinator']);
        $r->idRekap = (int) $row['id_rekap'];
        $r->tanggalRekap = new DateTimeImmutable($row['tanggal_rekap']);
        $r->jumlahMahasiswa = (int) $row['jumlah_mahasiswa'];
        $r->namaKoordinator = $row['nama'];
        return $r;
    }

    private const SELECT = 'SELECT r.*, k.nama FROM rekap_nilai r JOIN koordinator k ON k.id_koordinator = r.id_koordinator';

    /** @return self[] */
    public static function semua(): array
    {
        return array_map(self::dari(...), Database::all(self::SELECT . ' ORDER BY r.id_rekap DESC'));
    }

    public static function cari(int $id): ?self
    {
        $row = Database::one(self::SELECT . ' WHERE r.id_rekap = ?', [$id]);
        if (!$row) {
            return null;
        }
        $r = self::dari($row);
        $r->anggota = SidangKP::daftar('n.id_rekap = ?', [$id]);
        return $r;
    }

    /** Mengolah seluruh nilai yang belum pernah direkap. */
    public function buatRekap(bool $kunci = false): void
    {
        if ($kunci) {
            Database::all('SELECT id_nilai FROM nilai_kp WHERE id_rekap IS NULL FOR UPDATE');
        }
        $this->anggota = SidangKP::daftar('n.id_nilai IS NOT NULL AND n.id_rekap IS NULL', []);
        $this->jumlahMahasiswa = count(array_unique(array_map(fn (SidangKP $s) => $s->idMahasiswa, $this->anggota)));
    }

    public function simpanRekap(): void
    {
        if ($this->anggota === []) {
            throw new BusinessException('Tidak ada nilai baru untuk direkap.');
        }
        Database::run(
            'INSERT INTO rekap_nilai (id_koordinator, tanggal_rekap, jumlah_mahasiswa) VALUES (?, ?, ?)',
            [$this->idKoordinator, $this->tanggalRekap->format('Y-m-d'), $this->jumlahMahasiswa]
        );
        $this->idRekap = Database::lastId();
        foreach ($this->anggota as $s) {
            Database::run('UPDATE nilai_kp SET id_rekap = ? WHERE id_nilai = ?', [$this->idRekap, $s->nilai()->idNilai]);
        }
    }

    /** Nilai tidak ikut terhapus (agregasi); hanya dilepas dari rekap. */
    public function hapus(): void
    {
        Database::run('UPDATE nilai_kp SET id_rekap = NULL WHERE id_rekap = ?', [$this->idRekap]);
        Database::run('DELETE FROM rekap_nilai WHERE id_rekap = ?', [$this->idRekap]);
    }

    public function anggota(): array
    {
        return $this->anggota;
    }

    /** Sidik data pratinjau, untuk mendeteksi perubahan sebelum disimpan. */
    public function sidik(): string
    {
        $data = array_map(fn (SidangKP $s) => $s->nilai()->idNilai . ':' . number_format($s->nilai()->nilai, 2, '.', ''), $this->anggota);
        sort($data);
        return hash('sha256', implode('|', $data));
    }

    /** @return array{lulus:int,tidakLulus:int,rata:float,tertinggi:float,terendah:float} */
    public function ringkasan(): array
    {
        $angka = array_map(fn (SidangKP $s) => $s->nilai()->nilai, $this->anggota);
        $lulus = count(array_filter($this->anggota, fn (SidangKP $s) => $s->nilai()->statusKelulusan === NilaiKP::LULUS));
        return [
            'lulus'      => $lulus,
            'tidakLulus' => count($this->anggota) - $lulus,
            'rata'       => $angka ? array_sum($angka) / count($angka) : 0.0,
            'tertinggi'  => $angka ? max($angka) : 0.0,
            'terendah'   => $angka ? min($angka) : 0.0,
        ];
    }
}
