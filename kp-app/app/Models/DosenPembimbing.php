<?php
declare(strict_types=1);

final class DosenPembimbing
{
    public function __construct(public int $idDosenPembimbing, public string $nama, public string $nip, public int $idPengguna)
    {
    }

    public static function cariPengguna(int $idPengguna): ?self
    {
        $r = Database::one('SELECT * FROM dosen_pembimbing WHERE id_pengguna = ?', [$idPengguna]);
        return $r ? new self((int) $r['id_dosen_pembimbing'], $r['nama'], $r['nip'], (int) $r['id_pengguna']) : null;
    }

    public static function pilihan(): array
    {
        return array_column(Database::all('SELECT id_dosen_pembimbing, nama FROM dosen_pembimbing ORDER BY nama'), 'nama', 'id_dosen_pembimbing');
    }

    public static function idPenggunaDari(int $id): int
    {
        return (int) Database::value('SELECT id_pengguna FROM dosen_pembimbing WHERE id_dosen_pembimbing = ?', [$id]);
    }

    /** @return Bimbingan[] */
    public function daftarBimbingan(?string $status = null): array
    {
        return Bimbingan::untukDosen($this->idDosenPembimbing, $status);
    }

    public function bimbinganSaya(int $idBimbingan, bool $kunci = false): Bimbingan
    {
        $b = Bimbingan::cari($idBimbingan, $kunci);
        if ($b === null || $b->idDosenPembimbing !== $this->idDosenPembimbing) {
            throw HttpException::notFound();
        }
        return $b;
    }

    /** Mengonfirmasi jadwal bimbingan (tanggal boleh disesuaikan). */
    public function lakukanBimbingan(int $idBimbingan, array $input): void
    {
        $v = new Validator($input);
        $tanggal = $v->futureDate('tanggalBimbingan', 'Tanggal bimbingan');
        $v->check();

        Database::transaction(function () use ($idBimbingan, $tanggal) {
            $b = $this->bimbinganSaya($idBimbingan, true);
            if ($b->status !== Bimbingan::DIAJUKAN) {
                throw new BusinessException('Permintaan ini sudah dikonfirmasi.');
            }
            $b->tanggalBimbingan = $tanggal;
            $b->status = Bimbingan::TERJADWAL;
            $b->simpanBimbingan();
            Notifikasi::kirim($b->idPenggunaMahasiswa(), 'Bimbingan dikonfirmasi untuk ' . tgl($tanggal) . '.', 'bimbingan');
        });
    }

    /** Mencatat (atau memperbaiki) hasil bimbingan; mengembalikan jumlah bimbingan selesai. */
    public function catatBimbingan(int $idBimbingan, array $input): int
    {
        $v = new Validator($input);
        $hasil = $v->text('hasilBimbingan', 'Hasil bimbingan', 10, 2000);
        $v->check();

        return Database::transaction(function () use ($idBimbingan, $hasil) {
            $b = $this->bimbinganSaya($idBimbingan, true);
            if ($b->status === Bimbingan::DIAJUKAN) {
                throw new BusinessException('Konfirmasi jadwal terlebih dahulu sebelum mencatat hasil.');
            }
            if ($b->tanggalBimbingan > new DateTimeImmutable('today')) {
                throw new BusinessException('Hasil baru dapat dicatat pada atau setelah tanggal bimbingan.');
            }
            $baru = $b->status !== Bimbingan::SELESAI;
            $b->hasilBimbingan = $hasil;
            $b->status = Bimbingan::SELESAI;
            $b->simpanBimbingan();
            $jumlah = $b->hitungJumlahBimbingan();
            $info = $jumlah >= Bimbingan::MINIMAL ? 'Anda memenuhi syarat sidang KP.' : 'Belum memenuhi syarat sidang KP.';
            $awal = $baru ? 'Hasil bimbingan dicatat' : 'Hasil bimbingan diperbarui';
            Notifikasi::kirim($b->idPenggunaMahasiswa(), "$awal. Selesai: $jumlah kali. $info", 'bimbingan');
            return $jumlah;
        });
    }
}
