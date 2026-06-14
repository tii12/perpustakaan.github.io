-- ============================================================
-- SQL Dump: if0_42128208_perpustakaan
-- Dibuat dari: file .ibd (InnoDB raw data)
-- Tanggal: 2026-06-08
-- ============================================================

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";
SET NAMES utf8mb4;

-- ============================================================
-- Database
-- ============================================================
CREATE DATABASE IF NOT EXISTS `if0_42128208_perpustakaan`
  DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `if0_42128208_perpustakaan`;

-- ============================================================
-- Tabel: tbl_rak
-- ============================================================
DROP TABLE IF EXISTS `tbl_rak`;
CREATE TABLE `tbl_rak` (
  `id_rak` varchar(10) NOT NULL,
  `nama_rak` varchar(100) NOT NULL,
  PRIMARY KEY (`id_rak`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `tbl_rak` (`id_rak`, `nama_rak`) VALUES
('RAK001', 'rakb3'),
('RAK002', 'Mawar'),
('RAK003', 'Melati'),
('RAK004', 'melati 01'),
('RAK005', 'Rak Mawar'),
('RAK006', 'Rak Melati');

-- ============================================================
-- Tabel: tbl_kategori
-- ============================================================
DROP TABLE IF EXISTS `tbl_kategori`;
CREATE TABLE `tbl_kategori` (
  `id_kategori` varchar(10) NOT NULL,
  `nama_kategori` varchar(100) NOT NULL,
  PRIMARY KEY (`id_kategori`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `tbl_kategori` (`id_kategori`, `nama_kategori`) VALUES
('KAT001', 'Si Kancil'),
('KAT002', 'Ide Cemerlang');

-- ============================================================
-- Tabel: tbl_admin
-- ============================================================
DROP TABLE IF EXISTS `tbl_admin`;
CREATE TABLE `tbl_admin` (
  `id_admin` varchar(10) NOT NULL,
  `nama_admin` varchar(100) NOT NULL,
  `username` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  PRIMARY KEY (`id_admin`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `tbl_admin` (`id_admin`, `nama_admin`, `username`, `password`) VALUES
('ADM000', 'Developer', 'developer', '$2y$10$BtHHWFXmLuhnP79ievN58O8EivCDmojcmNDivaVhmIlBQNSiqr9Ku'),
('ADM001', 'tea', 'tea', '$2y$12$//giV7TTOG7gzR7WuqhVn..olaXksvZNaHrO5rveB3Eez88/ROArS'),
('ADM002', 'yoi', 'yoi', '$2y$12$fvyz8UqsrG2LYVudrICtKeS2TxHFbDyq3mdh8lbAftBSs0j3cromu'),
('ADM003', 'teadangledis', 'teadangledis', '$2y$12$kmFB7cMKL3QFrDxfo9mb.esj2CaVHaKrYTJ/XldkIDhMtMIAcEgHm'),
('ADM004', 'admin04', 'admin04', '$2y$12$XNGXNQJCCed5Akx/Q602j.CailoF0QyeN1cAH0WqdX4eIgjwM7xUO'),
('ADM005', 'yose', 'yose', '$2y$12$ZZrtCPDHlwDO.Tppx.voFuzbH9u4OAHtdkbCmG3iBzr1SI3T3R80.'),
('ADM006', 'tea', 'tea2', '$2y$12$zqzEzCyKuPqZen25vH85L.jlZXnS.n.g9n/CMOhRHGwVgyODxEspm');

-- ============================================================
-- Tabel: tbl_anggota
-- ============================================================
DROP TABLE IF EXISTS `tbl_anggota`;
CREATE TABLE `tbl_anggota` (
  `id_anggota` varchar(10) NOT NULL,
  `nama_anggota` varchar(100) NOT NULL,
  `no_hp` varchar(20) DEFAULT NULL,
  `alamat` text DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `kota` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`id_anggota`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `tbl_anggota` (`id_anggota`, `nama_anggota`, `no_hp`, `alamat`, `email`, `password`, `kota`) VALUES
('AGT001', 'yoi',          '0890298384747', 'paris',    'tauygddu@gmail.com',   '$2y$12$s/c4cgLFUiZP1Es7Ki1Ifu0KIFJlm8eJBuwP99.IWcms7zkgJ4QJu', 'singkawang'),
('AGT002', 'ret',          '099349898',     NULL,       'rettauygddu@gmail.com','$2y$12$KPS6IFmPG0SI6KlpSa6Phe1xgUztGV.jM5yjMZkVi5Tf5IzVrafhy', NULL),
('AGT003', 'ts',           '98985',         NULL,       'ts@gmail.com',         '$2y$12$THgXHoADUS9626DH5R/a3utOmS/b3REW3pFKyNKpvtNXEoBft70k.',  NULL),
('AGT004', 'yosi septia',  '089561234509',  'paris 2',  'yosi@gmail.com',       '$2y$12$tXJefuRxgfIOYUl4w6CsRu2D9kEB4le6EwRtR3NR03dCJZa5smgvm',  NULL),
('AGT005', 'Gabriel Ananta','089761237779', 'Sepakat 2','Gabriel@gmail.com',    '$2y$12$qfORZ9/.wpeNJugI.Wf9nuSTmP57OjKXf3rdNS6.neLEKnwHXNtiW',  NULL),
('AGT006', 'yosef',        '083456789999',  'merpati 1','ayam@gmail.com',       '$2y$12$dIroxxYXAXIvCOgQPekOGOhVOzWB/z5hAYjwe0hh66U6ac0eTQ4ru',  NULL),
('AGT007', 'sinta purnama','089991233333',  'sepakat 2','sinta12@gmail.com',    '$2y$12$V01Qgaw32IwqH57LSScacOmcb5cK/0jMjH3KuLsg7O1F9UN9rmV/6',  NULL),
('AGT008', 'catur rifai',  '0899991222333', 'sintang',  'catur@gmail.com',      '$2y$12$cHCX0ZWE2Iu9zKF3P/.htOW/vocssFv/G.q/YMw5CQRSbhTkRsgxC',  NULL),
('AGT009', 'cika viana',   '0899912334567', 'reformasi','cika@gmail.com',       '$2y$12$DKXgS.RFeF5tWBociQJpgOGlVs7HJfs3dI2Ol6bVwG5AverU8PgGW',  NULL);

-- ============================================================
-- Tabel: tbl_buku
-- ============================================================
DROP TABLE IF EXISTS `tbl_buku`;
CREATE TABLE `tbl_buku` (
  `id_buku` varchar(10) NOT NULL,
  `judul_buku` varchar(200) NOT NULL,
  `penulis` varchar(100) DEFAULT NULL,
  `penerbit` varchar(100) DEFAULT NULL,
  `tahun_terbit` varchar(10) DEFAULT NULL,
  `id_kategori` varchar(10) DEFAULT NULL,
  `keterangan` varchar(100) DEFAULT NULL,
  `id_rak` varchar(10) DEFAULT NULL,
  `cover_buku` varchar(255) DEFAULT NULL,
  `file_buku` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id_buku`),
  KEY `id_kategori` (`id_kategori`),
  KEY `id_rak` (`id_rak`),
  CONSTRAINT `fk_buku_kategori` FOREIGN KEY (`id_kategori`) REFERENCES `tbl_kategori` (`id_kategori`),
  CONSTRAINT `fk_buku_rak` FOREIGN KEY (`id_rak`) REFERENCES `tbl_rak` (`id_rak`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `tbl_buku` (`id_buku`, `judul_buku`, `penulis`, `penerbit`, `tahun_terbit`, `id_kategori`, `keterangan`, `id_rak`, `cover_buku`, `file_buku`) VALUES
('B00001', 'Ayam Makan Ikan',      'Rois',  NULL, 'Juni2024', 'KAT001', 'berhasil', 'RAK004', 'Cover-Buku-260504093913.jpg', 'E-Book-260504093655.pdf'),
('BKU002', 'Masak',                'Yopi',  'Yunus', '2022',  'KAT002', 'okeee',   'RAK004', 'Cover-Buku-260511154132.jpg', 'E-Book-260511154132.pdf'),
('BKU003', 'Kancil Yang Cerdas',   'Simon', 'Sinta', '2019',  'KAT001', 'okeee',   'RAK005', 'Cover-Buku-260517051629.jpg', 'E-Book-260517051629.pdf');

-- ============================================================
-- Tabel: tbl_peminjaman
-- ============================================================
DROP TABLE IF EXISTS `tbl_peminjaman`;
CREATE TABLE `tbl_peminjaman` (
  `id_peminjaman` varchar(20) NOT NULL,
  `id_anggota` varchar(10) DEFAULT NULL,
  `tgl_pinjam` varchar(20) DEFAULT NULL,
  `status` varchar(20) DEFAULT NULL,
  PRIMARY KEY (`id_peminjaman`),
  KEY `id_anggota` (`id_anggota`),
  CONSTRAINT `fk_peminjaman_anggota` FOREIGN KEY (`id_anggota`) REFERENCES `tbl_anggota` (`id_anggota`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `tbl_peminjaman` (`id_peminjaman`, `id_anggota`, `tgl_pinjam`, `status`) VALUES
('260511135242', 'AGT005', '2026-05-11', 'Berjalan'),
('260511142106', 'AGT006', '2026-05-11', 'Berjalan'),
('260517062417', 'AGT007', '2026-05-17', 'Berjalan'),
('260517063132', 'AGT007', '2026-05-17', 'Berjalan'),
('260517114530', 'AGT008', '2026-05-17', 'Berjalan'),
('260517115917', 'AGT009', '2026-05-17', 'Berjalan');

-- ============================================================
-- Tabel: tbl_detail_peminjaman
-- ============================================================
DROP TABLE IF EXISTS `tbl_detail_peminjaman`;
CREATE TABLE `tbl_detail_peminjaman` (
  `id_peminjaman` varchar(20) NOT NULL,
  `id_buku` varchar(10) NOT NULL,
  PRIMARY KEY (`id_peminjaman`, `id_buku`),
  KEY `id_buku` (`id_buku`),
  CONSTRAINT `fk_detail_peminjaman` FOREIGN KEY (`id_peminjaman`) REFERENCES `tbl_peminjaman` (`id_peminjaman`),
  CONSTRAINT `fk_detail_buku` FOREIGN KEY (`id_buku`) REFERENCES `tbl_buku` (`id_buku`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `tbl_detail_peminjaman` (`id_peminjaman`, `id_buku`) VALUES
('260511135242', 'B00001'),
('260511142106', 'B00001'),
('260517062417', 'B00001'),
('260517062417', 'BKU002'),
('260517063132', 'B00001'),
('260517114530', 'B00001'),
('260517115917', 'BKU002');

-- ============================================================
-- Tabel: tbl_pengembalian
-- (tabel pengembalian kosong berdasarkan data .ibd)
-- ============================================================
DROP TABLE IF EXISTS `tbl_pengembalian`;
CREATE TABLE `tbl_pengembalian` (
  `id_pengembalian` varchar(20) NOT NULL,
  `id_peminjaman` varchar(20) DEFAULT NULL,
  `tgl_kembali` date DEFAULT NULL,
  `denda` decimal(10,2) DEFAULT 0.00,
  `keterangan` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id_pengembalian`),
  KEY `id_peminjaman` (`id_peminjaman`),
  CONSTRAINT `fk_pengembalian_peminjaman` FOREIGN KEY (`id_peminjaman`) REFERENCES `tbl_peminjaman` (`id_peminjaman`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- (Tidak ada data pengembalian)

-- ============================================================
-- Tabel: tbl_temp_peminjaman
-- (tabel temp kosong berdasarkan data .ibd)
-- ============================================================
DROP TABLE IF EXISTS `tbl_temp_peminjaman`;
CREATE TABLE `tbl_temp_peminjaman` (
  `id_temp` int(11) NOT NULL AUTO_INCREMENT,
  `id_anggota` varchar(10) DEFAULT NULL,
  `id_buku` varchar(10) DEFAULT NULL,
  `tgl_pinjam` date DEFAULT NULL,
  PRIMARY KEY (`id_temp`),
  KEY `id_anggota` (`id_anggota`),
  KEY `id_buku` (`id_buku`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- (Tidak ada data temp)

COMMIT;
