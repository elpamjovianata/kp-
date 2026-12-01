# 🎓 Sistem Informasi Kerja Praktik (KP)

Aplikasi Web Kerja Praktik (KP) merupakan sistem informasi berbasis web yang dirancang untuk mengelola seluruh proses Kerja Praktik mahasiswa, mulai dari pengajuan judul, persetujuan Dosen PA, bimbingan, pendaftaran sidang, penilaian, hingga rekapitulasi nilai oleh Koordinator.

Aplikasi ini dikembangkan menggunakan **PHP Native dengan struktur modular**, serta **MySQL/MariaDB** sebagai sistem manajemen basis data. Perancangan sistem mengacu pada Use Case Diagram, Class Diagram, Sequence Diagram, dan dokumen spesifikasi `spesifikasi_sq_class.pdf`.

---

## 📌 Daftar Isi

1. [Fitur Aplikasi](#-fitur-aplikasi)
2. [Teknologi yang Digunakan](#-teknologi-yang-digunakan)
3. [Persyaratan Sistem](#-persyaratan-sistem)
4. [Struktur Folder](#-struktur-folder)
5. [Instalasi dan Konfigurasi](#-instalasi-dan-konfigurasi)
6. [Akun Pengujian](#-akun-pengujian)
7. [Arsitektur dan Pemetaan Diagram](#-arsitektur-dan-pemetaan-diagram)
8. [Aturan Bisnis](#-aturan-bisnis)
9. [Skenario Pengujian](#-skenario-pengujian)
10. [Keamanan Sistem](#-keamanan-sistem)
11. [Batasan Aplikasi](#-batasan-aplikasi)

---

## ✨ Fitur Aplikasi

Aplikasi memiliki beberapa fitur utama berdasarkan hak akses masing-masing pengguna.

| Fitur | Deskripsi |
|---|---|
| 🔐 Login & Logout | Autentikasi pengguna berdasarkan username dan password. |
| 📝 Pengajuan KP | Mahasiswa mengajukan judul Kerja Praktik kepada Dosen PA. |
| ✅ Persetujuan KP | Dosen PA dapat menyetujui atau menolak pengajuan. |
| 🔄 Pengajuan Ulang | Mahasiswa dapat memperbaiki dan mengajukan ulang judul yang ditolak. |
| 📅 Bimbingan KP | Mahasiswa mengajukan jadwal dan Dosen Pembimbing mencatat hasil bimbingan. |
| 🎓 Pendaftaran Sidang | Mahasiswa mendaftar sidang setelah memenuhi persyaratan bimbingan. |
| 📊 Penilaian Sidang | Dosen Penguji melaksanakan sidang dan memasukkan nilai. |
| 🏆 Status Kelulusan | Sistem menentukan status kelulusan berdasarkan nilai sidang. |
| 📑 Rekapitulasi Nilai | Koordinator melihat, memfilter, dan merekap nilai mahasiswa. |

### 👥 Hak Akses Pengguna

- **Mahasiswa:** Mengajukan KP, mengelola jadwal bimbingan, mendaftar sidang, dan melihat hasil penilaian.
- **Dosen PA:** Memeriksa, menyetujui, dan menolak pengajuan KP.
- **Dosen Pembimbing:** Mengonfirmasi jadwal dan mencatat hasil bimbingan.
- **Dosen Penguji:** Melaksanakan sidang dan memberikan penilaian.
- **Koordinator:** Melihat data nilai dan melakukan rekapitulasi nilai KP.

---

## 🛠 Teknologi yang Digunakan

| Teknologi | Kegunaan |
|---|---|
| PHP 8.1+ | Backend aplikasi |
| MySQL / MariaDB | Database |
| PDO | Koneksi dan pengelolaan database |
| HTML5 | Struktur halaman |
| CSS3 | Tampilan antarmuka |
| JavaScript | Interaksi halaman |
| IBM Plex | Tipografi antarmuka |

---

## 💻 Persyaratan Sistem

Sebelum menjalankan aplikasi, pastikan perangkat telah memenuhi kebutuhan berikut:

- PHP versi 8.1 atau lebih baru.
- Ekstensi PHP `pdo_mysql` dan `mbstring`.
- MariaDB versi 10.4+ atau MySQL versi 8.0.16+.
- Web server Apache atau PHP Built-in Server.
- Browser modern seperti Google Chrome, Microsoft Edge, atau Firefox.

**Rekomendasi:** XAMPP atau Laragon versi terbaru.

---

## 📁 Struktur Folder

```text
kp-app/
│
├── app/
│   ├── core/
│   │   ├── Database.php
│   │   ├── Session.php
│   │   ├── Auth.php
│   │   ├── Csrf.php
│   │   ├── Validator.php
│   │   └── View.php
│   │
│   ├── models/
│   │   ├── Pengguna.php
│   │   ├── Mahasiswa.php
│   │   ├── DosenPA.php
│   │   ├── DosenPembimbing.php
│   │   ├── DosenPenguji.php
│   │   ├── Koordinator.php
│   │   ├── PengajuanKP.php
│   │   ├── Bimbingan.php
│   │   ├── SidangKP.php
│   │   ├── NilaiKP.php
│   │   ├── RekapNilai.php
│   │   └── Notifikasi.php
│   │
│   ├── controllers/
│   └── views/
│
├── config/
│   └── config.php
│
├── database/
│   └── schema.sql
│
├── public/
│   ├── index.php
│   └── assets/
│       ├── css/
│       └── js/
│
└── README.md
```

---

## 🚀 Instalasi dan Konfigurasi

Ikuti langkah-langkah berikut untuk menjalankan aplikasi secara lokal.

### 1. Clone Repository

```bash
git clone https://github.com/USERNAME/kp-app.git
```

Masuk ke direktori proyek:

```bash
cd kp-app
```

> Ganti `USERNAME/kp-app` dengan alamat repository GitHub yang sebenarnya.

### 2. Buat Database

Pastikan MySQL atau MariaDB sudah berjalan.

Impor database menggunakan terminal:

```bash
mysql -u root -p < database/schema.sql
```

Atau melalui phpMyAdmin:

1. Buka `http://localhost/phpmyadmin`.
2. Pilih menu **Import**.
3. Pilih file `database/schema.sql`.
4. Klik **Import** atau **Go**.
5. Pastikan database `kp_app` berhasil dibuat.

> ⚠️ Perhatian: Menjalankan ulang `schema.sql` akan mengosongkan dan mengisi ulang data awal database.

### 3. Konfigurasi Database

Konfigurasi default aplikasi:

| Konfigurasi | Nilai |
|---|---|
| Host | 127.0.0.1 |
| Port | 3306 |
| Database | kp_app |
| Username | root |
| Password | Kosong |

Jika konfigurasi database berbeda, ubah file:

```text
config/config.php
```

Alternatifnya, gunakan environment variable:

```text
KP_DB_DSN
KP_DB_USER
KP_DB_PASS
```

### 4. Jalankan Aplikasi

**Opsi A – PHP Built-in Server**

Jalankan perintah berikut dari direktori utama proyek:

```bash
php -S localhost:8000 -t public
```

Buka browser:

```text
http://localhost:8000
```

**Opsi B – XAMPP / Laragon**

1. Salin folder proyek ke direktori `htdocs` (XAMPP) atau `www` (Laragon).
2. Aktifkan Apache dan MySQL.
3. Buka browser.

```text
http://localhost/kp-app/
```

> Untuk deployment, arahkan Document Root web server ke folder `public/`.

---

## 🔑 Akun Pengujian

Berikut akun yang telah disediakan untuk mencoba setiap hak akses aplikasi.

**Password seluruh akun:**

```text
password123
```

### Mahasiswa

| Username | Kondisi Data Awal |
|---|---|
| `andi` | Belum mengajukan KP |
| `bunga` | Pengajuan menunggu Dosen PA |
| `gita` | Pengajuan ditolak |
| `citra` | Disetujui, 3 bimbingan selesai + 1 terjadwal |
| `dimas` | 4 bimbingan, sidang terdaftar (belum dinilai) |
| `eka` | Lulus (82,50), belum direkap |
| `fajar` | Tidak lulus (56,00), belum direkap |

### Dosen dan Koordinator

| Username | Peran | Keterangan |
|---|---|---|
| `dosenpa` | Dosen PA | Memegang sebagian besar pengajuan |
| `dosenpa2` | Dosen PA | Dosen PA tambahan |
| `pembimbing` | Dosen Pembimbing | Membimbing Citra dan Dimas |
| `pembimbing2` | Dosen Pembimbing | Dosen Pembimbing tambahan |
| `penguji` | Dosen Penguji | Menguji seluruh sidang awal |
| `penguji2` | Dosen Penguji | Dosen Penguji tambahan |
| `koordinator` | Koordinator | Mengelola rekapitulasi nilai |

> ⚠️ Akun di atas hanya untuk keperluan pengujian. Ganti password sebelum aplikasi digunakan di lingkungan sebenarnya.

---

## 🏗 Arsitektur dan Pemetaan Diagram

Pengembangan aplikasi mengacu pada beberapa diagram UML dan spesifikasi sistem.

### 1. Use Case Diagram

| Use Case | Aktor | Fitur |
|---|---|---|
| Pengajuan KP | Mahasiswa | Mengajukan dan mengajukan ulang judul KP |
| Persetujuan KP | Dosen PA | Menyetujui atau menolak pengajuan |
| Bimbingan KP | Mahasiswa, Dosen Pembimbing | Mengajukan jadwal dan mencatat bimbingan |
| Sidang KP | Mahasiswa, Dosen Penguji | Mendaftar dan melaksanakan sidang |
| Penilaian KP | Dosen Penguji | Memasukkan nilai sidang |
| Melihat Nilai | Mahasiswa | Melihat nilai dan status kelulusan |
| Rekapitulasi Nilai | Koordinator | Melihat dan merekap nilai mahasiswa |

### 2. Class Diagram

Setiap atribut dan method pada diagram yang memiliki visibilitas public (`+`) diimplementasikan sebagai atribut atau method public pada class terkait.

Pemetaan class ke tabel database:

| Class | Tabel Database |
|---|---|
| Mahasiswa | `mahasiswa` |
| DosenPA | `dosen_pa` |
| DosenPembimbing | `dosen_pembimbing` |
| DosenPenguji | `dosen_penguji` |
| Koordinator | `koordinator` |
| PengajuanKP | `pengajuan_kp` |
| Bimbingan | `bimbingan` |
| SidangKP | `sidang_kp` |
| NilaiKP | `nilai_kp` |
| RekapNilai | `rekap_nilai` |

Atribut camelCase pada class dipetakan menjadi snake_case pada database.

### 3. Relasi Database

| Relasi | Implementasi |
|---|---|
| Pengguna – Role | `id_pengguna` sebagai FK dan unik pada tabel role |
| Mahasiswa – PengajuanKP | Foreign Key `id_mahasiswa` |
| DosenPA – PengajuanKP | Foreign Key `id_dosen_pa` |
| Mahasiswa – Bimbingan | Foreign Key `id_mahasiswa` |
| DosenPembimbing – Bimbingan | Foreign Key `id_dosen_pembimbing` |
| Mahasiswa – SidangKP | Foreign Key `id_mahasiswa` |
| DosenPenguji – SidangKP | Foreign Key `id_dosen_penguji` |
| SidangKP – NilaiKP | `id_sidang` unik dengan ON DELETE CASCADE |
| Koordinator – RekapNilai | Foreign Key `id_koordinator` |
| RekapNilai – NilaiKP | Foreign Key `id_rekap` dengan ON DELETE SET NULL |

### 4. Sequence Diagram

Pemetaan komponen pada sequence diagram:

| Lifeline | Implementasi |
|---|---|
| Sistem Web KP | Router, Controller, Model |
| Database | PDO |
| Autentikasi | Auth, Session, Pengguna |
| Validasi | Validator dan CSRF |

**Alur autentikasi:**

1. Pengguna mengisi form login.
2. Sistem memvalidasi CSRF token.
3. AuthController memanggil Auth untuk autentikasi.
4. Pengguna dicari berdasarkan username.
5. Password diverifikasi menggunakan `password_verify()`.
6. Session ID diperbarui menggunakan `session_regenerate_id(true)`.
7. Pengguna diarahkan ke halaman dashboard.

Jika autentikasi gagal, sistem menampilkan pesan umum:

```text
Username atau password salah.
```

Setiap permintaan juga melalui pemeriksaan sesi, status akun, hak akses, metode HTTP, dan kepemilikan data.

### 5. Penyesuaian di Luar Class Diagram

Beberapa komponen tambahan dibuat untuk mendukung implementasi aplikasi:

- `Pengguna`: mengelola akun, password hash, peran, dan status aktif.
- `Notifikasi`: mendukung pengiriman notifikasi sesuai sequence diagram.
- Foreign Key: merepresentasikan asosiasi antarclass.
- Method tambahan: mendukung operasi CRUD, pencarian, dan validasi.
- Class Core: menangani database, autentikasi, session, CSRF, dan tampilan.

Komponen tambahan tersebut merupakan kebutuhan implementasi dan tidak mengubah konsep utama class diagram.

---

## ⚙️ Aturan Bisnis

### Aturan Berdasarkan Spesifikasi

1. Mahasiswa hanya dapat melakukan bimbingan setelah pengajuan KP disetujui.
2. Mahasiswa hanya dapat mendaftar sidang setelah menyelesaikan minimal **4 kali bimbingan**.
3. Mahasiswa dinyatakan lulus apabila memperoleh nilai **lebih dari 56**.
4. Nilai 56 atau kurang dinyatakan tidak lulus.
5. Pengajuan yang ditolak harus diperbaiki sebelum diajukan kembali.

### Aturan Tambahan Implementasi

Beberapa keputusan teknis ditambahkan untuk melengkapi proses sistem:

- Mahasiswa memilih sendiri Dosen PA, Dosen Pembimbing, dan Dosen Penguji dari daftar.
- Pengajuan, permintaan bimbingan, dan pendaftaran sidang hanya dapat diubah atau dibatalkan sebelum diproses dosen.
- Catatan penolakan wajib diisi dengan panjang 10–1000 karakter.
- Tanggal usulan harus berada antara hari ini dan satu tahun ke depan.
- Hasil bimbingan dan pelaksanaan sidang hanya dapat dicatat pada atau setelah tanggal yang ditentukan.
- Mahasiswa yang tidak lulus dapat mendaftar sidang kembali.
- Mahasiswa yang sudah lulus tidak dapat mendaftar sidang kembali.
- Nilai yang sudah direkap terkunci sampai rekap tersebut dihapus oleh Koordinator.
- Rekapitulasi hanya mencakup nilai yang belum pernah direkap.
- Data mahasiswa dan dosen dikelola melalui database karena tidak terdapat aktor Admin dalam Use Case Diagram.
- Satu akun hanya memiliki satu peran.

---

## 🧪 Skenario Pengujian

Untuk menguji keseluruhan alur aplikasi, gunakan data awal dari `schema.sql`.

| No. | Pengujian | Hasil yang Diharapkan |
|---|---|---|
| 1 | Login Andi dengan password salah | Pesan kesalahan autentikasi |
| 2 | Andi mengajukan judul 3 karakter | Validasi gagal, data tidak tersimpan |
| 3 | Andi mengajukan judul dengan benar | Status Menunggu |
| 4 | Dosen PA menolak pengajuan Andi | Status Ditolak |
| 5 | Andi mengajukan ulang | Pengajuan baru berstatus Menunggu |
| 6 | Dosen PA menyetujui pengajuan | Status Disetujui |
| 7 | Citra membuka pendaftaran sidang | Ditolak karena baru 3 bimbingan selesai |
| 8 | Pembimbing menyelesaikan bimbingan Citra | Total 4 bimbingan selesai |
| 9 | Citra mendaftar sidang | Status Terdaftar |
| 10 | Penguji memberi nilai 56 | Tidak Lulus |
| 11 | Nilai diubah menjadi 56,01 | Lulus |
| 12 | Koordinator memfilter nilai belum dinilai | Sidang Dimas tampil |
| 13 | Koordinator menyimpan rekap | Rekap tersimpan dan nilai terkunci |
| 14 | Koordinator menghapus rekap | Nilai tetap ada dan dapat diubah kembali |
| 15 | Andi membuka halaman rekap | HTTP 403 Forbidden |
| 16 | Pengguna logout lalu membuka dashboard | Dialihkan ke halaman login |

### Pengujian Tambahan: Alur Bimbingan

1. Login menggunakan akun `citra`.
2. Ajukan jadwal bimbingan.
3. Login menggunakan akun `pembimbing`.
4. Konfirmasi jadwal bimbingan.
5. Catat hasil bimbingan setelah tanggal pelaksanaan.
6. Pastikan jumlah bimbingan selesai bertambah.

**Catatan:** Pengujian dilakukan secara berkesinambungan. Jika ingin mengulang dari kondisi awal, impor kembali `database/schema.sql`.

---

## 🔒 Keamanan Sistem

Aplikasi menerapkan beberapa mekanisme keamanan:

- **Password Hashing:** Password disimpan menggunakan mekanisme hashing PHP.
- **Prepared Statements:** Seluruh query database menggunakan PDO prepared statements.
- **CSRF Protection:** Setiap permintaan POST memerlukan token CSRF.
- **Session Management:** Session diperbarui setelah login berhasil.
- **Session Timeout:** Sesi berakhir setelah 30 menit tidak aktif.
- **Role-Based Access Control:** Hak akses dibatasi berdasarkan peran pengguna.
- **Ownership Validation:** Pengguna hanya dapat mengakses data yang menjadi kewenangannya.
- **Login Rate Limiting:** Login gagal sebanyak 5 kali menyebabkan jeda 60 detik pada sesi tersebut.
- **HTTP Method Validation:** Sistem memeriksa metode HTTP yang sesuai dengan rute.

---

## ⚠️ Batasan Aplikasi

Beberapa batasan implementasi yang perlu diperhatikan:

1. Pembatasan percobaan login masih disimpan di session sehingga dapat dilewati dengan membuat sesi baru. Untuk produksi, gunakan pencatatan percobaan login di database atau pembatasan pada web server.
2. Belum tersedia fitur perubahan password.
3. Belum tersedia fitur pengelolaan akun melalui antarmuka Admin.
4. Font IBM Plex dimuat melalui Google Fonts. Jika tidak tersedia koneksi internet, sistem menggunakan font bawaan perangkat.
5. File `.htaccess` pada folder `app/`, `config/`, dan `database/` hanya berlaku pada Apache dengan `AllowOverride` aktif.
6. Untuk penggunaan di server sebenarnya, aplikasi harus menggunakan HTTPS agar cookie session dapat menggunakan atribut `Secure`.

---

## 📄 Dokumentasi

Dokumen perancangan sistem yang menjadi acuan pengembangan:

- `spesifikasi_sq_class.pdf` – Spesifikasi sistem, Sequence Diagram, dan Class Diagram.
- `database/schema.sql` – Struktur database dan data awal pengujian.

---

## 👨‍💻 Developer

**Sistem Informasi Kerja Praktik (KP)**

Dikembangkan sebagai implementasi perancangan dan pengembangan sistem informasi berbasis web menggunakan PHP Native dan MySQL/MariaDB.

---

<p align="center">
  <b>Kerja Praktik Information System</b><br>
  Built with PHP Native, PDO & MySQL
</p>
