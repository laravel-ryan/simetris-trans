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

-- Dumping structure for table public.set_default_ruang_karantina
CREATE TABLE IF NOT EXISTS "set_default_ruang_karantina" (
	"sdrk_kode" VARCHAR(5) NOT NULL,
	"sdrk_nama" VARCHAR(100) NOT NULL,
	"mst_ruang_rs_msrrs_kode" VARCHAR(50) NOT NULL,
	"sdrk_isdefault" CHAR(1) NOT NULL,
	"sdrk_isaktif" CHAR(1) NOT NULL,
	"sdrk_lastupdate" TIMESTAMP NOT NULL,
	"sdrk_userupdate" BIGINT NOT NULL,
	PRIMARY KEY ("sdrk_kode"),
	CONSTRAINT "SET_DEFAULT_RUANG_KARANTINAR01" FOREIGN KEY ("mst_ruang_rs_msrrs_kode") REFERENCES "mst_ruang_rs" ("msrrs_kode") ON UPDATE NO ACTION ON DELETE NO ACTION
);
CREATE INDEX IF NOT EXISTS "SDRK_MSRRS_KODE" ON "set_default_ruang_karantina" ("mst_ruang_rs_msrrs_kode");

-- Dumping data for table public.set_default_ruang_karantina: -1 rows

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
