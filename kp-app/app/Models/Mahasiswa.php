<?php
declare(strict_types=1);

final class Mahasiswa
{
    public function __construct(
        public int $idMahasiswa,
        public string $nim,
        public string $nama,
        public string $programStudi,
        public int $idPengguna,
    ) {
    }

    public static function cariPengguna(int $idPengguna): ?self
    {
        $r = Database::one('SELECT * FROM mahasiswa WHERE id_pengguna = ?', [$idPengguna]);
        return $r ? new self((int) $r['id_mahasiswa'], $r['nim'], $r['nama'], $r['program_studi'], (int) $r['id_pengguna']) : null;
    }

    /** Mengunci baris mahasiswa agar dua request bersamaan tidak membuat data ganda. */
    private function kunci(): void
    {
        Database::one('SELECT id_mahasiswa FROM mahasiswa WHERE id_mahasiswa = ? FOR UPDATE', [$this->idMahasiswa]);
    }

    // ---------- Pengajuan KP ----------

    public function ajukanKP(array $input): PengajuanKP
    {
        return Database::transaction(function () use ($input) {
            $this->kunci();
            if ($this->lihatStatusPengajuan() !== []) {
                throw new BusinessException('Anda sudah memiliki pengajuan KP. Pengajuan baru hanya lewat "ajukan ulang" setelah ditolak.');
            }
            return $this->buatPengajuan($input, 'Pengajuan KP baru');
        });
    }

    public function ajukanUlangKP(array $input): PengajuanKP
    {
        return Database::transaction(function () use ($input) {
            $this->kunci();
            $terakhir = $this->lihatStatusPengajuan()[0] ?? null;
            if ($terakhir === null || $terakhir->status !== PengajuanKP::DITOLAK) {
                throw new BusinessException('Ajukan ulang hanya tersedia bila pengajuan terakhir ditolak.');
            }
            return $this->buatPengajuan($input, 'Pengajuan ulang KP');
        });
    }

    private function buatPengajuan(array $input, string $jenis): PengajuanKP
    {
        $pengajuan = PengajuanKP::dariInput($input, $this->idMahasiswa);
        $pengajuan->simpanPengajuan();
        Notifikasi::kirim(
            DosenPA::idPenggunaDari($pengajuan->idDosenPA),
            "$jenis dari {$this->nama} ({$this->nim}) menunggu pemeriksaan.",
            'pengajuan'
        );
        return $pengajuan;
    }

    public function ubahPengajuan(int $idPengajuan, array $input): void
    {
        Database::transaction(function () use ($idPengajuan, $input) {
            $this->kunci();
            $lama = $this->pengajuanMenunggu($idPengajuan);
            $baru = PengajuanKP::dariInput($input, $this->idMahasiswa);
            $baru->idPengajuan = $lama->idPengajuan;
            $baru->tanggalPengajuan = $lama->tanggalPengajuan;
            $baru->simpanPengajuan();
            if ($baru->idDosenPA !== $lama->idDosenPA) {
                Notifikasi::kirim(DosenPA::idPenggunaDari($baru->idDosenPA), "Pengajuan KP dari {$this->nama} menunggu pemeriksaan.", 'pengajuan');
            }
        });
    }

    public function batalkanPengajuan(int $idPengajuan): void
    {
        Database::transaction(function () use ($idPengajuan) {
            $this->kunci();
            $this->pengajuanMenunggu($idPengajuan)->hapus();
        });
    }

    public function pengajuanMenunggu(int $idPengajuan): PengajuanKP
    {
        $p = PengajuanKP::cari($idPengajuan, true);
        if ($p === null || $p->idMahasiswa !== $this->idMahasiswa) {
            throw HttpException::notFound();
        }
        if ($p->status !== PengajuanKP::MENUNGGU) {
            throw new BusinessException('Pengajuan yang sudah diperiksa tidak dapat diubah atau dibatalkan.');
        }
        return $p;
    }

    /** @return PengajuanKP[] terbaru lebih dahulu */
    public function lihatStatusPengajuan(): array
    {
        return PengajuanKP::milikMahasiswa($this->idMahasiswa);
    }

    public function kpDisetujui(): bool
    {
        foreach ($this->lihatStatusPengajuan() as $p) {
            if ($p->status === PengajuanKP::DISETUJUI) {
                return true;
            }
        }
        return false;
    }

    // ---------- Bimbingan ----------

    public function ajukanBimbingan(array $input): void
    {
        Database::transaction(function () use ($input) {
            $this->kunci();
            $this->pastikanBolehBimbingan();
            $b = Bimbingan::dariInput($input, $this->idMahasiswa);
            $b->simpanBimbingan();
            Notifikasi::kirim(
                DosenPembimbing::idPenggunaDari($b->idDosenPembimbing),
                "Permintaan bimbingan dari {$this->nama} untuk " . tgl($b->tanggalBimbingan) . '.',
                'bimbingan'
            );
        });
    }

    public function pastikanBolehBimbingan(): void
    {
        if (!$this->kpDisetujui()) {
            throw new BusinessException('Bimbingan baru dapat diajukan setelah pengajuan KP disetujui Dosen PA.');
        }
        if ($this->sudahLulus()) {
            throw new BusinessException('Anda sudah lulus sidang KP; bimbingan baru tidak diperlukan.');
        }
    }

    public function ubahBimbingan(int $idBimbingan, array $input): void
    {
        Database::transaction(function () use ($idBimbingan, $input) {
            $lama = $this->bimbinganDiajukan($idBimbingan);
            $baru = Bimbingan::dariInput($input, $this->idMahasiswa);
            $baru->idBimbingan = $lama->idBimbingan;
            $baru->simpanBimbingan();
            if ($baru->idDosenPembimbing !== $lama->idDosenPembimbing) {
                Notifikasi::kirim(DosenPembimbing::idPenggunaDari($baru->idDosenPembimbing), "Permintaan bimbingan dari {$this->nama}.", 'bimbingan');
            }
        });
    }

    public function batalkanBimbingan(int $idBimbingan): void
    {
        Database::transaction(fn () => $this->bimbinganDiajukan($idBimbingan)->hapus());
    }

    public function bimbinganDiajukan(int $idBimbingan): Bimbingan
    {
        $b = Bimbingan::cari($idBimbingan, true);
        if ($b === null || $b->idMahasiswa !== $this->idMahasiswa) {
            throw HttpException::notFound();
        }
        if ($b->status !== Bimbingan::DIAJUKAN) {
            throw new BusinessException('Bimbingan yang sudah dikonfirmasi tidak dapat diubah atau dibatalkan.');
        }
        return $b;
    }

    /** @return Bimbingan[] */
    public function lihatRiwayatBimbingan(): array
    {
        return Bimbingan::milikMahasiswa($this->idMahasiswa);
    }

    public function jumlahBimbingan(): int
    {
        return Bimbingan::untuk($this->idMahasiswa)->hitungJumlahBimbingan();
    }

    // ---------- Sidang dan nilai ----------

    public function daftarSidang(array $input): void
    {
        Database::transaction(function () use ($input) {
            $this->kunci();
            $this->pastikanBolehDaftarSidang();
            $sidang = SidangKP::dariInput($input, $this->idMahasiswa);
            $sidang->daftarSidang();
            Notifikasi::kirim(
                DosenPenguji::idPenggunaDari($sidang->idDosenPenguji),
                "{$this->nama} ({$this->nim}) mendaftar sidang KP pada " . tgl($sidang->tanggalSidang) . '.',
                'sidang'
            );
        });
    }

    public function pastikanBolehDaftarSidang(): void
    {
        if (!$this->kpDisetujui()) {
            throw new BusinessException('Pengajuan KP Anda belum disetujui Dosen PA.');
        }
        $jumlah = $this->jumlahBimbingan();
        if ($jumlah < Bimbingan::MINIMAL) {
            throw new BusinessException("Belum memenuhi syarat sidang KP: baru $jumlah dari " . Bimbingan::MINIMAL . ' bimbingan selesai.');
        }
        foreach (SidangKP::milikMahasiswa($this->idMahasiswa) as $s) {
            if ($s->statusSidang !== SidangKP::DINILAI) {
                throw new BusinessException('Anda masih memiliki pendaftaran sidang yang sedang berjalan.');
            }
            if ($s->nilai()?->statusKelulusan === NilaiKP::LULUS) {
                throw new BusinessException('Anda sudah dinyatakan lulus sidang KP.');
            }
        }
    }

    public function sudahLulus(): bool
    {
        foreach ($this->lihatNilai() as $s) {
            if ($s->nilai()?->statusKelulusan === NilaiKP::LULUS) {
                return true;
            }
        }
        return false;
    }

    public function ubahSidang(int $idSidang, array $input): void
    {
        Database::transaction(function () use ($idSidang, $input) {
            $lama = $this->sidangTerdaftar($idSidang);
            $baru = SidangKP::dariInput($input, $this->idMahasiswa);
            $baru->idSidang = $lama->idSidang;
            $baru->daftarSidang();
            Notifikasi::kirim(
                DosenPenguji::idPenggunaDari($baru->idDosenPenguji),
                "Jadwal sidang {$this->nama} diperbarui: " . tgl($baru->tanggalSidang) . '.',
                'sidang'
            );
        });
    }

    public function batalkanSidang(int $idSidang): void
    {
        Database::transaction(fn () => $this->sidangTerdaftar($idSidang)->hapus());
    }

    public function sidangTerdaftar(int $idSidang): SidangKP
    {
        $s = SidangKP::cari($idSidang, true);
        if ($s === null || $s->idMahasiswa !== $this->idMahasiswa) {
            throw HttpException::notFound();
        }
        if ($s->statusSidang !== SidangKP::TERDAFTAR) {
            throw new BusinessException('Sidang yang sudah dilaksanakan tidak dapat diubah atau dibatalkan.');
        }
        return $s;
    }

    /** Sidang milik mahasiswa; nilainya tersedia lewat $sidang->nilai(). @return SidangKP[] */
    public function lihatNilai(): array
    {
        return SidangKP::milikMahasiswa($this->idMahasiswa);
    }
}
