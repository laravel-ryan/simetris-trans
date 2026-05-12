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

-- Dumping structure for table public.ref_jenis_kantong_uptd
CREATE TABLE IF NOT EXISTS "ref_jenis_kantong_uptd" (
	"rjku_kode" VARCHAR(3) NOT NULL,
	"rjku_nama" VARCHAR(100) NOT NULL,
	"rjku_isdefault" CHAR(1) NOT NULL,
	"rjku_isaktif" CHAR(1) NOT NULL,
	"rjku_lastupdate" TIMESTAMP NOT NULL,
	"rjku_userupdate" BIGINT NOT NULL,
	"rjku_jumlah" BIGINT NULL DEFAULT NULL,
	PRIMARY KEY ("rjku_kode")
);

-- Dumping data for table public.ref_jenis_kantong_uptd: -1 rows
INSERT INTO "ref_jenis_kantong_uptd" ("rjku_kode", "rjku_nama", "rjku_isdefault", "rjku_isaktif", "rjku_lastupdate", "rjku_userupdate", "rjku_jumlah") VALUES
	('001', 'Single', '1', '1', '2016-11-24 07:50:22', 42, 1),
	('002', 'Double', '0', '1', '2016-11-24 07:50:42', 42, 2),
	('003', 'Triple', '0', '1', '2016-11-24 07:50:42', 42, 3),
	('004', 'Quadruple', '0', '1', '2016-11-24 07:50:42', 42, 3);

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
