<?php
declare(strict_types=1);

final class DosenPA
{
    public function __construct(public int $idDosenPA, public string $nama, public string $nip, public int $idPengguna)
    {
    }

    public static function cariPengguna(int $idPengguna): ?self
    {
        $r = Database::one('SELECT * FROM dosen_pa WHERE id_pengguna = ?', [$idPengguna]);
        return $r ? new self((int) $r['id_dosen_pa'], $r['nama'], $r['nip'], (int) $r['id_pengguna']) : null;
    }

    public static function pilihan(): array
    {
        return array_column(Database::all('SELECT id_dosen_pa, nama FROM dosen_pa ORDER BY nama'), 'nama', 'id_dosen_pa');
    }

    public static function idPenggunaDari(int $id): int
    {
        return (int) Database::value('SELECT id_pengguna FROM dosen_pa WHERE id_dosen_pa = ?', [$id]);
    }

    /** @return PengajuanKP[] */
    public function daftarPengajuan(?string $status = null): array
    {
        return PengajuanKP::untukDosenPA($this->idDosenPA, $status);
    }

    public function periksaPengajuan(int $idPengajuan, bool $kunci = false): PengajuanKP
    {
        $p = PengajuanKP::cari($idPengajuan, $kunci);
        if ($p === null || $p->idDosenPA !== $this->idDosenPA) {
            throw HttpException::notFound();
        }
        return $p;
    }

    public function setujuiPengajuan(int $idPengajuan): void
    {
        $this->putuskan($idPengajuan, PengajuanKP::DISETUJUI, null);
    }

    public function tolakPengajuan(int $idPengajuan, array $input): void
    {
        $v = new Validator($input);
        $catatan = $v->text('catatan', 'Catatan penolakan', 10, 1000);
        $v->check();
        $this->putuskan($idPengajuan, PengajuanKP::DITOLAK, $catatan);
    }

    private function putuskan(int $idPengajuan, string $status, ?string $catatan): void
    {
        Database::transaction(function () use ($idPengajuan, $status, $catatan) {
            $p = $this->periksaPengajuan($idPengajuan, true);
            $p->ubahStatus($status, $catatan);
            Notifikasi::kirim($p->idPenggunaMahasiswa(), "Pengajuan KP \"{$p->judulKP}\" " . mb_strtolower($status) . '.', 'pengajuan');
        });
    }
}
