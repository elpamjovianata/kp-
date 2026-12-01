<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\BusinessException;
use App\Core\Database;
use App\Core\ValidationException;
use DateTimeImmutable;

class Proposal
{
    private string $idProposal;
    private string $fileProposal;
    private DateTimeImmutable $tanggalUpload;
    private int $versi;

    private string $idKP;
    private ?string $berkasSementara = null;

    private function __construct(string $id, string $idKP, string $file, DateTimeImmutable $tanggal, int $versi)
    {
        $this->idProposal = $id;
        $this->idKP = $idKP;
        $this->fileProposal = $file;
        $this->tanggalUpload = $tanggal;
        $this->versi = $versi;
    }

    public static function cariByKP(string $idKP): ?self
    {
        $r = Database::one('SELECT * FROM proposal WHERE id_kp = ?', [$idKP]);
        return $r === null ? null : new self(
            $r['id_proposal'], $r['id_kp'], $r['file_proposal'],
            new DateTimeImmutable($r['tanggal_upload']), (int) $r['versi']
        );
    }

    /** Validasi file: wajib diunggah, PDF asli, dan tidak melebihi batas ukuran. */
    public static function validasiBerkas(array $file): string
    {
        $maks = (int) config('upload_max_bytes');
        $batas = number_format($maks / 1048576, 0) . ' MB';
        $error = $file['error'] ?? UPLOAD_ERR_NO_FILE;
        $pesan = null;
        if (!is_int($error) || $error === UPLOAD_ERR_NO_FILE) {
            $pesan = 'File tidak valid: pilih file proposal terlebih dahulu.';
        } elseif ($error === UPLOAD_ERR_INI_SIZE || $error === UPLOAD_ERR_FORM_SIZE) {
            $pesan = "File tidak valid: ukuran melebihi $batas.";
        } elseif ($error !== UPLOAD_ERR_OK || !is_uploaded_file($file['tmp_name'])) {
            $pesan = 'File tidak valid: unggahan gagal, silakan coba lagi.';
        } elseif (filesize($file['tmp_name']) > $maks) {
            $pesan = "File tidak valid: ukuran melebihi $batas.";
        } elseif (strtolower(pathinfo((string) $file['name'], PATHINFO_EXTENSION)) !== 'pdf'
            || (new \finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']) !== 'application/pdf'
            || file_get_contents($file['tmp_name'], false, null, 0, 5) !== '%PDF-') {
            $pesan = 'File tidak valid: hanya dokumen PDF yang diterima.';
        }
        if ($pesan !== null) {
            throw new ValidationException(['file_proposal' => $pesan]);
        }
        return $file['tmp_name'];
    }

    public static function unggahUntuk(string $idKP, array $file): self
    {
        $tmp = self::validasiBerkas($file);
        $lama = self::cariByKP($idKP);
        $proposal = new self(
            $lama?->idProposal ?? new_id('PRP'), $idKP,
            bin2hex(random_bytes(16)) . '.pdf', today(), 1
        );
        $proposal->berkasSementara = $tmp;
        $proposal->unggah();
        return $proposal;
    }

    /** Memindahkan file, menyimpan data (versi naik bila unggah ulang), lalu menghapus file lama. */
    public function unggah(): void
    {
        if ($this->berkasSementara === null) {
            throw new \LogicException('Tidak ada berkas untuk diunggah.');
        }
        $tujuan = self::path($this->fileProposal);
        if (!move_uploaded_file($this->berkasSementara, $tujuan)) {
            throw new BusinessException('File gagal disimpan di server. Periksa izin folder storage/proposals.');
        }
        try {
            $fileLama = Database::transaction(function (): ?string {
                Database::lock('kerja_praktik', 'id_kp', $this->idKP);
                self::pastikanBisaDiubah($this->idKP);
                $lama = self::cariByKP($this->idKP);
                if ($lama === null) {
                    Database::run(
                        'INSERT INTO proposal (id_proposal, id_kp, file_proposal, tanggal_upload, versi) VALUES (?, ?, ?, ?, ?)',
                        [$this->idProposal, $this->idKP, $this->fileProposal, $this->tanggalUpload->format('Y-m-d'), 1]
                    );
                    return null;
                }
                $this->idProposal = $lama->idProposal;
                $this->versi = $lama->versi + 1;
                Database::run(
                    'UPDATE proposal SET file_proposal = ?, tanggal_upload = ?, versi = ? WHERE id_proposal = ?',
                    [$this->fileProposal, $this->tanggalUpload->format('Y-m-d'), $this->versi, $this->idProposal]
                );
                return $lama->fileProposal;
            });
        } catch (\Throwable $error) {
            @unlink($tujuan);
            throw $error;
        }
        $this->berkasSementara = null;
        if ($fileLama !== null) {
            @unlink(self::path($fileLama));
        }
    }

    public function hapus(): void
    {
        Database::transaction(function (): void {
            Database::lock('kerja_praktik', 'id_kp', $this->idKP);
            self::pastikanBisaDiubah($this->idKP);
            Database::run('DELETE FROM proposal WHERE id_proposal = ?', [$this->idProposal]);
        });
        @unlink(self::path($this->fileProposal));
    }

    public static function pastikanBisaDiubah(string $idKP): void
    {
        if (KerjaPraktik::cari($idKP)?->getStatusJudul() !== 'DISETUJUI') {
            throw new BusinessException('Proposal dapat diunggah setelah judul disetujui Dosen PA.');
        }
        if (SidangKP::cariByKP($idKP) !== null) {
            throw new BusinessException('Proposal terkunci karena sidang sudah diajukan.');
        }
    }

    public static function path(string $namaFile): string
    {
        return config('upload_dir') . '/' . basename($namaFile);
    }

    public function getIdProposal(): string { return $this->idProposal; }
    public function getIdKP(): string { return $this->idKP; }
    public function getFileProposal(): string { return $this->fileProposal; }
    public function getTanggalUpload(): DateTimeImmutable { return $this->tanggalUpload; }
    public function getVersi(): int { return $this->versi; }
}
