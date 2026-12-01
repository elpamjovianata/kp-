<?php
declare(strict_types=1);

final class SidangKP
{
    public const TERDAFTAR = 'Terdaftar';
    public const DILAKSANAKAN = 'Dilaksanakan';
    public const DINILAI = 'Dinilai';

    private const SELECT = 'SELECT s.*, m.nama AS nama_mahasiswa, m.nim, m.program_studi, m.id_pengguna AS id_pengguna_mahasiswa,
            d.nama AS nama_dosen, n.id_nilai, n.id_rekap, n.nilai, n.status_kelulusan, n.tanggal_input
        FROM sidang_kp s
        JOIN mahasiswa m ON m.id_mahasiswa = s.id_mahasiswa
        JOIN dosen_penguji d ON d.id_dosen_penguji = s.id_dosen_penguji
        LEFT JOIN nilai_kp n ON n.id_sidang = s.id_sidang';

    public ?int $idSidang = null;
    public DateTimeImmutable $tanggalSidang;
    public string $statusSidang = self::TERDAFTAR;
    public int $idMahasiswa;
    public int $idDosenPenguji;
    public array $info = [];
    private ?NilaiKP $nilaiKP = null; // komposisi 1—1

    public static function dariInput(array $input, int $idMahasiswa): self
    {
        $v = new Validator($input);
        $tanggal = $v->futureDate('tanggalSidang', 'Tanggal sidang');
        $dosen = $v->choice('idDosenPenguji', 'Dosen Penguji', array_keys(DosenPenguji::pilihan()));
        $v->check();

        $s = new self();
        $s->idMahasiswa = $idMahasiswa;
        $s->idDosenPenguji = $dosen;
        $s->tanggalSidang = $tanggal;
        return $s;
    }

    private static function dari(array $r): self
    {
        $s = new self();
        $s->idSidang = (int) $r['id_sidang'];
        $s->idMahasiswa = (int) $r['id_mahasiswa'];
        $s->idDosenPenguji = (int) $r['id_dosen_penguji'];
        $s->tanggalSidang = new DateTimeImmutable($r['tanggal_sidang']);
        $s->statusSidang = $r['status_sidang'];
        $s->info = $r;
        $s->nilaiKP = $r['id_nilai'] !== null ? NilaiKP::dari($r) : null;
        return $s;
    }

    public static function cari(int $id, bool $kunci = false): ?self
    {
        if ($kunci) {
            Database::one('SELECT id_sidang FROM sidang_kp WHERE id_sidang = ? FOR UPDATE', [$id]);
        }
        $r = Database::one(self::SELECT . ' WHERE s.id_sidang = ?', [$id]);
        return $r ? self::dari($r) : null;
    }

    /** $kondisi hanya boleh berisi SQL tetap dari kode; nilai dari pengguna lewat $params. */
    public static function daftar(string $kondisi, array $params, ?int $limit = null, int $offset = 0): array
    {
        $sql = self::SELECT . " WHERE $kondisi ORDER BY s.tanggal_sidang DESC, s.id_sidang DESC";
        if ($limit !== null) {
            $sql .= ' LIMIT ? OFFSET ?';
            array_push($params, $limit, $offset);
        }
        return array_map(self::dari(...), Database::all($sql, $params));
    }

    public static function milikMahasiswa(int $idMahasiswa): array
    {
        return self::daftar('s.id_mahasiswa = ?', [$idMahasiswa]);
    }

    public static function untukPenguji(int $idDosen, ?string $status): array
    {
        return $status === null
            ? self::daftar('s.id_dosen_penguji = ?', [$idDosen])
            : self::daftar('s.id_dosen_penguji = ? AND s.status_sidang = ?', [$idDosen, $status]);
    }

    /** Menyimpan pendaftaran sidang (baru atau perubahan). Syarat diperiksa oleh Mahasiswa. */
    public function daftarSidang(): void
    {
        $data = [$this->idDosenPenguji, $this->tanggalSidang->format('Y-m-d'), $this->statusSidang];
        if ($this->idSidang === null) {
            Database::run(
                'INSERT INTO sidang_kp (id_dosen_penguji, tanggal_sidang, status_sidang, id_mahasiswa) VALUES (?, ?, ?, ?)',
                [...$data, $this->idMahasiswa]
            );
            $this->idSidang = Database::lastId();
            return;
        }
        Database::run(
            'UPDATE sidang_kp SET id_dosen_penguji = ?, tanggal_sidang = ?, status_sidang = ? WHERE id_sidang = ?',
            [...$data, $this->idSidang]
        );
    }

    public function laksanakanSidang(): void
    {
        if ($this->statusSidang !== self::TERDAFTAR) {
            throw new BusinessException('Sidang ini sudah ditandai dilaksanakan.');
        }
        if ($this->tanggalSidang > new DateTimeImmutable('today')) {
            throw new BusinessException('Sidang belum dapat ditandai dilaksanakan sebelum tanggalnya.');
        }
        $this->setStatus(self::DILAKSANAKAN);
    }

    public function tandaiDinilai(): void
    {
        $this->setStatus(self::DINILAI);
    }

    public function batalkanPenilaian(): void
    {
        $this->nilaiKP = null;
        $this->setStatus(self::DILAKSANAKAN);
    }

    private function setStatus(string $status): void
    {
        $this->statusSidang = $status;
        Database::run('UPDATE sidang_kp SET status_sidang = ? WHERE id_sidang = ?', [$status, $this->idSidang]);
    }

    public function nilai(bool $segarkan = false): ?NilaiKP
    {
        if ($segarkan) {
            $this->nilaiKP = NilaiKP::cariSidang((int) $this->idSidang);
        }
        return $this->nilaiKP;
    }

    public function hapus(): void
    {
        Database::run('DELETE FROM sidang_kp WHERE id_sidang = ?', [$this->idSidang]);
    }

    public function idPenggunaMahasiswa(): int
    {
        return (int) $this->info['id_pengguna_mahasiswa'];
    }
}
