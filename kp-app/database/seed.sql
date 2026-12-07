-- Data contoh Sistem KP. Jalankan setelah schema.sql.
-- Password awal akun sama dengan username (NIM/NIP); koordinator: koordinator123
USE db_kp;

INSERT INTO pengguna (id_pengguna, username, password, role, created_at) VALUES
(1, 'koordinator', '$2y$10$0QikhoJM/vR46QUTVGssBu.FpDPXxweBUQa7KcHxdFfS9Z.pzl0s2', 'koordinator', '2026-12-01 08:00:00'),
(2, '198503122010012001', '$2y$10$l27Jy0zUE1/RHuEAV4Hn3epMwcHdDudkXBN7cICsBMFJjoboFMdF.', 'dosen', '2026-12-01 08:00:00'),
(3, '198107242008011002', '$2y$10$Vj2ej7WQHctK8HYsilt/p.j0gLjXlQhrLOCn1F//OG2Vi1ARgQvAW', 'dosen', '2026-12-01 08:00:00'),
(4, '199002152015022001', '$2y$10$S8ibhoS0tHVhpKMT1CROWOcPOY6K.GzuUflrI5aQeNpWEAKj0Chqq', 'dosen', '2026-12-01 08:00:00'),
(5, '197911302006041003', '$2y$10$VYFhpV10xZnJ6LvYUmtw5u9wFndkNggGDXRNVQylz9DZix0b0Ksgi', 'dosen', '2026-12-01 08:00:00'),
(6, '2025081001', '$2y$10$L15q1c7ycDYy2U2pubTzu.H.FDInXR3sdGHuvXUidPvIuglbH9V6y', 'mahasiswa', '2026-12-01 08:00:00'),
(7, '2025081002', '$2y$10$nN.K/daDNTSGCELyrlyLmufQnbhjbLVlgKSnzj4U9LNTPNW2etab6', 'mahasiswa', '2026-12-01 08:00:00'),
(8, '2025081003', '$2y$10$FY9EpKJM9QJXeYm0SNzJSOEkjqauu6UfkwHtNVyVL5WlP6kbg1O5.', 'mahasiswa', '2026-12-01 08:00:00');

INSERT INTO koordinator (id_koordinator, id_pengguna, nama, email, no_hp) VALUES
(1, 1, 'Koordinator KP', 'koordinator.kp@kampus.ac.id', '081200000001');

INSERT INTO dosen (nip, id_pengguna, nama, email, no_hp) VALUES
('198503122010012001', 2, 'Dr. Rina Kusuma, M.Kom.', 'rina.kusuma@kampus.ac.id', '081200000002'),
('198107242008011002', 3, 'Budi Santoso, M.T.', 'budi.santoso@kampus.ac.id', '081200000003'),
('199002152015022001', 4, 'Dewi Lestari, M.Sc.', 'dewi.lestari@kampus.ac.id', '081200000004'),
('197911302006041003', 5, 'Agus Pratama, Ph.D.', 'agus.pratama@kampus.ac.id', '081200000005');

INSERT INTO mahasiswa (nim, id_pengguna, nama, program_studi, angkatan, email, no_hp, nip_pembimbing, nip_pa) VALUES
('2025081001', 6, 'Sari Wulandari', 'Teknik Informatika', '2022', 'sari.w@mhs.kampus.ac.id', '081300000001', '198107242008011002', '198503122010012001'),
('2025081002', 7, 'Dimas Aryanto', 'Teknik Informatika', '2022', 'dimas.a@mhs.kampus.ac.id', '081300000002', '198107242008011002', '198503122010012001'),
('2025081003', 8, 'Putri Maharani', 'Sistem Informasi', '2022', 'putri.m@mhs.kampus.ac.id', '081300000003', '199002152015022001', '198503122010012001');

INSERT INTO pengajuan_kp (id_pengajuan, nim, nip_pa, judul_kp, nama_instansi, alamat_instansi, tanggal_mulai, tanggal_selesai, tanggal_pengajuan, status, catatan, tanggal_keputusan) VALUES
(1, '2025081002', '198503122010012001', 'Pengembangan Sistem Inventori Gudang Berbasis Web', 'PT Nusantara Logistik', 'Jl. Raya Industri No. 12, Bekasi', '2026-09-01', '2026-11-30', '2026-08-10 09:00:00', 'Disetujui', NULL, '2026-08-12 10:30:00'),
(2, '2025081003', '198503122010012001', 'Analisis Kepuasan Pengguna Aplikasi Layanan Publik', 'Dinas Komunikasi dan Informatika', 'Jl. Merdeka No. 3, Bandung', '2026-09-01', '2026-11-30', '2026-08-11 09:00:00', 'Disetujui', NULL, '2026-08-13 11:00:00');

INSERT INTO bimbingan (id_bimbingan, nim, nip_pembimbing, tanggal_bimbingan, topik, hasil_bimbingan, status) VALUES
(1, '2025081002', '198107242008011002', '2026-09-15', 'Konsultasi progres tahap 1', 'Progres sesuai rencana. Lanjutkan ke tahap berikutnya.', 'Selesai'),
(2, '2025081002', '198107242008011002', '2026-10-02', 'Konsultasi progres tahap 2', 'Progres sesuai rencana. Lanjutkan ke tahap berikutnya.', 'Selesai'),
(3, '2025081002', '198107242008011002', '2026-10-20', 'Konsultasi progres tahap 3', 'Progres sesuai rencana. Lanjutkan ke tahap berikutnya.', 'Selesai'),
(4, '2025081002', '198107242008011002', '2026-11-10', 'Konsultasi progres tahap 4', 'Progres sesuai rencana. Lanjutkan ke tahap berikutnya.', 'Selesai'),
(5, '2025081003', '199002152015022001', '2026-09-15', 'Konsultasi progres tahap 1', 'Progres sesuai rencana. Lanjutkan ke tahap berikutnya.', 'Selesai'),
(6, '2025081003', '199002152015022001', '2026-10-02', 'Konsultasi progres tahap 2', 'Progres sesuai rencana. Lanjutkan ke tahap berikutnya.', 'Selesai'),
(7, '2025081003', '199002152015022001', '2026-10-20', 'Konsultasi progres tahap 3', 'Progres sesuai rencana. Lanjutkan ke tahap berikutnya.', 'Selesai'),
(8, '2025081003', '199002152015022001', '2026-11-10', 'Konsultasi progres tahap 4', 'Progres sesuai rencana. Lanjutkan ke tahap berikutnya.', 'Selesai');

INSERT INTO sidang (id_sidang, nim, nip_penguji, tanggal_pengajuan, tanggal_sidang, ruang, status) VALUES
(1, '2025081003', '197911302006041003', '2026-11-20 10:00:00', '2026-12-07', 'Ruang Sidang A', 'Berlangsung');

INSERT INTO nilai_sidang (id_nilai, id_sidang, nip, peran_dosen, nilai, tanggal_input) VALUES
(1, 1, '198503122010012001', 'PA', 82.00, '2026-12-07 10:15:00'),
(2, 1, '199002152015022001', 'Pembimbing', 78.50, '2026-12-07 10:20:00');

INSERT INTO notifikasi (id_pengguna, pesan, sudah_dibaca, tanggal_dibuat) VALUES
(1, 'Putri Maharani (2025081003) mendaftar sidang KP dan menunggu penjadwalan.', 1, '2026-11-20 10:00:00'),
(5, 'Anda ditunjuk sebagai penguji sidang Putri Maharani pada 7 Des 2026.', 0, '2026-12-01 09:00:00');
