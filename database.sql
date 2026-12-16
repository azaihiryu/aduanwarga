-- Basis Data: Sistem Pengaduan Masyarakat Berbasis Web
-- Lingkungan: RT 02 RW 11 Kelurahan Kebon Kangkung
-- Kompatibel dengan MySQL 5.7+ / MySQL 8.0+ / MariaDB 10.4+ (XAMPP)
-- Cara impor: Buka phpMyAdmin -> tab Import -> pilih file database.sql -> Go

CREATE DATABASE IF NOT EXISTS `aduan_warga`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `aduan_warga`;

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS `permintaan_reset_sandi`;
DROP TABLE IF EXISTS `respons_penerima`;
DROP TABLE IF EXISTS `penerusan_aduan`;
DROP TABLE IF EXISTS `tindak_lanjut_aduan`;
DROP TABLE IF EXISTS `riwayat_status_aduan`;
DROP TABLE IF EXISTS `aduan`;
DROP TABLE IF EXISTS `pengguna`;

CREATE TABLE `pengguna` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `nama_lengkap` VARCHAR(120) NOT NULL,
  `alamat` VARCHAR(255) NOT NULL DEFAULT '',
  `nomor_telepon` VARCHAR(20) NOT NULL,
  `kata_sandi_hash` VARCHAR(255) NOT NULL,
  `peran` ENUM('warga', 'admin_rt', 'ketua_rw', 'linmas', 'kepolisian') NOT NULL DEFAULT 'warga',
  `status_aktif` TINYINT(1) NOT NULL DEFAULT 1,
  `dibuat_oleh` INT UNSIGNED NULL DEFAULT NULL,
  `dibuat_pada` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `diperbarui_pada` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_pengguna_telepon` (`nomor_telepon`),
  KEY `idx_pengguna_peran_aktif` (`peran`, `status_aktif`),
  CONSTRAINT `fk_pengguna_pembuat`
    FOREIGN KEY (`dibuat_oleh`) REFERENCES `pengguna` (`id`)
    ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `aduan` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `kode_aduan` VARCHAR(32) NOT NULL,
  `pelapor_id` INT UNSIGNED NOT NULL,
  `judul` VARCHAR(150) NOT NULL,
  `kategori` ENUM(
    'keributan',
    'ketertiban_keamanan',
    'lingkungan_kebersihan',
    'fasilitas_umum',
    'lainnya'
  ) NOT NULL,
  `uraian` TEXT NOT NULL,
  `lokasi_kejadian` VARCHAR(200) NOT NULL,
  `waktu_kejadian` DATETIME NOT NULL,
  `status` ENUM('Diterima', 'Diproses', 'Diteruskan', 'Selesai') NOT NULL DEFAULT 'Diterima',
  `tujuan_penerusan` ENUM('ketua_rw', 'linmas', 'kepolisian', 'belum_ditentukan') NULL DEFAULT NULL,
  `waktu_pengiriman` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `waktu_pembaruan` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_aduan_kode` (`kode_aduan`),
  KEY `idx_aduan_pelapor` (`pelapor_id`),
  KEY `idx_aduan_status` (`status`),
  KEY `idx_aduan_penerusan` (`tujuan_penerusan`),
  KEY `idx_aduan_waktu_kirim` (`waktu_pengiriman`),
  CONSTRAINT `fk_aduan_pelapor`
    FOREIGN KEY (`pelapor_id`) REFERENCES `pengguna` (`id`)
    ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `riwayat_status_aduan` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `aduan_id` INT UNSIGNED NOT NULL,
  `status_lama` ENUM('Diterima', 'Diproses', 'Diteruskan', 'Selesai') NULL DEFAULT NULL,
  `status_baru` ENUM('Diterima', 'Diproses', 'Diteruskan', 'Selesai') NOT NULL,
  `diubah_oleh_id` INT UNSIGNED NOT NULL,
  `diubah_oleh_nama` VARCHAR(120) NOT NULL,
  `catatan` VARCHAR(255) NULL DEFAULT NULL,
  `dibuat_pada` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_riwayat_aduan` (`aduan_id`, `dibuat_pada`),
  CONSTRAINT `fk_riwayat_aduan`
    FOREIGN KEY (`aduan_id`) REFERENCES `aduan` (`id`)
    ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_riwayat_pengguna`
    FOREIGN KEY (`diubah_oleh_id`) REFERENCES `pengguna` (`id`)
    ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `tindak_lanjut_aduan` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `aduan_id` INT UNSIGNED NOT NULL,
  `pencatat_id` INT UNSIGNED NOT NULL,
  `pencatat_nama` VARCHAR(120) NOT NULL,
  `catatan` TEXT NOT NULL,
  `tampil_ke_pelapor` TINYINT(1) NOT NULL DEFAULT 1,
  `dibuat_pada` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_tindak_lanjut_aduan` (`aduan_id`, `dibuat_pada`),
  CONSTRAINT `fk_tindak_lanjut_aduan`
    FOREIGN KEY (`aduan_id`) REFERENCES `aduan` (`id`)
    ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_tindak_lanjut_pencatat`
    FOREIGN KEY (`pencatat_id`) REFERENCES `pengguna` (`id`)
    ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `penerusan_aduan` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `aduan_id` INT UNSIGNED NOT NULL,
  `tujuan_peran` ENUM('ketua_rw', 'linmas', 'kepolisian', 'belum_ditentukan') NOT NULL,
  `tujuan_keterangan` VARCHAR(150) NULL DEFAULT NULL,
  `tanggal_penerusan` DATE NOT NULL,
  `catatan_penerusan` TEXT NULL,
  `diteruskan_oleh_id` INT UNSIGNED NOT NULL,
  `diteruskan_oleh_nama` VARCHAR(120) NOT NULL,
  `dibuat_pada` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_penerusan_aduan` (`aduan_id`, `dibuat_pada`),
  KEY `idx_penerusan_tujuan` (`tujuan_peran`),
  CONSTRAINT `fk_penerusan_aduan`
    FOREIGN KEY (`aduan_id`) REFERENCES `aduan` (`id`)
    ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_penerusan_pengguna`
    FOREIGN KEY (`diteruskan_oleh_id`) REFERENCES `pengguna` (`id`)
    ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `respons_penerima` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `aduan_id` INT UNSIGNED NOT NULL,
  `penerima_id` INT UNSIGNED NOT NULL,
  `penerima_nama` VARCHAR(120) NOT NULL,
  `penerima_peran` ENUM('ketua_rw', 'linmas', 'kepolisian') NOT NULL,
  `isi_respons` TEXT NOT NULL,
  `dibuat_pada` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_respons_aduan` (`aduan_id`, `dibuat_pada`),
  CONSTRAINT `fk_respons_aduan`
    FOREIGN KEY (`aduan_id`) REFERENCES `aduan` (`id`)
    ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_respons_penerima`
    FOREIGN KEY (`penerima_id`) REFERENCES `pengguna` (`id`)
    ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `permintaan_reset_sandi` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `pengguna_id` INT UNSIGNED NOT NULL,
  `nomor_telepon` VARCHAR(20) NOT NULL,
  `catatan_pemohon` VARCHAR(255) NULL DEFAULT NULL,
  `kode_reset_hash` VARCHAR(255) NULL DEFAULT NULL,
  `status` ENUM('Menunggu', 'Kode Diterbitkan', 'Selesai', 'Ditolak') NOT NULL DEFAULT 'Menunggu',
  `diproses_oleh_id` INT UNSIGNED NULL DEFAULT NULL,
  `diproses_oleh_nama` VARCHAR(120) NULL DEFAULT NULL,
  `kedaluwarsa_pada` DATETIME NULL DEFAULT NULL,
  `dibuat_pada` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `diperbarui_pada` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_reset_pengguna_status` (`pengguna_id`, `status`),
  KEY `idx_reset_telepon` (`nomor_telepon`),
  CONSTRAINT `fk_reset_pengguna`
    FOREIGN KEY (`pengguna_id`) REFERENCES `pengguna` (`id`)
    ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_reset_admin`
    FOREIGN KEY (`diproses_oleh_id`) REFERENCES `pengguna` (`id`)
    ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Akun bawaan untuk pengujian setiap peran pada perangkat lain.
-- Kata sandi akun Admin RT dan Pihak Penerima: admin123
-- Kata sandi akun Warga contoh: warga123
-- Seluruh kata sandi tersimpan dalam bentuk hash bcrypt sesuai NFR-07.

INSERT INTO `pengguna` (`id`, `nama_lengkap`, `alamat`, `nomor_telepon`, `kata_sandi_hash`, `peran`, `status_aktif`, `dibuat_oleh`) VALUES
(1, 'Ketua RT 02 (Admin)', 'Sekretariat RT 02 RW 11, Kel. Kebon Kangkung', '081200000001', '$2y$10$7665diZ0wQ.j4Kt0C.sYdu6BuoHjnbGETAD03JqL9Y1Ff4BDrBELa', 'admin_rt', 1, NULL),
(2, 'Ketua RW 11', 'Sekretariat RW 11, Kel. Kebon Kangkung', '081200000002', '$2y$10$7665diZ0wQ.j4Kt0C.sYdu6BuoHjnbGETAD03JqL9Y1Ff4BDrBELa', 'ketua_rw', 1, 1),
(3, 'Petugas Linmas RT 02', 'Pos Keamanan RW 11, Kel. Kebon Kangkung', '081200000003', '$2y$10$7665diZ0wQ.j4Kt0C.sYdu6BuoHjnbGETAD03JqL9Y1Ff4BDrBELa', 'linmas', 1, 1),
(4, 'Bhabinkamtibmas Kebon Kangkung', 'Polsek Setempat Kel. Kebon Kangkung', '081200000004', '$2y$10$7665diZ0wQ.j4Kt0C.sYdu6BuoHjnbGETAD03JqL9Y1Ff4BDrBELa', 'kepolisian', 1, 1),
(5, 'Warga Contoh RT 02', 'Jl. Kebon Kangkung No. 12 RT 02 RW 11', '081200000005', '$2y$10$di75tkRKboEHRW1yQgeDKOfB14A/L1u/oafUCmu0gPH1p9n.DQYBK', 'warga', 1, NULL);

SET FOREIGN_KEY_CHECKS = 1;
