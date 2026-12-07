-- Skema database Sistem Kerja Praktik (KP)
-- MySQL / MariaDB, InnoDB, utf8mb4
-- Sesuai Spesifikasi Database (db_kp)

CREATE DATABASE IF NOT EXISTS db_kp CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE db_kp;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS notifikasi;
DROP TABLE IF EXISTS rekap_nilai;
DROP TABLE IF EXISTS nilai_sidang;
DROP TABLE IF EXISTS sidang;
DROP TABLE IF EXISTS bimbingan;
DROP TABLE IF EXISTS pengajuan_kp;
DROP TABLE IF EXISTS mahasiswa;
DROP TABLE IF EXISTS koordinator;
DROP TABLE IF EXISTS dosen;
DROP TABLE IF EXISTS pengguna;
SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE pengguna (
    id_pengguna INT(11)      NOT NULL AUTO_INCREMENT,
    username    VARCHAR(50)  NOT NULL,
    password    VARCHAR(255) NOT NULL,
    role        ENUM('mahasiswa','dosen','koordinator') NOT NULL,
    created_at  DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id_pengguna),
    UNIQUE KEY uq_pengguna_username (username)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE dosen (
    nip         VARCHAR(20)  NOT NULL,
    id_pengguna INT(11)      NOT NULL,
    nama        VARCHAR(100) NOT NULL,
    email       VARCHAR(100) NOT NULL,
    no_hp       VARCHAR(15)  NULL,
    PRIMARY KEY (nip),
    UNIQUE KEY uq_dosen_pengguna (id_pengguna),
    UNIQUE KEY uq_dosen_email (email),
    CONSTRAINT fk_dosen_pengguna FOREIGN KEY (id_pengguna)
        REFERENCES pengguna (id_pengguna) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE koordinator (
    id_koordinator INT(11)      NOT NULL AUTO_INCREMENT,
    id_pengguna    INT(11)      NOT NULL,
    nama           VARCHAR(100) NOT NULL,
    email          VARCHAR(100) NOT NULL,
    no_hp          VARCHAR(15)  NULL,
    PRIMARY KEY (id_koordinator),
    UNIQUE KEY uq_koordinator_pengguna (id_pengguna),
    UNIQUE KEY uq_koordinator_email (email),
    CONSTRAINT fk_koordinator_pengguna FOREIGN KEY (id_pengguna)
        REFERENCES pengguna (id_pengguna) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE mahasiswa (
    nim            VARCHAR(15)  NOT NULL,
    id_pengguna    INT(11)      NOT NULL,
    nama           VARCHAR(100) NOT NULL,
    program_studi  VARCHAR(50)  NOT NULL,
    angkatan       CHAR(4)      NOT NULL,
    email          VARCHAR(100) NOT NULL,
    no_hp          VARCHAR(15)  NULL,
    nip_pembimbing VARCHAR(20)  NOT NULL,
    nip_pa         VARCHAR(20)  NOT NULL,
    PRIMARY KEY (nim),
    UNIQUE KEY uq_mahasiswa_pengguna (id_pengguna),
    UNIQUE KEY uq_mahasiswa_email (email),
    CONSTRAINT fk_mahasiswa_pengguna FOREIGN KEY (id_pengguna)
        REFERENCES pengguna (id_pengguna) ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT fk_mahasiswa_pembimbing FOREIGN KEY (nip_pembimbing)
        REFERENCES dosen (nip) ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT fk_mahasiswa_pa FOREIGN KEY (nip_pa)
        REFERENCES dosen (nip) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE pengajuan_kp (
    id_pengajuan      INT(11)      NOT NULL AUTO_INCREMENT,
    nim               VARCHAR(15)  NOT NULL,
    nip_pa            VARCHAR(20)  NOT NULL,
    judul_kp          VARCHAR(200) NOT NULL,
    nama_instansi     VARCHAR(150) NOT NULL,
    alamat_instansi   VARCHAR(255) NOT NULL,
    tanggal_mulai     DATE         NOT NULL,
    tanggal_selesai   DATE         NOT NULL,
    tanggal_pengajuan DATETIME     NOT NULL,
    status            ENUM('Menunggu','Disetujui','Ditolak') NOT NULL DEFAULT 'Menunggu',
    catatan           TEXT         NULL,
    tanggal_keputusan DATETIME     NULL,
    PRIMARY KEY (id_pengajuan),
    KEY idx_pengajuan_nim (nim),
    KEY idx_pengajuan_pa (nip_pa),
    CONSTRAINT fk_pengajuan_mahasiswa FOREIGN KEY (nim)
        REFERENCES mahasiswa (nim) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_pengajuan_dosen FOREIGN KEY (nip_pa)
        REFERENCES dosen (nip) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE bimbingan (
    id_bimbingan      INT(11)      NOT NULL AUTO_INCREMENT,
    nim               VARCHAR(15)  NOT NULL,
    nip_pembimbing    VARCHAR(20)  NOT NULL,
    tanggal_bimbingan DATE         NOT NULL,
    topik             VARCHAR(200) NOT NULL,
    hasil_bimbingan   TEXT         NULL,
    status            ENUM('Diajukan','Dikonfirmasi','Selesai') NOT NULL DEFAULT 'Diajukan',
    PRIMARY KEY (id_bimbingan),
    KEY idx_bimbingan_nim (nim),
    KEY idx_bimbingan_dosen (nip_pembimbing),
    CONSTRAINT fk_bimbingan_mahasiswa FOREIGN KEY (nim)
        REFERENCES mahasiswa (nim) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_bimbingan_dosen FOREIGN KEY (nip_pembimbing)
        REFERENCES dosen (nip) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE sidang (
    id_sidang         INT(11)      NOT NULL AUTO_INCREMENT,
    nim               VARCHAR(15)  NOT NULL,
    nip_penguji       VARCHAR(20)  NULL,
    tanggal_pengajuan DATETIME     NOT NULL,
    tanggal_sidang    DATE         NULL,
    ruang             VARCHAR(50)  NULL,
    status            ENUM('Diajukan','Berlangsung','Menunggu Koordinator','Lulus','Tidak Lulus') NOT NULL DEFAULT 'Diajukan',
    PRIMARY KEY (id_sidang),
    UNIQUE KEY uq_sidang_nim (nim),
    KEY idx_sidang_penguji (nip_penguji),
    CONSTRAINT fk_sidang_mahasiswa FOREIGN KEY (nim)
        REFERENCES mahasiswa (nim) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_sidang_penguji FOREIGN KEY (nip_penguji)
        REFERENCES dosen (nip) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE nilai_sidang (
    id_nilai      INT(11)       NOT NULL AUTO_INCREMENT,
    id_sidang     INT(11)       NOT NULL,
    nip           VARCHAR(20)   NOT NULL,
    peran_dosen   ENUM('PA','Pembimbing','Penguji') NOT NULL,
    nilai         DECIMAL(5,2)  NOT NULL,
    tanggal_input DATETIME      NOT NULL,
    PRIMARY KEY (id_nilai),
    UNIQUE KEY uq_nilai_sidang_peran (id_sidang, peran_dosen),
    KEY idx_nilai_dosen (nip),
    CONSTRAINT fk_nilai_sidang FOREIGN KEY (id_sidang)
        REFERENCES sidang (id_sidang) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_nilai_dosen FOREIGN KEY (nip)
        REFERENCES dosen (nip) ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT ck_nilai_rentang CHECK (nilai >= 0 AND nilai <= 100)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE rekap_nilai (
    id_rekap               INT(11)      NOT NULL AUTO_INCREMENT,
    id_sidang              INT(11)      NOT NULL,
    id_koordinator         INT(11)      NOT NULL,
    nilai_praktik_lapangan DECIMAL(5,2) NOT NULL,
    nilai_akhir            DECIMAL(5,2) NOT NULL,
    status_kelulusan       ENUM('Lulus','Tidak Lulus') NOT NULL,
    tanggal_rekap          DATETIME     NOT NULL,
    PRIMARY KEY (id_rekap),
    UNIQUE KEY uq_rekap_sidang (id_sidang),
    KEY idx_rekap_koordinator (id_koordinator),
    CONSTRAINT fk_rekap_sidang FOREIGN KEY (id_sidang)
        REFERENCES sidang (id_sidang) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_rekap_koordinator FOREIGN KEY (id_koordinator)
        REFERENCES koordinator (id_koordinator) ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT ck_rekap_praktik CHECK (nilai_praktik_lapangan >= 0 AND nilai_praktik_lapangan <= 100)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE notifikasi (
    id_notifikasi  INT(11)      NOT NULL AUTO_INCREMENT,
    id_pengguna    INT(11)      NOT NULL,
    pesan          VARCHAR(255) NOT NULL,
    sudah_dibaca   TINYINT(1)   NOT NULL DEFAULT 0,
    tanggal_dibuat DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id_notifikasi),
    KEY idx_notifikasi_pengguna (id_pengguna),
    CONSTRAINT fk_notifikasi_pengguna FOREIGN KEY (id_pengguna)
        REFERENCES pengguna (id_pengguna) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
