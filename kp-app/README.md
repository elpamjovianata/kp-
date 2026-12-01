# Aplikasi Web Kerja Praktik

PHP native (modular), MariaDB/MySQL lewat PDO. Disusun dari Use Case, Class Diagram,
Sequence Diagram, dan spesifikasi pada `spesifikasi_sq_class.pdf`.

## 1. Menjalankan secara lokal

Kebutuhan: PHP 8.1 atau lebih baru (ekstensi `pdo_mysql`, `mbstring`) dan
MariaDB 10.4+ atau MySQL 8.0.16+. XAMPP atau Laragon versi baru sudah memenuhi.

**Impor database** (menjalankan ulang akan mengosongkan lalu mengisi ulang data):

    mysql -u root -p < database/schema.sql

Atau lewat phpMyAdmin: tab **Import**, pilih `database/schema.sql`, jalankan.

**Konfigurasi.** Bawaan: host `127.0.0.1:3306`, database `kp_app`, user `root`, password kosong.
Ubah di `config/config.php` bila berbeda (atau set env `KP_DB_DSN`, `KP_DB_USER`, `KP_DB_PASS`).

**Jalankan** dengan salah satu cara:

- Server bawaan PHP, dari folder `kp-app`: `php -S localhost:8000 -t public`, buka <http://localhost:8000>.
- XAMPP/Laragon: salin folder `kp-app` ke `htdocs` / `www`, buka <http://localhost/kp-app/>.

Di server sungguhan, arahkan document root ke folder `public/`. Berkas `.htaccess` di
`app/`, `config/`, `database/` hanya berlaku pada Apache dengan `AllowOverride` aktif.

## 2. Akun uji

Password semua akun: **`password123`** (ganti sebelum dipakai di luar uji coba).

| Username | Peran | Kondisi data awal |
|---|---|---|
| `andi` | Mahasiswa | Belum mengajukan KP |
| `bunga` | Mahasiswa | Pengajuan menunggu Dosen PA |
| `gita` | Mahasiswa | Pengajuan ditolak |
| `citra` | Mahasiswa | Disetujui, 3 bimbingan selesai + 1 terjadwal |
| `dimas` | Mahasiswa | 4 bimbingan, sidang terdaftar (belum dinilai) |
| `eka` | Mahasiswa | Lulus (82,50), belum direkap |
| `fajar` | Mahasiswa | Tidak lulus (56,00), belum direkap |
| `dosenpa`, `dosenpa2` | Dosen PA | `dosenpa` memegang sebagian besar pengajuan |
| `pembimbing`, `pembimbing2` | Dosen Pembimbing | `pembimbing` membimbing Citra dan Dimas |
| `penguji`, `penguji2` | Dosen Penguji | `penguji` menguji semua sidang awal |
| `koordinator` | Koordinator | Rekap nilai |

## 3. Pemetaan diagram ke kode

### Struktur folder

    public/index.php      front controller: tabel rute, cek sesi, hak akses, CSRF, penanganan error
    public/assets/        CSS dan satu skrip konfirmasi
    app/core/             Database, Session, Auth, Csrf, Validator, View, exception, helper
    app/models/           class dari diagram + Pengguna dan Notifikasi
    app/controllers/      penghubung form dan model
    app/views/            tampilan HTML
    config/               konfigurasi
    database/schema.sql   DDL + data awal

### Use case

| Use case | Aktor | Rute (`?page=`) | Method model utama |
|---|---|---|---|
| Pengajuan KP, alur 1–4 | Mahasiswa | `pengajuan`, `pengajuan.simpan` | `Mahasiswa::ajukanKP` → `PengajuanKP::simpanPengajuan` |
| Pengajuan KP, alur 5–7 dan 6a | Dosen PA | `pengajuan.detail`, `pengajuan.putuskan` | `DosenPA::periksaPengajuan`, `setujuiPengajuan`, `tolakPengajuan` → `ubahStatus` |
| Pengajuan KP, 6b–6c | Mahasiswa | `pengajuan` (form terisi data lama) | `Mahasiswa::ajukanUlangKP` |
| Bimbingan, alur 1–2 | Mahasiswa | `bimbingan`, `bimbingan.simpan` | `Mahasiswa::ajukanBimbingan` |
| Bimbingan, alur 3–6 | Dosen Pembimbing | `bimbingan.konfirmasi`, `bimbingan.catat` | `lakukanBimbingan`, `catatBimbingan` → `simpanBimbingan` |
| Bimbingan, 7a–8 | Sistem | halaman Bimbingan | `Bimbingan::hitungJumlahBimbingan` |
| Sidang KP, alur 1–3 | Mahasiswa | `sidang`, `sidang.simpan` | `Mahasiswa::daftarSidang` → `SidangKP::daftarSidang` |
| Sidang KP, alur 4–7 | Dosen Penguji | `sidang.laksanakan`, `sidang.nilai` | `lakukanPenilaian` → `laksanakanSidang`, `inputNilai` |
| Sidang KP, 8a–8b | Sistem | – | `NilaiKP::tentukanKelulusan` |
| Nilai KP, 2a | Mahasiswa | `nilai` | `Mahasiswa::lihatNilai` |
| Nilai KP, alur 5–6 dan 6a | Koordinator | `nilai` (cari, filter, paginasi 10 baris) | `Koordinator::lihatNilai`, `nilaiBelumLengkap` |
| Nilai KP, alur 7–8 | Koordinator | `rekap`, `rekap.simpan` | `Koordinator::rekapNilai` → `buatRekap`, `simpanRekap` |

### Class diagram ke tabel

Semua atribut dan method pada diagram bertanda `+`, sehingga dibuat `public`. Nama method
sama persis. Atribut camelCase menjadi kolom snake_case. `int` → `INT`, `float` →
`DECIMAL(5,2)`, `date` → `DATE` (`DateTimeImmutable` di PHP), `string` → `VARCHAR`/`TEXT`.

| Class | Tabel | Kunci relasi |
|---|---|---|
| Mahasiswa, DosenPA, DosenPembimbing, DosenPenguji, Koordinator | `mahasiswa`, `dosen_pa`, `dosen_pembimbing`, `dosen_penguji`, `koordinator` | `id_pengguna` (unik) |
| PengajuanKP | `pengajuan_kp` | `id_mahasiswa`, `id_dosen_pa` (1—0..*) |
| Bimbingan | `bimbingan` | `id_mahasiswa`, `id_dosen_pembimbing` (1—0..*) |
| SidangKP | `sidang_kp` | `id_mahasiswa`, `id_dosen_penguji` (1—0..*) |
| NilaiKP | `nilai_kp` | `id_sidang` unik, `ON DELETE CASCADE` (komposisi) |
| RekapNilai | `rekap_nilai` | `id_koordinator`; `nilai_kp.id_rekap` `ON DELETE SET NULL` (agregasi) |

### Tambahan di luar diagram

Diagram tidak memuat hal berikut; sebutkan bila laporan Anda menuntut keselarasan ketat.

- Class/tabel `Pengguna` (akun, hash password, peran, status aktif) untuk login.
- Class/tabel `Notifikasi` untuk pesan "mengirim notifikasi" pada sequence diagram.
- Atribut kunci asing (`idMahasiswa`, `idDosenPA`, dst.) sebagai wujud asosiasi.
- Method pelengkap untuk ubah/hapus (CRUD), pencarian data, dan validasi.

### Sequence diagram

Pemetaan lifeline: *Sistem Web KP* = router → controller → model; *Database* = PDO.

**Login** (tidak ada pada PDF, mengikuti permintaan):
form `login` → `AuthController::login` (cek CSRF) → `Auth::attempt` →
`Pengguna::cariUsername` → `password_verify` → `session_regenerate_id(true)` → Beranda.
Gagal: pesan umum "Username atau password salah." (HTTP 422); 5 kali gagal, jeda 60 detik.

**Setiap permintaan:** sesi (batas diam 30 menit) → akun dibaca ulang → rute dikenal (404) →
metode HTTP (405) → sudah login (alihkan ke login) → peran sesuai (403) → CSRF untuk POST
(419) → kepemilikan data di model (404) → transaksi → pesan flash → redirect.

**Logout:** POST ber-CSRF → data sesi dikosongkan, cookie dihapus, sesi dihancurkan.

## 4. Aturan bisnis dan asumsi

Dari spesifikasi:

- Bimbingan hanya setelah pengajuan disetujui.
- Sidang hanya setelah minimal 4 bimbingan **berstatus Selesai**.
- Lulus bila nilai **lebih dari 56**; 56 atau kurang tidak lulus.
- Pengajuan yang ditolak harus diperbaiki dan diajukan ulang.

Keputusan tambahan (tidak diatur spesifikasi, silakan sesuaikan):

- Mahasiswa memilih sendiri Dosen PA, Pembimbing, dan Penguji dari daftar.
- Pengajuan, permintaan bimbingan, dan pendaftaran sidang hanya bisa diubah/dibatalkan sebelum diproses dosen.
- Catatan penolakan wajib, 10–1000 karakter.
- Tanggal usulan: hari ini sampai satu tahun ke depan.
- Hasil bimbingan dan pelaksanaan sidang baru bisa dicatat pada atau setelah tanggalnya.
- Yang tidak lulus boleh mendaftar sidang lagi; yang sudah lulus tidak.
- Nilai yang sudah direkap terkunci sampai rekapnya dihapus Koordinator.
- Rekap hanya mencakup nilai yang belum pernah direkap.
- Data pengguna (mahasiswa, dosen) diisi lewat database; tidak ada aktor admin pada use case.
- Satu akun memiliki satu peran.

## 5. Cara menguji alur utama

Impor ulang `schema.sql` agar mulai dari data awal. Urutan di bawah berkesinambungan.

| No | Langkah | Hasil yang diharapkan |
|---|---|---|
| 1 | Login `andi` dengan password salah | Pesan "Username atau password salah." |
| 2 | Login `andi`, Pengajuan KP, isi judul 3 karakter, kirim | Pesan validasi pada field, data tidak tersimpan |
| 3 | Isi dengan benar, pilih Dr. Ratna Dewi | Status Menunggu |
| 4 | Login `dosenpa`, periksa pengajuan Andi, Tolak dengan catatan | Status Ditolak |
| 5 | Login `andi`, perbaiki lalu Ajukan ulang | Pengajuan baru Menunggu; yang lama tetap di riwayat |
| 6 | Login `dosenpa`, Setujui | Status Disetujui |
| 7 | Login `citra`, buka Sidang KP | Ditolak sistem: baru 3 dari 4 bimbingan |
| 8 | Login `pembimbing`, buka bimbingan Citra "Terjadwal", simpan hasil | Jumlah selesai menjadi 4 |
| 9 | Login `citra`, daftar sidang (tanggal hari ini, Dr. Agus) | Status Terdaftar |
| 10 | Login `penguji`, buka sidang Citra, Tandai dilaksanakan, isi 56 | Tidak Lulus |
| 11 | Ubah nilai menjadi 56,01 | Lulus |
| 12 | Login `koordinator`, Nilai KP, filter Belum dinilai | Sidang Dimas tampil |
| 13 | Rekap Nilai, centang persetujuan, Simpan rekap | Rekap tersimpan; nilai terkunci bagi penguji |
| 14 | Hapus rekap | Nilai tetap ada dan bisa diubah lagi |
| 15 | Login `andi`, buka `index.php?page=rekap` | Halaman 403 |
| 16 | Klik Keluar, lalu buka `index.php?page=dashboard` | Diarahkan ke login |

Alur ajukan bimbingan: login `citra` (sebelum langkah 9), ajukan jadwal, lalu `pembimbing`
mengonfirmasi, kemudian mencatat hasil setelah tanggalnya tiba.

## 6. Batasan

- Jeda percobaan login disimpan di sesi, jadi bisa dilewati dengan sesi baru. Untuk produksi, catat percobaan di database atau batasi di web server.
- Belum ada ganti password dan pengelolaan akun.
- Font IBM Plex dimuat dari Google Fonts; tanpa internet dipakai font sistem.
- Gunakan HTTPS di server sungguhan agar cookie sesi bertanda `Secure`.
