# Sistem Kerja Praktik (KP)

Aplikasi web CRUD Kerja Praktik: PHP native modular (MVC ringan), MySQL/MariaDB, PDO dengan prepared statements, login berbasis peran (Mahasiswa, Dosen, Koordinator).

## Menjalankan

Kebutuhan: PHP 8.1+ (ekstensi `pdo_mysql`, `mbstring`), MySQL atau MariaDB.

1. **Buat database.** Impor `database/schema.sql`, lalu `database/seed.sql` (data contoh), lewat phpMyAdmin atau:
   ```
   mysql -u root -p < database/schema.sql
   mysql -u root -p < database/seed.sql
   ```
2. **Atur koneksi** di `config/config.php` (host, nama database `db_kp`, user, password). Bisa juga lewat variabel lingkungan `KP_DB_HOST`, `KP_DB_NAME`, `KP_DB_USER`, `KP_DB_PASS`.
3. **Jalankan.** Arahkan document root server ke folder `public/`.
   - XAMPP/Laragon: letakkan folder ini di `htdocs`/`www`, buka `http://localhost/kp-app/public/`.
   - Server bawaan PHP: `php -S localhost:8000 -t public`, lalu buka `http://localhost:8000`.

## Akun contoh

| Peran | Username | Password |
|---|---|---|
| Koordinator | `koordinator` | `koordinator123` |
| Dosen (PA) | `198503122010012001` | sama dengan username |
| Dosen (pembimbing) | `198107242008011002` | sama dengan username |
| Dosen (pembimbing) | `199002152015022001` | sama dengan username |
| Dosen (penguji) | `197911302006041003` | sama dengan username |
| Mahasiswa, belum mengajukan | `2025081001` | sama dengan username |
| Mahasiswa, siap daftar sidang (4 bimbingan selesai) | `2025081002` | sama dengan username |
| Mahasiswa, sidang berlangsung (2 dari 3 nilai masuk) | `2025081003` | sama dengan username |

Ganti semua password sebelum dipakai sungguhan (menu Ubah password, atau Reset password oleh koordinator).

## Alur dan aturan

1. **Koordinator mendaftarkan NIM** (Data mahasiswa) beserta dosen pembimbing dan Dosen PA. Akun dibuat otomatis (username dan password awal = NIM). Saat mahasiswa masuk dengan NIM, ia sudah terhubung ke pembimbing dan PA-nya; tidak ada pilihan dosen di sisi mahasiswa.
2. **Pengajuan KP.** Mahasiswa mengajukan, Dosen PA memeriksa: Setujui (ACC) atau Tolak (catatan wajib). Jika ditolak, mahasiswa memperbaiki lalu mengajukan ulang (tersimpan sebagai pengajuan baru).
3. **Bimbingan.** Terbuka setelah pengajuan disetujui. Mahasiswa mengajukan, dosen pembimbing mengonfirmasi lalu mencatat hasil (status Selesai). Hanya bimbingan Selesai yang dihitung.
4. **Sidang.** Syarat minimal 4 bimbingan selesai. Mahasiswa mendaftar, koordinator menjadwalkan (penguji, tanggal, ruang) lalu memulai sidang.
5. **Nilai.** Saat sidang berlangsung, Dosen PA, Pembimbing, dan Penguji masing-masing menginput nilai (0 sampai 100). Setelah ketiganya masuk, status menjadi Menunggu Koordinator dan mahasiswa melihat pesan "Koordinator sedang memproses dengan pihak yang terlibat dalam penilaian sidang Kerja Praktik Anda".
6. **Rekap.** Koordinator menginput nilai praktik lapangan (eksternal), menghitung, lalu menyimpan. Sistem menetapkan Lulus bila nilai akhir lebih dari 56. Rekap dapat dibatalkan dan diunduh sebagai CSV.

Rumus nilai akhir (`config/config.php`, bagian `bobot`): rata-rata tiga nilai dosen × 0,5 + nilai praktik lapangan × 0,5. Ubah bobot bila rumus resmi berbeda.

## Keselarasan dengan diagram

| Class diagram | Implementasi |
|---|---|
| Mahasiswa | `src/Models/Mahasiswa.php`, tabel `mahasiswa` |
| DosenPA, DosenPembimbing, DosenPenguji | `src/Models/Dosen.php`, satu tabel `dosen`; peran ditentukan relasi (`mahasiswa.nip_pa`, `mahasiswa.nip_pembimbing`, `sidang.nip_penguji`) |
| Koordinator | `Koordinator.php`, tabel `koordinator` |
| PengajuanKP: `simpanPengajuan`, `ubahStatus`, `setujuiPengajuan`, `tolakPengajuan` | `PengajuanKP.php` |
| Bimbingan: `simpanBimbingan`, `hitungJumlahBimbingan` | `Bimbingan.php` |
| SidangKP: `daftarSidang`, `laksanakanSidang` | `Sidang.php` |
| NilaiKP: `inputNilai`, `tentukanKelulusan` | `NilaiSidang.php` |
| RekapNilai: `buatRekap`, `simpanRekap` | `RekapNilai.php` |

Penyesuaian dari class diagram awal, sesuai revisi: tabel `pengguna` untuk login, tabel `notifikasi`, `nim` dan `nip` sebagai kunci utama (menggantikan `idMahasiswa` dan sejenisnya), dan `nilai_sidang` menampung tiga nilai per sidang (unik per sidang dan peran).

## Struktur

```
config/config.php        konfigurasi database dan aturan bisnis
database/schema.sql      skema (10 tabel, InnoDB, utf8mb4)
database/seed.sql        data contoh
public/index.php         front controller (index.php?r=controller/aksi)
public/assets/app.css    gaya
src/Core/                Database (PDO), Auth, Controller, helpers
src/Models/              model per kelas diagram
src/Controllers/         satu controller per use case dan data master
src/Views/               tampilan
```

## Keamanan

Prepared statements di semua query, password di-hash (`password_hash`), token CSRF pada setiap aksi POST, `session_regenerate_id` saat login, penguncian 60 detik setelah 5 kali gagal masuk, keluaran selalu di-escape, pengecekan peran dan kepemilikan data di setiap aksi, aksi ubah data hanya lewat POST.
