<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

class NilaiSidang
{
    private string $idNilai;
    private float $nilaiAngka = 0.0;
    private ?string $catatan = null;

    private string $idSidang;
    private string $idDosenPenguji;

    private function __construct(string $idNilai, string $idSidang, string $idPenguji)
    {
        $this->idNilai = $idNilai;
        $this->idSidang = $idSidang;
        $this->idDosenPenguji = $idPenguji;
    }

    private static function fromRow(array $r): self
    {
        $n = new self($r['id_nilai'], $r['id_sidang'], $r['id_dosen_penguji']);
        $n->isi((float) $r['nilai_angka'], $r['catatan']);
        return $n;
    }

    /** Nilai milik penguji pada sidang tertentu (objek baru bila belum ada). */
    public static function untuk(string $idSidang, string $idPenguji): self
    {
        $r = Database::one(
            'SELECT * FROM nilai_sidang WHERE id_sidang = ? AND id_dosen_penguji = ?',
            [$idSidang, $idPenguji]
        );
        return $r === null ? new self(new_id('NIL'), $idSidang, $idPenguji) : self::fromRow($r);
    }

    /** @return self[] */
    public static function daftarBySidang(string $idSidang): array
    {
        return array_map(
            self::fromRow(...),
            Database::all('SELECT * FROM nilai_sidang WHERE id_sidang = ?', [$idSidang])
        );
    }

    public function isi(float $nilaiAngka, ?string $catatan): void
    {
        $this->nilaiAngka = $nilaiAngka;
        $this->catatan = $catatan;
    }

    public function simpan(): void
    {
        $angka = number_format($this->nilaiAngka, 2, '.', '');
        if (Database::one('SELECT id_nilai FROM nilai_sidang WHERE id_nilai = ?', [$this->idNilai]) === null) {
            Database::run(
                'INSERT INTO nilai_sidang (id_nilai, id_sidang, id_dosen_penguji, nilai_angka, catatan) VALUES (?, ?, ?, ?, ?)',
                [$this->idNilai, $this->idSidang, $this->idDosenPenguji, $angka, $this->catatan]
            );
            return;
        }
        Database::run(
            'UPDATE nilai_sidang SET nilai_angka = ?, catatan = ? WHERE id_nilai = ?',
            [$angka, $this->catatan, $this->idNilai]
        );
    }

    public function getIdNilai(): string { return $this->idNilai; }
    public function getNilaiAngka(): float { return $this->nilaiAngka; }
    public function getCatatan(): ?string { return $this->catatan; }
    public function getIdDosenPenguji(): string { return $this->idDosenPenguji; }
}
