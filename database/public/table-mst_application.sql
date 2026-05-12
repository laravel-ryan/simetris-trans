-- --------------------------------------------------------
-- Host:                         127.0.0.1
-- Server version:               PostgreSQL 18.3 on x86_64-windows, compiled by msvc-19.44.35223, 64-bit
-- Server OS:                    
-- HeidiSQL Version:             12.17.0.7270
-- --------------------------------------------------------

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES  */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

-- Dumping structure for table public.mst_application
CREATE TABLE IF NOT EXISTS "mst_application" (
	"ma_id" INTEGER NOT NULL,
	"ma_nama" VARCHAR(60) NULL DEFAULT NULL::character varying,
	"ma_keterangan" VARCHAR(200) NULL DEFAULT NULL::character varying,
	"ma_lastupdate" TIMESTAMP NULL DEFAULT NULL,
	"ma_userupdate" INTEGER NULL DEFAULT NULL,
	"ma_kode_warna" VARCHAR(25) NULL DEFAULT NULL::character varying,
	"ma_nama_folder" VARCHAR(50) NULL DEFAULT NULL::character varying,
	"ma_isaktif" CHAR(1) NOT NULL,
	"ma_urutan" INTEGER NULL DEFAULT NULL,
	"ma_server" VARCHAR(50) NULL DEFAULT NULL::character varying,
	"ma_jenis_aplikasi" CHAR(1) NULL DEFAULT NULL::bpchar,
	PRIMARY KEY ("ma_id")
);

-- Dumping data for table public.mst_application: -1 rows
INSERT INTO "mst_application" ("ma_id", "ma_nama", "ma_keterangan", "ma_lastupdate", "ma_userupdate", "ma_kode_warna", "ma_nama_folder", "ma_isaktif", "ma_urutan", "ma_server", "ma_jenis_aplikasi") VALUES
	(1, 'INSTALASI FARMASI', 'Aplikasi Instalasi Farmasi', '2013-05-22 15:10:43', 42, 'FFFFFF|044149|00C2FF', 'farmasi', '0', NULL, NULL, '1'),
	(2, 'KEUANGAN', 'Aplikasi Keuangan', '2013-05-22 15:12:00', 42, NULL, 'keuangan', '0', NULL, NULL, '1'),
	(3, 'PELAYANAN', 'Aplikasi Pelayanan', '2013-05-22 15:13:40', 42, '000000|AF7000|FFFF00', 'pelayanan', '0', NULL, NULL, '1'),
	(4, 'PELAYANAN PENUNJANG', 'Aplikasi Penunjang', '2013-05-22 15:13:42', 42, NULL, 'pelayanan_penunjang', '0', NULL, NULL, '1'),
	(5, 'PEMBAYARAN', 'Aplikasi Pembayaran atau Kasir', '2013-05-22 15:13:44', 42, 'FFFFFF|082B0F|00C728', 'kasir', '0', NULL, NULL, '1'),
	(6, 'REGISTRASI', 'Aplikasi Registrasi', '2013-05-22 15:13:46', 42, 'FFFFFF|770000|FF0000', 'registrasi', '0', NULL, NULL, '1'),
	(7, 'SUMBER DAYA MANUSIA', 'Aplikasi Sumber Daya Manusia', '2013-05-22 15:13:48', 42, NULL, 'sdm', '0', NULL, NULL, '1'),
	(8, 'ADMINISTRASI', 'Aplikasi Administrasi', '2013-05-22 03:10:00', 42, NULL, 'administrasi|master|referensi', '1', NULL, NULL, '1'),
	(9, 'ELEKTRONIK MEDICAL RECORD (EMR)', 'Aplikasi EMR', '2013-05-22 03:10:00', 42, NULL, 'emr', '0', NULL, NULL, '1'),
	(10, 'FORENSIK', 'Aplikasi Forensik', '2013-05-22 03:10:00', 42, '4682B4', 'forensik', '0', NULL, NULL, '1'),
	(11, 'INSTALASI GIZI', 'Aplikasi Instalasi Gizi', '2013-10-28 15:30:55', 42, NULL, 'gizi', '0', NULL, NULL, '1'),
	(12, 'MONITORING DAN CETAK', 'Aplikasi Monitoring dan Cetak', '2013-10-28 16:56:34', 42, NULL, 'monitoring_cetak', '0', NULL, NULL, '1'),
	(13, 'REKAM MEDIS', 'Aplikasi Rekam Medis', '2013-10-29 15:53:45', 42, 'FFFFFF|AF7000|FFFF00', 'rekam_medis', '0', NULL, NULL, '1'),
	(14, 'PORTAL RS BACKOFFFICE', 'Aplikasi Portal Rumah Sakit Backoffice', '2013-10-29 15:53:45', 42, NULL, 'portal_rs_bo', '0', NULL, NULL, '1'),
	(15, 'DASHBOARD', 'Aplikasi Dashboard', '2013-10-29 15:53:45', 42, NULL, 'main', '0', NULL, NULL, '1'),
	(16, 'MUTU DAN KINERJA PPA', 'Aplikasi Mutu dan Kinerja PPA', '2014-03-07 09:52:24', 42, NULL, 'mutu', '0', NULL, NULL, '1'),
	(17, 'PNO', 'Aplikasi PNO', '2014-03-07 09:52:24', 42, NULL, 'pno', '0', NULL, NULL, '1'),
	(18, 'E-PRESCRIBING', 'E-PRESSCRIBING', '2014-03-07 09:52:24', 42, NULL, 'emr', '0', NULL, NULL, '1'),
	(19, 'ASUHAN KEPERAWATAN DAN PPA', 'ASUHAN KEPERAWATAN DAN PPA', '2014-03-07 09:52:24', 42, NULL, 'keperawatan', '0', NULL, NULL, '1'),
	(20, 'HOMECARE', 'Aplikasi Homecare', '2014-06-12 13:56:53', 42, NULL, 'homecare', '0', NULL, NULL, '1'),
	(21, 'EXECUTIVE SUMMARY REPORT', 'Aplikasi Laporan', '2014-08-21 17:46:13', 42, NULL, 'esr', '0', NULL, NULL, '1'),
	(22, 'JASA PELAYANAN', 'Aplikasi Jasa Pelayanan', '2014-09-09 13:46:01', 42, NULL, 'jasa_pelayanan', '0', NULL, NULL, '1'),
	(23, 'E-WATCH', 'Aplikasi e-watch', '2014-11-28 08:42:14', 42, NULL, 'ewatch', '0', NULL, NULL, '2'),
	(24, 'AKUNTANSI', 'Aplikasi Akuntansi', '2015-01-06 08:43:01', 42, '000000|adce6c|adce6c', 'akuntansi', '0', NULL, NULL, '1'),
	(25, 'PENGADAAN DAN PENGELOLAAN ASET', 'Aplikasi Pengadaan dan Pengelolaan Aset', '2015-08-06 11:14:29', 42, NULL, 'aset', '0', NULL, NULL, '1'),
	(26, 'PENGELOLAAN ANGGARAN', 'Aplikasi Pengelolaan Anggaran', '2015-08-06 11:14:29', 42, NULL, 'anggaran', '0', NULL, NULL, '1'),
	(27, 'PELATIHAN TERPADU (SIPADU)', 'PELATIHAN TERPADU (SIPADU)', '2015-10-22 14:15:15', 42, NULL, 'diklat_diklit', '0', NULL, NULL, '1'),
	(28, 'SIMETRIS ONLINE', 'SIMETRIS ONLINE', '2016-02-02 11:15:47', 42, NULL, 'simetris_online', '0', NULL, NULL, '2'),
	(29, 'HUKORMAS DAN KERJASAMA', 'HUKORMAS DAN KERJASAMA', '2016-04-08 10:52:15', 42, NULL, 'mou', '0', NULL, NULL, '1'),
	(30, 'E-OFFICE', 'Aplikasi e-office', '2016-07-14 14:13:38', 42, NULL, 'e-office', '0', NULL, NULL, '1'),
	(31, 'UPTD', 'Aplikasi UPTD (Unit Pelayanan Transfusi Darah)', '2016-11-17 09:48:10', 42, NULL, 'uptd', '1', NULL, NULL, '1'),
	(32, 'ANTIBIOGRAM', 'ANTIBIOGRAM', '2017-02-07 08:28:08', 42, NULL, 'antibiogram', '0', NULL, NULL, '2'),
	(33, 'HASIL LABORATORIUM', 'HASIL LABORATORIUM', '2017-02-07 08:28:08', 42, NULL, 'hasil_lab', '0', NULL, NULL, '2'),
	(34, 'ANDROID', 'ANDROID', '2017-02-07 08:42:45', 42, NULL, 'android', '0', NULL, NULL, '2'),
	(35, 'E-OFFICE ONLINE', 'E-OFFICE ONLINE', '2017-02-07 08:42:45', 42, NULL, 'e-office-online', '0', NULL, NULL, '2'),
	(36, 'SIPMAS', 'SIPMAS', '2017-03-31 10:13:31', 42, NULL, 'e-online-online', '0', NULL, NULL, '2'),
	(37, 'CSSD', 'CSSD', '2018-01-18 08:42:21', 42, NULL, 'cssd', '0', NULL, NULL, '1'),
	(38, 'BINATU', 'BINATU', '2018-01-18 08:42:21', 42, NULL, 'binatu', '0', NULL, NULL, '1'),
	(39, 'DASHBOARD ONLINE', 'DASHBOARD ONLINE', '2018-09-24 09:07:09', 42, NULL, NULL, '0', NULL, NULL, '2'),
	(40, 'REGISTRY PASIEN KHUSUS', 'REGISTRY PASIEN KHUSUS', '2020-01-20 09:54:31', 42, NULL, 'register', '0', NULL, NULL, '2'),
	(41, 'FRIDA', 'FRIDA', '2020-01-20 09:54:31', 42, NULL, 'frida', '0', NULL, NULL, '2'),
	(42, 'DSS', 'DSS', '2021-08-09 08:59:13', 42, NULL, 'dss', '0', NULL, NULL, '2'),
	(43, 'KEDOKTERAN NUKLIR', 'KEDOKTERAN NUKLIR', '2025-09-29 09:05:53', 42, NULL, 'kedokteran_nuklir', '0', NULL, NULL, '1');

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
