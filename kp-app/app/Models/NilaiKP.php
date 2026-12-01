<?php
declare(strict_types=1);

final class NilaiKP
{
    public const BATAS_LULUS = 56.0;
    public const LULUS = 'Lulus';
    public const TIDAK_LULUS = 'Tidak Lulus';

    public ?int $idNilai = null;
    public float $nilai;
    public string $statusKelulusan;
    public DateTimeImmutable $tanggalInput;
    public int $idSidang;
    public ?int $idRekap = null;

    public static function untukSidang(int $idSidang): self
    {
        $n = new self();
        $n->idSidang = $idSidang;
        return $n;
    }

    public static function dari(array $r): self
    {
        $n = self::untukSidang((int) $r['id_sidang']);
        $n->idNilai = (int) $r['id_nilai'];
        $n->idRekap = $r['id_rekap'] === null ? null : (int) $r['id_rekap'];
        $n->nilai = (float) $r['nilai'];
        $n->statusKelulusan = $r['status_kelulusan'];
        $n->tanggalInput = new DateTimeImmutable($r['tanggal_input']);
        return $n;
    }

    public static function cariSidang(int $idSidang): ?self
    {
        $r = Database::one('SELECT * FROM nilai_kp WHERE id_sidang = ? FOR UPDATE', [$idSidang]);
        return $r ? self::dari($r) : null;
    }

    public function inputNilai(float $nilai): void
    {
        $this->pastikanBelumDirekap();
        if ($nilai < 0 || $nilai > 100) {
            throw new BusinessException('Nilai harus berada pada rentang 0–100.');
        }
        $this->nilai = round($nilai, 2);
        $this->statusKelulusan = $this->tentukanKelulusan();
        $this->tanggalInput = new DateTimeImmutable('today');
        $data = [number_format($this->nilai, 2, '.', ''), $this->statusKelulusan, $this->tanggalInput->format('Y-m-d')];

        if ($this->idNilai === null) {
            Database::run(
                'INSERT INTO nilai_kp (nilai, status_kelulusan, tanggal_input, id_sidang) VALUES (?, ?, ?, ?)',
                [...$data, $this->idSidang]
            );
            $this->idNilai = Database::lastId();
            return;
        }
        Database::run(
            'UPDATE nilai_kp SET nilai = ?, status_kelulusan = ?, tanggal_input = ? WHERE id_nilai = ?',
            [...$data, $this->idNilai]
        );
    }

    /** Aturan: lulus bila nilai lebih dari 56; 56 atau kurang tidak lulus. */
    public function tentukanKelulusan(): string
    {
        return $this->nilai > self::BATAS_LULUS ? self::LULUS : self::TIDAK_LULUS;
    }

    public function hapus(): void
    {
        $this->pastikanBelumDirekap();
        Database::run('DELETE FROM nilai_kp WHERE id_nilai = ?', [$this->idNilai]);
    }

    private function pastikanBelumDirekap(): void
    {
        if ($this->idRekap !== null) {
            throw new BusinessException('Nilai sudah masuk rekap dan terkunci. Koordinator harus menghapus rekap tersebut lebih dahulu.');
        }
    }
}
