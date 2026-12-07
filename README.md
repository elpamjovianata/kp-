# Sistem Informasi Kerja Praktik (KP)

Aplikasi web untuk mengelola proses **Kerja Praktik (KP)** mahasiswa, mulai dari pengajuan judul, bimbingan, pendaftaran sidang, penilaian, hingga rekapitulasi nilai akhir.

Aplikasi dikembangkan menggunakan **PHP Native dengan pendekatan MVC sederhana**, database MySQL/MariaDB, serta PDO dengan prepared statements.

## Teknologi yang Digunakan

- **Backend:** PHP Native (PHP 8.1+)
- **Database:** MySQL / MariaDB
- **Database Connection:** PDO
- **Frontend:** HTML, CSS, JavaScript
- **Arsitektur:** Modular PHP (Lightweight MVC)
- **Keamanan:** Password Hashing, CSRF Protection, Session Management

## Fitur Utama

### 1. Autentikasi dan Hak Akses
- Login berdasarkan peran pengguna.
- Terdapat tiga peran: Mahasiswa, Dosen, dan Koordinator.
- Pengelolaan sesi dan pembatasan akses berdasarkan peran.
- Fitur ubah dan reset password.

### 2. Pengelolaan Data Mahasiswa
- Koordinator mendaftarkan data mahasiswa.
- Akun mahasiswa dibuat secara otomatis berdasarkan NIM.
- Penentuan Dosen PA dan Dosen Pembimbing dilakukan oleh koordinator.

### 3. Pengajuan Kerja Praktik
- Mahasiswa mengajukan judul dan informasi KP.
- Dosen PA dapat menyetujui (ACC) atau menolak pengajuan.
- Penolakan wajib disertai catatan.
- Mahasiswa dapat mengajukan kembali setelah melakukan perbaikan.

### 4. Bimbingan KP
- Mahasiswa mengajukan bimbingan kepada dosen pembimbing.
- Dosen pembimbing mengonfirmasi dan mencatat hasil bimbingan.
- Hanya bimbingan dengan status **Selesai** yang dihitung.
- Minimal empat kali bimbingan selesai untuk mendaftar sidang.

### 5. Pendaftaran dan Pelaksanaan Sidang
- Mahasiswa mendaftar sidang setelah memenuhi persyaratan.
- Koordinator menentukan dosen penguji, tanggal, dan ruang sidang.
- Koordinator mengatur pelaksanaan sidang.

### 6. Penilaian Sidang
- Dosen PA, Dosen Pembimbing, dan Dosen Penguji menginput nilai.
- Rentang nilai adalah 0–100.
- Sistem menunggu hingga ketiga nilai dosen masuk.
- Mahasiswa mendapatkan informasi status pemrosesan nilai.

### 7. Rekapitulasi Nilai
- Koordinator menginput nilai praktik lapangan dari pihak eksternal.
- Sistem menghitung nilai akhir secara otomatis.
- Sistem menentukan status kelulusan.
- Koordinator dapat menyimpan atau membatalkan rekap.
- Data rekapitulasi dapat diunduh dalam format CSV.

## Alur Sistem

1. **Pendaftaran Mahasiswa** — Koordinator mendaftarkan mahasiswa sekaligus menentukan Dosen PA dan Dosen Pembimbing.
2. **Pengajuan KP** — Mahasiswa mengajukan KP untuk diperiksa oleh Dosen PA.
3. **Persetujuan Pengajuan** — Dosen PA menyetujui atau menolak pengajuan. Jika ditolak, mahasiswa dapat mengajukan kembali.
4. **Bimbingan KP** — Mahasiswa melakukan minimal empat kali bimbingan yang berstatus selesai.
5. **Pendaftaran Sidang** — Mahasiswa mendaftar sidang setelah memenuhi persyaratan.
6. **Penjadwalan Sidang** — Koordinator menentukan penguji, tanggal, dan ruang sidang.
7. **Penilaian Sidang** — Dosen PA, Dosen Pembimbing, dan Dosen Penguji memasukkan nilai masing-masing.
8. **Rekapitulasi** — Koordinator memasukkan nilai praktik lapangan dan menyimpan hasil perhitungan.
9. **Penentuan Kelulusan** — Sistem menetapkan status Lulus atau Tidak Lulus.

## Rumus Perhitungan Nilai

Nilai akhir dihitung menggunakan rumus berikut:

```text
Nilai Dosen = (Nilai PA + Nilai Pembimbing + Nilai Penguji) / 3

Nilai Akhir = (Nilai Dosen × 50%) + (Nilai Praktik Lapangan × 50%)
```

**Ketentuan kelulusan:**

| Nilai Akhir | Status |
|---|---|
| > 56 | Lulus |
| ≤ 56 | Tidak Lulus |

Bobot penilaian dapat disesuaikan melalui `config/config.php` apabila terdapat ketentuan resmi yang berbeda.

## Akun Demo

Berikut akun yang dapat digunakan untuk mencoba aplikasi.

| Peran | Username | Password |
|---|---|---|
| Koordinator | `koordinator` | `koordinator123` |
| Dosen PA | `198503122010012001` | Sama dengan username |
| Dosen Pembimbing | `198107242008011002` | Sama dengan username |
| Dosen Pembimbing | `199002152015022001` | Sama dengan username |
| Dosen Penguji | `197911302006041003` | Sama dengan username |
| Mahasiswa | `2025081001` | Sama dengan username |
| Mahasiswa | `2025081002` | Sama dengan username |
| Mahasiswa | `2025081003` | Sama dengan username |

**Keterangan akun mahasiswa:**
- `2025081001` — Belum mengajukan KP.
- `2025081002` — Siap mendaftar sidang (4 bimbingan selesai).
- `2025081003` — Sidang berlangsung (2 dari 3 nilai dosen sudah masuk).

> **Catatan:** Akun di atas merupakan akun demonstrasi. Ganti seluruh password sebelum aplikasi digunakan di lingkungan produksi.

## Instalasi dan Konfigurasi

### Persyaratan Sistem

Pastikan perangkat sudah memiliki:

- PHP 8.1 atau lebih baru.
- MySQL 8.0+ atau MariaDB 10.4+.
- Ekstensi PHP `pdo_mysql`.
- Ekstensi PHP `mbstring`.
- Web server seperti Apache (XAMPP/Laragon) atau PHP Development Server.

### 1. Clone Repository

```bash
git clone <URL-REPOSITORY>
```

Masuk ke direktori proyek:

```bash
cd kp-app
```

### 2. Buat Database

Buat database dengan mengimpor file SQL berikut secara berurutan:

1. `database/schema.sql`
2. `database/seed.sql`

Bisa melalui phpMyAdmin atau menggunakan terminal:

```bash
mysql -u root -p < database/schema.sql
mysql -u root -p < database/seed.sql
```

### 3. Konfigurasi Database

Buka file:

```text
config/config.php
```

Sesuaikan konfigurasi database:

```php
'host' => '127.0.0.1',
'name' => 'db_kp',
'user' => 'root',
'pass' => '',
```

Konfigurasi juga dapat menggunakan environment variables:

```text
KP_DB_HOST
KP_DB_NAME
KP_DB_USER
KP_DB_PASS
```

### 4. Jalankan Aplikasi

**Menggunakan XAMPP / Laragon**

Letakkan folder proyek di direktori `htdocs` atau `www`, kemudian akses:

```text
http://localhost/kp-app/public/
```

**Menggunakan PHP Development Server**

Jalankan perintah:

```bash
php -S localhost:8000 -t public
```

Kemudian buka:

```text
http://localhost:8000
```

## Struktur Direktori

```text
kp-app/
│
├── config/
│   └── config.php
│
├── database/
│   ├── schema.sql
│   └── seed.sql
│
├── public/
│   ├── assets/
│   │   └── app.css
│   └── index.php
│
└── src/
    ├── Core/
    │   ├── Database.php
    │   ├── Auth.php
    │   ├── Controller.php
    │   └── helpers.php
    │
    ├── Models/
    │   ├── Mahasiswa.php
    │   ├── Dosen.php
    │   ├── Koordinator.php
    │   ├── PengajuanKP.php
    │   ├── Bimbingan.php
    │   ├── Sidang.php
    │   ├── NilaiSidang.php
    │   └── RekapNilai.php
    │
    ├── Controllers/
    │
    └── Views/
```

## Keselarasan dengan Class Diagram

Implementasi aplikasi disesuaikan dengan class diagram dan kebutuhan sistem.

| Class Diagram | Implementasi |
|---|---|
| Mahasiswa | `Mahasiswa.php` |
| DosenPA | `Dosen.php` |
| DosenPembimbing | `Dosen.php` |
| DosenPenguji | `Dosen.php` |
| Koordinator | `Koordinator.php` |
| PengajuanKP | `PengajuanKP.php` |
| Bimbingan | `Bimbingan.php` |
| SidangKP | `Sidang.php` |
| NilaiKP | `NilaiSidang.php` |
| RekapNilai | `RekapNilai.php` |

**Penyesuaian implementasi:**
- Menggunakan tabel `pengguna` untuk autentikasi.
- Menggunakan tabel `notifikasi` untuk informasi kepada pengguna.
- NIM dan NIP digunakan sebagai identitas utama mahasiswa dan dosen.
- Dosen PA, Pembimbing, dan Penguji menggunakan satu tabel `dosen`, dengan penentuan peran berdasarkan relasi.
- Tabel `nilai_sidang` menyimpan tiga jenis nilai dosen untuk setiap sidang, dengan kombinasi sidang dan peran sebagai identitas unik.

## Keamanan Aplikasi

Aplikasi menerapkan beberapa mekanisme keamanan untuk melindungi data dan membatasi akses pengguna.

- **Prepared Statements:** Seluruh query database menggunakan PDO prepared statements untuk mengurangi risiko SQL Injection.
- **Password Hashing:** Password disimpan menggunakan `password_hash()`.
- **CSRF Protection:** Token CSRF diterapkan pada setiap aksi POST.
- **Session Security:** Menggunakan `session_regenerate_id()` setelah login.
- **Login Attempt Protection:** Akun dikunci selama 60 detik setelah lima kali gagal login.
- **Output Escaping:** Keluaran data di-escape untuk mengurangi risiko Cross-Site Scripting (XSS).
- **Role-Based Access Control:** Setiap aksi memeriksa hak akses berdasarkan peran pengguna.
- **Data Ownership Validation:** Pengguna hanya dapat mengakses data sesuai kepemilikannya.
- **POST Request Validation:** Seluruh aksi perubahan data hanya dapat dilakukan melalui metode POST.

## Pengembang

**Sistem Informasi Kerja Praktik (KP)**

Dikembangkan sebagai proyek implementasi mata kuliah terkait analisis dan perancangan sistem informasi, dengan mengacu pada Use Case Diagram, Class Diagram, Sequence Diagram, dan spesifikasi kebutuhan perangkat lunak (SRS).
