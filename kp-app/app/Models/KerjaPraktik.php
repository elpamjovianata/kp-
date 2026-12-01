<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\BusinessException;
use App\Core\Database;
use App\Core\Paginator;
use App\Core\Validator;
use DateTimeImmutable;

class KerjaPraktik
{
    public const MIN_BIMBINGAN = 4;
    public const STATUS_JUDUL = ['MENUNGGU', 'DISETUJUI', 'DITOLAK'];

    private string $idKP;
    private string $judul;
    private string $instansi;
    private DateTimeImmutable $tanggalPengajuan;
    private string $statusJudul;
    private ?string $catatanJudul;
    private int $jumlahBimbinganAcc;
    private bool $statusBimbinganValid;

    // Kunci relasi
    private string $idMahasiswa;
    private string $idDosenPA;
    private string $idDosenPembimbing;
    // Data tampilan hasil join
    private string $namaMahasiswa;
    private string $nim;
    private string $prodi;
    private string $namaDosenPA;
    private string $namaDosenPembimbing;

    private const FROM = ' FROM kerja_praktik kp
        JOIN users um ON um.id_user = kp.id_mahasiswa
        JOIN mahasiswa m ON m.id_user = kp.id_mahasiswa
        JOIN users upa ON upa.id_user = kp.id_dosen_pa
        JOIN users upb ON upb.id_user = kp.id_dosen_pembimbing';

    private const SELECT = 'SELECT kp.*, um.nama AS nama_mahasiswa, m.nim, m.prodi,
        upa.nama AS nama_pa, upb.nama AS nama_pembimbing' . self::FROM;

    private function __construct(array $r)
    {
        $this->idKP = $r['id_kp'];
        $this->judul = $r['judul'];
        $this->instansi = $r['instansi'];
        $this->tanggalPengajuan = new DateTimeImmutable($r['tanggal_pengajuan']);
        $this->statusJudul = $r['status_judul'];
        $this->catatanJudul = $r['catatan_judul'];
        $this->jumlahBimbinganAcc = (int) $r['jumlah_bimbingan_acc'];
        $this->statusBimbinganValid = (bool) $r['status_bimbingan_valid'];
        $this->idMahasiswa = $r['id_mahasiswa'];
        $this->idDosenPA = $r['id_dosen_pa'];
        $this->idDosenPembimbing = $r['id_dosen_pembimbing'];
        $this->namaMahasiswa = $r['nama_mahasiswa'];
        $this->nim = $r['nim'];
        $this->prodi = $r['prodi'];
        $this->namaDosenPA = $r['nama_pa'];
        $this->namaDosenPembimbing = $r['nama_pembimbing'];
    }

    public static function cari(string $idKP): ?self
    {
        $row = Database::one(self::SELECT . ' WHERE kp.id_kp = ?', [$idKP]);
        return $row === null ? null : new self($row);
    }

    /** KP yang sedang menunggu / berjalan / sudah lulus milik mahasiswa. */
    public static function aktifMilik(string $idMahasiswa): ?self
    {
        $row = Database::one(
            self::SELECT . " LEFT JOIN sidang_kp s ON s.id_kp = kp.id_kp
             WHERE kp.id_mahasiswa = ? AND kp.status_judul <> 'DITOLAK'
               AND (s.id_sidang IS NULL OR s.status_kelulusan <> 'TIDAK LULUS')
             ORDER BY kp.tanggal_pengajuan DESC",
            [$idMahasiswa]
        );
        return $row === null ? null : new self($row);
    }

    /** Batasan baris sesuai role (hak akses data). @return array{0:string,1:array} */
    private static function cakupan(User $user): array
    {
        $id = [$user->getIdUser()];
        return match ($user->getRole()) {
            'mahasiswa' => ['kp.id_mahasiswa = ?', $id],
            'dosen_pa' => ['kp.id_dosen_pa = ?', $id],
            'dosen_pembimbing' => ['kp.id_dosen_pembimbing = ?', $id],
            'dosen_penguji' => ['EXISTS (SELECT 1 FROM sidang_kp s
                JOIN sidang_penguji sp ON sp.id_sidang = s.id_sidang
                WHERE s.id_kp = kp.id_kp AND sp.id_dosen_penguji = ?)', $id],
            'koordinator' => ['1 = 1', []],
        };
    }

    public static function bolehDiaksesOleh(User $user, string $idKP): bool
    {
        [$where, $params] = self::cakupan($user);
        return (int) Database::value(
            "SELECT COUNT(*) FROM kerja_praktik kp WHERE kp.id_kp = ? AND $where",
            [$idKP, ...$params]
        ) > 0;
    }

    /** Daftar dengan pencarian, filter status, dan paginasi. @return array{0:self[],1:Paginator} */
    public static function daftar(User $user, string $cari, string $status, int $halaman): array
    {
        [$scope, $params] = self::cakupan($user);
        $where = " WHERE $scope";
        if ($cari !== '') {
            $like = '%' . str_replace(['!', '%', '_'], ['!!', '!%', '!_'], $cari) . '%';
            $where .= " AND (kp.judul LIKE ? ESCAPE '!' OR kp.instansi LIKE ? ESCAPE '!'
                        OR um.nama LIKE ? ESCAPE '!' OR m.nim LIKE ? ESCAPE '!')";
            array_push($params, $like, $like, $like, $like);
        }
        if (in_array($status, self::STATUS_JUDUL, true)) {
            $where .= ' AND kp.status_judul = ?';
            $params[] = $status;
        }
        $pager = new Paginator((int) Database::value('SELECT COUNT(*)' . self::FROM . $where, $params), $halaman);
        $rows = Database::all(
            self::SELECT . $where . ' ORDER BY kp.tanggal_pengajuan DESC, kp.id_kp LIMIT ? OFFSET ?',
            [...$params, $pager->perPage, $pager->offset()]
        );
        return [array_map(static fn (array $r) => new self($r), $rows), $pager];
    }

    /** @return self[] seluruh KP pada periode YYYY atau YYYY-MM */
    public static function daftarPeriode(string $periode): array
    {
        $awal = new DateTimeImmutable(strlen($periode) === 4 ? "$periode-01-01" : "$periode-01");
        $akhir = $awal->modify(strlen($periode) === 4 ? '+1 year' : '+1 month');
        $rows = Database::all(
            self::SELECT . ' WHERE kp.tanggal_pengajuan >= ? AND kp.tanggal_pengajuan < ? ORDER BY m.nim, kp.tanggal_pengajuan',
            [$awal->format('Y-m-d'), $akhir->format('Y-m-d')]
        );
        return array_map(static fn (array $r) => new self($r), $rows);
    }

    public static function validasiForm(array $data): void
    {
        $v = (new Validator())
            ->text('judul', $data['judul'], 'Judul KP', 10, 200)
            ->text('instansi', $data['instansi'], 'Instansi', 3, 150);
        $pembimbing = User::cari($data['id_dosen_pembimbing']);
        if (!$pembimbing instanceof DosenPembimbing) {
            $v->fail('id_dosen_pembimbing', 'Pilih dosen pembimbing dari daftar.');
        }
        $v->check();
    }

    public static function buat(Mahasiswa $mahasiswa, array $data): self
    {
        $id = new_id('KP');
        Database::run(
            'INSERT INTO kerja_praktik (id_kp, id_mahasiswa, id_dosen_pa, id_dosen_pembimbing, judul, instansi, tanggal_pengajuan)
             VALUES (?, ?, ?, ?, ?, ?, ?)',
            [$id, $mahasiswa->getIdUser(), $mahasiswa->getIdDosenPA(), $data['id_dosen_pembimbing'],
             $data['judul'], $data['instansi'], today()->format('Y-m-d')]
        );
        return self::cari($id);
    }

    /** Mengubah pengajuan selama masih MENUNGGU. */
    public function ubah(array $data): void
    {
        self::validasiForm($data);
        $this->selagiMenunggu(function () use ($data): void {
            Database::run(
                'UPDATE kerja_praktik SET judul = ?, instansi = ?, id_dosen_pembimbing = ? WHERE id_kp = ?',
                [$data['judul'], $data['instansi'], $data['id_dosen_pembimbing'], $this->idKP]
            );
        });
    }

    public function batalkan(): void
    {
        $this->selagiMenunggu(function (): void {
            Database::run('DELETE FROM kerja_praktik WHERE id_kp = ?', [$this->idKP]);
        });
    }

    private function selagiMenunggu(callable $aksi): void
    {
        Database::transaction(function () use ($aksi): void {
            Database::lock('kerja_praktik', 'id_kp', $this->idKP);
            if (self::cari($this->idKP)?->statusJudul !== 'MENUNGGU') {
                throw new BusinessException('Pengajuan hanya dapat diubah atau dibatalkan selama berstatus MENUNGGU.');
            }
            $aksi();
        });
    }

    public function simpanKeputusan(string $status, ?string $catatan): void
    {
        $this->statusJudul = $status;
        $this->catatanJudul = $catatan;
        Database::run(
            'UPDATE kerja_praktik SET status_judul = ?, catatan_judul = ? WHERE id_kp = ?',
            [$status, $catatan, $this->idKP]
        );
    }

    public function pastikanBisaBimbingan(): void
    {
        if ($this->statusJudul !== 'DISETUJUI') {
            throw new BusinessException('Bimbingan hanya tersedia setelah judul disetujui Dosen PA.');
        }
        if (SidangKP::cariByKP($this->idKP)?->getStatusSidang() === 'SELESAI') {
            throw new BusinessException('Sidang sudah selesai; data bimbingan tidak dapat diubah.');
        }
    }

    /** Menghitung bimbingan yang sudah ACC langsung dari tabel bimbingan. */
    public function hitungBimbingan(): int
    {
        return (int) Database::value(
            'SELECT COUNT(*) FROM bimbingan WHERE id_kp = ? AND status_acc = 1',
            [$this->idKP]
        );
    }

    /** Menghitung ulang, menyimpan jumlah & status, lalu mengembalikan true bila >= 4. */
    public function validasiBimbingan4x(): bool
    {
        $this->jumlahBimbinganAcc = $this->hitungBimbingan();
        $this->statusBimbinganValid = $this->jumlahBimbinganAcc >= self::MIN_BIMBINGAN;
        Database::run(
            'UPDATE kerja_praktik SET jumlah_bimbingan_acc = ?, status_bimbingan_valid = ? WHERE id_kp = ?',
            [$this->jumlahBimbinganAcc, $this->statusBimbinganValid, $this->idKP]
        );
        return $this->statusBimbinganValid;
    }

    public function getIdKP(): string { return $this->idKP; }
    public function getJudul(): string { return $this->judul; }
    public function getInstansi(): string { return $this->instansi; }
    public function getTanggalPengajuan(): DateTimeImmutable { return $this->tanggalPengajuan; }
    public function getStatusJudul(): string { return $this->statusJudul; }
    public function getCatatanJudul(): ?string { return $this->catatanJudul; }
    public function getJumlahBimbinganAcc(): int { return $this->jumlahBimbinganAcc; }
    public function getStatusBimbinganValid(): bool { return $this->statusBimbinganValid; }
    public function getIdMahasiswa(): string { return $this->idMahasiswa; }
    public function getIdDosenPA(): string { return $this->idDosenPA; }
    public function getIdDosenPembimbing(): string { return $this->idDosenPembimbing; }
    public function getNamaMahasiswa(): string { return $this->namaMahasiswa; }
    public function getNim(): string { return $this->nim; }
    public function getProdi(): string { return $this->prodi; }
    public function getNamaDosenPA(): string { return $this->namaDosenPA; }
    public function getNamaDosenPembimbing(): string { return $this->namaDosenPembimbing; }
}
