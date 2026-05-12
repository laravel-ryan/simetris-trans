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

-- Dumping structure for table public.ref_jenis_darah
CREATE TABLE IF NOT EXISTS "ref_jenis_darah" (
	"rjdrh_kode" VARCHAR(20) NOT NULL,
	"rjdrh_nama" VARCHAR(60) NULL DEFAULT NULL::character varying,
	"rjdrh_isaktif" CHAR(1) NULL DEFAULT NULL::bpchar,
	"rjdrh_lastupdate" TIMESTAMP NULL DEFAULT NULL,
	"rjdrh_userupdate" BIGINT NULL DEFAULT NULL,
	"rjdrh_jenis_waktu" CHAR(1) NULL DEFAULT NULL::bpchar,
	"rjdrh_masa_ed" BIGINT NULL DEFAULT NULL,
	"rjdrh_is_metode_apheresis" CHAR(1) NOT NULL,
	"rjdrh_parent" VARCHAR(20) NULL DEFAULT NULL::character varying,
	"rjdrh_level" BIGINT NULL DEFAULT NULL,
	"rjdrh_is_tambah_kantong" CHAR(1) NOT NULL,
	"rjdrh_kode_wash" VARCHAR(20) NULL DEFAULT NULL::character varying,
	"rjdrh_label_suhu" VARCHAR(100) NULL DEFAULT NULL::character varying,
	"rjdrh_kriteria_tgl_ed" CHAR(1) NULL DEFAULT NULL::bpchar,
	"rjdrh_singkatan" VARCHAR(10) NULL DEFAULT NULL::character varying,
	"rjdrh_berat_jenis" NUMERIC(7,3) NULL DEFAULT NULL::numeric,
	"rjdrh_jenis" CHAR(1) NULL DEFAULT NULL::bpchar
);

-- Dumping data for table public.ref_jenis_darah: -1 rows
INSERT INTO "ref_jenis_darah" ("rjdrh_kode", "rjdrh_nama", "rjdrh_isaktif", "rjdrh_lastupdate", "rjdrh_userupdate", "rjdrh_jenis_waktu", "rjdrh_masa_ed", "rjdrh_is_metode_apheresis", "rjdrh_parent", "rjdrh_level", "rjdrh_is_tambah_kantong", "rjdrh_kode_wash", "rjdrh_label_suhu", "rjdrh_kriteria_tgl_ed", "rjdrh_singkatan", "rjdrh_berat_jenis", "rjdrh_jenis") VALUES
	('1', '(PRC) Packed Red Cells', '1', '2013-10-31 10:18:29', 42, '2', 28, '0', '0|1', 2, '1', '5', '2 - 6 Celcius', '1', 'PRC', 1.095, '1'),
	('2', '(TC) Thrombocyte Concentrate', '1', '2013-10-31 10:18:29', 42, '2', 5, '0', '0', 2, '0', NULL, '20 - 24 Celcius', '1', 'TC', 1.032, '2'),
	('3', '(FFP) Fresh Frozen Plasma', '1', '2013-10-31 10:18:29', 42, '3', 12, '0', '0|G|6', 2, '0', NULL, '=< -30 Celcius', '1', 'FFP', 1.027, '3'),
	('4', '(AHF) Cryoprecipitate', '1', '2013-10-31 10:18:29', 42, '3', 6, '0', '3|7', 3, '0', NULL, '=< -30 Celcius', '1', 'AHF', 1.027, '3'),
	('0', '(WB) Whole Blood', '1', '2016-09-01 10:18:29', 42, '2', 28, '0', NULL, 1, '0', NULL, '2 - 6 Celcius', '1', 'WB', 1.055, '1'),
	('9', 'PRC Leucodepleted', '1', '2021-03-04 14:39:31', 744, '2', 28, '0', '1|9', 3, '1', NULL, '2 - 6 Celcius', '1', 'PRC LDP', 1.095, '1'),
	('F', 'Thawed FFP', '1', '2021-03-04 14:39:31', 744, '1', 4, '0', '3', 3, '1', NULL, '2 - 6 Celcius', '2', 'FFP', 1.027, '3'),
	('C', 'Thawed AHF', '1', '2021-03-04 14:39:31', 744, '1', 4, '0', '4', 3, '1', NULL, '20 - 24 Celcius', '2', 'AHF', 1.027, '3'),
	('5', '(WRC) Washed Red Cell', '1', '2016-09-01 10:18:29', 42, '1', 4, '0', '1', 3, '0', NULL, '2 - 6 Celcius', '2', 'WRC', 1.095, '1'),
	('6', '(TA) Thrombocyte Apheresis', '1', '2016-09-01 10:18:29', 42, '2', 5, '1', '6', 1, '1', NULL, '20 - 24 Celcius', '1', 'TA', 1.032, '2'),
	('7', '(LP) Liquid Plasma', '1', '2016-09-01 10:18:29', 42, '3', 12, '0', '0', 2, '0', NULL, '2 - 6 Celcius', '1', 'LP', 1.027, '3'),
	('8', '(PK) Plasma Konvalesen', '1', '2021-01-04 14:43:06', 358, '3', 6, '1', '8', 1, '1', NULL, '=< -30 Celcius', '1', 'PK', 1.027, '3'),
	('G', 'FFP Apheresis', '1', '2024-09-20 10:57:54', 823, '3', 12, '1', 'G|6', 1, '1', NULL, '=< -30 Celcius', '1', 'FFPA', 1.027, '3');

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
