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

-- Dumping structure for table public.ref_pekerjaan
CREATE TABLE IF NOT EXISTS "ref_pekerjaan" (
	"rpk_kode" VARCHAR(5) NOT NULL,
	"rpk_nama" VARCHAR(60) NULL DEFAULT NULL::character varying,
	"rpk_nourut" BIGINT NULL DEFAULT NULL,
	"rpk_isaktif" CHAR(1) NULL DEFAULT NULL::bpchar,
	"rpk_lastupdate" TIMESTAMP NULL DEFAULT NULL,
	"rpk_userupdate" BIGINT NULL DEFAULT NULL,
	"ref_status_rm_rsr_kode" VARCHAR(5) NULL DEFAULT NULL::character varying,
	"rpk_jenis_pekerjaan" CHAR(1) NULL DEFAULT NULL::bpchar,
	PRIMARY KEY ("rpk_kode")
);

-- Dumping data for table public.ref_pekerjaan: -1 rows
INSERT INTO "ref_pekerjaan" ("rpk_kode", "rpk_nama", "rpk_nourut", "rpk_isaktif", "rpk_lastupdate", "rpk_userupdate", "ref_status_rm_rsr_kode", "rpk_jenis_pekerjaan") VALUES
	('01', 'Pegawai Swasta', 1, '1', '2013-10-31 14:11:08', 42, '20', NULL),
	('02', 'Pegawai Negeri', 2, '1', '2013-10-31 14:11:08', 42, '20', NULL),
	('03', 'Wiraswasta', 4, '1', '2013-10-31 14:11:08', 42, '20', NULL),
	('04', 'Ibu Rumah Tangga/ House Wife', 5, '1', '2013-10-31 14:11:08', 42, '20', NULL),
	('05', 'Pensiunan', 6, '1', '2013-10-31 14:11:08', 42, '20', NULL),
	('06', 'Petani', 7, '1', '2013-10-31 14:11:08', 42, '20', NULL),
	('07', 'Pedagang', 8, '1', '2013-10-31 14:11:08', 42, '20', NULL),
	('08', 'Nelayan', 9, '1', '2013-10-31 14:11:08', 42, '20', NULL),
	('09', 'Pelajar', 10, '1', '2013-10-31 14:11:08', 42, '20', NULL),
	('10', 'Mahasiswa', 11, '1', '2013-10-31 14:11:08', 42, '20', NULL),
	('11', 'Tidak Bekerja', 12, '1', '2013-10-31 14:11:08', 42, '20', NULL),
	('12', 'Dokter', 13, '1', '2013-10-31 14:11:08', 42, '20', NULL),
	('13', 'Veteran', 14, '1', '2013-10-31 14:11:08', 42, '20', NULL),
	('14', 'BUMN', 15, '1', '2013-10-31 14:11:08', 42, '20', NULL),
	('15', 'TNI/ POLRI', 16, '0', '2013-10-31 14:11:08', 42, '20', NULL),
	('16', 'Pek Lepas/ Buruh', 17, '1', '2013-10-31 14:11:08', 42, '20', NULL),
	('17', 'Profesional', 18, '1', '2013-10-31 14:11:08', 42, '20', NULL),
	('18', 'Belum Tahu', 19, '1', '2013-10-31 14:11:08', 42, '20', NULL),
	('19', 'Dibawah Umur', 20, '1', '2013-11-26 00:00:00', 42, '20', NULL),
	('20', 'Konsultan', 21, '1', '2013-11-26 14:46:00', 42, '20', NULL),
	('21', 'Pamong', 22, '1', '2013-11-26 14:51:46', 42, '20', NULL),
	('22', 'Dosen', 23, '1', '2014-05-05 15:40:24', 42, '20', NULL),
	('23', 'HONORER', 24, '1', '2014-05-05 15:40:24', 42, '20', NULL),
	('24', 'Guru', 25, '1', '2017-01-23 14:38:08', 42, '20', NULL),
	('25', 'Gubernur DI Yogyakarta', 26, '1', '2017-01-23 14:38:08', 765, '20', NULL),
	('26', 'Wakil Gubernur DI Yogyakarta', 27, '1', '2017-07-13 12:40:28', 745, '20', NULL),
	('27', 'Belum Bekerja', 28, '1', '2017-10-06 15:21:09', 744, '20', NULL),
	('28', 'Dokter Gigi', 29, '1', '2022-01-10 10:29:17', 751, '20', NULL),
	('29', 'Perawat', 30, '1', '2022-01-10 10:29:17', 749, '20', NULL),
	('30', 'Peneliti', 31, '1', '2022-09-06 12:01:36', 1324, '20', NULL),
	('31', 'Pegawai PPPK', 32, '1', '2022-09-06 12:01:36', 761, '20', NULL),
	('32', 'Notaris', 33, '1', '2022-09-06 12:01:36', 751, '44', NULL),
	('33', 'Wartawan', 34, '1', '2022-09-06 12:01:36', 6569, '45', NULL),
	('34', 'TNI AD', 35, '1', '2024-01-30 11:36:21', 744, '20', NULL),
	('35', 'TNI AL', 36, '1', '2024-01-30 11:36:21', 744, '20', NULL),
	('36', 'TNI AU', 37, '1', '2024-01-30 11:36:21', 744, '20', NULL),
	('37', 'POLRI', 38, '1', '2024-01-30 11:38:05', 744, '20', NULL),
	('38', 'Apoteker', 39, '1', '2024-09-07 10:31:38', 6571, '20', NULL),
	('39', 'Bidan', 40, '1', '2024-09-12 09:14:18', 1324, '20', NULL),
	('40', 'Pegawai Negeri/ASN Kementrian Kesehatan', 3, '1', '2025-02-03 08:01:18', 42, '20', '5');

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
