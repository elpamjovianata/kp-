-- Aplikasi Web Kerja Praktik: skema + data awal (MariaDB 10.4+ / MySQL 8.0.16+)
-- PERHATIAN: menjalankan ulang berkas ini menghapus seluruh data di tabel aplikasi.
CREATE DATABASE IF NOT EXISTS kp_app CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE kp_app;

DROP TABLE IF EXISTS notifikasi;
DROP TABLE IF EXISTS nilai_kp;
DROP TABLE IF EXISTS rekap_nilai;
DROP TABLE IF EXISTS sidang_kp;
DROP TABLE IF EXISTS bimbingan;
DROP TABLE IF EXISTS pengajuan_kp;
DROP TABLE IF EXISTS koordinator;
DROP TABLE IF EXISTS dosen_penguji;
DROP TABLE IF EXISTS dosen_pembimbing;
DROP TABLE IF EXISTS dosen_pa;
DROP TABLE IF EXISTS mahasiswa;
DROP TABLE IF EXISTS pengguna;

CREATE TABLE pengguna (
  id_pengguna INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  role VARCHAR(20) NOT NULL,
  aktif TINYINT(1) NOT NULL DEFAULT 1,
  CHECK (role IN ('mahasiswa','dosen_pa','dosen_pembimbing','dosen_penguji','koordinator'))
) ENGINE=InnoDB;

CREATE TABLE mahasiswa (
  id_mahasiswa INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  id_pengguna INT UNSIGNED NOT NULL UNIQUE,
  nim VARCHAR(20) NOT NULL UNIQUE,
  nama VARCHAR(100) NOT NULL,
  program_studi VARCHAR(100) NOT NULL,
  FOREIGN KEY (id_pengguna) REFERENCES pengguna(id_pengguna) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE dosen_pa (
  id_dosen_pa INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  id_pengguna INT UNSIGNED NOT NULL UNIQUE,
  nama VARCHAR(100) NOT NULL,
  nip VARCHAR(30) NOT NULL UNIQUE,
  FOREIGN KEY (id_pengguna) REFERENCES pengguna(id_pengguna) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE dosen_pembimbing (
  id_dosen_pembimbing INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  id_pengguna INT UNSIGNED NOT NULL UNIQUE,
  nama VARCHAR(100) NOT NULL,
  nip VARCHAR(30) NOT NULL UNIQUE,
  FOREIGN KEY (id_pengguna) REFERENCES pengguna(id_pengguna) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE dosen_penguji (
  id_dosen_penguji INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  id_pengguna INT UNSIGNED NOT NULL UNIQUE,
  nama VARCHAR(100) NOT NULL,
  nip VARCHAR(30) NOT NULL UNIQUE,
  FOREIGN KEY (id_pengguna) REFERENCES pengguna(id_pengguna) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE koordinator (
  id_koordinator INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  id_pengguna INT UNSIGNED NOT NULL UNIQUE,
  nama VARCHAR(100) NOT NULL,
  nip VARCHAR(30) NOT NULL UNIQUE,
  FOREIGN KEY (id_pengguna) REFERENCES pengguna(id_pengguna) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE pengajuan_kp (
  id_pengajuan INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  id_mahasiswa INT UNSIGNED NOT NULL,
  id_dosen_pa INT UNSIGNED NOT NULL,
  tanggal_pengajuan DATE NOT NULL,
  judul_kp VARCHAR(200) NOT NULL,
  nama_perusahaan VARCHAR(150) NOT NULL,
  status VARCHAR(20) NOT NULL DEFAULT 'Menunggu',
  catatan TEXT NULL,
  CHECK (status IN ('Menunggu','Disetujui','Ditolak')),
  FOREIGN KEY (id_mahasiswa) REFERENCES mahasiswa(id_mahasiswa),
  FOREIGN KEY (id_dosen_pa) REFERENCES dosen_pa(id_dosen_pa)
) ENGINE=InnoDB;

CREATE TABLE bimbingan (
  id_bimbingan INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  id_mahasiswa INT UNSIGNED NOT NULL,
  id_dosen_pembimbing INT UNSIGNED NOT NULL,
  tanggal_bimbingan DATE NOT NULL,
  materi VARCHAR(200) NOT NULL,
  hasil_bimbingan TEXT NULL,
  status VARCHAR(20) NOT NULL DEFAULT 'Diajukan',
  CHECK (status IN ('Diajukan','Terjadwal','Selesai')),
  FOREIGN KEY (id_mahasiswa) REFERENCES mahasiswa(id_mahasiswa),
  FOREIGN KEY (id_dosen_pembimbing) REFERENCES dosen_pembimbing(id_dosen_pembimbing)
) ENGINE=InnoDB;

CREATE TABLE sidang_kp (
  id_sidang INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  id_mahasiswa INT UNSIGNED NOT NULL,
  id_dosen_penguji INT UNSIGNED NOT NULL,
  tanggal_sidang DATE NOT NULL,
  status_sidang VARCHAR(20) NOT NULL DEFAULT 'Terdaftar',
  CHECK (status_sidang IN ('Terdaftar','Dilaksanakan','Dinilai')),
  FOREIGN KEY (id_mahasiswa) REFERENCES mahasiswa(id_mahasiswa),
  FOREIGN KEY (id_dosen_penguji) REFERENCES dosen_penguji(id_dosen_penguji)
) ENGINE=InnoDB;

CREATE TABLE rekap_nilai (
  id_rekap INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  id_koordinator INT UNSIGNED NOT NULL,
  tanggal_rekap DATE NOT NULL,
  jumlah_mahasiswa INT UNSIGNED NOT NULL,
  FOREIGN KEY (id_koordinator) REFERENCES koordinator(id_koordinator)
) ENGINE=InnoDB;

-- Komposisi SidangKP 1—1 NilaiKP (ON DELETE CASCADE, id_sidang UNIQUE)
-- Agregasi RekapNilai 1—* NilaiKP (ON DELETE SET NULL: nilai tetap ada)
CREATE TABLE nilai_kp (
  id_nilai INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  id_sidang INT UNSIGNED NOT NULL UNIQUE,
  id_rekap INT UNSIGNED NULL,
  nilai DECIMAL(5,2) NOT NULL,
  status_kelulusan VARCHAR(20) NOT NULL,
  tanggal_input DATE NOT NULL,
  CHECK (nilai >= 0 AND nilai <= 100),
  CHECK ((nilai > 56 AND status_kelulusan = 'Lulus') OR (nilai <= 56 AND status_kelulusan = 'Tidak Lulus')),
  FOREIGN KEY (id_sidang) REFERENCES sidang_kp(id_sidang) ON DELETE CASCADE,
  FOREIGN KEY (id_rekap) REFERENCES rekap_nilai(id_rekap) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE notifikasi (
  id_notifikasi INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  id_pengguna INT UNSIGNED NOT NULL,
  pesan VARCHAR(255) NOT NULL,
  halaman VARCHAR(50) NOT NULL,
  dibaca TINYINT(1) NOT NULL DEFAULT 0,
  dibuat DATETIME NOT NULL,
  FOREIGN KEY (id_pengguna) REFERENCES pengguna(id_pengguna) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ===== DATA AWAL. Semua akun memakai password: password123 =====
INSERT INTO pengguna (id_pengguna, username, password_hash, role) VALUES
(1,'andi','$2y$10$RVgeBHQbxtUQZyRsyv.vZe0H6u2zo8YnHx8JfymtosMh8jqfMlOuy','mahasiswa'),
(2,'bunga','$2y$10$RVgeBHQbxtUQZyRsyv.vZe0H6u2zo8YnHx8JfymtosMh8jqfMlOuy','mahasiswa'),
(3,'citra','$2y$10$RVgeBHQbxtUQZyRsyv.vZe0H6u2zo8YnHx8JfymtosMh8jqfMlOuy','mahasiswa'),
(4,'dimas','$2y$10$RVgeBHQbxtUQZyRsyv.vZe0H6u2zo8YnHx8JfymtosMh8jqfMlOuy','mahasiswa'),
(5,'eka','$2y$10$RVgeBHQbxtUQZyRsyv.vZe0H6u2zo8YnHx8JfymtosMh8jqfMlOuy','mahasiswa'),
(6,'fajar','$2y$10$RVgeBHQbxtUQZyRsyv.vZe0H6u2zo8YnHx8JfymtosMh8jqfMlOuy','mahasiswa'),
(7,'gita','$2y$10$RVgeBHQbxtUQZyRsyv.vZe0H6u2zo8YnHx8JfymtosMh8jqfMlOuy','mahasiswa'),
(8,'dosenpa','$2y$10$RVgeBHQbxtUQZyRsyv.vZe0H6u2zo8YnHx8JfymtosMh8jqfMlOuy','dosen_pa'),
(9,'dosenpa2','$2y$10$RVgeBHQbxtUQZyRsyv.vZe0H6u2zo8YnHx8JfymtosMh8jqfMlOuy','dosen_pa'),
(10,'pembimbing','$2y$10$RVgeBHQbxtUQZyRsyv.vZe0H6u2zo8YnHx8JfymtosMh8jqfMlOuy','dosen_pembimbing'),
(11,'pembimbing2','$2y$10$RVgeBHQbxtUQZyRsyv.vZe0H6u2zo8YnHx8JfymtosMh8jqfMlOuy','dosen_pembimbing'),
(12,'penguji','$2y$10$RVgeBHQbxtUQZyRsyv.vZe0H6u2zo8YnHx8JfymtosMh8jqfMlOuy','dosen_penguji'),
(13,'penguji2','$2y$10$RVgeBHQbxtUQZyRsyv.vZe0H6u2zo8YnHx8JfymtosMh8jqfMlOuy','dosen_penguji'),
(14,'koordinator','$2y$10$RVgeBHQbxtUQZyRsyv.vZe0H6u2zo8YnHx8JfymtosMh8jqfMlOuy','koordinator');

INSERT INTO mahasiswa (id_mahasiswa, id_pengguna, nim, nama, program_studi) VALUES
(1,1,'2301001','Andi Pratama','Teknik Informatika'),
(2,2,'2301002','Bunga Lestari','Sistem Informasi'),
(3,3,'2301003','Citra Maharani','Teknik Informatika'),
(4,4,'2301004','Dimas Saputra','Teknik Informatika'),
(5,5,'2301005','Eka Wulandari','Sistem Informasi'),
(6,6,'2301006','Fajar Nugroho','Teknik Informatika'),
(7,7,'2301007','Gita Permata','Sistem Informasi');

INSERT INTO dosen_pa VALUES (1,8,'Dr. Ratna Dewi','197801012005012001'),(2,9,'Hendra Wijaya, M.Kom.','198203152008011002');
INSERT INTO dosen_pembimbing VALUES (1,10,'Ir. Bambang Susilo, M.T.','197505202003121001'),(2,11,'Sari Anggraini, M.Cs.','198609102012122003');
INSERT INTO dosen_penguji VALUES (1,12,'Dr. Agus Firmansyah','197911112006041002'),(2,13,'Maya Kusuma, M.Kom.','198804042015042001');
INSERT INTO koordinator VALUES (1,14,'Yuni Hartati, M.T.','198107072009122004');

INSERT INTO pengajuan_kp (id_pengajuan,id_mahasiswa,id_dosen_pa,tanggal_pengajuan,judul_kp,nama_perusahaan,status,catatan) VALUES
(1,2,1,'2026-11-20','Sistem Inventaris Gudang Berbasis Web','PT Nusantara Logistik','Menunggu',NULL),
(2,3,1,'2026-09-01','Aplikasi Presensi Karyawan','CV Karya Digital','Disetujui',NULL),
(3,4,1,'2026-08-25','Dashboard Penjualan Harian','PT Sumber Makmur','Disetujui',NULL),
(4,5,1,'2026-08-10','Sistem Antrean Layanan Pelanggan','PT Telekom Sejahtera','Disetujui',NULL),
(5,6,2,'2026-08-12','Portal Arsip Dokumen Internal','Dinas Kominfo Kota','Disetujui',NULL),
(6,7,1,'2026-11-10','Website Profil Usaha','Toko Berkah','Ditolak','Ruang lingkup terlalu sempit. Tambahkan modul pengelolaan data dan uraikan kebutuhan mitra.');

INSERT INTO bimbingan (id_mahasiswa,id_dosen_pembimbing,tanggal_bimbingan,materi,hasil_bimbingan,status) VALUES
(3,1,'2026-09-15','Analisis kebutuhan','Daftar kebutuhan disepakati. Lengkapi use case.','Selesai'),
(3,1,'2026-10-01','Perancangan basis data','Normalisasi tabel presensi diperbaiki.','Selesai'),
(3,1,'2026-10-20','Rancangan antarmuka','Sederhanakan alur input presensi.','Selesai'),
(3,1,'2026-11-25','Implementasi dan pengujian',NULL,'Terjadwal'),
(4,1,'2026-09-10','Analisis kebutuhan','Kebutuhan laporan harian sudah jelas.','Selesai'),
(4,1,'2026-09-28','Desain dashboard','Pilih tiga indikator utama.','Selesai'),
(4,1,'2026-10-15','Implementasi','Perbaiki kueri agregasi.','Selesai'),
(4,1,'2026-11-05','Draf laporan akhir','Laporan layak diajukan ke sidang.','Selesai'),
(5,2,'2026-08-20','Analisis proses antrean','Alur antrean disetujui.','Selesai'),
(5,2,'2026-09-08','Perancangan sistem','Lengkapi sequence diagram.','Selesai'),
(5,2,'2026-09-30','Implementasi','Tambahkan validasi nomor antrean.','Selesai'),
(5,2,'2026-10-18','Laporan akhir','Siap sidang.','Selesai'),
(6,2,'2026-08-22','Analisis arsip','Klasifikasi dokumen disepakati.','Selesai'),
(6,2,'2026-09-12','Perancangan','Rapikan struktur folder arsip.','Selesai'),
(6,2,'2026-10-02','Implementasi','Uji pencarian dokumen.','Selesai'),
(6,2,'2026-10-22','Laporan akhir','Perbaiki bab pengujian sebelum sidang.','Selesai');

INSERT INTO sidang_kp (id_sidang,id_mahasiswa,id_dosen_penguji,tanggal_sidang,status_sidang) VALUES
(1,4,1,'2026-11-27','Terdaftar'),
(2,5,1,'2026-11-12','Dinilai'),
(3,6,1,'2026-11-13','Dinilai');

INSERT INTO nilai_kp (id_sidang,nilai,status_kelulusan,tanggal_input) VALUES
(2,82.50,'Lulus','2026-11-12'),
(3,56.00,'Tidak Lulus','2026-11-13');
