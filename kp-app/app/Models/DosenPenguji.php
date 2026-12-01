<?php
declare(strict_types=1);

final class DosenPenguji
{
    public function __construct(public int $idDosenPenguji, public string $nama, public string $nip, public int $idPengguna)
    {
    }

    public static function cariPengguna(int $idPengguna): ?self
    {
        $r = Database::one('SELECT * FROM dosen_penguji WHERE id_pengguna = ?', [$idPengguna]);
        return $r ? new self((int) $r['id_dosen_penguji'], $r['nama'], $r['nip'], (int) $r['id_pengguna']) : null;
    }

    public static function pilihan(): array
    {
        return array_column(Database::all('SELECT id_dosen_penguji, nama FROM dosen_penguji ORDER BY nama'), 'nama', 'id_dosen_penguji');
    }

    public static function idPenggunaDari(int $id): int
    {
        return (int) Database::value('SELECT id_pengguna FROM dosen_penguji WHERE id_dosen_penguji = ?', [$id]);
    }

    /** @return SidangKP[] */
    public function daftarSidangUji(?string $status = null): array
    {
        return SidangKP::untukPenguji($this->idDosenPenguji, $status);
    }

    public function sidangSaya(int $idSidang, bool $kunci = false): SidangKP
    {
        $s = SidangKP::cari($idSidang, $kunci);
        if ($s === null || $s->idDosenPenguji !== $this->idDosenPenguji) {
            throw HttpException::notFound();
        }
        return $s;
    }

    /** Memulai penilaian: sidang ditandai sudah dilaksanakan. */
    public function lakukanPenilaian(int $idSidang): void
    {
        Database::transaction(fn () => $this->sidangSaya($idSidang, true)->laksanakanSidang());
    }

    public function inputNilai(int $idSidang, array $input): NilaiKP
    {
        $v = new Validator($input);
        $angka = $v->score('nilai');
        $v->check();

        return Database::transaction(function () use ($idSidang, $angka) {
            $sidang = $this->sidangSaya($idSidang, true);
            if ($sidang->statusSidang === SidangKP::TERDAFTAR) {
                throw new BusinessException('Tandai sidang sebagai dilaksanakan sebelum menginput nilai.');
            }
            $nilai = $sidang->nilai(true) ?? NilaiKP::untukSidang($sidang->idSidang);
            $nilai->inputNilai($angka);
            $sidang->tandaiDinilai();
            Notifikasi::kirim($sidang->idPenggunaMahasiswa(), "Nilai sidang KP tersedia: {$nilai->statusKelulusan}.", 'nilai');
            return $nilai;
        });
    }

    public function hapusNilai(int $idSidang): void
    {
        Database::transaction(function () use ($idSidang) {
            $sidang = $this->sidangSaya($idSidang, true);
            $nilai = $sidang->nilai(true) ?? throw new BusinessException('Sidang ini belum memiliki nilai.');
            $nilai->hapus();
            $sidang->batalkanPenilaian();
            Notifikasi::kirim($sidang->idPenggunaMahasiswa(), 'Nilai sidang KP ditarik oleh Dosen Penguji untuk diperbaiki.', 'nilai');
        });
    }
}
