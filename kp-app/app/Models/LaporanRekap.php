<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use App\Core\Paginator;
use App\Core\Validator;
use DateTimeImmutable;

class LaporanRekap
{
    private string $idLaporan;
    private string $periode;
    private DateTimeImmutable $tanggalCetak;

    private string $idKoordinator;
    /** @var array<int,array{kp:KerjaPraktik,sidang:?SidangKP}> */
    private array $baris = [];

    private function __construct(string $id, string $idKoordinator, string $periode, DateTimeImmutable $tanggal)
    {
        $this->idLaporan = $id;
        $this->idKoordinator = $idKoordinator;
        $this->periode = $periode;
        $this->tanggalCetak = $tanggal;
    }

    public static function baru(string $idKoordinator, string $periode): self
    {
        if (!preg_match('/^20\d{2}(-(0[1-9]|1[0-2]))?$/', $periode)) {
            (new Validator())->fail('periode', 'Periode harus berformat TTTT atau TTTT-BB, contoh 2026 atau 2026-09.')->check();
        }
        return new self(new_id('LAP'), $idKoordinator, $periode, today());
    }

    private static function fromRow(array $r): self
    {
        return new self($r['id_laporan'], $r['id_koordinator'], $r['periode'], new DateTimeImmutable($r['tanggal_cetak']));
    }

    public static function cari(string $id, string $idKoordinator): ?self
    {
        $r = Database::one('SELECT * FROM laporan_rekap WHERE id_laporan = ? AND id_koordinator = ?', [$id, $idKoordinator]);
        return $r === null ? null : self::fromRow($r);
    }

    /** @return array{0:self[],1:Paginator} */
    public static function daftar(string $idKoordinator, int $halaman): array
    {
        $pager = new Paginator(
            (int) Database::value('SELECT COUNT(*) FROM laporan_rekap WHERE id_koordinator = ?', [$idKoordinator]),
            $halaman
        );
        $rows = Database::all(
            'SELECT * FROM laporan_rekap WHERE id_koordinator = ? ORDER BY tanggal_cetak DESC, periode DESC, id_laporan LIMIT ? OFFSET ?',
            [$idKoordinator, $pager->perPage, $pager->offset()]
        );
        return [array_map(self::fromRow(...), $rows), $pager];
    }

    /** Mengambil data KP pada periode lalu mengolahnya. Isi selalu mencerminkan data terkini. */
    public function generate(): void
    {
        $this->baris = array_map(
            static fn (KerjaPraktik $kp): array => ['kp' => $kp, 'sidang' => SidangKP::cariByKP($kp->getIdKP())],
            KerjaPraktik::daftarPeriode($this->periode)
        );
    }

    public function simpan(): void
    {
        Database::run(
            'INSERT INTO laporan_rekap (id_laporan, id_koordinator, periode, tanggal_cetak) VALUES (?, ?, ?, ?)',
            [$this->idLaporan, $this->idKoordinator, $this->periode, $this->tanggalCetak->format('Y-m-d')]
        );
    }

    public function hapus(): void
    {
        Database::run('DELETE FROM laporan_rekap WHERE id_laporan = ?', [$this->idLaporan]);
    }

    /** @return array<string,int|float|null> */
    public function ringkasan(): array
    {
        $r = ['Total pengajuan' => count($this->baris), 'Judul disetujui' => 0, 'Menunggu' => 0,
              'Ditolak' => 0, 'Lulus' => 0, 'Tidak lulus' => 0];
        foreach ($this->baris as ['kp' => $kp, 'sidang' => $sidang]) {
            $r[['DISETUJUI' => 'Judul disetujui', 'MENUNGGU' => 'Menunggu', 'DITOLAK' => 'Ditolak'][$kp->getStatusJudul()]]++;
            if ($sidang?->getStatusKelulusan() === 'LULUS') {
                $r['Lulus']++;
            } elseif ($sidang?->getStatusKelulusan() === 'TIDAK LULUS') {
                $r['Tidak lulus']++;
            }
        }
        return $r;
    }

    /** Mengirim laporan sebagai file CSV. */
    public function ekspor(): void
    {
        $this->generate();
        header('Content-Type: text/csv; charset=UTF-8');
        header('Content-Disposition: attachment; filename="rekap-kp-' . $this->periode . '.csv"');
        $out = fopen('php://output', 'w');
        fwrite($out, "\xEF\xBB\xBF");
        $tulis = static function (array $kolom) use ($out): void {
            // Cegah formula injection saat file dibuka di spreadsheet.
            $aman = array_map(
                static fn ($v) => preg_match('/^[=+\-@\t\r]/', (string) $v) ? "'" . $v : (string) $v,
                $kolom
            );
            fputcsv($out, $aman, ',', '"', '');
        };
        $tulis(['NIM', 'Nama', 'Prodi', 'Judul', 'Instansi', 'Pembimbing', 'Tanggal Pengajuan', 'Status Judul',
                'Bimbingan ACC', 'Status Sidang', 'Tanggal Sidang', 'Nilai Akhir', 'Kelulusan']);
        foreach ($this->baris as ['kp' => $kp, 'sidang' => $s]) {
            $tulis([
                $kp->getNim(), $kp->getNamaMahasiswa(), $kp->getProdi(), $kp->getJudul(), $kp->getInstansi(),
                $kp->getNamaDosenPembimbing(), $kp->getTanggalPengajuan()->format('Y-m-d'), $kp->getStatusJudul(),
                $kp->getJumlahBimbinganAcc(), $s?->getStatusSidang() ?? '-', $s?->getTanggal()?->format('Y-m-d') ?? '-',
                $s?->getNilaiAkhir() === null ? '-' : number_format($s->getNilaiAkhir(), 2, '.', ''),
                $s?->getStatusKelulusan() ?? '-',
            ]);
        }
        fclose($out);
    }

    public function getIdLaporan(): string { return $this->idLaporan; }
    public function getPeriode(): string { return $this->periode; }
    public function getTanggalCetak(): DateTimeImmutable { return $this->tanggalCetak; }
    public function getBaris(): array { return $this->baris; }
}
