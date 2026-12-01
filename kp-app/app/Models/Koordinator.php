<?php
declare(strict_types=1);

final class Koordinator
{
    public const PER_HALAMAN = 10;

    public function __construct(public int $idKoordinator, public string $nama, public string $nip, public int $idPengguna)
    {
    }

    public static function cariPengguna(int $idPengguna): ?self
    {
        $r = Database::one('SELECT * FROM koordinator WHERE id_pengguna = ?', [$idPengguna]);
        return $r ? new self((int) $r['id_koordinator'], $r['nama'], $r['nip'], (int) $r['id_pengguna']) : null;
    }

    /**
     * Seluruh sidang beserta nilainya, dengan pencarian, filter, dan paginasi.
     * @return array{rows: SidangKP[], total: int, halaman: int, jumlahHalaman: int}
     */
    public function lihatNilai(string $cari = '', string $filter = 'semua', int $halaman = 1): array
    {
        $where = ['1 = 1'];
        $params = [];
        if ($cari !== '') {
            $like = '%' . str_replace(['!', '%', '_'], ['!!', '!%', '!_'], $cari) . '%';
            $where[] = "(m.nim LIKE ? ESCAPE '!' OR m.nama LIKE ? ESCAPE '!')";
            array_push($params, $like, $like);
        }
        // Potongan SQL berasal dari daftar tetap, bukan dari input pengguna.
        $where[] = match ($filter) {
            'belum'       => 'n.id_nilai IS NULL',
            'lulus'       => "n.status_kelulusan = 'Lulus'",
            'tidak_lulus' => "n.status_kelulusan = 'Tidak Lulus'",
            default       => '1 = 1',
        };
        $kondisi = implode(' AND ', $where);
        $total = (int) Database::value(
            "SELECT COUNT(*) FROM sidang_kp s
             JOIN mahasiswa m ON m.id_mahasiswa = s.id_mahasiswa
             LEFT JOIN nilai_kp n ON n.id_sidang = s.id_sidang
             WHERE $kondisi",
            $params
        );
        $jumlahHalaman = max(1, (int) ceil($total / self::PER_HALAMAN));
        $halaman = min(max(1, $halaman), $jumlahHalaman);
        $rows = SidangKP::daftar($kondisi, $params, self::PER_HALAMAN, ($halaman - 1) * self::PER_HALAMAN);

        return compact('rows', 'total', 'halaman', 'jumlahHalaman');
    }

    /** Sidang yang nilainya belum masuk (alur alternatif 6a). @return SidangKP[] */
    public function nilaiBelumLengkap(): array
    {
        return SidangKP::daftar('n.id_nilai IS NULL', []);
    }

    public function rekapNilai(string $sidik, bool $setujuBelumLengkap): RekapNilai
    {
        return Database::transaction(function () use ($sidik, $setujuBelumLengkap) {
            // Mengunci baris koordinator mencegah rekap ganda akibat klik berulang.
            Database::one('SELECT id_koordinator FROM koordinator WHERE id_koordinator = ? FOR UPDATE', [$this->idKoordinator]);
            $rekap = RekapNilai::baru($this->idKoordinator);
            $rekap->buatRekap(true);
            if (!hash_equals($rekap->sidik(), $sidik)) {
                throw new BusinessException('Data nilai berubah sejak pratinjau ditampilkan. Periksa kembali lalu simpan ulang.');
            }
            if (!$setujuBelumLengkap && $this->nilaiBelumLengkap() !== []) {
                throw new BusinessException('Masih ada nilai yang belum masuk. Centang persetujuan untuk merekap nilai yang tersedia saja.');
            }
            $rekap->simpanRekap();
            return $rekap;
        });
    }

    public function hapusRekap(int $idRekap): void
    {
        Database::transaction(function () use ($idRekap) {
            $rekap = RekapNilai::cari($idRekap) ?? throw HttpException::notFound();
            $rekap->hapus();
        });
    }
}
